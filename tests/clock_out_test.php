<?php

declare(strict_types=1);

/**
 * S2-09B clock-out tests (model + HTTP endpoint). Run from the project root:
 *   TEST_DB_USER=root TEST_DB_PASS=yourpass php tests/clock_out_test.php
 * Optional: TEST_DB_HOST (default 127.0.0.1), TEST_DB_PORT (default 3307),
 * TEST_HTTP_PORT (default 8765).
 *
 * Builds a throwaway database "attendance_test" (it is DROPPED first) and runs the
 * endpoint from a temporary copy of backend/ that points at that database,
 * so attendance_db and config/credentials.php are never touched.
 * Clock-in records are inserted directly with SQL.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this test from the command line.');
}

require_once __DIR__ . '/../backend/models/AttendanceModel.php';

$dbHost = getenv('TEST_DB_HOST') ?: '127.0.0.1';
$dbPort = (int) (getenv('TEST_DB_PORT') ?: 3307);
$dbUser = getenv('TEST_DB_USER') ?: 'root';
$dbPass = getenv('TEST_DB_PASS') ?: '';
$httpPort = (int) (getenv('TEST_HTTP_PORT') ?: 8765);
$options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];

$pdo = new PDO("mysql:host=$dbHost;port=$dbPort;charset=utf8mb4", $dbUser, $dbPass, $options);
$pdo->exec('DROP DATABASE IF EXISTS attendance_test');
foreach (['schema.sql', 's2-09b_add_duration_seconds.sql', 's2-09b_add_clock_out_request_token.sql', 's2-10b_one_open_session_per_user.sql'] as $file) {
    $pdo->exec(str_replace('attendance_db', 'attendance_test', file_get_contents(__DIR__ . '/../backend/database/' . $file)));
}
// exec() on several statements leaves results pending; reconnect before querying.
$pdo = new PDO("mysql:host=$dbHost;port=$dbPort;dbname=attendance_test;charset=utf8mb4", $dbUser, $dbPass, $options);

$insertStaff = $pdo->prepare('INSERT INTO staff (employee_number, first_name, last_name, email, password_hash) VALUES (?, ?, ?, ?, ?)');
foreach (range(1, 5) as $i) {
    $insertStaff->execute(["T$i", 'Test', "User$i", "user$i@test.local", 'x']);
}

function openSession(PDO $pdo, int $staffId, string $clockIn): int
{
    $pdo->prepare('INSERT INTO attendance (staff_id, clock_in) VALUES (?, ?)')->execute([$staffId, $clockIn]);
    return (int) $pdo->lastInsertId();
}

function fetchRecord(PDO $pdo, int $recordId): array
{
    return $pdo->query('SELECT * FROM attendance WHERE record_id = ' . $recordId)->fetch();
}

$failed = 0;
function check(string $label, bool $ok): void
{
    global $failed;
    echo ($ok ? '[PASS] ' : '[FAIL] ') . $label . PHP_EOL;
    $failed += $ok ? 0 : 1;
}

echo 'Model tests' . PHP_EOL;
$model = new AttendanceModel($pdo);
$now = new DateTimeImmutable('2026-11-26 17:00:00', new DateTimeZone('Africa/Johannesburg'));
$id = openSession($pdo, 1, '2026-11-26 08:30:15');

$result = $model->clockOut(1, $now, 'model-token-1');
check('valid clock-out returns the closed record', $result !== null && $result['clock_out'] === '2026-11-26 17:00:00' && $result['duration_seconds'] === 30585);
$row = fetchRecord($pdo, $id);
check('clock_out, duration and token are saved', $row['clock_out'] === '2026-11-26 17:00:00' && (int) $row['duration_seconds'] === 30585 && $row['clock_out_request_token'] === 'model-token-1');
check('used token can be looked up', ($model->findByClockOutToken('model-token-1')['record_id'] ?? null) === $id);
check('unused token returns null', $model->findByClockOutToken('never-used') === null);
check('duplicate clock-out returns null', $model->clockOut(1, $now->modify('+1 hour'), 'model-token-2') === null);
check('duplicate clock-out leaves the record unchanged', fetchRecord($pdo, $id)['clock_out'] === '2026-11-26 17:00:00');
check('user with no clock-in returns null', $model->clockOut(2, $now, 'model-token-3') === null);

// Another request closes the session between our SELECT and UPDATE
class RacingPDO extends PDO
{
    public function prepare(string $query, array $options = []): PDOStatement|false
    {
        if (str_starts_with($query, 'UPDATE attendance')) {
            $this->exec("UPDATE attendance SET clock_out = '2026-11-26 16:00:00', duration_seconds = 1 WHERE staff_id = 3");
        }
        return parent::prepare($query, $options);
    }
}
$id = openSession($pdo, 3, '2026-11-26 09:00:00');
$racing = new RacingPDO("mysql:host=$dbHost;port=$dbPort;dbname=attendance_test;charset=utf8mb4", $dbUser, $dbPass, $options);
check('lost race returns null', (new AttendanceModel($racing))->clockOut(3, $now, 'model-token-4') === null);
check('lost race does not overwrite the winner', fetchRecord($pdo, $id)['clock_out'] === '2026-11-26 16:00:00');

// ---------- HTTP endpoint tests ----------
echo PHP_EOL . 'Endpoint tests' . PHP_EOL;

$root = sys_get_temp_dir() . '/s2-09b-' . bin2hex(random_bytes(4));
foreach (['backend/api', 'backend/controllers', 'backend/models', 'backend/includes', 'backend/config', 'config'] as $dir) {
    mkdir("$root/$dir", 0700, true);
}
foreach (['api/clock-out.php', 'controllers/clock-out.php', 'models/AttendanceModel.php', 'includes/alert.php', 'includes/error-handler.php', 'includes/functions.php', 'includes/location-payload.php', 'includes/session.php', 'config/config.php', 'config/database.php'] as $file) {
    copy(__DIR__ . "/../backend/$file", "$root/backend/$file");
}
file_put_contents("$root/backend/config/credentials.php", '<?php return ' . var_export([
    'host' => $dbHost, 'port' => $dbPort, 'database' => 'attendance_test',
    'username' => $dbUser, 'password' => $dbPass,
], true) . ';');
// Test-only login helper. It exists only in the temporary copy.
file_put_contents("$root/backend/test-login.php", '<?php require __DIR__ . "/includes/session.php"; startAuthenticatedSession(["staff_id" => (int) $_GET["id"], "role" => "staff"]); $_SESSION["csrf_token"] = "clock-out-test-csrf";');

$server = proc_open(
    [PHP_BINARY, '-S', "127.0.0.1:$httpPort", '-t', "$root/backend"],
    [1 => ['file', "$root/server.log", 'a'], 2 => ['file', "$root/server.log", 'a']],
    $pipes
);
for ($i = 0; $i < 50; $i++) {
    $socket = @fsockopen('127.0.0.1', $httpPort);
    if ($socket) {
        fclose($socket);
        break;
    }
    usleep(100000);
}

function request(string $method, string $path, ?string $cookie = null, ?string $body = null): array
{
    global $httpPort;
    $headers = "Content-Type: application/json\r\nX-CSRF-TOKEN: clock-out-test-csrf\r\n" . ($cookie ? "Cookie: $cookie\r\n" : '');
    $context = stream_context_create(['http' => ['method' => $method, 'header' => $headers, 'content' => $body ?? '', 'ignore_errors' => true]]);
    $raw = file_get_contents("http://127.0.0.1:$httpPort$path", false, $context);
    preg_match('#\s(\d{3})#', $http_response_header[0], $m);
    return ['status' => (int) $m[1], 'json' => json_decode((string) $raw, true), 'headers' => $http_response_header];
}

function login(int $staffId): string
{
    foreach (request('GET', "/test-login.php?id=$staffId")['headers'] as $header) {
        if (preg_match('/^Set-Cookie:\s*([^;]+)/i', $header, $m)) {
            $cookie = $m[1];
        }
    }
    return $cookie ?? throw new RuntimeException('Test login failed.');
}

function clockOutRequest(?string $cookie, ?string $token): array
{
    return request('POST', '/api/clock-out.php', $cookie, json_encode($token === null ? new stdClass() : ['request_token' => $token]));
}

function is(array $response, int $status, string $code): bool
{
    return $response['status'] === $status && ($response['json']['code'] ?? null) === $code;
}

try {
    $four = login(4);
    $five = login(5);

    $r = clockOutRequest(null, 'http-token-0');
    check('no login returns 401', $r['status'] === 401 && ($r['json']['error'] ?? null) === 'Unauthenticated');

    check('GET returns 405', is(request('GET', '/api/clock-out.php', $four), 405, 'METHOD_NOT_ALLOWED'));

    check('no active session returns 409', is(clockOutRequest($four, 'http-token-1'), 409, 'NO_ACTIVE_SESSION'));

    $oneHourAgo = new DateTimeImmutable('-1 hour', new DateTimeZone('Africa/Johannesburg'));
    $id = openSession($pdo, 4, $oneHourAgo->format('Y-m-d H:i:s'));

    check('missing token returns 400', is(clockOutRequest($four, null), 400, 'INVALID_REQUEST_TOKEN'));
    check('blank token returns 400', is(clockOutRequest($four, '   '), 400, 'INVALID_REQUEST_TOKEN'));
    check('65-character token returns 400', is(clockOutRequest($four, str_repeat('a', 65)), 400, 'INVALID_REQUEST_TOKEN'));
    check('rejected requests leave the session open', fetchRecord($pdo, $id)['clock_out'] === null);

    $first = clockOutRequest($four, 'http-token-2');
    $record = $first['json']['data']['record'] ?? [];
    $row = fetchRecord($pdo, $id);
    check('valid clock-out returns 200', is($first, 200, 'CLOCK_OUT_RECORDED') && $first['json']['status'] === 'success');
    check('response matches the database', ($record['clock_out'] ?? null) === $row['clock_out'] && ($record['duration_seconds'] ?? null) === (int) $row['duration_seconds']);
    check('duration is about one hour', abs((int) $row['duration_seconds'] - 3600) <= 10);

    $retry = clockOutRequest($four, 'http-token-2');
    check('retry with the same token returns 200 and the original record', is($retry, 200, 'CLOCK_ALREADY_RECORDED') && $retry['json']['data']['record'] === $record);

    check('new token after clock-out returns 409', is(clockOutRequest($four, 'http-token-3'), 409, 'NO_ACTIVE_SESSION'));

    $newId = openSession($pdo, 4, $row['clock_out']);
    clockOutRequest($four, 'http-token-2');
    check('old token does not close a newer session', fetchRecord($pdo, $newId)['clock_out'] === null);

    check("another user's token returns 403", is(clockOutRequest($five, 'http-token-2'), 403, 'TOKEN_USER_MISMATCH'));

    $pdo->exec('ALTER TABLE attendance DROP COLUMN duration_seconds');
    check('database error returns a JSON 500', is(clockOutRequest($four, 'http-token-4'), 500, 'INTERNAL_SERVER_ERROR'));
} finally {
    proc_terminate($server);
    proc_close($server);
    if ($failed > 0) {
        // Show PHP's errors before the temporary folder is deleted.
        echo PHP_EOL . 'Test server log (last 20 lines):' . PHP_EOL . implode('', array_slice(file("$root/server.log") ?: [], -20));
    }
    $items = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($items as $item) {
        $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
    }
    rmdir($root);
    $pdo->exec('DROP DATABASE attendance_test');
}

echo PHP_EOL . ($failed === 0 ? 'All tests passed.' : "$failed test(s) FAILED.") . PHP_EOL;
exit($failed === 0 ? 0 : 1);
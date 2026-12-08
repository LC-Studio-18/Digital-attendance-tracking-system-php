<?php

declare(strict_types=1);

/**
 * S2-12B attendance status tests.
 *
 * Query tests require a disposable MySQL database whose name ends in "_test".
 * HTTP tests are blocked until the operator independently verifies that each
 * local PHP server uses an isolated test-only database configuration. The
 * endpoint does not expose its effective database identity for this script to
 * verify safely.
 * The script refuses the known live database host/port and only removes rows
 * created by this run.
 */
if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "Run this test from the command line.\n");
    exit(2);
}

$passed = 0;
$failed = 0;
$blocked = 0;

function reportPass(string $label): void
{
    global $passed;
    $passed++;
    echo "[PASS] {$label}" . PHP_EOL;
}

function reportFail(string $label, string $reason): void
{
    global $failed;
    $failed++;
    echo "[FAIL] {$label}: {$reason}" . PHP_EOL;
}

function reportBlocked(string $label, string $reason): void
{
    global $blocked;
    $blocked++;
    echo "[BLOCKED] {$label}: {$reason}" . PHP_EOL;
}

function displayValue(mixed $value): string
{
    return var_export($value, true);
}

function assertSameValue(string $label, mixed $expected, mixed $actual): bool
{
    if ($expected === $actual) {
        reportPass($label);
        return true;
    }

    reportFail($label, 'expected ' . displayValue($expected) . ', got ' . displayValue($actual));
    return false;
}

function statusResult(PDO $pdo, int $staffId): array
{
    return getAttendanceStatus($pdo, $staffId);
}

function insertAttendance(PDO $pdo, int $staffId, string $clockIn, ?string $clockOut, array &$createdRecordIds, string $scenario): void
{
    $stmt = $pdo->prepare(
        'INSERT INTO attendance (staff_id, clock_in, clock_out)
         VALUES (:staff_id, :clock_in, :clock_out)'
    );
    $stmt->execute([
        'staff_id' => $staffId,
        'clock_in' => $clockIn,
        'clock_out' => $clockOut,
    ]);
    $recordId = (int) $pdo->lastInsertId();
    if ($stmt->rowCount() !== 1 || $recordId <= 0) {
        throw new RuntimeException("{$scenario}: attendance fixture insert was not confirmed.");
    }
    $createdRecordIds[] = $recordId;
}

function removeCreatedAttendance(PDO $pdo, array &$createdRecordIds): void
{
    if ($createdRecordIds === []) {
        return;
    }

    $placeholders = implode(',', array_fill(0, count($createdRecordIds), '?'));
    $stmt = $pdo->prepare("DELETE FROM attendance WHERE record_id IN ({$placeholders})");
    $stmt->execute($createdRecordIds);
    $createdRecordIds = [];
}

function expectedIsoTimestamp(string $mysqlDateTime): string
{
    $date = DateTimeImmutable::createFromFormat(
        '!Y-m-d H:i:s',
        $mysqlDateTime,
        new DateTimeZone('Africa/Johannesburg')
    );

    if ($date === false) {
        throw new RuntimeException('Could not format test timestamp.');
    }

    return $date->format('Y-m-d\TH:i:sP');
}

function createTestSession(int $staffId): string
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }

    $sessionId = bin2hex(random_bytes(16));
    session_id($sessionId);
    if (!session_start()) {
        throw new RuntimeException('Could not create a test session.');
    }

    $_SESSION = [
        'staff_id' => $staffId,
        'role' => 'staff',
    ];
    session_write_close();

    return $sessionId;
}

function destroyTestSession(string $sessionId): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }

    session_id($sessionId);
    if (session_start()) {
        $_SESSION = [];
        session_destroy();
    }
}

/** @return array{http_status: int, json: ?array} */
function requestStatus(string $url, ?string $sessionId): array
{
    $headers = ['Accept: application/json'];
    if ($sessionId !== null) {
        $headers[] = 'Cookie: ' . session_name() . '=' . rawurlencode($sessionId);
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => implode("\r\n", $headers),
            'ignore_errors' => true,
            'timeout' => 5,
        ],
    ]);

    $body = @file_get_contents($url, false, $context);
    $responseHeaders = $http_response_header ?? [];
    $httpStatus = 0;
    foreach ($responseHeaders as $header) {
        if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $header, $matches) === 1) {
            $httpStatus = (int) $matches[1];
        }
    }

    $json = is_string($body) ? json_decode($body, true) : null;
    return [
        'http_status' => $httpStatus,
        'json' => is_array($json) ? $json : null,
    ];
}

function assertApiSuccess(
    string $label,
    string $url,
    string $sessionId,
    string $expectedStatus,
    ?string $expectedTimestamp
): void {
    $response = requestStatus($url, $sessionId);
    $json = $response['json'];
    $ok = $response['http_status'] === 200
        && is_array($json)
        && ($json['status'] ?? null) === 'success'
        && ($json['message'] ?? null) === 'Attendance status retrieved successfully.'
        && ($json['code'] ?? null) === 'ATTENDANCE_STATUS_RETRIEVED'
        && ($json['data']['status'] ?? null) === $expectedStatus
        && array_key_exists('timestamp', $json['data'] ?? [])
        && ($json['data']['timestamp'] ?? null) === $expectedTimestamp;

    if ($ok && $expectedTimestamp !== null) {
        $ok = preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\+02:00$/', $json['data']['timestamp']) === 1;
    }

    if ($ok) {
        reportPass($label);
    } else {
        reportFail($label, 'expected HTTP 200 success envelope with status '
            . displayValue($expectedStatus) . ' and timestamp ' . displayValue($expectedTimestamp)
            . '; got HTTP ' . $response['http_status'] . ' and ' . displayValue($json));
    }
}

function assertApiError(string $label, string $url, ?string $sessionId, int $status, string $code, ?string $message = null): void
{
    $response = requestStatus($url, $sessionId);
    $json = $response['json'];
    $ok = $response['http_status'] === $status
        && is_array($json)
        && ($json['status'] ?? null) === 'error'
        && ($json['code'] ?? null) === $code
        && isset($json['message'])
        && is_string($json['message'])
        && ($message === null || $json['message'] === $message);

    if ($ok) {
        reportPass($label);
    } else {
        reportFail($label, 'expected HTTP ' . $status . ' error ' . $code
            . ($message === null ? '' : ' with message ' . displayValue($message))
            . '; got HTTP ' . $response['http_status'] . ' and ' . displayValue($json));
    }
}

function assertLocalTestUrl(string $url): bool
{
    $parts = parse_url($url);
    $host = strtolower((string) ($parts['host'] ?? ''));
    return in_array($host, ['localhost', '127.0.0.1', '::1'], true)
        && in_array(strtolower((string) ($parts['scheme'] ?? '')), ['http', 'https'], true);
}

function assertGenericDatabaseError(string $label, string $url, string $sessionId): void
{
    $response = requestStatus($url, $sessionId);
    $json = $response['json'];
    $encoded = is_array($json) ? json_encode($json) : '';
    $leaksDetails = is_string($encoded)
        && preg_match('/SQLSTATE|PDOException|PDO::|SQL syntax|mysqli|MySQL server|MariaDB server|Connection refused|Access denied for user|could not find driver/i', $encoded) === 1;
    $ok = $response['http_status'] === 500
        && is_array($json)
        && ($json['status'] ?? null) === 'error'
        && ($json['code'] ?? null) === 'INTERNAL_SERVER_ERROR'
        && ($json['message'] ?? null) === 'An unexpected error occurred. Please try again later.'
        && !$leaksDetails;

    if ($ok) {
        reportPass($label);
    } else {
        reportFail($label, 'expected generic HTTP 500 response with no SQL/PDO details; got HTTP '
            . $response['http_status'] . ', JSON envelope valid=' . (is_array($json) ? 'yes' : 'no')
            . ', technical-detail marker found=' . ($leaksDetails ? 'yes' : 'no'));
    }
}

$credentialsPath = __DIR__ . '/../backend/config/credentials.php';
if (!is_file($credentialsPath)) {
    reportBlocked('Attendance query scenarios', 'config/credentials.php is missing.');
    reportBlocked('Endpoint scenarios', 'the test database connection is not configured.');
    exit(2);
}

$credentials = require $credentialsPath;
$databaseName = is_array($credentials) ? (string) ($credentials['database'] ?? '') : '';
if (
    !is_array($credentials)
    || preg_match('/_test$/i', $databaseName) !== 1
    || strtolower($databaseName) === 'attendance_db'
) {
    reportBlocked(
        'Attendance query scenarios',
        'the configured database is not explicitly isolated; its name must end in _test.'
    );
    reportBlocked('Endpoint scenarios', 'no isolated test database is configured.');
    exit(2);
}

$expectedDbHost = trim((string) getenv('STATUS_TEST_DB_HOST'));
$expectedDbPortValue = trim((string) getenv('STATUS_TEST_DB_PORT'));
$expectedDbName = trim((string) getenv('STATUS_TEST_DB_NAME'));
$configuredDbHost = strtolower((string) ($credentials['host'] ?? ''));
$configuredDbPort = (int) ($credentials['port'] ?? 3306);
$loopbackHosts = ['localhost', '127.0.0.1', '::1'];
$expectedDbPort = ctype_digit($expectedDbPortValue) ? (int) $expectedDbPortValue : 0;
if (
    !in_array(strtolower($expectedDbHost), $loopbackHosts, true)
    || !in_array($configuredDbHost, $loopbackHosts, true)
    || $configuredDbHost !== strtolower($expectedDbHost)
    || preg_match('/_test$/i', $expectedDbName) !== 1
    || strtolower($expectedDbName) === 'attendance_db'
    || $databaseName !== $expectedDbName
    || $expectedDbPort < 1
    || $expectedDbPort > 65535
    || !in_array($expectedDbPort, [3306, 3307], true)
    || $configuredDbPort !== $expectedDbPort
) {
    reportBlocked(
        'Attendance query scenarios',
        'test-only DB host, port, and _test database name must be explicitly set and match config/credentials.php; supported local server ports are 3306 (MariaDB) and 3307 (MySQL 8).'
    );
    reportBlocked('Endpoint scenarios', 'no explicitly isolated test database connection is configured.');
    exit(2);
}

require_once __DIR__ . '/../backend/config/database.php';
require_once __DIR__ . '/../backend/includes/functions.php';

$pdo = null;
$createdStaffIds = [];
$createdRecordIds = [];
$testSessionIds = [];
$currentScenario = 'opening the isolated test database';
$canRunScenarios = true;

try {
    $pdo = getDatabaseConnection();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $tableCheck = $pdo->query(
        "SELECT COUNT(*) FROM information_schema.tables
         WHERE table_schema = DATABASE() AND table_name IN ('staff', 'attendance')"
    );
    if ((int) $tableCheck->fetchColumn() !== 2) {
        reportBlocked('Attendance query scenarios', 'the test database is missing required tables.');
        reportBlocked('Endpoint scenarios', 'the test database is missing required tables.');
        $canRunScenarios = false;
    }

    $identity = $pdo->query('SELECT DATABASE() AS database_name, @@port AS server_port, VERSION() AS server_version')
        ->fetch(PDO::FETCH_ASSOC);
    $actualDatabase = (string) ($identity['database_name'] ?? '');
    $actualPort = (int) ($identity['server_port'] ?? 0);
    $serverVersion = (string) ($identity['server_version'] ?? '');
    $serverFlavorMatchesPort = $actualPort === 3307
        ? preg_match('/^8\./', $serverVersion) === 1 && stripos($serverVersion, 'MariaDB') === false
        : ($actualPort === 3306 && stripos($serverVersion, 'MariaDB') !== false);

    if (
        $actualDatabase !== $expectedDbName
        || $actualPort !== $expectedDbPort
        || !$serverFlavorMatchesPort
    ) {
        reportBlocked(
            'Attendance query scenarios',
            'the connected database identity, port, or server flavor did not match the explicitly configured test target.'
        );
        reportBlocked('Endpoint scenarios', 'the actual test database server identity could not be verified.');
        $canRunScenarios = false;
    }

    if ($canRunScenarios) {
        $currentScenario = 'creating staff A fixture';

        $suffix = bin2hex(random_bytes(6));
        $staffInsert = $pdo->prepare(
        'INSERT INTO staff (employee_number, first_name, last_name, email, password_hash, role, is_active)
         VALUES (:employee_number, :first_name, :last_name, :email, :password_hash, :role, 1)'
    );

        foreach (['A', 'B'] as $label) {
            $currentScenario = "creating staff {$label} fixture";
            $staffInsert->execute([
            'employee_number' => 'S212B-' . $label . '-' . $suffix,
            'first_name' => 'StatusTest',
            'last_name' => $label,
            'email' => 's212b-' . strtolower($label) . '-' . $suffix . '@example.invalid',
            'password_hash' => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT),
            'role' => 'staff',
            ]);
            $staffId = (int) $pdo->lastInsertId();
            if ($staffId > 0) {
                $createdStaffIds[$label] = $staffId;
            }
            if ($staffInsert->rowCount() !== 1 || $staffId <= 0) {
                throw new RuntimeException("Staff {$label} fixture insert was not confirmed.");
            }
        }

    $staffA = $createdStaffIds['A'];
    $staffB = $createdStaffIds['B'];

    // Scenario 1: no rows for this newly created staff member.
    $currentScenario = 'query no-records status';
    $result = statusResult($pdo, $staffA);
    assertSameValue('No records: status is OUT', 'OUT', $result['status'] ?? null);
    assertSameValue('No records: timestamp is null', null, $result['timestamp'] ?? null);

    // Scenario 2: one open row returns the original clock-in.
    $openTime = (new DateTimeImmutable('today 08:15:00', new DateTimeZone('Africa/Johannesburg')))
        ->format('Y-m-d H:i:s');
    $currentScenario = 'query open-record status';
    insertAttendance($pdo, $staffA, $openTime, null, $createdRecordIds, $currentScenario);
    $result = statusResult($pdo, $staffA);
    assertSameValue('Open record: status is IN', 'IN', $result['status'] ?? null);
    assertSameValue('Open record: timestamp is clock-in', $openTime, $result['timestamp'] ?? null);
    removeCreatedAttendance($pdo, $createdRecordIds);

    // Scenario 3: newest clock-out wins when every row is closed.
    $closedOlder = (new DateTimeImmutable('now', new DateTimeZone('Africa/Johannesburg')))->modify('-3 days')->setTime(16, 0)->format('Y-m-d H:i:s');
    $closedLatest = (new DateTimeImmutable('now', new DateTimeZone('Africa/Johannesburg')))->modify('-2 days')->setTime(17, 30)->format('Y-m-d H:i:s');
    $currentScenario = 'query latest-closed-record status';
    insertAttendance($pdo, $staffA, substr($closedOlder, 0, 10) . ' 08:00:00', substr($closedOlder, 0, 10) . ' 16:00:00', $createdRecordIds, $currentScenario . ' (older record)');
    insertAttendance($pdo, $staffA, substr($closedLatest, 0, 10) . ' 08:00:00', $closedLatest, $createdRecordIds, $currentScenario . ' (latest record)');
    $result = statusResult($pdo, $staffA);
    assertSameValue('Closed records: status is OUT', 'OUT', $result['status'] ?? null);
    assertSameValue('Closed records: latest clock-out is returned', $closedLatest, $result['timestamp'] ?? null);
    removeCreatedAttendance($pdo, $createdRecordIds);

    // Scenario 4: an open row from yesterday remains IN with its original date.
    $previousDay = (new DateTimeImmutable('yesterday 07:45:00', new DateTimeZone('Africa/Johannesburg')))
        ->format('Y-m-d H:i:s');
    $currentScenario = 'query previous-day open-record status';
    insertAttendance($pdo, $staffA, $previousDay, null, $createdRecordIds, $currentScenario);
    $result = statusResult($pdo, $staffA);
    assertSameValue('Previous-day open record: status is IN', 'IN', $result['status'] ?? null);
    assertSameValue('Previous-day open record: original date and time are returned', $previousDay, $result['timestamp'] ?? null);
    removeCreatedAttendance($pdo, $createdRecordIds);

    // Scenario 5: separate staff records remain isolated at the query layer.
    $staffBClosed = (new DateTimeImmutable('yesterday 16:00:00', new DateTimeZone('Africa/Johannesburg')))->format('Y-m-d H:i:s');
    $currentScenario = 'query staff-isolation status';
    insertAttendance($pdo, $staffA, $openTime, null, $createdRecordIds, $currentScenario . ' (staff A)');
    insertAttendance($pdo, $staffB, substr($staffBClosed, 0, 10) . ' 08:00:00', $staffBClosed, $createdRecordIds, $currentScenario . ' (staff B)');
    $resultA = statusResult($pdo, $staffA);
    $resultB = statusResult($pdo, $staffB);
    assertSameValue('Staff isolation: staff A sees their own IN status', 'IN', $resultA['status'] ?? null);
    assertSameValue('Staff isolation: staff B sees their own OUT status', 'OUT', $resultB['status'] ?? null);
    removeCreatedAttendance($pdo, $createdRecordIds);
    }

    reportBlocked(
        'HTTP attendance, authentication, deactivation, and staff-ID spoofing scenarios',
        'the endpoint does not expose its effective database identity; first inspect the PHP server configuration and confirm it uses the same isolated _test database, loopback host, and approved test port as this runner.'
    );
    reportBlocked(
        'HTTP generic database-failure response',
        'first inspect the separate failure server configuration and confirm its test-only database target cannot resolve to attendance_db; this script cannot verify that server configuration safely.'
    );
} catch (Throwable $exception) {
    reportFail('Test execution during ' . $currentScenario, 'operation failed; technical details were omitted.');
} finally {
    if ($pdo instanceof PDO) {
        try {
            removeCreatedAttendance($pdo, $createdRecordIds);
            if ($createdStaffIds !== []) {
                $ids = array_values($createdStaffIds);
                $placeholders = implode(',', array_fill(0, count($ids), '?'));
                $stmt = $pdo->prepare("DELETE FROM staff WHERE staff_id IN ({$placeholders})");
                $stmt->execute($ids);
            }
        } catch (Throwable $exception) {
            reportFail('Fixture cleanup', 'test-created fixture cleanup failed; inspect the isolated test database before rerunning.');
        }
    }

    foreach ($testSessionIds as $sessionId) {
        try {
            destroyTestSession($sessionId);
        } catch (Throwable $exception) {
            reportFail('Session cleanup', 'a test session could not be removed.');
        }
    }
}

echo PHP_EOL . "Results: {$passed} passed, {$failed} failed, {$blocked} blocked." . PHP_EOL;
if ($failed > 0) {
    exit(1);
}
if ($blocked > 0) {
    exit(2);
}
exit(0);

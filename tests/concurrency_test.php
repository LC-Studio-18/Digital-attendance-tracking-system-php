<?php

declare(strict_types=1);

/**
 * S2-10B duplicate clock-in/out + race-condition tests. LOCAL/QA DB ONLY.
 *   php tests/concurrency_test.php [staff_id=2] [workers=8]
 *
 * Prerequisite: run these in order, as an admin user, on the test database:
 *   1. database/schema.sql
 *   2. database/s2-09b_add_duration_seconds.sql
 *   3. database/s2-09b_add_clock_out_request_token.sql
 *   4. database/s2-10b_one_open_session_per_user.sql
 *
 * Each "worker" is a separate PHP process with its own database connection,
 * started at the same instant, so the race is real.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only.');
}

require_once __DIR__ . '/../backend/config/database.php';
require_once __DIR__ . '/../backend/models/AttendanceModel.php';
require_once __DIR__ . '/../backend/includes/IdempotencyService.php';

// ---------- worker mode: one process = one simultaneous request ----------
if (($argv[1] ?? '') === 'worker') {
    [, , $action, $staffId, $startAt] = $argv;

    // Wait until the agreed start time so all workers fire together.
    while (microtime(true) < (float) $startAt) {
        usleep(100);
    }

    try {
        $pdo   = getDatabaseConnection();
        $token = bin2hex(random_bytes(16));   // a different token per request
        $now   = new DateTimeImmutable('now', new DateTimeZone('Africa/Johannesburg'));
        $model = new AttendanceModel($pdo);

        if ($action === 'in') {
            $svc  = new IdempotencyService($pdo);
            $r    = $svc->createAttendanceWithToken(
                (int) $staffId,
                $token,
                $now->format('Y-m-d H:i:s')
            );
            $code = $r['code'] ?? 'NONE';

            // Same mapping as backend/controllers/clock-in.php
            if (
                ($r['ok'] ?? false) !== true
                && $code === 'REQUEST_FAILED'
                && $model->getActiveSession((int) $staffId) !== null
            ) {
                $code = 'ALREADY_CLOCKED_IN';
            }

            echo $code;
        } else {
            $r = $model->clockOut((int) $staffId, $now, $token);
            echo $r === null ? 'NO_ACTIVE_SESSION' : 'CLOCK_OUT_RECORDED';
        }
    } catch (Throwable $e) {
        echo 'ERROR:' . get_class($e);
    }
    exit(0);
}

// ---------- parent: runs the checks ----------
$staffId = (int) ($argv[1] ?? 2);
$workers = (int) ($argv[2] ?? 8);
$pdo     = getDatabaseConnection();
$failed  = 0;

function check(string $label, bool $ok, string $detail = ''): void
{
    global $failed;
    echo ($ok ? '[PASS] ' : '[FAIL] ') . $label . ($detail !== '' ? " ($detail)" : '') . PHP_EOL;
    if (!$ok) {
        $failed++;
    }
}

/** Number of open (not yet clocked-out) rows for a user. */
function openRows(PDO $pdo, int $staffId): int
{
    $s = $pdo->prepare('SELECT COUNT(*) FROM attendance WHERE staff_id = :s AND clock_out IS NULL');
    $s->execute(['s' => $staffId]);
    return (int) $s->fetchColumn();
}

/** Closes any open row so each test run starts clean (the app user cannot DELETE). */
function closeOpenRows(PDO $pdo, int $staffId): void
{
    $pdo->prepare('UPDATE attendance SET clock_out = NOW() WHERE staff_id = :s AND clock_out IS NULL')
        ->execute(['s' => $staffId]);
}

/** Starts $n worker processes that all fire at the same moment; returns their outputs. */
function runWorkers(string $action, int $staffId, int $n): array
{
    $startAt = microtime(true) + 1.5;
    $procs   = [];

    for ($i = 0; $i < $n; $i++) {
        $cmd = [PHP_BINARY, __FILE__, 'worker', $action, (string) $staffId, (string) $startAt];
        $p   = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
        $procs[] = [$p, $pipes];
    }

    $out = [];
    foreach ($procs as [$p, $pipes]) {
        $stdout = trim((string) stream_get_contents($pipes[1]));
        $stderr = trim((string) stream_get_contents($pipes[2]));
        foreach ($pipes as $pipe) {
            fclose($pipe);
        }
        proc_close($p);
        $out[] = $stderr !== '' ? 'ERROR:stderr' : $stdout;
    }

    return $out;
}

$svc   = new IdempotencyService($pdo);
$model = new AttendanceModel($pdo);
$now   = static fn() => new DateTimeImmutable('now', new DateTimeZone('Africa/Johannesburg'));

closeOpenRows($pdo, $staffId);

// 1. Sequential duplicate clock-in
$a = $svc->createAttendanceWithToken($staffId, 'seq-in-1-' . uniqid(), $now()->format('Y-m-d H:i:s'));
$b = $svc->createAttendanceWithToken($staffId, 'seq-in-2-' . uniqid(), $now()->format('Y-m-d H:i:s'));
check('sequential: first clock-in recorded', ($a['code'] ?? '') === 'ATTENDANCE_RECORDED');
check('sequential: the pre-check sees the active session', $model->getActiveSession($staffId) !== null);
check('sequential: DB blocks a second open row even if the pre-check is skipped', ($b['ok'] ?? true) === false);
check('sequential: exactly one open row', openRows($pdo, $staffId) === 1);

// 2. The database itself refuses a second open row (bypasses all PHP checks)
try {
    $pdo->prepare('INSERT INTO attendance (staff_id, clock_in) VALUES (:s, NOW())')->execute(['s' => $staffId]);
    check('raw SQL: second open row rejected by the database', false, 'insert succeeded');
} catch (PDOException $e) {
    check('raw SQL: second open row rejected by the database', (int) ($e->errorInfo[1] ?? 0) === 1062);
}

// 3. Model-level clockIn() returns null when already clocked in
check('model: clockIn() returns null while already clocked in', $model->clockIn($staffId, $now()) === null);

// 4. Sequential duplicate clock-out
$c = $model->clockOut($staffId, $now(), 'seq-out-1-' . uniqid());
$d = $model->clockOut($staffId, $now(), 'seq-out-2-' . uniqid());
check('sequential: first clock-out succeeds', $c !== null);
check('sequential: second clock-out rejected (null -> 409)', $d === null);

// 5. Concurrent clock-ins
$results = runWorkers('in', $staffId, $workers);
$counts  = array_count_values($results);
check("concurrent clock-in x$workers: exactly one recorded", ($counts['ATTENDANCE_RECORDED'] ?? 0) === 1, json_encode($counts));
check('concurrent clock-in: all others ALREADY_CLOCKED_IN', ($counts['ALREADY_CLOCKED_IN'] ?? 0) === $workers - 1, json_encode($counts));
check('concurrent clock-in: exactly one open row in the DB', openRows($pdo, $staffId) === 1);

// 6. Concurrent clock-outs
$results = runWorkers('out', $staffId, $workers);
$counts  = array_count_values($results);
check("concurrent clock-out x$workers: exactly one recorded", ($counts['CLOCK_OUT_RECORDED'] ?? 0) === 1, json_encode($counts));
check('concurrent clock-out: all others NO_ACTIVE_SESSION', ($counts['NO_ACTIVE_SESSION'] ?? 0) === $workers - 1, json_encode($counts));
check('concurrent clock-out: no open rows left', openRows($pdo, $staffId) === 0);

closeOpenRows($pdo, $staffId);

echo PHP_EOL . ($failed === 0 ? 'All checks passed.' : "$failed check(s) failed.") . PHP_EOL;
exit($failed === 0 ? 0 : 1);
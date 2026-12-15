<?php

/**
 * Team 3 / S2-23: Employee dashboard summary.
 *
 * This is the only backend file owned by the employee dashboard feature.
 * The staff page proxies to it so backend/ does not have to be public.
 *
 * S2-22 fixes in this version:
 *  - BUG-S2-22-02: staff_id must be a positive integer (0, -1, "abc" => 401)
 *  - BUG-S2-22-03: role must be in the session, the account must exist, be
 *    active and match the session role, and the role must be allowed (403)
 *  - Technical finding: chart hours are capped at "now" like the summary
 */

declare(strict_types=1);

date_default_timezone_set('Africa/Johannesburg');
ini_set('display_errors', '0');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$backendRoot = dirname(__DIR__, 2);

require_once $backendRoot . '/includes/dashboard-queries.php';
require_once $backendRoot . '/includes/session.php';

// A clock-in after this time is shown as "Late" (confirm with the team).
const LATE_AFTER = '08:00:00';

// Roles allowed to use this dashboard. Change to ['staff'] if managers and
// admins must not call this endpoint (then also update pages/staff/dashboard.php).
const DASHBOARD_ALLOWED_ROLES = ['staff', 'manager', 'admin'];

// Session expiry. Login sets $_SESSION['expires_at'] (see session.php and
// pages/staff/dashboard.php).
//  - true:  a session WITHOUT an expiry is rejected (401). Use this.
//  - false: an expiry is enforced only if the session has one.
// If this is true, EVERY login path that reaches this endpoint must set
// expires_at, or those users get 401.
const REQUIRE_SESSION_EXPIRY = true;

// The guard allows this file to be required from a front controller that
// already defines a JSON response helper.
if (!function_exists('respond')) {
    function respond(int $code, array $payload): void
    {
        http_response_code($code);
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

/**
 * Own connection helper for the dashboard API.
 *
 * backend/config/database.php points at an old credentials path, so this
 * endpoint reads backend/config/credentials.php directly.
 */
function getDashboardDatabase(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $credentialsFile = dirname(__DIR__, 2) . '/config/credentials.php';

    if (!is_file($credentialsFile)) {
        throw new RuntimeException('Database credentials are not configured.');
    }

    $credentials = require $credentialsFile;
    $timezone = (string) ($credentials['timezone'] ?? 'Africa/Johannesburg');
    date_default_timezone_set($timezone);
    $offset = (new DateTime('now', new DateTimeZone($timezone)))->format('P');

    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $credentials['host'],
        (int) ($credentials['port'] ?? 3306),
        $credentials['database']
    );

    $pdo = new PDO($dsn, $credentials['username'], $credentials['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec('SET time_zone = ' . $pdo->quote($offset));

    return $pdo;
}

/** Sample payload used by ?preview=1 and by the local seeded-login demo. */
function dashboardDemoPayload(): array
{
    $fullName = trim((string) ($_SESSION['staff_name'] ?? $_SESSION['name'] ?? ''));
    if ($fullName === '') {
        $first = 'Test';
        $last = 'Staff';
    } else {
        $parts = preg_split('/\s+/', $fullName, 2);
        $first = $parts[0] ?? 'Test';
        $last = $parts[1] ?? '';
    }

    return [
        'staff'           => ['first_name' => $first, 'last_name' => $last],
        'status'          => 'IN',
        'hours'           => ['today' => 4.5, 'week' => 22.25],
        'days_present'    => 18,
        'attendance_rate' => 90.0,
        'week_days_present'    => 5,
        'week_working_days'    => 5,
        'week_attendance_rate' => 100.0,
        'chart'           => [
            'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            'hours'  => [4.5, 6.0, 5.25, 7.5, 4.0, 0.0, 0.0],
        ],
        'recent_records'  => [
            [
                'record_id' => 4,
                'clock_in' => '2026-11-25 08:00:00',
                'clock_out' => null,
                'hours' => null,
                'is_corrected' => false,
                'attendance_status' => 'Present',
            ],
            [
                'record_id' => 3,
                'clock_in' => '2026-11-24 08:15:00',
                'clock_out' => '2026-11-24 16:30:00',
                'hours' => 8.25,
                'is_corrected' => true,
                'attendance_status' => 'Late',
            ],
        ],
        'generated_at'    => date('Y-m-d H:i:s'),
    ];
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    respond(405, ['error' => 'Method not allowed']);
}

startSession();

// Seeded demo accounts set this flag; they do not have real database rows.
$demoSession = !empty($_SESSION['dashboard_demo']);

// staff_id and role come ONLY from the session, never from the URL or body.
$rawId = $_SESSION['staff_id'] ?? null;
$role  = $_SESSION['role'] ?? null;

// Accept only an int, or a string of digits only. This rejects "-1", "abc",
// "1.5", "" and a quoted "\"0\"". The <= 0 check below rejects 0.
$staffId = 0;
if (is_int($rawId)) {
    $staffId = $rawId;
} elseif (is_string($rawId) && ctype_digit($rawId)) {
    $staffId = (int) $rawId;
}

if ($staffId <= 0 || !is_string($role) || $role === '') {
    // Set by pages/staff/dashboard.php for loopback UI development only.
    if (!empty($dashboardPreview)) {
        respond(200, dashboardDemoPayload());
    }

    respond(401, ['error' => 'Not authenticated']);
}

// Session expiry.
$expiresAt = $_SESSION['expires_at'] ?? null;
if ($expiresAt === null) {
    if (REQUIRE_SESSION_EXPIRY) {
        respond(401, ['error' => 'Not authenticated']);
    }
} elseif (!is_int($expiresAt) || $expiresAt < time()) {
    respond(401, ['error' => 'Not authenticated']);
}

// Demo sessions never touch the database.
if ($demoSession) {
    respond(200, dashboardDemoPayload());
}

try {
    $pdo = getDashboardDatabase();

    $tz  = new DateTimeZone('Africa/Johannesburg');
    $now = new DateTimeImmutable('now', $tz);
    $fmt = 'Y-m-d H:i:s';

    // ----- Authenticate against the database (also loads the staff name) -----
    $accountStmt = $pdo->prepare(
        'SELECT first_name, last_name, role, is_active
         FROM staff WHERE staff_id = :staff_id'
    );
    $accountStmt->execute([':staff_id' => $staffId]);
    $staff = $accountStmt->fetch(PDO::FETCH_ASSOC);

    // Nonexistent, inactive, or role no longer matches the session.
    if (!$staff || (int) $staff['is_active'] !== 1 || $staff['role'] !== $role) {
        respond(401, ['error' => 'Not authenticated']);
    }

    // Authenticated, but not allowed to use this endpoint.
    if (!in_array($staff['role'], DASHBOARD_ALLOWED_ROLES, true)) {
        respond(403, ['error' => 'Forbidden']);
    }

    // ----- Monthly summary -----
    $monthStart = $now->modify('first day of this month')->setTime(0, 0, 0);
    $monthEnd   = $monthStart->modify('+1 month');

    // DISTINCT days, so two shifts on one day count as one day present.
    $presentStmt = $pdo->prepare(
        'SELECT COUNT(DISTINCT DATE(clock_in)) FROM attendance
         WHERE staff_id = :staff_id AND clock_in >= :start AND clock_in < :end'
    );
    $presentStmt->execute([
        ':staff_id' => $staffId,
        ':start'    => $monthStart->format($fmt),
        ':end'      => $monthEnd->format($fmt),
    ]);
    $daysPresent = (int) $presentStmt->fetchColumn();

    $workingDays = 0;
    for ($d = $monthStart; $d <= $now; $d = $d->modify('+1 day')) {
        if ((int) $d->format('N') <= 5) {
            $workingDays++;
        }
    }
    $attendanceRate = $workingDays > 0
        ? min(100.0, round($daysPresent / $workingDays * 100, 1))
        : 0.0;

    // ----- This Week card -----
    $weekStart = $now->setTime(0, 0, 0)->modify('monday this week');
    $weekEnd   = $weekStart->modify('+7 days');

    $weekPresentStmt = $pdo->prepare(
        'SELECT COUNT(DISTINCT DATE(clock_in)) FROM attendance
         WHERE staff_id = :staff_id AND clock_in >= :start AND clock_in <= :end'
    );
    $weekPresentStmt->execute([
        ':staff_id' => $staffId,
        ':start'    => $weekStart->format($fmt),
        ':end'      => $now->format($fmt),
    ]);
    $weekDaysPresent = (int) $weekPresentStmt->fetchColumn();

    $weekWorkingDays = 0;
    for ($d = $weekStart; $d <= $now && $d < $weekEnd; $d = $d->modify('+1 day')) {
        if ((int) $d->format('N') <= 5) {
            $weekWorkingDays++;
        }
    }
    $weekAttendanceRate = $weekWorkingDays > 0
        ? min(100.0, round($weekDaysPresent / $weekWorkingDays * 100, 1))
        : 0.0;

    // ----- Chart: hours per day, Monday to Sunday of this week -----
    $chartStmt = $pdo->prepare(
        'SELECT clock_in, clock_out FROM attendance
         WHERE staff_id = :staff_id
           AND clock_in < :end
           AND (clock_out IS NULL OR clock_out > :start)'
    );
    $chartStmt->execute([
        ':staff_id' => $staffId,
        ':start'    => $weekStart->format($fmt),
        ':end'      => $weekEnd->format($fmt),
    ]);

    $chartHours = array_fill(0, 7, 0.0);
    $nowTs = $now->getTimestamp();
    foreach ($chartStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $inTs = (new DateTimeImmutable($row['clock_in'], $tz))->getTimestamp();

        // Effective clock-out never goes past "now" (open entries use "now").
        $outTs = $row['clock_out'] !== null
            ? min((new DateTimeImmutable($row['clock_out'], $tz))->getTimestamp(), $nowTs)
            : $nowTs;

        // Split a shift across the calendar days it covers.
        for ($i = 0; $i < 7; $i++) {
            $dayStart = $weekStart->modify("+$i days")->getTimestamp();
            $dayEnd   = $weekStart->modify('+' . ($i + 1) . ' days')->getTimestamp();
            $from = max($inTs, $dayStart);
            $to   = min($outTs, $dayEnd);
            if ($to > $from) {
                $chartHours[$i] += ($to - $from) / 3600;
            }
        }
    }

    $chart = [
        'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        'hours'  => array_map(static fn(float $h): float => round($h, 2), $chartHours),
    ];

    // ----- Shared query helpers -----
    $status  = getStaffCurrentStatus($pdo, $staffId);
    $hours   = getStaffHoursSummary($pdo, $staffId);
    $records = getRecentAttendanceRecords($pdo, $staffId);

    $recentRecords = array_map(static fn(array $r): array => [
        'record_id'    => (int) $r['record_id'],
        'clock_in'     => $r['clock_in'],
        'clock_out'    => $r['clock_out'],
        'hours'        => ($r['clock_out'] !== null && $r['hours'] !== null) ? (float) $r['hours'] : null,
        'is_corrected' => (bool) $r['is_corrected'],
        'attendance_status' => substr((string) $r['clock_in'], 11, 8) > LATE_AFTER ? 'Late' : 'Present',
        'location' => $r['location'],
    ], $records);

    respond(200, [
        'staff'           => [
            'first_name' => $staff['first_name'],
            'last_name'  => $staff['last_name'],
        ],
        'status'          => $status,
        'hours'           => [
            'today' => (float) $hours['today'],
            'week'  => (float) $hours['week'],
        ],
        'days_present'    => $daysPresent,
        'attendance_rate' => $attendanceRate,
        'week_days_present'    => $weekDaysPresent,
        'week_working_days'    => $weekWorkingDays,
        'week_attendance_rate' => $weekAttendanceRate,
        'chart'           => $chart,
        'recent_records'  => $recentRecords,
        'generated_at'    => $now->format($fmt),
    ]);
} catch (Throwable $e) {
    error_log('[employee-dashboard] ' . $e->getMessage());
    respond(500, ['error' => 'Something went wrong. Please try again.']);
}
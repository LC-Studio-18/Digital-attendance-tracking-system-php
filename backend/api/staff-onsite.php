<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/error-handler.php';
require_once __DIR__ . '/../includes/session.php';

sendNoCacheHeaders();
requireAdminApi();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    header('Allow: GET');
    sendJsonError(405, 'Method not allowed.', 'METHOD_NOT_ALLOWED');
}

// Connect to the database.
require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getDatabaseConnection();
    $pdo->exec("SET time_zone = '+02:00'");

    $timezone = new DateTimeZone('Africa/Johannesburg');
    $now = new DateTimeImmutable('now', $timezone);
    $today = $now->setTime(0, 0, 0);
    $tomorrow = $today->modify('+1 day');
    $weekStart = $today->modify('monday this week');
    $weekEnd = $weekStart->modify('+7 days');

    $sql = '
        SELECT
            s.staff_id,
            s.employee_number,
            s.first_name,
            s.last_name,
            s.department,
            a.record_id,
            a.clock_in,
            a.clock_out
        FROM staff s
        LEFT JOIN attendance a ON a.record_id = (
            SELECT a2.record_id
            FROM attendance a2
            WHERE a2.staff_id = s.staff_id
              AND (
                  a2.clock_out IS NULL
                  OR (a2.clock_in >= :today_start AND a2.clock_in < :tomorrow)
              )
            ORDER BY
                CASE WHEN a2.clock_out IS NULL THEN 1 ELSE 0 END DESC,
                a2.clock_in DESC,
                a2.record_id DESC
            LIMIT 1
        )
        WHERE s.is_active = 1
        ORDER BY s.last_name ASC, s.first_name ASC, s.staff_id ASC
    ';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'today_start' => $today->format('Y-m-d H:i:s'),
        'tomorrow' => $tomorrow->format('Y-m-d H:i:s'),
    ]);
    $staffMembers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $data = [];
    $summary = [
        'onsite' => 0,
        'offsite' => 0,
        'not_checked_in' => 0,
        'late' => 0,
    ];

    foreach ($staffMembers as $staff) {
        $clockIn = $staff['clock_in'] === null
            ? null
            : new DateTimeImmutable($staff['clock_in'], $timezone);
        $clockOut = $staff['clock_out'] === null
            ? null
            : new DateTimeImmutable($staff['clock_out'], $timezone);
        $isPreviousDay = $clockIn !== null && $clockIn < $today && $clockOut === null;

        if ($clockIn === null) {
            $status = 'not_checked_in';
        } elseif ($clockOut === null) {
            $status = $isPreviousDay ? 'away' : 'present';
        } else {
            $status = 'absent';
        }

        if ($status === 'present') {
            $summary['onsite']++;
        } elseif ($status === 'absent') {
            $summary['offsite']++;
        } elseif ($status === 'not_checked_in') {
            $summary['not_checked_in']++;
        }

        if ($clockIn !== null && $clockIn >= $today && $clockIn->format('H:i:s') > '08:00:00') {
            $summary['late']++;
        }

        $secondsOnsite = $clockIn !== null && $clockOut === null
            ? max(0, $now->getTimestamp() - $clockIn->getTimestamp())
            : null;
        $timeOnsite = $secondsOnsite === null
            ? null
            : sprintf(
                '%02d:%02d:%02d',
                intdiv($secondsOnsite, 3600),
                intdiv($secondsOnsite % 3600, 60),
                $secondsOnsite % 60
            );

        $data[] = [
            'staff_id' => (int) $staff['staff_id'],
            'name' => trim($staff['first_name'] . ' ' . $staff['last_name']),
            'employee_id' => $staff['employee_number'],
            'department' => trim((string) $staff['department']) ?: 'Unassigned',
            'clock_in' => $clockIn?->format(DateTimeInterface::ATOM),
            'clock_out' => $clockOut?->format(DateTimeInterface::ATOM),
            'time_onsite' => $timeOnsite,
            'status' => $status,
            'previous_day' => $isPreviousDay,
        ];
    }

    $activitySql = '
        SELECT name, action, event_time FROM (
            SELECT
                CONCAT_WS(" ", s.first_name, s.last_name) AS name,
                "Clocked in" AS action,
                a.clock_in AS event_time,
                a.record_id AS event_id
            FROM attendance a
            INNER JOIN staff s ON s.staff_id = a.staff_id
            WHERE s.is_active = 1
            UNION ALL
            SELECT
                CONCAT_WS(" ", s.first_name, s.last_name) AS name,
                "Clocked out" AS action,
                a.clock_out AS event_time,
                a.record_id AS event_id
            FROM attendance a
            INNER JOIN staff s ON s.staff_id = a.staff_id
            WHERE s.is_active = 1 AND a.clock_out IS NOT NULL
            UNION ALL
            SELECT
                CONCAT_WS(" ", s.first_name, s.last_name) AS name,
                "Attendance corrected" AS action,
                al.modified_at AS event_time,
                al.id AS event_id
            FROM audit_logs al
            INNER JOIN attendance a ON a.record_id = al.attendance_id
            INNER JOIN staff s ON s.staff_id = a.staff_id
        ) activity
        ORDER BY event_time DESC, event_id DESC
        LIMIT 8
    ';
    $activityRows = $pdo->query($activitySql)->fetchAll(PDO::FETCH_ASSOC);
    $activity = array_map(static function (array $row) use ($timezone): array {
        return [
            'name' => $row['name'],
            'action' => $row['action'],
            'at' => (new DateTimeImmutable($row['event_time'], $timezone))->format(DateTimeInterface::ATOM),
        ];
    }, $activityRows);

    $weekStmt = $pdo->prepare(
        'SELECT DATE(clock_in) AS attendance_date, COUNT(DISTINCT staff_id) AS count
         FROM attendance
         WHERE clock_in >= :week_start AND clock_in < :week_end
         GROUP BY DATE(clock_in)'
    );
    $weekStmt->execute([
        'week_start' => $weekStart->format('Y-m-d H:i:s'),
        'week_end' => $weekEnd->format('Y-m-d H:i:s'),
    ]);
    $weekCounts = [];
    foreach ($weekStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $weekCounts[$row['attendance_date']] = (int) $row['count'];
    }
    $week = [];
    for ($dayOffset = 0; $dayOffset < 7; $dayOffset++) {
        $date = $weekStart->modify('+' . $dayOffset . ' days');
        $dateKey = $date->format('Y-m-d');
        $week[] = [
            'day' => $date->format('D'),
            'count' => $weekCounts[$dateKey] ?? 0,
        ];
    }

    $departments = $pdo->query(
        "SELECT COALESCE(NULLIF(TRIM(department), ''), 'Unassigned') AS name, COUNT(*) AS count
         FROM staff
         WHERE is_active = 1
         GROUP BY COALESCE(NULLIF(TRIM(department), ''), 'Unassigned')
         ORDER BY name"
    )->fetchAll(PDO::FETCH_ASSOC);
    $departments = array_map(static function (array $row): array {
        return ['name' => $row['name'], 'count' => (int) $row['count']];
    }, $departments);

    $earlyStmt = $pdo->prepare(
        "SELECT
            CONCAT_WS(' ', s.first_name, s.last_name) AS name,
            COALESCE(NULLIF(TRIM(s.department), ''), 'Unassigned') AS department,
            COUNT(DISTINCT DATE(a.clock_in)) AS total_days,
            COUNT(DISTINCT CASE
                WHEN TIME(a.clock_in) < '08:00:00' THEN DATE(a.clock_in)
            END) AS early_days,
            MIN(CASE
                WHEN TIME(a.clock_in) < '08:00:00' THEN a.clock_in
            END) AS earliest
         FROM attendance a
         INNER JOIN staff s ON s.staff_id = a.staff_id
         WHERE s.is_active = 1
           AND a.clock_in >= :week_start
           AND a.clock_in < :now
         GROUP BY s.staff_id, s.first_name, s.last_name, s.department
         HAVING early_days > 0
         ORDER BY early_days DESC, earliest ASC
         LIMIT 5"
    );
    $earlyStmt->execute([
        'week_start' => $weekStart->format('Y-m-d H:i:s'),
        'now' => $now->format('Y-m-d H:i:s'),
    ]);
    $earlyRows = array_map(static function (array $row) use ($timezone): array {
        return [
            'name' => $row['name'],
            'department' => $row['department'],
            'early_days' => (int) $row['early_days'],
            'total_days' => (int) $row['total_days'],
            'earliest' => (new DateTimeImmutable($row['earliest'], $timezone))->format('H:i'),
        ];
    }, $earlyStmt->fetchAll(PDO::FETCH_ASSOC));
    $early = [
        'rows' => $earlyRows,
        'week_label' => $weekStart->format('j M') . ' - ' . $now->format('j M'),
        'threshold' => '08:00',
    ];

    echo json_encode([
        'success' => true,
        'total_count' => $summary['onsite'],
        'summary' => $summary,
        'data' => $data,
        'activity' => $activity,
        'week' => $week,
        'departments' => $departments,
        'early' => $early,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    // Log the actual error on the server, not in the browser response.
    error_log('Staff onsite API error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to retrieve staff attendance information.'
    ]);
}

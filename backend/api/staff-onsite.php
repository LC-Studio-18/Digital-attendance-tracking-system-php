<?php

declare(strict_types=1);

session_start();

header('Content-Type: application/json; charset=utf-8');

// Only admins may access this API.
if (
    empty($_SESSION['staff_id']) ||
    empty($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Authentication required.'
    ]);

    exit;
}

// Connect to the database.
require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getDatabaseConnection();

    // Use South African Standard Time.
    $pdo->exec("SET time_zone = '+02:00'");

    /*
     * Find active staff members who have an open attendance record.
     *
     * An open record means:
     * clock_in has a value
     * clock_out IS NULL
     *
     * The subquery selects the latest open attendance record
     * for each staff member.
     */
    $sql = "
        SELECT
            s.staff_id,
            s.employee_number,
            s.first_name,
            s.last_name,
            d.department_name,
            a.record_id,
            a.clock_in

        FROM staff s

        INNER JOIN attendance a
            ON a.record_id = (
                SELECT a2.record_id
                FROM attendance a2
                WHERE a2.staff_id = s.staff_id
                  AND a2.clock_out IS NULL
                ORDER BY a2.clock_in DESC, a2.record_id DESC
                LIMIT 1
            )

        LEFT JOIN departments d
            ON d.department_id = s.department_id

        WHERE s.is_active = 1

        ORDER BY a.clock_in ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $staffMembers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $now = new DateTimeImmutable('now', new DateTimeZone('Africa/Johannesburg'));

    $data = [];

    foreach ($staffMembers as $staff) {
        $clockIn = new DateTimeImmutable(
            $staff['clock_in'],
            new DateTimeZone('Africa/Johannesburg')
        );

        // Calculate how long the employee has been onsite.
        $seconds = max(0, $now->getTimestamp() - $clockIn->getTimestamp());

        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $remainingSeconds = $seconds % 60;

        $timeOnsite = sprintf(
            '%02d:%02d:%02d',
            $hours,
            $minutes,
            $remainingSeconds
        );

        // Check whether the open attendance record started yesterday
        // or on an earlier date.
        $isPreviousDay = $clockIn->format('Y-m-d') !== $now->format('Y-m-d');

        $data[] = [
            'staff_id' => (int) $staff['staff_id'],
            'name' => $staff['first_name'] . ' ' . $staff['last_name'],
            'employee_id' => $staff['employee_number'],
            'department' => $staff['department_name'] ?? 'Unassigned',
            'clock_in' => $clockIn->format('Y-m-d H:i:s'),
            'time_onsite' => $timeOnsite,
            'status' => 'present',
            'is_previous_day' => $isPreviousDay
        ];
    }

    echo json_encode([
        'success' => true,
        'total_count' => count($data),
        'data' => $data
    ]);

} catch (Throwable $e) {

    // Log the actual error on the server, not in the browser response.
    error_log('Staff onsite API error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to retrieve staff attendance information.'
    ]);
}

<?php

declare(strict_types=1);

// Load the database, session and attendance history service.
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/error-handler.php';
require_once __DIR__ . '/../../services/attendanceHistoryService.php';

header('Content-Type: application/json; charset=utf-8');
sendNoCacheHeaders();

// Start the existing application session.
startSession();

// Check whether the user is logged in.
requireAdminApi();

// Only allow GET requests.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    sendJsonError(405, 'Method not allowed.', 'METHOD_NOT_ALLOWED');
}

try {
    $pdo = getDatabaseConnection();

    $filters = [
        'date_from' => $_GET['date_from'] ?? '',
        'date_to' => $_GET['date_to'] ?? '',
        'employee' => $_GET['employee'] ?? '',
        'department' => $_GET['department'] ?? '',
        'status' => $_GET['status'] ?? '',
        'clock_in_time' => $_GET['clock_in_time'] ?? '',
        'clock_out_time' => $_GET['clock_out_time'] ?? '',
    ];

    $page = filter_var(
        $_GET['page'] ?? '1',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($page === false) {
        sendJsonError(400, 'Page must be a positive integer.', 'INVALID_PAGE');
    }

    $result = getAttendanceHistory($pdo, $filters, $page);

    // Include the five most recent attendance activity events.
    $result['recent_activity'] = getRecentAttendanceActivity($pdo);
    $onsite = (int) $pdo->query(
        "SELECT COUNT(DISTINCT s.staff_id)
         FROM staff s
         INNER JOIN attendance a ON a.staff_id = s.staff_id
         WHERE s.is_active = 1 AND a.clock_out IS NULL"
    )->fetchColumn();
    $allStaff = (int) $pdo->query(
        'SELECT COUNT(*) FROM staff WHERE is_active = 1'
    )->fetchColumn();
    $result['summary'] = [
        'onsite' => $onsite,
        'all_staff' => $allStaff,
        'offsite' => max(0, $allStaff - $onsite),
    ];

    sendJsonSuccess(200, 'Attendance history retrieved successfully.', 'ATTENDANCE_HISTORY_SUCCESS', $result);

} catch (InvalidArgumentException $exception) {
    sendJsonError(400, $exception->getMessage(), 'INVALID_FILTER');

} catch (Throwable $exception) {
    error_log('Attendance history failed: ' . $exception->getMessage());
    sendJsonError(500, 'An unexpected server error occurred.', 'INTERNAL_SERVER_ERROR');
}


<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/AttendanceModel.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/error-handler.php';

// Clock-in status only accepts GET requests.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendJsonError(
        405,
        'Only GET requests are allowed.',
        'METHOD_NOT_ALLOWED'
    );
}

// Verify that the employee is authenticated.
requireLogin();

// Get the authenticated employee's ID from the session.
$staffId = (int) $_SESSION['staff_id'];

// Retrieve the employee's active attendance record.
$model = new AttendanceModel(getDatabaseConnection());
$activeSession = $model->getActiveSession($staffId);

// Return the employee's current attendance status.
sendJsonSuccess(
    200,
    'Attendance status retrieved successfully.',
    'ATTENDANCE_STATUS_RETRIEVED',
    [
        'status' => $activeSession !== null ? 'IN' : 'OUT',
        'attendance' => $activeSession
    ]
);

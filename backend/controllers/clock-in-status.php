<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/AttendanceModel.php';
require_once __DIR__ . '/../includes/functions.php';



function respond(int $status, array $body): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($body);
    exit;
}

// Clock-in status only accepts GET requests.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    respond(405, [
        'success' => false,
        'error' => [
            'code' => 'METHOD_NOT_ALLOWED',
            'message' => 'Only GET requests are allowed.'
        ]
    ]);
}

requireLogin();

// Get the authenticated employee's ID from the session.
$staffId = (int) $_SESSION['staff_id'];

// Retrieve the employee's active attendance record.
$model = new AttendanceModel(getDatabaseConnection());
$activeSession = $model->getActiveSession($staffId);

// Return the employee's current status.
respond(200, [
    'success' => true,
    'data' => [
        'status' => $activeSession !== null ? 'IN' : 'OUT',
        'attendance' => $activeSession
    ]
]);

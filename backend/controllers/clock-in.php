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

// Clock-in only accepts POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, [
        'success' => false,
        'error' => [
            'code' => 'METHOD_NOT_ALLOWED',
            'message' => 'Only POST requests are allowed.'
        ]
    ]);
}

// Use the shared authentication check
requireLogin();

// Get the authenticated employee's ID from the session
$staffId = (int) $_SESSION['staff_id'];

// The server decides the clock-in time, never the client.
$now = new DateTimeImmutable('now', new DateTimeZone('Africa/Johannesburg'));

$record = (new AttendanceModel(getDatabaseConnection()))->clockIn($staffId, $now);

// An active session already exists.
if ($record === null) {
    respond(409, [
        'success' => false,
        'error' => [
            'code' => 'ALREADY_CLOCKED_IN',
            'message' => 'You already have an active clock-in session.'
        ]
    ]);
}

respond(201, ['success' => true, 'data' => $record]);


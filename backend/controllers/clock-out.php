<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/AttendanceModel.php';

function respond(int $status, array $body): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($body);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respond(405, ['success' => false, 'error' => ['code' => 'METHOD_NOT_ALLOWED', 'message' => 'Use POST to clock out.']]);
}

// Shared login check (S2-05 / S2-06): starts the session and returns 401 if not logged in.
requireLogin();
$staffId = (int) $_SESSION['staff_id'];

// The server decides the clock-out time, never the client.
$now = new DateTimeImmutable('now', new DateTimeZone('Africa/Johannesburg'));
$record = (new AttendanceModel(getDatabaseConnection()))->clockOut($staffId, $now);

// No open session: never clocked in, or already clocked out (duplicate request).
if ($record === null) {
    respond(409, ['success' => false, 'error' => ['code' => 'NO_ACTIVE_SESSION', 'message' => 'You have no active clock-in session to clock out of.']]);
}

respond(200, ['success' => true, 'data' => $record]);
<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../includes/session.php';
require_once __DIR__ . '/../../../includes/response.php';
require_once __DIR__ . '/../../../includes/functions.php';
require_once __DIR__ . '/../../../config/database.php';

requireAdminApi();

// This endpoint changes account status, so accept POST requests only.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(405, false, 'Method not allowed.');
}

// Reject requests with a missing or invalid CSRF token.
if (!validateCsrfToken()) {
    sendJsonResponse(403, false, 'Invalid or missing CSRF token.');
}

// Read and validate the staff ID submitted by the administrator.
$staffId = filter_input(INPUT_POST, 'staff_id', FILTER_VALIDATE_INT);

if (!is_int($staffId) || $staffId <= 0) {
    sendJsonResponse(400, false, 'A valid staff_id is required.');
}

$pdo = getDatabaseConnection();

// Confirm the staff record exists before attempting to deactivate it.
$check = $pdo->prepare(
    'SELECT staff_id FROM staff WHERE staff_id = ?'
);
$check->execute([$staffId]);

if (!$check->fetch()) {
    sendJsonResponse(404, false, 'Staff member not found.');
}

// Mark the account inactive; the staff record and its attendance history remain stored.
$stmt = $pdo->prepare(
    'UPDATE staff SET is_active = 0 WHERE staff_id = ?'
);
$stmt->execute([$staffId]);

// Tell the client the account was successfully deactivated.
sendJsonResponse(200, true, 'Staff member deactivated.');

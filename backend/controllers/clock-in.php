<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/AttendanceModel.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/error-handler.php';
require_once __DIR__ . '/../includes/IdempotencyService.php';
require_once __DIR__ . '/../includes/location-payload.php';

// Clock-in only accepts POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    sendJsonError(
        405,
        'Only POST requests are allowed.',
        'METHOD_NOT_ALLOWED'
    );
}

// Verify that the employee is authenticated.
requireLogin();

if (!validateCsrfToken()) {
    sendJsonError(403, 'Invalid or missing CSRF token.', 'CSRF_INVALID');
}

// Get the authenticated employee's ID from the session.
$staffId = (int) $_SESSION['staff_id'];

// Read the JSON request body.
$input = json_decode(file_get_contents('php://input'), true);

// Extract the request token.
$requestToken = is_array($input) && isset($input['request_token'])
    && is_string($input['request_token'])
        ? $input['request_token']
        : null;
// Validate the location fields (422 on bad data). Standard sign-in is 'MANUAL'.
$location = parseLocationPayload($input, 'MANUAL');
// Connect to the database.
$pdo = getDatabaseConnection();

// Initialize the idempotency service.
$idempotency = new IdempotencyService($pdo);

// Check whether this request token has already been processed.
$tokenCheck = $idempotency->inspectToken($staffId, $requestToken);

// Return the original record if this is a retry.
if ($tokenCheck['status'] === 'replay') {
    sendIdempotencyResponse([
        'ok' => true,
        'replayed' => true,
        'record' => $tokenCheck['record'],
        'code' => 'CLOCK_ALREADY_RECORDED',
        'message' => 'Attendance already recorded for this request.'
    ]);
}

// Handle invalid tokens and tokens belonging to another employee.
if (
    $tokenCheck['status'] === 'invalid' ||
    $tokenCheck['status'] === 'mismatch'
) {
    sendIdempotencyResponse([
        'ok' => false,
        'replayed' => false,
        'record' => null,
        'code' => $tokenCheck['code'],
        'message' => $tokenCheck['message']
    ]);
}

// Check whether the employee already has an active session.
$model = new AttendanceModel($pdo);
$activeSession = $model->getActiveSession($staffId);

if ($activeSession !== null) {
     // The open session may come from a simultaneous copy of THIS request
    // that saved after our first token check, so check the token again.
    $again = $idempotency->inspectToken($staffId, $requestToken);

    if ($again['status'] === 'replay') {
        sendIdempotencyResponse([
            'ok' => true,
            'replayed' => true,
            'record' => $again['record'],
            'code' => 'CLOCK_ALREADY_RECORDED',
            'message' => 'Attendance already recorded for this request.'
        ]);
    }

    sendJsonError(
        409,
        'You already have an active clock-in session.',
        'ALREADY_CLOCKED_IN'
    );
}

// The server determines the clock-in time.
$now = new DateTimeImmutable(
    'now',
    new DateTimeZone('Africa/Johannesburg')
);

// Create the attendance record using the idempotency service.
$result = $idempotency->createAttendanceWithToken(
    $staffId,
    $requestToken,
    $now->format('Y-m-d H:i:s')
);

// If two requests race, the database's one-open-session index rejects the
// loser's insert. IdempotencyService reports that as a generic REQUEST_FAILED,
// so confirm whether the user is now clocked in and answer with the agreed 409.
if (
    ($result['ok'] ?? false) !== true
    && ($result['code'] ?? '') === 'REQUEST_FAILED'
    && $model->getActiveSession($staffId) !== null
) {
    sendJsonError(
        409,
        'You already have an active clock-in session.',
        'ALREADY_CLOCKED_IN'
    );
}

// Save the location on a brand-new clock-in (not on a replay).
if (($result['ok'] ?? false) === true && ($result['replayed'] ?? false) === false) {
    saveAttendanceLocation($pdo, (int) ($result['record']['record_id'] ?? 0), $location, 'in', 'MANUAL');
}

// Return the standard API response.
sendIdempotencyResponse($result);

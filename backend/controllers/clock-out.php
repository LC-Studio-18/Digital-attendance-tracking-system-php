<?php

declare(strict_types=1);

// S2-13B standard JSON responses. Loaded first so uncaught errors also return JSON.
require_once __DIR__ . '/../includes/error-handler.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/AttendanceModel.php';
require_once __DIR__ . '/../includes/location-payload.php';
/**
 * Answers a request whose token has already closed a session, then exits.
 * The owner gets the original result again; anyone else is rejected.
 */
function respondToUsedToken(array $record, int $staffId): never
{
    if ($record['staff_id'] !== $staffId) {
        sendJsonError(403, 'This request token cannot be used for your account.', 'TOKEN_USER_MISMATCH');
    }

    unset($record['staff_id']);
    sendJsonSuccess(200, 'Attendance already recorded for this request.', 'CLOCK_ALREADY_RECORDED', ['record' => $record]);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    sendJsonError(405, 'Use POST to clock out.', 'METHOD_NOT_ALLOWED');
}

// Shared login check (S2-05 / S2-06): starts the session and returns 401 if not logged in.
requireLogin();

if (!validateCsrfToken()) {
    sendJsonError(403, 'Invalid or missing CSRF token.', 'CSRF_INVALID');
}
$staffId = (int) $_SESSION['staff_id'];

// request_token arrives in the JSON body (S2-13B). Same rules as IdempotencyService.
$body = json_decode((string) file_get_contents('php://input'), true);
$token = is_array($body) && is_string($body['request_token'] ?? null) ? trim($body['request_token']) : '';

if ($token === '' || strlen($token) > 64) {
    sendJsonError(400, 'A valid request token is required.', 'INVALID_REQUEST_TOKEN');
}

// Validate the location fields (422 on bad data).
$location = parseLocationPayload($body);

$model = new AttendanceModel(getDatabaseConnection());

// A retry of a clock-out that was already saved.
$used = $model->findByClockOutToken($token);
if ($used !== null) {
    respondToUsedToken($used, $staffId);
}

try {
    // The server decides the clock-out time, never the client.
    $now = new DateTimeImmutable('now', new DateTimeZone('Africa/Johannesburg'));
    $record = $model->clockOut($staffId, $now, $token);
} catch (PDOException $e) {
    // 23000: the token was saved by another request at the same moment.
    if ((string) $e->getCode() !== '23000') {
        throw $e;
    }
    $record = null;
}

if ($record === null) {
    // A simultaneous retry with the same token may have closed the session first.
    $used = $model->findByClockOutToken($token);
    if ($used !== null) {
        respondToUsedToken($used, $staffId);
    }

    // No open session: never clocked in, or already clocked out.
    sendJsonError(409, 'You have no active clock-in session to clock out of.', 'NO_ACTIVE_SESSION');
}

// Save the check-out location on the record that was just closed.
saveAttendanceLocation(getDatabaseConnection(), (int) $record['record_id'], $location, 'out');


sendJsonSuccess(200, 'Clock-out recorded.', 'CLOCK_OUT_RECORDED', ['record' => $record]);
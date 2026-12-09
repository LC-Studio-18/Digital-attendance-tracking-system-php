<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/audit-logger.php';
require_once __DIR__ . '/../../includes/attendance-functions.php';

header('Content-Type: application/json; charset=utf-8');
sendNoCacheHeaders();

// Only POST requests are allowed.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'message' => 'Method not allowed. Use POST.'
    ]);
    exit;
}

// Existing authentication handles 401 and 403 responses.
requireAdmin();

if (!validateCsrfToken()) {
    sendCorrectionResponse(403, [
        'status' => 'error',
        'code' => 'CSRF_INVALID',
        'message' => 'Invalid or missing CSRF token.'
    ]);
}

function sendCorrectionResponse(int $statusCode, array $response): void
{
    http_response_code($statusCode);
    echo json_encode($response);
    exit;
}

function validateCorrectionDateTime(string $value): bool
{
    $dateTime = DateTime::createFromFormat('!Y-m-d H:i:s', $value);
    $errors = DateTime::getLastErrors();

    return $dateTime !== false
        && ($errors === false || (
            $errors['warning_count'] === 0 &&
            $errors['error_count'] === 0
        ))
        && $dateTime->format('Y-m-d H:i:s') === $value;
}

// Read JSON request.
$input = json_decode(file_get_contents('php://input') ?: '', true);

if (!is_array($input)) {
    sendCorrectionResponse(400, [
        'status' => 'error',
        'message' => 'Invalid JSON payload.'
    ]);
}

// Validate record ID.
$recordIdValue = $input['record_id'] ?? null;

if (
    !(is_int($recordIdValue) || (is_string($recordIdValue) && ctype_digit($recordIdValue))) ||
    (int) $recordIdValue <= 0
) {
    sendCorrectionResponse(400, [
        'status' => 'error',
        'message' => 'A valid record_id is required.'
    ]);
}

$recordId = (int) $recordIdValue;

// Validate required clock-in value.
$newClockIn = $input['new_clock_in'] ?? null;

if (!is_string($newClockIn) || !validateCorrectionDateTime($newClockIn)) {
    sendCorrectionResponse(400, [
        'status' => 'error',
        'message' => 'Clock-in must use YYYY-MM-DD HH:MM:SS format.'
    ]);
}

// Clock-out may be blank, which means SQL NULL.
$newClockOutInput = $input['new_clock_out'] ?? '';

if (!is_string($newClockOutInput)) {
    sendCorrectionResponse(400, [
        'status' => 'error',
        'message' => 'Invalid clock-out value.'
    ]);
}

$newClockOutInput = trim($newClockOutInput);

$newClockOut = $newClockOutInput === ''
    ? null
    : $newClockOutInput;

if ($newClockOut !== null && !validateCorrectionDateTime($newClockOut)) {
    sendCorrectionResponse(400, [
        'status' => 'error',
        'message' => 'Clock-out must use YYYY-MM-DD HH:MM:SS format or be blank.'
    ]);
}

// Validate reason.
$reason = $input['reason'] ?? null;

if (!is_string($reason) || trim($reason) === '') {
    sendCorrectionResponse(400, [
        'status' => 'error',
        'message' => 'A reason for the correction is required.'
    ]);
}

$reason = trim($reason);

if ((function_exists('mb_strlen') ? mb_strlen($reason, 'UTF-8') : strlen($reason)) > 255) {
    sendCorrectionResponse(400, [
        'status' => 'error',
        'message' => 'The reason cannot exceed 255 characters.'
    ]);
}

// Reject corrections dated in the future.
$now = date('Y-m-d H:i:s');
if ($newClockIn > $now || ($newClockOut !== null && $newClockOut > $now)) {
    sendCorrectionResponse(400, [
        'status' => 'error',
        'message' => 'Corrections cannot be dated in the future.'
    ]);
}

// Check clock-out is not earlier than clock-in.
if ($newClockOut !== null && $newClockOut < $newClockIn) {
    sendCorrectionResponse(400, [
        'status' => 'error',
        'message' => 'Clock-out cannot be earlier than clock-in.'
    ]);
}

$pdo = getDatabaseConnection();

try {
    $pdo->beginTransaction();

    // Fetch the original record before changing it.
    $oldRecord = getOldAttendanceTimes($pdo, $recordId);

    if ($oldRecord === null) {
        $pdo->rollBack();

        sendCorrectionResponse(404, [
            'status' => 'error',
            'message' => 'Attendance record not found.'
        ]);
    }

    $oldClockIn = $oldRecord['clock_in'];
    $oldClockOut = $oldRecord['clock_out'];

    // Reject corrections that do not actually change anything.
    if (
        $oldClockIn === $newClockIn &&
        $oldClockOut === $newClockOut
    ) {
        $pdo->rollBack();

        sendCorrectionResponse(400, [
            'status' => 'error',
            'message' => 'The new attendance times are the same as the existing times.'
        ]);
    }

    // Update the attendance record.
    $updatedRows = updateAttendanceTimes(
        $pdo,
        $recordId,
        $newClockIn,
        $newClockOut
    );

    if ($updatedRows !== 1) {
        throw new RuntimeException('Expected exactly one attendance record to be updated.');
    }

    // Confirm exactly one attendance row was changed.
    $check = getOldAttendanceTimes($pdo, $recordId);

    if (
        $check === null ||
        $check['clock_in'] !== $newClockIn ||
        $check['clock_out'] !== $newClockOut
    ) {
        throw new RuntimeException('Attendance update verification failed.');
    }

    // Use the logged-in administrator's staff ID.
    $changedBy = (int) $_SESSION['staff_id'];

    // Insert the audit record in the same transaction.
    $logged = insertAuditLog(
        $pdo,
        $recordId,
        $changedBy,
        $oldClockIn,
        $oldClockOut,
        $newClockIn,
        $newClockOut,
        $reason
    );

    if (!$logged) {
        throw new RuntimeException('Audit log insert failed.');
    }

    // Save both changes together.
    $pdo->commit();

    sendCorrectionResponse(200, [
        'status' => 'success',
        'message' => 'Attendance corrected and audit log saved.',
        'record_id' => $recordId,
        'new_clock_in' => $newClockIn,
        'new_clock_out' => $newClockOut
    ]);

} catch (Throwable $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Attendance correction failed: ' . $error->getMessage());

    sendCorrectionResponse(500, [
        'status' => 'error',
        'message' => 'An internal server error occurred while correcting attendance.'
    ]);
}

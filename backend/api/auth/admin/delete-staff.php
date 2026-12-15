<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../includes/session.php';
sendNoCacheHeaders();
require_once __DIR__ . '/../../../includes/response.php';
require_once __DIR__ . '/../../../includes/functions.php';
require_once __DIR__ . '/../../../config/database.php';

requireAdminApi();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    sendJsonResponse(405, false, 'Method not allowed.');
}

if (!validateCsrfToken()) {
    sendJsonResponse(403, false, 'Invalid or missing CSRF token.');
}

$contentType = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]));
if ($contentType !== 'application/json') {
    sendJsonResponse(400, false, 'A JSON request body is required.');
}

$pdo = null;
try {
    $data = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $exception) {
    sendJsonResponse(400, false, 'Malformed JSON request body.');
}

$staffId = is_array($data) ? ($data['staff_id'] ?? null) : null;
if (!(is_int($staffId) || (is_string($staffId) && ctype_digit($staffId)))) {
    sendJsonResponse(400, false, 'A valid staff_id is required.');
}

$staffId = filter_var($staffId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($staffId === false) {
    sendJsonResponse(400, false, 'A valid staff_id is required.');
}

if ((string) $staffId === (string) $_SESSION['staff_id']) {
    sendJsonResponse(400, false, 'You cannot delete your own account.');
}

try {
    $pdo = getDatabaseConnection();
    $pdo->beginTransaction();

    $check = $pdo->prepare(
        'SELECT staff_id, is_active
         FROM staff
         WHERE staff_id = :staff_id
         LIMIT 1
         FOR UPDATE'
    );
    $check->execute([':staff_id' => $staffId]);
    $staff = $check->fetch(PDO::FETCH_ASSOC);

    if (!$staff) {
        $pdo->rollBack();
        sendJsonResponse(404, false, 'Staff member not found.');
    }

    if ((int) $staff['is_active'] !== 0) {
        $pdo->rollBack();
        sendJsonResponse(409, false, 'Deactivate the account before deleting it.');
    }

    $references = $pdo->prepare(
        'SELECT
            EXISTS(SELECT 1 FROM attendance WHERE staff_id = :attendance_staff_id) AS attendance_count,
            EXISTS(SELECT 1 FROM audit_logs WHERE admin_id = :audit_staff_id) AS audit_count,
            EXISTS(SELECT 1 FROM password_reset_tokens WHERE staff_id = :token_staff_id) AS token_count'
    );
    $references->execute([
        ':attendance_staff_id' => $staffId,
        ':audit_staff_id' => $staffId,
        ':token_staff_id' => $staffId,
    ]);
    $referenceCounts = $references->fetch(PDO::FETCH_ASSOC);

    if (
        (int) $referenceCounts['attendance_count'] > 0
        || (int) $referenceCounts['audit_count'] > 0
    ) {
        $pdo->rollBack();
        sendJsonResponse(
            409,
            false,
            'This account has attendance or audit history and cannot be deleted.'
        );
    }

    $pdo->prepare('DELETE FROM password_reset_tokens WHERE staff_id = :staff_id')
        ->execute([':staff_id' => $staffId]);
    $delete = $pdo->prepare('DELETE FROM staff WHERE staff_id = :staff_id AND is_active = 0');
    $delete->execute([':staff_id' => $staffId]);

    if ($delete->rowCount() !== 1) {
        $pdo->rollBack();
        sendJsonResponse(409, false, 'Account status changed. Please refresh and try again.');
    }

    $pdo->commit();
    sendJsonResponse(200, true, 'Staff account deleted.', ['staff_id' => $staffId]);
} catch (Throwable $exception) {
    if ($pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Staff deletion failed.');
    sendJsonResponse(500, false, 'Unable to delete staff account.');
}

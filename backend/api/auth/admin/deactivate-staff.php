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
if ($contentType === 'application/json') {
    try {
        $data = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        sendJsonResponse(400, false, 'Malformed JSON request body.');
    }

    if (!is_array($data) || array_is_list($data)) {
        sendJsonResponse(400, false, 'A JSON object is required.');
    }
    $staffId = $data['staff_id'] ?? null;
} elseif (in_array($contentType, ['application/x-www-form-urlencoded', 'multipart/form-data'], true)) {
    $staffId = $_POST['staff_id'] ?? null;
} else {
    sendJsonResponse(400, false, 'A valid request body is required.');
}

if (!(is_int($staffId) || (is_string($staffId) && ctype_digit($staffId)))) {
    sendJsonResponse(400, false, 'A valid staff_id is required.');
}

$staffId = filter_var($staffId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($staffId === false) {
    sendJsonResponse(400, false, 'A valid staff_id is required.');
}

if ((string) $staffId === (string) $_SESSION['staff_id']) {
    sendJsonResponse(400, false, 'You cannot deactivate your own account.');
}

try {
    $pdo = getDatabaseConnection();
    $check = $pdo->prepare('SELECT is_active FROM staff WHERE staff_id = :staff_id LIMIT 1');
    $check->execute([':staff_id' => $staffId]);
    $staff = $check->fetch(PDO::FETCH_ASSOC);

    if (!$staff) {
        sendJsonResponse(404, false, 'Staff member not found.');
    }

    if ((int) $staff['is_active'] !== 1) {
        sendJsonResponse(409, false, 'Staff member is already inactive.');
    }

    $deactivate = $pdo->prepare(
        'UPDATE staff SET is_active = 0 WHERE staff_id = :staff_id AND is_active = 1'
    );
    $deactivate->execute([':staff_id' => $staffId]);

    if ($deactivate->rowCount() !== 1) {
        sendJsonResponse(409, false, 'Staff member is already inactive.');
    }

    sendJsonResponse(200, true, 'Staff member deactivated.');
} catch (Throwable $exception) {
    error_log('Staff deactivation failed.');
    sendJsonResponse(500, false, 'Unable to deactivate staff member.');
}

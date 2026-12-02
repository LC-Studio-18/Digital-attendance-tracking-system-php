<?php

declare(strict_types=1);

/**
 * POST /api/qr-clock-in
 *
 * QR check-in endpoint. This file is deliberately thin: authentication,
 * idempotency, duplicate-shift protection and persistence are delegated to the
 * shared team components, and the decision logic lives in the QR service so it
 * can be unit tested without a database.
 *
 * Integrates:
 *  - S2-06  Team 1  session.php + $_SESSION['staff_id']
 *  - S2-08B Ticket 8 AttendanceModel::clockIn() / getActiveSession()
 *  - S2-13B Team 6  IdempotencyService + response envelope helpers
 *  - S2-11B Ticket 11 QR token validation and flow orchestration
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/error-handler.php';
require_once __DIR__ . '/../../includes/IdempotencyService.php';
require_once __DIR__ . '/../../models/AttendanceModel.php';
require_once __DIR__ . '/../../services/qr-clock-in-service.php';

// The front controller may already have a session; startSession() is a no-op
// when one is active, so this also works when the file is hit directly.
startSession();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    sendJsonError(405, 'Only POST requests are allowed.', 'METHOD_NOT_ALLOWED');
}

// S2-06: the session is the only source of identity. Client-supplied ids are
// ignored on purpose.
$getCurrentUserId = static function (): ?int {
    if (!isset($_SESSION['staff_id']) || !is_numeric($_SESSION['staff_id'])) {
        return null;
    }

    $staffId = (int) $_SESSION['staff_id'];

    return $staffId > 0 ? $staffId : null;
};

$rawInput = file_get_contents('php://input');
$decoded = is_string($rawInput) && $rawInput !== '' ? json_decode($rawInput, true) : [];

$qrToken = '';
if (is_array($decoded) && isset($decoded['qrToken']) && is_string($decoded['qrToken'])) {
    $qrToken = $decoded['qrToken'];
} elseif (isset($_POST['qrToken']) && is_string($_POST['qrToken'])) {
    $qrToken = $_POST['qrToken'];
}

$requestToken = '';
if (is_array($decoded) && isset($decoded['request_token']) && is_string($decoded['request_token'])) {
    $requestToken = $decoded['request_token'];
} elseif (isset($_POST['request_token']) && is_string($_POST['request_token'])) {
    $requestToken = $_POST['request_token'];
}

$pdo = getDatabaseConnection();
$idempotency = new IdempotencyService($pdo);
$attendance = new AttendanceModel($pdo);

$findToken = static function (string $token) use ($pdo): ?array {
    $stmt = $pdo->prepare(
        'SELECT token, site_id, qr_code_id, is_active, expires_at_utc
         FROM qr_tokens
         WHERE token = :token
         LIMIT 1'
    );
    $stmt->execute([':token' => $token]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row !== false ? $row : null;
};

$inspectRequestToken = static function (int $userId, string $token) use ($idempotency): array {
    return $idempotency->inspectToken($userId, $token);
};

// S2-08B/S2-10B: AttendanceModel owns the active-shift lookup and clock-in.
$hasActiveSession = static function (int $userId) use ($attendance): bool {
    return $attendance->getActiveSession($userId) !== null;
};

$createAttendance = static function (int $userId, array $qrMetadata) use ($attendance): ?array {
    return $attendance->clockIn($userId);
};

// Team 6 stores the idempotency key on the attendance row. AttendanceModel
// intentionally keeps its own insert small, so the endpoint adds the token to
// the record it just created. This is the only write not owned by a teammate.
$bindRequestToken = static function (int $recordId, string $token) use ($pdo): bool {
    $stmt = $pdo->prepare(
        'UPDATE attendance
         SET request_token = :request_token
         WHERE record_id = :record_id'
    );
    $stmt->execute([
        ':request_token' => $token,
        ':record_id' => $recordId,
    ]);

    return $stmt->rowCount() > 0;
};

$result = processQrClockIn(
    $qrToken,
    $requestToken,
    $getCurrentUserId,
    $inspectRequestToken,
    $findToken,
    $hasActiveSession,
    $createAttendance,
    $bindRequestToken
);

// A replay/invalid/mismatch result is already shaped for the S2-13B helper,
// which maps it to 200/400/403 without exposing internals.
if (isset($result['idempotency']) && is_array($result['idempotency'])) {
    sendIdempotencyResponse($result['idempotency']);
}

$body = $result['body'] ?? [];

if (($body['status'] ?? 'error') === 'success') {
    sendJsonSuccess(
        (int) $result['status'],
        (string) ($body['message'] ?? 'You have been clocked in successfully.'),
        (string) ($body['code'] ?? 'CLOCKED_IN'),
        is_array($body['data'] ?? null) ? $body['data'] : []
    );
}

sendJsonError(
    (int) $result['status'],
    (string) ($body['message'] ?? 'Unable to process your request right now. Please try again.'),
    (string) ($body['code'] ?? 'REQUEST_FAILED')
);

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
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/location-payload.php';

// The front controller may already have a session; startSession() is a no-op
// when one is active, so this also works when the file is hit directly.
startSession();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    sendJsonError(405, 'Only POST requests are allowed.', 'METHOD_NOT_ALLOWED');
}

requireLogin(static function (string $reason): void {
    sendJsonError(
        $reason === 'forbidden' ? 403 : 401,
        $reason === 'forbidden'
            ? 'Your account is not permitted to access this resource.'
            : 'You must be logged in to access this resource.',
        $reason === 'forbidden' ? 'FORBIDDEN' : 'UNAUTHENTICATED'
    );
});

if (!validateCsrfToken()) {
    sendJsonError(403, 'Invalid or missing CSRF token.', 'CSRF_INVALID');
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

// Read the JSON body first because fetch() sends application/json. The $_POST
// fallback keeps a normal HTML form (and the test harness) working without any
// change to how the request is submitted.
$rawInput = file_get_contents('php://input');
$decoded = is_string($rawInput) && $rawInput !== '' ? json_decode($rawInput, true) : [];

// Missing or non-string values stay as '' so the service can turn them into the
// proper INVALID_QR / INVALID_REQUEST_TOKEN response instead of crashing.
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

// Validate the location fields (422 on bad data). Skipped when not logged in so
// the existing 401 still wins. QR sign-in is tagged 'QR'.
$location = $getCurrentUserId() === null ? null : parseLocationPayload($decoded, 'QR');


// The shared services all need the same PDO handle, so create it once and pass
// it into the closures below rather than opening extra connections.
$pdo = getDatabaseConnection();
$idempotency = new IdempotencyService($pdo);
$attendance = new AttendanceModel($pdo);

// S2-11B: look the token up exactly as issued by qr-token-service.php. The
// service already knows how to interpret these columns (active + expiry).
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

// S2-13B: the service only needs the status/record, so this adapter keeps the
// IdempotencyService API hidden from the QR decision logic.
$inspectRequestToken = static function (int $userId, string $token) use ($idempotency): array {
    return $idempotency->inspectToken($userId, $token);
};

// S2-08B/S2-10B: AttendanceModel owns the active-shift lookup and clock-in.
// getActiveSession() gives the friendly 409 before any insert is attempted.
$hasActiveSession = static function (int $userId) use ($attendance): bool {
    return $attendance->getActiveSession($userId) !== null;
};

// The QR metadata is intentionally not passed to clockIn(): Ticket 8's shared
// schema has no site_id/qr_code_id/method columns. The service still returns it
// in the response for the UI/audit trail.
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

    // rowCount() is 1 for a real update; 0 means the row vanished, which the
    // service reports as REQUEST_FAILED instead of claiming a false success.
    return $stmt->rowCount() > 0;
};

// One call runs the full ordered flow: auth -> request token -> QR -> active
// shift -> persist -> bind. The return value is already shaped for the helpers.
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

// Tag the new row as 'QR' and save its location (fresh 201 only, never a replay).
if ($location !== null && (int) ($result['status'] ?? 0) === 201) {
    saveAttendanceLocation($pdo, (int) ($result['body']['data']['record']['record_id'] ?? 0), $location, 'in', 'QR');
}


// A replay/invalid/mismatch result is already shaped for the S2-13B helper,
// which maps it to 200/400/403 without exposing internals. The helper exits.
if (isset($result['idempotency']) && is_array($result['idempotency'])) {
    sendIdempotencyResponse($result['idempotency']);
}

// Everything else is a fresh QR decision. Success uses the shared envelope so
// the browser always sees { status, message, code, data }.
$body = $result['body'] ?? [];

if (($body['status'] ?? 'error') === 'success') {
    sendJsonSuccess(
        (int) $result['status'],
        (string) ($body['message'] ?? 'You have been clocked in successfully.'),
        (string) ($body['code'] ?? 'CLOCKED_IN'),
        is_array($body['data'] ?? null) ? $body['data'] : []
    );
}

// Any remaining branch is an error (invalid/expired QR, duplicate shift, or a
// binding failure); sendJsonError keeps the same envelope and sanitises text.
sendJsonError(
    (int) $result['status'],
    (string) ($body['message'] ?? 'Unable to process your request right now. Please try again.'),
    (string) ($body['code'] ?? 'REQUEST_FAILED')
);

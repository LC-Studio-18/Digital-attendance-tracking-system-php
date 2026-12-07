<?php

declare(strict_types=1);

require_once __DIR__ . '/qr-token-service.php';

/**
 * Orchestrates the QR clock-in flow using injectable teammates so the HTTP
 * endpoint and the unit tests share exactly the same decisions.
 *
 * The flow deliberately reuses the team-owned building blocks instead of
 * duplicating them:
 *  - the logged-in staff id comes from the S2-06 session (Team 1),
 *  - request-token replay/mismatch handling comes from S2-13B
 *    IdempotencyService (Team 6),
 *  - duplicate active shifts and persistence come from S2-08B/S2-10B
 *    AttendanceModel (Ticket 8).
 *
 * Expected callback signatures:
 * - $getCurrentUserId(): ?int
 * - $inspectRequestToken(int $userId, string $requestToken): array
 * - $findToken(string $token): ?array
 * - $hasActiveSession(int $userId): bool
 * - $createAttendance(int $userId, array $qrMetadata): ?array
 * - $bindRequestToken(int $recordId, string $requestToken): bool
 *
 * A successful clock-in returns HTTP 201. A replayed request token is not a
 * failure: it returns HTTP 200 so the browser can reuse the same request_token
 * on retry without creating a second attendance row.
 *
 * @return array{
 *   status: int,
 *   body: array<string, mixed>,
 *   idempotency?: array<string, mixed>
 * }
 */
function processQrClockIn(
    string $qrToken,
    string $requestToken,
    callable $getCurrentUserId,
    callable $inspectRequestToken,
    callable $findToken,
    callable $hasActiveSession,
    callable $createAttendance,
    callable $bindRequestToken,
    ?int $nowUtc = null
): array {
    $currentUtc = $nowUtc ?? time();

    // 1. Auth check (S2-06 session): 401 when no staff_id is present.
    $userId = $getCurrentUserId();
    if (!is_int($userId) || $userId <= 0) {
        return qrClockInError(401, 'UNAUTHORIZED', 'Authentication is required to clock in.');
    }

    // 2. Request-token check (S2-13B): invalid, mismatch, or replay.
    $inspection = $inspectRequestToken($userId, trim($requestToken));
    $inspectionStatus = is_array($inspection) ? ($inspection['status'] ?? 'invalid') : 'invalid';

    if ($inspectionStatus === 'invalid' || $inspectionStatus === 'mismatch') {
        $isMismatch = $inspectionStatus === 'mismatch';
        $code = (string) ($inspection['code'] ?? ($isMismatch ? 'TOKEN_USER_MISMATCH' : 'INVALID_REQUEST_TOKEN'));
        $message = (string) ($inspection['message'] ?? ($isMismatch
            ? 'This request token cannot be used for your account.'
            : 'A valid request token is required.'));

        return [
            'status' => $isMismatch ? 403 : 400,
            'idempotency' => [
                'ok' => false,
                'replayed' => false,
                'record' => null,
                'code' => $code,
                'message' => $message,
            ],
            'body' => qrClockInError($isMismatch ? 403 : 400, $code, $message)['body'],
        ];
    }

    if ($inspectionStatus === 'replay') {
        $message = 'Attendance already recorded for this request.';

        return [
            'status' => 200,
            'idempotency' => [
                'ok' => true,
                'replayed' => true,
                'record' => $inspection['record'] ?? null,
                'code' => 'CLOCK_ALREADY_RECORDED',
                'message' => $message,
            ],
            'body' => [
                'status' => 'success',
                'message' => $message,
                'code' => 'DUPLICATE_REQUEST',
                'data' => [
                    'record' => $inspection['record'] ?? null,
                ],
            ],
        ];
    }

    // 3. QR token check (S2-11B): 400 with INVALID_QR or EXPIRED_QR.
    $tokenCheck = validateQrToken($qrToken, $findToken, $currentUtc);
    if (empty($tokenCheck['valid'])) {
        $code = (string) ($tokenCheck['code'] ?? 'INVALID_QR');
        $message = (string) ($tokenCheck['message'] ?? 'This QR code is invalid.');

        return qrClockInError(400, $code, $message);
    }

    // 4. Duplicate active-session check (S2-08B/S2-10B): 409.
    if ($hasActiveSession($userId)) {
        return qrClockInError(409, 'ALREADY_CLOCKED_IN', 'You already have an active clock-in session.');
    }

    $qrMetadata = [
        'site_id' => (int) ($tokenCheck['site_id'] ?? 0),
        'qr_code_id' => (int) ($tokenCheck['qr_code_id'] ?? 0),
        'method' => 'QR',
    ];

    // 5. Persist through Ticket 8's AttendanceModel::clockIn().
    $record = $createAttendance($userId, $qrMetadata);
    if (!is_array($record) || $record === []) {
        // clockIn() returns null when another request opened a shift first.
        return qrClockInError(409, 'ALREADY_CLOCKED_IN', 'You already have an active clock-in session.');
    }

    $recordId = (int) ($record['record_id'] ?? 0);
    if ($recordId <= 0 || !$bindRequestToken($recordId, trim($requestToken))) {
        return qrClockInError(500, 'REQUEST_FAILED', 'Unable to process your request right now. Please try again.');
    }

    return [
        'status' => 201,
        'body' => [
            'status' => 'success',
            'message' => 'You have been clocked in successfully.',
            'code' => 'CLOCKED_IN',
            'data' => [
                'record' => $record,
                'clock_in' => $record['clock_in'] ?? null,
                // QR metadata is returned for the UI/audit consumers but is not
                // stored in attendance: the shared schema has no QR columns.
                'qr' => $qrMetadata,
            ],
        ],
    ];
}

/**
 * Builds the standard S2-13B error envelope used by the service.
 *
 * @return array{status: int, body: array<string, mixed>}
 */
function qrClockInError(int $httpStatus, string $code, string $message): array
{
    return [
        'status' => $httpStatus,
        'body' => [
            'status' => 'error',
            'message' => $message,
            'code' => $code,
        ],
    ];
}

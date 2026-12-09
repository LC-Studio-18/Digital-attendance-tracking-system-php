<?php

declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only.'); }

/**
 * Unit tests for processQrClockIn().
 *
 * The service takes its collaborators as callables, so this suite replaces the
 * session, idempotency store, QR lookup, and AttendanceModel with tiny fakes.
 * That lets each decision branch be tested in isolation, without a database,
 * and documents the exact order the real endpoint follows:
 *
 *   1. session identity  -> 401 UNAUTHORIZED
 *   2. request_token      -> 400 invalid / 403 mismatch / 200 replay
 *   3. QR validation      -> 400 INVALID_QR / EXPIRED_QR
 *   4. active shift       -> 409 ALREADY_CLOCKED_IN
 *   5. persistence        -> 201 CLOCKED_IN, then token binding
 *
 * Run with: php backend/tests/qr-clock-in-service-test.php
 */

ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../services/qr-clock-in-service.php';

$assert = static function (bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
    echo "PASS: {$message}\n";
};

$startUtc = 1764000000;
$tokens = [];

$saveToken = static function (array $record) use (&$tokens): void {
    $tokens[$record['token']] = $record;
};

$findToken = static function (string $token) use (&$tokens): ?array {
    return $tokens[$token] ?? null;
};

$issued = issueQrToken(4, 12, 300, 'https://attendance.example.com', $saveToken, $startUtc);
$validToken = $issued['token'];

$newRequest = static fn(int $uid, string $token): array => [
    'status' => 'new',
    'record' => null,
    'code' => null,
    'message' => null,
];

$inspectInvalid = static fn(int $uid, string $token): array => [
    'status' => 'invalid',
    'record' => null,
    'code' => 'INVALID_REQUEST_TOKEN',
    'message' => 'A valid request token is required.',
];

$inspectMismatch = static fn(int $uid, string $token): array => [
    'status' => 'mismatch',
    'record' => null,
    'code' => 'TOKEN_USER_MISMATCH',
    'message' => 'This request token cannot be used for your account.',
];

$replayedRecord = [
    'record_id' => 700,
    'staff_id' => 15,
    'request_token' => 'request-123',
    'clock_in' => '2026-11-24 10:00:00',
    'clock_out' => null,
];
$inspectReplay = static fn(int $uid, string $token): array => [
    'status' => 'replay',
    'record' => $replayedRecord,
    'code' => 'DUPLICATE_REQUEST',
    'message' => 'This request was already processed.',
];

$noActive = static fn(int $uid): bool => false;
$active = static fn(int $uid): bool => true;

$clockInRecord = static fn(int $uid, array $qr): array => [
    'record_id' => 105,
    'staff_id' => $uid,
    'clock_in' => '2026-11-24 10:00:00',
    'clock_out' => null,
];

$bound = [];
$bindOk = static function (int $recordId, string $token) use (&$bound): bool {
    $bound[] = [$recordId, $token];
    return true;
};
$bindFails = static fn(int $recordId, string $token): bool => false;

// 1. Unauthenticated user -> 401
$res401 = processQrClockIn(
    $validToken,
    'request-123',
    static fn(): ?int => null,
    $newRequest,
    $findToken,
    $noActive,
    $clockInRecord,
    $bindOk,
    $startUtc + 30
);
$assert(
    $res401['status'] === 401 && $res401['body']['code'] === 'UNAUTHORIZED',
    'Unauthenticated request returns 401 UNAUTHORIZED'
);

// 2. Missing/invalid request_token -> 400 INVALID_REQUEST_TOKEN
$resInvalidRequest = processQrClockIn(
    $validToken,
    '',
    static fn(): ?int => 15,
    $inspectInvalid,
    $findToken,
    $noActive,
    $clockInRecord,
    $bindOk,
    $startUtc + 30
);
$assert(
    $resInvalidRequest['status'] === 400
    && $resInvalidRequest['idempotency']['code'] === 'INVALID_REQUEST_TOKEN',
    'Invalid request token returns 400 INVALID_REQUEST_TOKEN'
);

// 3. request_token owned by another staff member -> 403 TOKEN_USER_MISMATCH
$resMismatch = processQrClockIn(
    $validToken,
    'request-123',
    static fn(): ?int => 15,
    $inspectMismatch,
    $findToken,
    $noActive,
    $clockInRecord,
    $bindOk,
    $startUtc + 30
);
$assert(
    $resMismatch['status'] === 403
    && $resMismatch['idempotency']['code'] === 'TOKEN_USER_MISMATCH',
    'Request token mismatch returns 403 TOKEN_USER_MISMATCH'
);

// 4. Replayed request_token -> 200 and no new attendance row
$resReplay = processQrClockIn(
    $validToken,
    'request-123',
    static fn(): ?int => 15,
    $inspectReplay,
    $findToken,
    $noActive,
    static function (int $uid, array $qr): array {
        throw new RuntimeException('A replay must not create a second attendance row.');
    },
    static function (int $id, string $token): bool {
        throw new RuntimeException('A replay must not re-bind the request token.');
    },
    $startUtc + 30
);
$assert(
    $resReplay['status'] === 200
    && $resReplay['idempotency']['ok'] === true
    && $resReplay['idempotency']['replayed'] === true
    && $resReplay['idempotency']['record']['record_id'] === 700,
    'Replayed request token returns 200 with the existing record'
);

// 5. Invalid QR -> 400 INVALID_QR
$resInvalid = processQrClockIn(
    'bad-token',
    'request-123',
    static fn(): ?int => 15,
    $newRequest,
    $findToken,
    $noActive,
    $clockInRecord,
    $bindOk,
    $startUtc + 30
);
$assert(
    $resInvalid['status'] === 400 && $resInvalid['body']['code'] === 'INVALID_QR',
    'Invalid QR token returns 400 INVALID_QR'
);

// 6. Expired QR -> 400 EXPIRED_QR
$resExpired = processQrClockIn(
    $validToken,
    'request-123',
    static fn(): ?int => 15,
    $newRequest,
    $findToken,
    $noActive,
    $clockInRecord,
    $bindOk,
    $startUtc + 305
);
$assert(
    $resExpired['status'] === 400 && $resExpired['body']['code'] === 'EXPIRED_QR',
    'Expired QR token returns 400 EXPIRED_QR'
);

// 7. Duplicate active session -> 409 ALREADY_CLOCKED_IN
$res409 = processQrClockIn(
    $validToken,
    'request-123',
    static fn(): ?int => 15,
    $newRequest,
    $findToken,
    $active,
    $clockInRecord,
    $bindOk,
    $startUtc + 30
);
$assert(
    $res409['status'] === 409 && $res409['body']['code'] === 'ALREADY_CLOCKED_IN',
    'Duplicate active session returns 409 ALREADY_CLOCKED_IN'
);

// 8. clockIn() returns null because a concurrent request won -> 409
$resRace = processQrClockIn(
    $validToken,
    'request-123',
    static fn(): ?int => 15,
    $newRequest,
    $findToken,
    $noActive,
    static fn(int $uid, array $qr): ?array => null,
    $bindOk,
    $startUtc + 30
);
$assert(
    $resRace['status'] === 409 && $resRace['body']['code'] === 'ALREADY_CLOCKED_IN',
    'AttendanceModel::clockIn() returning null maps to 409'
);

// 9. Token binding failure -> 500 REQUEST_FAILED
$resBindFailed = processQrClockIn(
    $validToken,
    'request-123',
    static fn(): ?int => 15,
    $newRequest,
    $findToken,
    $noActive,
    $clockInRecord,
    $bindFails,
    $startUtc + 30
);
$assert(
    $resBindFailed['status'] === 500 && $resBindFailed['body']['code'] === 'REQUEST_FAILED',
    'Request-token binding failure returns 500 REQUEST_FAILED'
);

// 10. Valid clock-in -> 201 with the Ticket 8 record and QR metadata
$bound = [];
$res201 = processQrClockIn(
    $validToken,
    'request-123',
    static fn(): ?int => 15,
    $newRequest,
    $findToken,
    $noActive,
    $clockInRecord,
    $bindOk,
    $startUtc + 45
);
$assert(
    $res201['status'] === 201
    && $res201['body']['status'] === 'success'
    && $res201['body']['code'] === 'CLOCKED_IN'
    && $res201['body']['data']['record']['record_id'] === 105
    && $res201['body']['data']['record']['clock_in'] === '2026-11-24 10:00:00'
    && $res201['body']['data']['qr']['site_id'] === 4
    && $res201['body']['data']['qr']['qr_code_id'] === 12
    && $res201['body']['data']['qr']['method'] === 'QR',
    'Valid QR clock-in returns 201 with the persisted record and QR metadata'
);
$assert(
    $bound === [[105, 'request-123']],
    'Successful clock-in binds the request token to the new record'
);

echo "\nAll QR clock-in service tests passed.\n";

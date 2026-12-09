<?php

declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only.'); }

/**
 * End-to-end flow test for the QR clock-in decision path.
 *
 * This mirrors what backend/api/attendance/qr-clock-in.php wires together - a
 * session user, an idempotency inspection, a QR lookup, and AttendanceModel -
 * but keeps the collaborators as fakes so it runs without a database. It
 * complements qr-clock-in-service-test.php by walking the common HTTP flows in
 * the same order the endpoint executes them.
 *
 * Run with: php backend/tests/qr-clock-in-endpoint-test.php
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

$now = 1764000500;
$tokens = [];
issueQrToken(
    2,
    9,
    600,
    'https://attendance.example.com',
    static function (array $row) use (&$tokens): void {
        $tokens[$row['token']] = $row;
    },
    $now
);

$validToken = array_key_first($tokens);
$findToken = static fn(string $t): ?array => $tokens[$t] ?? null;
$newRequest = static fn(int $id, string $token): array => [
    'status' => 'new',
    'record' => null,
    'code' => null,
    'message' => null,
];
$noActive = static fn(int $id): bool => false;
$clockIn = static fn(int $id, array $qr): array => [
    'record_id' => 504,
    'staff_id' => $id,
    'clock_in' => '2026-11-24 10:05:00',
    'clock_out' => null,
];
$bind = static fn(int $id, string $token): bool => true;

// 1. Unauthenticated session -> 401
$res401 = processQrClockIn(
    $validToken,
    'request-501',
    static fn(): ?int => null,
    $newRequest,
    $findToken,
    $noActive,
    $clockIn,
    $bind,
    $now + 10
);
$assert(
    $res401['status'] === 401 && $res401['body']['code'] === 'UNAUTHORIZED',
    'Endpoint flow rejects unauthenticated user with 401'
);

// 2. Missing request_token -> 400 INVALID_REQUEST_TOKEN
$res400 = processQrClockIn(
    $validToken,
    '',
    static fn(): ?int => 7,
    static fn(int $id, string $token): array => [
        'status' => 'invalid',
        'record' => null,
        'code' => 'INVALID_REQUEST_TOKEN',
        'message' => 'A valid request token is required.',
    ],
    $findToken,
    $noActive,
    $clockIn,
    $bind,
    $now + 10
);
$assert(
    $res400['status'] === 400 && $res400['idempotency']['code'] === 'INVALID_REQUEST_TOKEN',
    'Endpoint flow rejects a missing request_token with 400 INVALID_REQUEST_TOKEN'
);

// 3. Invalid QR -> 400 INVALID_QR
$resInvalid = processQrClockIn(
    'invalid',
    'request-502',
    static fn(): ?int => 7,
    $newRequest,
    $findToken,
    $noActive,
    $clockIn,
    $bind,
    $now + 10
);
$assert(
    $resInvalid['status'] === 400 && $resInvalid['body']['code'] === 'INVALID_QR',
    'Endpoint flow rejects invalid token with 400 INVALID_QR'
);

// 4. Duplicate active shift -> 409
$res409 = processQrClockIn(
    $validToken,
    'request-503',
    static fn(): ?int => 7,
    $newRequest,
    $findToken,
    static fn(int $id): bool => true,
    $clockIn,
    $bind,
    $now + 10
);
$assert(
    $res409['status'] === 409 && $res409['body']['code'] === 'ALREADY_CLOCKED_IN',
    'Endpoint flow blocks duplicate active shift with 409'
);

// 5. Replayed request_token -> 200 with existing record
$resReplay = processQrClockIn(
    $validToken,
    'request-503',
    static fn(): ?int => 7,
    static fn(int $id, string $token): array => [
        'status' => 'replay',
        'record' => ['record_id' => 504, 'staff_id' => 7],
        'code' => 'DUPLICATE_REQUEST',
        'message' => 'This request was already processed.',
    ],
    $findToken,
    $noActive,
    $clockIn,
    $bind,
    $now + 10
);
$assert(
    $resReplay['status'] === 200
    && $resReplay['idempotency']['replayed'] === true
    && $resReplay['idempotency']['record']['record_id'] === 504,
    'Endpoint flow returns the existing record for a replayed request_token'
);

// 6. Valid clock-in -> 201 CLOCKED_IN
$res201 = processQrClockIn(
    $validToken,
    'request-504',
    static fn(): ?int => 7,
    $newRequest,
    $findToken,
    $noActive,
    $clockIn,
    $bind,
    $now + 10
);
$assert(
    $res201['status'] === 201
    && $res201['body']['code'] === 'CLOCKED_IN'
    && $res201['body']['data']['record']['record_id'] === 504
    && $res201['body']['data']['qr']['method'] === 'QR',
    'Endpoint flow records QR clock-in with 201 CLOCKED_IN'
);

echo "\nAll QR clock-in endpoint tests passed.\n";

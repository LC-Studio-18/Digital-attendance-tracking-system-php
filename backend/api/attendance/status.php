<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/error-handler.php';

// This endpoint is read-only and accepts GET requests only.
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    sendJsonError(405, 'Only GET requests are allowed.', 'METHOD_NOT_ALLOWED');
}

try {
    // Use Team 1's shared login, role, and active-account checks while keeping
    // this endpoint's agreed API error envelope.
    requireLogin(static function (string $reason): void {
        if ($reason === 'forbidden') {
            sendJsonError(
                403,
                'Your account is not permitted to access this resource.',
                'FORBIDDEN'
            );
        }

        sendJsonError(
            401,
            'You must be logged in to access this resource.',
            'UNAUTHENTICATED'
        );
    });

    $pdo = getDatabaseConnection();
    $staffId = (int) $_SESSION['staff_id'];

    $attendance = getAttendanceStatus($pdo, $staffId);

    // MySQL DATETIME has no timezone; interpret it as SAST and return ISO 8601.
    $timestamp = $attendance['timestamp'] === null
        ? null
        : (new DateTimeImmutable(
            $attendance['timestamp'],
            new DateTimeZone('Africa/Johannesburg')
        ))->format(DateTimeInterface::ATOM);

    sendJsonSuccess(
        200,
        'Attendance status retrieved successfully.',
        'ATTENDANCE_STATUS_RETRIEVED',
        [
            'status' => $attendance['status'],
            'timestamp' => $timestamp,
        ]
    );
} catch (Throwable $exception) {
    // Keep technical details in server logs, not in the API response.
    error_log('Attendance status endpoint failed: ' . $exception->getMessage());

    sendJsonError(
        500,
        'An unexpected error occurred. Please try again later.',
        'INTERNAL_SERVER_ERROR'
    );
}

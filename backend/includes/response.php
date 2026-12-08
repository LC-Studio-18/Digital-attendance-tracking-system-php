<?php

declare(strict_types=1);

/** Send a JSON response with an HTTP status, message, and optional data, then stop. */
function sendJsonResponse(int $statusCode, bool $success, string $message, ?array $data = null, ?string $code = null): void
{
    // Set the HTTP status and tell the client to parse the body as JSON.
    http_response_code($statusCode);
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Content-Type: application/json; charset=utf-8');

    $response = [
        'status' => $success ? 'success' : 'error',
        'success' => $success,
        'message' => $message,
    ];
    $response['code'] = $code ?: ($success ? 'SUCCESS' : 'REQUEST_FAILED');

    // Include extra response details only when the caller provided them.
    if ($data !== null) {
        $response['data'] = $data;
    }

    // Return the response and prevent the rest of the request from continuing.
    echo json_encode($response);
    exit;
}

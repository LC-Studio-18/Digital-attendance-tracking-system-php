<?php

declare(strict_types=1);

/** Send a JSON response with an HTTP status, message, and optional data, then stop. */
function sendJsonResponse(int $statusCode, bool $success, string $message, ?array $data = null): void
{
    // Set the HTTP status and tell the client to parse the body as JSON.
    http_response_code($statusCode);
    header('Content-Type: application/json');

    $response = [
        'success' => $success,
        'message' => $message,
    ];

    // Include extra response details only when the caller provided them.
    if ($data !== null) {
        $response['data'] = $data;
    }

    // Return the response and prevent the rest of the request from continuing.
    echo json_encode($response);
    exit;
}

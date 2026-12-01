<?php

declare(strict_types=1);

function sendJsonResponse(int $statusCode, bool $success, string $message, ?array $data = null): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json');

    $response = [
        'success' => $success,
        'message' => $message,
    ];

    if ($data !== null) {
        $response['data'] = $data;
    }

    echo json_encode($response);
    exit;
}
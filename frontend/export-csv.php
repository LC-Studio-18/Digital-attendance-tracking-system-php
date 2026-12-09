<?php

declare(strict_types=1);

if (($_GET['report'] ?? '') !== 'early-arrivals') {
    http_response_code(404);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => false,
        'message' => 'The requested export report was not found.',
    ]);
    exit;
}

require_once __DIR__ . '/../backend/api/export-early-arrivals-csv.php';

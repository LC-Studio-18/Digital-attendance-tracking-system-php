<?php

declare(strict_types=1);

header('Content-Type: text/plain; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, no-cache, must-revalidate');

if (($_GET['onsite'] ?? '') === '1') {
    require_once __DIR__ . '/../backend/api/staff-onsite.php';
    exit;
}

require_once __DIR__ . '/../backend/config/database.php';

try {
    $pdo = getDatabaseConnection(true);
    $pdo->query('SELECT 1');

    http_response_code(200);
    echo "OK\n";
} catch (Throwable $exception) {
    error_log('Health check failed: ' . $exception->getMessage());
    http_response_code(503);
    echo "Not OK\n";
}

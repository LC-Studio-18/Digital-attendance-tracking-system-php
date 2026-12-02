<?php

declare(strict_types=1);

header('Content-Type: text/plain; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, no-cache, must-revalidate');

$credentialsPath = __DIR__ . '/../config/credentials.php';
if (!is_file($credentialsPath) || !is_readable($credentialsPath)) {
    http_response_code(503);
    echo "Not OK\n";
    exit;
}

$credentials = require $credentialsPath;
if (!is_array($credentials)) {
    http_response_code(503);
    echo "Not OK\n";
    exit;
}

$dsn = sprintf(
    'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
    $credentials['host'] ?? '127.0.0.1',
    (int) ($credentials['port'] ?? 3306),
    $credentials['database'] ?? ''
);

try {
    $pdo = new PDO(
        $dsn,
        $credentials['username'] ?? '',
        $credentials['password'] ?? '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 3,
        ]
    );
    $pdo->query('SELECT 1');

    http_response_code(200);
    echo "OK\n";
} catch (Throwable $exception) {
    error_log('Health check failed: ' . $exception->getMessage());
    http_response_code(503);
    echo "Not OK\n";
}

<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/alert.php';

/**
 * Renders the friendly 500 error page or safe JSON response without leaking
 * credentials, hostnames, SQL states, or stack traces.
 */
function renderDatabaseFailureResponse(): void
{
    $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    $wantsJson = PHP_SAPI === 'cli'
        || str_contains($requestUri, '/api/')
        || stripos($acceptHeader, 'application/json') !== false;

    if ($wantsJson && function_exists('sendJsonError')) {
        sendJsonError(
            500,
            'Something went wrong. Please try again.',
            'DATABASE_UNAVAILABLE'
        );
    }

    if ($wantsJson) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'status'  => 'error',
            'message' => 'Something went wrong. Please try again.',
            'code'    => 'DATABASE_UNAVAILABLE',
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL;
        exit;
    }

    $friendlyPage = __DIR__ . '/../../frontend/errors/500.php';
    if (is_file($friendlyPage)) {
        require $friendlyPage;
        exit;
    }

    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Something went wrong. Please try again.');
}

/**
 * Returns the shared PDO connection (created once per request).
 * Credentials come from config/credentials.php (git-ignored).
 */
function getDatabaseConnection(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $credentialsPath = __DIR__ . '/../../config/credentials.php';
    $credentials = is_file($credentialsPath) ? require $credentialsPath : [];

    // All timestamps in the system are SAST (Africa/Johannesburg, UTC+2, no DST)
    $timezone = $credentials['timezone'] ?? 'Africa/Johannesburg';
    date_default_timezone_set($timezone);
    $offset = (new DateTime('now', new DateTimeZone($timezone)))->format('P'); // e.g. +02:00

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
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_STRINGIFY_FETCHES  => false,
            ]
        );

        // Make MySQL's NOW()/CURDATE() agree with PHP (SAST)
        $pdo->exec('SET time_zone = ' . $pdo->quote($offset));

        return $pdo;
    } catch (PDOException $exception) {
        $safeReason = preg_replace('/password\s*=\s*[^;\s]+/i', 'password=[REDACTED]', $exception->getMessage())
            ?? 'Connection failed';
        $safeReason = str_replace(["\r", "\n", "\0"], ' ', $safeReason);
        $source = $_SERVER['REQUEST_URI'] ?? (__FILE__ . ':' . __LINE__);

        error_log(
            sprintf(
                'Database connection failed in %s:%d (%s) - %s',
                $exception->getFile(),
                $exception->getLine(),
                $source,
                $safeReason
            )
        );

        sendSeriousAlert(
            'db_connection_failed',
            'Database connection failed',
            (string) $source,
            'PDOException caught while initializing database connection.'
        );

        renderDatabaseFailureResponse();
    }
}

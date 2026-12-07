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

    $credentials = require __DIR__ . '/credentials.php';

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
        failDatabaseConnection($exception);
    }
}

/**
 * Logs a failed database connection and ends the request safely.
 *
 * Why this ends the request instead of re-throwing: many callers (login,
 * clock-in, pages) have no try/catch, and an uncaught PDOException can print
 * a stack trace that contains the database host and password.
 *
 * What the caller gets back:
 *  - API / JSON request: HTTP 500 and {"error":"Something went wrong. Please try again."}
 *  - Command line (cron, seed, tests): message on STDERR and exit code 1
 *  - Anything else (normal page): HTTP 500 and a short plain-text message
 *
 * The real reason (host, username, driver error) only goes to the error log.
 */
function failDatabaseConnection(PDOException $exception): never
{
    error_log('Database connection failed: ' . $exception->getMessage());

    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, 'A database error occurred.' . PHP_EOL);
        exit(1);
    }

    if (!headers_sent()) {
        http_response_code(500);
    }

    // The request counts as an API call when the endpoint already set a JSON
    // content type, the client asked for JSON, or the URL is under /api/.
    $wantsJson = false;
    foreach (headers_list() as $header) {
        if (stripos($header, 'content-type:') === 0 && stripos($header, 'application/json') !== false) {
            $wantsJson = true;
        }
    }
    if (stripos((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json') !== false) {
        $wantsJson = true;
    }
    if (strpos((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/api/') !== false) {
        $wantsJson = true;
    }

    if ($wantsJson) {
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode(['error' => 'Something went wrong. Please try again.']);
    } else {
        if (!headers_sent()) {
            header('Content-Type: text/plain; charset=utf-8');
        }
        echo 'A database error occurred.';
    }

    exit;
}

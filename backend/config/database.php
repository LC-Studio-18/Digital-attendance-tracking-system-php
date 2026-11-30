<?php

declare(strict_types=1);

/**
 * Returns the shared PDO connection (created once per request).
 * Credentials come from config/credentials.php (git-ignored).
 *
 * Usage:
 *   require_once __DIR__ . '/../config/database.php';
 *   $pdo = getDatabaseConnection();
 */
function getDatabaseConnection(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    try {
        $credentialsFile = __DIR__ . '/../../config/credentials.php';
        if (!is_file($credentialsFile)) {
            throw new RuntimeException('Database credentials file is missing.');
        }

        /** @var array<string, mixed> $credentials */
        $credentials = require $credentialsFile;

        // All timestamps in the system are SAST (Africa/Johannesburg, UTC+2, no DST)
        $timezone = $credentials['timezone'] ?? 'Africa/Johannesburg';
        date_default_timezone_set($timezone);
        $offset = (new DateTime('now', new DateTimeZone($timezone)))->format('P'); // e.g. +02:00

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $credentials['host'],
            (int)($credentials['port'] ?? 3306),
            $credentials['database']
        );

        $pdo = new PDO(
            $dsn,
            $credentials['username'],
            $credentials['password'],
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
    } catch (Throwable $exception) {
        error_log('Database connection failed: ' . $exception->getMessage());

        // Let the caller decide how to report it (JSON for APIs, HTML for pages).
        throw new RuntimeException('A database error occurred.', 0, $exception);
    }
}
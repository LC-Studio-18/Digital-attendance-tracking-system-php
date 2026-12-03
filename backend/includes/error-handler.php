<?php

declare(strict_types=1);

require_once __DIR__ . '/logger.php';

set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }

    log_error_entry("PHP Error ($severity): $message", $file, $line);

    return !in_array($severity, [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_PARSE], true);
});

set_exception_handler(function (Throwable $exception): void {
    log_error_entry(
        'Uncaught ' . get_class($exception) . ': ' . $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine()
    );

    if (!headers_sent()) {
        http_response_code(500);
    }

    // TODO: Plug in shared alert email helper here for critical exceptions if required by team

    if (defined('APP_DEBUG') && APP_DEBUG) {
        echo 'Error: ' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8');
        return;
    }

    echo 'An unexpected error occurred. Please try again later.';
});

register_shutdown_function(function (): void {
    $lastError = error_get_last();
    if ($lastError === null) {
        return;
    }

    $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR];
    if (in_array($lastError['type'], $fatalTypes, true)) {
        log_error_entry(
            "Fatal Error ({$lastError['type']}): {$lastError['message']}",
            $lastError['file'],
            $lastError['line']
        );
    }
});
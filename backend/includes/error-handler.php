<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

if (!function_exists('log_error_entry')) {
    function log_error_entry(string $message, ?string $file = null, ?int $line = null): void
    {
        $location = $file !== null
            ? $message . ' in ' . $file . ($line !== null ? ':' . $line : '')
            : $message;
        writeApplicationErrorLog($location);
    }
}

/**
 * Sends a standard JSON API response and ends the current request.
 *
 * All API responses use status, message and code. Optional response payloads
 * are added under data so the agreed fields always remain present.
 *
 * @param array<string, mixed> $data
 */
if (!function_exists('sendJsonResponse')) {
    function sendJsonResponse(
        int $httpStatus,
        string $status,
        string $message,
        string $code,
        array $data = []
    ): void {
        // Defence in depth: technical details must never reach an API response.
        // Approved user-facing messages do not contain these markers; anything
        // that does is logged internally and replaced with a generic message.
        $technicalPattern = '/(SQLSTATE|PDOException|Exception:|stack\s*trace|password\s*=|passwd\s*=)/i';

        if (preg_match($technicalPattern, $message) === 1) {
            error_log(
                'S2-13B: technical detail blocked from API response: '
                . str_replace(["\r", "\n", "\0"], ' ', $message)
            );
            $message = $status === 'success'
                ? 'Request processed successfully.'
                : 'Unable to process your request right now. Please try again.';
        }

        $payload = [
            'status'  => $status,
            'message' => $message,
            'code'    => $code,
        ];

        if ($data !== []) {
            $payload['data'] = $data;
        }

        http_response_code($httpStatus);
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Content-Type: application/json; charset=utf-8');

        $json = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if ($json === false) {
            // Never let an encoding failure expose raw data or technical details.
            http_response_code(500);
            $json = json_encode([
                'status'  => 'error',
                'message' => 'An unexpected error occurred. Please try again later.',
                'code'    => 'INTERNAL_SERVER_ERROR',
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        echo $json . PHP_EOL;
        exit;
    }
}

if (!function_exists('sendJsonSuccess')) {
    /**
     * @param array<string, mixed> $data
     */
    function sendJsonSuccess(
        int $httpStatus,
        string $message,
        string $code,
        array $data = []
    ): void {
        sendJsonResponse($httpStatus, 'success', $message, $code, $data);
    }
}

if (!function_exists('sendJsonError')) {
    function sendJsonError(int $httpStatus, string $message, string $code): void
    {
        sendJsonResponse($httpStatus, 'error', $message, $code);
    }
}

if (!function_exists('sendIdempotencyResponse')) {
    /**
     * Converts an IdempotencyService result into the agreed JSON response.
     *
     * @param array<string, mixed> $result
     */
    function sendIdempotencyResponse(array $result, int $createdHttpStatus = 201): void
    {
        $ok = ($result['ok'] ?? false) === true;
        $replayed = ($result['replayed'] ?? false) === true;

        $knownCodes = [
            'ATTENDANCE_RECORDED',
            'CLOCK_ALREADY_RECORDED',
            'INVALID_REQUEST_TOKEN',
            'TOKEN_USER_MISMATCH',
            'REQUEST_FAILED',
        ];

        $providedCode = isset($result['code']) && is_string($result['code']) ? $result['code'] : null;
        $recognisedCode = $providedCode !== null && in_array($providedCode, $knownCodes, true);

        $code = $recognisedCode
            ? (string) $providedCode
            : ($ok ? 'REQUEST_SUCCESS' : 'REQUEST_FAILED');

        $genericSuccessMessage = 'Request processed successfully.';
        $genericErrorMessage = 'Unable to process your request right now. Please try again.';

        // Only a message tied to a recognised code is trusted as user-facing.
        $message = $recognisedCode
            && isset($result['message'])
            && is_string($result['message'])
            && $result['message'] !== ''
                ? $result['message']
                : ($ok ? $genericSuccessMessage : $genericErrorMessage);

        if (!$recognisedCode) {
            // Keep the rejected detail in the internal log; never return it.
            $loggedCode = $providedCode ?? '(none)';
            $loggedMessage = isset($result['message']) && is_string($result['message'])
                ? $result['message']
                : '(none)';

            error_log(
                'S2-13B: unrecognised idempotency result; generic response used. code='
                . str_replace(["\r", "\n", "\0"], ' ', $loggedCode)
                . ' message=' . str_replace(["\r", "\n", "\0"], ' ', $loggedMessage)
            );
        }

        if ($ok) {
            $data = [];
            if (isset($result['record']) && is_array($result['record'])) {
                $data['record'] = $result['record'];
            }

            sendJsonSuccess($replayed ? 200 : $createdHttpStatus, $message, $code, $data);
        }

        $errorStatuses = [
            'INVALID_REQUEST_TOKEN' => 400,
            'TOKEN_USER_MISMATCH'   => 403,
            'REQUEST_FAILED'        => 500,
        ];

        sendJsonError($errorStatuses[$code] ?? 500, $message, $code);
    }
}

require_once __DIR__ . '/../config/config.php';

/**
 * Append an internal diagnostic to the protected daily log directory.
 * Cleanup is attempted at most once per date for this PHP process. Only files
 * matching error-YYYY-MM-DD.log are considered for deletion.
 */
if (!function_exists('writeApplicationErrorLog')) {
    function writeApplicationErrorLog(string $message): void
    {
        static $cleanupDate = null;

        $logDirectory = APP_LOG_DIR;
        if (!is_dir($logDirectory) || !is_writable($logDirectory)) {
            error_log($message);
            return;
        }

        $today = date('Y-m-d');
        $logFile = $logDirectory . '/error-' . $today . '.log';

        if ($cleanupDate !== $today) {
            $cleanupDate = $today;
            try {
                $cutoff = strtotime('-30 days', strtotime($today . ' 00:00:00'));
                if ($cutoff !== false) {
                    $files = glob($logDirectory . '/error-????-??-??.log');
                    if (is_array($files)) {
                        foreach ($files as $file) {
                            if (preg_match('/^error-\d{4}-\d{2}-\d{2}\.log$/', basename($file)) !== 1) {
                                continue;
                            }
                            $fileDate = DateTimeImmutable::createFromFormat('!Y-m-d', substr(basename($file), 6, 10));
                            if ($fileDate !== false && $fileDate->format('Y-m-d') < date('Y-m-d', $cutoff)) {
                                @unlink($file);
                            }
                        }
                    }
                }
            } catch (Throwable $ignored) {
                // Logging must not disrupt request handling if cleanup fails.
            }
        }

        if (@file_put_contents($logFile, $message . PHP_EOL, FILE_APPEND | LOCK_EX) === false) {
            error_log($message);
        }
    }
}

/**
 * Sends a standard JSON API response and ends the current request.
 *
 * All API responses use status, message and code. Optional response payloads
 * are added under data so the agreed fields always remain present.
 *
 * @param array<string, mixed> $data
 */
if (!function_exists('sendJsonResponse')) {
    function sendJsonResponse(
        int $httpStatus,
        string $status,
        string $message,
        string $code,
        array $data = []
    ): void {
        // Defence in depth: technical details must never reach an API response.
        // Approved user-facing messages do not contain these markers; anything
        // that does is logged internally and replaced with a generic message.
        $technicalPattern = '/(SQLSTATE|PDOException|Exception:|stack\s*trace|password\s*=|passwd\s*=)/i';

        if (preg_match($technicalPattern, $message) === 1) {
            writeApplicationErrorLog(
                'S2-13B: technical detail blocked from API response: '
                . str_replace(["\r", "\n", "\0"], ' ', $message)
            );
            $message = $status === 'success'
                ? 'Request processed successfully.'
                : 'Unable to process your request right now. Please try again.';
        }

        $payload = [
            'status'  => $status,
            'message' => $message,
            'code'    => $code,
        ];

        if ($data !== []) {
            $payload['data'] = $data;
        }

        http_response_code($httpStatus);
        header('Content-Type: application/json; charset=utf-8');

        $json = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if ($json === false) {
            // Never let an encoding failure expose raw data or technical details.
            http_response_code(500);
            $json = json_encode([
                'status'  => 'error',
                'message' => 'An unexpected error occurred. Please try again later.',
                'code'    => 'INTERNAL_SERVER_ERROR',
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        echo $json . PHP_EOL;
        exit;
    }
}

if (!function_exists('sendJsonSuccess')) {
    /**
     * @param array<string, mixed> $data
     */
    function sendJsonSuccess(
        int $httpStatus,
        string $message,
        string $code,
        array $data = []
    ): void {
        sendJsonResponse($httpStatus, 'success', $message, $code, $data);
    }
}

if (!function_exists('sendJsonError')) {
    function sendJsonError(int $httpStatus, string $message, string $code): void
    {
        sendJsonResponse($httpStatus, 'error', $message, $code);
    }
}

if (!function_exists('sendIdempotencyResponse')) {
    /**
     * Converts an IdempotencyService result into the agreed JSON response.
     *
     * @param array<string, mixed> $result
     */
    function sendIdempotencyResponse(array $result, int $createdHttpStatus = 201): void
    {
        $ok = ($result['ok'] ?? false) === true;
        $replayed = ($result['replayed'] ?? false) === true;

        $knownCodes = [
            'ATTENDANCE_RECORDED',
            'CLOCK_ALREADY_RECORDED',
            'INVALID_REQUEST_TOKEN',
            'TOKEN_USER_MISMATCH',
            'REQUEST_FAILED',
        ];

        $providedCode = isset($result['code']) && is_string($result['code']) ? $result['code'] : null;
        $recognisedCode = $providedCode !== null && in_array($providedCode, $knownCodes, true);

        $code = $recognisedCode
            ? (string) $providedCode
            : ($ok ? 'REQUEST_SUCCESS' : 'REQUEST_FAILED');

        $genericSuccessMessage = 'Request processed successfully.';
        $genericErrorMessage = 'Unable to process your request right now. Please try again.';

        // Only a message tied to a recognised code is trusted as user-facing.
        $message = $recognisedCode
            && isset($result['message'])
            && is_string($result['message'])
            && $result['message'] !== ''
                ? $result['message']
                : ($ok ? $genericSuccessMessage : $genericErrorMessage);

        if (!$recognisedCode) {
            // Keep the rejected detail in the internal log; never return it.
            $loggedCode = $providedCode ?? '(none)';
            $loggedMessage = isset($result['message']) && is_string($result['message'])
                ? $result['message']
                : '(none)';

            writeApplicationErrorLog(
                'S2-13B: unrecognised idempotency result; generic response used. code='
                . str_replace(["\r", "\n", "\0"], ' ', $loggedCode)
                . ' message=' . str_replace(["\r", "\n", "\0"], ' ', $loggedMessage)
            );
        }

        if ($ok) {
            $data = [];
            if (isset($result['record']) && is_array($result['record'])) {
                $data['record'] = $result['record'];
            }

            sendJsonSuccess($replayed ? 200 : $createdHttpStatus, $message, $code, $data);
        }

        $errorStatuses = [
            'INVALID_REQUEST_TOKEN' => 400,
            'TOKEN_USER_MISMATCH'   => 403,
            'REQUEST_FAILED'        => 500,
        ];

        sendJsonError($errorStatuses[$code] ?? 500, $message, $code);
    }
}

set_exception_handler(function (Throwable $exception): void {
    $logMessage = 'Uncaught ' . get_class($exception) . ': ' . $exception->getMessage()
        . ' in ' . $exception->getFile() . ':' . $exception->getLine();
    log_error_entry($logMessage, $exception->getFile(), $exception->getLine());

    if (!headers_sent()) {
        http_response_code(500);
    }

    // TODO: Plug in shared alert email helper here for critical exceptions if required by team

    writeApplicationErrorLog(
        $logMessage . ((defined('APP_DEBUG') && APP_DEBUG)
            ? PHP_EOL . $exception->getTraceAsString()
            : '')
    );

    // Debug mode affects internal logging only; API responses stay generic.
    sendJsonError(500, 'An unexpected error occurred. Please try again later.', 'INTERNAL_SERVER_ERROR');
});

register_shutdown_function(function (): void {
    $lastError = error_get_last();
    if ($lastError === null) {
        return;
    }

    $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR];
    if (in_array($lastError['type'], $fatalTypes, true)) {
        $fatalLogMessage = "Fatal Error ({$lastError['type']}): {$lastError['message']}";
        log_error_entry(
            $fatalLogMessage,
            $lastError['file'],
            $lastError['line']
        );
        writeApplicationErrorLog($fatalLogMessage);

        // Debug mode affects internal logging only; API responses stay generic.
        if (!headers_sent()) {
            sendJsonError(500, 'An unexpected error occurred. Please try again later.', 'INTERNAL_SERVER_ERROR');
        }
    }
});

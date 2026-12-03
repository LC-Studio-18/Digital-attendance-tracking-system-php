<?php

declare(strict_types=1);

function sanitize_log_text(string $text): string
{
    $cleaned = $text;

    $patterns = [
        '/(\b(?:password|passwd|pwd|pass|session_id|phpsessid|sessid|sid)\b\s*[:=]\s*["\']?)([^"\'&\s,;]+)/i',
        '/(\b(?:password|passwd|pwd|pass|session_id|phpsessid|sessid|sid)\b\s*=>\s*["\']?)([^"\',\s]+)/i',
    ];

    foreach ($patterns as $pattern) {
        $cleaned = preg_replace($pattern, '$1[REDACTED]', $cleaned) ?? $cleaned;
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        $sessionId = session_id();
        if ($sessionId !== '') {
            $cleaned = str_replace($sessionId, '[REDACTED_SESSION]', $cleaned);
        }
    }

    return $cleaned;
}

function get_current_page(): string
{
    if (!empty($_SERVER['REQUEST_URI'])) {
        return sanitize_log_text((string) $_SERVER['REQUEST_URI']);
    }
    if (!empty($_SERVER['PHP_SELF'])) {
        return sanitize_log_text((string) $_SERVER['PHP_SELF']);
    }
    return 'unknown';
}

function log_error_entry(string $message, string $file, int $line): void
{
    $date = date('Y-m-d');
    $time = date('H:i:s');
    $page = get_current_page();
    $cleanMessage = sanitize_log_text($message);
    $cleanFile = sanitize_log_text($file);

    $entry = sprintf(
        "[%s] [%s] [Page: %s] [File: %s:%d] %s%s",
        $date,
        $time,
        $page,
        $cleanFile,
        $line,
        $cleanMessage,
        PHP_EOL
    );

    $logFile = __DIR__ . '/../logs/app-' . $date . '.log';
    if (is_dir(dirname($logFile))) {
        file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
    }
}
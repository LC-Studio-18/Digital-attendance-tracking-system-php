<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

/**
 * Loads alert configuration from optional credentials/environment values.
 *
 * @return array{to: string, from: string, cooldown_seconds: int, state_file: string, log_dir: string}
 */
function getAlertConfig(): array
{
    $credentials = [];
    $credentialsPath = __DIR__ . '/../../config/credentials.php';
    if (is_file($credentialsPath) && is_readable($credentialsPath)) {
        $loaded = require $credentialsPath;
        if (is_array($loaded)) {
            $credentials = $loaded;
        }
    }

    $timezone = $credentials['timezone'] ?? 'Africa/Johannesburg';
    if (is_string($timezone) && $timezone !== '') {
        date_default_timezone_set($timezone);
    }

    $to = trim((string) (getenv('ALERT_EMAIL_TO') ?: ($credentials['alert_email_to'] ?? '')));
    $from = trim((string) (getenv('ALERT_EMAIL_FROM') ?: ($credentials['alert_email_from'] ?? '')));

    $rawCooldown = getenv('ALERT_THROTTLE_SECONDS');
    if ($rawCooldown === false || $rawCooldown === '') {
        $rawCooldown = $credentials['alert_throttle_seconds'] ?? 900;
    }
    $cooldown = max(0, (int) $rawCooldown);

    $configuredLogDir = trim((string) (getenv('ALERT_LOG_DIR') ?: ($credentials['alert_log_dir'] ?? '')));
    $logsDir = $configuredLogDir !== '' ? rtrim($configuredLogDir, '/\\') : (__DIR__ . '/../logs');
    if (!is_dir($logsDir)) {
        @mkdir($logsDir, 0750, true);
    }

    return [
        'to'               => $to,
        'from'             => $from,
        'cooldown_seconds' => $cooldown,
        'state_file'       => $logsDir . '/.alert_state.json',
        'log_dir'          => $logsDir,
    ];
}

/**
 * Normalizes a short single-line string safe for email headers and summaries.
 */
function sanitizeAlertLine(string $value, int $maxLength = 300): string
{
    $cleaned = str_replace(["\r", "\n", "\0"], ' ', $value);
    $cleaned = preg_replace('/\s+/', ' ', $cleaned) ?? $cleaned;
    $cleaned = trim($cleaned);

    if (strlen($cleaned) > $maxLength) {
        return substr($cleaned, 0, $maxLength - 3) . '...';
    }

    return $cleaned;
}

/**
 * Sends a serious-problem alert email at most once per 15-minute window per key,
 * tracking suppressed occurrences and including the count in subsequent emails.
 *
 * @param string $key     Identifier for grouping identical problems (e.g., 'db_connection', 'backup_failed')
 * @param string $summary Short description of what went wrong
 * @param string $page    Page, endpoint, or script where the problem occurred
 * @param string $details Optional extra context (keep free of passwords/secrets)
 */
function sendSeriousAlert(string $key, string $summary, string $page = '', string $details = ''): bool
{
    $config = getAlertConfig();
    $cooldown = $config['cooldown_seconds'];

    $cleanKey = sanitizeAlertLine($key !== '' ? $key : 'general_alert', 100);
    $cleanSummary = sanitizeAlertLine($summary !== '' ? $summary : 'A serious system error occurred.', 300);
    $cleanPage = sanitizeAlertLine($page !== '' ? $page : ($_SERVER['REQUEST_URI'] ?? (PHP_SAPI . ' script')), 200);
    $cleanDetails = sanitizeAlertLine($details, 500);

    $now = time();
    $timestamp = date('Y-m-d H:i:s T', $now);

    $stateFile = $config['state_file'];
    $handle = @fopen($stateFile, 'c+');
    $shouldSend = true;
    $suppressedSinceLastSent = 0;
    $state = [];

    if ($handle !== false) {
        if (@flock($handle, LOCK_EX)) {
            $raw = stream_get_contents($handle);
            if (is_string($raw) && $raw !== '') {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $state = $decoded;
                }
            }

            $entry = $state[$cleanKey] ?? [
                'last_sent_at'   => 0,
                'suppressed_count' => 0,
            ];
            $lastSentAt = (int) ($entry['last_sent_at'] ?? 0);
            $currentSuppressed = (int) ($entry['suppressed_count'] ?? 0);

            if ($lastSentAt > 0 && ($now - $lastSentAt) < $cooldown) {
                $state[$cleanKey] = [
                    'last_sent_at'     => $lastSentAt,
                    'suppressed_count' => $currentSuppressed + 1,
                ];
                $shouldSend = false;
            } else {
                $suppressedSinceLastSent = $currentSuppressed;
                $shouldSend = true;
            }

            if ($shouldSend) {
                $state[$cleanKey] = [
                    'last_sent_at'     => $now,
                    'suppressed_count' => 0,
                ];
            }

            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?: '{}');
            fflush($handle);
            @flock($handle, LOCK_UN);
        }
        fclose($handle);
    }

    if (!$shouldSend) {
        return false;
    }

    // Total occurrences in this burst = 1 current alert + any suppressed repeats since last email
    $occurrenceCount = 1 + $suppressedSinceLastSent;

    if ($config['to'] === '') {
        error_log(
            sprintf(
                '[ALERT NOT SENT - NO RECIPIENT] key=%s occurrences=%d page=%s summary=%s',
                $cleanKey,
                $occurrenceCount,
                $cleanPage,
                $cleanSummary
            )
        );
        return false;
    }

    $subject = sprintf(
        '[%s Alert] %s (x%d)',
        defined('APP_NAME') ? APP_NAME : 'Attendance System',
        $cleanSummary,
        $occurrenceCount
    );

    $bodyLines = [
        'A serious problem was reported by the Attendance System.',
        '',
        'Time: ' . $timestamp,
        'Page / Source: ' . $cleanPage,
        'Occurrences (last window): ' . $occurrenceCount,
        'Summary: ' . $cleanSummary,
    ];

    if ($cleanDetails !== '') {
        $bodyLines[] = 'Details: ' . $cleanDetails;
    }

    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP/' . PHP_VERSION,
    ];

    if ($config['from'] !== '' && filter_var($config['from'], FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'From: ' . $config['from'];
    }

    $sent = @mail($config['to'], $subject, implode("\r\n", $bodyLines), implode("\r\n", $headers));

    if (!$sent) {
        error_log(
            sprintf(
                '[ALERT MAIL FAILED] to=%s key=%s occurrences=%d page=%s summary=%s',
                $config['to'],
                $cleanKey,
                $occurrenceCount,
                $cleanPage,
                $cleanSummary
            )
        );
        return false;
    }

    return true;
}

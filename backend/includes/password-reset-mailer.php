<?php

declare(strict_types=1);

/**
 * Sends a password-reset email with SMTP when configured and hosted mail()
 * as a fallback for deployments without Composer dependencies.
 */
function sendPasswordResetEmail(
    array $credentials,
    string $recipient,
    string $resetUrl
): bool {
    if (!filter_var($recipient, FILTER_VALIDATE_EMAIL) || !filter_var($resetUrl, FILTER_VALIDATE_URL)) {
        return false;
    }

    $subject = 'Password reset instructions';
    $safeResetUrl = htmlspecialchars($resetUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $htmlBody = '<p>Use the link below to reset your password. It expires in 30 minutes.</p>'
        . '<p><a href="' . $safeResetUrl . '" target="_blank" rel="noopener noreferrer" '
        . 'style="color:#2f6b75;font-weight:700;text-decoration:underline;">'
        . 'Reset your password</a></p>'
        . '<p>If the link does not open, copy and paste this address:</p>'
        . '<p><a href="' . $safeResetUrl . '" target="_blank" rel="noopener noreferrer">'
        . $safeResetUrl . '</a></p>';
    $textBody = 'Use this link to reset your password. It expires in 30 minutes:' . "\r\n"
        . $resetUrl;

    $smtp = $credentials['smtp'] ?? null;
    $smtpConfigured = is_array($smtp)
        && trim((string) ($smtp['host'] ?? '')) !== ''
        && trim((string) ($smtp['username'] ?? '')) !== ''
        && (string) ($smtp['password'] ?? '') !== ''
        && filter_var($smtp['from_email'] ?? '', FILTER_VALIDATE_EMAIL)
        && in_array(strtolower((string) ($smtp['encryption'] ?? '')), ['tls', 'ssl'], true)
        && (int) ($smtp['port'] ?? 0) >= 1
        && (int) ($smtp['port'] ?? 0) <= 65535;

    if ($smtpConfigured) {
        $autoloadPath = dirname(__DIR__, 2) . '/vendor/autoload.php';
        if (!is_file($autoloadPath)) {
            return false;
        }

        require_once $autoloadPath;
        if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
            return false;
        }

        $mailerClass = 'PHPMailer\\PHPMailer\\PHPMailer';
        $mailer = new $mailerClass(true);
        $mailer->isSMTP();
        $mailer->SMTPDebug = 0;
        $mailer->Host = trim((string) $smtp['host']);
        $mailer->SMTPAuth = true;
        $mailer->Username = trim((string) $smtp['username']);
        $mailer->Password = (string) $smtp['password'];
        $mailer->Port = (int) $smtp['port'];
        $mailer->SMTPSecure = strtolower((string) $smtp['encryption']) === 'ssl' ? 'ssl' : 'tls';
        $mailer->CharSet = 'UTF-8';
        $mailer->setFrom((string) $smtp['from_email'], (string) ($smtp['from_name'] ?? 'LC Attends'));
        $mailer->addAddress($recipient);
        $mailer->isHTML(true);
        $mailer->Subject = $subject;
        $mailer->Body = $htmlBody;
        $mailer->AltBody = $textBody;

        return $mailer->send();
    }

    if (!function_exists('mail')) {
        return false;
    }

    $baseUrl = trim((string) ($credentials['base_url'] ?? ''));
    $host = parse_url($baseUrl, PHP_URL_HOST);
    $fromEmail = trim((string) ($credentials['alert_email_from'] ?? ''));
    if (!filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
        $fromEmail = is_string($host) && $host !== ''
            ? 'noreply@' . $host
            : '';
    }
    if (!filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $boundary = 'b_' . bin2hex(random_bytes(12));
    $headers = [
        'From: LC Attends <' . $fromEmail . '>',
        'Reply-To: ' . $fromEmail,
        'MIME-Version: 1.0',
        'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
    ];
    $body = '--' . $boundary . "\r\n"
        . "Content-Type: text/plain; charset=UTF-8\r\n"
        . "Content-Transfer-Encoding: 8bit\r\n\r\n"
        . $textBody . "\r\n"
        . '--' . $boundary . "\r\n"
        . "Content-Type: text/html; charset=UTF-8\r\n"
        . "Content-Transfer-Encoding: 8bit\r\n\r\n"
        . $htmlBody . "\r\n"
        . '--' . $boundary . '--';

    return mail($recipient, $subject, $body, implode("\r\n", $headers));
}

<?php

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/password-reset-mailer.php';

sendNoCacheHeaders();
header('Referrer-Policy: no-referrer');
startSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Invalid request.');
}

// Reject forged cross-site submissions, as login does. A missing or stale token
// just returns the person to the form, which issues a fresh one; nothing is
// sent and nothing about the account is revealed.
if (!validateCsrfToken()) {
    redirectTo('/frontend/pages/auth/forgot-password.php');
}

$genericMessage = 'If an active account matches that email address, reset instructions will be sent.';
$redirectWithGenericMessage = static function () use ($genericMessage): void {
    $_SESSION['password_reset_request_message'] = $genericMessage;
    redirectTo('/frontend/pages/auth/forgot-password.php');
};

$email = $_POST['email'] ?? '';
if (!is_string($email) || !filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
    $redirectWithGenericMessage();
}
$email = trim($email);

$credentialsPath = __DIR__ . '/config/credentials.php';
if (!is_file($credentialsPath)) {
    error_log('Password reset email is not configured.');
    $redirectWithGenericMessage();
}

try {
    $credentials = require $credentialsPath;
    $baseUrl = is_array($credentials) ? rtrim(trim((string)($credentials['base_url'] ?? '')), '/') : '';
    if ($baseUrl === '') {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = trim((string) ($_SERVER['HTTP_HOST'] ?? ''));
        $baseUrl = $host !== '' ? $scheme . '://' . $host : '';
    }
    $baseUrlParts = filter_var($baseUrl, FILTER_VALIDATE_URL) ? parse_url($baseUrl) : false;

    if (
        !is_array($baseUrlParts) ||
        !in_array(strtolower((string)($baseUrlParts['scheme'] ?? '')), ['http', 'https'], true) ||
        empty($baseUrlParts['host']) ||
        isset($baseUrlParts['user']) ||
        isset($baseUrlParts['pass']) ||
        isset($baseUrlParts['query']) ||
        isset($baseUrlParts['fragment'])
    ) {
        error_log('Password reset email is not configured.');
        $redirectWithGenericMessage();
    }

    $pdo = getDatabaseConnection();
    $staffQuery = $pdo->prepare('SELECT staff_id FROM staff WHERE email = :email AND is_active = 1 LIMIT 1');
    $staffQuery->execute([':email' => $email]);
    $staff = $staffQuery->fetch();

    if (!$staff) {
        $redirectWithGenericMessage();
    }

    // Throttle per account so the form cannot be used to flood someone's inbox:
    // at most one reset email every 2 minutes and five per hour. Over the limit
    // the person still sees the same generic message, so nothing is revealed.
    $recentRequests = $pdo->prepare(
        'SELECT COUNT(*) AS in_last_hour, '
        . 'COALESCE(SUM(created_at > (NOW() - INTERVAL 2 MINUTE)), 0) AS in_last_two_minutes '
        . 'FROM password_reset_tokens '
        . 'WHERE staff_id = :staff_id AND created_at > (NOW() - INTERVAL 1 HOUR)'
    );
    $recentRequests->execute([':staff_id' => $staff['staff_id']]);
    $recentCounts = $recentRequests->fetch();

    if ((int) $recentCounts['in_last_hour'] >= 5 || (int) $recentCounts['in_last_two_minutes'] > 0) {
        $redirectWithGenericMessage();
    }

    $token = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $token);
    $resetUrl = $baseUrl . '/frontend/pages/auth/reset-password.php#token=' . rawurlencode($token);

    $pdo->beginTransaction();
    $tokenInsert = $pdo->prepare(
        'INSERT INTO password_reset_tokens (staff_id, token_hash, expires_at) '
        . 'VALUES (:staff_id, :token_hash, DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 30 MINUTE))'
    );
    $tokenInsert->execute([
        ':staff_id' => $staff['staff_id'],
        ':token_hash' => $tokenHash,
    ]);

    if (!sendPasswordResetEmail($credentials, $email, $resetUrl)) {
        throw new RuntimeException('Password reset email could not be sent.');
    }

    $pdo->commit();
} catch (Throwable $exception) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Password reset request could not be completed.');
}

$redirectWithGenericMessage();

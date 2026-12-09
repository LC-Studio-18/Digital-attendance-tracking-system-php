<?php

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/config/database.php';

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
    header('Location: /frontend/pages/auth/forgot-password.php');
    exit;
}

$genericMessage = 'If an active account matches that email address, reset instructions will be sent.';
$redirectWithGenericMessage = static function () use ($genericMessage): void {
    $_SESSION['password_reset_request_message'] = $genericMessage;
    header('Location: /frontend/pages/auth/forgot-password.php');
    exit;
};

$email = $_POST['email'] ?? '';
if (!is_string($email) || !filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
    $redirectWithGenericMessage();
}
$email = trim($email);

$credentialsPath = __DIR__ . '/config/credentials.php';
$autoloadPath = dirname(__DIR__) . '/vendor/autoload.php';
if (!is_file($credentialsPath) || !is_file($autoloadPath)) {
    error_log('Password reset email is not configured.');
    $redirectWithGenericMessage();
}

try {
    $credentials = require $credentialsPath;
    $smtp = is_array($credentials) ? ($credentials['smtp'] ?? null) : null;
    $baseUrl = is_array($credentials) ? rtrim(trim((string)($credentials['base_url'] ?? '')), '/') : '';
    $baseUrlParts = filter_var($baseUrl, FILTER_VALIDATE_URL) ? parse_url($baseUrl) : false;

    if (
        !is_array($smtp) ||
        trim((string)($smtp['host'] ?? '')) === '' ||
        trim((string)($smtp['username'] ?? '')) === '' ||
        trim((string)($smtp['password'] ?? '')) === '' ||
        !filter_var($smtp['from_email'] ?? '', FILTER_VALIDATE_EMAIL) ||
        !in_array(strtolower((string)($smtp['encryption'] ?? '')), ['tls', 'ssl'], true) ||
        (int)($smtp['port'] ?? 0) < 1 ||
        (int)($smtp['port'] ?? 0) > 65535 ||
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

    require_once $autoloadPath;
    if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
        error_log('Password reset email dependency is unavailable.');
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

    $mailerClass = 'PHPMailer\\PHPMailer\\PHPMailer';
    $mailer = new $mailerClass(true);
    $mailer->isSMTP();
    $mailer->SMTPDebug = 0;
    $mailer->Host = trim((string)$smtp['host']);
    $mailer->SMTPAuth = true;
    $mailer->Username = trim((string)$smtp['username']);
    $mailer->Password = (string)$smtp['password'];
    $mailer->Port = (int)$smtp['port'];
    $mailer->SMTPSecure = strtolower((string)$smtp['encryption']) === 'ssl'
           ? 'ssl'
           : 'tls';
    $mailer->CharSet = 'UTF-8';
    $mailer->setFrom((string)$smtp['from_email'], (string)($smtp['from_name'] ?? 'LC Attends'));
    $mailer->addAddress($email);
    $mailer->isHTML(true);
    $mailer->Subject = 'Password reset instructions';
    $escapedResetUrl = htmlspecialchars($resetUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $mailer->Body = '<p>Use the link below to reset your password. It expires in 30 minutes.</p>'
        . '<p><a href="' . $escapedResetUrl . '">Reset password</a></p>';
    $mailer->AltBody = 'Use this link to reset your password. It expires in 30 minutes: ' . $resetUrl;
    $mailer->send();

    $pdo->commit();
} catch (Throwable $exception) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Password reset request could not be completed.');
}

$redirectWithGenericMessage();

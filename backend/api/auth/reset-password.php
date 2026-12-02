<?php

require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';

sendNoCacheHeaders();
header('Referrer-Policy: no-referrer');
startSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Invalid request.');
}

$failureMessage = 'The reset link is invalid or expired, or the password could not be reset. Request a new link.';
$redirectToLogin = static function (string $message): void {
    $_SESSION['password_reset_message'] = $message;
    header('Location: /frontend/login.php?reset=error');
    exit;
};

$token = $_POST['token'] ?? '';
$newPassword = $_POST['new_password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

if (
    !is_string($token) ||
    preg_match('/\A[a-f0-9]{64}\z/', $token) !== 1 ||
    !is_string($newPassword) ||
    !is_string($confirmPassword)
) {
    $redirectToLogin($failureMessage);
}

$passwordLength = function_exists('mb_strlen') ? mb_strlen($newPassword, 'UTF-8') : strlen($newPassword);
if ($passwordLength < 8 || strlen($newPassword) > 1024 || $newPassword !== $confirmPassword) {
    $redirectToLogin($failureMessage);
}

$pdo = null;
if (!is_file(__DIR__ . '/../../config/credentials.php')) {
    error_log('Password reset could not be completed.');
    $redirectToLogin($failureMessage);
}

try {
    $pdo = getDatabaseConnection();
    $pdo->beginTransaction();

    $tokenQuery = $pdo->prepare(
        'SELECT reset_token.token_id, reset_token.staff_id '
        . 'FROM password_reset_tokens AS reset_token '
        . 'INNER JOIN staff ON staff.staff_id = reset_token.staff_id AND staff.is_active = 1 '
        . 'WHERE reset_token.token_hash = :token_hash '
        . 'AND reset_token.expires_at > CURRENT_TIMESTAMP '
        . 'AND reset_token.used_at IS NULL '
        . 'FOR UPDATE'
    );
    $tokenQuery->execute([':token_hash' => hash('sha256', $token)]);
    $resetRecord = $tokenQuery->fetch();

    if (!$resetRecord) {
        $pdo->rollBack();
        $redirectToLogin($failureMessage);
    }

    $passwordUpdate = $pdo->prepare(
        'UPDATE staff SET password_hash = :password_hash '
        . 'WHERE staff_id = :staff_id AND is_active = 1'
    );
    $passwordUpdate->execute([
        ':password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
        ':staff_id' => $resetRecord['staff_id'],
    ]);

    $tokenUse = $pdo->prepare(
        'UPDATE password_reset_tokens SET used_at = CURRENT_TIMESTAMP '
        . 'WHERE token_id = :token_id AND used_at IS NULL AND expires_at > CURRENT_TIMESTAMP'
    );
    $tokenUse->execute([':token_id' => $resetRecord['token_id']]);

    if ($passwordUpdate->rowCount() !== 1 || $tokenUse->rowCount() !== 1) {
        $pdo->rollBack();
        $redirectToLogin($failureMessage);
    }

    $pdo->commit();
} catch (Throwable $exception) {
    if ($pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Password reset could not be completed.');
    $redirectToLogin($failureMessage);
}

$_SESSION['password_reset_message'] = 'Your password has been reset. You can now sign in.';
header('Location: /frontend/login.php?reset=success');
exit;

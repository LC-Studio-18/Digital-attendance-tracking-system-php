<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/Staff.php';
require_once __DIR__ . '/../../includes/login-controller.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/error-handler.php';

const LOGIN_MAX_ATTEMPTS = 5;
const LOGIN_LOCKOUT_MINUTES = 5;

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    sendJsonError(405, 'Use POST to log in.', 'METHOD_NOT_ALLOWED');
}

if (!validateCsrfToken()) {
    sendJsonError(403, 'Invalid or missing CSRF token.', 'CSRF_INVALID');
}

try {
    $pdo = getDatabaseConnection();
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $count = $pdo->prepare(
        'SELECT COUNT(*)
         FROM login_attempts
         WHERE attempted_at > (NOW() - INTERVAL ' . LOGIN_LOCKOUT_MINUTES . ' MINUTE)
         AND (ip = :ip OR email = :email)'
    );
    $count->execute([':ip' => $ip, ':email' => $email]);
    if ((int) $count->fetchColumn() >= LOGIN_MAX_ATTEMPTS) {
        setLoginError(
            'Too many attempts. Try again in ' . LOGIN_LOCKOUT_MINUTES . ' minutes.'
        );
        redirectTo('/frontend/login.php');
    }
    $staffModel = new Staff($pdo);
    $login = new LoginController($staffModel);
    $result = $login->handleLogin($_POST);

    if ($result['success']) {
        $pdo->prepare('DELETE FROM login_attempts WHERE email = :email')->execute([':email' => $email]);
        $user = $result['user'];

        startAuthenticatedSession([
            'staff_id' => $user['staff_id'],
            'role' => $user['role'],
        ]);

        $_SESSION['name'] = trim(
            $user['first_name'] . ' ' . $user['last_name']
        );

        $dashboard = $user['role'] === 'admin'
            ? '/frontend/dashboard-admin.php'
            : '/frontend/pages/staff/dashboard.php';
        redirectTo($dashboard);
    }

    $pdo->prepare('INSERT INTO login_attempts (ip, email) VALUES (:ip, :email)')->execute([':ip' => $ip, ':email' => $email]);
    setLoginError($result['error']);
    $_SESSION['old_email'] = is_string($_POST['email'] ?? null)
        ? trim($_POST['email'])
        : '';
    redirectTo('/frontend/login.php');
} catch (Throwable $e) {
    error_log($e->getMessage());

    setLoginError('Unable to sign in. Please try again.');
    $_SESSION['old_email'] = is_string($_POST['email'] ?? null)
        ? trim($_POST['email'])
        : '';
    redirectTo('/frontend/login.php');
}

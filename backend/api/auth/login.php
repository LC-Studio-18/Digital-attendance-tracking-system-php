<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/Staff.php';
require_once __DIR__ . '/../../includes/login-controller.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/error-handler.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    sendJsonError(405, 'Use POST to log in.', 'METHOD_NOT_ALLOWED');
}

if (!validateCsrfToken()) {
    sendJsonError(403, 'Invalid or missing CSRF token.', 'CSRF_INVALID');
}

try {
    $pdo = getDatabaseConnection();
    $staffModel = new Staff($pdo);
    $login = new LoginController($staffModel);
    $result = $login->handleLogin($_POST);

    if ($result['success']) {
        $user = $result['user'];

        startAuthenticatedSession([
            'staff_id' => $user['staff_id'],
            'role' => $user['role'],
        ]);

        $_SESSION['name'] = trim(
            $user['first_name'] . ' ' . $user['last_name']
        );

        redirectTo('/frontend/index.php');
    }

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

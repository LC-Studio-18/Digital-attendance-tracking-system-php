<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/Staff.php';
require_once __DIR__ . '/../../includes/login-controller.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/Staff.php';
require_once __DIR__ . '/../../includes/login-controller.php';
require_once __DIR__ . '/../../includes/session.php';

$scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$projectPath = '';
if (preg_match('~^(.*)/(?:backend/api/auth/login|frontend/login-submit)\.php$~', $scriptName, $matches) === 1) {
  $projectPath = $matches[1];
}
$loginUrl = $projectPath . '/frontend/login.php';
$indexUrl = $projectPath . '/frontend/index.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
  redirectTo($loginUrl);
}

try {
    $pdo = getDatabaseConnection();

    $staffModel = new Staff($pdo);
    $login = new LoginController($staffModel);

    $result = $login->handleLogin($_POST);

    $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'], 4), '/\\');

    if ($result['success']) {
        $user = $result['user'];

        startAuthenticatedSession([
            'staff_id' => $user['staff_id'],
            'role' => $user['role'],
        ]);

        $_SESSION['name'] = trim(
            $user['first_name'] . ' ' . $user['last_name']
        );

        header('Location:  /dashboard-admin.php');
        exit;
    }

    $_SESSION['login_error'] = $result['error'];
    $_SESSION['old_email'] = trim($_POST['email'] ?? '');

    header('Location: /login.php');
exit;

} catch (Throwable $e) {
    error_log($e->getMessage());

    $_SESSION['login_error'] = 'Unable to sign in. Please try again.';

    $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'], 4), '/\\');
    header('Location:  /dashboard-admin.php');
        exit;
}
<?php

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

  header('Location: ' . $indexUrl);
  exit;
}

setLoginError($result['error']);
redirectTo($loginUrl);

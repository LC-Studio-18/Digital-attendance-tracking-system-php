<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/Staff.php';
require_once __DIR__ . '/../../includes/login-controller.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/functions.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
  redirectTo('/frontend/login.php');
  exit;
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

  redirectTo('/frontend/index.php');
}

setLoginError($result['error']);
redirectTo('/frontend/login.php');

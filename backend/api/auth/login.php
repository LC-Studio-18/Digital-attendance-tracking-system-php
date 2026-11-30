<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/staff.php';
require_once __DIR__ . '/../../includes/login-controller.php';
require_once __DIR__ . '/../../includes/session.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: /login.php');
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

  header('Location: /index.php');
  exit;
}

setLoginError($result['error']);
redirectTo('/login.php');

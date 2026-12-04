<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/Staff.php';
require_once __DIR__ . '/../../includes/login-controller.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/functions.php';

// Only POST requests are allowed.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('/frontend/login.php');
}

// Connect to the database.
$pdo = getDatabaseConnection();

$staffModel = new Staff($pdo);
$login = new LoginController($staffModel);

// Process login credentials.
$result = $login->handleLogin($_POST);

// Handle successful login.
if ($result['success']) {
    $user = $result['user'];

    startAuthenticatedSession([
        'staff_id' => $user['staff_id'],
        'role' => $user['role'],
    ]);

    redirectTo('/frontend/index.php');
}

// Handle failed login.
setLoginError($result['error']);
redirectTo('/frontend/login.php');
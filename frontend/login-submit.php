<?php

require_once __DIR__ . '/../backend/includes/session.php';

startSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('/login.php');
}

$backendHandler = __DIR__ . '/../backend/api/auth/login.php';

if (!file_exists($backendHandler)) {
    setLoginError('Backend handler (backend/api/auth/login.php) not found.');
    $_SESSION['old_email'] = trim($_POST['email'] ?? '');
    redirectTo('/login.php');
}

require_once $backendHandler;

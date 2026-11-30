<?php
require_once __DIR__ . '/../backend/includes/session.php';
startSession();

$loginError = isset($_SESSION['login_error']) ? (string) $_SESSION['login_error'] : '';
$oldEmail = isset($_SESSION['old_email']) ? (string) $_SESSION['old_email'] : '';

unset($_SESSION['login_error'], $_SESSION['old_email']);

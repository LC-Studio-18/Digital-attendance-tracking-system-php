<?php

declare(strict_types=1);

require_once __DIR__ . '/../backend/includes/functions.php';

requireLogin();

$dashboard = $_SESSION['role'] === 'admin'
    ? '/frontend/dashboard-admin.php'
    : '/frontend/pages/staff/dashboard.php';
redirectTo($dashboard);

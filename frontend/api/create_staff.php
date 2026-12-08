<?php

declare(strict_types=1);

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && (($_GET['list'] ?? '') === '1')) {
    require __DIR__ . '/../../backend/api/admin/staff-list.php';
    exit;
}

require __DIR__ . '/../../backend/api/auth/admin/create-staff.php';

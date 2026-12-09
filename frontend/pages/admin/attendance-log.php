<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../backend/includes/functions.php';
require_once __DIR__ . '/../../../backend/includes/session.php';

sendNoCacheHeaders();
requireAdmin();
redirectTo('/frontend/pages/admin/history.php');

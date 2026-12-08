<?php
// frontend/includes/attendance-history-bridge.php

declare(strict_types=1);

// This file acts as a bridge.
// Because the browser cannot access the 'backend' folder directly,
// it sends the request here, and this file immediately hands it over
// to the real API file in the backend.

if (($_GET['export'] ?? '') === '1') {
    require_once __DIR__ . '/../../backend/api/export-attendance-csv.php';
}

require_once __DIR__ . '/../../backend/api/admin/attendance-history.php';

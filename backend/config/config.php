<?php

declare(strict_types=1);

define('APP_NAME', 'Attendance System');
define('APP_ENV', getenv('APP_ENV') ?: 'production');
define('APP_DEBUG', getenv('APP_DEBUG') === 'true');
define('BASE_URL', getenv('BASE_URL') ?: '/');

// Error display & logging settings
$showErrors = (APP_ENV === 'local') || APP_DEBUG;

ini_set('log_errors', '1');
error_reporting(E_ALL);

ini_set('display_errors', $showErrors ? '1' : '0');
ini_set('display_startup_errors', $showErrors ? '1' : '0');
define(
    'APP_LOG_DIR',
    rtrim(getenv('APP_LOG_DIR') ?: (__DIR__ . '/../logs'), '/\\')
);

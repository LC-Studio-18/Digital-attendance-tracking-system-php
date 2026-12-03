<?php

declare(strict_types=1);

define('APP_NAME', 'Attendance System');
define('APP_ENV', getenv('APP_ENV') ?: 'production');
define('APP_DEBUG', getenv('APP_DEBUG') === 'true');
define('BASE_URL', getenv('BASE_URL') ?: '/');
define(
    'APP_LOG_DIR',
    rtrim(getenv('APP_LOG_DIR') ?: (__DIR__ . '/../logs'), '/\\')
);

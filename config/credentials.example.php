<?php
/**
 * Copy this file to backend/config/credentials.php and fill in your real values.
 * backend/config/credentials.php is git-ignored: never commit real credentials.
 */
return [
    'environment' => '',           // use 'qa' for QA; production must be marked 'production'
    'base_url' => '',              // absolute application URL, e.g. https://attendance.example.com
    'smtp' => [
        'host' => '',
        'port' => 587,
        'username' => '',
        'password' => '',
        'encryption' => 'tls',
        'from_email' => '',
        'from_name' => 'LC Attends',
    ],
    'host'     => '127.0.0.1',
    'port'     => 3307,                 // use 3307 if your local MySQL runs on 3307
    'database' => 'attendance_db',
    'username' => 'attendance_app',     // limited user, NOT root
    'password' => 'CHANGE_ME',
    'timezone' => 'Africa/Johannesburg',
];

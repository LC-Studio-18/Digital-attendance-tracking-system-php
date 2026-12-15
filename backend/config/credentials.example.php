<?php
/**
 * Copy this file to backend/config/credentials.php and fill in your real values.
 * backend/config/credentials.php is git-ignored: never commit real credentials.
 */
return [
    'host'     => '127.0.0.1',
    'port'     => 3306,                 // use 3307 if your local MySQL runs on 3307
    'database' => 'attendance_db',
    'username' => 'attendance_app',     // limited user, NOT root
    'password' => 'CHANGE_ME',
    'timezone' => 'Africa/Johannesburg',
    'base_url' => 'https://your-domain.example',
    // Optional: authenticated SMTP is preferred. If omitted, the server's mail()
    // transport is used.
    'smtp' => [
        'host' => 'smtp.your-domain.example',
        'port' => 465,
        'encryption' => 'ssl',
        'username' => 'noreply@your-domain.example',
        'password' => 'CHANGE_ME',
        'from_email' => 'noreply@your-domain.example',
        'from_name' => 'LC Attends',
    ],
];

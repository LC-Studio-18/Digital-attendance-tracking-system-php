<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../includes/functions.php';

// Prevent the token response from being cached.
sendNoCacheHeaders();

// Generate or retrieve the token for this session.
$token = generateCsrfToken();

// Return the token as JSON.
sendJsonResponse(
    200,
    true,
    'CSRF token generated.',
    ['csrf_token' => $token]
);

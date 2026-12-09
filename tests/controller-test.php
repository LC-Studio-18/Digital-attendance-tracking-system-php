<?php

declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only.'); }

$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['REQUEST_URI'] = '/backend/api/clock-in';
$_SERVER['HTTP_ACCEPT'] = 'application/json';

require __DIR__ . '/../backend/controllers/clock-in.php';
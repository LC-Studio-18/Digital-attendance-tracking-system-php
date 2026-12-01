<?php

declare(strict_types=1);

$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['REQUEST_URI'] = '/backend/api/clock-in';
$_SERVER['HTTP_ACCEPT'] = 'application/json';

require __DIR__ . '/../backend/controllers/clock-in.php';
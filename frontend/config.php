<?php
$scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$frontendPosition = strpos($scriptName, '/frontend/');
$frontendPath = $frontendPosition === false
    ? ''
    : substr($scriptName, 0, $frontendPosition + strlen('/frontend'));

return [
    'status_endpoint' => $frontendPath . '/clock-in-status.php',
];

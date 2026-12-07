<?php
$scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$frontendPosition = strpos($scriptName, '/frontend/');
$projectPath = $frontendPosition === false ? '' : substr($scriptName, 0, $frontendPosition);

return [
    'status_endpoint' => $projectPath . '/backend/api/attendance/status.php',
];

<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../includes/functions.php';

requireAdmin();

// http_response_code(501);
// header('Content-Type: application/json; charset=utf-8');

// echo json_encode([
    // 'error' => 'Not implemented',
    // 'message' => 'Staff creation is not available yet.'
// ]);

$data = json_decode(file_get_contents('php://input'), true);
$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$role = trim($data['role'] ?? 'Staff');

if ($name === ' ' || $email === '') {
    http_response_code(400);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode ([ 'error' => 'Validation failed', 'message' => 'Name and email are required.' ]);
    exit;
}

$stmt = $GLOBALS['pdo']->prepare("SELECT staff_id FROM staff WHERE email = ?");
$stmt->execute([$email]);
if ($stmt -> fetch()) {
    http_response_code(409);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode ([ 'error' => 'Conflict', 'message' => 'Email already exists.' ]);
    exit;
}

$defaultPassword =  'LCAttends2026!';
$passwordHash = password_hash($defaultPassword, PASSWORD_DEFAULT);

$stmt = $GLOBALS['pdo']->prepare("INSERT INTO staff (name, email, password_hash, role, is_active) VALUES (?, ?, ?, ?, 1)");
$stmt->execute([$name, $email, $passwordHash, $role]);

http_response_code(200);
header('Content-Type: application/json; charset=utf-8');
echo json_encode ([ 'error' => null, 'message' => 'Staff account created successfully.', "data" => ['email' => $email, 'role' => $role, 'default_password' => $defaultPassword ]]);
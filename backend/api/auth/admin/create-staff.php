<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../includes/session.php';
sendNoCacheHeaders();
require_once __DIR__ . '/../../../includes/response.php';
require_once __DIR__ . '/../../../includes/functions.php';
require_once __DIR__ . '/../../../config/database.php';

requireAdminApi();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    sendJsonResponse(405, false, 'Method not allowed.');
}

if (!validateCsrfToken()) {
    sendJsonResponse(403, false, 'Invalid or missing CSRF token.');
}

$contentType = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]));
if ($contentType !== 'application/json') {
    sendJsonResponse(400, false, 'A JSON request body is required.');
}

$requestBody = file_get_contents('php://input');
try {
    $data = json_decode($requestBody, true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $exception) {
    sendJsonResponse(400, false, 'Malformed JSON request body.');
}

if (!is_array($data) || array_is_list($data)) {
    sendJsonResponse(400, false, 'A JSON object is required.');
}

$requiredFields = ['first_name', 'last_name', 'email'];
foreach ($requiredFields as $field) {
    if (!isset($data[$field]) || !is_string($data[$field]) || trim($data[$field]) === '') {
        sendJsonResponse(400, false, 'All required staff fields must be provided.');
    }
}

if (
    (array_key_exists('employee_number', $data) && !is_string($data['employee_number'])) ||
    (array_key_exists('role', $data) && !is_string($data['role']))
) {
    sendJsonResponse(400, false, 'One or more staff fields are invalid.');
}

$employeeNumber = isset($data['employee_number']) && is_string($data['employee_number'])
    ? trim($data['employee_number'])
    : 'EMP-' . strtoupper(bin2hex(random_bytes(6)));
$firstName = trim($data['first_name']);
$lastName = trim($data['last_name']);
$email = trim($data['email']);
$role = isset($data['role']) && is_string($data['role']) ? trim($data['role']) : 'staff';

if (
    strlen($employeeNumber) > 20 ||
    strlen($firstName) > 50 ||
    strlen($lastName) > 50 ||
    strlen($email) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !in_array($role, ['staff'], true)
) {
    sendJsonResponse(400, false, 'One or more staff fields are invalid.');
}

try {
    $pdo = getDatabaseConnection();

    $existingEmail = $pdo->prepare('SELECT staff_id FROM staff WHERE email = :email LIMIT 1');
    $existingEmail->execute([':email' => $email]);
    if ($existingEmail->fetch(PDO::FETCH_ASSOC)) {
        sendJsonResponse(400, false, 'Email already exists.');
    }

    $temporaryPassword = bin2hex(random_bytes(16));
    if (!validatePassword($temporaryPassword)) {
        throw new RuntimeException('Generated temporary password does not meet password requirements.');
    }

    $insert = $pdo->prepare(
        'INSERT INTO staff (employee_number, first_name, last_name, email, password_hash, role, is_active) '
        . 'VALUES (:employee_number, :first_name, :last_name, :email, :password_hash, :role, 1)'
    );
    $insert->execute([
        ':employee_number' => $employeeNumber,
        ':first_name' => $firstName,
        ':last_name' => $lastName,
        ':email' => $email,
        ':password_hash' => password_hash($temporaryPassword, PASSWORD_DEFAULT),
        ':role' => $role,
    ]);

    sendJsonResponse(200, true, 'Staff account created successfully.', [
        'staff_id' => (int) $pdo->lastInsertId(),
        'employee_number' => $employeeNumber,
        'first_name' => $firstName,
        'last_name' => $lastName,
        'email' => $email,
        'role' => $role,
        'is_active' => 1,
        'temporary_password' => $temporaryPassword,
    ]);
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000' || $exception->getCode() === 23000) {
        sendJsonResponse(400, false, 'A staff member with that employee number or email already exists.');
    }

    error_log('Staff account creation failed.');
    sendJsonResponse(500, false, 'Unable to create staff account.');
} catch (Throwable $exception) {
    error_log('Staff account creation failed.');
    sendJsonResponse(500, false, 'Unable to create staff account.');
}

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

if (!is_array($data) || isListArray($data)) {
    sendJsonResponse(400, false, 'A JSON object is required.');
}

require __DIR__ . '/../../../../frontend/includes/department-options.php';
$requiredFields = ['first_name', 'last_name', 'email', 'department'];
foreach ($requiredFields as $field) {
    if (!isset($data[$field]) || !is_string($data[$field]) || trim($data[$field]) === '') {
        sendJsonResponse(400, false, 'The ' . $field . ' field is required.');
    }
}

if (array_key_exists('role', $data) && !is_string($data['role'])) {
    sendJsonResponse(400, false, 'One or more staff fields are invalid.');
}

$employeeNumberWasGenerated = !array_key_exists('employee_number', $data);
if ($employeeNumberWasGenerated) {
    $employeeNumber = 'EMP-' . strtoupper(bin2hex(random_bytes(6)));
} else {
    if (!is_string($data['employee_number'])) {
        sendJsonResponse(400, false, 'One or more staff fields are invalid.');
    }

    $employeeNumber = trim($data['employee_number']);
    if ($employeeNumber === '') {
        sendJsonResponse(400, false, 'One or more staff fields are invalid.');
    }
}

$firstName = trim($data['first_name']);
$lastName = trim($data['last_name']);
$email = trim($data['email']);
$department = trim($data['department']);
$role = isset($data['role']) && is_string($data['role']) ? trim($data['role']) : 'staff';

if (
    strlen($employeeNumber) > 20 ||
    strlen($firstName) > 50 ||
    strlen($lastName) > 50 ||
    strlen($email) > 100 ||
    strlen($department) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !in_array($department, $departmentOptions, true) ||
    !in_array($role, ['staff', 'admin'], true)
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

    $existingNumber = $pdo->prepare('SELECT staff_id FROM staff WHERE employee_number = :employee_number LIMIT 1');
    $existingNumber->execute([':employee_number' => $employeeNumber]);
    if ($existingNumber->fetch(PDO::FETCH_ASSOC)) {
        sendJsonResponse(400, false, 'Employee number already exists.');
    }

    $temporaryPassword = generateTemporaryPassword();
    if (!validatePassword($temporaryPassword)) {
        throw new RuntimeException('Generated temporary password does not meet password requirements.');
    }

    $insert = $pdo->prepare(
        'INSERT INTO staff (employee_number, first_name, last_name, email, department, password_hash, role, is_active) '
        . 'VALUES (:employee_number, :first_name, :last_name, :email, :department, :password_hash, :role, 1)'
    );
    $passwordHash = password_hash($temporaryPassword, PASSWORD_DEFAULT);
    $maxInsertAttempts = $employeeNumberWasGenerated ? 3 : 1;
    for ($attempt = 1; $attempt <= $maxInsertAttempts; $attempt++) {
        try {
            $insert->execute([
                ':employee_number' => $employeeNumber,
                ':first_name' => $firstName,
                ':last_name' => $lastName,
                ':email' => $email,
                ':department' => $department,
                ':password_hash' => $passwordHash,
                ':role' => $role,
            ]);
            break;
        } catch (PDOException $exception) {
            $isEmployeeNumberCollision =
                ($exception->getCode() === '23000' || $exception->getCode() === 23000) &&
                isset($exception->errorInfo[1], $exception->errorInfo[2]) &&
                (int) $exception->errorInfo[1] === 1062 &&
                strpos($exception->errorInfo[2], 'uq_staff_employee_number') !== false;

            if (!$employeeNumberWasGenerated || !$isEmployeeNumberCollision || $attempt === $maxInsertAttempts) {
                throw $exception;
            }

            $employeeNumber = 'EMP-' . strtoupper(bin2hex(random_bytes(6)));
        }
    }

    sendJsonResponse(200, true, 'Staff account created successfully.', [
        'staff_id' => (int) $pdo->lastInsertId(),
        'employee_number' => $employeeNumber,
        'first_name' => $firstName,
        'last_name' => $lastName,
        'email' => $email,
        'department' => $department,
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

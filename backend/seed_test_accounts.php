<?php
// Prevent the test-account seeder from being accessed through a browser.
if (PHP_SAPI !== 'cli') {
    // Return HTTP 403 when browser access is attempted.
    http_response_code(403);

    // Stop execution before any test accounts are created.
    exit('Access denied. This script can only be run from the command line.');
}

// Require an explicit non-production environment before loading the DB connection.
$credentialsPath = __DIR__ . '/config/credentials.php';
if (!is_file($credentialsPath)) {
    fwrite(STDERR, "Seeder refused: configure backend/config/credentials.php with environment set to local or qa.\n");
    exit(1);
}

$credentials = require $credentialsPath;
if (
    !is_array($credentials) ||
    !isset($credentials['environment']) ||
    !is_string($credentials['environment']) ||
    !in_array($credentials['environment'], ['local', 'qa'], true)
) {
    fwrite(STDERR, "Seeder refused: credentials environment must be explicitly set to local or qa.\n");
    exit(1);
}

// Load the shared database connection function.
require_once __DIR__ . '/config/database.php';

// Retrieve the shared PDO database connection.
$pdo = getDatabaseConnection();

if (!$pdo instanceof PDO) {
  throw new RuntimeException('Database configuration did not provide a PDO connection.');
}

$accounts = [
  // active staff
  ['employee_number' => 'QA-TEST-001', 'first_name' => 'QA Intern', 'last_name' => 'Testaccount', 'email' => 'intern@lifechoices.test', 'password' => 'LCAttends2026!', 'role' => 'staff', 'is_active' => 1],
  // active admin
  ['employee_number' => 'QA-TEST-002', 'first_name' => 'QA Admin', 'last_name' => 'Testaccount', 'email' => 'admin@test.com', 'password' => 'Admin123!', 'role' => 'admin', 'is_active' => 1],
  // deactivated
  ['employee_number' => 'QA-TEST-003', 'first_name' => 'QA Deactivated', 'last_name' => 'Testaccount', 'email' => 'deactivated@test.com', 'password' => 'Deactivated123!', 'role' => 'staff', 'is_active' => 0],
];

$sql = "INSERT INTO staff (employee_number, first_name, last_name, email, password_hash, role, is_active) VALUES (:employee_number, :first_name, :last_name, :email, :password_hash, :role, :is_active) ON DUPLICATE KEY UPDATE employee_number = VALUES(employee_number), first_name = VALUES(first_name), last_name = VALUES(last_name), password_hash = VALUES(password_hash), role = VALUES(role), is_active = VALUES(is_active)";

$stmt = $pdo->prepare($sql);

foreach ($accounts as $acc) {
  $stmt->execute([
    ':employee_number' => $acc['employee_number'],
    ':first_name' => $acc['first_name'],
    ':last_name' => $acc['last_name'],
    ':email' => $acc['email'],
    ':password_hash' => password_hash($acc['password'], PASSWORD_DEFAULT),

    ':role' => $acc['role'],
    ':is_active' => $acc['is_active'],
  ]);
  echo "Seeded: {$acc['email']} ({$acc['role']}, active={$acc['is_active']})\n";
}

// Confirm that all test accounts have been processed.
echo "Done.\n";

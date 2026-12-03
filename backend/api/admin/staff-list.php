<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../config/database.php';

// Set the JSON response content type.
header('Content-Type: application/json; charset=utf-8');

// Only authenticated administrators may access this endpoint.
requireAdminApi();

// Only GET requests are supported.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    http_response_code(405);

    echo json_encode([
        'status' => 'error',
        'message' => 'Method not allowed. Use GET.',
        'code' => 'METHOD_NOT_ALLOWED'
    ]);
    exit;
}

try {
    $pdo = getDatabaseConnection();

    $sql = '
        SELECT
            staff_id AS id,
            employee_number AS employee_id,
            first_name,
            last_name,
            email,
            NULL AS department,
            role,
            CASE
                WHEN is_active = 1 THEN "Active"
                ELSE "Inactive"
            END AS status
        FROM staff
        ORDER BY
            is_active DESC,
            first_name ASC,
            last_name ASC,
            staff_id ASC
    ';

    $statement = $pdo->prepare($sql);
    $statement->execute();

    $staffMembers = $statement->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200);

    echo json_encode([
        'status' => 'success',
        'message' => 'Staff records retrieved successfully.',
        'code' => 'STAFF_LIST_SUCCESS',
        'data' => $staffMembers
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

} catch (PDOException $exception) {
    // Keep technical database details in the server log only.
    error_log('Staff list database error: ' . $exception->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => 'error',
        'message' => 'Unable to retrieve staff records.',
        'code' => 'STAFF_LIST_ERROR'
    ]);
}

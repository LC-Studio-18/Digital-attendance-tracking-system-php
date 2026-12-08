<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../config/database.php';

// Set the JSON response content type.
header('Content-Type: application/json; charset=utf-8');

try {
    // Catch database failures during authentication as well.
    requireAdminApi(true);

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

    // Allow this endpoint to handle database connection failures.
    $pdo = getDatabaseConnection(true);

    $search = trim((string) ($_GET['search'] ?? $_GET['q'] ?? ''));
    $department = trim((string) ($_GET['department'] ?? ''));
    $conditions = [];
    $params = [];
    if ($search !== '') {
        $conditions[] = "(employee_number LIKE :search
            OR first_name LIKE :search_first
            OR last_name LIKE :search_last
            OR email LIKE :search_email)";
        $params[':search'] = '%' . $search . '%';
        $params[':search_first'] = '%' . $search . '%';
        $params[':search_last'] = '%' . $search . '%';
        $params[':search_email'] = '%' . $search . '%';
    }
    if ($department !== '') {
        $conditions[] = 'department = :department';
        $params[':department'] = $department;
    }
    $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

    $sql = '
        SELECT
            staff_id AS id,
            employee_number AS employee_id,
            first_name,
            last_name,
            email,
            department,
            role,
            CASE
                WHEN is_active = 1 THEN "Active"
                ELSE "Inactive"
            END AS status
        FROM staff
        ' . $where . '
        ORDER BY
            is_active DESC,
            last_name ASC,
            first_name ASC,
            staff_id ASC
    ';

    $statement = $pdo->prepare($sql);
    $statement->execute($params);

    $staffMembers = $statement->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200);

    echo json_encode([
        'status' => 'success',
        'message' => 'Staff records retrieved successfully.',
        'code' => 'STAFF_LIST_SUCCESS',
        'data' => [
            'count' => count($staffMembers),
            'staff' => $staffMembers
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

} catch (PDOException $exception) {
    // Keep technical database details in the server log only.
    error_log('Staff list database error: ' . $exception->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => 'error',
        'message' => 'Unable to load the staff list right now.',
        'code' => 'STAFF_LIST_ERROR'
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

<?php

declare(strict_types=1);

/**
 * Redirects the user to the specified location.
 */
function redirectTo(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/**
 * Checks whether the current request expects an API response.
 */
function isApiRequest(): bool
{
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
    $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
    $requestedWith = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';

    return
        strpos($requestPath, '/api/') !== false ||
        stripos($acceptHeader, 'application/json') !== false ||
        strtolower($requestedWith) === 'xmlhttprequest';
}

/**
 * Sends the appropriate response when a user is not authenticated.
 */
function denyUnauthenticatedRequest(): void
{
    if (isApiRequest()) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode([
            'error' => 'Unauthenticated',
            'message' => 'Please log in to access this resource.'
        ]);

        exit;
    }

    redirectTo('/login.php');
}

/**
 * Checks whether a user is logged in.
 */
function requireLogin(): void
{
    require_once __DIR__ . '/session.php';
    require_once __DIR__ . '/../config/database.php';

    startSession();
    sendNoCacheHeaders();

    if (
        !isset($_SESSION['staff_id'], $_SESSION['role']) ||
        !is_scalar($_SESSION['staff_id']) ||
        !is_string($_SESSION['role']) ||
        trim($_SESSION['role']) === ''
    ) {
        denyUnauthenticatedRequest();
    }

    $pdo = getDatabaseConnection();

    $sql = 'SELECT role, is_active FROM staff
            WHERE staff_id = :staff_id
            LIMIT 1';

    $statement = $pdo->prepare($sql);
    $statement->execute([
        ':staff_id' => $_SESSION['staff_id']
    ]);

    $staff = $statement->fetch(PDO::FETCH_ASSOC);

    if (
        !$staff ||
        (int) $staff['is_active'] !== 1 ||
        !in_array($staff['role'], ['staff', 'manager', 'admin'], true)
    ) {
        unset($_SESSION['staff_id'], $_SESSION['role']);
        denyUnauthenticatedRequest();
    }

    $_SESSION['role'] = $staff['role'];
}

/**
 * Checks whether the logged-in user is an administrator.
 */
function requireAdmin(): void
{
    requireLogin();

    if ($_SESSION['role'] !== 'admin') {
        if (isApiRequest()) {
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');

            echo json_encode([
                'error' => 'Forbidden',
                'message' => 'Access denied. You do not have permission to access this page.'
            ]);

            exit;
        }

        http_response_code(403);

        exit('Access denied. You do not have permission to access this page.');
    }
}

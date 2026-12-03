<?php

declare(strict_types=1);

/**
 * Redirects the user to the specified location.
 */
/**
 * Redirects the user to the specified location.
 */
function redirectTo(string $path): void
{
    // Send the browser to the requested page.
    // Send the browser to the requested page.
    header('Location: ' . $path);
    exit;
}

/**
 * Validates a password's minimum character and maximum byte length.
 */
function validatePassword(string $password): bool
{
    $passwordLength = function_exists('mb_strlen')
        ? mb_strlen($password, 'UTF-8')
        : strlen($password);

    return $passwordLength >= 8 && strlen($password) <= 1024;
}

/**
 * Checks whether the current request expects an API response.
 */
function isApiRequest(): bool
{
    // Read the current request path and headers.
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
    $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
    $requestedWith = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';

    // Identify API routes, JSON requests and AJAX requests.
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
    // API clients receive JSON with HTTP 401.
    if (isApiRequest()) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode([
            'error' => 'Unauthenticated',
            'message' => 'Please log in to access this resource.'
        ]);

        exit;
    }

    // Browser users are redirected to the production login page.
    redirectTo('/frontend/login.php');
}

/**
 * Checks whether a user is logged in.
 */
function requireLogin(): void
{
    // Load the existing session implementation.
    require_once __DIR__ . '/session.php';

    // Load the existing database connection.
    require_once __DIR__ . '/../config/database.php';

    // Start the session using the project's security settings.
    startSession();

    // Prevent authenticated pages from being stored in the browser cache.
    sendNoCacheHeaders();

    // Check that the required login details exist.
    if (
        !isset($_SESSION['staff_id'], $_SESSION['role']) ||
        !is_scalar($_SESSION['staff_id']) ||
        !is_string($_SESSION['role']) ||
        trim($_SESSION['role']) === ''
    ) {
        // Return the appropriate response for unauthenticated users.
        denyUnauthenticatedRequest();
    }

    // Retrieve the latest role and account status from the database.
    $pdo = getDatabaseConnection();

    $sql = 'SELECT role, is_active FROM staff
            WHERE staff_id = :staff_id
            LIMIT 1';

    $statement = $pdo->prepare($sql);
    $statement->execute([
        ':staff_id' => $_SESSION['staff_id']
    ]);

    $staff = $statement->fetch(PDO::FETCH_ASSOC);

    // Reject accounts that no longer exist or have been deactivated.
    if (
        !$staff ||
        (int) $staff['is_active'] !== 1 ||
        !in_array($staff['role'], ['staff', 'manager', 'admin'], true)
    ) {
        // Clear invalid authentication details.
        unset($_SESSION['staff_id'], $_SESSION['role']);

        // Return an unauthenticated response.
        denyUnauthenticatedRequest();
    }

    // Synchronize the session with the latest database role.
    $_SESSION['role'] = $staff['role'];
}

/**
 * Checks whether the logged-in user is an administrator.
 */
function requireAdmin(): void
{
    // First make sure the user is logged in.
    requireLogin();

    // Only users with the admin role can continue.
    if ($_SESSION['role'] !== 'admin') {

        // Return JSON for API requests without admin permission.
        if (isApiRequest()) {
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');

            echo json_encode([
                'error' => 'Forbidden',
                'message' => 'Access denied. You do not have permission to access this page.'
            ]);

            exit;
        }

        // Return HTTP 403 for browser users without permission.
        http_response_code(403);

        // Display the agreed Frontend access-denied message.
        exit('Access denied. You do not have permission to access this page.');
    }
}

// Checks whether the current session belongs to an administrator.
// Returns JSON responses for API requests.
function requireAdminApi(): void
{
    require_once __DIR__ . '/session.php';
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/response.php';

    startSession();

    if (
        !isset($_SESSION['staff_id'], $_SESSION['role']) ||
        !is_scalar($_SESSION['staff_id']) ||
        !is_string($_SESSION['role']) ||
        trim($_SESSION['role']) === ''
    ) {
        sendJsonResponse(403, false, 'Admin access required.');
    }

    try {
        $pdo = getDatabaseConnection();
        $statement = $pdo->prepare(
            'SELECT role, is_active FROM staff WHERE staff_id = :staff_id LIMIT 1'
        );
        $statement->execute([':staff_id' => $_SESSION['staff_id']]);
        $staff = $statement->fetch(PDO::FETCH_ASSOC);
    } catch (Throwable $exception) {
        error_log('Admin authorization check failed.');
        sendJsonResponse(500, false, 'Unable to verify administrator access.');
    }

    if (!$staff || (int) $staff['is_active'] !== 1 || $staff['role'] !== 'admin') {
        unset($_SESSION['staff_id'], $_SESSION['role']);
        sendJsonResponse(403, false, 'Admin access required.');
    }

    $_SESSION['role'] = $staff['role'];
}

// Generate or retrieve the CSRF token for the current session.
function generateCsrfToken(): string
{
    require_once __DIR__ . '/session.php';

    startSession();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Validate the CSRF token submitted with a request.
function validateCsrfToken(): bool
{
    require_once __DIR__ . '/session.php';

    startSession();

    $sessionToken = $_SESSION['csrf_token'] ?? null;

    $submittedToken = $_SERVER['HTTP_X_CSRF_TOKEN']
        ?? $_POST['csrf_token']
        ?? null;

    if (
        !is_string($sessionToken) ||
        !is_string($submittedToken) ||
        $sessionToken === '' ||
        $submittedToken === ''
    ) {
        return false;
    }

    return hash_equals($sessionToken, $submittedToken);
}

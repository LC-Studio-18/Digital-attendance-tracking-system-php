<?php

declare(strict_types=1);

// Session expiry for requireLogin() (S2-22 / BUG-S2-22-03).
//  - false (start here): a session with NO expires_at is allowed; an expired one is rejected.
//  - true: a session with no expires_at is rejected too.
// Switch to true once every login path sets $_SESSION['expires_at'].
if (!defined('AUTH_REQUIRE_EXPIRY')) {
    define('AUTH_REQUIRE_EXPIRY', false);
}

/**
 * Redirects the user to the specified location.
 */
function redirectTo(string $path): void
{
    // Send the browser to the requested page.
    header('Location: ' . $path);
    exit;
}

/** Build a frontend URL that works at the web root and in a project subfolder. */
function frontendUrl(string $path): string
{
    $scriptPath = parse_url((string) ($_SERVER['SCRIPT_NAME'] ?? ''), PHP_URL_PATH);
    $relativePath = ltrim($path, '/');

    if (is_string($scriptPath)) {
        foreach (['/frontend/' => '/frontend', '/backend/' => '/frontend'] as $segment => $frontendSuffix) {
            $position = strpos($scriptPath, $segment);
            if ($position !== false) {
                return substr($scriptPath, 0, $position) . $frontendSuffix . '/' . $relativePath;
            }
        }
    }

    $baseUrl = getenv('BASE_URL');
    $basePath = is_string($baseUrl) && $baseUrl !== '' ? $baseUrl : '/';

    return rtrim($basePath, '/') . '/' . $relativePath;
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
    redirectTo(frontendUrl('login.php'));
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

    // Normalize the session staff ID: an int, or a string of digits only.
    // Anything else (missing, "abc", "1abc", "-1", true, arrays) becomes 0.
    $rawId = $_SESSION['staff_id'] ?? null;
    $staffId = 0;
    if (is_int($rawId)) {
        $staffId = $rawId;
    } elseif (is_string($rawId) && ctype_digit($rawId)) {
        $staffId = (int) $rawId;
    }

    $sessionRole = $_SESSION['role'] ?? null;
    $expiresAt = $_SESSION['expires_at'] ?? null;

    // Check that the required login details exist and are valid.
    $missingDetails =
        $staffId <= 0 ||
        !is_string($sessionRole) ||
        trim($sessionRole) === '';

    // Check that the session has not expired.
    if ($expiresAt === null) {
        $expired = AUTH_REQUIRE_EXPIRY;
    } else {
        $expired = !is_int($expiresAt) || $expiresAt < time();
    }

    if ($missingDetails || $expired) {
        // Clear invalid authentication details.
        unset($_SESSION['staff_id'], $_SESSION['role'], $_SESSION['expires_at']);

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
        ':staff_id' => $staffId
    ]);

    $staff = $statement->fetch(PDO::FETCH_ASSOC);

    // Reject accounts that no longer exist or have been deactivated.
    if (
        !$staff ||
        (int) $staff['is_active'] !== 1 ||
        !in_array($staff['role'], ['staff', 'manager', 'admin'], true)
    ) {
        // Clear invalid authentication details.
        unset($_SESSION['staff_id'], $_SESSION['role'], $_SESSION['expires_at']);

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
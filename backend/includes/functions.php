<?php
declare(strict_types=1);

function redirectTo(string $path): void
{
    header('Location: ' . $path);
    exit;
}

// Checks whether a user is logged in.
function requireLogin(): void
{
    require_once __DIR__ . '/session.php';

    startSession();

    if (
        !isset($_SESSION['staff_id'], $_SESSION['role']) ||
        !is_scalar($_SESSION['staff_id']) ||
        !is_string($_SESSION['role']) ||
        trim($_SESSION['role']) === ''
    ) {
        // Redirect users who are not logged in.
        redirectTo('/frontend/login.php');
    }
}

// Checks whether the logged-in user is an administrator.
function requireAdmin(): void
{
    requireLogin();

    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        exit('Access denied. You do not have permission to access this page.');
    }
}

// Checks whether the current session belongs to an administrator.
// Returns JSON responses for API requests.
function requireAdminApi(): void
{
    require_once __DIR__ . '/session.php';

    startSession();

    if (
        !isset($_SESSION['staff_id'], $_SESSION['role']) ||
        !is_scalar($_SESSION['staff_id']) ||
        !is_string($_SESSION['role']) ||
        trim($_SESSION['role']) === ''
    ) {
        sendJsonResponse(403, false, 'Admin access required.');
    }

    if ($_SESSION['role'] !== 'admin') {
        sendJsonResponse(403, false, 'Admin access required.');
    }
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

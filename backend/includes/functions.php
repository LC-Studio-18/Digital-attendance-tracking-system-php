<?php

declare(strict_types=1);

/**
 * Redirects the user to the specified location.
 */
function redirectTo(string $path): void
{
    // Send the browser to the requested page.
    header('Location: ' . $path);
    exit;
}

/**
 * Returns the current attendance status for one staff member.
 *
 * IN is determined by any open record (clock_out IS NULL), regardless of
 * when that record was opened. If no open record exists, the latest
 * clock-out is returned; with no records at all, the timestamp is null.
 *
 * The timestamp is the raw MySQL DATETIME value in SAST. Formatting it for
 * the API response belongs to the endpoint, not to this query.
 *
 * @return array{status: 'IN'|'OUT', timestamp: ?string}
 */
function getAttendanceStatus(PDO $pdo, int $staffId): array
{
    if ($staffId <= 0) {
        throw new InvalidArgumentException('Invalid staff ID.');
    }

    // A single indexed lookup by staff_id. Open records take priority over
    // closed ones, so an open shift from any previous day still means IN.
    $stmt = $pdo->prepare(
        "SELECT
            CASE WHEN clock_out IS NULL THEN 'IN' ELSE 'OUT' END AS status,
            CASE WHEN clock_out IS NULL THEN clock_in ELSE clock_out END AS status_timestamp
         FROM attendance
         WHERE staff_id = :staff_id
         ORDER BY
            CASE WHEN clock_out IS NULL THEN 1 ELSE 0 END DESC,
            CASE WHEN clock_out IS NULL THEN clock_in ELSE clock_out END DESC
         LIMIT 1"
    );
    $stmt->execute(['staff_id' => $staffId]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($record === false) {
        return ['status' => 'OUT', 'timestamp' => null];
    }

    return [
        'status' => $record['status'] === 'IN' ? 'IN' : 'OUT',
        'timestamp' => $record['status_timestamp'] === null
            ? null
            : (string) $record['status_timestamp'],
    ];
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
    redirectTo('/login.php');
}

/**
 * Checks whether a user is logged in.
 */
function requireLogin(?callable $onDenied = null): void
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
    $deny = static function (string $reason) use ($onDenied): void {
        if ($onDenied !== null) {
            $onDenied($reason);
            exit;
        }

        denyUnauthenticatedRequest();
    };

    if (
        !isset($_SESSION['staff_id'], $_SESSION['role']) ||
        !is_scalar($_SESSION['staff_id']) ||
        !ctype_digit((string) $_SESSION['staff_id']) ||
        (int) $_SESSION['staff_id'] <= 0 ||
        !is_string($_SESSION['role']) ||
        trim($_SESSION['role']) === ''
    ) {
        $deny('unauthenticated');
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

        $deny('forbidden');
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

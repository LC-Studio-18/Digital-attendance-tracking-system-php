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
    header('Location: ' . $path);
    exit;
}

/**
<<<<<<<<< Temporary merge branch 1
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
=========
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
function requireLogin(?callable $onDenied = null): void
{
    require_once __DIR__ . '/session.php';
    require_once __DIR__ . '/../config/database.php';

    startSession();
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

    $pdo = getDatabaseConnection();

    $sql = 'SELECT role, is_active FROM staff
            WHERE staff_id = :staff_id
            LIMIT 1';

    $statement = $pdo->prepare($sql);
    $statement->execute([
        ':staff_id' => $staffId
    ]);

    $staff = $statement->fetch(PDO::FETCH_ASSOC);

    if (
        !$staff ||
        (int) $staff['is_active'] !== 1 ||
        !in_array($staff['role'], ['staff', 'manager', 'admin'], true)
    ) {
        // Clear invalid authentication details.
        unset($_SESSION['staff_id'], $_SESSION['role'], $_SESSION['expires_at']);

        $deny('forbidden');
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

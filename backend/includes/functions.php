<?php
declare(strict_types=1);

if (!defined('AUTH_REQUIRE_EXPIRY')) {
    define('AUTH_REQUIRE_EXPIRY', false);
}

/** Returns the URL path where this app is mounted. */
function applicationBasePath(): string
{
    $scriptName = parse_url((string) ($_SERVER['SCRIPT_NAME'] ?? ''), PHP_URL_PATH);
    if (!is_string($scriptName)) {
        return '';
    }

    foreach (['/frontend/', '/backend/'] as $applicationDirectory) {
        $position = strpos($scriptName, $applicationDirectory);
        if ($position !== false) {
            return rtrim(substr($scriptName, 0, $position), '/');
        }
    }

    if (defined('BASE_URL')) {
        $configuredBasePath = parse_url((string) BASE_URL, PHP_URL_PATH);
        if (is_string($configuredBasePath)) {
            return rtrim($configuredBasePath, '/');
        }
    }

    return '';
}

/** Redirects the user to the specified location. */
function redirectTo(string $path): void
{
    if ($path === '/login.php') {
        $path = '/frontend/login.php';
    }

    $documentRoot = realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? ''));
    if (
        str_starts_with($path, '/frontend/') &&
        is_string($documentRoot) &&
        basename(str_replace('\\', '/', rtrim($documentRoot, '/\\'))) === 'frontend'
    ) {
        $path = substr($path, strlen('/frontend'));
    }

    if (str_starts_with($path, '/') && !str_starts_with($path, '//')) {
        $basePath = applicationBasePath();
        if (
            $basePath !== '' &&
            $path !== $basePath &&
            !str_starts_with($path, $basePath . '/')
        ) {
            $path = $basePath . $path;
        }
    }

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

    return $passwordLength >= 8
        && strlen($password) <= 1024
        && preg_match('/[A-Z]/', $password) === 1
        && preg_match('/[a-z]/', $password) === 1
        && preg_match('/[0-9]/', $password) === 1;
}

function generateTemporaryPassword(): string
{
    $characterGroups = [
        'ABCDEFGHJKLMNPQRSTUVWXYZ',
        'abcdefghijkmnopqrstuvwxyz',
        '23456789',
        '!@#$%&*?',
    ];
    $allCharacters = implode('', $characterGroups);
    $passwordCharacters = [];

    foreach ($characterGroups as $characters) {
        $passwordCharacters[] = $characters[random_int(0, strlen($characters) - 1)];
    }

    while (count($passwordCharacters) < 16) {
        $passwordCharacters[] = $allCharacters[random_int(0, strlen($allCharacters) - 1)];
    }

    for ($index = count($passwordCharacters) - 1; $index > 0; $index--) {
        $swapIndex = random_int(0, $index);
        [$passwordCharacters[$index], $passwordCharacters[$swapIndex]] =
            [$passwordCharacters[$swapIndex], $passwordCharacters[$index]];
    }

    return implode('', $passwordCharacters);
}

/**
 * Checks whether the current request expects an API response.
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

    // Browser users are redirected to the production login page.
    redirectTo('/frontend/login.php');
}

/** Sends the appropriate response when an authenticated user lacks access. */
function denyForbiddenRequest(): void
{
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

/**
 * Checks whether a user is logged in.
 */
function requireLogin(
    ?callable $onDenied = null,
    bool $throwOnDatabaseFailure = false
): void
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
        $expired = defined('AUTH_REQUIRE_EXPIRY')
            ? (bool) constant('AUTH_REQUIRE_EXPIRY')
            : false;
    } else {
        $expired = !is_int($expiresAt) || $expiresAt < time();
    }

    $deny = static function (string $reason) use ($onDenied): void {
        if ($onDenied !== null) {
            $onDenied($reason);
        }

        if ($reason === 'forbidden') {
            denyForbiddenRequest();
        }

        denyUnauthenticatedRequest();
    };

    if ($missingDetails || $expired) {
        // Clear invalid authentication details.
        unset($_SESSION['staff_id'], $_SESSION['role'], $_SESSION['expires_at']);

        $deny('unauthenticated');
    }

    // Retrieve the latest role and account status from the database.
   $pdo = getDatabaseConnection($throwOnDatabaseFailure);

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
function requireAdmin(bool $throwOnDatabaseFailure = false): void
{
    // First make sure the user is logged in.
    requireLogin(null, $throwOnDatabaseFailure);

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

// Applies the shared login and administrator checks to API requests.
function requireAdminApi(bool $throwOnDatabaseFailure = false): void
{
    requireAdmin($throwOnDatabaseFailure);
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

function isListArray(array $value): bool
{
    $expectedKey = 0;
    foreach ($value as $key => $_) {
        if ($key !== $expectedKey) {
            return false;
        }
        $expectedKey++;
    }

    return true;
}

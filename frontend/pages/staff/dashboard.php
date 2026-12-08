<?php

/**
 * Team 3 / S2-23: Employee dashboard page.
 *
 * This page proxies its own JSON request to backend/api/employee/dashboard.php
 * so backend/ does not need to be publicly reachable. All dashboard code lives
 * in the Team 3 files: this page, employee-dashboard.css and
 * employee-dashboard.js.
 *
 * S2-22 changes in this version:
 *  - Login sets $_SESSION['expires_at'] (the API now enforces it).
 *  - The page guard rejects non-positive staff IDs and expired sessions.
 *  - A real account found in the database (for example an inactive one) can no
 *    longer log in through the hardcoded demo list.
 *  - Demo credentials are only shown in the error message when APP_DEBUG is on.
 */

declare(strict_types=1);

$root = dirname(__DIR__, 3);

require_once $root . '/backend/config/config.php';
require_once $root . '/backend/includes/functions.php';
require_once $root . '/backend/includes/session.php';

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$isStaffPage = str_ends_with($requestPath, '/pages/staff/dashboard.php');
$isDashboardApi = $isStaffPage && (($_GET['api'] ?? '') === 'dashboard');
$isLoginApi = $isStaffPage && (($_GET['api'] ?? '') === 'login');
$isLogoutApi = $isStaffPage && (($_GET['api'] ?? '') === 'logout');

$localPreview = APP_DEBUG
    && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)
    && isset($_GET['preview']);

// Login is handled here so the dashboard does not depend on index.php.
if ($isLoginApi) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        exit;
    }

    // PHP's built-in server exposes this as HTTP_CONTENT_TYPE; Apache uses
    // CONTENT_TYPE. Check both so the JSON login request works everywhere.
    $contentType = strtolower($_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '');
    $rawBody = file_get_contents('php://input');

    if (strpos($contentType, 'application/json') !== false) {
        $body = json_decode($rawBody, true);
        $body = is_array($body) ? $body : [];
    } else {
        $body = $_POST;
    }

    $username = trim((string) ($body['username'] ?? $body['email'] ?? ''));
    $password = (string) ($body['password'] ?? $body['pass'] ?? '');
    $staff = null;
    $demoLogin = false;
    $dbAccountFound = false;
    $allowDemoLogin = in_array(APP_ENV, ['local', 'qa'], true);

    // Real database login, when credentials have been configured.
    $credentialsFile = $root . '/backend/config/credentials.php';
    if (is_file($credentialsFile) && $username !== '' && $password !== '') {
        try {
            $credentials = require $credentialsFile;

            // The committed example value means the database is not set up yet.
            if (($credentials['password'] ?? '') !== 'CHANGE_ME') {
                $dsn = sprintf(
                    'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                    $credentials['host'],
                    (int) ($credentials['port'] ?? 3306),
                    $credentials['database']
                );
                $pdo = new PDO($dsn, $credentials['username'], $credentials['password'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);

                $statement = $pdo->prepare(
                    'SELECT staff_id, first_name, last_name, role, password_hash, is_active
                     FROM staff
                     WHERE email = :login_email OR employee_number = :login_number
                     LIMIT 1'
                );
                $statement->execute([
                    ':login_email'  => $username,
                    ':login_number' => $username,
                ]);
                $row = $statement->fetch();

                if ($row) {
                    // The account exists in the database, so the database alone
                    // decides whether this login is allowed (no demo fallback).
                    $dbAccountFound = true;
                }

                if ($row && (int) $row['is_active'] === 1 &&
                    password_verify($password, (string) $row['password_hash'])) {
                    $staff = [
                        'id'   => (int) $row['staff_id'],
                        'name' => trim($row['first_name'] . ' ' . $row['last_name']),
                        'role' => (string) $row['role'],
                    ];
                }
            }
        } catch (Throwable $exception) {
            error_log('[staff-dashboard login] ' . $exception->getMessage());
        }
    }

    // Local demo accounts from database/seed.sql.
    // Skipped when the account exists in the database (for example an inactive one).
    if ($allowDemoLogin && $staff === null && !$dbAccountFound && $username !== '' && $password !== '') {
        $hash = '$2y$10$tl2J5rrrUe7I3PnTxpjXB.O7FWV6XmY1F5NICRtSsUS/8KqDBP/v.';
        $seededAccounts = [
            ['id' => 1, 'email' => 'staff1@example.com', 'number' => 'EMP001', 'name' => 'Test Staff', 'role' => 'staff', 'aliases' => ['staff1', 'test staff'], 'hash' => $hash],
            ['id' => 2, 'email' => 'staff2@example.com', 'number' => 'EMP002', 'name' => 'Other Staff', 'role' => 'staff', 'aliases' => ['staff2', 'other staff'], 'hash' => $hash],
            ['id' => 3, 'email' => 'manager@example.com', 'number' => 'EMP900', 'name' => 'Test Manager', 'role' => 'manager', 'aliases' => ['manager', 'test manager'], 'hash' => $hash],
            [
                'id' => 5,
                'email' => 'intern@lifechoices.test',
                'number' => 'QA-TEST-001',
                'name' => 'QA Intern',
                'role' => 'staff',
                'aliases' => ['intern', 'qa intern'],
                'hash' => '$2y$12$rsIeijfTtyPgg5Baf8hJMeM.HUjlYWUWJ6MtzMpZIjKP1K1ugS2TW',
            ],
            [
                'id' => 4,
                'email' => 'admin@test.com',
                'number' => 'QA-TEST-002',
                'name' => 'QA Admin',
                'role' => 'admin',
                'aliases' => ['admin', 'qa admin'],
                'hash' => '$2y$12$9.96lKrjk9gTxTpcoe4xAuK0QUzWnE9C6mLdvkDU9JtgAfKAO9pyK',
            ],
        ];

        foreach ($seededAccounts as $account) {
            $identities = array_merge(
                [$account['email'], $account['number'], strstr($account['email'], '@', true), (string) $account['id']],
                $account['aliases']
            );

            foreach ($identities as $identity) {
                if (strcasecmp($username, (string) $identity) === 0 &&
                    password_verify($password, (string) $account['hash'])) {
                    $staff = [
                        'id'   => $account['id'],
                        'name' => $account['name'],
                        'role' => $account['role'],
                    ];
                    $demoLogin = true;
                    break 2;
                }
            }
        }
    }

    if ($staff === null) {
        $message = 'Invalid username or password.';

        // Only reveal the demo accounts on a debug/dev setup.
        if ($allowDemoLogin && APP_DEBUG) {
            $message .= ' Demo: staff1@example.com / Password123!, admin@test.com / Admin123!, or intern@lifechoices.test / LCAttends2026!';
        }

        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => $message,
        ]);
        exit;
    }

    startSession();
    session_regenerate_id(true);
    $_SESSION['expires_at'] = time() + SESSION_LIFETIME_SECONDS;
    $_SESSION['staff_id'] = $staff['id'];
    $_SESSION['staff_name'] = $staff['name'];
    $_SESSION['name'] = $staff['name'];
    $_SESSION['role'] = $staff['role'];

    if ($demoLogin) {
        // No database rows exist for the seeded accounts.
        $_SESSION['dashboard_demo'] = true;
    } else {
        unset($_SESSION['dashboard_demo']);
    }

    echo json_encode(['success' => true, 'staff' => $staff]);
    exit;
}

// Logout is handled here so the dashboard does not depend on index.php.
if ($isLogoutApi) {
    startSession();

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $cookie = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $cookie['path'],
            $cookie['domain'],
            $cookie['secure'],
            $cookie['httponly']
        );
    }

    session_destroy();

    header('Clear-Site-Data: "cache"');

    // A direct link lands on the login page; AJAX gets JSON.
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
        redirectTo('/frontend/login.php');
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => true]);
    exit;
}

// The page is its own API front controller. The implementation stays in backend/.
if ($isDashboardApi) {
    $dashboardPreview = $localPreview;
    require $root . '/backend/api/employee/dashboard.php';
    exit;
}

// Use a local guard: team1's requireLogin() now queries the database, which
// would break the seeded demo login used by this dashboard.
startSession();
sendNoCacheHeaders();

if (!$localPreview) {
    // Staff ID must be a positive int, or a string of digits only.
    $rawId = $_SESSION['staff_id'] ?? null;
    $pageStaffId = 0;
    if (is_int($rawId)) {
        $pageStaffId = $rawId;
    } elseif (is_string($rawId) && ctype_digit($rawId)) {
        $pageStaffId = (int) $rawId;
    }

    // The session must also have an expiry time that has not passed.
    $expiresAt = $_SESSION['expires_at'] ?? null;

    $hasSession = $pageStaffId > 0
        && in_array($_SESSION['role'] ?? null, ['staff', 'manager', 'admin'], true)
        && is_int($expiresAt)
        && $expiresAt >= time();

    if (!$hasSession) {
        redirectTo('/frontend/login.php');
    }
}

$staffName = (string) ($_SESSION['name'] ?? $_SESSION['staff_name'] ?? 'Staff Member');
$staffParts = preg_split('/\s+/', $staffName) ?: [];
$staffInitials = strtoupper(
    substr($staffParts[0] ?? '', 0, 1)
    . substr($staffParts[count($staffParts) - 1] ?? '', 0, 1)
);
$staffRole = (string) ($_SESSION['role'] ?? 'staff');
$navigationConfig = [
    'role' => $staffRole,
    'active' => 'dashboard',
    'links' => [
        'dashboard' => 'pages/staff/dashboard.php',
        'clock_in' => 'pages/clock-in.php',
        'clock_out' => 'pages/clock-out.php',
        'attendance' => 'pages/staff/attendance-log.php',
        'logout' => 'pages/staff/dashboard.php?api=logout',
    ],
    'profile' => [
        'initials' => $staffInitials,
        'name' => $staffName,
        'access_label' => ucfirst($staffRole) . ' Access',
        'user_role' => ucfirst($staffRole),
        'organisation' => 'Life Choices Lansdowne',
        'status' => 'Live',
    ],
];

$pageConfig = [
    'preview'          => $localPreview,
    'debug'            => APP_DEBUG,
    'staffName'        => $staffName,
    'endpoint'         => 'pages/staff/dashboard.php?api=dashboard' . ($localPreview ? '&preview=1' : ''),
    'logoutEndpoint'   => 'pages/staff/dashboard.php?api=logout',
    'loginUrl'         => 'login.php',
    'timeoutMs'        => 10000,
    'refreshIntervalMs'=> 30000,
    'refreshEvents'    => [
        'attendance:clock-updated',
        'attendance:clock-success',
        'attendance:clocked-in',
        'attendance:clocked-out',
    ],
];

$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

$e = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employee Dashboard | <?php echo $e(APP_NAME); ?></title>
    <base href="../../">

    <link rel="stylesheet" href="assets/css/variables.css">
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/layout.css">
    <link rel="stylesheet" href="assets/css/component.css">
    <link rel="stylesheet" href="assets/css/navigation.css">
    <link rel="stylesheet" href="assets/css/pages/employee-dashboard.css">
</head>
<body>
    <div class="pf-app">
        <?php include __DIR__ . '/../../includes/navigation.php'; ?>

        <div class="pf-main">
            <header class="pf-topbar">
                <span id="today-date"></span>
                <span id="last-updated" hidden></span>
            </header>

            <main class="pf-dashboard" id="dashboard" aria-busy="true">
                <section id="greeting"></section>
                <div class="pf-clock-actions" aria-label="Attendance actions">
                    <a href="pages/clock-in.php" class="pf-clock-actions__link pf-clock-actions__link--in">Clock In</a>
                    <a href="pages/clock-out.php" class="pf-clock-actions__link pf-clock-actions__link--out">Clock Out</a>
                </div>

                <div id="dashboard-loading" data-component="LoadingState" role="status" aria-live="polite">
                    <p id="dashboard-loading-message">Loading attendance data&hellip;</p>
                </div>
                <div id="dashboard-error" data-component="ErrorState" role="alert" hidden>
                    <p id="dashboard-error-message">Something went wrong.</p>
                    <button type="button" id="dashboard-retry" data-feedback-action="retry">Try again</button>
                </div>

                <div id="dashboard-content" hidden>
                    <div class="pf-row pf-row--status">
                        <section id="status-badge"></section>
                        <section id="clocked-out"></section>
                    </div>

                    <section id="hours-summary"></section>

                    <div class="pf-row pf-row--overview">
                        <section id="attendance-chart"></section>
                        <section id="week-summary"></section>
                    </div>

                    <div class="pf-row pf-row--history">
                        <section id="recent-records"></section>
                        <section id="help-card"></section>
                    </div>
                </div>
            </main>

            <footer class="pf-site-footer" id="site-footer" hidden></footer>
        </div>
    </div>

    <script type="application/json" id="dashboard-config"><?php echo json_encode($pageConfig, $jsonFlags); ?></script>
    <script src="assets/js/pages/employee-dashboard.js?v=3" defer></script>
</body>
</html>
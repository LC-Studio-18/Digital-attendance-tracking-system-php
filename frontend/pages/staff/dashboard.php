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
$isLogoutApi = $isStaffPage && (($_GET['api'] ?? '') === 'logout');

$localPreview = APP_DEBUG
    && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)
    && isset($_GET['preview']);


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
        <?php include __DIR__ . '/../../includes/header.php'; ?>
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
    <script src="assets/js/pages/navigation.js" defer></script>
</body>
</html>
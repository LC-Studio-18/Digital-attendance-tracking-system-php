<?php

declare(strict_types=1);

require_once __DIR__ . '/../../backend/includes/functions.php';

require_once __DIR__ . '/../../backend/models/AttendanceModel.php';
require_once __DIR__ . '/../partials/status-badge.php';

requireLogin();

// Nothing to clock out of: go to clock-in before any HTML is sent, so the page never flashes and bounces.
// (clock-out.js still checks the status as a fallback.)
if ((new AttendanceModel(getDatabaseConnection()))->getActiveSession((int) $_SESSION['staff_id']) === null) {
    header('Location: clock-in.php');
    exit;
}

$csrfToken = generateCsrfToken();

$navigationConfig = [
    'role' => $_SESSION['role'],
    'active' => 'clock_out',
];
$dashboardUrl = $_SESSION['role'] === 'admin'
    ? 'dashboard-admin.php'
    : 'pages/staff/dashboard.php';

// requireLogin() has loaded the database connection.
$statement = getDatabaseConnection()->prepare('SELECT first_name FROM staff WHERE staff_id = :staff_id');
$statement->execute([':staff_id' => $_SESSION['staff_id']]);
$employeeName = htmlspecialchars((string) $statement->fetchColumn(), ENT_QUOTES, 'UTF-8');
$profileName = trim((string) ($_SESSION['name'] ?? $employeeName));
$profileParts = preg_split('/\s+/', $profileName) ?: [];
$profileInitials = strtoupper(
    substr($profileParts[0] ?? '', 0, 1)
    . substr($profileParts[count($profileParts) - 1] ?? '', 0, 1)
);
$navigationConfig['profile'] = [
    'initials' => $profileInitials,
    'name' => $profileName,
    'access_label' => ucfirst((string) $_SESSION['role']) . ' Access',
    'user_role' => ucfirst((string) $_SESSION['role']),
    'organisation' => 'Life Choices Lansdowne',
    'status' => 'Live',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
    <title>LC Attends | Clock Out</title>
    <base href="../">
    <link rel="stylesheet" href="assets/css/variables.css">
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/layout.css">
    <link rel="stylesheet" href="assets/css/component.css">
    <link rel="stylesheet" href="assets/css/navigation.css">
    <link rel="stylesheet" href="assets/css/pages/clock-in.css">
    <link rel="stylesheet" href="assets/css/pages/clock-out.css">
    <link rel="stylesheet" href="assets/css/status-badge.css">
    
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <?php include __DIR__ . '/../includes/navigation.php'; ?>

    <div class="page-content">
    <main class="clock-page">
        <!-- Used by both the "Checking Status" and "Clocked In" screens -->
         <div id="split-view" class="split-view">
             <section class="hero">
                 <h1 class="hero-greeting js-greeting">Good day!</h1>
                 <p class="hero-welcome">Welcome, <span><?php echo $employeeName; ?></span></p>
                 <p id="hero-brand" class="hero-brand"><strong>WELCOME TO</strong><br><b>LC</b> <em>ATTENDS.</em></p>
                 <p id="hero-farewell" class="hero-farewell" hidden>Enjoy the rest of your day!</p>
             </section>
 
             <section id="checking-panel" class="checking-panel">
                 <div class="time-card">
                     <svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="21"/><path d="M24 12v13l9 5"/></svg>
                     <p class="time-card-time" id="card-time"></p>
                     <p class="time-card-date" id="card-date"></p>
                 </div>
                 <div id="checking-box"></div>
                 <p class="while-loading">Please wait while we check<br>your attendance status</p>
                 <p class="checking-note while-loading"><span aria-hidden="true">◷</span> This may only take a few moments</p>
             </section>
 
             <section id="success-panel" class="success-panel" tabindex="-1" hidden>
                 <span class="success-tick" aria-hidden="true">✓</span>
                 <div id="success-box"></div>
                 <p>Thank you for your time</p>
                <p><time id="clock-out-time"></time></p>
                <p class="shift-duration">Shift duration: <span id="shift-duration"></span></p>
             </section>
 
              <a id="dashboard-link" class="dashboard-link" href="<?php echo htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8'); ?>" hidden>Back to Dashboard</a>
         </div>
 
         <div id="clock-view" hidden>
        <section class="welcome-row" aria-label="Welcome and shift status">
            <div class="welcome">
                <svg class="clock-face" viewBox="0 0 140 140" role="img" aria-label="Clock">
                    <circle cx="70" cy="70" r="68" fill="#2f707a"/>
                    <circle cx="70" cy="70" r="49" fill="none" stroke="#fff" stroke-width="3"/>
                    <path d="M70 35v37l22 13" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div class="welcome-copy">
                    <p class="greeting js-greeting">Good day!</p>
                   <h1>Welcome, <span><?php echo $employeeName; ?></span></h1>
                    <p class="date-line" id="date-line"></p>
                </div>
            </div>

            <aside class="status-panel" aria-label="Current attendance status">
                <?php render_status_badge(['card' => true]); ?>
            </aside>
        </section>

        <section class="clock-action" aria-label="Clock-out control">
            <button id="clock-out-button" class="clock-in-button" type="button">
                <img class="clock-action-icon" src="assets/images/ClockOut.svg" alt="" aria-hidden="true">
                <span>Clock Out</span>
            </button>
            <p class="location-note"><span aria-hidden="true">ⓘ</span> Your attendance is active</p>
        </section>
    </div>
    </main>
    </div>
    <dialog id="clock-dialog" class="clock-dialog" aria-labelledby="confirm-title">
         <div id="confirm-step">
             <svg class="calendar-icon" viewBox="0 0 48 48" aria-hidden="true"><rect x="6" y="10" width="36" height="32" rx="3"/><path d="M6 19h36M16 5v9M32 5v9"/></svg>
             <h2 id="confirm-title">Are you sure you<br>want to Clock Out?</h2>
             <p>This will record your attendance<br>for the day</p>
             <div class="dialog-actions">
                 <button type="button" id="cancel-button" class="button-cancel">Cancel</button>
                 <button type="button" id="confirm-button" class="button-yes">Yes</button>
             </div>
         </div>
         <div id="processing-step" tabindex="-1" hidden>
             <div id="status-box"></div>
             <p class="while-loading">Please wait here while we record your attendance</p>
             <button type="button" id="close-button" class="button-cancel">Close</button>
         </div>
     </dialog>
     <script src="assets/js/status-api.js" defer></script>
    <script src="assets/js/status-states.js" defer></script>
     <script src="assets/js/status-badge.js" defer></script>
    <script src="assets/js/geolocation.js" defer></script>
    <script src="assets/js/clock-out.js" defer></script>
    <script src="assets/js/pages/navigation.js"></script>
</body>
</html>

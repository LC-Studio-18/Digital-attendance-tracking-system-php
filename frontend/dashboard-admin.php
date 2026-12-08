
<?php
// S2-16b - Live onsite dashboard page (admin).
// Dashboard data is retrieved through the backend onsite staff API.

session_start();

// Admin-only access.
if (
    empty($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    header('Location: login.php');
    exit;
}

// Admin details.
$adminDisplayName = trim((string) ($_SESSION['name'] ?? ''));
if ($adminDisplayName === '') {
    $adminDisplayName = 'Admin';
}

$adminName = htmlspecialchars(
    $adminDisplayName,
    ENT_QUOTES,
    'UTF-8'
);

$firstInitial = mb_substr($adminDisplayName, 0, 1);
$remainingName = trim(mb_substr($adminDisplayName, 1));
$secondInitial = $remainingName !== ''
    ? mb_substr($remainingName, 0, 1)
    : '';

$initials = strtoupper($firstInitial . $secondInitial);

$navigationConfig = [
    'role' => 'admin',
    'active' => 'dashboard',
    'profile' => [
        'initials' => $initials,
        'name' => $adminDisplayName,
        'access_label' => 'Admin Access',
        'user_role' => 'Admin',
        'organisation' => 'Life Choices Lansdowne',
        'status' => 'Live',
    ],
];

// Existing backend API endpoint.
$dataUrl = '../backend/api/staff-onsite.php';

$navigationConfig = [
    'role' => $_SESSION['role'],
    'active' => 'dashboard',
    'links' => [
        'dashboard' => 'dashboard-admin.php',
        'attendance' => 'pages/admin/history.php',
        'staff' => 'pages/admin/staff-directory.php',
        'add_employee' => 'pages/admin/staff-directory.php#add-employee-modal',
        'logout' => 'logout.php',
    ],
    'profile' => [
        'initials' => $initials,
        'name' => $adminDisplayName,
        'access_label' => 'Admin Access',
        'user_role' => 'Admin',
        'organisation' => 'Life Choices Lansdowne',
        'status' => 'Live',
    ],
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Live Onsite Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="assets/css/variables.css">
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/layout.css">
    <link rel="stylesheet" href="assets/css/component.css">
<<<<<<< HEAD
=======
    <link rel="stylesheet" href="assets/css/navigation.css">
>>>>>>> team4
    <link rel="stylesheet" href="assets/css/pages/dashboard-admin.css">
</head>

<body>

<<<<<<< HEAD
<?php include __DIR__ . '/includes/header.php'; ?>
=======
>>>>>>> team4
<?php include __DIR__ . '/includes/navigation.php'; ?>

<div class="f4-dashboard-admin">

    <!-- MAIN DASHBOARD -->
<<<<<<< HEAD
    <main class="f4-dashboard-admin__main page-content">
=======
    <main class="f4-dashboard-admin__main">

        <header class="f4-dashboard-admin__mhead">

            <div class="f4-dashboard-admin__brand">

                <img
                    class="f4-dashboard-admin__brand-icon"
                    src="assets/img/lc-attends-icon.png"
                    alt=""
                >

                <span class="f4-dashboard-admin__brand-text">
                    <span class="f4-dashboard-admin__brand-lc">LC</span>
                    <span class="f4-dashboard-admin__brand-attends">Attends</span>
                </span>

            </div>

        </header>

>>>>>>> team4

        <!-- TOP BAR -->
        <div class="f4-dashboard-admin__top">

            <span class="f4-dashboard-admin__crumb">
                Workspace / Overview
            </span>

        </div>


        <!-- GREETING -->
        <div
            class="f4-dashboard-admin__date"
            id="f4-dashboard-admin-date"
            style="margin-top:12px"
        ></div>

        <h1 id="f4-dashboard-admin-greet">
            <span id="f4-dashboard-admin-greet-text">Good morning</span>,
            <?= $adminName ?>.
        </h1>

        <div class="f4-dashboard-admin__sub">

            <p id="f4-dashboard-admin-lead">
                Attendance information is loaded from the database.
            </p>

            <div>
                <a class="f4-dashboard-admin__btn" href="pages/admin/attendance-log.php">
                    View Staff<span class="f4-dashboard-admin__hide-m"> Attendance</span>
                </a>

                <a class="f4-dashboard-admin__btn" href="pages/admin/attendance-log.php">
                    Attendance<span class="f4-dashboard-admin__hide-m"> Log</span>
                </a>
            </div>

        </div>


        <!-- API MESSAGE -->
        <div
            id="f4-dashboard-admin-banner"
            class="f4-dashboard-admin__banner"
            role="status"
            hidden
        ></div>


        <!-- SUMMARY CARDS -->
        <section class="f4-dashboard-admin__stats" aria-label="Summary">

            <div class="f4-dashboard-admin__stat">
                <small>Currently Onsite</small>
                <strong id="f4-dashboard-admin-s-on">–</strong>
                <span>People in the Building</span>
            </div>

            <div class="f4-dashboard-admin__stat">
                <small>Offsite</small>
                <strong id="f4-dashboard-admin-s-off">–</strong>
                <span>Clocked Out Today</span>
            </div>

            <div class="f4-dashboard-admin__stat">
                <small>Not Checked In</small>
                <strong id="f4-dashboard-admin-s-nci">–</strong>
                <span>No Entry Recorded Today</span>
            </div>

            <div class="f4-dashboard-admin__stat">
                <small>Late Comings</small>
                <strong id="f4-dashboard-admin-s-late">–</strong>
                <span>People late today</span>
            </div>

        </section>


        <!-- STAFF ATTENDANCE AND RECENT ACTIVITY -->
        <div class="f4-dashboard-admin__grid">

            <section
                class="f4-dashboard-admin__card"
                id="f4-dashboard-admin-staff"
                aria-labelledby="f4-dashboard-admin-h-staff"
            >

                <h2 id="f4-dashboard-admin-h-staff">
                    Staff Attendance

                    <small class="f4-dashboard-admin__updated">
                        Last updated:
                        <span id="f4-dashboard-admin-updated">--:--:--</span>
                    </small>
                </h2>

                <div class="f4-dashboard-admin__tabs" role="tablist" id="f4-dashboard-admin-tabs">

                    <button role="tab" data-t="all" aria-selected="true">
                        All
                    </button>

                    <button role="tab" data-t="present" aria-selected="false">
                        Present
                    </button>

                    <button role="tab" data-t="absent" aria-selected="false">
                        Absent
                    </button>

                    <button role="tab" data-t="not_checked_in" aria-selected="false">
                        Not Checked In
                    </button>

                    <button role="tab" data-t="away" aria-selected="false">
                        Away
                    </button>

                </div>

                <div class="f4-dashboard-admin__tw" aria-live="polite" aria-busy="true">

                    <table>

                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Department</th>
                                <th>Status</th>
                                <th>In</th>
                                <th>Out</th>
                            </tr>
                        </thead>

                        <tbody id="f4-dashboard-admin-rows"></tbody>

                    </table>

                    <div
                        id="f4-dashboard-admin-state"
                        class="f4-dashboard-admin__state"
                    ></div>

                </div>

            </section>


            <!-- RECENT ACTIVITY -->
            <section
                class="f4-dashboard-admin__card"
                aria-labelledby="f4-dashboard-admin-h-act"
            >

                <h2 id="f4-dashboard-admin-h-act">
                    Recent Activity

                    <span class="f4-dashboard-admin__tag">
                        <span class="f4-dashboard-admin__live-dot"></span>
                        Live
                    </span>
                </h2>

                <ul
                    class="f4-dashboard-admin__feed"
                    id="f4-dashboard-admin-feed"
                ></ul>

                <div
                    id="f4-dashboard-admin-feed-state"
                    class="f4-dashboard-admin__state"
                    hidden
                >
                    No activity yet today.
                </div>

            </section>

        </div>


        <!-- CHARTS -->
        <div class="f4-dashboard-admin__grid2">

            <section class="f4-dashboard-admin__card">

                <h2>Attendance this week</h2>

                <div
                    class="f4-dashboard-admin__chart"
                    id="f4-dashboard-admin-bars"
                ></div>

                <div
                    class="f4-dashboard-admin__wk-leg"
                    id="f4-dashboard-admin-wk-leg"
                ></div>

            </section>


            <section class="f4-dashboard-admin__card">

                <h2>Departments</h2>

                <div
                    class="f4-dashboard-admin__pie"
                    id="f4-dashboard-admin-pie"
                ></div>

                <ul
                    class="f4-dashboard-admin__legend"
                    id="f4-dashboard-admin-legend"
                ></ul>

            </section>

        </div>


        <!-- EARLY ARRIVALS AND GOOGLE SHEETS -->
        <div class="f4-dashboard-admin__grid2" style="margin-top:16px">

            <section
                class="f4-dashboard-admin__card f4-dashboard-admin__early"
                aria-labelledby="f4-dashboard-admin-h-early"
            >

                <div class="f4-dashboard-admin__early-h">

                    <h2 id="f4-dashboard-admin-h-early">
                        Weekly early arrivals report
                    </h2>

                    <a
                        class="f4-dashboard-admin__btn"
                        href="export-csv.php?report=early-arrivals"
                    >
                        Export ↗
                    </a>

                    <p id="f4-dashboard-admin-early-sub"></p>

                </div>

                <div class="f4-dashboard-admin__tw">

                    <table>

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Member</th>
                                <th>Department</th>
                                <th>Early days</th>
                                <th>Earliest Arrival</th>
                            </tr>
                        </thead>

                        <tbody id="f4-dashboard-admin-early-rows"></tbody>

                    </table>

                </div>

                <div
                    id="f4-dashboard-admin-early-state"
                    class="f4-dashboard-admin__empty-s"
                    hidden
                >
                    No early arrivals recorded this week.
                </div>

            </section>


            <!-- GOOGLE SHEETS -->
            <section
                class="f4-dashboard-admin__card f4-dashboard-admin__sheets"
                aria-labelledby="f4-dashboard-admin-h-sheets"
            >

                <div style="display:flex;justify-content:space-between;align-items:center">

                    <h3 id="f4-dashboard-admin-h-sheets">
                        Google Sheets
                    </h3>

                    <span
                        class="f4-dashboard-admin__tag"
                        id="f4-dashboard-admin-sh-status"
                    >
                        Not connected
                    </span>

                </div>

                <small id="f4-dashboard-admin-sh-sync">
                    Not synced yet
                </small>

                <p>
                    <strong style="color:var(--ink)">
                        Your attendance, backed up.
                    </strong>
                </p>

                <p>
                    Connect your organisation's spreadsheet to enable automatic backups.
                </p>

                <a
                    class="f4-dashboard-admin__btn"
                    id="f4-dashboard-admin-sh-open"
                    href="#"
                    target="_blank"
                    rel="noopener"
                >
                    Open Spreadsheet ↗
                </a>

            </section>

        </div>


        <!-- FOOTER -->
        <footer>

            <div class="f4-dashboard-admin__fl">

                <div class="f4-dashboard-admin__brand">

                    <img
                        class="f4-dashboard-admin__brand-icon"
                        src="assets/images/lc-attends-icon.png"
                        alt=""
                    >

                    <span class="f4-dashboard-admin__brand-text">
                        <span class="f4-dashboard-admin__brand-lc">LC</span>
                        <span class="f4-dashboard-admin__brand-attends">Attends</span>
                    </span>

                </div>

                <p>
                    Life Choices invests in young people from all over South Africa,
                    so every one of them has a fair chance in life.
                </p>

            </div>


            <div class="f4-dashboard-admin__fr">

                <h4>VISIT OR CONTACT US</h4>

                <p>
                    314 Imam Haron Rd, Lansdowne,<br>
                    Cape Town, 7780
                </p>

                <p>+27 (0) 21 696 4157</p>
                <p>theteam@lcstudio.co.za</p>
                <p>www.lcstudio.co.za</p>

                <small>Admin access only - LC Attends System</small>

            </div>

        </footer>

    </main>


</div>


<!-- PASS THE API URL TO THE EXISTING DASHBOARD JAVASCRIPT -->
<script>
    window.F4_ONSITE_URL = <?= json_encode(
        $dataUrl,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;
</script>

<!-- Existing dashboard JavaScript handles the API request and dashboard UI. -->
<script src="assets/js/pages/navigation.js"></script>
<script src="assets/js/pages/dashboard-admin.js"></script>
<script src="assets/js/pages/navigation.js" defer></script>

</body>
</html>

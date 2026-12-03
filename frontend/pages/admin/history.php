<?php

declare(strict_types=1);

// Find the project files needed to protect and display this page.
$frontendPath = dirname(__DIR__, 2);
$projectPath = dirname($frontendPath);
$authFunctions = $projectPath . '/backend/includes/functions.php';
$sessionFile = $projectPath . '/backend/includes/session.php';
$databaseFile = $projectPath . '/backend/config/database.php';

// Keep this private page out of browser caches.
header('Cache-Control: no-store');
// Stop safely if Team 1's sign-in files are missing.
if (!is_file($authFunctions) || !is_file($sessionFile) || !is_file($databaseFile)) {
    http_response_code(503);
    exit('Attendance history is temporarily unavailable.');
}

require_once $authFunctions;
if (!function_exists('requireAdmin')) {
    http_response_code(503);
    exit('Attendance history is temporarily unavailable.');
}
// Ask Team 1's guard to check the user before showing attendance.
requireAdmin();

// Enable live history only with Zaarah's approval and a verified same-origin route.
$historyEndpoint = getenv('ATTENDANCE_HISTORY_ENDPOINT') ?: '';
$useDummy = getenv('ATTENDANCE_HISTORY_USE_API') !== '1';

// Tell the shared navigation which page is active.
$navigationConfig = [
    'role' => $_SESSION['role'],
    'active' => 'attendance',
    'links' => [
        'attendance' => 'pages/admin/history.php',
        'dashboard' => is_file($frontendPath . '/dashboard-admin.php') ? 'dashboard-admin.php' : 'index.php',
    ],
];
$sharedParts = $frontendPath . '/includes';
$hasSharedStatus = is_file($frontendPath . '/assets/js/status-states.js');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <base href="../../">
  <title>Attendance History | LC Attends</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/variables.css">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/layout.css">
  <link rel="stylesheet" href="assets/css/component.css">
  <link rel="stylesheet" href="assets/css/attendance-history.css">
  <link rel="stylesheet" href="assets/css/pages/corrections.css">
</head>
<body>
<?php foreach (['header.php', 'navigation.php'] as $part): ?>
  <?php if (is_file($sharedParts . '/' . $part)) { include $sharedParts . '/' . $part; } ?>
<?php endforeach; ?>
<main class="page-content history-content">
<div class="page" id="attendanceHistory"
     data-mode="<?= $useDummy ? 'dummy' : 'api' ?>"
     data-endpoint="<?= htmlspecialchars($historyEndpoint, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
  <?php if ($useDummy): ?><p class="history-demo">Demo data</p><?php endif; ?>
  <p class="crumbs">Workspace / Attendance Log</p>
  <p class="sub">Your Workspace's Attendance</p>

  <div class="layout">
    <div class="main">
      <div class="head">
        <h1>Attendance History</h1>
        <div class="pills" id="pills" role="group" aria-label="Staff summary">
          <button type="button" data-status="onsite" disabled>Onsite &bull; <span id="cOnsite">&mdash;</span></button>
          <button type="button" data-status="" disabled>All Staff &bull; <span id="cAll">&mdash;</span></button>
          <button type="button" data-status="offsite" disabled>Offsite &bull; <span id="cOffsite">&mdash;</span></button>
        </div>
        <div class="range">
          <button type="button" class="box" id="rangeBtn" aria-expanded="false" aria-controls="rangePanel">Date Range &#9662;</button>
          <div id="rangePanel" hidden>
            <div class="range-presets" role="group" aria-label="Date presets">
              <button type="button" class="link" data-range-days="0">Today</button>
              <button type="button" class="link" data-range-days="1">Yesterday</button>
              <button type="button" class="link" data-range-days="7">Last week</button>
              <button type="button" class="link" data-range-period="month">Last month</button>
              <button type="button" class="link" data-range-period="quarter">Last quarter</button>
            </div>
            <div class="range-calendar">
              <div class="calendar-navigation">
                <button type="button" id="previousMonth" aria-label="Previous month">&lsaquo;</button>
                <select id="calendarMonth" aria-label="Calendar month"></select>
                <span id="calendarYear" aria-live="polite"></span>
                <button type="button" id="nextMonth" aria-label="Next month">&rsaquo;</button>
              </div>
              <div class="calendar-days" aria-hidden="true">
                <span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span><span>Su</span>
              </div>
              <div class="calendar-days" id="calendarDays" role="group" aria-label="Calendar dates"></div>
              <div class="date-fields">
                <label for="from">From <input type="date" id="from" aria-describedby="dateError"></label>
                <label for="to">To <input type="date" id="to" aria-describedby="dateError"></label>
              </div>
              <p id="dateError" role="alert" hidden></p>
              <div class="range-actions">
                <button type="button" class="link" id="clearDates">Reset</button>
                <button type="button" class="btn" id="applyDates">Apply</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <form class="filters" id="filters" role="search" method="get" action="pages/admin/history.php">
        <input class="box" type="search" id="search" name="employee" placeholder="Search by Name or Staff ID" aria-label="Search by name or staff ID">
        <select class="box" id="department" aria-label="Department"><option value="">All Departments</option></select>
        <select class="box" id="status" aria-label="Status">
          <option value="">Status</option>
          <option value="onsite">Still IN</option>
          <option value="offsite">Completed</option>
        </select>
        <label class="box">In <input type="time" id="in" aria-label="Clocked in from"></label>
        <label class="box">Out <input type="time" id="out" aria-label="Clocked out by"></label>
        <div class="filter-actions">
          <button class="btn" type="submit">Search</button>
          <button class="link" type="button" id="clearFilters">Clear filters</button>
        </div>
      </form>
      <p id="filterAvailability" class="muted" hidden>Department, status and time filters are unavailable from the history service.</p>

      <section class="log" aria-label="Attendance records">
        <div class="table-scroll" role="region" aria-label="Attendance table, scroll to view all columns" tabindex="0" hidden>
          <table>
            <thead>
              <tr>
                <th scope="col">Employee name and ID</th>
                <th scope="col">Department</th>
                <th scope="col">Status</th>
                <th scope="col">Attendance date</th>
                <th scope="col">Clock-in</th>
                <th scope="col">Clock-out</th>
                <th scope="col">Edit Time</th>
              </tr>
            </thead>
            <tbody id="records"></tbody>
          </table>
        </div>
        <div id="sharedHistoryState" hidden></div>
        <div class="history-feedback">
          <svg id="emptyHistoryIcon" width="96" height="72" viewBox="0 0 96 72" aria-hidden="true" hidden>
            <rect x="6" y="10" width="61" height="48" rx="5" fill="var(--history-calendar-paper)"/>
            <path d="M6 24h61M19 7v12M54 7v12M18 34h7m9 0h7m-23 11h7" fill="none" stroke="var(--history-calendar-ink)" stroke-width="5" stroke-linecap="round"/>
            <circle cx="66" cy="48" r="19" fill="white" stroke="var(--history-calendar-ink)" stroke-width="4"/>
            <path d="M66 37v11l9 5" fill="none" stroke="var(--history-calendar-ink)" stroke-width="3" stroke-linecap="round"/>
            <path d="m81 14 6-6m-2 17 8-2" stroke="var(--lime)" stroke-width="3" stroke-linecap="round"/>
          </svg>
          <p id="message" role="status" aria-live="polite">Loading attendance records&hellip;</p>
          <button type="button" id="retryHistory" class="btn" hidden>Try again</button>
          <button type="button" id="clearEmptyFilters" class="link" hidden>Clear filters</button>
        </div>
      </section>

      <div class="history-pagination">
        <p id="recordCount" role="status" tabindex="-1"></p>
        <nav id="pagination" aria-label="Attendance history pages" hidden></nav>
      </div>

      <div class="under">
        <!-- S2-18B integration hook. -->
        <button type="button" class="btn" id="exportBtn" disabled>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M6 2h9l5 5v15H6z"/><path d="M12 10v7m-3-3l3 3 3-3"/></svg>
          Download attendance records
        </button>
      </div>
      <p id="exportError" role="alert" hidden></p>
    </div>

    <aside class="activity" aria-label="Recent activity">
      <h2>Recent Activity</h2>
      <div class="activity-sub"><span class="muted" id="activityLabel">Activity unavailable</span></div>
      <ul id="activity"></ul>
    </aside>
  </div>

</div>
</main>
<?php if (is_file($sharedParts . '/footer.php')) { include $sharedParts . '/footer.php'; } ?>
<dialog
  class="edit-time-modal"
  id="edit-time-modal"
  aria-labelledby="edit-time-title"
  aria-describedby="edit-time-description"
  data-edit-time-dialog
>
  <header class="edit-time-modal__header">
    <span class="edit-time-modal__avatar" data-edit-time-initials aria-hidden="true"></span>
    <div class="edit-time-modal__identity">
      <h2 class="edit-time-modal__title" id="edit-time-title">Edit Employee Attendance</h2>
      <p class="edit-time-modal__staff">
        <span data-edit-time-staff-name></span>
        <span data-edit-time-staff-id></span>
      </p>
    </div>
    <button
      class="edit-time-modal__close"
      type="button"
      data-edit-time-close
      aria-label="Close Edit Time form"
    >
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M6 6l12 12M18 6 6 18"></path>
      </svg>
    </button>
  </header>

  <form class="edit-time-modal__form" id="editTimeForm" data-edit-time-form method="dialog">
    <input type="hidden" id="attendanceId" name="attendance_id">
    <p class="edit-time-modal__description" id="edit-time-description">
      Attendance corrections are unavailable until the corrections team completes integration.
    </p>

    <div class="edit-time-modal__content">
      <div class="edit-time-modal__fields">
        <div class="edit-time-modal__field">
          <label class="edit-time-modal__label" for="clockInInput">Clock In</label>
          <input
            class="edit-time-modal__input"
            id="clockInInput"
            name="clock_in"
            type="time"
          >
        </div>

        <div class="edit-time-modal__field">
          <label class="edit-time-modal__label" for="clockOutInput">Clock Out</label>
          <input
            class="edit-time-modal__input"
            id="clockOutInput"
            name="clock_out"
            type="time"
          >
        </div>

        <div class="edit-time-modal__field">
          <label class="edit-time-modal__label" for="edit-time-reason">Reason for Change</label>
          <textarea
            class="edit-time-modal__textarea"
            id="edit-time-reason"
            name="reason"
            placeholder="Add comment here..."
            rows="4"
          ></textarea>
        </div>
      </div>

      <aside class="edit-time-modal__clock" aria-label="Current time">
        <svg class="edit-time-modal__clock-icon" viewBox="0 0 100 100" aria-hidden="true">
          <circle cx="50" cy="50" r="44"></circle>
          <path d="M50 24v27l20 12"></path>
        </svg>
        <p class="edit-time-modal__clock-label">The time is now:</p>
        <time class="edit-time-modal__clock-time" data-edit-time-now>--:--</time>
      </aside>
    </div>

    <p
      class="edit-time-modal__notice"
      data-edit-time-notice
      role="status"
      aria-live="polite"
      hidden
    ></p>

    <footer class="edit-time-modal__actions">
      <button class="edit-time-modal__button edit-time-modal__button--cancel" type="button" data-edit-time-close>
        Cancel
      </button>
      <button class="edit-time-modal__button edit-time-modal__button--save" type="submit" disabled>
        Save Changes
      </button>
    </footer>
  </form>
</dialog>
<?php if (is_file($frontendPath . '/assets/js/navigation.js')): ?>
  <script src="assets/js/navigation.js" defer></script>
<?php endif; ?>
<?php if ($hasSharedStatus): ?>
  <script src="assets/js/status-states.js" defer></script>
<?php endif; ?>
<template id="historyPencil">
  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" aria-hidden="true" focusable="false">
    <path d="m14.7 5.3 4 4M4 20l4.5-1 10.1-10.1a2.1 2.1 0 0 0-3-3L5.5 16 4 20Z"></path>
  </svg>
</template>
<script src="assets/js/attendance-history.js" defer></script>
<!-- Keep the existing modal UI. Only load correction submission scripts after ownership is resolved. -->
<script src="assets/js/pages/admin-corrections.js" defer></script>
<script src="assets/js/edit-attandance.js" defer></script>
</body>
</html>

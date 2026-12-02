<?php
// Attendance History Page

declare(strict_types=1);

// Set South African timezone
date_default_timezone_set('Africa/Johannesburg');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Attendance History | LC Attends</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/variables.css">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/attendance-history.css">
  <link rel="stylesheet" href="assets/css/edit-time-modal.css">
</head>
<body>
<div class="page">
  <p class="crumbs">Workspace / Attendance Log</p>
  <p class="sub">Your Workspace's Attendance</p>

  <div class="layout">
    <div class="main">
      <div class="head">
        <h1>Attendance History</h1>
        <div class="pills" id="pills">
          <button type="button" data-status="onsite">Onsite &bull; <span id="cOnsite">0</span></button>
          <button type="button" data-status="">All Staff &bull; <span id="cAll">0</span></button>
          <button type="button" data-status="offsite">Offsite &bull; <span id="cOffsite">0</span></button>
        </div>
        <div class="range">
          <button type="button" class="box" id="rangeBtn" aria-expanded="false" aria-controls="rangePanel">Date Range &#9662;</button>
          <div id="rangePanel" hidden>
            <label>From <input type="date" id="from"></label>
            <label>To <input type="date" id="to"></label>
            <button type="button" class="link" id="clearDates">Clear dates</button>
          </div>
        </div>
      </div>

      <form class="filters" id="filters" onsubmit="return false">
        <input class="box" type="search" id="search" placeholder="Search by Name or Staff ID" aria-label="Search by name or staff ID">
        <select class="box" id="department" aria-label="Department"><option value="">All Departments</option></select>
        <select class="box" id="status" aria-label="Status">
          <option value="">Status</option>
          <option value="onsite">Onsite</option>
          <option value="offsite">Offsite</option>
          <option value="not_checked_in">Not Checked In</option>
        </select>
        <label class="box">In <input type="time" id="in" aria-label="Clocked in from"></label>
        <label class="box">Out <input type="time" id="out" aria-label="Clocked out by"></label>
      </form>

      <section class="log" aria-label="Attendance records">
        <table>
          <thead>
            <tr>
              <th scope="col">Staff</th>
              <th scope="col">Department</th>
              <th scope="col">Status</th>
              <th scope="col">Clocked In</th>
              <th scope="col">Clocked Out</th>
            </tr>
          </thead>

        </td>
        <ul id="records"></ul>
        <p id="message" role="status" hidden></p>
      </section>

      <div class="under">
        <!-- S2-18b: Export CSV. Zaarah and Wendy build the export; you add the error message and the double-click block. -->
        <button type="button" class="btn" id="exportBtn">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M6 2h9l5 5v15H6z"/><path d="M12 10v7m-3-3l3 3 3-3"/></svg>
          Download attendance records
        </button>
      </div>
      <p id="exportError" role="alert" hidden></p>
    </div>

    <aside class="activity" aria-label="Recent activity">
      <h2>Recent Activity</h2>
      <div class="activity-sub"><span class="muted">Today's latest updates</span><span class="live"><i></i>Live</span></div>
      <ul id="activity"></ul>
    </aside>
  </div>

  <!-- Footer: built by a teammate, add it here when it is ready -->
</div>
<dialog
  class="edit-time-modal"
  id="edit-time-modal"
  aria-labelledby="edit-time-title"
  aria-describedby="edit-time-description"
  data-edit-time-dialog
>
  <header class="edit-time-modal__header">
    <span class="edit-time-modal__avatar" data-edit-time-initials aria-hidden="true">PH</span>
    <div class="edit-time-modal__identity">
      <h2 class="edit-time-modal__title" id="edit-time-title">Edit Employee Attendance</h2>
      <p class="edit-time-modal__staff">
        <span data-edit-time-staff-name>Prue Halliwell</span>
        <span data-edit-time-staff-id>LC-322</span>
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

  <form class="edit-time-modal__form" id="editTimeForm" data-edit-time-form>
    <input type="hidden" id="attendanceId" name="attendance_id">
    <p class="edit-time-modal__description" id="edit-time-description">
      Update the clock-in or clock-out time and add a reason for the change.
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
      <button class="edit-time-modal__button edit-time-modal__button--save" type="submit">
        Save Changes
      </button>
    </footer>
  </form>
</dialog>
<script src="assets/js/edit-time-modal.js" defer></script>
<script src="assets/js/attendance-history.js" defer></script>
<script src="assets/js/edit-attendance.js" defer></script>
</body>
</html>
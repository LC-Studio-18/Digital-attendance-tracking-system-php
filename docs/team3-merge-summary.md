# Team 3 Merge and Session Change Summary

Snapshot: 7 December 2026.

## Git state

- The Team 3 merge is committed as `1d702ce` (`Merge branch 'team3' ... into QA2`).
- The merge commit has 84 changed files: 12,841 insertions and 812 deletions.
- Git reports no unresolved merge entries.
- There are six staged authentication-routing changes and three separate unstaged file changes. Details are below.

## Team 3 work brought into QA2

### Backend and database

- Added attendance history, correction, CSV export, staff-onsite, dashboard, employee-dashboard and QR clock-in APIs:
  [attendance-history.php](../backend/api/attendance-history.php),
  [correct_attendance.php](../backend/api/correct_attendance.php),
  [export-attendance-csv.php](../backend/api/export-attendance-csv.php),
  [staff-onsite.php](../backend/api/staff-onsite.php),
  [dashboard.php](../backend/api/dashboard.php),
  [employee/dashboard.php](../backend/api/employee/dashboard.php),
  [qr-clock-in.php](../backend/api/attendance/qr-clock-in.php).
- Added QR token/clock-in services and attendance-history service:
  [QrClockInService.php](../backend/services/QrClockInService.php),
  [QrTokenService.php](../backend/services/QrTokenService.php),
  [attendanceHistoryService.php](../backend/services/attendanceHistoryService.php).
- Added shared attendance calculations, queries and audit helpers:
  [attendance-time.php](../backend/includes/attendance-time.php),
  [attendance_functions.php](../backend/includes/attendance_functions.php),
  [dashboard-queries.php](../backend/includes/dashboard-queries.php),
  [audit_log_helper.php](../backend/includes/audit_log_helper.php).
  `calculateAttendanceHours()` uses SAST, calculates hours to two decimal places, and rejects negative durations.
- Added QR migration and moved the database schema, seed data, app-user SQL and attendance migrations into [backend/database/](../backend/database/). The credentials example was moved into [backend/config/](../backend/config/).
- Updated database connection, login/session helpers, the login controller and attendance model.

### Frontend

- Added the QR check-in page, camera scanner, manual-entry fallback, supporting JavaScript, and camera test harness:
  [check-in.php](../frontend/check-in.php),
  [qr-scanner.js](../frontend/assets/js/qr-scanner.js),
  [check-in.js](../frontend/assets/js/check-in.js),
  [camera-check.html](../frontend/tests/camera-check.html).
- Added staff/admin dashboard pages, scripts and styles, plus attendance history, status badge, and edit-time modal components. Main entry points include [dashboard-admin.php](../frontend/dashboard-admin.php), [pages/staff/dashboard.php](../frontend/pages/staff/dashboard.php), [attendance-history.js](../frontend/assets/js/attendance-history.js), and [status-badge.php](../frontend/partials/status-badge.php).
- Updated shared CSS, variables, layout and login styles; added logos and icons under [frontend/assets/](../frontend/assets/).
- Added frontend setup notes in [frontend/README.md](../frontend/README.md), backend dashboard API notes in [api-dashboard.md](../backend/docs/api-dashboard.md), and automated tests/documentation under [tests/](../tests/) and [backend/tests/](../backend/tests/).

## Merge conflict decisions made during this session

- [frontend/index.php](../frontend/index.php): retained the authenticated dashboard. Clock-in/out remain in their dedicated pages.
- [component.css](../frontend/assets/css/component.css): retained useful styles from both sides, removed conflict-marker text, and moved its font `@import` to the top.
- [README.md](../README.md) and [backend/database/README.md](../backend/database/README.md): kept the database setup guidance and corrected paths to match the new `backend/database/` and `backend/config/` locations.
- Kept the clock-out request-token and one-open-session migrations in [backend/database/](../backend/database/) and retained the updated token-based clock-out contract in [clock-out-api.md](./clock-out-api.md).

## Authentication redirect fix made after the merge

These six files have staged, not-yet-committed changes:

- [functions.php](../backend/includes/functions.php): added `frontendUrl()` to build paths for either a frontend web root or a project served from a subfolder; unauthenticated browser requests now use it.
- [session.php](../backend/includes/session.php): logout redirects through the helper.
- [login-submit.php](../frontend/login-submit.php): invalid submissions and missing backend handlers redirect through the helper.
- [login.php](../backend/api/auth/login.php): login failure, success and invalid-method redirects now use the helper.
- [reset-password.php](../backend/api/auth/reset-password.php): reset-flow redirects use the helper.
- [pages/staff/dashboard.php](../frontend/pages/staff/dashboard.php): login redirects and the client-side login URL use the helper.

PHP lint passed for all six files. The helper was checked for XAMPP subfolder, frontend-web-root and backend-script paths. Browser checks confirmed both clock pages redirect to the actual `frontend/login.php` rather than `/login.php` at the host root. The CSS asset URL also returned the stylesheet successfully.

## Other unstaged working-tree edits

These are separate from the staged redirect fix and are not included in the merge commit:

- [database.php](../backend/config/database.php): changes the credentials lookup to `../../config/credentials.php`. It also removes `failDatabaseConnection()` and restores a simpler plain-text error exit, so the merge's JSON-aware database-error behavior is no longer present in the working copy.
- [AttendanceModel.php](../backend/models/AttendanceModel.php): removes legacy `user_id`/`clock_in_time` methods and conflict-marker text, and adds `findByClockOutToken()` for clock-out retries. Review and stage this cleanup if intended.
- [index.php](../frontend/index.php): only changes the opening PHP tag/declaration formatting.

## Current limitation

The redirects and CSS asset paths were checked, but a full authenticated clock-in/out flow was not run against a configured local database.

## Complete Team 3 merge file inventory

The merge commit's 84-file count uses Git's rename detection. The database and credentials files listed as moved below each count as one rename, not a separate deletion and addition.

### Backend

- APIs: [attendance-history.php](../backend/api/attendance-history.php), [qr-clock-in.php](../backend/api/attendance/qr-clock-in.php), [login.php](../backend/api/auth/login.php), [correct_attendance.php](../backend/api/correct_attendance.php), [dashboard.php](../backend/api/dashboard.php), [employee/dashboard.php](../backend/api/employee/dashboard.php), [export-attendance-csv.php](../backend/api/export-attendance-csv.php), [staff-onsite.php](../backend/api/staff-onsite.php).
- Config and database: [credentials.example.php](../backend/config/credentials.example.php), [database.php](../backend/config/database.php), [README.md](../backend/database/README.md), [create_app_user.sql](../backend/database/create_app_user.sql), [002_qr_clock_in.sql](../backend/database/migrations/002_qr_clock_in.sql), [s2-09b_add_clock_out_request_token.sql](../backend/database/s2-09b_add_clock_out_request_token.sql), [s2-09b_add_duration_seconds.sql](../backend/database/s2-09b_add_duration_seconds.sql), [s2-10b_one_open_session_per_user.sql](../backend/database/s2-10b_one_open_session_per_user.sql), [schema.sql](../backend/database/schema.sql), [seed.sql](../backend/database/seed.sql).
- API documentation: [api-dashboard.md](../backend/docs/api-dashboard.md).
- Includes: [attendance-time.php](../backend/includes/attendance-time.php), [attendance_functions.php](../backend/includes/attendance_functions.php), [audit_log_helper.php](../backend/includes/audit_log_helper.php), [dashboard-queries.php](../backend/includes/dashboard-queries.php), [functions.php](../backend/includes/functions.php), [login-controller.php](../backend/includes/login-controller.php), [session.php](../backend/includes/session.php).
- Model and services: [AttendanceModel.php](../backend/models/AttendanceModel.php), [QrClockInService.php](../backend/services/QrClockInService.php), [QrTokenService.php](../backend/services/QrTokenService.php), [attendanceHistoryService.php](../backend/services/attendanceHistoryService.php).
- Backend tests: [QrClockInEndpointTest.php](../backend/tests/QrClockInEndpointTest.php), [QrClockInServiceTest.php](../backend/tests/QrClockInServiceTest.php), [QrTokenServiceTest.php](../backend/tests/QrTokenServiceTest.php).

### Frontend

- Pages and setup: [README.md](../frontend/README.md), [attendance-history.html](../frontend/attendance-history.html), [check-in.php](../frontend/check-in.php), [config.php](../frontend/config.php), [dashboard-admin.php](../frontend/dashboard-admin.php), [harness.php](../frontend/dev/harness.php), [stub.php](../frontend/dev/stub.php), [index.php](../frontend/index.php), [staff dashboard](../frontend/pages/staff/dashboard.php), [status-badge.php](../frontend/partials/status-badge.php), [camera-check.html](../frontend/tests/camera-check.html), [camera-check.js](../frontend/tests/camera-check.js).
- CSS: [attendance-history.css](../frontend/assets/css/attendance-history.css), [base.css](../frontend/assets/css/base.css), [check-in.css](../frontend/assets/css/check-in.css), [component.css](../frontend/assets/css/component.css), [dashboard-admin.css](../frontend/assets/css/dashboard-admin.css), [edit-time-modal.css](../frontend/assets/css/edit-time-modal.css), [layout.css](../frontend/assets/css/layout.css), [login.css](../frontend/assets/css/login.css), [employee-dashboard.css](../frontend/assets/css/pages/employee-dashboard.css), [status-badge.css](../frontend/assets/css/status-badge.css), [status-card.css](../frontend/assets/css/status-card.css), [variables.css](../frontend/assets/css/variables.css).
- JavaScript: [attendance-history.js](../frontend/assets/js/attendance-history.js), [check-in.js](../frontend/assets/js/check-in.js), [dashboard-admin.js](../frontend/assets/js/dashboard-admin.js), [dashboard.js](../frontend/assets/js/dashboard.js), [edit-attendance.js](../frontend/assets/js/edit-attendance.js), [edit-time-modal.js](../frontend/assets/js/edit-time-modal.js), [login.js](../frontend/assets/js/login.js), [employee-dashboard.js](../frontend/assets/js/pages/employee-dashboard.js), [qr-scanner.js](../frontend/assets/js/qr-scanner.js), [status-api.js](../frontend/assets/js/status-api.js), [status-badge.js](../frontend/assets/js/status-badge.js).
- Data and images: [attendance-history.json](../frontend/assets/data/attendance-history.json), [onsite-dummy.php](../frontend/assets/data/onsite-dummy.php), [lc-logo.png](../frontend/assets/images/lc-logo.png), [lc-attends-icon.png](../frontend/assets/img/lc-attends-icon.png), [lc-favicon.png](../frontend/assets/img/lc-favicon.png).

### Root documentation, moves and tests

- Root documentation: [README.md](../README.md).
- Moved credentials template: `config/credentials.example.php` → [backend/config/credentials.example.php](../backend/config/credentials.example.php).
- Moved database files: `database/create_app_user.sql`, `database/s2-09b_add_clock_out_request_token.sql`, `database/s2-09b_add_duration_seconds.sql`, `database/s2-10b_one_open_session_per_user.sql`, `database/schema.sql` and `database/seed.sql` → their matching files under [backend/database/](../backend/database/).
- Removed: `docs/.gitkeep`.
- Root tests/docs: [README.md](../tests/README.md), [check-in.test.js](../tests/check-in.test.js), [dashboard-live-test.php](../tests/dashboard-live-test.php), [dashboard-queries-test.php](../tests/dashboard-queries-test.php), [dashboard-security-test.md](../tests/dashboard-security-test.md), [fake-dom.js](../tests/fake-dom.js), [midnight-test.php](../tests/midnight-test.php), [qr-scanner.test.js](../tests/qr-scanner.test.js), [testAttendanceHistory.php](../tests/testAttendanceHistory.php).

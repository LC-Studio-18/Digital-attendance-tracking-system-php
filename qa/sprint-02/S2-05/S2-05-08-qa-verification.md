# S2-05-08 - QA Test Login/Logout Scenarios and Record Approval

## Information
- Parent ticket: S2-05 - Login and Logout with PHP Sessions
- Assigned developer: Team 1 QA
- QA status: Partial - controller, session helper, guest routing and logout route checks passed; MySQL login, login-cookie flags, authenticated browser Back and PHP 8.2+ validation remain
- Build / commit SHA: `9e16dd8` (`origin/team1`)
- Figma design / version tested: [Open Figma design](https://www.figma.com/design/Tlkxebvj6tGK2rqH57wFXN/S1-08?node-id=0-1&t=0aqGnI5ErYzrNuwV-1) - version:
- Test environment: Windows/XAMPP; PHP 8.0.30 (README requires 8.2+); SQLite in-memory controller fixtures and local PHP built-in server. MySQL was unavailable for this retest.

## Objective
- Verify valid login, wrong password, unknown email, deactivated account, logout, and browser Back behavior; record results before QA approval.

## Acceptance Criteria
- [ ] Valid staff and admin credentials tested against MySQL fixtures and the HTTP handler on the current build.
- [ ] Wrong password, unknown email, and deactivated account tested against MySQL fixtures and the HTTP handler on the current build.
- [ ] Logout and browser Back behavior are tested.
- [x] Results and evidence are recorded; approval remains withheld until all criteria pass.

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Run the complete login/logout scenario set from the objective | Each result is recorded against the expected behavior and outstanding defects are linked | On `9e16dd8`, isolated SQLite controller tests passed valid staff/admin and uniform generic failures. The session helper regenerated ID and set expected session data; direct authenticated-session logout removed the session and subsequent `requireLogin()` did not preserve it. Guest dashboard redirect and HTTP logout route passed. The login page/wrapper cookie lacks HttpOnly/SameSite. MySQL-backed HTTP login, authenticated HTTP logout, and browser Back were not tested. | Partial | Keep sign-off pending BUG-009, database-backed sign-in, authenticated browser coverage, and PHP 8.2+ validation. BUG-011 passes for the documented web root. |

## Test History

| Date | Tester | Test / retest / regression | Version tested | Result | Notes |
|---|---|---|---|---|---|
| 2026-11-26 | QA | backend test | `f16502f` | Blocked | Isolated checks recorded; full integration and browser acceptance criteria remain pending. |
| 2026-11-26 | QA | MySQL/HTTP retest | `f16502f` + MySQL QA fixtures | Blocked | Database setup and backend HTTP scenarios exercised; outstanding UI, route, SameSite, seeder, and runtime blockers prevent sign-off. |
| 2026-11-27 | QA | Backend regression retest | `f16502f` (matches `origin/backend1`) | Blocked | PHP lint, MySQL checks, staff/admin HTTP login, generic failures, and logout retested. BUG-009, HTTP 501 dashboard placeholder, and missing frontend/protected-route/browser coverage remain. |
| 2026-11-27 | QA | merged frontend/backend retest | `2ae8032` (`origin/team1`) | Blocked | Login UI/error rendering and protected dashboard guard tested. Valid login returns HTTP 501; frontend cookie omits HttpOnly/SameSite; logout/browser Back, admin-route coverage, and PHP 8.2+ validation remain outstanding. |
| 2026-11-27 | QA | latest team1 sign-in regression retest | `cbcf8ae` (`origin/team1`) | Blocked | Valid QA login authenticated and reached the protected page; HTTP 501 remains. Cookie flags are missing and the visitor redirect target returns 404. |
| 2026-11-27 | QA | isolated browser screenshot retest | `f2aa1a6` (`origin/team1`) | Blocked | Valid login POST returned 501; authenticated page returned 200. Synthetic invalid login displayed the generic error. Guest redirect ends at 404; no logout control/route is available. Screenshots are linked in the test result. |
| 2026-11-30 | QA | team1 retest | `9e16dd8` (`origin/team1`) | Partial | SQLite-backed login-controller and session-helper checks passed. Guest redirect and logout route returned expected HTTP responses. MySQL-backed login and authenticated browser Back remain unverified; login form cookies still lack HttpOnly/SameSite. |

## Linked Bugs
- BUG-009 - Session cookie SameSite=Lax is missing.
- Frontend login wrapper also omits HttpOnly on its session cookie.
- BUG-010 - Test-account seeder/schema mismatch; remains open.
- BUG-011 - Resolved for the documented `frontend/` web root; the guest redirect target `/login.php` returns HTTP 200.

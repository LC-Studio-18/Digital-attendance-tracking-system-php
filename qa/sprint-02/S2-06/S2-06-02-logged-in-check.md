# S2-06-02 - Build the Reusable Logged-In Check

## Information
- Parent ticket: S2-06 - Staff and Admin Role Permissions
- Assigned developer: Avela Gxotiwe
- QA status: Passed on retest with the documented `frontend` web root
- Build / commit SHA: `9e16dd8` (`origin/team1`)
- Figma design / version tested: Not Applicable
- Test environment: Windows/XAMPP; PHP 8.0.30; `attendance_test_db`; local PHP server, browser, and isolated sessions.

## Objective
- Build a reusable server-side check that confirms a user has an authenticated session and redirects unauthenticated visitors to the login page.

## Acceptance Criteria
- [ ] Check can be reused by protected pages and endpoints.
- [ ] Logged-out requests are denied and redirected to login.
- [ ] A valid logged-in staff or admin session passes the authentication check.

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Call the check with logged-out, staff, and admin session states | Logged-out state is redirected to a working login page; authenticated roles pass this login-only check | On `9e16dd8`, a guest request to `/index.php` with `frontend/` as the web root returned HTTP 302 to `/login.php`; `/login.php` returned HTTP 200. Direct CLI dashboard checks for staff and admin passed; the authenticated HTTP dashboard matrix remains outstanding. | Passed for the documented web-root setup | BUG-011 is resolved for this configuration. Recheck if deployment uses a different web-root mapping. |

## Test History

| Date | Tester | Test / retest / regression | Version tested | Result | Notes |
|---|---|---|---|---|---|
| 2026-11-27 | QA | backend retest | `2b44dcb` | Passed | Visitor redirected; staff/admin passed the login-only guard on the existing dashboard. |
| 2026-11-27 | QA | merged frontend/backend retest | `2ae8032` (`origin/team1`) | Passed | Login form established staff/admin sessions; authenticated dashboard requests returned HTTP 200. Login POST still returns HTTP 501. |
| 2026-11-27 | QA | latest team1 redirect regression retest | `cbcf8ae` (`origin/team1`) | Failed | Guest redirect targets `/login.php` and ends at 404; valid QA staff session still passes the protected page. |
| 2026-11-27 | QA | Chrome redirect regression retest | `f2aa1a6` (`origin/team1`) | Failed | Guest redirect still targets `/login.php` and ends at 404; authenticated Chrome session passes the protected route with HTTP 200. |
| 2026-11-30 | QA | team1 retest | `94f868d` (`origin/team1`) | Passed | Guest redirect reaches the login page under the documented `frontend/` web-root setup; direct guard calls confirm authenticated staff/admin pass the login check. |
| 2026-11-30 | QA | Caleb team1 retest | `9e16dd8` (`origin/team1`) | Passed | Guest dashboard request returned 302 to `/login.php`, which returned 200 with `frontend/` as web root. Direct CLI checks confirmed authenticated role sessions pass the login check. |

## Linked Bugs
BUG-011 - Resolved for the documented setup where `frontend/` is the web root: `/login.php` returned HTTP 200 after the guest redirect. Recheck if deployment uses a different web-root mapping.

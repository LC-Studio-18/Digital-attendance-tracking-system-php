# S2-06 - Staff and Admin Role Permissions

## Ticket Information
- Team: 1
- Sprint: 2
- QA tester: Ahlumile Totose
- Ticket link:
- Assigned developer(s): Rushin Presence; frontend coordination for access-denied wording
- Feature branch(es): `team1-role-checks` (PR #2, merged)
- Build / commit SHA: `7f468e7` (`origin/team1`; retested 2026-11-30)
- Figma design / version tested: Not Applicable
- QA status: Partial - protected-page and admin-guard role checks pass on the current MySQL-backed database. Admin endpoint behavior is intentionally deferred to the next ticket; both guarded endpoints return 501 for admins. PHP 8.2+ validation remains outstanding.

## Requirements
- User story and context: As an admin, I want admin pages and actions to be blocked for staff, so they cannot view or modify other staff's attendance data. Visitors must be redirected to login, and staff must be denied access to admin pages and endpoints by server-side checks.

## Acceptance Criteria
- [x] Visitors who are not logged in are redirected to the login page for every protected page and endpoint.
- [x] Admin endpoints reject staff users on the server, including direct URL or request access. No admin HTML pages exist in this ticket's scope.
- [ ] Staff receive a clear access-denied message on admin pages, with wording agreed with Frontend.
- [x] Role authorization uses session/database data and never trusts browser-supplied role values.
- [x] Reusable logged-in and admin-only checks are applied to every existing protected page and endpoint.
- [x] Every existing protected route is tested as an admin, staff user, and logged-out visitor; results are recorded. Final sign-off remains partial for the outstanding items below.

## Definition of Done
- [ ] All linked subtasks are complete.
- [ ] Every existing protected route is recorded in the test scope and tested for the required user states.
- [ ] Access-control results and any defects are recorded; QA sign-off is given only after acceptance criteria pass.

## Dependencies
- Hard dependencies: S2-03 (database and attendance tables, including staff role) and S2-05 (PHP login sessions).
- Blocks: S2-08, S2-09, S2-11B, S2-12B, S2-14, S2-16A, S2-16B, S2-17A, S2-17B, S2-18A, S2-19a, S2-19b, S2-20a, S2-20b, S2-22, and S2-29.
- Admin pages, staff account creation, login/logout, and roles beyond staff and admin are out of scope.

## Subtasks

| ID | Description | QA status | Report |
|---|---|---|---|
| S2-06-01 | Confirm role storage with the S2-03 owner |Pass | [Report](S2-06-01-confirm-role-storage.md) |
| S2-06-02 | Build the reusable logged-in check | Pass - guest redirect and active staff/admin dashboard access verified against DB-backed accounts | [Report](S2-06-02-logged-in-check.md) |
| S2-06-03 | Build the reusable admin-only check | Pass - staff denied and admin reaches the guarded endpoint; endpoint operations remain deferred | [Report](S2-06-03-admin-only-check.md) |
| S2-06-04 | Add access-denied message and agree wording with Frontend | Pass - staff receives the agreed 403 JSON message on both admin endpoints | [Report](S2-06-04-access-denied-message.md) |
| S2-06-05 | Apply checks to every existing protected page and endpoint | Pass - dashboard uses `requireLogin()`; both admin endpoint stubs use `requireAdmin()` | [Report](S2-06-05-apply-protection.md) |
| S2-06-06 | QA test protected pages by role and record sign-off | Partial - role matrix passes; admin operations return 501 until the next ticket, and PHP 8.2+ remains untested | [Report](S2-06-06-qa-verification.md) |

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | As a logged-out visitor, request each protected page and endpoint | Each request is denied and redirects to the working login page or returns API 401 | On `7f468e7`, guest `/frontend/index.php` returned 302 to `/login.php` and the login page returned 200. Guest requests to both admin endpoint files returned 401 JSON. | Passed | Tested on PHP 8.0.30; PHP 8.2+ validation remains outstanding. |
| TC-02 | As a staff user, request each admin page and endpoint directly | Server denies access; admin data/actions are unavailable and the agreed denial message is returned | Active staff session received HTTP 403 from both admin endpoints with `Access denied. You do not have permission to access this page.` The protected dashboard returned 200 and showed Staff. | Passed | Endpoints were tested with the project root as the temporary PHP server document root. |
| TC-03 | As an admin, request each admin page and endpoint | Access is allowed only where the admin role is required | Active admin session received HTTP 200 on the dashboard. Both guarded endpoints passed authorization and returned HTTP 501 JSON because create/deactivate behavior is deferred to the next ticket. | Partial | The authorization gate passes; endpoint business behavior is not implemented or in this ticket's scope. |
| TC-04 | Submit forged role values through URL, form data, or editable client-side state | Authorization remains based on trusted session/database role; forged values do not grant access | Direct `requireAdmin()` checks with a staff database ID and forged session role `admin` returned 403; an admin database ID with forged session role `staff` was authorized. The database role replaced the supplied session role. | Passed | Guard checks use the current database role. |

## Linked Bugs
BUG-010: The MySQL connection/schema checks passed on 2026-11-30. The test-account seeder was not run because the local credentials do not declare the required `local` or `qa` environment; no accounts were modified.
BUG-011 - Resolved for the documented setup where `frontend/` is the web root: `/login.php` returns HTTP 200 after the guest redirect. Recheck if deployment uses a different web-root mapping.

## Testing Summary
- Total: 4
- Passed: 3
- Failed: 0
- Partial: 1
- Blocked: 0
- Not Run: 0

## QA Sign-off
- Status: Partial - role enforcement is verified for every existing protected route. Admin endpoint operations remain deferred, and PHP 8.2+ validation is pending.
- Tested version: `7f468e7` (`origin/team1`)
- QA tester: Ahlumile Totose
- Date: 2026-11-30
- Notes: PHP 8.0.30 was used; the project requires PHP 8.2+. The MySQL connection test passed all 11 checks. The protected dashboard returned 302 to the working login page for guests and HTTP 200 for active staff/admin sessions. Both admin endpoint stubs returned 401 to guests, 403 plus the agreed denial message to staff, and 501 to admins. Forged session-role checks confirmed authorization follows the database role. The endpoint operations are deferred to the next ticket; PHP 8.2+ validation remains outstanding.

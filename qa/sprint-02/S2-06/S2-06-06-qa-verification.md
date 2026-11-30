# S2-06-06 - QA Test Protected Pages by Role and Record Sign-Off

## Information
- Parent ticket: S2-06 - Staff and Admin Role Permissions
- Assigned developer: Team 1 QA (Ahlumile Totose)
- QA status: Partial - guest HTTP and direct CLI dashboard/guard checks passed; authenticated HTTP matrix and PHP 8.2+ validation remain outstanding. No admin-protected route exists for end-to-end sign-off.
- Build / commit SHA: `9e16dd8` (`origin/team1`)
- Figma design / version tested: Not Applicable
- Test environment: Windows/XAMPP; PHP 8.0.30; local PHP development server and CLI guard checks. Database-backed login was not required for these retests.

## Objective
- Test every protected page and endpoint as an admin, a staff user, and a logged-out visitor, record results, and provide QA sign-off when acceptance criteria pass.

## Acceptance Criteria
- [ ] Protected route inventory is complete and used as the test scope.
- [ ] Every route is tested with admin, staff, and logged-out states as applicable.
- [ ] Direct URL/request access and browser-supplied role tampering are included.
- [ ] Results, evidence, and defects are recorded; sign-off is withheld until failures are resolved.

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Execute the role/access matrix for every route in the protected-route inventory | Admin, staff, and logged-out outcomes match the route's required access; results and evidence are recorded | Retested `9e16dd8`. The only existing protected page found is `frontend/index.php`, guarded by `requireLogin()`. With `frontend/` as web root, a guest HTTP request returned 302 to `/login.php`, which returned 200. Direct CLI route includes rendered the dashboard for staff and admin using session roles despite a forged `?role=admin`; direct `requireAdmin()` checks allowed admin and returned 403 with the expected denial message for staff. All PHP files passed `php -l` under PHP 8.0.30. No admin-protected route exists. | Partial | Guest and CLI route/guard checks pass. Admin-route end-to-end coverage and PHP 8.2+ validation remain outstanding. BUG-011 is resolved for the documented `frontend/` web-root setup. |

## Test History

| Date | Tester | Test / retest / regression | Version tested | Result | Notes |
|---|---|---|---|---|---|
| 2026-11-26 | QA | backend test | `f16502f` | Blocked | Authorization acceptance criteria remain unverified. |
| 2026-11-27 | QA | backend retest | `2b44dcb` | Blocked | Login guard and admin guard behavior passed isolated tests; no admin-protected endpoint exists and runtime was PHP 8.0.30. |
| 2026-11-27 | QA | merged frontend/backend retest | `2ae8032` (`origin/team1`) | Blocked | Login form, visitor redirect, staff/admin dashboard access, and direct guard matrix tested. No admin route exists; PHP 8.2+ validation remains pending. |
| 2026-11-27 | QA | latest team1 sign-in/guard retest | `cbcf8ae` (`origin/team1`) | Blocked | Valid QA session passed the protected page; anonymous redirect target returned 404; no admin route exists. |
| 2026-11-30 | QA | team1 retest | `94f868d` (`origin/team1`) | Partial | Guest redirect now reaches the login page under the documented web-root setup; guard-level admin/staff and forged-role checks passed. Authenticated dashboard matrix and PHP 8.2+ validation remain outstanding; no admin route exists. |
| 2026-11-30 | QA | Caleb team1 retest | `9e16dd8` (`origin/team1`) | Partial | Guest HTTP redirect passed; direct CLI dashboard and guard checks passed for staff/admin and forged-role cases. No admin endpoint exists; PHP 8.2+ validation remains outstanding. |

## Linked Bugs
BUG-011 - Resolved for the documented setup where `frontend/` is the web root: the redirected `/login.php` returned HTTP 200. Recheck if deployment uses a different web-root mapping.

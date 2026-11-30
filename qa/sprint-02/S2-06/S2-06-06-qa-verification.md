# S2-06-06 - QA Test Protected Pages by Role and Record Sign-Off

## Information
- Parent ticket: S2-06 - Staff and Admin Role Permissions
- Assigned developer: Team 1 QA (Ahlumile Totose)
- QA status: Partial - authorization matrix passes for existing protected routes; endpoint operations are deferred and PHP 8.2+ remains unverified.
- Build / commit SHA: `7f468e7` (`origin/team1`)
- Figma design / version tested: Not Applicable
- Test environment: Windows/XAMPP; PHP 8.0.30; MySQL 8.0; temporary PHP development servers, browser, and DB-backed role sessions.

## Objective
- Test every protected page and endpoint as an admin, a staff user, and a logged-out visitor, record results, and provide QA sign-off when acceptance criteria pass.

## Acceptance Criteria
- [x] Protected route inventory is complete and used as the test scope.
- [x] Every route is tested with admin, staff, and logged-out states as applicable.
- [x] Direct URL/request access and browser-supplied role tampering are included.
- [x] Results and limitations are recorded; QA status remains partial until the deferred endpoint work and PHP 8.2+ validation are addressed.

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Execute the role/access matrix for every route in the protected-route inventory | Admin, staff, and logged-out outcomes match the route's required access; results and evidence are recorded | Retested `7f468e7`. Guest dashboard access returned 302 to `/login.php` (200). Active staff/admin DB-backed sessions each received HTTP 200 on the dashboard. Both guarded admin endpoint stubs returned 401 to guests, 403 with the exact agreed message to staff, and 501 to admins after authorization. Forged session-role checks followed the current database role. The MySQL connection suite passed all 11 checks; modified PHP files passed `php -l`. Login-to-forgot and back-to-login browser navigation both returned HTTP 200. | Partial | Authorization coverage passes. Admin operations remain intentionally unimplemented until the next ticket; the account seeder was not run because credentials lack the required local/qa environment marker. PHP 8.2+ validation remains outstanding. |

## Test History

| Date | Tester | Test / retest / regression | Version tested | Result | Notes |
|---|---|---|---|---|---|
| 2026-11-26 | QA | backend test | `f16502f` | Blocked | Authorization acceptance criteria remain unverified. |
| 2026-11-27 | QA | backend retest | `2b44dcb` | Blocked | Login guard and admin guard behavior passed isolated tests; no admin-protected endpoint exists and runtime was PHP 8.0.30. |
| 2026-11-27 | QA | merged frontend/backend retest | `2ae8032` (`origin/team1`) | Blocked | Login form, visitor redirect, staff/admin dashboard access, and direct guard matrix tested. No admin route exists; PHP 8.2+ validation remains pending. |
| 2026-11-27 | QA | latest team1 sign-in/guard retest | `cbcf8ae` (`origin/team1`) | Blocked | Valid QA session passed the protected page; anonymous redirect target returned 404; no admin route exists. |
| 2026-11-30 | QA | team1 retest | `94f868d` (`origin/team1`) | Partial | Guest redirect now reaches the login page under the documented web-root setup; guard-level admin/staff and forged-role checks passed. Authenticated dashboard matrix and PHP 8.2+ validation remain outstanding; no admin route exists. |
| 2026-11-30 | QA | Caleb team1 retest | `9e16dd8` (`origin/team1`) | Partial | Guest HTTP redirect passed; direct CLI dashboard and guard checks passed for staff/admin and forged-role cases. No admin endpoint exists; PHP 8.2+ validation remains outstanding. |
| 2026-11-30 | QA | latest team1 retest | `24783e5` (`origin/team1`) | Partial | PHP syntax checks passed; guest browser redirect and anonymous API 401 JSON passed. Authenticated DB-backed role cases were blocked by unavailable MySQL. New admin endpoint files are empty; no admin route exists. |
| 2026-11-30 | QA | final S2-06 role matrix | `7f468e7` (`origin/team1`) | Partial | Dashboard and both admin endpoint role checks passed as recorded in TC-01. Endpoint actions return 501 by design and are deferred to the next ticket. PHP 8.2+ validation remains pending. |

## Linked Bugs
BUG-011 - Resolved for the documented setup where `frontend/` is the web root: the redirected `/login.php` returned HTTP 200. Recheck if deployment uses a different web-root mapping.

# S2-06-05 - Apply Checks to Protected Pages and Endpoints

## Information
- Parent ticket: S2-06 - Staff and Admin Role Permissions
- Assigned developer: Avela Gxotiwe
- QA status: Pass for existing route guards - dashboard and both admin endpoint stubs use the appropriate reusable check
- Build / commit SHA: `7f468e7` (`origin/team1`)
- Figma design / version tested: Not Applicable
- Test environment: Windows/XAMPP; PHP 8.0.30; `origin/team1` route inventory and HTTP/browser tests.

## Objective
- Apply the reusable logged-in and admin-only checks to every protected page and endpoint that exists.

## Acceptance Criteria
- [x] Inventory of existing protected pages and endpoints is recorded.
- [x] Every protected route applies the appropriate reusable check server-side.
- [x] Staff cannot invoke admin endpoints through direct requests. No admin HTML page exists in scope.
- [x] Role is never accepted from URL parameters, form fields, or editable browser state.

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Review every route in the protected-page/endpoint inventory | Each route applies the correct login-only or admin-only check before returning protected data or performing actions | On `7f468e7`, `frontend/index.php` calls `requireLogin()` before output. `create-staff.php` and `deactivate-staff.php` call `requireAdmin()` before returning an explicit 501 placeholder response. Login, forgot-password, and reset-password pages are public/recovery routes, not login-protected pages. | Passed | Route inventory was tested with the project root as the temporary PHP server document root for API requests. |
| TC-02 | Request admin endpoints directly as guest, staff, and admin | Guests receive 401, staff receive 403, and only admins pass the authorization gate | Both admin endpoint stubs returned 401 JSON to guests, 403 JSON with the agreed message to staff, and 501 JSON to admins after passing the guard. The protected dashboard redirected guests to login and returned 200 to active staff/admin sessions. | Passed for authorization | Endpoint functionality remains deferred; PHP 8.2+ validation remains outstanding. |

## Test History

| Date | Tester | Test / retest / regression | Version tested | Result | Notes |
|---|---|---|---|---|---|
| 2026-11-27 | QA | backend retest | `2b44dcb` | Partial | Dashboard login guard verified; admin route coverage remains blocked because no admin endpoint exists. |
| 2026-11-27 | QA | merged branch route retest | `2ae8032` (`origin/team1`) | Partial | Visitor redirect and authenticated staff/admin dashboard access verified; no admin-protected route exists. |
| 2026-11-27 | QA | latest team1 route regression retest | `cbcf8ae` (`origin/team1`) | Partial | Protected dashboard still denies guests, but redirects them to `/login.php` (404); no admin-protected route exists. |
| 2026-11-30 | QA | latest team1 route retest | `24783e5` (`origin/team1`) | Partial | Guest redirect passes. Admin endpoints remain empty; authenticated role checks need a running MySQL test database. |
| 2026-11-30 | QA | protected route inventory and role matrix | `7f468e7` (`origin/team1`) | Passed for authorization | Dashboard login guard and both admin endpoint guards were exercised by guest, staff, and admin requests. |

## Linked Bugs
BUG-011 - Resolved for the documented `frontend/` web root; `/login.php` returns HTTP 200 after the guest redirect.

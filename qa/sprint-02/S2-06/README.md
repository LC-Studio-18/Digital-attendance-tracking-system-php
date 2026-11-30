# S2-06 - Staff and Admin Role Permissions

## Ticket Information
- Team: 1
- Sprint: 2
- QA tester: Ahlumile Totose
- Ticket link:
- Assigned developer(s): Rushin Presence; frontend coordination for access-denied wording
- Feature branch(es): `team1-role-checks` (PR #2, merged)
- Build / commit SHA: `9e16dd8` (`origin/team1`; retested 2026-11-30)
- Figma design / version tested: Not Applicable
- QA status: Partial - guest HTTP redirect and direct CLI dashboard role/guard checks pass; authenticated HTTP matrix, PHP 8.2+ validation and admin-protected route coverage remain outstanding. No admin-protected route exists.

## Requirements
- User story and context: As an admin, I want admin pages and actions to be blocked for staff, so they cannot view or modify other staff's attendance data. Visitors must be redirected to login, and staff must be denied access to admin pages and endpoints by server-side checks.

## Acceptance Criteria
- [ ] Visitors who are not logged in are redirected to the login page for every protected page and endpoint.
- [ ] Admin pages and endpoints reject staff users on the server, including direct URL or request access.
- [ ] Staff receive a clear access-denied message on admin pages, with wording agreed with Frontend.
- [ ] Role authorization uses session/database data and never trusts browser-supplied role values.
- [ ] Reusable logged-in and admin-only checks are applied to every existing protected page and endpoint.
- [ ] Every protected page is tested as an admin, staff user, and logged-out visitor, with results recorded and QA sign-off.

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
| S2-06-02 | Build the reusable logged-in check | Passed on retest with the documented `frontend` web root | [Report](S2-06-02-logged-in-check.md) |
| S2-06-03 | Build the reusable admin-only check | Passed at guard level | [Report](S2-06-03-admin-only-check.md) |
| S2-06-04 | Add access-denied message and agree wording with Frontend | Guard-level denial message checked; page display cannot be verified because no admin UI is in this team's scope | [Report](S2-06-04-access-denied-message.md) |
| S2-06-05 | Apply checks to every existing protected page and endpoint | Partial - dashboard protected; no admin routes exist | [Report](S2-06-05-apply-protection.md) |
| S2-06-06 | QA test protected pages by role and record sign-off | Partial - guest redirect and guard checks pass; authenticated dashboard matrix, PHP 8.2+ validation, and admin-route coverage remain outstanding | [Report](S2-06-06-qa-verification.md) |

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | As a logged-out visitor, request each protected page and endpoint | Each request is denied and redirects to the working login page | Retested `frontend/index.php` on `9e16dd8` with `frontend` as the web root: HTTP 302 to `/login.php`; `/login.php` returned HTTP 200. This is the only protected page found. PHP 8.2+ validation remains outstanding. | Passed for guest access | BUG-011 is resolved for the documented web-root configuration. |
| TC-02 | As a staff user, request each admin page and endpoint directly | Server denies access; admin data/actions are unavailable and pages show the agreed access-denied message | No admin page or endpoint exists in this team's scope. On `9e16dd8`, direct CLI invocation of `requireAdmin()` returned 403 and emitted the expected message for staff with the browser role query set to `admin`. | Blocked for route-level coverage | Guard behavior passed. Route-level denial and data exposure depend on an admin endpoint being supplied by its owning team. |
| TC-03 | As an admin, request each admin page and endpoint | Access is allowed only where the admin role is required | No admin page or endpoint exists in this team's scope. On `9e16dd8`, direct CLI invocation of `requireAdmin()` allowed an admin session. | Blocked for route-level coverage | Guard behavior passed. End-to-end verification depends on an admin endpoint from its owning team. |
| TC-04 | Submit forged role values through URL, form data, or editable client-side state | Authorization remains based on trusted session/database role; forged values do not grant access | On `9e16dd8`, logged-out `?role=admin` still redirected to login. Direct CLI dashboard includes for staff/admin rendered the role from session despite the forged query value. `requireAdmin()` allowed admin and returned 403 with the expected message for staff. | Passed at route/guard level | No admin-protected endpoint exists for an HTTP request-level test. |

## Linked Bugs
BUG-010: Current seeder/schema columns match by source inspection; database insertion verification remains pending because MySQL was unavailable.
BUG-011 - Resolved for the documented setup where `frontend/` is the web root: `/login.php` returns HTTP 200 after the guest redirect. Recheck if deployment uses a different web-root mapping.

## Testing Summary
- Total: 4
- Passed: 2
- Failed: 0
- Blocked: 2
- Not Run: 0

## QA Sign-off
- Status: Pending - guest redirect and direct CLI dashboard role checks pass; PHP 8.2+ validation, authenticated HTTP role checks, and admin-route coverage remain outstanding.
- Tested version: `9e16dd8` (`origin/team1`)
- QA tester: Ahlumile Totose
- Date: 2026-11-30
- Notes: PHP 8.0.30 was used; the project requires PHP 8.2+. All PHP files passed `php -l`. On `9e16dd8`, a logged-out HTTP request to `/index.php` returned 302 to `/login.php`, which returned 200 with `frontend/` as the web root. Direct CLI route includes rendered the dashboard for staff and admin using the session role despite `?role=admin`; `requireAdmin()` allowed admin and returned 403 with the expected message for staff. Authenticated HTTP role checks were not completed. No admin-protected route exists for end-to-end checks. QA sign-off remains pending PHP 8.2+ validation and an admin endpoint from its owning team.

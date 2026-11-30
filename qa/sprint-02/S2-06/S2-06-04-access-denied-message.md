# S2-06-04 - Add Access-Denied Message and Agree Wording

## Information
- Parent ticket: S2-06 - Staff and Admin Role Permissions
- Assigned developer: Avela Gxotiwe (coordinate wording with Frontend)
- QA status: Pass for admin API requests - staff receives the agreed 403 JSON message from both guarded endpoint stubs
- Build / commit SHA: `7f468e7` (`origin/team1`)
- Figma design / version tested: Not Applicable
- Test environment: Windows/XAMPP; PHP 8.0.30; MySQL 8.0; direct HTTP requests to guarded endpoint stubs.

## Objective
- Provide a clear access-denied message to staff who try to open an admin page and agree on its wording with Frontend.

## Acceptance Criteria
- [x] Access-denied wording is agreed with Frontend.
- [x] Staff receive the agreed message when denied access to an admin endpoint. No admin HTML page exists in scope.
- [x] Denied requests do not reveal protected information or perform the requested action.

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Request an admin-only endpoint as a staff user | Agreed access-denied message is returned and no protected data or action is exposed | On `7f468e7`, direct requests to both admin endpoint stubs returned HTTP 403 JSON containing `Access denied. You do not have permission to access this page.` No action or protected data is exposed. There are no admin HTML pages in this scope. | Passed for existing endpoints | Admin operations remain deferred to the next ticket; PHP 8.2+ validation remains outstanding. |

## Test History

| Date | Tester | Test / retest / regression | Version tested | Result | Notes |
|---|---|---|---|---|---|
| 2026-11-27 | QA | backend retest | `2b44dcb` | Blocked | Guard sets response code 403 and emits the agreed text; no admin page is available for end-to-end verification. |
| 2026-11-30 | QA | latest team1 retest | `24783e5` (`origin/team1`) | Partial | Guard source still contains the agreed denial wording and API JSON message. Staff denial could not be dynamically exercised because MySQL is unavailable; no admin-protected route exists. |
| 2026-11-30 | QA | admin endpoint denial-message retest | `7f468e7` (`origin/team1`) | Passed | Staff requests to both guarded admin endpoint stubs returned HTTP 403 and the exact agreed JSON message. |

## Linked Bugs
None recorded.

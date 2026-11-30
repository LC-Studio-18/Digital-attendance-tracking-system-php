# S2-06-03 - Build the Reusable Admin-Only Check

## Information
- Parent ticket: S2-06 - Staff and Admin Role Permissions
- Assigned developer: Avela Gxotiwe
- QA status: Pass for authorization - staff is denied and admin passes the guard; endpoint actions are deferred to the next ticket
- Build / commit SHA: `7f468e7` (`origin/team1`)
- Figma design / version tested: Not Applicable
- Test environment: Windows/XAMPP; PHP 8.0.30; MySQL 8.0; direct guard checks and local HTTP requests to guarded endpoint stubs.

## Objective
- Build a reusable server-side authorization check that permits admins and rejects staff users.

## Acceptance Criteria
- [x] Check can be reused by admin-only pages and endpoints.
- [x] Admin access is determined from trusted session/database role data.
- [x] Staff and unauthenticated requests are denied; browser-supplied role values cannot grant access.

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Call the check with admin, staff, and forged browser role values | Only a database-verified admin is authorized; staff and forged role attempts are denied | On `7f468e7`, direct requests to both admin endpoint stubs returned 401 to guests, 403 to staff with the agreed JSON denial message, and 501 to admins after passing authorization. Direct guard checks also denied a staff database ID whose session claimed `admin`, and allowed an admin database ID whose session claimed `staff`; the guard synchronized the role from MySQL. | Passed for authorization | The 501 responses are intentional placeholders; create/deactivate functionality is deferred. PHP 8.2+ validation remains outstanding. |

## Test History

| Date | Tester | Test / retest / regression | Version tested | Result | Notes |
|---|---|---|---|---|---|
| 2026-11-27 | QA | backend retest | `2b44dcb` | Passed | Admin allowed; staff/manager denied; forged browser role ignored by guard. |
| 2026-11-27 | QA | merged branch guard retest | `2ae8032` (`origin/team1`) | Passed | Admin allowed; staff/manager denied with 403; forged query role ignored. |
| 2026-11-30 | QA | team1 guard retest | `94f868d` (`origin/team1`) | Passed | Admin allowed; staff denied with 403; forged `$_GET['role']='admin'` ignored. |
| 2026-11-30 | QA | Caleb team1 guard retest | `9e16dd8` (`origin/team1`) | Passed | Admin allowed; staff denied with 403; forged browser role ignored. |
| 2026-11-30 | QA | latest team1 guard retest | `24783e5` (`origin/team1`) | Partial | Database role lookup and API/browser denial behavior inspected; authenticated admin/staff cases could not run without MySQL, and no endpoint exists. |
| 2026-11-30 | QA | admin endpoint guard matrix | `7f468e7` (`origin/team1`) | Passed for authorization | Both endpoint stubs denied guests (401) and staff (403 with the agreed message); admin passed the guard and received 501 because the operations are deferred. Forged session-role checks followed the database role. |

## Linked Bugs
None recorded.

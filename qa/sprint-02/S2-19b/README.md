# S2-19b - Staff Management API

## Ticket Information
- Team: 1
- Sprint: 2
- QA tester: Ahlumile Totose
- Ticket link:
- Assigned developer(s): Lisekho (`api/create_staff.php` and forgot-password/login integration); Caleb (`api/deactivate_staff.php`); Avela (coordination and integration)
- Feature branch(es): backend feature branches off `backend1` (names to be recorded)
- Build / commit SHA: Not tested
- Figma design / version tested: Not Applicable
- QA status: Not Run - test plan prepared; endpoint implementation and Postman verification are not available for QA

## Requirements
- User story and context: As an admin, I want to create and deactivate staff accounts through protected API endpoints, so staff access can be managed safely and new accounts can use the existing authentication and recovery flows.
- Endpoints must live under the reachable `frontend/api/` path and call backend controllers as needed.
- Both endpoints accept POST only, use PDO prepared statements, call the reusable S2-06 admin-only check, and return JSON with appropriate HTTP status codes.
- New accounts use the `staff` table and role `staff`; generate a unique temporary password with PHP secure random functions, save only its `password_hash()`, and return the plaintext once in a no-cache response. Never log or persist the plaintext.
- Reuse one backend password-validation function for staff creation and the public forgot/reset-password flow.
- Deactivation sets `is_active = 0`; it does not delete the staff row. Deactivated users must not log in or reset their password.

## Acceptance Criteria
- [ ] `frontend/api/create_staff.php` and `frontend/api/deactivate_staff.php` are POST-only JSON endpoints.
- [ ] Both endpoints call the reusable S2-06 admin-only check; unauthenticated and non-admin behavior is consistent with the agreed API contract.
- [ ] Valid staff creation inserts a `staff` row with role `staff`, `is_active = 1`, required profile fields and a password hash that verifies against the one-time returned temporary password.
- [ ] Duplicate email returns HTTP 400 and does not create a second row. Malformed/missing required input returns HTTP 400.
- [ ] Temporary password is generated securely, returned only in the successful create response, excluded from storage/logs, and protected by no-cache headers.
- [ ] Valid deactivation returns JSON success and sets the existing row's `is_active` to `0`; unknown staff ID returns HTTP 404; no row is deleted.
- [ ] Both endpoints return valid JSON and the expected status codes for success, validation, authorization and not-found cases.
- [ ] A single shared password-validation function is used by both account creation and the forgot/reset-password handler.
- [ ] New active accounts can complete the agreed password reset flow; inactive accounts are rejected by login and reset flows.
- [ ] Endpoints are tested in Postman and QA evidence records request/response, database state and tested build.

## Definition of Done
- [ ] Endpoint, database, authorization, password handling and cross-flow acceptance criteria pass.
- [ ] Postman collection or equivalent reproducible requests and test evidence are recorded without real credentials or temporary passwords.
- [ ] API status semantics, including unauthenticated requests, are confirmed against S2-06 before final approval.

## Dependencies
- S2-03 `staff` table and its unique email, `role`, `password_hash` and `is_active` columns.
- The current S2-19d patch adds `department` to the schema and supplies `backend/database/migrations/001-add-staff-department.sql`; apply the migration in QA and coordinate its merge before integrated create/list testing. The schema also requires a unique `employee_number`; agree how it is obtained/generated before considering create-account acceptance complete.
- S2-05 login and forgot/reset-password flow; created accounts must use its schema and password rules.
- S2-06 reusable admin-only check from Rushine; S2-06 QA currently records guest endpoint responses as 401 and staff denials as 403, while this ticket's QA checklist asks for 403 when there is no admin session. **Resolve and record the intended anonymous-request status before sign-off.** Test staff/non-admin access as 403.
- S2-19a frontend request/response contract and temporary-password display.
- Product Owner decision on reset verification and whether first login must force a password change. Until confirmed, do not assume a `must_change_password` field or treat that behavior as an acceptance criterion.

## Subtasks

| ID | Description | Owner | QA status |
|---|---|---|---|
| S2-19b-01 | Create staff API; validate input, enforce admin access, insert hashed-password account and return one-time temporary password | Lisekho | Not Run |
| S2-19b-02 | Create deactivation API; enforce admin access and set `is_active = 0` without deleting | Caleb | Not Run |
| S2-19b-03 | Reuse a shared password validator in create and forgot/reset-password flows; verify inactive-account behavior | Lisekho | Not Run |
| S2-19b-04 | Verify endpoint methods, JSON/status codes, Postman requests and frontend integration | Lisekho, Caleb, Team 1 QA | Not Run |

## Test Cases

| Test ID | Scenario / steps | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | POST to each endpoint without an admin session | JSON access-denied response; expected status is 403 per the ticket QA checklist, pending resolution against S2-06's recorded guest status of 401 | Not run | Not Run | Contract discrepancy must be resolved; record exact response |
| TC-02 | POST to each endpoint as an authenticated staff/non-admin account | HTTP 403 JSON denial; no staff row or account state is changed | Not run | Not Run | |
| TC-03 | POST valid, unique staff details as an admin to create endpoint | HTTP 200 JSON success; exactly one active `staff` row is created with role `staff` and required profile details, using the agreed mapping for Department and required `employee_number` | Blocked - field mapping not agreed | Blocked | Use disposable test data |
| TC-04 | Inspect database and verify the create response password | Database contains a `password_hash()` value, not plaintext; `password_verify()` accepts the one-time returned temporary password; response includes no-cache headers | Not run | Not Run | Do not put the temporary password in saved evidence |
| TC-05 | Create two accounts and compare generated temporary passwords; inspect application logs and persistent storage | Passwords are independently generated using a secure random source; plaintext is not logged or stored, and the create response is not cacheable | Not run | Not Run | Use a controlled test fixture; do not infer cryptographic quality solely from two values |
| TC-06 | Create a staff member using an already registered email | HTTP 400 JSON error; existing row remains unchanged and no duplicate account is inserted | Not run | Not Run | |
| TC-07 | Omit required fields and submit malformed email or unsupported/missing input values | HTTP 400 JSON validation error; no row is inserted | Not run | Not Run | Confirm exact required fields and Department/`employee_number` mapping with frontend/backend contract |
| TC-08 | GET either endpoint, then POST valid data | GET is rejected with HTTP 405 and `Allow: POST`; valid POST is processed | Not run | Not Run | |
| TC-09 | POST a valid staff ID to deactivate as admin | JSON success; same database row remains and `is_active` becomes `0`; other staff fields are unchanged | Not run | Not Run | Compare row count and ID before/after |
| TC-10 | POST an unknown staff ID to deactivate | HTTP 404 JSON not-found response; database is unchanged | Not run | Not Run | |
| TC-11 | Use the new active account in the login flow, then complete password reset using the agreed verification flow | New credentials work with login; reset request and reset completion work with the same shared password rules | Blocked - reset-verification behavior and flow are not confirmed | Blocked | |
| TC-12 | Attempt login and password reset for a deactivated account | Login rejects the account; reset cannot change its password or issue an actionable reset; public response does not disclose account status | Not run | Not Run | Check token/database state as well as public response |
| TC-13 | Inspect create and reset handlers for password-rule reuse; submit boundary cases (minimum, maximum and invalid values) to both flows | Both paths invoke the same shared validator and accept/reject the same password inputs | Not run | Not Run | Confirm exact password rules with product/backend implementation |

## Linked Bugs
None recorded.

## Testing Summary
- Total: 13
- Passed: 0
- Failed: 0
- Blocked: 2
- Not Run: 11

## QA Sign-off
- Status: Pending - implementation and integration not tested
- Tested version: None
- QA tester: Ahlumile Totose
- Date: Pending
- Notes: Test plan is prepared from the S2-19b ticket brief. Confirm the anonymous API status contract and PO decision on reset verification/first-login password changes before final QA sign-off.

# S2-19b - Staff Management API

## Ticket Information
- Team: 1
- Sprint: 2
- QA tester: Ahlumile Totose
- Ticket link:
- Assigned developer(s): Lisekho (`api/create_staff.php` and forgot-password/login integration); Caleb (`api/deactivate_staff.php`); Avela (coordination and integration)
- Feature branch(es): `team1`
- Build / commit SHA: Team 1 `49fa490` plus an uncommitted local working-tree patch (not pushed)
- Figma design / version tested: Not Applicable
- QA status: Not approved - frontend aliases, role/Department handling and shared validation now pass targeted local checks; guest-status agreement, password audits and end-to-end reset remain open.

## Requirements
- User story and context: As an admin, I want to create and deactivate staff accounts through protected API endpoints, so staff access can be managed safely and new accounts can use the existing authentication and recovery flows.
- Endpoints must live under the reachable `frontend/api/` path and call backend controllers as needed.
- Both endpoints accept POST only, use PDO prepared statements, call the reusable S2-06 admin-only check, and return JSON with appropriate HTTP status codes.
- New accounts use the `staff` table and role `staff`; generate a 16-character temporary password using PHP cryptographically secure randomness, including uppercase, lowercase, digits and symbols; save only its `password_hash()`, and return the plaintext once in a no-cache response. Never log or persist the plaintext.
- Reuse one backend password-validation function for staff creation and the public forgot/reset-password flow.
- Deactivation sets `is_active = 0`; it does not delete the staff row. Deactivated users must not log in or reset their password.

## Acceptance Criteria
- [x] `frontend/api/create_staff.php` and `frontend/api/deactivate_staff.php` are POST-only JSON endpoints.
- [ ] Both endpoints call the reusable S2-06 admin-only check; unauthenticated and non-admin behavior is consistent with the agreed API contract.
- [x] Valid staff creation inserts a `staff` row with role `staff`, `is_active = 1`, required profile fields and a hashed password; prior direct-route QA verified the returned password against the hash.
- [x] Duplicate email returns HTTP 400 and malformed email/unsupported role return HTTP 400 in the tested cases.
- [x] Source generates a 16-character password with secure randomness and required character classes, then stores only `password_hash()`; prior QA verified the no-cache response. This pass did not repeat password/log-storage audits.
- [x] Valid deactivation returns JSON success and sets the existing row inactive; unknown staff ID returns HTTP 404; no row is deleted.
- [x] Both frontend aliases returned valid JSON and expected method, CSRF, validation and not-found statuses in the exercised cases.
- [x] A shared password-validation function is used by both account creation and reset completion.
- [ ] New active accounts can complete the agreed password reset flow; inactive accounts are rejected by login and reset flows.
- [ ] Endpoints are tested in Postman or an equivalent saved reproducible collection; local browser/HTTP requests were exercised, but no collection was saved.

## Definition of Done
- [ ] Endpoint, database, authorization, password handling and cross-flow acceptance criteria pass.
- [ ] Postman collection or equivalent reproducible requests and test evidence are recorded without real credentials or temporary passwords.
- [ ] API status semantics, including unauthenticated requests, are confirmed against S2-06 before final approval.

## Dependencies
- S2-03 `staff` table and its unique email, `role`, `password_hash` and `is_active` columns.
- The current S2-19d patch adds `department` to the schema and supplies `backend/database/migrations/001-add-staff-department.sql`; apply the migration in QA and coordinate its merge before integrated create/list testing. The schema also requires a unique `employee_number`; agree how it is obtained/generated before considering create-account acceptance complete.
- S2-05 login and forgot/reset-password flow; created accounts must use its schema and password rules.
- The project README requires PHP 8.2 or later. The previous QA baseline used PHP 8.0.30, where authenticated requests using `array_is_list()` failed. Authenticated API cases were retested through local Apache on PHP 8.6.0 on 2026-12-04. The local CLI remains PHP 8.0.30; all HTTP endpoint results below came from Apache/PHP 8.6.0.
- S2-06 reusable admin-only check from Rushine; S2-06 QA currently records guest endpoint responses as 401 and staff denials as 403, while this ticket's QA checklist asks for 403 when there is no admin session. **Resolve and record the intended anonymous-request status before sign-off.** Test staff/non-admin access as 403.
- S2-19a frontend request/response contract and temporary-password display.
- Product Owner decision on reset verification and whether first login must force a password change. Until confirmed, do not assume a `must_change_password` field or treat that behavior as an acceptance criterion.

## Subtasks

| ID | Description | Owner | QA status |
|---|---|---|---|
| [S2-19b-01](S2-19b-01-create-staff-api.md) | Create staff API; validate input, enforce admin access, insert hashed-password account and return one-time temporary password | Lisekho | Partial - live alias/create and profile fields pass; password/log-storage audit not repeated |
| [S2-19b-02](S2-19b-02-deactivate-staff-api.md) | Create deactivation API; enforce admin access and set `is_active = 0` without deleting | Caleb | Passed for exercised frontend alias/API cases; live UI confirmation remains unverified |
| [S2-19b-03](S2-19b-03-password-and-inactive-account-rules.md) | Reuse a shared password validator in create and forgot/reset-password flows; verify inactive-account behavior | Lisekho | Partial - shared validator is used; end-to-end reset remains unverified |
| [S2-19b-04](S2-19b-04-endpoint-tests-and-integration.md) | Verify endpoint methods, JSON/status codes, Postman requests and frontend integration | Lisekho, Caleb, Team 1 QA | Partial - frontend aliases and live create integration pass; live UI deactivation/reset remain open |

## Test Cases

| Test ID | Scenario / steps | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | POST to each endpoint without an admin session | JSON access-denied response; expected status is 403 per the ticket QA checklist, pending resolution against S2-06's recorded guest status of 401 | Both direct backend endpoints returned HTTP 403 JSON `{"success":false,"message":"Admin access required."}`. | Passed | Local Apache/PHP 8.6.0, build `4d799f2`; S2-06 guest 401 vs this ticket's 403 expectation still needs reconciliation |
| TC-02 | POST to each endpoint as an authenticated staff/non-admin account | HTTP 403 JSON denial; no staff row or account state is changed | Staff POSTs to both create and deactivate returned HTTP 403 JSON `{"success":false,"message":"Admin access required."}`. | Passed | The admin guard runs before the request body is processed |
| TC-03 | POST valid, unique staff details as an admin to create endpoint | HTTP 200 JSON success; exactly one active `staff` row is created with role `staff` and required profile details, using the agreed mapping for Department and required `employee_number` | Latest live UI request to `frontend/api/create_staff.php` returned HTTP 200. The refreshed row showed role `staff`, generated employee number, active status and the submitted Department. Prior direct-route QA verified password hashing. | Passed | Synthetic test record was deactivated and retained; no password is recorded |
| TC-04 | Inspect database and verify the create response password | Database contains a `password_hash()` value, not plaintext; `password_verify()` accepts the one-time returned temporary password; response includes no-cache headers | Direct backend create returned the temporary password once; a database read verified `password_verify()` against the stored hash. The success response included a no-cache header. Plaintext was not saved in this report. | Passed | |
| TC-05 | Create two accounts and compare generated temporary passwords; inspect application logs and persistent storage | Each password is 16 characters with uppercase, lowercase, digits and symbols; passwords are independently generated securely; plaintext is not logged or stored, and the response is not cacheable | The generator now uses `random_int()` to create and shuffle 16-character passwords with all four character classes. An isolated 1,000-output check passed length, shared-validator and symbol checks. Live account creation, independent response comparison, and log/storage inspection were not repeated. | Partial | Do not put temporary passwords in saved evidence |
| TC-06 | Create a staff member using an already registered email | HTTP 400 JSON error; existing row remains unchanged and no duplicate account is inserted | The live UI sent one POST to the create alias; it returned HTTP 400, displayed duplicate feedback and restored the submit control. | Passed | |
| TC-07 | Omit required fields and submit malformed email or unsupported/missing input values | HTTP 400 JSON validation error; no row is inserted | Malformed email and unsupported role returned HTTP 400; invalid email in the UI sent no request. Prior direct-route checks covered missing required fields and a JSON list body. | Passed | |
| TC-08 | GET either endpoint, then POST valid data | GET is rejected with HTTP 405 and `Allow: POST`; valid POST is processed | Both frontend aliases returned HTTP 405 with `Allow: POST`; live create through the alias returned HTTP 200. | Passed | |
| TC-09 | POST a valid staff ID to deactivate as admin | JSON success; same database row remains and `is_active` becomes `0`; other staff fields are unchanged | The live deactivation alias returned HTTP 200 during safety cleanup; after reload the same synthetic record remained Inactive. Prior direct-route QA verified repeat deactivation returns 409. | Passed | Synthetic QA record remains inactive; no row was deleted |
| TC-10 | POST an unknown staff ID to deactivate | HTTP 404 JSON not-found response; database is unchanged | The frontend alias returned HTTP 404 for an unknown staff ID. | Passed | |
| TC-11 | Use the new active account in the login flow, then complete password reset using the agreed verification flow | New credentials work with login; reset request and reset completion work with the same shared password rules | The created account was deactivated after creation checks, so new-active-account login/reset was not exercised. Reset completion remains blocked by missing `vendor/autoload.php`. | Blocked | |
| TC-12 | Attempt login and password reset for a deactivated account | Login rejects the account; reset cannot change its password or issue an actionable reset; public response does not disclose account status | Inactive login and unknown-account login both redirected to the same generic failure. Inactive and unknown reset requests also returned the same redirect, but reset stopped before account lookup because `vendor/autoload.php` is missing. | Partial | Matching redirects are not proof that reset-token issuance/completion works |
| TC-13 | Inspect create and reset handlers for password-rule reuse; submit boundary cases (minimum, maximum and invalid values) to both flows | Both paths invoke the same shared validator and accept/reject the same password inputs | Source inspection confirms both call `validatePassword()` in `backend/includes/functions.php`; boundary equivalence was not dynamically tested. | Partial | Reset boundary and end-to-end cases remain outstanding |

## Linked Bugs
- No bug IDs assigned. Locally resolved: frontend route aliases, live-mode create/deactivate wiring, CSRF header submission, role restriction and Department persistence. Remaining items: reconcile guest 401 versus the ticket's 403 expectation; complete reset-flow and password-storage/log audits; verify live UI deactivation end to end.

## Test History

| Date | Build / runtime | Test activity | Outcome |
|---|---|---|---|
| Previous QA baseline (exact date not recorded) | Team 1 `4d799f2`; PHP 8.0.30 | Authorization, method, CSRF, syntax and static checks; authenticated create/deactivate requests reached `array_is_list()` and returned HTML fatal errors. | Baseline: 1 passed, 2 failed, 7 blocked, 3 partial; functional API cases not approved. |
| 2026-12-03 | Local Apache PHP 8.6.0 / MySQL | Environment checks passed; reran S2-19b-03 inactive-login behavior and password/reset source checks. | Inactive login rejection passed with the same generic response as an unknown account. Shared validator is still missing. Reset flow remains blocked by missing Composer autoload and the absent QA `password_reset_tokens` table. Other create/deactivate endpoint cases remain on the PHP 8.0.30 baseline. |
| 2026-12-04 | Build `4d799f2`; local Apache PHP 8.6.0 / MySQL | Retested direct backend routes using local `curl.exe` requests with guest, staff and admin sessions; used a read-only DB query to verify create hash and deactivation state. Checked inactive login/reset disclosure behavior and frontend route availability. | 7 passed, 4 partial, 1 failed, 1 blocked. Direct create/deactivate behavior works for tested cases. Remaining gaps: frontend aliases 404 and JS stays in mock mode; role is not restricted to staff; Department is ignored; shared validator is absent; reset completion blocked by missing Composer autoload. A synthetic QA row was created, verified, then deactivated and retained. |
| 2026-12-04 | Team 1 `49fa490` plus uncommitted local fixes; XAMPP Apache/PHP 8.6.0; browser/API | Exercised both new frontend aliases, method/CSRF/validation behavior, live UI create and refresh, duplicate handling, UI cancellation, and live API cleanup. Reviewed password-validator call sites. | Alias methods and exercised API statuses passed. Live create returned HTTP 200 with CSRF and refreshed Department; duplicate returned HTTP 400; unknown deactivation returned HTTP 404; live cleanup left the row inactive. UI success state was separately simulated; the real confirmation automation timed out. Reset-flow/password audit and guest-status agreement remain open. |
| 2026-12-07 | Team 1 `49fa490` plus uncommitted local fixes; XAMPP PHP 8.6.0 | Shortened temporary password generation and verified 1,000 generated values for 16-character length and required character classes. No account was created for this check. | All generated values passed the shared password validator and included a symbol. Live API create, password storage and log audits were not repeated. |

## Testing Summary
- Total: 13
- Passed: 7
- Failed: 1
- Blocked: 1
- Partial: 4
- Not Run: 0

## QA Sign-off
- Status: Not approved - local route/profile fixes pass; reset-flow verification, password audits, anonymous status agreement and live UI deactivation remain open
- Tested version: Team 1 `49fa490` plus uncommitted local patch; XAMPP Apache/PHP 8.6.0
- QA tester: Ahlumile Totose
- Date: 2026-12-04
- Notes: Local fixes are uncommitted and not pushed; CLI PHP is 8.0.30 while the XAMPP web app handled the browser/API checks. The synthetic account created in this pass remains Inactive and was not deleted; no password or credentials are recorded. Frontend routes, live create, Department and role behavior are fixed locally. Reset-flow completion and the S2-06 guest 401 versus this ticket's 403 expectation remain unresolved.

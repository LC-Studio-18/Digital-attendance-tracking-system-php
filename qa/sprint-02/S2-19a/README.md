# S2-19a - Staff Directory Frontend

## Ticket Information
- Team: 1
- Sprint: 2
- QA tester: Ahlumile Totose
- Ticket link:
- Assigned developer(s): Nithaam (Add Employee modal and Deactivate controls); Anela (interactions, validation and API requests); Rushin owns the Staff Directory page and Add Employee button under S2-19c; Avela (coordination and integration)
- Feature branch(es): `origin/team1-add-employee-modal` (`52cb0b2`); its partial markup/styles and `admin-staff.js` are now present on `team1`
- Build / commit SHA: Team 1 `49fa490` plus an uncommitted local working-tree patch (not pushed)
- Figma design / version tested: Approved S2-15 admin screen design; exact frame/version was not available for comparison
- QA status: Not approved - local fixes resolve the route, roster refresh, row-control and guest-redirect findings; live UI deactivation remains unverified end to end, and the exact design frame is unavailable.

## Requirements
- User story and context: As an admin, I want to add staff members and deactivate staff accounts from the Staff Directory, so I can manage staff access without deleting staff records.
- Build on the S2-15 admin design and reuse S2-04 shared layout and base styles.
- Frontend may use mocked API responses until S2-19b is integrated. Record whether each test used a mock or the live endpoint.

## Acceptance Criteria
- [ ] An admin-only Staff Directory page renders the shared header, navigation and approved staff list design. The subfolder-safe guest redirect now works; exact Figma comparison and a current non-admin page check remain open.
- [x] The S2-19c Add Employee button (`#add-employee-btn`) opens a modal containing First Name, Last Name, Email and Department fields.
- [x] The modal can be closed without submitting; empty or malformed email blocks submission and displays validation feedback.
- [x] Valid submission shows loading and succeeds against the live backend through `frontend/api/create_staff.php`.
- [x] HTTP 200 displays the returned `temporary_password` once; dismissal removes it and reload does not show it again.
- [x] Duplicate-email HTTP 400 and a simulated network failure display error feedback and restore the submit control.
- [x] Each rendered staff row has a Deactivate action; inactive rows are disabled, and Cancel sends no request.
- [ ] A live successful deactivation through the UI must leave the row visible as Inactive. The UI state update passed with a controlled response, while the live synthetic account was deactivated through the API for safety cleanup.
- [x] At 360px the modal fits the viewport, the page has no horizontal overflow, and the staff table uses its horizontal-scroll wrapper.

## Definition of Done
- [ ] Frontend requirements and all applicable test cases pass.
- [ ] Admin-only page protection, frontend/backend request contract, mock-to-live transition and responsive behavior are verified.
- [ ] Exact tested build/design and evidence are recorded; QA approval is documented after integration.

## Dependencies
- S2-04 shared layout and base CSS.
- S2-06 reusable admin-only authorization; the Staff Directory page must not be available to non-admins.
- S2-15 approved admin screen design.
- S2-19c Staff Directory page and `#add-employee-btn` hook are the eventual integration target; S2-19a component testing can use a mock host before S2-19c is merged. S2-19a connects the modal behavior to the existing button and does not recreate the page/button.
- S2-19b `/api/create_staff.php` and `/api/deactivate_staff.php`; mocked responses are acceptable before integration, but must match the agreed JSON contract.
- S2-03 `staff` table and active-account state; the S2-19d patch adds a Department column and migration which must be applied in the QA database before integrated create/list tests.

## Subtasks

| ID | Description | Owner | QA status |
|---|---|---|---|
| [S2-19a-01](S2-19a-01-modal-markup.md) | Build the Add Employee modal fields and per-row Deactivate control on the S2-19c page | Nithaam | Passed locally |
| [S2-19a-02](S2-19a-02-modal-interactions-validation.md) | Wire `#add-employee-btn`, implement modal open/close, email validation, loading state and create request | Anela | Passed |
| [S2-19a-03](S2-19a-03-create-submit-feedback.md) | Display success/error toasts and reveal the temporary password once | Anela | Passed locally |
| [S2-19a-04](S2-19a-04-deactivation-action.md) | Confirm deactivation and submit the deactivate request from the S2-19c actions cell | Anela | Partial - live UI confirmation not verified |
| [S2-19a-05](S2-19a-05-qa-approval.md) | Verify admin-only access, design, responsiveness and integrated behavior | Team 1 QA | Not approved |

## Test Cases

| Test ID | Scenario / steps | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Open the Staff Directory as an admin at desktop and mobile viewport sizes | Page uses the shared layout and matches the approved S2-15 design; directory and actions remain usable without overflow | The latest local page loads under the XAMPP project subfolder. At 360px the prior responsive check passed; the exact Figma frame remains unavailable. | Partial | [Directory screenshot](../evidence/TC-018-team1-19a-directory-no-modal-2026-12-02.png) is historical evidence; visual sign-off still needs the approved frame. |
| TC-02 | Open the Staff Directory as a logged-out user and as a non-admin staff user | Guests are redirected to login; staff are denied and no staff-management actions are exposed | Guest navigation now redirects to the project-local `frontend/login.php`, which returns HTTP 200; admin login returns to the project-local dashboard. Non-admin page access was not repeated in this pass. | Partial | Subfolder redirect fixed locally; repeat the non-admin page check. |
| TC-03 | Click the S2-19c `#add-employee-btn`, inspect modal fields, close via the close control and reopen; also test supported Escape dismissal | Modal presents the four required fields; it opens and closes without submitting or losing unrelated page state | On the integrated page the button opened the modal, all four fields were present, and First Name received focus. Close, Cancel and Escape each dismissed it without a request. | Passed | |
| TC-04 | Submit with empty email, then with an email lacking `@` | Submission is blocked; a clear validation message is shown and no fetch request is sent | Both empty and malformed email were blocked with field feedback; the request counter remained zero. | Passed | |
| TC-05 | Submit valid fields while observing the request | Submit control shows a spinner/loading state; one POST is sent to the agreed create endpoint with the expected fields | The live UI sent one POST to `frontend/api/create_staff.php` with a CSRF header and received HTTP 200. The created row appeared in the refreshed roster with its Department. | Passed | The frontend alias delegates to the protected backend handler. |
| TC-06 | Return HTTP 200 with a `temporary_password` in the create response | Success toast appears; temporary password is displayed once for handoff and is not persisted | The live one-time notice appeared, the new row was refreshed into the table, and after reload the notice was absent. The synthetic account was left Inactive after cleanup. No plaintext password was recorded. | Passed | |
| TC-07 | Return HTTP 400 (including duplicate email) and a server/network failure | Error toast appears, loading state ends, and no success/password message is displayed | Duplicate email returned HTTP 400 and displayed an error; an aborted request displayed network-error feedback. In both cases the submit control was restored and no password notice appeared. | Passed | |
| TC-08 | Click Deactivate in the S2-19c row actions cell, then choose Cancel | Confirmation is shown; no deactivate request is sent and the row remains active | Each rendered row had one ID-matched action; inactive rows were disabled. Cancel left the row active and the request counter remained zero. | Passed | |
| TC-09 | Click Deactivate, confirm, and return a successful response | One deactivation request is sent for the selected staff member; the same row remains visible with Inactive status | A controlled browser response produced one POST and the row remained visible as Inactive with a disabled action. The live UI automation timed out during confirmation; the live synthetic account was instead deactivated through the API alias, returned HTTP 200 and remained Inactive after reload. | Partial | Complete a live UI-confirmation-to-database retest. |
| TC-10 | Return 400/403/404 or a network failure for deactivation | Error feedback is shown; the UI does not claim success or incorrectly mark the row inactive | Not run through the UI in this pass. API alias checks returned the expected missing-CSRF and unknown-ID statuses. | Not Run | |

## Linked Bugs
- No bug IDs assigned. Resolved in the local, uncommitted Team 1 patch: subfolder guest redirects, create route alias, post-create roster refresh, and row-action insertion/inactive-state detection. Remaining QA gaps: live UI deactivation confirmation/error handling, a current non-admin page check, and exact S2-15 Figma comparison.

## Test History

| Date | Build / runtime | Test activity | Outcome |
|---|---|---|---|
| 2026-12-02 (evidence date; exact QA sign-off date remains pending) | Team 1 `4d799f2`; PHP 8.0.30 | Admin/staff/guest browser checks, directory rendering, static integration inspection and isolated modal mock check. | Baseline: 5 failed, 4 blocked, 1 partial; not approved. See test cases and dated evidence above. |
| 2026-12-03 | Team 1 `4d799f2`; PHP 8.6.0; browser harness | Retested the actual Add Employee partial/CSS together with `admin-staff.js`; checked fields, 360px layout, open/close, empty-email submission, spinner/fetch behavior, success handling, and rendered Deactivate action. Also ran a separate DOM fixture matching the JS selectors with mock responses only. | Confirmed all four fields and responsive single-column layout. Integrated open/close, validation, submit, and Deactivate wiring fail due absent includes and selector mismatches. The matching-selector fixture validates empty/malformed email and displays spinner/toasts only through hardcoded mock success; no real fetch/API response was tested. Confirmed no Deactivate button and no row update. |
| 2026-12-04 | Team 1 `8daf24a`; Apache PHP 8.6.0; local database; browser | Applied the new nullable Department migration to the configured local database. Retested the integrated page, modal open/close, email validation, valid/duplicate/network create requests, loading state, one-time password dismissal/reload, responsive width, and deactivation integration. Created a synthetic account and deactivated it through the API after UI testing. | Modal, validation, live create (HTTP 200), duplicate (HTTP 400), network-error feedback and 360px layout passed. Create refresh cleared the visible table; no initial Deactivate buttons rendered; guest redirect still targets a root-relative route that returns 404 at this mount. Direct API cleanup returned HTTP 200 and the synthetic record remained visible as Inactive. No application source was changed. |
| 2026-12-04 | Team 1 `49fa490` plus uncommitted local fixes; XAMPP Apache/PHP 8.6.0; local database; browser/API | Checked project-subfolder guest/admin redirects, live create through the frontend alias, duplicate and invalid email feedback, post-create roster refresh, action counts/statuses, cancellation, and a controlled UI deactivation response. Created one synthetic account and used the live alias for safety cleanup. | Guest redirect/login, live create (HTTP 200 + CSRF), row refresh, duplicate (HTTP 400), invalid-email no-request, action rendering and cancel (zero requests) passed. Controlled UI success kept the row Inactive; live API cleanup returned HTTP 200 and the row remained Inactive after reload. Real UI confirm automation timed out, so live UI deactivation/error handling remain partial/not run. Temporary credentials were not recorded. |

## Testing Summary
- Total: 10
- Passed: 6
- Failed: 0
- Blocked: 0
- Partial: 3
- Not Run: 1

## QA Sign-off
- Status: Not approved - local route/redirect/render fixes pass; one UI case is partial, one is not run, and design/non-admin checks remain open
- Tested version: Team 1 `49fa490` plus uncommitted local patch; XAMPP Apache/PHP 8.6.0
- QA tester: Ahlumile Totose
- Date: 2026-12-04
- Notes: Local changes are not committed or pushed. The synthetic account created in this pass remains Inactive and was not deleted; no temporary password or credentials are recorded. The current project mount is machine-specific. Exact S2-15 Figma comparison, current non-admin page check, and live UI deactivation/error-flow verification remain open.

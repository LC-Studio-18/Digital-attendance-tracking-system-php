# S2-19a - Staff Directory Frontend

## Ticket Information
- Team: 1
- Sprint: 2
- QA tester: Ahlumile Totose
- Ticket link:
- Assigned developer(s): Nithaam (Add Employee modal and Deactivate controls); Anela (interactions, validation and API requests); Rushin owns the Staff Directory page and Add Employee button under S2-19c; Avela (coordination and integration)
- Feature branch(es): frontend feature branches off `frontend1` (names to be recorded)
- Build / commit SHA: Not tested
- Figma design / version tested: Approved S2-15 admin screen design; exact frame/version to be recorded before visual QA
- QA status: Not Run - test plan prepared; frontend build and integrated endpoint are not available for verification

## Requirements
- User story and context: As an admin, I want to add staff members and deactivate staff accounts from the Staff Directory, so I can manage staff access without deleting staff records.
- Build on the S2-15 admin design and reuse S2-04 shared layout and base styles.
- Frontend may use mocked API responses until S2-19b is integrated. Record whether each test used a mock or the live endpoint.

## Acceptance Criteria
- [ ] An admin-only Staff Directory page renders the shared header, navigation and approved staff list design.
- [ ] The S2-19c Add Employee button (`#add-employee-btn`) opens a modal containing First Name, Last Name, Email and Department fields.
- [ ] The modal can be closed without submitting; invalid or missing email (empty or without `@`) blocks submission and displays useful validation feedback.
- [ ] Valid submission disables/replaces the submit action with a spinner while POSTing the form to `/api/create_staff.php`.
- [ ] HTTP 200 success displays a success toast and the returned `temporary_password` once; the password is not persisted in the page or shown again after dismissal/reload.
- [ ] Failed requests display an error toast; HTTP 400 duplicate-email response is handled as an error.
- [ ] Each staff row has a Deactivate action. Clicking it asks for confirmation; cancel makes no request and confirm sends the deactivation request.
- [ ] Successful deactivation updates the existing directory row to Inactive; the staff record remains visible and is not deleted.
- [ ] Controls and modal use shared styles and remain usable at supported viewport sizes.

## Definition of Done
- [ ] Frontend requirements and all applicable test cases pass.
- [ ] Admin-only page protection, frontend/backend request contract, mock-to-live transition and responsive behavior are verified.
- [ ] Exact tested build/design and evidence are recorded; QA approval is documented after integration.

## Dependencies
- S2-04 shared layout and base CSS.
- S2-06 reusable admin-only authorization; the Staff Directory page must not be available to non-admins.
- S2-15 approved admin screen design.
- S2-19c Staff Directory page and `#add-employee-btn` hook; S2-19a connects the modal behavior to the existing button and does not recreate the page/button.
- S2-19b `/api/create_staff.php` and `/api/deactivate_staff.php`; mocked responses are acceptable before integration, but must match the agreed JSON contract.
- S2-03 `staff` table and active-account state; the S2-19d patch adds a Department column and migration which must be applied in the QA database before integrated create/list tests.

## Subtasks

| ID | Description | Owner | QA status |
|---|---|---|---|
| S2-19a-01 | Build the Add Employee modal fields and per-row Deactivate control on the S2-19c page | Nithaam | Not Run |
| S2-19a-02 | Wire `#add-employee-btn`, implement modal open/close, email validation, loading state and create request | Anela | Not Run |
| S2-19a-03 | Display success/error toasts and reveal the temporary password once | Anela | Not Run |
| S2-19a-04 | Confirm deactivation and submit the deactivate request from the S2-19c actions cell | Anela | Not Run |
| S2-19a-05 | Verify admin-only access, design, responsiveness and integrated behavior | Team 1 QA | Not Run |

## Test Cases

| Test ID | Scenario / steps | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Open the Staff Directory as an admin at desktop and mobile viewport sizes | Page uses the shared layout and matches the approved S2-15 design; directory and actions remain usable without overflow | Not run | Not Run | Record design version and viewport evidence |
| TC-02 | Open the Staff Directory as a logged-out user and as a non-admin staff user | Access is denied using the established S2-06 page behavior; no staff-management data/actions are exposed | Not run | Not Run | Verify direct URL as well as navigation visibility |
| TC-03 | Click the S2-19c `#add-employee-btn`, inspect modal fields, close via the close control and reopen; also test any supported backdrop/Escape dismissal | Modal presents the four required fields; it opens and closes without submitting or losing unrelated page state | Not run | Not Run | |
| TC-04 | Submit with empty email, then with an email lacking `@` | Submission is blocked; a clear validation message is shown and no fetch request is sent | Not run | Not Run | |
| TC-05 | Submit valid fields while observing the request | Submit control shows a spinner/loading state; one POST is sent to `/api/create_staff.php` with the expected field names and values | Not run | Not Run | Record mock/live mode and request payload (omit any real password from evidence) |
| TC-06 | Return HTTP 200 with a mocked `temporary_password` in the create response | Success toast appears; temporary password is displayed once for handoff, not in logs/storage, and is not redisplayed on later page interaction or reload | Not run | Not Run | Use a fake password in test evidence |
| TC-07 | Return HTTP 400 (including duplicate email) and a server/network failure | Error toast appears, loading state ends, and no success/password message is displayed; user can correct/retry as appropriate | Not run | Not Run | |
| TC-08 | Click Deactivate in the S2-19c row actions cell, then choose Cancel | Confirmation is shown; no deactivate request is sent and the row remains active | Not run | Not Run | Verify selected `data-staff-id` matches the row |
| TC-09 | Click Deactivate, confirm, and return a successful response | One deactivation request is sent for the selected staff member; the same row remains visible with Inactive status; no delete action occurs | Not run | Not Run | Verify server-side row remains present when endpoint is integrated |
| TC-10 | Return 400/403/404 or a network failure for deactivation | Error feedback is shown; the UI does not claim success or incorrectly mark the row inactive | Not run | Not Run | |

## Linked Bugs
None recorded.

## Testing Summary
- Total: 10
- Passed: 0
- Failed: 0
- Blocked: 0
- Not Run: 10

## QA Sign-off
- Status: Pending - implementation and integration not tested
- Tested version: None
- QA tester: Ahlumile Totose
- Date: Pending
- Notes: Test plan is prepared from the S2-19a ticket brief. Replace mocks with the integrated endpoint for final acceptance, while retaining focused mock coverage for UI states where useful.

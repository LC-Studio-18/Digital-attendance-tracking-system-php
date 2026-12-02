# S2-19c - Staff Directory Page

## Ticket Information
- Team: 1
- Sprint: 2
- QA tester: Team 1 QA
- Ticket link:
- Assigned developer(s): Rushin; integration coordination: Avela
- Feature branch: Feature branch off `frontend1` (name to be recorded)
- Build / commit SHA: Not tested
- Figma design / version tested: Approved S2-15 admin screen design; exact frame/version to be recorded before visual QA
- QA status: Not Run - implementation not started; test plan prepared

## Requirements
- User story and context: As an admin, I want to view all active and inactive staff in one directory, so I can see account details and status.
- Implement `frontend/pages/admin/staff-directory.php`, `frontend/assets/css/pages/staff-directory.css` and `frontend/assets/js/pages/staff-directory.js`.
- Protect the page with the reusable S2-06 admin guard and use shared header, navigation and footer.
- Fetch the roster from `GET /backend/api/admin/staff-list.php`. Until S2-19d is integrated, use mock data matching its JSON contract.
- Escape every roster value before rendering it. Include loading, empty and error states.
- Out of scope: Add Employee modal/form and submission, Deactivate action, search, filters and pagination. S2-19a/b own add/deactivate behavior.

## Acceptance Criteria
- [ ] Guests are redirected to login; authenticated non-admin staff receive the agreed access-denied message; only admins can view the directory.
- [ ] The page uses shared layout components and matches the approved S2-15 design.
- [ ] Header action bar contains an Add Employee button with `id="add-employee-btn"`; modal behavior remains S2-19a scope.
- [ ] Each staff row includes an actions cell with `data-staff-id` matching that row, so S2-19a can attach the Deactivate action; the action itself remains out of scope here.
- [ ] The roster shows Employee ID, Name, Email, Department, Role and Status for active and inactive staff.
- [ ] Roster is fetched from the agreed endpoint and rendered in the specified response order; loading, empty and failure states are clear.
- [ ] Every dynamic roster value is rendered safely, not interpreted as markup or executable content.
- [ ] At 360px, content is usable via horizontal scrolling or stacked cards without clipping critical fields/actions.
- [ ] The roster can be refreshed after a staff member is added; verify integrated behavior with S2-19a when available.

## Definition of Done
- [ ] Frontend acceptance criteria pass against mock contract and integrated endpoint.
- [ ] Admin, guest and staff authorization paths are tested.
- [ ] Layout, responsive behavior, rendering safety and loading/empty/error states are recorded with evidence.
- [ ] Build and exact S2-15 design version are recorded before QA approval.

## Dependencies
- S2-04 shared layout and styles.
- S2-05 session behavior and S2-06 reusable admin guard.
- S2-15 approved admin screen design.
- S2-13A shared loading, empty and error components; plain placeholders may be used until those are available.
- S2-19d endpoint and its `department` schema migration. Use the same JSON shape for mock data.
- S2-19a/b add/deactivate integration for the post-add refresh check; these actions are out of scope for S2-19c.
- Navigation must link to the ticket-specified `staff-directory.php`; confirm the path against any Sprint 2 guide reference to `staff.php`.

## Subtasks

| ID | Description | Owner | QA status |
|---|---|---|---|
| S2-19c-01 | Build admin-protected Staff Directory page with shared layout and design styling | Rushin | Not Run |
| S2-19c-02 | Build responsive staff table/cards and Add Employee button hook | Rushin | Not Run |
| S2-19c-03 | Fetch and safely render roster with loading, empty and error states | Rushin | Not Run |
| S2-19c-04 | Verify endpoint integration, authorization, responsiveness and QA approval | Team 1 QA | Not Run |

## Test Cases

| Test ID | Scenario / steps | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Visit the directory as an admin, a logged-out guest and a logged-in staff user | Admin sees the page; guest is redirected to login; staff is denied with the agreed access-denied message; no roster data is exposed to denied users | Not run | Not Run | Test direct URL as well as navigation |
| TC-02 | Inspect the page at desktop size against the approved S2-15 frame | Shared header/navigation/footer, page hierarchy and visual styling match the approved design | Not run | Not Run | Record exact Figma frame/version |
| TC-03 | Inspect page header action bar and click Add Employee | Button is present with `id="add-employee-btn"` and occupies the approved action-bar position; modal behavior is not required in this ticket | Not run | Not Run | Confirm integration hook is available to S2-19a |
| TC-04 | Load mock roster containing active and inactive records with every contract field | All records render with Employee ID, Name, Email, Department, Role and Status; active rows precede inactive rows; no password hash appears | Not run | Not Run | Record mock or live endpoint mode |
| TC-05 | Delay the roster response, then return an empty list | Loading state is visible while waiting; empty state appears after successful empty response | Not run | Not Run | |
| TC-06 | Return a non-200 response and simulate a network failure | Error state is shown without a success-shaped empty roster; user can retry/reload as designed | Not run | Not Run | |
| TC-07 | Supply harmless markup-like text (for example `<em>sample</em>`) in each string field from the roster response | Values display as inert text or are safely escaped; page structure is not modified and no markup is interpreted | Not run | Not Run | |
| TC-08 | Resize to 360px and scroll/inspect the complete roster | Table scrolls or cards stack; fields remain readable and page has no unintended horizontal clipping | Not run | Not Run | Capture mobile evidence |
| TC-09 | Add a staff member through the integrated S2-19a flow, then refresh the roster | New staff member appears once with correct details/status; no stale duplicate or incorrect count remains | Not run | Not Run | Blocked until S2-19a integration is available |
| TC-10 | Inspect the actions cell for each rendered staff row | Each cell has `data-staff-id` matching that staff member's ID, providing a stable hook for S2-19a; no Deactivate action is required in S2-19c | Not run | Not Run | |

## Linked Bugs
None recorded.

## Testing Summary
- Total: 10
- Passed: 0
- Failed: 0
- Blocked: 0
- Not Run: 10

## QA Sign-off
- Status: Pending - implementation not started
- Tested version: None
- QA tester: Team 1 QA
- Date: Pending
- Notes: Mock data is suitable for initial UI coverage. Final acceptance requires the S2-19d endpoint and applied Department migration.

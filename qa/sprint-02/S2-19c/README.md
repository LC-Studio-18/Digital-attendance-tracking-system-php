# S2-19c - Staff Directory Page

## Ticket Information
- Team: 1
- Sprint: 2
- QA tester: Ahlumile Totose
- Ticket link:
- Assigned developer(s): Rushin; integration coordination: Avela
- Feature branch: Feature branch off `frontend1` (name to be recorded)
- Build / commit SHA: Team 1 `49fa490` plus an uncommitted local working-tree patch (not pushed)
- Figma design / version tested: Approved S2-15 admin screen design; exact frame/version to be recorded before visual QA
- QA status: Partial - live roster contract, Department persistence, ordering, add refresh and guest subfolder redirect now pass locally; exact Figma and a current non-admin page check remain open

## Requirements
- User story and context: As an admin, I want to view all active and inactive staff in one directory, so I can see account details and status.
- Implement `frontend/pages/admin/staff-directory.php`, `frontend/assets/css/pages/staff-directory.css` and `frontend/assets/js/pages/staff-directory.js`.
- Protect the page with the reusable S2-06 admin guard and use shared header, navigation and footer.
- Fetch the roster from `GET /backend/api/admin/staff-list.php`. Until S2-19d is integrated, use mock data matching its JSON contract.
- Escape every roster value before rendering it. Include loading, empty and error states.
- Out of scope: Add Employee modal/form and submission, Deactivate action, search, filters and pagination. S2-19a/b own add/deactivate behavior.

## Acceptance Criteria
- [ ] Guests are redirected to login; authenticated non-admin staff receive the agreed access-denied message; only admins can view the directory. Guest redirect passes locally; repeat the non-admin page check.
- [ ] The page uses shared layout components and matches the approved S2-15 design.
- [x] The sidebar contains the Figma-positioned Add Employee action with `id="add-employee-btn"`; it opens the existing S2-19a modal.
- [x] Each staff row includes an actions cell with `data-staff-id` matching that row, so S2-19a can attach the Deactivate action; the action itself remains out of scope here.
- [x] The roster shows Employee ID, Name, Email, Department, Role and Status for active and inactive staff.
- [x] Roster is fetched from the agreed endpoint and rendered in the specified response order; loading, empty and failure states are clear.
- [x] Every dynamic roster value is rendered safely, not interpreted as markup or executable content.
- [x] At 360px, content is usable via horizontal scrolling or stacked cards without clipping critical fields/actions.
- [x] The roster refreshes after a staff member is added; the live S2-19a create test displayed the new row and Department.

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
| S2-19c-01 | Build admin-protected Staff Directory page with shared layout and design styling | Rushin | Partial - authenticated page and project-local guest redirect work; visual design approval is unavailable |
| S2-19c-02 | Build responsive staff table/cards and Add Employee button hook | Rushin | Passed locally for sidebar action, Attendance Log link, row hooks and no page-level horizontal overflow |
| S2-19c-03 | Fetch and safely render roster with loading, empty and error states | Rushin | Passed for live nested contract, Department field, ordering and rendering checks |
| S2-19c-04 | Verify endpoint integration, authorization, responsiveness and QA approval | Team 1 QA | Not Approved |

## Test Cases

| Test ID | Scenario / steps | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Visit the directory as an admin, a logged-out guest and a logged-in staff user | Admin sees the page; guest is redirected to login; staff is denied with the agreed access-denied message; no roster data is exposed to denied users | Latest unauthenticated browser request redirected to the project-local `frontend/login.php`, which returned HTTP 200. Admin access returned HTTP 200. Staff page access was not repeated in this local patch pass; prior test returned HTTP 403. | Partial | Historical 404 evidence predates the local redirect fix; repeat staff-role access |
| TC-02 | Inspect the page at desktop size against the approved S2-15 frame | Shared header/navigation/footer, page hierarchy and visual styling match the approved design | Authenticated page rendered shared header, navigation, footer and directory content. Visual comparison remains unavailable because the exact approved Figma frame/version is unrecorded. | Blocked | Record the exact approved S2-15 frame/version |
| TC-03 | Inspect the sidebar and click Add Employee | Sidebar action matches the supplied Figma placement and has `id="add-employee-btn"`; it opens the existing S2-19a modal | The admin sidebar shows Add Employee beneath the page links. Clicking it opened the existing modal with First Name, Last Name, Email and Department fields; no request was sent. | Passed | User-provided Figma screenshot; no submission performed |
| TC-04 | Load mock roster containing active and inactive records with every contract field | All records render with Employee ID, Name, Email, Department, Role and Status; active rows precede inactive rows; no password hash appears | Latest live GET returned the nested `data.count`/`data.staff` contract, count matched the rows, no password hash was returned, and ordering matched active-first/last-name/first-name. Department was present for the new synthetic record; some older QA rows have no Department value. | Passed | |
| TC-05 | Delay the roster response, then return an empty list | Loading state is visible while waiting; empty state appears after successful empty response | Browser harness showed the loading message while the request was pending; an empty array then showed “No staff members were found.” and a zero count. | Passed | Browser harness with mocked API responses |
| TC-06 | Return a non-200 response and simulate a network failure | Error state is shown without a success-shaped empty roster; user can retry/reload as designed | Browser harness showed the API's JSON error message for a non-200 response and an error state for a rejected network request. | Passed | Browser harness with mocked API responses |
| TC-07 | Supply harmless markup-like text (for example `<em>sample</em>`) in each string field from the roster response | Values display as inert text or are safely escaped; page structure is not modified and no markup is interpreted | Markup-like text in Employee ID, name, email, department, role and status remained literal text; no injected element appeared in the row. | Passed | Browser harness; rendering uses DOM `textContent` |
| TC-08 | Inspect the roster at desktop width and resize to 360px | Desktop page has no horizontal scrollbar; at 360px the table scrolls or cards stack without document-level overflow | At desktop widths 1156, 1366 and 1440px, document width equaled client width. At 390px it also had no outer horizontal overflow; the roster remains inside its own scroll wrapper. | Passed | Browser viewport tests on 2026-12-07 |
| TC-09 | Add a staff member through the integrated S2-19a flow, then refresh the roster | New staff member appears once with correct details/status; no stale duplicate or incorrect count remains | Live UI create returned HTTP 200 through the frontend alias; the refreshed roster showed the new row once with its Department and Active status. | Passed | The created synthetic record was later deactivated and retained |
| TC-10 | Inspect the actions cell for each rendered staff row | Each cell has `data-staff-id` matching that staff member's ID, providing a stable hook for S2-19a; no Deactivate action is required in S2-19c | Live browser check confirmed each row's `data-staff-id` matched its actions cell. | Passed | Browser test on 2026-12-04 |

## Linked Bugs
- The previous host-root guest redirect, flat-array response, Department-schema, ordering and desktop horizontal-overflow findings are resolved in the latest Team 1 code/local patch. Existing legacy QA rows can still have an empty Department value.
- Attendance Log is now linked from the Staff Directory sidebar and loads its admin-protected page; the local database currently has no attendance records.
- Exact S2-15 Figma frame/version is still not recorded, and a current non-admin page request was not repeated in this pass.

## Testing Summary
- Total: 10
- Passed: 8
- Failed: 0
- Blocked: 1
- Partial: 1
- Not Run: 0

## Test History
- 2026-12-03 - Tested Team 1 build `4d799f2` on Apache 2.4.58 / PHP 8.6.0. PHP lint, JavaScript syntax checks and the read-only database connectivity script passed (11 checks). Guest browser access redirected to `/frontend/login.php`, which returned 404 under the project subdirectory; guest API GET returned 401 JSON and POST returned 405 JSON. Browser-harness checks covered loading, empty, non-200, network failure, inert markup rendering in every roster field, the 360px table wrapper and the `data-staff-id` hook. The documented `data: {count, staff}` contract failed in the harness because the frontend expects an array; backend source also differs on department and record ordering. Admin/staff live access and visual Figma comparison remain unverified.
- 2026-12-04 - Retested Team 1 `4d799f2` on Apache/PHP 8.6.0 using authenticated browser and direct HTTP requests. Admin page returned 200 and rendered four live rows; staff page returned 403; guest was redirected to `/frontend/login.php`, which still resolves to 404. At 360px the table wrapper scrolled horizontally without page-level overflow, and row/action IDs matched. All Department values were null. The exact S2-15 Figma frame remains unavailable.
- 2026-12-04 - Retested Team 1 `49fa490` plus uncommitted local fixes on XAMPP. Guest navigation now reaches the project-local login page; authenticated admin rendering and the nested roster contract work. Active-first/name ordering matched; the new live-created row appeared after refresh with Department. The exact S2-15 Figma frame and current staff-role page check remain open.
- 2026-12-07 - Moved the Add Employee action into the sidebar to match the supplied Figma screenshot, confirmed it opens the existing modal, added the Attendance Log route/link, and fixed desktop flex sizing. The admin page loaded the new log route; the local attendance table is empty. Viewport checks at 1156, 1366, 1440 and 390px showed no document-level horizontal overflow. Other Figma-only features were left unchanged.
- URL note: this retest derived the app base from the current workspace's XAMPP mount. Hostnames and project mount prefixes are environment-specific; the route findings above are stated relative to the application or describe the root-relative redirect target.

## QA Sign-off
- Status: Pending - not approved; local route/roster/add-refresh checks pass, but exact design and current non-admin page checks remain open
- Tested version: Team 1 `49fa490` plus uncommitted local patch; XAMPP Apache/PHP 8.6.0
- QA tester: Ahlumile Totose
- Date: 2026-12-04
- Notes: Local route and roster checks now pass, and the integrated create refresh was exercised. Approval remains pending on the exact Figma reference and a current non-admin page check; the prior 404/response-shape/order findings are historical and fixed locally.

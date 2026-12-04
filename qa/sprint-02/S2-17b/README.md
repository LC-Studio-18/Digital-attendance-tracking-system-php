# S2-17b - Attendance history with filters

[QA home](../../README.md) | [Sprint 2](../README.md) | [Bugs](#linked-bugs) | [Evidence](../S2-17a/evidence/qa-report.md)

## Ticket Information
- Team: 4 QA
- Sprint: 2
- QA: Adam Jattiem (Team 4 QA). Individual tracker assignments apply.
- Tracker ticket owner: U0AR419E203
- Assigned subtask owners: Adam Jattiem (U0ARSDGQPNE), U0ARP9HCB09
- Tracker record: Rec0CLPHY3TC2
- Tracker delivery status: In progress / completed checkbox: false
- QA status: Incomplete

*FRONTEND*

## User Story
As an admin, I want to search past attendance by date and employee, so that I can check hours, answer questions and find mistakes.

## Context
This ticket builds the attendance history page using HTML, CSS and JavaScript. It shows the data from the S2-17A endpoint. It needs the designs (S2-15), the layout (S2-04) and the shared loading and error components (S2-13). Use mock data until S2-17A is ready.

## Dependencies
*Hard Dependencies:*
• *S2-04* – Build page layout, shared styles, login page (requires shared layout and styles).
• *S2-06* – Staff and admin role permissions (requires admin-only route guard).
• *S2-13A* – Loading, error messages, weak-signal retry (frontend and design) (uses shared loading, empty and error components).
• *S2-15* – Admin screen designs (dashboard, history, staff, corrections) (requires attendance history screen Figma designs).
• *S2-17A* – Attendance history with filters - BACKEND (requires history JSON endpoint; can develop in parallel using mock data once response format is agreed).
*Blocks:*
• *S2-18B* – Export Attendance Reports as CSV - FRONTEND (adds the Export CSV button onto this history page).
• *S2-20a* – Admin time corrections with audit logs (FRONTEND) (adds the Edit icon onto each attendance row on this history page).
• *S2-25* – Mobile responsiveness (requires attendance history page for 360px mobile layout fixes).
• *S2-26* – Accessibility and UI consistency (requires attendance history table for WCAG AA audit).
• *S2-30* – Cross-browser and mobile testing (requires attendance history UI for cross-browser testing).
• *S2-33 B* – Draft admin guide for managing staff, reading the dashboard, exporting to Google sheets (requires built history page for screenshots).
## Acceptance Criteria
• Only admins can open the page
• The table shows 25 records per page with working page numbers and the total number of records.
• Date and staff filters work together and stay applied when changing pages.
• Records without a clock-out show as ‘Still IN’.
• An invalid date range shows a clear message instead of an error.
• No matching records shows an empty message with a Clear filters option.
• All output is escaped so names cannot run as code.
• The page matches the S2-15 design on desktop and mobile.
• Use the attendance history design from S2-15.
## Out of Scope
• The query and filter logic (S2-17A).
• The Export CSV button (S2-18B).
• Editing or correcting records.
• Charts or summary reports.
## Definition of Done
• The page works correctly with the real endpoint.
• Filters and pagination work together.
• Empty, loading and error states display correctly.
• Functionality has been tested.
• Code has been reviewed and merged into the agreed branch.
## Figma
figma.com/design/…/S1-08?node-id=…

## Subtasks

| ID | Tracker description | Assigned owner | Tracker delivery status | QA status | Report |
|---|---|---|---|---|---|
| ST-01 | QA tested and approved | Adam Jattiem (U0ARSDGQPNE) | Not started / completed checkbox: false | Not Run | [Report](ST-01-qa-tested-and-approved.md) |
| ST-02 | Show the message from the backend when the from date is later than the to date. | U0ARP9HCB09 | Not started / completed checkbox: true | Not Run | [Report](ST-02-show-the-message-from-the-backend-when-the.md) |
| ST-03 | Send non-admin users away from the page. | U0ARP9HCB09 | Not started / completed checkbox: true | Not Run | [Report](ST-03-send-non-admin-users-away-from-the-page.md) |
| ST-04 | Escape all output shown on the page. | U0ARP9HCB09 | Not started / completed checkbox: true | Not Run | [Report](ST-04-escape-all-output-shown-on-the-page.md) |
| ST-05 | Add loading, empty and error states using the shared components. | U0ARP9HCB09 | Not started / completed checkbox: true | Not Run | [Report](ST-05-add-loading-empty-and-error-states-using-the.md) |
| ST-06 | Add a Clear filters option. | U0ARP9HCB09 | Not started / completed checkbox: true | Not Run | [Report](ST-06-add-a-clear-filters-option.md) |
| ST-07 | Keep the filters in the page URL so pages can be shared and reused by the CSV export. | U0ARP9HCB09 | Not started / completed checkbox: true | Not Run | [Report](ST-07-keep-the-filters-in-the-page-url-so.md) |
| ST-08 | Build the pagination with page numbers and the total number of records (25 per page). | U0ARP9HCB09 | Not started / completed checkbox: true | Blocked | [Report](ST-08-build-the-pagination-with-page-numbers-and-the.md) |
| ST-09 | Show records without a clock-out as ‘Still IN’. | U0ARP9HCB09 | Not started / completed checkbox: true | Not Run | [Report](ST-09-show-records-without-a-clock-out-as-still.md) |
| ST-10 | Build the results table with employee ID, name, date, clock-in, clock-out. | U0ARP9HCB09 | Not started / completed checkbox: true | Not Run | [Report](ST-10-build-the-results-table-with-employee-id-name.md) |
| ST-11 | Build the filter bar: date from, date to, and staff name or employee ID. | U0ARP9HCB09 | Not started / completed checkbox: true | Not Run | [Report](ST-11-build-the-filter-bar-date-from-date-to.md) |
| ST-12 | Build the history page from the S2-15 design. | U0ARP9HCB09 | Not started / completed checkbox: true | Blocked | [Report](ST-12-build-the-history-page-from-the-s2-15.md) |

## Requirements to Clarify
- Complete Figma reference is missing.

## Linked Bugs
None recorded here.

## Testing Summary
- Prepared cases: 12; Pass: 0; Fail: 0; Blocked: 2; Not Run: 10.
- Assessment: Incomplete. Cases are counted once by ticket, subtask and local test ID; added runtime failure cases are included. Partial observations are documented in the subtask histories.
- Tested 4 December 2026 by Adam Jattiem on `team4` commit `bae38aa0e9f33384d082c0bbf7de231b340e905b`. [Audit report](../S2-17a/evidence/qa-report.md) and [grouped results](../S2-17a/evidence/test-results.json); no screenshots or raw network traces available.
- 52 PHP/JavaScript syntax checks passed. API, manual observations, isolated tests and source findings are distinguished in the subtask reports. Browser automation was unsuccessful. Four dummy attendance records do not establish representative-load performance.
- S2-15 Figma verification is outstanding with Zaarah where applicable. Regression after fixes remains outstanding. QA sign-off remains pending; Zaarah retains S2-16a approval.

## QA Sign-off
- Status: Pending
- QA: Adam Jattiem (Team 4 QA). Individual tracker assignments apply.
- Tested version: team4 / `bae38aa0e9f33384d082c0bbf7de231b340e905b`
- Date: Pending

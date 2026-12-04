# S2-16b - Live onsite staff dashboard (admin)

[QA home](../../README.md) | [Sprint 2](../README.md) | [Bugs](#linked-bugs) | [Evidence](../S2-17a/evidence/qa-report.md)

## Ticket Information
- Team: 4 QA
- Sprint: 2
- QA: Adam Jattiem (Team 4 QA). Individual tracker assignments apply.
- Tracker ticket owner: U0AR419E203
- Assigned subtask owners: Adam Jattiem (U0ARSDGQPNE), U0ASB8657M1
- Tracker record: Rec0CLHD1HQ67
- Tracker delivery status: In progress / completed checkbox: false
- QA status: Fail

*FRONTEND*

## User Story
As an admin, I want to see who is onsite right now, so that I always know who is in the building.

## Context
This ticket builds the live dashboard page using HTML, CSS and JavaScript. It shows the data from the S2-16A endpoint and refreshes itself using JavaScript fetch(). It needs the designs (S2-15), the layout (S2-04), the IN/OUT status (S2-12) and the shared loading and error components (S2-13). Use mock data until S2-16A is ready.

## Dependencies
*Hard Dependencies:*
• *S2-04* – Build page layout, shared styles, login page (Team 1: requires shared layout and styles).
• *S2-06* – Staff and admin role permissions (Team 1: requires admin-only route guard).
• *S2-12A* – Live IN/OUT status badge (Team 6: reuses shared IN/OUT status badge component).
• *S2-13A* – Loading, error messages, weak-signal retry (frontend and design) (Team 6: uses shared loading, empty and error components).
• *S2-15* – Admin screen designs (dashboard, history, staff, corrections) (Team 4: requires live onsite dashboard Figma designs).
• *S2-16A* – Live onsite staff dashboard (admin) - BACKEND (requires JSON endpoint; can build with mock data once JSON format is agreed on day 1).
*Blocks:*
• *S2-25* – Mobile responsiveness (requires live dashboard page for 360px table/card responsiveness).
• *S2-26* – Accessibility and UI consistency (requires live dashboard page for WCAG AA audit).
• *S2-30* – Cross-browser and mobile testing (requires admin live dashboard for cross-browser and device testing).
• *S2-33 B* – Draft admin guide for managing staff, reading the dashboard, exporting to Google sheets (requires built live dashboard screen for screenshots).
## Acceptance Criteria
• Only logged-in admins can open the page.
• The page lists every staff member returned by the endpoint with name, employee ID, clock-in time and time onsite.
• The list refreshes automatically every 30 seconds without a page reload.
• Staff who clock in appear, and staff who clock out disappear, within one refresh.
• If a refresh fails, the last data stays visible with a warning that the data may be out of date.
• Records still open from a previous day are clearly marked.
• The page shows a friendly message when nobody is onsite.
• The page matches the S2-15 design on desktop and mobile.
## Out of Scope
• The endpoint and the database query (S2-16A).
• Push notifications or WebSockets.
• Mobile polish and accessibility improvements (separate tickets).
## Definition of Done
• The dashboard shows the correct onsite staff from the real endpoint.
• Automatic refresh works.
• Empty, loading and error states display correctly.
• Functionality has been tested.
• Code has been reviewed and merged into the agreed branch.
## Design
figma.com/design/…/S1-08?t=…&node-id=0-1

## Subtasks

| ID | Tracker description | Assigned owner | Tracker delivery status | QA status | Report |
|---|---|---|---|---|---|
| ST-01 | QA tested and approved | Adam Jattiem (U0ARSDGQPNE) | Not started / completed checkbox: false | Not Run | [Report](ST-01-qa-tested-and-approved.md) |
| ST-02 | Refresh the list every 30 seconds without reloading the page. | U0ASB8657M1 | Not started / completed checkbox: true | Blocked | [Report](ST-02-refresh-the-list-every-30-seconds-without-reloading.md) |
| ST-03 | Send non-admin users away from the page. | U0ASB8657M1 | Not started / completed checkbox: true | Not Run | [Report](ST-03-send-non-admin-users-away-from-the-page.md) |
| ST-04 | Add loading, empty and error states using the shared components. | U0ASB8657M1 | Not started / completed checkbox: true | Blocked | [Report](ST-04-add-loading-empty-and-error-states-using-the.md) |
| ST-05 | Mark staff who are still clocked in from a previous day. | U0ASB8657M1 | Not started / completed checkbox: true | Blocked | [Report](ST-05-mark-staff-who-are-still-clocked-in-from.md) |
| ST-06 | Keep the last data on screen and show a warning when a refresh fails. | U0ASB8657M1 | Not started / completed checkbox: true | Blocked | [Report](ST-06-keep-the-last-data-on-screen-and-show.md) |
| ST-07 | Show the last-updated time. | U0ASB8657M1 | Not started / completed checkbox: true | Blocked | [Report](ST-07-show-the-last-updated-time.md) |
| ST-08 | Load the data from the S2-16A endpoint using JavaScript fetch(). | U0ASB8657M1 | Not started / completed checkbox: false | Blocked | [Report](ST-08-load-the-data-from-the-s2-16a-endpoint.md) |
| ST-09 | Show name, employee ID, department ID, clock-in time, time onsite and the total count. | U0ASB8657M1 | Not started / completed checkbox: true | Blocked | [Report](ST-09-show-name-employee-id-department-id-clock-in.md) |
| ST-10 | Build the dashboard page from the S2-15 design. | U0ASB8657M1 | Not started / completed checkbox: true | Fail | [Report](ST-10-build-the-dashboard-page-from-the-s2-15.md) |

## Requirements to Clarify
- Frontend asks for department ID; backend response field list omits it.
- Complete Figma reference is missing.

## Linked Bugs
- [S2-16a BUG-01 - onsite API dependency](../S2-16a/bugs/BUG-01.md)
- [BUG-03 - Broken dashboard navigation](bugs/BUG-03.md)
- [BUG-04 - Previous-day response property mismatch](bugs/BUG-04.md)
- [BUG-05 - Time onsite missing](bugs/BUG-05.md)

## Testing Summary
- Prepared cases: 11; Pass: 0; Fail: 1; Blocked: 8; Not Run: 2.
- Assessment: Fail. Cases are counted once by ticket, subtask and local test ID; added runtime failure cases are included. Partial observations are documented in the subtask histories.
- Tested 4 December 2026 by Adam Jattiem on `team4` commit `bae38aa0e9f33384d082c0bbf7de231b340e905b`. [Audit report](../S2-17a/evidence/qa-report.md) and [grouped results](../S2-17a/evidence/test-results.json); no screenshots or raw network traces available.
- 52 PHP/JavaScript syntax checks passed. API, manual observations, isolated tests and source findings are distinguished in the subtask reports. Browser automation was unsuccessful. Four dummy attendance records do not establish representative-load performance.
- S2-15 Figma verification is outstanding with Zaarah where applicable. Regression after fixes remains outstanding. QA sign-off remains pending; Zaarah retains S2-16a approval.

## QA Sign-off
- Status: Pending
- QA: Adam Jattiem (Team 4 QA). Individual tracker assignments apply.
- Tested version: team4 / `bae38aa0e9f33384d082c0bbf7de231b340e905b`
- Date: Pending

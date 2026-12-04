# S2-16a - Live onsite staff dashboard (admin)

[QA home](../../README.md) | [Sprint 2](../README.md) | [Bugs](#linked-bugs) | [Evidence](../S2-17a/evidence/qa-report.md)

## Ticket Information
- Team: 4 QA
- Sprint: 2
- QA: Zaarah owns QA approval. Team 4 coordination only.
- Tracker ticket owner: U0AR419E203
- Assigned subtask owners: U0AR419E203, U0ARYBWJ71T
- Tracker record: Rec0CLHCXGH43
- Tracker delivery status: In progress / completed checkbox: false
- QA status: Fail

*BACKEND*

## User Story
As an admin, I want to see who is onsite right now, so that I always know who is in the building.

## Context
This ticket builds the data side of the live dashboard using PHP and MySQL. It needs the database (S2-03), roles (S2-06) and clock-in and clock-out (S2-08, S2-09). The page that shows the data is built in S2-16B. The JSON format must be agreed with the Frontend developer on day 1 so both tickets can run in parallel.

## Dependencies
*Hard Dependencies:*
• *S2-03* – Set up MySQL database and attendance tables (requires staff and attendance tables).
• *S2-06* – Staff and admin role permissions (requires reusable “admin only” server check).
• *S2-08 (Backend)* – Develop Clock-in functionality (BACKEND) (requires open clock-in attendance records).
• *S2-09 (Backend)* – Clock-out functionality (BACKEND) (requires closed clock-out records to exclude departed staff).
*Blocks:*
• *S2-16B* – Develop Live Onsite Staff Dashboard - FRONTEND (requires JSON endpoint and API contract).
• *S2-29* – Security and performance testing (tests admin dashboard data endpoint performance and role security).
## Acceptance Criteria

• Only logged-in admins receive data; staff and visitors are refused.
• The endpoint returns every staff member currently IN and nobody who has clocked out.
• Each record has name, employee ID, clock-in time and time onsite.
• Records still open from a previous day are flagged.
• The query uses prepared statements and an index.
• The endpoint responds in under 1 second with the expected number of staff.
• Errors are returned as clear JSON messages without technical details.
• No screen design. The JSON format is documented for S2-16B.
## Out of Scope
• The dashboard page and the automatic refresh (S2-16B).
• Push notifications or WebSockets.
• Historical attendance (S2-17A and S2-17B).
## Definition of Done
• The endpoint returns the correct onsite staff.
• Admin-only access is tested with an admin account and a staff account.
• The JSON format is documented and shared with the Frontend developer.
• Functionality has been tested.
• Code has been reviewed and merged into the agreed branch.
## Figma
Not Applicable

## Subtasks

| ID | Tracker description | Assigned owner | Tracker delivery status | QA status | Report |
|---|---|---|---|---|---|
| ST-01 | QA tested and approved | U0AR419E203 (tracker). Zaarah owns QA approval. | Not started / completed checkbox: false | Not Run | [Report](ST-01-qa-tested-and-approved.md) |
| ST-02 | Document the JSON format for the Frontend developer. | U0ARYBWJ71T | Not started / completed checkbox: true | Blocked | [Report](ST-02-document-the-json-format-for-the-frontend-developer.md) |
| ST-03 | Return a clear error response, without technical details, when the database fails. | U0ARYBWJ71T | Not started / completed checkbox: true | Not Run | [Report](ST-03-return-a-clear-error-response-without-technical-details.md) |
| ST-04 | Flag records that are still open from a previous day. | U0ARYBWJ71T | Not started / completed checkbox: true | Blocked | [Report](ST-04-flag-records-that-are-still-open-from-a.md) |
| ST-05 | Calculate the time onsite on the server in SAST. | U0ARYBWJ71T | Not started / completed checkbox: true | Blocked | [Report](ST-05-calculate-the-time-onsite-on-the-server-in.md) |
| ST-06 | Return JSON with name, employee ID, clock-in time (SAST), time onsite and the total count. | U0ARYBWJ71T | Not started / completed checkbox: true | Blocked | [Report](ST-06-return-json-with-name-employee-id-clock-in.md) |
| ST-07 | Write an indexed MySQL query using prepared statements and check it with EXPLAIN. | U0ARYBWJ71T | Not started / completed checkbox: true | Blocked | [Report](ST-07-write-an-indexed-mysql-query-using-prepared-statements.md) |
| ST-08 | Check the admin role on the server before returning any data. | U0ARYBWJ71T | Not started / completed checkbox: true | Fail | [Report](ST-08-check-the-admin-role-on-the-server-before.md) |
| ST-09 | Create a PHP endpoint that returns staff with an open attendance record (clocked in, not clocked out). | U0ARYBWJ71T | Not started / completed checkbox: true | Fail | [Report](ST-09-create-a-php-endpoint-that-returns-staff-with.md) |

## Requirements to Clarify
- Expected staff volume for the one-second target is unspecified.
- Tracker approval assignee differs from the QA instruction. Zaarah owns approval.

## Linked Bugs
- [BUG-01 - Onsite API returns HTTP 500](bugs/BUG-01.md)

## Testing Summary
- Prepared cases: 11; Pass: 0; Fail: 2; Blocked: 6; Not Run: 3.
- Assessment: Fail. Cases are counted once by ticket, subtask and local test ID; added runtime failure cases are included. Partial observations are documented in the subtask histories.
- Tested 4 December 2026 by Adam Jattiem on `team4` commit `bae38aa0e9f33384d082c0bbf7de231b340e905b`. [Audit report](../S2-17a/evidence/qa-report.md) and [grouped results](../S2-17a/evidence/test-results.json); no screenshots or raw network traces available.
- 52 PHP/JavaScript syntax checks passed. API, manual observations, isolated tests and source findings are distinguished in the subtask reports. Browser automation was unsuccessful. Four dummy attendance records do not establish representative-load performance.
- S2-15 Figma verification is outstanding with Zaarah where applicable. Regression after fixes remains outstanding. QA sign-off remains pending; Zaarah retains S2-16a approval.

## QA Sign-off
- Status: Pending
- QA: Zaarah owns QA approval. Team 4 coordination only.
- Tested version: team4 / `bae38aa0e9f33384d082c0bbf7de231b340e905b`
- Date: Pending

# S2-17a - Attendance history with filters

[QA home](../../README.md) | [Sprint 2](../README.md) | [Bugs](#linked-bugs) | [Evidence](../S2-17a/evidence/qa-report.md)

## Ticket Information
- Team: 4 QA
- Sprint: 2
- QA: Adam Jattiem (Team 4 QA). Individual tracker assignments apply.
- Tracker ticket owner: U0AR419E203
- Assigned subtask owners: Adam Jattiem (U0ARSDGQPNE), U0AS1PZ4LDQ
- Tracker record: Rec0CLHFD9X19
- Tracker delivery status: In progress / completed checkbox: false
- QA status: Fail

*BACKEND*

## User Story
As an admin, I want to search past attendance by date and employee, so that I can check hours, answer questions and find mistakes.

## Context
This ticket builds the data side of the attendance history using PHP and MySQL. It needs the database (S2-03), roles (S2-06) and clock-in and clock-out (S2-08, S2-09). The filter logic written here is reused by the CSV export (S2-18A). The page is built in S2-17B. The response format must be agreed with the Frontend developer on day 1.

## Dependencies
*Hard Dependencies:*
• *S2-03* – Set up MySQL database and attendance tables (requires staff and attendance tables and indexes).
• *S2-06* – Staff and admin role permissions (requires reusable “admin only” server check).
• *S2-08 (Backend)* – Develop Clock-in functionality (BACKEND) (requires clock-in attendance records).
• *S2-09 (Backend)* – Clock-out functionality (BACKEND) (requires clock-out records and duration values).
*Blocks:*
• *S2-17B* – Develop Attendance History Page with Filters - FRONTEND (requires paginated JSON endpoint and API contract).
• *S2-18A* – Export Attendance Reports as CSV - BACKEND (reuses shared filter query function).
• *S2-29* – Security and performance testing (tests attendance history endpoint performance and SQLi/role security).
## Acceptance Criteria

• Only admins can use the endpoint.
• Results are returned 25 per page, newest first, with the total number of matching records.
• The date filter works with a from date only, a to date only, or both.
• A from date later than the to date returns a clear message instead of an error.
• The staff filter matches part of a name or an employee ID.
• Date and staff filters work together.
• Records without a clock-out are returned as ‘Still IN’.
• Filter values are never placed directly in SQL.
• A search returns in under 2 seconds with the expected amount of data.
• The filter function can be used by S2-18A without changes.
• No screen design. The response format is documented for S2-17B.
## Out of Scope
• The history page, filter bar and table (S2-17B).
• Editing or correcting records.
• CSV export (S2-18A and S2-18B).
## Definition of Done
• Filters and pagination return the correct records together.
• Admin-only access is tested with an admin account and a staff account.
• The shared filter function is ready for S2-18A.
• The response format is documented and shared with the Frontend developer.
• Functionality has been tested.
• Code has been reviewed and merged into the agreed branch.
## Figma
Not Applicable

## Subtasks

| ID | Tracker description | Assigned owner | Tracker delivery status | QA status | Report |
|---|---|---|---|---|---|
| ST-01 | QA tested and approved | Adam Jattiem (U0ARSDGQPNE) | Not started / completed checkbox: false | Not Run | [Report](ST-01-qa-tested-and-approved.md) |
| ST-02 | Add the filters: date from, date to, and staff name or employee ID (partial match). | U0AS1PZ4LDQ | Not started / completed checkbox: true | Fail | [Report](ST-02-add-the-filters-date-from-date-to-and.md) |
| ST-03 | Build the filtered and paginated MySQL query using prepared statements (LIMIT and OFFSET). | U0AS1PZ4LDQ | Not started / completed checkbox: true | Blocked | [Report](ST-03-build-the-filtered-and-paginated-mysql-query-using.md) |
| ST-04 | Add database indexes for staff ID and clock-in date. | U0AS1PZ4LDQ | Not started / completed checkbox: true | Not Run | [Report](ST-04-add-database-indexes-for-staff-id-and-clock.md) |
| ST-05 | Return employee ID, name, date, clock-in, clock-out, duration. | U0AS1PZ4LDQ | Not started / completed checkbox: true | Pass | [Report](ST-05-return-employee-id-name-date-clock-in-clock.md) |
| ST-06 | Return the total number of matching records for the pagination. | U0AS1PZ4LDQ | Not started / completed checkbox: true | Blocked | [Report](ST-06-return-the-total-number-of-matching-records-for.md) |
| ST-07 | Return records without a clock-out as ‘Still IN’. | U0AS1PZ4LDQ | Not started / completed checkbox: true | Pass | [Report](ST-07-return-records-without-a-clock-out-as-still.md) |
| ST-08 | Check the dates and return a clear message when the from date is later than the to date. | U0AS1PZ4LDQ | Not started / completed checkbox: true | Pass | [Report](ST-08-check-the-dates-and-return-a-clear-message.md) |
| ST-09 | Document the response format for the Frontend developer. | U0AS1PZ4LDQ | Not started / completed checkbox: false | Not Run | [Report](ST-09-document-the-response-format-for-the-frontend-developer.md) |
| ST-10 | Restrict the endpoint to admins. | U0AS1PZ4LDQ | Not started / completed checkbox: false | Pass | [Report](ST-10-restrict-the-endpoint-to-admins.md) |
| ST-11 | Write the filter logic as one shared function for S2-18a. | U0AS1PZ4LDQ | Not started / completed checkbox: true | Not Run | [Report](ST-11-write-the-filter-logic-as-one-shared-function.md) |

## Requirements to Clarify
- Expected dataset size for the two-second target is unspecified.
- Exact API contract is absent.

## Linked Bugs
- [BUG-02 - Malformed filters corrupt JSON](bugs/BUG-02.md)

## Testing Summary
- Prepared cases: 13; Pass: 5; Fail: 1; Blocked: 2; Not Run: 5.
- Assessment: Fail. Cases are counted once by ticket, subtask and local test ID; added runtime failure cases are included. Partial observations are documented in the subtask histories.
- Tested 4 December 2026 by Adam Jattiem on `team4` commit `bae38aa0e9f33384d082c0bbf7de231b340e905b`. [Audit report](../S2-17a/evidence/qa-report.md) and [grouped results](../S2-17a/evidence/test-results.json); no screenshots or raw network traces available.
- 52 PHP/JavaScript syntax checks passed. API, manual observations, isolated tests and source findings are distinguished in the subtask reports. Browser automation was unsuccessful. Four dummy attendance records do not establish representative-load performance.
- S2-15 Figma verification is outstanding with Zaarah where applicable. Regression after fixes remains outstanding. QA sign-off remains pending; Zaarah retains S2-16a approval.

## QA Sign-off
- Status: Pending
- QA: Adam Jattiem (Team 4 QA). Individual tracker assignments apply.
- Tested version: team4 / `bae38aa0e9f33384d082c0bbf7de231b340e905b`
- Date: Pending

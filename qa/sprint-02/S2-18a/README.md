# S2-18a - Export attendance as CSV

[QA home](../../README.md) | [Sprint 2](../README.md) | [Bugs](#linked-bugs) | [Evidence](../S2-17a/evidence/qa-report.md)

## Ticket Information
- Team: 4 QA
- Sprint: 2
- QA: Adam Jattiem (Team 4 QA). Individual tracker assignments apply.
- Tracker ticket owner: U0AR419E203
- Assigned subtask owners: U0ARYBWJ71T, Adam Jattiem (U0ARSDGQPNE), U0AS1PZ4LDQ, U0AR419E203
- Tracker record: Rec0CLMRQMK3Q
- Tracker delivery status: In progress / completed checkbox: false
- QA status: Partial pass

*BACKEND*

## User Story
As an admin, I want to download the attendance I am viewing as a spreadsheet file, so that I can share it, check payroll and keep records.

## Context
This ticket builds the backend of the CSV export using PHP and fputcsv(). It reuses the filter function from S2-17A. The button on the history page is built in S2-18B.

## Dependencies
*Hard Dependencies:*
• *S2-06* – Staff and admin role permissions (requires reusable “admin only” server check).
• *S2-17A* – Attendance history with filters - BACKEND (reuses shared filter query function from S2-17A).
*Blocks:*
• *S2-18B* – Export Attendance Reports as CSV - FRONTEND (requires CSV download endpoint).
• *S2-29* – Security and performance testing (tests CSV export endpoint for formula injection, auth and large export performance).
## Acceptance Criteria

• Only admins can use the export.
• The file contains all records that match the filters.
• Times are in SAST and the columns are in the agreed order.
• The file opens correctly in Excel and special characters in names show properly.
• Cell values cannot run as formulas.
• A 10,000-row export completes without a timeout.
• If no records match, no empty file is downloaded and a message is returned.
• No screen design. The file columns are listed in Tasks.
## Out of Scope
• The Export button and its messages (S2-18B).
• Excel (.xlsx) or PDF reports.
• Scheduled or emailed exports.
## Definition of Done
• The export downloads the correct data for the chosen filters.
• Admin-only access is tested.
• Large export tested.
• Functionality has been tested.
• Code has been reviewed and merged into the agreed branch.
## Figma
Not Applicable

## Subtasks

| ID | Tracker description | Assigned owner | Tracker delivery status | QA status | Report |
|---|---|---|---|---|---|
| ST-01 | Return a clear message when no records match. | U0ARYBWJ71T | Not started / completed checkbox: false | Not Run | [Report](ST-01-return-a-clear-message-when-no-records-match.md) |
| ST-02 | QA tested and approved | Adam Jattiem (U0ARSDGQPNE) | Not started / completed checkbox: false | Not Run | [Report](ST-02-qa-tested-and-approved.md) |
| ST-03 | Restrict the endpoint to admins. | U0ARYBWJ71T | Not started / completed checkbox: false | Pass | [Report](ST-03-restrict-the-endpoint-to-admins.md) |
| ST-04 | Make cells that start with =, +, - or @ safe so they cannot run as formulas. | U0ARYBWJ71T | Not started / completed checkbox: false | Blocked | [Report](ST-04-make-cells-that-start-with-or-safe-so.md) |
| ST-05 | Add a UTF-8 BOM so Excel shows names correctly. | U0AS1PZ4LDQ | Not started / completed checkbox: false | Not Run | [Report](ST-05-add-a-utf-8-bom-so-excel-shows.md) |
| ST-06 | Name the file with the date range, for example: attendance_2026-12-01_to_2026-12-04.csv. | U0AS1PZ4LDQ | Not started / completed checkbox: false | Not Run | [Report](ST-06-name-the-file-with-the-date-range-for.md) |
| ST-07 | Add the columns: Employee ID, Name, Date, Clock-in, Clock-out, Duration (hh:mm). | U0AS1PZ4LDQ | Not started / completed checkbox: false | Not Run | [Report](ST-07-add-the-columns-employee-id-name-date-clock.md) |
| ST-08 | Stream the rows using fputcsv() to php://output with CSV download headers. | U0AR419E203 | Not started / completed checkbox: false | Not Run | [Report](ST-08-stream-the-rows-using-fputcsv-to-php-output.md) |
| ST-09 | Return all records that match the current filters, not only the current page. | U0AR419E203 | Not started / completed checkbox: false | Blocked | [Report](ST-09-return-all-records-that-match-the-current-filters.md) |
| ST-10 | Create the export endpoint that reuses the S2-17A filter function. | U0AR419E203 | Not started / completed checkbox: false | Not Run | [Report](ST-10-create-the-export-endpoint-that-reuses-the-s2.md) |

## Requirements to Clarify
- Filename rules for unfiltered and one-sided date ranges are unspecified.

## Linked Bugs
- [S2-17a BUG-02 - shared filter risk](../S2-17a/bugs/BUG-02.md)

## Testing Summary
- Prepared cases: 10; Pass: 1; Fail: 0; Blocked: 2; Not Run: 7.
- Assessment: Partial pass. Cases are counted once by ticket, subtask and local test ID; added runtime failure cases are included. Partial observations are documented in the subtask histories.
- Tested 4 December 2026 by Adam Jattiem on `team4` commit `bae38aa0e9f33384d082c0bbf7de231b340e905b`. [Audit report](../S2-17a/evidence/qa-report.md) and [grouped results](../S2-17a/evidence/test-results.json); no screenshots or raw network traces available.
- 52 PHP/JavaScript syntax checks passed. API, manual observations, isolated tests and source findings are distinguished in the subtask reports. Browser automation was unsuccessful. Four dummy attendance records do not establish representative-load performance.
- S2-15 Figma verification is outstanding with Zaarah where applicable. Regression after fixes remains outstanding. QA sign-off remains pending; Zaarah retains S2-16a approval.

## QA Sign-off
- Status: Pending
- QA: Adam Jattiem (Team 4 QA). Individual tracker assignments apply.
- Tested version: team4 / `bae38aa0e9f33384d082c0bbf7de231b340e905b`
- Date: Pending

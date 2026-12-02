# S2-18b - Export attendance as CSV

[QA home](../../README.md) | [Sprint 2](../README.md) | [Bugs](bugs/) | [Evidence](evidence/)

## Ticket Information
- Team: 4 QA
- Sprint: 2
- QA: Adam Jattiem (Team 4 QA). Individual tracker assignments apply.
- Tracker ticket owner: U0AR419E203
- Assigned subtask owners: U0ARP9HCB09, U0ASB8657M1, U0AR419E203, Adam Jattiem (U0ARSDGQPNE)
- Tracker record: Rec0CLRP17FNV
- Tracker delivery status: In progress / completed checkbox: false
- QA status: Not Run

*FRONTEND*

## User Story
As an admin, I want to download the attendance I am viewing as a spreadsheet file, so that I can share it, check payroll and keep records.

## Context
This ticket adds the Export CSV button to the attendance history page. It calls the export endpoint built in S2-18A and sends the filters currently applied on the page.

## Dependencies
*Hard Dependencies:*
• *S2-15* – Admin screen designs (dashboard, history, staff, corrections) (requires Export CSV button design on the history screen).
• *S2-17b* – Develop Attendance History Page with Filters - FRONTEND (requires history page and URL filter parameters).
• *S2-18a* – Export Attendance Reports as CSV - BACKEND (requires CSV download endpoint).
*Blocks:*
• *S2-25* – Mobile responsiveness (checks CSV export button sizing/layout at 360px).
• *S2-30* – Cross-browser and mobile testing (tests CSV download button across supported browsers).
• *S2-33 b* – Draft admin guide for managing staff, reading the dashboard, exporting to Google sheets (requires built export UI for screenshots).
## Acceptance Criteria

• The Export CSV button shows for admins on the history page.
• Clicking the button downloads a file that matches the current filters.
• A loading state shows while the file is prepared.
• An empty message shows when no records match.
• An error message shows when the export fails.
• The button cannot be clicked twice in quick succession.
## Out of Scope
• The export logic and file creation (S2-18a).
• Choosing other file formats.
## Definition of Done
• The button works with and without filters.
• Loading, empty and error messages display correctly.
• Functionality has been tested.
• Code has been reviewed and merged into the agreed branch.
## Figma
figma.com/design/…/S1-08?t=…&node-id=0-1

## Subtasks

| ID | Tracker description | Assigned owner | Tracker delivery status | QA status | Report |
|---|---|---|---|---|---|
| ST-01 | Stop the button from being clicked twice while the file is downloading. | U0ARP9HCB09 | Not started / completed checkbox: false | Not Run | [Report](ST-01-stop-the-button-from-being-clicked-twice-while.md) |
| ST-02 | Show a clear error message if the export fails. | U0ARP9HCB09 | Not started / completed checkbox: false | Not Run | [Report](ST-02-show-a-clear-error-message-if-the-export.md) |
| ST-03 | Show a message when no records match. | U0ASB8657M1 | Not started / completed checkbox: false | Not Run | [Report](ST-03-show-a-message-when-no-records-match.md) |
| ST-04 | Show a loading state while the file is being prepared. | U0ASB8657M1 | Not started / completed checkbox: false | Not Run | [Report](ST-04-show-a-loading-state-while-the-file-is.md) |
| ST-05 | Send the current filters from the page URL to the export endpoint. | U0AR419E203 | Not started / completed checkbox: false | Not Run | [Report](ST-05-send-the-current-filters-from-the-page-url.md) |
| ST-06 | Add the Export CSV button to the history page using the S2-15 design. | U0AR419E203 | Not started / completed checkbox: false | Not Run | [Report](ST-06-add-the-export-csv-button-to-the-history.md) |
| ST-07 | QA tested and approved | Adam Jattiem (U0ARSDGQPNE) | Not started / completed checkbox: false | Not Run | [Report](ST-07-qa-tested-and-approved.md) |

## Requirements to Clarify
- Complete Figma reference is missing.

## Linked Bugs
None recorded here.

## Testing Summary
- Prepared: 7
- Not Run: 7
- Executed: 0

## QA Sign-off
- Status: Pending
- QA: Adam Jattiem (Team 4 QA). Individual tracker assignments apply.
- Tested version: Not recorded
- Date: Pending

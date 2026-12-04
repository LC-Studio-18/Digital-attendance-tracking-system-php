# S2-16b / BUG-04 - Previous-day response property mismatch

## Bug Information
- Ticket ID: S2-16b
- Linked subtask / test case: ST-05 / TC-01
- Feedback reference: BUG-04
- Date reported: 4 December 2026 (Africa/Johannesburg; time not recorded)
- Reported by: Adam Jattiem
- Assigned developer: Wendy
- Priority: Not specified
- Severity: Not assessed
- Status: Open

## Environment
- Tested branch: team4
- Commit SHA: bae38aa0e9f33384d082c0bbf7de231b340e905b
- Operating system: Windows; PHP 8.2.12; MySQL 8.0.46; localhost:8000, database port 3307
- Browser / device: Not recorded
- Method: Source confirmed; runtime retest required
- Source location: `frontend/assets/js/dashboard-admin.js:76; backend/api/staff-onsite.php:115` (tested commit)

## Preconditions
- Local dummy data and admin session where applicable; no credentials recorded.

## Steps to Reproduce
1. After restoring the onsite API, display a previous-day open record.

## Expected Result
- A clear previous-day indicator.

## Actual Result
- Source checks previous_day while API emits is_previous_day; visible behavior not independently verified.

## Evidence
- [Sanitised audit report](../../S2-17a/evidence/qa-report.md); [grouped results](../../S2-17a/evidence/test-results.json). These are audit summaries, not raw logs. Screenshots and network traces unavailable.

## Fix and Retest History
- Fix commit, date and retest: Pending.
- Notes: Align the contract and retest with current- and previous-day fixtures.

## Resolution
Awaiting QA verification.

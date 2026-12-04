# S2-16a / BUG-01 - Onsite API returns HTTP 500

## Bug Information
- Ticket ID: S2-16a
- Linked subtask / test case: ST-09 / TC-03
- Feedback reference: BUG-01
- Date reported: 4 December 2026 (Africa/Johannesburg; time not recorded)
- Reported by: Adam Jattiem
- Assigned developer: Elijah
- Priority: High
- Severity: Not assessed
- Status: Open

## Environment
- Tested branch: team4
- Commit SHA: bae38aa0e9f33384d082c0bbf7de231b340e905b
- Operating system: Windows; PHP 8.2.12; MySQL 8.0.46; localhost:8000, database port 3307
- Browser / device: Not recorded
- Method: Runtime API failure and source verification
- Source location: `backend/api/staff-onsite.php:66–67` (tested commit)

## Preconditions
- Local dummy data and admin session where applicable; no credentials recorded.

## Steps to Reproduce
1. As an authenticated admin, GET /backend/api/staff-onsite.php.

## Expected Result
- Valid JSON containing onsite staff.

## Actual Result
- HTTP 500 and generic attendance retrieval error. The query joins a missing departments table and staff.department_id column.

## Evidence
- [Sanitised audit report](../../S2-17a/evidence/qa-report.md); [grouped results](../../S2-17a/evidence/test-results.json). These are audit summaries, not raw logs. Screenshots and network traces unavailable.

## Fix and Retest History
- Fix commit, date and retest: Pending.
- Notes: Retest admin access, onsite accuracy, active/open filtering, time onsite and previous-day records.

## Resolution
Awaiting QA verification.

# S2-17a / BUG-02 - Malformed filters corrupt JSON

## Bug Information
- Ticket ID: S2-17a
- Linked subtask / test case: ST-02 / TC-02
- Feedback reference: BUG-02
- Date reported: 4 December 2026 (Africa/Johannesburg; time not recorded)
- Reported by: Adam Jattiem
- Assigned developer: Khanya G
- Priority: High
- Severity: Not assessed
- Status: Open

## Environment
- Tested branch: team4
- Commit SHA: bae38aa0e9f33384d082c0bbf7de231b340e905b
- Operating system: Windows; PHP 8.2.12; MySQL 8.0.46; localhost:8000, database port 3307
- Browser / device: Not recorded
- Method: Runtime API failure and source verification
- Source location: `backend/services/attendanceHistoryService.php:18–20` (tested commit)

## Preconditions
- Local dummy data and admin session where applicable; no credentials recorded.

## Steps to Reproduce
1. As an authenticated admin, GET /backend/api/admin/attendance-history.php?employee%5B%5D=x.

## Expected Result
- A controlled validation error in valid JSON.

## Actual Result
- HTTP 200 with an array-to-string warning and filesystem path before JSON.

## Evidence
- [Sanitised audit report](../../S2-17a/evidence/qa-report.md); [grouped results](../../S2-17a/evidence/test-results.json). These are audit summaries, not raw logs. Screenshots and network traces unavailable.

## Fix and Retest History
- Fix commit, date and retest: Pending.
- Notes: Validate parameter types before casting or trimming; retest malformed types. CSV shares this function but the malformed CSV request was not executed.

## Resolution
Awaiting QA verification.

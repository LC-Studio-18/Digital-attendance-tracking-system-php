# S2-18b / BUG-07 - CSV export button disabled

## Bug Information
- Ticket ID: S2-18b
- Linked subtask / test case: ST-06 / TC-01
- Feedback reference: BUG-07
- Date reported: 4 December 2026 (Africa/Johannesburg; time not recorded)
- Reported by: Adam Jattiem
- Assigned developer: Zaarah
- Priority: Not specified
- Severity: Not assessed
- Status: Open

## Environment
- Tested branch: team4
- Commit SHA: bae38aa0e9f33384d082c0bbf7de231b340e905b
- Operating system: Windows; PHP 8.2.12; MySQL 8.0.46; localhost:8000, database port 3307
- Browser / device: Not recorded
- Method: Source confirmed; disabled state observed initially before populated records
- Source location: `frontend/pages/admin/history.php:160` (tested commit)

## Preconditions
- Local dummy data and admin session where applicable; no credentials recorded.

## Steps to Reproduce
1. Open admin history and inspect the export button; retest after records exist.

## Expected Result
- Button becomes usable when export is available.

## Actual Result
- Button is rendered disabled without active availability management. The populated-record state was not manually retested.

## Evidence
- [Sanitised audit report](../../S2-17a/evidence/qa-report.md); [grouped results](../../S2-17a/evidence/test-results.json). These are audit summaries, not raw logs. Screenshots and network traces unavailable.

## Fix and Retest History
- Fix commit, date and retest: Pending.
- Notes: Manage availability and retest with empty and populated results.

## Resolution
Awaiting QA verification.

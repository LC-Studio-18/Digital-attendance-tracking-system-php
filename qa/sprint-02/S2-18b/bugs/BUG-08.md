# S2-18b / BUG-08 - Incorrect export button selector

## Bug Information
- Ticket ID: S2-18b
- Linked subtask / test case: ST-05 / TC-01; ST-06 / TC-01
- Feedback reference: BUG-08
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
- Method: Source confirmed; browser retest required
- Source location: `frontend/assets/js/attendance-history.js:52–54` (tested commit)

## Preconditions
- Local dummy data and admin session where applicable; no credentials recorded.

## Steps to Reproduce
1. Inspect the active handler selector and the history button label.

## Expected Result
- Handler attaches to the actual export button.

## Actual Result
- Handler searches for Export CSV text while the actual label is Download attendance records.

## Evidence
- [Sanitised audit report](../../S2-17a/evidence/qa-report.md); [grouped results](../../S2-17a/evidence/test-results.json). These are audit summaries, not raw logs. Screenshots and network traces unavailable.

## Fix and Retest History
- Fix commit, date and retest: Pending.
- Notes: Select by exportBtn ID and retest.

## Resolution
Awaiting QA verification.

# S2-16b / BUG-03 - Broken dashboard navigation

## Bug Information
- Ticket ID: S2-16b
- Linked subtask / test case: ST-10 / TC-02
- Feedback reference: BUG-03
- Date reported: 4 December 2026 (Africa/Johannesburg; time not recorded)
- Reported by: Adam Jattiem
- Assigned developer: Wendy, coordinating with Team 1
- Priority: Not specified
- Severity: Not assessed
- Status: Open

## Environment
- Tested branch: team4
- Commit SHA: bae38aa0e9f33384d082c0bbf7de231b340e905b
- Operating system: Windows; PHP 8.2.12; MySQL 8.0.46; localhost:8000, database port 3307
- Browser / device: Not recorded
- Method: Manual observation, HTTP checks and source verification
- Source location: `frontend/dashboard-admin.php:103,115,601,649` (tested commit)

## Preconditions
- Local dummy data and admin session where applicable; no credentials recorded.

## Steps to Reproduce
1. As an admin, follow Staff Directory and Add Employee from the dashboard.

## Expected Result
- Working staff-management destinations.

## Actual Result
- Both destinations return 404; linked destination files are missing.

## Evidence
- [Sanitised audit report](../../S2-17a/evidence/qa-report.md); [grouped results](../../S2-17a/evidence/test-results.json). These are audit summaries, not raw logs. Screenshots and network traces unavailable.

## Fix and Retest History
- Fix commit, date and retest: Pending.
- Notes: Restore or coordinate destinations and retest both links.

## Resolution
Awaiting QA verification.

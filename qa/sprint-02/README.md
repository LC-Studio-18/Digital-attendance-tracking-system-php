# Sprint 2 - Team 4 QA

[QA home](../README.md)

## Sprint Information
- QA: Adam Jattiem
- Start date: Not recorded
- End date: Not recorded

## Assigned Tickets

| Ticket | Description | QA Status |
|---|---|---|
| [S2-16a](S2-16a/README.md) | Live onsite dashboard — backend | Fail |
| [S2-16b](S2-16b/README.md) | Live onsite dashboard — frontend | Fail |
| [S2-17a](S2-17a/README.md) | Attendance history — backend | Fail |
| [S2-17b](S2-17b/README.md) | Attendance history — frontend | Incomplete |
| [S2-18a](S2-18a/README.md) | CSV export — backend | Partial pass |
| [S2-18b](S2-18b/README.md) | CSV export — frontend | Source-confirmed defects; runtime testing outstanding |
| [S2-30](S2-30/README.md) | Cross-browser and mobile testing | Not Run |
| [S2-32](S2-32/README.md) | Deployment to Xneelo | Not Run |

S2-16a is included for coordination; Zaarah owns its QA approval.

## Testing Summary
| Ticket | Reports | Prepared cases | Pass | Fail | Blocked | Not Run |
|---|---:|---:|---:|---:|---:|---:|
| [S2-30](S2-30/README.md) | 11 | 11 | 0 | 0 | 0 | 11 |
| [S2-32](S2-32/README.md) | 15 | 15 | 0 | 0 | 0 | 15 |
| [S2-16a](S2-16a/README.md) | 9 | 11 | 0 | 2 | 6 | 3 |
| [S2-16b](S2-16b/README.md) | 10 | 11 | 0 | 1 | 8 | 2 |
| [S2-17a](S2-17a/README.md) | 11 | 13 | 5 | 1 | 2 | 5 |
| [S2-17b](S2-17b/README.md) | 12 | 12 | 0 | 0 | 2 | 10 |
| [S2-18a](S2-18a/README.md) | 10 | 10 | 1 | 0 | 2 | 7 |
| [S2-18b](S2-18b/README.md) | 7 | 7 | 0 | 0 | 6 | 1 |
| Total | 85 | 90 | 6 | 4 | 26 | 54 |

Cases are counted by ticket, subtask and test ID once, including three added runtime failure cases. Partial observations do not pass a prepared case whose complete oracle was not exercised. The audit's 28 grouped cases (14 pass, 7 fail, 6 blocked, 1 not run) include general integration checks and are not these prepared-case totals.

Tested by Adam Jattiem on 4 December 2026 (Africa/Johannesburg), team4 commit `bae38aa0e9f33384d082c0bbf7de231b340e905b`. The 52 syntax checks, six filter tests and eleven isolated CSV safety/formatting tests passed; browser automation was unsuccessful. [Sanitised audit report](S2-17a/evidence/qa-report.md) and [grouped results](S2-17a/evidence/test-results.json) are summaries; screenshots and raw network traces are unavailable. History API response times were approximately 6–45 ms with four dummy records; representative-load performance is unverified.

### Cross-team dependencies
- Team 1 authentication, coordinated by Zaarah: incorrect staff login redirect (`backend/api/auth/login.php:35`), absent failed-login feedback (`backend/api/auth/login.php:39–42`), missing admin name (`backend/includes/Staff.php:14`, `backend/api/auth/login.php:31–33`), and logout redirect under the current document root (`backend/includes/session.php:88`). Login/logout behavior was observed; missing name is source-confirmed.
- Database diagnostic test has an incorrect require path (`frontend/tests/test_connection.php:15`); the test failed. Owner unconfirmed.
- `backend/api/test-export-auth.php` was inspected only and raises a test-authentication security concern; it was not executed. Owner unconfirmed.
- S2-15 Figma comparison is outstanding with Zaarah, who also retains final S2-16a QA approval.

### Outstanding work
Adam: browser history filters, pagination and URL persistence; dashboard live data, actual refresh, retry and previous-data preservation after backend fixes; previous-day indicators and time onsite; CSV downloads and feedback; more than 25 records for pagination and export; end-to-end formula protection; inactive, previous-day and corrected fixtures; representative-load performance; regression after fixes. Tracker delivery statuses are independent and unchanged.

## QA Sign-off
- Status: Pending
- Date: Pending

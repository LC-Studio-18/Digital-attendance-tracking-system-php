# ST-03 - Build the filtered and paginated MySQL query using prepared statements (LIMIT and OFFSET).

[Ticket](README.md) | [Sprint 2](../README.md)

## Information
- Ticket ID: S2-17a
- Assigned developer / task owner: U0AS1PZ4LDQ
- Tracker record: Rec0CL8BSP1U7
- Tracker delivery status: Not started / completed checkbox: true
- Current QA status: Blocked

## Objective
Build the filtered and paginated MySQL query using prepared statements (LIMIT and OFFSET).


## Acceptance Criteria
See [ticket acceptance criteria](README.md#acceptance-criteria).

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Seed 26 matching rows and request pages 1 and 2; review parameter binding | 25 newest then one remaining row; values are bound | Blocked |
| TC-02 | Agree dummy dataset size, seed the fixture and time a representative search | Search takes under two seconds | Not Run |

### TC-01
- Preconditions: Record the exact build or artifact and confirm approved environment, access and applicable criteria. Use dummy data only until Zaarah authorises real data.
- Steps: Seed 26 matching rows and request pages 1 and 2; review parameter binding
- Expected result: 25 newest then one remaining row; values are bound

### TC-02
- Preconditions: Record the exact build or artifact and confirm approved environment, access and applicable criteria. Use dummy data only until Zaarah authorises real data.
- Steps: Agree dummy dataset size, seed the fixture and time a representative search
- Expected result: Search takes under two seconds

## Linked Bugs
None recorded.

## Testing History

### 4 December 2026 (Africa/Johannesburg; time not recorded) - Audit mapping
- Tester: Adam Jattiem
- Test case IDs: TC-01, TC-02
- Branch / commit: team4 / `bae38aa0e9f33384d082c0bbf7de231b340e905b`
- Environment: Windows, PHP 8.2.12, MySQL 8.0.46, attendance_db on port 3307, localhost:8000; three dummy staff, four attendance records (three completed eight-hour shifts and one open record).
- Methods: audit API/manual checks, isolated tests and source inspection as described below; browser automation unsuccessful.
- Preconditions: Dummy accounts and fixtures; no credentials recorded.

#### Steps to Reproduce
1. Follow the applicable prepared test steps above; see the linked bug for any additional failure reproduction.

#### Expected Result
- The expected results in the test-case table apply.

#### Actual Result
- Four records were newest first; metadata specifies 25 per page, invalid pages were rejected and beyond-range pages were empty. Prepared statements verified in source. More than 25 records and representative performance remain unverified; observed history responses approximately 6–45 ms for four records.

#### Result
- See the individual statuses in the test-case table. Partial observations do not establish a full prepared-case pass.

#### Bug Reference
- None recorded.

#### Evidence
- [Sanitised audit report](../S2-17a/evidence/qa-report.md); [grouped results](../S2-17a/evidence/test-results.json). No screenshots or raw network traces were obtained; these files are summaries, not raw logs.

#### Notes
- Outstanding steps remain blocked or not run as shown; regression after fixes is required. S2-15 Figma verification belongs to Zaarah where design is involved.


## Discussion
No discussion in export.

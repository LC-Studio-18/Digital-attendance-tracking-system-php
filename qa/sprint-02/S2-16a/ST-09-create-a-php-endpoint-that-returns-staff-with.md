# ST-09 - Create a PHP endpoint that returns staff with an open attendance record (clocked in, not clocked out).

[Ticket](README.md) | [Sprint 2](../README.md)

## Information
- Ticket ID: S2-16a
- Assigned developer / task owner: U0ARYBWJ71T
- Tracker record: Rec0CLRH4RCGZ
- Tracker delivery status: Not started / completed checkbox: true
- Current QA status: Fail

## Objective
Create a PHP endpoint that returns staff with an open attendance record (clocked in, not clocked out).


## Acceptance Criteria
See [ticket acceptance criteria](README.md#acceptance-criteria).

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Seed open and closed shifts and request dashboard data | All and only currently onsite staff are returned | Blocked |
| TC-02 | Agree dummy staff volume, seed the fixture and time the admin request | Response takes under one second | Not Run |
| TC-03 | Request onsite endpoint as admin | Valid onsite staff JSON | Fail |


### TC-01
- Preconditions: Record the exact build or artifact and confirm approved environment, access and applicable criteria. Use dummy data only until Zaarah authorises real data.
- Steps: Seed open and closed shifts and request dashboard data
- Expected result: All and only currently onsite staff are returned

### TC-02
- Preconditions: Record the exact build or artifact and confirm approved environment, access and applicable criteria. Use dummy data only until Zaarah authorises real data.
- Steps: Agree dummy staff volume, seed the fixture and time the admin request
- Expected result: Response takes under one second

## Linked Bugs
[S2-16a BUG-01](bugs/BUG-01.md)

## Testing History

### 4 December 2026 (Africa/Johannesburg; time not recorded) - Audit mapping
- Tester: Adam Jattiem
- Test case IDs: TC-01, TC-02; additional runtime case above
- Branch / commit: team4 / `bae38aa0e9f33384d082c0bbf7de231b340e905b`
- Environment: Windows, PHP 8.2.12, MySQL 8.0.46, attendance_db on port 3307, localhost:8000; three dummy staff, four attendance records (three completed eight-hour shifts and one open record).
- Methods: audit API/manual checks, isolated tests and source inspection as described below; browser automation unsuccessful.
- Preconditions: Dummy accounts and fixtures; no credentials recorded.

#### Steps to Reproduce
1. Follow the applicable prepared test steps above; see the linked bug for any additional failure reproduction.

#### Expected Result
- The expected results in the test-case table apply.

#### Actual Result
- Admin endpoint returned HTTP 500; onsite accuracy and performance at representative load are blocked.

#### Result
- See the individual statuses in the test-case table. Partial observations do not establish a full prepared-case pass.

#### Bug Reference
- [S2-16a BUG-01](bugs/BUG-01.md)

#### Evidence
- [Sanitised audit report](../S2-17a/evidence/qa-report.md); [grouped results](../S2-17a/evidence/test-results.json). No screenshots or raw network traces were obtained; these files are summaries, not raw logs.

#### Notes
- Outstanding steps remain blocked or not run as shown; regression after fixes is required. S2-15 Figma verification belongs to Zaarah where design is involved.


## Discussion
No discussion in export.

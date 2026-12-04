# ST-09 - Show name, employee ID, department ID, clock-in time, time onsite and the total count.

[Ticket](README.md) | [Sprint 2](../README.md)

## Information
- Ticket ID: S2-16b
- Assigned developer / task owner: U0ASB8657M1
- Tracker record: Rec0CLMNN4D5L
- Tracker delivery status: Not started / completed checkbox: true
- Current QA status: Blocked

## Objective
Show name, employee ID, department ID, clock-in time, time onsite and the total count.


## Acceptance Criteria
See [ticket acceptance criteria](README.md#acceptance-criteria).

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Render two staff records and compare fields and total to the agreed contract | Required values and count are shown; confirm department ID contract first | Blocked |

### TC-01
- Preconditions: Record the exact build or artifact and confirm approved environment, access and applicable criteria. Use dummy data only until Zaarah authorises real data.
- Steps: Render two staff records and compare fields and total to the agreed contract
- Expected result: Required values and count are shown; confirm department ID contract first

## Linked Bugs
[S2-16a BUG-01](../S2-16a/bugs/BUG-01.md), [S2-16b BUG-05](bugs/BUG-05.md)

## Testing History

### 4 December 2026 (Africa/Johannesburg; time not recorded) - Audit mapping
- Tester: Adam Jattiem
- Test case IDs: TC-01
- Branch / commit: team4 / `bae38aa0e9f33384d082c0bbf7de231b340e905b`
- Environment: Windows, PHP 8.2.12, MySQL 8.0.46, attendance_db on port 3307, localhost:8000; three dummy staff, four attendance records (three completed eight-hour shifts and one open record).
- Methods: audit API/manual checks, isolated tests and source inspection as described below; browser automation unsuccessful.
- Preconditions: Dummy accounts and fixtures; no credentials recorded.

#### Steps to Reproduce
1. Follow the applicable prepared test steps above; see the linked bug for any additional failure reproduction.

#### Expected Result
- The expected results in the test-case table apply.

#### Actual Result
- No corresponding completed runtime scenario is documented in the audit; execute the prepared steps when dependencies and evidence are available.

#### Result
- See the individual statuses in the test-case table. Partial observations do not establish a full prepared-case pass.

#### Bug Reference
- [S2-16a BUG-01](../S2-16a/bugs/BUG-01.md), [S2-16b BUG-05](bugs/BUG-05.md)

#### Evidence
- [Sanitised audit report](../S2-17a/evidence/qa-report.md); [grouped results](../S2-17a/evidence/test-results.json). No screenshots or raw network traces were obtained; these files are summaries, not raw logs.

#### Notes
- Outstanding steps remain blocked or not run as shown; regression after fixes is required. S2-15 Figma verification belongs to Zaarah where design is involved.


## Discussion
No discussion in export.

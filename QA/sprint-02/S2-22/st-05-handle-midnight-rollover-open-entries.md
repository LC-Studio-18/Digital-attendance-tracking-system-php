
# S2-22 — ST-05: Handle Midnight Rollover and Open Entries

## 1. Information

| Field | Details |
|---|---|
| Project | Digital Attendance Tracking System |
| Organisation | Life Choices Academy |
| Team | Team 3 |
| Sprint | Sprint 2 |
| Parent Ticket | S2-22 — Employee Dashboard Endpoints |
| Subtask | ST-05 — Handle Midnight Rollover and Open Entries |
| QA Engineer | Aviv Arendse |
| Testing Date | 5 December 2026 |
| QA Branch | QA3 |
| Tested QA Baseline | 0ba5530 |
| Testing Environment | Local development environment |
| Testing Type | Backend functional, boundary, database query and source-code testing |
| Testing Method | Manual, automated assertions and static implementation review |
| Subtask Status | Blocked |
| Total Formal Test Cases | 12 |
| Passed | 6 |
| Failed | 0 |
| Blocked | 6 |
| Not Run | 0 |
| Independent Supporting Assertions | 39 |
| Failed Supporting Assertions | 0 |
| New Confirmed Bugs | 0 |

---

## 2. Objective

Verify that the Employee Dashboard correctly calculates attendance durations when attendance records:

- Cross midnight.
- Cross the boundary between two calendar weeks.
- End exactly at midnight.
- End exactly at the beginning of a new week.
- Remain open without a clock-out timestamp.
- Span multiple calendar days.
- Contain future clock-out timestamps.

Additionally, assess whether the dashboard's current attendance status, hours summary, recent attendance records and weekly chart consistently represent attendance data.

Testing must establish whether the implementation handles these scenarios correctly without modifying existing attendance records permanently.

The mathematical correctness of the implementation must be distinguished from the correctness of the underlying attendance business rules.

---

## 3. Acceptance Criteria

### 3.1 Parent Ticket Requirements

The following S2-22 acceptance criteria are relevant to this subtask:

| Reference | Requirement |
|---|---|
| AC-01 | The dashboard returns attendance information belonging only to the authenticated employee. |
| AC-02 | The dashboard returns current attendance status, today's hours, weekly hours and recent attendance records. |
| AC-03 | Open attendance entries and midnight rollover follow the agreed shared attendance rules using South African Standard Time. |

These references represent the acceptance-criteria mapping used in the S2-22 QA assessment.

### 3.2 Derived Technical Expectations

| ID | Expected Behaviour |
|---|---|
| DE-01 | Attendance spanning midnight is allocated to the relevant calendar days. |
| DE-02 | Only attendance falling within the current week contributes to the current weekly total. |
| DE-03 | A shift ending exactly at midnight contributes no hours to the following day. |
| DE-04 | A shift ending exactly at the beginning of a new week contributes no hours to that new week. |
| DE-05 | Completed attendance durations are calculated accurately across multiple dates. |
| DE-06 | Open attendance records are handled consistently according to an approved business rule. |
| DE-07 | Date and time calculations use Africa/Johannesburg or an equivalent UTC+02:00 timezone. |
| DE-08 | The hours summary and weekly chart allocate attendance consistently. |
| DE-09 | Future attendance does not inflate elapsed attendance totals. |
| DE-10 | Testing does not permanently modify existing attendance records. |

### 3.3 Acceptance Criteria Assessment

- [x] Completed overnight attendance allocation verified at query level.
- [x] Completed weekly rollover allocation verified at query level.
- [x] Exact midnight boundary verified.
- [x] Exact weekly boundary verified.
- [x] Completed extended-duration calculation verified.
- [x] South African timezone configuration verified.
- [x] Existing attendance records preserved.
- [ ] Shared forgotten-clock-out policy confirmed.
- [ ] Running open-entry hours policy confirmed.
- [ ] Midnight allocation policy formally confirmed.
- [ ] Monday week-start policy formally confirmed.
- [ ] Complete weekly chart rollover behaviour verified through the endpoint.
- [ ] Future clock-out consistency across the dashboard verified through the endpoint.

Unchecked items represent outstanding requirements or incomplete verification, not necessarily confirmed implementation failures.

### 3.4 Scope of Pass Results

The Pass results in this report establish that the tested implementation behaves according to the derived mathematical expectations.

They do not establish that:

- The client has approved Monday as the beginning of the attendance week.
- The client has approved splitting overnight attendance between calendar days.
- Employees should accumulate unlimited running attendance hours.
- Overlapping attendance records are valid.
- The complete dashboard is ready for production.

---

## 4. Formal Test Cases

Test case identifiers are local to this subtask.

For example, TC-01 represents S2-22 ST-05 TC-01.

| ID | Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-01 | Completed overnight shift | Attendance is allocated across midnight according to elapsed time within each relevant period. | Today's hours were 3 and weekly hours were 12, including the existing baseline. | Pass |
| TC-02 | Completed shift crossing the weekly boundary | Only the current-week portion contributes to weekly hours. | Two additional hours were included in the current week. | Pass |
| TC-03 | Completed shift ending exactly at midnight | No hours are allocated to the following day. | Today's hours remained 0. | Pass |
| TC-04 | Completed shift ending exactly at the weekly boundary | No hours are allocated to the new week. | Weekly hours remained 8. | Pass |
| TC-05 | Current-day open attendance record | Open attendance is handled according to the approved running-hours policy. | Elapsed hours were calculated correctly under the implemented running-hours approach; policy approval is outstanding. | Blocked |
| TC-06 | Previous-day open attendance record | Forgotten clock-outs are handled according to the agreed shared attendance rule. | The existing open record accumulated 84.62 hours at the recorded testing time. The required policy is unconfirmed. | Blocked |
| TC-07 | Completed extended-duration attendance record | The completed duration is calculated accurately across dates. | A 24-hour completed shift contributed 24 additional weekly hours. | Pass |
| TC-08 | Open attendance crossing the weekly boundary | Open attendance is allocated according to the approved open-entry and weekly rollover rules. | The implemented calculation matched the expected arithmetic, but the fixture overlapped an existing record and the policy is unconfirmed. | Blocked |
| TC-09 | South African timezone boundary handling | Attendance calculations use the configured South African calendar boundaries. | PHP, MySQL and the tested query calculations used the expected timezone. | Pass |
| TC-10 | Open-entry status and duration consistency | Status, summary and recent records consistently represent open attendance according to the approved policy. | All eight supporting query assertions passed; the policy and full endpoint consistency remain outstanding. | Blocked |
| TC-11 | Weekly chart midnight allocation | The chart correctly allocates attendance across calendar days and agrees with weekly hours. | Historical open-shift chart allocation was correct. Completed overnight chart allocation was not verified. | Blocked |
| TC-12 | Future clock-out consistency | Elapsed hours remain consistent across the summary, recent records and weekly chart. | Historical summary testing passed, but source review identified a potential chart discrepancy requiring runtime verification. | Blocked |

### 4.1 Status Definitions

| Status | Meaning |
|---|---|
| Pass | The scoped expected behaviour was verified using available evidence. |
| Fail | An executed test produced a confirmed result that contradicted its expected behaviour. |
| Blocked | The test cannot receive a definitive result because a requirement, dependency or verification prerequisite remains unresolved. |
| Not Run | The test has not been executed or assessed. |

Blocked cases in this report may contain successful supporting assertions.

A successful supporting assertion does not automatically resolve a blocked formal test case.

---

## 5. Linked Bugs and Related Findings

### 5.1 New Confirmed Bugs

No new confirmed application bugs were registered during ST-05 testing.

This does not establish that the implementation is defect-free.

Several requirements gaps and potential defects remain outstanding.

### 5.2 Existing S2-22 Bugs

| Bug ID | Description | Relevance |
|---|---|---|
| BUG-S2-22-01 | Database connection failure response did not originally return valid JSON. | The original defect correction has been verified, but authenticated regression and formal closure remain outstanding. |
| BUG-S2-22-02 | Invalid numeric session staff identifiers produce HTTP 500 rather than the expected authentication error. | Related endpoint authentication concern. |
| BUG-S2-22-03 | Incomplete session identity validation permits controlled malformed session states to receive dashboard responses. | Related endpoint authentication and account validation concern. |

These bugs were identified during other S2-22 subtask assessments.

They are not counted as new ST-05 bugs.

Their formal status is maintained in their respective bug reports.

### 5.3 ST-05 Findings

The identifiers below are local finding references for this report.

They are not new ticket-level bug identifiers.

| Reference | Finding | Classification |
|---|---|---|
| ST05-F01 | Forgotten clock-outs accumulate running attendance hours continuously. | Requirements clarification |
| ST05-F02 | Formal approval of midnight allocation is outstanding. | Requirements clarification |
| ST05-F03 | Formal approval of Monday as the weekly boundary is outstanding. | Requirements clarification |
| ST05-F04 | Overlapping attendance records are summed independently. | Data integrity concern |
| ST05-F05 | The attendance duration helper is not reused by the dashboard query implementation. | Maintainability and test coverage concern |
| ST05-F06 | The developer's midnight test script includes a duplicate scenario and limited automated assertions. | Test coverage weakness |
| ST05-F07 | The weekly chart does not apply the same current-time cap as the hours summary. | Potential defect |

---

## 6. Testing History

| Date | Batch | Activity | Outcome |
|---|---|---|---|
| 2026-12-05 | 15A.1 | Review developer implementation and test history. | Completed |
| 2026-12-05 | 15A.2 | Execute developer midnight test script and review coverage. | Eight successful observations across seven distinct scenarios |
| 2026-12-05 | 15A.3 | Review dashboard endpoint and API documentation. | Calculation logic and outstanding policy questions identified |
| 2026-12-05 | 15A.4 | Inspect original database records and query results. | Baseline established |
| 2026-12-05 | 15A.5 | Define formal test cases and controlled fixtures. | Seven temporary fixtures planned and authorised |
| 2026-12-05 | 15A.6 | Verify database environment and insertion safety. | Passed |
| 2026-12-05 | 15A.7 | Execute seven independent transaction-based fixtures. | 31 supporting assertions passed |
| 2026-12-05 | 15A.8 | Independently verify database restoration. | Original attendance records preserved |
| 2026-12-05 | 15A.9 | Verify existing open-entry query consistency. | Eight supporting assertions passed |
| 2026-12-05 | 15A.10 | Review historical authenticated weekly chart evidence. | Partially verified |
| 2026-12-05 | 15A.11 | Review historical future clock-out evidence and current implementation. | Potential chart discrepancy identified |
| 2026-12-05 | 15A.12 | Assess formal test results and outstanding requirements. | Blocked |
| 2026-12-05 | 15B.1 | Verify QA branch and report history. | Passed |
| 2026-12-05 | 15B.2 | Create ST-05 Markdown report. | Completed |

---

## 7. Testing Environment

### 7.1 Application Environment

| Component | Details |
|---|---|
| Frontend | HTML, CSS and JavaScript |
| Backend | PHP |
| Database | MySQL |
| Database Access | PDO |
| PHP Version | 8.6.0 |
| MySQL Version | 8.0.46 |
| Operating Environment | Windows, UCRT64 terminal |
| Development Server | PHP built-in development server |
| Local Application Address | http://127.0.0.1:8080 |
| Dashboard Endpoint | /backend/api/employee/dashboard.php |
| QA Branch | QA3 |
| QA Baseline | 0ba5530 |

The PHP and MySQL versions were established during the preceding S2-22 testing environment setup.

### 7.2 Database Environment

| Field | Value |
|---|---|
| Database | attendance_db |
| Hostname | avivarendse |
| Port | 3307 |
| Storage Engine | InnoDB |
| MySQL Session Timezone | +02:00 |
| PHP Calculation Timezone | Africa/Johannesburg |
| Original Attendance Record Count | 5 |
| Initial AUTO_INCREMENT | 1020 |
| Final AUTO_INCREMENT | 1027 |

### 7.3 Calendar Boundaries

The controlled fixture tests were executed on Saturday, 5 December 2026.

| Boundary | Timestamp |
|---|---|
| Previous week ends | 2026-11-30 00:00:00 |
| Current week begins | 2026-11-30 00:00:00 |
| Current day begins | 2026-12-05 00:00:00 |
| Next day begins | 2026-12-06 00:00:00 |
| Next week begins | 2026-12-07 00:00:00 |

All timestamps above are expressed in South African Standard Time.

Monday is used because it is the implemented weekly boundary.

Formal business approval of this boundary remains outstanding.

---

## 8. Implementation Files Reviewed

| File | Purpose |
|---|---|
| backend/api/employee/dashboard.php | Employee dashboard HTTP endpoint and weekly chart calculation. |
| backend/includes/dashboard-queries.php | Attendance status, hours summary and recent attendance queries. |
| backend/config/database.php | PDO connection and database timezone configuration. |
| tests/midnight-test.php | Developer attendance duration test script. |

The dashboard API documentation was also reviewed for open-entry, midnight and weekly boundary requirements.

### 8.1 Relevant Implementation History

| Commit | Description |
|---|---|
| 535f1a1 | Add employee dashboard query function structure |
| 4a8ff5e | Complete dashboard attendance query functions and tests |
| 4aae014 | Update recent attendance query for open shifts |
| 5a232c9 | Move dashboard endpoint to api/employee and update paths |
| 6ef8877 | Updated file paths and directories |

The following comparison produced no output during Batch 15A.10:

```bash
git diff 1fc51eb HEAD -- \
    backend/api/employee/dashboard.php \
    backend/includes/dashboard-queries.php
```

This establishes that the compared versions of these two files were identical.

It does not establish that every application dependency, database configuration or authentication component remained unchanged.

---

## 9. Preconditions

### 9.1 Application Preconditions

- PHP is available locally.
- PDO and the MySQL PDO driver are available.
- The local database connection is functional.
- The attendance table exists.
- The dashboard query functions are available.
- The expected South African timezone is configured.
- The original attendance records are available.
- The QA branch is available and the working tree is clean.

### 9.2 Database Modification Preconditions

Before inserting temporary attendance fixtures, QA verified:

- The database was the expected local attendance_db database.
- The database hostname was avivarendse.
- The database port was 3307.
- The MySQL session timezone was +02:00.
- The attendance table used InnoDB.
- The original attendance table contained five records.
- The original record identifiers were 1, 2, 3, 4 and 5.
- Staff 2 existed.
- Staff 2 had an OUT attendance status.
- Staff 2 had zero hours today and eight hours this week.
- No database transaction was already active.
- AUTO_INCREMENT was 1020.
- The testing date was 5 December 2026.

Seven temporary inserts were explicitly authorised for the local testing database.

The expected advancement of the attendance AUTO_INCREMENT counter was also authorised.

No permanent attendance fixture insertion was authorised.

### 9.3 Authentication Preconditions

Normal authenticated endpoint regression requires valid test account credentials and a functioning application login flow.

These prerequisites were not satisfied during the current S2-22 regression assessment.

Previously attempted login credentials were unsuccessful.

The cause of the unsuccessful login has not been established.

Historical controlled authenticated endpoint evidence was therefore reused where relevant.

---

## 10. Original Database Baseline

### 10.1 Staff Records

| Staff ID | Name | Role | Attendance Context |
|---|---|---|---|
| 1 | Test Staff | staff | Completed records and one existing open record |
| 2 | Other Staff | staff | One completed record |
| 3 | Test Manager | manager | No attendance records in the original dataset |

### 10.2 Original Attendance Records

| Record ID | Staff ID | Clock-in | Clock-out |
|---|---|---|---|
| 1 | 1 | 2026-11-29 08:00:00 | 2026-11-29 16:00:00 |
| 2 | 1 | 2026-11-30 08:00:00 | 2026-11-30 17:00:00 |
| 3 | 1 | 2026-12-01 09:00:00 | 2026-12-01 17:00:00 |
| 4 | 1 | 2026-12-02 08:00:00 | NULL |
| 5 | 2 | 2026-12-01 08:00:00 | 2026-12-01 16:00:00 |

All five records had the following original timestamps:

- created_at: 2026-12-02 21:00:33
- updated_at: 2026-12-02 21:00:33

### 10.3 Staff 2 Baseline

Staff 2 was selected for the controlled fixture tests because the employee had a simple existing attendance baseline.

| Field | Value |
|---|---|
| Current Status | OUT |
| Today's Hours | 0 |
| Weekly Hours | 8 |
| Existing Attendance Records | 1 |
| Existing Open Records | 0 |

The existing eight completed hours were included in the expected weekly totals for each fixture.

### 10.4 Existing Staff 1 Open Record

Staff 1 already had an open attendance record beginning on 2 December 2026 at 08:00.

This record was used for read-only testing of:

- Open-entry duration.
- Attendance status.
- Current-day allocation.
- Current-week allocation.
- Recent-record representation.
- Consistency between dashboard query functions.

No additional open record was required for these particular assessments.

---

## 11. Testing Approach

### 11.1 Static Implementation Review

The implementation was reviewed to identify:

- Timezone handling.
- Calendar-day boundaries.
- Calendar-week boundaries.
- Attendance duration calculations.
- Handling of NULL clock-out values.
- Future timestamp handling.
- Query filtering by employee.
- Differences between query functions and endpoint calculations.
- Reuse of shared attendance calculation logic.

### 11.2 Developer Test Execution

The existing developer midnight test script was executed.

Its printed results and implementation were reviewed to determine what the script actually verified.

Successful execution was not treated as proof of complete dashboard correctness.

### 11.3 Controlled Database Fixtures

Seven temporary attendance records were inserted independently.

Each fixture was tested inside its own transaction.

The following sequence was used:

1. Capture the original attendance snapshot.
2. Verify the expected database environment.
3. Verify Staff 2's baseline.
4. Begin a transaction.
5. Insert one temporary attendance record.
6. Execute the dashboard hours summary function.
7. Compare actual and expected values.
8. Verify the temporary record count.
9. Roll back the transaction.
10. Compare the restored attendance snapshot with the original snapshot.
11. Stop further testing if restoration fails.

No fixture transaction was committed.

### 11.4 Independent Restoration Verification

After completing the fixture tests, a fresh PDO connection was used to verify:

- Attendance record count.
- Absence of temporary records.
- Original record identifiers and values.
- Original creation and update timestamps.
- Staff 2's original status and hours.
- AUTO_INCREMENT advancement.
- Absence of an active transaction.

### 11.5 Read-Only Query Consistency Testing

The existing Staff 1 open attendance record was used to compare:

- getStaffCurrentStatus()
- getStaffHoursSummary()
- getRecentAttendanceRecords()

Expected values were independently calculated from the recorded attendance timestamps.

### 11.6 Historical Evidence Reuse

Previously recorded S2-22 test evidence was reviewed for:

- Authenticated weekly chart responses.
- Future clock-in exclusion.
- Future clock-out capping.

Historical evidence was reused to avoid unnecessary database modifications.

It was not represented as newly executed HTTP testing.

### 11.7 Time-Dependent Assertions

Open attendance calculations depend on the current time.

The QA scripts captured timestamps immediately before and after the relevant query calls.

Expected minimum and maximum values were calculated using those timestamps.

This allowed the assertions to account for small execution-time differences and two-decimal-place rounding.

### 11.8 Testing Scope Limitations

The transaction-based fixtures were visible to the PDO connection that inserted them.

They were not committed and therefore were not available to an independent HTTP request using another database connection.

Consequently, these fixtures directly verified the query functions, not the complete dashboard endpoint.

---

## 12. Implementation Review

### 12.1 Attendance Duration Helper

The reviewed attendance duration helper has the following interface:

```php
calculateAttendanceHours(
    DateTimeImmutable $clockIn,
    ?DateTimeImmutable $clockOut = null,
    ?DateTimeImmutable $now = null
): float
```

The helper:

- Uses South African timezone handling.
- Uses the clock-out timestamp when available.
- Uses a supplied current-time value or the actual current time for open attendance.
- Calculates elapsed seconds.
- Converts seconds to hours.
- Rounds the result to two decimal places.
- Rejects negative attendance durations.

The reviewed exception message for reversed timestamps was:

```text
Clock-out time cannot be earlier than clock-in time.
```

### 12.2 Helper Reuse

Repository reference inspection showed that the helper was referenced by its declaration and the developer midnight test script.

The dashboard query implementation performs its own attendance duration calculations.

Therefore, passing tests against the helper do not directly establish that the dashboard query functions or HTTP endpoint produce identical results.

This is a test coverage and maintainability concern.

It is not, by itself, proof of a functional defect.

### 12.3 Hours Summary Function

The reviewed getStaffHoursSummary() implementation:

1. Validates the staff identifier.
2. Establishes the current time using Africa/Johannesburg.
3. Establishes today's midnight boundary.
4. Establishes Monday as the beginning of the current week.
5. Selects attendance records overlapping the current weekly period.
6. Excludes records starting in the future.
7. Uses the current time for NULL clock-out values.
8. Caps future clock-out values at the current time.
9. Calculates the overlap with today's period.
10. Calculates the overlap with the current weekly period.
11. Sums positive elapsed durations.
12. Converts seconds to hours.
13. Rounds the totals to two decimal places.

The relevant current-time cap is:

```php
if ($clockOut > $now) {
    $clockOut = $now;
}
```

### 12.4 Current Attendance Status Function

The reviewed getStaffCurrentStatus() function determines attendance status using the employee's latest attendance record.

An open latest record produces IN.

A completed latest record, or the absence of attendance records, produces OUT.

The interaction between this latest-record approach and overlapping historical open records requires additional business-rule clarification.

### 12.5 Recent Attendance Records Function

The reviewed getRecentAttendanceRecords() function:

- Filters records by staff identifier.
- Orders records by clock-in timestamp.
- Limits the result to ten records.
- Calculates attendance duration.
- Uses the current time for open records.
- Caps future clock-out timestamps at the current time.
- Returns corrected-entry information.

The query uses LEAST() as part of the duration calculation.

The query-level open-record duration is numeric.

The dashboard endpoint separately maps an open record's hours field to NULL.

This distinction was previously assessed during ST-04 testing.

### 12.6 Weekly Chart Calculation

The dashboard endpoint calculates the weekly chart separately from the hours summary function.

It establishes seven calendar-day buckets from Monday through Sunday.

For each relevant attendance record, it calculates the overlap with each daily bucket.

The reviewed upper boundary calculation is:

```php
$to = min($out->getTimestamp(), $dayEnd);
```

For an open attendance record, the endpoint uses the current time as the effective end.

For a completed attendance record containing a future clock-out timestamp, the reviewed chart calculation does not apply the same explicit current-time cap used by the hours summary.

This creates a potential discrepancy between the two calculations.

Runtime verification remains outstanding.

### 12.7 API Documentation Review

The reviewed dashboard documentation identified outstanding decisions concerning:

- Running hours for open attendance records.
- Midnight rollover behaviour.
- Weekly boundary selection.

The documentation did not establish final approval of these rules.

The documentation also contained historical endpoint and response-contract information requiring further review under ST-07.

---

## 13. Developer Test Assessment

### 13.1 Developer Test Script

File:

```text
tests/midnight-test.php
```

Relevant implementation commit:

```text
4a8ff5e
```

PHP syntax checks passed for the reviewed helper, developer test script and dashboard query implementation.

The developer test script completed with exit code 0.

### 13.2 Developer Test Observations

| Observation | Scenario | Observed Result |
|---|---|---|
| 1 | Same-day completed shift | 9 hours |
| 2 | Completed overnight shift | 4 hours |
| 3 | Open shift with a supplied current time | 4.5 hours |
| 4 | Clock-out earlier than clock-in | Expected exception reported |
| 5 | Full-day attendance | 24 hours |
| 6 | Multi-day attendance | 48 hours |
| 7 | Identical clock-in and clock-out | 0 hours |
| 8 | Repeated multi-day attendance scenario | 48 hours |

### 13.3 Developer Test Coverage

The script produced eight successful observations covering seven distinct scenarios.

The repeated 48-hour scenario did not establish additional distinct coverage.

The script primarily printed calculated values.

It did not provide comprehensive automated assertions comparing every printed value against an expected result.

The invalid-duration scenario included an exception-related check, but the script did not establish a comprehensive non-zero failure exit mechanism for all scenarios.

### 13.4 Developer Test Conclusion

The developer script provides useful supporting evidence for the standalone attendance duration helper.

It does not independently verify:

- Database-backed attendance queries.
- Current-day allocation.
- Current-week allocation.
- Weekly chart allocation.
- Employee-specific data filtering.
- Authenticated HTTP responses.
- Forgotten-clock-out business rules.
- Integration with clock-in and clock-out workflows.

The developer observations are therefore counted separately from the independent QA assertions and formal test cases.

---

## 14. Controlled Fixture Design

### 14.1 Fixture Dataset

All seven fixtures used Staff 2.

| Fixture | Clock-in | Clock-out | Scenario |
|---|---|---|---|
| F1 | 2026-12-04 23:00:00 | 2026-12-05 03:00:00 | Completed midnight rollover |
| F2 | 2026-11-29 22:00:00 | 2026-11-30 02:00:00 | Completed weekly rollover |
| F3 | 2026-12-04 22:00:00 | 2026-12-05 00:00:00 | Exact midnight end |
| F4 | 2026-11-29 22:00:00 | 2026-11-30 00:00:00 | Exact weekly boundary end |
| F5 | 2026-12-03 08:00:00 | 2026-12-04 08:00:00 | Completed 24-hour shift |
| F6 | 2026-12-05 08:00:00 | NULL | Current-day open shift |
| F7 | 2026-11-29 23:00:00 | NULL | Open shift crossing the weekly boundary |

### 14.2 Expected Fixture Contributions

The original Staff 2 weekly baseline was eight hours.

| Fixture | Additional Today Hours | Additional Weekly Hours |
|---|---:|---:|
| F1 | 3 | 4 |
| F2 | 0 | 2 |
| F3 | 0 | 2 |
| F4 | 0 | 0 |
| F5 | 0 | 24 |
| F6 | Elapsed time since 08:00 | Elapsed time since 08:00 |
| F7 | Elapsed time since current midnight | Elapsed time since Monday midnight |

### 14.3 Fixture Independence

Each fixture was inserted and rolled back independently.

This prevented one temporary fixture from affecting another temporary fixture's expected totals.

However, F7 overlapped Staff 2's existing completed attendance record.

The F7 expected result deliberately reflected the implemented summation behaviour.

It did not establish that overlapping attendance records are valid or should be counted independently.

### 14.4 Database Constraints

The attendance table included:

- An unsigned auto-increment primary key.
- A foreign key referencing staff.staff_id.
- An index on staff_id and clock_in.
- An index on staff_id and clock_out.
- A check constraint allowing NULL clock-out or clock-out greater than or equal to clock-in.
- InnoDB transaction support.

The reviewed check constraint was:

```sql
CHECK (
    clock_out IS NULL
    OR clock_out >= clock_in
)
```

The displayed attendance table definition did not contain a constraint preventing overlapping attendance intervals.

Other application-level validation and database mechanisms were not comprehensively assessed by this subtask.

---

## 15. Detailed Test Execution

### 15.1 TC-01 — Completed Overnight Shift

| Field | Details |
|---|---|
| Test ID | S2-22 ST-05 TC-01 |
| Fixture | F1 |
| Temporary Record ID | 1020 |
| Testing Method | Transaction-based query testing |
| Status | Pass |

#### Preconditions

- Staff 2 exists.
- Staff 2 has zero hours today.
- Staff 2 has eight hours this week.
- The current day is 5 December 2026.

#### Test Steps

1. Begin a database transaction.
2. Insert a completed attendance record beginning at 23:00 on 4 December.
3. Set its clock-out to 03:00 on 5 December.
4. Execute getStaffHoursSummary() for Staff 2.
5. Compare today's hours against the expected current-day allocation.
6. Compare weekly hours against the expected weekly allocation.
7. Roll back the transaction.
8. Verify the original attendance snapshot.

#### Expected Result

The completed shift lasts four hours.

One hour belongs to 4 December.

Three hours belong to 5 December.

Both dates fall within the current week.

Expected today's hours:

```text
3.00
```

Expected weekly hours:

```text
8 + 4 = 12.00
```

#### Actual Result

```text
F1
Clock-in: 2026-12-04 23:00:00
Clock-out: 2026-12-05 03:00:00
Temporary record ID: 1020
Expected today: 3 to 3
Actual today: 3
Expected week: 12 to 12
Actual week: 12
PASS: F1 today hours
PASS: F1 weekly hours
PASS: F1 temporary record count
PASS: F1 original snapshot restored
```

#### Assessment

The query correctly allocated the completed attendance interval across midnight.

All four fixture assertions passed.

The result verifies the implemented mathematical allocation.

Formal approval of the midnight allocation policy remains outstanding.

---

### 15.2 TC-02 — Completed Weekly Rollover

| Field | Details |
|---|---|
| Test ID | S2-22 ST-05 TC-02 |
| Fixture | F2 |
| Temporary Record ID | 1021 |
| Testing Method | Transaction-based boundary testing |
| Status | Pass |

#### Test Steps

1. Begin a transaction.
2. Insert a completed attendance record beginning on Sunday, 29 November at 22:00.
3. Set its clock-out to Monday, 30 November at 02:00.
4. Execute getStaffHoursSummary() for Staff 2.
5. Verify that the previous-week portion is excluded.
6. Verify that the current-week portion is included.
7. Roll back the transaction.
8. Verify the original attendance snapshot.

#### Expected Result

The completed shift lasts four hours.

Two hours belong to the previous week.

Two hours belong to the current week.

Expected today's hours:

```text
0.00
```

Expected weekly hours:

```text
8 + 2 = 10.00
```

#### Actual Result

```text
F2
Clock-in: 2026-11-29 22:00:00
Clock-out: 2026-11-30 02:00:00
Temporary record ID: 1021
Expected today: 0 to 0
Actual today: 0
Expected week: 10 to 10
Actual week: 10
PASS: F2 today hours
PASS: F2 weekly hours
PASS: F2 temporary record count
PASS: F2 original snapshot restored
```

#### Assessment

The query correctly excluded the previous-week portion and included only the two hours falling within the current week.

All four fixture assertions passed.

The result is conditional on the implemented Monday week-start boundary.

---

### 15.3 TC-03 — Exact Midnight Boundary

| Field | Details |
|---|---|
| Test ID | S2-22 ST-05 TC-03 |
| Fixture | F3 |
| Temporary Record ID | 1022 |
| Testing Method | Transaction-based boundary value testing |
| Status | Pass |

#### Test Steps

1. Begin a transaction.
2. Insert a completed attendance record beginning at 22:00 on 4 December.
3. Set its clock-out to exactly 00:00 on 5 December.
4. Execute getStaffHoursSummary() for Staff 2.
5. Verify that no attendance duration is allocated to 5 December.
6. Verify that both completed hours contribute to the weekly total.
7. Roll back the transaction.
8. Verify the original attendance snapshot.

#### Expected Result

Expected today's hours:

```text
0.00
```

Expected weekly hours:

```text
8 + 2 = 10.00
```

#### Actual Result

```text
F3
Clock-in: 2026-12-04 22:00:00
Clock-out: 2026-12-05 00:00:00
Temporary record ID: 1022
Expected today: 0 to 0
Actual today: 0
Expected week: 10 to 10
Actual week: 10
PASS: F3 today hours
PASS: F3 weekly hours
PASS: F3 temporary record count
PASS: F3 original snapshot restored
```

#### Assessment

The exact midnight boundary did not introduce an additional duration into the following day.

All four fixture assertions passed.

---

### 15.4 TC-04 — Exact Weekly Boundary

| Field | Details |
|---|---|
| Test ID | S2-22 ST-05 TC-04 |
| Fixture | F4 |
| Temporary Record ID | 1023 |
| Testing Method | Transaction-based boundary value testing |
| Status | Pass |

#### Test Steps

1. Begin a transaction.
2. Insert a completed attendance record beginning on Sunday at 22:00.
3. Set its clock-out to exactly Monday at 00:00.
4. Execute getStaffHoursSummary() for Staff 2.
5. Verify that the completed record contributes no hours to the new week.
6. Roll back the transaction.
7. Verify the original attendance snapshot.

#### Expected Result

Expected today's hours:

```text
0.00
```

Expected weekly hours:

```text
8.00
```

#### Actual Result

```text
F4
Clock-in: 2026-11-29 22:00:00
Clock-out: 2026-11-30 00:00:00
Temporary record ID: 1023
Expected today: 0 to 0
Actual today: 0
Expected week: 8 to 8
Actual week: 8
PASS: F4 today hours
PASS: F4 weekly hours
PASS: F4 temporary record count
PASS: F4 original snapshot restored
```

#### Assessment

The completed shift ended exactly at the implemented beginning of the current week.

No attendance duration was incorrectly allocated to the new week.

All four fixture assertions passed.

---

### 15.5 TC-05 — Current-Day Open Attendance

| Field | Details |
|---|---|
| Test ID | S2-22 ST-05 TC-05 |
| Fixture | F6 |
| Temporary Record ID | 1025 |
| Testing Method | Transaction-based time-dependent testing |
| Status | Blocked |

#### Test Steps

1. Begin a transaction.
2. Insert an attendance record beginning on 5 December at 08:00.
3. Leave clock-out as NULL.
4. Capture the current time before executing the query.
5. Execute getStaffHoursSummary() for Staff 2.
6. Capture the current time after executing the query.
7. Calculate the expected elapsed duration range.
8. Compare the returned values against that range.
9. Roll back the transaction.
10. Verify the original attendance snapshot.

#### Expected Result

Under the implemented running-hours approach:

- Today's hours equal the elapsed duration since 08:00.
- Weekly hours equal eight existing hours plus the elapsed duration.

The final business expectation depends on whether running open-entry hours are approved.

#### Actual Result

```text
F6
Clock-in: 2026-12-05 08:00:00
Clock-out: NULL
Temporary record ID: 1025
Expected today: 12.6 to 12.6
Actual today: 12.6
Expected week: 20.6 to 20.6
Actual week: 20.6
PASS: F6 today hours
PASS: F6 weekly hours
PASS: F6 temporary record count
PASS: F6 original snapshot restored
```

#### Assessment

The mathematical running-hours calculation matched the expected values.

All four fixture assertions passed.

The formal test remains Blocked because the approved treatment of current-day open attendance has not been established.

The fixture did not independently verify IN/OUT status during the temporary insertion.

---

### 15.6 TC-06 — Previous-Day Open Attendance

| Field | Details |
|---|---|
| Test ID | S2-22 ST-05 TC-06 |
| Employee | Staff 1 |
| Existing Record ID | 4 |
| Testing Method | Read-only query consistency testing |
| Status | Blocked |

#### Preconditions

Staff 1 has an existing open attendance record beginning on:

```text
2026-12-02 08:00:00
```

The record has no clock-out timestamp.

#### Test Steps

1. Capture the current South African time.
2. Execute getStaffCurrentStatus() for Staff 1.
3. Execute getStaffHoursSummary() for Staff 1.
4. Execute getRecentAttendanceRecords() for Staff 1.
5. Independently calculate the elapsed duration of the open record.
6. Calculate the portion belonging to the current day.
7. Calculate the expected weekly total.
8. Compare the returned values with the independently calculated expectations.

#### Expected Result

The final expected behaviour depends on the agreed forgotten-clock-out policy.

Under the currently implemented running-hours approach:

- Staff 1 remains IN.
- The latest attendance record remains open.
- The duration continues increasing.
- Today's hours include the elapsed portion since midnight.
- Weekly hours include the current-week portion of the open record.

#### Actual Result

Testing timestamp:

```text
2026-12-05 20:37:22 +02:00
```

| Field | Expected Under Implemented Logic | Actual |
|---|---:|---:|
| Current Status | IN | IN |
| Latest Record ID | 4 | 4 |
| Clock-out | NULL | NULL |
| Open Record Duration | 84.62 | 84.62 |
| Today's Hours | 20.62 | 20.62 |
| Weekly Hours | 101.62 | 101.62 |

#### Assessment

The implementation continued accumulating attendance hours across multiple days.

The observed 84.62-hour open attendance duration was mathematically consistent with the stored clock-in timestamp and current time.

However, mathematical correctness does not establish that the resulting attendance duration is acceptable.

The forgotten-clock-out rule must be confirmed before this test can receive a definitive Pass.

No new confirmed bug is registered solely because the implemented behaviour permits a long-running open record.

---

### 15.7 TC-07 — Completed Extended-Duration Attendance

| Field | Details |
|---|---|
| Test ID | S2-22 ST-05 TC-07 |
| Fixture | F5 |
| Temporary Record ID | 1024 |
| Testing Method | Transaction-based duration testing |
| Status | Pass |

#### Test Steps

1. Begin a transaction.
2. Insert a completed attendance record beginning on 3 December at 08:00.
3. Set its clock-out to 4 December at 08:00.
4. Execute getStaffHoursSummary() for Staff 2.
5. Verify that the completed duration is 24 hours within the current week.
6. Verify that no hours are allocated to 5 December.
7. Roll back the transaction.
8. Verify the original attendance snapshot.

#### Expected Result

Expected today's hours:

```text
0.00
```

Expected weekly hours:

```text
8 + 24 = 32.00
```

#### Actual Result

```text
F5
Clock-in: 2026-12-03 08:00:00
Clock-out: 2026-12-04 08:00:00
Temporary record ID: 1024
Expected today: 0 to 0
Actual today: 0
Expected week: 32 to 32
Actual week: 32
PASS: F5 today hours
PASS: F5 weekly hours
PASS: F5 temporary record count
PASS: F5 original snapshot restored
```

#### Assessment

The database-backed query correctly calculated the tested completed 24-hour attendance interval.

All four fixture assertions passed.

The developer helper additionally produced a successful 48-hour duration observation.

The 48-hour helper observation is supporting evidence only.

A separate 48-hour database-backed completed fixture was not executed during this subtask.

---

### 15.8 TC-08 — Open Weekly Rollover

| Field | Details |
|---|---|
| Test ID | S2-22 ST-05 TC-08 |
| Fixture | F7 |
| Temporary Record ID | 1026 |
| Testing Method | Transaction-based time-dependent boundary testing |
| Status | Blocked |

#### Test Steps

1. Begin a transaction.
2. Insert an open attendance record beginning on Sunday, 29 November at 23:00.
3. Leave clock-out as NULL.
4. Capture the current time before executing the query.
5. Execute getStaffHoursSummary() for Staff 2.
6. Capture the current time after executing the query.
7. Calculate the expected current-day overlap.
8. Calculate the expected current-week overlap.
9. Compare the returned values with the implemented arithmetic.
10. Roll back the transaction.
11. Verify the original attendance snapshot.

#### Expected Result

Under the implemented calculation:

- The hour before Monday midnight is excluded from current weekly hours.
- The elapsed duration since Monday midnight is included.
- The elapsed duration since the current day's midnight is included in today's hours.
- The existing eight completed hours are added independently.

The final business expectation depends on the approved open-entry, weekly rollover and overlapping-record rules.

#### Actual Result

```text
F7
Clock-in: 2026-11-29 23:00:00
Clock-out: NULL
Temporary record ID: 1026
Expected today: 20.6 to 20.6
Actual today: 20.6
Expected week: 148.6 to 148.6
Actual week: 148.6
PASS: F7 today hours
PASS: F7 weekly hours
PASS: F7 temporary record count
PASS: F7 original snapshot restored
```

#### Calculation Breakdown

| Component | Hours |
|---|---:|
| Elapsed current-week portion of open record | 140.60 |
| Existing completed attendance | 8.00 |
| Returned weekly total | 148.60 |

#### Overlap Limitation

The temporary open attendance interval overlapped Staff 2's existing completed attendance record on 1 December.

The implementation counted both durations.

The resulting weekly total therefore contains eight hours of overlapping attendance.

The fixture demonstrates summation behaviour rather than deduplicated elapsed attendance.

It does not establish that the returned total is acceptable under the intended business rules.

The fixture also did not independently verify the employee's IN/OUT status while the overlapping record was present.

#### Assessment

All four supporting assertions passed.

The formal test remains Blocked because the relevant attendance policies are unresolved and the fixture contains an overlapping attendance interval.

---

### 15.9 TC-09 — South African Timezone Boundaries

| Field | Details |
|---|---|
| Test ID | S2-22 ST-05 TC-09 |
| Testing Method | Configuration review and boundary testing |
| Status | Pass |

#### Test Steps

1. Inspect the PHP calculation timezone.
2. Inspect the MySQL session timezone.
3. Review the implemented current-day and current-week boundaries.
4. Execute the completed midnight rollover fixture.
5. Execute the completed weekly rollover fixture.
6. Execute the exact midnight and weekly boundary fixtures.
7. Compare the returned values against South African calendar boundaries.

#### Expected Result

The application uses Africa/Johannesburg or equivalent UTC+02:00 calendar boundaries.

Attendance durations are allocated according to those boundaries.

#### Actual Result

| Verification | Observed Result |
|---|---|
| PHP Calculation Timezone | Africa/Johannesburg |
| MySQL Session Timezone | +02:00 |
| Midnight Allocation | Matched expected values |
| Weekly Allocation | Matched expected values |
| Exact Midnight End | Matched expected values |
| Exact Weekly Boundary End | Matched expected values |

#### Assessment

The reviewed configuration and controlled query results were consistent with South African timezone handling.

The Pass is limited to the configured timezone and tested timestamp allocation.

The following were not verified:

- A live application transition through midnight.
- A live application transition through the weekly boundary.
- Behaviour under a different PHP or database timezone.
- Production deployment timezone configuration.
- Timestamp consistency across all clock-in methods.

The midnight and weekly fixture evidence is shared with TC-01 through TC-04.

It is not counted as additional independent fixture execution.

---

### 15.10 TC-10 — Open-Entry Status and Duration Consistency

| Field | Details |
|---|---|
| Test ID | S2-22 ST-05 TC-10 |
| Employee | Staff 1 |
| Existing Record ID | 4 |
| Testing Method | Read-only query consistency testing |
| Status | Blocked |

#### Test Steps

1. Capture the current time.
2. Retrieve Staff 1's attendance status.
3. Retrieve Staff 1's hours summary.
4. Retrieve Staff 1's recent attendance records.
5. Verify that the latest record is the expected open record.
6. Independently calculate its elapsed duration.
7. Independently calculate today's elapsed hours.
8. Independently calculate weekly hours.
9. Verify that Staff 2's status and hours remain unchanged.

#### Expected Result

The query functions consistently represent the existing open attendance record according to the approved attendance policy.

#### Actual Result

```text
Testing time: 2026-12-05 20:37:22 +02:00

Staff 1 status: IN

Hours summary:
Array
(
    [today] => 20.62
    [week] => 101.62
)
```

The latest recent attendance record contained:

| Field | Value |
|---|---|
| record_id | 4 |
| clock_in | 2026-12-02 08:00:00 |
| clock_out | NULL |
| hours | 84.62 |
| is_corrected | false |

The query returned the following attendance records:

| Record ID | Clock-in | Clock-out | Hours | Corrected |
|---|---|---|---:|---|
| 4 | 2026-12-02 08:00:00 | NULL | 84.62 | No |
| 3 | 2026-12-01 09:00:00 | 2026-12-01 17:00:00 | 8 | No |
| 2 | 2026-11-30 08:00:00 | 2026-11-30 17:00:00 | 9 | Yes |
| 1 | 2026-11-29 08:00:00 | 2026-11-29 16:00:00 | 8 | No |

#### Independent Expected Values

```text
Expected open duration: 84.62 to 84.62
Expected today hours: 20.62 to 20.62
Expected weekly hours: 101.62 to 101.62
```

#### Supporting Assertions

```text
PASS: Current status is IN
PASS: Latest record is ID 4
PASS: Latest record has null clock-out
PASS: Open record duration matches elapsed time
PASS: Today hours match elapsed time since midnight
PASS: Weekly hours include 17 completed hours plus open shift
PASS: Staff 2 remains OUT
PASS: Staff 2 hours remain unchanged

Passed assertions: 8
Failed assertions: 0
Exit code: 0
```

#### Assessment

The three query functions consistently represented the existing open attendance record under the implemented running-hours approach.

All eight supporting assertions passed.

The formal test remains Blocked because:

- The forgotten-clock-out policy is unconfirmed.
- The complete endpoint representation was not freshly verified.
- The endpoint maps open-record hours to NULL, whereas the query returns a numeric elapsed duration.
- The interaction between status and overlapping historical open records remains unresolved.

The endpoint's NULL representation is not automatically classified as a defect because it may be an intentional API contract decision.

This execution also supports TC-06.

The eight assertions are counted once.

---

### 15.11 TC-11 — Weekly Chart Midnight Allocation

| Field | Details |
|---|---|
| Test ID | S2-22 ST-05 TC-11 |
| Testing Method | Historical HTTP evidence and source review |
| Status | Blocked |

#### Objective

Verify that the dashboard's weekly chart correctly allocates attendance hours across calendar-day boundaries and remains consistent with the weekly hours summary.

#### Historical Evidence Source

```text
QA/sprint-02/S2-22/st-01-create-base-endpoint.md
```

The historical chart evidence was retrieved using:

```bash
grep -n -A 18 -B 5 '"chart"' \
    QA/sprint-02/S2-22/st-01-create-base-endpoint.md
```

#### Historical Staff 1 Response

The recorded response contained:

```json
{
    "hours": {
        "today": 11.97,
        "week": 68.97
    },
    "days_present": 2,
    "attendance_rate": 50,
    "chart": {
        "labels": [
            "Mon",
            "Tue",
            "Wed",
            "Thu",
            "Fri",
            "Sat",
            "Sun"
        ],
        "hours": [
            9,
            8,
            16,
            24,
            11.97,
            0,
            0
        ]
    }
}
```

This is a relevant response excerpt, not the complete original HTTP response.

#### Staff 1 Expected Allocation

| Day | Expected Hours | Historical API Hours | Assessment |
|---|---:|---:|---|
| Monday | 9 | 9 | Matched |
| Tuesday | 8 | 8 | Matched |
| Wednesday | 16 | 16 | Matched |
| Thursday | 24 | 24 | Matched |
| Friday | 11.97 | 11.97 | Matched |
| Saturday | 0 | 0 | Matched |
| Sunday | 0 | 0 | Matched |

Expected chart total:

```text
9 + 8 + 16 + 24 + 11.97 = 68.97
```

Historical reported weekly hours:

```text
68.97
```

Difference:

```text
0.00
```

#### Historical Staff 2 Response

The recorded response contained:

```json
{
    "hours": {
        "today": 0,
        "week": 8
    },
    "days_present": 1,
    "attendance_rate": 25,
    "chart": {
        "labels": [
            "Mon",
            "Tue",
            "Wed",
            "Thu",
            "Fri",
            "Sat",
            "Sun"
        ],
        "hours": [
            0,
            8,
            0,
            0,
            0,
            0,
            0
        ]
    }
}
```

This is a relevant response excerpt, not the complete original HTTP response.

The historical chart correctly allocated eight hours to Tuesday.

The chart total matched the historical weekly hours summary.

#### Implementation Comparison

The dashboard endpoint and dashboard query files did not differ between the compared historical baseline and the current HEAD.

This supports the continued relevance of the historical calculation evidence.

It does not establish that the current endpoint has been freshly regression-tested.

#### Coverage Assessment

| Requirement | Assessment |
|---|---|
| Seven calendar-day buckets | Verified historically |
| Monday-to-Sunday ordering | Verified historically |
| Open shift crossing midnight | Verified historically |
| Open shift spanning multiple days | Verified historically |
| Chart total matching weekly summary | Verified for the historical responses |
| Completed overnight shift allocation | Not independently verified through HTTP |
| Exact midnight chart boundary | Not independently verified through HTTP |
| Current authenticated regression | Blocked |

#### Assessment

The historical responses provide useful evidence that the chart correctly allocated the existing open attendance record across multiple days.

The controlled completed overnight fixtures were only tested against the hours summary function.

The chart calculation was not executed against those fixtures.

The formal test remains Blocked.

---

### 15.12 TC-12 — Future Clock-Out Consistency

| Field | Details |
|---|---|
| Test ID | S2-22 ST-05 TC-12 |
| Testing Method | Historical query evidence and static implementation review |
| Status | Blocked |

#### Objective

Verify that future clock-out timestamps do not inflate elapsed attendance hours and that the dashboard's calculations remain consistent.

#### Historical Evidence Source

```text
QA/sprint-02/S2-22/st-03-write-today-weekly-hours-query.md
```

Relevant historical tests:

- S2-22 ST-03 TC-08 — Future clock-in timestamp.
- S2-22 ST-03 TC-09 — Future clock-out timestamp.

#### Historical Future Clock-In Fixture

| Field | Value |
|---|---|
| Temporary Record ID | 1017 |
| Staff ID | 2 |
| Clock-in | 2026-12-05 20:58:27 |
| Clock-out | 2026-12-05 21:58:27 |
| Historical Result | Pass |

The historical hours summary test established that the future attendance interval did not contribute to the current totals.

#### Historical Future Clock-Out Fixture

| Field | Value |
|---|---|
| Temporary Record ID | 1018 |
| Staff ID | 2 |
| Clock-in | 2026-12-05 17:58:27 |
| Clock-out | 2026-12-05 19:58:27 |
| Approximate Testing Time | 2026-12-05 18:58:27 |
| Recorded Shift Duration | 2 hours |
| Elapsed Duration at Testing Time | 1 hour |

The historical fixture was tested together with previously inserted ST-03 fixtures.

The observed cumulative results were:

| Field | Expected | Actual |
|---|---:|---:|
| Today's Hours | 3.00 | 3.00 |
| Weekly Hours | 11.00 | 11.00 |

The historical test passed.

The additional contribution from the future clock-out fixture was approximately one elapsed hour rather than its full two-hour recorded interval.

#### Current Implementation Review

The hours summary explicitly caps a future clock-out at the current time:

```php
if ($clockOut > $now) {
    $clockOut = $now;
}
```

The recent attendance query also uses a current-time cap through LEAST().

The chart calculation uses:

```php
$to = min($out->getTimestamp(), $dayEnd);
```

The reviewed chart calculation does not include the same current-time cap for a non-NULL future clock-out.

#### Potential Discrepancy

For the historical future clock-out fixture, the source-derived contributions at the approximate historical testing time would be:

| Calculation | Contribution |
|---|---:|
| Hours Summary | 1 hour |
| Weekly Chart | 2 hours |
| Potential Difference | 1 hour |

These chart values are derived from source inspection.

They are not an observed HTTP response.

#### Suggested Developer Investigation

Consider applying the same current-time upper boundary to the chart calculation:

```php
$to = min(
    $out->getTimestamp(),
    $dayEnd,
    $now->getTimestamp()
);
```

This is a proposed correction requiring developer review.

The developer should also determine whether future completed attendance timestamps are valid application data and whether such records should be rejected before reaching dashboard calculations.

#### Additional Potential Coverage

The chart's weekly selection may also include records starting later within the current week.

The current-time cap should therefore be assessed against both:

- Future clock-out timestamps.
- Future clock-in timestamps.

Neither chart scenario was independently executed during ST-05.

#### Assessment

The hours summary behaviour was verified historically.

The weekly chart discrepancy is supported by source inspection but remains unverified through runtime endpoint testing.

The formal test remains Blocked.

No new confirmed bug has been registered from this evidence alone.

---

## 16. Controlled Fixture Execution Evidence

### 16.1 Fixture Results

| Fixture | Temporary Record ID | Expected Today | Actual Today | Expected Week | Actual Week | Assertions Passed |
|---|---:|---:|---:|---:|---:|---:|
| F1 | 1020 | 3.00 | 3.00 | 12.00 | 12.00 | 4 |
| F2 | 1021 | 0.00 | 0.00 | 10.00 | 10.00 | 4 |
| F3 | 1022 | 0.00 | 0.00 | 10.00 | 10.00 | 4 |
| F4 | 1023 | 0.00 | 0.00 | 8.00 | 8.00 | 4 |
| F5 | 1024 | 0.00 | 0.00 | 32.00 | 32.00 | 4 |
| F6 | 1025 | 12.60 | 12.60 | 20.60 | 20.60 | 4 |
| F7 | 1026 | 20.60 | 20.60 | 148.60 | 148.60 | 4 |

All seven fixtures matched the expected mathematical values.

The F6 and F7 expected values were calculated dynamically at execution time.

### 16.2 Per-Fixture Assertions

Each fixture contained four supporting assertions:

1. Today's hours match the expected value or range.
2. Weekly hours match the expected value or range.
3. The attendance table temporarily contains six records.
4. The original attendance snapshot is restored after rollback.

Total per-fixture assertions:

```text
7 fixtures × 4 assertions = 28 assertions
```

### 16.3 Final Execution Assertions

The controlled fixture script also verified:

```text
PASS: Original attendance snapshot unchanged
PASS: Staff 2 hours restored
PASS: No active transaction
```

Total final assertions:

```text
3
```

### 16.4 Execution Summary

The observed final output was:

```text
Final verification:
PASS: Original attendance snapshot unchanged
PASS: Staff 2 hours restored
PASS: No active transaction
Temporary record IDs: 1020, 1021, 1022, 1023, 1024, 1025, 1026
Passed assertions: 31
Failed assertions: 0
Exit code: 0
## QA3...origin/QA3
```

### 16.5 Assertion Count

```text
28 per-fixture assertions
+ 3 final assertions
= 31 supporting assertions
```

The 31 assertions are not 31 separate formal test cases.

---

## 17. Independent Database Restoration Evidence

### 17.1 Verification Method

A fresh database connection was established after completing the controlled fixture tests.

The verification did not depend on the original fixture transaction connection.

The following metadata query was used after disabling cached information_schema statistics for the session:

```sql
SET SESSION information_schema_stats_expiry = 0;
```

```sql
SELECT ENGINE, AUTO_INCREMENT
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME = 'attendance';
```

The remaining temporary records were checked using:

```sql
SELECT COUNT(*)
FROM attendance
WHERE record_id BETWEEN 1020 AND 1026;
```

The original attendance snapshot was retrieved using:

```sql
SELECT *
FROM attendance
ORDER BY record_id;
```

### 17.2 Restoration Results

| Verification | Expected | Actual | Assessment |
|---|---|---|---|
| Storage Engine | InnoDB | InnoDB | Matched |
| AUTO_INCREMENT | 1027 | 1027 | Matched |
| Attendance Record Count | 5 | 5 | Matched |
| Remaining Temporary Records | 0 | 0 | Matched |
| Original Record IDs | 1–5 | 1–5 | Matched |
| Original Staff IDs | Unchanged | Unchanged | Matched |
| Original Clock-in Values | Unchanged | Unchanged | Matched |
| Original Clock-out Values | Unchanged | Unchanged | Matched |
| Original Creation Timestamps | Unchanged | Unchanged | Matched |
| Original Update Timestamps | Unchanged | Unchanged | Matched |
| Staff 2 Status | OUT | OUT | Matched |
| Staff 2 Today Hours | 0 | 0 | Matched |
| Staff 2 Weekly Hours | 8 | 8 | Matched |
| Active Transaction | No | No | Matched |
| Git Working Tree | Clean | Clean | Matched |

### 17.3 Observed Output Excerpt

```text
Attendance table metadata:
Array
(
    [ENGINE] => InnoDB
    [AUTO_INCREMENT] => 1027
)

Attendance record count: 5

Remaining temporary records: 0
```

The full output also displayed all five original attendance records.

The restored employee baseline was:

```text
Staff 2 status: OUT
Staff 2 hours:
Array
(
    [today] => 0
    [week] => 8
)

Active transaction: No
## QA3...origin/QA3
```

### 17.4 AUTO_INCREMENT Advancement

The initial attendance AUTO_INCREMENT value was:

```text
1020
```

The final value was:

```text
1027
```

The seven temporary inserts consumed record identifiers 1020 through 1026.

Rolling back the transactions removed the temporary records but did not restore the auto-increment counter.

This was an anticipated and authorised database side effect.

No attempt was made to reset the counter.

### 17.5 Restoration Conclusion

All five original attendance records were preserved.

No temporary attendance records remained.

Staff 2's original attendance status and hours were restored.

The only observed persistent change within the inspected attendance table state was the authorised AUTO_INCREMENT advancement.

The verification did not independently establish the complete state of every other database table or possible external side effect.

---

## 18. Additional Observations and Findings

### 18.1 ST05-F01 — Forgotten Clock-Out Policy

#### Observation

The existing Staff 1 attendance record remained open from 2 December at 08:00 until the testing time on 5 December.

The implementation returned:

```text
Open record duration: 84.62 hours
Today's hours: 20.62 hours
Weekly hours: 101.62 hours
```

#### Concern

An employee who forgets to clock out may accumulate attendance hours continuously across nights and multiple calendar days.

This could affect:

- Attendance reporting accuracy.
- Employee dashboard totals.
- Manager reporting.
- Correction workflows.
- Any downstream process relying on recorded attendance duration.

#### Required Clarification

Confirm whether an open attendance record should:

- Continue accumulating hours until manually closed.
- Stop accumulating at midnight.
- Stop accumulating at a configured maximum duration.
- Be flagged as incomplete.
- Require manager correction.
- Be excluded from approved attendance totals until corrected.

These are possible policy options, not approved requirements.

#### Classification

Requirements clarification.

#### Status

Outstanding.

---

### 18.2 ST05-F02 — Midnight Allocation Policy

#### Observation

The implementation divides attendance durations according to the overlap with each calendar day.

The completed overnight fixture produced the expected mathematical result.

#### Concern

The final business rule for overnight attendance has not been formally confirmed.

#### Required Clarification

Confirm whether attendance spanning midnight should:

- Be divided between the two calendar days.
- Be attributed entirely to the clock-in date.
- Follow another agreed attendance allocation rule.

#### Classification

Requirements clarification.

#### Status

Outstanding.

---

### 18.3 ST05-F03 — Weekly Boundary Policy

#### Observation

The implementation uses Monday as the beginning of the current attendance week.

The completed weekly rollover and exact weekly boundary fixtures passed under this assumption.

#### Concern

The Monday week-start rule has not been formally confirmed.

#### Required Clarification

Confirm the official attendance reporting week and ensure the same boundary is used by:

- Employee dashboard.
- Manager dashboard.
- Attendance reports.
- Clock-in and clock-out services.
- Attendance correction workflows.

#### Classification

Requirements clarification.

#### Status

Outstanding.

---

### 18.4 ST05-F04 — Overlapping Attendance Durations

#### Observation

Fixture F7 overlapped Staff 2's existing completed attendance record.

The implementation returned:

```text
140.60 elapsed current-week open hours
+ 8.00 existing completed hours
= 148.60 weekly hours
```

#### Concern

The calculation sums attendance intervals independently.

Overlapping attendance can therefore inflate total hours if such records are permitted to exist.

The latest-record attendance status approach may also represent overlapping historical open records differently from a service that searches for any open attendance record.

That cross-service status behaviour was not independently verified during this fixture.

#### Required Clarification

Confirm whether overlapping attendance intervals:

- Are prohibited.
- Are prevented by clock-in and clock-out validation.
- Can be introduced through attendance correction.
- Must be deduplicated.
- Must be flagged for correction.

#### Classification

Data integrity concern.

#### Status

Outstanding.

#### Limitation

The overlapping record was deliberately introduced through an authorised local database fixture.

The test does not establish that an ordinary application user can create this state through the normal application workflow.

---

### 18.5 ST05-F05 — Attendance Helper Reuse

#### Observation

The standalone attendance duration helper is exercised by the developer midnight test script.

The dashboard query implementation performs separate duration calculations.

#### Concern

Separate implementations can diverge when attendance business rules change.

A successful helper test may not detect a defect in the dashboard query or chart calculation.

#### Suggested Improvement

Review whether shared attendance calculation rules should be centralised.

If separate SQL and PHP calculations are necessary, establish equivalent contract tests covering both implementations.

#### Classification

Maintainability and test coverage concern.

#### Status

Outstanding.

---

### 18.6 ST05-F06 — Developer Test Coverage

#### Observation

The developer midnight test script produced eight successful observations across seven distinct scenarios.

One multi-day scenario was repeated.

The script primarily printed values rather than enforcing expected results through comprehensive assertions.

#### Concern

A calculation could return an incorrect value without necessarily causing the script to exit unsuccessfully.

#### Suggested Improvement

Introduce explicit expected-value assertions.

Include a failure counter and non-zero exit status when an assertion fails.

Add coverage for:

- Exact midnight boundaries.
- Exact weekly boundaries.
- Current-day allocation.
- Current-week allocation.
- Forgotten clock-outs.
- Future timestamps.
- Overlapping attendance.
- Consistency between the dashboard and shared calculation logic.

#### Classification

Test coverage weakness.

#### Status

Outstanding.

---

### 18.7 ST05-F07 — Potential Future-Hours Chart Discrepancy

#### Observation

The hours summary caps future clock-out timestamps at the current time.

The weekly chart does not apply the same explicit upper boundary for completed records.

#### Potential Impact

The weekly chart may display attendance hours that have not yet elapsed.

This could cause the chart total to disagree with the weekly hours summary.

#### Suggested Developer Investigation

Review the chart overlap calculation and apply the approved current-time boundary consistently.

Verify both future clock-in and future clock-out scenarios.

#### Required Runtime Verification

1. Establish an authorised local test environment.
2. Establish a valid authenticated employee session.
3. Introduce a controlled attendance scenario containing a future timestamp.
4. Execute the dashboard endpoint.
5. Compare the weekly summary with the chart.
6. Compare the returned values against independently calculated elapsed hours.
7. Restore the original database state.
8. Record the observed outcome.

Any new database modification requires appropriate authorisation and a suitable restoration plan.

#### Classification

Potential defect.

#### Status

Awaiting runtime verification.

#### Bug Registration Decision

A new formal bug has not been registered.

The current evidence establishes a source-code discrepancy but not a newly observed incorrect HTTP response.

---

## 19. Evidence Register

| Evidence ID | Description | Source |
|---|---|---|
| E-01 | Developer helper and midnight test implementation review | Batch 15A.1 |
| E-02 | Developer midnight test observations and syntax checks | Batch 15A.2 |
| E-03 | Dashboard endpoint and documentation review | Batch 15A.3 |
| E-04 | Original database baseline and attendance query results | Batch 15A.4 |
| E-05 | Controlled fixture design and authorisation | Batch 15A.5 |
| E-06 | Database environment, schema and pre-insertion safety output | Batch 15A.6 |
| E-07 | Seven fixture execution results and 31 supporting assertions | Batch 15A.7 |
| E-08 | Independent database restoration output | Batch 15A.8 |
| E-09 | Existing open-entry consistency output and eight assertions | Batch 15A.9 |
| E-10 | Historical authenticated chart responses | Batch 15A.10 and ST-01 report |
| E-11 | Historical future timestamp query results | Batch 15A.11 and ST-03 report |
| E-12 | Source-code comparison of current-time caps | Batch 15A.11 |
| E-13 | QA branch and report creation verification | Batch 15B.1 and 15B.2 |

### 19.1 Related QA Documentation

```text
QA/sprint-02/S2-22/st-01-create-base-endpoint.md
QA/sprint-02/S2-22/st-02-implement-session-check.md
QA/sprint-02/S2-22/st-03-write-today-weekly-hours-query.md
QA/sprint-02/S2-22/st-04-write-recent-records-query.md
QA/sprint-02/S2-22/st-06-add-corrected-flags.md
QA/sprint-02/S2-22/st-08-write-security-test.md
QA/sprint-02/S2-22/bugs/BUG-S2-22-01.md
QA/sprint-02/S2-22/bugs/BUG-S2-22-02.md
QA/sprint-02/S2-22/bugs/BUG-S2-22-03.md
```

### 19.2 Evidence Integrity

The controlled fixture execution results, independent restoration results and read-only consistency results are based on terminal output supplied during the ST-05 testing session.

Historical HTTP response excerpts were retrieved from existing QA documentation.

The historical response excerpts have not all been independently compared against the complete original raw HTTP transcripts during this subtask.

Historical test scripts and output excerpts in related reports may contain reconstructed presentation or formatting unless explicitly verified as verbatim.

Source-derived predictions are identified as such.

Expected values must not be represented as observed HTTP results.

The evidence register does not imply that separate raw log files or screenshots were created for every evidence item.

---

## 20. Requirements Traceability

### 20.1 Parent Acceptance Criteria

| Acceptance Criterion | Related Test Cases | Assessment |
|---|---|---|
| AC-01 — Employee-specific attendance data | TC-10 | Supporting evidence only; primary verification belongs to ST-02 and ST-08 |
| AC-02 — Status, hours and recent records | TC-01 through TC-12 | Partially verified |
| AC-03 — Shared open-entry and midnight rollover rules | TC-01 through TC-12 | Blocked |

### 20.2 Derived Technical Expectations

| Expectation | Related Test Cases | Assessment |
|---|---|---|
| DE-01 — Midnight allocation | TC-01, TC-03, TC-11 | Query behaviour verified; complete chart coverage outstanding |
| DE-02 — Weekly allocation | TC-02, TC-04, TC-08 | Completed query behaviour verified; open-entry policy outstanding |
| DE-03 — Exact midnight boundary | TC-03 | Pass at query level |
| DE-04 — Exact weekly boundary | TC-04 | Pass at query level |
| DE-05 — Completed duration accuracy | TC-01, TC-07 | Pass for tested intervals |
| DE-06 — Open attendance policy | TC-05, TC-06, TC-08, TC-10 | Blocked |
| DE-07 — South African timezone | TC-09 | Pass within tested local configuration |
| DE-08 — Chart and summary consistency | TC-11, TC-12 | Blocked |
| DE-09 — Future timestamp handling | TC-12 | Summary verified historically; chart verification outstanding |
| DE-10 — Original attendance preservation | TC-01 through TC-08 where fixtures apply | Verified for all seven temporary fixtures |

### 20.3 Fixture Traceability

| Fixture | Primary Test Case | Additional Supporting Coverage |
|---|---|---|
| F1 | TC-01 | TC-09 |
| F2 | TC-02 | TC-09 |
| F3 | TC-03 | TC-09 |
| F4 | TC-04 | TC-09 |
| F5 | TC-07 | Completed duration calculation |
| F6 | TC-05 | Running open-entry arithmetic |
| F7 | TC-08 | Overlapping attendance observation |

### 20.4 Shared Evidence

The following test cases reuse evidence from other executions:

- TC-06 and TC-10 share the existing open-entry consistency execution.
- TC-09 shares completed rollover fixture evidence.
- TC-11 reuses historical ST-01 authenticated chart evidence.
- TC-12 reuses historical ST-03 future timestamp evidence.

Shared evidence is not counted as newly executed independent assertions.

---

## 21. Outstanding Testing and Dependencies

### 21.1 Requirements Clarification

| Requirement | Required Decision | Status |
|---|---|---|
| Current-day open attendance | Confirm whether running hours should be included. | Outstanding |
| Forgotten clock-outs | Confirm how attendance remaining open across days should be handled. | Outstanding |
| Midnight rollover | Confirm the official daily allocation rule. | Outstanding |
| Weekly rollover | Confirm the official beginning of the attendance week. | Outstanding |
| Overlapping attendance | Confirm whether overlaps are prohibited, deduplicated or corrected. | Outstanding |
| Open recent-record hours | Confirm the intended distinction between numeric query duration and NULL API duration. | Outstanding |

### 21.2 Outstanding Runtime Testing

| Scenario | Reason Outstanding |
|---|---|
| Completed overnight shift in the weekly chart | Temporary query fixtures were not visible to a separate HTTP connection. |
| Exact midnight boundary in the weekly chart | Query-level verification does not establish chart behaviour. |
| Future clock-out chart consistency | Potential discrepancy identified through source review. |
| Future clock-in chart consistency | Requires independent endpoint execution. |
| Normal authenticated dashboard regression | Working test credentials and login flow remain unresolved. |
| Live midnight transition | No actual application transition through midnight was observed. |
| Live weekly transition | No actual application transition through the weekly boundary was observed. |
| Cross-service attendance status consistency | Shared open-record status behaviour remains unresolved. |
| Overlapping attendance through application workflows | Direct database fixture does not establish normal application reachability. |
| Production timezone configuration | Deployment environment was not assessed. |

### 21.3 Additional Boundary Coverage

The following scenarios may be considered after the core requirements are confirmed:

- One-second intervals immediately before and after midnight.
- One-second intervals immediately before and after the weekly boundary.
- Fractional overnight durations.
- Completed attendance spanning more than 24 hours at database query level.
- Multiple overlapping open records.
- An older open record followed by a newer completed record.
- Attendance corrections introducing overlapping intervals.
- Chart rounding differences across multiple fractional daily buckets.

These are additional coverage opportunities.

They are not counted as additional formal test cases in the current ST-05 assessment.

### 21.4 Related Dependencies

| Dependency | Relevance |
|---|---|
| S2-03 — MySQL database and attendance tables | Attendance schema, timestamp storage and database constraints. |
| S2-05 — Authentication sessions | Valid authenticated dashboard access. |
| S2-06 — Role and access control | Shared authentication and authorisation behaviour. |
| S2-08 — Clock-in | Creation of attendance records. |
| S2-09 — Clock-out | Completion of attendance records and prevention of forgotten or overlapping states. |
| S2-12B — Live attendance status | Consistent IN/OUT interpretation. |
| S2-20b — Attendance correction API | Correction of incomplete or inaccurate attendance records. |
| S2-23 — Employee dashboard page | Display of attendance hours, chart and open-entry information. |
| S2-24 — Employee dashboard testing | Integration, end-to-end and regression verification. |

### 21.5 Retest Entry Criteria

Outstanding ST-05 scenarios should be retested when:

- The relevant attendance business rules are confirmed.
- Developers communicate the expected open-entry behaviour.
- Valid authenticated test access is available.
- The future-hours chart concern has been investigated.
- Any required implementation changes are available on an agreed testing baseline.
- Additional fixture testing has been appropriately authorised.
- A safe test data and restoration strategy is available.

---

## 22. Test Metrics

### 22.1 Formal Test Case Results

| Metric | Result |
|---|---:|
| Total Formal Test Cases | 12 |
| Passed | 6 |
| Failed | 0 |
| Blocked | 6 |
| Not Run | 0 |
| Definitively Executed Test Cases | 6 |

Definitively executed test cases are calculated as Pass plus Fail.

Blocked cases may contain substantial partial execution evidence but are excluded from this definitive execution metric.

### 22.2 Definitive Execution Rate

Formula:

```text
(Passed + Failed) / Total Test Cases × 100
```

Calculation:

```text
(6 + 0) / 12 × 100 = 50%
```

### 22.3 Executed Test Pass Rate

Formula:

```text
Passed / (Passed + Failed) × 100
```

Calculation:

```text
6 / 6 × 100 = 100%
```

This does not mean that the entire subtask passed.

It means that all formal test cases receiving a definitive executed result passed within their stated scope.

### 22.4 Overall Test Pass Rate

Formula:

```text
Passed / Total Test Cases × 100
```

Calculation:

```text
6 / 12 × 100 = 50%
```

### 22.5 Blocked Test Rate

Formula:

```text
Blocked / Total Test Cases × 100
```

Calculation:

```text
6 / 12 × 100 = 50%
```

### 22.6 Independent Supporting Assertions

| Batch | Passed | Failed |
|---|---:|---:|
| 15A.7 — Controlled fixture execution | 31 | 0 |
| 15A.9 — Existing open-entry consistency | 8 | 0 |
| Total | 39 | 0 |

Supporting assertion pass rate:

```text
39 / 39 × 100 = 100%
```

The independent restoration checks were additionally reviewed but are not included as extra automated assertions in the 39-assertion total.

### 22.7 Developer Test Observations

| Metric | Result |
|---|---:|
| Successful Printed Observations | 8 |
| Distinct Scenarios | 7 |
| Repeated Scenarios | 1 |
| Script Exit Code | 0 |

The developer observations are not added to the independent QA assertion count.

### 22.8 Database Fixture Metrics

| Metric | Result |
|---|---:|
| Temporary Fixtures Planned | 7 |
| Temporary Fixtures Executed | 7 |
| Temporary Fixtures Matching Expected Arithmetic | 7 |
| Temporary Records Remaining | 0 |
| Original Attendance Records Before Testing | 5 |
| Original Attendance Records After Testing | 5 |
| Original Attendance Records Preserved | 5 |
| Initial AUTO_INCREMENT | 1020 |
| Final AUTO_INCREMENT | 1027 |

### 22.9 Defect and Finding Metrics

| Metric | Result |
|---|---:|
| New Confirmed Bugs | 0 |
| Requirements Clarification Findings | 3 |
| Data Integrity Concerns | 1 |
| Maintainability and Coverage Concerns | 1 |
| Developer Test Coverage Weaknesses | 1 |
| Potential Defects Requiring Runtime Verification | 1 |
| Total Local Findings | 7 |

These finding categories correspond to ST05-F01 through ST05-F07.

They must not be interpreted as seven confirmed bugs.

---

## 23. Overall Assessment

### 23.1 Verified Behaviour

The independent QA testing established that the reviewed dashboard hours summary implementation:

- Correctly calculates the tested completed overnight attendance interval.
- Correctly excludes the previous-week portion of the tested completed attendance interval.
- Correctly handles a completed shift ending exactly at midnight.
- Correctly handles a completed shift ending exactly at the implemented weekly boundary.
- Correctly calculates the tested completed 24-hour attendance interval.
- Produces mathematically consistent running-hours calculations for the tested open records.
- Uses the expected South African timezone configuration.
- Produces consistent query-level status and duration results for the existing Staff 1 open record.

All seven controlled fixtures matched their expected mathematical results.

All 39 independent supporting assertions passed.

The original attendance records were preserved.

### 23.2 Unresolved Business Behaviour

The testing did not establish final approval of:

- Running open-entry hours.
- Forgotten clock-out handling.
- Midnight allocation policy.
- Monday week-start policy.
- Overlapping attendance treatment.
- Consistent open-record status across all application services.

The existing 84.62-hour open attendance record demonstrates why these rules must be confirmed.

### 23.3 Unresolved Technical Behaviour

The following technical verification remains outstanding:

- Completed overnight chart allocation.
- Exact chart boundary handling.
- Future clock-in and future clock-out chart consistency.
- Fresh normal authenticated endpoint regression.
- Complete integration with clock-in, clock-out and correction workflows.

The weekly chart's different upper time boundary is a potential defect requiring further investigation.

### 23.4 Quality Gate Decision

The subtask cannot receive full QA approval based on the available evidence.

Successful mathematical calculations do not resolve unconfirmed attendance policies.

Historical endpoint evidence does not replace current authenticated regression testing.

No additional database modifications are necessary to support the current scoped assessment.

Further testing should focus on the unresolved requirements and specific outstanding verification scenarios.

### Final Subtask Status: Blocked

| Final Result | Count |
|---|---:|
| Pass | 6 |
| Fail | 0 |
| Blocked | 6 |
| Not Run | 0 |
| Total | 12 |

The implementation demonstrated correct mathematical behaviour for the tested query scenarios.

The final status remains Blocked because the required shared attendance business rules are unconfirmed and complete endpoint chart verification remains outstanding.

---

## 24. Notes

1. All seven temporary attendance fixtures were executed independently within transactions.

2. No fixture transaction was committed.

3. The temporary attendance record identifiers were 1020 through 1026.

4. The attendance AUTO_INCREMENT counter advanced from 1020 to 1027.

5. This counter advancement was anticipated and authorised.

6. All five original attendance records were independently verified after rollback.

7. The original attendance creation and update timestamps were preserved.

8. The database restoration verification was limited to the inspected attendance table state and employee baseline.

9. The 39 supporting assertions are separate from the 12 formal test cases.

10. The developer's eight successful observations are counted separately from independent QA assertions.

11. The developer test script covers seven distinct scenarios because one multi-day scenario is repeated.

12. Successful standalone helper tests do not establish complete dashboard query or endpoint correctness.

13. F7 deliberately overlapped an existing completed attendance record.

14. The F7 result verifies implemented summation behaviour, not approved overlapping attendance semantics.

15. The temporary fixture tests did not independently verify attendance status during each insertion.

16. The temporary fixtures were not tested through the HTTP endpoint.

17. The historical weekly chart responses were reused as supporting evidence.

18. The historical future timestamp tests were reused as supporting evidence.

19. Historical evidence was not represented as newly executed authenticated regression testing.

20. The future-hours chart concern remains a potential defect rather than a confirmed runtime bug.

21. The six formal Pass results are scoped to the tested implementation behaviour.

22. Formal business approval of midnight and weekly allocation remains outstanding.

23. The forgotten-clock-out policy must be confirmed before blocked open-entry tests can receive definitive approval.

24. Normal authenticated regression remains outstanding because the available login attempt was unsuccessful and its cause has not been established.

25. Only QA may close confirmed bugs after the required retesting and verification.

26. This report does not constitute production deployment approval or final S2-22 sign-off.

27. The remaining S2-22 subtask assessment and consolidated QA summary must be completed separately.

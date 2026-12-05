# S2-22 — ST-03: Write Today and Weekly Hours Query

---

## 1. Information

| Field | Details |
|---|---|
| Project | Digital Attendance Tracking System |
| Team | Team 3 |
| Organisation | Life Choices Academy |
| Sprint | Sprint 2 |
| Parent Ticket | S2-22 — Employee Dashboard Endpoints |
| Subtask | ST-03 — Write Today and Weekly Hours Query |
| Component | Backend |
| Technology | PHP, PDO, MySQL |
| QA Engineer | Aviv Arendse |
| Testing Type | Functional, Database, Boundary, Negative and Regression Testing |
| Primary Testing Date | 5 December 2026 |
| QA Branch | QA3 |
| QA Baseline Commit | 51e23d6 |
| Latest Hours Query Implementation Commit | 4a8ff5e |
| Final QA Status | Blocked |
| Documentation Status | Completed |

The QA baseline commit identifies the repository state used during
the final ST-03 testing round.

The implementation history was inspected separately because the
latest QA commit contains documentation rather than application
source changes.

---

## 2. Objective

Verify that the Employee Dashboard backend correctly calculates
the attendance hours of an individual employee for:

- The current calendar day.
- The current calendar week.

The testing must establish whether the implementation:

- Retrieves attendance records belonging to the requested employee.
- Calculates completed attendance durations correctly.
- Excludes attendance outside the relevant reporting period.
- Handles employees without attendance records.
- Excludes future attendance.
- Prevents future clock-out timestamps from inflating current hours.
- Converts elapsed seconds into decimal hours.
- Rounds attendance hours to two decimal places.
- Returns the expected fields and data types.
- Rejects invalid staff identifiers.
- Uses the correct timezone.

The testing must also distinguish mathematical correctness from
compliance with the approved attendance business rules.

In particular, an attendance record that remains open across
multiple calendar days must not automatically be considered
business-rule compliant simply because its elapsed duration is
calculated correctly.

Detailed overnight shift and midnight rollover verification is
primarily assigned to ST-05.

---

## 3. Acceptance Criteria

### 3.1 Parent ticket requirements

The following S2-22 acceptance criteria are relevant to ST-03.

| Reference | Requirement | ST-03 Relevance |
|---|---|---|
| AC-01 | Return only the authenticated employee's attendance information | Employee-specific query filtering |
| AC-02 | Return today's hours and weekly hours | Primary functional requirement |
| AC-03 | Apply the shared attendance rules for open entries and midnight rollover | Hours calculation and reporting boundaries |

ST-03 verifies the database query and calculation component.

Full session enforcement is assessed under ST-02 and ST-08.

Full Employee Dashboard integration is assessed under S2-24.

### 3.2 Derived test expectations

The following expectations were derived from the parent ticket,
the inspected implementation and the documented API behaviour.

These are QA test expectations rather than separately approved
client acceptance criteria.

| Reference | Expected Behaviour |
|---|---|
| DE-01 | Completed attendance durations are calculated correctly |
| DE-02 | Today's hours include only attendance within the current day |
| DE-03 | Weekly hours include only attendance within the current week |
| DE-04 | Attendance belonging to other employees is excluded |
| DE-05 | Employees without attendance receive zero-hour totals |
| DE-06 | Future clock-in timestamps do not contribute to current totals |
| DE-07 | Future clock-out timestamps are capped at the current time |
| DE-08 | Attendance hours are rounded to two decimal places |
| DE-09 | Non-positive staff identifiers are rejected |
| DE-10 | The returned summary contains today and week as floating-point values |
| DE-11 | Attendance calculations use Africa/Johannesburg time |
| DE-12 | Open attendance entries follow the approved attendance policy |

### 3.3 Requirements requiring confirmation

The following business rules have not been conclusively approved
within the available QA evidence:

1. Whether an attendance entry left open overnight should continue
   accumulating hours indefinitely.

2. Whether forgotten clock-outs should be capped, automatically
   closed, flagged for correction or handled differently.

3. Whether Monday is the formally approved start of the attendance
   reporting week.

The implementation currently starts the reporting week on Monday
and continuously accumulates elapsed time for open attendance
entries.

These implementation decisions must not be treated as proof of
client approval.

---

## 4. Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Staff A hours with an existing open attendance entry | Correct totals according to the approved open-entry policy | Blocked |
| TC-02 | Staff B completed attendance hours | Correct daily and weekly totals | Pass |
| TC-03 | Employee without attendance | Daily and weekly totals equal zero | Pass |
| TC-04 | Completed attendance shift today | Correct duration included in both totals | Pass |
| TC-05 | Completed attendance shift earlier this week | Duration included in weekly hours but excluded from today's hours | Pass |
| TC-06 | Completed attendance shift before this week | Duration excluded from both totals | Pass |
| TC-07 | Employee-specific hours | Attendance belonging to other employees is excluded | Pass |
| TC-08 | Future clock-in timestamp | Future attendance contributes zero hours | Pass |
| TC-09 | Future clock-out timestamp | Attendance duration is capped at the current time | Pass |
| TC-10 | Fractional-hour duration | Correct conversion and rounding to two decimal places | Pass |
| TC-11 | Invalid staff identifier | InvalidArgumentException is thrown | Pass |
| TC-12 | Returned fields and data types | Expected fields are returned as non-negative floating-point values | Pass |

### 4.1 Test identifier convention

The test identifiers in this report are local to ST-03.

For cross-subtask references, use the full identifier.

Example:

S2-22 ST-03 TC-04

### 4.2 Test status definitions

| Status | Meaning |
|---|---|
| Not Run | Test has not been executed or assessed |
| Pass | Observed behaviour satisfies the applicable expected result |
| Fail | Observed behaviour contradicts the applicable expected result |
| Blocked | A dependency or unresolved requirement prevents a definitive assessment |

### 4.3 Evidence reuse

Some test cases are assessed using the same execution evidence.

TC-02, TC-03, TC-05, TC-06 and TC-07 use the existing attendance
fixture inspection performed during Batch 13A.2.

TC-04, TC-08, TC-09 and TC-10 use the controlled transaction-based
testing performed during Batch 13A.6.

TC-11 and TC-12 use the supporting assertions executed during
Batch 13A.3.

These are distinct formal test scenarios but are not necessarily
distinct script executions.

Supporting assertions must not be counted as additional formal
test cases.

---

## 5. Linked Bugs

No new confirmed application bugs were identified during ST-03
testing.

| Bug ID | Description | Status |
|---|---|---|
| None | No new confirmed ST-03 application defects | Not Applicable |

The unresolved forgotten clock-out policy is classified as a
requirements blocker rather than a confirmed application defect.

The implementation cannot be conclusively judged incorrect
against a business rule that has not been established.

---

## 6. Related Bugs

The following existing S2-22 bugs remain relevant to the broader
Employee Dashboard backend.

| Bug ID | Description | Severity | Status |
|---|---|---|---|
| BUG-S2-22-01 | Database connection failure returns a non-JSON response | Medium | Open |
| BUG-S2-22-02 | Non-positive session staff IDs result in HTTP 500 instead of HTTP 401 | Medium | Open |
| BUG-S2-22-03 | Dashboard endpoint accepts incomplete or nonexistent-account sessions | High — provisional | Open |

### 6.1 BUG-S2-22-01

The hours query depends on a functioning database connection.

The previously identified database connection error-handling
defect may prevent the dashboard endpoint from returning its
documented JSON error response.

This defect was not retested during ST-03.

Related report:

[BUG-S2-22-01](bugs/BUG-S2-22-01.md)

### 6.2 BUG-S2-22-02

ST-03 testing confirmed that getStaffHoursSummary correctly
rejects staff identifiers of zero and negative one.

The function throws InvalidArgumentException.

This supports the existing technical analysis that non-positive
staff identifiers should be rejected by the endpoint's session
validation before reaching the attendance query functions.

The successful query-level validation does not establish that
the endpoint defect has been fixed.

Related report:

[BUG-S2-22-02](bugs/BUG-S2-22-02.md)

### 6.3 BUG-S2-22-03

The hours query filters attendance by the supplied staff ID.

It does not independently establish that the caller is
authenticated or that the supplied ID belongs to an active
employee.

Authentication and account validation are responsibilities of
the surrounding endpoint and session enforcement components.

Successful employee-specific query filtering does not close
the existing session validation defect.

Related report:

[BUG-S2-22-03](bugs/BUG-S2-22-03.md)

### 6.4 Bug closure

No existing bugs were closed during ST-03.

All previously reported bugs require their own fix verification
and regression testing before closure.

---

## 7. Related Findings

The finding labels below are local descriptive labels for this
report. They do not create new ticket-level finding identifiers.

### 7.1 Unresolved forgotten clock-out policy

The implementation treats an open attendance record as
continuing until the current time.

The existing Staff A attendance record remained open from
2 December 2026 at 08:00 until the testing performed on
5 December 2026.

The resulting weekly hours included multiple full calendar days
of elapsed time.

Classification:

- Requirements blocker.
- Not a confirmed application bug.
- Related to ST-03 and ST-05.

### 7.2 Reporting week begins on Monday

The implementation calculates the beginning of the week using:

```php
$weekStart = $todayStart->modify('monday this week');
```

The observed calculations were consistent with this rule.

Formal client approval of Monday as the reporting week boundary
remains unconfirmed.

Classification:

- Implemented behaviour.
- Business-rule confirmation outstanding.

### 7.3 Potential overlapping attendance double-counting

The implementation accumulates the duration of each attendance
record independently.

If overlapping attendance records are permitted to exist,
their overlapping durations may be counted more than once.

This observation is based on source inspection.

No overlapping attendance fixtures were inserted during ST-03.

Classification:

- Potential data integrity issue.
- Not runtime-confirmed.
- Not classified as a new bug.

Further assessment should consider whether other application
components prevent overlapping attendance records.

### 7.4 Database metadata caching

The auto-increment counter initially appeared unchanged after
transaction rollback.

Subsequent testing confirmed that cached MySQL table metadata
was responsible for the discrepancy.

Classification:

- Test environment observation.
- Verification procedure improvement.
- Not an application bug.

### 7.5 Unexpected empty untracked files

Three unexpected empty files appeared in the repository during
the testing process.

Their filenames corresponded to numeric values printed by the
hours summary script.

The files were inspected and removed using guarded cleanup
commands.

Accidental Bash output redirection is a plausible explanation,
but the exact cause was not conclusively established.

Classification:

- Local testing environment incident.
- Resolved.
- Not an application bug.

---

## 8. Testing History

### 8.1 Initial testing

Initial hours calculation testing was performed during the
earlier S2-22 backend testing round.

The existing Staff A and Staff B attendance fixtures were
used to assess the hours query.

Initial results:

| Test | Result |
|---|---|
| Staff A hours with an open attendance record | Blocked |
| Staff B completed attendance hours | Pass |

Staff A's result was blocked because the approved handling of
forgotten clock-outs had not been established.

Staff B's completed attendance hours were consistent with the
existing attendance records.

### 8.2 Final testing round

The final ST-03 testing round was performed on 5 December 2026.

| Batch | Activity | Outcome |
|---|---|---|
| 13A.1 | Implementation inspection | Passed |
| 13A.2 | Existing attendance fixture inspection | Passed |
| 13A.3 | Input validation and returned data types | 20 supporting assertions passed |
| 13A.4 | Controlled fixture testing plan | Authorized |
| 13A.5 | Pre-transaction safety verification | Database passed; repository cleanliness failed |
| 13A.5a | Unexpected file inspection | Passed |
| 13A.5b | Guarded file cleanup | Passed |
| 13A.6 | Transaction-based hours calculation testing | 15 supporting assertions passed |
| 13A.7 | Independent database restoration verification | Attendance restored; counter discrepancy identified |
| 13A.8 | Uncached metadata verification | Counter discrepancy resolved |
| 13A.9 | Final QA assessment | Blocked |

### 8.3 Final testing scope

The final testing round covered:

- Existing attendance records.
- Completed attendance durations.
- Daily and weekly totals.
- Employee-specific query filtering.
- Employees without attendance.
- Invalid staff identifiers.
- Returned fields and data types.
- Future clock-in timestamps.
- Future clock-out timestamps.
- Fractional-hour calculations.
- Transaction rollback.
- Independent attendance restoration verification.

### 8.4 Historical evidence handling

Earlier test results are retained as historical evidence.

The final ST-03 assessment primarily relies on the more recent
runtime results obtained during Batches 13A.2, 13A.3 and 13A.6.

Historical and current results are not counted as separate
formal test cases when they verify the same scenario.

---

## 9. Environment

### 9.1 Application environment

| Component | Details |
|---|---|
| Application | Digital Attendance Tracking System |
| Backend Language | PHP |
| Database | MySQL |
| Database Access | PDO |
| PHP Version | 8.6.0 |
| MySQL Version | 8.0.46 |
| Database Name | attendance_db |
| Database Host | Local personal laptop |
| Database Port | 3307 |
| Database Storage Engine | InnoDB |
| Application Timezone | Africa/Johannesburg |
| Database Session Timezone | +02:00 |
| Operating System | Windows |
| Terminal | Git Bash / UCRT64 |
| Testing Environment | Local development |
| QA Branch | QA3 |
| QA Baseline Commit | 51e23d6 |

PHP version information was established during the preceding
local environment setup.

MySQL version 8.0.46 was reconfirmed during Batch 13A.8.

### 9.2 Repository state

The repository was synchronized with origin/QA3 before the
final ST-03 testing round.

Baseline commit:

```text
51e23d6
```

Commit description:

```text
test(S2-22): document ST-04 recent records query QA results
```

The final ST-03 testing commands did not modify application
source files.

### 9.3 Test database

The database used for testing was the QA engineer's local
MySQL database.

The database was not the deployed production database.

Controlled fixture insertion was separately authorized for
ST-03.

The authorization covered:

- Four temporary attendance records.
- Transaction-based insertion.
- Rollback after testing.
- Expected auto-increment counter advancement.

The authorization did not extend to arbitrary database changes
or permanent attendance fixture creation.

### 9.4 Test execution methods

Testing was performed using:

- PHP CLI.
- PHP heredoc scripts executed through Git Bash.
- PDO prepared statements.
- Read-only SQL inspection queries.
- Controlled MySQL transactions.
- Independent expected-value calculations.
- Git repository verification commands.

### 9.5 Environment limitations

The database account does not have unrestricted administrative
permissions.

Earlier testing established that the account has SELECT,
INSERT and UPDATE privileges on the attendance database.

Trigger absence could not be conclusively established.

The attendance table uses InnoDB, supporting transaction-based
rollback for the tested attendance insertions.

Verification of the attendance table does not establish that
every unrelated database table remained unchanged.

---

## 10. Implementation Files

### 10.1 Primary implementation file

```text
backend/includes/dashboard-queries.php
```

Function under test:

```php
getStaffHoursSummary(PDO $pdo, int $staffId): array
```

### 10.2 Database connection dependency

```text
backend/config/database.php
```

The function receives a PDO connection established through the
shared database connection component.

### 10.3 Related endpoint

```text
backend/api/employee/dashboard.php
```

The Employee Dashboard endpoint consumes the hours summary
function.

The endpoint itself is not the primary subject of the
transaction-based ST-03 tests.

### 10.4 Related developer tests

```text
tests/dashboard-queries-test.php
tests/dashboard-live-test.php
```

The developer tests were inspected during preceding S2-22
testing activities.

The mock query test provides limited function invocation and
invalid identifier coverage.

The live database test provides supporting employee-specific
query evidence.

Neither replaces the independent expected-value calculations
performed during ST-03.

### 10.5 Implementation history

The following implementation history was observed during
Batch 13A.1:

```text
4aae014 Update recent attendance query for open shifts
4a8ff5e Complete dashboard attendance query functions and tests
535f1a1 Add employee dashboard query function structure
```

### 10.6 Source syntax verification

Command:

```bash
php -l backend/includes/dashboard-queries.php
```

Observed output:

```text
No syntax errors detected in backend/includes/dashboard-queries.php
```

Syntax validation establishes that PHP can parse the file.

It does not establish that the attendance calculations are
functionally correct.

---

## 11. Preconditions

The following preconditions were established before testing.

| ID | Precondition | Status |
|---|---|---|
| PC-01 | QA3 branch available | Met |
| PC-02 | Local repository synchronized with origin/QA3 | Met |
| PC-03 | PHP CLI available | Met |
| PC-04 | PDO MySQL connection available | Met |
| PC-05 | Local attendance database accessible | Met |
| PC-06 | Hours query function available | Met |
| PC-07 | Existing Staff A and Staff B attendance fixtures available | Met |
| PC-08 | Account without attendance available | Met |
| PC-09 | Database session timezone verified | Met |
| PC-10 | Attendance table uses InnoDB | Met |
| PC-11 | Controlled fixture testing authorized | Met |
| PC-12 | No active transaction before fixture testing | Met |
| PC-13 | Clean working tree before transaction execution | Met |
| PC-14 | Approved forgotten clock-out policy available | Not Met |

PC-13 was initially not met during Batch 13A.5 because of
unexpected empty untracked files.

The files were inspected and safely removed before
transaction-based testing proceeded.

PC-14 remains unresolved.

### 11.1 Existing test accounts

| Staff ID | Test Account | Role | Attendance Records |
|---|---|---|---:|
| 1 | Test Staff | staff | 4 |
| 2 | Other Staff | staff | 1 |
| 3 | Test Manager | manager | 0 |

Staff ID 3 was used solely to verify query behaviour when an
account has no attendance records.

This does not establish that a manager is authorized to use
the Employee Dashboard.

### 11.2 Existing attendance fixtures

| Record ID | Staff ID | Clock In | Clock Out |
|---|---|---|---|
| 1 | 1 | 2026-11-29 08:00:00 | 2026-11-29 16:00:00 |
| 2 | 1 | 2026-11-30 08:00:00 | 2026-11-30 17:00:00 |
| 3 | 1 | 2026-12-01 09:00:00 | 2026-12-01 17:00:00 |
| 4 | 1 | 2026-12-02 08:00:00 | NULL |
| 5 | 2 | 2026-12-01 08:00:00 | 2026-12-01 16:00:00 |

The existing attendance records were preserved throughout
ST-03 testing.

### 11.3 Calculation boundaries

The initial fixture inspection established:

| Boundary | Timestamp |
|---|---|
| Current PHP time | 2026-12-05 18:54:11 +02:00 |
| Database time | 2026-12-05 18:54:11 |
| Start of today | 2026-12-05 00:00:00 |
| Start of current week | 2026-11-30 00:00:00 |

These boundaries were used for the independent calculation
of the existing attendance fixture results.

---

## 12. Testing Approach

### 12.1 Source inspection

The hours calculation implementation was inspected before
additional runtime testing.

The inspection established that the function:

1. Rejects non-positive staff identifiers.
2. Establishes the current time in Africa/Johannesburg.
3. Determines the beginning of the current day.
4. Determines the beginning of the current week.
5. Retrieves attendance records overlapping the current week.
6. Filters attendance by staff ID.
7. Treats open attendance as continuing until the current time.
8. Caps future clock-out timestamps at the current time.
9. Calculates the overlap of each record with today.
10. Calculates the overlap of each record with the current week.
11. Converts accumulated seconds into hours.
12. Rounds the results to two decimal places.

### 12.2 Inspected implementation

The following function was directly observed during
Batch 13A.1:

```php
function getStaffHoursSummary(PDO $pdo, int $staffId): array
{
    if ($staffId <= 0) {
        throw new InvalidArgumentException('Invalid staff ID.');
    }

    $timezone = new DateTimeZone('Africa/Johannesburg');
    $now = new DateTimeImmutable('now', $timezone);

    // Get the beginning of today and the current week.
    $todayStart = $now->setTime(0, 0, 0);
    $weekStart = $todayStart->modify('monday this week');

    // Retrieve attendance records that overlap the current week.
    $sql = "
        SELECT clock_in, clock_out
        FROM attendance
        WHERE staff_id = :staff_id
          AND clock_in < :now_time
          AND (clock_out IS NULL OR clock_out > :week_start)
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'staff_id' => $staffId,
        'now_time' => $now->format('Y-m-d H:i:s'),
        'week_start' => $weekStart->format('Y-m-d H:i:s')
    ]);

    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $todaySeconds = 0;
    $weekSeconds = 0;

    foreach ($records as $record) {
        $clockIn = new DateTimeImmutable(
            $record['clock_in'],
            $timezone
        );

        // An open shift continues up to the current time.
        $clockOut = $record['clock_out'] !== null
            ? new DateTimeImmutable($record['clock_out'], $timezone)
            : $now;

        // Do not count time beyond the current moment.
        if ($clockOut > $now) {
            $clockOut = $now;
        }

        // Calculate the portion of the shift within this week.
        $weekOverlapStart = $clockIn > $weekStart
            ? $clockIn
            : $weekStart;

        $weekOverlapEnd = $clockOut < $now
            ? $clockOut
            : $now;

        if ($weekOverlapEnd > $weekOverlapStart) {
            $weekSeconds +=
                $weekOverlapEnd->getTimestamp()
                - $weekOverlapStart->getTimestamp();
        }

        // Calculate only the portion of the shift within today.
        $todayOverlapStart = $clockIn > $todayStart
            ? $clockIn
            : $todayStart;

        $todayOverlapEnd = $clockOut < $now
            ? $clockOut
            : $now;

        if ($todayOverlapEnd > $todayOverlapStart) {
            $todaySeconds +=
                $todayOverlapEnd->getTimestamp()
                - $todayOverlapStart->getTimestamp();
        }
    }

    return [
        'today' => round($todaySeconds / 3600, 2),
        'week' => round($weekSeconds / 3600, 2)
    ];
}
```

### 12.3 Independent expected-value calculations

Expected attendance totals were calculated independently
using the observed clock-in and clock-out timestamps.

For a completed attendance record:

```text
Duration in seconds = Clock-out timestamp - Clock-in timestamp

Duration in hours = Duration in seconds / 3600
```

For daily and weekly reporting, only the portion of the
attendance interval within the relevant reporting period
should contribute to the total.

The expected results were compared with the actual values
returned by getStaffHoursSummary.

### 12.4 Existing fixture testing

Existing attendance records were used to verify:

- Completed attendance calculations.
- Attendance outside the current reporting week.
- Attendance earlier in the current week.
- Employee-specific filtering.
- Zero-hour results for an account without attendance.
- Current implementation behaviour for an open attendance entry.

### 12.5 Negative testing

Non-positive staff identifiers were supplied directly to
the hours query function.

The following values were tested:

```text
0
-1
```

Both were expected to produce InvalidArgumentException.

This verifies function-level input validation.

It does not verify the HTTP response produced by the
Employee Dashboard endpoint.

### 12.6 Returned data validation

The returned summary was checked for:

- Exact field names.
- Floating-point values.
- Non-negative daily hours.
- Non-negative weekly hours.
- Daily hours not exceeding weekly hours.

These checks were performed for staff IDs 1, 2 and 3.

### 12.7 Controlled transaction-based testing

Additional fixtures were required because the existing
attendance records did not cover all scenarios.

Four temporary records were inserted for Staff B.

Staff B was selected because the employee had no open
attendance records that could interfere with the calculations.

The fixtures were inserted incrementally within a single
database transaction.

The actual query function was executed after each insertion.

The transaction was rolled back after testing.

The original attendance table snapshot was compared with
the post-rollback snapshot.

### 12.8 Time-sensitive calculation verification

The future clock-out scenario depends on the current time.

To avoid false failures caused by script execution delays,
the expected calculation was bounded using timestamps
captured immediately before and after the function call.

The actual result was required to fall within the expected
rounded range.

This was also applied to the fractional-hour scenario because
the future clock-out fixture remained present in the same
transaction.

### 12.9 Database safety procedure

The following safety controls were applied:

- Local database environment verification.
- Database name verification.
- Database hostname verification.
- Database port verification.
- Database session timezone verification.
- InnoDB storage engine verification.
- Existing attendance record count verification.
- Existing attendance record ID verification.
- Staff B baseline verification.
- Active transaction verification.
- Prepared INSERT statement.
- Date boundary guard.
- Transaction rollback in a finally block.
- Post-rollback attendance snapshot comparison.
- Independent restoration verification.

No COMMIT operation was included in the testing script.

### 12.10 Testing boundaries

The transaction-based tests verify the actual PHP query
function against the local MySQL database.

They do not establish:

- Normal login integration.
- HTTP session enforcement.
- Frontend rendering correctness.
- Production deployment correctness.
- Client approval of the attendance business rules.
- Prevention of future timestamps by the clock-in or
  clock-out creation endpoints.

The future timestamp tests deliberately exercise defensive
calculation behaviour using controlled database fixtures.

---

## 13. Test Execution

### 13.1 TC-01 — Staff A hours with an existing open attendance entry

#### Test Information

| Field | Details |
|---|---|
| Test ID | S2-22 ST-03 TC-01 |
| Test Type | Functional / Business Rule |
| Staff ID | 1 |
| Execution Batch | 13A.2 |
| Final Status | Blocked |

#### Preconditions

- Staff A exists.
- Staff A has four attendance records.
- Record 4 has a NULL clock-out timestamp.
- The current day and week boundaries are established.

#### Test Steps

1. Establish the current PHP and MySQL timestamps.
2. Retrieve Staff A's attendance records.
3. Identify records within the current reporting week.
4. Calculate completed attendance durations.
5. Calculate the elapsed duration of the open attendance record
   under the implemented rule.
6. Execute getStaffHoursSummary for staff ID 1.
7. Compare the returned values with the independent calculation.
8. Assess whether the result satisfies the approved attendance
   business rule.

#### Expected Result

The function should return accurate daily and weekly attendance
hours according to the approved handling of open attendance
records.

#### Actual Result

The observed current time was:

```text
2026-12-05 18:54:11 +02:00
```

Completed attendance contributions:

| Record | Date | Duration | Weekly Contribution |
|---|---|---:|---:|
| 1 | 29 November | 8 hours | 0 hours |
| 2 | 30 November | 9 hours | 9 hours |
| 3 | 1 December | 8 hours | 8 hours |

Completed weekly hours:

```text
9 + 8 = 17 hours
```

Open attendance record:

```text
Clock-in: 2026-12-02 08:00:00
Clock-out: NULL
```

Under the implemented continuous elapsed-time rule:

| Day | Open Record Contribution |
|---|---:|
| Wednesday, 2 December | 16 hours |
| Thursday, 3 December | 24 hours |
| Friday, 4 December | 24 hours |
| Saturday, 5 December | Approximately 18.90 hours |

The total elapsed duration of the open attendance record was
82 hours, 54 minutes and 11 seconds.

Converted to decimal hours:

```text
82 + (54 / 60) + (11 / 3600)
= 82.903055...
```

Rounded open attendance hours:

```text
82.90
```

Expected weekly total under the implemented rule:

```text
17 + 82.903055...
= 99.903055...

Rounded result: 99.90
```

Expected daily total:

```text
18 + (54 / 60) + (11 / 3600)
= 18.903055...

Rounded result: 18.90
```

Observed function output:

```text
Actual hours summary:
array (
  'today' => 18.9,
  'week' => 99.9,
)
```

Comparison:

| Metric | Calculated | Actual | Match |
|---|---:|---:|---|
| Today's hours | 18.90 | 18.90 | Yes |
| Weekly hours | 99.90 | 99.90 | Yes |

#### Test Result

Blocked.

The implementation produced mathematically correct totals
under its current continuous elapsed-time rule.

However, the approved forgotten clock-out policy has not
been established.

It cannot be determined whether multiple full calendar days
of elapsed attendance represent acceptable working hours.

#### Notes

This is not classified as a calculation failure.

It is also not classified as a confirmed business-rule pass.

The unresolved requirement prevents final acceptance of
the open-entry calculation.

---

### 13.2 TC-02 — Staff B completed attendance hours

#### Test Information

| Field | Details |
|---|---|
| Test ID | S2-22 ST-03 TC-02 |
| Test Type | Positive Functional |
| Staff ID | 2 |
| Execution Batch | 13A.2 |
| Final Status | Pass |

#### Preconditions

- Staff B exists.
- Staff B has one completed attendance record.
- Staff B has no open attendance records.

#### Test Steps

1. Retrieve attendance records belonging to staff ID 2.
2. Establish the current day and week boundaries.
3. Calculate the duration of the completed attendance record.
4. Determine whether the record falls within today.
5. Determine whether the record falls within the current week.
6. Execute getStaffHoursSummary for staff ID 2.
7. Compare the actual and expected totals.

#### Expected Result

```text
Today's hours: 0.00
Weekly hours: 8.00
```

#### Actual Result

Attendance record:

```text
Record ID: 5
Clock-in: 2026-12-01 08:00:00
Clock-out: 2026-12-01 16:00:00
```

Independent calculation:

```text
16:00 - 08:00 = 8 hours
```

The attendance record falls within the current week but
outside the current calendar day.

Observed output:

```text
Actual hours summary:
array (
  'today' => 0.0,
  'week' => 8.0,
)
```

| Metric | Expected | Actual | Result |
|---|---:|---:|---|
| Today's hours | 0.00 | 0.00 | Pass |
| Weekly hours | 8.00 | 8.00 | Pass |

#### Test Result

Pass.

#### Notes

This reconfirms the historical passing result for Staff B.

---

### 13.3 TC-03 — Employee without attendance

#### Test Information

| Field | Details |
|---|---|
| Test ID | S2-22 ST-03 TC-03 |
| Test Type | Boundary / Functional |
| Staff ID | 3 |
| Execution Batch | 13A.2 |
| Final Status | Pass |

#### Preconditions

- Staff ID 3 exists.
- No attendance records belong to staff ID 3.

#### Test Steps

1. Retrieve attendance records for staff ID 3.
2. Confirm that the result is empty.
3. Execute getStaffHoursSummary for staff ID 3.
4. Verify both returned hour totals.

#### Expected Result

```text
Today's hours: 0.00
Weekly hours: 0.00
```

The function should not return NULL values or throw an
exception solely because attendance records do not exist.

#### Actual Result

```text
Staff ID: 3
Attendance records:
Array
(
)
Actual hours summary:
array (
  'today' => 0.0,
  'week' => 0.0,
)
```

#### Test Result

Pass.

#### Notes

Staff ID 3 is a manager account.

The test verifies the query function's handling of an account
without attendance.

It does not establish Employee Dashboard access authorization
for the manager role.

---

### 13.4 TC-04 — Completed attendance shift today

#### Test Information

| Field | Details |
|---|---|
| Test ID | S2-22 ST-03 TC-04 |
| Test Type | Positive Functional |
| Staff ID | 2 |
| Execution Batch | 13A.6 |
| Temporary Record ID | 1016 |
| Final Status | Pass |

#### Preconditions

- Staff B baseline is 0.00 hours today and 8.00 hours this week.
- Controlled fixture testing is authorized.
- A database transaction is active.
- The temporary fixture does not overlap another Staff B
  attendance interval.

#### Test Steps

1. Verify Staff B's original hours summary.
2. Begin the controlled database transaction.
3. Insert a completed two-hour attendance record for today.
4. Execute getStaffHoursSummary for staff ID 2.
5. Compare the returned daily and weekly totals.

#### Expected Result

The two-hour completed attendance record should contribute
two hours to today's total and two hours to the weekly total.

```text
Expected today: 2.00
Expected week: 10.00
```

#### Actual Result

Temporary fixture:

```text
Temporary record ID: 1016
Clock in: 2026-12-05 12:58:27
Clock out: 2026-12-05 14:58:27
```

Observed output:

```text
TC-04 completed shift today
Expected today: 2
Expected week: 10
Actual summary:
array (
  'today' => 2.0,
  'week' => 10.0,
)
[PASS] TC-04 completed shift today: today's hours
[PASS] TC-04 completed shift today: weekly hours
```

| Metric | Expected | Actual | Result |
|---|---:|---:|---|
| Today's hours | 2.00 | 2.00 | Pass |
| Weekly hours | 10.00 | 10.00 | Pass |

#### Test Result

Pass.

#### Notes

The fixture was subsequently removed through transaction
rollback.

---

### 13.5 TC-05 — Completed attendance shift earlier this week

#### Test Information

| Field | Details |
|---|---|
| Test ID | S2-22 ST-03 TC-05 |
| Test Type | Date Boundary / Functional |
| Staff ID | 2 |
| Execution Batch | 13A.2 |
| Final Status | Pass |

#### Preconditions

- The current week begins on 30 November 2026 according
  to the implementation.
- The current day is 5 December 2026.
- Staff B has a completed attendance record on 1 December.

#### Test Steps

1. Identify Staff B's completed attendance record.
2. Compare its date with the current day.
3. Compare its date with the current week.
4. Calculate the attendance duration.
5. Execute the hours summary function.
6. Verify that the duration contributes only to weekly hours.

#### Expected Result

The eight-hour attendance record should contribute:

```text
Today's hours: 0.00
Weekly hours: 8.00
```

#### Actual Result

```text
array (
  'today' => 0.0,
  'week' => 8.0,
)
```

The completed attendance record was correctly excluded
from today's hours and included in weekly hours.

#### Test Result

Pass.

#### Notes

This test shares runtime evidence with TC-02.

It is retained as a separate formal scenario because it
specifically assesses reporting-period inclusion.

The result is conditional on the implemented Monday-based
reporting week.

---

### 13.6 TC-06 — Completed attendance shift before this week

#### Test Information

| Field | Details |
|---|---|
| Test ID | S2-22 ST-03 TC-06 |
| Test Type | Date Boundary / Functional |
| Staff ID | 1 |
| Execution Batch | 13A.2 |
| Final Status | Pass |

#### Preconditions

- The implemented current week begins on 30 November 2026.
- Staff A has a completed attendance record on 29 November.
- The remaining Staff A attendance contributions can be
  calculated independently.

#### Test Steps

1. Identify Staff A's attendance record from 29 November.
2. Calculate its completed duration.
3. Establish that it falls before the current reporting week.
4. Calculate the expected current-week total without that record.
5. Execute getStaffHoursSummary for staff ID 1.
6. Compare the returned total with the independent calculation.

#### Expected Result

Record 1 must contribute zero hours to the current daily
and weekly totals.

The eight-hour duration must not be added to the current
week.

#### Actual Result

Record 1:

```text
Clock-in: 2026-11-29 08:00:00
Clock-out: 2026-11-29 16:00:00
Duration: 8 hours
```

Expected weekly total excluding record 1:

```text
99.90 hours
```

Hypothetical total if record 1 were incorrectly included:

```text
107.90 hours
```

Observed weekly total:

```text
99.90 hours
```

The observed total matched the calculation excluding the
previous week's attendance record.

#### Test Result

Pass.

#### Notes

This result uses the existing fixture evidence and source
inspection rather than a separate isolated fixture execution.

The calculation uses the implemented continuous elapsed-time
rule for Staff A's open attendance record.

The unresolved open-entry policy does not prevent assessment
of whether the previous week's completed record was excluded.

The formal approval of Monday as the reporting week boundary
remains outstanding.

---

### 13.7 TC-07 — Employee-specific hours

#### Test Information

| Field | Details |
|---|---|
| Test ID | S2-22 ST-03 TC-07 |
| Test Type | Functional / Data Isolation |
| Staff IDs | 1, 2 and 3 |
| Execution Batch | 13A.2 |
| Final Status | Pass |

#### Preconditions

- Staff A and Staff B have different attendance records.
- Staff ID 3 has no attendance records.
- The attendance records can be inspected independently.

#### Test Steps

1. Retrieve attendance records for each staff ID.
2. Establish the expected hours for each account.
3. Execute getStaffHoursSummary for staff ID 1.
4. Execute getStaffHoursSummary for staff ID 2.
5. Execute getStaffHoursSummary for staff ID 3.
6. Compare each result with its corresponding attendance records.
7. Verify that attendance belonging to another employee is not
   included in the observed totals.

#### Expected Result

Each returned summary should reflect only the attendance
records belonging to the supplied staff identifier.

#### Actual Result

| Staff ID | Attendance Records | Today's Hours | Weekly Hours |
|---|---:|---:|---:|
| 1 | 4 | 18.90 | 99.90 |
| 2 | 1 | 0.00 | 8.00 |
| 3 | 0 | 0.00 | 0.00 |

Each observed result was consistent with the attendance
records belonging to that account under the implemented
calculation rules.

The source query also contains the employee-specific filter:

```sql
WHERE staff_id = :staff_id
```

#### Test Result

Pass.

#### Notes

This is query-level data isolation evidence.

It does not establish that an authenticated user cannot
supply another employee's identifier through an insecure
endpoint.

Session-based authorization is assessed separately under
ST-02 and ST-08.

---

### 13.8 TC-08 — Future clock-in timestamp

#### Test Information

| Field | Details |
|---|---|
| Test ID | S2-22 ST-03 TC-08 |
| Test Type | Negative / Boundary |
| Staff ID | 2 |
| Execution Batch | 13A.6 |
| Temporary Record ID | 1017 |
| Final Status | Pass |

#### Preconditions

- The controlled transaction is active.
- The completed two-hour fixture from TC-04 is present.
- Staff B's current totals are 2.00 hours today and
  10.00 hours this week.

#### Test Steps

1. Insert a temporary attendance record whose clock-in
   timestamp is in the future.
2. Ensure its clock-out timestamp is later than its clock-in.
3. Execute getStaffHoursSummary for staff ID 2.
4. Compare the returned totals with the pre-insertion totals.

#### Expected Result

The future attendance record must not contribute to current
daily or weekly attendance hours.

```text
Expected today: 2.00
Expected week: 10.00
```

#### Actual Result

Temporary fixture:

```text
Temporary record ID: 1017
Clock in: 2026-12-05 20:58:27
Clock out: 2026-12-05 21:58:27
```

Observed output:

```text
TC-08 future clock-in
Expected today: 2
Expected week: 10
Actual summary:
array (
  'today' => 2.0,
  'week' => 10.0,
)
[PASS] TC-08 future clock-in: today's hours
[PASS] TC-08 future clock-in: weekly hours
```

#### Test Result

Pass.

#### Notes

The future record did not inflate either attendance total.

This verifies the hours calculation function's defensive
handling of future attendance.

It does not establish that the application should permit
future attendance records to be created through its normal
clock-in functionality.

---

### 13.9 TC-09 — Future clock-out timestamp

#### Test Information

| Field | Details |
|---|---|
| Test ID | S2-22 ST-03 TC-09 |
| Test Type | Boundary / Defensive Calculation |
| Staff ID | 2 |
| Execution Batch | 13A.6 |
| Temporary Record ID | 1018 |
| Final Status | Pass |

#### Preconditions

- The controlled transaction is active.
- The completed two-hour fixture is present.
- The future clock-in fixture is present but contributes
  zero hours.
- Staff B's current totals are 2.00 hours today and
  10.00 hours this week.

#### Test Steps

1. Establish a reference timestamp.
2. Insert an attendance record beginning one hour before
   the reference timestamp.
3. Set the clock-out timestamp one hour after the reference
   timestamp.
4. Capture the current time immediately before executing
   the hours summary function.
5. Execute getStaffHoursSummary.
6. Capture the current time immediately afterward.
7. Calculate the expected rounded range.
8. Verify that the returned values fall within the range.

#### Expected Result

Only elapsed attendance time up to the current moment
should contribute to the totals.

The future portion of the attendance interval must not
be counted.

Expected totals for the observed execution:

```text
Today's hours: 3.00
Weekly hours: 11.00
```

#### Actual Result

Temporary fixture:

```text
Temporary record ID: 1018
Clock in: 2026-12-05 17:58:27
Clock out: 2026-12-05 19:58:27
```

Fixture reference time:

```text
2026-12-05 18:58:27
```

Observed output:

```text
TC-09 future clock-out
Expected today range: 3 to 3
Expected week range: 11 to 11
Actual summary:
array (
  'today' => 3.0,
  'week' => 11.0,
)
[PASS] TC-09 future clock-out: today's hours
[PASS] TC-09 future clock-out: weekly hours
```

| Metric | Expected | Actual | Result |
|---|---:|---:|---|
| Today's hours | 3.00 | 3.00 | Pass |
| Weekly hours | 11.00 | 11.00 | Pass |

#### Test Result

Pass.

#### Notes

The implementation counted approximately one elapsed hour
rather than the entire two-hour attendance interval.

This verifies calculation capping at the current time.

The tested record contains a non-NULL future clock-out.

It is therefore distinct from the unresolved forgotten
clock-out scenario involving a NULL clock-out.

---

### 13.10 TC-10 — Fractional-hour duration

#### Test Information

| Field | Details |
|---|---|
| Test ID | S2-22 ST-03 TC-10 |
| Test Type | Numerical Boundary / Functional |
| Staff ID | 2 |
| Execution Batch | 13A.6 |
| Temporary Record ID | 1019 |
| Final Status | Pass |

#### Preconditions

- The controlled transaction is active.
- The preceding three temporary attendance fixtures are present.
- The expected running contribution of the future clock-out
  fixture can be calculated.

#### Test Steps

1. Insert a completed attendance record with a duration of
   twenty minutes.
2. Ensure that the record does not overlap the other
   Staff B attendance intervals.
3. Convert the completed duration into decimal hours.
4. Calculate the expected cumulative daily and weekly totals.
5. Account for the elapsed duration of the existing future
   clock-out fixture.
6. Execute getStaffHoursSummary.
7. Verify that the returned totals match the expected
   rounded range.

#### Expected Result

Twenty minutes should contribute:

```text
20 / 60 = 0.333333...
```

The cumulative attendance totals should be rounded to two
decimal places.

Expected totals for the observed execution:

```text
Today's hours: 3.33
Weekly hours: 11.33
```

#### Actual Result

Temporary fixture:

```text
Temporary record ID: 1019
Clock in: 2026-12-05 15:58:27
Clock out: 2026-12-05 16:18:27
```

Observed output:

```text
TC-10 fractional-hour duration
Expected today range: 3.33 to 3.33
Expected week range: 11.33 to 11.33
Actual summary:
array (
  'today' => 3.33,
  'week' => 11.33,
)
[PASS] TC-10 fractional-hour duration: today's hours
[PASS] TC-10 fractional-hour duration: weekly hours
```

#### Test Result

Pass.

#### Notes

The function correctly converted the selected fractional
attendance duration and rounded the accumulated totals.

The test does not exhaustively verify every rounding
boundary or distinguish all possible per-record versus
aggregate rounding implementations.

---

### 13.11 TC-11 — Invalid staff identifier

#### Test Information

| Field | Details |
|---|---|
| Test ID | S2-22 ST-03 TC-11 |
| Test Type | Negative / Input Validation |
| Execution Batch | 13A.3 |
| Final Status | Pass |

#### Preconditions

- The hours summary function is available.
- A PDO connection is available.

#### Test Steps

1. Execute getStaffHoursSummary with staff ID 0.
2. Capture the resulting exception.
3. Execute getStaffHoursSummary with staff ID -1.
4. Capture the resulting exception.
5. Verify that both exceptions are InvalidArgumentException.

#### Expected Result

Both invalid identifiers should be rejected.

Expected exception:

```text
InvalidArgumentException
```

Expected exception message:

```text
Invalid staff ID.
```

#### Actual Result

```text
INVALID STAFF ID TESTS
Exception: Invalid staff ID.
[PASS] Staff ID 0 rejected
Exception: Invalid staff ID.
[PASS] Staff ID -1 rejected
```

| Input | Expected | Actual | Result |
|---|---|---|---|
| 0 | InvalidArgumentException | InvalidArgumentException | Pass |
| -1 | InvalidArgumentException | InvalidArgumentException | Pass |

#### Test Result

Pass.

#### Notes

The query function correctly rejects non-positive identifiers.

This supports the technical analysis of BUG-S2-22-02.

It does not close that bug because the endpoint's HTTP
handling of invalid session identifiers was not retested.

---

### 13.12 TC-12 — Returned fields and data types

#### Test Information

| Field | Details |
|---|---|
| Test ID | S2-22 ST-03 TC-12 |
| Test Type | Data Contract / Functional |
| Staff IDs | 1, 2 and 3 |
| Execution Batch | 13A.3 |
| Final Status | Pass |

#### Preconditions

- The hours summary function is available.
- Staff A and Staff B have existing attendance records.
- Staff ID 3 has no attendance records.

#### Test Steps

1. Execute getStaffHoursSummary for staff ID 1.
2. Verify the returned field names.
3. Verify the data type of today's hours.
4. Verify the data type of weekly hours.
5. Verify that both values are non-negative.
6. Verify that today's hours do not exceed weekly hours.
7. Repeat the checks for staff IDs 2 and 3.

#### Expected Result

The returned array should contain exactly:

```text
today
week
```

Both values should be floating-point numbers.

Both values should be non-negative.

Today's hours should not exceed weekly hours because the
current day is contained within the current reporting week.

#### Actual Result

Observed Staff A summary:

```text
array (
  'today' => 18.92,
  'week' => 99.92,
)
```

Observed Staff B summary:

```text
array (
  'today' => 0.0,
  'week' => 8.0,
)
```

Observed Staff ID 3 summary:

```text
array (
  'today' => 0.0,
  'week' => 0.0,
)
```

Supporting assertion results:

| Verification | Staff ID 1 | Staff ID 2 | Staff ID 3 |
|---|---|---|---|
| Expected fields returned | Pass | Pass | Pass |
| Today is a float | Pass | Pass | Pass |
| Week is a float | Pass | Pass | Pass |
| Today is non-negative | Pass | Pass | Pass |
| Week is non-negative | Pass | Pass | Pass |
| Today's hours do not exceed weekly hours | Pass | Pass | Pass |

All eighteen field and value assertions passed.

#### Test Result

Pass.

#### Notes

Staff A's hours increased between Batch 13A.2 and Batch 13A.3
because the open attendance record continued accumulating
elapsed time.

The observed increase is consistent with the implemented
calculation rule.

The successful field and data type checks do not resolve
the outstanding open-entry business requirement.

PHP floating-point values may be serialized as JSON numbers
without visible trailing decimal zeroes.

HTTP response formatting is assessed separately under ST-07.

---

## 14. Additional Observations

### 14.1 Open attendance duration

The existing Staff A open attendance record produced
approximately 99.90 weekly hours during Batch 13A.2.

The value included:

- Seventeen hours from completed attendance records.
- Approximately 82.90 hours from the open attendance record.

The implementation treats the entire elapsed interval as
attendance.

The client must confirm whether this is acceptable.

Potential policy alternatives could include:

- Continuing elapsed-time accumulation.
- Capping attendance at a defined time.
- Automatically closing forgotten attendance entries.
- Flagging the attendance record for correction.

These are possible policy options, not approved requirements
or implemented fixes.

### 14.2 Future timestamp handling

The implementation correctly excluded the tested future
clock-in record.

It also correctly capped the tested future clock-out record
at the current time.

These defensive calculation behaviours passed independently
of the unresolved NULL clock-out policy.

### 14.3 Reporting period consistency

The PHP and MySQL timestamps matched during the initial
fixture inspection.

Both used the expected SAST offset.

This establishes consistency within the tested local
environment.

It does not establish that every attendance creation path
stores timestamps consistently.

### 14.4 Supporting assertions versus formal test cases

Batch 13A.3 produced twenty passing assertions.

Batch 13A.6 produced fifteen passing assertions.

Combined:

```text
20 + 15 = 35 passing supporting assertions
```

The formal test case count remains twelve.

The supporting assertions include baseline verification,
data type checks, individual metric comparisons and
transaction safety checks.

They must not be added to the formal test case count.

### 14.5 Unexpected untracked files

During Batch 13A.5, the repository status contained:

```text
?? 0.0,
?? 18.92,
?? 99.92,
```

All three files were confirmed to be:

- Regular files.
- Empty.
- Untracked.
- Not required application files.

The files were removed using guarded commands.

The repository was clean afterward.

The probable cause is accidental interpretation of pasted
PHP output as Bash output redirection.

The exact cause remains unconfirmed.

No application source changes were identified.

### 14.6 Auto-increment counter discrepancy

The attendance auto-increment counter was 1016 before
transaction-based testing.

Four temporary attendance records were assigned identifiers
1016 through 1019.

The expected post-rollback counter was 1020.

The first independent metadata query returned 1016.

This initially appeared inconsistent with the expected
auto-increment advancement.

Further testing established:

```text
MySQL version: 8.0.46
Metadata cache expiry: 86400
Cached auto-increment: 1016
Uncached auto-increment: 1020
```

The SHOW CREATE TABLE result also reported:

```text
AUTO_INCREMENT=1020
```

The discrepancy was therefore attributable to cached table
metadata rather than a failure of the transaction rollback.

### 14.7 Verification procedure improvement

Future transaction-based testing should disable metadata
statistics caching for the temporary verification connection
before inspecting the auto-increment counter.

```sql
SET SESSION information_schema_stats_expiry = 0;
```

The setting applies to the current database session.

It is not necessary to modify the global database
configuration.

### 14.8 Database restoration scope

The attendance table snapshot matched the original snapshot
after rollback.

A separate connection confirmed that the temporary records
did not persist.

The expected auto-increment advancement was independently
verified.

However, trigger absence remains unverified.

The testing does not establish that every unrelated database
table remained unchanged.

### 14.9 Existing defect status

The successful ST-03 calculations do not invalidate or close
the existing endpoint defects documented under S2-22.

No existing defect fix was verified during this testing round.

---

## 15. Evidence

### 15.1 Evidence handling

Historical test scripts and terminal excerpts throughout this report are reconstructed from earlier testing records unless independently verified verbatim. The documented outcomes reflect the observed testing results.

This section contains relevant excerpts from the observed
terminal results and selected testing commands.

Explanatory calculations, expected results and summarized
tables are QA analysis rather than raw terminal output.

The evidence is not presented as a complete transcript of
every command executed during the testing round.

### 15.2 Batch 13A.1 — Implementation inspection

Observed repository state:

```text
## QA3...origin/QA3
51e23d6 (HEAD -> QA3, origin/QA3) test(S2-22): document ST-04 recent records query QA results
```

Observed implementation history:

```text
4aae014 Update recent attendance query for open shifts
4a8ff5e Complete dashboard attendance query functions and tests
535f1a1 Add employee dashboard query function structure
```

Observed syntax validation:

```text
No syntax errors detected in backend/includes/dashboard-queries.php
```

The inspected function is reproduced in Section 12.2.

### 15.3 Batch 13A.2 — Existing fixture inspection

The following PHP script was executed through PHP CLI:

```php
<?php
require "backend/config/database.php";
require "backend/includes/dashboard-queries.php";

$pdo = getDatabaseConnection();

$timezone = new DateTimeZone("Africa/Johannesburg");
$now = new DateTimeImmutable("now", $timezone);
$todayStart = $now->setTime(0, 0, 0);
$weekStart = $todayStart->modify("monday this week");

echo "Current PHP time: " . $now->format("Y-m-d H:i:s P") . PHP_EOL;
echo "Today starts: " . $todayStart->format("Y-m-d H:i:s") . PHP_EOL;
echo "Week starts: " . $weekStart->format("Y-m-d H:i:s") . PHP_EOL;

echo "\nDatabase time:\n";

print_r(
    $pdo->query(
        "SELECT NOW() AS database_time,
                @@session.time_zone AS session_timezone"
    )->fetch(PDO::FETCH_ASSOC)
);

foreach ([1, 2, 3] as $staffId) {
    echo "\nStaff ID: $staffId\n";

    $stmt = $pdo->prepare(
        "SELECT record_id, clock_in, clock_out
         FROM attendance
         WHERE staff_id = ?
         ORDER BY clock_in ASC"
    );

    $stmt->execute([$staffId]);

    echo "Attendance records:\n";
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));

    echo "Actual hours summary:\n";
    var_export(getStaffHoursSummary($pdo, $staffId));
    echo PHP_EOL;
}
```

Observed output:

```text
Current PHP time: 2026-12-05 18:54:11 +02:00
Today starts: 2026-12-05 00:00:00
Week starts: 2026-11-30 00:00:00

Database time:
Array
(
    [database_time] => 2026-12-05 18:54:11
    [session_timezone] => +02:00
)

Staff ID: 1
Attendance records:
Array
(
    [0] => Array
        (
            [record_id] => 1
            [clock_in] => 2026-11-29 08:00:00
            [clock_out] => 2026-11-29 16:00:00
        )

    [1] => Array
        (
            [record_id] => 2
            [clock_in] => 2026-11-30 08:00:00
            [clock_out] => 2026-11-30 17:00:00
        )

    [2] => Array
        (
            [record_id] => 3
            [clock_in] => 2026-12-01 09:00:00
            [clock_out] => 2026-12-01 17:00:00
        )

    [3] => Array
        (
            [record_id] => 4
            [clock_in] => 2026-12-02 08:00:00
            [clock_out] =>
        )

)
Actual hours summary:
array (
  'today' => 18.9,
  'week' => 99.9,
)

Staff ID: 2
Attendance records:
Array
(
    [0] => Array
        (
            [record_id] => 5
            [clock_in] => 2026-12-01 08:00:00
            [clock_out] => 2026-12-01 16:00:00
        )

)
Actual hours summary:
array (
  'today' => 0.0,
  'week' => 8.0,
)

Staff ID: 3
Attendance records:
Array
(
)
Actual hours summary:
array (
  'today' => 0.0,
  'week' => 0.0,
)
Execution exit code: 0
## QA3...origin/QA3
```

The blank clock-out value in print_r output represents the
existing NULL clock-out fixture.

### 15.4 Batch 13A.3 — Input validation and returned data types

Executed PHP script:

```php
<?php
require "backend/config/database.php";
require "backend/includes/dashboard-queries.php";

$pdo = getDatabaseConnection();

$passed = 0;
$failed = 0;

function checkResult(bool $condition, string $description): void
{
    global $passed, $failed;

    if ($condition) {
        $passed++;
        echo "[PASS] $description\n";
    } else {
        $failed++;
        echo "[FAIL] $description\n";
    }
}

echo "INVALID STAFF ID TESTS\n";

foreach ([0, -1] as $staffId) {
    try {
        getStaffHoursSummary($pdo, $staffId);

        checkResult(
            false,
            "Staff ID $staffId should be rejected"
        );
    } catch (InvalidArgumentException $exception) {
        echo "Exception: " . $exception->getMessage() . PHP_EOL;

        checkResult(
            true,
            "Staff ID $staffId rejected"
        );
    } catch (Throwable $exception) {
        checkResult(
            false,
            "Unexpected exception for staff ID $staffId"
        );
    }
}

echo "\nRETURNED FIELD AND TYPE TESTS\n";

foreach ([1, 2, 3] as $staffId) {
    echo "\nStaff ID: $staffId\n";

    $summary = getStaffHoursSummary($pdo, $staffId);

    var_export($summary);
    echo PHP_EOL;

    checkResult(
        array_keys($summary) === ["today", "week"],
        "Expected fields returned"
    );

    checkResult(
        is_float($summary["today"]),
        "Today is a float"
    );

    checkResult(
        is_float($summary["week"]),
        "Week is a float"
    );

    checkResult(
        $summary["today"] >= 0.0,
        "Today is non-negative"
    );

    checkResult(
        $summary["week"] >= 0.0,
        "Week is non-negative"
    );

    checkResult(
        $summary["today"] <= $summary["week"],
        "Today's hours do not exceed weekly hours"
    );
}

echo "\nTEST SUMMARY\n";
echo "Passed: $passed\n";
echo "Failed: $failed\n";

exit($failed === 0 ? 0 : 1);
```

Observed output:

```text
INVALID STAFF ID TESTS
Exception: Invalid staff ID.
[PASS] Staff ID 0 rejected
Exception: Invalid staff ID.
[PASS] Staff ID -1 rejected

RETURNED FIELD AND TYPE TESTS

Staff ID: 1
array (
  'today' => 18.92,
  'week' => 99.92,
)
[PASS] Expected fields returned
[PASS] Today is a float
[PASS] Week is a float
[PASS] Today is non-negative
[PASS] Week is non-negative
[PASS] Today's hours do not exceed weekly hours

Staff ID: 2
array (
  'today' => 0.0,
  'week' => 8.0,
)
[PASS] Expected fields returned
[PASS] Today is a float
[PASS] Week is a float
[PASS] Today is non-negative
[PASS] Week is non-negative
[PASS] Today's hours do not exceed weekly hours

Staff ID: 3
array (
  'today' => 0.0,
  'week' => 0.0,
)
[PASS] Expected fields returned
[PASS] Today is a float
[PASS] Week is a float
[PASS] Today is non-negative
[PASS] Week is non-negative
[PASS] Today's hours do not exceed weekly hours

TEST SUMMARY
Passed: 20
Failed: 0
Test exit code: 0
## QA3...origin/QA3
```

### 15.5 Batch 13A.5 — Pre-transaction safety verification

Observed database environment:

```text
DATABASE ENVIRONMENT
Array
(
    [database_name] => attendance_db
    [database_host] => avivarendse
    [database_port] => 3307
    [session_timezone] => +02:00
    [database_time] => 2026-12-05 18:56:46
)
```

Observed table metadata:

```text
ATTENDANCE TABLE ENGINE AND AUTO-INCREMENT
Array
(
    [ENGINE] => InnoDB
    [AUTO_INCREMENT] => 1016
)
```

Original attendance snapshot, transcribed into table form:

| Record ID | Staff ID | Clock In | Clock Out |
|---|---|---|---|
| 1 | 1 | 2026-11-29 08:00:00 | 2026-11-29 16:00:00 |
| 2 | 1 | 2026-11-30 08:00:00 | 2026-11-30 17:00:00 |
| 3 | 1 | 2026-12-01 09:00:00 | 2026-12-01 17:00:00 |
| 4 | 1 | 2026-12-02 08:00:00 | NULL |
| 5 | 2 | 2026-12-01 08:00:00 | 2026-12-01 16:00:00 |

All five records had the following created_at and updated_at
timestamps in the observed snapshot:

```text
2026-12-02 21:00:33
```

Observed baseline:

```text
STAFF B BASELINE
array (
  'today' => 0.0,
  'week' => 8.0,
)

ACTIVE TRANSACTION
false
Execution exit code: 0
```

Observed repository status:

```text
## QA3...origin/QA3
?? 0.0,
?? 18.92,
?? 99.92,
0       0
```

Transaction-based testing was paused until the unexpected
files were investigated.

### 15.6 Batch 13A.5a — Unexpected file inspection

Executed commands:

```bash
ls -l -- '0.0,' '18.92,' '99.92,'

file -- '0.0,' '18.92,' '99.92,'

wc -c -- '0.0,' '18.92,' '99.92,'

git status --short --untracked-files=all

git ls-files -- '0.0,' '18.92,' '99.92,'
```

Observed output:

```text
-rw-r--r-- 1 User 197121 0 Dec  5 18:56 0.0,
-rw-r--r-- 1 User 197121 0 Dec  5 18:56 18.92,
-rw-r--r-- 1 User 197121 0 Dec  5 18:56 99.92,
0.0,:   empty
18.92,: empty
99.92,: empty
0 0.0,
0 18.92,
0 99.92,
0 total
?? 0.0,
?? 18.92,
?? 99.92,
```

No tracked file matches were returned.

### 15.7 Batch 13A.5b — Guarded file cleanup

Executed commands:

```bash
for f in '0.0,' '18.92,' '99.92,'; do
    if [ -f "$f" ] &&
       [ ! -L "$f" ] &&
       [ ! -s "$f" ] &&
       [ "$(git status --porcelain -- "$f")" = "?? $f" ]; then
        rm -- "$f" && echo "Removed: $f"
    else
        echo "Skipped: $f — safety check failed"
    fi
done

git status --short --branch

git rev-list --left-right --count HEAD...origin/QA3
```

Observed output:

```text
Removed: 0.0,
Removed: 18.92,
Removed: 99.92,
## QA3...origin/QA3
0       0
```

The cleanup was restricted to the three identified empty
untracked files.

No broad repository cleanup command was used.

### 15.8 Batch 13A.6 — Transaction-based test script

The following PHP script was executed to verify the four
remaining fixture-dependent test cases.

```php
<?php
require "backend/config/database.php";
require "backend/includes/dashboard-queries.php";

$pdo = getDatabaseConnection();

$passed = 0;
$failed = 0;

function checkResult(bool $condition, string $description): void
{
    global $passed, $failed;

    if ($condition) {
        $passed++;
        echo "[PASS] $description\n";
    } else {
        $failed++;
        echo "[FAIL] $description\n";
    }
}

function attendanceSnapshot(PDO $pdo): array
{
    return $pdo->query(
        "SELECT * FROM attendance ORDER BY record_id"
    )->fetchAll(PDO::FETCH_ASSOC);
}

function verifyHours(
    PDO $pdo,
    string $scenario,
    float $expectedToday,
    float $expectedWeek
): void {
    echo "\n$scenario\n";

    $actual = getStaffHoursSummary($pdo, 2);

    echo "Expected today: $expectedToday\n";
    echo "Expected week: $expectedWeek\n";

    echo "Actual summary:\n";
    var_export($actual);
    echo PHP_EOL;

    checkResult(
        abs($actual["today"] - $expectedToday) < 0.000001,
        "$scenario: today's hours"
    );

    checkResult(
        abs($actual["week"] - $expectedWeek) < 0.000001,
        "$scenario: weekly hours"
    );
}

function verifyRunningHours(
    PDO $pdo,
    string $scenario,
    DateTimeImmutable $clockIn,
    int $completedTodaySeconds,
    int $completedWeekSeconds
): void {
    $before = time();

    $actual = getStaffHoursSummary($pdo, 2);

    $after = time();

    $minimumElapsed = $before - $clockIn->getTimestamp();
    $maximumElapsed = $after - $clockIn->getTimestamp();

    $todayMin = round(
        ($completedTodaySeconds + $minimumElapsed) / 3600,
        2
    );

    $todayMax = round(
        ($completedTodaySeconds + $maximumElapsed) / 3600,
        2
    );

    $weekMin = round(
        ($completedWeekSeconds + $minimumElapsed) / 3600,
        2
    );

    $weekMax = round(
        ($completedWeekSeconds + $maximumElapsed) / 3600,
        2
    );

    echo "\n$scenario\n";
    echo "Expected today range: $todayMin to $todayMax\n";
    echo "Expected week range: $weekMin to $weekMax\n";

    echo "Actual summary:\n";
    var_export($actual);
    echo PHP_EOL;

    checkResult(
        $actual["today"] >= $todayMin - 0.000001 &&
        $actual["today"] <= $todayMax + 0.000001,
        "$scenario: today's hours"
    );

    checkResult(
        $actual["week"] >= $weekMin - 0.000001 &&
        $actual["week"] <= $weekMax + 0.000001,
        "$scenario: weekly hours"
    );
}

$environment = $pdo->query(
    "SELECT DATABASE() AS db,
            @@hostname AS host,
            @@port AS port,
            @@session.time_zone AS tz"
)->fetch(PDO::FETCH_ASSOC);

$engine = $pdo->query(
    "SELECT ENGINE
     FROM information_schema.TABLES
     WHERE TABLE_SCHEMA = DATABASE()
     AND TABLE_NAME = 'attendance'"
)->fetchColumn();

$original = attendanceSnapshot($pdo);
$baseline = getStaffHoursSummary($pdo, 2);

if (
    $environment["db"] !== "attendance_db" ||
    strtolower($environment["host"]) !== "avivarendse" ||
    (int) $environment["port"] !== 3307 ||
    $environment["tz"] !== "+02:00" ||
    $engine !== "InnoDB" ||
    $pdo->inTransaction() ||
    count($original) !== 5 ||
    array_map("intval", array_column($original, "record_id"))
        !== [1, 2, 3, 4, 5] ||
    $baseline !== ["today" => 0.0, "week" => 8.0]
) {
    echo "Baseline safety check failed. No fixtures inserted.\n";
    exit(1);
}

$timezone = new DateTimeZone("Africa/Johannesburg");
$now = new DateTimeImmutable("now", $timezone);
$todayStart = $now->setTime(0, 0, 0);

if (
    $now->modify("-6 hours") < $todayStart ||
    $now->modify("+3 hours")->format("Y-m-d")
        !== $now->format("Y-m-d")
) {
    echo "Unsafe date boundary for planned fixtures.\n";
    echo "No fixtures inserted.\n";
    exit(1);
}

$insert = $pdo->prepare(
    "INSERT INTO attendance (staff_id, clock_in, clock_out)
     VALUES (?, ?, ?)"
);

function insertFixture(
    PDO $pdo,
    PDOStatement $insert,
    DateTimeImmutable $clockIn,
    DateTimeImmutable $clockOut
): void {
    $insert->execute([
        2,
        $clockIn->format("Y-m-d H:i:s"),
        $clockOut->format("Y-m-d H:i:s")
    ]);

    echo "\nTemporary record ID: " . $pdo->lastInsertId() . PHP_EOL;
    echo "Clock in: " . $clockIn->format("Y-m-d H:i:s") . PHP_EOL;
    echo "Clock out: " . $clockOut->format("Y-m-d H:i:s") . PHP_EOL;
}

try {
    verifyHours($pdo, "Baseline", 0.0, 8.0);

    $pdo->beginTransaction();

    echo "\nTransaction started.\n";

    insertFixture(
        $pdo,
        $insert,
        $now->modify("-6 hours"),
        $now->modify("-4 hours")
    );

    verifyHours($pdo, "TC-04 completed shift today", 2.0, 10.0);

    insertFixture(
        $pdo,
        $insert,
        $now->modify("+2 hours"),
        $now->modify("+3 hours")
    );

    verifyHours($pdo, "TC-08 future clock-in", 2.0, 10.0);

    $runningClockIn = $now->modify("-1 hour");

    insertFixture(
        $pdo,
        $insert,
        $runningClockIn,
        $now->modify("+1 hour")
    );

    verifyRunningHours(
        $pdo,
        "TC-09 future clock-out",
        $runningClockIn,
        7200,
        36000
    );

    insertFixture(
        $pdo,
        $insert,
        $now->modify("-3 hours"),
        $now->modify("-3 hours")->modify("+20 minutes")
    );

    verifyRunningHours(
        $pdo,
        "TC-10 fractional-hour duration",
        $runningClockIn,
        8400,
        37200
    );

    checkResult(
        count(attendanceSnapshot($pdo)) === 9,
        "Exactly four temporary records added"
    );

} catch (Throwable $exception) {
    $failed++;
    echo "[ERROR] " . $exception->getMessage() . PHP_EOL;

} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
        echo "\nTransaction rolled back successfully.\n";
    }
}

checkResult(
    !$pdo->inTransaction(),
    "No active transaction remains"
);

checkResult(
    attendanceSnapshot($pdo) === $original,
    "All original attendance records remain unchanged"
);

verifyHours($pdo, "Post-rollback baseline", 0.0, 8.0);

echo "\nTEST SUMMARY\n";
echo "Passed: $passed\n";
echo "Failed: $failed\n";

exit($failed === 0 ? 0 : 1);
```

#### Reproduction limitation

This script contains environment-specific baseline guards.

It was executed against the local database state described
in this report.

It is not a general-purpose reusable fixture script.

Re-execution on a different date, reporting week, database
host or attendance dataset may cause the safety checks to
abort.

Any future fixture insertion requires appropriate
authorization and updated baseline verification.

### 15.9 Batch 13A.6 — Transaction-based test output

Observed output:

```text
Baseline
Expected today: 0
Expected week: 8
Actual summary:
array (
  'today' => 0.0,
  'week' => 8.0,
)
[PASS] Baseline: today's hours
[PASS] Baseline: weekly hours

Transaction started.

Temporary record ID: 1016
Clock in: 2026-12-05 12:58:27
Clock out: 2026-12-05 14:58:27

TC-04 completed shift today
Expected today: 2
Expected week: 10
Actual summary:
array (
  'today' => 2.0,
  'week' => 10.0,
)
[PASS] TC-04 completed shift today: today's hours
[PASS] TC-04 completed shift today: weekly hours

Temporary record ID: 1017
Clock in: 2026-12-05 20:58:27
Clock out: 2026-12-05 21:58:27

TC-08 future clock-in
Expected today: 2
Expected week: 10
Actual summary:
array (
  'today' => 2.0,
  'week' => 10.0,
)
[PASS] TC-08 future clock-in: today's hours
[PASS] TC-08 future clock-in: weekly hours

Temporary record ID: 1018
Clock in: 2026-12-05 17:58:27
Clock out: 2026-12-05 19:58:27

TC-09 future clock-out
Expected today range: 3 to 3
Expected week range: 11 to 11
Actual summary:
array (
  'today' => 3.0,
  'week' => 11.0,
)
[PASS] TC-09 future clock-out: today's hours
[PASS] TC-09 future clock-out: weekly hours

Temporary record ID: 1019
Clock in: 2026-12-05 15:58:27
Clock out: 2026-12-05 16:18:27

TC-10 fractional-hour duration
Expected today range: 3.33 to 3.33
Expected week range: 11.33 to 11.33
Actual summary:
array (
  'today' => 3.33,
  'week' => 11.33,
)
[PASS] TC-10 fractional-hour duration: today's hours
[PASS] TC-10 fractional-hour duration: weekly hours
[PASS] Exactly four temporary records added

Transaction rolled back successfully.
[PASS] No active transaction remains
[PASS] All original attendance records remain unchanged

Post-rollback baseline
Expected today: 0
Expected week: 8
Actual summary:
array (
  'today' => 0.0,
  'week' => 8.0,
)
[PASS] Post-rollback baseline: today's hours
[PASS] Post-rollback baseline: weekly hours

TEST SUMMARY
Passed: 15
Failed: 0
Test exit code: 0
## QA3...origin/QA3
```

#### Temporary fixture summary

| Record ID | Staff ID | Clock In | Clock Out | Scenario |
|---|---|---|---|---|
| 1016 | 2 | 2026-12-05 12:58:27 | 2026-12-05 14:58:27 | Completed shift today |
| 1017 | 2 | 2026-12-05 20:58:27 | 2026-12-05 21:58:27 | Future clock-in |
| 1018 | 2 | 2026-12-05 17:58:27 | 2026-12-05 19:58:27 | Future clock-out |
| 1019 | 2 | 2026-12-05 15:58:27 | 2026-12-05 16:18:27 | Fractional duration |

All four fixtures were inserted within the controlled
transaction.

None were committed.

#### Cumulative expected-versus-actual results

| Stage | Expected Today | Actual Today | Expected Week | Actual Week |
|---|---:|---:|---:|---:|
| Baseline | 0.00 | 0.00 | 8.00 | 8.00 |
| TC-04 | 2.00 | 2.00 | 10.00 | 10.00 |
| TC-08 | 2.00 | 2.00 | 10.00 | 10.00 |
| TC-09 | 3.00 | 3.00 | 11.00 | 11.00 |
| TC-10 | 3.33 | 3.33 | 11.33 | 11.33 |
| Post-rollback | 0.00 | 0.00 | 8.00 | 8.00 |

### 15.10 Batch 13A.7 — Independent restoration verification

Executed PHP script:

```php
<?php
require "backend/config/database.php";
require "backend/includes/dashboard-queries.php";

$pdo = getDatabaseConnection();

echo "CURRENT ATTENDANCE RECORDS\n";

print_r(
    $pdo->query(
        "SELECT *
         FROM attendance
         ORDER BY record_id"
    )->fetchAll(PDO::FETCH_ASSOC)
);

echo "\nTOTAL ATTENDANCE RECORDS\n";

echo $pdo->query(
    "SELECT COUNT(*) FROM attendance"
)->fetchColumn() . PHP_EOL;

echo "\nREMAINING TEMPORARY RECORDS\n";

echo $pdo->query(
    "SELECT COUNT(*)
     FROM attendance
     WHERE record_id IN (1016, 1017, 1018, 1019)"
)->fetchColumn() . PHP_EOL;

echo "\nCURRENT AUTO-INCREMENT COUNTER\n";

echo $pdo->query(
    "SELECT AUTO_INCREMENT
     FROM information_schema.TABLES
     WHERE TABLE_SCHEMA = DATABASE()
     AND TABLE_NAME = 'attendance'"
)->fetchColumn() . PHP_EOL;

echo "\nSTAFF B HOURS SUMMARY\n";

$summary = getStaffHoursSummary($pdo, 2);

printf("Today: %.2f\n", $summary["today"]);
printf("Week: %.2f\n", $summary["week"]);

echo "\nACTIVE TRANSACTION\n";

var_export($pdo->inTransaction());
echo PHP_EOL;
```

Observed attendance snapshot:

```text
CURRENT ATTENDANCE RECORDS
Array
(
    [0] => Array
        (
            [record_id] => 1
            [staff_id] => 1
            [clock_in] => 2026-11-29 08:00:00
            [clock_out] => 2026-11-29 16:00:00
            [created_at] => 2026-12-02 21:00:33
            [updated_at] => 2026-12-02 21:00:33
        )

    [1] => Array
        (
            [record_id] => 2
            [staff_id] => 1
            [clock_in] => 2026-11-30 08:00:00
            [clock_out] => 2026-11-30 17:00:00
            [created_at] => 2026-12-02 21:00:33
            [updated_at] => 2026-12-02 21:00:33
        )

    [2] => Array
        (
            [record_id] => 3
            [staff_id] => 1
            [clock_in] => 2026-12-01 09:00:00
            [clock_out] => 2026-12-01 17:00:00
            [created_at] => 2026-12-02 21:00:33
            [updated_at] => 2026-12-02 21:00:33
        )

    [3] => Array
        (
            [record_id] => 4
            [staff_id] => 1
            [clock_in] => 2026-12-02 08:00:00
            [clock_out] =>
            [created_at] => 2026-12-02 21:00:33
            [updated_at] => 2026-12-02 21:00:33
        )

    [4] => Array
        (
            [record_id] => 5
            [staff_id] => 2
            [clock_in] => 2026-12-01 08:00:00
            [clock_out] => 2026-12-01 16:00:00
            [created_at] => 2026-12-02 21:00:33
            [updated_at] => 2026-12-02 21:00:33
        )

)
```

Observed verification summary:

```text
TOTAL ATTENDANCE RECORDS
5

REMAINING TEMPORARY RECORDS
0

CURRENT AUTO-INCREMENT COUNTER
1016

STAFF B HOURS SUMMARY
Today: 0.00
Week: 8.00

ACTIVE TRANSACTION
false
Execution exit code: 0
## QA3...origin/QA3
0       0
```

The attendance records and Staff B baseline were restored.

The reported auto-increment counter required additional
investigation.

### 15.11 Batch 13A.8 — Uncached metadata verification

Executed PHP script:

```php
<?php
require "backend/config/database.php";

$pdo = getDatabaseConnection();

echo "MYSQL VERSION\n";
echo $pdo->query("SELECT VERSION()")->fetchColumn() . PHP_EOL;

echo "\nMETADATA CACHE EXPIRY\n";
echo $pdo->query(
    "SELECT @@session.information_schema_stats_expiry"
)->fetchColumn() . PHP_EOL;

echo "\nAUTO-INCREMENT BEFORE CACHE BYPASS\n";
echo $pdo->query(
    "SELECT AUTO_INCREMENT
     FROM information_schema.TABLES
     WHERE TABLE_SCHEMA = DATABASE()
     AND TABLE_NAME = 'attendance'"
)->fetchColumn() . PHP_EOL;

$pdo->exec("SET SESSION information_schema_stats_expiry = 0");

echo "\nAUTO-INCREMENT AFTER CACHE BYPASS\n";
echo $pdo->query(
    "SELECT AUTO_INCREMENT
     FROM information_schema.TABLES
     WHERE TABLE_SCHEMA = DATABASE()
     AND TABLE_NAME = 'attendance'"
)->fetchColumn() . PHP_EOL;

echo "\nATTENDANCE TABLE DEFINITION\n";

print_r(
    $pdo->query(
        "SHOW CREATE TABLE attendance"
    )->fetch(PDO::FETCH_ASSOC)
);

echo "\nTOTAL ATTENDANCE RECORDS\n";
echo $pdo->query(
    "SELECT COUNT(*) FROM attendance"
)->fetchColumn() . PHP_EOL;
```

Observed output:

```text
MYSQL VERSION
8.0.46

METADATA CACHE EXPIRY
86400

AUTO-INCREMENT BEFORE CACHE BYPASS
1016

AUTO-INCREMENT AFTER CACHE BYPASS
1020

ATTENDANCE TABLE DEFINITION
Array
(
    [Table] => attendance
    [Create Table] => CREATE TABLE `attendance` (
  `record_id` int unsigned NOT NULL AUTO_INCREMENT,
  `staff_id` int unsigned NOT NULL,
  `clock_in` datetime NOT NULL,
  `clock_out` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`record_id`),
  KEY `idx_attendance_staff_clockin` (`staff_id`,`clock_in`),
  KEY `idx_attendance_staff_clockout` (`staff_id`,`clock_out`),
  CONSTRAINT `fk_attendance_staff` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `chk_attendance_clock_order` CHECK (((`clock_out` is null) or (`clock_out` >= `clock_in`)))
) ENGINE=InnoDB AUTO_INCREMENT=1020 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
)

TOTAL ATTENDANCE RECORDS
5
Execution exit code: 0
## QA3...origin/QA3
```

The uncached metadata query and the table definition both
confirmed the expected auto-increment counter.

### 15.12 Final database restoration evidence

| Verification | Before Testing | After Testing | Result |
|---|---|---|---|
| Attendance record count | 5 | 5 | Pass |
| Existing record IDs | 1–5 | 1–5 | Pass |
| Original attendance snapshot | Captured | Unchanged | Pass |
| Temporary records remaining | 0 | 0 | Pass |
| Staff B daily hours | 0.00 | 0.00 | Pass |
| Staff B weekly hours | 8.00 | 8.00 | Pass |
| Active transaction | False | False | Pass |
| Auto-increment counter | 1016 | 1020 | Expected side effect |
| Working tree | Clean | Clean | Pass |

The counter advancement was authorized before fixture
insertion.

No attempt was made to reset the auto-increment counter.

### 15.13 Evidence limitations

The supporting evidence establishes successful restoration
of the tested attendance records.

It does not establish complete restoration of every
database table.

Trigger absence remains unverified.

The fixture scripts do not constitute a permanent automated
test suite committed to the application repository.

They are documented here as reproducible testing evidence
subject to their environment-specific preconditions.

---

## 16. Requirements Traceability

### 16.1 Parent ticket traceability

| Acceptance Criterion | Related Test Cases | Assessment |
|---|---|---|
| AC-01 — Employee-specific attendance information | TC-07 | Pass at query level |
| AC-02 — Today's hours and weekly hours | TC-01 through TC-10, TC-12 | Partially verified |
| AC-03 — Shared open-entry and midnight rollover rules | TC-01, TC-05, TC-06, TC-09 | Blocked / Additional ST-05 verification required |

### 16.2 Derived expectation traceability

| Reference | Requirement | Test Cases / Evidence | Status |
|---|---|---|---|
| DE-01 | Completed attendance duration | TC-02, TC-04 | Pass |
| DE-02 | Current day calculation | TC-02, TC-04, TC-05 | Pass |
| DE-03 | Current week calculation | TC-02, TC-04, TC-05, TC-06 | Pass under implemented week boundary |
| DE-04 | Employee-specific filtering | TC-07 | Pass at query level |
| DE-05 | Zero attendance handling | TC-03 | Pass |
| DE-06 | Future clock-in exclusion | TC-08 | Pass |
| DE-07 | Future clock-out capping | TC-09 | Pass |
| DE-08 | Fractional-hour rounding | TC-10 | Pass for tested duration |
| DE-09 | Invalid identifier rejection | TC-11 | Pass |
| DE-10 | Returned fields and data types | TC-12 | Pass |
| DE-11 | Africa/Johannesburg timezone | Batch 13A.1 and 13A.2 | Verified in tested environment |
| DE-12 | Approved open-entry policy | TC-01 | Blocked |

### 16.3 Related subtask traceability

| Subtask | Relationship |
|---|---|
| ST-01 | Consumes the hours summary through the base endpoint |
| ST-02 | Establishes the authenticated staff identifier |
| ST-04 | Retrieves recent attendance records |
| ST-05 | Handles midnight rollover and open attendance rules |
| ST-06 | Provides corrected attendance indicators |
| ST-07 | Formats and documents the JSON response |
| ST-08 | Verifies employee-specific access and query isolation |

### 16.4 Definition of Done limitations

The ST-03 query-level tests do not independently establish
completion of the entire S2-22 Definition of Done.

The following broader activities require separate evidence:

- Full endpoint regression testing.
- Resolution and retesting of existing bugs.
- Frontend API contract verification.
- Employee Dashboard integration testing.
- Deployment verification.
- Approval of unresolved attendance business rules.

The successful technical tests must not be interpreted as
full S2-22 release approval.

---

## 17. Outstanding Verification

### 17.1 Forgotten clock-out policy

Priority: Required for business-rule acceptance.

The client or designated product owner must confirm the
expected handling of attendance records that remain open
beyond the intended working period.

Questions requiring resolution:

- Should open attendance continue accumulating indefinitely?
- Should attendance be capped at a defined time?
- Should forgotten clock-outs be automatically closed?
- Should such records be flagged for manual correction?
- Should uncorrected open attendance contribute to reported
  daily and weekly working hours?

After the policy is confirmed, TC-01 must be reassessed
against the approved expected result.

### 17.2 Reporting week boundary

The implementation uses Monday as the beginning of the week.

Formal confirmation of this reporting rule remains outstanding.

If a different reporting week is approved, the relevant
daily and weekly calculation tests must be updated and
re-executed.

### 17.3 Midnight rollover and overnight attendance

Detailed verification of overnight shifts and attendance
crossing midnight is assigned to ST-05.

Additional scenarios should include, where applicable:

- Completed attendance crossing midnight.
- Attendance crossing the beginning of the reporting week.
- Open attendance crossing midnight.
- Attendance spanning multiple calendar days.
- Exact reporting-period boundaries.

These scenarios must be evaluated against the approved
attendance policy.

### 17.4 Overlapping attendance records

The implementation independently sums attendance intervals.

It remains necessary to determine whether overlapping
attendance records can occur through normal application
operations.

If overlapping records are permitted, the expected
calculation behaviour must be established.

No overlapping attendance fixtures were tested under ST-03.

### 17.5 Additional rounding boundaries

The twenty-minute fractional duration passed.

Additional numerical boundary cases may be useful to verify:

- Durations that round upward.
- Durations that round downward.
- Very short attendance durations.
- Multiple fractional attendance intervals.
- Rounding after aggregation.

These were not exhaustively tested during ST-03.

### 17.6 HTTP-level verification

The four controlled fixtures were tested by directly invoking
getStaffHoursSummary.

Equivalent authenticated HTTP requests were not performed
against those temporary fixtures.

Full endpoint and frontend integration remain outside the
completed transaction-based verification scope.

### 17.7 Database trigger visibility

The absence of attendance-related database triggers has not
been conclusively established.

The original attendance records were independently verified
after rollback.

Unrelated database tables were not comprehensively compared.

### 17.8 Existing bug retesting

The following bugs remain open:

- BUG-S2-22-01.
- BUG-S2-22-02.
- BUG-S2-22-03.

Their fixes must be independently verified before closure.

### 17.9 Production verification

The final ST-03 tests were performed in the local
development environment.

No production deployment or production database behaviour
was verified by these tests.

---

## 18. QA Metrics

### 18.1 Formal test case results

| Metric | Count |
|---|---:|
| Total formal test cases | 12 |
| Passed | 11 |
| Failed | 0 |
| Blocked | 1 |
| Not Run | 0 |

### 18.2 Execution rate

For this report, execution rate counts test cases with a
definitive Pass or Fail outcome.

```text
Execution rate = (Passed + Failed) / Total test cases × 100

Execution rate = (11 + 0) / 12 × 100

Execution rate = 91.67%
```

TC-01 was technically exercised but remains Blocked because
a definitive business-rule outcome cannot be established.

The execution-rate convention therefore excludes it from
the definitive execution count.

### 18.3 Executed test pass rate

```text
Executed test pass rate = Passed / (Passed + Failed) × 100

Executed test pass rate = 11 / 11 × 100

Executed test pass rate = 100%
```

### 18.4 Overall test pass rate

```text
Overall test pass rate = Passed / Total test cases × 100

Overall test pass rate = 11 / 12 × 100

Overall test pass rate = 91.67%
```

### 18.5 Blocked test rate

```text
Blocked test rate = Blocked / Total test cases × 100

Blocked test rate = 1 / 12 × 100

Blocked test rate = 8.33%
```

### 18.6 Test case assessment completion

Every formal test case has an assigned final status.

```text
Assessment completion = (Passed + Failed + Blocked) / Total × 100

Assessment completion = 12 / 12 × 100

Assessment completion = 100%
```

Assessment completion does not mean that all acceptance
criteria have been satisfied.

### 18.7 Supporting assertion results

| Execution Batch | Passed | Failed |
|---|---:|---:|
| 13A.3 — Input validation and data types | 20 | 0 |
| 13A.6 — Transaction-based testing | 15 | 0 |
| Total | 35 | 0 |

Supporting assertion pass rate:

```text
35 / 35 × 100 = 100%
```

These assertions are supporting evidence for the formal test
cases and testing safety controls.

They are not additional formal test cases.

### 18.8 Defect metrics

| Metric | Count |
|---|---:|
| New confirmed ST-03 application bugs | 0 |
| Related existing open S2-22 bugs | 3 |
| Existing bugs closed during ST-03 | 0 |
| Blocked formal test cases | 1 |

### 18.9 Controlled fixture metrics

| Metric | Count |
|---|---:|
| Temporary attendance records authorized | 4 |
| Temporary attendance records inserted | 4 |
| Temporary attendance records committed | 0 |
| Temporary attendance records remaining | 0 |
| Original attendance records before testing | 5 |
| Original attendance records after testing | 5 |
| Auto-increment advancement | 4 |

### 18.10 Metrics interpretation

The reported pass rates describe the defined ST-03 test
cases and supporting assertions.

They do not represent:

- Complete source code coverage.
- Exhaustive attendance calculation coverage.
- Full S2-22 acceptance coverage.
- Full application quality.
- Production readiness.

A 100% executed test pass rate does not remove the
outstanding requirements blocker.

---

## 19. Overall QA Result

### Final Subtask Status: Blocked

The ST-03 implementation successfully passed eleven of the
twelve defined formal test cases.

No confirmed calculation failures were identified within
the executed technical scenarios.

The function demonstrated correct behaviour for:

- Completed attendance duration calculations.
- Daily attendance aggregation.
- Weekly attendance aggregation under the implemented
  reporting boundary.
- Employee-specific attendance filtering.
- Accounts without attendance.
- Exclusion of future clock-in timestamps.
- Capping of future clock-out timestamps.
- Fractional-hour conversion and rounding.
- Rejection of non-positive staff identifiers.
- Returned fields and floating-point data types.

All thirty-five supporting assertions passed.

The controlled attendance fixtures were rolled back
successfully.

Independent verification established that:

- The five original attendance records remained unchanged.
- No temporary attendance records persisted.
- Staff B's original hours summary was restored.
- No active transaction remained.
- The auto-increment counter advanced as authorized.

The unexpected metadata result was investigated and resolved
through uncached metadata verification.

### 19.1 Reason for blocked status

The implementation continuously accumulates attendance
hours for records without a clock-out timestamp.

During testing, Staff A's open attendance record contributed
approximately 82.90 elapsed hours to the current week.

The resulting weekly total was approximately 99.90 hours.

This result was mathematically correct under the implemented
rule.

However, the approved forgotten clock-out policy remains
unconfirmed.

The QA engineer cannot establish whether this behaviour
satisfies the client's intended attendance requirements.

TC-01 therefore remains Blocked.

### 19.2 Technical assessment

| Assessment Area | Result |
|---|---|
| Completed attendance calculations | Pass |
| Daily aggregation | Pass within tested scenarios |
| Weekly aggregation | Pass under implemented week boundary |
| Employee-specific filtering | Pass at query level |
| Future timestamp handling | Pass |
| Fractional-hour rounding | Pass for tested duration |
| Invalid identifier validation | Pass |
| Returned data types | Pass |
| Controlled attendance restoration | Pass within verified scope |
| Forgotten clock-out business rule | Blocked |

### 19.3 Release recommendation

The tested technical calculation behaviour is suitable for
continued integration testing within the documented scope.

Unconditional ST-03 business-rule sign-off is not recommended
until the forgotten clock-out policy is established and
TC-01 can be conclusively assessed.

This assessment does not authorize production release of
S2-22.

The broader Employee Dashboard backend still has outstanding
subtask verification and existing open defects.

### 19.4 Conditions for reassessment

ST-03 should be reassessed when:

1. The forgotten clock-out policy is confirmed.
2. The expected reporting week boundary is confirmed.
3. Any required implementation changes are available.
4. TC-01 is re-executed against the approved policy.
5. Relevant passing calculation scenarios are regression tested.
6. Related ST-05 attendance boundary requirements are assessed.

The final status should only be changed when supported by
the resulting QA evidence.

---

## 20. Notes

### 20.1 Related QA reports

- [ST-01 — Create Base Endpoint](st-01-create-base-endpoint.md)
- [ST-02 — Implement Session Check](st-02-implement-session-check.md)
- [ST-04 — Write Recent Records Query](st-04-write-recent-records-query.md)
- [ST-06 — Add Corrected Flags](st-06-add-corrected-flags.md)
- [ST-08 — Write Security Test](st-08-write-security-test.md)

### 20.2 Remaining related subtask reports

The following related reports remain to be completed:

- ST-05 — Handle Midnight Rollover and Open Entries.
- ST-07 — Format and Document JSON.

A consolidated S2-22 QA summary should be prepared after
the remaining subtask assessments have been completed.

### 20.3 Testing decisions

The following QA decisions were applied during ST-03:

- Existing fixtures were reused where they provided sufficient
  evidence for the defined test scenario.
- Staff B was selected for controlled fixture testing because
  the account had no open attendance records.
- Four temporary attendance fixtures were used rather than
  permanently modifying the existing attendance dataset.
- Relative timestamps were selected to avoid overlapping
  attendance intervals.
- Time-sensitive calculations were verified using expected
  ranges rather than an inflexible single timestamp.
- Midnight rollover and detailed overnight attendance
  scenarios were deferred to ST-05.
- Supporting assertions were counted separately from formal
  test cases.
- The unresolved business requirement was classified as a
  blocker rather than a confirmed calculation defect.

### 20.4 Database safety decisions

Controlled fixture testing was authorized specifically for
the local database.

The four temporary records were inserted inside a transaction.

The expected auto-increment advancement was accepted before
testing.

No attempt was made to reset the counter afterward.

The database restoration assessment is restricted to the
attendance records and other explicitly verified properties.

### 20.5 Documentation integrity

The final QA assessment is based on observed runtime evidence,
source inspection and independently calculated expected values.

Where a business requirement remains unresolved, the report
retains the uncertainty rather than assuming an approved
policy.

No new defect identifiers have been assigned without
sufficient evidence.

No existing defect has been closed without retesting.

The report does not claim exhaustive coverage or production
readiness.

### 20.6 Final QA record

| Field | Result |
|---|---|
| Subtask | ST-03 — Write Today and Weekly Hours Query |
| QA Engineer | Aviv Arendse |
| Final Testing Date | 5 December 2026 |
| Formal Test Cases | 12 |
| Passed | 11 |
| Failed | 0 |
| Blocked | 1 |
| Supporting Assertions | 35/35 passed |
| New Confirmed Bugs | 0 |
| Database Restoration | Verified within attendance-table scope |
| Final Status | Blocked |

---

End of ST-03 QA Report.

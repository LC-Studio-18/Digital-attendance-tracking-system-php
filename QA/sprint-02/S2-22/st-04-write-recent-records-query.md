# S2-22 — ST-04: Write Recent Records Query

## 1. Information

| Field | Details |
|---|---|
| Project | Digital Attendance Tracking System |
| Institution | Life Choices Academy |
| Team | Team 3 |
| Sprint | Sprint 2 |
| Parent Ticket | S2-22 — Employee Dashboard Endpoints |
| Subtask | ST-04 — Write Recent Records Query |
| QA Engineer | Aviv Arendse |
| Backend Developer | Vuvu |
| Testing Type | Functional, Database, Boundary Value, Data Isolation and Regression Testing |
| Initial Testing Date | 3 December 2026 |
| Final Testing Date | 5 December 2026 |
| QA Branch | QA3 |
| Final Testing Baseline | be2bb1f |
| Implementation Language | PHP |
| Database | MySQL |
| Database Access | PDO |
| Environment | Local Development and QA |
| Final Subtask Status | Pass |

Developer attribution is based on the established allocation of
dashboard query development responsibilities.

The final assessment applies to the tested implementation and
environment only.

It does not constitute full Employee Dashboard integration sign-off.

---

## 2. Objective

Verify that the Employee Dashboard recent attendance records query
correctly retrieves attendance records belonging to the requested
employee.

The query must:

- Retrieve only records belonging to the requested staff member.
- Return records in newest-to-oldest order.
- Return a maximum of ten attendance records.
- Return all available records when fewer than ten exist.
- Return an empty array when no attendance records exist.
- Calculate completed attendance record durations correctly.
- Handle open attendance records.
- Include the corrected-entry indicator.
- Return consistent field names and data types.
- Reject invalid staff identifiers within the tested scope.

The testing also verifies that temporary boundary test fixtures
can be introduced into the isolated local database and rolled
back without altering the original attendance rows.

---

## 3. Acceptance Criteria

### 3.1 Employee-specific attendance records

The query must retrieve attendance records belonging to the
specified staff member.

Records belonging to other employees must not appear in the
returned result.

At API level, the employee identity must be derived from the
authenticated session rather than a client-supplied staff ID.

The session enforcement requirement is primarily covered under
ST-02 and ST-08.

### 3.2 Maximum record limit

The query must return no more than ten attendance records.

If an employee has fewer than ten records, all available records
must be returned.

If an employee has more than ten records, only the ten most
recent records must be returned.

### 3.3 Record ordering

Attendance records must be ordered by clock-in timestamp in
descending order.

The most recent attendance record must appear first.

### 3.4 Empty result handling

An employee without attendance records must receive an empty
result array.

The absence of attendance records must not cause a query failure.

### 3.5 Attendance record duration

Completed attendance records must contain a correctly calculated
duration in hours.

Open attendance records must be handled without requiring a
clock-out timestamp.

The final HTTP response must represent open attendance records
according to the documented API contract.

### 3.6 Corrected-entry indicator

Attendance records must include a boolean indicator identifying
whether a correction is associated with the record.

Detailed corrected-entry verification is covered under ST-06.

### 3.7 Consistent data structure

Returned attendance records must contain the expected fields
and PHP data types.

### 3.8 Invalid input handling

The query must reject invalid staff identifiers rather than
attempting to retrieve attendance records using an invalid
identifier.

The executed invalid-input test for this subtask covers a
staff identifier of zero.

Broader session validation is covered separately under ST-02.

---

## 4. Test Cases

Test identifiers in this document are local to ST-04.

For example, TC-01 refers to S2-22 ST-04 TC-01.

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Retrieve Staff A attendance records | Only Staff A records are returned | Pass |
| TC-02 | Retrieve Staff B attendance records | Only Staff B records are returned | Pass |
| TC-03 | Verify newest-to-oldest ordering | Records are ordered by descending clock-in timestamp | Pass |
| TC-04 | Retrieve records for an employee without attendance | Empty array returned | Pass |
| TC-05 | Retrieve fewer than ten records | All available records returned | Pass |
| TC-06 | Retrieve exactly ten records | All ten records returned | Pass |
| TC-07 | Retrieve more than ten records | Only the ten most recent records returned | Pass |
| TC-08 | Verify completed record duration | Correct duration in hours returned | Pass |
| TC-09 | Verify open attendance record representation | Open record handled correctly in the HTTP response | Pass |
| TC-10 | Reject invalid staff ID | InvalidArgumentException raised for staff ID zero | Pass |
| TC-11 | Verify returned record fields and types | Expected fields and PHP data types returned | Pass |

### 4.1 Status definitions

| Status | Meaning |
|---|---|
| Not Run | Test execution has not taken place |
| Pass | Actual result satisfies the defined expected result |
| Fail | Actual result differs from the expected result |
| Blocked | Test execution or assessment cannot be completed because of an unresolved dependency or limitation |

### 4.2 Test scope

The formal test cases combine evidence from:

- Direct execution of the dashboard query functions.
- Live MySQL database testing.
- Controlled transaction-based boundary testing.
- Developer-provided mocked query tests.
- Previously executed dashboard HTTP requests.
- Read-only database verification.

Not every formal test case was executed through the HTTP endpoint.

Query-level and HTTP-level evidence are distinguished throughout
this report.

---

## 5. Linked Bugs

No new confirmed bugs were identified within the tested ST-04
scope.

| Bug ID | Description | Status |
|---|---|---|
| None | No new ST-04 defects confirmed | Not Applicable |

The absence of new confirmed bugs does not establish that every
possible attendance record scenario has been tested.

---

## 6. Related Bugs

The following existing S2-22 bugs remain relevant to the
Employee Dashboard but were not created as a result of ST-04
testing.

| Bug ID | Description | Severity | Status |
|---|---|---|---|
| BUG-S2-22-01 | Database connection failure produces a non-JSON dashboard error response | Medium | Open |
| BUG-S2-22-02 | Zero and negative session staff IDs produce HTTP 500 instead of HTTP 401 | Medium | Open |
| BUG-S2-22-03 | Incomplete or nonexistent-account sessions are accepted by the dashboard endpoint | High — provisional | Open |

Related reports:

- [BUG-S2-22-01](bugs/BUG-S2-22-01.md)
- [BUG-S2-22-02](bugs/BUG-S2-22-02.md)
- [BUG-S2-22-03](bugs/BUG-S2-22-03.md)

The passing ST-04 assessment does not resolve or close these
bugs.

Only QA may close a bug after successful verification of the
implemented fix.

---

## 7. Related Findings

### 7.1 Open attendance duration

The query calculates an elapsed duration for an attendance
record that has no clock-out timestamp.

The dashboard HTTP endpoint represents the duration of an
open attendance record as null.

This distinction was observed during testing.

The intended treatment of forgotten clock-outs and attendance
records remaining open across multiple calendar days requires
further business-rule clarification.

Related subtasks:

- ST-03 — Write Today and Weekly Hours Query.
- ST-05 — Handle Midnight Rollover and Open Entries.

This observation is not classified as a new confirmed ST-04
bug.

### 7.2 Identical clock-in timestamps

The query orders attendance records using:

```sql
ORDER BY a.clock_in DESC
LIMIT 10
```

No secondary ordering field is specified.

If multiple records contain identical clock-in timestamps,
their relative ordering is not explicitly defined by this
ordering clause.

The executed boundary fixtures used distinct clock-in
timestamps.

Identical-timestamp ordering was not dynamically tested.

This is a potential determinism consideration rather than
a confirmed defect.

### 7.3 Query-level identity filtering

The query accepts a staff identifier as a function argument.

It filters records using that identifier.

This is appropriate for a reusable database query function,
but it does not independently establish that the caller is
authorized to access that employee's attendance records.

Authorization must be enforced by the calling application
layer.

Related subtasks:

- ST-02 — Implement Session Check.
- ST-08 — Write Security Test.

### 7.4 Developer mock test limitations

The developer-provided mocked query test verifies that invalid
staff identifiers are rejected and that valid identifiers
can execute without throwing an exception.

The mock does not execute SQL against MySQL.

It does not independently verify:

- Employee-specific filtering.
- Actual returned attendance records.
- Record ordering.
- The maximum ten-record limit.
- Duration calculations.
- Returned field values.

These behaviours required separate live database verification.

### 7.5 Database auto-increment advancement

The temporary boundary test inserted seven attendance records
inside an uncommitted transaction.

The transaction was rolled back successfully.

The original attendance rows were restored.

However, the MySQL auto-increment counter advanced from
1009 to 1016.

This side effect was explained to QA before execution and
explicitly authorized.

It is expected database behaviour and is not an application
defect.

---

## 8. Testing History

### 8.1 Initial query testing — 3 December 2026

Initial testing was performed against the integrated Team 3
implementation available on QA3.

Historical implementation baseline:

```text
4d5fc6043a98c879e517517daf6d2d30a66d6a6d
```

Initial testing included:

- Direct execution of the dashboard query functions.
- Staff A attendance record retrieval.
- Staff B attendance record retrieval.
- Employee-specific record filtering.
- Newest-to-oldest record ordering.
- Completed attendance record duration inspection.
- Corrected-entry indicator inspection.

The initial database fixtures did not contain enough attendance
records to verify the ten-record boundary.

Boundary verification therefore remained outstanding.

### 8.2 Dashboard endpoint regression testing — 4 December 2026

The dashboard implementation was updated and the corrected
endpoint location was integrated into QA3.

Relevant implementation baseline:

```text
1fc51ebab4828da5a98b76aa9615b46a4fa9ef81
```

Corrected endpoint:

```text
backend/api/employee/dashboard.php
```

Controlled authenticated HTTP requests were executed for
Staff A and Staff B.

The responses provided supporting evidence for:

- Employee-specific recent attendance records.
- Record ordering.
- Completed attendance durations.
- Open attendance record representation.
- Corrected-entry indicators.

The HTTP requests used controlled authenticated sessions.

They did not establish the complete normal login-to-dashboard
integration flow.

### 8.3 Developer live database test — 5 December 2026

The developer-provided live database test was inspected and
executed.

Test file:

```text
tests/dashboard-live-test.php
```

Observed results:

| Staff ID | Attendance Records Returned |
|---|---:|
| 1 | 4 |
| 2 | 1 |
| 3 | 0 |

The script reported:

```text
Passed: 8
Failed: 0
All database query isolation tests passed.
```

Process exit code:

```text
0
```

This execution supplied supporting evidence for employee
record isolation and empty-result handling.

The eight assertions are shared supporting evidence with
ST-08 and must not be counted as eight additional ST-04
formal test cases.

### 8.4 Batch 12A.1 — Implementation inspection

The recent attendance records query implementation was
inspected.

Implementation file:

```text
backend/includes/dashboard-queries.php
```

The inspection confirmed:

- Positive staff ID validation.
- Prepared statement execution.
- Staff-specific filtering.
- Descending clock-in ordering.
- A ten-record limit.
- Duration calculation.
- Corrected-entry detection.
- Explicit PHP type conversion.

### 8.5 Batch 12A.2 — Developer mocked query test

The following developer test was inspected and executed:

```text
tests/dashboard-queries-test.php
```

PHP syntax validation passed.

The script printed six passing checks covering three
dashboard query functions.

Two of those checks directly related to the recent attendance
records query:

- Invalid staff ID zero rejected.
- Valid staff ID accepted without an exception.

The mock did not execute real SQL.

The script also did not independently enforce a nonzero
process exit code for every printed failure.

Consequently, the printed results were inspected rather
than relying solely on the process exit code.

### 8.6 Batch 12A.4 — Database fixture inspection

The available attendance records and database account
permissions were inspected.

Observed attendance record counts:

| Staff ID | Record Count |
|---|---:|
| 1 | 4 |
| 2 | 1 |
| 3 | 0 |

The database account had SELECT, INSERT and UPDATE privileges
on the attendance database.

It did not have DELETE or CREATE TEMPORARY TABLES privileges
in the displayed grants.

The available fixtures were insufficient for the ten-record
boundary tests.

### 8.7 Batch 12A.5 — Transaction suitability inspection

The database table storage engines, attendance table
structure and visible triggers were inspected.

All four database tables used InnoDB.

The attendance table supported transactional operations.

The inspection established the required fields and
constraints for controlled attendance record insertion.

No triggers were returned by the inspection.

However, the database account did not have the TRIGGER
privilege, so the absence of triggers could not be
conclusively established.

### 8.8 Batch 12A.6 — Environment classification and authorization

QA confirmed that each team member installed MySQL locally
and imported the shared database schema into their own
database instance.

The project repository and database schema were shared.

The tested database instance was local to the QA laptop.

QA explicitly authorized the insertion of seven uncommitted
test records followed by a transaction rollback.

The potential advancement of the auto-increment counter
was explained before execution.

### 8.9 Batch 12A.7 — Boundary testing

The actual recent attendance records query was executed
against the local MySQL database.

The following record counts were tested:

- Four existing records.
- Nine available records.
- Exactly ten available records.
- Eleven available records.
- Four records after rollback.

The script reported:

```text
Passed: 12
Failed: 0
Test exit code: 0
```

The original attendance rows were restored.

### 8.10 Batch 12A.8 — Post-rollback verification

An independent read-only database inspection confirmed:

- Five original attendance records remained.
- Original record IDs 1 through 5 remained.
- No temporary records with IDs 1009 through 1015 remained.
- The auto-increment counter advanced to 1016.

Six unexpected empty, untracked repository files were
also investigated.

### 8.11 Batch 12A.9 — Repository cleanup

The six empty, untracked files were removed after verifying
that each was a regular, empty, untracked file and not a
symbolic link.

The working tree returned to a clean state.

Local QA3 and the locally known origin/QA3 reference
showed zero commits ahead and zero commits behind.

### 8.12 Batch 12A.10 — Returned field validation

All five existing attendance records were inspected using
the actual query function.

The script verified the returned fields and PHP data types.

The script reported:

```text
Passed: 32
Failed: 0
Test exit code: 0
```

All eleven formal ST-04 test cases had passing evidence
within their defined scopes.

---

## 9. Environment

### 9.1 Project technology stack

| Component | Technology |
|---|---|
| Frontend | HTML, CSS and JavaScript |
| Backend | PHP |
| Database | MySQL |
| Database Access | PDO |
| Authentication | PHP Sessions |
| Version Control | Git and GitHub |
| Deployment Provider | xneelo |

### 9.2 Final testing environment

| Component | Details |
|---|---|
| Operating System | Windows |
| Terminal | Git Bash — UCRT64 |
| PHP Version | 8.6.0 |
| MySQL Version | 8.0.46 |
| Database Host | 127.0.0.1 |
| Database Port | 3307 |
| Database Name | attendance_db |
| Database Account | attendance_app |
| Database Storage Engine | InnoDB |
| Application Timezone | Africa/Johannesburg |
| Local PHP Server | 127.0.0.1:8080 |
| QA Branch | QA3 |
| Final Testing Commit | be2bb1f |
| Testing Date | 5 December 2026 |

Database credentials are intentionally excluded from this
report.

### 9.3 Local repository

```text
~/OneDrive/Documents/Projects/Group/Digital-attendance-tracking-system-php
```

### 9.4 Database environment classification

| Component | Classification |
|---|---|
| GitHub Repository | Shared |
| Database Schema | Shared |
| MySQL Server | Local |
| Database Instance | Local |
| Attendance Data | Local Test Fixtures |
| Production Database | Outside Testing Scope |

The local database classification was established through
environment inspection and QA confirmation that team
members installed their own MySQL instances.

### 9.5 Database permissions

The displayed database grants were:

```sql
GRANT USAGE ON *.* TO `attendance_app`@`127.0.0.1`
GRANT SELECT, INSERT, UPDATE ON `attendance_db`.* TO `attendance_app`@`127.0.0.1`
```

| Permission | Observed Availability |
|---|---|
| SELECT | Granted |
| INSERT | Granted |
| UPDATE | Granted |
| DELETE | Not granted |
| CREATE | Not granted |
| CREATE TEMPORARY TABLES | Not granted |
| DROP | Not granted |
| TRIGGER | Not granted |

The permission inspection established that permanent test
record insertion would be unsuitable because the application
account could not subsequently delete those records.

Transaction-based insertion was selected instead.

---

## 10. Implementation Files

### 10.1 Primary implementation

```text
backend/includes/dashboard-queries.php
```

Relevant function:

```php
getRecentAttendanceRecords(PDO $pdo, int $staffId): array
```

### 10.2 Dashboard endpoint

```text
backend/api/employee/dashboard.php
```

The endpoint consumes the query result and prepares the
final dashboard HTTP response.

### 10.3 Database connection

```text
backend/config/database.php
```

The database connection provides the PDO instance used
during live query testing.

### 10.4 Developer test files

```text
tests/dashboard-queries-test.php
tests/dashboard-live-test.php
```

### 10.5 API documentation

```text
backend/docs/api-dashboard.md
```

The API documentation provides the expected recent attendance
record structure.

The documented endpoint location requires separate
verification under ST-07 because the implementation was
relocated.

### 10.6 Relevant implementation excerpt

The following function was inspected during Batch 12A.1:

```php
function getRecentAttendanceRecords(PDO $pdo, int $staffId): array
{
    if ($staffId <= 0) {
        throw new InvalidArgumentException('Invalid staff ID.');
    }

    $timezone = new DateTimeZone('Africa/Johannesburg');
    $now = new DateTimeImmutable('now', $timezone);
    $nowTime = $now->format('Y-m-d H:i:s');

    $sql = "
        SELECT
            a.record_id,
            a.clock_in,
            a.clock_out,
            ROUND(
                TIMESTAMPDIFF(
                    SECOND,
                    a.clock_in,
                    LEAST(
                        COALESCE(a.clock_out, :now_time_open),
                        :now_time_cap
                    )
                ) / 3600,
                2
            ) AS hours,
            CASE
                WHEN EXISTS (
                    SELECT 1
                    FROM audit_logs al
                    WHERE al.record_id = a.record_id
                ) THEN TRUE
                ELSE FALSE
            END AS is_corrected
        FROM attendance a
        WHERE a.staff_id = :staff_id
        ORDER BY a.clock_in DESC
        LIMIT 10
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'now_time_open' => $nowTime,
        'now_time_cap' => $nowTime,
        'staff_id' => $staffId
    ]);

    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return array_map(function ($record) {
        return [
            'record_id' => (int) $record['record_id'],
            'clock_in' => $record['clock_in'],
            'clock_out' => $record['clock_out'],
            'hours' => $record['hours'] !== null
                ? (float) $record['hours']
                : null,
            'is_corrected' => (bool) $record['is_corrected']
        ];
    }, $records);
}
```

Whitespace has been formatted for readability.

The implementation was inspected rather than modified.

### 10.7 Implementation analysis

The function validates that the staff identifier is positive.

It creates a current timestamp using the Africa/Johannesburg
timezone.

The SQL query:

- Selects attendance records.
- Filters records using the supplied staff identifier.
- Calculates attendance duration in hours.
- Detects whether an associated audit log exists.
- Orders records by descending clock-in timestamp.
- Limits the result to ten records.

The PHP mapping converts the returned values into a
consistent application-level structure.

The staff identifier and current timestamps are supplied
through prepared statement parameters.

The use of prepared statements was established through
source inspection.

This subtask does not claim exhaustive security testing
of every possible database input.

---

## 11. Preconditions

### 11.1 General preconditions

- The project repository is available locally.
- The QA3 branch contains the integrated dashboard query
  implementation.
- PHP is installed and available from the terminal.
- PDO and the MySQL PDO driver are available.
- The local MySQL server is running.
- Database credentials are configured locally.
- The attendance database schema has been imported.
- Existing test employee accounts are available.
- Existing attendance fixtures are available.

### 11.2 Employee fixtures

| Staff ID | Name | Role | Attendance Records |
|---|---|---|---:|
| 1 | Test Staff | Staff | 4 |
| 2 | Other Staff | Staff | 1 |
| 3 | Test Manager | Manager | 0 |

Staff ID 3 was used only to verify empty-result handling
at query level.

Its use does not establish that a manager is authorized
to access the Employee Dashboard.

### 11.3 Original attendance fixtures

| Record ID | Staff ID | Clock In | Clock Out |
|---|---|---|---|
| 1 | 1 | 2026-11-29 08:00:00 | 2026-11-29 16:00:00 |
| 2 | 1 | 2026-11-30 08:00:00 | 2026-11-30 17:00:00 |
| 3 | 1 | 2026-12-01 09:00:00 | 2026-12-01 17:00:00 |
| 4 | 1 | 2026-12-02 08:00:00 | NULL |
| 5 | 2 | 2026-12-01 08:00:00 | 2026-12-01 16:00:00 |

### 11.4 Attendance table structure

The attendance table was inspected using:

```sql
SHOW CREATE TABLE attendance;
```

Observed structure:

```sql
CREATE TABLE `attendance` (
  `record_id` int unsigned NOT NULL AUTO_INCREMENT,
  `staff_id` int unsigned NOT NULL,
  `clock_in` datetime NOT NULL,
  `clock_out` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`record_id`),
  KEY `idx_attendance_staff_clockin` (`staff_id`,`clock_in`),
  KEY `idx_attendance_staff_clockout` (`staff_id`,`clock_out`),
  CONSTRAINT `fk_attendance_staff`
    FOREIGN KEY (`staff_id`)
    REFERENCES `staff` (`staff_id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
  CONSTRAINT `chk_attendance_clock_order`
    CHECK (((`clock_out` is null) or (`clock_out` >= `clock_in`)))
) ENGINE=InnoDB AUTO_INCREMENT=1009
  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

Line wrapping has been adjusted for readability.

### 11.5 Transaction-specific preconditions

Before inserting temporary boundary fixtures:

- The database was confirmed to be local.
- QA explicitly authorized the temporary inserts.
- The attendance table was confirmed to use InnoDB.
- INSERT permission was confirmed.
- The original attendance rows were captured.
- The expected baseline was five total attendance rows.
- Staff A had exactly four records.
- Staff B had exactly one record.
- All inserts were performed inside one transaction.
- The query used the same PDO connection as the transaction.
- No transaction commit was permitted.

The auto-increment side effect was accepted before execution.

The absence of database triggers remained unverified.

---

## 12. Testing Approach

### 12.1 Static implementation inspection

The PHP query function was inspected to establish its
intended behaviour and identify relevant test conditions.

The inspection focused on:

- Input validation.
- Prepared statement parameters.
- Employee filtering.
- Record ordering.
- Maximum record limit.
- Duration calculations.
- Corrected-entry detection.
- Returned data types.

Static inspection was not treated as a substitute for
runtime verification.

### 12.2 Live database testing

The actual query function was executed using a PDO
connection to the local MySQL database.

Returned attendance records were compared against the
existing database fixtures.

This established actual query behaviour rather than
mocked behaviour.

### 12.3 Positive testing

Valid employee identifiers were supplied to the query.

The returned records were inspected for:

- Correct employee ownership.
- Expected record count.
- Correct ordering.
- Correct completed durations.
- Correct field names.
- Correct field types.

### 12.4 Negative testing

A staff identifier of zero was supplied through the
developer-provided mocked query test.

The expected result was an InvalidArgumentException.

Broader malformed-session behaviour was tested under
ST-02 and is not duplicated as a new ST-04 execution.

### 12.5 Boundary value analysis

The maximum permitted result size is ten records.

The following boundary conditions were selected:

| Boundary | Available Records | Expected Returned |
|---|---:|---:|
| Below boundary | 9 | 9 |
| Exact boundary | 10 | 10 |
| Above boundary | 11 | 10 |

The original four-record fixture provided an additional
below-limit baseline.

The nine-record scenario was supporting boundary evidence
for TC-05 rather than a newly numbered formal test case.

### 12.6 Transaction-based fixture creation

The database did not initially contain sufficient
attendance records for boundary testing.

The application database account could insert records
but could not delete them.

A controlled transaction was therefore used to create
temporary fixtures.

The transaction-based approach was selected because:

- The database was local.
- The attendance table used InnoDB.
- The actual query could use the same PDO connection.
- Rollback could remove uncommitted inserted rows.
- Existing records did not need to be updated or deleted.

The approach was explicitly authorized by QA.

### 12.7 Transaction safety controls

The boundary test incorporated the following controls:

1. Capture all original attendance rows.
2. Verify the expected original record counts.
3. Abort before insertion if the baseline differs.
4. Begin a database transaction.
5. Insert temporary attendance records.
6. Execute the actual recent attendance query.
7. Verify the expected record counts and IDs.
8. Verify Staff B's returned records remain unchanged.
9. Attempt rollback in a finally block.
10. Compare all original attendance rows after rollback.
11. Verify the original query results are restored.
12. Perform a separate read-only post-rollback inspection.

No application source files were modified.

No permanent attendance record insertion was intended.

### 12.8 HTTP regression evidence

Previously executed authenticated dashboard HTTP requests
were reused where relevant.

This supplied supporting evidence for:

- Employee-specific records.
- Completed record durations.
- Open attendance record representation.
- Corrected-entry indicators.

These requests were not repeated unnecessarily.

The HTTP requests used controlled authenticated sessions
rather than the complete normal login flow.

### 12.9 Returned data structure validation

The actual query result was inspected using PHP type
checking functions.

The following checks were applied to each returned record:

```php
array_keys($record)
is_int($record["record_id"])
is_string($record["clock_in"])
is_string($record["clock_out"])
is_null($record["clock_out"])
is_float($record["hours"])
is_null($record["hours"])
is_bool($record["is_corrected"])
```

Exact field order was also checked as a conservative
implementation assertion.

A difference in associative field order alone would not
necessarily establish an API contract defect.

### 12.10 Evidence counting

Formal test cases and automated assertions are separate
measurement units.

The boundary script produced twelve assertions.

The field validation script produced thirty-two assertions.

These forty-four assertions support the eleven formal
test cases.

Previously executed developer tests and HTTP requests
are shared supporting evidence and are not counted again
as new formal ST-04 executions.

---

## 13. Test Execution

### 13.1 TC-01 — Retrieve Staff A attendance records

#### Test information

| Field | Details |
|---|---|
| Test ID | TC-01 |
| Full Test Reference | S2-22 ST-04 TC-01 |
| Test Type | Positive Functional and Data Isolation |
| Test Level | Database Query and Supporting HTTP Evidence |
| Staff ID | 1 |
| Final Status | Pass |

#### Objective

Verify that the query retrieves attendance records
belonging to Staff A only.

#### Preconditions

Staff A exists and has four attendance records.

Staff B exists and has one separate attendance record.

#### Test steps

1. Establish a PDO database connection.
2. Execute getRecentAttendanceRecords using staff ID 1.
3. Inspect the returned attendance record count.
4. Inspect the returned record identifiers.
5. Compare the returned identifiers with the database
   fixtures.
6. Verify that Staff B's attendance record is absent.

#### Expected result

The query returns four attendance records belonging to
Staff A.

Staff B's attendance record is excluded.

#### Actual result

The query returned four records.

Observed record identifiers:

```text
4, 3, 2, 1
```

The developer live database test independently verified
that each returned record belonged to staff ID 1.

The boundary test baseline returned the same four
identifiers.

The final field validation test also returned four
Staff A records.

#### Result

Pass.

#### Evidence

- Initial query testing.
- Authenticated Staff A HTTP response.
- Developer live database test.
- Batch 12A.7 baseline verification.
- Batch 12A.10 field validation.

#### Notes

This test establishes employee-specific filtering when
the function receives staff ID 1.

It does not independently establish session authorization.

---

### 13.2 TC-02 — Retrieve Staff B attendance records

#### Test information

| Field | Details |
|---|---|
| Test ID | TC-02 |
| Full Test Reference | S2-22 ST-04 TC-02 |
| Test Type | Positive Functional and Data Isolation |
| Test Level | Database Query and Supporting HTTP Evidence |
| Staff ID | 2 |
| Final Status | Pass |

#### Objective

Verify that the query retrieves attendance records
belonging to Staff B only.

#### Preconditions

Staff B exists and has one attendance record.

Staff A exists and has four separate attendance records.

#### Test steps

1. Establish a PDO database connection.
2. Execute getRecentAttendanceRecords using staff ID 2.
3. Inspect the returned record count.
4. Inspect the returned record identifier.
5. Compare the result against the database fixtures.
6. Verify that Staff A's records are absent.

#### Expected result

The query returns one attendance record belonging to
Staff B.

Staff A's attendance records are excluded.

#### Actual result

The query returned one record.

Observed record identifier:

```text
5
```

The developer live database test verified that record 5
belonged to staff ID 2.

During the transaction-based boundary test, Staff B's
returned records remained unchanged while additional
temporary records were inserted for Staff A.

#### Result

Pass.

#### Evidence

- Initial query testing.
- Authenticated Staff B HTTP response.
- Developer live database test.
- Batch 12A.7 Staff B isolation assertion.
- Batch 12A.10 field validation.

#### Notes

The transaction-based test provides additional evidence
that increasing Staff A's attendance record count does
not affect Staff B's query result.

---

### 13.3 TC-03 — Verify newest-to-oldest ordering

#### Test information

| Field | Details |
|---|---|
| Test ID | TC-03 |
| Full Test Reference | S2-22 ST-04 TC-03 |
| Test Type | Functional and Ordering |
| Test Level | Database Query |
| Staff ID | 1 |
| Final Status | Pass |

#### Objective

Verify that attendance records are returned in descending
clock-in timestamp order.

#### Preconditions

Staff A has multiple attendance records with distinct
clock-in timestamps.

#### Test steps

1. Execute the recent attendance records query.
2. Inspect the clock-in timestamps of returned records.
3. Compare the order against the original database
   fixtures.
4. Repeat the comparison during boundary testing.

#### Expected result

The newest attendance record appears first.

The oldest returned attendance record appears last.

#### Actual result

The original attendance records were returned in the
following order:

| Position | Record ID | Clock In |
|---|---|---|
| 1 | 4 | 2026-12-02 08:00:00 |
| 2 | 3 | 2026-12-01 09:00:00 |
| 3 | 2 | 2026-11-30 08:00:00 |
| 4 | 1 | 2026-11-29 08:00:00 |

The transaction-based boundary test also confirmed correct
ordering at nine, ten and eleven available records.

Observed assertion:

```text
[PASS] Correct record IDs in newest-to-oldest order
```

#### Result

Pass.

#### Evidence

- Initial query testing.
- Batch 12A.1 implementation inspection.
- Batch 12A.7 ordering assertions.
- Batch 12A.10 returned record inspection.

#### Notes

The tested fixtures contained distinct clock-in timestamps.

Relative ordering for identical clock-in timestamps was
not dynamically verified.

---

### 13.4 TC-04 — Retrieve records for an employee without attendance

#### Test information

| Field | Details |
|---|---|
| Test ID | TC-04 |
| Full Test Reference | S2-22 ST-04 TC-04 |
| Test Type | Empty Result and Edge Case |
| Test Level | Database Query |
| Staff ID | 3 |
| Final Status | Pass |

#### Objective

Verify that an existing employee without attendance
records receives an empty result.

#### Preconditions

Staff ID 3 exists in the staff table.

No attendance records belong to staff ID 3.

#### Test steps

1. Confirm that staff ID 3 has no attendance records.
2. Execute getRecentAttendanceRecords using staff ID 3.
3. Inspect the returned result.
4. Verify that no attendance records are returned.
5. Verify that the query completes successfully.

#### Expected result

An empty attendance records array is returned.

No query exception occurs.

#### Actual result

The developer live database test reported zero returned
attendance records for staff ID 3.

The empty-result assertion passed.

The developer live database test completed with:

```text
Passed: 8
Failed: 0
All database query isolation tests passed.
```

The process exit code was zero.

A separate database record count inspection confirmed:

```text
Staff ID: 3 | Records: 0
```

#### Result

Pass.

#### Evidence

- Developer live database test.
- Batch 12A.4 attendance record count inspection.

#### Notes

Staff ID 3 has the manager role.

The scenario verifies empty-result handling at query level
only.

An authenticated staff-role account without attendance
records was not used to verify the same scenario through
the HTTP endpoint.

---

### 13.5 TC-05 — Retrieve fewer than ten records

#### Test information

| Field | Details |
|---|---|
| Test ID | TC-05 |
| Full Test Reference | S2-22 ST-04 TC-05 |
| Test Type | Boundary Value and Functional |
| Test Level | Database Query |
| Staff ID | 1 |
| Final Status | Pass |

#### Objective

Verify that the query returns every available attendance
record when the employee has fewer than ten records.

#### Preconditions

Staff A initially has four attendance records.

Temporary boundary fixtures may be inserted inside the
authorized transaction.

#### Test steps

1. Execute the query using the original four-record
   fixture.
2. Verify that four records are returned.
3. Begin the authorized transaction.
4. Insert five additional attendance records for Staff A.
5. Execute the query again.
6. Verify that nine records are returned.
7. Verify the returned record identifiers and ordering.

#### Expected result

When four records are available, four records are returned.

When nine records are available, nine records are returned.

No available record is incorrectly excluded.

#### Actual result

Original baseline:

```text
Available records: 4
Returned records: 4
Returned IDs: 4, 3, 2, 1
[PASS] Expected record count: 4
[PASS] Correct record IDs in newest-to-oldest order
```

Below-boundary result:

```text
BELOW BOUNDARY: 9 RECORDS

Available records: 9
Returned records: 9
Returned IDs: 4, 3, 2, 1, 1013, 1012, 1011, 1010, 1009
[PASS] Expected record count: 9
[PASS] Correct record IDs in newest-to-oldest order
```

All available records were returned.

#### Result

Pass.

#### Evidence

Batch 12A.7 transaction-based boundary test.

#### Notes

The nine-record test provides boundary evidence immediately
below the maximum permitted result size.

It is supporting evidence for TC-05 and is not a separate
formal test case.

---

### 13.6 TC-06 — Retrieve exactly ten records

#### Test information

| Field | Details |
|---|---|
| Test ID | TC-06 |
| Full Test Reference | S2-22 ST-04 TC-06 |
| Test Type | Boundary Value |
| Test Level | Database Query |
| Staff ID | 1 |
| Final Status | Pass |

#### Objective

Verify that the query returns all ten attendance records
when exactly ten records are available.

#### Preconditions

Staff A initially has four attendance records.

An authorized database transaction is active.

Five temporary records have already been inserted.

#### Test steps

1. Insert one additional temporary attendance record.
2. Confirm that ten attendance records are available.
3. Execute getRecentAttendanceRecords using staff ID 1.
4. Inspect the returned record count.
5. Inspect the returned record identifiers.
6. Verify that every available record is returned.
7. Verify newest-to-oldest ordering.

#### Expected result

Exactly ten attendance records are returned.

No available record is incorrectly excluded.

#### Actual result

```text
EXACT BOUNDARY: 10 RECORDS

Available records: 10
Returned records: 10
Returned IDs: 4, 3, 2, 1, 1014, 1013, 1012, 1011, 1010, 1009
[PASS] Expected record count: 10
[PASS] Correct record IDs in newest-to-oldest order
```

The query returned all ten available records.

#### Result

Pass.

#### Evidence

Batch 12A.7 transaction-based boundary test.

#### Notes

This test executes the actual MySQL query function.

It does not execute the HTTP endpoint with ten committed
attendance records.

---

### 13.7 TC-07 — Retrieve more than ten records

#### Test information

| Field | Details |
|---|---|
| Test ID | TC-07 |
| Full Test Reference | S2-22 ST-04 TC-07 |
| Test Type | Boundary Value and Record Limit |
| Test Level | Database Query |
| Staff ID | 1 |
| Final Status | Pass |

#### Objective

Verify that the query returns only the ten most recent
attendance records when more than ten records are
available.

#### Preconditions

Staff A initially has four attendance records.

An authorized database transaction is active.

Six temporary attendance records have already been
inserted.

#### Test steps

1. Insert one additional temporary attendance record.
2. Confirm that eleven attendance records are available.
3. Execute getRecentAttendanceRecords using staff ID 1.
4. Inspect the returned record count.
5. Compare returned record identifiers with the ten most
   recent database records.
6. Verify that the oldest attendance record is excluded.
7. Verify that Staff B's returned records remain unchanged.
8. Roll back the transaction.
9. Verify that the original attendance rows are restored.

#### Expected result

Eleven attendance records are available.

Only the ten most recent records are returned.

The oldest attendance record is excluded.

Staff B's returned records remain unchanged.

The temporary fixtures are removed through rollback.

#### Actual result

```text
ABOVE BOUNDARY: 11 RECORDS

Available records: 11
Returned records: 10
Returned IDs: 4, 3, 2, 1, 1015, 1014, 1013, 1012, 1011, 1010
[PASS] Expected record count: 10
[PASS] Correct record IDs in newest-to-oldest order
```

The excluded attendance record was:

```text
1009
```

Record 1009 had the oldest clock-in timestamp among the
eleven available records.

Staff B isolation result:

```text
STAFF B ISOLATION
[PASS] Staff B records remain unchanged
```

Transaction result:

```text
Transaction rolled back successfully.
```

Post-rollback result:

```text
POST-ROLLBACK VERIFICATION
[PASS] All original attendance records remain unchanged

Available records: 4
Returned records: 4
Returned IDs: 4, 3, 2, 1
[PASS] Expected record count: 4
[PASS] Correct record IDs in newest-to-oldest order
```

#### Result

Pass.

#### Evidence

- Batch 12A.7 transaction-based boundary test.
- Batch 12A.8 independent post-rollback verification.

#### Notes

The test confirms that the query returns the ten most
recent records rather than an arbitrary selection of ten
records.

The temporary records were visible to the query because
the inserts and query execution used the same PDO
connection and transaction.

The HTTP endpoint was not tested with eleven records.

---

### 13.8 TC-08 — Verify completed record duration

#### Test information

| Field | Details |
|---|---|
| Test ID | TC-08 |
| Full Test Reference | S2-22 ST-04 TC-08 |
| Test Type | Functional and Calculation |
| Test Level | Database Query and Supporting HTTP Evidence |
| Staff IDs | 1 and 2 |
| Final Status | Pass |

#### Objective

Verify that completed attendance records contain correctly
calculated durations in hours.

#### Preconditions

Completed attendance records exist for Staff A and
Staff B.

Each completed record has a clock-in and clock-out
timestamp.

#### Test steps

1. Retrieve Staff A's recent attendance records.
2. Retrieve Staff B's recent attendance records.
3. Identify completed attendance records.
4. Calculate expected durations using the original
   clock-in and clock-out timestamps.
5. Compare expected durations against returned values.

#### Expected result

Each completed attendance record contains the correct
elapsed duration in hours.

#### Actual result

| Record ID | Clock In | Clock Out | Expected Hours | Actual Hours | Result |
|---|---|---|---:|---:|---|
| 1 | 2026-11-29 08:00 | 2026-11-29 16:00 | 8.0 | 8.0 | Pass |
| 2 | 2026-11-30 08:00 | 2026-11-30 17:00 | 9.0 | 9.0 | Pass |
| 3 | 2026-12-01 09:00 | 2026-12-01 17:00 | 8.0 | 8.0 | Pass |
| 5 | 2026-12-01 08:00 | 2026-12-01 16:00 | 8.0 | 8.0 | Pass |

All four completed attendance records contained the
expected duration.

#### Result

Pass.

#### Evidence

- Initial direct query testing.
- Previously executed authenticated HTTP responses.
- Batch 12A.10 returned record inspection.

#### Notes

The tested completed records contain whole-hour durations.

This test does not independently establish fractional-hour
rounding behaviour for every possible duration.

Completed overnight attendance records were not part of
these fixtures.

Midnight rollover and cross-day allocation are covered
under ST-05.

---

### 13.9 TC-09 — Verify open attendance record representation

#### Test information

| Field | Details |
|---|---|
| Test ID | TC-09 |
| Full Test Reference | S2-22 ST-04 TC-09 |
| Test Type | Functional and Open Record Handling |
| Test Level | HTTP API |
| Staff ID | 1 |
| Record ID | 4 |
| Final Status | Pass |

#### Objective

Verify that an open attendance record is included in the
dashboard recent attendance records response and represented
according to the expected HTTP response contract.

#### Preconditions

Staff A has an open attendance record.

The open record has a clock-in timestamp and a null
clock-out value.

A controlled authenticated Staff A session is available.

#### Test steps

1. Establish a controlled authenticated Staff A session.
2. Send a GET request to the dashboard endpoint.
3. Inspect the HTTP response.
4. Locate the open attendance record.
5. Inspect the clock-out and hours fields.
6. Compare the response with the documented API contract.

#### Expected result

The dashboard returns the open attendance record.

The clock-out field is null.

The hours field is null in the final HTTP response.

The presence of the open record does not cause the
dashboard request to fail.

#### Actual result

Previously executed authenticated Staff A dashboard
requests returned HTTP 200.

The recent attendance records included record 4.

The relevant observed response fields were:

```json
{
  "record_id": 4,
  "clock_in": "2026-12-02 08:00:00",
  "clock_out": null,
  "hours": null,
  "is_corrected": false
}
```

This is a selected-field representation of the observed
HTTP response rather than the complete response body.

The query function itself returned a calculated duration
for the same open attendance record.

During Batch 12A.10, the query returned:

```php
array (
  'record_id' => 4,
  'clock_in' => '2026-12-02 08:00:00',
  'clock_out' => NULL,
  'hours' => 82.69,
  'is_corrected' => false,
)
```

#### Result

Pass at HTTP response level.

#### Evidence

- Authenticated Staff A HTTP regression requests.
- Batch 12A.10 query-level inspection.

#### Notes

The query-level hours value and HTTP-level hours value
are intentionally distinguished in this report.

The passing assessment establishes that the tested HTTP
response represents the open record using null hours.

It does not establish that allowing the open record to
accumulate elapsed hours across multiple calendar days
satisfies the intended business rule.

That requirement remains relevant to ST-03 and ST-05.

---

### 13.10 TC-10 — Reject invalid staff ID

#### Test information

| Field | Details |
|---|---|
| Test ID | TC-10 |
| Full Test Reference | S2-22 ST-04 TC-10 |
| Test Type | Negative and Input Validation |
| Test Level | Mocked PHP Query Function |
| Staff ID | 0 |
| Final Status | Pass |

#### Objective

Verify that the recent attendance records query rejects
a staff identifier of zero.

#### Preconditions

The developer-provided query test is available.

The recent attendance records query function is available.

#### Test steps

1. Inspect the staff identifier validation logic.
2. Execute the developer-provided mocked query test.
3. Observe the result for getRecentAttendanceRecords
   using staff ID zero.
4. Verify that the expected exception is raised.

#### Expected result

The function rejects staff ID zero by raising an
InvalidArgumentException.

The invalid identifier must not proceed to normal
attendance record retrieval.

#### Actual result

The inspected implementation contains:

```php
if ($staffId <= 0) {
    throw new InvalidArgumentException('Invalid staff ID.');
}
```

The developer-provided mocked query test reported a
passing invalid-ID check for the recent attendance
records query.

The test script completed with six printed passing
checks across the three dashboard query functions.

#### Result

Pass for the tested zero-ID scenario.

#### Evidence

- Batch 12A.1 implementation inspection.
- Batch 12A.2 developer mocked query test.

#### Notes

The developer test uses a mocked PDO implementation.

This specific execution verifies the function's input
validation rather than live SQL behaviour.

Negative identifiers and other malformed identifier
types were not independently exercised as part of this
formal ST-04 test case.

The HTTP endpoint's handling of zero and negative session
staff identifiers remains defective under BUG-S2-22-02.

The passing query-level validation result does not close
that endpoint-level bug.

---

### 13.11 TC-11 — Verify returned record fields and types

#### Test information

| Field | Details |
|---|---|
| Test ID | TC-11 |
| Full Test Reference | S2-22 ST-04 TC-11 |
| Test Type | Data Structure and Type Validation |
| Test Level | Database Query |
| Staff IDs | 1 and 2 |
| Final Status | Pass |

#### Objective

Verify that the actual recent attendance records query
returns the expected fields and PHP data types.

#### Preconditions

Staff A has four attendance records.

Staff B has one attendance record.

The actual query function and live database connection
are available.

#### Expected field structure

| Field | Expected PHP Type |
|---|---|
| record_id | Integer |
| clock_in | String |
| clock_out | String or NULL |
| hours | Float or NULL |
| is_corrected | Boolean |

#### Test steps

1. Establish a PDO database connection.
2. Execute the query for staff ID 1.
3. Verify the expected four-record fixture count.
4. Inspect every returned attendance record.
5. Verify that the expected fields are present.
6. Verify that record_id is an integer.
7. Verify that clock_in is a string.
8. Verify that clock_out is a string or null.
9. Verify that hours is a float or null.
10. Verify that is_corrected is a boolean.
11. Execute the query for staff ID 2.
12. Verify the expected one-record fixture count.
13. Repeat the field and type checks.
14. Inspect the assertion summary and process exit code.

#### Expected result

All five attendance records contain the expected fields
and PHP data types.

All thirty-two assertions pass.

The process exits with code zero.

#### Actual result

Staff A returned four attendance records.

Staff B returned one attendance record.

Observed record values:

| Record ID | Staff ID | Clock Out Type | Hours | Hours Type | Corrected |
|---|---|---|---:|---|---|
| 4 | 1 | NULL | 82.69 | Float | False |
| 3 | 1 | String | 8.0 | Float | False |
| 2 | 1 | String | 9.0 | Float | True |
| 1 | 1 | String | 8.0 | Float | False |
| 5 | 2 | String | 8.0 | Float | False |

Every record passed the six field and type assertions.

Both employee fixture count assertions passed.

Observed summary:

```text
TEST SUMMARY
Passed: 32
Failed: 0
Test exit code: 0
```

#### Result

Pass.

#### Evidence

Batch 12A.10 live field and type validation.

#### Notes

The test verifies PHP-level types.

It does not establish that every permitted nullable field
value was observed.

In particular, the query returned a numeric duration for
the open attendance record rather than null hours.

The final HTTP response structure is assessed separately
under ST-07.

---

## 14. Additional Observations

### 14.1 Forgotten clock-out behaviour

Record 4 remained open from:

```text
2026-12-02 08:00:00
```

During final query field validation, its calculated
duration was:

```text
82.69 hours
```

The value is consistent with the implementation's
continuous elapsed-time calculation for an open
attendance record.

However, the intended business treatment of a forgotten
clock-out remains unresolved.

Possible business-rule decisions include:

- Continuing to accumulate elapsed time.
- Applying a maximum shift duration.
- Closing the attendance record at a defined boundary.
- Requiring a manual correction.
- Excluding some elapsed time from attendance totals.

These are possible policy approaches, not confirmed
project requirements.

No new defect classification is assigned solely from
the observed duration.

### 14.2 Open record query and HTTP representation

The query returns a numeric elapsed duration for an
open attendance record.

The HTTP endpoint returns null for that record's
individual hours field.

This means the query result and final HTTP response
are not identical structures.

The difference must be considered when assessing
the dashboard API contract.

### 14.3 Employee-specific filtering and authorization

The query correctly filters attendance records by
staff identifier.

However, the function itself does not determine whether
the caller is authenticated or authorized to access the
specified employee.

The endpoint remains responsible for authorization.

Existing session validation bugs must therefore remain
open independently of this passing query assessment.

### 14.4 Boundary test scope

The boundary tests used eleven available attendance
records for Staff A.

This verifies the first value above the maximum
ten-record limit.

Larger datasets and database performance were not
tested.

The test establishes functional limit behaviour rather
than performance or scalability.

### 14.5 Transaction rollback

The transaction successfully removed the seven temporary
attendance records.

A full attendance-row snapshot comparison passed.

A separate read-only inspection confirmed that the
temporary record identifiers were no longer present.

No existing attendance record was intentionally updated
or deleted.

### 14.6 Auto-increment side effect

Before boundary testing:

```text
AUTO_INCREMENT=1009
```

After rollback:

```text
AUTO_INCREMENT=1016
```

The counter advanced by seven.

This was the anticipated and authorized persistent
database metadata side effect.

The counter was not reset.

### 14.7 Trigger visibility limitation

The trigger inspection returned no visible triggers.

The application database account did not have the
TRIGGER privilege.

Consequently, the absence of database triggers could
not be conclusively established.

The post-rollback snapshot comparison covered the
attendance table rather than every database table.

The report therefore does not claim that every possible
database side effect was independently excluded.

### 14.8 Unexpected untracked repository files

After the boundary test, Git reported:

```text
?? Array
?? InnoDB
?? attendance
?? audit_logs
?? password_reset_tokens
?? staff
```

The files were investigated before removal.

Each file was confirmed to be:

- A regular file.
- Empty.
- Untracked.

The filenames corresponded to values displayed during
the earlier database structure inspection.

Accidental interpretation of pasted PHP output as
shell commands was considered the likely explanation.

The exact creation history was not independently
established.

The files were removed using explicit filenames and
conditional checks.

The working tree returned to a clean state.

This incident was classified as a local terminal or
filesystem artifact rather than an application bug.

---

## 15. Evidence

### 15.1 Implementation inspection evidence

Relevant implementation:

```text
backend/includes/dashboard-queries.php
```

Relevant query:

```php
getRecentAttendanceRecords(PDO $pdo, int $staffId): array
```

Relevant SQL clauses:

```sql
WHERE a.staff_id = :staff_id
ORDER BY a.clock_in DESC
LIMIT 10
```

Relevant validation:

```php
if ($staffId <= 0) {
    throw new InvalidArgumentException('Invalid staff ID.');
}
```

### 15.2 Database fixture inspection command

```bash
php -r '
require "backend/config/database.php";
$pdo = getDatabaseConnection();

echo "Attendance record counts:\n";

$sql = "SELECT s.staff_id, COUNT(a.record_id) AS record_count
        FROM staff s
        LEFT JOIN attendance a ON a.staff_id = s.staff_id
        GROUP BY s.staff_id
        ORDER BY s.staff_id";

foreach ($pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC) as $row) {
    echo "Staff ID: " . $row["staff_id"] .
         " | Records: " . $row["record_count"] . PHP_EOL;
}

echo "\nDatabase permissions:\n";

foreach ($pdo->query("SHOW GRANTS FOR CURRENT_USER")->fetchAll(PDO::FETCH_NUM) as $row) {
    echo $row[0] . PHP_EOL;
}
'
```

Observed output:

```text
Attendance record counts:
Staff ID: 1 | Records: 4
Staff ID: 2 | Records: 1
Staff ID: 3 | Records: 0

Database permissions:
GRANT USAGE ON *.* TO `attendance_app`@`127.0.0.1`
GRANT SELECT, INSERT, UPDATE ON `attendance_db`.* TO `attendance_app`@`127.0.0.1`
```

### 15.3 Transaction suitability inspection

Executed inspection:

```bash
php -r '
require "backend/config/database.php";
$pdo = getDatabaseConnection();

echo "Table storage engines:\n";

$sql = "SELECT TABLE_NAME, ENGINE
        FROM information_schema.TABLES
        WHERE TABLE_SCHEMA = DATABASE()
        ORDER BY TABLE_NAME";

print_r($pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC));

echo "\nAttendance table structure:\n";

print_r($pdo->query("SHOW CREATE TABLE attendance")->fetch(PDO::FETCH_ASSOC));

echo "\nVisible database triggers:\n";

print_r($pdo->query("SHOW TRIGGERS")->fetchAll(PDO::FETCH_ASSOC));
'
```

Observed storage engines:

| Table | Engine |
|---|---|
| attendance | InnoDB |
| audit_logs | InnoDB |
| password_reset_tokens | InnoDB |
| staff | InnoDB |

Visible trigger output:

```text
Array
(
)
```

The trigger visibility limitation is documented in
Section 14.7.

### 15.4 Temporary boundary fixtures

The following temporary attendance records were inserted
for staff ID 1 inside the authorized transaction.

| Temporary Record ID | Clock In | Clock Out |
|---|---|---|
| 1009 | 2026-11-20 08:00:00 | 2026-11-20 16:00:00 |
| 1010 | 2026-11-21 08:00:00 | 2026-11-21 16:00:00 |
| 1011 | 2026-11-22 08:00:00 | 2026-11-22 16:00:00 |
| 1012 | 2026-11-23 08:00:00 | 2026-11-23 16:00:00 |
| 1013 | 2026-11-24 08:00:00 | 2026-11-24 16:00:00 |
| 1014 | 2026-11-25 08:00:00 | 2026-11-25 16:00:00 |
| 1015 | 2026-11-26 08:00:00 | 2026-11-26 16:00:00 |

These dates were selected because they precede the
existing Staff A attendance fixtures and contain distinct
clock-in timestamps.

The fixtures were created to verify query limits and
ordering.

They were not intended to represent actual employee
attendance or validate working-day policies.

### 15.5 Transaction-based boundary test script

The following script was executed during Batch 12A.7.

It was executed directly through PHP in the terminal.

No standalone test script file was added to the repository.

```bash
php <<'PHP'
<?php
require "backend/config/database.php";
require "backend/includes/dashboard-queries.php";

$pdo = getDatabaseConnection();

$passed = 0;
$failed = 0;

function checkResult($condition, $description)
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

function snapshot($pdo)
{
    return $pdo->query(
        "SELECT * FROM attendance ORDER BY record_id"
    )->fetchAll(PDO::FETCH_ASSOC);
}

function expectedIds($pdo, $staffId)
{
    $stmt = $pdo->prepare(
        "SELECT record_id FROM attendance
         WHERE staff_id = ?
         ORDER BY clock_in DESC"
    );

    $stmt->execute([$staffId]);

    return array_map("intval", $stmt->fetchAll(PDO::FETCH_COLUMN));
}

function verifyRecords($pdo, $staffId, $expectedCount)
{
    $allIds = expectedIds($pdo, $staffId);
    $records = getRecentAttendanceRecords($pdo, $staffId);
    $actualIds = array_column($records, "record_id");

    echo "\nAvailable records: " . count($allIds) . PHP_EOL;
    echo "Returned records: " . count($records) . PHP_EOL;
    echo "Returned IDs: " . implode(", ", $actualIds) . PHP_EOL;

    checkResult(
        count($records) === $expectedCount,
        "Expected record count: $expectedCount"
    );

    checkResult(
        $actualIds === array_slice($allIds, 0, 10),
        "Correct record IDs in newest-to-oldest order"
    );
}

$before = snapshot($pdo);
$staffAIds = expectedIds($pdo, 1);
$staffBIds = expectedIds($pdo, 2);

if (
    count($before) !== 5 ||
    count($staffAIds) !== 4 ||
    count($staffBIds) !== 1
) {
    fwrite(STDERR, "Unexpected baseline. Test aborted before insertion.\n");
    exit(1);
}

$staffBBefore = getRecentAttendanceRecords($pdo, 2);

echo "Original attendance records: " . count($before) . PHP_EOL;

try {
    verifyRecords($pdo, 1, 4);

    $pdo->beginTransaction();

    $insert = $pdo->prepare(
        "INSERT INTO attendance (staff_id, clock_in, clock_out)
         VALUES (?, ?, ?)"
    );

    for ($i = 1; $i <= 7; $i++) {
        $date = sprintf("2026-11-%02d", 19 + $i);

        $insert->execute([
            1,
            "$date 08:00:00",
            "$date 16:00:00"
        ]);

        if ($i === 5) {
            echo "\nBELOW BOUNDARY: 9 RECORDS\n";
            verifyRecords($pdo, 1, 9);
        }

        if ($i === 6) {
            echo "\nEXACT BOUNDARY: 10 RECORDS\n";
            verifyRecords($pdo, 1, 10);
        }

        if ($i === 7) {
            echo "\nABOVE BOUNDARY: 11 RECORDS\n";
            verifyRecords($pdo, 1, 10);
        }
    }

    echo "\nSTAFF B ISOLATION\n";

    checkResult(
        getRecentAttendanceRecords($pdo, 2) === $staffBBefore,
        "Staff B records remain unchanged"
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

echo "\nPOST-ROLLBACK VERIFICATION\n";

$after = snapshot($pdo);

checkResult(
    $before === $after,
    "All original attendance records remain unchanged"
);

verifyRecords($pdo, 1, 4);

echo "\nTEST SUMMARY\n";
echo "Passed: $passed\n";
echo "Failed: $failed\n";

exit($failed === 0 ? 0 : 1);
PHP

echo "Test exit code: $?"
```

This script is retained as historical execution evidence.

It must not be rerun against a shared or production
database without appropriate authorization and fixture
verification.

### 15.6 Transaction-based boundary test output

```text
Original attendance records: 5

Available records: 4
Returned records: 4
Returned IDs: 4, 3, 2, 1
[PASS] Expected record count: 4
[PASS] Correct record IDs in newest-to-oldest order

BELOW BOUNDARY: 9 RECORDS

Available records: 9
Returned records: 9
Returned IDs: 4, 3, 2, 1, 1013, 1012, 1011, 1010, 1009
[PASS] Expected record count: 9
[PASS] Correct record IDs in newest-to-oldest order

EXACT BOUNDARY: 10 RECORDS

Available records: 10
Returned records: 10
Returned IDs: 4, 3, 2, 1, 1014, 1013, 1012, 1011, 1010, 1009
[PASS] Expected record count: 10
[PASS] Correct record IDs in newest-to-oldest order

ABOVE BOUNDARY: 11 RECORDS

Available records: 11
Returned records: 10
Returned IDs: 4, 3, 2, 1, 1015, 1014, 1013, 1012, 1011, 1010
[PASS] Expected record count: 10
[PASS] Correct record IDs in newest-to-oldest order

STAFF B ISOLATION
[PASS] Staff B records remain unchanged

Transaction rolled back successfully.

POST-ROLLBACK VERIFICATION
[PASS] All original attendance records remain unchanged

Available records: 4
Returned records: 4
Returned IDs: 4, 3, 2, 1
[PASS] Expected record count: 4
[PASS] Correct record IDs in newest-to-oldest order

TEST SUMMARY
Passed: 12
Failed: 0
Test exit code: 0
```

### 15.7 Boundary assertion breakdown

| Verification | Assertions | Passed |
|---|---:|---:|
| Original four-record baseline | 2 | 2 |
| Nine-record boundary | 2 | 2 |
| Ten-record boundary | 2 | 2 |
| Eleven-record boundary | 2 | 2 |
| Staff B isolation | 1 | 1 |
| Original attendance snapshot comparison | 1 | 1 |
| Post-rollback four-record verification | 2 | 2 |
| Total | 12 | 12 |

### 15.8 Independent post-rollback inspection

The original attendance records were inspected using:

```sql
SELECT record_id, staff_id, clock_in, clock_out
FROM attendance
ORDER BY record_id;
```

Temporary record existence was checked using:

```sql
SELECT COUNT(*)
FROM attendance
WHERE record_id BETWEEN 1009 AND 1015;
```

The auto-increment counter was inspected using:

```sql
SELECT AUTO_INCREMENT
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE()
AND TABLE_NAME = 'attendance';
```

The final two statements are presented with normalized
SQL formatting.

Observed results:

```text
Remaining temporary records:
0

Current auto-increment value:
1016
```

Original attendance rows:

| Record ID | Staff ID | Clock In | Clock Out |
|---|---|---|---|
| 1 | 1 | 2026-11-29 08:00:00 | 2026-11-29 16:00:00 |
| 2 | 1 | 2026-11-30 08:00:00 | 2026-11-30 17:00:00 |
| 3 | 1 | 2026-12-01 09:00:00 | 2026-12-01 17:00:00 |
| 4 | 1 | 2026-12-02 08:00:00 | NULL |
| 5 | 2 | 2026-12-01 08:00:00 | 2026-12-01 16:00:00 |

### 15.9 Database restoration summary

| Verification | Before | After | Result |
|---|---:|---:|---|
| Total attendance records | 5 | 5 | Pass |
| Staff A records | 4 | 4 | Pass |
| Staff B records | 1 | 1 | Pass |
| Temporary attendance records | 0 | 0 | Pass |
| Original attendance row contents | Original snapshot | Identical snapshot | Pass |
| Auto-increment counter | 1009 | 1016 | Expected Side Effect |

### 15.10 Returned field validation script

The following script was executed during Batch 12A.10.

```bash
php <<'PHP'
<?php
require "backend/config/database.php";
require "backend/includes/dashboard-queries.php";

$pdo = getDatabaseConnection();

$passed = 0;
$failed = 0;

function checkResult($condition, $description)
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

$expectedFields = [
    "record_id",
    "clock_in",
    "clock_out",
    "hours",
    "is_corrected"
];

foreach ([1, 2] as $staffId) {
    $records = getRecentAttendanceRecords($pdo, $staffId);

    echo "\nStaff ID: $staffId\n";
    echo "Records returned: " . count($records) . PHP_EOL;

    checkResult(
        count($records) === ($staffId === 1 ? 4 : 1),
        "Expected fixture count"
    );

    foreach ($records as $record) {
        echo "\nRecord ID: " . $record["record_id"] . PHP_EOL;

        var_export($record);
        echo PHP_EOL;

        checkResult(
            array_keys($record) === $expectedFields,
            "Expected fields present"
        );

        checkResult(
            is_int($record["record_id"]),
            "record_id is an integer"
        );

        checkResult(
            is_string($record["clock_in"]),
            "clock_in is a string"
        );

        checkResult(
            is_string($record["clock_out"]) ||
            is_null($record["clock_out"]),
            "clock_out is a string or NULL"
        );

        checkResult(
            is_float($record["hours"]) ||
            is_null($record["hours"]),
            "hours is a float or NULL"
        );

        checkResult(
            is_bool($record["is_corrected"]),
            "is_corrected is a boolean"
        );
    }
}

echo "\nTEST SUMMARY\n";
echo "Passed: $passed\n";
echo "Failed: $failed\n";

exit($failed === 0 ? 0 : 1);
PHP

echo "Test exit code: $?"
```

### 15.11 Returned field validation output

```text
Staff ID: 1
Records returned: 4
[PASS] Expected fixture count

Record ID: 4
array (
  'record_id' => 4,
  'clock_in' => '2026-12-02 08:00:00',
  'clock_out' => NULL,
  'hours' => 82.69,
  'is_corrected' => false,
)
[PASS] Expected fields present
[PASS] record_id is an integer
[PASS] clock_in is a string
[PASS] clock_out is a string or NULL
[PASS] hours is a float or NULL
[PASS] is_corrected is a boolean

Record ID: 3
array (
  'record_id' => 3,
  'clock_in' => '2026-12-01 09:00:00',
  'clock_out' => '2026-12-01 17:00:00',
  'hours' => 8.0,
  'is_corrected' => false,
)
[PASS] Expected fields present
[PASS] record_id is an integer
[PASS] clock_in is a string
[PASS] clock_out is a string or NULL
[PASS] hours is a float or NULL
[PASS] is_corrected is a boolean

Record ID: 2
array (
  'record_id' => 2,
  'clock_in' => '2026-11-30 08:00:00',
  'clock_out' => '2026-11-30 17:00:00',
  'hours' => 9.0,
  'is_corrected' => true,
)
[PASS] Expected fields present
[PASS] record_id is an integer
[PASS] clock_in is a string
[PASS] clock_out is a string or NULL
[PASS] hours is a float or NULL
[PASS] is_corrected is a boolean

Record ID: 1
array (
  'record_id' => 1,
  'clock_in' => '2026-11-29 08:00:00',
  'clock_out' => '2026-11-29 16:00:00',
  'hours' => 8.0,
  'is_corrected' => false,
)
[PASS] Expected fields present
[PASS] record_id is an integer
[PASS] clock_in is a string
[PASS] clock_out is a string or NULL
[PASS] hours is a float or NULL
[PASS] is_corrected is a boolean

Staff ID: 2
Records returned: 1
[PASS] Expected fixture count

Record ID: 5
array (
  'record_id' => 5,
  'clock_in' => '2026-12-01 08:00:00',
  'clock_out' => '2026-12-01 16:00:00',
  'hours' => 8.0,
  'is_corrected' => false,
)
[PASS] Expected fields present
[PASS] record_id is an integer
[PASS] clock_in is a string
[PASS] clock_out is a string or NULL
[PASS] hours is a float or NULL
[PASS] is_corrected is a boolean

TEST SUMMARY
Passed: 32
Failed: 0
Test exit code: 0
```

### 15.12 Field validation assertion breakdown

| Verification | Assertions | Passed |
|---|---:|---:|
| Staff A fixture count | 1 | 1 |
| Staff A record 4 | 6 | 6 |
| Staff A record 3 | 6 | 6 |
| Staff A record 2 | 6 | 6 |
| Staff A record 1 | 6 | 6 |
| Staff B fixture count | 1 | 1 |
| Staff B record 5 | 6 | 6 |
| Total | 32 | 32 |

### 15.13 Repository cleanup evidence

Unexpected untracked files:

```text
?? Array
?? InnoDB
?? attendance
?? audit_logs
?? password_reset_tokens
?? staff
```

File inspection established that all six files were empty.

Cleanup command:

```bash
for f in Array InnoDB attendance audit_logs password_reset_tokens staff; do
    if [ -f "$f" ] &&
       [ ! -L "$f" ] &&
       [ ! -s "$f" ] &&
       [ "$(git status --porcelain -- "$f")" = "?? $f" ]; then
        rm -- "$f"
        echo "Removed: $f"
    else
        echo "Skipped: $f"
    fi
done

git status --short --branch

git rev-list --left-right --count HEAD...origin/QA3
```

Observed output:

```text
Removed: Array
Removed: InnoDB
Removed: attendance
Removed: audit_logs
Removed: password_reset_tokens
Removed: staff
## QA3...origin/QA3
0       0
```

### 15.14 Final testing repository state

Following final field validation:

```text
## QA3...origin/QA3
```

No tracked application source modifications were reported.

### 15.15 Evidence limitations

The evidence consists of:

- Source code inspection.
- Terminal commands.
- Observed terminal output.
- Previously executed HTTP response evidence.
- Developer test results.
- Database fixture comparisons.

No screenshots are required to establish the recorded
query-level results.

Historical HTTP evidence is summarized where complete raw
response transcripts are not reproduced.

The documented query results must not be interpreted as
production deployment verification.

---

## 16. Requirements Traceability

### 16.1 ST-04 requirement mapping

| Requirement | Related Test Cases | Verification Level | Assessment |
|---|---|---|---|
| Retrieve Staff A records | TC-01 | Query and HTTP | Pass |
| Retrieve Staff B records | TC-02 | Query and HTTP | Pass |
| Return newest records first | TC-03 | Query | Pass |
| Handle empty results | TC-04 | Query | Pass |
| Return fewer than ten records | TC-05 | Query | Pass |
| Return exactly ten records | TC-06 | Query | Pass |
| Limit results to ten records | TC-07 | Query | Pass |
| Calculate completed durations | TC-08 | Query and HTTP | Pass |
| Represent open attendance records | TC-09 | HTTP | Pass |
| Reject staff ID zero | TC-10 | Mocked Function | Pass |
| Return consistent field types | TC-11 | Query | Pass |

### 16.2 Parent ticket acceptance criteria mapping

| Parent Acceptance Criterion | ST-04 Contribution | Assessment |
|---|---|---|
| AC-01 — Employee-specific data and session-derived identity | Employee-specific query filtering | Query filtering verified; session enforcement assessed under ST-02 and ST-08 |
| AC-02 — Status, hours and last ten attendance records | Recent attendance record retrieval and duration values | Recent record component verified |
| AC-03 — Forgotten clock-outs and midnight rollover | Open record observations | Requires ST-03 and ST-05 verification |
| AC-04 — Corrected-entry indicators | Boolean corrected field returned | Supporting evidence; detailed verification under ST-06 |
| AC-05 — Documented and shared response | Query field structure verified | Final API contract verification under ST-07 |
| AC-06 — Invalid or expired sessions return HTTP 401 JSON | Query rejects staff ID zero | Session-level requirement assessed under ST-02 |

### 16.3 Traceability limitations

A passing ST-04 result does not establish that all
parent-ticket acceptance criteria have been satisfied.

Several acceptance criteria depend on other subtasks,
the HTTP endpoint and the complete dashboard integration.

---

## 17. Outstanding Verification

### 17.1 Full HTTP boundary verification

The maximum ten-record boundary was verified using the
actual query function and uncommitted database fixtures.

The HTTP endpoint was not independently executed with
eleven available attendance records.

This remains a potential integration verification
scenario under S2-24.

### 17.2 Authenticated employee without attendance

The empty-result scenario was verified using staff ID 3,
which belongs to a manager account.

An authenticated staff-role account without attendance
records was not used for HTTP-level verification.

### 17.3 Forgotten clock-out business rule

The intended treatment of an attendance record remaining
open across multiple calendar days requires clarification.

Related subtasks:

- ST-03 — Write Today and Weekly Hours Query.
- ST-05 — Handle Midnight Rollover and Open Entries.

### 17.4 Identical timestamp ordering

The relative ordering of attendance records containing
identical clock-in timestamps was not dynamically tested.

The implementation does not specify a secondary
ordering field.

Whether a deterministic secondary ordering requirement
is necessary remains to be established.

### 17.5 Fractional-hour duration calculations

The completed attendance fixtures contained whole-hour
durations.

Additional fractional-hour and rounding scenarios were
not independently verified under ST-04.

### 17.6 Broader invalid identifier scenarios

The formal invalid-input test used staff ID zero.

The function's rejection of negative identifiers is
supported by source inspection.

Other invalid identifier types were not exhaustively
executed as part of this subtask.

### 17.7 Trigger visibility

The database account did not have the TRIGGER privilege.

The absence of database triggers was therefore not
conclusively established.

### 17.8 Final HTTP response contract

The complete JSON response structure, documentation
accuracy and frontend contract require verification
under ST-07.

### 17.9 Existing dashboard defects

The following bugs remain open:

- BUG-S2-22-01.
- BUG-S2-22-02.
- BUG-S2-22-03.

Their resolution requires developer fixes and QA retesting.

### 17.10 Production verification

No production database modifications or production
dashboard testing were performed under ST-04.

Deployment verification remains outside this subtask's
completed local testing scope.

### 17.11 Outstanding verification classification

The outstanding items above are scope limitations,
related-subtask dependencies or potential additional
integration scenarios.

They are not silently counted as executed formal
ST-04 test cases.

No formal ST-04 test case remains blocked within the
defined and assessed scope.

---

## 18. QA Metrics

### 18.1 Formal test case results

| Metric | Count |
|---|---:|
| Total Formal Test Cases | 11 |
| Executed Test Cases | 11 |
| Passed | 11 |
| Failed | 0 |
| Blocked | 0 |
| Not Run | 0 |

### 18.2 Test execution rate

```text
Executed Test Cases / Total Formal Test Cases × 100
```

Calculation:

```text
11 / 11 × 100 = 100%
```

Test execution rate:

```text
100%
```

### 18.3 Executed test pass rate

```text
Passed Test Cases / Executed Test Cases × 100
```

Calculation:

```text
11 / 11 × 100 = 100%
```

Executed test pass rate:

```text
100%
```

### 18.4 Overall formal test pass rate

```text
Passed Test Cases / Total Formal Test Cases × 100
```

Calculation:

```text
11 / 11 × 100 = 100%
```

Overall formal test pass rate:

```text
100%
```

### 18.5 Supporting automated assertions

| Execution | Total Assertions | Passed | Failed |
|---|---:|---:|---:|
| Transaction-Based Boundary Test | 12 | 12 | 0 |
| Returned Field and Type Validation | 32 | 32 | 0 |
| Total | 44 | 44 | 0 |

Supporting assertion pass rate:

```text
44 / 44 × 100 = 100%
```

### 18.6 Shared supporting developer evidence

| Developer Test | Observed Result |
|---|---|
| dashboard-queries-test.php | Six printed passing checks across three query functions |
| dashboard-live-test.php | Eight passed assertions and zero failed assertions |

These developer results support multiple S2-22 subtasks.

They are not added to the forty-four dedicated QA
assertions or the eleven formal ST-04 test cases.

### 18.7 Bug metrics

| Metric | Count |
|---|---:|
| New Confirmed ST-04 Bugs | 0 |
| New Critical Bugs | 0 |
| New High Bugs | 0 |
| New Medium Bugs | 0 |
| New Low Bugs | 0 |
| Existing Related Open S2-22 Bugs | 3 |
| Bugs Closed During ST-04 | 0 |

### 18.8 Metrics interpretation

The reported 100% pass rate applies only to the eleven
defined formal ST-04 test cases.

It does not represent:

- Exhaustive application test coverage.
- Full SQL branch coverage.
- Full security coverage.
- Complete API integration coverage.
- Production readiness.
- A defect-free Employee Dashboard.

---

## 19. Overall QA Result

### Final Subtask Status: Pass

The recent attendance records query satisfies the defined
ST-04 test expectations within the tested environment
and verification scope.

The testing established that the query:

- Retrieves records belonging to the specified employee.
- Excludes records belonging to other tested employees.
- Returns records in newest-to-oldest order.
- Returns all available records below the ten-record limit.
- Returns exactly ten records when ten are available.
- Returns only the ten most recent records when eleven
  are available.
- Handles an employee without attendance records at
  query level.
- Calculates the tested completed attendance durations
  correctly.
- Supports the tested HTTP representation of an open
  attendance record.
- Rejects staff ID zero at function level.
- Returns the expected fields and PHP data types.

The transaction-based boundary test produced twelve
passing assertions.

The returned field validation test produced thirty-two
passing assertions.

All eleven formal test cases passed within their
defined scopes.

The temporary attendance fixtures were rolled back
successfully.

An independent post-rollback inspection confirmed that
all seven temporary records were absent and the original
five attendance records remained.

The authorized auto-increment counter advancement was
observed.

No new confirmed ST-04 bugs were identified.

The existing S2-22 bugs remain open.

The forgotten clock-out business rule remains unresolved.

The final assessment does not constitute full S2-22
or S2-24 sign-off.

---

## 20. Notes

### 20.1 Application source integrity

No application source code was intentionally modified
during ST-04 testing.

The testing involved:

- Source inspection.
- Developer test execution.
- Direct query execution.
- Previously executed HTTP evidence.
- Authorized temporary transactional database fixtures.
- Read-only database verification.
- Local repository artifact cleanup.

### 20.2 Database integrity

The temporary boundary records were not committed.

The original attendance rows were restored.

The auto-increment counter advanced as expected.

The attendance table snapshot comparison does not
establish that every other database table was unchanged.

### 20.3 Test environment safety

The temporary fixtures were created only after QA
confirmed that the database was local and explicitly
authorized the operation.

The same procedure must not automatically be applied
to shared, staging or production databases.

### 20.4 Evidence reuse

Previously executed HTTP requests and developer test
results were reused where they supported the defined
ST-04 test cases.

Shared evidence must not be counted repeatedly as
independent executions in the consolidated S2-22
QA summary.

### 20.5 Related QA documentation

- [ST-01 — Create Base Endpoint](st-01-create-base-endpoint.md)
- [ST-02 — Implement Session Check](st-02-implement-session-check.md)
- [ST-06 — Add Corrected Flags](st-06-add-corrected-flags.md)
- [ST-08 — Write Security Test](st-08-write-security-test.md)

### 20.6 Remaining related subtasks

The following subtasks require separate final QA
assessment:

- ST-03 — Write Today and Weekly Hours Query.
- ST-05 — Handle Midnight Rollover and Open Entries.
- ST-07 — Format and Document JSON.

### 20.7 QA documentation status

This report records the completed ST-04 testing
assessment.

Repository staging, commit, push and remote verification
are performed separately through the established QA
documentation workflow.

### 20.8 Final assessment limitation

The passing assessment is limited to the recorded
implementation baseline, test fixtures, test environment
and defined test cases.

Any subsequent implementation changes may require
regression testing.

---

**End of ST-04 QA Report**

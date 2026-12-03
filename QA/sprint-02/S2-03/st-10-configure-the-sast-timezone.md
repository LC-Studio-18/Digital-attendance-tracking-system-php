# ST-10 - Configure the SAST timezone

## Information

| Field | Details |
|---|---|
| Ticket ID | S2-03 |
| Subtask ID | ST-10 |
| Subtask | Configure the SAST timezone |
| Assigned Developer | Matthew (pending confirmation) |
| Related Acceptance Criterion | AC-07 |
| Current QA Status | Pass |
| Total Test Cases | 9 |
| Passed | 9 |
| Failed | 0 |
| Blocked | 0 |
| Not Run | 0 |

## Objective

Verify that the PHP application and its MySQL database connection are configured to use South African Standard Time (SAST).

Testing includes PHP timezone configuration, MySQL session timezone configuration, UTC offset verification, timestamp consistency between PHP and MySQL, automatic timestamp generation and attendance record updates.

## Acceptance Criteria

The following checklist represents the QA verification requirements derived from the subtask.

- [x] The PHP application uses Africa/Johannesburg.
- [x] The PHP timezone offset is +02:00.
- [x] The MySQL application session uses +02:00.
- [x] MySQL local session time is two hours ahead of UTC.
- [x] PHP and MySQL current timestamps are consistent.
- [x] Staff creation timestamps use the configured session time.
- [x] Attendance timestamps are generated and updated consistently.
- [x] Audit timestamps use the configured session time.
- [x] Temporary timezone testing records are removed following rollback.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Verify PHP application timezone | PHP uses Africa/Johannesburg after database connection initialization | Pass |
| TC-02 | Verify PHP timezone offset | PHP reports a UTC offset of +02:00 | Pass |
| TC-03 | Verify MySQL session timezone | Application database session uses +02:00 | Pass |
| TC-04 | Compare MySQL local time with UTC | MySQL session time is 120 minutes ahead of UTC | Pass |
| TC-05 | Compare PHP and MySQL timestamps | Current timestamps match within the selected QA tolerance | Pass |
| TC-06 | Verify staff creation timestamp | Automatically generated created_at matches the configured application time | Pass |
| TC-07 | Verify attendance timestamps | Clock-in, clock-out, created_at and updated_at are consistent with SAST | Pass |
| TC-08 | Verify audit creation timestamp | Automatically generated changed_at matches the configured application time | Pass |
| TC-09 | Verify database restoration | Temporary records are removed and baseline record counts are preserved | Pass |

## Linked Bugs

No confirmed defects were assigned directly to ST-10.

### Related Findings

| Finding ID | Description | Classification |
|---|---|---|
| F-003 | The standalone database schema does not explicitly configure the MySQL session timezone | Configuration observation |
| F-009 | Development seed dates depend on the active MySQL session timezone | Configuration observation |
| F-013 | Cached PDO connection is returned before timezone configuration is reapplied | Defensive configuration observation |

These findings do not invalidate the successfully verified timezone configuration of the application database connection.

## Testing History

### 2 December 2026 - SAST Timezone Testing

| Field | Details |
|---|---|
| Tester | Team 3 QA |
| QA Branch | QA3 |
| Tested Commit | `f5dc03e45911d5558789c7a786e80d0aa06ba906` |
| Environment | Personal laptop - local development environment |
| Operating System | Windows |
| Terminal | Git Bash UCRT64 |
| PHP Version | 8.6.0 |
| MySQL Version | 8.0.46 |
| Database | attendance_db |
| Database Host | 127.0.0.1 |
| Database Port | 3307 |
| Database Account | attendance_app |
| Expected Application Timezone | Africa/Johannesburg |
| Expected UTC Offset | +02:00 |
| Endpoint | Not applicable - direct PHP and database testing |

### Implementation Files

The following files were relevant to this subtask:

- `backend/config/database.php`
- `backend/config/credentials.example.php`
- `config/credentials.php`
- `backend/database/schema.sql`
- `backend/database/seed.sql`
- `tests/test_connection.php`

### Preconditions

- PHP is installed and available through the terminal.
- The PDO MySQL extension is enabled.
- MySQL Server is running locally.
- The attendance_db database exists.
- The required database tables exist.
- Development seed data has been imported.
- Valid local database credentials are configured.
- The application can establish a PDO connection using the restricted account.
- The configured application timezone is Africa/Johannesburg.
- Temporary records are used for timestamp insertion and update tests.
- Write-operation tests are performed within a transaction and rolled back.

### Baseline Database Records

| Table | Record Count |
|---|---:|
| staff | 3 |
| attendance | 5 |
| audit_logs | 1 |
| password_reset_tokens | 0 |

### QA Timestamp Comparison Tolerance

A maximum difference of five seconds was selected for comparisons between PHP and MySQL current timestamps.

This tolerance allows for small execution delays between obtaining timestamps from the two systems.

The five-second tolerance is a QA-selected testing threshold rather than an explicitly confirmed ticket requirement.

All recorded PHP and MySQL timestamp comparisons during ST-10 produced a difference of zero seconds.

### Test Execution

#### TC-01 - Verify PHP application timezone

**Steps**

1. Load the PHP database connection implementation.
2. Retrieve the PHP timezone before initializing the database connection.
3. Call getDatabaseConnection().
4. Retrieve the PHP timezone again.
5. Compare the resulting timezone with Africa/Johannesburg.

The verification used the equivalent of:

```php
require 'backend/config/database.php';

echo date_default_timezone_get();

$pdo = getDatabaseConnection();

echo date_default_timezone_get();
```

**Expected**

After the database connection is initialized, the PHP application uses Africa/Johannesburg.

**Actual**

The following timezone values were observed:

| Stage | PHP Timezone |
|---|---|
| Before database connection initialization | UTC |
| After database connection initialization | Africa/Johannesburg |

The database connection implementation successfully configured the PHP application timezone.

No changes to the global PHP configuration file were required.

**Result:** Pass

**Note**

The PHP CLI default timezone was UTC before the connection function was called.

The application-specific timezone was correctly applied during database connection initialization.

This result does not establish that PHP scripts which never initialize the database connection also use Africa/Johannesburg.

---

#### TC-02 - Verify PHP timezone offset

**Steps**

1. Initialize the application database connection.
2. Retrieve the current PHP timezone offset.
3. Compare the returned offset with the expected SAST offset.

The verification used the equivalent of:

```php
date('P');
```

**Expected**

PHP reports a UTC offset of +02:00.

**Actual**

The following values were observed:

| Configuration | Observed Value |
|---|---|
| PHP timezone | Africa/Johannesburg |
| PHP UTC offset | +02:00 |

The PHP timezone offset matched the expected South African Standard Time offset.

**Result:** Pass

---

#### TC-03 - Verify MySQL session timezone

**Steps**

1. Establish a PDO database connection using getDatabaseConnection().
2. Retrieve the MySQL session timezone.
3. Retrieve the MySQL global timezone.
4. Compare the application session timezone with the expected SAST offset.

The following session variables were inspected:

```sql
SELECT
    @@SESSION.time_zone,
    @@GLOBAL.time_zone;
```

**Expected**

The MySQL session established by the application uses +02:00.

The application does not need to change the global MySQL timezone.

**Actual**

The following values were returned:

| Configuration | Observed Value |
|---|---|
| MySQL session timezone | +02:00 |
| MySQL global timezone | SYSTEM |

The application database connection successfully configured its MySQL session timezone to +02:00.

The global MySQL timezone remained unchanged.

**Result:** Pass

**Note**

This result applies to the MySQL session established through the application database connection.

Independent MySQL sessions may use different timezone settings.

---

#### TC-04 - Compare MySQL local time with UTC

**Steps**

1. Establish the configured application database connection.
2. Retrieve the current MySQL session time using NOW().
3. Retrieve the current UTC time using UTC_TIMESTAMP().
4. Calculate the difference between the two timestamps in minutes.
5. Compare the result with the expected SAST offset.

The representative SQL query was:

```sql
SELECT
    NOW() AS local_time,
    UTC_TIMESTAMP() AS utc_time,
    TIMESTAMPDIFF(
        MINUTE,
        UTC_TIMESTAMP(),
        NOW()
    ) AS offset_minutes;
```

**Expected**

The MySQL session time is exactly 120 minutes ahead of UTC.

**Actual**

The following values were observed:

| Field | Observed Value |
|---|---|
| MySQL session time | 2026-12-02 21:28:23 |
| MySQL UTC time | 2026-12-02 19:28:23 |
| Difference in minutes | 120 |
| Difference in hours | 2 |

The MySQL session time was two hours ahead of UTC.

The observed difference matched the expected SAST offset.

**Result:** Pass

---

#### TC-05 - Compare PHP and MySQL timestamps

**Steps**

1. Establish the application database connection.
2. Retrieve the current PHP timestamp.
3. Retrieve the current MySQL session timestamp.
4. Calculate the difference between the timestamps.
5. Compare the difference with the selected QA tolerance of five seconds.

**Expected**

The PHP and MySQL current timestamps represent consistent local application time.

The difference does not exceed five seconds.

**Actual**

The following timestamp values were observed:

| Source | Timestamp |
|---|---|
| PHP | 2026-12-02 21:28:23 |
| MySQL | 2026-12-02 21:28:23 |
| Difference | 0 seconds |
| Maximum QA Tolerance | 5 seconds |

The PHP and MySQL timestamps matched exactly during the comparison.

Both systems used the configured SAST time.

**Result:** Pass

---

#### TC-06 - Verify staff creation timestamp

**Steps**

1. Establish the application PDO database connection.
2. Start a database transaction.
3. Insert a temporary staff record without supplying created_at.
4. Retrieve the automatically generated created_at timestamp.
5. Retrieve the corresponding current PHP timestamp.
6. Compare the timestamps.
7. Roll back the temporary records after the related timestamp verification checks.

**Expected**

The database automatically generates the staff created_at timestamp using the configured MySQL session time.

The generated timestamp matches the PHP application time within the selected QA tolerance.

**Actual**

A temporary staff record was successfully inserted.

The following temporary test information was used:

| Field | Test Value |
|---|---|
| Employee Number | QA-ST10-001 |
| First Name | QA |
| Last Name | Timezone |
| Email | qa.st10@example.com |
| Password Hash | QA_TEST_PLACEHOLDER |

The password hash value was a synthetic database testing placeholder and was not used for authentication.

The following timestamp values were observed:

| Source | Timestamp |
|---|---|
| Staff created_at | 2026-12-02 21:34:25 |
| PHP current time | 2026-12-02 21:34:25 |
| Difference | 0 seconds |

The automatically generated staff creation timestamp matched the PHP application time.

The temporary staff record was rolled back after the related checks.

**Result:** Pass

---

#### TC-07 - Verify attendance timestamps

**Steps**

1. Use the temporary staff record created during TC-06.
2. Insert a temporary attendance record using MySQL NOW() for clock_in.
3. Allow the database to generate created_at and updated_at automatically.
4. Retrieve the inserted attendance record.
5. Compare its timestamps with the current PHP time.
6. Wait approximately two seconds.
7. Update clock_out using MySQL NOW().
8. Retrieve the updated attendance record.
9. Verify that created_at remains unchanged.
10. Verify that updated_at advances.
11. Compare the updated timestamps with the current PHP time.
12. Roll back the temporary records after the related checks.

**Expected**

The attendance timestamps are consistent with the configured SAST session time.

The created_at timestamp remains unchanged when the attendance record is updated.

The updated_at timestamp advances automatically.

**Actual**

The temporary attendance record was successfully inserted.

The following initial timestamps were observed:

| Field | Timestamp |
|---|---|
| clock_in | 2026-12-02 21:34:25 |
| created_at | 2026-12-02 21:34:25 |
| updated_at | 2026-12-02 21:34:25 |

The initial attendance timestamps matched the PHP application time.

After approximately two seconds, the attendance record was updated.

The following values were observed:

| Field | Before Update | After Update |
|---|---|---|
| clock_in | 2026-12-02 21:34:25 | 2026-12-02 21:34:25 |
| clock_out | NULL | 2026-12-02 21:34:27 |
| created_at | 2026-12-02 21:34:25 | 2026-12-02 21:34:25 |
| updated_at | 2026-12-02 21:34:25 | 2026-12-02 21:34:27 |

The clock-out timestamp was successfully recorded.

The created_at timestamp remained unchanged.

The updated_at timestamp advanced by two seconds.

The updated timestamp comparison with PHP returned a difference of zero seconds.

The temporary attendance record was rolled back after the related checks.

**Result:** Pass

**Note**

This test used direct database operations through the configured PDO connection.

It does not establish that every application clock-in or clock-out endpoint generates and converts timestamps correctly.

---

#### TC-08 - Verify audit creation timestamp

**Steps**

1. Use the temporary attendance record created during TC-07.
2. Insert a temporary audit record referencing the attendance record.
3. Use existing staff member 3 as the correction author.
4. Allow the database to generate changed_at automatically.
5. Retrieve the generated audit timestamp.
6. Compare changed_at with the current PHP timestamp.
7. Roll back the temporary records after verification.

**Expected**

The database automatically generates changed_at using the configured SAST session time.

The generated timestamp matches the PHP application time within the selected QA tolerance.

**Actual**

A temporary audit record was successfully inserted.

The following test information was recorded:

| Field | Observed Value |
|---|---|
| changed_by | 3 |
| Reason | QA-ST10 - Timezone test |

The following timestamp values were observed:

| Source | Timestamp |
|---|---|
| Audit changed_at | 2026-12-02 21:34:27 |
| PHP current time | 2026-12-02 21:34:27 |
| Difference | 0 seconds |

The automatically generated audit timestamp matched the PHP application time.

The temporary audit record was rolled back.

**Result:** Pass

**Note**

The audit record was inserted directly to verify timestamp generation.

Automatic audit creation through application-level attendance correction functionality was not tested under this subtask.

---

#### TC-09 - Verify database restoration

**Steps**

1. Roll back the transaction containing the temporary staff, attendance and audit records.
2. Retrieve the final record counts for all four existing tables.
3. Compare the final record counts with the baseline counts.
4. Search for the temporary staff record using its employee number.
5. Search for the temporary audit record using its test reason.
6. Verify that no temporary records remain.

**Expected**

The temporary testing records are removed following transaction rollback.

The original database record counts remain unchanged.

**Actual**

The transaction was rolled back successfully.

The following final record counts were observed:

| Table | Baseline Count | Final Count | Result |
|---|---:|---:|---|
| staff | 3 | 3 | Match |
| attendance | 5 | 5 | Match |
| audit_logs | 1 | 1 | Match |
| password_reset_tokens | 0 | 0 | Match |

The following temporary record checks were performed:

| Temporary Record | Remaining Count |
|---|---:|
| Staff record QA-ST10-001 | 0 |
| Audit record QA-ST10 - Timezone test | 0 |

The original record counts were preserved.

No temporary staff or audit records remained.

**Result:** Pass

**Note**

The preservation verification used record counts and temporary record checks.

Complete before-and-after table checksums were not captured during this subtask.

## Additional Observations

### F-003 - Standalone database schema timezone

The database schema does not explicitly configure the MySQL session timezone.

The application database connection correctly configures its own session to +02:00.

However, SQL scripts executed independently of the application may inherit a different MySQL session timezone.

**Potential Impact**

Timestamp defaults and functions such as NOW() may produce different local timestamp values when executed through differently configured database sessions.

**Current Classification**

Configuration observation.

No confirmed defect has been assigned because the application-specific timezone configuration passed the planned verification checks.

### F-009 - Development seed data timezone dependency

The development seed script uses CURDATE() when generating attendance dates.

CURDATE() depends on the active MySQL session timezone.

Executing the seed script in a differently configured session could produce different calendar dates, particularly near midnight.

The seed import used during local environment preparation explicitly configured the session timezone to +02:00.

This observation is not classified as a confirmed defect.

### F-013 - Cached PDO connection and timezone configuration

Static source code review identified that the cached PDO instance is returned before the timezone configuration logic is reapplied.

The initial connection correctly configures PHP and MySQL session timezones.

No incorrect timezone behaviour was demonstrated during the completed testing.

This remains a defensive configuration observation.

### DATETIME storage behaviour

The relevant database timestamp columns use the MySQL DATETIME data type.

DATETIME stores calendar date and time values without retaining timezone information.

The successful session timezone tests therefore establish that the tested timestamp generation operations produced the intended local time.

They do not establish that every timestamp supplied directly by the application has been converted correctly before storage.

### Global timezone configuration

The MySQL global timezone remained SYSTEM.

The application database session was independently configured to +02:00.

No global MySQL timezone settings were changed during testing.

The default PHP configuration was also left unchanged.

### Timestamp comparison tolerance

A five-second comparison tolerance was selected for the QA tests.

All observed PHP and MySQL timestamp comparisons returned a difference of zero seconds.

The selected tolerance is a testing assumption and is not an independently confirmed business requirement.

## Evidence

| Evidence | Observed Result |
|---|---|
| PHP timezone before connection | UTC |
| PHP timezone after connection | Africa/Johannesburg |
| PHP UTC offset | +02:00 |
| MySQL session timezone | +02:00 |
| MySQL global timezone | SYSTEM |
| MySQL session time | 2026-12-02 21:28:23 |
| MySQL UTC time | 2026-12-02 19:28:23 |
| MySQL UTC offset in minutes | 120 |
| PHP and MySQL current timestamp difference | 0 seconds |
| Selected QA comparison tolerance | 5 seconds |
| Staff created_at | 2026-12-02 21:34:25 |
| Staff timestamp comparison difference | 0 seconds |
| Attendance clock_in | 2026-12-02 21:34:25 |
| Attendance created_at | 2026-12-02 21:34:25 |
| Initial attendance updated_at | 2026-12-02 21:34:25 |
| Attendance clock_out | 2026-12-02 21:34:27 |
| Final attendance updated_at | 2026-12-02 21:34:27 |
| Attendance created_at after update | Unchanged |
| Attendance updated_at advancement | 2 seconds |
| Attendance updated timestamp comparison difference | 0 seconds |
| Audit changed_at | 2026-12-02 21:34:27 |
| Audit timestamp comparison difference | 0 seconds |
| Final staff count | 3 |
| Final attendance count | 5 |
| Final audit count | 1 |
| Final password_reset_tokens count | 0 |
| Remaining temporary staff records | 0 |
| Remaining temporary audit records | 0 |

### Evidence Sources

- PHP terminal output.
- PHP timezone configuration inspection.
- PHP UTC offset verification.
- MySQL session and global timezone queries.
- MySQL NOW() and UTC_TIMESTAMP() comparisons.
- PHP and MySQL timestamp comparisons.
- Temporary staff record insertion results.
- Temporary attendance record insertion and update results.
- Temporary audit record insertion results.
- Transaction rollback results.
- Final database record count verification.
- Static source code review.

The results documented above are reconstructed from the recorded testing session.

Representative code excerpts explain the verification method and are not necessarily exact copies of the original terminal commands.

No new test execution was performed during documentation recovery.

## Outstanding Verification

The following items remain outside the completed ST-10 testing scope:

- Application-wide timestamp generation and conversion.
- Clock-in and clock-out endpoint timestamp handling.
- QR attendance timestamp handling.
- Overnight attendance calculations.
- Daily and weekly attendance reporting.
- Midnight and calendar boundary calculations.
- Frontend timestamp formatting.
- Timezone behaviour in independently executed SQL scripts.
- Production PHP timezone configuration.
- Production MySQL session timezone configuration.
- Full application integration testing.

These items require verification under the relevant feature or deployment tickets.

They do not invalidate the successfully verified application database connection timezone configuration.

## Overall QA Result

| Metric | Result |
|---|---:|
| Total Test Cases | 9 |
| Passed | 9 |
| Failed | 0 |
| Blocked | 0 |
| Not Run | 0 |
| Test Execution Rate | 100% |
| Test Pass Rate | 100% |
| Confirmed Bugs Assigned Directly to ST-10 | 0 |

### Final Subtask Status: Pass

The SAST timezone configuration was successfully verified within the tested local development environment.

The PHP application correctly uses Africa/Johannesburg following database connection initialization.

The MySQL application session correctly uses +02:00.

MySQL session time was confirmed to be two hours ahead of UTC.

PHP and MySQL timestamps matched during the recorded comparisons.

Staff creation timestamps, attendance timestamps and audit creation timestamps were generated consistently through the configured application database connection.

Attendance updated_at advanced automatically while created_at remained unchanged.

Temporary testing records were removed through transaction rollback.

The original database record counts were preserved.

All nine planned ST-10 test cases passed.

No confirmed defects were assigned directly to ST-10.

The successful result applies to the tested application database connection and timestamp generation operations.

It does not represent complete verification of application-wide timezone handling or production timezone configuration.

The original testing was completed on 2 December 2026.

Documentation was reconstructed on 3 December 2026 using the previously recorded test results.

This reconstruction does not represent a new test execution or regression test against a newer repository revision.
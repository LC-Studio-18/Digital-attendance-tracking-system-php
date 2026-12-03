# ST-12 - Test database connectivity

## Information

| Field | Details |
|---|---|
| Ticket ID | S2-03 |
| Subtask ID | ST-12 |
| Subtask | Test database connectivity |
| Assigned Developer | Matthew (pending confirmation) |
| Related Requirements | AC-05, Definition of Done |
| Current QA Status | Partial Pass |
| Total Test Cases | 10 |
| Passed | 9 |
| Failed | 1 |
| Blocked | 0 |
| Not Run | 0 |
| Confirmed Bugs | 1 |

## Objective

Verify that the PHP backend can successfully connect to the MySQL database and that the database connectivity verification script accurately reports successful and unsuccessful connections.

Testing includes PDO driver availability, database authentication, basic query execution, developer-provided connectivity checks, process exit codes, invalid credential handling and recovery following a failed connection attempt.

## Acceptance Criteria

The following checklist represents the QA verification requirements derived from the subtask.

- [x] The required PDO MySQL driver is available.
- [x] The application successfully establishes a PDO database connection.
- [x] The connection uses the intended database and restricted application account.
- [x] A basic database connectivity query executes successfully.
- [x] The developer-provided connectivity verification script completes successfully using valid credentials.
- [x] Successful connectivity verification returns CLI exit code 0.
- [x] Invalid database credentials are rejected.
- [x] An unsuccessful connection produces a generic caller-facing error message.
- [ ] An unsuccessful connectivity verification returns a non-zero CLI exit code.
- [x] Database connectivity is restored after valid credentials are configured.

The non-zero failure exit code is a QA-derived expectation for a reliable CLI connectivity verification script.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Verify PDO MySQL driver availability | Required PDO MySQL driver is available | Pass |
| TC-02 | Establish application database connection | Connection function returns a valid PDO instance | Pass |
| TC-03 | Verify active database connection details | Correct database, restricted account and port are used | Pass |
| TC-04 | Execute a basic connectivity query | SELECT 1 returns the expected result | Pass |
| TC-05 | Execute developer-provided connectivity script | All 12 internal connectivity checks pass | Pass |
| TC-06 | Verify successful connectivity script exit code | Process returns exit code 0 | Pass |
| TC-07 | Attempt connection using invalid credentials | Database authentication fails | Pass |
| TC-08 | Verify unsuccessful connection error message | Generic caller-facing error message is produced | Pass |
| TC-09 | Verify unsuccessful connectivity script exit code | Process returns a non-zero exit code | Fail |
| TC-10 | Restore valid database credentials | Database connectivity is restored and verification succeeds | Pass |

## Linked Bugs

| Bug ID | Description | Severity | Related Test Case | Status |
|---|---|---|---|---|
| BUG-S2-03-02 | Database connection failure returns CLI exit code 0 | Medium (proposed) | TC-09 | Open |

### Bug Report

[BUG-S2-03-02 - Database connection failure returns CLI exit code 0](bugs/BUG-S2-03-02.md)

### Related Findings

| Finding ID | Description | Classification |
|---|---|---|
| F-014 | The database connection exception handler terminates execution using a string argument to exit(), resulting in a successful CLI exit status | Confirmed defect |

Finding F-014 has been promoted to confirmed bug BUG-S2-03-02.

## Testing History

### 2 December 2026 - Database Connectivity Testing

| Field | Details |
|---|---|
| Tester | Team 3 QA |
| QA Branch | QA3 |
| Primary Tested Commit | `f5dc03e45911d5558789c7a786e80d0aa06ba906` |
| Earlier Tested Commit | `7e0d066d4da84604185911a9d3ea6ef641aae3e3` |
| Primary Environment | Personal laptop - local development environment |
| Additional Environment | Academy computer - local development environment |
| Operating System | Windows |
| Terminal | Git Bash UCRT64 |
| PHP Version | 8.6.0 |
| MySQL Version | 8.0.46 |
| Database | attendance_db |
| Database Host | 127.0.0.1 |
| Database Port | 3307 |
| Database Account | attendance_app |
| Connection Technology | PHP PDO |
| Endpoint | Not applicable - CLI database connectivity testing |

### Revision Information

Database connectivity was initially investigated during environment preparation at the academy.

Further connectivity verification was performed on the personal laptop using the updated repository revision.

The relevant database connection implementation and developer-provided connectivity verification script remained unchanged between the two recorded revisions.

The incorrect CLI exit code behaviour was observed in both local environments.

### Implementation Files

The following files were relevant to this subtask:

- `backend/config/database.php`
- `backend/config/credentials.example.php`
- `config/credentials.php`
- `tests/test_connection.php`
- `backend/database/README.md`

The local credentials file is excluded from Git tracking.

No actual database passwords are included in this report.

### Preconditions

- PHP is installed and available through the terminal.
- The PDO MySQL extension is enabled.
- MySQL Server is running locally.
- The attendance_db database exists.
- The required database tables exist.
- The required foreign key constraints exist.
- Development seed data has been imported.
- The restricted application database account has been configured.
- Valid local database credentials are available.
- The developer-provided connectivity verification script exists.
- Negative connectivity testing is performed against the local development environment.
- Valid credentials can be restored after unsuccessful connection testing.

### Testing Approach

The testing approach combines:

- Environment dependency verification.
- Direct PHP PDO connection verification.
- Basic SQL connectivity checks.
- Execution of the developer-provided connectivity verification script.
- Positive and negative authentication testing.
- CLI process exit code verification.
- Static source code review.
- Recovery verification.

The developer-provided connectivity verification script contains 12 internal checks.

These internal checks are assessed together under TC-05 and are not counted as 12 additional QA test cases.

The total number of ST-12 QA test cases remains 10.

### Test Execution

#### TC-01 - Verify PDO MySQL driver availability

**Steps**

1. Open the local terminal.
2. Verify the installed PHP version.
3. Inspect the enabled PHP extensions.
4. Confirm that PDO and pdo_mysql are available.
5. Verify that PHP can communicate with MySQL through the PDO driver.

Representative verification commands:

```bash
php --version
php -m
php --ri pdo_mysql
```

**Expected**

PHP and the required PDO MySQL driver are available.

The local environment supports PDO database connectivity.

**Actual**

PHP 8.6.0 was available.

The PDO and pdo_mysql extensions were confirmed to be enabled.

The MySQL native driver was available.

The required PHP database connectivity dependencies were successfully configured.

**Result:** Pass

**Evidence Note**

This result reuses dependency verification completed during environment preparation and ST-08.

---

#### TC-02 - Establish application database connection

**Steps**

1. Load the database connection implementation.
2. Call getDatabaseConnection().
3. Verify that the returned object is an instance of PDO.
4. Confirm that the connection is successfully established using valid credentials.

The verification used the equivalent of:

```php
require 'backend/config/database.php';

$pdo = getDatabaseConnection();

var_dump($pdo instanceof PDO);
```

**Expected**

The application successfully establishes a database connection.

The connection function returns a valid PDO instance.

**Actual**

The getDatabaseConnection() function successfully established a connection.

The returned object was confirmed to be an instance of PDO.

The connection completed successfully using valid local credentials.

**Result:** Pass

**Evidence Note**

This result reuses the successful application connection evidence established under ST-08 TC-02.

---

#### TC-03 - Verify active database connection details

**Steps**

1. Establish the application PDO connection.
2. Retrieve the active database name.
3. Retrieve the authenticated database account.
4. Retrieve the active MySQL port.
5. Compare the returned values with the intended configuration.

The following SQL query was used:

```sql
SELECT DATABASE(), CURRENT_USER(), @@port;
```

**Expected**

The application connects to attendance_db using the restricted attendance_app account and the configured MySQL port.

**Actual**

The following connection details were confirmed:

| Field | Observed Value |
|---|---|
| Active Database | attendance_db |
| Authenticated Account | attendance_app@127.0.0.1 |
| MySQL Port | 3307 |

The connection used the intended database.

The restricted application account was used instead of the root account.

The port matched the local MySQL configuration.

**Result:** Pass

**Evidence Note**

This result reuses connection metadata verified under ST-08 and ST-09.

---

#### TC-04 - Execute a basic connectivity query

**Steps**

1. Establish the application PDO connection.
2. Execute a basic SELECT statement.
3. Retrieve the returned value.
4. Verify that the database returns the expected result.

The following SQL statement was executed:

```sql
SELECT 1;
```

**Expected**

The database successfully executes the query and returns the value 1.

**Actual**

The connectivity query executed successfully.

The following result was recorded:

```text
SELECT 1 result: 1
PASS
```

The returned value matched the expected result.

The application connection was capable of executing SQL queries successfully.

**Result:** Pass

---

#### TC-05 - Execute developer-provided connectivity script

**Steps**

1. Verify that valid local database credentials are configured.
2. Open the terminal from the repository root.
3. Execute the developer-provided connectivity verification script.
4. Inspect each internal verification result.
5. Verify that all internal checks pass.
6. Confirm that the script reports successful completion.

The following command was executed:

```bash
php tests/test_connection.php
```

**Expected**

The connectivity verification script successfully connects to MySQL.

All 12 internal checks pass.

The script reports that all checks passed.

**Actual**

The developer-provided connectivity verification script executed successfully.

The following internal checks passed:

| Internal Check | Observed Result |
|---|---|
| Connected to MySQL | Pass |
| SELECT 1 works | Pass |
| PHP timezone is Africa/Johannesburg | Pass |
| MySQL session timezone is +02:00 | Pass |
| MySQL NOW() matches PHP time within five seconds | Pass |
| staff table exists | Pass |
| attendance table exists | Pass |
| audit_logs table exists | Pass |
| fk_attendance_staff exists | Pass |
| fk_audit_attendance exists | Pass |
| fk_audit_changed_by exists | Pass |
| Prepared statement runs | Pass |

The script reported:

```text
All checks passed.
```

All 12 internal connectivity verification checks completed successfully.

**Result:** Pass

**Note**

The developer-provided script verifies the original three required database tables and their associated foreign keys.

It does not independently verify every table or constraint introduced by subsequent feature development.

---

#### TC-06 - Verify successful connectivity script exit code

**Steps**

1. Configure valid local database credentials.
2. Execute the developer-provided connectivity verification script.
3. Retrieve the process exit code immediately after execution.
4. Compare the returned exit code with the expected success value.

The verification used the equivalent of:

```bash
php tests/test_connection.php
echo "Exit code: $?"
```

**Expected**

The script completes successfully.

All internal connectivity checks pass.

The process returns exit code 0.

**Actual**

The connectivity verification script completed successfully.

All 12 internal checks passed.

The process returned exit code 0.

| Field | Observed Value |
|---|---|
| Internal Checks Passed | 12 |
| Internal Checks Failed | 0 |
| Process Exit Code | 0 |

The exit code correctly represented successful execution.

**Result:** Pass

---

#### TC-07 - Attempt connection using invalid credentials

**Steps**

1. Use the local development database configuration.
2. Attempt to establish a database connection using invalid credentials.
3. Observe the authentication response.
4. Verify that the database rejects the connection.
5. Record the authentication error code.
6. Avoid recording actual password values.

**Expected**

MySQL rejects the invalid credentials.

The application does not establish an authenticated database connection.

**Actual**

The database connection failed.

MySQL returned authentication error code 1045.

The diagnostic indicated that database access was denied.

The application did not establish a successful PDO connection using the invalid credentials.

| Field | Observed Value |
|---|---|
| Authentication Result | Rejected |
| MySQL Error Code | 1045 |
| Successful Database Connection | No |

The invalid credentials were correctly rejected.

**Result:** Pass

**Note**

The authentication rejection itself behaved correctly.

The process exit code associated with this failure is assessed separately under TC-09.

---

#### TC-08 - Verify unsuccessful connection error message

**Steps**

1. Use the unsuccessful database connection established during negative connectivity testing.
2. Observe the error message produced by the database connection implementation.
3. Identify the generic caller-facing message.
4. Distinguish the generic message from diagnostic error logging.
5. Verify that actual password values are not included in the documented message.

**Expected**

The database connection implementation produces a generic caller-facing error message when the connection fails.

**Actual**

The unsuccessful database connection produced the following generic message:

```text
A database error occurred.
```

Detailed database connection diagnostics were also visible in the CLI terminal through error logging.

The generic caller-facing message was successfully produced.

No actual password values are included in this QA report.

**Result:** Pass - Limited to generic error message verification

**Note**

This result does not establish that detailed diagnostic information is hidden from HTTP clients.

The test was performed through the CLI.

Production error logging configuration and actual HTTP response content were not independently verified.

---

#### TC-09 - Verify unsuccessful connectivity script exit code

**Related Bug:** BUG-S2-03-02

**Steps**

1. Use invalid local database credentials.
2. Execute the developer-provided connectivity verification script.
3. Observe the database authentication failure.
4. Retrieve the CLI process exit code immediately after execution.
5. Compare the returned exit code with the expected failure status.
6. Record the observed discrepancy.

The verification used the equivalent of:

```bash
php tests/test_connection.php
echo "Exit code: $?"
```

**Expected**

The database connection fails.

The connectivity verification script reports unsuccessful execution.

The process returns a non-zero exit code to indicate failure.

**Actual**

The database connection failed.

MySQL returned authentication error code 1045.

The database connection implementation produced the generic error message:

```text
A database error occurred.
```

Despite the unsuccessful connection, the CLI process returned exit code 0.

| Field | Expected Result | Actual Result |
|---|---|---|
| Database Authentication | Rejected | Rejected |
| Database Connection | Unsuccessful | Unsuccessful |
| CLI Exit Code | Non-zero | 0 |

The process exit code incorrectly represented unsuccessful connectivity verification as successful execution.

The behaviour was observed in both the academy and personal laptop development environments.

**Result:** Fail

### Defect Analysis

Static source code review identified the following relevant exception handling logic in backend/config/database.php:

```php
catch (PDOException $exception) {
    error_log(
        'Database connection failed: '
        . $exception->getMessage()
    );

    http_response_code(500);

    exit('A database error occurred.');
}
```

The formatting of this excerpt is representative of the relevant implementation.

The exception handler terminates execution using exit() with a string argument.

When PHP exit() receives a string argument, the string is printed and the process exits with status code 0.

The developer-provided connectivity verification script contains final exit status handling equivalent to:

```php
exit($failed ? 1 : 0);
```

However, when the initial database connection fails, the connection exception handler terminates execution before the connectivity script reaches its final exit status handling.

The call to http_response_code(500) does not set the CLI process exit code.

Consequently, an unsuccessful database connection can produce a successful CLI process exit status.

### Impact

Automated scripts and verification tools commonly use process exit codes to determine whether a command succeeded or failed.

Returning exit code 0 after an unsuccessful database connection may cause:

- Automated connectivity checks to report success incorrectly.
- Setup verification scripts to continue despite an unavailable database.
- CI or deployment verification processes to produce misleading results if they rely on this script.
- Developers to overlook unsuccessful database initialization.

No actual CI or deployment failure was demonstrated during this test.

The identified impact concerns the potential misuse of the incorrect exit status.

### Classification

| Field | Details |
|---|---|
| Bug ID | BUG-S2-03-02 |
| Proposed Severity | Medium |
| Status | Open |
| Reproducibility | Observed in two local development environments |
| Affected Component | Database connection exception handling and CLI connectivity verification |

The bug requires developer resolution and QA retesting.

---

#### TC-10 - Restore valid database credentials

**Steps**

1. Restore the valid local database credentials.
2. Verify that the intended local credentials configuration is saved.
3. Execute the application database connectivity verification script.
4. Verify that the application successfully connects to MySQL.
5. Inspect all internal connectivity checks.
6. Verify the final process exit code.

**Expected**

The application successfully reconnects using valid credentials.

All internal connectivity verification checks pass.

The process returns exit code 0.

**Actual**

Valid local database credentials were restored.

The application successfully established a PDO database connection.

The developer-provided connectivity verification script completed successfully.

All 12 internal checks passed.

The process returned exit code 0.

| Field | Observed Value |
|---|---|
| Database Connection | Successful |
| Internal Checks Passed | 12 |
| Internal Checks Failed | 0 |
| Process Exit Code | 0 |

Database connectivity was successfully restored.

**Result:** Pass

**Note**

Restoring valid credentials confirms recovery from the unsuccessful connection attempt.

It does not resolve BUG-S2-03-02.

The incorrect failure exit code remains an open defect.

## Additional Observations

### F-014 - Incorrect CLI failure exit status

The application database connection function terminates execution when a PDO connection exception occurs.

The generic error message is produced successfully.

However, the use of exit() with a string argument causes the CLI process to return exit code 0.

This behaviour prevents the connectivity verification script from reaching its own final failure exit status handling.

The issue was reproduced in both local development environments.

Finding F-014 has been classified as confirmed bug BUG-S2-03-02.

### Positive and negative connectivity behaviour

The application correctly establishes a database connection when valid credentials are supplied.

The database correctly rejects invalid credentials.

The identified defect concerns how unsuccessful connectivity is reported to the operating system.

It does not indicate that invalid credentials are accepted or that authentication is bypassed.

### Local environment preparation

During environment preparation, database connection failures were encountered while configuring the local MySQL account and credentials file.

The local credentials configuration was subsequently corrected.

Successful database connectivity was established using the restricted application account.

These environment configuration issues were distinguished from the reproducible CLI exit code defect.

The underlying cause of every initial local credential mismatch was not independently established.

### Developer connectivity script coverage

The developer-provided connectivity verification script successfully checks:

- Database connectivity.
- Basic query execution.
- PHP timezone configuration.
- MySQL session timezone configuration.
- PHP and MySQL timestamp consistency.
- Required database table existence.
- Required foreign key existence.
- Prepared statement execution.

All 12 internal checks passed when valid credentials were configured.

These successful checks provide evidence that the core database connection and schema dependencies are operational.

They do not establish complete application functionality or production readiness.

### Generic error message and diagnostic logging

The database connection implementation produces a generic caller-facing error message.

Detailed diagnostic information was also visible in the CLI terminal.

The CLI result does not establish how diagnostic information is handled in a deployed HTTP environment.

HTTP response status, response body and production error logging configuration require separate verification.

### Proposed resolution considerations

The database connection failure path should produce a non-zero process exit code when invoked through the CLI.

The implementation should also preserve appropriate generic error messaging and HTTP error handling for application requests.

The exact implementation approach remains the responsibility of the developer.

QA retesting should verify both successful and unsuccessful connectivity scenarios after the fix.

## Evidence

### Connectivity Verification Evidence

| Evidence | Observed Result |
|---|---|
| PHP version | 8.6.0 |
| PDO extension | Available |
| pdo_mysql extension | Available |
| PDO connection instance | Successfully verified |
| Active database | attendance_db |
| Authenticated database account | attendance_app@127.0.0.1 |
| MySQL port | 3307 |
| SELECT 1 result | 1 |
| Developer script internal checks | 12 passed |
| Successful process exit code | 0 |
| Invalid credentials authentication | Rejected |
| MySQL authentication error code | 1045 |
| Generic connection error message | A database error occurred. |
| Unsuccessful process exit code | 0 - Fail |
| Recovery using valid credentials | Successful |
| Recovery script internal checks | 12 passed |
| Recovery process exit code | 0 |

### Exit Code Comparison

| Scenario | Expected Exit Code | Actual Exit Code | Result |
|---|---|---|---|
| Valid database credentials | 0 | 0 | Pass |
| Invalid database credentials | Non-zero | 0 | Fail |
| Valid credentials restored | 0 | 0 | Pass |

### Evidence Sources

- PHP terminal output.
- PHP extension verification.
- PDO connection instance verification.
- Database connection metadata queries.
- Basic SQL connectivity query output.
- Developer-provided connectivity verification script output.
- CLI process exit code verification.
- MySQL authentication error diagnostics.
- Generic database connection error message.
- Successful connectivity recovery results.
- Static source code review.
- Comparison of the relevant implementation files between tested revisions.

The results documented above are reconstructed from the recorded testing sessions.

Representative code excerpts explain the verification method and identified defect.

They are not necessarily exact copies of the original terminal commands or source formatting.

No actual database passwords are included.

No new test execution was performed during documentation recovery.

## Outstanding Verification

### Required Bug Retesting

BUG-S2-03-02 remains open.

After the developer provides a fix, QA must verify that:

1. Valid credentials establish a successful database connection.
2. All 12 internal connectivity checks pass using valid credentials.
3. Successful connectivity verification returns exit code 0.
4. Invalid credentials are rejected.
5. Unsuccessful connectivity verification returns a non-zero exit code.
6. The generic caller-facing error message remains appropriate.
7. Valid credentials can be restored successfully.
8. The fix does not introduce regressions in the existing database connection functionality.
9. Relevant HTTP error handling remains appropriate if the shared connection implementation is modified.

The bug must not be closed until QA has verified the fix.

### Additional Outstanding Verification

The following items remain outside the completed ST-12 testing scope:

- Production database connectivity.
- xneelo deployment configuration.
- Database connection behaviour during network interruptions.
- Database connection timeout handling.
- Application behaviour during unexpected database server shutdown.
- Missing or invalid credentials file handling.
- HTTP database connection failure responses.
- Production diagnostic logging configuration.
- Concurrent database connection behaviour.
- Full application integration testing.

These additional scenarios were not counted as failed or unexecuted ST-12 test cases because they were outside the defined test case set.

## Overall QA Result

| Metric | Result |
|---|---:|
| Total Test Cases | 10 |
| Passed | 9 |
| Failed | 1 |
| Blocked | 0 |
| Not Run | 0 |
| Test Execution Rate | 100% |
| Test Pass Rate | 90% |
| Confirmed Bugs | 1 |
| Open Bugs | 1 |
| Closed Bugs | 0 |

### Final Subtask Status: Partial Pass

The application successfully establishes a PDO database connection using valid credentials.

The connection uses the intended database and restricted application account.

Basic database queries execute successfully.

The developer-provided connectivity verification script successfully completes all 12 internal checks when valid credentials are configured.

Successful connectivity verification returns the correct CLI exit code.

Invalid database credentials are correctly rejected.

A generic caller-facing error message is produced during unsuccessful connection attempts.

Database connectivity is successfully restored when valid credentials are configured.

However, unsuccessful database connectivity verification incorrectly returns CLI exit code 0.

This behaviour has been confirmed and documented as BUG-S2-03-02.

The defect affects the reliability of automated database connectivity verification.

Nine of the ten planned ST-12 test cases passed.

One test case failed.

The subtask cannot receive an unconditional Pass result until the confirmed defect has been resolved and successfully retested.

The core database connection is operational within the tested local environment.

The successful connection results do not establish production readiness or complete application functionality.

The original testing was completed on 2 December 2026.

Documentation was reconstructed on 3 December 2026 using the previously recorded test results.

This reconstruction does not represent a new test execution or regression test against a newer repository revision.
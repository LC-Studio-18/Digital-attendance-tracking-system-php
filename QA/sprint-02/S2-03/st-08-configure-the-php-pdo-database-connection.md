# ST-08 - Configure the PHP PDO database connection

## Information

| Field | Details |
|---|---|
| Ticket ID | S2-03 |
| Subtask ID | ST-08 |
| Subtask | Configure the PHP PDO database connection |
| Assigned Developer | Matthew (pending confirmation) |
| Related Acceptance Criteria | AC-05, AC-06 |
| Current QA Status | Pass |
| Total Test Cases | 10 |
| Passed | 10 |
| Failed | 0 |
| Blocked | 0 |
| Not Run | 0 |

## Objective

Verify that the PHP backend can successfully establish a database connection using PHP Data Objects (PDO).

Testing includes database connectivity, connection configuration, restricted account authentication, error handling configuration, prepared statements, parameter binding, connection reuse and character encoding.

## Acceptance Criteria

The following checklist represents the QA verification requirements derived from the subtask.

- [x] The required PDO MySQL driver is available.
- [x] The database connection function returns a valid PDO instance.
- [x] The connection uses the correct database and restricted application account.
- [x] PDO is configured to throw exceptions when database errors occur.
- [x] PDO returns associative arrays by default.
- [x] Native prepared statements are enabled.
- [x] Parameterised database queries execute successfully.
- [x] SQL injection-style input is treated as data in the tested prepared statement.
- [x] The database connection is reused within the same PHP execution.
- [x] The connection uses utf8mb4 character encoding.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Verify PDO MySQL driver availability | PDO and pdo_mysql are available | Pass |
| TC-02 | Establish a PDO database connection | Connection function returns a valid PDO instance | Pass |
| TC-03 | Verify database connection details | Correct database, account and port are used | Pass |
| TC-04 | Verify PDO error handling configuration | PDO::ERRMODE_EXCEPTION is enabled | Pass |
| TC-05 | Verify default fetch mode | PDO::FETCH_ASSOC is configured | Pass |
| TC-06 | Verify native prepared statement configuration | Emulated prepared statements are disabled | Pass |
| TC-07 | Execute a parameterised database query | Correct staff record is returned | Pass |
| TC-08 | Execute a prepared query with SQL injection-style input | Input is treated as data and does not bypass the query condition | Pass |
| TC-09 | Verify database connection reuse | Repeated connection requests return the same PDO instance within one PHP execution | Pass |
| TC-10 | Verify database connection character encoding | Client, connection and result character sets use utf8mb4 | Pass |

## Linked Bugs

No confirmed defects were assigned directly to ST-08.

### Related Bugs

| Bug ID | Description | Related Subtask | Status |
|---|---|---|---|
| BUG-S2-03-02 | Database connection failure returns CLI exit code 0 | ST-12 | Open |

The related bug affects the reporting of unsuccessful database connectivity tests.

It does not invalidate the successful PDO connection configuration verified under ST-08.

## Testing History

### 2 December 2026 - PHP PDO Connection Testing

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
| Connection Technology | PHP PDO |
| Endpoint | Not applicable - direct PHP database connection testing |

### Implementation Files

The following files were relevant to this subtask:

- `backend/config/database.php`
- `backend/config/credentials.example.php`
- `config/credentials.php`
- `tests/test_connection.php`

The local credentials file contains environment-specific configuration and is excluded from Git tracking.

No actual database passwords are included in this report.

### Preconditions

- PHP is installed and available through the terminal.
- The PDO MySQL extension is enabled.
- MySQL Server is running locally.
- The attendance_db database exists.
- The required database tables exist.
- Development seed data has been imported.
- The restricted application database account has been configured.
- Valid local database credentials are available.
- The database connection function is available in backend/config/database.php.

### Test Execution

#### TC-01 - Verify PDO MySQL driver availability

**Steps**

1. Open Git Bash.
2. Verify the installed PHP version.
3. Inspect the enabled PHP extensions.
4. Confirm that PDO and pdo_mysql are available.
5. Confirm that PHP can use the MySQL PDO driver.

Representative verification commands:

```bash
php --version
php -m
php --ri pdo_mysql
```

**Expected**

PHP is available and the required PDO MySQL driver is enabled.

**Actual**

PHP 8.6.0 was available through the terminal.

The following PHP extensions were confirmed:

- PDO.
- pdo_mysql.

The MySQL native driver was available.

The required database connection dependencies were successfully configured.

This result was established during local environment preparation before the remaining PDO connection tests.

**Result:** Pass

---

#### TC-02 - Establish a PDO database connection

**Steps**

1. Load the database connection implementation from backend/config/database.php.
2. Call the getDatabaseConnection() function.
3. Verify that the returned object is an instance of PDO.

The verification used the equivalent of the following PHP check:

```php
require 'backend/config/database.php';

$pdo = getDatabaseConnection();

var_dump($pdo instanceof PDO);
```

**Expected**

The database connection function successfully establishes a connection and returns a valid PDO instance.

**Actual**

The getDatabaseConnection() function successfully established a database connection.

The returned object was confirmed to be an instance of PDO.

The connection completed without a database connection exception.

**Result:** Pass

---

#### TC-03 - Verify database connection details

**Steps**

1. Establish a connection using getDatabaseConnection().
2. Execute a query to identify the active database.
3. Retrieve the authenticated database account.
4. Retrieve the active MySQL port.
5. Compare the returned values with the local environment configuration.

The following SQL query was used:

```sql
SELECT DATABASE(), CURRENT_USER(), @@port;
```

**Expected**

The connection uses the attendance_db database, the restricted application account and the configured MySQL port.

**Actual**

The following connection details were returned:

| Field | Observed Value |
|---|---|
| Database | attendance_db |
| Authenticated Account | attendance_app@127.0.0.1 |
| MySQL Port | 3307 |

The connection used the restricted application account rather than the root account.

The active database and port matched the intended local configuration.

**Result:** Pass

---

#### TC-04 - Verify PDO error handling configuration

**Steps**

1. Establish a PDO database connection.
2. Retrieve the PDO error handling attribute.
3. Compare the configured value with PDO::ERRMODE_EXCEPTION.

The verification checked the equivalent of:

```php
$pdo->getAttribute(PDO::ATTR_ERRMODE)
    === PDO::ERRMODE_EXCEPTION;
```

**Expected**

PDO is configured to throw exceptions when database errors occur.

**Actual**

The PDO error handling attribute matched PDO::ERRMODE_EXCEPTION.

The configuration check returned a successful result.

Database exception mode was confirmed to be enabled.

**Result:** Pass

**Note**

This test verifies the PDO error handling configuration.

It does not establish that every application database exception is handled correctly.

The unsuccessful CLI connection exit code is assessed separately under ST-12.

---

#### TC-05 - Verify default fetch mode

**Steps**

1. Establish a PDO database connection.
2. Retrieve the default fetch mode attribute.
3. Compare the configured value with PDO::FETCH_ASSOC.

The verification checked the equivalent of:

```php
$pdo->getAttribute(PDO::ATTR_DEFAULT_FETCH_MODE)
    === PDO::FETCH_ASSOC;
```

**Expected**

PDO is configured to return associative arrays by default.

**Actual**

The default fetch mode matched PDO::FETCH_ASSOC.

The configuration check returned a successful result.

Database query results can therefore be retrieved using column names under the configured default fetch mode.

**Result:** Pass

---

#### TC-06 - Verify native prepared statement configuration

**Steps**

1. Establish a PDO database connection.
2. Retrieve the PDO emulated prepared statements attribute.
3. Verify that emulated prepared statements are disabled.

The verification checked the equivalent of:

```php
!$pdo->getAttribute(PDO::ATTR_EMULATE_PREPARES);
```

**Expected**

Emulated prepared statements are disabled so that supported prepared statements are handled natively by MySQL.

**Actual**

The PDO::ATTR_EMULATE_PREPARES attribute was disabled.

The configuration check returned a successful result.

Native prepared statement configuration was confirmed.

**Result:** Pass

**Note**

Enabling native prepared statements does not automatically guarantee that every application query uses parameter binding.

Application-wide prepared statement usage requires separate verification.

---

#### TC-07 - Execute a parameterised database query

**Steps**

1. Establish a PDO database connection.
2. Prepare a SELECT statement containing a named parameter.
3. Bind the employee number EMP001 to the parameter.
4. Execute the prepared statement.
5. Retrieve the returned staff records.
6. Verify the employee number and staff ID.

The representative query used during testing was:

```php
$stmt = $pdo->prepare(
    'SELECT staff_id, employee_number
     FROM staff
     WHERE employee_number = :employee_number'
);

$stmt->execute([
    'employee_number' => 'EMP001'
]);

$results = $stmt->fetchAll();
```

**Expected**

The prepared statement executes successfully and returns the staff record associated with EMP001.

**Actual**

The prepared statement executed successfully.

Exactly one staff record was returned.

| Field | Observed Value |
|---|---|
| staff_id | 1 |
| employee_number | EMP001 |
| Returned Record Count | 1 |

The returned employee number matched the supplied parameter.

Parameter binding and prepared statement execution were successfully verified.

**Result:** Pass

---

#### TC-08 - Execute a prepared query with SQL injection-style input

**Steps**

1. Establish a PDO database connection.
2. Prepare the same parameterised SELECT statement used during TC-07.
3. Supply an SQL injection-style string as the employee number parameter.
4. Execute the prepared statement.
5. Retrieve the returned records.
6. Verify that the supplied input does not change the intended query condition.

The following test input was supplied as a bound parameter:

```text
EMP001' OR 1=1 -- 
```

The input was passed through the prepared statement rather than concatenated into the SQL query.

**Expected**

The supplied input is treated as a literal parameter value.

It does not alter the SQL query structure or return unrelated staff records.

Because no employee number matches the complete supplied string, zero records should be returned.

**Actual**

The prepared statement executed successfully.

The following result was observed:

| Field | Observed Value |
|---|---|
| Returned Record Count | 0 |
| Unrelated Staff Records Returned | None |
| Query Condition Bypassed | No |

The supplied input was treated as data.

The query did not return unrelated employee records.

**Result:** Pass

**Note**

This test verifies the behaviour of the specific QA-created prepared statement.

It does not establish that every application endpoint is protected against SQL injection.

The test was read-only and did not modify database records.

---

#### TC-09 - Verify database connection reuse

**Steps**

1. Load the database connection implementation.
2. Call getDatabaseConnection() to obtain the first PDO instance.
3. Call getDatabaseConnection() again within the same PHP execution.
4. Compare the returned objects using strict identity comparison.

The verification checked the equivalent of:

```php
$firstConnection = getDatabaseConnection();
$secondConnection = getDatabaseConnection();

var_dump($firstConnection === $secondConnection);
```

**Expected**

Both function calls return the same PDO instance within the same PHP execution.

**Actual**

The two returned PDO objects were compared using strict identity comparison.

The comparison returned a successful result.

The same PDO instance was reused.

The static connection caching behaviour was successfully verified.

**Result:** Pass

**Note**

This test verifies connection reuse within one PHP execution.

It does not establish connection pooling or persistent connection reuse across separate HTTP requests or PHP processes.

---

#### TC-10 - Verify database connection character encoding

**Steps**

1. Establish a PDO database connection.
2. Retrieve the MySQL client character set.
3. Retrieve the MySQL connection character set.
4. Retrieve the MySQL result character set.
5. Verify that all three use utf8mb4.

The following session variables were inspected:

```sql
SELECT
    @@character_set_client,
    @@character_set_connection,
    @@character_set_results;
```

**Expected**

The database connection uses utf8mb4 for client communication, connection processing and returned results.

**Actual**

The following character sets were returned:

| Configuration | Observed Value |
|---|---|
| character_set_client | utf8mb4 |
| character_set_connection | utf8mb4 |
| character_set_results | utf8mb4 |

All three character set values matched the expected configuration.

The PDO database connection was successfully configured to use utf8mb4.

**Result:** Pass

**Note**

This test verifies the active connection character set configuration.

A complete multilingual character insertion and retrieval test was not performed under this subtask.

## Additional Observations

### Prepared statement coverage

The PDO connection is correctly configured to support native prepared statements.

Representative parameterised queries were successfully executed.

The SQL injection-style input used during TC-08 did not bypass the prepared query condition.

However, these tests were performed using specific QA-created queries.

They do not establish that every developer-written application query uses prepared statements.

AC-06 remains partially verified at ticket level until the relevant application database queries have been assessed.

### Database connection reuse

The database connection implementation uses a static PDO instance.

Repeated calls to getDatabaseConnection() within the same PHP execution return the same object.

Connection reuse across separate application requests was not tested.

### Restricted database account

The database connection successfully authenticated using attendance_app@127.0.0.1.

Detailed permission verification is covered under ST-09.

### Error handling configuration

PDO exception mode was confirmed to be enabled.

The related CLI exit code defect is documented separately as BUG-S2-03-02.

Successful PDO configuration does not invalidate that defect.

### F-012 - Credentials loading outside the exception handler

Static source code review identified that the local credentials file is loaded outside the PDO exception handler.

This may affect how missing or invalid configuration files are handled.

The behaviour was recorded as an error handling observation.

No confirmed defect was assigned based solely on this observation.

### F-013 - Cached connection returned before timezone configuration

Static source code review identified that the cached PDO instance is returned before the timezone configuration logic is reapplied.

The initial connection correctly configures the timezone.

No incorrect timezone behaviour was demonstrated during connection reuse testing.

This is recorded as a defensive configuration observation rather than a confirmed defect.

Application timezone configuration is assessed separately under ST-10.

## Evidence

| Evidence | Observed Result |
|---|---|
| PHP version | 8.6.0 |
| PDO extension | Available |
| pdo_mysql extension | Available |
| PDO connection instance | Successfully verified |
| Active database | attendance_db |
| Authenticated database account | attendance_app@127.0.0.1 |
| MySQL port | 3307 |
| PDO error mode | PDO::ERRMODE_EXCEPTION |
| Default fetch mode | PDO::FETCH_ASSOC |
| Emulated prepared statements | Disabled |
| Valid parameterised query | Successful |
| Employee number used | EMP001 |
| Returned staff ID | 1 |
| Valid query record count | 1 |
| SQL injection-style input record count | 0 |
| Connection instance reuse | Successfully verified |
| Client character set | utf8mb4 |
| Connection character set | utf8mb4 |
| Results character set | utf8mb4 |

### Evidence Sources

- PHP terminal output.
- PHP extension verification.
- PDO instance verification.
- Database connection metadata queries.
- PDO attribute inspection.
- Prepared statement execution results.
- Parameter binding verification.
- SQL injection-style input test results.
- PDO object identity comparison.
- MySQL session character set inspection.
- Static source code review.

The results documented above are reconstructed from the recorded testing session.

Representative code excerpts are included to explain the verification method and are not necessarily exact copies of the original terminal commands.

No new test execution was performed during documentation recovery.

## Outstanding Verification

The following items remain outside the completed ST-08 connection configuration testing scope:

- Application-wide prepared statement usage.
- SQL injection testing against actual backend endpoints.
- Application-wide database exception handling.
- Missing or invalid credentials file handling.
- Restricted account permission enforcement under ST-09.
- SAST timezone configuration under ST-10.
- Connectivity failure exit code verification under ST-12.
- Connection behaviour under concurrent application requests.
- Full application integration testing.
- Production database connectivity verification.

BUG-S2-03-02 remains open and requires developer resolution and QA retesting.

AC-06 remains partially verified at ticket level because application-wide prepared statement usage has not been independently established.

These outstanding items do not invalidate the successfully verified PDO connection configuration.

## Overall QA Result

| Metric | Result |
|---|---:|
| Total Test Cases | 10 |
| Passed | 10 |
| Failed | 0 |
| Blocked | 0 |
| Not Run | 0 |
| Test Execution Rate | 100% |
| Test Pass Rate | 100% |
| Confirmed Bugs Assigned Directly to ST-08 | 0 |

### Final Subtask Status: Pass

The PHP PDO database connection was successfully configured and verified.

The connection uses the intended database and restricted application account.

The required PDO attributes are correctly configured.

Native prepared statements are enabled.

Representative parameterised queries execute successfully.

SQL injection-style input was treated as data in the tested prepared statement.

The database connection is reused within the same PHP execution.

The connection uses utf8mb4 character encoding.

All ten planned ST-08 test cases passed.

The successful subtask result applies to PDO connection configuration and the representative queries tested.

It does not represent complete verification of application-wide database security or prepared statement usage.

No confirmed defects were assigned directly to ST-08.

The original testing was completed on 2 December 2026.

Documentation was reconstructed on 3 December 2026 using the previously recorded test results.

This reconstruction does not represent a new test execution or regression test against a newer repository revision.
# ST-01 - Creating the MySQL Database

## Information

- Ticket ID: S2-03
- Subtask: ST-01 - Creating the MySQL database.
- Assigned developer: Matthew 
- Current QA status: Pass - verified in local development environment

## Objective

Verify that the MySQL database is successfully created using the supplied database schema script and that it exists on the intended MySQL server with the expected character set and collation.

## Acceptance Criteria

- [x] The database creation script executes successfully.
- [x] The `attendance_db` database exists on the intended MySQL instance.
- [x] The database uses the `utf8mb4` character set.
- [x] The database uses the `utf8mb4_unicode_ci` collation.

The character set and collation requirements are derived from the implementation in `backend/database/schema.sql`.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Execute the database creation script | Script executes successfully with exit code 0 | Pass |
| TC-02 | Verify that the database exists | `attendance_db` exists on the intended MySQL instance | Pass |
| TC-03 | Verify the database character set | `utf8mb4` | Pass |
| TC-04 | Verify the database collation | `utf8mb4_unicode_ci` | Pass |

## Linked Bugs

- None confirmed for this subtask.

## Testing History

### 2 December 2026 - MySQL Database Creation Testing

- Tester: Team 3 QA
- Branch: `QA3`
- Commit SHA: `7e0d066d4da84604185911a9d3ea6ef641aae3e3`
- Working tree: Clean before database setup
- Environment:
  - Personal Windows laptop
  - Git Bash UCRT64
  - MySQL Community Server 8.0.46
  - PHP 8.6.0
  - Local development environment
- Database configuration:
  - Host: `127.0.0.1`
  - Port: `3307`
  - Database: `attendance_db`
  - Database setup account: `root`
  - Application account: `attendance_app`
- Files inspected:
  - `backend/database/schema.sql`
  - `backend/database/README.md`
- Preconditions:
  - MySQL Server is installed and running.
  - MySQL CLI is available.
  - The local MySQL instance is accessible on port 3307.
  - Database administrator credentials are available.
  - The `attendance_db` database does not exist before initial setup.
  - The database schema script has been inspected before execution.

### Test Execution

#### TC-01 - Execute Database Creation Script

**Steps**

1. Open Git Bash in the project root directory.
2. Confirm that the current Git branch is `QA3`.
3. Capture the current commit SHA.
4. Verify that `attendance_db` does not already exist.
5. Execute the database schema script:

   `mysql --host=127.0.0.1 --port=3307 --protocol=TCP --user=root --password < backend/database/schema.sql`

6. Enter the MySQL root password when prompted.
7. Check the command exit code using `echo $?`.

**Expected:** The database creation script executes successfully without reporting an execution error and returns exit code `0`.

**Actual:** Exit code `0` was recorded. Subsequent database inspection confirmed that the database and the three required tables had been created.

**Result: Pass**

#### TC-02 - Verify Database Existence

**Steps**

1. Connect to the local MySQL instance using the root account.
2. Execute the following SQL statement:

   `SHOW DATABASES LIKE 'attendance_db';`

3. Inspect the returned database name.
4. Confirm that the database exists on the intended local MySQL instance.

**Expected:** The query returns a database named `attendance_db`.

**Actual:** The query returned `attendance_db`. The database was successfully created on the local MySQL instance running on port 3307.

The following tables were also observed during verification:

- `staff`
- `attendance`
- `audit_logs`

**Result: Pass**

#### TC-03 - Verify Database Character Set

**Steps**

1. Connect to the `attendance_db` database using the restricted `attendance_app` account.
2. Query the database metadata using the following SQL statement:

   `SELECT SCHEMA_NAME, DEFAULT_CHARACTER_SET_NAME, DEFAULT_COLLATION_NAME FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = 'attendance_db';`

3. Inspect the `DEFAULT_CHARACTER_SET_NAME` value.
4. Compare the returned value with the character set specified in `backend/database/schema.sql`.

**Expected:** The database uses the `utf8mb4` character set.

**Actual:** The query returned `utf8mb4` as the default character set for `attendance_db`.

**Result: Pass**

#### TC-04 - Verify Database Collation

**Steps**

1. Connect to the `attendance_db` database using the restricted `attendance_app` account.
2. Execute the database metadata query used in TC-03.
3. Inspect the `DEFAULT_COLLATION_NAME` value.
4. Compare the returned value with the collation specified in `backend/database/schema.sql`.

**Expected:** The database uses the `utf8mb4_unicode_ci` collation.

**Actual:** The query returned `utf8mb4_unicode_ci` as the default collation for `attendance_db`.

**Result: Pass**

## Additional Observations

- The local MySQL instance uses port 3307 instead of the conventional MySQL port 3306.
- The database schema script executed successfully without requiring changes to tracked application code.
- The database was created using the root account because database creation requires administrative privileges.
- Subsequent database metadata verification was successfully performed using the restricted `attendance_app` account.
- The `utf8mb4` character set supports Unicode characters, including characters that may appear in employee names.
- Database-level character set and collation verification does not independently establish that every table and column uses the same configuration.
- The existence of the three required tables was observed during database creation verification. Their individual structures and constraints will be assessed under their respective subtasks.

## Evidence

- Git branch and commit SHA captured before database creation.
- Database absence verified before initial setup.
- Database creation command exit code:

  `0`

- Database existence query returned:

  `attendance_db`

- Table existence verification returned:

  - `attendance`
  - `audit_logs`
  - `staff`

- Database metadata verification returned:

| SCHEMA_NAME | DEFAULT_CHARACTER_SET_NAME | DEFAULT_COLLATION_NAME |
|---|---|---|
| attendance_db | utf8mb4 | utf8mb4_unicode_ci |

- Terminal outputs were captured in the QA testing conversation.
- No separate screenshots or exported terminal logs have been confirmed.
- Database passwords and other sensitive credentials are excluded from this document.

## Outstanding Verification

No outstanding functional verification remains within the defined scope of this subtask.

The following related requirements will be verified under separate subtasks:

- Database schema design - ST-02.
- Individual table structures - ST-03, ST-04 and ST-05.
- Primary and foreign key enforcement - ST-06.
- Relationships between tables - ST-07.
- Secure database connection settings - ST-09.
- Database setup script repeatability - ST-13.

The approved revision for formal QA sign-off remains unconfirmed.

## Overall QA Result

**Pass**

All four documented test cases passed in the local development environment.

- Total test cases: 4
- Passed: 4
- Failed: 0
- Blocked: 0
- Not Run: 0
- Pass rate: 100%

The `attendance_db` database was successfully created on the intended local MySQL instance using the supplied database schema script.

The database uses the expected `utf8mb4` character set and `utf8mb4_unicode_ci` collation.

No confirmed defects were identified within the scope of this subtask.

This result applies to the tested revision and local development environment only. It does not constitute final QA sign-off for S2-03.
# ST-09 - Implement secure database connection settings

## Information

| Field | Details |
|---|---|
| Ticket ID | S2-03 |
| Subtask ID | ST-09 |
| Subtask | Implement secure database connection settings |
| Assigned Developer | Matthew (pending confirmation) |
| Related Requirements | Secure database connection settings, Definition of Done |
| Current QA Status | Pass |
| Total Test Cases | 9 |
| Passed | 9 |
| Failed | 0 |
| Blocked | 0 |
| Not Run | 0 |

## Objective

Verify that the database connection uses secure configuration practices, including separate local credentials, Git exclusion of sensitive configuration files, restricted database account permissions and appropriate connection error messages.

Testing includes configuration file inspection, Git tracking verification, database account authentication, permission inspection and representative unauthorized database operations.

## Acceptance Criteria

The following checklist represents the QA verification requirements derived from the subtask.

- [x] Local database credentials are stored in a separate configuration file.
- [x] The local credentials file is excluded through Git ignore rules.
- [x] Actual credentials files are not tracked in the current Git index.
- [x] The credentials template does not contain an actual database password.
- [x] The application connects using a restricted database account.
- [x] The application database account has the intended permissions.
- [x] The application database account cannot delete attendance records.
- [x] The application database account cannot create database tables.
- [x] Failed database connections produce a generic caller-facing error message.

The final criterion is limited to the generic message produced during CLI testing. Detailed diagnostic output was also observed in the terminal. HTTP error response handling was not independently verified.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Verify separate local credentials file | Local credentials configuration exists separately from the tracked template | Pass |
| TC-02 | Verify Git ignore configuration | Local credentials file is excluded by a Git ignore rule | Pass |
| TC-03 | Verify credentials files are not tracked | No actual credentials.php files are present in the current Git index | Pass |
| TC-04 | Inspect credentials template | Database password uses a placeholder rather than an actual password | Pass |
| TC-05 | Verify restricted database account authentication | Application connects using attendance_app rather than root | Pass |
| TC-06 | Verify effective database account permissions | Application account has SELECT, INSERT and UPDATE permissions | Pass |
| TC-07 | Attempt an unauthorized DELETE operation | Database rejects the operation | Pass |
| TC-08 | Attempt an unauthorized CREATE TABLE operation | Database rejects the operation | Pass |
| TC-09 | Verify database connection failure message | Generic caller-facing error message is produced | Pass |

## Linked Bugs

No confirmed defects were assigned directly to ST-09.

### Related Bugs

| Bug ID | Description | Related Subtask | Status |
|---|---|---|---|
| BUG-S2-03-01 | Incorrect file paths in database setup documentation | ST-13 | Open |
| BUG-S2-03-02 | Database connection failure returns CLI exit code 0 | ST-12 | Open |

BUG-S2-03-01 affects the documented location of the credentials template.

BUG-S2-03-02 affects the process exit status when database connectivity fails.

Neither defect invalidates the successfully verified restricted account configuration and permissions.

## Testing History

### 2 December 2026 - Secure Database Configuration Testing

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
| Application Database Account | attendance_app |
| Endpoint | Not applicable - configuration and direct database testing |

### Implementation Files

The following files were relevant to this subtask:

- `.gitignore`
- `backend/config/database.php`
- `backend/config/credentials.example.php`
- `backend/database/create_app_user.sql`
- `backend/database/README.md`
- `config/credentials.php`

The local credentials file is environment-specific and must not be committed to the repository.

No actual database passwords are included in this report.

### Preconditions

- The project repository is available locally.
- PHP and the PDO MySQL extension are configured.
- MySQL Server is running locally.
- The attendance_db database exists.
- The required database tables exist.
- The restricted application database account has been configured.
- A valid local credentials file exists.
- The application can establish a PDO database connection.
- Git is available through the terminal.
- Permission tests target the local development database only.

### Test Execution

#### TC-01 - Verify separate local credentials file

**Steps**

1. Inspect the database connection implementation.
2. Identify the location from which the application loads its credentials.
3. Verify that the local credentials file exists.
4. Verify that the tracked credentials template exists separately.
5. Avoid displaying actual credential values.

The following command was used to verify the local file:

```bash
test -f config/credentials.php
```

**Expected**

The local credentials configuration exists separately from the tracked credentials template.

Actual database credentials are not required to be embedded directly in the database connection implementation.

**Actual**

The local credentials file was confirmed to exist at:

```text
config/credentials.php
```

The credentials template was available at:

```text
backend/config/credentials.example.php
```

The database connection implementation loads the local credentials configuration separately.

The file existence verification passed.

**Result:** Pass

---

#### TC-02 - Verify Git ignore configuration

**Steps**

1. Identify the local credentials file.
2. Execute Git's ignore verification command.
3. Inspect the returned ignore rule.
4. Confirm that the rule applies to the local credentials file.

The following command was executed:

```bash
git check-ignore -v config/credentials.php
```

**Expected**

Git identifies an ignore rule that excludes the local credentials file from normal tracking.

**Actual**

The following ignore rule was returned:

```text
.gitignore:19:**/credentials.php config/credentials.php
```

The repository contains a rule that excludes credentials.php files.

The local credentials file matched the configured ignore rule.

**Result:** Pass

**Note**

Git ignore rules help prevent accidental tracking of untracked files.

They do not remove files that have already been committed, and they do not prevent a user from deliberately force-adding an ignored file.

---

#### TC-03 - Verify credentials files are not tracked

**Steps**

1. Inspect the current Git index.
2. Search for tracked files named credentials.php.
3. Check both the repository root and nested directories.
4. Verify whether any matching files are returned.

The following command was executed:

```bash
git ls-files -- 'credentials.php' ':(glob)**/credentials.php'
```

**Expected**

No actual credentials.php files are returned from the current Git index.

**Actual**

The command returned no output.

No tracked files matching the specified credentials.php paths were identified.

The local credentials file was not present in the current Git index.

**Result:** Pass

**Note**

This verification applies to the current Git index only.

A complete Git history audit and repository-wide secret scan were not performed.

The result does not establish that sensitive information has never been committed elsewhere in the repository.

---

#### TC-04 - Inspect credentials template

**Steps**

1. Locate backend/config/credentials.example.php.
2. Inspect the configuration structure.
3. Identify the database and SMTP password fields.
4. Check whether the fields contain placeholders or empty values.
5. Report only the classification of each password field.
6. Avoid printing actual password values.

**Expected**

The credentials template does not contain an actual database password.

Password fields contain appropriate placeholders or empty values.

**Actual**

The initial QA inspection assumed a nested database configuration structure.

This assumption did not match the actual credentials template structure.

The inspection method was adjusted to identify password fields using their configuration paths.

The final inspection returned:

```text
smtp.password: EMPTY
password: PLACEHOLDER
```

The database password field contained a placeholder.

The SMTP password field was empty.

No actual password values were printed during the final verification.

**Result:** Pass

**Testing Note**

The initial inspection method required correction because of an incorrect QA assumption about the configuration structure.

This was a limitation of the initial test method, not a defect in the credentials template.

The corrected inspection successfully established the intended result.

---

#### TC-05 - Verify restricted database account authentication

**Steps**

1. Establish a database connection using getDatabaseConnection().
2. Retrieve the active database name.
3. Retrieve the authenticated database account.
4. Verify that the application does not connect using the root account.

The following SQL query was used during the related PDO connection verification:

```sql
SELECT DATABASE(), CURRENT_USER(), @@port;
```

**Expected**

The application successfully connects using the restricted attendance_app database account.

**Actual**

The following connection details were confirmed:

| Field | Observed Value |
|---|---|
| Database | attendance_db |
| Authenticated Account | attendance_app@127.0.0.1 |
| MySQL Port | 3307 |

The application successfully connected using the restricted database account.

The root account was not used by the application connection.

**Result:** Pass

**Evidence Note**

This result reuses the successful PDO connection evidence established under ST-08 TC-03.

A separate duplicate execution was not required for this verification.

---

#### TC-06 - Verify effective database account permissions

**Steps**

1. Establish a PDO database connection using the application configuration.
2. Execute SHOW GRANTS through the active connection.
3. Inspect the effective permissions of the authenticated account.
4. Compare the returned permissions with the intended restricted account configuration.

The following SQL statement was executed:

```sql
SHOW GRANTS;
```

**Expected**

The application database account has SELECT, INSERT and UPDATE permissions on attendance_db.

The account does not have unrestricted administrative or database modification privileges.

**Actual**

The following grants were returned:

```sql
GRANT USAGE ON *.* TO `attendance_app`@`127.0.0.1`;

GRANT SELECT, INSERT, UPDATE ON `attendance_db`.*
TO `attendance_app`@`127.0.0.1`;
```

The following permissions were confirmed:

| Permission | Granted |
|---|---|
| SELECT | Yes |
| INSERT | Yes |
| UPDATE | Yes |
| DELETE | No |
| CREATE | No |
| DROP | No |
| ALTER | No |
| GRANT OPTION | No |

The USAGE grant does not provide additional operational privileges.

The returned grants matched the intended restricted database account configuration.

**Result:** Pass

**Note**

The result applies to the authenticated application account in the tested local environment.

The effective permissions of every possible database account and deployment environment were not independently assessed.

---

#### TC-07 - Attempt an unauthorized DELETE operation

**Steps**

1. Establish a database connection using the restricted application account.
2. Attempt a DELETE operation against the attendance table.
3. Use a condition that cannot match any existing records.
4. Observe the database response.
5. Verify whether the operation is rejected.

The following SQL statement was used:

```sql
DELETE FROM attendance WHERE 1=0;
```

The condition was intentionally selected so that no existing attendance records could be deleted even if the account unexpectedly had DELETE permission.

**Expected**

The database rejects the operation because the application account does not have DELETE permission.

**Actual**

The database rejected the operation.

MySQL returned error code 1142.

The diagnostic identified that the DELETE command was denied for the attendance table.

The application account was unable to perform the unauthorized operation.

No attendance records were deleted.

**Result:** Pass

**Note**

The diagnostic identified the client using localhost, while CURRENT_USER() identified the authenticated grant account as attendance_app@127.0.0.1.

These values describe different aspects of the connection and do not independently establish a configuration defect.

---

#### TC-08 - Attempt an unauthorized CREATE TABLE operation

**Steps**

1. Establish a database connection using the restricted application account.
2. Attempt to execute a CREATE TABLE statement using the name of an existing table.
3. Observe the database response.
4. Verify whether the operation is rejected due to insufficient permissions.

The following SQL statement was used:

```sql
CREATE TABLE attendance (
    qa_test_id INT
);
```

The existing attendance table name was intentionally used to avoid creating an additional table if the account unexpectedly had CREATE permission.

**Expected**

The database rejects the operation because the application account does not have CREATE permission.

**Actual**

The database rejected the operation.

MySQL returned error code 1142.

The diagnostic identified that the CREATE command was denied for the attendance table.

The application account was unable to perform the unauthorized operation.

No new table was created.

The existing attendance table was not modified.

**Result:** Pass

**Note**

The test passed because the database returned a permission-denied error rather than merely reporting that the table already existed.

---

#### TC-09 - Verify database connection failure message

**Steps**

1. Use the recorded negative database connectivity test.
2. Attempt a connection using invalid local database credentials.
3. Observe the connection failure response.
4. Identify the generic caller-facing error message.
5. Distinguish the generic message from diagnostic logging.
6. Avoid recording actual credential values.

**Expected**

The database connection failure produces a generic caller-facing error message rather than displaying the database password in that message.

**Actual**

The database connection failed when invalid credentials were supplied.

MySQL returned authentication error code 1045.

The database connection implementation produced the following generic message:

```text
A database error occurred.
```

Detailed database connection diagnostics were also visible in the CLI terminal through error logging.

The generic caller-facing message was successfully produced.

However, the CLI process returned exit code 0 despite the unsuccessful connection.

The incorrect process exit status is recorded separately as BUG-S2-03-02.

**Result:** Pass - Limited to generic error message verification

**Evidence Note**

This result reuses the previously recorded unsuccessful connection test.

The test confirms that a generic error message is produced.

It does not establish that detailed diagnostics are hidden from HTTP clients in the deployed application.

Production error logging configuration and HTTP response content were not tested.

## Additional Observations

### F-006 - Existing database account permissions

The application account creation script uses CREATE USER IF NOT EXISTS followed by GRANT statements.

The intended permissions are SELECT, INSERT and UPDATE.

However, granting these permissions does not automatically remove additional permissions that an existing account may already possess.

**Potential Impact**

If an existing application account has previously been granted broader permissions, re-executing the setup script may leave those permissions in place.

**Observed Result**

The actual application account used during testing had the intended restricted grants.

No excessive permissions were identified for that authenticated account.

**Current Classification**

Configuration observation.

No confirmed defect has been assigned.

A fresh-account and pre-existing-account provisioning comparison was not performed under this subtask.

### F-011 - Incorrect credentials template path

The database setup documentation references a credentials template path that does not match its actual repository location.

The actual template is located at:

```text
backend/config/credentials.example.php
```

The local credentials file expected by the database connection implementation is located at:

```text
config/credentials.php
```

The documentation discrepancy is recorded separately as BUG-S2-03-01 under ST-13.

### F-012 - Credentials loading outside the exception handler

Static source code review identified that the credentials file is loaded outside the PDO exception handler.

Missing or invalid configuration files may therefore follow a different error handling path from unsuccessful PDO connections.

This behaviour was not independently reproduced during ST-09.

It remains an error handling observation rather than a confirmed defect.

### F-014 - Incorrect CLI failure exit status

The database connection implementation produces a generic error message when authentication fails.

However, the connectivity test process returns exit code 0.

This can cause automated verification tools to incorrectly interpret a failed connection as a successful execution.

The issue is recorded as BUG-S2-03-02 under ST-12.

### Credential protection limitations

The local credentials file is ignored by Git and was not identified in the current Git index.

The credentials template uses a placeholder for the database password.

These checks do not constitute a complete repository secret audit.

The following areas were not independently verified:

- Historical Git commits.
- Credentials stored under unrelated filenames.
- Secrets embedded in other application files.
- Production credentials management.
- Production configuration file access restrictions.

### Database permission limitations

The restricted account cannot perform the tested DELETE and CREATE operations.

The account retains UPDATE permissions across attendance_db tables.

Database account permissions alone do not establish application-level authorization or audit record immutability.

Those behaviours require separate verification under the relevant feature tickets.

## Evidence

| Evidence | Observed Result |
|---|---|
| Local credentials file | config/credentials.php exists |
| Credentials template | backend/config/credentials.example.php exists |
| Git ignore rule | **/credentials.php |
| Git ignore rule location | .gitignore, line 19 |
| Tracked credentials.php files | None returned |
| Database password template field | PLACEHOLDER |
| SMTP password template field | EMPTY |
| Authenticated database account | attendance_app@127.0.0.1 |
| Active database | attendance_db |
| MySQL port | 3307 |
| Effective database permissions | SELECT, INSERT, UPDATE |
| Unauthorized DELETE operation | Rejected |
| DELETE error code | 1142 |
| Unauthorized CREATE operation | Rejected |
| CREATE error code | 1142 |
| Invalid credentials connection | Rejected |
| Authentication error code | 1045 |
| Generic connection error message | A database error occurred. |
| Unsuccessful CLI process exit code | 0 - linked defect |

### Evidence Sources

- Local configuration file existence checks.
- Git ignore verification output.
- Git index inspection.
- Credentials template inspection.
- PHP PDO connection verification.
- MySQL SHOW GRANTS output.
- Unauthorized database operation responses.
- Database authentication failure output.
- Static source code review.

The results documented above are reconstructed from the recorded testing session.

Some verification results reuse evidence established during related subtasks and environment preparation.

No actual database passwords are included.

No new test execution was performed during documentation recovery.

## Outstanding Verification

The following items remain outside the completed ST-09 testing scope:

- Complete repository secret scanning.
- Historical Git credential exposure assessment.
- Fresh and pre-existing database account provisioning behaviour.
- Production database account permissions.
- Production credentials storage and access restrictions.
- HTTP database connection failure responses.
- Production diagnostic logging configuration.
- Missing or invalid credentials file handling.
- Application-level authorization.
- Audit record modification restrictions.
- Full application security testing.

The following confirmed defects remain open:

- BUG-S2-03-01 - Incorrect file paths in database setup documentation.
- BUG-S2-03-02 - Database connection failure returns CLI exit code 0.

These defects are assessed under their respective subtasks.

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
| Confirmed Bugs Assigned Directly to ST-09 | 0 |

### Final Subtask Status: Pass

The secure database connection settings were successfully verified within the tested local environment.

The local credentials file exists separately from the tracked credentials template.

The credentials file is excluded through Git ignore rules and was not identified in the current Git index.

The credentials template uses a database password placeholder.

The application successfully connects using the restricted attendance_app account.

The effective account permissions match the intended SELECT, INSERT and UPDATE configuration.

Representative unauthorized DELETE and CREATE operations were rejected.

A generic caller-facing database connection error message was successfully produced during negative connectivity testing.

All nine planned ST-09 test cases passed within their defined verification scope.

The successful result does not establish complete application security, historical credential protection or production error handling security.

No confirmed defects were assigned directly to ST-09.

The original testing was completed on 2 December 2026.

Documentation was reconstructed on 3 December 2026 using the previously recorded test results.

This reconstruction does not represent a new test execution or regression test against a newer repository revision.
# ST-13 - Create the document and database setup script

## Information

| Field | Details |
|---|---|
| Ticket ID | S2-03 |
| Subtask ID | ST-13 |
| Subtask | Create the document and database setup script |
| Assigned Developer | Matthew (pending confirmation) |
| Related Requirements | AC-09, Definition of Done |
| Current QA Status | Partial Pass |
| Total Test Cases | 11 |
| Passed | 10 |
| Failed | 1 |
| Blocked | 0 |
| Not Run | 0 |
| Confirmed Bugs | 1 |

## Objective

Verify that the database setup documentation and SQL scripts provide a usable and repeatable process for establishing the database required by the Digital Attendance Tracking System.

Testing includes documentation availability, required file availability, setup prerequisites, file path accuracy, restricted account configuration instructions, clean database creation, database structure verification, schema re-execution, development seed data import, existing data preservation and connectivity verification.

## Acceptance Criteria

The following checklist represents the QA verification requirements derived from the subtask.

- [x] Database setup documentation exists.
- [x] The required database setup and configuration files exist.
- [x] Required software and environment prerequisites are documented.
- [ ] Documented setup file paths are correct and usable.
- [x] Restricted application database account setup instructions are documented.
- [x] The database schema can create a clean database.
- [x] The expected database structure is created successfully.
- [x] The schema can be executed again without errors that prevent successful completion.
- [x] Development seed data can be imported successfully.
- [x] Schema re-execution preserves existing development data.
- [x] The documented connectivity verification command executes successfully.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Verify database setup documentation exists | Database README is available | Pass |
| TC-02 | Verify required setup files exist | All seven required documentation, SQL, configuration and verification files are present | Pass |
| TC-03 | Verify setup prerequisites are documented | Required PHP, MySQL, PDO and terminal prerequisites are documented | Pass |
| TC-04 | Verify documented setup file paths | Documented commands reference correct and accessible file locations | Fail |
| TC-05 | Verify restricted account setup instructions | Documentation describes the intended restricted database account and permissions | Pass |
| TC-06 | Execute schema against a clean database | Database creation completes successfully | Pass |
| TC-07 | Verify clean database structure | Expected tables, keys, constraints and indexes are created | Pass |
| TC-08 | Re-execute the database schema | Schema re-execution completes successfully | Pass |
| TC-09 | Import development seed data | Expected development records are created | Pass |
| TC-10 | Verify existing database preservation | Schema re-execution preserves existing records and table contents | Pass |
| TC-11 | Execute documented connectivity verification command | Connectivity script executes successfully using valid credentials | Pass |

## Linked Bugs

| Bug ID | Description | Severity | Related Test Case | Status |
|---|---|---|---|---|
| BUG-S2-03-01 | Incorrect file paths in database setup documentation | Low (proposed) | TC-04 | Open |

### Bug Report

[BUG-S2-03-01 - Incorrect file paths in database setup documentation](bugs/BUG-S2-03-01.md)

### Related Bugs

| Bug ID | Description | Related Subtask | Status |
|---|---|---|---|
| BUG-S2-03-02 | Database connection failure returns CLI exit code 0 | ST-12 | Open |

BUG-S2-03-02 affects the reliability of the documented connectivity verification command when database connectivity fails.

### Related Findings

| Finding ID | Description | Classification |
|---|---|---|
| F-004 | CREATE TABLE IF NOT EXISTS does not update existing table definitions | Schema maintenance observation |
| F-006 | Existing database accounts may retain previous permissions | Configuration observation |
| F-007 | Development seed script uses hardcoded record identifiers | Seed script observation |
| F-008 | Development seed script does not wrap all inserts in a transaction | Seed script observation |
| F-009 | Development seed dates depend on the active MySQL session timezone | Configuration observation |
| F-011 | Documented credentials template path does not match the actual repository location | Confirmed defect |
| F-017 | Database setup documentation does not describe the password_reset_tokens table | Documentation observation |
| F-018 | Database setup documentation does not describe subsequent feature migrations | Documentation observation |

Finding F-011 has been promoted to confirmed bug BUG-S2-03-01.

## Testing History

### 2 December 2026 - Database Setup Documentation and Script Testing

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
| MySQL Host | 127.0.0.1 |
| MySQL Port | 3307 |
| Existing Development Database | attendance_db |
| Isolated QA Database | attendance_db_qa_st13 |
| Application Database Account | attendance_app |
| Privileged Database Account | Local root account |
| Endpoint | Not applicable - documentation and database setup testing |

### Implementation Files

The following files were relevant to this subtask:

- `backend/database/README.md`
- `backend/database/schema.sql`
- `backend/database/create_app_user.sql`
- `backend/database/seed.sql`
- `backend/config/credentials.example.php`
- `backend/config/database.php`
- `tests/test_connection.php`

The local credentials file was located at:

```text
config/credentials.php
```

The local credentials file is excluded from Git tracking.

No actual database passwords are included in this report.

### Preconditions

- The project repository is available locally.
- PHP is installed and available through the terminal.
- The PDO MySQL extension is enabled.
- MySQL Server is running locally.
- The existing attendance_db development database is operational.
- The existing development database contains seed data.
- A local privileged database account is available for isolated database creation.
- The isolated QA database does not exist before testing begins.
- The original development database must not be deleted or reset.
- Tracked SQL files must not be modified during QA execution.
- Unrelated feature migrations are excluded from the current testing scope.

### Testing Approach

Testing was divided into four stages:

1. Documentation and required file inspection.
2. Database environment and setup script preflight verification.
3. Isolated clean database creation and structure verification.
4. Development seed import, schema re-execution and data preservation verification.

The existing attendance_db database was preserved throughout testing.

A separate database named attendance_db_qa_st13 was created for clean database setup verification.

Temporary copies of the schema and seed scripts were prepared outside the repository.

The database name in those copies was changed to attendance_db_qa_st13.

The original tracked SQL files were not modified.

The schema was initially executed against the isolated database.

Development seed data was then imported before the schema was executed again.

This execution order allowed QA to verify both schema repeatability and preservation of existing records.

No shared or production database was used.

### Baseline Database Records

Before isolated database creation, the existing development database contained the following records:

| Table | Record Count |
|---|---:|
| staff | 3 |
| attendance | 5 |
| audit_logs | 1 |
| password_reset_tokens | 0 |

The isolated database attendance_db_qa_st13 did not exist before testing.

## Test Execution

### TC-01 - Verify database setup documentation exists

**Steps**

1. Inspect the project repository.
2. Locate the database setup documentation.
3. Verify that the README file exists.
4. Inspect the documentation for database setup instructions.

**Expected**

A database setup README exists and contains instructions for configuring the local database environment.

**Actual**

The following documentation file was confirmed to exist:

```text
backend/database/README.md
```

The README contained instructions covering:

- Required software.
- Database schema creation.
- Restricted application database account creation.
- Development seed data.
- Local credentials configuration.
- Database connectivity verification.
- Database usage guidance.

The database setup documentation was available for inspection.

**Result:** Pass

---

### TC-02 - Verify required setup files exist

**Steps**

1. Review the database setup documentation.
2. Identify the required database setup files.
3. Inspect their actual repository locations.
4. Verify that each required file exists.

**Expected**

All required database setup, configuration and connectivity verification files are available.

**Actual**

The following files were confirmed to exist:

| Required File | Actual Repository Location | Result |
|---|---|---|
| Database setup documentation | backend/database/README.md | Exists |
| Database schema | backend/database/schema.sql | Exists |
| Application account setup script | backend/database/create_app_user.sql | Exists |
| Development seed script | backend/database/seed.sql | Exists |
| Credentials template | backend/config/credentials.example.php | Exists |
| Database connection implementation | backend/config/database.php | Exists |
| Connectivity verification script | tests/test_connection.php | Exists |

All seven required files were available.

**Result:** Pass

**Note**

This test verifies actual file availability.

It does not establish that the file paths specified in the README are correct.

Documentation path accuracy is assessed separately under TC-04.

---

### TC-03 - Verify setup prerequisites are documented

**Steps**

1. Open the database setup README.
2. Locate the software requirements.
3. Identify the required PHP version.
4. Identify the required MySQL version.
5. Verify that the PDO MySQL extension is documented.
6. Verify that terminal access is included in the prerequisites.

**Expected**

The documentation identifies the software and environment dependencies required to establish the database connection.

**Actual**

The README documented the following prerequisites:

| Requirement | Documented Configuration |
|---|---|
| PHP | PHP 8.2 or later |
| PHP database extension | pdo_mysql |
| MySQL | MySQL 8.0.16 or later |
| Terminal | Required for setup commands |

The documentation also described local database configuration and the use of MySQL ports 3306 or 3307, depending on the environment.

The tested local environment satisfied the documented software requirements.

| Component | Tested Version |
|---|---|
| PHP | 8.6.0 |
| MySQL | 8.0.46 |

The required prerequisites were documented.

**Result:** Pass

---

### TC-04 - Verify documented setup file paths

**Related Bug:** BUG-S2-03-01

**Steps**

1. Open the database setup README.
2. Identify the file paths referenced by the setup instructions.
3. Compare the documented paths with the actual repository structure.
4. Verify the credentials template source path from the repository root.
5. Compare the documented credentials copy command with the actual file location.
6. Record any path discrepancies.

**Expected**

The documented setup commands reference files that exist at the specified locations.

The documentation clearly identifies the working directory required for each command.

A developer following the instructions should be able to locate and copy the credentials template without manually correcting the documented source path.

**Actual**

Several documented file paths did not match their actual locations when interpreted from the repository root.

| Documented Path | Actual Repository Location |
|---|---|
| database/schema.sql | backend/database/schema.sql |
| database/create_app_user.sql | backend/database/create_app_user.sql |
| database/seed.sql | backend/database/seed.sql |
| config/credentials.example.php | backend/config/credentials.example.php |

The README included the following credentials copy command at line 48:

```bash
cp config/credentials.example.php config/credentials.php
```

From the repository root, the documented source path was checked.

The following result was observed:

```text
config/credentials.example.php: NOT FOUND
backend/config/credentials.example.php: EXISTS
```

The documented credentials template source path did not exist at the specified repository-root location.

The actual template was located inside backend/config.

The database connection implementation expects the local credentials file at the repository-root config directory.

The documented setup process therefore requires path correction or clearer working directory instructions.

**Result:** Fail

### Defect Analysis

The README uses relative file paths that do not consistently correspond with the actual repository structure.

The documented SQL paths could resolve from the backend directory, but the credentials destination expected by the application is relative to the repository root.

The documentation does not clearly establish a consistent working directory for the complete setup process.

The credentials source path discrepancy was directly verified.

The remaining SQL path discrepancies were identified through documentation and repository structure inspection.

Not every documented SQL command was independently executed exactly as written.

### Impact

Developers following the setup documentation from the repository root may encounter missing file errors.

This may:

- Delay local database environment preparation.
- Prevent the credentials template from being copied successfully.
- Require developers to investigate the repository structure manually.
- Increase the likelihood of incorrect local credentials file placement.
- Create unnecessary setup difficulties for QA and other team members.

The issue does not prevent database setup when the correct paths are used.

### Classification

| Field | Details |
|---|---|
| Bug ID | BUG-S2-03-01 |
| Proposed Severity | Low |
| Status | Open |
| Affected Component | Database setup documentation |
| Confirmed Failure | Documented credentials source path does not exist from the repository root |

The bug requires documentation correction and QA retesting.

---

### TC-05 - Verify restricted account setup instructions

**Steps**

1. Inspect the database setup README.
2. Locate the application database account creation instructions.
3. Inspect the application account creation SQL script.
4. Verify that a restricted database account is specified.
5. Verify the documented database permissions.
6. Verify that password configuration guidance is included.

**Expected**

The documentation describes the creation of a restricted application database account.

The intended account receives SELECT, INSERT and UPDATE permissions rather than unrestricted administrative privileges.

Actual database passwords are not committed to the repository.

**Actual**

The README described the use of the attendance_app database account.

The documented permissions were:

- SELECT.
- INSERT.
- UPDATE.

The application account setup script contained account creation statements for the following local host configurations:

- attendance_app@localhost.
- attendance_app@127.0.0.1.

The script used placeholder password values.

The script included a warning against committing an actual database password.

The documented permissions matched the intended restricted application account configuration.

The actual restricted account permissions had already been verified successfully under ST-09.

**Result:** Pass

**Note**

This test verifies the documented account setup instructions and corresponding script configuration.

The application account creation script was not re-executed during the isolated ST-13 testing.

No existing database account passwords or grants were modified.

Fresh-account provisioning and pre-existing-account provisioning behaviour were not independently compared during this subtask.

---

### TC-06 - Execute schema against a clean database

**Steps**

1. Connect to the local MySQL server using the privileged database account.
2. Verify the active server and port.
3. Verify that the existing attendance_db database is present.
4. Verify that attendance_db_qa_st13 does not exist.
5. Create a temporary directory outside the repository.
6. Prepare temporary copies of the schema and seed scripts.
7. Replace the original database name with attendance_db_qa_st13 in the temporary copies.
8. Inspect the database creation and USE statements.
9. Execute the temporary schema script against the local MySQL server.
10. Retrieve the process exit code.
11. Verify that the isolated database was created.

**Expected**

The database schema successfully creates a clean database.

The SQL script completes without a fatal execution error.

The existing attendance_db database remains available.

**Actual**

The existing development database was confirmed to exist.

The isolated database did not exist before testing.

The active privileged database account was root@localhost.

The active MySQL port was 3307.

A temporary directory was created:

```text
/tmp/tmp.jgHjXieWKZ
```

Temporary schema and seed script copies were prepared.

The representative preparation commands were:

```bash
QA_SQL_DIR=$(mktemp -d)

sed 's/\battendance_db\b/attendance_db_qa_st13/g' \
    backend/database/schema.sql \
    > "$QA_SQL_DIR/schema.sql"

sed 's/\battendance_db\b/attendance_db_qa_st13/g' \
    backend/database/seed.sql \
    > "$QA_SQL_DIR/seed.sql"
```

The temporary schema copy contained the following database selection statements:

```sql
CREATE DATABASE IF NOT EXISTS attendance_db_qa_st13
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE attendance_db_qa_st13;
```

The temporary seed script also selected attendance_db_qa_st13.

The temporary schema was executed using the equivalent of:

```bash
mysql --host=127.0.0.1 \
    --port=3307 \
    --protocol=TCP \
    --user=root \
    --password \
    --show-warnings \
    < "$QA_SQL_DIR/schema.sql"

echo "Schema import exit code: $?"
```

The schema import completed successfully.

The following result was observed:

```text
Schema import exit code: 0
```

MySQL returned warning code 1681 concerning deprecated integer display width.

The warning did not prevent successful database creation.

The isolated database attendance_db_qa_st13 was successfully created.

**Result:** Pass

**Testing Note**

The database name was intentionally changed in temporary script copies to protect the existing development database.

The script comparison showed formatting differences consistent with line-ending changes, in addition to the intended database name substitution.

No additional SQL logic changes were identified during inspection.

Complete byte-level equivalence was not independently established.

The original tracked SQL files were not modified.

---

### TC-07 - Verify clean database structure

**Steps**

1. Connect to the newly created isolated database.
2. Inspect the database character set and collation.
3. Retrieve the available tables.
4. Verify the table storage engines.
5. Inspect primary key constraints.
6. Inspect foreign key constraints.
7. Inspect unique constraints.
8. Inspect check constraints.
9. Inspect index metadata.
10. Verify that the newly created tables contain no records before seed import.

**Expected**

The schema creates the required database structure successfully.

The required tables, primary keys, foreign keys, unique constraints, check constraints and indexes are present.

The newly created tables are empty before seed data is imported.

**Actual**

The isolated database was created with the following configuration:

| Field | Observed Value |
|---|---|
| Database | attendance_db_qa_st13 |
| Character Set | utf8mb4 |
| Collation | utf8mb4_unicode_ci |

The following four tables were created:

| Table | Storage Engine | Collation |
|---|---|---|
| staff | InnoDB | utf8mb4_unicode_ci |
| attendance | InnoDB | utf8mb4_unicode_ci |
| audit_logs | InnoDB | utf8mb4_unicode_ci |
| password_reset_tokens | InnoDB | utf8mb4_unicode_ci |

The original three tables required by S2-03 were present.

The updated schema also created the password_reset_tokens table.

#### Primary Keys

| Table | Primary Key Column |
|---|---|
| staff | staff_id |
| attendance | record_id |
| audit_logs | audit_id |
| password_reset_tokens | token_id |

Four primary key constraints were identified.

#### Foreign Keys

The following foreign key constraints were identified:

| Constraint | Related Table |
|---|---|
| fk_attendance_staff | attendance |
| fk_audit_attendance | audit_logs |
| fk_audit_changed_by | audit_logs |
| fk_password_reset_tokens_staff | password_reset_tokens |

Four foreign key constraints were present.

#### Unique Constraints

The following unique constraints were identified:

| Constraint | Related Table |
|---|---|
| uq_staff_email | staff |
| uq_staff_employee_number | staff |
| uq_password_reset_tokens_hash | password_reset_tokens |

Three additional unique constraints were present, excluding the primary keys.

#### Check Constraints

The following check constraint was identified:

| Constraint | Related Table |
|---|---|
| chk_attendance_clock_order | attendance |

#### Indexes

The index metadata inspection returned the following results:

| Table | Distinct Indexes |
|---|---:|
| staff | 3 |
| attendance | 3 |
| audit_logs | 3 |
| password_reset_tokens | 4 |
| Total | 13 |

A total of 13 distinct indexes were identified.

The metadata query returned 16 index column rows.

#### Initial Record Counts

| Table | Record Count |
|---|---:|
| staff | 0 |
| attendance | 0 |
| audit_logs | 0 |
| password_reset_tokens | 0 |

All four tables were empty before development seed data was imported.

The expected database structure was successfully created.

**Result:** Pass

**Scope Note**

The password_reset_tokens table was included in structural verification because it was present in the updated schema.

Password reset functionality was not tested under S2-03.

---

### TC-08 - Re-execute the database schema

**Steps**

1. Use the isolated database created during TC-06.
2. Import development seed data as described under TC-09.
3. Capture the existing table record counts and checksums.
4. Execute the temporary schema script again against the isolated database.
5. Observe the SQL execution output.
6. Retrieve the process exit code.
7. Verify that all expected tables remain available.

**Expected**

The database schema can be executed again against an existing database.

The script completes successfully without fatal SQL errors.

The existing database and required tables remain available.

**Actual**

The schema was executed again after development seed data had been imported.

MySQL returned the following informational messages and warning:

| Code | Description |
|---|---|
| 1007 | Database already exists |
| 1050 | Table already exists |
| 1681 | Deprecated integer display width |

The existing-table notes applied to the four tables created during the initial schema import.

The schema re-execution completed successfully.

The process returned exit code 0.

All four expected tables remained present.

The CREATE DATABASE IF NOT EXISTS and CREATE TABLE IF NOT EXISTS statements allowed the schema script to complete successfully when the database and tables already existed.

**Result:** Pass

**Note**

The successful re-execution verifies repeatability of the tested schema creation script.

It does not establish that the script can migrate an older database structure to a newer schema definition.

CREATE TABLE IF NOT EXISTS does not modify an existing table to match a changed CREATE TABLE definition.

---

### TC-09 - Import development seed data

**Steps**

1. Use the isolated database created during TC-06.
2. Verify that the expected tables are empty.
3. Inspect the temporary seed script database selection.
4. Configure the MySQL session timezone to +02:00.
5. Execute the temporary seed script once.
6. Retrieve the process exit code.
7. Inspect the resulting staff records.
8. Inspect the resulting attendance records.
9. Inspect the resulting audit record.
10. Verify the expected record counts.

**Expected**

The development seed script executes successfully against the clean isolated database.

The script creates three staff records, five attendance records and one audit record.

The development data maintains the required database relationships.

**Actual**

The temporary seed script was executed using the equivalent of:

```bash
mysql --host=127.0.0.1 \
    --port=3307 \
    --protocol=TCP \
    --user=root \
    --password \
    --init-command="SET time_zone = '+02:00'" \
    --show-warnings \
    < "$QA_SQL_DIR/seed.sql"
```

The seed import completed successfully.

The process returned exit code 0.

#### Staff Records

| Staff ID | Employee Number | Role | Active |
|---|---|---|---:|
| 1 | EMP001 | staff | 1 |
| 2 | EMP002 | staff | 1 |
| 3 | EMP900 | manager | 1 |

#### Attendance Records

| Record ID | Staff ID | Clock In | Clock Out |
|---|---|---|---|
| 1 | 1 | 2026-11-29 08:00:00 | 2026-11-29 16:00:00 |
| 2 | 1 | 2026-11-30 08:00:00 | 2026-11-30 17:00:00 |
| 3 | 1 | 2026-12-01 09:00:00 | 2026-12-01 17:00:00 |
| 4 | 1 | 2026-12-02 08:00:00 | NULL |
| 5 | 2 | 2026-12-01 08:00:00 | 2026-12-01 16:00:00 |

#### Audit Record

| Field | Observed Value |
|---|---|
| Audit ID | 1 |
| Attendance Record ID | 2 |
| Changed By | 3 |
| Old Clock Out | 2026-11-30 16:00:00 |
| New Clock Out | 2026-11-30 17:00:00 |
| Reason | Employee forgot to clock out on time |

The seed script also created one open attendance record.

#### Final Seed Record Counts

| Table | Expected Count | Actual Count |
|---|---:|---:|
| staff | 3 | 3 |
| attendance | 5 | 5 |
| audit_logs | 1 | 1 |
| password_reset_tokens | 0 | 0 |

The expected development records were successfully created.

The observed staff, attendance and audit relationships matched the intended seed data.

**Result:** Pass

**Note**

The seed script is intended for development use and is documented as a one-time import.

The seed script was executed once against the isolated database.

Repeated seed execution was not tested.

The successful result does not establish that the seed script is idempotent.

---

### TC-10 - Verify existing database preservation

**Steps**

1. Capture the isolated database record counts after seed import.
2. Capture table checksums for all four isolated database tables.
3. Re-execute the temporary schema script.
4. Verify that schema re-execution completes successfully.
5. Retrieve the isolated database record counts again.
6. Retrieve the table checksums again.
7. Compare the before-and-after record counts.
8. Compare the before-and-after table checksums.
9. Verify the existing attendance_db database record counts.
10. Confirm that the isolated database testing did not target the original development database for modification.

**Expected**

Re-executing the schema preserves existing database records.

The isolated database record counts and table checksums remain unchanged.

The original attendance_db development database remains available with its original record counts.

**Actual**

The isolated database record counts and checksums were captured before schema re-execution.

The schema was executed again successfully.

The process returned exit code 0.

All four expected tables remained available.

#### Isolated Database Record Count Comparison

| Table | Before Re-execution | After Re-execution | Result |
|---|---:|---:|---|
| staff | 3 | 3 | Match |
| attendance | 5 | 5 | Match |
| audit_logs | 1 | 1 | Match |
| password_reset_tokens | 0 | 0 | Match |

#### Isolated Database Checksum Comparison

| Table | Before Re-execution | After Re-execution | Result |
|---|---:|---:|---|
| staff | 4007808912 | 4007808912 | Match |
| attendance | 3021820947 | 3021820947 | Match |
| audit_logs | 2678162016 | 2678162016 | Match |
| password_reset_tokens | 0 | 0 | Match |

All four table checksums matched their corresponding pre-execution values.

No change to the isolated database table contents was detected by the checksum comparison.

#### Original Development Database Record Counts

| Table | Baseline Count | Final Count | Result |
|---|---:|---:|---|
| staff | 3 | 3 | Match |
| attendance | 5 | 5 | Match |
| audit_logs | 1 | 1 | Match |
| password_reset_tokens | 0 | 0 | Match |

The original development database remained available.

Its final record counts matched the baseline record counts.

No schema or seed import operation during isolated testing targeted the original attendance_db database.

**Result:** Pass

**Evidence Limitation**

The isolated database preservation result is supported by both record count and checksum comparisons.

The original development database preservation result is supported by matching record counts and the isolated testing procedure.

Complete before-and-after checksums were not captured for the original attendance_db database.

---

### TC-11 - Execute documented connectivity verification command

**Steps**

1. Inspect the database setup README.
2. Locate the documented connectivity verification command.
3. Verify that the referenced script exists.
4. Use the recorded connectivity execution completed under ST-12.
5. Verify that the script successfully connects using valid local credentials.
6. Inspect the internal verification results.
7. Verify the successful process exit code.

**Expected**

The documented connectivity verification command references an available script.

The script executes successfully using valid local database credentials.

All internal connectivity checks pass.

The process returns exit code 0.

**Actual**

The README documented the following command:

```bash
php tests/test_connection.php
```

The referenced script existed at:

```text
tests/test_connection.php
```

The command had been successfully executed from the repository root during ST-12.

The application successfully connected to the existing attendance_db development database.

All 12 internal connectivity verification checks passed.

The process returned exit code 0.

| Field | Observed Value |
|---|---|
| Documented Command | php tests/test_connection.php |
| Referenced Script | Available |
| Database Connection | Successful |
| Internal Checks Passed | 12 |
| Internal Checks Failed | 0 |
| Process Exit Code | 0 |

The documented positive connectivity verification command was usable.

**Result:** Pass

**Evidence Note**

This test reuses the successful connectivity execution evidence from ST-12 TC-05 and TC-06.

The connectivity script was not independently reconfigured to connect to attendance_db_qa_st13.

The isolated database was verified through direct MySQL queries.

The documented application connectivity command was verified against the existing configured development database.

**Related Defect**

BUG-S2-03-02 remains open because the connectivity script returns exit code 0 when database authentication fails.

The successful positive connectivity result does not resolve that defect.

## Additional Observations

### F-004 - Schema re-execution does not perform migrations

The database schema uses CREATE DATABASE IF NOT EXISTS and CREATE TABLE IF NOT EXISTS.

These statements allow the creation script to be executed again without recreating existing tables.

The schema re-execution test completed successfully and preserved existing data.

However, CREATE TABLE IF NOT EXISTS does not update an existing table when its definition changes.

**Potential Impact**

Developers working with an older database structure may need additional migration scripts to apply subsequent schema changes.

**Current Classification**

Schema maintenance observation.

No confirmed defect has been assigned against the original schema repeatability requirement.

### F-006 - Existing application account configuration

The application account creation script uses CREATE USER IF NOT EXISTS.

The script grants the intended SELECT, INSERT and UPDATE permissions.

However, existing accounts may retain previously configured passwords or additional permissions.

The script does not independently establish that an existing account has only the intended permissions.

The actual restricted account used during testing was verified successfully under ST-09.

Fresh and pre-existing account provisioning behaviour was not independently tested during ST-13.

### F-007 - Hardcoded seed record identifiers

The development seed script uses predefined record identifiers and relationships.

The script executed successfully against the clean isolated database.

However, executing the seed script against an existing database containing conflicting identifiers may cause duplicate key errors.

The README identifies the seed script as a one-time development operation.

Repeated seed execution was not tested.

This remains a seed script observation rather than a confirmed defect.

### F-008 - Seed script transaction handling

Static source code review identified that the development seed script does not wrap all insert operations in a single explicit transaction.

A failure during a later insert operation could potentially leave earlier records committed.

The completed seed import succeeded without a fatal execution error.

Partial seed import failure behaviour was not independently reproduced.

No confirmed defect has been assigned.

### F-009 - Seed data timezone dependency

The seed script uses CURDATE() to generate attendance dates.

The returned date depends on the active MySQL session timezone.

The isolated seed import explicitly configured the session timezone to +02:00.

This ensured that the generated development attendance dates were based on the intended SAST session time.

Independent seed imports using different session timezones were not tested.

### F-011 - Incorrect database setup documentation paths

The documented credentials template path does not match its actual repository location when interpreted from the repository root.

Additional SQL file paths also require clearer working directory instructions.

The credentials source path discrepancy was directly verified.

Finding F-011 has been promoted to confirmed bug BUG-S2-03-01.

### F-017 - Password reset table documentation

The updated database schema creates the password_reset_tokens table.

The database setup README primarily describes the original three required tables:

- staff.
- attendance.
- audit_logs.

The additional password reset table is not described in the existing database setup documentation.

The table was successfully created during isolated schema verification.

Password reset functionality remains outside the original S2-03 testing scope.

The documentation discrepancy is recorded as an observation rather than an additional confirmed S2-03 defect.

### F-018 - Subsequent feature migrations

The updated repository contains additional database migration scripts, including:

```text
backend/database/migrations/002_qr_clock_in.sql
backend/database/s2-09b_add_duration_seconds.sql
```

The database setup README does not describe the execution of these subsequent feature migrations.

Neither migration was applied during ST-13.

Testing remained limited to the original S2-03 database setup requirements and the current base schema.

The migration scripts require separate assessment under their relevant feature tickets.

### Deprecated integer display width warning

MySQL returned warning code 1681 during schema creation and re-execution.

The warning concerns deprecated integer display width syntax.

Both schema executions completed successfully with exit code 0.

The expected database structure was created and preserved.

The warning is recorded as a compatibility and maintenance observation.

No functional failure was demonstrated.

### Database reset instructions

The README includes instructions for dropping attendance_db when starting again from a clean database.

The reviewed reset instructions do not include an explicit data-loss warning alongside the destructive operation.

Dropping a database permanently removes its tables and records.

The reset operation was not executed during QA testing.

Instead, an isolated QA database was created to protect the existing development data.

This is recorded as a documentation safety observation.

### Credentials configuration instructions

The README instructs developers to replace placeholder password values when configuring the application database account.

The application account setup script includes a warning against committing actual passwords.

Because the SQL setup script is tracked in Git, editing it directly with real credentials may introduce an accidental credential exposure risk.

No actual database password was added to a tracked SQL file during ST-13.

No database account passwords or permissions were changed during the isolated setup verification.

### Isolated database retention

The isolated database attendance_db_qa_st13 was retained following testing.

No database deletion or cleanup operation was performed.

The temporary SQL script copies were created outside the repository.

Cleanup remains a separate local environment maintenance activity and should only be performed after confirming the intended database and temporary file locations.

## Evidence

### Documentation Verification Evidence

| Evidence | Observed Result |
|---|---|
| Database README | Exists |
| Required setup files | 7 of 7 present |
| PHP prerequisite | Documented |
| MySQL prerequisite | Documented |
| PDO MySQL prerequisite | Documented |
| Terminal prerequisite | Documented |
| Restricted account instructions | Documented |
| Intended application permissions | SELECT, INSERT, UPDATE |
| Documented credentials template path | Not found from repository root |
| Actual credentials template path | Exists |
| Documented connectivity command | Available and successfully verified |

### Clean Database Creation Evidence

| Evidence | Observed Result |
|---|---|
| Isolated database before testing | Did not exist |
| Isolated database name | attendance_db_qa_st13 |
| MySQL port | 3307 |
| Initial schema import exit code | 0 |
| Database character set | utf8mb4 |
| Database collation | utf8mb4_unicode_ci |
| Tables created | 4 |
| InnoDB tables | 4 |
| Primary key constraints | 4 |
| Foreign key constraints | 4 |
| Additional unique constraints | 3 |
| Check constraints | 1 |
| Distinct indexes | 13 |
| Index metadata rows | 16 |
| Initial staff records | 0 |
| Initial attendance records | 0 |
| Initial audit records | 0 |
| Initial password reset token records | 0 |

### Seed Import Evidence

| Evidence | Observed Result |
|---|---|
| Seed import exit code | 0 |
| Seed session timezone | +02:00 |
| Staff records created | 3 |
| Attendance records created | 5 |
| Audit records created | 1 |
| Password reset token records created | 0 |
| Open attendance records | 1 |

### Schema Re-execution Evidence

| Evidence | Observed Result |
|---|---|
| Schema re-execution exit code | 0 |
| Database already exists note | 1007 |
| Table already exists notes | 1050 |
| Integer display width warning | 1681 |
| Expected tables remaining | 4 |
| Isolated database record counts | Unchanged |
| Isolated database table checksums | All matched |
| Original database record counts | Unchanged |
| Original tracked SQL files | Not modified |

### Data Preservation Evidence

| Table | Isolated Database Final Count | Original Database Final Count | Isolated Checksum Match |
|---|---:|---:|---|
| staff | 3 | 3 | Yes |
| attendance | 5 | 5 | Yes |
| audit_logs | 1 | 1 | Yes |
| password_reset_tokens | 0 | 0 | Yes |

### Evidence Sources

- Repository file existence verification.
- Database README inspection.
- Static SQL script review.
- Documented path verification.
- Local MySQL server connection output.
- Database existence verification.
- Temporary SQL script preparation and comparison.
- Schema import output.
- SQL process exit code verification.
- Database metadata queries.
- Table storage engine and collation inspection.
- Primary key, foreign key and constraint metadata.
- Index metadata.
- Development seed import output.
- Staff, attendance and audit record inspection.
- Table checksum comparisons.
- Final database record count comparisons.
- Previously recorded ST-12 connectivity verification results.

The results documented above are reconstructed from the recorded testing session.

Representative commands explain the verification method and are not necessarily exact copies of the original terminal commands.

No actual database passwords are included.

No new test execution was performed during documentation recovery.

## Outstanding Verification

### Required Bug Retesting

BUG-S2-03-01 remains open.

After the developer corrects the database setup documentation, QA must verify that:

1. The README clearly identifies the required working directory.
2. The documented schema script path resolves correctly.
3. The documented application account creation script path resolves correctly.
4. The documented development seed script path resolves correctly.
5. The documented credentials template source path resolves correctly.
6. The credentials copy command places the local file in the location expected by the application.
7. The local credentials file remains excluded from Git tracking.
8. The documented connectivity verification command remains usable.
9. The corrected instructions provide a consistent and reproducible local setup process.

Any setup retesting must use a safe local environment.

Existing development, shared or production databases must not be deleted to verify the documentation.

The bug must not be closed until QA has verified the corrected instructions.

### Related Outstanding Defect

BUG-S2-03-02 remains open under ST-12.

The connectivity verification script must correctly report unsuccessful database connections using a non-zero CLI exit code.

### Additional Outstanding Verification

The following items remain outside the completed ST-13 test case set:

- Complete execution of every README instruction exactly as written.
- Fresh restricted account creation through the documented account setup script.
- Existing account provisioning and permission reconciliation.
- Repeated development seed execution.
- Partial seed import failure and transaction recovery.
- Database migration execution.
- Migration repeatability.
- Password reset functionality.
- QR attendance database functionality.
- Attendance duration migration functionality.
- Production database setup.
- xneelo deployment configuration.
- Full application integration testing.

The isolated QA database and temporary SQL copies remain subject to controlled local cleanup.

These additional scenarios were not counted as failed or unexecuted ST-13 test cases because they were outside the defined test case set.

## Overall QA Result

| Metric | Result |
|---|---:|
| Total Test Cases | 11 |
| Passed | 10 |
| Failed | 1 |
| Blocked | 0 |
| Not Run | 0 |
| Test Execution Rate | 100% |
| Test Pass Rate | 90.91% |
| Confirmed Bugs Assigned Directly to ST-13 | 1 |
| Open Bugs Assigned Directly to ST-13 | 1 |
| Closed Bugs Assigned Directly to ST-13 | 0 |

### Final Subtask Status: Partial Pass

The database setup documentation and required setup files were successfully located.

The required software prerequisites and restricted application account instructions are documented.

The database schema successfully created a clean isolated database.

The expected database tables, primary keys, foreign keys, unique constraints, check constraints and indexes were created.

The development seed script successfully imported the expected records.

The database schema was successfully executed again against the populated isolated database.

All isolated database record counts and table checksums remained unchanged following schema re-execution.

The existing development database remained available with its original record counts.

The documented positive connectivity verification command executed successfully using valid local credentials.

AC-09 is considered verified within the tested base schema creation and re-execution scope.

However, the database setup documentation contains incorrect or insufficiently contextualized relative file paths.

The documented credentials template source path was confirmed to be incorrect when interpreted from the repository root.

This issue has been documented as BUG-S2-03-01.

Ten of the eleven planned ST-13 test cases passed.

One test case failed.

The subtask cannot receive an unconditional Pass result until the confirmed documentation defect has been corrected and successfully retested.

The completed testing establishes that the base database schema and development seed scripts are operational within the tested isolated local environment.

It does not establish that the complete documented setup process can be followed without correction or that the database is ready for production deployment.

The original testing was completed on 2 December 2026.

Documentation was reconstructed on 3 December 2026 using the previously recorded test results.

This reconstruction does not represent a new test execution or regression test against a newer repository revision.

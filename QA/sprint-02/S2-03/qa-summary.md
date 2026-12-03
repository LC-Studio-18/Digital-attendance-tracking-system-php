# S2-03 - Database Setup and Attendance Tables QA Summary

## 1. Ticket Information

| Field | Details |
|---|---|
| Project | Digital Attendance Tracking System |
| Institution | Life Choices Academy |
| Team | Team 3 |
| Sprint | Sprint 2 |
| Ticket ID | S2-03 |
| Ticket Title | Set up MySQL database and attendance tables |
| Assigned Developer | Matthew (pending confirmation) |
| QA Tester | Aviv - Team 3 QA |
| Developer Branch | backend3-database-setup |
| QA Branch | QA3 |
| Backend Technology | PHP |
| Database Technology | MySQL |
| Database Connection Technology | PHP PDO |
| Intended Deployment Provider | xneelo |
| Testing Date | 2 December 2026 |
| Documentation Recovery Date | 3 December 2026 |
| Project Deadline | 4 December 2026 |
| Overall QA Status | Partial Pass |
| Final QA Sign-off | Pending |

## 2. Executive Summary

QA testing was completed for the 13 identifiable subtasks associated with S2-03.

The objective was to verify that the MySQL database, required attendance-related tables, database constraints, table relationships, PHP PDO connection, secure database configuration, timezone configuration, indexes and database setup scripts satisfy the defined ticket requirements.

A total of 130 QA test cases were assessed.

The results were:

- 127 passed.
- 2 confirmed failures.
- 1 provisional failure awaiting requirements clarification.
- 0 blocked.
- 0 not run.

The overall test pass rate was 97.69%.

Ten subtasks received a Pass result.

Three subtasks received a Partial Pass result.

Two confirmed defects were identified:

- BUG-S2-03-01 - Incorrect file paths in database setup documentation.
- BUG-S2-03-02 - Database connection failure returns CLI exit code 0.

An additional database constraint finding, F-005, requires clarification regarding whether the staff is_active field must enforce Boolean values at the database level.

The core database implementation was successfully verified within the tested local development environments.

The required database tables, primary keys, foreign keys, relationships, indexes, PDO connection and SAST timezone configuration were operational.

The base database schema successfully created a clean isolated database and was successfully executed again without detected changes to existing isolated database table contents.

However, the ticket cannot receive unconditional QA approval because two confirmed defects remain open, one requirements clarification remains outstanding and application-wide prepared statement usage has not been fully verified.

The overall ticket status is Partial Pass.

## 3. Testing Scope

### 3.1 In Scope

Testing was limited to the S2-03 ticket acceptance criteria, identifiable subtasks and Definition of Done.

The following areas were included:

- MySQL database creation.
- Database character set and collation.
- Database schema design.
- Staff table structure and constraints.
- Attendance table structure and constraints.
- Audit log table structure and constraints.
- Primary key enforcement.
- Foreign key enforcement.
- Database table relationships.
- Referential integrity.
- Foreign key update and delete behaviour.
- PHP PDO database connectivity.
- PDO connection configuration.
- Representative prepared statement execution.
- Local credentials configuration.
- Git exclusion of local credentials files.
- Restricted application database account permissions.
- Representative unauthorized database operations.
- PHP and MySQL session timezone configuration.
- Database-generated timestamps.
- Database indexes.
- Representative MySQL query execution plans.
- Database connectivity verification scripts.
- Positive and negative connectivity verification.
- CLI process exit code verification.
- Database setup documentation.
- Clean database creation.
- Development seed data import.
- Schema re-execution.
- Existing data preservation.

### 3.2 Out of Scope

The following areas were not included in the completed S2-03 functional testing scope:

- Full application integration testing.
- End-to-end user workflows.
- Employee dashboard functionality.
- Administrator and manager dashboard functionality.
- Application authentication and authorization.
- Password reset functionality.
- QR code attendance functionality.
- Application-level duplicate clock-in prevention.
- Attendance duration calculation functionality.
- Application-level attendance correction workflows.
- Automatic audit log creation through application endpoints.
- Application-wide SQL injection testing.
- Full repository secret scanning.
- Production-scale performance testing.
- Concurrent application usage.
- Production database configuration.
- xneelo deployment verification.
- Full application regression testing.

Additional database structures introduced during parallel feature development were inspected only where necessary to establish the state of the tested base schema.

Their associated application functionality was not tested under S2-03.

### 3.3 Scope Decisions

The original S2-03 scope required the following three database tables:

- staff
- attendance
- audit_logs

During testing, the updated repository revision also contained the password_reset_tokens table.

This additional table was included in structural database creation verification because it was part of the current base schema.

Password reset functionality remained outside the ticket scope.

The following additional migration scripts were identified:

- `backend/database/migrations/002_qr_clock_in.sql`
- `backend/database/s2-09b_add_duration_seconds.sql`

Neither migration was applied during S2-03 testing.

Their implementation and functionality require verification under the relevant feature tickets.

The QA scope also treated QR metadata handling, request token handling and duplicate clock-in prevention as backend feature responsibilities rather than additional S2-03 database requirements.

Permanent attendance record deletion was identified as prohibited for application managers and administrators based on the available project clarification.

Application-level enforcement of that restriction was not independently verified during this ticket.

## 4. Testing Environment

### 4.1 Academy Development Environment

| Field | Details |
|---|---|
| Environment | Academy computer |
| Operating System | Windows |
| Terminal | Git Bash |
| PHP Version | 8.6.0 |
| MySQL Version | 8.0.46 |
| MySQL Host | 127.0.0.1 |
| MySQL Port | 3307 |
| Database | attendance_db |
| Application Database Account | attendance_app |
| QA Branch | QA3 |
| Tested Commit | `7e0d066d4da84604185911a9d3ea6ef641aae3e3` |

The academy environment was used for initial database setup and testing of the first six subtasks.

The database was created locally using the provided schema.

The restricted application database account was configured.

Development seed data was imported.

The required database structure and constraints were verified.

### 4.2 Personal Laptop Development Environment

| Field | Details |
|---|---|
| Environment | Personal laptop |
| Operating System | Windows |
| Terminal | Git Bash UCRT64 |
| PHP Version | 8.6.0 |
| MySQL Version | 8.0.46 |
| MySQL Host | 127.0.0.1 |
| MySQL Port | 3307 |
| Database | attendance_db |
| Isolated QA Database | attendance_db_qa_st13 |
| Application Database Account | attendance_app |
| QA Branch | QA3 |
| Tested Commit | `f5dc03e45911d5558789c7a786e80d0aa06ba906` |

The personal laptop environment was used to continue testing the remaining subtasks.

PHP, the PDO MySQL extension and MySQL Server were configured locally.

The updated repository revision was inspected before continuing testing.

The database was created and seeded locally.

The remaining database relationship, PDO configuration, secure connection, timezone, index, connectivity and setup script tests were completed.

### 4.3 Repository Revision Changes

Two repository revisions were used during the testing process.

| Testing Stage | Commit |
|---|---|
| Initial academy testing | `7e0d066d4da84604185911a9d3ea6ef641aae3e3` |
| Continued personal laptop testing | `f5dc03e45911d5558789c7a786e80d0aa06ba906` |

The updated repository revision introduced additional database-related functionality.

The original staff, attendance and audit_logs table definitions remained unchanged between the inspected revisions.

The relevant database connection implementation, development seed script, application account setup script and connectivity verification script also remained unchanged.

The updated base schema included the password_reset_tokens table.

Additional feature migration scripts were identified but were not executed.

The original test results were retained because the relevant original database definitions remained unchanged.

A complete regression execution of all earlier test cases against the later revision was not performed.

The combined QA results must therefore be interpreted as evidence collected across the two documented revisions rather than a complete single-revision regression result.

### 4.4 Environment Limitations

All completed tests were performed against local development environments.

No shared or production database was used.

No xneelo deployment environment was tested.

No actual database passwords are included in the QA documentation.

## 5. Testing Approach

### 5.1 Requirements-Based Testing

Test cases were derived from:

- Ticket acceptance criteria.
- Identifiable ticket subtasks.
- Definition of Done.
- Relevant implementation files.
- Database schema definitions.
- Available project requirements clarifications.

Each subtask was assessed individually.

Detailed test cases, execution results, observations and evidence were recorded in the corresponding subtask documentation.

### 5.2 Static Testing

Static review included inspection of:

- Database schema SQL.
- Application account creation SQL.
- Development seed SQL.
- PHP database connection implementation.
- Credentials configuration template.
- Git ignore rules.
- Database connectivity verification script.
- Database setup README.

Static observations were distinguished from confirmed runtime defects.

Potential issues were not automatically classified as confirmed bugs without sufficient evidence of incorrect behaviour or a violated requirement.

### 5.3 Dynamic Testing

Dynamic testing included:

- Database creation.
- SQL metadata queries.
- Valid and invalid record insertion.
- Constraint enforcement.
- Boundary value verification.
- Primary key and foreign key verification.
- Referential integrity testing.
- Database account permission testing.
- PDO connection verification.
- Prepared statement execution.
- Timestamp generation and comparison.
- MySQL EXPLAIN query plan inspection.
- Connectivity script execution.
- CLI process exit code verification.
- Isolated database creation and re-execution.

### 5.4 Positive Testing

Positive tests verified that valid operations were accepted and produced the expected results.

Examples included:

- Creating valid staff records.
- Creating valid attendance records.
- Creating valid audit records.
- Establishing database connections using valid credentials.
- Executing prepared statements.
- Importing development seed data.
- Executing the database schema successfully.

### 5.5 Negative Testing

Negative tests verified that invalid or unauthorized operations were rejected.

Examples included:

- Duplicate primary keys.
- Duplicate employee numbers.
- Duplicate email addresses.
- NULL values in mandatory fields.
- Invalid staff roles.
- Values exceeding defined field lengths.
- Invalid foreign key references.
- Clock-out timestamps preceding clock-in timestamps.
- Unauthorized DELETE operations.
- Unauthorized CREATE TABLE operations.
- Invalid database credentials.

### 5.6 Boundary Value Testing

Boundary value testing was used for database field lengths and attendance timestamp constraints.

Examples included:

- Maximum supported employee number length.
- Maximum supported staff name lengths.
- Maximum supported email length.
- Maximum supported password hash length.
- Maximum supported audit reason length.
- Values exceeding the configured maximum lengths.
- Equal clock-in and clock-out timestamps.
- Clock-out timestamps occurring before clock-in.

### 5.7 Exploratory and Investigative Testing

Investigative tests were used to identify behaviours that might require additional business requirements or application-level validation.

Examples included:

- Non-Boolean values in the is_active field.
- Multiple open attendance records for the same employee.
- Empty or whitespace-only audit reasons.
- Modification of existing audit records.
- Foreign key cascade behaviour.
- MySQL optimizer index selection.

A successful investigative test means the intended behaviour was successfully observed and documented.

It does not automatically mean that the observed behaviour is approved as a business requirement.

### 5.8 Data Protection During Testing

Temporary database records were used for write-operation testing.

Transactions and rollback operations were used where appropriate.

Privileged database operations were restricted to controlled local testing.

Existing development records were not deliberately targeted for deletion.

A separate isolated database was created for clean database setup verification.

The original tracked schema and seed files were not modified for the isolated database tests.

## 6. Overall Test Results

### 6.1 Test Case Summary

| Metric | Result |
|---|---:|
| Identifiable Subtasks | 13 |
| Subtasks Tested | 13 |
| Total QA Test Cases | 130 |
| Test Cases Assessed | 130 |
| Passed | 127 |
| Confirmed Failed | 2 |
| Provisional Failed - Awaiting Clarification | 1 |
| Blocked | 0 |
| Not Run | 0 |
| Test Execution Rate | 100% |
| Test Pass Rate | 97.69% |
| Confirmed Failure Rate | 1.54% |
| Provisional Failure Rate | 0.77% |

### 6.2 Calculation Method

The test execution rate was calculated as:

```text
130 assessed test cases / 130 planned test cases × 100

= 100%
```

The test pass rate was calculated as:

```text
127 passed test cases / 130 planned test cases × 100

= 97.69%
```

The provisional failure is included in the total test case count but is not included in the confirmed defect count.

The developer-provided connectivity verification script contains 12 internal checks.

Those internal checks are included within the relevant QA test case and are not counted as 12 additional independent QA test cases.

Some QA test cases reuse evidence collected during related subtasks.

The total of 130 represents the number of documented QA test cases assessed, not the number of unique terminal commands executed.

### 6.3 Subtask Status Summary

| Subtask Status | Count |
|---|---:|
| Pass | 10 |
| Partial Pass | 3 |
| Fail | 0 |
| Blocked | 0 |
| Not Run | 0 |
| Total | 13 |

### 6.4 Defect Summary

| Defect Status | Count |
|---|---:|
| Confirmed Bugs | 2 |
| Open | 2 |
| In Progress | 0 confirmed |
| Ready for Retest | 0 confirmed |
| Closed | 0 |
| Won't Fix | 0 |
| Additional Findings Awaiting Requirements Clarification | 1 |

### 6.5 Severity Summary

| Proposed Severity | Confirmed Bug Count |
|---|---:|
| Critical | 0 |
| High | 0 |
| Medium | 1 |
| Low | 1 |
| Total | 2 |

The severity classifications remain proposed until confirmed through the team's defect triage process.

The absence of identified Critical or High severity bugs does not establish that the complete application is free of serious defects.

## 7. Subtask Results

| Subtask ID | Subtask | Total | Pass | Confirmed Fail | Provisional Fail | QA Status |
|---|---|---:|---:|---:|---:|---|
| ST-01 | Creating the MySQL database | 4 | 4 | 0 | 0 | Pass |
| ST-02 | Design the database schema | 7 | 7 | 0 | 0 | Pass |
| ST-03 | Create the staff table | 12 | 11 | 0 | 1 | Partial Pass |
| ST-04 | Create the attendance table | 12 | 12 | 0 | 0 | Pass |
| ST-05 | Create the audit_logs table | 12 | 12 | 0 | 0 | Pass |
| ST-06 | Configure primary and foreign keys | 13 | 13 | 0 | 0 | Pass |
| ST-07 | Establish relationships between tables | 12 | 12 | 0 | 0 | Pass |
| ST-08 | Configure the PHP PDO database connection | 10 | 10 | 0 | 0 | Pass |
| ST-09 | Implement secure database connection settings | 9 | 9 | 0 | 0 | Pass |
| ST-10 | Configure the SAST timezone | 9 | 9 | 0 | 0 | Pass |
| ST-11 | Add indexes to relevant database fields | 9 | 9 | 0 | 0 | Pass |
| ST-12 | Test database connectivity | 10 | 9 | 1 | 0 | Partial Pass |
| ST-13 | Create the document and database setup script | 11 | 10 | 1 | 0 | Partial Pass |
| **Total** | | **130** | **127** | **2** | **1** | **Partial Pass** |

### 7.1 ST-01 - Creating the MySQL database

**Result: Pass - 4/4**

The MySQL database was successfully created.

The expected database name, character set and collation were verified.

The schema import completed successfully.

### 7.2 ST-02 - Design the database schema

**Result: Pass - 7/7**

The required database tables, storage engines, columns, data types, constraints and relationships were verified.

The original three required tables used InnoDB.

Database design observations were recorded for requirements and implementation considerations.

### 7.3 ST-03 - Create the staff table

**Result: Partial Pass - 11/12**

The staff table structure, required fields, unique constraints, supported roles, default values and field length boundaries were successfully verified.

The is_active field accepted values outside the expected Boolean range of 0 and 1.

This behaviour was recorded as F-005.

Whether database-level Boolean enforcement is required remains subject to clarification.

### 7.4 ST-04 - Create the attendance table

**Result: Pass - 12/12**

The attendance table structure, required fields, timestamp constraints and automatic timestamp updates were successfully verified.

The database rejected clock-out timestamps preceding clock-in timestamps.

Investigative testing confirmed that multiple open attendance records can exist for the same staff member.

Duplicate clock-in prevention was treated as a backend feature responsibility.

### 7.5 ST-05 - Create the audit_logs table

**Result: Pass - 12/12**

The audit log table structure, required fields, timestamp fields and reason length boundaries were successfully verified.

Investigative testing identified that empty or whitespace-only reasons are accepted at the database level.

The restricted application database account could also modify existing audit records.

These behaviours were documented as observations requiring application-level or business requirements verification.

### 7.6 ST-06 - Configure primary and foreign keys

**Result: Pass - 13/13**

Primary key constraints were successfully verified.

Duplicate primary key values were rejected.

Valid foreign key references were accepted.

Invalid foreign key references were rejected during insert and update operations.

### 7.7 ST-07 - Establish relationships between tables

**Result: Pass - 12/12**

The relationships between staff, attendance and audit records were successfully verified.

One-to-many relationships and joined record retrieval behaved as expected.

Foreign key update cascades were verified.

Staff deletion restrictions were verified using temporary records.

Attendance deletion cascade behaviour was verified using temporary records and a privileged local account.

The attendance deletion cascade test was investigative and does not establish business approval for permanent attendance deletion.

### 7.8 ST-08 - Configure the PHP PDO database connection

**Result: Pass - 10/10**

The application successfully established a PDO database connection.

The intended database, restricted application account and connection settings were verified.

PDO exception mode, associative fetch mode, disabled emulated prepared statements, connection reuse and UTF-8 character set configuration were verified.

Representative prepared statement execution and a parameter-binding injection test passed.

Application-wide prepared statement usage remains outside the completed connection-level verification.

### 7.9 ST-09 - Implement secure database connection settings

**Result: Pass - 9/9**

The local credentials file was available separately from the tracked template.

Git ignore rules excluded the local credentials file.

No credentials.php files were identified in the current Git index.

The database password template field used a placeholder.

The restricted application database account had the intended SELECT, INSERT and UPDATE permissions.

Representative unauthorized DELETE and CREATE operations were rejected.

A generic database connection failure message was produced.

The result does not establish complete historical credential protection or production HTTP error handling security.

### 7.10 ST-10 - Configure the SAST timezone

**Result: Pass - 9/9**

PHP correctly used Africa/Johannesburg after database connection initialization.

The MySQL application session used +02:00.

MySQL session time was two hours ahead of UTC.

PHP and MySQL timestamp comparisons matched.

Staff creation, attendance and audit timestamps were generated consistently through the configured database connection.

Temporary testing records were successfully rolled back.

### 7.11 ST-11 - Add indexes to relevant database fields

**Result: Pass - 9/9**

The required primary key, unique and composite indexes were verified.

Nine distinct indexes were identified across the original three required tables.

All identified indexes were visible and used the BTREE index type.

Representative query execution plans confirmed that relevant indexes were available to the MySQL optimizer.

The results establish index availability and representative optimizer behaviour, not production-scale performance.

### 7.12 ST-12 - Test database connectivity

**Result: Partial Pass - 9/10**

The application successfully connected to the database using valid credentials.

The developer-provided connectivity verification script completed all 12 internal checks successfully.

Invalid credentials were correctly rejected.

However, unsuccessful database connectivity verification returned CLI exit code 0.

The defect was recorded as BUG-S2-03-02.

### 7.13 ST-13 - Create the document and database setup script

**Result: Partial Pass - 10/11**

The database setup documentation and required setup files were available.

The base database schema successfully created a clean isolated database.

Development seed data was imported successfully.

Schema re-execution completed successfully.

Isolated database record counts and table checksums remained unchanged.

However, the documented credentials template source path did not match the actual repository location when interpreted from the repository root.

The defect was recorded as BUG-S2-03-01.

## 8. Acceptance Criteria Verification

The following acceptance criterion identifiers were assigned for QA traceability.

The descriptions summarize the available ticket requirements rather than introducing additional approved requirements.

| ID | Acceptance Criterion | Related Subtasks | QA Status |
|---|---|---|---|
| AC-01 | MySQL database is successfully created | ST-01, ST-13 | Pass |
| AC-02 | Required primary and foreign keys are configured | ST-02, ST-06 | Pass |
| AC-03 | Required staff, attendance and audit_logs tables exist | ST-02, ST-03, ST-04, ST-05 | Pass |
| AC-04 | Required database table relationships are established | ST-02, ST-06, ST-07 | Pass |
| AC-05 | PHP PDO database connection is configured | ST-08, ST-09, ST-12 | Pass |
| AC-06 | Database queries use prepared statements | ST-08, ST-12 | Partial Pass |
| AC-07 | Database timestamps use Africa/Johannesburg time | ST-10, ST-12 | Pass |
| AC-08 | Relevant staff ID and attendance date indexes exist | ST-11 | Pass |
| AC-09 | Database creation script works against a clean database and can be executed again | ST-01, ST-13 | Pass |

### 8.1 Acceptance Criteria Summary

| Status | Count |
|---|---:|
| Pass | 8 |
| Partial Pass | 1 |
| Fail | 0 |
| Total | 9 |

### 8.2 AC-03 Clarification

The required three database tables exist and their core structures were successfully verified.

The provisional is_active finding does not invalidate the existence of the staff table.

However, clarification is required before the staff table subtask can receive unconditional approval.

### 8.3 AC-05 Clarification

The PHP PDO connection successfully establishes database connectivity using valid credentials.

The identified CLI exit code defect concerns unsuccessful connectivity verification reporting.

It does not invalidate the successful database connection configuration.

### 8.4 AC-06 - Prepared Statement Coverage Limitation

PDO was configured with emulated prepared statements disabled.

A representative parameterised SELECT statement successfully executed.

A representative SQL injection-style value supplied through parameter binding returned no matching records rather than altering the query logic.

The developer-provided connectivity verification script also successfully executed a prepared statement.

These results establish that the configured PDO connection supports prepared statements.

They do not establish that every database query throughout the application uses prepared statements correctly.

A complete application query review and endpoint-level verification were not performed under S2-03.

AC-06 therefore remains Partial Pass.

### 8.5 AC-07 Clarification

The PHP application database connection correctly configures Africa/Johannesburg and the MySQL session timezone to +02:00.

The tested database-generated timestamps were consistent with SAST.

Application-wide timestamp conversion, independently executed scripts and production timezone behaviour were not fully assessed.

AC-07 is considered passed within the database connection and timestamp generation scope of S2-03.

### 8.6 AC-08 Clarification

The required composite indexes exist on staff_id and the attendance timestamp fields.

Representative query plans confirmed that relevant indexes were available.

The acceptance criterion concerns index implementation.

Production query performance and every possible date-only query pattern were not independently verified.

### 8.7 AC-09 Clarification

The base database schema successfully created a clean isolated database.

The schema was successfully executed again against the populated isolated database.

Existing isolated database table contents were preserved according to record count and checksum comparisons.

The confirmed documentation path defect remains open under ST-13.

The successful schema execution result does not establish that every documented setup instruction can be followed without correction.

## 9. Definition of Done Verification

The following identifiers are QA-assigned traceability references.

They summarize the available Definition of Done requirements and should not be interpreted as official ticket numbering.

| ID | Definition of Done Item | Related Subtasks | QA Status |
|---|---|---|---|
| DoD-01 | MySQL database is created | ST-01, ST-13 | Pass |
| DoD-02 | Required database schema and tables are implemented | ST-02, ST-03, ST-04, ST-05 | Pass |
| DoD-03 | Primary and foreign keys are configured | ST-06 | Pass |
| DoD-04 | Required database relationships are established | ST-07 | Pass |
| DoD-05 | PHP PDO connection is configured | ST-08 | Pass |
| DoD-06 | Secure database connection settings are implemented | ST-09 | Pass |
| DoD-07 | Prepared statements are used for database queries | ST-08, ST-12 | Partial Pass |
| DoD-08 | Database connectivity is tested successfully | ST-12 | Partial Pass |
| DoD-09 | SAST timezone is configured and tested | ST-10 | Pass |
| DoD-10 | Relevant database indexes are implemented | ST-11 | Pass |
| DoD-11 | Database setup script is documented and tested | ST-13 | Partial Pass |
| DoD-12 | Backend implementation is reviewed and approved | Ticket-level review | Pending |

### 9.1 Definition of Done Summary

| Status | Count |
|---|---:|
| Pass | 8 |
| Partial Pass | 3 |
| Pending | 1 |
| Total | 12 |

### 9.2 Outstanding Definition of Done Items

#### DoD-07 - Prepared statement usage

Representative prepared statement execution passed.

Application-wide prepared statement usage has not been fully verified.

#### DoD-08 - Database connectivity verification

Successful connectivity is operational.

BUG-S2-03-02 remains open because unsuccessful connectivity verification returns CLI exit code 0.

#### DoD-11 - Database setup documentation

The database schema and development seed scripts are operational.

BUG-S2-03-01 remains open because the documented setup paths require correction or clarification.

#### DoD-12 - Backend review and approval

Formal backend review and approval have not been independently confirmed.

Developer completion or integration readiness does not automatically constitute formal QA approval.

The complete Definition of Done cannot currently be marked as satisfied.

## 10. Confirmed Bugs

### 10.1 Bug Summary

| Bug ID | Description | Subtask | Test Case | Proposed Severity | Status |
|---|---|---|---|---|---|
| BUG-S2-03-01 | Incorrect file paths in database setup documentation | ST-13 | TC-04 | Low | Open |
| BUG-S2-03-02 | Database connection failure returns CLI exit code 0 | ST-12 | TC-09 | Medium | Open |

### 10.2 BUG-S2-03-01 - Incorrect file paths in database setup documentation

The database setup README references a credentials template source path that does not exist when interpreted from the repository root.

Documented source path:

```text
config/credentials.example.php
```

Actual source path:

```text
backend/config/credentials.example.php
```

The database connection implementation expects the local credentials file at:

```text
config/credentials.php
```

Additional documented SQL paths also require clearer working directory instructions.

The credentials template source path discrepancy was directly verified.

The remaining SQL path discrepancies were identified through documentation and repository structure inspection.

The defect affects the reliability and reproducibility of local database setup.

The underlying database implementation remains operational when the correct paths are used.

**Proposed Severity:** Low

**Status:** Open

**Detailed Report:** [BUG-S2-03-01](bugs/BUG-S2-03-01.md)

### 10.3 BUG-S2-03-02 - Database connection failure returns CLI exit code 0

When invalid database credentials are supplied, MySQL correctly rejects the authentication attempt.

The database connection implementation produces a generic error message.

However, the PHP process returns exit code 0.

The relevant exception handling logic terminates execution using:

```php
exit('A database error occurred.');
```

This produces a generic error message but terminates the CLI process with status code 0.

The developer-provided connectivity verification script cannot reach its own final failure exit status handling.

Automated tools relying on process exit codes may incorrectly interpret the unsuccessful connection as successful.

The behaviour was observed in both local development environments.

No actual CI or deployment pipeline failure was demonstrated.

**Proposed Severity:** Medium

**Status:** Open

**Detailed Report:** [BUG-S2-03-02](bugs/BUG-S2-03-02.md)

### 10.4 Defect Management Requirements

Both confirmed defects require developer resolution and independent QA retesting.

The original failed test results must remain in the QA testing history.

Any subsequent fix must be recorded with its corresponding commit or pull request.

A developer reporting that a defect has been fixed does not establish successful resolution.

Only QA may close a defect after verifying the corrected behaviour.

## 11. Outstanding Requirements Clarification

### F-005 - Staff is_active field accepts non-Boolean values

| Field | Details |
|---|---|
| Finding ID | F-005 |
| Related Subtask | ST-03 |
| Related Test Case | TC-12 |
| Current Classification | Provisional Failure |
| Confirmed Technical Behaviour | Yes |
| Confirmed Business Requirement Violation | Pending |
| Confirmed Bug ID | Not assigned |
| Current Status | Awaiting Requirements Clarification |

### Description

The staff table defines is_active using a TINYINT(1) field.

The database accepts the expected values 0 and 1.

Testing also confirmed that the database accepts values such as 2 and -1.

No database CHECK constraint restricting is_active to 0 and 1 was identified.

### Expected Behaviour

If the business requirement specifies that is_active must represent a strictly Boolean database field, only 0 and 1 should be accepted.

### Actual Behaviour

The database accepted:

| Input | Database Result |
|---:|---|
| 0 | Accepted |
| 1 | Accepted |
| 2 | Accepted |
| -1 | Accepted |

The temporary testing records were rolled back.

### Potential Impact

Different application components may interpret non-Boolean values inconsistently.

For example, a component checking for an exact value of 1 may behave differently from a component treating any non-zero value as true.

No actual application authentication or account activation defect was demonstrated.

### Required Clarification

The team must confirm whether:

1. The database itself must enforce is_active values of 0 and 1.
2. Boolean validation is intended to be handled exclusively by the backend.
3. Both database-level and backend-level validation are required.

### Classification Decision

If strict database-level Boolean enforcement is confirmed as a requirement, the finding should be promoted to a confirmed defect and assigned an appropriate bug ID.

If backend validation is confirmed as the intended requirement, the database-level test expectation should be reassessed and the application-level validation verified under the relevant feature ticket.

The provisional result must not be silently converted to Pass without recording the requirements clarification and resulting decision.

No third confirmed bug is included in the current defect count.

## 12. Additional Technical Observations

The following findings were recorded during static, dynamic and investigative testing.

They are not all confirmed defects.

Their classifications reflect the available evidence and defined S2-03 scope.

| Finding ID | Observation | Current Classification |
|---|---|---|
| F-001 | Multiple open attendance records can exist for the same employee | Confirmed database behaviour; backend validation responsibility |
| F-002 | Deleting an attendance record using a privileged account cascades to associated audit records | Confirmed database behaviour; audit retention consideration |
| F-003 | Standalone schema does not explicitly configure the MySQL session timezone | Configuration observation |
| F-004 | CREATE TABLE IF NOT EXISTS does not update existing table definitions | Schema maintenance observation |
| F-005 | is_active accepts values outside 0 and 1 | Provisional failure; requirements clarification pending |
| F-006 | Existing application accounts may retain previous passwords or additional permissions | Configuration observation |
| F-007 | Development seed script uses hardcoded record identifiers | Seed script observation |
| F-008 | Development seed script does not wrap all inserts in one explicit transaction | Seed script observation |
| F-009 | Development seed dates depend on the active MySQL session timezone | Configuration observation |
| F-010 | Development seed data does not include an admin account | Test data observation |
| F-011 | Documented credentials template path does not match actual repository location | Confirmed bug BUG-S2-03-01 |
| F-012 | Credentials file loading occurs outside the PDO exception handler | Error handling observation |
| F-013 | Cached PDO connection is returned before timezone configuration is reapplied | Defensive configuration observation |
| F-014 | Unsuccessful database connection returns CLI exit code 0 | Confirmed bug BUG-S2-03-02 |
| F-015 | Empty or whitespace-only audit reasons are accepted | Confirmed database behaviour; validation requirement unconfirmed |
| F-016 | Existing audit records can be modified using the application database account | Confirmed database behaviour; audit immutability requirement unconfirmed |
| F-017 | Database setup README does not describe the password_reset_tokens table | Documentation observation |
| F-018 | Database setup README does not describe subsequent feature migrations | Documentation observation |

### 12.1 Duplicate Open Attendance Records

The attendance table does not independently prevent multiple open attendance records for the same employee.

The behaviour was reproduced during investigative testing.

The available project clarification identifies duplicate clock-in prevention as a backend feature responsibility.

The application-level prevention mechanism was not tested under S2-03.

### 12.2 Audit Record Retention

The foreign key between audit_logs and attendance uses ON DELETE CASCADE.

A privileged local database account was able to delete a temporary attendance record and its associated temporary audit record.

The restricted application database account does not have DELETE permission.

The available project clarification indicates that managers and administrators must not permanently delete attendance records through the application.

Application-level enforcement of this restriction requires separate verification.

The observed cascade behaviour is a potential audit retention consideration rather than an independently confirmed application defect.

### 12.3 Audit Reason Validation

The database accepts empty and whitespace-only audit reasons.

The database requires a non-NULL reason and enforces the configured maximum field length.

Whether meaningful non-empty reason validation must occur at the database level or backend level remains unconfirmed.

### 12.4 Audit Record Immutability

The restricted application database account has UPDATE permission on audit_logs.

Investigative testing confirmed that an existing temporary audit record could be modified.

The temporary changes were rolled back.

No application endpoint allowing unauthorized audit record modification was demonstrated.

The required audit immutability policy and application-level enforcement require clarification under the relevant feature scope.

### 12.5 Database Index Selection

A representative employee attendance date-range query identified both attendance composite indexes as possible indexes.

MySQL selected idx_attendance_staff_clockout and applied additional filtering to the clock_in condition.

The intended clock-in index existed and was available to the optimizer.

The selected execution plan was not classified as a performance defect because the dataset was small and no performance requirement violation was demonstrated.

### 12.6 Database Compatibility Warning

MySQL returned warning code 1681 concerning deprecated integer display width during schema creation and re-execution.

Both schema executions completed successfully.

The expected database structure was created and preserved.

The warning is recorded as a maintenance and compatibility observation.

### 12.7 Documentation Safety Observations

The database setup README includes instructions for dropping the database when starting again.

The reviewed instructions do not include an explicit data-loss warning alongside the destructive operation.

The destructive operation was not executed during QA testing.

The README also describes replacing password placeholders in a tracked SQL script.

The script warns developers against committing actual passwords.

These items are recorded as documentation safety considerations.

### 12.8 Findings Outside S2-03

Additional findings were recorded during inspection of the newer feature migration scripts and related backend implementation.

These included:

| Finding ID | Observation | Verification Status |
|---|---|---|
| F-019 | QR migration may not support repeated execution | Static observation; runtime not tested |
| F-020 | A column named created_at_utc uses a current timestamp default that depends on session time | Static observation; runtime not tested |
| F-021 | QR-related indexing does not independently enforce uniqueness | Static observation; business requirement not confirmed |
| F-022 | Attendance duration column does not independently enforce consistency with attendance timestamps | Static observation; runtime not tested |
| F-023 | Attendance duration migration does not backfill existing duration values | Static observation; runtime not tested |
| F-024 | QR clock-in implementation appears to store UTC-generated values in attendance timestamp fields otherwise used with SAST values | Static implementation concern; runtime impact not verified |

These findings are retained for the relevant feature tickets.

They are excluded from the S2-03 confirmed defect count and test case totals.

No QR or attendance duration migration was executed during S2-03 testing.

## 13. Key Technical Verification Results

### 13.1 Database Configuration

| Component | Verified Result |
|---|---|
| Database Name | attendance_db |
| Character Set | utf8mb4 |
| Collation | utf8mb4_unicode_ci |
| Required Tables | staff, attendance, audit_logs |
| Storage Engine | InnoDB |
| MySQL Port | 3307 in the tested local environments |

### 13.2 Required Database Tables

| Table | Primary Key | Main Purpose |
|---|---|---|
| staff | staff_id | Stores staff identity and account information |
| attendance | record_id | Stores employee attendance records |
| audit_logs | audit_id | Stores attendance correction history |

The updated base schema also contained password_reset_tokens.

The additional table was structurally verified during isolated database creation.

### 13.3 Database Relationships

| Relationship | Foreign Key | Delete Behaviour | Update Behaviour |
|---|---|---|---|
| attendance.staff_id to staff.staff_id | fk_attendance_staff | RESTRICT | CASCADE |
| audit_logs.record_id to attendance.record_id | fk_audit_attendance | CASCADE | CASCADE |
| audit_logs.changed_by to staff.staff_id | fk_audit_changed_by | RESTRICT | CASCADE |

The original three foreign key relationships were verified through metadata and representative runtime testing.

The additional password reset foreign key was identified during structural verification of the updated base schema.

### 13.4 Database Constraint Verification

| Constraint Area | Observed Result |
|---|---|
| Duplicate primary keys | Rejected |
| Duplicate employee numbers | Rejected |
| Duplicate email addresses | Rejected |
| NULL values in tested mandatory fields | Rejected |
| Invalid staff roles | Rejected |
| Values exceeding tested maximum field lengths | Rejected |
| Invalid foreign key references | Rejected |
| Clock-out preceding clock-in | Rejected |
| Equal clock-in and clock-out | Accepted; business interpretation not independently confirmed |
| Non-Boolean is_active values | Accepted; requirements clarification pending |

### 13.5 PDO Connection Configuration

| Configuration | Observed Result |
|---|---|
| PDO MySQL Driver | Available |
| PDO Connection | Successful |
| Database | attendance_db |
| Authenticated Account | attendance_app@127.0.0.1 |
| Error Mode | PDO::ERRMODE_EXCEPTION |
| Default Fetch Mode | PDO::FETCH_ASSOC |
| Emulated Prepared Statements | Disabled |
| Connection Reuse | Verified within the same execution |
| Client Character Set | utf8mb4 |
| Connection Character Set | utf8mb4 |
| Results Character Set | utf8mb4 |

### 13.6 Restricted Database Account

The effective grants of the authenticated application account were verified.

The intended database permissions were:

- SELECT.
- INSERT.
- UPDATE.

Representative unauthorized operations produced the following results:

| Operation | Observed Result |
|---|---|
| DELETE FROM attendance WHERE 1=0 | Rejected - MySQL error 1142 |
| CREATE TABLE attendance | Rejected - MySQL error 1142 |

The restricted application account was not granted DELETE or CREATE permission.

The permission results apply to the authenticated account in the tested local environment.

### 13.7 Timezone Configuration

| Configuration | Observed Result |
|---|---|
| PHP Timezone | Africa/Johannesburg |
| PHP UTC Offset | +02:00 |
| MySQL Application Session Timezone | +02:00 |
| MySQL Global Timezone | SYSTEM |
| MySQL Session Offset from UTC | 120 minutes |
| Recorded PHP and MySQL Timestamp Differences | 0 seconds |

The five-second QA timestamp comparison tolerance was selected for verification purposes.

It was not an independently confirmed business requirement.

### 13.8 Index Verification

| Table | Distinct Indexes Verified |
|---|---:|
| staff | 3 |
| attendance | 3 |
| audit_logs | 3 |
| Total | 9 |

The following attendance composite indexes were verified:

- idx_attendance_staff_clockin.
- idx_attendance_staff_clockout.

The following audit indexes were verified:

- idx_audit_record.
- idx_audit_changed_by.

All nine indexes were visible and used the BTREE index type.

### 13.9 Connectivity Verification

| Scenario | Expected Exit Code | Actual Exit Code | Result |
|---|---|---:|---|
| Valid credentials | 0 | 0 | Pass |
| Invalid credentials | Non-zero | 0 | Fail |
| Valid credentials restored | 0 | 0 | Pass |

All 12 internal checks in the developer-provided connectivity verification script passed when valid credentials were configured.

The incorrect negative connectivity exit status remains an open defect.

## 14. Isolated Database Setup and Data Preservation

### 14.1 Isolated Database

A separate local database was created to verify the database setup process without deleting or resetting the existing development database.

| Field | Details |
|---|---|
| Existing Database | attendance_db |
| Isolated QA Database | attendance_db_qa_st13 |
| MySQL Port | 3307 |
| Initial Isolated Database State | Did not exist |
| Initial Schema Import Exit Code | 0 |
| Seed Import Exit Code | 0 |
| Schema Re-execution Exit Code | 0 |

Temporary copies of the schema and seed scripts were prepared with the isolated database name.

The original tracked SQL files were not modified.

The temporary script comparison showed formatting differences consistent with line-ending changes.

No additional SQL logic changes were identified during inspection.

Complete byte-level equivalence was not independently established.

### 14.2 Isolated Database Structure

| Component | Observed Count |
|---|---:|
| Tables | 4 |
| InnoDB Tables | 4 |
| Primary Keys | 4 |
| Foreign Keys | 4 |
| Additional Unique Constraints | 3 |
| Check Constraints | 1 |
| Distinct Indexes | 13 |
| Index Metadata Rows | 16 |

The four tables were:

- staff.
- attendance.
- audit_logs.
- password_reset_tokens.

All four tables were initially empty.

### 14.3 Development Seed Data

The development seed script was executed once against the isolated database.

| Table | Initial Count | Seeded Count |
|---|---:|---:|
| staff | 0 | 3 |
| attendance | 0 | 5 |
| audit_logs | 0 | 1 |
| password_reset_tokens | 0 | 0 |

The expected development records were successfully created.

The seed script was not tested for repeated execution.

### 14.4 Schema Re-execution

The database schema was executed again after development seed data had been imported.

MySQL returned informational messages indicating that the database and tables already existed.

The schema re-execution completed successfully with exit code 0.

All four expected tables remained available.

### 14.5 Isolated Database Checksum Verification

| Table | Before Schema Re-execution | After Schema Re-execution | Result |
|---|---:|---:|---|
| staff | 4007808912 | 4007808912 | Match |
| attendance | 3021820947 | 3021820947 | Match |
| audit_logs | 2678162016 | 2678162016 | Match |
| password_reset_tokens | 0 | 0 | Match |

All isolated database table checksums matched.

The isolated database record counts also remained unchanged.

No change to the isolated database table contents was detected.

### 14.6 Original Development Database Preservation

| Table | Original Baseline Count | Final Count | Result |
|---|---:|---:|---|
| staff | 3 | 3 | Match |
| attendance | 5 | 5 | Match |
| audit_logs | 1 | 1 | Match |
| password_reset_tokens | 0 | 0 | Match |

The original development database remained available.

No schema or seed import operation during the isolated testing stage targeted the original database for modification.

Complete before-and-after checksums were not captured for the original development database.

The original database preservation result is therefore supported by matching record counts and the isolated testing procedure rather than complete table checksum verification.

### 14.7 Isolated Testing Limitations

The application account creation script was not re-executed during isolated database setup.

No existing database account passwords or grants were modified.

The developer-provided PHP connectivity verification script was tested against the existing configured attendance_db database rather than the isolated database.

The isolated database was verified through direct MySQL queries.

The isolated database and temporary SQL script copies were retained following testing.

No database deletion or cleanup operation was performed.

## 15. QA Documentation and Evidence

### 15.1 Subtask Documentation

| Subtask | Detailed QA Report |
|---|---|
| ST-01 | [Creating the MySQL database](st-01-creating-the-mysql-database.md) |
| ST-02 | [Design the database schema](st-02-design-the-database-schema.md) |
| ST-03 | [Create the staff table](st-03-create-the-staff-table.md) |
| ST-04 | [Create the attendance table](st-04-create-the-attendance-table.md) |
| ST-05 | [Create the audit_logs table](st-05-create-the-audit-logs-table.md) |
| ST-06 | [Configure primary and foreign keys](st-06-configure-primary-and-foreign-keys.md) |
| ST-07 | [Establish relationships between tables](st-07-establish-relationships-between-tables.md) |
| ST-08 | [Configure the PHP PDO database connection](st-08-configure-the-php-pdo-database-connection.md) |
| ST-09 | [Implement secure database connection settings](st-09-implement-secure-database-connection-settings.md) |
| ST-10 | [Configure the SAST timezone](st-10-configure-the-sast-timezone.md) |
| ST-11 | [Add indexes to relevant database fields](st-11-add-indexes-to-relevant-database-fields.md) |
| ST-12 | [Test database connectivity](st-12-test-database-connectivity.md) |
| ST-13 | [Create the document and database setup script](st-13-create-the-document-and-database-setup-script.md) |

### 15.2 Bug Documentation

| Bug ID | Detailed Bug Report |
|---|---|
| BUG-S2-03-01 | [Incorrect file paths in database setup documentation](bugs/BUG-S2-03-01.md) |
| BUG-S2-03-02 | [Database connection failure returns CLI exit code 0](bugs/BUG-S2-03-02.md) |

### 15.3 Documentation Location

The intended QA documentation location is:

```text
QA/sprint-02/S2-03/
```

The documentation is maintained on the QA3 branch.

The complete documentation set consists of:

- 13 subtask QA reports.
- 2 confirmed bug reports.
- 1 consolidated QA summary.

Total: 16 Markdown documents.

### 15.4 Evidence Sources

The QA results are supported by recorded evidence from:

- PHP terminal output.
- MySQL terminal output.
- Database schema inspection.
- Database metadata queries.
- Table structure verification.
- Constraint enforcement responses.
- Database error codes.
- SQL insertion and update results.
- Transaction rollback results.
- Database account permission verification.
- Git ignore verification.
- Git index inspection.
- Credentials template inspection.
- PDO connection verification.
- Prepared statement execution.
- Timestamp comparisons.
- MySQL EXPLAIN output.
- Connectivity verification script output.
- CLI process exit codes.
- File existence verification.
- Isolated database creation output.
- Development seed import output.
- Table checksum comparisons.
- Repository revision comparison.
- Static source code review.

### 15.5 Documentation Recovery

The original testing was completed on 2 December 2026.

Some QA documentation had not been successfully pushed to the remote QA branch before the testing environment was changed.

The missing documentation was reconstructed on 3 December 2026 using the previously recorded testing sessions and observed results.

The reconstructed documentation preserves the original test outcomes, confirmed defects, technical observations and outstanding verification requirements.

Representative code excerpts and commands are included where necessary to explain the testing method.

They should not automatically be interpreted as exact copies of every original terminal command or raw transcript.

No new test execution was performed solely as part of the documentation recovery process.

The final remote repository state must be independently verified after the complete documentation set has been committed and pushed.

## 16. Outstanding Actions

| Action ID | Required Action | Proposed Owner | Status |
|---|---|---|---|
| OA-01 | Correct database setup documentation paths for BUG-S2-03-01 | Assigned database developer | Pending |
| OA-02 | Correct CLI failure exit status for BUG-S2-03-02 | Assigned backend developer | Pending |
| OA-03 | Confirm database-level Boolean enforcement requirements for is_active | Product Owner / relevant team members | Pending |
| OA-04 | Reassess ST-03 TC-12 after requirements clarification | QA | Pending |
| OA-05 | Retest BUG-S2-03-01 after developer correction | QA | Pending |
| OA-06 | Retest BUG-S2-03-02 after developer correction | QA | Pending |
| OA-07 | Verify prepared statement usage across relevant application queries | Backend developers / QA | Pending |
| OA-08 | Confirm formal backend review and approval | Relevant reviewer / team | Pending |
| OA-09 | Verify the final integrated implementation under the relevant integration ticket | QA | Pending |
| OA-10 | Confirm the discrepancy between the displayed ticket subtask count and identifiable subtasks | Product Owner / team | Pending |
| OA-11 | Verify that all 16 QA documents are committed and available on the remote QA3 branch | QA | Pending |
| OA-12 | Update the ticket-level QA result after required fixes and retesting | QA | Pending |

The proposed action owners are based on the relevant responsibilities.

Individual ownership has not been independently confirmed for every action.

### 16.1 Bug Retesting Requirements

Both confirmed bugs must remain open until the developer provides a fix and QA independently verifies the corrected behaviour.

Retesting must record:

- The fix commit or pull request.
- The tested repository revision.
- The testing environment.
- The expected result.
- The actual result.
- The retest outcome.
- Any relevant regression results.
- The final bug status.

### 16.2 Requirements Clarification Requirements

The is_active finding must be resolved through a documented requirements decision.

The test result and ticket summary must be updated according to the confirmed requirement and any necessary subsequent testing.

### 16.3 Ticket Subtask Count Clarification

The available ticket information displayed a completion count of 14/14.

Only 13 identifiable subtasks were available for QA assessment.

All 13 identifiable subtasks were tested.

No additional fourteenth subtask was invented or assumed.

The discrepancy requires confirmation before claiming that every possible ticket subtask has been independently verified.

## 17. Testing Limitations

### 17.1 Local Environment Limitation

Testing was performed exclusively against local development environments.

The results do not establish production database connectivity, production configuration or deployment readiness.

### 17.2 Repository Revision Limitation

Testing was completed across two documented repository revisions.

The relevant original database table definitions and connection implementation remained unchanged between the inspected revisions.

However, a complete regression execution of all 130 test cases against one final integrated revision was not performed.

Subsequent repository changes require appropriate regression assessment.

### 17.3 Requirements Limitation

Some observed database behaviours depend on business requirements that have not been fully confirmed.

These include:

- Database-level Boolean enforcement.
- Audit record immutability.
- Audit reason validation.
- Audit record retention.
- Application-level duplicate clock-in prevention.

The relevant findings have been documented without automatically classifying every observed behaviour as a confirmed defect.

### 17.4 Prepared Statement Coverage Limitation

Representative prepared statement execution was successfully verified.

A complete application-wide review of every database query was not performed.

AC-06 and the corresponding Definition of Done item remain partially verified.

### 17.5 Security Testing Limitation

The local credentials file, Git ignore configuration and restricted application account permissions were verified.

Representative unauthorized database operations were rejected.

The completed tests do not constitute a comprehensive security audit.

Historical Git credential exposure, complete repository secret scanning, application authorization, production configuration and HTTP diagnostic exposure were not fully verified.

### 17.6 Performance Testing Limitation

Database indexes and representative MySQL EXPLAIN query plans were verified.

The test dataset contained a small number of development records.

No production-scale performance benchmarks, load tests or concurrency tests were performed.

### 17.7 Migration Testing Limitation

Additional feature migrations were identified in the updated repository.

They were not applied during S2-03 testing.

The completed results do not establish migration correctness, migration repeatability or compatibility with the complete integrated application.

### 17.8 Database Setup Limitation

The base schema was successfully created and re-executed.

The development seed script was executed once successfully.

The application account creation script was not independently re-executed during isolated database setup.

Every README instruction was not executed exactly as written.

The complete documented setup process remains partially verified.

### 17.9 Evidence Recovery Limitation

The reconstructed documentation is based on recorded test results and available testing history.

It does not represent a new execution of the complete test suite.

Representative commands and source code excerpts may differ in formatting from the original terminal commands.

### 17.10 Formal Approval Limitation

Formal backend review and final QA approval have not been independently confirmed.

Developer implementation completion and reported integration readiness are distinct from formal QA sign-off.

## 18. Integration Readiness Recommendation

### 18.1 Verified Database Readiness

The completed testing establishes that the following core components are operational within the tested local development environments:

- MySQL database creation.
- Required database tables.
- Primary key enforcement.
- Foreign key enforcement.
- Required database relationships.
- PHP PDO connectivity.
- Restricted application database account configuration.
- SAST application session timezone configuration.
- Required database indexes.
- Development seed data import.
- Base schema re-execution.
- Positive database connectivity verification.

### 18.2 Remaining Issues

The following issues remain outstanding:

- BUG-S2-03-01 - Incorrect database setup documentation paths.
- BUG-S2-03-02 - Incorrect CLI failure exit code.
- F-005 - Database-level Boolean enforcement clarification.
- Partial application-wide prepared statement verification.
- Formal backend review and approval.
- Final integrated revision verification.
- Ticket subtask count clarification.

### 18.3 Recommendation

The verified core database implementation may proceed to controlled local integration testing, subject to the team's agreement and the relevant integration requirements.

The two confirmed defects do not demonstrate that the core database connection or original attendance table structure is unusable.

However, their existence must remain visible during integration planning.

The recommendation to proceed with controlled local integration does not constitute:

- Unconditional S2-03 approval.
- Confirmation that the complete Definition of Done has been satisfied.
- Production deployment approval.
- Complete application security approval.
- Complete application integration approval.
- Closure of the identified defects.

Final ticket approval remains dependent on the outstanding verification and resolution activities.

## 19. Final QA Assessment and Sign-off

### 19.1 Final Results

| Assessment Area | Result |
|---|---|
| Identifiable Subtasks Tested | 13/13 |
| Test Cases Assessed | 130/130 |
| Test Cases Passed | 127 |
| Confirmed Failed Test Cases | 2 |
| Provisional Failed Test Cases | 1 |
| Test Pass Rate | 97.69% |
| Subtasks Passed | 10 |
| Subtasks Partially Passed | 3 |
| Acceptance Criteria Passed | 8/9 |
| Acceptance Criteria Partially Passed | 1/9 |
| Definition of Done Items Passed | 8/12 |
| Definition of Done Items Partially Passed | 3/12 |
| Definition of Done Items Pending | 1/12 |
| Confirmed Open Bugs | 2 |
| Outstanding Provisional Finding | 1 |
| Overall QA Status | Partial Pass |
| Final QA Sign-off | Pending |

### 19.2 Final Assessment

The S2-03 database implementation has been extensively verified against the defined ticket scope.

The core database structure, relationships, constraints, PDO connection, secure connection configuration, timezone settings, indexes and base schema setup scripts were successfully verified within the tested local development environments.

All 13 identifiable subtasks were assessed.

A total of 127 out of 130 QA test cases passed.

Two confirmed defects remain open.

One additional test result remains provisional pending clarification of the required Boolean enforcement behaviour.

Application-wide prepared statement usage has not been fully verified.

Formal backend review and approval remain unconfirmed.

The completed testing supports controlled local integration testing, subject to team agreement.

The results do not support unconditional ticket approval or production deployment approval at this stage.

### 19.3 QA Sign-off Record

| Field | Details |
|---|---|
| Ticket | S2-03 |
| QA Tester | Aviv - Team 3 QA |
| Initial Testing Completed | 2 December 2026 |
| Documentation Reconstructed | 3 December 2026 |
| Overall QA Result | Partial Pass |
| Confirmed Bugs | BUG-S2-03-01, BUG-S2-03-02 |
| Requirements Clarification | F-005 |
| Integration Recommendation | Controlled local integration may proceed subject to team agreement |
| Final Ticket Approval | Pending |
| Production Deployment Approval | Not assessed |
| Final Retest Date | Pending |

### 19.4 Conditions for Final QA Approval

Before unconditional S2-03 approval can be recorded, the following conditions must be addressed:

1. BUG-S2-03-01 is corrected and successfully retested.
2. BUG-S2-03-02 is corrected and successfully retested.
3. F-005 is resolved through confirmed requirements clarification and any necessary retesting.
4. Relevant prepared statement usage is sufficiently verified.
5. Formal backend review and approval are confirmed.
6. The ticket subtask count discrepancy is resolved.
7. Relevant changes to the final integrated implementation receive appropriate regression verification.
8. The ticket-level QA results are updated using the latest verified evidence.

Any alternative acceptance of outstanding defects or limitations must be explicitly documented through the team's agreed approval process.

## 20. Revision History

| Date | Revision | Description | Author |
|---|---|---|---|
| 2 December 2026 | Initial testing | Completed the original S2-03 testing across the documented local environments and repository revisions | Team 3 QA |
| 3 December 2026 | Documentation recovery | Reconstructed missing subtask reports, bug reports and consolidated QA summary from recorded testing evidence | Team 3 QA |
| Pending | Bug retesting | Update confirmed bug statuses following developer fixes and independent QA retesting | Team 3 QA |
| Pending | Final assessment | Update acceptance criteria, Definition of Done and final QA sign-off after outstanding actions are resolved | Team 3 QA |

---

**Overall QA Status: Partial Pass**

**Test Results: 127 Passed / 2 Confirmed Failed / 1 Provisional Failed**

**Confirmed Open Bugs: 2**

**Final QA Sign-off: Pending**

**End of S2-03 QA Summary**
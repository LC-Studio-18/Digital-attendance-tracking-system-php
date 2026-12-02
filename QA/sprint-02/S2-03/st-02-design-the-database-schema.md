# ST-02 - Design the Database Schema

## Information

- Ticket ID: S2-03
- Subtask: ST-02 - Design the database schema.
- Assigned developer: Matthew (ownership not independently confirmed)
- Current QA status: Pass - verified in local development environment

## Objective

Verify that the database schema contains the required entities, appropriate data types, constraints and relationships necessary to support staff management, attendance tracking and audit logging.

## Acceptance Criteria

- [x] The schema defines all three required tables.
- [x] All tables use a storage engine supporting referential integrity and transactions.
- [x] Table-level character sets and collations are consistent.
- [x] Appropriate data types are used for identifiers, text, roles and timestamps.
- [x] Required and optional fields are appropriately defined.
- [x] The schema defines the required relationships between entities.
- [x] The schema supports the required attendance and audit logging data.

These verification criteria are derived from the ticket requirements, implemented schema and clarified functional scope.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Verify required database entities | All three required tables exist | Pass |
| TC-02 | Verify table storage engines | All tables use InnoDB | Pass |
| TC-03 | Verify table collations | All tables use utf8mb4_unicode_ci | Pass |
| TC-04 | Review column data types | Appropriate data types are defined | Pass |
| TC-05 | Review nullability and defaults | Required and optional fields are correctly defined | Pass |
| TC-06 | Review schema relationships | All three expected foreign key relationships are defined | Pass |
| TC-07 | Review schema against functional requirements | Schema supports the required data storage requirements | Pass |

## Linked Bugs

- No confirmed bugs within the defined scope of this subtask.

The following design findings remain relevant:

- F-001 - Multiple open attendance records are not prevented at database level.
- F-002 - Deleting an attendance record cascades deletion to its associated audit logs.
- F-005 - The is_active column is not restricted to Boolean values at database level.

These findings are not currently classified as confirmed functional defects.

## Testing History

### 2 December 2026 - Database Schema Design Verification

- Tester: Team 3 QA
- Branch: `QA3`
- Commit SHA: `7e0d066d4da84604185911a9d3ea6ef641aae3e3`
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
  - Application account: `attendance_app`
- Files inspected:
  - `backend/database/schema.sql`
  - `backend/database/seed.sql`
  - `backend/database/README.md`
- Preconditions:
  - MySQL Server is running.
  - The attendance_db database has been successfully created.
  - The database schema script has been executed.
  - The restricted application account has been configured.
  - Development seed data has been inserted.
  - ST-01 database creation verification has passed.

### Test Execution

#### TC-01 - Verify Required Database Entities

**Steps**

1. Connect to the local MySQL instance.
2. Execute the following SQL statement:

   `SHOW TABLES FROM attendance_db;`

3. Compare the returned tables with the ticket requirements.

**Expected:** The database contains the staff, attendance and audit_logs tables.

**Actual:** All three required tables were present:

- staff
- attendance
- audit_logs

Evidence was reused from the database environment preparation and ST-01 verification.

**Result: Pass**

#### TC-02 - Verify Table Storage Engines

**Steps**

1. Connect to attendance_db using the restricted application account.
2. Execute the following SQL statement:

   `SELECT TABLE_NAME, ENGINE, TABLE_COLLATION FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'attendance_db' ORDER BY TABLE_NAME;`

3. Inspect the ENGINE value for each table.

**Expected:** All three tables use the InnoDB storage engine.

**Actual:** All three tables use InnoDB.

| Table | Storage Engine |
|---|---|
| attendance | InnoDB |
| audit_logs | InnoDB |
| staff | InnoDB |

InnoDB supports transactions, foreign key enforcement and row-level locking.

**Result: Pass**

#### TC-03 - Verify Table Collations

**Steps**

1. Execute the table metadata query used in TC-02.
2. Inspect the TABLE_COLLATION value for each table.
3. Compare the returned values with the database collation verified under ST-01.

**Expected:** All three tables use utf8mb4_unicode_ci as their default collation.

**Actual:** All three tables use the expected default collation.

| Table | Collation |
|---|---|
| attendance | utf8mb4_unicode_ci |
| audit_logs | utf8mb4_unicode_ci |
| staff | utf8mb4_unicode_ci |

**Result: Pass**

#### TC-04 - Review Column Data Types

**Steps**

1. Connect to attendance_db using the restricted application account.
2. Execute the following SQL statement:

   `SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = 'attendance_db' ORDER BY TABLE_NAME, ORDINAL_POSITION;`

3. Inspect the data types for all three tables.
4. Compare the installed column definitions with backend/database/schema.sql.
5. Assess whether the defined data types support the intended data storage requirements.

**Expected:** Appropriate data types are defined for identifiers, employee information, authentication data, roles, attendance timestamps and audit information.

**Actual:** All 24 column definitions matched the inspected schema script.

##### Staff Table

| Column | Data Type |
|---|---|
| staff_id | INT UNSIGNED |
| employee_number | VARCHAR(20) |
| first_name | VARCHAR(50) |
| last_name | VARCHAR(50) |
| email | VARCHAR(100) |
| password_hash | VARCHAR(255) |
| role | ENUM('staff','manager','admin') |
| is_active | TINYINT(1) |
| created_at | DATETIME |

##### Attendance Table

| Column | Data Type |
|---|---|
| record_id | INT UNSIGNED |
| staff_id | INT UNSIGNED |
| clock_in | DATETIME |
| clock_out | DATETIME |
| created_at | DATETIME |
| updated_at | DATETIME |

##### Audit Logs Table

| Column | Data Type |
|---|---|
| audit_id | INT UNSIGNED |
| record_id | INT UNSIGNED |
| changed_by | INT UNSIGNED |
| old_clock_in | DATETIME |
| old_clock_out | DATETIME |
| new_clock_in | DATETIME |
| new_clock_out | DATETIME |
| reason | VARCHAR(255) |
| changed_at | DATETIME |

No discrepancies were identified between the installed column definitions and the supplied schema.

The TINYINT(1) definition for is_active does not independently enforce Boolean-only values. This observation is recorded as F-005 for further investigation under ST-03.

**Result: Pass**

#### TC-05 - Review Nullability and Defaults

**Steps**

1. Execute the column metadata query used in TC-04.
2. Inspect the IS_NULLABLE, COLUMN_DEFAULT and EXTRA values.
3. Verify required and optional fields.
4. Verify automatically generated identifiers.
5. Verify default values and automatic timestamp behaviour definitions.

**Expected:** Required fields are defined as NOT NULL, optional fields permit NULL where appropriate, and expected default values are configured.

**Actual:** The installed column definitions matched the inspected schema.

| Verification | Actual Result |
|---|---|
| Staff identifier | NOT NULL, AUTO_INCREMENT |
| Attendance identifier | NOT NULL, AUTO_INCREMENT |
| Audit identifier | NOT NULL, AUTO_INCREMENT |
| Required employee information | NOT NULL |
| Default employee role | staff |
| Default active status | 1 |
| Clock-in timestamp | NOT NULL |
| Clock-out timestamp | Nullable |
| Audit correction timestamps | Nullable |
| Audit correction reason | NOT NULL |
| Creation timestamps | DEFAULT CURRENT_TIMESTAMP |
| Attendance update timestamp | ON UPDATE CURRENT_TIMESTAMP |

The nullable clock_out column allows the database to represent an attendance session that has not yet been completed.

The nullable old and new audit timestamps allow correction records to represent changes to individual attendance fields.

Runtime enforcement of these definitions will be verified under the relevant table-specific subtasks.

**Result: Pass**

#### TC-06 - Review Schema Relationships

**Steps**

1. Connect to attendance_db using the restricted application account.
2. Execute the following SQL statement:

   `SELECT k.CONSTRAINT_NAME, k.TABLE_NAME, k.COLUMN_NAME, k.REFERENCED_TABLE_NAME, k.REFERENCED_COLUMN_NAME, r.UPDATE_RULE, r.DELETE_RULE FROM information_schema.KEY_COLUMN_USAGE k JOIN information_schema.REFERENTIAL_CONSTRAINTS r ON k.CONSTRAINT_SCHEMA = r.CONSTRAINT_SCHEMA AND k.CONSTRAINT_NAME = r.CONSTRAINT_NAME AND k.TABLE_NAME = r.TABLE_NAME WHERE k.TABLE_SCHEMA = 'attendance_db' AND k.REFERENCED_TABLE_NAME IS NOT NULL ORDER BY k.TABLE_NAME, k.COLUMN_NAME;`

3. Inspect the foreign key constraint names.
4. Verify the referenced tables and columns.
5. Verify the configured update and delete rules.
6. Compare the installed relationships with the supplied schema.

**Expected:** All three expected foreign key relationships are defined with the correct referenced tables, columns and referential actions.

**Actual:** The following foreign key relationships were confirmed:

| Constraint | Source Column | Referenced Column | ON UPDATE | ON DELETE |
|---|---|---|---|---|
| fk_attendance_staff | attendance.staff_id | staff.staff_id | CASCADE | RESTRICT |
| fk_audit_changed_by | audit_logs.changed_by | staff.staff_id | CASCADE | RESTRICT |
| fk_audit_attendance | audit_logs.record_id | attendance.record_id | CASCADE | CASCADE |

The schema defines the following one-to-many relationships:

- One staff member can have multiple attendance records.
- One staff member can be associated with multiple audit log entries.
- One attendance record can have multiple audit log entries.

All three relationships matched the supplied schema.

Actual foreign key enforcement and referential actions will be verified under ST-06 and ST-07.

**Result: Pass**

#### TC-07 - Review Schema Against Functional Requirements

**Steps**

1. Review the ticket acceptance criteria.
2. Review the installed database entities and column definitions.
3. Review the installed foreign key relationships.
4. Compare the schema against the functional data storage requirements.
5. Identify requirements that are not explicitly enforced at database level.
6. Clarify whether those requirements belong to the database or PHP backend.
7. Assess whether outstanding design observations prevent the schema from satisfying its defined scope.

**Expected:** The schema supports the required staff, attendance and audit logging data storage requirements.

**Actual:** The following functional data storage requirements are supported by the schema:

| Functional Requirement | Schema Support | Assessment |
|---|---|---|
| Employee identification | staff_id, employee_number | Supported |
| Employee authentication data | email, password_hash | Supported |
| Role-based access control data | role | Supported |
| Employee activation status | is_active | Supported |
| Clock-in recording | clock_in | Supported |
| Clock-out recording | clock_out | Supported |
| Current attendance status | Nullable clock_out | Supported |
| Daily hours calculation | Attendance timestamps | Supported |
| Weekly hours calculation | Attendance timestamps | Supported |
| Employee attendance history | attendance.staff_id | Supported |
| Attendance corrections | Attendance and audit tables | Supported |
| Correction history | Old and new timestamps | Supported |
| Correction accountability | changed_by | Supported |
| Correction justification | reason | Supported |
| Correction timestamp | changed_at | Supported |
| Corrected-entry indicators | Attendance and audit relationship | Supported |

The following requirements were clarified as PHP backend responsibilities:

- QR code metadata handling.
- Request token handling.
- Duplicate clock-in prevention.

These requirements do not require dedicated database fields or constraints within the clarified schema scope. Their actual implementation must be verified during backend testing.

It was also clarified that managers and administrators are not permitted to permanently delete attendance records.

The ON DELETE CASCADE relationship between attendance and audit_logs remains a potential audit retention risk if attendance records are deleted through privileged database operations.

However, the restricted application account was previously verified to have SELECT, INSERT and UPDATE privileges only. No DELETE privilege was observed.

The cascading deletion configuration is therefore recorded as a design risk rather than a confirmed functional defect.

The schema supports the required data storage functionality within the clarified scope.

This assessment does not establish that the PHP backend correctly implements the corresponding business rules.

**Result: Pass**

## Additional Observations

### F-001 - Multiple Open Attendance Records

The schema does not explicitly prevent a staff member from having multiple attendance records with a NULL clock_out value.

Duplicate clock-in prevention has been clarified as a PHP backend responsibility.

The effectiveness of this prevention mechanism remains subject to backend testing, including concurrent clock-in requests where applicable.

Classification: Design observation requiring backend verification.

### F-002 - Audit Log Cascade Deletion

The fk_audit_attendance foreign key uses ON DELETE CASCADE.

Deleting an attendance record would also delete its associated audit logs.

Managers and administrators are not permitted to permanently delete attendance records. The restricted application account also does not have DELETE privileges.

Nevertheless, privileged database operations could result in the loss of associated audit history.

Classification: Potential audit retention risk.

Recommendation: Review whether cascading deletion is appropriate for long-term audit retention requirements.

### F-005 - Active Status Validation

The staff.is_active column uses TINYINT(1) with a default value of 1.

TINYINT(1) does not independently restrict stored values to 0 and 1.

Additional database and backend validation will be assessed under ST-03 and relevant backend testing.

Classification: Design observation requiring further verification.

### Scope Clarification

The following requirements are assigned to the PHP backend:

- QR code metadata handling.
- Request token handling.
- Duplicate clock-in prevention.

Permanent attendance record deletion is not permitted for managers or administrators.

These clarifications were supplied during QA planning. Independent confirmation against formally approved requirements has not been recorded.

## Evidence

### Table Metadata

| TABLE_NAME | ENGINE | TABLE_COLLATION |
|---|---|---|
| attendance | InnoDB | utf8mb4_unicode_ci |
| audit_logs | InnoDB | utf8mb4_unicode_ci |
| staff | InnoDB | utf8mb4_unicode_ci |

### Column Metadata Summary

| Table | Verified Columns |
|---|---|
| staff | 9 |
| attendance | 6 |
| audit_logs | 9 |
| Total | 24 |

All 24 column definitions matched the inspected schema script.

### Foreign Key Metadata

| Constraint | Source Column | Referenced Column | UPDATE_RULE | DELETE_RULE |
|---|---|---|---|---|
| fk_attendance_staff | attendance.staff_id | staff.staff_id | CASCADE | RESTRICT |
| fk_audit_changed_by | audit_logs.changed_by | staff.staff_id | CASCADE | RESTRICT |
| fk_audit_attendance | audit_logs.record_id | attendance.record_id | CASCADE | CASCADE |

### Development Seed Data

The following records were previously verified during environment preparation:

| Table | Record Count |
|---|---|
| staff | 3 |
| attendance | 5 |
| audit_logs | 1 |

The attendance seed data includes four completed attendance sessions and one open attendance session.

The audit log seed data includes a correction associated with attendance record 2 and staff member 3.

The correction changed the clock-out time from 16:00 to 17:00 on 30 November 2026.

### Evidence Location

- Terminal outputs captured in the QA testing conversation.
- Schema definitions inspected in backend/database/schema.sql.
- Seed data definitions inspected in backend/database/seed.sql.
- Database documentation inspected in backend/database/README.md.
- No separate screenshots or exported terminal logs have been confirmed.
- Sensitive database credentials are excluded from this document.

## Outstanding Verification

No outstanding test execution remains within the defined schema design review scope.

The following related requirements remain subject to separate verification:

- Staff table constraints and active status validation - ST-03.
- Attendance table constraints and timestamp validation - ST-04.
- Audit log table constraints - ST-05.
- Primary and foreign key enforcement - ST-06.
- Referential integrity and relationship behaviour - ST-07.
- Secure database privileges - ST-09.
- Timezone and stored timestamp behaviour - ST-10.
- Database indexes and query suitability - ST-11.
- QR code metadata handling - PHP backend testing.
- Request token handling - PHP backend testing.
- Duplicate clock-in prevention - PHP backend testing.
- Permanent attendance deletion restrictions - PHP backend testing.
- Long-term audit retention policy - requirements clarification.

The approved revision for formal QA sign-off remains unconfirmed.

## Overall QA Result

**Pass**

All seven documented test cases passed within the clarified database schema design scope.

- Total test cases: 7
- Passed: 7
- Failed: 0
- Blocked: 0
- Not Run: 0
- Pass rate: 100%

The installed database schema contains the three required tables, 24 column definitions and three expected foreign key relationships.

All three tables use the InnoDB storage engine and the expected utf8mb4_unicode_ci default collation.

The schema supports the required staff management, attendance tracking and audit logging data storage requirements.

No confirmed functional defects were identified within the defined scope of this subtask.

Three design observations remain recorded for further investigation or requirements clarification.

This result applies to the tested revision, clarified requirements and local development environment only. It does not constitute final QA sign-off for S2-03.
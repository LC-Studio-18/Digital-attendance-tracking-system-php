# ST-03 - Create the staff table

## Information

- **Ticket ID:** S2-03
- **Subtask:** ST-03 - Create the staff table
- **Assigned Developer:** Matthew
- **Current QA Status:** Partial Pass (Provisional)

## Objective

Verify that the staff table has been correctly implemented
according to the database schema and enforces the required
data types, constraints, default values, unique identifiers
and supported employee roles.

## Acceptance Criteria

Derived from the ticket requirements and implemented schema.

- [x] The staff table exists in the attendance_db database.
- [x] All required columns are present.
- [x] Column data types and lengths match the schema.
- [x] The primary key is automatically generated.
- [x] Employee numbers are unique.
- [x] Email addresses are unique.
- [x] NOT NULL constraints are enforced.
- [x] Default values are correctly applied.
- [x] Supported employee roles are accepted.
- [x] Unsupported employee roles are rejected.
- [x] Column length restrictions are enforced.
- [x] Valid active status values are accepted.
- [ ] Boolean-only active status enforcement
      (proposed requirement; pending clarification).

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Verify staff table structure | All columns and definitions match the schema | Pass |
| TC-02 | Insert a valid staff record | Record is successfully inserted | Pass |
| TC-03 | Verify automatic ID generation | A unique staff ID is automatically generated | Pass |
| TC-04 | Verify default values | Default role, active status and timestamp are applied | Pass |
| TC-05 | Insert duplicate employee number | Insertion is rejected | Pass |
| TC-06 | Insert duplicate email address | Insertion is rejected | Pass |
| TC-07 | Insert NULL into mandatory fields | All invalid insertions are rejected | Pass |
| TC-08 | Insert supported employee roles | Staff, manager and admin roles are accepted | Pass |
| TC-09 | Insert unsupported employee roles | Invalid roles are rejected | Pass |
| TC-10 | Verify column length boundaries | Maximum lengths are accepted and excessive lengths rejected | Pass |
| TC-11 | Insert valid active status values | Values 0 and 1 are accepted | Pass |
| TC-12 | Investigate invalid active status values | Values outside 0 and 1 should be rejected if Boolean enforcement is required | Fail (Provisional) |

## Linked Bugs

No formal bug ID has been assigned to this subtask.

### F-005 - Active status accepts non-Boolean values

- **Related Test Case:** TC-12
- **Affected Column:** staff.is_active
- **Technical Finding:** Confirmed
- **Proposed Severity:** Medium
- **Bug Classification:** Pending requirements clarification

The is_active column accepts and stores integer values
outside the intended Boolean range of 0 and 1.

The current column definition is:

    is_active TINYINT(1) NOT NULL DEFAULT 1

No CHECK constraint restricts the permitted values.

Runtime testing confirmed that both 2 and -1 can be
successfully inserted and stored.

Whether this constitutes a formal database defect depends
on the approved validation requirements and the division
of responsibility between MySQL and the PHP backend.

## Testing History

### 2026-12-02 - Initial Testing

- **Tester:** Team 3 QA
- **QA Branch:** QA3
- **Commit SHA:** 7e0d066d4da84604185911a9d3ea6ef641aae3e3
- **Environment:** Local development and QA environment
- **Operating System:** Windows
- **Terminal:** Git Bash (UCRT64)
- **Database Server:** MySQL Community Server 8.0.46
- **Database:** attendance_db
- **Host:** 127.0.0.1
- **Port:** 3307
- **Database User:** attendance_app
- **Testing Tool:** MySQL Command-Line Client
- **Endpoint:** Not applicable

### Preconditions

- The attendance_db database has been successfully created.
- The staff table exists.
- The database schema has been reviewed.
- The restricted application database user is configured.
- The application database user has SELECT, INSERT and
  UPDATE permissions.
- Development seed data has been successfully imported.
- Three existing staff records are present.
- Strict SQL mode is enabled in the pre-test environment.
- Foreign key enforcement is enabled.
- The tests are performed against a local database.
- Temporary test records are inserted using transactions
  and rolled back after testing.

### Test Execution

#### TC-01 - Verify staff table structure

**Steps:**

1. Inspect the staff table using SHOW CREATE TABLE staff.
2. Review the column definitions.
3. Verify the primary key configuration.
4. Verify unique constraints.
5. Compare the table structure against schema.sql.

**Expected:**

The staff table contains all nine expected columns with
the correct data types, constraints and default values.

**Actual:**

The following column definitions were verified:

| Column | Data Type | Nullable | Default / Constraint |
|---|---|---|---|
| staff_id | INT UNSIGNED | No | Primary key, AUTO_INCREMENT |
| employee_number | VARCHAR(20) | No | UNIQUE |
| first_name | VARCHAR(50) | No | None |
| last_name | VARCHAR(50) | No | None |
| email | VARCHAR(100) | No | UNIQUE |
| password_hash | VARCHAR(255) | No | None |
| role | ENUM('staff','manager','admin') | No | staff |
| is_active | TINYINT(1) | No | 1 |
| created_at | DATETIME | No | CURRENT_TIMESTAMP |

Additional table properties:

- Storage engine: InnoDB
- Character set: utf8mb4
- Collation: utf8mb4_unicode_ci
- Unique constraint: uq_staff_employee_number
- Unique constraint: uq_staff_email

Supporting evidence from ST-02 was reused and supplemented
with SHOW CREATE TABLE staff.

**Result:** Pass

#### TC-02 - Insert a valid staff record

**Steps:**

1. Start a database transaction.
2. Insert a temporary staff record containing valid values
   for the required columns.
3. Retrieve the inserted record.
4. Roll back the transaction.
5. Verify the original staff record count.

**Expected:**

The record is successfully inserted and retrieved.

The rollback removes the temporary record.

**Actual:**

MySQL successfully inserted one record.

Employee number: QA-ST03-001

The inserted record was successfully retrieved.

After rollback:

- Remaining temporary records: 0
- Total staff records: 3

**Result:** Pass

#### TC-03 - Verify automatic ID generation

**Steps:**

1. Insert a staff record without specifying staff_id.
2. Retrieve the inserted record.
3. Verify that MySQL automatically generated a staff ID.

**Expected:**

A unique staff ID is automatically assigned.

**Actual:**

MySQL automatically assigned staff_id 4 to the temporary
staff record QA-ST03-001.

No manual staff ID was supplied.

**Result:** Pass

#### TC-04 - Verify default values

**Steps:**

1. Insert a staff record without specifying role,
   is_active or created_at.
2. Retrieve the inserted record.
3. Verify the automatically assigned values.

**Expected:**

- role defaults to staff.
- is_active defaults to 1.
- created_at is automatically populated.

**Actual:**

| Field | Expected | Actual |
|---|---|---|
| role | staff | staff |
| is_active | 1 | 1 |
| created_at | Automatically generated | 2026-12-02 15:23:46 |

All expected default values were applied.

Timezone accuracy is tested separately under ST-10.

**Result:** Pass

#### TC-05 - Reject duplicate employee number

**Steps:**

1. Start a database transaction.
2. Attempt to insert a staff record using the existing
   employee number EMP001.
3. Supply a different email address to isolate the
   employee number constraint.
4. Observe the database response.
5. Roll back the transaction.
6. Verify the total staff record count.

**Expected:**

MySQL rejects the insertion because employee numbers
must be unique.

**Actual:**

    ERROR 1062 (23000): Duplicate entry 'EMP001'
    for key 'staff.uq_staff_employee_number'

The insertion was rejected.

The total staff record count remained 3.

**Result:** Pass

#### TC-06 - Reject duplicate email address

**Steps:**

1. Start a database transaction.
2. Attempt to insert a staff record using the existing
   email address staff1@example.com.
3. Supply a unique employee number to isolate the
   email constraint.
4. Observe the database response.
5. Roll back the transaction.
6. Verify the total staff record count.

**Expected:**

MySQL rejects the insertion because email addresses
must be unique.

**Actual:**

    ERROR 1062 (23000): Duplicate entry
    'staff1@example.com' for key 'staff.uq_staff_email'

The insertion was rejected.

- Remaining temporary records: 0
- Total staff records: 3

**Result:** Pass

#### TC-07 - Enforce required fields

**Steps:**

1. Start a database transaction.
2. Attempt to insert NULL into each mandatory field
   independently.
3. Supply valid values for the remaining required fields.
4. Observe the database response for each insertion.
5. Roll back the transaction.
6. Verify the total staff record count.

**Expected:**

MySQL rejects every insertion that violates a NOT NULL
constraint.

**Actual:**

| Field | Database Response | Result |
|---|---|---|
| employee_number | ERROR 1048 | Pass |
| first_name | ERROR 1048 | Pass |
| last_name | ERROR 1048 | Pass |
| email | ERROR 1048 | Pass |
| password_hash | ERROR 1048 | Pass |
| role | ERROR 1048 | Pass |
| is_active | ERROR 1048 | Pass |
| created_at | ERROR 1048 | Pass |

All eight insertions were rejected with the corresponding
column cannot be null error.

The total staff record count remained 3.

The staff_id column was intentionally excluded because
NULL supplied to an AUTO_INCREMENT column can trigger
automatic identifier generation.

**Result:** Pass

#### TC-08 - Accept supported employee roles

**Steps:**

1. Start a database transaction.
2. Insert three temporary staff records.
3. Assign staff, manager and admin roles respectively.
4. Retrieve the inserted records.
5. Verify the stored role values.
6. Roll back the transaction.

**Expected:**

All three supported roles are accepted and stored
correctly.

**Actual:**

| Staff ID | Employee Number | Expected Role | Actual Role |
|---|---|---|---|
| 8 | QA-ROLE-001 | staff | staff |
| 9 | QA-ROLE-002 | manager | manager |
| 10 | QA-ROLE-003 | admin | admin |

- Records inserted: 3
- Duplicates: 0
- Warnings: 0
- Rollback: Successful

**Result:** Pass

#### TC-09 - Reject unsupported employee roles

**Steps:**

1. Start a database transaction.
2. Attempt to insert the unsupported role superadmin.
3. Attempt to insert an empty role value.
4. Attempt to insert the out-of-range ENUM index 4.
5. Observe the database response for each insertion.
6. Roll back the transaction.
7. Verify that no temporary role records remain.

**Expected:**

All unsupported role values are rejected.

**Actual:**

| Input | Database Response | Result |
|---|---|---|
| superadmin | ERROR 1265 | Pass |
| Empty string | ERROR 1265 | Pass |
| ENUM index 4 | ERROR 1265 | Pass |

All three insertions produced:

    ERROR 1265 (01000): Data truncated for column
    'role' at row 1

Post-test verification:

- Remaining temporary records: 0
- Total staff records: 3

**Result:** Pass

#### TC-10 - Verify column length boundaries

**Steps:**

1. Start a database transaction.
2. Insert a staff record containing values at the
   maximum permitted character lengths.
3. Retrieve the stored character lengths using
   CHAR_LENGTH().
4. Roll back the transaction.
5. Start a new transaction.
6. Attempt to exceed each column's maximum length
   by one character.
7. Observe the database response for each insertion.
8. Roll back the transaction.
9. Verify the total staff record count.

**Expected:**

Values at the maximum permitted lengths are accepted.

Values exceeding the permitted lengths are rejected.

**Actual:**

Positive boundary testing:

| Column | Maximum Length | Stored Length | Result |
|---|---|---|---|
| employee_number | 20 | 20 | Pass |
| first_name | 50 | 50 | Pass |
| last_name | 50 | 50 | Pass |
| email | 100 | 100 | Pass |
| password_hash | 255 | 255 | Pass |

Negative boundary testing:

| Column | Tested Length | Database Response | Result |
|---|---|---|---|
| employee_number | 21 | ERROR 1406 | Pass |
| first_name | 51 | ERROR 1406 | Pass |
| last_name | 51 | ERROR 1406 | Pass |
| email | 101 | ERROR 1406 | Pass |
| password_hash | 256 | ERROR 1406 | Pass |

All five excessive-length insertions were rejected
with the corresponding data too long error.

The total staff record count remained 3.

This test verifies upper storage length boundaries,
not email format or password hash validity.

**Result:** Pass

#### TC-11 - Accept valid active status values

**Steps:**

1. Insert two temporary staff records.
2. Assign is_active values of 0 and 1 respectively.
3. Retrieve both records.
4. Verify the stored values.
5. Roll back the transaction.

**Expected:**

Both valid Boolean status values are accepted and
stored correctly.

**Actual:**

| Employee Number | Expected | Actual | Result |
|---|---|---|---|
| QA-ACTIVE-001 | 0 | 0 | Pass |
| QA-ACTIVE-002 | 1 | 1 | Pass |

- Records inserted: 2
- Duplicates: 0
- Warnings: 0
- Rollback: Successful

**Result:** Pass

#### TC-12 - Investigate invalid active status values

**Steps:**

1. Start a database transaction.
2. Attempt to insert a staff record with is_active = 2.
3. Attempt to insert a staff record with is_active = -1.
4. Retrieve the inserted records.
5. Verify the stored active status values.
6. Roll back the transaction.
7. Verify that no temporary active status records remain.

**Expected:**

Under the proposed Boolean-only validation requirement,
values outside 0 and 1 should be rejected.

This requirement has not yet been formally confirmed.

**Actual:**

Both insertions were successful.

| Employee Number | Input | Stored Value |
|---|---|---|
| QA-ACTIVE-003 | 2 | 2 |
| QA-ACTIVE-004 | -1 | -1 |

The database accepted and stored both values without
rejecting them.

Post-test verification:

- Remaining temporary active status records: 0
- Total staff records: 3

The current schema does not enforce Boolean-only
values for is_active.

**Result:** Fail (Provisional)

**Related Finding:** F-005

## Additional Observations

### Active Status Data Integrity

The is_active column uses a signed TINYINT(1) data type.

This data type supports integer values from -128 to 127.

The (1) does not restrict the permitted values to 0 and 1.

If the PHP backend uses truthiness checks, non-zero
values such as 2 and -1 could be interpreted as active.

If other queries explicitly require is_active = 1,
the same records could be excluded.

This creates a potential risk of inconsistent behaviour
across authentication, employee management and reporting.

No application-level impact has been confirmed.

Recommended database constraint:

    CONSTRAINT chk_staff_is_active
    CHECK (is_active IN (0, 1))

The recommendation is subject to developer review and
requirements confirmation.

### Auto-Increment Behaviour

Gaps were observed in automatically generated staff IDs.

MySQL does not necessarily reclaim auto-increment values
consumed by failed insertions or rolled-back transactions.

This is expected behaviour and is not classified as a bug.

### Database Constraints vs Business Validation

The successful database constraint tests do not establish
that the PHP backend correctly validates:

- Empty strings in mandatory fields.
- Email address formats.
- Password hash validity.
- Authorized role assignments.
- Active status values received through application inputs.

These require separate backend testing.

### Test Data Preservation

Temporary test records were managed using transactions
and rollback operations.

The final staff record count was verified as 3.

No temporary active status records remained after the
final test.

Auto-increment counters may have advanced during testing.

### Test Evidence Limitations

The supplied terminal output for the positive portions
of TC-10 and TC-11 did not include the START TRANSACTION
command.

However, successful rollback responses and subsequent
record-count verification were observed.

The final record count and targeted cleanup checks
support the conclusion that temporary records did not
persist.

## Evidence

Evidence was observed through MySQL terminal output
provided during the QA testing session.

| Evidence ID | Description | Related Test |
|---|---|---|
| E-01 | Staff table metadata and SHOW CREATE TABLE output | TC-01 |
| E-02 | Successful staff insertion and retrieval | TC-02 |
| E-03 | Automatically generated staff_id 4 | TC-03 |
| E-04 | Retrieved default role, status and timestamp | TC-04 |
| E-05 | Duplicate employee number ERROR 1062 | TC-05 |
| E-06 | Duplicate email ERROR 1062 | TC-06 |
| E-07 | Eight NOT NULL constraint errors | TC-07 |
| E-08 | Successful insertion of three supported roles | TC-08 |
| E-09 | Three unsupported role errors | TC-09 |
| E-10 | Maximum character lengths and five length errors | TC-10 |
| E-11 | Successful storage of active status values 0 and 1 | TC-11 |
| E-12 | Successful storage of active status values 2 and -1 | TC-12 |
| E-13 | Final rollback and staff record count verification | TC-12 |

Evidence IDs are documentation references to observed
terminal output.

Separate evidence files or screenshots have not been
confirmed as saved.

## Outstanding Verification

- [ ] Confirm whether Boolean-only active status validation
      is required at the database level.
- [ ] Confirm the PHP backend's responsibility for active
      status validation.
- [ ] Determine whether F-005 requires a formal bug report.
- [ ] Confirm the approved implementation revision.
- [ ] Verify timestamp timezone accuracy under ST-10.
- [ ] Verify application-level staff input validation
      during backend testing.
- [ ] Retest TC-12 if a database constraint is introduced.

## Overall QA Result

**Status: Partial Pass (Provisional)**

| Metric | Result |
|---|---|
| Total Test Cases | 12 |
| Executed | 12 |
| Passed | 11 |
| Provisional Failures | 1 |
| Blocked | 0 |
| Not Run | 0 |
| Execution Rate | 100% |
| Provisional Pass Rate | 91.7% |
| Confirmed Technical Findings | 1 |
| Formal Bugs Assigned | 0 |

The staff table successfully enforces its implemented
primary key, unique constraints, NOT NULL constraints,
supported role values, default values and column length
restrictions.

Runtime testing identified a data integrity weakness
where is_active accepts values outside the intended
Boolean range.

The technical finding is confirmed, but the formal
failure classification remains provisional until the
validation requirements are clarified.

All planned ST-03 test cases have been executed.

Testing may proceed to the next subtask while F-005
remains outstanding.

Final QA sign-off has not been granted.
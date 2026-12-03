# ST-11 - Add indexes to relevant database fields

## Information

| Field | Details |
|---|---|
| Ticket ID | S2-03 |
| Subtask ID | ST-11 |
| Subtask | Add indexes to relevant database fields |
| Assigned Developer | Matthew (pending confirmation) |
| Related Acceptance Criterion | AC-08 |
| Current QA Status | Pass |
| Total Test Cases | 9 |
| Passed | 9 |
| Failed | 0 |
| Blocked | 0 |
| Not Run | 0 |

## Objective

Verify that appropriate database indexes have been implemented on relevant fields within the staff, attendance and audit_logs tables.

Testing includes index existence, index uniqueness, composite index column ordering, index visibility and representative MySQL query execution plans.

The objective is to establish that the required indexes exist and are available to the MySQL query optimizer when retrieving attendance and audit information.

## Acceptance Criteria

The following checklist represents the QA verification requirements derived from the subtask.

- [x] Primary key indexes exist on the three required tables.
- [x] Unique indexes exist on staff employee numbers and email addresses.
- [x] A composite index exists on attendance staff_id and clock_in.
- [x] A composite index exists on attendance staff_id and clock_out.
- [x] An index exists on audit_logs.record_id.
- [x] An index exists on audit_logs.changed_by.
- [x] Relevant attendance indexes are available for employee and date-range queries.
- [x] A relevant attendance index is used when retrieving open attendance records.
- [x] A relevant audit index is used when retrieving audit records associated with an attendance record.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Verify primary key indexes | Primary key indexes exist on staff, attendance and audit_logs | Pass |
| TC-02 | Verify unique staff indexes | Unique indexes exist on employee_number and email | Pass |
| TC-03 | Verify staff and clock-in composite index | Index exists with staff_id followed by clock_in | Pass |
| TC-04 | Verify staff and clock-out composite index | Index exists with staff_id followed by clock_out | Pass |
| TC-05 | Verify audit attendance record index | Index exists on audit_logs.record_id | Pass |
| TC-06 | Verify audit correction author index | Index exists on audit_logs.changed_by | Pass |
| TC-07 | Inspect employee attendance date-range query plan | Relevant attendance indexes are available to the optimizer | Pass |
| TC-08 | Inspect open attendance query plan | Relevant staff and clock-out index is selected | Pass |
| TC-09 | Inspect attendance audit history query plan | Relevant audit record index is selected | Pass |

## Linked Bugs

No confirmed defects were assigned directly to ST-11.

The query execution plans produced observations concerning index selection and potential future performance verification.

These observations have not been classified as confirmed defects.

## Testing History

### 2 December 2026 - Database Index Verification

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
| Endpoint | Not applicable - direct database metadata and query plan testing |

### Implementation Files

The following files were relevant to this subtask:

- `backend/database/schema.sql`
- `backend/config/database.php`

### Preconditions

- PHP and the PDO MySQL extension are available.
- MySQL Server is running locally.
- The attendance_db database exists.
- The staff, attendance and audit_logs tables exist.
- Development seed data has been imported.
- The application can establish a PDO connection.
- The restricted application database account is available.
- The required indexes have been created through the database schema.
- The database contains representative development attendance and audit records.

### Baseline Database Records

| Table | Record Count |
|---|---:|
| staff | 3 |
| attendance | 5 |
| audit_logs | 1 |
| password_reset_tokens | 0 |

The password_reset_tokens table was present in the updated database schema but was outside the functional testing scope of ST-11.

### Testing Approach

All ST-11 verification operations were read-only.

Index metadata was inspected through information_schema.STATISTICS.

Representative query execution plans were inspected using MySQL EXPLAIN.

The tests were performed through the configured application PDO connection using the restricted database account.

No indexes were created, removed or modified during testing.

No attendance or staff records were inserted, updated or deleted.

### Index Metadata Verification

The following parameterised metadata query was used for TC-01 through TC-06:

```sql
SELECT
    TABLE_NAME,
    INDEX_NAME,
    NON_UNIQUE,
    SEQ_IN_INDEX,
    COLUMN_NAME,
    INDEX_TYPE,
    IS_VISIBLE
FROM information_schema.STATISTICS
WHERE TABLE_SCHEMA = DATABASE()
AND TABLE_NAME IN (?, ?, ?)
ORDER BY
    TABLE_NAME,
    INDEX_NAME,
    SEQ_IN_INDEX;
```

The following table names were supplied as bound parameters:

- staff
- attendance
- audit_logs

The query returned the following index metadata:

| Table | Index Name | Non-Unique | Column Position | Column Name | Index Type | Visible |
|---|---|---:|---:|---|---|---|
| attendance | idx_attendance_staff_clockin | 1 | 1 | staff_id | BTREE | YES |
| attendance | idx_attendance_staff_clockin | 1 | 2 | clock_in | BTREE | YES |
| attendance | idx_attendance_staff_clockout | 1 | 1 | staff_id | BTREE | YES |
| attendance | idx_attendance_staff_clockout | 1 | 2 | clock_out | BTREE | YES |
| attendance | PRIMARY | 0 | 1 | record_id | BTREE | YES |
| audit_logs | idx_audit_changed_by | 1 | 1 | changed_by | BTREE | YES |
| audit_logs | idx_audit_record | 1 | 1 | record_id | BTREE | YES |
| audit_logs | PRIMARY | 0 | 1 | audit_id | BTREE | YES |
| staff | PRIMARY | 0 | 1 | staff_id | BTREE | YES |
| staff | uq_staff_email | 0 | 1 | email | BTREE | YES |
| staff | uq_staff_employee_number | 0 | 1 | employee_number | BTREE | YES |

A total of nine distinct indexes were identified across the three required tables.

The metadata query returned eleven rows because each column within a composite index is represented separately.

All identified indexes used the BTREE index type and were visible to the MySQL optimizer.

### Test Execution

#### TC-01 - Verify primary key indexes

**Steps**

1. Establish the application PDO database connection.
2. Query information_schema.STATISTICS for the three required tables.
3. Identify indexes named PRIMARY.
4. Verify the indexed column for each table.
5. Verify index uniqueness and visibility.

**Expected**

Each required table has a primary key index on its corresponding primary key column.

The primary key indexes are unique and visible.

**Actual**

The following primary key indexes were confirmed:

| Table | Index Name | Indexed Column | Unique | Visible |
|---|---|---|---|---|
| staff | PRIMARY | staff_id | Yes | Yes |
| attendance | PRIMARY | record_id | Yes | Yes |
| audit_logs | PRIMARY | audit_id | Yes | Yes |

All three primary key indexes were present.

Each index used the expected primary key column.

All three indexes used the BTREE index type.

**Result:** Pass

**Note**

Primary key constraint enforcement was independently verified under ST-06.

This test verifies the corresponding index metadata.

---

#### TC-02 - Verify unique staff indexes

**Steps**

1. Inspect the index metadata for the staff table.
2. Locate the index on employee_number.
3. Locate the index on email.
4. Verify that both indexes are unique.
5. Verify that both indexes are visible.

**Expected**

Unique indexes exist on employee_number and email.

Both indexes are visible to the MySQL optimizer.

**Actual**

The following indexes were confirmed:

| Index Name | Indexed Column | NON_UNIQUE | Visible |
|---|---|---:|---|
| uq_staff_employee_number | employee_number | 0 | YES |
| uq_staff_email | email | 0 | YES |

The NON_UNIQUE value of 0 confirmed that both indexes enforce uniqueness.

Both indexes used the BTREE index type.

Both indexes were visible.

**Result:** Pass

**Note**

Duplicate employee number and email rejection were independently verified under ST-03.

---

#### TC-03 - Verify staff and clock-in composite index

**Steps**

1. Inspect the index metadata for the attendance table.
2. Locate idx_attendance_staff_clockin.
3. Inspect the indexed columns.
4. Verify the column sequence within the composite index.
5. Verify the index type and visibility.

**Expected**

A composite index exists on staff_id followed by clock_in.

The index is visible and available for relevant employee attendance queries.

**Actual**

The following index configuration was confirmed:

| Field | Observed Value |
|---|---|
| Index Name | idx_attendance_staff_clockin |
| Table | attendance |
| Index Type | BTREE |
| Unique | No |
| Visible | YES |

The indexed column sequence was:

| Position | Column |
|---:|---|
| 1 | staff_id |
| 2 | clock_in |

The index was correctly configured with staff_id as the leading column and clock_in as the second column.

**Result:** Pass

---

#### TC-04 - Verify staff and clock-out composite index

**Steps**

1. Inspect the index metadata for the attendance table.
2. Locate idx_attendance_staff_clockout.
3. Inspect the indexed columns.
4. Verify the column sequence within the composite index.
5. Verify the index type and visibility.

**Expected**

A composite index exists on staff_id followed by clock_out.

The index is visible and available for relevant employee attendance and open attendance queries.

**Actual**

The following index configuration was confirmed:

| Field | Observed Value |
|---|---|
| Index Name | idx_attendance_staff_clockout |
| Table | attendance |
| Index Type | BTREE |
| Unique | No |
| Visible | YES |

The indexed column sequence was:

| Position | Column |
|---:|---|
| 1 | staff_id |
| 2 | clock_out |

The index was correctly configured with staff_id as the leading column and clock_out as the second column.

**Result:** Pass

---

#### TC-05 - Verify audit attendance record index

**Steps**

1. Inspect the index metadata for the audit_logs table.
2. Locate idx_audit_record.
3. Verify that the index uses record_id.
4. Verify the index type and visibility.

**Expected**

An index exists on audit_logs.record_id.

The index is visible and available for retrieving audit records associated with an attendance record.

**Actual**

The following index configuration was confirmed:

| Field | Observed Value |
|---|---|
| Index Name | idx_audit_record |
| Table | audit_logs |
| Indexed Column | record_id |
| Column Position | 1 |
| Index Type | BTREE |
| Unique | No |
| Visible | YES |

The required audit attendance record index was present.

**Result:** Pass

---

#### TC-06 - Verify audit correction author index

**Steps**

1. Inspect the index metadata for the audit_logs table.
2. Locate idx_audit_changed_by.
3. Verify that the index uses changed_by.
4. Verify the index type and visibility.

**Expected**

An index exists on audit_logs.changed_by.

The index is visible and available for queries involving the staff member responsible for an attendance correction.

**Actual**

The following index configuration was confirmed:

| Field | Observed Value |
|---|---|
| Index Name | idx_audit_changed_by |
| Table | audit_logs |
| Indexed Column | changed_by |
| Column Position | 1 |
| Index Type | BTREE |
| Unique | No |
| Visible | YES |

The required audit correction author index was present.

**Result:** Pass

---

#### TC-07 - Inspect employee attendance date-range query plan

**Steps**

1. Establish the application PDO database connection.
2. Prepare an EXPLAIN statement for an attendance query.
3. Filter the query by staff_id.
4. Apply a clock_in date range.
5. Supply the employee ID and date boundaries as bound parameters.
6. Execute the EXPLAIN statement.
7. Inspect the possible indexes and selected index.
8. Assess the access type and additional filtering behaviour.

The following query was used:

```sql
EXPLAIN
SELECT
    record_id,
    clock_in,
    clock_out
FROM attendance
WHERE staff_id = ?
AND clock_in >= ?
AND clock_in < ?;
```

The following parameters were supplied:

| Parameter | Value |
|---|---|
| staff_id | 1 |
| Start timestamp | 2026-11-29 00:00:00 |
| End timestamp | 2026-12-03 00:00:00 |

**Expected**

Relevant attendance indexes are available to the MySQL optimizer for the employee and date-range query.

The query execution plan demonstrates indexed access rather than requiring an unrestricted full table scan.

**Actual**

The following EXPLAIN results were returned:

| Field | Observed Value |
|---|---|
| select_type | SIMPLE |
| table | attendance |
| type | ref |
| possible_keys | idx_attendance_staff_clockin, idx_attendance_staff_clockout |
| key | idx_attendance_staff_clockout |
| key_len | 4 |
| ref | const |
| rows | 4 |
| filtered | 16.666667938232 |
| Extra | Using where |

Both attendance composite indexes were identified as possible indexes.

MySQL selected idx_attendance_staff_clockout rather than idx_attendance_staff_clockin.

The selected access type was ref.

The key length of four bytes was consistent with using the staff_id portion of the selected composite index.

The clock_in date-range condition was evaluated through additional filtering, as indicated by Using where.

**Result:** Pass

**Assessment**

The required staff and clock-in composite index exists and was available to the optimizer.

MySQL selected an alternative relevant attendance index for this particular query and dataset.

The optimizer's index selection is not automatically a defect.

The database contained only five attendance records, limiting the usefulness of performance conclusions based on this execution plan.

This result confirms index availability and indexed access.

It does not establish that the clock_in date range was resolved through the second column of the intended composite index.

---

#### TC-08 - Inspect open attendance query plan

**Steps**

1. Establish the application PDO database connection.
2. Prepare an EXPLAIN statement for an open attendance query.
3. Filter the query by staff_id.
4. Filter for records where clock_out is NULL.
5. Supply the staff ID as a bound parameter.
6. Execute the EXPLAIN statement.
7. Inspect the selected index and access type.

The following query was used:

```sql
EXPLAIN
SELECT
    record_id,
    clock_in
FROM attendance
WHERE staff_id = ?
AND clock_out IS NULL;
```

The following parameter was supplied:

| Parameter | Value |
|---|---|
| staff_id | 1 |

**Expected**

MySQL selects the composite index on staff_id and clock_out when evaluating the open attendance query.

**Actual**

The following EXPLAIN results were returned:

| Field | Observed Value |
|---|---|
| select_type | SIMPLE |
| table | attendance |
| type | ref |
| possible_keys | idx_attendance_staff_clockin, idx_attendance_staff_clockout |
| key | idx_attendance_staff_clockout |
| key_len | 10 |
| ref | const,const |
| rows | 1 |
| filtered | 100 |
| Extra | Using index condition |

MySQL selected idx_attendance_staff_clockout.

The selected index contains both staff_id and clock_out.

The key length and reference information were consistent with the optimizer using both indexed columns.

The execution plan estimated one matching row.

The relevant index was successfully selected for the open attendance query.

**Result:** Pass

**Note**

The EXPLAIN output represents the optimizer's estimated execution plan.

The rows value is an estimate and is not an independently measured result count.

---

#### TC-09 - Inspect attendance audit history query plan

**Steps**

1. Establish the application PDO database connection.
2. Prepare an EXPLAIN statement for an audit history query.
3. Filter the audit_logs table by record_id.
4. Supply an existing attendance record ID as a bound parameter.
5. Execute the EXPLAIN statement.
6. Inspect the possible indexes and selected index.

The following query was used:

```sql
EXPLAIN
SELECT
    audit_id,
    changed_by,
    reason
FROM audit_logs
WHERE record_id = ?;
```

The following parameter was supplied:

| Parameter | Value |
|---|---|
| record_id | 2 |

**Expected**

MySQL selects the index on audit_logs.record_id when evaluating the attendance audit history query.

**Actual**

The following EXPLAIN results were returned:

| Field | Observed Value |
|---|---|
| select_type | SIMPLE |
| table | audit_logs |
| type | ref |
| possible_keys | idx_audit_record |
| key | idx_audit_record |
| key_len | 4 |
| ref | const |
| rows | 1 |
| filtered | 100 |
| Extra | Empty |

MySQL identified idx_audit_record as the relevant available index.

The same index was selected for the query.

The selected access type was ref.

The execution plan estimated one matching row.

The audit attendance record index was successfully selected.

**Result:** Pass

## Additional Observations

### Composite index column ordering

The attendance indexes use the following column ordering:

```text
idx_attendance_staff_clockin
    staff_id
    clock_in

idx_attendance_staff_clockout
    staff_id
    clock_out
```

Both indexes use staff_id as their leading column.

This configuration supports queries that identify a specific staff member before applying additional attendance timestamp conditions.

The metadata verification confirmed the expected column order.

### Date-range query index selection

During TC-07, MySQL selected idx_attendance_staff_clockout even though the query applied a clock_in date-range condition.

The intended clock-in index was available but was not selected for that particular execution plan.

The selected index was used for the staff_id condition, with additional filtering applied to the clock_in condition.

This behaviour was recorded as an optimizer observation.

No performance defect has been assigned because:

- The required clock-in index exists.
- The index is visible.
- The index was identified as a possible index.
- MySQL selected indexed access.
- The test dataset was very small.
- No performance requirement violation was demonstrated.

Further performance testing would require a larger representative dataset and actual application query patterns.

### Open attendance query index selection

The open attendance query selected idx_attendance_staff_clockout.

The execution plan was consistent with using both staff_id and clock_out.

This confirms that the composite index is relevant to retrieving an employee's open attendance record.

It does not establish that duplicate open attendance records are prevented.

Duplicate clock-in prevention remains a backend validation responsibility.

### Audit history query index selection

The attendance audit history query selected idx_audit_record.

This confirms that the index is available and selected for the tested record_id lookup.

The idx_audit_changed_by index was verified through metadata inspection only.

A separate execution plan for queries filtering by changed_by was not performed.

### Cross-employee date-range queries

The attendance composite indexes use staff_id as their leading column.

Queries that filter attendance records only by date, without filtering by staff_id, may have different indexing requirements.

Cross-employee date-only query execution plans were not tested under ST-11.

The suitability of indexes for administrator dashboards, attendance exports and reporting queries should be assessed against the actual application query patterns.

### EXPLAIN limitations

MySQL EXPLAIN provides information about the optimizer's planned query execution.

The rows and filtered values represent optimizer estimates.

These values are not independently measured execution times or actual processed row counts.

No EXPLAIN ANALYZE execution or formal performance benchmarking was performed.

### Dataset limitations

The development database contained:

- Three staff records.
- Five attendance records.
- One audit record.

This dataset was sufficient to verify index existence, index configuration and representative optimizer behaviour.

It was not sufficient to establish production-scale query performance.

### Testing scope

Index verification was limited to the three tables required by the original S2-03 scope:

- staff
- attendance
- audit_logs

The password_reset_tokens table and indexes introduced by unrelated migrations were not assessed under this subtask.

## Evidence

### Index Summary

| Table | Distinct Indexes | Metadata Rows |
|---|---:|---:|
| staff | 3 | 3 |
| attendance | 3 | 5 |
| audit_logs | 3 | 3 |
| Total | 9 | 11 |

### Index Configuration Evidence

| Evidence | Observed Result |
|---|---|
| Staff primary key index | Present |
| Attendance primary key index | Present |
| Audit primary key index | Present |
| Unique employee number index | Present |
| Unique email index | Present |
| Staff and clock-in composite index | Present |
| Staff and clock-out composite index | Present |
| Audit attendance record index | Present |
| Audit correction author index | Present |
| Index visibility | All nine indexes visible |
| Index type | All nine indexes use BTREE |

### Query Execution Plan Evidence

| Query | Selected Index | Access Type | Estimated Rows | Additional Information |
|---|---|---|---:|---|
| Employee attendance date range | idx_attendance_staff_clockout | ref | 4 | Using where |
| Employee open attendance | idx_attendance_staff_clockout | ref | 1 | Using index condition |
| Attendance audit history | idx_audit_record | ref | 1 | Empty |

### Evidence Sources

- PHP PDO terminal output.
- MySQL information_schema.STATISTICS query results.
- Index uniqueness metadata.
- Composite index column sequence metadata.
- Index type and visibility metadata.
- Parameterised EXPLAIN query results.
- MySQL optimizer index selection.
- Static database schema review.

The results documented above are reconstructed from the recorded testing session.

The EXPLAIN results preserve the originally observed optimizer estimates.

No new test execution was performed during documentation recovery.

## Outstanding Verification

The following items remain outside the completed ST-11 index verification scope:

- Performance testing with larger representative datasets.
- Actual query execution time measurements.
- EXPLAIN ANALYZE verification.
- Cross-employee date-range queries.
- Administrator dashboard query performance.
- Attendance export query performance.
- Daily and weekly attendance aggregation performance.
- Audit queries filtering by correction author.
- Application query performance under concurrent usage.
- Production database optimizer behaviour.
- Index requirements introduced by unrelated feature migrations.

These outstanding items do not invalidate the verified existence and configuration of the required database indexes.

No performance-related defect has been established from the completed testing.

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
| Confirmed Bugs | 0 |
| Distinct Indexes Verified | 9 |
| Index Metadata Rows Verified | 11 |
| Representative Query Plans Inspected | 3 |

### Final Subtask Status: Pass

The required database indexes were successfully verified across the staff, attendance and audit_logs tables.

Primary key indexes exist on all three tables.

Unique indexes exist on staff employee numbers and email addresses.

The attendance composite indexes contain the expected staff and timestamp columns in the correct order.

The required audit record and correction author indexes are present.

All nine identified indexes are visible and use the BTREE index type.

Representative query execution plans confirmed that relevant indexes were available to the MySQL optimizer.

The open attendance and attendance audit history queries selected their expected indexes.

The employee attendance date-range query selected an alternative relevant index and applied additional date filtering.

This behaviour has been documented as an optimizer observation rather than a confirmed defect.

All nine planned ST-11 test cases passed.

AC-08 is considered verified within the original S2-03 database index scope.

The successful result does not establish production-scale query performance or optimal indexing for every application query.

No confirmed defects were identified directly against ST-11.

The original testing was completed on 2 December 2026.

Documentation was reconstructed on 3 December 2026 using the previously recorded test results.

This reconstruction does not represent a new test execution or regression test against a newer repository revision.
# ST-05 - Create the audit_logs table

## Information

- Ticket ID: S2-03
- Subtask: ST-05 - Create the audit_logs table
- Assigned Developer: Matthew (proposed ownership)
- Current QA Status: Pass - local database testing complete

## Objective

Verify that the audit_logs table has been created correctly,
stores attendance correction information accurately, enforces
its defined column constraints and supports the recording of
original and corrected attendance timestamps.

Investigate potential weaknesses affecting the integrity
and reliability of attendance correction history.

## Acceptance Criteria

The following subtask-level verification criteria were
derived from the implemented schema and ticket requirements.

- [x] The audit_logs table exists.
- [x] All nine expected columns are present.
- [x] The audit_id primary key is configured correctly.
- [x] Audit IDs are generated automatically.
- [x] Foreign key definitions are present.
- [x] Valid audit records can be inserted.
- [x] Optional attendance timestamps accept NULL values.
- [x] Original and corrected attendance values are preserved.
- [x] Mandatory fields reject NULL values.
- [x] Correction reason length restrictions are enforced.
- [x] The changed_at timestamp is generated automatically.
- [x] Empty correction reason behaviour has been investigated.
- [x] Audit record modification behaviour has been investigated.
- [x] Temporary test records have been rolled back.
- [x] Original seeded audit data remains unchanged.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Verify audit_logs table structure | Table matches implemented schema | Pass |
| TC-02 | Insert a valid attendance correction log | Audit record is stored successfully | Pass |
| TC-03 | Verify automatic audit ID generation | Unique audit ID is generated | Pass |
| TC-04 | Verify automatic changed_at timestamp | Timestamp is generated automatically | Pass |
| TC-05 | Accept NULL optional attendance timestamps | Nullable timestamps accept NULL | Pass |
| TC-06 | Preserve old and new attendance values | Supplied values are stored accurately | Pass |
| TC-07 | Reject NULL record_id | Insertion is rejected | Pass |
| TC-08 | Reject NULL changed_by | Insertion is rejected | Pass |
| TC-09 | Reject NULL correction reason | Insertion is rejected | Pass |
| TC-10 | Verify correction reason length boundaries | Values up to 255 characters are accepted; 256 is rejected | Pass |
| TC-11 | Investigate empty correction reasons | Actual database behaviour is established | Pass |
| TC-12 | Investigate modification of existing audit logs | Actual database modification behaviour is established | Pass |

TC-11 and TC-12 are investigative test cases. A Pass
indicates that the database behaviour was successfully
established, not that the behaviour is necessarily desirable
or compliant with unconfirmed business requirements.

## Linked Bugs

No new formal bugs have been assigned during ST-05.

Related findings:

| Finding ID | Description | Status |
|---|---|---|
| F-002 | Deleting an attendance record can cascade to its audit history | Schema definition confirmed; runtime verification pending |
| F-015 | Empty and whitespace-only correction reasons are accepted | Runtime confirmed; classification pending |
| F-016 | Application database account can modify existing audit records | Runtime confirmed; classification pending |

## Testing History

### 2026-12-02 - Initial Database Testing

- Tester: Team 3 QA
- QA Branch: QA3
- Commit SHA: 7e0d066d4da84604185911a9d3ea6ef641aae3e3
- Environment: Local development
- Operating System: Windows
- Terminal: Git Bash / MySQL CLI
- MySQL Version: 8.0.46
- PHP Version: 8.6.0
- Database: attendance_db
- Database Host: 127.0.0.1
- Database Port: 3307
- Database User: attendance_app
- Storage Engine: InnoDB
- Character Set: utf8mb4
- Collation: utf8mb4_unicode_ci

### Preconditions

- MySQL server is running.
- The attendance_db database has been created.
- The schema has been successfully imported.
- Development seed data has been inserted.
- The application database account is configured.
- The application database account has SELECT, INSERT
  and UPDATE privileges.
- Strict SQL mode is enabled.
- Foreign key checks are enabled.
- One original audit record exists.
- Testing is performed against a local database.
- Temporary write operations are enclosed in transactions.
- Formal approval of the tested database revision remains
  outstanding.

### Test Execution

#### TC-01 - Verify audit_logs table structure

**Steps**

1. Execute SHOW CREATE TABLE audit_logs.
2. Inspect the column definitions.
3. Verify the primary key.
4. Verify auto-increment configuration.
5. Inspect foreign key definitions.
6. Inspect index definitions.
7. Verify storage engine and character set.
8. Inspect the current MySQL session configuration.
9. Verify the existing audit record count and seed data.

**Expected**

The audit_logs table matches the implemented schema.

**Actual**

The table contains the following nine columns:

| Column | Data Type | Nullable | Default / Configuration |
|---|---|---|---|
| audit_id | INT UNSIGNED | No | AUTO_INCREMENT |
| record_id | INT UNSIGNED | No | Foreign key |
| changed_by | INT UNSIGNED | No | Foreign key |
| old_clock_in | DATETIME | Yes | NULL |
| old_clock_out | DATETIME | Yes | NULL |
| new_clock_in | DATETIME | Yes | NULL |
| new_clock_out | DATETIME | Yes | NULL |
| reason | VARCHAR(255) | No | No explicit default |
| changed_at | DATETIME | No | CURRENT_TIMESTAMP |

Primary key:

- audit_id

Foreign keys:

- fk_audit_attendance:
  - record_id references attendance.record_id.
  - ON DELETE CASCADE.
  - ON UPDATE CASCADE.

- fk_audit_changed_by:
  - changed_by references staff.staff_id.
  - ON DELETE RESTRICT.
  - ON UPDATE CASCADE.

Secondary indexes:

- idx_audit_record (record_id)
- idx_audit_changed_by (changed_by)

Additional verification:

- Storage engine: InnoDB.
- Character set: utf8mb4.
- Collation: utf8mb4_unicode_ci.
- Strict SQL mode: enabled.
- Autocommit: 1.
- Foreign key checks: 1.
- Session timezone: SYSTEM.
- Existing audit records: 1.

The original seeded audit record was present.

**Result**

Pass.

#### TC-02 - Insert a valid attendance correction log

**Steps**

1. Start a transaction.
2. Insert an audit record referencing attendance record 5.
3. Set changed_by to staff ID 3.
4. Supply original and corrected attendance timestamps.
5. Supply a correction reason.
6. Retrieve the inserted record.
7. Roll back the transaction.
8. Verify the remaining record count.

**Expected**

A valid audit record is successfully stored and retrieved.

**Actual**

One audit record was successfully inserted.

| Field | Stored Value |
|---|---|
| audit_id | 2 |
| record_id | 5 |
| changed_by | 3 |
| old_clock_in | 2026-12-01 08:00:00 |
| old_clock_out | 2026-12-01 16:00:00 |
| new_clock_in | 2026-12-01 08:00:00 |
| new_clock_out | 2026-12-01 17:00:00 |
| reason | QA test - Incorrect clock-out time |
| changed_at | 2026-12-02 15:53:44 |

The transaction was rolled back successfully.

Remaining temporary records: 0.

Total audit records: 1.

**Result**

Pass.

#### TC-03 - Verify automatic audit ID generation

**Steps**

1. Reuse the insertion performed during TC-02.
2. Omit audit_id from the INSERT statement.
3. Retrieve LAST_INSERT_ID().
4. Verify the generated identifier.

**Expected**

MySQL automatically generates an audit identifier.

**Actual**

MySQL generated audit ID 2.

Subsequent successful test insertions also received
distinct automatically generated identifiers.

**Result**

Pass.

#### TC-04 - Verify automatic changed_at timestamp

**Steps**

1. Reuse the insertion performed during TC-02.
2. Omit changed_at from the INSERT statement.
3. Retrieve the inserted audit record.
4. Inspect the changed_at value.

**Expected**

The changed_at timestamp is populated automatically.

**Actual**

MySQL generated the following timestamp:

2026-12-02 15:53:44

The value was populated without explicitly supplying
changed_at.

Timezone accuracy is tested separately under ST-10.

**Result**

Pass.

#### TC-05 - Accept NULL optional attendance timestamps

**Steps**

1. Start a transaction.
2. Insert an audit record containing only a clock-in
   correction.
3. Insert an audit record containing only a clock-out
   correction.
4. Insert an audit record representing a missing
   clock-out correction.
5. Insert an audit record containing corrections to
   both timestamps.
6. Retrieve all four records.
7. Inspect the nullable timestamp fields.
8. Roll back the transaction.
9. Verify that no temporary records remain.

**Expected**

The optional attendance timestamp columns accept NULL
values without preventing valid audit record insertion.

**Actual**

All four audit records were inserted successfully.

| Audit ID | Scenario | Result |
|---|---|---|
| 3 | Clock-in correction only | Accepted |
| 4 | Clock-out correction only | Accepted |
| 5 | Missing clock-out correction | Accepted |
| 6 | Both timestamps corrected | Accepted |

All supplied NULL values were preserved.

Temporary records before rollback: 4.

Remaining temporary records: 0.

Total audit records after rollback: 1.

**Result**

Pass.

#### TC-06 - Preserve old and new attendance values

**Steps**

1. Reuse the four audit records inserted during TC-05.
2. Compare stored original timestamps with the supplied
   original timestamps.
3. Compare stored corrected timestamps with the supplied
   corrected timestamps.
4. Verify that NULL values remain NULL.
5. Confirm successful rollback.

**Expected**

Original and corrected attendance timestamps are
stored accurately without unintended alteration.

**Actual**

The following values were retrieved:

| Audit ID | Old Clock-in | Old Clock-out | New Clock-in | New Clock-out |
|---|---|---|---|---|
| 3 | 2026-12-01 08:00 | NULL | 2026-12-01 09:00 | NULL |
| 4 | NULL | 2026-12-01 16:00 | NULL | 2026-12-01 17:00 |
| 5 | NULL | NULL | NULL | 2026-12-02 17:00 |
| 6 | 2026-12-01 08:00 | 2026-12-01 16:00 | 2026-12-01 09:00 | 2026-12-01 17:00 |

All supplied values matched the retrieved values.

All temporary records were rolled back.

These were synthetic audit records. The test did not
perform corresponding attendance updates.

**Result**

Pass.

#### TC-07 - Reject NULL record_id

**Steps**

1. Start a transaction.
2. Attempt to insert an audit record with record_id
   explicitly set to NULL.
3. Observe the database response.
4. Verify that the record count has not increased.

**Expected**

MySQL rejects the insertion because record_id is
mandatory.

**Actual**

ERROR 1048 (23000):
Column 'record_id' cannot be null.

The insertion was rejected.

**Result**

Pass.

#### TC-08 - Reject NULL changed_by

**Steps**

1. Attempt to insert an audit record with changed_by
   explicitly set to NULL.
2. Supply valid values for the other mandatory fields.
3. Observe the database response.

**Expected**

MySQL rejects the insertion because changed_by is
mandatory.

**Actual**

ERROR 1048 (23000):
Column 'changed_by' cannot be null.

The insertion was rejected.

**Result**

Pass.

#### TC-09 - Reject NULL correction reason

**Steps**

1. Attempt to insert an audit record with reason
   explicitly set to NULL.
2. Supply valid values for the other mandatory fields.
3. Observe the database response.
4. Verify the audit record count before rollback.
5. Roll back the transaction.
6. Verify the final audit record count.

**Expected**

MySQL rejects the insertion because reason is mandatory.

**Actual**

ERROR 1048 (23000):
Column 'reason' cannot be null.

The insertion was rejected.

Combined cleanup verification for TC-07 through TC-09:

- Audit records before rollback: 1.
- Audit records after rollback: 1.

No invalid records were inserted.

**Result**

Pass.

#### TC-10 - Verify correction reason length boundaries

**Testing Technique**

Boundary Value Analysis.

**Steps**

1. Start a transaction.
2. Insert an audit record with a 254-character reason.
3. Insert an audit record with a 255-character reason.
4. Attempt to insert an audit record with a
   256-character reason.
5. Retrieve the accepted records.
6. Verify their stored lengths using CHAR_LENGTH().
7. Verify the audit record count.
8. Roll back the transaction.
9. Verify the final audit record count.

**Expected**

- A 254-character reason is accepted.
- A 255-character reason is accepted.
- A 256-character reason is rejected.
- Accepted values are stored at their supplied lengths.

**Actual**

| Input Length | Audit ID | Actual Result |
|---|---|---|
| 254 | 7 | Accepted; stored length 254 |
| 255 | 8 | Accepted; stored length 255 |
| 256 | N/A | Rejected |

The oversized value produced:

ERROR 1406 (22001):
Data too long for column 'reason' at row 1.

Audit records before rollback: 3.

Audit records after rollback: 1.

The database correctly enforced the maximum length
under the tested strict SQL configuration.

**Result**

Pass.

#### TC-11 - Investigate empty correction reasons

**Test Type**

Investigative / Exploratory.

**Steps**

1. Start a transaction.
2. Insert an audit record with an empty reason.
3. Insert an audit record with a reason containing
   three spaces.
4. Retrieve both records.
5. Inspect their original and trimmed character lengths.
6. Roll back the transaction.
7. Verify the final audit record count.

**Expected**

Establish whether the database accepts empty and
whitespace-only correction reasons.

Based on the implemented schema, both values are
predicted to be accepted.

**Actual**

Both records were successfully inserted.

| Audit ID | Input | Stored Length | Trimmed Length |
|---|---|---|---|
| 9 | Empty string | 0 | 0 |
| 10 | Three spaces | 3 | 0 |

Both values satisfied the NOT NULL constraint.

Total audit records after rollback: 1.

**Finding**

F-015 - Empty and whitespace-only correction reasons
are accepted by the database.

The database does not independently enforce meaningful
correction reasons.

Backend validation and the approved business requirements
must be reviewed before assigning a formal defect.

**Result**

Pass - investigative behaviour confirmed.

#### TC-12 - Investigate modification of existing audit logs

**Test Type**

Investigative / Data Integrity.

**Steps**

1. Start a transaction.
2. Insert a temporary audit record.
3. Capture its automatically generated audit ID.
4. Retrieve its original values.
5. Attempt to modify changed_by, new_clock_out and reason
   using the application database account.
6. Retrieve the modified audit record.
7. Compare the original and modified values.
8. Roll back the transaction.
9. Verify that the temporary record no longer exists.
10. Verify that the original seeded audit record remains
    unchanged.

**Expected**

Establish whether the application database account
can modify existing audit records.

Based on the configured UPDATE privileges, the
modification is predicted to succeed.

**Actual**

Temporary audit record ID: 11.

The UPDATE statement completed successfully.

- Rows matched: 1.
- Rows changed: 1.
- Warnings: 0.

| Field | Before Modification | After Modification |
|---|---|---|
| audit_id | 11 | 11 |
| changed_by | 3 | 2 |
| old_clock_out | 2026-12-01 16:00:00 | 2026-12-01 16:00:00 |
| new_clock_out | 2026-12-01 17:00:00 | 2026-12-01 18:00:00 |
| reason | QA-ST05 - Original correction reason | QA-ST05 - Modified correction reason |
| changed_at | 2026-12-02 15:57:14 | 2026-12-02 15:57:14 |

The recorded identity of the person responsible for
the correction was successfully changed from staff ID 3
(manager) to staff ID 2 (staff).

The correction value and reason were also modified.

The original changed_at timestamp remained unchanged.

Remaining temporary records: 0.

Total audit records after rollback: 1.

The original seeded audit record was retrieved and
verified to be unchanged.

**Finding**

F-016 - The application database account can modify
existing audit records.

This presents a potential audit-integrity weakness
if audit history is required to be immutable.

The test establishes database-level capability only.
It does not establish that staff members can perform
these modifications through the application.

**Result**

Pass - investigative behaviour confirmed.

## Additional Observations

### F-002 - Cascading audit record deletion

The fk_audit_attendance foreign key is configured
with ON DELETE CASCADE.

Deleting an attendance record could therefore remove
its associated audit history.

Permanent attendance deletion is understood to be
prohibited for managers and administrators based on
team clarification.

However, audit retention requirements and the effects
of privileged database operations remain outstanding.

Runtime referential action testing is deferred to ST-07.

### F-015 - Empty correction reasons

The reason column rejects NULL but accepts empty
and whitespace-only strings.

Potential impact:

- Corrections may lack meaningful justification.
- Audit history may be less useful during investigations.
- Accountability for attendance corrections may be reduced.

Proposed severity if classified as a defect: Medium.

Recommendation:

Verify that the PHP backend rejects empty and
whitespace-only correction reasons.

Consider database-level validation as an additional
integrity safeguard if required by the approved design.

### F-016 - Audit record modification

The application database account can modify existing
audit records because its UPDATE privileges extend
to the audit_logs table.

Potential impact:

- Historical correction values can be rewritten.
- Correction reasons can be replaced.
- Recorded correction attribution can be changed.
- Modified records can retain their original timestamps.

Proposed severity if immutability is required: High.

Recommendation:

Clarify whether audit history must be append-only.

If required, consider table-specific database privileges
that permit audit record insertion and retrieval but
restrict updates and deletions.

No privilege changes were performed during testing.

### NULL value ambiguity

Nullable audit timestamp columns can represent either:

- An attendance value that was originally missing.
- An attendance field that was not included in a correction.

Without a consistent backend logging convention, these
meanings may be difficult to distinguish.

The required audit logging convention remains unconfirmed.

### Transactional consistency

Direct audit record insertion does not establish that
the PHP backend automatically generates audit records
when attendance corrections occur.

Backend integration testing should verify that the
attendance update and corresponding audit insertion
are committed atomically.

### Auto-increment behaviour

Temporary test records were rolled back successfully.

MySQL may retain consumed AUTO_INCREMENT values after
rollback. Gaps in audit identifiers are therefore
expected and do not constitute a defect.

## Evidence

The following evidence references identify terminal
outputs captured during this QA session.

They are logical evidence references, not independently
saved evidence files.

| Evidence ID | Description |
|---|---|
| E01 | SHOW CREATE TABLE audit_logs output |
| E02 | MySQL session configuration and original audit record |
| E03 | Valid audit record insertion and retrieval |
| E04 | Automatically generated audit ID and changed_at timestamp |
| E05 | Four correction scenarios with nullable timestamps |
| E06 | Original and corrected attendance value comparison |
| E07 | NULL record_id rejection |
| E08 | NULL changed_by rejection |
| E09 | NULL reason rejection |
| E10 | Correction reason boundary value testing |
| E11 | Empty and whitespace-only correction reason testing |
| E12 | Audit record before and after modification |
| E13 | Final rollback verification and original seed record |

### Final Seed Data Verification

| Field | Original Value | Final Value |
|---|---|---|
| audit_id | 1 | 1 |
| record_id | 2 | 2 |
| changed_by | 3 | 3 |
| old_clock_in | NULL | NULL |
| old_clock_out | 2026-11-30 16:00:00 | 2026-11-30 16:00:00 |
| new_clock_in | NULL | NULL |
| new_clock_out | 2026-11-30 17:00:00 | 2026-11-30 17:00:00 |
| reason | Employee forgot to clock out on time | Employee forgot to clock out on time |
| changed_at | 2026-12-02 14:47:41 | 2026-12-02 14:47:41 |

The original audit record remained unchanged.

Final audit record count: 1.

No temporary audit records remained after testing.

## Outstanding Verification

- [ ] Confirm formal approval of the tested database revision.
- [ ] Confirm developer ownership of ST-05.
- [ ] Verify foreign key enforcement under ST-06.
- [ ] Verify referential actions under ST-07.
- [ ] Review database privilege restrictions under ST-09.
- [ ] Verify timezone accuracy under ST-10.
- [ ] Verify index configuration under ST-11.
- [ ] Confirm correction reason validation requirements.
- [ ] Confirm whether audit logs must be immutable.
- [ ] Confirm audit history retention requirements.
- [ ] Confirm the convention for nullable audit timestamps.
- [ ] Verify backend rejection of invalid correction reasons.
- [ ] Verify backend correction authorisation.
- [ ] Verify automatic audit record generation.
- [ ] Verify atomic attendance correction and audit insertion.
- [ ] Determine formal defect classification for F-015.
- [ ] Determine formal defect classification for F-016.

## Overall QA Result

Pass - local database testing complete.

| Metric | Count |
|---|---|
| Planned Test Cases | 12 |
| Executed Test Cases | 12 |
| Functional Passes | 10 |
| Investigative Passes | 2 |
| Total Passes | 12 |
| Failed | 0 |
| Blocked | 0 |
| Not Run | 0 |
| New Formal Bugs | 0 |
| New Confirmed Technical Findings | 2 |
| Execution Rate | 100% |

The audit_logs table matches the implemented schema
and successfully stores attendance correction information.

All tested mandatory field constraints, nullable
timestamp configurations, automatic identifier generation,
automatic timestamp generation and correction reason
length restrictions behaved as expected.

Two potential audit-integrity weaknesses were confirmed
through investigative testing.

All temporary test records were successfully rolled back,
and the original seeded audit record remained unchanged.

This result applies only to the tested local database
revision and does not constitute final ticket approval,
backend integration approval or production sign-off.
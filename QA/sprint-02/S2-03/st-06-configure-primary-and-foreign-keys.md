# ST-06 - Configure primary and foreign keys

## Information

- Ticket ID: S2-03
- Subtask: ST-06 - Configure primary and foreign keys
- Assigned Developer: Matthew (proposed ownership)
- Related Acceptance Criterion: AC-02
- Current QA Status: Pass - local database testing complete

## Objective

Verify that primary and foreign keys are correctly
configured across the staff, attendance and audit_logs
tables.

Verify that primary keys enforce unique record
identification and that foreign keys maintain referential
integrity during INSERT and UPDATE operations.

## Acceptance Criteria

The following subtask-level verification criteria were
derived from AC-02 and the implemented database schema.

- [x] The staff table has a correctly configured primary key.
- [x] The attendance table has a correctly configured primary key.
- [x] The audit_logs table has a correctly configured primary key.
- [x] All three expected foreign keys are configured.
- [x] Foreign keys reference the correct parent tables and columns.
- [x] Duplicate staff primary keys are rejected.
- [x] Duplicate attendance primary keys are rejected.
- [x] Duplicate audit primary keys are rejected.
- [x] Valid attendance foreign key references are accepted.
- [x] Valid audit foreign key references are accepted.
- [x] Invalid attendance foreign key insertions are rejected.
- [x] Invalid audit foreign key insertions are rejected.
- [x] Invalid foreign key updates are rejected.
- [x] Original references remain unchanged after rejected updates.
- [x] Temporary test records are successfully rolled back.
- [x] Final database record counts match the baseline.

Runtime verification of cascading referential actions
is covered separately under ST-07.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Verify all primary key definitions | Three correctly configured primary keys | Pass |
| TC-02 | Verify all foreign key definitions | Three correctly configured foreign keys | Pass |
| TC-03 | Insert duplicate staff primary key | Insertion rejected | Pass |
| TC-04 | Insert duplicate attendance primary key | Insertion rejected | Pass |
| TC-05 | Insert duplicate audit primary key | Insertion rejected | Pass |
| TC-06 | Insert attendance with valid staff ID | Insertion accepted | Pass |
| TC-07 | Insert attendance with nonexistent staff ID | Insertion rejected | Pass |
| TC-08 | Insert audit with valid foreign keys | Insertion accepted | Pass |
| TC-09 | Insert audit with nonexistent attendance ID | Insertion rejected | Pass |
| TC-10 | Insert audit with nonexistent changed_by ID | Insertion rejected | Pass |
| TC-11 | Update attendance to reference nonexistent staff | Update rejected; original reference preserved | Pass |
| TC-12 | Update audit to reference nonexistent attendance | Update rejected; original reference preserved | Pass |
| TC-13 | Update audit to reference nonexistent staff | Update rejected; original reference preserved | Pass |

## Linked Bugs

No new formal bugs were identified during ST-06.

Related existing finding:

| Finding ID | Description | Status |
|---|---|---|
| F-002 | Deleting an attendance record can cascade to its associated audit history | Schema definition confirmed; runtime verification pending under ST-07 |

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
- The attendance_db database exists.
- The database schema has been imported successfully.
- Development seed data has been inserted.
- The application database account is configured.
- The application database account has SELECT, INSERT
  and UPDATE privileges.
- Strict SQL mode is enabled.
- Foreign key checks are enabled.
- Autocommit is enabled.
- Testing is performed against a local database.
- Temporary write operations are enclosed in transactions.
- Formal approval of the tested database revision remains
  outstanding.

### Baseline Data

| Table | Record Count |
|---|---|
| staff | 3 |
| attendance | 5 |
| audit_logs | 1 |

### Test Execution

#### TC-01 - Verify all primary key definitions

**Steps**

1. Query information_schema.KEY_COLUMN_USAGE.
2. Filter results to the attendance_db schema.
3. Filter constraint names to PRIMARY.
4. Inspect the returned table and column names.
5. Compare the results against the implemented schema.

**Expected**

Each of the three tables has a correctly configured
primary key.

**Actual**

| Table | Constraint | Column |
|---|---|---|
| attendance | PRIMARY | record_id |
| audit_logs | PRIMARY | audit_id |
| staff | PRIMARY | staff_id |

Three primary key definitions were returned.

All primary key columns matched the implemented schema.

**Result**

Pass.

#### TC-02 - Verify all foreign key definitions

**Steps**

1. Query information_schema.KEY_COLUMN_USAGE.
2. Join information_schema.REFERENTIAL_CONSTRAINTS.
3. Filter results to the attendance_db schema.
4. Inspect the child table and column definitions.
5. Inspect the referenced parent tables and columns.
6. Inspect the configured UPDATE and DELETE rules.
7. Verify the current MySQL session configuration.
8. Establish baseline database record counts.

**Expected**

All three foreign keys reference the correct parent
tables and columns.

**Actual**

| Constraint | Child Column | Parent Column | ON UPDATE | ON DELETE |
|---|---|---|---|---|
| fk_attendance_staff | attendance.staff_id | staff.staff_id | CASCADE | RESTRICT |
| fk_audit_changed_by | audit_logs.changed_by | staff.staff_id | CASCADE | RESTRICT |
| fk_audit_attendance | audit_logs.record_id | attendance.record_id | CASCADE | CASCADE |

All three foreign key definitions matched the
implemented schema.

Session configuration:

- Strict SQL mode: enabled.
- Autocommit: 1.
- Foreign key checks: 1.

Baseline record counts:

- staff: 3.
- attendance: 5.
- audit_logs: 1.

Runtime verification of cascading referential actions
is deferred to ST-07.

**Result**

Pass.

#### TC-03 - Insert duplicate staff primary key

**Steps**

1. Start a transaction.
2. Attempt to insert a staff record with staff_id 1.
3. Supply a unique employee number.
4. Supply a unique email address.
5. Supply values for the remaining mandatory fields.
6. Observe the database response.

**Test Data**

- staff_id: 1.
- employee_number: QA-ST06-001.
- first_name: QA.
- last_name: Test.
- email: qa.st06.001@example.com.
- password_hash: QA_TEST_PLACEHOLDER.

The password hash value is synthetic test data and is
not intended for application authentication.

**Expected**

The insertion is rejected because staff_id 1 already
exists.

**Actual**

ERROR 1062 (23000):
Duplicate entry '1' for key 'staff.PRIMARY'.

The insertion was rejected by the intended primary
key constraint.

**Result**

Pass.

#### TC-04 - Insert duplicate attendance primary key

**Steps**

1. Attempt to insert an attendance record with
   record_id 1.
2. Supply an existing staff ID.
3. Supply valid clock-in and clock-out timestamps.
4. Observe the database response.

**Test Data**

- record_id: 1.
- staff_id: 2.
- clock_in: 2026-12-02 08:00:00.
- clock_out: 2026-12-02 16:00:00.

**Expected**

The insertion is rejected because record_id 1 already
exists.

**Actual**

ERROR 1062 (23000):
Duplicate entry '1' for key 'attendance.PRIMARY'.

The insertion was rejected by the intended primary
key constraint.

**Result**

Pass.

#### TC-05 - Insert duplicate audit primary key

**Steps**

1. Attempt to insert an audit record with audit_id 1.
2. Supply an existing attendance record ID.
3. Supply an existing correction author ID.
4. Supply correction timestamps and a reason.
5. Observe the database response.
6. Verify database record counts before rollback.
7. Roll back the transaction.
8. Verify final database record counts.

**Test Data**

- audit_id: 1.
- record_id: 5.
- changed_by: 3.
- old_clock_out: 2026-12-01 16:00:00.
- new_clock_out: 2026-12-01 17:00:00.
- reason: QA-ST06 - Duplicate audit primary key.

**Expected**

The insertion is rejected because audit_id 1 already
exists.

**Actual**

ERROR 1062 (23000):
Duplicate entry '1' for key 'audit_logs.PRIMARY'.

The insertion was rejected by the intended primary
key constraint.

Combined record-count verification for TC-03 through
TC-05:

| Table | Baseline | Before Rollback | After Rollback |
|---|---|---|---|
| staff | 3 | 3 | 3 |
| attendance | 5 | 5 | 5 |
| audit_logs | 1 | 1 | 1 |

None of the duplicate records were inserted.

**Result**

Pass.

#### TC-06 - Insert attendance with valid staff ID

**Steps**

1. Verify that the proposed invalid test IDs do not
   exist in the parent tables.
2. Start a transaction.
3. Insert an attendance record referencing staff ID 2.
4. Capture the generated attendance record ID.
5. Retrieve the inserted attendance record.
6. Verify the stored staff reference.

**Test Data**

- staff_id: 2.
- clock_in: 2026-12-02 08:00:00.
- clock_out: 2026-12-02 16:00:00.

**Expected**

The attendance record is inserted successfully because
the referenced staff member exists.

**Actual**

One attendance record was successfully inserted.

| Field | Stored Value |
|---|---|
| record_id | 12 |
| staff_id | 2 |
| clock_in | 2026-12-02 08:00:00 |
| clock_out | 2026-12-02 16:00:00 |

The valid foreign key reference was accepted.

The temporary record was subsequently rolled back.

**Result**

Pass.

#### TC-07 - Insert attendance with nonexistent staff ID

**Steps**

1. Verify that staff ID 999999 does not exist.
2. Attempt to insert an attendance record referencing
   staff ID 999999.
3. Supply otherwise valid attendance timestamps.
4. Observe the database response.

**Test Data**

- staff_id: 999999.
- clock_in: 2026-12-02 08:00:00.
- clock_out: 2026-12-02 16:00:00.

**Expected**

The insertion is rejected because the referenced
staff member does not exist.

The initially predicted error code was 1452.

**Actual**

The preliminary existence query returned zero
matching staff records.

The insertion produced:

ERROR 1216 (23000):
Cannot add or update a child row:
a foreign key constraint fails.

The insertion was rejected.

The error code differed from the initially predicted
code, but the required referential integrity behaviour
was enforced.

**Result**

Pass.

#### TC-08 - Insert audit with valid foreign keys

**Steps**

1. Insert an audit record referencing attendance
   record ID 5.
2. Set changed_by to staff ID 3.
3. Supply correction timestamps and a reason.
4. Capture the generated audit ID.
5. Retrieve the inserted audit record.
6. Verify both stored foreign key references.

**Test Data**

- record_id: 5.
- changed_by: 3.
- old_clock_out: 2026-12-01 16:00:00.
- new_clock_out: 2026-12-01 17:00:00.
- reason: QA-ST06 - Valid foreign keys.

**Expected**

The audit record is inserted successfully because
both referenced parent records exist.

**Actual**

One audit record was successfully inserted.

| Field | Stored Value |
|---|---|
| audit_id | 12 |
| record_id | 5 |
| changed_by | 3 |
| reason | QA-ST06 - Valid foreign keys |

Both valid foreign key references were accepted.

The temporary record was subsequently rolled back.

**Result**

Pass.

#### TC-09 - Insert audit with nonexistent attendance ID

**Steps**

1. Verify that attendance record ID 999999 does not
   exist.
2. Attempt to insert an audit record referencing
   attendance record ID 999999.
3. Supply an existing correction author ID.
4. Supply a correction reason.
5. Observe the database response.

**Test Data**

- record_id: 999999.
- changed_by: 3.
- reason: QA-ST06 - Invalid attendance reference.

**Expected**

The insertion is rejected because the referenced
attendance record does not exist.

**Actual**

The preliminary existence query returned zero
matching attendance records.

The insertion produced:

ERROR 1216 (23000):
Cannot add or update a child row:
a foreign key constraint fails.

The invalid attendance reference was rejected.

**Result**

Pass.

#### TC-10 - Insert audit with nonexistent changed_by ID

**Steps**

1. Confirm that staff ID 999999 does not exist.
2. Attempt to insert an audit record with changed_by
   set to 999999.
3. Supply an existing attendance record ID.
4. Supply a correction reason.
5. Observe the database response.
6. Verify database record counts before rollback.
7. Roll back the transaction.
8. Verify final database record counts.

**Test Data**

- record_id: 5.
- changed_by: 999999.
- reason: QA-ST06 - Invalid correction author.

**Expected**

The insertion is rejected because the referenced
correction author does not exist.

**Actual**

ERROR 1216 (23000):
Cannot add or update a child row:
a foreign key constraint fails.

The invalid correction author reference was rejected.

Combined record-count verification for TC-06 through
TC-10:

| Table | Baseline | Before Rollback | After Rollback |
|---|---|---|---|
| staff | 3 | 3 | 3 |
| attendance | 5 | 6 | 5 |
| audit_logs | 1 | 2 | 1 |

Only the two valid test insertions succeeded.

All temporary records were rolled back successfully.

**Result**

Pass.

#### TC-11 - Update attendance to reference nonexistent staff

**Steps**

1. Start a transaction.
2. Insert a temporary attendance record referencing
   staff ID 2.
3. Capture its generated record ID.
4. Retrieve its original staff reference.
5. Attempt to update staff_id to 999999.
6. Observe the database response.
7. Retrieve the record again.
8. Verify that the original staff reference remains
   unchanged.

**Expected**

The UPDATE operation is rejected because staff ID
999999 does not exist.

The original staff reference remains unchanged.

**Actual**

Temporary attendance record ID: 14.

The UPDATE operation produced:

ERROR 1216 (23000):
Cannot add or update a child row:
a foreign key constraint fails.

| Field | Before Update | After Failed Update |
|---|---|---|
| record_id | 14 | 14 |
| staff_id | 2 | 2 |

The invalid update was rejected.

The original staff reference was preserved.

**Result**

Pass.

#### TC-12 - Update audit to reference nonexistent attendance

**Steps**

1. Within the same transaction, insert a temporary
   audit record.
2. Reference attendance record ID 5.
3. Set changed_by to staff ID 3.
4. Capture the generated audit ID.
5. Retrieve the original foreign key values.
6. Attempt to update record_id to 999999.
7. Observe the database response.
8. Retrieve the record again.
9. Verify that the original attendance reference
   remains unchanged.

**Expected**

The UPDATE operation is rejected because attendance
record ID 999999 does not exist.

The original attendance reference remains unchanged.

**Actual**

Temporary audit record ID: 15.

The UPDATE operation produced:

ERROR 1216 (23000):
Cannot add or update a child row:
a foreign key constraint fails.

| Field | Before Update | After Failed Update |
|---|---|---|
| audit_id | 15 | 15 |
| record_id | 5 | 5 |

The invalid update was rejected.

The original attendance reference was preserved.

**Result**

Pass.

#### TC-13 - Update audit to reference nonexistent staff

**Steps**

1. Reuse the temporary audit record from TC-12.
2. Attempt to update changed_by to 999999.
3. Observe the database response.
4. Retrieve the temporary audit record.
5. Verify that the original correction author remains
   unchanged.
6. Roll back the transaction.
7. Verify that the temporary attendance record no
   longer exists.
8. Verify that the temporary audit record no longer
   exists.
9. Verify final database record counts.

**Expected**

The UPDATE operation is rejected because staff ID
999999 does not exist.

The original correction author reference remains
unchanged.

All temporary records are removed after rollback.

**Actual**

The UPDATE operation produced:

ERROR 1216 (23000):
Cannot add or update a child row:
a foreign key constraint fails.

| Field | Before Update | After Failed Update |
|---|---|---|
| audit_id | 15 | 15 |
| record_id | 5 | 5 |
| changed_by | 3 | 3 |

The invalid update was rejected.

Both original audit foreign key references were
preserved.

Combined cleanup verification for TC-11 through TC-13:

- Remaining temporary attendance records: 0.
- Remaining temporary audit records: 0.

Final database record counts:

| Table | Expected | Actual |
|---|---|---|
| staff | 3 | 3 |
| attendance | 5 | 5 |
| audit_logs | 1 | 1 |

All temporary records were rolled back successfully.

**Result**

Pass.

## Additional Observations

### Foreign key error code discrepancy

The initially predicted MySQL error code for invalid
foreign key references was 1452.

However, all six invalid foreign key INSERT and UPDATE
operations returned ERROR 1216 (23000).

Both error codes represent failures involving child
records that violate foreign key constraints.

One possible explanation is that the restricted
application database account does not have sufficient
privileges to receive detailed foreign key constraint
information.

The precise reason for the different error code has
not been independently verified.

The test cases were classified as Pass because:

- Invalid parent references were rejected.
- The error messages identified foreign key violations.
- Valid control insertions succeeded.
- Original references remained unchanged after failed
  updates.
- Database record counts matched expected values.

The generic error response did not identify the
specific foreign key constraint by name.

Constraint attribution was established through the
known schema definitions and isolated test inputs.

No formal bug has been assigned for the error code
difference.

Backend developers should avoid assuming that every
foreign key violation will necessarily return error
code 1452.

### Primary key uniqueness enforcement

All three tables rejected duplicate primary key values
with ERROR 1062.

Each error explicitly identified the corresponding
PRIMARY constraint.

Primary key uniqueness enforcement was therefore
verified across all three tables.

### Foreign key enforcement

All three foreign key relationships were tested using
valid and invalid references.

Invalid references were rejected during both INSERT
and UPDATE operations.

The tests confirmed that the original foreign key
values remained unchanged following rejected updates.

### Referential actions

All three foreign keys use ON UPDATE CASCADE.

The following relationships use ON DELETE RESTRICT:

- attendance.staff_id -> staff.staff_id.
- audit_logs.changed_by -> staff.staff_id.

The following relationship uses ON DELETE CASCADE:

- audit_logs.record_id -> attendance.record_id.

These configurations were verified through metadata
inspection only.

Runtime verification of cascading updates, restricted
deletions and cascading deletions is deferred to ST-07.

### Audit integrity

The foreign key on audit_logs.changed_by ensures that
the recorded correction author references an existing
staff record.

It does not independently establish that the referenced
staff member was authorised to perform the correction.

This remains relevant to finding F-016, identified
during ST-05.

Application-level correction authorisation and audit
immutability require separate verification.

### Auto-increment behaviour

Temporary records were rolled back successfully.

Automatically generated identifiers were not necessarily
consecutive.

MySQL may retain consumed AUTO_INCREMENT values after
failed insertions or transaction rollbacks.

Gaps in generated identifiers do not independently
constitute a defect.

### Test isolation

Negative test cases were designed to invalidate one
constraint at a time while supplying otherwise valid
values.

This allowed the intended constraint behaviour to be
evaluated without introducing unrelated validation
failures.

## Evidence

The following evidence references identify terminal
outputs captured during this QA session.

They are logical evidence references, not independently
saved evidence files.

| Evidence ID | Description |
|---|---|
| E01 | Primary key metadata query results |
| E02 | Foreign key metadata and referential action definitions |
| E03 | MySQL session configuration and baseline record counts |
| E04 | Duplicate staff primary key rejection |
| E05 | Duplicate attendance primary key rejection |
| E06 | Duplicate audit primary key rejection and record counts |
| E07 | Verification that negative test IDs do not exist |
| E08 | Valid attendance foreign key insertion |
| E09 | Invalid attendance staff reference rejection |
| E10 | Valid audit foreign key insertion |
| E11 | Invalid audit attendance reference rejection |
| E12 | Invalid audit correction author rejection |
| E13 | Foreign key insertion test rollback and record counts |
| E14 | Temporary attendance and audit records before updates |
| E15 | Invalid attendance staff reference update rejection |
| E16 | Invalid audit attendance reference update rejection |
| E17 | Invalid audit correction author update rejection |
| E18 | Original foreign key values preserved after failed updates |
| E19 | Final rollback verification and baseline record counts |

### Final Database Verification

| Table | Baseline Record Count | Final Record Count |
|---|---|---|
| staff | 3 | 3 |
| attendance | 5 | 5 |
| audit_logs | 1 | 1 |

All final record counts matched the original baseline.

No temporary records remained from the tested
transactions.

The original seeded records were not targeted by
UPDATE or DELETE operations during ST-06.

## Outstanding Verification

- [ ] Confirm formal approval of the tested database revision.
- [ ] Confirm developer ownership of ST-06.
- [ ] Verify ON UPDATE CASCADE behaviour under ST-07.
- [ ] Verify ON DELETE RESTRICT behaviour under ST-07.
- [ ] Verify ON DELETE CASCADE behaviour under ST-07.
- [ ] Review audit history retention requirements.
- [ ] Review application database privileges under ST-09.
- [ ] Verify application-level handling of database constraint errors.
- [ ] Verify application-level correction authorisation.
- [ ] Confirm audit immutability requirements.
- [ ] Investigate the ERROR 1216 versus ERROR 1452 discrepancy if required.

## Overall QA Result

Pass - local database testing complete.

| Metric | Count |
|---|---|
| Planned Test Cases | 13 |
| Executed Test Cases | 13 |
| Passed | 13 |
| Failed | 0 |
| Blocked | 0 |
| Not Run | 0 |
| New Formal Bugs | 0 |
| Execution Rate | 100% |
| Pass Rate | 100% |

All three primary keys and all three foreign keys
matched the implemented database schema.

Primary key uniqueness was successfully enforced
across all three tables.

Valid foreign key references were accepted.

Invalid foreign key references were rejected during
both INSERT and UPDATE operations.

Original foreign key values remained unchanged
following rejected updates.

All temporary test records were rolled back
successfully, and final database record counts
matched the baseline.

The tested database revision satisfies the local
primary key and foreign key enforcement checks
defined for ST-06.

Runtime referential action testing remains outstanding
under ST-07.

This result applies only to the tested local database
revision and does not constitute final ticket approval,
backend integration approval or production sign-off.
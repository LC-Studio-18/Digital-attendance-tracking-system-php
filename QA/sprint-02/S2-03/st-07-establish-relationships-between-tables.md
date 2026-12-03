# ST-07 - Establish relationships between tables

## Information

| Field | Details |
|---|---|
| Ticket ID | S2-03 |
| Subtask ID | ST-07 |
| Subtask | Establish relationships between tables |
| Assigned Developer | Matthew (pending confirmation) |
| Related Acceptance Criterion | AC-04 |
| Current QA Status | Pass |
| Total Test Cases | 12 |
| Passed | 12 |
| Failed | 0 |
| Blocked | 0 |
| Not Run | 0 |

## Objective

Verify that the relationships between the staff, attendance and audit_logs tables are correctly established and maintained.

Testing includes one-to-many relationships, joined queries, cascading updates, deletion restrictions and referential integrity.

## Acceptance Criteria

The following checklist represents the QA verification requirements derived from the subtask.

- [x] A staff member can have multiple attendance records.
- [x] An attendance record can have multiple audit records.
- [x] A staff member can be associated with multiple audit records as the person making corrections.
- [x] Attendance records can be joined with their associated staff records.
- [x] Audit records can be joined with attendance records and associated staff members.
- [x] Staff primary key updates cascade to related attendance records.
- [x] Staff primary key updates cascade to related audit records.
- [x] Attendance primary key updates cascade to related audit records.
- [x] Staff deletion is restricted when related attendance records exist.
- [x] Staff deletion is restricted when related audit records exist.
- [x] Attendance deletion behaviour is established and documented.
- [x] Temporary relationship testing records are removed through transaction rollback.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Verify staff-to-attendance relationship | One staff member can have multiple attendance records | Pass |
| TC-02 | Verify attendance-to-audit relationship | One attendance record can have multiple audit records | Pass |
| TC-03 | Verify staff-to-audit relationship | One staff member can be associated with multiple audit records | Pass |
| TC-04 | Join attendance records with staff records | Correct employee information is returned for each attendance record | Pass |
| TC-05 | Join audit, attendance and staff records | Correct attendance, employee and correction author information is returned | Pass |
| TC-06 | Update a staff primary key | Related attendance foreign keys update automatically | Pass |
| TC-07 | Update a staff primary key referenced by audit records | Related audit foreign keys update automatically | Pass |
| TC-08 | Update an attendance primary key | Related audit foreign keys update automatically | Pass |
| TC-09 | Delete a staff member with attendance records | Database rejects the deletion | Pass |
| TC-10 | Delete a staff member referenced by audit records | Database rejects the deletion | Pass |
| TC-11 | Investigate attendance deletion behaviour | Actual cascading deletion behaviour is established and documented | Pass |
| TC-12 | Verify database restoration following relationship testing | Temporary records are removed and baseline records remain | Pass |

TC-11 is an investigative test. Its Pass result confirms that the implemented deletion behaviour was successfully established. It does not represent approval of permanent attendance deletion as a business operation.

## Linked Bugs

No confirmed defects were assigned directly to ST-07.

### Related Findings

| Finding ID | Description | Classification |
|---|---|---|
| F-002 | Deleting an attendance record through a privileged database account also deletes its associated audit records | Potential audit retention risk |

## Testing History

### 2 December 2026 - Database Relationship Testing

| Field | Details |
|---|---|
| Tester | Team 3 QA |
| QA Branch | QA3 |
| Tested Commit | `f5dc03e45911d5558789c7a786e80d0aa06ba906` |
| Environment | Personal laptop - local development environment |
| Operating System | Windows |
| Terminal | Git Bash UCRT64 |
| Database | attendance_db |
| MySQL Version | 8.0.46 |
| MySQL Host | 127.0.0.1 |
| MySQL Port | 3307 |
| Application Database Account | attendance_app |
| Privileged Database Account | Local root account |
| Endpoint | Not applicable - direct database testing |

### Preconditions

- MySQL Server is running locally.
- The attendance_db database exists.
- The required staff, attendance and audit_logs tables exist.
- Development seed data has been imported.
- Foreign key enforcement is enabled.
- The tables use the InnoDB storage engine.
- The restricted application account has SELECT, INSERT and UPDATE permissions.
- A local privileged database account is available for controlled deletion testing.
- Temporary records are used for relationship modification and deletion tests.
- Write-operation tests are performed within transactions and rolled back.

### Baseline Database Records

| Table | Record Count |
|---|---:|
| staff | 3 |
| attendance | 5 |
| audit_logs | 1 |
| password_reset_tokens | 0 |

The password_reset_tokens table was present in the updated schema but was outside the functional testing scope of ST-07.

### Test Execution

#### TC-01 - Verify staff-to-attendance relationship

**Steps**

1. Connect to the attendance_db database using the restricted application account.
2. Verify the active database and foreign key configuration.
3. Join the staff and attendance tables using staff_id.
4. Count the attendance records associated with each staff member.
5. Verify that multiple attendance records can reference the same staff member.

**Expected**

A staff member can be associated with multiple attendance records through the staff_id foreign key.

Staff members without attendance records can also exist.

**Actual**

The active database was attendance_db.

The authenticated database account was attendance_app@127.0.0.1.

Foreign key enforcement was enabled.

The following relationship counts were returned:

| Staff ID | Employee Number | Attendance Records |
|---|---|---:|
| 1 | EMP001 | 4 |
| 2 | EMP002 | 1 |
| 3 | EMP900 | 0 |

Staff member 1 was successfully associated with four attendance records.

Staff member 2 was associated with one attendance record.

Staff member 3 existed without attendance records.

The one-to-many relationship between staff and attendance was confirmed.

**Result:** Pass

---

#### TC-02 - Verify attendance-to-audit relationship

**Steps**

1. Start a database transaction.
2. Identify attendance record 2, which already has an associated audit record.
3. Insert two temporary audit records referencing attendance record 2.
4. Retrieve all audit records associated with attendance record 2.
5. Verify the relationship count.
6. Roll back the transaction after the related verification checks.

**Expected**

Multiple audit records can reference the same attendance record.

**Actual**

Two temporary audit records were successfully inserted.

| Audit ID | Attendance Record ID | Changed By | Reason |
|---|---|---|---|
| 1 | 2 | 3 | Employee forgot to clock out on time |
| 2 | 2 | 3 | QA-ST07 - Correction 1 |
| 3 | 2 | 3 | QA-ST07 - Correction 2 |

The total number of audit records associated with attendance record 2 increased from one to three.

Both temporary audit records were accepted without foreign key or duplicate key errors.

The transaction was rolled back successfully.

The audit_logs table returned to its original record count of one.

**Result:** Pass

**Note**

The temporary audit records were inserted directly to verify the database relationship. This test did not verify automatic audit generation following an application-level attendance correction.

---

#### TC-03 - Verify staff-to-audit relationship

**Steps**

1. Use the temporary audit records created during TC-02.
2. Join the audit_logs table with the staff table using changed_by.
3. Retrieve the staff member associated with the audit records.
4. Count the audit records attributed to that staff member.
5. Roll back the temporary audit records.

**Expected**

A single staff member can be associated with multiple audit records through the changed_by foreign key.

**Actual**

Staff member 3, with employee number EMP900, was associated with three audit records during the temporary test transaction.

| Field | Observed Value |
|---|---|
| Staff ID | 3 |
| Employee Number | EMP900 |
| Corrections Authored | 3 |

The one-to-many relationship between staff and audit_logs was confirmed.

The temporary records were rolled back.

No temporary audit records remained.

**Result:** Pass

---

#### TC-04 - Join attendance records with staff records

**Steps**

1. Execute a joined query between the attendance and staff tables.
2. Match attendance.staff_id with staff.staff_id.
3. Retrieve attendance record identifiers, employee numbers and attendance timestamps.
4. Verify that each attendance record is associated with the correct employee.

**Expected**

The joined query returns attendance records with their associated employee information.

**Actual**

The following five attendance records were returned:

| Record ID | Staff ID | Employee Number | Clock In | Clock Out |
|---|---|---|---|---|
| 1 | 1 | EMP001 | 2026-11-29 08:00:00 | 2026-11-29 16:00:00 |
| 2 | 1 | EMP001 | 2026-11-30 08:00:00 | 2026-11-30 17:00:00 |
| 3 | 1 | EMP001 | 2026-12-01 09:00:00 | 2026-12-01 17:00:00 |
| 4 | 1 | EMP001 | 2026-12-02 08:00:00 | NULL |
| 5 | 2 | EMP002 | 2026-12-01 08:00:00 | 2026-12-01 16:00:00 |

Each attendance record was successfully joined with its associated staff record.

All five baseline attendance records were returned.

**Result:** Pass

---

#### TC-05 - Join audit, attendance and staff records

**Steps**

1. Join audit_logs with attendance using record_id.
2. Join attendance with staff using staff_id to identify the employee.
3. Join audit_logs with staff using changed_by to identify the correction author.
4. Retrieve the correction details and associated employee information.
5. Verify the relationships.

**Expected**

The joined query returns the correct attendance record, affected employee, correction author and correction details.

**Actual**

The following audit information was returned:

| Field | Observed Value |
|---|---|
| Audit ID | 1 |
| Attendance Record ID | 2 |
| Employee Number | EMP001 |
| Changed By | 3 |
| Correction Author | Test Manager |
| Correction Author Role | manager |
| Old Clock Out | 2026-11-30 16:00:00 |
| New Clock Out | 2026-11-30 17:00:00 |
| Reason | Employee forgot to clock out on time |

The audit record was successfully linked to its attendance record, affected employee and correction author.

**Result:** Pass

**Note**

This test verifies database relationships and joined query results. It does not verify application-level authorization to view or modify audit records.

---

#### TC-06 - Update a staff primary key

**Steps**

1. Start a database transaction.
2. Insert a temporary staff record.
3. Insert a temporary attendance record referencing that staff member.
4. Insert a temporary audit record for the related verification checks.
5. Verify the original relationships.
6. Update the temporary staff primary key to an unused value.
7. Retrieve the related attendance record.
8. Verify whether its staff_id foreign key was updated automatically.
9. Roll back the transaction after the related verification checks.

**Expected**

Updating the temporary staff primary key automatically updates the associated attendance foreign key through ON UPDATE CASCADE.

**Actual**

The following temporary records were created:

| Record | Identifier |
|---|---|
| Staff | 4 |
| Attendance | 6 |
| Audit | 4 |

The temporary staff employee number was QA-ST07-001.

The staff primary key was updated from 4 to 1004.

The UPDATE operation affected one staff record.

The related attendance record was retrieved.

| Field | Before Update | After Update |
|---|---:|---:|
| Staff primary key | 4 | 1004 |
| Attendance staff_id | 4 | 1004 |

The attendance foreign key was automatically updated.

The cascade verification returned a successful result.

The temporary records were rolled back after the related checks.

**Result:** Pass

---

#### TC-07 - Update a staff primary key referenced by audit records

**Steps**

1. Use the temporary staff and audit records created during TC-06.
2. Verify that the audit record references the temporary staff member through changed_by.
3. Update the temporary staff primary key.
4. Retrieve the related audit record.
5. Verify whether changed_by was updated automatically.
6. Roll back the transaction after the related verification checks.

**Expected**

Updating the referenced staff primary key automatically updates the changed_by foreign key in the audit_logs table.

**Actual**

The temporary audit record had audit_id 4.

Its changed_by value originally referenced staff member 4.

Following the staff primary key update, the following values were observed:

| Field | Before Update | After Update |
|---|---:|---:|
| Staff primary key | 4 | 1004 |
| Audit changed_by | 4 | 1004 |

The changed_by foreign key was automatically updated.

The cascade verification returned a successful result.

The temporary records were rolled back.

**Result:** Pass

**Note**

The temporary staff member was also used as the correction author solely to verify the foreign key relationship.

This does not establish that an ordinary staff member is authorized to correct attendance records.

---

#### TC-08 - Update an attendance primary key

**Steps**

1. Use the temporary attendance and audit records created during TC-06.
2. Verify the original attendance-to-audit relationship.
3. Update the temporary attendance primary key to an unused value.
4. Retrieve the related audit record.
5. Verify whether the audit record_id foreign key was updated automatically.
6. Roll back the transaction.
7. Verify the baseline record counts.

**Expected**

Updating an attendance primary key automatically updates the associated audit foreign key through ON UPDATE CASCADE.

**Actual**

The temporary attendance record originally had record_id 6.

The attendance primary key was updated to 1006.

The UPDATE operation affected one attendance record.

The following relationship values were observed:

| Field | Before Update | After Update |
|---|---:|---:|
| Attendance primary key | 6 | 1006 |
| Audit record_id | 6 | 1006 |

The related audit record was automatically updated.

The cascade verification returned a successful result.

The transaction was rolled back successfully.

The original record counts were restored:

| Table | Record Count |
|---|---:|
| staff | 3 |
| attendance | 5 |
| audit_logs | 1 |

**Result:** Pass

---

#### TC-09 - Delete a staff member with attendance records

**Steps**

1. Connect to the local database using the privileged database account.
2. Verify the active database, foreign key enforcement and table storage engines.
3. Start a database transaction.
4. Create a temporary staff member.
5. Create a temporary attendance record referencing that staff member.
6. Attempt to delete only the temporary staff member.
7. Observe the database response.
8. Verify that the temporary staff record remains.
9. Roll back the transaction after the related deletion checks.

**Expected**

The database rejects deletion of a staff member when an attendance record references that staff member.

**Actual**

The following temporary records were created:

| Field | Observed Value |
|---|---|
| Employee Number | QA-ST07-DEL01 |
| Staff ID | 1005 |
| Attendance Record ID | 1007 |

The DELETE operation targeting staff member 1005 was rejected.

MySQL returned error code 1451.

The error identified the fk_attendance_staff foreign key constraint.

The temporary staff member remained present.

The ON DELETE RESTRICT behaviour was confirmed.

The temporary records were rolled back after the related checks.

**Result:** Pass

---

#### TC-10 - Delete a staff member referenced by audit records

**Steps**

1. Use the controlled local transaction established during TC-09.
2. Create a temporary manager record.
3. Create an audit record referencing the temporary manager through changed_by.
4. Attempt to delete only the temporary manager.
5. Observe the database response.
6. Verify that the temporary manager remains.
7. Roll back the transaction after the related checks.

**Expected**

The database rejects deletion of a staff member who is referenced by an existing audit record.

**Actual**

The following temporary records were created:

| Field | Observed Value |
|---|---|
| Employee Number | QA-ST07-DEL02 |
| Staff ID | 1006 |
| Role | manager |
| Audit ID | 5 |
| Audit changed_by | 1006 |

The DELETE operation targeting staff member 1006 was rejected.

MySQL returned error code 1451.

The error identified the fk_audit_changed_by foreign key constraint.

The temporary manager remained present.

The ON DELETE RESTRICT behaviour was confirmed.

The temporary records were rolled back after the related checks.

**Result:** Pass

---

#### TC-11 - Investigate attendance deletion behaviour

**Test Type:** Investigative

**Related Finding:** F-002

**Steps**

1. Use the temporary attendance and audit records created during the controlled deletion tests.
2. Verify that the temporary audit record references the temporary attendance record.
3. Using the local privileged database account, delete only the temporary attendance record.
4. Check whether the associated audit record remains.
5. Record the observed deletion behaviour.
6. Roll back the transaction.
7. Verify that the original database records remain.

**Expected**

The test establishes whether deleting an attendance record causes its associated audit records to be deleted automatically.

The observed behaviour is documented and assessed against the project requirements.

**Actual**

The temporary attendance record had record_id 1007.

The associated temporary audit record had audit_id 5.

The attendance record was successfully deleted using the local privileged database account.

The DELETE operation affected one attendance record.

The following record counts were observed after deletion:

| Temporary Record | Remaining Count |
|---|---:|
| Attendance record 1007 | 0 |
| Associated audit record 5 | 0 |

The database automatically deleted the associated audit record.

The ON DELETE CASCADE behaviour of fk_audit_attendance was confirmed.

The transaction was rolled back successfully.

No original development attendance records were targeted for deletion.

**Result:** Pass - Investigative

**Finding Assessment**

Deleting an attendance record through a sufficiently privileged database account also deletes its associated audit records.

The current project understanding is that managers and administrators are not permitted to permanently delete attendance records.

The restricted application database account does not have DELETE permissions.

However, privileged database operations can still trigger cascading deletion of audit records.

This behaviour is recorded as finding F-002, a potential audit retention risk.

It has not been classified as a confirmed defect because a database-level audit retention requirement has not been established.

---

#### TC-12 - Verify database restoration following relationship testing

**Steps**

1. Roll back the controlled deletion test transaction.
2. Verify the staff record count.
3. Verify the attendance record count.
4. Verify the audit record count.
5. Verify that temporary staff and audit records no longer exist.
6. Inspect the original development records.
7. Confirm that the original relationships remain intact.

**Expected**

Temporary testing records are removed following rollback.

The original development records and relationships remain available.

**Actual**

The transaction was rolled back successfully.

The following final record counts were observed:

| Table | Baseline Count | Final Count | Result |
|---|---:|---:|---|
| staff | 3 | 3 | Match |
| attendance | 5 | 5 | Match |
| audit_logs | 1 | 1 | Match |
| password_reset_tokens | 0 | 0 | Match |

The original staff records remained present:

| Staff ID | Employee Number | Role |
|---|---|---|
| 1 | EMP001 | staff |
| 2 | EMP002 | staff |
| 3 | EMP900 | manager |

All five original attendance records remained present.

The original audit record remained present with the following information:

| Field | Observed Value |
|---|---|
| Audit ID | 1 |
| Attendance Record ID | 2 |
| Changed By | 3 |
| Old Clock Out | 2026-11-30 16:00:00 |
| New Clock Out | 2026-11-30 17:00:00 |
| Reason | Employee forgot to clock out on time |

No temporary staff or audit records remained.

The original development record counts and inspected relationships were preserved.

**Result:** Pass

## Additional Observations

### F-002 - Cascading deletion of audit records

The fk_audit_attendance foreign key uses ON DELETE CASCADE.

This means that deleting an attendance record automatically deletes audit records associated with it.

**Potential Impact**

If an attendance record is permanently deleted through a privileged database operation, its correction history may also be permanently removed.

This could affect historical accountability and audit retention.

**Existing Protection**

The restricted application database account does not have DELETE permissions.

Based on the current project understanding, managers and administrators are not permitted to permanently delete attendance records.

**Current Classification**

Potential audit retention risk.

**Required Follow-up**

Confirm whether audit records must be retained independently of attendance records.

Verify that application functionality does not permit unauthorized permanent deletion of attendance records.

No confirmed defect has been assigned against ST-07.

### Primary key updates

The configured foreign keys successfully cascade primary key updates.

These tests establish database behaviour only.

They do not imply that application functionality should permit users to modify primary keys.

### Privileged database testing

The local privileged account was used specifically to verify referential deletion behaviour that cannot be exercised through the restricted application account.

Only temporary QA records were targeted.

No shared or production database was used.

### Automatic record identifiers

Temporary record insertion and primary key modification may advance AUTO_INCREMENT counters.

Transaction rollback removes temporary records but does not necessarily restore the previous AUTO_INCREMENT counter values.

Identifier gaps are not considered a defect.

### Audit generation

The temporary audit records were inserted directly into the database.

Automatic generation of audit records following attendance corrections was not tested under this subtask.

## Evidence

| Evidence | Observed Result |
|---|---|
| Active database | attendance_db |
| Application database account | attendance_app@127.0.0.1 |
| Foreign key enforcement | Enabled |
| Staff member 1 attendance count | 4 |
| Staff member 2 attendance count | 1 |
| Staff member 3 attendance count | 0 |
| Attendance-to-staff joined records | 5 |
| Original audit records for attendance record 2 | 1 |
| Audit records after temporary insertion | 3 |
| Audit records authored by staff member 3 during testing | 3 |
| Temporary staff primary key update | 4 to 1004 |
| Attendance foreign key cascade | Successful |
| Audit changed_by cascade | Successful |
| Temporary attendance primary key update | 6 to 1006 |
| Audit record_id cascade | Successful |
| Staff deletion with attendance dependency | MySQL error 1451 |
| Staff deletion with audit dependency | MySQL error 1451 |
| Temporary attendance deletion | Successful |
| Associated temporary audit deletion | Successful cascade |
| Final staff count | 3 |
| Final attendance count | 5 |
| Final audit count | 1 |
| Final password_reset_tokens count | 0 |
| Remaining temporary staff records | 0 |
| Remaining temporary audit records | 0 |

### Evidence Sources

- MySQL terminal output.
- Database connection verification queries.
- Foreign key configuration verification.
- Joined SQL query results.
- Temporary INSERT operation results.
- Primary key UPDATE operation results.
- Foreign key cascade verification.
- MySQL referential integrity error responses.
- Controlled DELETE operation results.
- Transaction rollback results.
- Final record count and record inspection results.

The results documented above are reconstructed from the recorded testing session.

No new test execution was performed during documentation recovery.

## Outstanding Verification

The following items remain outside the completed ST-07 database relationship testing scope:

- Application-level attendance correction authorization.
- Automatic audit record generation.
- Application-level prevention of permanent attendance deletion.
- Formal audit retention requirements.
- Staff data isolation through backend endpoints.
- Full application integration testing.
- Production deployment verification.

The potential audit retention risk remains recorded as F-002.

These outstanding items do not invalidate the verified database relationships.

## Overall QA Result

| Metric | Result |
|---|---:|
| Total Test Cases | 12 |
| Passed | 12 |
| Failed | 0 |
| Blocked | 0 |
| Not Run | 0 |
| Test Execution Rate | 100% |
| Test Pass Rate | 100% |
| Confirmed Bugs | 0 |
| Recorded Finding | 1 |

The test case total includes 11 functional verification cases and one investigative case.

### Final Subtask Status: Pass

The relationships between the staff, attendance and audit_logs tables were successfully verified.

The required one-to-many relationships operate correctly.

Joined queries return the expected associated records.

Cascading primary key updates operate as configured.

Staff deletion is restricted when related attendance or audit records exist.

Attendance deletion behaviour was successfully established and documented.

Temporary testing records were removed through transaction rollback.

The original development record counts and inspected relationships were preserved.

The potential audit retention risk has been recorded as F-002 for further requirement clarification and application-level verification.

No confirmed defects were identified directly against ST-07.

The original testing was completed on 2 December 2026.

Documentation was reconstructed on 3 December 2026 using the previously recorded test results.

This reconstruction does not represent a new test execution or regression test against a newer repository revision.
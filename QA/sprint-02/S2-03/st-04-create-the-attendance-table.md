# ST-04 - Create the attendance table

## Information

| Field | Details |
|---|---|
| Ticket ID | S2-03 |
| Subtask ID | ST-04 |
| Subtask | Create the attendance table |
| Assigned Developer | Matthew (pending confirmation) |
| Related Acceptance Criterion | AC-03 |
| Current QA Status | Pass |
| Total Test Cases | 12 |
| Passed | 12 |
| Failed | 0 |
| Blocked | 0 |
| Not Run | 0 |

## Objective

Verify that the attendance table has been created correctly and can store employee attendance records while maintaining the required database constraints and relationships.

Testing includes table structure, required fields, clock-in and clock-out timestamps, open attendance records, timestamp validation and automatic timestamp updates.

## Acceptance Criteria

The following checklist represents the QA verification requirements derived from the subtask.

- [x] The attendance table exists.
- [x] The required columns are present.
- [x] Each attendance record has a unique primary key.
- [x] Each attendance record references a staff member.
- [x] A clock-in timestamp is required.
- [x] A clock-out timestamp can be NULL.
- [x] A clock-out timestamp cannot precede the clock-in timestamp.
- [x] Attendance records can be inserted successfully.
- [x] Overnight attendance records are supported.
- [x] Record creation timestamps are generated automatically.
- [x] Record update timestamps are maintained automatically.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Verify attendance table structure | Required columns, keys, constraints and indexes exist | Pass |
| TC-02 | Insert a valid attendance record | Record is successfully inserted | Pass |
| TC-03 | Verify automatic primary key generation | A unique record ID is generated | Pass |
| TC-04 | Verify automatic creation and update timestamps | Both timestamps are populated automatically | Pass |
| TC-05 | Insert an open attendance record | NULL clock_out is accepted | Pass |
| TC-06 | Insert a record without a clock-in timestamp | Database rejects NULL clock_in | Pass |
| TC-07 | Insert a record without a staff ID | Database rejects NULL staff_id | Pass |
| TC-08 | Insert a clock-out timestamp earlier than clock-in | Database rejects the invalid timestamp order | Pass |
| TC-09 | Insert identical clock-in and clock-out timestamps | Database accepts equal timestamps under the implemented constraint | Pass |
| TC-10 | Insert an overnight attendance record | Attendance spanning two calendar dates is accepted | Pass |
| TC-11 | Update an existing attendance record | updated_at changes while created_at remains unchanged | Pass |
| TC-12 | Investigate multiple open attendance records | Actual database behaviour is established and documented | Pass |

TC-12 is an investigative test. Its Pass result indicates that the database behaviour was successfully established, not that duplicate open attendance records are an approved business behaviour.

## Linked Bugs

No confirmed defects were assigned directly to ST-04.

### Related Findings

| Finding ID | Description | Classification |
|---|---|---|
| F-001 | Database permits multiple open attendance records for the same employee | Backend validation dependency |

## Testing History

### 2 December 2026 - Initial Database Testing

| Field | Details |
|---|---|
| Tester | Team 3 QA |
| QA Branch | QA3 |
| Tested Commit | `7e0d066d4da84604185911a9d3ea6ef641aae3e3` |
| Environment | Academy local development environment |
| Operating System | Windows |
| Terminal | Git Bash UCRT64 |
| Database | attendance_db |
| MySQL Version | 8.0.46 |
| Database Host | 127.0.0.1 |
| Database Port | 3307 |
| Database Account | attendance_app |
| Endpoint | Not applicable - direct database testing |

### Preconditions

- MySQL Server is running locally.
- The attendance_db database has been created.
- The staff, attendance and audit_logs tables exist.
- Development seed data has been imported.
- The restricted application database account is available.
- Foreign key enforcement is enabled.
- Existing staff records are available for attendance testing.
- The attendance table contains five baseline records.
- Temporary write-operation tests use transactions and rollback where applicable.

### Test Execution

#### TC-01 - Verify attendance table structure

**Steps**

1. Connect to the attendance_db database.
2. Inspect the attendance table definition using:

```sql
SHOW CREATE TABLE attendance;
```

3. Verify the required columns.
4. Verify the primary key and foreign key.
5. Verify the timestamp ordering constraint.
6. Verify the attendance indexes.
7. Inspect the active database configuration.

**Expected**

The attendance table exists and contains the required columns, primary key, foreign key, timestamp constraint and indexes.

**Actual**

The attendance table exists and uses the InnoDB storage engine.

The following columns were confirmed:

| Column | Data Type | Nullable | Default / Behaviour |
|---|---|---|---|
| record_id | INT UNSIGNED | No | AUTO_INCREMENT |
| staff_id | INT UNSIGNED | No | Required |
| clock_in | DATETIME | No | Required |
| clock_out | DATETIME | Yes | NULL |
| created_at | DATETIME | No | CURRENT_TIMESTAMP |
| updated_at | DATETIME | No | CURRENT_TIMESTAMP, automatically updated |

The following keys and constraints were confirmed:

- PRIMARY KEY on record_id.
- fk_attendance_staff referencing staff.staff_id.
- ON DELETE RESTRICT.
- ON UPDATE CASCADE.
- chk_attendance_clock_order.

The timestamp ordering constraint permits a NULL clock_out or a clock_out greater than or equal to clock_in.

The following indexes were confirmed:

- idx_attendance_staff_clockin on staff_id and clock_in.
- idx_attendance_staff_clockout on staff_id and clock_out.

Foreign key enforcement was enabled.

Strict SQL mode was active.

The MySQL session timezone was reported as SYSTEM during this test.

The baseline attendance record count was five.

**Result:** Pass

---

#### TC-02 - Insert a valid attendance record

**Steps**

1. Start a database transaction.
2. Insert an attendance record for existing staff member 2.
3. Set clock_in to 2026-12-02 08:00:00.
4. Set clock_out to 2026-12-02 16:00:00.
5. Retrieve the inserted record.
6. Verify the stored values.
7. Roll back the transaction after the related verification checks.

**Expected**

The database accepts the valid attendance record and stores the supplied staff ID and timestamps correctly.

**Actual**

The attendance record was successfully inserted.

| Field | Observed Value |
|---|---|
| record_id | 6 |
| staff_id | 2 |
| clock_in | 2026-12-02 08:00:00 |
| clock_out | 2026-12-02 16:00:00 |

The difference between clock-in and clock-out was eight hours.

The temporary record was rolled back after verification.

**Result:** Pass

---

#### TC-03 - Verify automatic primary key generation

**Steps**

1. Insert a valid attendance record without supplying record_id.
2. Retrieve the generated record ID.
3. Verify that the record has a valid primary key.
4. Roll back the temporary test record.

**Expected**

The database automatically generates a unique record_id.

**Actual**

The valid attendance record created during TC-02 received record_id 6 without a manually supplied primary key.

The primary key was generated through the AUTO_INCREMENT configuration.

The temporary record was rolled back.

**Result:** Pass

---

#### TC-04 - Verify automatic creation and update timestamps

**Steps**

1. Insert a valid attendance record without supplying created_at or updated_at.
2. Retrieve the inserted record.
3. Inspect both timestamp columns.
4. Roll back the temporary record.

**Expected**

The database automatically populates created_at and updated_at.

**Actual**

The attendance record created during TC-02 contained automatically generated timestamps.

| Field | Observed Value |
|---|---|
| created_at | 2026-12-02 15:39:53 |
| updated_at | 2026-12-02 15:39:53 |

Both timestamp fields were populated without being supplied in the INSERT operation.

The temporary record was rolled back.

**Result:** Pass

---

#### TC-05 - Insert an open attendance record

**Steps**

1. Start a database transaction.
2. Insert an attendance record for staff member 2.
3. Supply a valid clock-in timestamp.
4. Set clock_out to NULL.
5. Retrieve the inserted record.
6. Verify that the record represents an open attendance entry.
7. Roll back the transaction.

**Expected**

The database accepts an attendance record without a clock-out timestamp.

**Actual**

The database successfully inserted the following record:

| Field | Observed Value |
|---|---|
| record_id | 7 |
| staff_id | 2 |
| clock_in | 2026-12-02 09:00:00 |
| clock_out | NULL |

The record was successfully stored as an open attendance entry.

The temporary record was rolled back.

**Result:** Pass

---

#### TC-06 - Insert a record without a clock-in timestamp

**Steps**

1. Attempt to insert an attendance record for an existing staff member.
2. Explicitly supply NULL for clock_in.
3. Observe the database response.

**Expected**

The database rejects the record because clock_in is required.

**Actual**

The database rejected the INSERT operation.

MySQL returned error code 1048, indicating that the clock_in column cannot be NULL.

No invalid attendance record was successfully inserted.

**Result:** Pass

---

#### TC-07 - Insert a record without a staff ID

**Steps**

1. Attempt to insert an attendance record.
2. Explicitly supply NULL for staff_id.
3. Supply a valid clock-in timestamp.
4. Observe the database response.

**Expected**

The database rejects the record because staff_id is required.

**Actual**

The database rejected the INSERT operation.

MySQL returned error code 1048, indicating that the staff_id column cannot be NULL.

No invalid attendance record was successfully inserted.

**Result:** Pass

---

#### TC-08 - Insert a clock-out timestamp earlier than clock-in

**Steps**

1. Attempt to insert an attendance record for an existing staff member.
2. Supply a valid clock-in timestamp.
3. Supply a clock-out timestamp one second earlier than clock_in.
4. Observe the database response.

**Expected**

The database rejects the attendance record because an employee cannot clock out before the recorded clock-in time.

**Actual**

The database rejected the INSERT operation.

MySQL returned error code 3819, indicating a violation of the chk_attendance_clock_order check constraint.

The invalid attendance record was not inserted.

**Result:** Pass

---

#### TC-09 - Insert identical clock-in and clock-out timestamps

**Steps**

1. Start a database transaction.
2. Insert an attendance record with clock_in and clock_out set to the same timestamp.
3. Retrieve the inserted record.
4. Verify the timestamp values and calculated difference.
5. Roll back the transaction.

**Expected**

The database accepts identical clock-in and clock-out timestamps because the implemented check constraint permits clock_out to be greater than or equal to clock_in.

**Actual**

The database successfully inserted attendance record 8.

| Field | Observed Value |
|---|---|
| record_id | 8 |
| clock_in | 2026-12-02 08:00:00 |
| clock_out | 2026-12-02 08:00:00 |
| Duration | 0 hours |

The database accepted the equal timestamps.

The temporary record was rolled back.

**Result:** Pass

**Note**

This result confirms the behaviour of the implemented database constraint.

Whether zero-duration attendance records should be accepted by the application has not been formally confirmed as a business requirement.

---

#### TC-10 - Insert an overnight attendance record

**Steps**

1. Start a database transaction.
2. Insert an attendance record with clock-in occurring on one calendar date.
3. Set clock-out to the following calendar date.
4. Retrieve the inserted record.
5. Verify that the timestamps are stored correctly.
6. Verify the difference between the timestamps.
7. Roll back the transaction.

**Expected**

The database accepts an attendance record that spans two calendar dates, provided clock_out occurs after clock_in.

**Actual**

The database successfully inserted attendance record 9.

| Field | Observed Value |
|---|---|
| record_id | 9 |
| clock_in | 2026-12-01 22:00:00 |
| clock_out | 2026-12-02 06:00:00 |
| Duration | 8 hours |

The overnight attendance record was accepted.

The temporary record was rolled back.

**Result:** Pass

**Note**

This test verifies database storage and timestamp ordering only.

It does not verify how the application distributes overnight attendance hours between days or weeks.

---

#### TC-11 - Update an existing attendance record

**Steps**

1. Start a database transaction.
2. Insert an open attendance record for staff member 2.
3. Retrieve the original created_at and updated_at timestamps.
4. Wait approximately two seconds.
5. Update clock_out to complete the attendance record.
6. Retrieve the updated record.
7. Compare the original and updated timestamps.
8. Roll back the transaction.

**Expected**

The database updates the clock-out timestamp successfully.

The updated_at timestamp advances automatically while created_at remains unchanged.

**Actual**

Attendance record 10 was successfully created as an open attendance entry.

The original clock-in timestamp was 2026-12-02 09:00:00.

The record was subsequently updated with a clock-out timestamp of 2026-12-02 17:00:00.

The following timestamp values were observed:

| Field | Before Update | After Update |
|---|---|---|
| created_at | 2026-12-02 15:44:26 | 2026-12-02 15:44:26 |
| updated_at | 2026-12-02 15:44:26 | 2026-12-02 15:44:28 |

The created_at timestamp remained unchanged.

The updated_at timestamp advanced by two seconds.

The clock-out update was successful.

The temporary record was rolled back.

**Result:** Pass

---

#### TC-12 - Investigate multiple open attendance records

**Test Type:** Investigative

**Related Finding:** F-001

**Steps**

1. Identify a staff member with an existing open attendance record.
2. Verify the existing open attendance record count.
3. Start a database transaction.
4. Attempt to insert another open attendance record for the same staff member.
5. Retrieve the open attendance records for that staff member.
6. Observe whether the database prevents duplicate open attendance entries.
7. Roll back the transaction.
8. Verify that the original record count has been restored.

**Expected**

The test establishes whether the database independently prevents multiple open attendance records for the same staff member.

Any observed behaviour is documented and assessed against the assigned validation responsibilities.

**Actual**

Staff member 1 already had an open attendance record with record_id 4.

A second open attendance record was successfully inserted for the same staff member.

| Field | Observed Value |
|---|---|
| Temporary record_id | 11 |
| staff_id | 1 |
| clock_in | 2026-12-02 10:00:00 |
| clock_out | NULL |

The number of open attendance records for staff member 1 increased from one to two.

The database did not reject the second open attendance record.

The transaction was rolled back successfully.

Following rollback:

- Staff member 1 had one open attendance record.
- The total attendance record count returned to five.

The behaviour was recorded as finding F-001.

**Result:** Pass - Investigative

**Finding Assessment**

The attendance table does not independently enforce a maximum of one open attendance record per employee.

Based on the current project understanding, preventing duplicate clock-ins is the responsibility of the PHP backend.

The finding is therefore recorded as a backend validation dependency rather than a confirmed defect against this database subtask.

The application-level prevention mechanism must be verified under the relevant clock-in functionality ticket.

## Additional Observations

### F-001 - Multiple open attendance records

The attendance table permits more than one record with clock_out set to NULL for the same staff member.

**Potential Impact**

If the backend does not prevent duplicate clock-ins, an employee could have multiple active attendance records.

This could cause incorrect attendance status, ambiguous clock-out behaviour or inaccurate attendance calculations.

**Current Classification**

Backend validation dependency.

**Required Follow-up**

Verify that the clock-in functionality rejects a second clock-in when the employee already has an open attendance record.

No confirmed database defect has been assigned because database-level enforcement has not been established as a requirement of this subtask.

### Zero-duration attendance records

The database accepts identical clock-in and clock-out timestamps.

This is consistent with the implemented check constraint.

Whether the application should permit zero-duration attendance records remains a business rule question.

### Overnight attendance

The database correctly stores attendance records spanning two calendar dates.

The calculation and allocation of overnight attendance hours must be verified under the relevant backend functionality tickets.

### Automatic record identifiers

Temporary INSERT operations may advance the AUTO_INCREMENT counter even when the transaction is rolled back.

Gaps in generated identifiers are not considered a defect.

### Timezone verification

The database session reported SYSTEM during the direct SQL testing.

The application-specific Africa/Johannesburg timezone configuration is assessed separately under ST-10.

## Evidence

The following evidence was recorded during testing on 2 December 2026:

| Evidence | Observed Result |
|---|---|
| Attendance table definition | Required columns, keys, indexes and constraint confirmed |
| Baseline attendance count | 5 |
| Valid attendance insertion | record_id 6 |
| Automatically generated timestamps | 2026-12-02 15:39:53 |
| Open attendance insertion | record_id 7 |
| NULL clock_in rejection | MySQL error 1048 |
| NULL staff_id rejection | MySQL error 1048 |
| Invalid timestamp ordering rejection | MySQL error 3819 |
| Equal timestamp insertion | record_id 8, zero-hour duration |
| Overnight attendance insertion | record_id 9, eight-hour duration |
| Attendance update | record_id 10 |
| Original created_at | 2026-12-02 15:44:26 |
| Updated created_at | 2026-12-02 15:44:26 |
| Original updated_at | 2026-12-02 15:44:26 |
| Updated updated_at | 2026-12-02 15:44:28 |
| Second open attendance insertion | record_id 11 |
| Open attendance count during investigative test | 2 |
| Open attendance count following rollback | 1 |
| Final attendance record count | 5 |

### Evidence Sources

- MySQL terminal output.
- Attendance table metadata.
- INSERT operation results.
- Database constraint error responses.
- Retrieved attendance records.
- Timestamp comparisons.
- Transaction rollback results.
- Record count verification.

The results documented above are reconstructed from the recorded testing session.

No new test execution was performed during documentation recovery.

## Outstanding Verification

The following items require verification outside the completed ST-04 database testing scope:

- Backend prevention of duplicate clock-ins.
- Application handling of zero-duration attendance records, if required.
- Application calculation of overnight attendance hours.
- Staff authentication and authorization.
- Attendance endpoint functionality.
- Application-wide timestamp consistency.
- Full integration testing.
- Production deployment verification.

These outstanding items do not invalidate the completed database table verification.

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

The attendance table was successfully verified against the tested database requirements.

The required columns, primary key, foreign key, indexes and timestamp ordering constraint are present.

Valid attendance records can be inserted and updated successfully.

Invalid NULL values and invalid timestamp ordering are rejected.

Open and overnight attendance records are supported.

Automatic record creation and update timestamps operate as expected.

The duplicate open attendance behaviour has been documented as F-001 and requires backend validation testing under the relevant functionality ticket.

No confirmed defects were identified directly against ST-04.

The original testing was completed on 2 December 2026.

Documentation was reconstructed on 3 December 2026 using the previously recorded test results.

This reconstruction does not represent a new test execution or regression test against a newer repository revision.
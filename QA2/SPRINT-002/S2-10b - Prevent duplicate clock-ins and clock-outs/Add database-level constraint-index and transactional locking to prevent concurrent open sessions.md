# ST-01 - Add Database-Level Constraint/Index and Transactional Locking to Prevent Concurrent Open Sessions

## Information

- **Ticket ID:** S2-10b
- **Subtask:** Add Database-Level Constraint/Index and Transactional Locking to Prevent Concurrent Open Sessions
- **Assigned developer:** Nuriyah Davids
- **Tester:** Saajidah
- **Current QA status:** Not Passed (Pending Application and Verification)

## Objective
- Prevent an employee from having multiple active/open clock-in sessions by enforcing database-level constraints and transactional locking.
- Ensure simultaneous clock-in requests for the same employee cannot create duplicate open attendance records.

## Acceptance Criteria
- [x] A database-level constraint or suitable index prevents multiple active/open attendance sessions for the same employee.
- [x] The database migration or schema change is implemented correctly.
- [x] Transactional locking or an equivalent concurrency-control mechanism protects simultaneous attendance requests.
- [x] Only one concurrent clock-in request for the same employee can successfully create an active session.
- [x] A second request attempting to create another active session is rejected without creating a duplicate record.
- [ ] Existing attendance records are not incorrectly modified or deleted by the new constraint or migration.
- [ ] The database remains consistent after a transaction succeeds or fails.
- [x] The implementation is compatible with the project's actual MySQL database version and storage engine.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the database migration or schema changes | The required database constraint/index is correctly defined to prevent multiple open sessions for the same employee | Passed |
| TC-02 | Attempt to create a second open attendance session for an employee who already has one | The database rejects the duplicate operation and preserves the existing active session | Passed |
| TC-03 | Attempt to create an open attendance session for a different employee | The database allows the valid session without affecting another employee's attendance record | Passed |
| TC-04 | Attempt to create a new open session after the employee's previous session has been closed | The database allows a new valid session, provided the implementation supports this attendance workflow | Passed |
| TC-05 | Submit two clock-in requests for the same employee simultaneously | Only one request successfully creates an open attendance session; the other is safely rejected or handled as a conflict | Passed |
| TC-06 | Review transaction and locking behaviour during simultaneous requests | Concurrent operations are safely controlled and cannot create duplicate open sessions | Passed |
| TC-07 | Simulate a transaction failure during an attendance operation | The transaction is rolled back appropriately and no partial or inconsistent attendance record is left behind | Not Run |
| TC-08 | Review existing attendance records after applying the migration or constraint | Existing valid records remain intact and no unintended records are removed or changed | Not Run |

## Linked Bugs
- None recorded. Add a bug reference if testing identifies an issue.

## Testing History

### 2026-12-02 - Database constraint and concurrency review
- Tester: Saajidah.
- Test case ID: TC-01 to TC-08.
- Branch: `backend2-feature/s2-10b-error-handling`.
- Commit SHA / Figma version: Not recorded.
- Environment: Windows, PHP 8.2.12, MariaDB 10.4.32, InnoDB; migration/concurrency run on a disposable database.
- Preconditions: Attendance database and relevant clock-in functionality are available. The database migration, constraint/index and transaction-handling implementation have been provided for review and testing.

#### Steps to Reproduce
1. Open MySQL Workbench and connect to the project's attendance database.
2. Locate the attendance table used to store clock-in and clock-out records.
3. Review the database migration or schema changes supplied by the developer.
4. Check how the implementation identifies an active/open attendance session.
5. Inspect the constraint or index intended to prevent more than one active session for the same employee.
6. Verify that the constraint or index is compatible with the project's MySQL version and database engine.
7. Using an approved test account, create or identify an employee with an existing open attendance session.
8. Attempt to create another open session for that same employee through the approved test method.
9. Check whether the database rejects the duplicate operation and preserves the original active session.
10. Repeat the test using a different employee to verify that separate employees can have their own active sessions.
11. Close an employee's existing session and verify whether a new valid session can subsequently be created.
12. Review the backend transaction and locking implementation.
13. Using an approved concurrent-testing method, submit two clock-in requests for the same employee as close together as possible.
14. Inspect the API responses and database records to confirm that only one open session was created.
15. Simulate a transaction failure using an approved test method and check whether the operation is rolled back correctly.
16. Inspect the attendance records after testing to confirm that no duplicate or inconsistent open sessions were persisted.
17. Record the results and attach relevant database, API or test output evidence.

#### Expected Result
- The database constraint or index prevents multiple active/open attendance sessions for the same employee.
- A duplicate attempt is rejected without creating another open record.
- Different employees can have separate active sessions.
- A new valid session can be created after the previous session has been closed, where supported by the system's rules.
- Concurrent clock-in requests are safely controlled through database constraints, transactional locking or an appropriate combination of both.
- Only one concurrent request successfully creates an open session.
- Failed transactions do not leave partial or inconsistent attendance records.
- Existing valid attendance records remain intact after the database changes.

#### Actual Result
- The `s2-10b_one_open_session_per_user.sql` migration applied successfully to a disposable database on MariaDB 10.4.32/InnoDB.
- `php tests/concurrency_test.php 2 8` ran against a disposable database: all 14 checks passed.
- Eight simultaneous clock-ins produced one recorded session and seven `ALREADY_CLOCKED_IN` results.
- Eight simultaneous clock-outs produced one `CLOCK_OUT_RECORDED` and seven `NO_ACTIVE_SESSION` results.
- Additional disposable-database checks passed for two different employees having separate open sessions and for opening a new session after clock-out.
- The configured `attendance_db` still lacks `open_staff_id` and `uq_attendance_one_open_session`; no duplicate active employees were found during inspection. The migration was not applied to that database.
- Transaction-failure rollback and preservation of pre-existing records were not tested.

#### Result
Not Passed - isolated implementation checks passed, but the configured application database is still missing the migration and two acceptance scenarios remain unverified.

#### Bug Reference
- To be recorded if an issue is identified.

#### Evidence
- Migration: `../../../database/s2-10b_one_open_session_per_user.sql`.
- Concurrency test: `../../../tests/concurrency_test.php` - 14 checks passed on a disposable database.
- MySQL/MariaDB compatibility verified on MariaDB 10.4.32 with InnoDB.
- Transaction rollback and pre-existing-record preservation evidence: not collected.

#### Notes
- **Database constraint/index:** A database-level rule or structure that helps prevent invalid or duplicate records from being stored.
- **Open session:** An attendance record where the employee has clocked in but has not yet clocked out.
- **Transactional locking:** A mechanism that controls access to database records while a transaction is being processed, helping prevent conflicting simultaneous operations.
- The implementation uses a generated column and unique index to enforce one open session per employee. This provides database-level concurrency protection without explicit transaction-level locking in the model.
- A successful database constraint review does not automatically prove that concurrency protection works. Simultaneous requests must also be tested.
- MySQL does not support every database's partial unique-index syntax. Verify that the developer's chosen constraint or index approach is compatible with the actual MySQL version and schema.
- Do not assume table names, column names, index definitions or transaction commands. Verify them against the project's implementation.
- Do not manually alter production attendance records to perform duplicate tests. Use an approved local or staging test environment.
- This subtask focuses on database-level duplicate prevention and concurrency control. API validation and structured conflict responses are covered by the other backend subtasks.
- The configured application database has not had the S2-10B migration applied. Do not run concurrency tests against it using the current script; use a disposable database or dedicated test employee.
- Do not mark the subtask as fully Passed until the configured database is migrated and transaction-failure/pre-existing-record checks are completed.
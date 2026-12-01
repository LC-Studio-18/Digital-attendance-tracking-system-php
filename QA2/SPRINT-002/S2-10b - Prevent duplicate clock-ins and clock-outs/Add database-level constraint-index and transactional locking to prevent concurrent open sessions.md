# ST-01 - Add Database-Level Constraint/Index and Transactional Locking to Prevent Concurrent Open Sessions

## Information
  
- **Ticket ID:** S2-10b
- **Subtask:** Add Database-Level Constraint/Index and Transactional Locking to Prevent Concurrent Open Sessions
- **Assigned developer:** Ishma-iel Gray
- **Tester:** Saajidah
- **Current QA status:** Not Started

## Objective
- Prevent an employee from having multiple active/open clock-in sessions by enforcing database-level constraints and transactional locking.
- Ensure simultaneous clock-in requests for the same employee cannot create duplicate open attendance records.

## Acceptance Criteria
- [ ] A database-level constraint or suitable index prevents multiple active/open attendance sessions for the same employee.
- [ ] The database migration or schema change is implemented correctly.
- [ ] Transactional locking or an equivalent concurrency-control mechanism protects simultaneous attendance requests.
- [ ] Only one concurrent clock-in request for the same employee can successfully create an active session.
- [ ] A second request attempting to create another active session is rejected without creating a duplicate record.
- [ ] Existing attendance records are not incorrectly modified or deleted by the new constraint or migration.
- [ ] The database remains consistent after a transaction succeeds or fails.
- [ ] The implementation is compatible with the project's actual MySQL database version and storage engine.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the database migration or schema changes | The required database constraint/index is correctly defined to prevent multiple open sessions for the same employee | Not Run |
| TC-02 | Attempt to create a second open attendance session for an employee who already has one | The database rejects the duplicate operation and preserves the existing active session | Not Run |
| TC-03 | Attempt to create an open attendance session for a different employee | The database allows the valid session without affecting another employee's attendance record | Not Run |
| TC-04 | Attempt to create a new open session after the employee's previous session has been closed | The database allows a new valid session, provided the implementation supports this attendance workflow | Not Run |
| TC-05 | Submit two clock-in requests for the same employee simultaneously | Only one request successfully creates an open attendance session; the other is safely rejected or handled as a conflict | Not Run |
| TC-06 | Review transaction and locking behaviour during simultaneous requests | Concurrent operations are safely controlled and cannot create duplicate open sessions | Not Run |
| TC-07 | Simulate a transaction failure during an attendance operation | The transaction is rolled back appropriately and no partial or inconsistent attendance record is left behind | Not Run |
| TC-08 | Review existing attendance records after applying the migration or constraint | Existing valid records remain intact and no unintended records are removed or changed | Not Run |

## Linked Bugs
- None recorded. Add a bug reference if testing identifies an issue.

## Testing History

### [Date] - Database constraint and concurrency review
- Tester: [Your name].
- Test case ID: TC-01 to TC-08.
- Branch: [Developer branch].
- Commit SHA / Figma version: [Commit SHA or migration version].
- Environment: [Operating system, PHP version, MySQL version, database name and local/staging environment].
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
- To be recorded after reviewing and testing the implementation.

#### Result
Not Run

#### Bug Reference
- To be recorded if an issue is identified.

#### Evidence
- Screenshot or output showing the database constraint/index definition.
- Database migration file or schema-change reference.
- Evidence showing that a duplicate open-session operation is rejected.
- Database query results showing that only one open session exists for the employee.
- API responses from simultaneous clock-in requests.
- Evidence of transaction rollback or failure handling.
- Automated test output covering concurrent requests.

#### Notes
- **Database constraint/index:** A database-level rule or structure that helps prevent invalid or duplicate records from being stored.
- **Open session:** An attendance record where the employee has clocked in but has not yet clocked out.
- **Transactional locking:** A mechanism that controls access to database records while a transaction is being processed, helping prevent conflicting simultaneous operations.
- A successful database constraint review does not automatically prove that concurrency protection works. Simultaneous requests must also be tested.
- MySQL does not support every database's partial unique-index syntax. Verify that the developer's chosen constraint or index approach is compatible with the actual MySQL version and schema.
- Do not assume table names, column names, index definitions or transaction commands. Verify them against the project's implementation.
- Do not manually alter production attendance records to perform duplicate tests. Use an approved local or staging test environment.
- This subtask focuses on database-level duplicate prevention and concurrency control. API validation and structured conflict responses are covered by the other backend subtasks.
- Do not mark the subtask as Pass until both the database protection and simultaneous-request behaviour have been verified.
# ST-01 – Update Data Layer/Repository Methods to Close Active Clock-in Sessions

## Information

- **Ticket ID:** S2-09B
- **Subtask:** Update Data Layer/Repository Methods to Close Active Clock-in Sessions
- **Assigned developer:** [Developer's name]
- **Tester:** [Your name]
- **Current QA status:** Not Started

## Objective

Verify that the backend data layer or repository methods have been implemented or updated to retrieve an employee's active clock-in record and close that record when the employee clocks out.

The repository should correctly identify the relevant active attendance record, update it with the clock-out timestamp and save the changes to the database.

The update must be associated with the correct employee and must not accidentally modify another employee's attendance record or an already-closed session.

## Acceptance Criteria

- [ ] Repository or data-layer methods for retrieving an active clock-in session exist.
- [ ] The methods correctly identify an employee's active attendance record.
- [ ] The repository can update an active attendance record with a clock-out timestamp.
- [ ] The update is applied to the correct employee's attendance record.
- [ ] The active session is correctly marked as closed according to the database design.
- [ ] The updated attendance record is successfully persisted in the database.
- [ ] The original clock-in timestamp remains unchanged.
- [ ] The session duration can be calculated or stored as required by the agreed data model.
- [ ] An employee's unrelated attendance records are not modified.
- [ ] Already-closed sessions are not incorrectly updated again.
- [ ] Database errors are handled appropriately.
- [ ] Existing attendance data remains intact after the update.

## Test Cases

| Test Case ID | Test Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-01 | Review the repository or data-layer implementation. | Relevant methods for retrieving and closing active clock-in sessions exist. | [To be completed] | Not Started |
| TC-02 | Check whether the repository can retrieve an employee's active clock-in record. | The correct active attendance record is returned for the employee. | [To be completed] | Not Started |
| TC-03 | Check the repository behaviour when an employee has no active clock-in record. | No incorrect or unrelated attendance record is returned or updated. | [To be completed] | Not Started |
| TC-04 | Test closing an employee's active clock-in session. | The correct attendance record is updated with a clock-out timestamp. | [To be completed] | Not Started |
| TC-05 | Verify the employee association during the update. | Only the intended employee's attendance record is updated. | [To be completed] | Not Started |
| TC-06 | Check whether the original clock-in timestamp is preserved. | The existing clock-in timestamp remains unchanged. | [To be completed] | Not Started |
| TC-07 | Check whether the session is marked as closed. | The attendance record no longer represents an active clock-in session. | [To be completed] | Not Started |
| TC-08 | Check whether the updated record is saved in the database. | The clock-out information remains stored when the database record is retrieved again. | [To be completed] | Not Started |
| TC-09 | Check the session duration calculation or stored duration, if included in this repository method. | The duration is calculated or stored according to the agreed data model. | [To be completed] | Not Started |
| TC-10 | Attempt to close an attendance record that has already been closed. | The repository does not incorrectly overwrite or modify the closed session. | [To be completed] | Not Started |
| TC-11 | Check whether other attendance records belonging to the employee remain unchanged. | Only the intended active session is updated. | [To be completed] | Not Started |
| TC-12 | Review how database update failures are handled. | Database errors are handled without reporting a successful update when the operation fails. | [To be completed] | Not Started |

## Linked Bugs

| Bug ID | Description | Severity | Status |
|---|---|---|---|
| [Bug ID] | [Describe any issue found with retrieving, updating or saving attendance records.] | [Low/Medium/High/Critical] | [Open/In Progress/Resolved] |

## Testing History

### Test Run 1

- **Date:** [Date]
- **Tester:** [Your name]
- **Environment:** [Local/Staging]
- **Database:** [Database name]
- **Testing Type:** Data Layer / Repository Testing
- **Test Cases Executed:** [TC numbers]
- **Overall Result:** Not Run

**Steps to Reproduce / Testing Steps:**

1. Open the backend project in VS Code.
2. Locate the attendance repository or relevant data-layer files.
3. Review the methods responsible for retrieving active clock-in records.
4. Review the methods responsible for updating attendance records during clock-out.
5. Identify how the repository determines which employee's record should be updated.
6. Check whether the update includes the clock-out timestamp and any required session duration fields.
7. Open MySQL Workbench and connect to the project's database.
8. Locate the attendance table using the actual table name defined in the project.
9. Identify a suitable test employee with an active clock-in record.
10. Execute the repository test or controlled backend test that closes the active session.
11. Inspect the attendance record in MySQL Workbench to confirm that the correct record was updated.
12. Check that the original clock-in timestamp remains unchanged.
13. Check that unrelated attendance records have not been modified.
14. Retrieve the updated record again to confirm that the changes were persisted.
15. Record any errors or unexpected database changes.

**Expected Result:**

- The correct active clock-in record is retrieved.
- The repository updates the correct employee's attendance record.
- The clock-out timestamp is saved.
- The original clock-in timestamp remains unchanged.
- The session is no longer considered active.
- The updated record is successfully persisted.
- Unrelated attendance records remain unchanged.
- Failed database updates are not incorrectly reported as successful.

**Actual Result:**

[Record what happened during testing. Include the repository behaviour, database changes, timestamps and any issues found.]

**Result:** Not Run

**Bug Reference:** [Enter bug ID if applicable]

**Evidence:**

- [Screenshot of the relevant repository methods]
- [Screenshot of the attendance table before the update]
- [Screenshot of the attendance table after the update]
- [Screenshot showing the updated clock-out timestamp]
- [Screenshot showing that the clock-in timestamp remains unchanged]
- [Screenshot of relevant test execution results]

## Notes

- The data layer or repository is responsible for communicating with the database and retrieving or updating stored information.
- An active clock-in session is an attendance record that has a clock-in time but has not yet been closed with a clock-out time, according to the project's data model.
- Verify the actual table and column names used in the project. Do not assume they follow a particular naming convention.
- The employee association must be checked carefully to prevent one employee's attendance record from being updated incorrectly.
- The original clock-in timestamp must not be overwritten when recording the clock-out time.
- A successful response from a repository method should only be reported when the database update actually succeeds.
- The repository update should not modify unrelated attendance records.
- Duration calculation should be checked against the agreed data model and implementation requirements.
- Do not assume duplicate-request protection is fully implemented in this subtask. Broader duplicate and concurrency rules are addressed elsewhere in the backend ticket.
- If the database table or connection is not ready because a dependency is incomplete, record the issue as a blocker rather than marking the affected tests as passed.
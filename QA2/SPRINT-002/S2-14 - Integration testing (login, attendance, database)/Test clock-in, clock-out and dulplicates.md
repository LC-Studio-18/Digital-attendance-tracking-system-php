# ST-04 - Test Clock-in, Clock-out and Duplicates

## Information
- Ticket ID: Not provided
- Assigned developer: Saajidah
- Current QA status: Pending integration and test execution

## Objective
Verify that manual clock-in and clock-out actions work correctly, that attendance records are accurately created and updated, and that duplicate submissions are prevented.

## Acceptance Criteria
- [ ] A manual clock-in creates exactly one attendance record.
- [ ] The attendance record is associated with the correct employee.
- [ ] The clock-in timestamp is recorded correctly in SAST.
- [ ] The entry method is recorded correctly.
- [ ] Clock-out closes the employee's existing open attendance record.
- [ ] The attendance duration is calculated correctly.
- [ ] Attempting to clock out without an active clock-in displays a clear message.
- [ ] A second clock-in while the employee is already clocked in is rejected.
- [ ] Double-tapping the clock-in button does not create duplicate attendance records.
- [ ] Duplicate submissions are rejected and only one attendance record is created.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Manually clock in using an active staff account. | Exactly one attendance record is created for the correct employee, with the correct SAST timestamp and entry method. | Pending |
| TC-02 | Verify the clock-in record in the database. | The database contains one matching record with the correct employee association and clock-in details. | Pending |
| TC-03 | Manually clock out after successfully clocking in. | The existing attendance record is updated with a clock-out timestamp. | Pending |
| TC-04 | Verify the attendance duration after clock-out. | The recorded duration accurately reflects the time between clock-in and clock-out. | Pending |
| TC-05 | Attempt to clock out without first clocking in. | The system displays a clear message and does not create an incorrect attendance record. | Pending |
| TC-06 | Attempt to clock in again while already clocked in. | The duplicate clock-in is rejected and no additional attendance record is created. | Pending |
| TC-07 | Double-tap the clock-in button. | Only one clock-in request is processed and one attendance record is created. | Pending |
| TC-08 | Verify the database after a duplicate clock-in attempt. | No duplicate attendance record exists for the employee. | Pending |
| TC-09 | Repeat clock-in and clock-out actions using separate staff accounts. | Each attendance action is associated with the correct employee and does not affect another employee's record. | Pending |

## Linked Bugs
- Pending

## Testing History

### 08 December 2026 - Test case preparation
- Tester: Saajidah
- Test case ID: TC-01 to TC-09
- Branch: Pending integration into develop
- Commit SHA / Figma version: Not provided
- Environment: Windows / XAMPP / MySQL / Browser / phpMyAdmin
- Preconditions:
  - An active staff test account must be available.
  - All teams must integrate their work into the develop branch.
  - The application and database must be available for testing.

#### Steps to Reproduce
1. Log in using an active staff test account.
2. Navigate to the clock-in page.
3. Perform a manual clock-in and verify the attendance record in the database.
4. Attempt another clock-in while already clocked in.
5. Double-tap the clock-in button and check for duplicate records.
6. Navigate to the clock-out page and perform a clock-out.
7. Verify the clock-out timestamp and attendance duration in the database.
8. Attempt to clock out without an active clock-in.
9. Repeat relevant attendance actions using a second staff account to verify employee association.

#### Expected Result
Manual clock-in and clock-out actions should create and update the correct attendance records. The system should prevent duplicate submissions, calculate attendance duration correctly and display a clear message when clock-out is attempted without an active session.

#### Actual Result
Test cases have been prepared. Execution and database verification are pending integration of all teams' work into develop.

#### Result
Pending

#### Bug Reference
Pending

#### Evidence
Pending

#### Notes
- Verify attendance records directly in phpMyAdmin after each relevant test.
- Compare the application's displayed results with the database records.
- Do not mark test cases as passed until testing has been completed.
- Record unexpected behaviour as a bug with reproduction steps and supporting evidence.
# ST-01 - Update Data Layer/Repository Methods to Close Active Clock-in Sessions

## Information
- Ticket ID: S2-09B
- Subtask: Update data layer/repository methods to close active clock-in sessions
- Assigned developer: Yaghya Abdul
- Tester: Saajidah
- Current QA status: Not Passed

## Objective
- Ensure the data layer/repository methods correctly locate and close an employee's active clock-in session by updating the clock-out timestamp and calculating and persisting the total session duration.

## Acceptance Criteria
- [x] The repository can identify the correct active clock-in session for the authenticated employee.
- [x] The active attendance record is updated with the clock-out timestamp.
- [x] The total session duration is calculated and persisted correctly.
- [x] The correct attendance record is updated without changing unrelated employee records. (TC-04 Not Passed; requires investigation.)
- [x] An attempt to close a session when no active clock-in record exists is handled safely.
- [x] Database errors are handled without leaving attendance records in an inconsistent state. (Error response is covered; consistency still requires verification.)

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the repository method responsible for locating an employee's active clock-in session. | The method identifies the correct active session belonging to the employee. | Passed |
| TC-02 | Verify that the repository updates an active session with a clock-out timestamp. | The clock-out timestamp is saved against the correct attendance record. | Passed |
| TC-03 | Verify that the total session duration is calculated and persisted when a session is closed. | The stored duration accurately reflects the difference between the clock-in and clock-out timestamps. | Passed |
| TC-04 | Verify that closing one employee's session does not update another employee's attendance record. | Only the intended employee's active session is updated. | Not Passed |
| TC-05 | Verify the repository behaviour when an employee has no active clock-in session. | The method handles the missing active session safely and does not create an incorrect attendance update. | Passed (Code Review) |
| TC-06 | Review how database errors are handled during the session update. | Failed updates are handled safely and do not leave partially updated attendance data. | Partial |
| TC-07 | Review the database record after a successful clock-out operation. | The correct record contains the clock-out timestamp and calculated session duration. | Passed (Test Code Review) |

## Linked Bugs
- TC-04: Incorrect or unexpected attendance record update involving employee session ownership. Requires investigation.
- No formal bug reference recorded yet.

## Testing History

### Initial QA Review - Not Passed

- Tester: Saajidah.
- Test case ID: TC-01 to TC-07.
- Branch: `frontend2-feature/s2-09a-ui`.
- Commit SHA / Figma version: Not yet recorded.
- Environment: Windows, local PHP application using XAMPP, MySQL database and VS Code.
- Preconditions:
  - The developer's S2-09B changes have been pulled into the QA branch.
  - The required database and attendance table are available.
  - The local PHP application is configured to connect to MySQL.
  - An employee account and an active clock-in record are available for testing.

#### Steps to Reproduce
1. Open the project in VS Code.
2. Locate `backend/models/AttendanceModel.php`.
3. Review the `getActiveSession()` method.
4. Review the `clockOut()` method responsible for closing an active session.
5. Check how the employee's active record is located using the staff ID.
6. Review how the clock-out timestamp and session duration are calculated.
7. Review the database update query.
8. Inspect `tests/clock_out_test.php` for the available repository tests.
9. Check how the tests handle an employee without an active session.
10. Review the tests for database errors and saved attendance records.
11. Investigate the failed TC-04 result and identify why another employee's record was affected or appeared to be affected.

#### Expected Result
- The repository correctly identifies the employee's active clock-in session.
- The clock-out timestamp and total session duration are saved to the correct attendance record.
- An employee without an active session cannot cause an incorrect database update.
- Database failures are handled safely without leaving inconsistent attendance records.
- Closing one employee's session does not affect another employee's attendance record.

#### Actual Result
- `AttendanceModel.php` contains a `getActiveSession()` method that searches using the supplied `staff_id` and checks for an open session.
- The `clockOut()` method also filters the active-session lookup using `staff_id` and `clock_out IS NULL`.
- The method calculates the session duration using the difference between the clock-in and clock-out timestamps.
- The update query saves `clock_out`, `duration_seconds` and the request token against the selected `record_id`.
- The update query checks that `clock_out IS NULL` before closing the record.
- The method returns `null` when no active session is found or when another request has already closed it.
- The PHP test file includes checks for successful clock-out, saved duration, missing active sessions and database errors.
- The test file also checks that a database error produces a JSON 500 response.
- TC-04 remains Not Passed according to the recorded QA result.
- The PHP test script was reviewed but not executed during this review.

#### Result
- Not Passed.
- TC-04 requires investigation and retesting.
- The database error and consistency behaviour also requires further verification.

#### Bug Reference
- TC-04: Pending formal bug reference.

#### Evidence
- `backend/models/AttendanceModel.php`
- `tests/clock_out_test.php`
- `backend/controllers/clock-out.php`
- `database/schema.sql`
- `database/s2-09b_add_duration_seconds.sql`
- PHP test execution evidence: Pending.

#### Notes
- The repository method uses the employee's `staff_id` to locate an active session.
- The update query uses the selected attendance `record_id` and checks that the session is still open.
- Session duration is stored in `duration_seconds`.
- The available PHP test file includes checks for missing sessions, duplicate clock-outs, saved duration and database errors.
- The PHP test script drops and recreates the `attendance_test` database, so confirm that database can safely be deleted before running it.
- TC-04 must be investigated before this subtask can receive a Pass.
- Do not mark the subtask as Passed until the failed test has been resolved and the relevant database behaviour has been verified.
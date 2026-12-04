# ST-02 - Implement Clock-out Endpoint with Active-session Validation

## Information
- Ticket ID: S2-09B
- Subtask: Implement clock-out endpoint with active-session validation
- Assigned developer: Yaghya Abdul
- Tester: Saajidah
- Current QA status: Pass (Code Review)

## Objective
- Ensure the clock-out endpoint correctly validates the authenticated employee's active clock-in session before processing a clock-out request.

## Acceptance Criteria
- [x] An authenticated endpoint exists to process clock-out requests.
- [x] The endpoint verifies that the request belongs to an authenticated employee.
- [x] The endpoint checks whether the employee has an active clock-in session before allowing clock-out.
- [x] A valid clock-out request closes the employee's active session.
- [x] An employee without an active clock-in session receives an appropriate HTTP status code and structured error message.
- [x] Unauthorized requests are rejected with an appropriate HTTP status code and structured error message. (HTTP 401 with the legacy error/message response format.)
- [x] The endpoint returns a consistent response containing the clock-out timestamp and session summary.
- [x] Invalid requests do not cause incorrect attendance database updates.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the clock-out endpoint implementation. | The endpoint is available and follows the project's documented API contract. | Passed (Code Review) |
| TC-02 | Send a clock-out request while authenticated and with an active clock-in session. | The request is accepted and the active session is closed successfully. | Passed (Test Code Review) |
| TC-03 | Send a clock-out request when the employee has no active clock-in session. | The endpoint rejects the request with an appropriate HTTP status code and structured error message. | Passed (Test Code Review) |
| TC-04 | Send a clock-out request without an authenticated session. | The endpoint rejects the request and does not update the attendance record. | Passed (Test Code Review) |
| TC-05 | Verify the response after a successful clock-out request. | The response contains the clock-out timestamp and relevant session summary. | Passed (Test Code Review) |
| TC-06 | Verify the attendance record after a rejected clock-out request. | The attendance record remains unchanged when the request is invalid or unauthorized. | Passed (Test Code Review) |
| TC-07 | Review the endpoint's handling of invalid or missing request data. | Invalid requests are handled safely and return structured error responses. | Passed (Test Code Review) |

## Linked Bugs
- None recorded yet.

## Testing History

### Initial QA Review - Pass (Code Review)

- Tester: Saajidah.
- Test case ID: TC-01 to TC-07.
- Branch: `frontend2-feature/s2-08a-ui` .
- Commit SHA / Figma version: Not yet recorded.
- Environment: Windows, local PHP application using XAMPP, MySQL database and VS Code.
- Preconditions:
  - The developer's S2-09B changes have been pulled into the QA branch.
  - The local PHP application is running.
  - The MySQL database and attendance table are available.
  - An authenticated employee account is available.
  - An active clock-in record is available for valid clock-out testing.

#### Steps to Reproduce
1. Open the project in VS Code.
2. Locate `backend/controllers/clock-out.php`.
3. Review how the endpoint checks the HTTP request method.
4. Review how `requireLogin()` verifies the authenticated employee.
5. Check how the endpoint retrieves the employee's `staff_id` from the session.
6. Review how the endpoint checks for an active clock-in session.
7. Inspect the response when an employee has no active session.
8. Review how successful clock-out requests return the closed attendance record.
9. Inspect the handling of unauthenticated requests.
10. Review how missing or invalid request tokens are handled.
11. Inspect `tests/clock_out_test.php` for the available endpoint test scenarios.

#### Expected Result
- Authenticated employees with an active clock-in session can clock out successfully.
- Employees without an active session cannot clock out.
- Unauthenticated requests are rejected.
- Successful responses contain the expected clock-out timestamp and session summary.
- Invalid or unauthorized requests do not cause incorrect database updates.

#### Actual Result
- The endpoint is implemented in `backend/controllers/clock-out.php`.
- The endpoint accepts POST requests and returns HTTP 405 for other request methods.
- `requireLogin()` checks the employee's authenticated session and validates the employee account.
- The endpoint retrieves the employee's `staff_id` from the authenticated session.
- The repository is called to close the employee's active clock-in session.
- Requests without an active session receive HTTP 409 with the `NO_ACTIVE_SESSION` error code.
- Successful requests receive HTTP 200 with the `CLOCK_OUT_RECORDED` response code and the attendance record under `data.record`.
- The returned record includes the clock-out timestamp and `duration_seconds`.
- Unauthenticated API requests receive HTTP 401 with an `Unauthenticated` error and message.
- Missing, blank or oversized request tokens are rejected with HTTP 400 and `INVALID_REQUEST_TOKEN`.
- The endpoint test file contains scenarios for successful requests, missing sessions, unauthenticated requests, invalid tokens and database errors.
- The PHP endpoint tests were reviewed but not executed during this QA review.

#### Result
- Pass (Code Review).
- Runtime execution of the PHP endpoint tests is still pending.

#### Bug Reference
- None recorded.

#### Evidence
- `backend/controllers/clock-out.php`
- `backend/includes/functions.php`
- `backend/includes/error-handler.php`
- `backend/models/AttendanceModel.php`
- `frontend/clock-out-submit.php`
- `docs/duplicate-clock-api.md`
- `tests/clock_out_test.php`

#### Notes
- The endpoint uses the authenticated employee's `staff_id` rather than accepting an employee ID from the request.
- The endpoint returns HTTP 409 when the employee has no active clock-in session.
- Successful responses include the clock-out timestamp and session duration.
- Unauthenticated API requests use the legacy `error` and `message` response format rather than the standard `status`, `message` and `code` format.
- The PHP test file includes endpoint scenarios, but its execution results have not yet been verified.
- The test script drops and recreates a database named `attendance_test`. Confirm that this database is safe to use before running it.
- Backend repository updates and duration persistence are also reviewed under the first S2-09B subtask.
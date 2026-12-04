# ST-02 - Enforce Active-Session Checks and Standardized Conflict Responses on Clock-in and Clock-out Endpoints

## Information

- **Ticket ID:** S2-10b
- **Subtask:** Enforce Active-Session Checks and Standardized Conflict Responses on Clock-in and Clock-out Endpoints
- **Assigned developer:** Nuriyah Davids
- **Tester:** Saajidah
- **Current QA status:** Passed

## Objective
- Enforce server-side active-session validation on the clock-in and clock-out endpoints.
- Prevent employees from clocking in when an active session already exists or clocking out when no active session exists.
- Return consistent HTTP conflict responses with structured error information when duplicate or invalid attendance actions are attempted.

## Acceptance Criteria
- [x] The clock-in endpoint checks whether the employee already has an active/open attendance session before accepting a new clock-in.
- [x] A clock-in attempt when an active session already exists is rejected.
- [x] The clock-out endpoint checks whether the employee has an active/open attendance session before accepting a clock-out.
- [x] A clock-out attempt when no active session exists is rejected.
- [x] A clock-out attempt on an already closed session is rejected.
- [x] Duplicate or conflicting requests return the agreed HTTP status code, such as 409 Conflict.
- [x] Conflict responses follow a consistent structured error format.
- [x] Error responses contain an identifiable error code and an appropriate message.
- [ ] The API conflict response structure is documented and shared with the frontend developer.
- [x] Rejected requests do not create duplicate attendance records or incorrectly modify existing records.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Submit a valid clock-in request when the employee has no active session | The request succeeds and one active attendance session is created | Not Run - no clock-in HTTP integration test was run |
| TC-02 | Submit another clock-in request while the employee already has an active session | The request is rejected with the agreed conflict status and structured error response | Not Run - service/model race test is not an HTTP endpoint test |
| TC-03 | Submit a valid clock-out request when the employee has an active session | The request succeeds and the active session is closed | Passed |
| TC-04 | Submit a clock-out request when the employee has no active session | The request is rejected with the agreed conflict status and structured error response | Passed |
| TC-05 | Submit another clock-out request after the employee's session has already been closed | The request is rejected without modifying the previously closed attendance record | Passed |
| TC-06 | Review the conflict response returned by a duplicate clock-in request | Response contains the agreed HTTP status, structured error code and appropriate message | Not Run - controller source reviewed, but not exercised over HTTP |
| TC-07 | Review the conflict response returned by an invalid clock-out request | Response follows the same agreed error structure used by the other conflict responses | Passed |
| TC-08 | Inspect the database after rejected duplicate or invalid requests | No duplicate open sessions or unintended attendance record changes are present | Passed on disposable test databases |
| TC-09 | Review the documented API error contract shared with the frontend | Endpoint behaviour, conflict status codes, error codes and response structure are clearly documented | Not Verified - current clock-out documentation is outdated and no handover evidence was found |

## Linked Bugs
- None recorded. Add a bug reference if testing identifies an issue.

## Testing History

### 2026-12-02 - Backend endpoint validation and conflict response review
- Tester: Saajidah.
- Test case ID: TC-01 to TC-09.
- Branch: `backend2-feature/s2-10b-error-handling`.
- Commit SHA / API contract version: Not recorded.
- Environment: Windows, PHP 8.2.12, MariaDB 10.4.32/InnoDB; PHP integration tests on disposable databases.
- Preconditions: Clock-in and clock-out backend endpoints are implemented. The attendance database is available, and a test employee account can be used to create and close attendance sessions.

#### Steps to Reproduce
1. Open the attendance application backend or API testing tool, such as Postman or Thunder Client.
2. Authenticate using an approved test employee account.
3. Confirm that the test employee does not currently have an active attendance session.
4. Submit a valid clock-in request.
5. Check the response and verify that an active attendance record was created.
6. Without clocking out, submit another clock-in request for the same employee.
7. Observe the returned HTTP status and structured error response.
8. Verify that the second request did not create another active attendance record.
9. Submit a valid clock-out request to close the employee's active session.
10. Attempt another clock-out request after the session has been closed.
11. Observe whether the backend rejects the request with the agreed conflict response.
12. Inspect the response body for a consistent error code and message.
13. Check the database to confirm that the original closed attendance record remains unchanged.
14. Review the API documentation to verify that the conflict response structure is recorded and available to the frontend developer.
15. Record the results and attach relevant API and database evidence.

#### Expected Result
- The backend checks the employee's current attendance state before processing clock-in or clock-out requests.
- A valid clock-in creates one active attendance session.
- A duplicate clock-in attempt is rejected with the agreed conflict response.
- A valid clock-out closes the employee's active session.
- A clock-out attempt without an active session, or against an already closed session, is rejected.
- Conflict responses contain consistent structured error information, including an identifiable error code and message.
- Rejected requests do not create duplicate records or incorrectly modify existing attendance records.
- The API conflict response contract is documented and shared with the frontend developer.

#### Actual Result
- `tests/clock_out_test.php` passed all 24 model and HTTP endpoint checks, including successful clock-out, unauthenticated access, no-active-session conflict, invalid tokens, duplicate/retry behavior, and unchanged records after rejected requests.
- The S2-10B concurrency test passed its model/service/database checks. It does not send requests through the clock-in HTTP controller, so TC-01, TC-02 and TC-06 remain untested at the API boundary.
- `clock-in.php` and `clock-out.php` source implement active-session checks and structured 409 responses.
- `docs/clock-out-api.md` does not match the current request/response contract, and no evidence that an updated S2-10B error contract was shared with Frontend was found.

#### Result
Not Passed - clock-in endpoint-level conflict behavior and Frontend contract handover still need verification.

#### Bug Reference
- To be recorded if an issue is identified.

#### Evidence
- `../../../tests/clock_out_test.php` - all 24 checks passed on a disposable database.
- `../../../tests/concurrency_test.php` - 14 model/service/database concurrency checks passed on a disposable database.
- `../../../tests/clock_ui_test.js` - 8 UI conflict/recovery checks passed.
- Clock-in duplicate HTTP response and Frontend handover evidence: not collected.

#### Notes
- **Active-session check:** A backend check that determines whether an employee currently has an open attendance record.
- **HTTP 409 Conflict:** A response commonly used when a request conflicts with the current state of an attendance record.
- **Structured error response:** A predictable response format containing information such as an error code and message, allowing the frontend to identify and handle the problem.
- Do not assume that every invalid request must return HTTP 409. Verify the agreed API contract and distinguish conflict errors from authentication, permission, validation and server errors.
- Verify the actual endpoint routes, request methods, response fields and error codes against the developer's implementation and API documentation.
- A correct error response alone does not prove that the database remains consistent. Check the attendance records after rejected requests.
- This subtask focuses on backend active-session validation and standardized API conflict responses. Database constraints and transactional locking are covered by ST-01, while frontend conflict recovery is covered by S2-10A.
- Do not mark the subtask as fully Passed until the clock-in conflicts are exercised through HTTP and the corrected error contract is shared with Frontend.
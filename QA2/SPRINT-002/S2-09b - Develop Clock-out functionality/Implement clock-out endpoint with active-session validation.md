# ST-02 – Implement Clock-out Endpoint with Active-Session Validation

## Information

- **Ticket ID:** S2-09B
- **Subtask:** Implement Clock-out Endpoint with Active-Session Validation
- **Assigned developer:** [Developer's name]
- **Tester:** [Your name]
- **Current QA status:** Not Started

## Objective

Verify that the backend clock-out endpoint has been implemented and correctly handles employee clock-out requests.

The endpoint must authenticate the employee, identify their active clock-in session, validate whether a clock-out is allowed, and process the request using the appropriate repository or data-layer methods.

If an employee has an active session, the endpoint should allow the clock-out request to proceed and return an appropriate response.

If the employee does not have an active session, or the request is invalid, the endpoint should reject the request with an appropriate HTTP status code and structured error message.

## Acceptance Criteria

- [ ] A backend clock-out endpoint has been implemented.
- [ ] The endpoint uses the correct HTTP method and route according to the agreed API contract.
- [ ] The endpoint requires an authenticated employee session.
- [ ] The endpoint identifies the correct employee using the authenticated session.
- [ ] The endpoint checks whether the employee has an active clock-in session.
- [ ] A valid clock-out request is accepted when an active session exists.
- [ ] A clock-out request is rejected when no active session exists.
- [ ] Invalid requests return appropriate HTTP status codes.
- [ ] Error responses follow the agreed structured API format.
- [ ] The endpoint calls the appropriate repository method to close the active session.
- [ ] The endpoint handles unsuccessful database updates appropriately.
- [ ] The endpoint returns the expected success response after a successful clock-out.
- [ ] The endpoint does not report success when the clock-out operation fails.

## Test Cases

| Test Case ID | Test Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-01 | Review the implemented clock-out endpoint. | The endpoint exists and follows the agreed backend structure. | [To be completed] | Not Started |
| TC-02 | Check the endpoint route and HTTP method. | The route and method match the API contract. | [To be completed] | Not Started |
| TC-03 | Send a clock-out request using an authenticated employee account with an active session. | The request is accepted and the clock-out operation is processed. | [To be completed] | Not Started |
| TC-04 | Send a clock-out request without an active clock-in session. | The request is rejected with an appropriate error response. | [To be completed] | Not Started |
| TC-05 | Send a clock-out request without being authenticated. | The request is rejected because the user does not have a valid session. | [To be completed] | Not Started |
| TC-06 | Check whether the endpoint identifies the employee using the authenticated session. | The endpoint uses the logged-in employee's identity rather than trusting a user ID supplied by the client. | [To be completed] | Not Started |
| TC-07 | Send a request with missing or invalid request data, if the endpoint requires a payload. | The request is validated and invalid data is rejected appropriately. | [To be completed] | Not Started |
| TC-08 | Attempt to clock out using an employee account that has already clocked out. | The request is rejected because no active session remains. | [To be completed] | Not Started |
| TC-09 | Check the database after a successful clock-out request. | The correct active attendance record is updated. | [To be completed] | Not Started |
| TC-10 | Check the response after a successful clock-out request. | The endpoint returns the expected success status and response structure. | [To be completed] | Not Started |
| TC-11 | Check the response after an unsuccessful clock-out request. | A structured error response is returned with an appropriate HTTP status code. | [To be completed] | Not Started |
| TC-12 | Simulate or test a database update failure. | The endpoint does not report a successful clock-out when the database operation fails. | [To be completed] | Not Started |
| TC-13 | Check whether another employee's active attendance record is affected. | Only the authenticated employee's intended active session is updated. | [To be completed] | Not Started |

## HTTP Status Code Review

Use this as a reference when checking the endpoint. The actual codes must match the agreed API contract.

| HTTP Status Code | Meaning | Example Scenario |
|---|---|---|
| 200 OK | Request successful | Clock-out successfully processed. |
| 401 Unauthorized | Authentication required | Employee is not logged in. |
| 403 Forbidden | Access denied | Authenticated user does not have permission. |
| 404 Not Found | Resource not found | No active session found, if this is the agreed API behaviour. |
| 409 Conflict | Request conflicts with current state | Employee has already clocked out or has no active session, if specified by the contract. |
| 422 Unprocessable Content | Validation failed | Request contains invalid information. |
| 500 Internal Server Error | Server error | Unexpected backend or database failure. |

**Important:** These are possible status codes, not a fixed requirement. Check the API contract to determine which code the project expects for each scenario.

## Linked Bugs

| Bug ID | Description | Severity | Status |
|---|---|---|---|
| [Bug ID] | [Describe any issue found with the endpoint, authentication or active-session validation.] | [Low/Medium/High/Critical] | [Open/In Progress/Resolved] |

## Testing History

### Test Run 1

- **Date:** [Date]
- **Tester:** [Your name]
- **Environment:** [Local/Staging]
- **Testing Tool:** [Postman/Thunder Client/Other]
- **Testing Type:** Backend API / Functional Testing
- **Test Cases Executed:** [TC numbers]
- **Overall Result:** Not Run

**Steps to Reproduce / Testing Steps:**

1. Open the backend project in VS Code.
2. Locate the clock-out endpoint and its related controller or route files.
3. Review the endpoint implementation and identify how it checks authentication.
4. Identify how the endpoint retrieves the employee's active clock-in session.
5. Check how the endpoint handles requests when no active session exists.
6. Open Postman or Thunder Client.
7. Start the backend server using the project's configured command.
8. Log in using a test employee account to establish an authenticated session.
9. Send a clock-out request using the correct endpoint and HTTP method.
10. Inspect the response status code and response body.
11. Check whether the clock-out operation updates the correct attendance record in the database.
12. Repeat the request after the employee has clocked out.
13. Confirm that the second request is rejected because there is no longer an active session.
14. Test an unauthenticated request.
15. Record the results and capture supporting evidence.

**Expected Result:**

- The clock-out endpoint is available and uses the correct route and HTTP method.
- Authenticated employees can clock out when they have an active session.
- Employees without an active session cannot clock out.
- Unauthenticated requests are rejected.
- The correct employee's attendance record is updated.
- Successful requests return the expected response.
- Invalid requests return structured error messages.
- Failed database operations are not reported as successful.

**Actual Result:**

[Record what happened during testing. Include the request sent, HTTP status code, response body, active-session validation and database changes.]

**Result:** Not Run

**Bug Reference:** [Enter bug ID if applicable]

**Evidence:**

- [Screenshot of the clock-out endpoint implementation]
- [Screenshot of a successful clock-out request in Postman/Thunder Client]
- [Screenshot of the successful response]
- [Screenshot of a request rejected because no active session exists]
- [Screenshot of an unauthenticated request]
- [Screenshot of the attendance record before and after clock-out]

## Notes

- An endpoint is the backend route through which the frontend or another client communicates with the server.
- Active-session validation checks whether the employee has an existing clock-in record that has not yet been closed.
- Authentication confirms who the user is. Active-session validation checks whether that user is currently allowed to clock out.
- The endpoint should use the identity from the authenticated session rather than trusting an employee ID supplied by the frontend.
- A successful HTTP response should correspond to a successful database operation.
- A request being rejected is not automatically a bug. It is correct behaviour when the employee does not have an active session.
- Check the actual API contract before deciding whether a particular HTTP status code is correct.
- Do not confuse this subtask with the repository update in ST-01. ST-01 checks the database methods; ST-02 checks whether the endpoint correctly uses the backend logic and validates the active session.
- Duplicate-request and concurrency protection must also be assessed against the relevant requirements and subsequent subtasks.
- If authentication, database connectivity or the clock-in endpoint is not ready, record the affected test cases as blocked rather than passed.
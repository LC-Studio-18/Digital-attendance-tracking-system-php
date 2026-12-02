# ST-02 – Implement Clock-in and Status Endpoints with Input/State Validation

## Information

- **Ticket ID:** S2-08B
- **Subtask:** Implement Clock-in and Status Endpoints with Input/State Validation
- **Assigned developer:** Nonhlanhla Kunene
- **Tester:** Saajidah 
- **Current QA status:** Not Started

## Objective

- Verify that the backend clock-in endpoint has been implemented correctly.
- Confirm that authenticated employees can submit clock-in requests.
- Verify that the backend validates incoming request data before processing clock-in events.
- Confirm that the system checks the employee's current attendance state before allowing a new clock-in.
- Verify that the clock-in status endpoint retrieves the correct current attendance information.
- Ensure that invalid requests, unauthorized access and unexpected attendance states return appropriate HTTP status codes and structured error responses.

## Acceptance Criteria

- [ ] Authenticated clock-in endpoint is implemented and accessible.
- [ ] Current clock-in/status endpoint is implemented and accessible.
- [ ] Clock-in requests are validated before being processed.
- [ ] Employee identity is obtained from the authenticated session rather than trusted client-supplied identity.
- [ ] System checks the employee's current attendance state before allowing clock-in.
- [ ] Valid clock-in requests are processed successfully.
- [ ] Invalid or incomplete requests return appropriate error responses.
- [ ] Duplicate or disallowed clock-in attempts are rejected appropriately.
- [ ] Unauthorized requests are rejected.
- [ ] Status endpoint returns the correct current clock-in/shift information.
- [ ] API responses follow the documented response structure and HTTP status codes.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the implemented clock-in endpoint. | Endpoint exists and follows the agreed API contract. | Not Started |
| TC-02 | Submit a valid clock-in request as an authenticated employee. | Request is accepted and processed successfully. | Not Started |
| TC-03 | Submit a clock-in request with missing required input. | Request is rejected with an appropriate validation error. | Not Started |
| TC-04 | Submit a clock-in request with invalid input or malformed data. | Invalid input is rejected without creating an attendance record. | Not Started |
| TC-05 | Attempt to clock in without an authenticated session. | Request is rejected with an appropriate unauthorized response. | Not Started |
| TC-06 | Attempt to clock in when the employee is already clocked in. | Duplicate/disallowed clock-in is rejected with an appropriate response. | Not Started |
| TC-07 | Review the employee identity used for clock-in. | Backend uses the authenticated employee identity rather than trusting a supplied user ID. | Not Started |
| TC-08 | Request current clock-in status as an authenticated employee. | Correct current attendance status is returned. | Not Started |
| TC-09 | Request current clock-in status without authentication. | Request is rejected with an appropriate unauthorized response. | Not Started |
| TC-10 | Request status when the employee has no active clock-in record. | System returns the documented response indicating no active clock-in. | Not Started |
| TC-11 | Inspect endpoint response codes and structures. | Success and error responses follow the documented API contract. | Not Started |
| TC-12 | Review attendance state validation. | Invalid state transitions are rejected without creating inconsistent attendance records. | Not Started |

## Linked Bugs

- [Add bug references here if issues are identified during testing.]

## Testing History

### [Date] – Initial Clock-in and Status Endpoint Review

- **Tester:** [Your name]
- **Test Case IDs:** [TC-01 to TC-12]
- **Branch:** [Developer branch]
- **Commit SHA:** [Commit SHA]
- **API Endpoints:** [Record clock-in and status endpoint URLs]
- **HTTP Methods:** [Record the methods used]
- **Environment:** [Operating system, PHP version, MySQL version and local development environment]
- **Preconditions:** Database structure and migration are available. Authentication/session functionality is implemented. Backend clock-in and status endpoints are accessible for testing.

#### Steps to Reproduce

1. Open the project in the designated testing environment.
2. Locate the backend clock-in and status endpoint implementations.
3. Review the endpoint definitions and compare them against the agreed API contract.
4. Start the local development server using the project's documented procedure.
5. Establish an authenticated employee session.
6. Submit a valid clock-in request using the documented endpoint and request format.
7. Inspect the HTTP response and verify whether the request is processed successfully.
8. Submit requests with missing or invalid input and inspect the validation responses.
9. Attempt to access the endpoints without an authenticated session.
10. Attempt another clock-in while the employee already has an active clock-in record.
11. Request the employee's current attendance status.
12. Request the status when no active clock-in record exists.
13. Inspect the returned HTTP status codes and response structures.
14. Verify that rejected requests do not create unintended attendance records.

#### Expected Result

- Clock-in endpoint accepts valid authenticated requests.
- Invalid or incomplete requests are rejected appropriately.
- Unauthenticated requests cannot access protected functionality.
- Employee identity is obtained securely from the authenticated session.
- Employees cannot create disallowed duplicate active clock-in records.
- Status endpoint returns the correct current attendance information.
- Employees without an active clock-in record receive the documented response.
- HTTP status codes and structured responses match the API contract.
- Rejected requests do not create incorrect or inconsistent attendance records.

#### Actual Result

[Record actual endpoint behaviour, validation responses, HTTP status codes and observations after testing.]

#### Result

Not Run

#### Bug Reference

[Add linked bug references if applicable.]

#### Evidence

- [Screenshot of endpoint implementation]
- [Screenshot of successful clock-in API response]
- [Screenshot of validation error response]
- [Screenshot of unauthorized response]
- [Screenshot of duplicate clock-in response]
- [Screenshot of current clock-in status response]
- [Relevant database records]
- [Relevant commit reference]

#### Notes

- This subtask focuses on backend endpoint implementation and input/state validation.
- Verify endpoint behaviour against the documented API contract rather than assuming endpoint names or request formats.
- Do not trust a user ID supplied by the frontend as proof of employee identity. The authenticated session must determine which employee is clocking in.
- Distinguish between authentication failures, validation failures and duplicate clock-in attempts.
- A successful API response does not automatically prove that the database record was persisted correctly; verify persistence separately.
- Do not assume that a status endpoint returns correct information without comparing its response against the actual database state.
- Test using controlled employee accounts and avoid modifying other employees' attendance records.
- Record any incorrect HTTP status codes, missing validation rules, unauthorized access or inconsistent attendance states as findings.
- Backend timestamp generation and database persistence must also be verified as part of the wider S2-08B ticket.
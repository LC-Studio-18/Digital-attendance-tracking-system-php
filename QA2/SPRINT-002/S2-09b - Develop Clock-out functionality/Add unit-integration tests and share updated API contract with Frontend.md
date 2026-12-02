# ST-03 – Add Unit/Integration Tests and Share Updated API Contract with Frontend

## Information

- **Ticket ID:** S2-09B
- **Subtask:** Add Unit/Integration Tests and Share Updated API Contract with Frontend
- **Assigned developer:** [Developer's name]
- **Tester:** [Your name]
- **Current QA status:** Not Started

## Objective

Verify that unit and integration tests have been created for the backend clock-out functionality and that they cover the required scenarios.

The tests should confirm that valid clock-out requests are processed correctly, active clock-in sessions are closed, and invalid requests are rejected appropriately. They should also cover missing active sessions, duplicate clock-out attempts and unauthorised access.

Additionally, verify that the updated API contract has been documented and shared with the frontend developer. The documentation must explain the clock-out endpoint, HTTP method, authentication requirements, request and response formats, expected HTTP status codes and error structures.

## Acceptance Criteria

- [ ] Unit tests have been created for the clock-out backend logic.
- [ ] Integration tests have been created for the clock-out endpoint.
- [ ] Tests cover a successful clock-out request.
- [ ] Tests verify that the correct active attendance record is closed.
- [ ] Tests cover requests when no active clock-in session exists.
- [ ] Tests cover duplicate clock-out attempts.
- [ ] Tests cover unauthorised requests.
- [ ] Tests verify the correct clock-out timestamp is recorded.
- [ ] Tests verify the session duration is calculated or persisted as required.
- [ ] Tests verify the expected HTTP status codes.
- [ ] Tests verify the success response and structured error responses.
- [ ] Relevant automated tests execute successfully.
- [ ] Failed or skipped tests are investigated and documented.
- [ ] The updated clock-out API contract is documented.
- [ ] The documentation includes the endpoint and HTTP method.
- [ ] Authentication requirements and request details are documented.
- [ ] Success response includes the relevant clock-out information and session summary.
- [ ] Expected error responses and HTTP status codes are documented.
- [ ] The updated API contract has been shared with the frontend developer.

## Test Cases

| Test Case ID | Test Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-01 | Check whether unit tests for the clock-out backend logic exist. | Relevant unit tests are present and cover the required business logic. | [To be completed] | Not Started |
| TC-02 | Check whether integration tests for the clock-out endpoint exist. | Integration tests verify that the endpoint and related backend components work together. | [To be completed] | Not Started |
| TC-03 | Run tests for a valid clock-out request. | The request is processed successfully when an active session exists. | [To be completed] | Not Started |
| TC-04 | Check whether the correct active attendance record is closed. | The correct employee's active record is updated. | [To be completed] | Not Started |
| TC-05 | Run tests for a clock-out request when no active session exists. | The request is rejected with the expected error response. | [To be completed] | Not Started |
| TC-06 | Run tests for a duplicate clock-out attempt. | The duplicate request is rejected or handled according to the agreed API contract. | [To be completed] | Not Started |
| TC-07 | Run tests for an unauthenticated clock-out request. | The request is rejected because the user is not authenticated. | [To be completed] | Not Started |
| TC-08 | Check whether the clock-out timestamp is correctly recorded. | The expected timestamp is generated and stored according to the backend requirements. | [To be completed] | Not Started |
| TC-09 | Check whether session duration is correctly calculated or persisted. | The duration matches the agreed calculation and storage requirements. | [To be completed] | Not Started |
| TC-10 | Check whether tests verify successful HTTP responses. | The endpoint returns the expected success status and response structure. | [To be completed] | Not Started |
| TC-11 | Check whether tests verify error status codes and response structures. | Invalid requests return the expected HTTP status codes and structured errors. | [To be completed] | Not Started |
| TC-12 | Run the complete relevant clock-out test suite. | Tests execute successfully, and unexpected failures are investigated. | [To be completed] | Not Started |
| TC-13 | Review the updated clock-out endpoint documentation. | The correct endpoint and HTTP method are documented. | [To be completed] | Not Started |
| TC-14 | Review the documented authentication and request requirements. | Authentication requirements and request details are clearly explained. | [To be completed] | Not Started |
| TC-15 | Review the documented success response. | The response includes the expected clock-out timestamp and session summary. | [To be completed] | Not Started |
| TC-16 | Review the documented error responses. | Missing active sessions, duplicate requests and unauthorised access have documented error responses. | [To be completed] | Not Started |
| TC-17 | Verify that the updated API contract has been shared with Frontend. | The frontend developer can access the updated documentation for integration. | [To be completed] | Not Started |

## API Contract Review Checklist

Complete this section when reviewing the updated API documentation.

| API Information | Details to Verify | Status |
|---|---|---|
| Clock-out endpoint | Correct endpoint path is documented. | Not Started |
| HTTP method | Correct method is specified. | Not Started |
| Authentication | Required session or authentication details are explained. | Not Started |
| Request payload | Required fields and data types are documented, or the absence of a required payload is stated. | Not Started |
| Successful response | Success response structure is documented. | Not Started |
| Clock-out timestamp | Timestamp field and format are explained. | Not Started |
| Session summary | Duration or other returned summary information is explained. | Not Started |
| Error responses | Missing active session, duplicate request and unauthorised errors are documented. | Not Started |
| HTTP status codes | Expected status codes are documented for each relevant outcome. | Not Started |
| Frontend handover | Updated API contract has been shared with the frontend developer. | Not Started |

## Linked Bugs

| Bug ID | Description | Severity | Status |
|---|---|---|---|
| [Bug ID] | [Describe any issue found with the automated tests or API documentation.] | [Low/Medium/High/Critical] | [Open/In Progress/Resolved] |

## Testing History

### Test Run 1

- **Date:** [Date]
- **Tester:** [Your name]
- **Environment:** [Local/Staging]
- **Testing Tool:** [Project test runner / Postman / Thunder Client]
- **Testing Type:** Unit Testing / Integration Testing / API Contract Review
- **Test Cases Executed:** [TC numbers]
- **Overall Result:** Not Run

**Steps to Reproduce / Testing Steps:**

1. Open the backend project in VS Code.
2. Locate the clock-out controller, repository methods and related test files.
3. Review the unit tests to confirm that the clock-out business logic is covered.
4. Review the integration tests to confirm that the clock-out endpoint and its dependencies are tested together.
5. Check whether tests cover successful clock-out, missing active sessions, duplicate requests and unauthorised access.
6. Check whether tests verify the clock-out timestamp, session duration and database updates.
7. Open the project terminal.
8. Check the project's `composer.json`, `package.json` or other test configuration to identify the available test commands.
9. Run the relevant unit and integration test commands.
10. Review the output and identify passed, failed or skipped tests.
11. Investigate any unexpected failures.
12. Locate the updated API contract documentation.
13. Compare the documented endpoint, HTTP method, authentication requirements, request and response structures against the actual backend implementation.
14. Verify that the updated documentation has been shared with the frontend developer.
15. Record the results and capture supporting evidence.

**Expected Result:**

- Unit and integration tests exist for the clock-out functionality.
- Tests cover the required valid and invalid scenarios.
- Tests verify correct database updates and session information.
- Tests execute successfully with expected results.
- The updated API contract accurately describes the implemented endpoint.
- The frontend developer has access to the updated API documentation.

**Actual Result:**

[Record which tests were found, which scenarios they covered, how many passed or failed, and whether the API contract was accurate and shared.]

**Result:** Not Run

**Bug Reference:** [Enter bug ID if applicable]

**Evidence:**

- [Screenshot of unit test files]
- [Screenshot of integration test files]
- [Screenshot of test execution results]
- [Screenshot of failed tests, if applicable]
- [Updated API contract documentation]
- [Evidence that the API contract was shared with Frontend]

## Notes

- Unit tests check individual pieces of backend logic, while integration tests check whether connected backend components work together correctly.
- The existence of test files does not automatically mean the tests are effective. Review their assertions and confirm that they check the expected behaviour.
- Mocked database tests do not automatically prove that real database persistence works.
- A passing test suite does not necessarily mean every required scenario has been covered.
- Check that the clock-out timestamp and session duration are handled according to the agreed business rules.
- The API contract must match the actual backend implementation. Incorrect documentation can cause frontend integration problems.
- The updated contract should be shared with the frontend developer, not just saved locally by the backend developer.
- Do not mark the API handover as complete without evidence that the frontend developer can access the updated documentation.
- Frontend implementation and visual behaviour are outside this backend subtask.
- If the endpoint or required dependencies are incomplete, record the affected tests as blocked rather than passed.
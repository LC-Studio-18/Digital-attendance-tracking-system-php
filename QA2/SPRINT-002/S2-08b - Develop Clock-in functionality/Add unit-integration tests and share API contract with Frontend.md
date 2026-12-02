# ST-03 – Add Unit/Integration Tests and Share API Contract with Frontend

## Information

- **Ticket ID:** S2-08B
- **Subtask:** Add Unit/Integration Tests and Share API Contract with Frontend
- **Assigned developer:** Nonhlanhla Kunene
- **Tester:** Saajidah
- **Current QA status:** Not Started

## Objective

Verify that unit and integration tests have been created for the backend clock-in functionality and that they cover the important scenarios, including successful clock-ins, duplicate attempts, invalid requests and unauthorised access.

Also verify that the API contract has been documented and shared with the frontend developer so that the frontend can communicate with the backend using the correct endpoints, request payloads, response structures and HTTP status codes.

## Acceptance Criteria

- [ ] Unit tests have been created for the clock-in backend logic.
- [ ] Integration tests have been created to verify communication between the relevant backend components.
- [ ] Tests cover successful clock-in requests.
- [ ] Tests cover duplicate clock-in attempts.
- [ ] Tests cover invalid or missing request data.
- [ ] Tests cover unauthorised requests.
- [ ] Tests cover retrieving the current clock-in status.
- [ ] Tests verify the expected HTTP status codes and error responses.
- [ ] Tests execute successfully with expected results.
- [ ] The API contract is documented.
- [ ] The API contract includes the required endpoint and HTTP method.
- [ ] Request payload and response structures are documented.
- [ ] Expected error responses and HTTP status codes are documented.
- [ ] The API contract has been shared with the frontend developer.

## Test Cases

| Test Case ID | Test Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-01 | Check whether unit tests for the clock-in backend logic exist. | Relevant unit tests are present and cover the required backend logic. | [To be completed] | Not Started |
| TC-02 | Check whether integration tests for the clock-in functionality exist. | Integration tests verify that the relevant backend components work together correctly. | [To be completed] | Not Started |
| TC-03 | Run the tests for a valid clock-in request. | The test confirms that a valid request is processed successfully. | [To be completed] | Not Started |
| TC-04 | Run the tests for a duplicate clock-in attempt. | The test confirms that an employee who is already clocked in cannot create an invalid duplicate active record. | [To be completed] | Not Started |
| TC-05 | Run the tests for missing or invalid request data. | Invalid requests are rejected and the expected validation response is returned. | [To be completed] | Not Started |
| TC-06 | Run the tests for an unauthenticated clock-in request. | The request is rejected because the user does not have a valid authenticated session. | [To be completed] | Not Started |
| TC-07 | Run the tests for retrieving the current clock-in status. | The correct current attendance status is returned for the authenticated employee. | [To be completed] | Not Started |
| TC-08 | Check whether tests verify the expected HTTP status codes. | Responses use the status codes agreed in the API contract. | [To be completed] | Not Started |
| TC-09 | Check whether tests verify the response body and error structure. | Responses contain the expected data or structured error information. | [To be completed] | Not Started |
| TC-10 | Execute the complete relevant test suite. | Tests execute successfully, with failures investigated and documented. | [To be completed] | Not Started |
| TC-11 | Review the documented API endpoint and HTTP method. | The endpoint and method are clearly documented and match the backend implementation. | [To be completed] | Not Started |
| TC-12 | Review the documented request payload. | Required request fields, data types and validation requirements are explained. | [To be completed] | Not Started |
| TC-13 | Review the documented success and error responses. | Response structures and expected HTTP status codes are clearly documented. | [To be completed] | Not Started |
| TC-14 | Verify that the API contract has been shared with the frontend developer. | The frontend developer can access the API documentation and use it for integration. | [To be completed] | Not Started |

## API Contract Review Checklist

Complete this section when reviewing the API documentation.

| API Information | Details to Verify | Status |
|---|---|---|
| Clock-in endpoint | Correct endpoint URL/path is documented. | Not Started |
| HTTP method | Correct method is specified, for example POST. | Not Started |
| Authentication | Required session or authentication details are explained. | Not Started |
| Request payload | Required fields and data types are documented. | Not Started |
| Success response | Expected response structure is provided. | Not Started |
| Error responses | Validation, duplicate and authentication errors are explained. | Not Started |
| HTTP status codes | Expected status codes are documented. | Not Started |
| Current status endpoint | Endpoint and response for retrieving current clock-in status are documented. | Not Started |
| Frontend handover | API contract has been shared with the frontend developer. | Not Started |

**Important:** Do not assume the actual endpoint, payload fields or response structure. Compare the documentation against the implemented backend and the agreed API contract.

## Linked Bugs

| Bug ID | Description | Severity | Status |
|---|---|---|---|
| [Bug ID] | [Describe any issue found with the tests or API documentation.] | [Low/Medium/High/Critical] | [Open/In Progress/Resolved] |

## Testing History

### Test Run 1

- **Date:** [Date]
- **Tester:** [Your name]
- **Environment:** [Local/Staging]
- **Testing Type:** Unit Testing / Integration Testing / API Contract Review
- **Test Cases Executed:** [TC numbers]
- **Overall Result:** Not Run

**Steps to Reproduce / Testing Steps:**

1. Open the backend project in the development environment.
2. Locate the unit and integration test files for the clock-in functionality.
3. Review the tests to confirm that they cover valid, duplicate, invalid and unauthorised requests.
4. Run the relevant test commands according to the project's testing setup.
5. Review the test output and identify any failed or skipped tests.
6. Inspect the API documentation and compare it against the backend implementation.
7. Confirm that the endpoint, HTTP method, request payload, responses and error codes are documented.
8. Verify that the API contract has been shared with the frontend developer.

**Expected Result:**

- Relevant unit and integration tests exist.
- The tests cover the required clock-in scenarios.
- The tests execute successfully and produce the expected results.
- The API contract accurately describes the backend endpoints and responses.
- The frontend developer has access to the API contract.

**Actual Result:**

[Record what happened during testing. Include successful tests, failed tests, missing test coverage or API documentation issues.]

**Result:** Not Run

**Bug Reference:** [Enter bug ID if applicable]

**Evidence:**
- [Screenshot of test files]
- [Screenshot of test execution results]
- [Screenshot of any failed tests]
- [API contract documentation]
- [Evidence that the API contract was shared with Frontend]

## Notes

- The existence of test files does not automatically mean the tests are effective. Review their assertions and confirm that they check the expected behaviour.
- A test that passes does not necessarily prove that every possible scenario has been covered.
- Unit tests check individual pieces of backend logic, while integration tests check whether connected components work together correctly.
- Mocked tests may simulate database or session behaviour. They do not automatically prove that the real database integration works.
- The API contract must match the actual backend implementation. Incorrect or outdated documentation could cause frontend integration problems.
- Sharing the API contract does not mean that frontend integration has already been completed. That must be tested separately.
- Do not mark the subtask as Passed simply because the test suite runs. Check the relevant test coverage, results and API documentation first.
- If the API contract cannot be shared because the endpoint or response structure is still incomplete, record the dependency or blocker rather than assuming it has passed.
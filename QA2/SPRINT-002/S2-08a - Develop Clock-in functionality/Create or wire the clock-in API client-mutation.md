# ST-04 – Create or Wire the Clock-in API Client / Mutation

## Information

- **Ticket ID:** S2-08A
- **Subtask:** Create or Wire the Clock-in API Client / Mutation
- **Assigned developer:** Ishma-iel Gray
- **Tester:** Saajidah
- **Current QA status:** Not Started

## Objective

- Verify that the frontend API client or mutation for clock-in functionality has been created or correctly connected.
- Confirm that the frontend sends clock-in requests to the correct backend API endpoint.
- Verify that the required request data is sent in the correct format.
- Confirm that successful API responses are handled correctly.
- Check that API errors, validation failures and network issues are handled without breaking the interface.

## Acceptance Criteria

- [ ] Clock-in API client or mutation has been created or correctly wired.
- [ ] Correct backend API endpoint and HTTP method are used.
- [ ] Required request payload is sent in the expected format.
- [ ] API response is handled correctly when the request succeeds.
- [ ] API errors and validation failures are handled appropriately.
- [ ] Network failures are handled without causing UI instability.
- [ ] API communication integrates correctly with the existing client-side state.
- [ ] API configuration follows the project's existing structure and conventions.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the clock-in API client or mutation implementation. | API client or mutation is correctly created and follows project conventions. | Not Started |
| TC-02 | Verify the configured API endpoint and HTTP method. | Correct backend endpoint and HTTP method are used. | Not Started |
| TC-03 | Inspect the clock-in request payload. | Required request data is sent in the expected format. | Not Started |
| TC-04 | Trigger a clock-in request with a successful backend response. | Request completes successfully and the response is handled correctly. | Not Started |
| TC-05 | Trigger a clock-in request with a validation or server error. | Error response is handled and appropriate feedback is provided. | Not Started |
| TC-06 | Simulate a network failure during the API request. | Network failure is handled without breaking the interface. | Not Started |
| TC-07 | Review API response integration with client-side state. | Successful and failed API responses update the relevant UI state correctly. | Not Started |

## Linked Bugs

- [Add bug references here if issues are identified during testing.]

## Testing History

### [Date] – Initial Clock-in API Client Review

- **Tester:** Saajidah
- **Test Case IDs:** [TC-01, TC-02,]
- **Branch:** [Developer branch]
- **Commit SHA:** [Commit SHA]
- **API Endpoint:** [Record the endpoint]
- **HTTP Method:** [POST / other agreed method]
- **Environment:** [Browser, operating system and local development environment]
- **Preconditions:** Clock-in frontend component and client-side state management are available. Backend API endpoint and contract are documented or accessible.

#### Steps to Reproduce

1. Open the project in the designated testing environment.
2. Review the clock-in API client or mutation implementation.
3. Verify the configured API endpoint and HTTP method against the agreed API contract.
4. Inspect the request payload and confirm that the required fields are included.
5. Open the browser's Developer Tools and navigate to the Network tab.
6. Trigger a clock-in request through the interface.
7. Inspect the outgoing request and confirm that it reaches the expected endpoint.
8. Inspect the response and verify that successful responses are handled correctly.
9. Test validation or server error responses.
10. Simulate a network failure and observe the application's behaviour.
11. Verify that API responses are reflected correctly in the client-side state and UI.

#### Expected Result

- Clock-in API client or mutation is correctly configured.
- Requests are sent to the correct backend endpoint using the agreed HTTP method.
- Request payload matches the documented API contract.
- Successful responses are processed correctly.
- Validation errors and server errors are handled appropriately.
- Network failures produce clear feedback.
- The interface remains stable during successful and unsuccessful requests.
- Client-side state updates correctly based on the API response.

#### Actual Result

[Record actual observations and API behaviour after testing.]

#### Result

Not Run

#### Bug Reference

[Add linked bug references if applicable.]

#### Evidence

- [Screenshot of API client or mutation implementation]
- [Browser Network tab showing the outgoing request]
- [Request payload evidence]
- [Successful API response]
- [Error response or network failure evidence]
- [Relevant component code or commit reference]

#### Notes

- This subtask focuses on frontend API communication.
- Verify the endpoint, HTTP method and payload against the agreed API contract rather than assuming what they should be.
- Do not assume that a configured API client proves that the backend endpoint works.
- If the backend is unavailable, record the relevant API tests as Blocked.
- Mock API responses can be used to test frontend response handling, but must not be recorded as successful live API integration.
- Do not treat a successful HTTP response alone as proof that attendance was correctly saved to the database.
- Backend timestamp generation, validation and database persistence remain outside the frontend scope.
- Record any request, response or error-handling inconsistencies as findings.
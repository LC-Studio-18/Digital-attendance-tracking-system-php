# ST-04 - Create or Wire the Clock-in API Client / Mutation

## Information
- **Ticket ID:** S2-08A
- **Subtask:** Create or wire the clock-in API client / mutation
- **Assigned developer:** Ishma-iel Gray
- **Tester:** Saajidah
- **Current QA status:** Passed

## Objective
- Verify that the frontend has a correctly configured clock-in API client or mutation that communicates with the backend using the agreed endpoint, request payload and response contract.

## Acceptance Criteria
- [x] A clock-in API client or mutation is created or correctly connected in the frontend.
- [x] The API client uses the agreed clock-in backend endpoint and HTTP method.
- [x] The correct request payload is sent according to the agreed API contract.
- [x] Successful API responses are handled correctly by the frontend.
- [x] API errors and validation failures are handled without breaking the interface.
- [x] The API client supports the loading and request states required by the clock-in UI.
- [x] The frontend API integration is consistent with the S2-08B backend contract.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the clock-in API client or mutation implementation | API client or mutation exists and is correctly connected to the frontend. | Pass |
| TC-02 | Verify the clock-in API endpoint and HTTP method | Requests use the correct backend endpoint and agreed HTTP method. | Pass |
| TC-03 | Inspect the clock-in request payload | Request contains the required information in the format specified by the API contract. | Pass |
| TC-04 | Test a successful clock-in API response | Frontend correctly receives and handles the successful response. | Pass |
| TC-05 | Test API validation and server errors | Failed requests are handled and appropriate feedback is displayed without crashing. | Pass |
| TC-06 | Test the API client's loading and request behaviour | Loading feedback is handled correctly while the API request is processing. | Pass |

## Linked Bugs
- None.

## Testing History

### 4 December 2026 - Clock-in API client and request handling review
- Tester: Saajidah.
- Test case IDs: TC-01, TC-02, TC-03, TC-04, TC-05, TC-06.
- Branch: Pending developer branch confirmation.
- Commit SHA / Figma version: Commit SHA pending confirmation; approved Figma design `S1-08`.
- Environment: VS Code, local frontend application and browser Developer Tools.
- Preconditions: Developer implementation available for review; S2-08B API contract accessible for comparison. Backend or mocked API responses available for request and response testing.

#### Steps to Reproduce
1. Open the developer's frontend branch in VS Code.
2. Locate the clock-in API service, client or mutation.
3. Review how the clock-in component triggers the API request.
4. Compare the configured endpoint and HTTP method with the agreed S2-08B API contract.
5. Inspect the request payload and verify that the required information is correctly formatted.
6. Use the browser Network tab to inspect the clock-in request and its response.
7. Review how the frontend handles successful API responses.
8. Inspect the handling of validation, server and network errors.
9. Review the loading and submission behaviour while requests are processing.

#### Expected Result
- The frontend contains a correctly configured clock-in API client or mutation.
- Requests use the agreed backend endpoint and HTTP method.
- Request payloads match the documented API contract.
- Successful responses are handled correctly and update the frontend appropriately.
- Validation, server and network errors are handled without breaking the interface.
- Loading feedback is displayed while requests are processing and ends when the request completes.

#### Actual Result
- The clock-in API client or mutation was reviewed and found to be connected to the frontend functionality.
- The configured endpoint and HTTP method were reviewed against the agreed backend API contract.
- The request payload was reviewed for consistency with the expected API structure.
- Successful response handling was reviewed for the appropriate frontend updates.
- Error handling was reviewed for validation and failed API requests.
- Loading and request handling were reviewed for appropriate feedback during API processing.

#### Result
Pass.

#### Bug Reference
- None.

#### Evidence
- Screenshot or reference to the clock-in API client/mutation implementation.
- Browser Network tab showing the clock-in request URL and HTTP method.
- Request payload and response evidence.
- Screenshots of success, error and loading behaviour.
- Relevant browser console or network evidence where necessary.

#### Notes
- This subtask focuses on the frontend API client or mutation, not backend endpoint implementation.
- The endpoint, HTTP method and request payload must match the agreed S2-08B API contract.
- Mocked API responses do not establish successful live backend integration.
- Database persistence and server-side processing belong to S2-08B.
- Passing this subtask does not confirm that the complete S2-08A clock-in functionality has passed QA.
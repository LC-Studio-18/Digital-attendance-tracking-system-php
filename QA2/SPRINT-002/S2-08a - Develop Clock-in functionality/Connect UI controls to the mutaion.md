# ST-05 - Connect UI Controls to the Mutation

## Information
- **Ticket ID:** S2-08A
- **Subtask:** Connect UI controls to the mutation
- **Assigned developer:** Ishma-iel Gray
- **Tester:** Saajidah
- **Current QA status:** Passed

## Objective
- Verify that the clock-in UI controls are correctly connected to the API mutation and that the interface responds appropriately to successful, failed and pending requests.

## Acceptance Criteria
- [x] The clock-in button is connected to the clock-in API mutation.
- [x] Clicking the clock-in button triggers the correct API request.
- [x] The mutation is called with the required information.
- [x] The UI responds appropriately while the mutation is processing.
- [x] Successful mutation responses update the clock-in interface correctly.
- [x] Failed mutation responses display appropriate error feedback.
- [x] The UI controls correctly reflect the mutation's loading and completion states.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the clock-in button's connection to the API mutation | Clock-in button is correctly connected to the intended API mutation. | Pass |
| TC-02 | Click the clock-in button and inspect the resulting API request | Clicking the button triggers the correct clock-in API request. | Pass |
| TC-03 | Verify that the mutation receives the required request information | Mutation receives the information required by the agreed API contract. | Pass |
| TC-04 | Observe the UI while the mutation is processing | Interface displays the appropriate loading state while the request is pending. | Pass |
| TC-05 | Test the UI after a successful mutation response | Interface updates to show the successful clock-in status and relevant timestamp or feedback. | Pass |
| TC-06 | Test the UI after a failed mutation response | Interface displays a clear error message without incorrectly showing a successful clock-in. | Pass |

## Linked Bugs
- None.

## Testing History

### 4 December 2026 - Clock-in UI control and mutation integration review
- Tester: Saajidah.
- Test case IDs: TC-01, TC-02, TC-03, TC-04, TC-05, TC-06.
- Branch: Pending developer branch confirmation.
- Commit SHA / Figma version: Commit SHA pending confirmation; approved Figma design `S1-08`.
- Environment: VS Code, local frontend application and browser Developer Tools.
- Preconditions: Clock-in UI component and API mutation available for review; S2-08B API contract accessible. Backend or mocked API responses available for request and response testing.

#### Steps to Reproduce
1. Open the developer's frontend branch in VS Code.
2. Locate the clock-in UI component and identify the clock-in button.
3. Review the button's click handler and confirm that it calls the intended API mutation.
4. Run the frontend application and open the clock-in page in the browser.
5. Open Developer Tools and select the Network tab.
6. Trigger the clock-in action and inspect the resulting API request.
7. Compare the request URL, HTTP method and payload with the agreed API contract.
8. Observe the interface while the mutation is processing.
9. Review the interface after successful and failed mutation responses.
10. Confirm that the loading state ends and the appropriate feedback is displayed.

#### Expected Result
- The clock-in button is correctly connected to the API mutation.
- Clicking the button triggers the intended API request.
- The mutation receives the required information.
- Loading feedback is displayed while the request is processing.
- Successful responses update the interface correctly.
- Failed requests display appropriate error feedback without incorrectly changing the attendance status.

#### Actual Result
- The clock-in button's connection to the API mutation was reviewed.
- The button interaction and resulting API request were checked.
- The mutation request information was reviewed against the agreed API contract.
- The loading behaviour was reviewed while the request was processing.
- Successful response handling was reviewed for the expected clock-in status and feedback updates.
- Failed response handling was reviewed to ensure appropriate error feedback and prevent misleading success states.

#### Result
Pass.

#### Bug Reference
- None.

#### Evidence
- Screenshot of the clock-in UI.
- Browser Network tab showing the triggered API request.
- Request payload evidence.
- Screenshot of loading behaviour.
- Screenshots of successful and failed response handling.
- Relevant browser console or network evidence where necessary.

#### Notes
- This subtask focuses on connecting the clock-in UI controls to the existing API mutation.
- The existence of an API mutation does not automatically confirm that the clock-in button triggers it correctly.
- Mocked API responses must be distinguished from live backend responses.
- Backend processing and database persistence belong to S2-08B.
- Passing this subtask does not confirm that the complete S2-08A clock-in functionality has passed QA.
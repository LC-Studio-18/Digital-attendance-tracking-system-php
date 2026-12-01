# ST-05 – Connect UI Controls to the Mutation

## Information

- **Ticket ID:** S2-08A
- **Subtask:** Connect UI Controls to the Mutation
- **Assigned developer:** Ishma-iel Gray
- **Tester:** Saajidah
- **Current QA status:** Not Started

## Objective

- Verify that the clock-in UI controls are connected to the appropriate API mutation.
- Confirm that clicking the Clock In button triggers the clock-in request.
- Check that the UI responds correctly while the mutation is being processed.
- Verify that successful and unsuccessful mutation responses are reflected appropriately in the interface.
- Ensure that UI controls remain stable and behave correctly during API operations.

## Acceptance Criteria

- [x] Clock In button is connected to the clock-in API mutation.
- [x] Clicking the Clock In button triggers the appropriate API request.
- [x] Loading state is displayed while the mutation is processing.
- [x] UI controls respond appropriately during an active request.
- [ ] Successful mutation responses update the relevant client-side state.
- [ ] Failed mutation responses display appropriate error feedback.
- [ ] The interface remains stable after successful and unsuccessful requests.
- [ ] UI controls do not trigger unintended or unnecessary API requests.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Inspect the connection between the Clock In button and API mutation. | Clock In button is correctly connected to the intended mutation. | Not Started |
| TC-02 | Click the Clock In button. | Clicking the button triggers the expected API request. | Not Started |
| TC-03 | Observe the UI while the mutation is processing. | Loading feedback is displayed and controls respond appropriately. | Not Started |
| TC-04 | Simulate a successful mutation response. | Clock-in status and timestamp update correctly, with success feedback displayed. | Not Started |
| TC-05 | Simulate a failed mutation response. | Appropriate error feedback is displayed and the UI remains stable. | Not Started |
| TC-06 | Interact with the UI after a completed mutation. | Controls return to the appropriate state and the interface remains functional. | Not Started |
| TC-07 | Check whether unintended API requests are triggered. | Only the intended user action triggers the clock-in mutation. | Not Started |

## Linked Bugs

- [Add bug references here if issues are identified during testing.]

## Testing History

### [Date] – Initial UI Control and Mutation Integration Review

- **Tester:** Saajidah
- **Test Case IDs:** [TC-01, TC-02, etc.]
- **Branch:** [Developer branch]
- **Commit SHA:** [Commit SHA]
- **API Endpoint:** [Record the endpoint]
- **HTTP Method:** [Record the method]
- **Environment:** [Browser, operating system and local development environment]
- **Preconditions:** Clock-in UI component, client-side state management and API client/mutation are available.

#### Steps to Reproduce

1. Open the project in the designated testing environment.
2. Navigate to the clock-in interface.
3. Inspect the Clock In button and verify that it is connected to the clock-in mutation.
4. Open the browser's Developer Tools and navigate to the Network tab.
5. Select Fetch/XHR to monitor API requests.
6. Click the Clock In button.
7. Observe whether the expected API request is triggered.
8. Observe the loading state while the request is processing.
9. Simulate or trigger a successful API response and inspect the resulting UI changes.
10. Simulate or trigger a failed API response and inspect the error feedback.
11. Verify that the interface returns to the appropriate state after the operation completes.
12. Check that unintended API requests are not triggered by unrelated UI interactions.

#### Expected Result

- Clock In button correctly triggers the clock-in mutation.
- The expected API request is sent when the user clicks the button.
- Loading feedback is displayed while the request is processing.
- Successful responses update the clock-in status and timestamp.
- Success feedback is displayed after a successful operation.
- Failed requests display appropriate error messages.
- The UI remains stable and responsive.
- No unintended API requests are triggered.

#### Actual Result

[Record actual observations and behaviour after testing.]

#### Result

Not Run

#### Bug Reference

[Add linked bug references if applicable.]

#### Evidence

- [Screenshot of clock-in interface]
- [Browser Network tab showing the triggered API request]
- [Screenshot of loading state]
- [Screenshot of successful mutation response]
- [Screenshot of error feedback]
- [Relevant component code or commit reference]

#### Notes

- This subtask focuses on connecting frontend UI controls to the existing API mutation.
- A visible Clock In button does not prove that it is connected to the mutation.
- Verify the actual API request through the browser Network tab.
- If the backend is unavailable, mock responses may be used to verify frontend behaviour, but live API integration must remain Blocked.
- Do not confuse a successful button click with a successful attendance record.
- Verify that the UI handles both successful and unsuccessful mutation responses.
- Preventing duplicate clock-in requests should be assessed against the relevant S2-10 frontend requirements.
- Backend timestamp generation, validation and database persistence are outside this frontend subtask.
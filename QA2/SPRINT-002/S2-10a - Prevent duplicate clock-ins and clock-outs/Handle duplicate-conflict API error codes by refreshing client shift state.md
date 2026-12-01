# ST-03 - Handle Duplicate/Conflict API Error Codes by Refreshing Client Shift State

## Information
- **Ticket ID:** S2-09B
- **Subtask:** Handle Duplicate/Conflict API Error Codes by Refreshing Client Shift State
- **Assigned developer:** Yaghya Abdul
- **Tester:** Saajidah
- **Current QA status:** Not Started

## Objective
- Ensure the frontend correctly handles duplicate or conflict responses from the backend when a clock-in or clock-out request cannot be completed.
- Automatically retrieve the employee's latest attendance status after a conflict so that the interface reflects the actual server-side shift state.
- Display clear feedback to the employee when a duplicate or conflicting action is detected.

## Acceptance Criteria
- [ ] The frontend recognises the agreed duplicate/conflict API response, such as HTTP 409 Conflict.
- [ ] An appropriate message is displayed when a duplicate clock-in or clock-out request is rejected.
- [ ] The application automatically requests the employee's latest attendance status after receiving a conflict response.
- [ ] The displayed attendance status updates to match the latest server-side state.
- [ ] Clock-in and clock-out controls reflect the refreshed attendance state.
- [ ] The application does not continue displaying outdated attendance information after a conflict.
- [ ] The interface does not repeatedly submit the same rejected request while refreshing the status.
- [ ] If the status refresh fails, the application displays appropriate feedback and does not enable controls based on an assumed attendance state.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Trigger a clock-in request that receives a 409 Conflict response | The frontend recognises the conflict and displays an appropriate duplicate/conflict message | Not Run |
| TC-02 | Trigger a clock-out request that receives a 409 Conflict response | The frontend recognises the conflict and displays an appropriate duplicate/conflict message | Not Run |
| TC-03 | Receive a conflict response after the employee has already clocked in elsewhere | The application automatically retrieves the latest attendance status and updates the interface to clocked in | Not Run |
| TC-04 | Receive a conflict response after the employee has already clocked out elsewhere | The application automatically retrieves the latest attendance status and updates the interface to clocked out | Not Run |
| TC-05 | Observe the clock-in/clock-out controls after the status refresh | Only the action appropriate to the latest attendance state is enabled | Not Run |
| TC-06 | Observe the Network tab after receiving a conflict response | A status refresh request is triggered, and the rejected clock-in/clock-out action is not repeatedly submitted | Not Run |
| TC-07 | Simulate a conflict response followed by a failed status refresh | An appropriate error or recovery message is displayed and controls are not enabled using an assumed state | Not Run |
| TC-08 | Receive a conflict response while the original request is processing | The application handles the response correctly, updates the interface, and does not leave the relevant controls permanently locked | Not Run |

## Linked Bugs
- None recorded. Add a bug reference if testing identifies an issue.

## Testing History

### Initial QA Assessment - Pending Runtime Testing
- Tester: Saajidah.
- Test case IDs: TC-01 to TC-08.
- Branch: Pending confirmation.
- Commit SHA / Figma version: Pending confirmation.
- Environment: Pending confirmation.
- Preconditions:
  - Clock-in and clock-out frontend controls are implemented.
  - The backend duplicate/conflict response is available or controlled test responses have been configured.
  - The attendance status endpoint is available.
  - A valid test employee account is available.
  - Browser Developer Tools are available for monitoring network requests.

#### Steps to Reproduce
1. Open the attendance application.
2. Log in using a test employee account.
3. Navigate to the clock-in/clock-out interface.
4. Open Chrome Developer Tools using `F12`.
5. Select the Network tab.
6. Ensure the employee's current attendance status is known.
7. Use an approved test method to trigger a clock-in or clock-out request that receives an HTTP 409 Conflict response.
8. Observe whether the application displays an appropriate conflict or duplicate-action message.
9. Check the Network tab to see whether the application automatically sends a request to retrieve the latest attendance status.
10. Check whether the displayed attendance status updates to match the latest server response.
11. Observe whether the correct clock-in or clock-out control becomes available after the refresh.
12. Repeat the test for both clock-in and clock-out conflict scenarios.
13. Simulate a failed status refresh after a conflict response.
14. Observe whether the application displays appropriate feedback and prevents controls from becoming enabled using an assumed attendance state.
15. Record the actual results and capture relevant screenshots or Network tab evidence.

#### Expected Result
- The frontend identifies the agreed conflict response from the backend.
- The employee receives a clear message explaining that the requested action could not be completed because their attendance state has changed or the action has already been recorded.
- The application automatically retrieves the latest attendance status.
- The interface updates to reflect the server-side attendance state.
- Only the valid clock-in or clock-out action becomes available.
- If the status refresh fails, the application does not enable controls using outdated or assumed information.

#### Actual Result
- Pending runtime testing.

#### Result
Not Run

#### Bug Reference
- No confirmed bugs recorded at this stage.

#### Evidence
- Network tab screenshot showing the HTTP 409 Conflict response.
- Screenshot showing the duplicate/conflict message displayed to the employee.
- Network tab screenshot showing the automatic attendance status refresh request.
- Screenshot showing the updated attendance status and correct controls.
- Evidence of the error state if the status refresh fails.

#### Notes
- **HTTP 409 Conflict:** A response indicating that the request conflicts with the current state of the resource. In this project, it may be used when an employee attempts a duplicate clock-in or clock-out.
- **State refresh:** Retrieving the latest attendance information from the backend so the frontend can correct its displayed state.
- The frontend must use the actual API response structure and agreed error codes. Confirm the response contract with the backend developer before testing.
- Do not assume every API error is a 409 Conflict. Other errors should be handled according to the agreed API contract.
- A conflict response does not automatically mean the status refresh succeeded. Verify the follow-up status request separately.
- This subtask focuses on frontend conflict recovery and state synchronization. Database constraints, transaction locking and server-side duplicate validation belong to the backend implementation.
- Do not mark the subtask as Pass until the conflict response, automatic status refresh and updated interface have all been verified.
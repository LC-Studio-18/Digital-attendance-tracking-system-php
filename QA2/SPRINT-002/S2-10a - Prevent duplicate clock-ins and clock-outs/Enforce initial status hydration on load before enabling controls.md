# ST-02 - Enforce Initial Status Hydration on Load Before Enabling Controls

## Information
- **Ticket ID:** S2-10a
- **Subtask:** Enforce Initial Status Hydration on Load Before Enabling Controls
- **Assigned developer:** Yaghya Abdul
- **Tester:** Saajidah
- **Current QA status:** Not Started

## Objective
- Ensure the attendance interface retrieves the employee's latest shift status when the page loads or when the employee returns to the application.
- Prevent clock-in and clock-out controls from becoming enabled until the initial status has been successfully retrieved and processed.

## Acceptance Criteria
- [ ] The application requests the employee's latest attendance status when the attendance page loads.
- [ ] Clock-in and clock-out controls remain disabled while the initial status is loading.
- [ ] The correct attendance status is retrieved and displayed before enabling the appropriate control.
- [ ] An employee who is clocked out can access the valid clock-in action.
- [ ] An employee who is clocked in can access the valid clock-out action.
- [ ] Refreshing the page retrieves the latest attendance status instead of relying on outdated client-side state.
- [ ] If the status request fails, the application does not enable controls using an assumed or default attendance state.
- [ ] Appropriate loading or error feedback is displayed while the status is being retrieved or if retrieval fails.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Open the attendance page for the first time | The application requests the employee's latest attendance status before enabling controls | Not Run |
| TC-02 | Observe clock-in and clock-out controls while the initial status request is processing | Both controls remain disabled until the status has been retrieved and processed | Not Run |
| TC-03 | Load the page when the employee is clocked out | The correct clocked-out status is displayed and only the valid clock-in action is enabled | Not Run |
| TC-04 | Load the page when the employee is clocked in | The correct clocked-in status is displayed and only the valid clock-out action is enabled | Not Run |
| TC-05 | Refresh the page while the employee is clocked in | The application retrieves the latest status and displays the correct clock-in/clock-out controls | Not Run |
| TC-06 | Refresh the page while the employee is clocked out | The application retrieves the latest status and displays the correct clock-in/clock-out controls | Not Run |
| TC-07 | Simulate an unsuccessful initial status request | Controls remain disabled and an appropriate error message or recovery option is displayed | Not Run |
| TC-08 | Delay the initial status response to simulate a slow connection | Controls remain disabled until the latest status is received and processed | Not Run |
| TC-09 | Change the employee's attendance status in another tab or device, then reload the original page | The original page retrieves and displays the latest server-side status rather than using stale information | Not Run |

## Linked Bugs
- None recorded. Add a bug reference if testing identifies an issue.

## Testing History

### Initial QA Assessment - Pending Runtime Testing
- Tester: Saajidah.
- Test case IDs: TC-01 to TC-09.
- Branch: Pending confirmation.
- Commit SHA / Figma version: Pending confirmation.
- Environment: Pending confirmation.
- Preconditions:
  - Clock-in and clock-out controls are implemented.
  - The attendance status endpoint is available or suitable controlled test responses have been configured.
  - A valid test employee account is available.
  - Browser Developer Tools are available for monitoring network requests.

#### Steps to Reproduce
1. Open the attendance application.
2. Log in using a test employee account.
3. Navigate to the attendance page.
4. Open Chrome Developer Tools using `F12`.
5. Select the Network tab.
6. Reload the attendance page.
7. Observe whether the application sends a request to retrieve the employee's current attendance status.
8. While the request is processing, observe whether the clock-in and clock-out controls remain disabled.
9. Wait for the status request to complete.
10. Check whether the displayed attendance status matches the response received.
11. Check whether only the appropriate clock-in or clock-out action becomes enabled.
12. Repeat the test with an employee who has an active shift and another employee who has already clocked out.
13. Refresh the page in both attendance states and check whether the correct status is retrieved again.
14. Simulate a failed or delayed status request using an approved testing method.
15. Observe whether the controls remain disabled and whether appropriate feedback is displayed.
16. Record the results and attach screenshots or Network tab evidence.

#### Expected Result
- The application retrieves the latest attendance status when the page loads or refreshes.
- Clock-in and clock-out controls remain disabled until the initial status request has completed successfully.
- The correct attendance state is displayed.
- Only the action appropriate to the employee's current attendance state is enabled.
- If the status cannot be retrieved, the application does not assume that the employee is clocked in or clocked out.

#### Actual Result
- Pending runtime testing.

#### Result
Not Run

#### Bug Reference
- No confirmed bugs recorded at this stage.

#### Evidence
- Network tab screenshot showing the initial attendance status request.
- Screenshot showing controls disabled while the status is loading.
- Screenshot showing the correct controls after status retrieval.
- Evidence of the refreshed page displaying the latest attendance state.
- Screenshot showing the error or recovery state if the status request fails.

#### Notes
- **Status hydration** means loading the latest attendance information from the backend into the frontend when the page opens.
- The frontend should not assume an employee is clocked in or clocked out based on a default value or previously stored state.
- A page refresh should retrieve the latest status from the server rather than simply reusing potentially outdated information.
- A failed status request should not result in the wrong clock-in or clock-out action becoming available.
- TC-09 checks synchronization between tabs or devices. It does not replace the separate testing required for HTTP 409 Conflict handling.
- This subtask focuses on initial status retrieval and control availability. Request locking and debouncing are covered separately.
- Do not mark the subtask as Pass until the relevant behaviour has been tested and supported by evidence.
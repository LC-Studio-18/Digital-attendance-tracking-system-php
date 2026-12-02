# ST-01 – Create/Wire Up Clock-out Button and Post-Clock-out Confirmation State

## Information

- **Ticket ID:** S2-09A
- **Subtask:** Create/Wire Up Clock-out Button and Post-Clock-out Confirmation State
- **Assigned developer:** Nhlakanipho Luthuli
- **Tester:** Saajidah
- **Current QA status:** Not Started

## Objective

Verify that the clock-out button is correctly created and connected to the frontend clock-out functionality.

The button should only be displayed when the employee is currently clocked in. When clicked, it should trigger the appropriate backend API request and display a loading state while the request is being processed.

After a successful clock-out, the interface should transition out of the active clocked-in state and display a confirmation message with the recorded clock-out timestamp and shift duration, where provided by the backend.

The interface should also handle unsuccessful requests without displaying a false success message or leaving the attendance status in an incorrect state.

## Acceptance Criteria

- [ ] Clock-out button is displayed when the employee is currently clocked in.
- [ ] Clock-out button matches the approved Figma design.
- [ ] Clock-out button is connected to the appropriate frontend action or API mutation.
- [ ] Clicking the button triggers the clock-out API request.
- [ ] A loading or disabled state is displayed while the request is processing.
- [ ] The interface prevents repeated submissions while the request is processing.
- [ ] Successful clock-out updates the interface to show that the employee is no longer clocked in.
- [ ] A clear confirmation message is displayed after successful clock-out.
- [ ] The recorded clock-out timestamp is displayed correctly when returned by the backend.
- [ ] Shift duration is displayed correctly when provided by the backend.
- [ ] The interface does not display a success confirmation when the request fails.
- [ ] The existing attendance interface remains stable after an unsuccessful request.

## Test Cases

| Test Case ID | Test Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-01 | Check whether the clock-out button is displayed when the employee is clocked in. | The clock-out button is visible when an active clock-in session exists. | [To be completed] | Not Started |
| TC-02 | Check whether the clock-out button is hidden or unavailable when the employee is not clocked in. | The employee cannot clock out when there is no active clock-in session. | [To be completed] | Not Started |
| TC-03 | Compare the clock-out button with the approved Figma design. | The button's appearance, text, placement and styling match the approved design. | [To be completed] | Not Started |
| TC-04 | Click the clock-out button. | The correct clock-out action is triggered and a backend API request is sent. | [To be completed] | Not Started |
| TC-05 | Observe the interface while the clock-out request is processing. | A loading indicator or disabled button is displayed. | [To be completed] | Not Started |
| TC-06 | Attempt to click the clock-out button repeatedly while the request is processing. | Repeated submissions are prevented while the first request is pending. | [To be completed] | Not Started |
| TC-07 | Test a successful clock-out request. | The interface updates from the active clocked-in state to the clocked-out state. | [To be completed] | Not Started |
| TC-08 | Check the post-clock-out confirmation message. | A clear confirmation message informs the employee that clock-out was successful. | [To be completed] | Not Started |
| TC-09 | Check the displayed clock-out timestamp. | The timestamp matches the value returned by the backend and is displayed in the expected format. | [To be completed] | Not Started |
| TC-10 | Check the displayed shift duration when provided by the backend. | The correct shift duration is displayed. | [To be completed] | Not Started |
| TC-11 | Simulate or test a failed clock-out request. | An appropriate error message is displayed and no false success confirmation appears. | [To be completed] | Not Started |
| TC-12 | Check the attendance interface after a failed request. | The interface remains stable and does not incorrectly change the employee's attendance status. | [To be completed] | Not Started |

## Linked Bugs

| Bug ID | Description | Severity | Status |
|---|---|---|---|
| [Bug ID] | [Describe any issue found with the clock-out button, API connection or confirmation state.] | [Low/Medium/High/Critical] | [Open/In Progress/Resolved] |

## Testing History

### Test Run 1

- **Date:** [Date]
- **Tester:** [Your name]
- **Environment:** [Local/Staging]
- **Browser:** [Chrome/Firefox/Edge/Other]
- **Test Cases Executed:** [TC numbers]
- **Overall Result:** Not Run

**Steps to Reproduce / Testing Steps:**

1. Open the attendance application.
2. Log in using a test employee account.
3. Ensure that the employee has an active clock-in session.
4. Navigate to the attendance page or area containing the clock-out control.
5. Check whether the clock-out button is displayed.
6. Compare the button with the approved Figma design.
7. Open the browser's Developer Tools and select the Network tab.
8. Click the clock-out button.
9. Observe whether a backend API request is triggered.
10. Check whether the button displays a loading or disabled state.
11. After a successful response, check whether the interface updates to the clocked-out state.
12. Verify the confirmation message, timestamp and shift duration, where available.
13. Repeat the test using a controlled failed-request scenario to check the error message and interface behaviour.

**Expected Result:**

- The clock-out button is displayed for an employee with an active session.
- Clicking the button triggers the correct backend request.
- A loading or disabled state appears while processing.
- A successful response updates the interface to the clocked-out state.
- A confirmation message and relevant shift information are displayed.
- A failed request produces an appropriate error message without incorrectly updating the interface.

**Actual Result:**

[Record what happened during testing. Include the button behaviour, API request, loading state, confirmation message, timestamp, duration and error handling.]

**Result:** Not Run

**Bug Reference:** [Enter bug ID if applicable]

**Evidence:**

- [Screenshot of the clock-out button]
- [Screenshot showing the loading state]
- [Screenshot of the successful clock-out confirmation]
- [Screenshot showing the timestamp and shift duration]
- [Screenshot of the Network tab showing the API request and response]
- [Screenshot of the error state, if applicable]

## Notes

- The clock-out button should only be available when an active clock-in session exists.
- A visible button does not automatically mean it is connected to the backend.
- Check the browser Network tab to confirm that clicking the button actually triggers the expected API request.
- A loading state should prevent repeated submissions while the request is still processing.
- The confirmation message should only appear after a successful backend response.
- The timestamp and duration should be checked against the backend response. Do not assume the frontend generates or saves these values.
- If mock data is being used, record that the result is based on mocked behaviour rather than a live backend integration.
- Backend timestamp generation, persistence and server-side validation are outside this frontend subtask.
- If the backend clock-out endpoint or API contract is not ready, record the dependency as a blocker or limitation instead of marking the affected tests as passed.
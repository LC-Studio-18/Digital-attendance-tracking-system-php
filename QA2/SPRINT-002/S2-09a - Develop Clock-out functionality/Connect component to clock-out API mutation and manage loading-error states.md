# ST-02 – Connect Component to Clock-out API Mutation and Manage Loading/Error States

## Information

- **Ticket ID:** S2-09A
- **Subtask:** Connect Component to Clock-out API Mutation and Manage Loading/Error States
- **Assigned developer:** Nhlakanipho Luthuli
- **Tester:** Saajidah
- **Current QA status:** Not Started

## Objective

Verify that the clock-out component is connected to the correct backend API mutation and that the frontend manages the loading and error states correctly.

When an employee clicks the clock-out button, the frontend should send the appropriate request to the backend. While the request is processing, the interface should display a loading or disabled state to prevent repeated submissions.

If the request succeeds, the interface should update accordingly. If the request fails because of a network issue, validation error or missing active clock-in session, the employee should receive a clear error message and the interface should remain stable.

## Acceptance Criteria

- [ ] The clock-out component is connected to the correct backend API mutation.
- [ ] The correct API endpoint and HTTP method are used.
- [ ] The request sends the required information according to the agreed API contract.
- [ ] Clicking the clock-out button triggers the API request.
- [ ] A loading state is displayed while the request is processing.
- [ ] The clock-out button is disabled or protected against repeated submissions while loading.
- [ ] A successful API response updates the frontend attendance state.
- [ ] A successful response displays the appropriate confirmation.
- [ ] API errors are handled without breaking the interface.
- [ ] Network errors display a clear, user-friendly message.
- [ ] Validation errors display an appropriate message.
- [ ] The loading state ends after the request succeeds or fails.
- [ ] The employee can retry when appropriate after a failed request.

## Test Cases

| Test Case ID | Test Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-01 | Review the clock-out API connection. | The component uses the correct backend API mutation. | [To be completed] | Not Started |
| TC-02 | Check the API endpoint and HTTP method. | They match the agreed API contract. | [To be completed] | Not Started |
| TC-03 | Check the request payload. | Required information is sent in the expected format. | [To be completed] | Not Started |
| TC-04 | Click the clock-out button. | The correct API request is triggered. | [To be completed] | Not Started |
| TC-05 | Observe the interface while the API request is processing. | A loading indicator or disabled state is displayed. | [To be completed] | Not Started |
| TC-06 | Attempt another clock-out submission while the first request is processing. | Repeated submissions are prevented. | [To be completed] | Not Started |
| TC-07 | Test a successful API response. | The frontend updates to reflect the successful clock-out. | [To be completed] | Not Started |
| TC-08 | Test a backend validation error. | An appropriate user-friendly validation message is displayed. | [To be completed] | Not Started |
| TC-09 | Test a request when no active clock-in session exists. | The backend error is handled and an appropriate message is displayed. | [To be completed] | Not Started |
| TC-10 | Simulate a network failure. | A clear network error message is displayed and the interface remains stable. | [To be completed] | Not Started |
| TC-11 | Check the loading state after a failed request. | The loading state ends and the button becomes available again when retrying is appropriate. | [To be completed] | Not Started |
| TC-12 | Retry the clock-out request after a recoverable failure. | The employee can retry and the request is handled correctly. | [To be completed] | Not Started |
| TC-13 | Check whether an error incorrectly changes the attendance status. | The employee's displayed attendance state remains accurate after a failed request. | [To be completed] | Not Started |
| TC-14 | Check the browser console and Network tab for errors. | No unexpected frontend errors or incorrect API requests occur. | [To be completed] | Not Started |

## Linked Bugs

| Bug ID | Description | Severity | Status |
|---|---|---|---|
| [Bug ID] | [Describe any issue found with the API connection, loading state or error handling.] | [Low/Medium/High/Critical] | [Open/In Progress/Resolved] |

## Testing History

### Test Run 1

- **Date:** [Date]
- **Tester:** [Your name]
- **Environment:** [Local/Staging]
- **Browser:** [Chrome/Firefox/Edge/Other]
- **Testing Type:** API Integration / Frontend Functional Testing
- **Test Cases Executed:** [TC numbers]
- **Overall Result:** Not Run

**Steps to Reproduce / Testing Steps:**

1. Open the attendance application.
2. Log in using a test employee account.
3. Ensure that the employee has an active clock-in session.
4. Navigate to the clock-out button.
5. Open the browser's Developer Tools by pressing F12.
6. Select the Network tab and filter by Fetch/XHR.
7. Click the clock-out button.
8. Check whether the correct API request appears in the Network tab.
9. Inspect the request URL, HTTP method, payload and response.
10. Observe whether the interface displays a loading or disabled state.
11. Check whether the interface updates after a successful response.
12. Test a controlled validation error or failed request.
13. Check whether the correct error message is displayed.
14. Check whether the loading state ends after the failed request.
15. If appropriate, retry the request and observe the result.
16. Check the browser console for unexpected errors.

**Expected Result:**

- The correct clock-out API request is triggered.
- The request matches the agreed API contract.
- A loading state is displayed while processing.
- Repeated submissions are prevented.
- Successful requests update the attendance interface.
- Failed requests display appropriate error messages.
- The interface remains stable after errors.
- The employee can retry when appropriate.

**Actual Result:**

[Record what happened during testing. Include the API request, response, loading behaviour, error messages and retry behaviour.]

**Result:** Not Run

**Bug Reference:** [Enter bug ID if applicable]

**Evidence:**

- [Screenshot of the Network tab showing the clock-out request]
- [Screenshot of the request payload]
- [Screenshot of the successful API response]
- [Screenshot of the loading state]
- [Screenshot of the error message]
- [Screenshot of the browser console, if an issue occurs]

## Notes

- A button that looks correct does not automatically mean it is connected to the backend.
- Use the Network tab to confirm that the request is actually being sent.
- Compare the endpoint, method, payload and response against the agreed API contract.
- A loading state should remain visible until the request completes.
- Repeated submissions should be prevented while a request is processing.
- A failed request must not display a successful clock-out confirmation.
- The frontend should not independently assume that the employee has clocked out before receiving a successful backend response.
- A network failure and a backend validation error are different situations and should be handled appropriately.
- A failed request should not leave the interface permanently stuck in a loading state.
- If the backend endpoint is unavailable, record the issue as a dependency or blocker. Do not treat a mocked API response as proof of successful live integration.
- Backend clock-out timestamp generation, persistence and server-side validation are outside this frontend subtask.
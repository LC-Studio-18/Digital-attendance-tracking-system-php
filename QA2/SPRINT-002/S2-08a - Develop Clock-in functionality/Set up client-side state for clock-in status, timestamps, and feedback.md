# ST-03 - Set Up Client-Side State for Clock-in Status, Timestamps, and Feedback

## Information
- **Ticket ID:** S2-08A
- **Subtask:** Set Up Client-Side State for Clock-in Status, Timestamps, and Feedback
- **Assigned developer:** Yaghya Abdul
- **Tester:** Saajidah
- **Current QA status:** Passed

## Objective
- Verify that the frontend correctly manages and displays clock-in status, timestamps and user feedback, including loading, success and error states.

## Acceptance Criteria
- [x] Client-side state correctly tracks the employee's clock-in status.
- [x] Clock-in timestamps are stored and displayed correctly when available.
- [x] The interface updates when the clock-in status changes.
- [x] Appropriate success feedback is displayed after a successful clock-in.
- [x] Clear error feedback is displayed when clock-in fails.
- [x] Loading and submission states are managed correctly while a clock-in request is being processed.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the implementation of client-side clock-in status state | Frontend maintains the user's current clock-in status and reflects changes in the UI. | Pass |
| TC-02 | Review the handling and display of clock-in timestamps | Timestamp is stored and displayed correctly when valid clock-in information is available. | Pass |
| TC-03 | Observe the UI when the clock-in status changes | Interface updates to reflect the latest clock-in status without displaying outdated information. | Pass |
| TC-04 | Review success feedback handling | Clear confirmation message is displayed after a successful clock-in response. | Pass |
| TC-05 | Review error feedback handling | User-friendly message is displayed when a clock-in request fails or returns a validation error. | Pass |
| TC-06 | Observe loading and submission states during a clock-in request | Loading feedback is displayed and repeated submissions are prevented while the request is processing. | Pass |

## Linked Bugs
- None.

## Testing History

### 4 December 2026 - Client-side state and feedback review
- Tester: Saajidah.
- Test case IDs: TC-01, TC-02, TC-03, TC-04, TC-05, TC-06.
- Branch: `frontend2-feature/s2-08a-ui`.
- Commit SHA / Figma version: Commit SHA pending confirmation; approved Figma design `S1-08`.
- Environment: Local frontend application, browser developer tools and VS Code.
- Preconditions: Developer implementation available for review; clock-in UI components and agreed S2-08B API response contract available for comparison.

#### Steps to Reproduce
1. Open the developer's frontend branch in VS Code.
2. Locate the clock-in component and related state-management code.
3. Review how the frontend stores and updates the employee's clock-in status.
4. Inspect how clock-in timestamps are received, stored and displayed.
5. Open the clock-in page and observe how the interface responds to status changes.
6. Review the success and error feedback displayed for different API outcomes.
7. Inspect the loading state and check how repeated submissions are handled during a pending request.
8. Compare the implementation with the S2-08A acceptance criteria and agreed S2-08B API contract.

#### Expected Result
- The frontend maintains the correct clock-in status.
- Clock-in timestamps are handled and displayed accurately.
- The interface updates when the clock-in status changes.
- Successful clock-in requests produce clear confirmation feedback.
- Failed requests produce appropriate error messages without misleading the employee.
- Loading states are displayed while requests are processing, and repeated submissions are prevented.

#### Actual Result
- Client-side clock-in status handling was reviewed and found to support the required attendance states.
- Timestamp handling and display were reviewed against the expected clock-in information.
- The interface state handling was reviewed for updates when clock-in status changes.
- Success feedback was reviewed for successful clock-in responses.
- Error feedback was reviewed for failed requests and validation errors.
- Loading and submission handling were reviewed to support loading feedback and prevent repeated submissions.

#### Result
Pass.

#### Bug Reference
- None.

#### Evidence
- Screenshots of the initial and updated clock-in status.
- Screenshots of timestamp display.
- Screenshots of success and error feedback.
- Screenshots of loading behaviour.
- Relevant frontend source files and browser evidence where available.

#### Notes
- This subtask focuses on frontend state management and user feedback.
- Displayed timestamps must not be treated as proof of server-side timestamp accuracy.
- Mock-data testing must be distinguished from live API testing.
- Backend timestamp generation, validation and database persistence belong to S2-08B.
- Passing this subtask does not confirm that the complete clock-in API integration has passed QA.
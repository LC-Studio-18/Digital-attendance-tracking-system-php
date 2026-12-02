# S2-27 – Test Error Handling

## Information

- **Ticket ID:** S2-27
- **Tester:** Michaela Maart
- **Current QA status:** Testing In Progress

## Objective

Verify that the Employee Dashboard handles loading states and network failures correctly. Confirm that users receive appropriate feedback when attendance data is loading or when the network connection is unavailable.

## Subtasks

- [x] Test Loading State: Verify that the loading message appears while dashboard data is being retrieved.
- [x] Test Network Failure: Simulate a network failure and confirm that an appropriate offline/error message is displayed.
- [x] Test Network Recovery: Restore the network connection and verify that the dashboard loads normally again.
- [ ] Verify Troubleshoot Action: Confirm that the Troubleshoot button works as expected once the feature has been completed by the developer.
- [ ] Capture and Attach Evidence: Save screenshots showing the loading and network error states.

## Acceptance Criteria

- [x] A loading message is displayed while dashboard data is being retrieved.
- [x] The dashboard displays an appropriate message when the network connection is unavailable.
- [x] The dashboard can load normally again after the network connection is restored.
- [ ] The Troubleshoot action works correctly once implemented.
- [ ] Loading and error-state screenshots are captured and attached.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| EH-TC-01 | Verify loading state using Slow 3G | Loading message appears while dashboard data is retrieved | PASS |
| EH-TC-02 | Simulate network failure using Offline mode | An appropriate offline/error message is displayed | PASS |
| EH-TC-03 | Verify Troubleshoot button | Troubleshoot action provides the expected assistance | PENDING – Feature still in development |
| EH-TC-04 | Restore network connection | Dashboard loads normally after the connection is restored | PASS |

## Testing Observations

### Loading State Testing

- Opened the Employee Dashboard.
- Opened the browser Developer Tools.
- Navigated to the Network tab.
- Changed network throttling to Slow 3G.
- Refreshed the dashboard.
- Observed the loading message while the dashboard data was being retrieved.

**Observed message:** "Loading attendance data…"

**Result:** PASS – The loading message appeared before the dashboard loaded successfully.

### Network Failure Testing

- Opened the Network tab in Developer Tools.
- Changed network throttling to Offline.
- Refreshed the Employee Dashboard.
- Observed the page while the network connection was unavailable.

**Observation:**

- The dashboard displayed an offline/error message.
- A Troubleshoot button was visible.
- The expected dashboard content did not load while offline.

**Result:** PASS – The offline/error message was displayed when the network connection was unavailable.

### Troubleshoot Button Observation

- Clicked the Troubleshoot button while the browser was still offline.
- The cursor briefly displayed a loading indicator.
- No further visible action occurred.

**Observation:**

The developer has confirmed that the Troubleshoot page is still being developed and will be added later.

**Result:** PENDING – Final testing cannot be completed until the Troubleshoot feature is implemented.

### Network Recovery Testing

- Changed network throttling from Offline to No throttling.
- Refreshed the Employee Dashboard.
- Checked whether the dashboard returned to its normal state.

**Observation:**

- The dashboard loaded successfully.
- Dashboard content was visible again.
- No persistent offline message remained.

**Result:** PASS – The dashboard recovered successfully after the network connection was restored.

## Testing History

### 2 December 2026 – QA Testing

**Tester:** Michaela Maart

**Ticket:** S2-27 – Test Error Handling

**Environment:**
- Operating System: Windows
- Development environment: Local development environment
- Browser: Microsoft Edge
- Network testing: Slow 3G and Offline modes
- Data: Test staff data

### Expected Result

- The dashboard should display a loading message while attendance data is being retrieved.
- An appropriate error or offline message should appear when the network connection fails.
- Users should receive appropriate feedback when the dashboard cannot retrieve data.
- The Troubleshoot action should provide the expected assistance once implemented.
- The dashboard should return to its normal state after the network connection is restored.

### Actual Result

- The loading message appeared when Slow 3G was enabled.
- The dashboard loaded successfully after the loading process.
- An offline/error message appeared when Offline mode was enabled.
- The Troubleshoot button was visible, but the feature is still being developed.
- The dashboard returned to its normal state after the network connection was restored.

### Overall Result

**Testing In Progress**

The loading state, network failure message and network recovery were successfully tested.

The only outstanding item is the Troubleshoot functionality, which is still being developed.

Final verification must be completed once the developer implements the Troubleshoot feature.

### Bug Reference

- No confirmed loading-state defect identified.
- No confirmed network recovery defect identified.
- Troubleshoot functionality is pending development.
- No bug report raised for the Troubleshoot button at this stage because the feature is not yet complete.

### Evidence

- **EH-01:** Employee Dashboard displaying the loading message while Slow 3G is enabled.
- **EH-02:** Employee Dashboard displaying the offline/error message while Offline mode is enabled.
- **EH-03:** Employee Dashboard successfully loaded after restoring the network connection.

**Evidence status:** Screenshots still need to be captured and attached.

### Notes

- Testing was performed using the browser's Developer Tools Network throttling.
- Slow 3G was used to test the loading state.
- Offline mode was used to simulate a network failure.
- No throttling was restored to test network recovery.
- The Troubleshoot feature is still under development.
- Testing was limited to the frontend.

## Outstanding Testing Actions

- [ ] Capture and attach EH-01 loading-state screenshot.
- [ ] Capture and attach EH-02 offline/error-state screenshot.
- [ ] Capture and attach EH-03 successful recovery screenshot.
- [ ] Wait for the developer to complete the Troubleshoot feature.
- [ ] Test the Troubleshoot action after implementation.
- [ ] Update the ticket after final verification.
- [ ] Confirm branch name and commit SHA.

**Final QA Status:** Testing In Progress
# S2-27 – Test Error Handling

## Information

- **Ticket ID:** S2-27
- **Tester:** Michaela Maart
- **Assigned Developer:** Not recorded
- **Current QA Status:** Testing In Progress – Evidence and application-specific offline handling outstanding

## Objective

Verify that the Employee Dashboard handles loading states and network failures correctly. Confirm that users receive appropriate feedback when attendance data is loading or when the network connection is unavailable, and that the dashboard recovers after the connection is restored.

## Acceptance Criteria

- [x] A loading message is displayed while dashboard data is being retrieved.
- [x] Network failure can be simulated using the browser's Offline mode.
- [x] The browser displays an offline message when the network connection is unavailable.
- [x] The dashboard loads normally again after the network connection is restored.
- [ ] Application-specific offline error handling is verified.
- [ ] Loading, offline and recovery screenshots are captured and attached.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| EH-TC-01 | Verify loading state using Slow 3G | Loading message appears while dashboard data is retrieved | PASS |
| EH-TC-02 | Simulate network failure using Offline mode | Offline feedback is displayed when the connection is unavailable | PASS – Browser offline behaviour observed; application-specific handling unverified |
| EH-TC-03 | Restore network connection | Dashboard loads normally after the connection is restored | PASS |

## Linked Bugs

- No confirmed loading-state defect identified.
- No confirmed network recovery defect identified.
- Application-specific offline error handling has not yet been verified.
- No confirmed frontend bug was logged during this testing.

## Testing History

### 2 December 2026 – Initial QA Testing

**Tester:** Michaela Maart

**Test Case IDs:** EH-TC-01, EH-TC-02 and EH-TC-03

**Branch:** Not recorded

**Commit SHA:** Not recorded

**Environment:**
- Operating System: Windows
- Development environment: Local development environment
- Browser: Microsoft Edge
- Network testing: Browser Developer Tools Network throttling
- Data: Test staff data

**Preconditions:**
- Employee Dashboard accessible in the browser.
- Local development environment running.
- Browser Developer Tools available.
- Network throttling options accessible.

#### Steps to Reproduce

1. Open the Employee Dashboard in Microsoft Edge.
2. Open the browser Developer Tools.
3. Navigate to the Network tab.
4. Change network throttling to Slow 3G.
5. Refresh the dashboard.
6. Observe the loading message while dashboard data is being retrieved.
7. Change network throttling to Offline.
8. Refresh the dashboard.
9. Observe the browser's response while the network connection is unavailable.
10. Change network throttling to No throttling.
11. Refresh the dashboard.
12. Confirm that the dashboard loads normally again.

#### Expected Result

- The dashboard displays a loading message while attendance data is being retrieved.
- Appropriate feedback is provided when the network connection is unavailable.
- The dashboard does not display its normal content while the browser is offline.
- The dashboard returns to its normal state after the network connection is restored.
- The application handles loading and network failure states without unexpected frontend errors.

#### Actual Result

**Loading state:**
- Slow 3G throttling was enabled.
- The message "Loading attendance data…" appeared while the dashboard data was being retrieved.
- The dashboard loaded successfully after the loading process.

**Network failure:**
- Offline mode was enabled in Developer Tools.
- The browser displayed "No internet connection".
- The dashboard could not load while the connection was unavailable.
- The message was observed as browser-provided offline feedback. Application-specific offline error handling was not confirmed.

**Network recovery:**
- Network throttling was changed to No throttling.
- The dashboard was refreshed.
- The dashboard loaded successfully.
- Dashboard content was visible again and the browser's offline message was no longer displayed.

#### Result

**PASS – EH-TC-01:** The loading message appeared while dashboard data was being retrieved under Slow 3G conditions.

**PASS – EH-TC-02:** Offline mode successfully simulated a network failure and browser offline feedback was observed. However, the application's own offline error handling remains unverified.

**PASS – EH-TC-03:** The dashboard loaded normally after the network connection was restored.

Overall, the tested loading and recovery behaviour worked as expected. Further verification is required to confirm that the application itself provides appropriate offline feedback.

#### Bug Reference

- No confirmed loading-state defect identified.
- No confirmed network recovery defect identified.
- The browser's offline message was not recorded as an application defect.
- Application-specific offline handling remains outstanding verification.
- No confirmed frontend bug report was raised during this test.

#### Evidence

- **EH-01:** Employee Dashboard displaying the loading message while Slow 3G is enabled.
- **EH-02:** Browser displaying "No internet connection" while Offline mode is enabled.
- **EH-03:** Employee Dashboard successfully loaded after restoring the network connection.

**Evidence status:** Screenshots still need to be captured and attached.

#### Notes

- Testing was performed using the browser's Developer Tools Network throttling.
- Slow 3G was used to test the loading state.
- Offline mode was used to simulate a network failure.
- The "No internet connection" message was browser-provided feedback, not a confirmed application-specific error component.
- No throttling was restored to test network recovery.
- Testing was limited to frontend behaviour.
- The application's own offline error handling still needs to be verified if required by the acceptance criteria.

## Outstanding Testing Actions

- [ ] Capture and attach EH-01 loading-state screenshot.
- [ ] Capture and attach EH-02 offline-state screenshot.
- [ ] Capture and attach EH-03 successful recovery screenshot.
- [ ] Verify application-specific offline error handling.
- [ ] Retest any application offline feedback once available.
- [ ] Update the ticket after outstanding verification is completed.
- [ ] Confirm branch name and commit SHA.

**Final QA Status:** Testing In Progress – Loading and network recovery checks passed. Browser offline behaviour was observed, but application-specific offline handling and screenshot evidence remain outstanding.
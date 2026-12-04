# ST-01 - Add In-flight Request Locking and Debouncing on Clock-in/Clock-out Triggers

## Information
- Ticket ID: S2-10A
- Subtask: Add in-flight request locking and debouncing on clock-in/clock-out triggers
- Assigned developer: Yaghya Abdul
- Tester: Saajidah
- Current QA status: Partial

## Objective
- Ensure the clock-in and clock-out buttons are immediately locked while a request is processing, preventing employees from accidentally submitting duplicate requests through rapid clicks.

## Acceptance Criteria
- [x] The clock-in button is immediately disabled when a clock-in request is submitted.
- [x] The clock-out button is immediately disabled when a clock-out request is submitted.
- [x] Rapid repeated clicks do not trigger multiple clock-in requests.
- [x] Rapid repeated clicks do not trigger multiple clock-out requests.
- [x] The relevant button remains locked while its request is processing.
- [x] The button state updates correctly after a successful request.
- [x] The button state is handled correctly when a request fails.
- [x] Only the valid action for the employee's current attendance state is available.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Click the clock-in button once. | The button is immediately disabled while the clock-in request is processing. | Passed |
| TC-02 | Rapidly click the clock-in button multiple times. | Only one clock-in request is submitted. | Passed |
| TC-03 | Click the clock-out button once. | The button is immediately disabled while the clock-out request is processing. | Passed |
| TC-04 | Rapidly click the clock-out button multiple times. | Only one clock-out request is submitted. | Passed |
| TC-05 | Observe the relevant button while the request is still processing. | The button remains locked until the request finishes. | Passed |
| TC-06 | Complete a clock-in or clock-out request successfully. | The interface updates to reflect the employee's latest attendance state. | Pass |
| TC-07 | Cause a clock-in or clock-out request to fail. | The interface handles the error and restores the appropriate button state. | Not Started |
| TC-08 | Inspect the browser Network tab after rapidly clicking a trigger button. | No duplicate requests are sent for the same action. | Not Started |

## Linked Bugs
- None recorded yet.
- Add a bug reference if rapid clicks submit duplicate requests, buttons remain incorrectly locked, or the interface displays an incorrect attendance state.

## Testing History

### Initial QA Review - Partial

- Tester: Saajidah.
- Test case ID: TC-01 to TC-08.
- Branch: `frontend2-feature/s2-10a-error-handling`.
- Commit SHA / Figma version: Not yet recorded.
- Environment: Windows, local PHP application using XAMPP, MySQL database and browser Developer Tools.
- Preconditions:
  - The developer's S2-10A changes have been pulled into the QA branch.
  - The local PHP application is running.
  - The clock-in and clock-out functionality is available.
  - An authenticated employee account is available.
  - The browser Developer Tools Network tab is accessible.

#### Steps to Reproduce
1. Open the project in VS Code.
2. Locate the clock-in and clock-out components and review their button-handling logic.
3. Open the local application in a browser.
4. Sign in with a valid employee account.
5. Navigate to the clock-in interface.
6. Click the clock-in button once and observe whether it becomes disabled while processing.
7. Rapidly click the clock-in button multiple times and inspect the Network tab for duplicate requests.
8. Complete the clock-in action and verify that the interface updates.
9. Navigate to the clock-out interface.
10. Repeat the single-click and rapid-click tests for the clock-out button.
11. Observe whether the relevant button remains locked while the request is processing.
12. Test how the interface responds when a request fails.
13. Record the button behaviour and the number of requests submitted.

#### Expected Result
- Clock-in and clock-out buttons are immediately locked while their respective requests are processing.
- Rapid repeated clicks do not submit duplicate requests.
- Buttons remain locked until the request finishes.
- The interface updates correctly after successful requests.
- Failed requests are handled appropriately without leaving the buttons incorrectly locked.
- Only the valid action for the employee's current attendance state is available.

#### Actual Result
- TC-01 to TC-06 passed.
- The project includes automated UI tests covering request locking, rapid-click protection and attendance-state handling.
- TC-07 and TC-08 have not yet been completed.

#### Result
Partial

#### Bug Reference
- None recorded.

#### Evidence
- Automated UI test file: `tests/clock_ui_test.js`.
- Automated test run: 8 tests passed, 0 failed.
- Pending browser evidence for TC-07 and TC-08.

#### Notes
- This subtask focuses on frontend protection against accidental duplicate clock-in and clock-out requests.
- Button locking and debouncing help prevent repeated submissions from the interface.
- Backend duplicate and concurrency protection are covered separately under S2-10B.
- Do not mark this subtask as Passed until the remaining test cases have been completed.
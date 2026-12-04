# ST-02 - Enforce Initial Status Hydration on Load Before Enabling Controls

## Information
- Ticket ID: S2-10A
- Subtask: Enforce initial status hydration on load before enabling controls
- Assigned developer: Yaghya Abdul
- Tester: Saajidah
- Current QA status: Pass (Code Review)

## Objective
- Ensure the attendance interface retrieves the employee's latest clock-in/clock-out status when the page loads before enabling any attendance controls.

## Acceptance Criteria
- [x] The application fetches the employee's latest attendance status when the page loads.
- [x] Attendance controls remain disabled while the initial status request is loading.
- [x] Clock-in and clock-out controls are not enabled until the initial status has been successfully retrieved.
- [x] The correct attendance status is displayed after the status request completes.
- [x] Only the valid action for the employee's current attendance state is enabled.
- [x] The interface handles an initial status request failure without incorrectly enabling attendance controls.
- [x] Reloading the page retrieves the latest attendance status from the backend.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Open or reload the attendance page. | The application requests the employee's latest attendance status. | Not Started |
| TC-02 | Observe the attendance controls while the initial status request is loading. | Clock-in and clock-out controls remain disabled until the status is retrieved. | Not Started |
| TC-03 | Load the page when the employee has not clocked in. | The interface displays the correct status and enables the clock-in action only. | Not Started |
| TC-04 | Load the page when the employee has an active clock-in session. | The interface displays the active attendance status and enables the clock-out action only. | Not Started |
| TC-05 | Reload the page after successfully clocking in. | The application retrieves the active session and displays the correct clock-out control. | Not Started |
| TC-06 | Reload the page after successfully clocking out. | The application retrieves the updated status and displays the correct clock-in control. | Not Started |
| TC-07 | Simulate or trigger a failure in the initial status request. | The interface displays an appropriate error or loading state and does not incorrectly enable attendance controls. | Not Started |
| TC-08 | Inspect the browser Network tab during page loading. | The initial status request completes before attendance controls become available. | Not Started |

## Linked Bugs
- None recorded yet.
- Add a bug reference if attendance controls become available before status retrieval, the wrong attendance state is displayed, or a failed status request incorrectly enables controls.

## Testing History

### Initial QA Review - Pass (Code Review)

- Tester: Saajidah.
- Test case ID: TC-01 to TC-08.
- Branch: `frontend2-feature/s2-10a-error-handling`.
- Commit SHA / Figma version: Not yet recorded.
- Environment: Source code review and automated UI tests using Node.js.
- Preconditions:
  - The developer's S2-10A changes are available in the QA branch.
  - Clock-in and clock-out JavaScript files are available.
  - Automated UI test file is available.

#### Steps to Reproduce
1. Open the project in VS Code.
2. Locate `frontend/assets/js/clock-in.js`.
3. Review the initial attendance status request.
4. Verify that the clock-in button remains disabled while the status is loading.
5. Locate `frontend/assets/js/clock-out.js`.
6. Review the initial attendance status request.
7. Verify that the clock-out button remains disabled while the status is loading.
8. Check how each page handles IN and OUT attendance states.
9. Review the initial status request error-handling logic.
10. Locate `tests/clock_ui_test.js`.
11. Run the automated UI tests using `node --test tests/clock_ui_test.js`.

#### Expected Result
- The latest attendance status is retrieved when the page loads.
- Attendance controls remain disabled while the initial status request is processing.
- Controls are enabled only after the status has been successfully retrieved.
- Employees who have not clocked in can access the clock-in action.
- Employees with an active session can access the clock-out action.
- Reloading the page displays the latest attendance status.
- A failed status request does not incorrectly enable attendance controls.

#### Actual Result
- Both clock-in and clock-out pages retrieve the initial attendance status.
- Both attendance buttons remain disabled while the status is being checked.
- The correct attendance action is made available after the status is retrieved.
- Failed status requests display an error state with a retry option.
- Automated UI tests completed successfully: 8 passed, 0 failed.

#### Result
Pass (Code Review)

#### Bug Reference
- None recorded.

#### Evidence
- `frontend/assets/js/clock-in.js`
- `frontend/assets/js/clock-out.js`
- `frontend/assets/js/status-states.js`
- `tests/clock_ui_test.js`
- Automated test result: 8 passed, 0 failed.

#### Notes
- This subtask focuses on retrieving and displaying the employee's latest attendance status before enabling clock-in or clock-out controls.
- The purpose is to prevent employees from performing an action based on an outdated or unknown attendance state.
- In-flight request locking and debouncing are covered by the related S2-10A subtask.
- Manual browser testing for the initial status failure and Network tab scenarios is still outstanding.
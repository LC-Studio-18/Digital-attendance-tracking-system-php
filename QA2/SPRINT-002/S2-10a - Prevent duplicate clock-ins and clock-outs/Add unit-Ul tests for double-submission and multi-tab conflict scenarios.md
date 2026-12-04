# ST-04 - Add Unit/UI Tests for Double-submission and Multi-tab Conflict Scenarios

## Information

- Ticket ID: S2-10A
- Subtask: Add unit/UI tests for double-submission and multi-tab conflict scenarios
- Assigned developer: Yaghya Abdul
- Tester: Saajidah
- Current QA status: Partial (Code Review and Automated Tests)

## Objective
- Ensure automated unit and UI tests verify that the attendance interface prevents duplicate clock-in and clock-out submissions and correctly handles conflict scenarios caused by actions in multiple browser tabs.

## Acceptance Criteria
- [x] Unit or component tests cover rapid repeated clicks on the clock-in button.
- [x] Unit or component tests cover rapid repeated clicks on the clock-out button.
- [x] Tests verify that only one request is submitted when an attendance button is clicked repeatedly.
- [x] Tests verify that attendance controls remain disabled while a request is processing.
- [ ] UI tests cover attendance actions performed from multiple browser tabs. (Only simulated through page visibility and mocked server state.)
- [x] Tests verify that a conflict response, such as HTTP 409 Conflict, is handled correctly.
- [ ] Tests verify that the frontend refreshes the employee's attendance status after a conflict response for both clock-in and clock-out.
- [ ] Tests verify that the correct attendance controls are displayed after the status refresh for both conflict scenarios.
- [x] Automated tests produce clear results and can be run using the command included in the test file.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the unit or component test for rapid repeated clock-in clicks. | The test verifies that only one clock-in request is submitted. | Passed (Code Review) |
| TC-02 | Review the unit or component test for rapid repeated clock-out clicks. | The test verifies that only one clock-out request is submitted. | Passed (Code Review) |
| TC-03 | Review tests for attendance button locking while a request is processing. | The tests verify that the relevant button remains disabled until the request finishes. | Passed (Code Review) |
| TC-04 | Review the multi-tab conflict test scenarios. | The tests cover conflicting attendance actions performed from separate browser tabs. | Partial |
| TC-05 | Review the test for an HTTP 409 Conflict response. | The test verifies that the frontend recognises and handles the conflict response. | Passed (Code Review) |
| TC-06 | Review the test for refreshing attendance status after a conflict. | The test verifies that the latest attendance status is requested from the backend. | Partial |
| TC-07 | Run the automated unit or component tests. | The tests execute successfully and report clear pass or fail results. | Passed |
| TC-08 | Run the automated UI tests for double-submission and multi-tab conflict scenarios. | The UI tests verify the expected behaviour without unexpected duplicate requests or incorrect attendance states. | Partial |

## Linked Bugs
- No confirmed bugs recorded.
- Further test coverage is required for real multi-tab conflict scenarios and clock-out status recovery after redirection.

## Testing History

### Initial QA Review - Partial

- Tester: Saajidah.
- Test case ID: TC-01 to TC-08.
- Branch: `frontend2-feature/s2-10a-error-handling`.
- Commit SHA / Figma version: Not yet recorded.
- Environment: Windows, Node.js automated testing environment.
- Preconditions:
  - The developer's S2-10A changes are available in the QA branch.
  - The automated UI test file is available.
  - Node.js is installed.

#### Steps to Reproduce
1. Open the project in VS Code.
2. Locate `tests/clock_ui_test.js`.
3. Review the tests for rapid repeated clock-in clicks.
4. Review the tests for rapid repeated clock-out clicks.
5. Check whether the tests verify that only one request is submitted after repeated clicks.
6. Review the tests for button locking while requests are processing.
7. Review the simulated multi-tab scenarios.
8. Check whether the tests simulate HTTP 409 Conflict responses.
9. Verify whether the tests check attendance status recovery after a conflict.
10. Open the project terminal.
11. Run the automated UI tests using:

   `node --test tests/clock_ui_test.js`

12. Review the test results and record any missing or incomplete test scenarios.

#### Expected Result
- Automated tests cover rapid repeated clock-in and clock-out submissions.
- Only one request is submitted when an attendance action is triggered repeatedly.
- Attendance controls remain disabled while requests are processing.
- Multi-tab conflict scenarios are covered.
- HTTP 409 Conflict responses are handled correctly.
- The frontend refreshes the latest attendance status after a conflict.
- The correct attendance controls are displayed after the status refresh.
- Automated tests execute successfully and provide clear results.

#### Actual Result
- The tests verify that rapid repeated clock-in and clock-out clicks result in only one request being submitted.
- The tests verify that attendance buttons remain disabled until the initial status request has completed.
- The tests simulate a page becoming visible again after an attendance state change elsewhere.
- The tests cover HTTP 409 Conflict handling for both clock-in and clock-out.
- The clock-in conflict test verifies that the latest status is retrieved and the clocked-in state is displayed.
- The clock-out conflict test verifies the conflict message and redirect to the clock-in page, but does not verify the updated status after the redirect.
- The multi-tab scenarios use a mocked server and page-visibility event rather than two independently running browser tabs.
- Automated test execution completed successfully with 8 tests passed and 0 failed.

#### Result
Partial

#### Bug Reference
- None recorded.

#### Evidence
- `tests/clock_ui_test.js`
- `frontend/assets/js/clock-in.js`
- `frontend/assets/js/clock-out.js`
- Automated test command: `node --test tests/clock_ui_test.js`
- Test result: 8 passed, 0 failed.

#### Notes
- This subtask focuses on automated test coverage for frontend duplicate-submission prevention and multi-tab conflict handling.
- Rapid-click protection and request locking are covered by the automated tests.
- Multi-tab behaviour is simulated and still needs verification using two actual browser tabs.
- The clock-out conflict test checks the redirect but does not verify the refreshed attendance status afterwards.
- Additional test coverage is required before this subtask can be marked as Passed.
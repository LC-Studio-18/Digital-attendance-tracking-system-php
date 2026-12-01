# ST-04 - Add Unit/UI Tests for Double-Submission and Multi-Tab Conflict Scenarios

## Information
- **Ticket ID:** S2-10a
- **Subtask:** Add Unit/UI Tests for Double-Submission and Multi-Tab Conflict Scenarios
- **Assigned developer:** Yaghya Abdul
- **Tester:** Saajidah
- **Current QA status:** Not Started

## Objective
- Implement and verify automated frontend tests covering duplicate clock-in/clock-out submissions, in-flight request locking and multi-tab attendance conflicts.
- Ensure that conflict responses trigger an attendance status refresh and that the interface reflects the latest attendance state.

## Acceptance Criteria
- [ ] Automated tests cover rapid repeated clock-in submissions.
- [ ] Automated tests cover rapid repeated clock-out submissions.
- [ ] Tests verify that repeated clicks do not trigger multiple API requests.
- [ ] Tests verify that clock-in and clock-out controls remain disabled while requests are processing.
- [ ] Tests cover HTTP 409 Conflict responses for duplicate actions.
- [ ] Tests verify that a conflict response triggers an attendance status refresh.
- [ ] Tests verify that the interface updates to reflect the latest attendance status.
- [ ] Multi-tab scenarios verify that outdated client-side attendance state is corrected.
- [ ] Tests cover failed attendance status refreshes after a conflict.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review and execute the automated test for rapid repeated clock-in clicks | Only one clock-in request is triggered despite repeated clicks | Not Run |
| TC-02 | Review and execute the automated test for rapid repeated clock-out clicks | Only one clock-out request is triggered despite repeated clicks | Not Run |
| TC-03 | Review and execute tests for button locking during an in-flight request | Relevant controls remain disabled until the request finishes | Not Run |
| TC-04 | Review tests for HTTP 409 Conflict responses | Conflict responses are handled correctly and trigger an attendance status refresh | Not Run |
| TC-05 | Review and execute multi-tab clock-in/clock-out conflict scenarios | An outdated tab retrieves the latest attendance state and displays the correct controls after a conflict | Not Run |
| TC-06 | Review and execute the test for a failed status refresh after a conflict | An appropriate error state is displayed and controls are not enabled using outdated or assumed attendance information | Not Run |
| TC-07 | Execute the relevant automated test suite | Relevant tests execute successfully, with failures and skipped tests identified and recorded | Not Run |

## Linked Bugs
- None recorded. Add a bug reference if testing identifies an issue.

## Testing History

### Initial QA Assessment - Pending Automated Test Review
- Tester: Saajidah.
- Test case IDs: TC-01 to TC-07.
- Branch: Pending confirmation.
- Commit SHA / Figma version: Pending confirmation.
- Environment: Pending confirmation.
- Preconditions:
  - Clock-in and clock-out functionality is available.
  - In-flight request locking and duplicate-submission prevention are implemented.
  - Attendance status hydration and conflict handling are implemented.
  - Relevant automated test dependencies and configuration are available.

#### Steps to Reproduce
1. Open the project in VS Code.
2. Locate the frontend automated test files.
3. Identify the tests covering clock-in and clock-out duplicate prevention.
4. Review whether the tests simulate rapid repeated clicks on both controls.
5. Check whether the tests verify that only one API request is triggered.
6. Review whether the controls remain disabled while requests are processing.
7. Inspect the tests covering HTTP 409 Conflict responses.
8. Verify that the tests check whether a conflict triggers an attendance status refresh.
9. Review the multi-tab scenarios and check whether they simulate separate tabs with different client-side attendance states.
10. Verify that the outdated tab retrieves and displays the latest attendance status after a conflict.
11. Review the test covering a failed attendance status refresh.
12. Run the relevant automated tests using the test command specified in the project's configuration.
13. Record the test results, including passed, failed, skipped or missing tests.

#### Expected Result
- Automated tests verify that rapid repeated clock-in and clock-out clicks do not trigger duplicate requests.
- Controls remain disabled while requests are processing.
- HTTP 409 Conflict responses trigger the expected conflict-handling behaviour.
- The frontend retrieves and displays the latest attendance status after a conflict.
- Multi-tab tests verify that outdated client-side state is corrected.
- Failed status refreshes are handled without enabling controls based on assumed attendance information.
- Relevant automated tests execute successfully.

#### Actual Result
- Pending review and execution of the automated tests.

#### Result
Not Run

#### Bug Reference
- No confirmed bugs recorded at this stage.

#### Evidence
- Automated test output showing the results of the relevant test cases.
- Relevant test file names and test descriptions.
- Evidence showing that rapid repeated clicks trigger only one request.
- Test results showing HTTP 409 Conflict handling and attendance status refresh.
- Test results showing multi-tab conflict coverage.
- Evidence of any failed, skipped or missing tests.

#### Notes
- Unit tests verify individual functions or pieces of application logic. UI/component tests verify how the interface behaves during user interaction.
- A test that only checks whether a button is disabled does not prove that duplicate API requests are prevented. The number of requests must also be checked.
- Multi-tab testing must simulate separate client-side states. Simply opening two tabs does not prove that conflict recovery works.
- Confirm the actual testing framework and test commands from the project's configuration. Do not assume a particular testing library or command.
- This subtask verifies automated test coverage. It does not replace manual browser testing or backend duplicate-prevention testing.
- Do not mark tests as Pass simply because test files exist. Review their coverage and execute them before recording a successful result.
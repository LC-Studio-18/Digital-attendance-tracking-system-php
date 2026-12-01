# ST-03 – Add Unit/UI Tests for Clock-out Flows

## Information

- **Ticket ID:** S2-09A
- **Subtask:** Add Unit/UI Tests for Clock-out Flows
- **Assigned developer:** Nhlakanipho Luthuli
- **Tester:** Saajidah
- **Current QA status:** Not Started

## Objective

Verify that unit tests and UI/component tests have been created for the frontend clock-out functionality.

The tests should cover the different clock-out scenarios, including the visibility of the clock-out button, active attendance state, loading behaviour, successful clock-out, confirmation messages and error handling.

The tests should also confirm that the interface behaves correctly when a clock-out request fails and that repeated submissions are prevented while a request is processing.

## Acceptance Criteria

- [ ] Unit tests have been created for relevant clock-out frontend logic.
- [ ] UI/component tests have been created for the clock-out component.
- [ ] Tests cover the visibility of the clock-out button.
- [ ] Tests cover the active clock-in state.
- [ ] Tests cover the loading state while a request is processing.
- [ ] Tests verify that repeated submissions are prevented.
- [ ] Tests cover successful clock-out responses.
- [ ] Tests verify that the confirmation message is displayed.
- [ ] Tests verify that the clock-out timestamp and duration are displayed when provided.
- [ ] Tests cover backend validation errors.
- [ ] Tests cover network failures.
- [ ] Tests verify that failed requests do not incorrectly update the attendance state.
- [ ] Tests verify that the loading state ends after success or failure.
- [ ] Relevant automated tests execute successfully.
- [ ] Failed or skipped tests are investigated and documented.

## Test Cases

| Test Case ID | Test Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-01 | Check whether unit tests for the clock-out frontend logic exist. | Relevant unit tests are present and cover the required logic. | [To be completed] | Not Started |
| TC-02 | Check whether UI/component tests for the clock-out component exist. | Component tests verify the expected interface behaviour. | [To be completed] | Not Started |
| TC-03 | Test the visibility of the clock-out button when an employee is clocked in. | The clock-out button is displayed when an active session exists. | [To be completed] | Not Started |
| TC-04 | Test the clock-out button when an employee is not clocked in. | The button is hidden or unavailable according to the agreed design. | [To be completed] | Not Started |
| TC-05 | Test the loading state after clicking the clock-out button. | A loading indicator or disabled state is displayed while processing. | [To be completed] | Not Started |
| TC-06 | Test repeated clicks while the clock-out request is processing. | Duplicate submissions are prevented. | [To be completed] | Not Started |
| TC-07 | Test a successful clock-out response. | The frontend updates to the clocked-out state. | [To be completed] | Not Started |
| TC-08 | Test the successful clock-out confirmation message. | The correct confirmation message is displayed. | [To be completed] | Not Started |
| TC-09 | Test the displayed clock-out timestamp. | The timestamp matches the successful response and is displayed correctly. | [To be completed] | Not Started |
| TC-10 | Test the shift duration display when duration information is provided. | The correct duration is displayed. | [To be completed] | Not Started |
| TC-11 | Test a backend validation error. | The correct error message is displayed and the employee is not incorrectly shown as clocked out. | [To be completed] | Not Started |
| TC-12 | Test a network failure. | A suitable network error message is displayed. | [To be completed] | Not Started |
| TC-13 | Test the loading state after a failed request. | The loading state ends and the interface allows an appropriate retry. | [To be completed] | Not Started |
| TC-14 | Test whether the attendance state remains accurate after a failed request. | The employee's previous attendance state is maintained. | [To be completed] | Not Started |
| TC-15 | Run the complete relevant clock-out test suite. | Tests execute successfully, with unexpected failures investigated and documented. | [To be completed] | Not Started |

## Linked Bugs

| Bug ID | Description | Severity | Status |
|---|---|---|---|
| [Bug ID] | [Describe any missing, failing or incorrect automated test behaviour.] | [Low/Medium/High/Critical] | [Open/In Progress/Resolved] |

## Testing History

### Test Run 1

- **Date:** [Date]
- **Tester:** [Your name]
- **Environment:** [Local/Staging]
- **Testing Type:** Automated Unit Testing / UI Component Testing
- **Test Cases Executed:** [TC numbers]
- **Overall Result:** Not Run

**Steps to Reproduce / Testing Steps:**

1. Open the frontend project in VS Code.
2. Locate the clock-out component and its related test files.
3. Review the test files to identify which clock-out scenarios are covered.
4. Check whether the tests include active, loading, success and error states.
5. Check whether the tests verify that repeated submissions are prevented.
6. Open the project terminal.
7. Check the project's `package.json` file to identify the available test scripts.
8. Run the relevant test command.
9. Review the test output to identify passed, failed or skipped tests.
10. Investigate any failures related to the clock-out functionality.
11. Confirm that the tests contain meaningful assertions rather than simply checking that the component renders.
12. Record the test results and capture supporting evidence.

**Expected Result:**

- Relevant unit and UI/component tests exist.
- The required clock-out scenarios are covered.
- Tests verify the expected behaviour of the component.
- Tests execute successfully.
- Any unexpected failures are identified and documented.

**Actual Result:**

[Record which tests were found, which scenarios they covered, how many passed or failed, and any issues identified.]

**Result:** Not Run

**Bug Reference:** [Enter bug ID if applicable]

**Evidence:**

- [Screenshot of the clock-out test files]
- [Screenshot of test execution in the terminal]
- [Screenshot showing passed tests]
- [Screenshot showing failed tests, if applicable]
- [Relevant test report or coverage report, if available]

## Notes

- Unit tests check smaller pieces of frontend logic independently.
- UI/component tests check how the clock-out component behaves and what the user sees.
- The existence of a test file does not mean the functionality has been tested properly.
- Check that tests verify expected results using meaningful assertions.
- Tests using mocked API responses can verify frontend behaviour, but do not prove that the real backend integration works.
- A passing test suite does not automatically mean every possible scenario has been covered.
- Record skipped tests and unexplained failures rather than ignoring them.
- Do not mark the subtask as Passed until the relevant tests have been reviewed and executed successfully.
- Manual testing and automated testing are separate activities and should be recorded separately.
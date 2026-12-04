# ST-03 - Add Unit/UI Tests for Clock-out Flows

## Information
- **Ticket ID:** S2-09A
- **Subtask:** Add unit/UI tests for clock-out flows
- **Assigned developer:** Nhlakanipho Luthuli
- **Tester:** Saajidah
- **Current QA status:** Pass

## Objective
- Verify that unit and UI tests cover the clock-out flow and confirm that the frontend behaves correctly in different situations, including successful clock-outs, loading states, and errors.

## Acceptance Criteria
- [x] Unit tests verify the clock-out functionality and its expected behaviour.
- [x] UI tests verify that the clock-out button is displayed when the user has an active session.
- [x] Tests verify that the clock-out button triggers the correct action.
- [x] Tests verify that a loading state is displayed while the clock-out request is processing.
- [x] Tests verify that the button cannot be submitted repeatedly while a request is in progress.
- [x] Tests verify that a successful clock-out updates the UI and displays confirmation.
- [x] Tests verify that API errors and network failures display appropriate error messages.
- [x] Test results are available for QA review.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the unit tests for the clock-out functionality. | Unit tests cover the expected clock-out behaviour. | Passed |
| TC-02 | Review the UI tests for the clock-out button when a user has an active session. | The button is displayed when the user is clocked in. | Passed |
| TC-03 | Verify that the tests check what happens when the clock-out button is clicked. | The clock-out action is triggered correctly. | Passed |
| TC-04 | Review the test for the loading state. | A loading indicator or state is displayed while the request is processing. | Passed |
| TC-05 | Review the test for repeated submissions during an active request. | The button is disabled or protected against repeated submissions while processing. | Passed |
| TC-06 | Review the successful clock-out test. | The UI updates to show that the user is clocked out and displays confirmation. | Passed |
| TC-07 | Review the API error handling test. | A suitable error message is displayed when the backend returns an error. | Passed |
| TC-08 | Review the network failure test. | A clear error message is displayed and the UI remains usable. | Passed |
| TC-09 | Run the available clock-out unit/UI tests. | The tests execute successfully and report their results without unexpected failures. | Passed |

## Linked Bugs
- None recorded yet.

## Testing History

### Initial QA Review - Pass

- **Tester:** Saajidah
- **Test case ID:** TC-01 to TC-09
- **Branch:** `frontend2-feature/s2-09a-ui`.
- **Commit SHA / Figma version:** Not yet recorded
- **Environment:** Local project files reviewed using VS Code; JavaScript tests executed using Node.js.
- **Preconditions:**
  - The developer's clock-out changes have been pulled into the QA branch.
  - The clock-out frontend and related test files are available.
  - Required project dependencies are installed.

#### Steps to Reproduce
1. Open the project in VS Code.
2. Locate the clock-out-related unit and UI test files.
3. Review the tests to identify which clock-out scenarios are covered.
4. Check the clock-out button, loading state, repeated submissions, successful responses and error handling.
5. Open a terminal in the project root.
6. Run the available JavaScript UI tests using:
   `node --test tests/clock_ui_test.js`
7. Review the test output and record the results.

#### Expected Result
- Unit and UI tests cover the main clock-out scenarios.
- The tests confirm that the frontend responds correctly to successful and unsuccessful clock-out requests.
- The available tests run and produce clear results.

#### Actual Result
- The clock-out UI tests cover status loading, rapid-click protection, success-state resynchronisation and a 409 `NO_ACTIVE_SESSION` response.
- The rapid-click test confirms that repeated confirmation clicks result in only one request.
- The error-handling test confirms that the frontend displays an appropriate message when no active clock-in session exists.
- The JavaScript test suite executed successfully.

**Test results:**
- Total tests: 8
- Passed: 8
- Failed: 0

#### Result
- Pass.

#### Bug Reference
- None recorded.

#### Evidence
- `tests/clock_ui_test.js`
- `tests/clock_out_test.php`
- JavaScript test output: 8 passed, 0 failed.

#### Notes
- The available UI test file is labelled for S2-10A but includes clock-out scenarios relevant to this subtask.
- The PHP clock-out test covers backend model and endpoint behaviour under S2-09B.
- The available clock-out UI tests and their execution results were reviewed successfully.
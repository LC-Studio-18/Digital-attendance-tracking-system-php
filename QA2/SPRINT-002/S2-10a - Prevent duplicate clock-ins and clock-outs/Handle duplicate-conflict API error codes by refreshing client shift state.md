# ST-03 - Handle Duplicate/Conflict API Error Codes by Refreshing Client Shift State

## Information

- **Ticket ID:** S2-10A
- **Subtask:** Handle Duplicate/Conflict API Error Codes by Refreshing Client Shift State
- **Assigned developer:** Yaghya Abdul
- **Tester:** Saajidah
- **Current QA status:** Pass (Code Review)

## Objective

- Ensure the frontend correctly handles duplicate and conflict API responses.
- Refresh the employee's current shift status after a conflict.
- Keep the clock-in and clock-out controls synchronised with the latest server-side attendance state.
- Prevent misleading success messages or outdated attendance information.

## Acceptance Criteria

- [x] The frontend recognises HTTP 409 Conflict responses.
- [x] A clock-in conflict triggers a refresh of the employee's current shift status.
- [x] The frontend uses `loadStatus()` to retrieve the latest shift information.
- [x] Clock-out errors with the `NO_ACTIVE_SESSION` code display an appropriate message.
- [x] The frontend guides the employee towards retrieving the latest clock-in status after a clock-out conflict.
- [x] The interface does not incorrectly display a successful attendance action after a conflict response.
- [x] Automated tests cover the relevant conflict-handling behaviour.
- [x] Conflict handling does not leave the interface displaying misleading shift information.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Receive a 409 Conflict response during clock-in. | The frontend recognises the conflict and initiates a status refresh. | Passed - Code Review |
| TC-02 | Trigger `loadStatus()` after a clock-in conflict. | The latest employee shift status is retrieved. | Passed - Code Review |
| TC-03 | Receive a `NO_ACTIVE_SESSION` error during clock-out. | An appropriate error message is displayed. | Passed - Code Review |
| TC-04 | Trigger the clock-out conflict redirect. | The employee is guided towards retrieving the latest clock-in status. | Passed - Code Review |
| TC-05 | Check the interface after a conflict response. | The interface does not incorrectly show a successful attendance action. | Passed - Code Review |
| TC-06 | Check the frontend's handling of a failed status refresh. | The interface handles the failure without displaying misleading information. | Passed - Code Review |
| TC-07 | Run the automated clock-in UI tests. | The automated tests complete successfully. | Passed - Automated |
| TC-08 | Verify conflict handling manually using the browser and Network tab. | The correct API responses, messages and refreshed shift state are visible. | Not Started |

## Linked Bugs

- No linked bugs recorded during the code review.

## Testing History

### Test Run 1 - Code Review and Automated Testing

- **Date:** 4 December 2026
- **Tester:** Saajidah
- **Test Case IDs:** TC-01 to TC-08
- **Branch:** `frontend2-feature/s2-10a-error-handling` .
- **Commit SHA:** Not recorded
- **Environment:** Windows, VS Code, Node.js test environment and browser developer tools
- **Preconditions:**
  - Frontend source code and automated test files are available.
  - Clock-in and clock-out conflict-handling logic is implemented.

#### Steps to Reproduce

1. Review the clock-in conflict-handling logic.
2. Check whether an HTTP 409 response triggers `loadStatus()`.
3. Review the clock-out handling for the `NO_ACTIVE_SESSION` error.
4. Check the conflict message and redirect behaviour.
5. Run the automated test command:

```bash
node --test tests/clock_ui_test.js
```

6. Review the automated test output.
7. Identify the remaining manual browser checks.

#### Expected Result

- The frontend recognises conflict responses.
- The employee's current shift status is refreshed.
- Appropriate error messages are displayed.
- The interface does not show an incorrect successful attendance state.
- Automated tests complete successfully.

#### Actual Result

- The clock-in conflict-handling logic uses `loadStatus()` to refresh the employee's shift status.
- The clock-out `NO_ACTIVE_SESSION` handling displays an appropriate message and redirects towards clock-in status retrieval.
- The automated test command completed successfully.
- Test output: **8 passed, 0 failed**.
- Manual browser and Network tab verification remains outstanding.

#### Result

- **Pass (Code Review)**
- Automated tests passed successfully.
- Manual runtime verification remains outstanding.

#### Bug Reference

- No linked bugs recorded.

#### Evidence

- `frontend/assets/js/clock-in.js`
- `frontend/assets/js/clock-out.js`
- `backend/controllers/clock-in.php`
- `backend/controllers/clock-out.php`
- `tests/clock_ui_test.js`
- Automated test output showing 8 passed and 0 failed.

#### Notes

- The code review and automated test results support the Pass (Code Review) status.
- Manual browser verification is still required to confirm the actual conflict response and refreshed status.
- The clock-out redirect's post-navigation status refresh still needs runtime verification.
- Database constraints and server-side concurrency prevention are covered separately under S2-10B.
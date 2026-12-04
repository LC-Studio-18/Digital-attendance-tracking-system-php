# ST-03 - Handle Duplicate/Conflict API Error Codes by Refreshing Client Shift State

## Information

- Ticket ID: S2-10A
- Subtask: Handle duplicate/conflict API error codes by refreshing client shift state
- Assigned developer: Yaghya Abdul
- Tester: Saajidah
- Current QA status: Pass (Code Review)

## Objective
- Ensure the attendance interface correctly handles duplicate or conflict API responses, such as HTTP 409 Conflict, by displaying a clear message and refreshing the employee's latest attendance status from the backend.

## Acceptance Criteria
- [x] The frontend detects duplicate or conflict API responses, including HTTP 409 Conflict.
- [x] A clear and understandable message is displayed when a duplicate or conflicting request is rejected.
- [x] The frontend requests the employee's latest attendance status after receiving a conflict response.
- [x] The displayed attendance status updates to match the latest backend state.
- [x] The correct clock-in or clock-out control is displayed or enabled after the status refresh.
- [x] The interface does not continue displaying an outdated attendance state after a conflict response.
- [x] The conflict response is handled without causing another duplicate attendance request.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Trigger a clock-in request that receives an HTTP 409 Conflict response. | The frontend detects the conflict and displays a clear message. | Not Started |
| TC-02 | Trigger a clock-out request that receives an HTTP 409 Conflict response. | The frontend detects the conflict and displays a clear message. | Not Started |
| TC-03 | Receive a conflict response after the employee has already clocked in from another tab or device. | The frontend refreshes the attendance status and displays the active session correctly. | Not Started |
| TC-04 | Receive a conflict response after the employee has already clocked out from another tab or device. | The frontend refreshes the attendance status and displays the updated clock-in option. | Not Started |
| TC-05 | Inspect the Network tab after a conflict response. | A request to retrieve the latest attendance status is sent to the backend. | Not Started |
| TC-06 | Verify the attendance controls after the status refresh. | The controls reflect the employee's latest backend attendance state. | Not Started |
| TC-07 | Observe the interface after receiving a conflict response. | The outdated attendance state is replaced with the latest status without submitting another duplicate request. | Not Started |
| TC-08 | Trigger a conflict response and inspect the displayed error message. | The message is clear and understandable and does not expose unnecessary technical details. | Not Started |

## Linked Bugs
- None recorded yet.
- Add a bug reference if conflict responses are ignored, unclear messages are displayed, the attendance status is not refreshed, or the interface continues showing an outdated state.

## Testing History

### Initial QA Review - Pass (Code Review)

- Tester: Saajidah.
- Test case ID: TC-01 to TC-08.
- Branch: `frontend2-feature/s2-10a-error-handling` .
- Commit SHA / Figma version: Not yet recorded.
- Environment: Source code review and automated UI tests using Node.js.
- Preconditions:
  - The developer's S2-10A changes are available in the QA branch.
  - The clock-in and clock-out error-handling logic is available for review.
  - The automated UI test file is available.

#### Steps to Reproduce
1. Inspect the clock-in and clock-out API error-handling logic.
2. Check how the frontend handles HTTP 409 Conflict responses.
3. Review how the clock-in page retrieves the latest attendance status after a conflict.
4. Review how the clock-out page handles a `NO_ACTIVE_SESSION` conflict.
5. Inspect the messages displayed when conflicts occur.
6. Review the automated UI tests for conflict handling.
7. Run the automated UI test file using Node.js.

#### Expected Result
- The frontend recognises duplicate or conflict API responses, including HTTP 409 Conflict.
- A clear message is displayed when a conflicting request is rejected.
- The latest attendance status is retrieved and the interface responds appropriately.
- The correct attendance control becomes available according to the latest status.
- Conflict recovery does not submit another duplicate attendance request.

#### Actual Result
- The clock-in frontend detects HTTP 409 responses and requests the latest attendance status using `loadStatus()`.
- When the employee is already clocked in, the interface updates to show the active session and displays a clear conflict message.
- The clock-out frontend detects the `NO_ACTIVE_SESSION` conflict and displays a clear message.
- The clock-out page redirects the employee to the clock-in page, where the latest attendance status is loaded.
- Automated UI tests cover clock-in and clock-out conflict handling.
- The automated UI test result was 8 tests passed and 0 failed.

#### Result
Pass (Code Review)

#### Bug Reference
- None recorded.

#### Evidence
- `frontend/assets/js/clock-in.js`
- `frontend/assets/js/clock-out.js`
- `backend/controllers/clock-in.php`
- `backend/controllers/clock-out.php`
- `tests/clock_ui_test.js`
- Automated test result: 8 passed, 0 failed.

#### Notes
- This subtask focuses on frontend handling of duplicate or conflicting API responses and recovering the employee's attendance state.
- The clock-in page refreshes the latest status directly after a conflict.
- The clock-out page redirects to the clock-in page to retrieve the latest status.
- The automated UI tests passed.
- Manual browser testing, including Network tab inspection and verification of the updated attendance controls, is still outstanding.
- Do not mark the manual test cases as Passed until those checks have been completed.
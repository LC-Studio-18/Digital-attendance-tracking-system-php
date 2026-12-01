# ST-XX - In-Flight Request Locking and Debouncing on Clock-In/Clock-Out Triggers

## Information
- **Ticket ID:** S2-10a
- **Subtask:** Add In-Flight Request Locking and Debouncing on Clock-In/Clock-Out Triggers
- **Assigned developer:** Yaghya Abdul
- **Tester:** Saajidah
- **Current QA status:** Not Started

## Objective
- Prevent duplicate clock-in and clock-out requests by locking the relevant controls while a request is being processed and debouncing rapid repeated triggers.

## Acceptance Criteria
- [ ] Clock-in controls are temporarily disabled or locked while a clock-in request is in progress.
- [ ] Clock-out controls are temporarily disabled or locked while a clock-out request is in progress.
- [ ] Rapid repeated clicks do not trigger multiple simultaneous requests.
- [ ] Debouncing prevents repeated triggers within the configured debounce interval.
- [ ] The request lock is released after a successful response.
- [ ] The request lock is also released after a failed response or network error.
- [ ] Users receive appropriate feedback when a request succeeds or fails.
- [ ] Locking and debouncing do not prevent legitimate subsequent clock-in or clock-out actions.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Click Clock In once | Only one clock-in request is submitted | Not Run |
| TC-02 | Rapidly click Clock In multiple times | Duplicate requests are prevented | Not Run |
| TC-03 | Click Clock Out once | Only one clock-out request is submitted | Not Run |
| TC-04 | Rapidly click Clock Out multiple times | Duplicate requests are prevented | Not Run |
| TC-05 | Trigger the same action while its request is processing | Additional requests are prevented while the control is locked | Not Run |
| TC-06 | Simulate a failed request or network error | Request lock is released and the user can retry | Not Run |
| TC-07 | Complete a successful request and attempt another valid action | Control becomes available for legitimate subsequent actions | Not Run |
| TC-08 | Inspect network requests during rapid repeated clicks | Only the intended request is sent; duplicate requests are not generated | Not Run |

## Linked Bugs
- None recorded. Bugs will be documented if defects are identified during testing.

## Testing History

### Initial QA Assessment
- Tester: Saajidah.
- Test case IDs: TC-01 to TC-08.
- Branch: Pending confirmation.
- Commit SHA / Figma version: Pending confirmation.
- Environment: Pending testing.
- Preconditions:
  - Clock-in and clock-out functionality is available.
  - Application is running in the test environment.
  - Browser developer tools are available.
  - A valid test employee/account is available.

#### Steps to Reproduce
1. Open the attendance application.
2. Navigate to the clock-in interface.
3. Click Clock In once and observe the button behaviour.
4. Attempt to click Clock In repeatedly while the request is processing.
5. Inspect the browser Network tab to determine how many requests were submitted.
6. Repeat the same process using the Clock Out button.
7. Simulate a failed request or network interruption and observe whether the controls become available again.
8. After a successful request, verify that legitimate subsequent actions remain possible.

#### Expected Result
- Only one request should be processed for each intended clock-in or clock-out action.
- Controls should be locked while the corresponding request is in progress.
- Rapid repeated triggers should not generate duplicate requests.
- Controls should become available again after successful or unsuccessful requests.
- Appropriate feedback should be displayed to the user.

#### Actual Result
- Pending implementation review and runtime testing.

#### Result
Not Run

#### Bug Reference
- No confirmed bugs recorded at this stage.

#### Evidence
- No screenshots or network recordings captured yet.

#### Notes
- Verify both frontend button behaviour and actual network requests.
- A disabled-looking button alone does not prove duplicate requests are prevented.
- Check that request locks are released after both successful and failed requests.
- Confirm that legitimate subsequent attendance actions remain possible.
- Do not mark the subtask as Passed until rapid-click behaviour and request handling have been verified at runtime.
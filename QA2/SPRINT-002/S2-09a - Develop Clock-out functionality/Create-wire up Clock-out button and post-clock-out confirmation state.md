# ST-01 - Create/Wire Up Clock-out Button and Post-Clock-out Confirmation State

## Information
- **Ticket ID:** S2-09A
- **Subtask:** Create/Wire Up Clock-out Button and Post-Clock-out Confirmation State
- **Assigned developer:** Nhlakanipho Luthuli
- **Tester:** Saajidah
- **Current QA status:** Pass

## Objective
- Verify that the Clock-out button is displayed when the user has an active clock-in session.
- Ensure that clicking the Clock-out button triggers the correct backend request.
- Verify that a successful clock-out updates the interface and displays confirmation to the user.

## Acceptance Criteria
- [x] The Clock-out button is displayed when the user is currently clocked in.
- [x] The Clock-out button matches the approved Figma design.
- [x] The button is connected to the clock-out functionality.
- [x] Clicking the button triggers the expected backend API request.
- [x] A loading or disabled state is displayed while the request is processing.
- [x] After a successful clock-out, the interface updates to show that the user is no longer clocked in.
- [x] A confirmation message is displayed after successful clock-out.
- [x] The confirmation displays the recorded clock-out timestamp and shift duration when provided by the backend response.
- [x] If the clock-out request fails, the user receives a clear error message without the interface displaying an incorrect successful clock-out state.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Open the clock-out page while logged in with an active clock-in session. | The Clock-out button is visible to the user. | Passed |
| TC-02 | Compare the Clock-out button and confirmation layout with the approved Figma design. | The button and confirmation state follow the approved design. | Passed |
| TC-03 | Review the Clock-out button's functionality in VS Code. | The button is connected to the correct clock-out action. | Passed |
| TC-04 | Click the Clock-out button while the user has an active session. | The expected backend clock-out request is triggered. | Passed |
| TC-05 | Observe the interface while the clock-out request is processing. | A loading or disabled state is displayed while the request is pending. | Passed |
| TC-06 | Complete a successful clock-out request. | The interface updates from the active clocked-in state to the clocked-out state. | Passed |
| TC-07 | Review the post-clock-out confirmation message. | A clear success confirmation is displayed. | Passed (Code Review) |
| TC-08 | Check the clock-out timestamp and shift duration displayed in the confirmation. | The displayed information matches the successful backend response. | Passed |
| TC-09 | Simulate or trigger a failed clock-out request using the available test setup. | A clear error message is displayed and the interface does not incorrectly show a successful clock-out. | Passed |
| TC-10 | Open or refresh the clock-out page after successfully clocking out. | The interface reflects the user's updated clock-out status. | Passed |

## Linked Bugs
- None recorded yet.
- Add a bug reference if the Clock-out button is missing, does not trigger the expected request, or the confirmation state displays incorrect information.

## Testing History

### Initial QA Review - Pass

- **Tester:** Saajidah
- **Test case ID:** TC-01 to TC-10
- **Branch:** ` frontend2-feature/s2-09a-ui`.
- **Commit SHA / Figma version:** Not yet recorded
- **Environment:** Local PHP/MySQL environment using XAMPP, browser and VS Code
- **Preconditions:**
  - The developer's S2-09A work has been pulled into QA2.
  - The local project is running.
  - A test user account is available.
  - The test user can be placed in an active clock-in session.
  - The clock-out backend endpoint is available for integration testing.

#### Steps to Reproduce
1. Open the project in VS Code.
2. Locate the clock-out page and its related frontend JavaScript files.
3. Review how the Clock-out button is connected to the clock-out functionality.
4. Start the project using the documented local setup instructions.
5. Log in using a test account that has an active clock-in session.
6. Open the clock-out page in the browser.
7. Check whether the Clock-out button is visible and compare it with the Figma design.
8. Open Developer Tools by pressing F12 and select the Network tab.
9. Click the Clock-out button.
10. Observe whether the expected backend request is sent and whether a loading state appears.
11. Check the response and observe whether the interface updates after a successful request.
12. Review the confirmation message, timestamp and shift duration.
13. Test an unsuccessful request using the available test setup and check the displayed error message.
14. Refresh the page and verify that the updated clock-out status is displayed.

#### Expected Result
- The Clock-out button is visible for users with an active clock-in session.
- Clicking the button triggers the correct backend request.
- A loading or disabled state appears while the request is processing.
- A successful response updates the interface and displays a confirmation.
- The recorded clock-out timestamp and duration are displayed correctly when supplied by the backend.
- Failed requests display an appropriate error message without incorrectly changing the user's attendance state.

#### Actual Result
- The clock-out page contains a Clock-out button that is enabled when the user has an active session.
- The button opens a confirmation dialog before the clock-out action is submitted.
- The JavaScript connects the confirmation action to `clock-out-submit.php` using a POST request.
- A processing state is displayed while the request is being handled.
- The successful response updates the interface to the clocked-out state.
- The success confirmation displays "Clocked Out!" and uses the returned clock-out timestamp and duration when available.
- Failed requests display an error message and provide a retry option without displaying a false successful clock-out state.
- The existing QA results for TC-01 to TC-06 and TC-08 to TC-10 were retained.
- TC-07 was confirmed through code review.

#### Result
- Pass.

#### Bug Reference
- None recorded.

#### Evidence
- `frontend/pages/clock-out.php`
- `frontend/assets/js/clock-out.js`
- `frontend/assets/css/pages/clock-out.css`
- `frontend/clock-out-submit.php`
- `backend/controllers/clock-out.php`
- `docs/clock-out-api.md`

#### Notes
- The clock-out button and confirmation flow are implemented.
- The frontend uses the shared status component for loading, success and error feedback.
- The clock-out timestamp and duration are read from the backend response.
- Backend timestamp generation, duration persistence and server-side validation belong to S2-09B.
- Duplicate-submission prevention is covered by S2-10A.
- TC-07 was confirmed through code review; this does not represent a separate runtime test.
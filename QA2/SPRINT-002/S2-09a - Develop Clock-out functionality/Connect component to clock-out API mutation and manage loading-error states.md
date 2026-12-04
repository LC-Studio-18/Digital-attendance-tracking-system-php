# ST-02 - Connect Component to Clock-out API Mutation and Manage Loading/Error States

## Information
- **Ticket ID:** S2-09A
- **Subtask:** Connect Component to Clock-out API Mutation and Manage Loading/Error States
- **Assigned developer:** Yaghya Abdul
- **Tester:** Saajidah
- **Current QA status:** Partial (Code Review)

## Objective
- Verify that the Clock-out component is connected to the correct backend API endpoint.
- Ensure that clicking the Clock-out button triggers the expected API request.
- Verify that loading, successful response and error states are handled correctly.
- Ensure that the interface remains stable when a clock-out request fails.

## Acceptance Criteria
- [x] The Clock-out component is connected to the correct backend API endpoint. (Code Review)
- [x] The Clock-out button is connected to the clock-out request handler. (Code Review)
- [x] The request uses POST and sends the required request token in the JSON body. (Code Review)
- [x] A loading state is implemented while the API request is processing. (Code Review)
- [x] The Clock-out button is disabled during request processing. (Code Review)
- [x] A successful API response updates the interface to reflect the user's clocked-out status. (Code Review)
- [x] API errors are handled with user-friendly messages. (Code Review)
- [x] Network failures are handled with an error or offline message and retry option. (Code Review)
- [x] The interface only displays the successful clock-out state after a successful response. (Code Review)

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the Clock-out component and API connection in VS Code. | The component is connected to the correct clock-out API functionality. | Pass (Code Review) |
| TC-02 | Compare the API request with the documented backend API contract. | The request uses the correct endpoint, HTTP method and required request information. | Pass (Code Review) |
| TC-03 | Click the Clock-out button while the user has an active session. | The expected backend API request is triggered. | Not Run |
| TC-04 | Observe the interface while the clock-out request is processing. | A loading indicator or loading message is displayed. | Not Run |
| TC-05 | Observe the Clock-out button while the request is processing. | The button is disabled or protected against another submission. | Not Run |
| TC-06 | Complete a successful clock-out API request. | The interface updates to reflect the successful clock-out response. | Not Run |
| TC-07 | Trigger a clock-out request that returns a backend error response. | A clear and appropriate error message is displayed. | Not Run |
| TC-08 | Simulate a network failure during the clock-out request. | The interface handles the failure without crashing or displaying false success feedback. | Not Run |
| TC-09 | Review the interface after a failed clock-out request. | The user's attendance state remains accurate and the interface remains usable. | Not Run |
| TC-10 | Review the request and response in the browser Developer Tools Network tab. | The request details, response status and response body are consistent with the API contract. | Not Run |

## Linked Bugs
- None recorded yet.

## Testing History

### Initial QA Review - Partial (Code Review)

- **Tester:** Saajidah
- **Test case ID:** TC-01 to TC-10
- **Branch:** `frontend2-feature/s2-09a-ui`. 
- **Commit SHA / Figma version:** Not yet recorded
- **Environment:** Local PHP/MySQL environment using XAMPP, browser and VS Code
- **Preconditions:**
  - The developer's S2-09A work has been pulled into QA2.
  - The local project is running.
  - The clock-out backend API is available.
  - A test user account is logged in with an active clock-in session.
  - The API contract is accessible for comparison.

#### Steps to Reproduce
1. Open the project in VS Code.
2. Locate the clock-out page, JavaScript files and API connection.
3. Review how the Clock-out component sends requests to the backend.
4. Start the project using the documented local setup instructions.
5. Log in using a test account with an active clock-in session.
6. Open the clock-out page in the browser.
7. Press F12 and select the Network tab.
8. Click the Clock-out button.
9. Check whether the expected backend request is triggered.
10. Observe whether a loading state appears while the request is processing.
11. Check whether the Clock-out button is disabled during the request.
12. Inspect the request method, endpoint, payload and response.
13. Verify that a successful response updates the interface correctly.
14. Test an unsuccessful request using the available test setup.
15. Check whether an appropriate error message appears and whether the interface remains usable.

#### Expected Result
- The Clock-out component communicates with the correct backend API.
- The correct request is sent when the user clicks the Clock-out button.
- Loading feedback is displayed while the request is processing.
- Repeated submissions are prevented while the request is in progress.
- Successful responses update the user's attendance state.
- Failed requests display clear error messages without incorrectly changing the user's attendance state.
- The interface remains stable during network or backend failures.

#### Actual Result
- Code review confirmed that `clock-out.js` sends a POST request to `clock-out-submit.php`.
- The request includes a JSON `request_token` and uses same-origin credentials.
- The backend controller accepts POST requests and returns the clock-out result using the documented response structure.
- The shared `status-states.js` handles loading, slow connection, offline, error and retry states.
- The Clock-out button is disabled while the request is processing.
- The frontend updates to the successful clock-out state after receiving a successful response.
- Runtime behaviour and the actual browser Network request have not yet been tested.

#### Result
- Partial (Code Review).
- TC-01 and TC-02 passed through code review.
- TC-03 to TC-10 still require runtime testing.

#### Bug Reference
- None recorded.

#### Evidence
- `frontend/assets/js/clock-out.js`
- `frontend/assets/js/status-states.js`
- `frontend/pages/clock-out.php`
- `frontend/clock-out-submit.php`
- `backend/controllers/clock-out.php`
- `docs/duplicate-clock-api.md`
- Browser Network evidence pending.
- Runtime screenshots pending.

#### Notes
- The frontend uses `clock-out-submit.php` as its clock-out endpoint.
- The request uses POST and sends `request_token` as JSON.
- The shared action runner provides loading feedback, retry handling and request locking.
- The backend API contract matches the request structure used by the frontend.
- Code review does not confirm that the live API request works in the browser.
- TC-03 to TC-10 must still be tested in the running application.
- Backend clock-out timestamp generation, duration persistence and server-side validation belong to S2-09B.
- Duplicate-submission prevention is covered in more detail under S2-10A.
- Do not mark the subtask as fully Passed until the remaining runtime tests have been completed.
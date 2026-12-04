# ST-02 - Implement Clock-in and Status Endpoints with Input/State Validation

## Information
- **Ticket ID:** S2-08B
- **Subtask:** Implement Clock-in and Status Endpoints with Input/State Validation
- **Assigned developer:** Nonhlanhla Kunene
- **Tester:** Saajidah
- **Current QA status:** Pass (Implementation Review)

## Objective
- Verify that the backend provides an endpoint for recording a user's clock-in and an endpoint for retrieving their current clock-in status.
- Ensure that incoming requests are validated and that the system checks the user's attendance state before allowing a clock-in.
- Verify that the endpoints return appropriate HTTP status codes and structured responses for successful and unsuccessful requests.

## Acceptance Criteria
- [x] An authenticated endpoint is available to record a user's clock-in.
- [x] An endpoint is available to retrieve the current user's active clock-in or shift status.
- [x] The clock-in endpoint validates the required request information before processing the request.
- [x] The system checks the user's current attendance state before allowing a clock-in.
- [x] Invalid or incomplete requests return appropriate HTTP status codes and structured error responses.
- [x] Unauthenticated requests are rejected.
- [x] Successful clock-in requests return a clear response containing the recorded clock-in information.
- [x] The status endpoint returns the correct attendance status for the authenticated user.
- [x] The clock-in request and response formats are documented for frontend integration. The status endpoint response still needs to be added to the API documentation.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the clock-in endpoint implementation. | An endpoint exists to accept and process clock-in requests. | Passed |
| TC-02 | Review the current-status endpoint implementation. | An endpoint exists to retrieve the authenticated user's current clock-in status. | Passed |
| TC-03 | Review the valid clock-in request handling. | The backend accepts a valid request and returns the recorded clock-in information. | Passed (Code Review) |
| TC-04 | Review clock-in request handling when required information is missing. | The request is rejected with an appropriate HTTP status code and structured validation error. | Passed (Code Review) |
| TC-05 | Review clock-in request handling with invalid input. | The request is rejected and a clear validation error is returned. | Passed (Code Review) |
| TC-06 | Review the attendance-state validation when the user already has an active clock-in record. | The request returns an appropriate conflict response instead of creating another active session. | Passed (Code Review) |
| TC-07 | Review the current clock-in status response for an authenticated user. | The endpoint returns the correct current status for that user. | Passed (Code Review) |
| TC-08 | Review the status response when the user has no active clock-in record. | The endpoint returns OUT status and a null attendance record. | Passed (Code Review) |
| TC-09 | Review authentication protection on the clock-in endpoint. | Requests without an authenticated session are rejected with an unauthorized response. | Passed (Code Review) |
| TC-10 | Review authentication protection on the current-status endpoint. | Requests without an authenticated session are rejected with an unauthorized response. | Passed (Code Review) |
| TC-11 | Review the endpoint response formats and API documentation. | Clock-in request fields, response payloads and HTTP status codes are documented. The status endpoint response format is also available in the implementation. | Partial |

## Linked Bugs
- None recorded.
- Follow up by documenting the current-status endpoint response format in the API documentation.

## Testing History

### Initial QA Review - Pass (Implementation Review)

- **Tester:** Saajidah
- **Test case ID:** TC-01 to TC-11
- **Branch:** `backend2-feature/s2-08b-validation`
- **Commit SHA / Figma version:** `43096dcefdf41172011820e85f6a74c878bd9d45`
- **Environment:** ZIP project review, VS Code code inspection and backend implementation review.
- **Preconditions:**
  - The developer's S2-08B work was available in the project ZIP.
  - The backend controller, model and API documentation files were accessible.
  - The implementation could be reviewed against the project requirements.

#### Steps to Reproduce
1. Open the project in VS Code.
2. Locate the backend controller files.
3. Open `backend/controllers/clock-in.php`.
4. Review the POST request method validation and authentication check.
5. Inspect how the request token is extracted and validated.
6. Review how the backend checks whether the user already has an active attendance session.
7. Open `backend/controllers/clock-in-status.php`.
8. Review the GET request method validation and authentication check.
9. Inspect how the authenticated user's active attendance record is retrieved.
10. Review the JSON success and error response handling.
11. Open `backend/includes/IdempotencyService.php` and inspect request-token validation and attendance record creation.
12. Review `docs/duplicate-clock-api.md` for the documented clock-in request and response formats.
13. Compare the implementation with the acceptance criteria.

#### Expected Result
- Both the clock-in and current-status endpoints are available.
- Valid requests are accepted and invalid requests are rejected.
- The backend checks authentication and the user's current attendance state.
- Appropriate HTTP status codes and structured responses are returned.
- The current-status endpoint reports the correct status for the authenticated user.
- The API contract is documented and consistent with the implementation.

#### Actual Result
- The clock-in handler was found in `backend/controllers/clock-in.php`.
- The current-status handler was found in `backend/controllers/clock-in-status.php`.
- The clock-in endpoint accepts POST requests and the status endpoint accepts GET requests.
- Both endpoints use the shared authentication check.
- The clock-in handler validates the request token and rejects missing or invalid tokens.
- The backend checks for an existing active attendance session and returns a 409 conflict response when the user is already clocked in.
- The server generates the clock-in timestamp using the Africa/Johannesburg timezone.
- The status endpoint retrieves the authenticated user's active attendance record and returns IN or OUT status.
- Structured JSON success and error responses are implemented.
- The clock-in API request and response format is documented in `docs/duplicate-clock-api.md`.
- The status endpoint response format is implemented but still needs to be added to the API documentation.
- Actual HTTP endpoint execution was not performed during this ZIP review.

#### Result
- Pass (Implementation Review).

#### Bug Reference
- None recorded.

#### Evidence
- `backend/controllers/clock-in.php` - Clock-in endpoint and request validation.
- `backend/controllers/clock-in-status.php` - Current attendance status endpoint.
- `backend/models/AttendanceModel.php` - Active attendance session retrieval.
- `backend/includes/IdempotencyService.php` - Request-token validation and attendance record creation.
- `backend/includes/functions.php` - Authentication checks.
- `backend/includes/error-handler.php` - Structured JSON responses.
- `docs/duplicate-clock-api.md` - Clock-in API request and response documentation.

#### Notes
- The clock-in and current-status endpoint implementations were reviewed from the project ZIP.
- The backend uses the authenticated user's session ID rather than accepting a user ID from the request.
- The server generates the clock-in timestamp instead of relying on a client-submitted timestamp.
- The clock-in endpoint checks for an existing active session before creating another record.
- The current-status endpoint returns IN when an active session exists and OUT when no active session is found.
- The status endpoint response should be added to the API documentation for frontend integration.
- Actual HTTP request testing is still required to confirm runtime behaviour.
- Detailed concurrency and duplicate-submission testing belongs to the relevant duplicate-prevention work under S2-10.
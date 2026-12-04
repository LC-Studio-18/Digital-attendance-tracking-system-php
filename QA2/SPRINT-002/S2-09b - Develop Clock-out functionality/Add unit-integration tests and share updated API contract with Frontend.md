# ST-03 - Add Unit/Integration Tests and Share Updated API Contract with Frontend

## Information
- Ticket ID: S2-09B
- Subtask: Add unit/integration tests and share updated API contract with Frontend
- Assigned developer: Saajidah (QA)
- Backend developer: Yaghya Abdul
- Tester: Saajidah
- Current QA status: Pass with follow-up - test execution passed; the API contract and Frontend handover remain incomplete.

## Objective
- Verify that the clock-out backend is covered by unit and integration tests and ensure the updated API contract is documented and shared with the Frontend team for integration.

## Acceptance Criteria
- [ ] Isolated unit tests cover a valid clock-out request.
- [ ] Isolated unit tests cover an attempt to clock out without an active clock-in session.
- [x] Tests cover duplicate clock-out requests.
- [x] Tests cover unauthorized clock-out requests.
- [x] Integration tests verify that a successful clock-out updates the correct attendance record in the database.
- [x] Integration tests verify that invalid requests do not cause incorrect database updates.
- [x] Test results are recorded and available for review.
- [ ] The updated clock-out API contract documents the request method, endpoint, required request data, response payloads, HTTP status codes and error responses.
- [ ] The updated API contract is shared with the Frontend team.
- [ ] The Frontend team has the information needed to integrate with the clock-out endpoint.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the unit tests for a valid clock-out request. | Tests verify that a valid request closes the employee's active session successfully. | Partial - model-level database test exists; no isolated unit test found |
| TC-02 | Review the unit tests for an employee without an active clock-in session. | Tests verify that the request is rejected with the expected HTTP status code and structured error response. | Partial - covered by database-backed model/API tests; no isolated unit test found |
| TC-03 | Review the tests for duplicate clock-out requests. | Tests verify that duplicate requests are handled correctly without creating incorrect attendance updates. | Passed |
| TC-04 | Review the tests for unauthorized clock-out requests. | Tests verify that unauthenticated requests are rejected. | Passed |
| TC-05 | Review the integration tests for successful clock-out database updates. | Tests verify that the correct attendance record is closed and the clock-out timestamp and session duration are persisted. | Passed |
| TC-06 | Review the integration tests for invalid clock-out requests. | Tests verify that invalid requests do not incorrectly modify attendance records. | Passed |
| TC-07 | Run the available clock-out unit and integration tests. | Tests execute successfully and produce clear results without unexpected failures. | Passed |
| TC-08 | Review the updated clock-out API contract. | The documentation accurately describes the endpoint, request data, successful response, error responses and HTTP status codes. | Not Passed - documentation does not match the implementation |
| TC-09 | Verify that the updated API contract has been shared with the Frontend team. | The Frontend team can access the updated contract and has the information required for integration. | Not Verified - no handover evidence found |

## Linked Bugs
- None recorded yet.
- Add a bug reference if tests fail, required test coverage is missing, or the API contract contains incorrect or incomplete information.

## Testing History

### Initial QA Review - Completed 2026-12-02

- Tester: Saajidah.
- Test case ID: TC-01 to TC-09.
- Branch: `frontend2-feature/s2-09a-ui` .
- Commit SHA / Figma version: Not yet recorded.
- Environment: Windows, PHP 8.2.12, XAMPP/MySQL on port 3306.
- Test command: `C:\xampp\php\php.exe tests\clock_out_test.php`
- Test output: All 24 model and endpoint checks passed. The test uses a disposable `attendance_test` database and removes it when finished.
- Preconditions:
  - The developer's S2-09B backend changes have been pulled into the QA branch.
  - The local PHP application and MySQL database are configured.
  - The required test dependencies are installed.
  - The clock-out endpoint and related test files are available.
  - The updated API contract is available for review.

#### Steps to Reproduce
1. Open the project in VS Code.
2. Locate the clock-out unit and integration test files.
3. Review the tests for valid clock-out, missing active session, duplicate requests and unauthorized access.
4. Check whether integration tests verify the database updates after a successful clock-out.
5. Run `C:\xampp\php\php.exe tests\clock_out_test.php` from the project root.
6. Review the test output and record any failures.
7. Locate the updated clock-out API contract.
8. Check that the documented endpoint, request method, required data, response payloads, HTTP status codes and error responses match the actual backend implementation.
9. Verify that the updated API contract has been shared with the Frontend team.
10. Record the test results and any outstanding documentation or communication issues.

#### Expected Result
- Unit and integration tests cover the required clock-out scenarios.
- Successful clock-out requests correctly update the database.
- Invalid, duplicate and unauthorized requests are handled appropriately.
- The updated API contract accurately reflects the backend implementation.
- The Frontend team receives the updated contract and can use it for integration.

#### Actual Result
- TC-03 to TC-07 passed. The test suite verifies successful database updates and duration persistence; no-active-session, invalid-token, unauthorized, duplicate/retry and error-response behavior.
- TC-01 and TC-02 are partial: the model tests use a real disposable database, so they are database-backed tests rather than isolated unit tests.
- TC-08 did not pass. `docs/clock-out-api.md` says the request has no body and shows the older `success`/`error` response format. The implementation requires a JSON `request_token` and returns the standard `status`, `message`, `code` and `data.record` format. The documented route also needs to be checked against the actual `.php` routes.
- TC-09 could not be verified because no evidence of the updated contract being shared with Frontend was found.

#### Result
Pass with follow-up - test execution passed; isolated unit-test coverage, an accurate API contract and Frontend handover evidence remain outstanding.

#### Bug Reference
- None recorded.

#### Evidence
- Test command: `C:\xampp\php\php.exe tests\clock_out_test.php` - all 24 checks passed.
- Test file: `../../../tests/clock_out_test.php`.
- Contract reviewed: `../../../docs/clock-out-api.md`.
- Frontend handover evidence: not available.

#### Notes
- This subtask is assigned to Saajidah and focuses on QA test coverage, API contract verification and communication with the Frontend team.
- Yaghya Abdul is responsible for the backend implementation.
- Verify the API contract against the actual endpoint implementation rather than assuming the documented request method, route or payload.
- The model tests use a disposable real database; a separate isolated unit-test suite was not found.
- A full acceptance pass requires the API contract to be corrected and evidence of the Frontend handover to be recorded.
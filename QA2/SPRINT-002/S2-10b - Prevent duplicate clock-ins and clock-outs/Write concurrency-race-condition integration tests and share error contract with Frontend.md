# ST-03 - Write Concurrency/Race-Condition Integration Tests and Share Error Contract with Frontend

## Information

- **Ticket ID:** S2-10B
- **Subtask:** Write Concurrency/Race-Condition Integration Tests and Share Error Contract with Frontend
- **Assigned developer:** Nuriyah Davids
- **Tester:** Saajidah
- **Current QA status:** Passed

## Objective
- Verify that automated integration tests cover simultaneous clock-in and clock-out requests to prevent duplicate or inconsistent attendance records.
- Ensure race conditions are handled correctly by the backend and database.
- Verify that the standardized API error contract is documented and shared with the frontend developer.

## Acceptance Criteria
- [x] Integration tests cover simultaneous clock-in requests for the same employee.
- [x] Integration tests cover simultaneous clock-out requests for the same employee.
- [x] Tests verify that concurrent requests cannot create multiple active attendance sessions.
- [ ] Tests verify that only one conflicting operation succeeds where applicable, and other requests receive the agreed rejection response.
- [x] Tests verify that concurrent requests do not leave attendance records in an inconsistent state.
- [ ] Tests cover the appropriate HTTP status codes and structured conflict error responses.
- [ ] Tests verify that valid attendance operations continue to work after a conflict or rejected request.
- [ ] The standardized API error contract documents the relevant HTTP status codes, error codes and messages.
- [ ] The error contract is shared with the frontend developer.
- [x] Integration test results and API documentation are available for review.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review and execute the integration test for simultaneous clock-in requests from the same employee | Only one active attendance session is created; conflicting requests are rejected according to the agreed API contract | Partial - concurrent service/model workers passed; HTTP endpoint response not tested |
| TC-02 | Review and execute the integration test for simultaneous clock-out requests against the same active session | The session is closed correctly without duplicate or inconsistent updates | Partial - concurrent model workers passed; HTTP endpoint race not tested |
| TC-03 | Inspect database records after simultaneous clock-in requests | No more than one active attendance session exists for the employee | Passed |
| TC-04 | Inspect database records after simultaneous clock-out requests | The attendance session has one valid clock-out result and no duplicate or inconsistent records | Passed |
| TC-05 | Review API responses from concurrent conflicting requests | Rejected requests return the agreed HTTP status and structured conflict error response | Not Run - worker results are service codes, not HTTP responses |
| TC-06 | Test a valid attendance operation after a concurrent request conflict | The employee's attendance state remains correct and subsequent valid operations can be completed | Partial - model/UI recovery checks passed, but no concurrent HTTP recovery test |
| TC-07 | Review the documented API error contract | Conflict status codes, error codes, response fields and messages are clearly documented | Not Passed - current contract is outdated/incomplete |
| TC-08 | Execute the relevant backend integration test suite | Relevant tests execute successfully, with failures and skipped tests identified and recorded | Passed - 14 concurrency, 24 clock-out integration, and 8 UI tests passed |

## Linked Bugs
- None recorded. Add a bug reference if testing identifies an issue.

## Testing History

### 2026-12-02 - Concurrency integration testing and API contract review
- Tester: Saajidah.
- Test case ID: TC-01 to TC-09.
- Branch: `backend2-feature/s2-10b-error-handling`.
- Commit SHA / API contract version: Not recorded.
- Environment: Windows, PHP 8.2.12, MariaDB 10.4.32/InnoDB; concurrency and API tests used disposable databases.
- Preconditions: Clock-in and clock-out endpoints, database constraints, transactional locking and standardized conflict handling are implemented. The backend integration testing environment and API documentation are available.

#### Steps to Reproduce
1. Open the backend project in VS Code.
2. Locate the backend integration test files.
3. Identify the tests covering simultaneous clock-in and clock-out requests.
4. Review whether the tests send concurrent requests for the same employee rather than executing requests one after another.
5. Run the simultaneous clock-in integration test.
6. Inspect the API responses and verify that only one request successfully creates an active attendance session.
7. Check the database to confirm that no duplicate open attendance records were created.
8. Run the simultaneous clock-out integration test against an employee with an active attendance session.
9. Inspect the responses and verify that the session is not closed or updated incorrectly by competing requests.
10. Check the database to confirm that the attendance record remains consistent.
11. Review the conflict responses returned by rejected requests.
12. Verify that the HTTP status codes and structured error information match the agreed API contract.
13. Review the documented API error contract and confirm that it includes the relevant error codes, messages and response fields.
14. Check the project documentation or team communication to verify that the error contract was shared with the frontend developer.
15. Run the relevant backend integration test suite.
16. Record the results and attach the available API, database and automated test evidence.

#### Expected Result
- Simultaneous clock-in requests cannot create multiple active attendance sessions for the same employee.
- Simultaneous clock-out requests cannot produce duplicate or inconsistent session updates.
- Conflicting requests are rejected using the agreed HTTP status codes and structured error responses.
- Database records remain consistent after concurrent operations.
- Valid attendance operations can continue after a conflict has been handled.
- The API error contract clearly documents the relevant conflict response structure.
- The frontend developer has received the documented contract for implementing client-side conflict handling.
- Relevant integration tests execute successfully.

#### Actual Result
- `tests/concurrency_test.php 2 8` passed all 14 checks using eight separate PHP worker processes on a disposable database with the S2-10B migration applied.
- `tests/clock_out_test.php` passed all 24 model and HTTP endpoint checks; `node --test tests/clock_ui_test.js` passed all 8 UI checks.
- The concurrency test exercises model/service/database behavior, not simultaneous HTTP controller requests.
- The configured `attendance_db` is missing the S2-10B generated column and unique index; it was not modified during testing.
- The current clock-out API document does not describe the implemented standardized conflict response, and no Frontend handover evidence was found.

#### Result
Not Passed - concurrency model/database tests passed, but the application database migration, HTTP-level race responses and Frontend handover remain outstanding.

#### Bug Reference
- To be recorded if an issue is identified.

#### Evidence
- `../../../tests/concurrency_test.php` - 14 checks passed on disposable database.
- `../../../tests/clock_out_test.php` - 24 checks passed.
- `../../../tests/clock_ui_test.js` - 8 checks passed.
- HTTP-level concurrent response evidence and Frontend handover evidence: not collected.

#### Notes
- **Concurrency:** Multiple requests or operations being processed at approximately the same time.
- **Race condition:** A problem that can occur when multiple operations access or change the same data before the other operation has completed.
- **Integration testing:** Testing how different parts of the system work together, such as the API, database, validation logic and transaction handling.
- Sending two requests one after another does not adequately test a race condition. Verify that the integration tests actually execute requests concurrently.
- A successful API response alone does not prove that the database is consistent. Inspect the resulting attendance records.
- The error contract should identify the agreed HTTP status codes, structured error codes, response fields and messages. Do not assume specific field names or response formats without checking the documented contract.
- Sharing the contract means the frontend developer must have access to the agreed response structure; simply creating an undocumented error response is not sufficient.
- This subtask focuses on concurrency integration tests and the frontend API handover. Database-level protection is covered by ST-01, while endpoint validation and standardized conflict responses are covered by ST-02.
- The configured application database has not had the S2-10B migration applied; the concurrency test was intentionally run on a disposable database because it updates attendance rows for its selected staff ID.
- Do not mark the subtask as fully Passed until HTTP-level conflict responses and the Frontend error-contract handover have been verified.
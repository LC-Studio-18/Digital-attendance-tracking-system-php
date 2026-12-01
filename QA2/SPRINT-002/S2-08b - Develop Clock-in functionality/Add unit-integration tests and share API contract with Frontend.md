# ST-03 - Add Unit/Integration Tests and Share API Contract with Frontend

## Information
- Ticket ID: S2-08b
- Subtask: Add unit/integration tests and share API contract with Frontend
- Assigned developer: Yaghya Abdul
- Tester: Saajidah
- Current QA status: Not Started

## Objective
- Verify the clock-in backend functionality through unit and integration tests and provide the Frontend team with a documented API contract covering request payloads, response structures, and HTTP status codes.

## Acceptance Criteria
- [ ] Unit tests cover successful clock-in requests.
- [ ] Integration tests verify that valid clock-in requests create the correct database records.
- [ ] Tests cover duplicate and invalid clock-in attempts.
- [ ] Tests verify that unauthorized requests are rejected appropriately.
- [ ] API request payload and response structures are documented.
- [ ] Relevant HTTP status codes and error responses are documented.
- [ ] API contract documentation is shared with the Frontend team.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review unit tests for successful clock-in requests | Tests verify that valid clock-in requests are processed successfully | Not Started |
| TC-02 | Review integration tests for clock-in persistence | Valid clock-in requests create the correct attendance records in the database | Not Started |
| TC-03 | Test or review duplicate clock-in handling | Duplicate requests are rejected with the appropriate HTTP status code and structured error response | Not Started |
| TC-04 | Test or review invalid clock-in requests | Invalid requests are rejected with appropriate error responses | Not Started |
| TC-05 | Test or review unauthorized clock-in requests | Requests without valid authentication are rejected appropriately | Not Started |
| TC-06 | Review the documented API request payload | Required request fields and payload structure are clearly documented | Not Started |
| TC-07 | Review the documented API response structure and HTTP status codes | Success and error responses include the correct documented structures and status codes | Not Started |
| TC-08 | Verify that the API contract is shared with the Frontend team | Frontend developers can access and understand the API documentation needed for integration | Not Started |

## Linked Bugs
- None identified.

## Testing History

### 30 November 2026 - Initial QA documentation
- Tester: Saajidah.
- Test case ID: TC-01, TC-02, TC-03, TC-04, TC-05, TC-06, TC-07, TC-08.
- Branch: Not yet tested.
- Commit SHA / Figma version: Not applicable.
- Environment: Not yet tested.
- Preconditions: QA documentation prepared. Backend unit/integration tests and API contract documentation require developer implementation before verification.

#### Steps to Reproduce
1. Retrieve the developer's latest backend changes.
2. Review the unit tests covering successful clock-in requests.
3. Run the available unit and integration tests.
4. Verify that valid clock-in requests create the expected attendance records in MySQL.
5. Review how duplicate and invalid clock-in requests are handled.
6. Verify that unauthorized requests are rejected.
7. Open the API contract documentation.
8. Review the request payload, response structures, and HTTP status codes.
9. Confirm that the API contract has been shared with the Frontend team.

#### Expected Result
- Unit and integration tests cover the required clock-in scenarios.
- Valid clock-in requests are persisted correctly.
- Duplicate, invalid, and unauthorized requests are handled appropriately.
- API request and response structures are documented accurately.
- HTTP status codes and error responses are clearly explained.
- Frontend developers have access to the API contract.

#### Actual Result
- Not yet tested.

#### Result
Not Run

#### Bug Reference
- None identified.

#### Evidence
- No testing evidence recorded.

#### Notes
- This subtask covers backend testing and API contract documentation.
- Verify actual database records rather than relying only on successful API responses.
- Do not mark tests as passed without reviewing the test results or running the relevant tests.
- Frontend integration is outside the scope of this subtask; the focus is on making the API contract available to the Frontend team.
# ST-01 - Review Figma Specs, API Contract, and Dependency States

## Information
- Ticket ID: S2-08a
- Subtask: Review Figma specs, API contract, and dependency states
- Assigned developer: Yaghya Abdul
- Tester: Saajidah
- Current QA status: Not Started

## Objective
- Review the approved Figma designs, clock-in API contract, and dependency states to confirm that all requirements are available before frontend development begins.

## Acceptance Criteria
- [ ] Clock-in Figma designs are reviewed and the required UI elements and interactions are identified.
- [ ] Clock-in API contract is reviewed, including the expected request payload, response structure, and error responses.
- [ ] Hard dependencies are checked to confirm their availability and readiness.
- [ ] Soft dependencies are reviewed to identify any outstanding API contract agreements.
- [ ] Missing requirements, unavailable dependencies, or inconsistencies are documented and communicated before development proceeds.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the approved clock-in Figma designs | Required clock-in UI elements, layout, and interactions are identified and match the approved design | Not Started |
| TC-02 | Review the clock-in API contract | Request payload, success response, and error response structures are documented and understood | Not Started |
| TC-03 | Check the hard dependencies (S2-04, S2-07, S2-08 Backend, S2-13A) | All required dependencies are available or any outstanding blockers are documented | Not Started |
| TC-04 | Check the soft dependency for early API payload agreement | API payload requirements are agreed upon or outstanding items are documented | Not Started |
| TC-05 | Compare Figma requirements with the API contract | UI requirements and API capabilities are consistent; any gaps or inconsistencies are documented | Not Started |

## Linked Bugs
- None identified.

## Testing History

### 30 November 2026 - Initial QA documentation
- Tester: Saajidah.
- Test case ID: TC-01, TC-02, TC-03, TC-04, TC-05.
- Branch: Not yet tested.
- Commit SHA / Figma version: Not yet reviewed.
- Environment: Not yet tested.
- Preconditions: QA documentation prepared. Figma designs, API contract, and dependency states still require review.

#### Steps to Reproduce
1. Open the approved clock-in Figma design.
2. Review the clock-in screen layout, UI elements, and interactions.
3. Review the clock-in backend API contract and identify the expected request and response structures.
4. Check the status and availability of dependencies S2-04, S2-07, S2-08 Backend, and S2-13A.
5. Confirm whether the early API payload agreement has been completed.
6. Document any missing information, inconsistencies, or blockers.

#### Expected Result
- Figma specifications and API requirements are available and understood.
- Hard dependencies are ready or outstanding blockers are identified.
- API payload requirements are agreed upon.
- Any inconsistencies or missing requirements are documented.

#### Actual Result
- Not yet tested.

#### Result
Not Run

#### Bug Reference
- None identified.

#### Evidence
- No testing evidence recorded.

#### Notes
- This subtask is a review of specifications, API requirements, and dependencies before frontend implementation.
- Do not mark dependencies as complete until their availability has been verified.
- Outstanding dependencies must be documented as blockers where applicable.
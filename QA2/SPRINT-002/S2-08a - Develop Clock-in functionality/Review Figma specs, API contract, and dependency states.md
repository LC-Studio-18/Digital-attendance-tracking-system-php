# ST-01 - Review Figma Specs, API Contract, and Dependency States

## Information
- **Ticket ID:** S2-08A
- **Subtask:** Review Figma specs, API contract, and dependency states
- **Assigned developer:** Ishma-iel Gray
- **Tester:** Saajidah
- **Current QA status:** Passed

## Objective
- Verify that the clock-in Figma designs, API contract and required dependencies are available, documented and aligned with the S2-08A frontend requirements.

## Acceptance Criteria
- [x] Clock-in Figma designs are available and contain the required UI elements and states.
- [x] The clock-in API contract is documented and agreed upon with the backend developer.
- [x] Required dependencies (S2-04, S2-07, S2-08B and S2-13A) are reviewed.
- [x] Frontend requirements, API expectations and design specifications are consistent.
- [x] Missing information, disagreements or dependency blockers are identified.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the clock-in Figma design against S2-08A requirements | Design includes the clock-in control and relevant loading, success, error and active clock-in states. | Pass |
| TC-02 | Review the clock-in API contract against backend requirements | API method, endpoint, request payload, expected responses and error handling are documented and agreed upon. | Pass |
| TC-03 | Review the required dependency tickets and their progress | S2-04, S2-07, S2-08B and S2-13A are reviewed, and their availability or outstanding work is identified. | Pass |
| TC-04 | Compare the Figma specifications, API contract and frontend acceptance criteria | Design, API expectations and frontend requirements are aligned. | Pass |

## Linked Bugs
- None.

## Testing History

### 4 December 2026 - Initial requirements and dependency review
- Tester: Saajidah.
- Test case IDs: TC-01, TC-02, TC-03, TC-04.
- Branch: `frontend2-feature/s2-08a-ui`.
- Commit SHA / Figma version: Figma design `S1-08`, node `0-1`; commit SHA not applicable to this requirements review.
- Environment: Figma, project ticket documentation and API contract documentation. Browser testing was not required.
- Preconditions: Clock-in requirements, Figma designs, API documentation and dependency tickets were available for review.

#### Steps to Reproduce
1. Open the S2-08A ticket and review its frontend requirements.
2. Open the provided Figma link and inspect the clock-in screen and its different states.
3. Review the S2-08B backend documentation and agreed clock-in API contract.
4. Check the progress and availability of dependencies S2-04, S2-07, S2-08B and S2-13A.
5. Compare the design, API expectations and frontend acceptance criteria.
6. Identify any missing requirements, inconsistencies or outstanding blockers.

#### Expected Result
- The Figma design includes the required clock-in interface and its different states.
- The API contract provides the necessary information for frontend integration.
- Required dependencies and their progress are identified.
- The design, API contract and frontend requirements are aligned.
- Any missing information or blockers are documented.

#### Actual Result
- The clock-in Figma design was reviewed and contained the required interface elements and states.
- The clock-in API contract was reviewed, including the expected request, responses and error handling.
- Dependencies S2-04, S2-07, S2-08B and S2-13A were reviewed.
- The frontend requirements, API expectations and design specifications were found to be aligned.
- No unresolved inconsistencies or blockers were identified during the review.

#### Result
Pass.

#### Bug Reference
- None.

#### Evidence
- Figma design: [S1-08 Clock-in Design](https://www.figma.com/design/Tlkxebvj6tGK2rqH57wFXN/S1-08?node-id=0-1&t=0aqGnl5ErYzrNuwV-1).
- S2-08B API contract documentation.
- Dependency ticket references: S2-04, S2-07, S2-08B and S2-13A.

#### Notes
- This subtask covers requirements, design and dependency reviews only.
- Testing the working clock-in button and verifying database records are outside the scope of this review.
- Actual frontend functionality testing will take place once implementation and required dependencies are available.
- Passing this subtask does not mean the complete S2-08A frontend functionality has passed QA.
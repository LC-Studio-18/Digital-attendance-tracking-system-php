# ST-01 – Review Figma Specs, API Contract, and Dependency States

## Information

- **Ticket ID:** S2-08A
- **Subtask:** Review Figma Specs, API Contract, and Dependency States
- **Assigned developer:** Ishma-iel Gray
- **Tester:** Saajidah
- **Current QA status:** Not Started

## Objective

- Review the approved Figma designs, clock-in API contract, and related task dependencies before frontend development begins.
- Confirm that the frontend requirements are clearly defined and that the necessary dependencies are available.
- Identify missing information, inconsistencies, or blockers that could affect implementation and integration.

## Acceptance Criteria

- [ ] Approved Figma designs for the clock-in interface have been reviewed.
- [ ] Clock-in API contract, including endpoint, request payload, response structure and error responses, has been reviewed.
- [ ] Hard dependencies have been checked for completion and availability.
- [ ] Soft dependencies have been reviewed and any outstanding agreements identified.
- [ ] Missing requirements, inconsistencies or blockers have been documented.
- [ ] Review findings have been communicated to the relevant developers or team members.

## Review Checklist

| Review ID | Review Area | Expected Result | Status |
|---|---|---|---|
| RV-01 | Figma design review | Clock-in layout, button, status display and relevant UI states match the approved design. | Not Started |
| RV-02 | API endpoint review | Correct clock-in endpoint and HTTP method are documented and available. | Not Started |
| RV-03 | API request payload | Required request fields and data formats are clearly defined. | Not Started |
| RV-04 | API response structure | Success response includes the necessary clock-in information, such as timestamp and status. | Not Started |
| RV-05 | API error handling | Error responses cover validation errors, duplicate clock-ins and network failures. | Not Started |
| RV-06 | Hard dependency review | All required hard dependencies are completed or their outstanding status is documented. | Not Started |
| RV-07 | Soft dependency review | API payload contract has been agreed upon or outstanding decisions are documented. | Not Started |
| RV-08 | Blocker identification | Missing designs, API information or dependencies are identified and reported. | Not Started |

## Dependency Review

| Dependency ID | Description | Dependency Type | Status / Findings |
|---|---|---|---|
| S2-04 | Build page layout, shared styles and login page | Hard | [To be reviewed] |
| S2-07 | Clock-in and clock-out designs | Hard | [To be reviewed] |
| S2-08 (Backend) | Develop clock-in functionality (API endpoint and contract) | Hard | [To be reviewed] |
| S2-13A | Loading, error messages and weak-signal retry | Hard | [To be reviewed] |
| S2-08 (Backend) | Agree on API payload contract early | Soft | [To be reviewed] |

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the approved Figma clock-in designs. | Required UI elements, layouts and states are clearly defined and consistent with the ticket requirements. | Not Started |
| TC-02 | Review the clock-in API contract. | Endpoint, request payload, success response and error responses are documented and understood. | Not Started |
| TC-03 | Review hard dependencies. | Each hard dependency has a confirmed status and any outstanding work is identified. | Not Started |
| TC-04 | Review soft dependencies. | Outstanding agreements, particularly the API payload contract, are identified. | Not Started |
| TC-05 | Identify inconsistencies or missing information. | All findings and potential blockers are documented and communicated. | Not Started |

## Findings / Issues Identified

| Finding ID | Description | Severity | Status | Assigned To |
|---|---|---|---|---|
| F-01 | [Record any missing or unclear Figma specifications] | [TBD] | Not Started | [TBD] |
| F-02 | [Record any missing or unclear API documentation] | [TBD] | Not Started | [TBD] |
| F-03 | [Record any incomplete or blocked dependencies] | [TBD] | Not Started | [TBD] |

## Linked Bugs

- [Add bug references here if actual defects or inconsistencies are identified.]

## Testing History

### [Date] – Initial Review

- **Tester:** [Your name]
- **Test Case IDs:** [TC-01, TC-02, etc.]
- **Branch:** [Branch name]
- **Commit SHA / Figma version:** [Commit SHA or Figma version]
- **Environment:** [Testing environment]
- **Preconditions:** Approved ticket requirements and relevant project documentation available.

#### Steps to Reproduce / Review

1. Open the approved Figma design using the provided link.
2. Review the clock-in interface and compare its elements against the ticket requirements.
3. Locate and review the clock-in API documentation or agreed API contract.
4. Verify the endpoint, request payload, response structure and error handling requirements.
5. Check the completion status of all hard dependencies.
6. Review the soft dependencies and identify outstanding agreements.
7. Record any missing information, inconsistencies or potential blockers.

#### Expected Result

- Figma specifications clearly define the required clock-in interface.
- API documentation provides the necessary information for frontend integration.
- All required dependencies have confirmed statuses.
- Outstanding requirements and blockers are documented.
- Findings are communicated to the relevant team members.

#### Actual Result

[Record what was actually found during the review.]

#### Result

Not Run

#### Bug Reference

[Add linked bug references if applicable.]

#### Evidence

- [Figma screenshots]
- [API documentation or contract]
- [Dependency status evidence]
- [Relevant discussion or confirmation from developers]

#### Notes

- This subtask is a preliminary review and documentation activity.
- No frontend runtime testing is required at this stage.
- Do not mark dependencies as completed without verifying their actual status.
- Any unavailable API documentation, incomplete Figma specifications or outstanding dependencies must be recorded as findings or blockers.
- Reviewing the API contract does not mean the API itself has been successfully tested.
- Update the review checklist and test case statuses once evidence has been obtained.
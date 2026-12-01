# ST-03 – Set Up Client-Side State for Clock-in Status, Timestamps, and Feedback

## Information

- **Ticket ID:** S2-08A
- **Subtask:** Set Up Client-Side State for Clock-in Status, Timestamps, and Feedback
- **Assigned developer:** Ishma-iel Gray
- **Tester:** Saajidah
- **Current QA status:** Not Started

## Objective

- Verify that client-side state has been implemented to manage clock-in information.
- Confirm that the frontend can track whether an employee is clocked in or not.
- Verify that clock-in timestamps can be stored and displayed correctly within the UI.
- Check that feedback messages can be managed for loading, successful clock-in attempts and errors.
- Ensure that the UI responds appropriately when client-side state changes.

## Acceptance Criteria

- [ ] Client-side state is implemented to track the employee's clock-in status.
- [ ] Clock-in timestamp state is available and updates appropriately.
- [ ] Loading state is managed during clock-in operations.
- [ ] Success feedback is displayed after a successful clock-in operation.
- [ ] Error feedback is displayed when a clock-in operation fails.
- [ ] State changes are reflected correctly in the UI.
- [ ] Clock-in status and timestamp are handled consistently without displaying incorrect or outdated information.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Inspect the initial client-side clock-in state. | Initial clock-in status is correctly represented in the UI. | Not Started |
| TC-02 | Review clock-in status state handling. | State can represent the employee's clock-in status accurately. | Not Started |
| TC-03 | Review timestamp state handling. | Timestamp state can store and display the recorded clock-in time correctly. | Not Started |
| TC-04 | Trigger or simulate a clock-in loading state. | Loading feedback is displayed while the operation is being processed. | Not Started |
| TC-05 | Simulate a successful clock-in response. | Clock-in state and timestamp update, and success feedback is displayed. | Not Started |
| TC-06 | Simulate a failed clock-in response. | Error feedback is displayed and the UI remains stable. | Not Started |
| TC-07 | Review state transitions and UI updates. | Changes to clock-in status, timestamps and feedback are reflected consistently. | Not Started |

## Linked Bugs

- [Add bug references here if issues are identified during testing.]

## Testing History

### [Date] – Initial Client-Side State Review

- **Tester:** [Your name]
- **Test Case IDs:** [TC-01, TC-02, etc.]
- **Branch:** [Developer branch]
- **Commit SHA:** [Commit SHA]
- **Environment:** [Browser, operating system and local development environment]
- **Preconditions:** Clock-in UI component has been implemented and client-side state functionality is available for review.

#### Steps to Reproduce

1. Open the project in the designated testing environment.
2. Navigate to the clock-in interface.
3. Inspect the initial clock-in status displayed.
4. Review how the application manages the employee's clock-in status.
5. Inspect how clock-in timestamps are stored and updated.
6. Trigger or simulate a loading state.
7. Simulate a successful clock-in response and observe the UI.
8. Simulate a failed clock-in response and observe the error feedback.
9. Check whether all state changes are reflected correctly in the interface.

#### Expected Result

- Initial clock-in state is represented correctly.
- Clock-in status updates when the relevant operation succeeds.
- Timestamp state reflects the recorded clock-in time.
- Loading feedback is displayed while an operation is in progress.
- Success feedback is displayed after a successful operation.
- Error feedback is displayed when an operation fails.
- The UI remains stable and displays consistent information during state transitions.

#### Actual Result

[Record actual observations and behaviour after testing.]

#### Result

Not Run

#### Bug Reference

[Add linked bug references if applicable.]

#### Evidence

- [Screenshot of initial clock-in state]
- [Screenshot of loading feedback]
- [Screenshot of successful clock-in state]
- [Screenshot of error feedback]
- [Relevant component code or commit reference]

#### Notes

- This subtask focuses on frontend client-side state management.
- Do not assume that a displayed timestamp proves that the backend generated or persisted it correctly.
- Mock responses may be used to verify frontend state transitions where the API is unavailable.
- Record mock-data observations separately from API-backed testing.
- Do not mark successful clock-in functionality as verified solely because the frontend state changes.
- Backend timestamp generation, validation and database persistence are outside the scope of this frontend subtask.
- Record any incorrect, missing or inconsistent state transitions as findings.
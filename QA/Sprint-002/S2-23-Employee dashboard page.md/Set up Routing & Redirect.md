# ST-01 - Employee Name & Attendance Status

## Information
- Ticket ID: S2-23
- Assigned developer: Imaan Abrahams
- Current QA status: Pending Testing

## Objective
- Display the employee name and attendance status accurately on the clock-out page using dynamic employee data.

## Subtasks
- [ ] Display Dynamic Employee Name: Retrieve and display the employee's name using employee data.
- [ ] Display Attendance Status: Show the employee's current attendance status accurately.
- [ ] Handle Clocked-In Status: Display the correct information when an employee is currently clocked in.
- [ ] Handle Clocked-Out Status: Display an appropriate message when an employee has already completed clock-out.
- [ ] Handle Unexpected Attendance Statuses: Provide appropriate fallback handling for missing, invalid or unexpected attendance statuses.
- [ ] Integrate Dynamic Employee Data: Ensure the page receives and displays the correct employee information from the relevant API or data source.

## Acceptance Criteria
- [ ] Employee name is displayed from dynamic employee data.
- [ ] Attendance status is displayed accurately for supported states.
- [ ] Clocked-out and unexpected statuses receive accurate handling and messaging.
- [ ] Employee information is not dependent on hardcoded or placeholder data.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Verify displayed employee name | Correct employee name is displayed using dynamic employee data | Not Run |
| TC-02 | Verify clocked-in attendance status | Correct clocked-in status and relevant information are displayed | Not Run |
| TC-03 | Verify clocked-out attendance status | Appropriate clocked-out message is displayed | Not Run |
| TC-04 | Verify unexpected attendance status | Unexpected status is handled with an appropriate fallback message | Not Run |
| TC-05 | Verify missing employee or attendance data | Missing data is handled appropriately without displaying misleading information or crashing | Not Run |

## Linked Bugs
- [Add bug references here if defects are identified.]

## Testing History

### 2 December 2026 - QA Testing
- Tester: Michaela Maart
- Test case IDs: TC-01, TC-02, TC-03, TC-04, TC-05.
- Branch: [Branch name].
- Commit SHA / Figma version: [Commit hash].
- Environment: Windows, local development environment, React and Vite.
- Preconditions: Application dependencies installed; frontend application running locally; clock-out page accessible.

#### Steps to Reproduce
1. Open the running clock-out page in the browser.
2. Observe the displayed employee name and attendance status.
3. Test the supported attendance states.
4. Check the clocked-out and unexpected-status fallback messages.
5. Verify how missing employee or attendance data is handled.

#### Expected Result
- Employee name reflects the current employee's dynamic information.
- Attendance status accurately reflects the employee's current state.
- Clocked-in and clocked-out employees receive appropriate information and messages.
- Unexpected or missing attendance statuses are handled appropriately.

#### Actual Result
- [Record actual observations after testing.]

#### Result
Not Run

#### Bug Reference
- [Add linked bug ID if applicable.]

#### Evidence
- [Add screenshot or recording references.]

#### Notes
- Live-data testing requires the relevant API or test data to be available.
- Record mock-data observations separately from API-backed results.
- Any defects identified during testing must be documented and linked to the relevant bug report.
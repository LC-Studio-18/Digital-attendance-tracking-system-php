# ST-02 – Scaffold the Clock-in UI Component and Status Badge/Display

## Information

- **Ticket ID:** S2-08A
- **Subtask:** Scaffold the Clock-in UI Component and Status Badge/Display
- **Assigned developer:** Ishma-iel Gray
- **Tester:** Saajidah
- **Current QA status:** Not Started

## Objective

- Verify that the initial Clock-in UI component has been created.
- Confirm that the clock-in button and attendance status badge/display are present.
- Check that the component follows the approved Figma design and shared project styling.
- Confirm that the UI structure can support the required clock-in states and future API integration.

## Acceptance Criteria

- [ ] Clock-in UI component has been created and is accessible within the designated view.
- [ ] Clock-in button is visible and follows the approved Figma design.
- [ ] Attendance status badge/display is present.
- [ ] Status display supports the required clock-in states.
- [ ] Component structure supports future API integration and client-side state handling.
- [ ] Shared styles and reusable UI components are applied where appropriate.
- [ ] UI is structured to accommodate loading, success and error feedback.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Open the designated clock-in view. | Clock-in UI component renders without errors. | Not Started |
| TC-02 | Visually inspect the clock-in button. | Button is visible, accessible and consistent with the approved Figma design. | Not Started |
| TC-03 | Inspect the attendance status badge/display. | Status badge is visible and displays the appropriate attendance status. | Not Started |
| TC-04 | Review the supported status states. | Component structure accommodates the required clock-in states. | Not Started |
| TC-05 | Inspect component structure and styling. | Component follows project conventions and uses appropriate shared styles. | Not Started |
| TC-06 | Review the UI structure for future loading, success and error feedback. | Component can accommodate the required UI feedback states. | Not Started |

## Linked Bugs

- [Add bug references here if issues are identified during testing.]

## Testing History

### [Date] – Initial Component and UI Review

- **Tester:** Saajidah
- **Test Case IDs:** [TC-01, TC-02, etc.]
- **Branch:** [Developer branch]
- **Commit SHA / Figma version:** [Commit SHA or Figma version]
- **Environment:** [Browser, operating system and local development environment]
- **Preconditions:** Clock-in UI component has been implemented and the project is available for review.

#### Steps to Reproduce

1. Open the project in the designated testing environment.
2. Navigate to the clock-in view.
3. Observe whether the clock-in UI component renders correctly.
4. Inspect the visibility and appearance of the clock-in button.
5. Inspect the attendance status badge/display.
6. Compare the interface against the approved Figma design.
7. Review the component structure and shared styling.
8. Inspect whether the component can accommodate loading, success and error feedback states.

#### Expected Result

- Clock-in component renders correctly.
- Clock-in button is visible and follows the approved design.
- Attendance status badge/display is present.
- Required attendance states can be accommodated.
- Component structure follows project conventions.
- UI is prepared for future API integration and user feedback states.

#### Actual Result

[Record the actual behaviour and observations after testing.]

#### Result

Not Run

#### Bug Reference

[Add linked bug references if applicable.]

#### Evidence

- [Screenshot of clock-in interface]
- [Screenshot showing attendance status badge]
- [Relevant component code or commit reference]

#### Notes

- This subtask focuses on scaffolding the UI component and status display.
- Do not treat a visible button as proof that clock-in functionality works.
- Do not mark API integration, timestamp recording or database persistence as tested under this subtask.
- If the status badge displays placeholder data, record it as a visual observation rather than proof of dynamic attendance data.
- Loading, success and error states should be checked for structural support; full functional verification belongs to the relevant implementation and integration testing.
- Record any differences between the implemented interface and the approved Figma design.
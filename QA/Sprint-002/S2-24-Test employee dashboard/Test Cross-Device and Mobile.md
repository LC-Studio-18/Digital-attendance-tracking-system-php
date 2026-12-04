# S2-27 - Test Cross-Device/Mobile

## Information
- Ticket ID: S2-27
- Tester: Michaela Maart
- Assigned developer: Not specified
- Current QA status: Testing In Progress – Final mobile evidence outstanding

## Objective
- Verify that the Employee Dashboard displays correctly across desktop and mobile screen sizes, including a 360px mobile viewport.
- Confirm that dashboard content remains readable, accessible and properly positioned without layout issues.

## Acceptance Criteria
- [x] The desktop dashboard uses the available screen space correctly.
- [x] The desktop sidebar is correctly positioned and fully visible.
- [x] Dashboard headings and text are readable.
- [x] Today's Hours and Weekly Hours cards are properly aligned.
- [x] The IN/OUT status badge displays correctly.
- [x] Recent attendance records are visible and readable.
- [x] The dashboard fits a 360px mobile screen without horizontal scrolling.
- [x] Mobile dashboard content does not overlap or become cut off.
- [x] The updated mobile navbar matches the approved mobile design.
- [x] Final mobile retesting is completed after the navigation update.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| CD-TC-01 | Verify desktop dashboard layout | Dashboard displays correctly on desktop | PASS |
| CD-TC-02 | Verify desktop sidebar | Sidebar is correctly positioned and visible | PASS |
| CD-TC-03 | Verify desktop headings and text | All headings and text are readable | PASS |
| CD-TC-04 | Verify desktop dashboard cards | Today's Hours and Weekly Hours cards are aligned | PASS |
| CD-TC-05 | Verify desktop attendance status | IN/OUT badge displays correctly | PASS |
| CD-TC-06 | Verify desktop attendance records | Recent records are visible and readable | PASS |
| CD-TC-07 | Verify desktop interactive elements | Buttons and interactive elements are accessible | PASS |
| CD-TC-08 | Verify desktop responsiveness | No overlapping, cut-off content or unexpected horizontal scrolling | PASS |
| CD-TC-09 | Verify mobile dashboard at 360px | Dashboard fits the screen without horizontal scrolling | PASS |
| CD-TC-10 | Verify mobile headings and cards | Headings and dashboard cards display correctly | PASS |
| CD-TC-11 | Verify mobile attendance status and records | IN/OUT badge and attendance records remain visible | PASS |
| CD-TC-12 | Verify updated mobile navigation | Mobile navbar matches the approved mobile design | PASS – Retested after developer update |

## Linked Bugs
- No outstanding confirmed cross-device/mobile bugs identified.
- Initial mobile navbar design mismatch was resolved following the developer update.
- No separate bug reference recorded.

## Testing History

### 2 December 2026 - Initial QA Testing

- Tester: Michaela Maart.
- Test case IDs: CD-TC-01 to CD-TC-11.
- Branch: Not recorded.
- Commit SHA: Not recorded.
- Environment: Windows, local development environment, Microsoft Edge.
- Desktop viewport: Maximised browser window.
- Mobile viewport: 360px responsive browser viewport.
- Data: Test staff data.
- Preconditions: Employee Dashboard available in the local development environment.

#### Steps to Reproduce
1. Open the Employee Dashboard in Microsoft Edge.
2. Maximise the browser window.
3. Observe the dashboard layout, sidebar, headings and dashboard cards.
4. Check the IN/OUT status badge and recent attendance records.
5. Test the available buttons and interactive elements.
6. Check for overlapping, cut-off content and unexpected horizontal scrolling.
7. Open the dashboard using a 360px mobile viewport.
8. Observe the dashboard heading, cards, attendance status and records.
9. Check that the mobile content fits the screen without horizontal scrolling.
10. Compare the mobile navbar with the approved mobile design.

#### Expected Result
- The Employee Dashboard displays correctly on desktop and mobile screens.
- Dashboard headings, cards, attendance status and records remain visible and readable.
- Buttons and interactive elements are accessible.
- The mobile layout fits a 360px screen without horizontal scrolling.
- The mobile navbar matches the approved mobile design.

#### Actual Result
- Desktop dashboard layout displayed correctly.
- All eight desktop checks passed.
- Mobile dashboard layout displayed correctly at 360px.
- Dashboard headings and cards were visible and readable.
- IN/OUT status badge was visible.
- Recent attendance records were readable, although the text appeared slightly small.
- Buttons and interactive elements were accessible.
- No unexpected horizontal scrolling, overlapping or cut-off content was identified.
- The mobile navbar was present but did not match the approved mobile design.

#### Result
Desktop testing: PASS – 8/8 checks passed.

Initial mobile layout testing: PASS.

Mobile navigation: Pending developer update and final retesting.

#### Bug Reference
- Initial mobile navbar design mismatch identified.
- Developer update required before final verification.
- No confirmed outstanding desktop layout defects identified.

#### Evidence
- CD-01: Desktop Employee Dashboard screenshot showing the sidebar, dashboard heading, Today's Hours and Weekly Hours cards, IN/OUT status badge and recent attendance records.

#### Notes
- Testing was performed using test staff data.
- Desktop and mobile dashboard layouts were tested separately.
- The mobile navbar issue was isolated from the rest of the dashboard layout.
- Attendance record text appeared slightly small but remained readable.

### 3 December 2026 - Mobile Navigation Retest

- Tester: Michaela Maart.
- Test case ID: CD-TC-12.
- Branch: Not recorded.
- Commit SHA: Not recorded.
- Environment: Windows, local development environment, Microsoft Edge.
- Mobile viewport: 360px responsive browser viewport.
- Data: Test staff data.
- Preconditions: Developer had updated the mobile navigation following the initial QA findings.

#### Steps to Reproduce
1. Open the updated Employee Dashboard in Microsoft Edge.
2. Set the responsive browser viewport to 360px.
3. Observe the updated mobile navbar.
4. Compare the navigation against the approved mobile design.
5. Check that the dashboard continues to display correctly at 360px.

#### Expected Result
- The updated mobile navbar should match the approved mobile design.
- The mobile dashboard should continue displaying correctly without overlapping or cut-off content.

#### Actual Result
- The updated mobile navbar matched the approved mobile design.
- The mobile dashboard continued to display correctly at 360px.
- The navigation issue identified during the initial test was resolved.

#### Result
PASS – Updated mobile navigation successfully retested.

#### Bug Reference
- Initial mobile navbar mismatch resolved following the developer update.
- No outstanding confirmed cross-device/mobile defects identified.

#### Evidence
- CD-02: Final mobile Employee Dashboard screenshot at 360px showing the updated mobile layout and navigation.

**Evidence status:** CD-01 desktop screenshot captured. CD-02 final mobile screenshot still needs to be captured.

#### Notes
- The mobile navigation was retested after the developer's update.
- The updated navbar matched the approved mobile design.
- Final mobile screenshot evidence remains outstanding.

## Outstanding Testing Actions
- [x] Complete desktop dashboard testing.
- [x] Complete initial mobile dashboard testing at 360px.
- [x] Retest the updated mobile navbar.
- [x] Confirm that the updated navigation matches the approved mobile design.
- [x] Capture CD-01 desktop screenshot.
- [ ] Capture and attach CD-02 final mobile screenshot.
- [ ] Update the ticket with final evidence.
- [ ] Confirm branch name and commit SHA, if required for the QA record.

**Final QA Status:** Testing In Progress – Desktop and mobile layout testing passed, including the updated mobile navigation. Final mobile screenshot evidence remains outstanding.
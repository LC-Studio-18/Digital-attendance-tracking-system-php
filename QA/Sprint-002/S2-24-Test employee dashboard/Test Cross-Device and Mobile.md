# S2-27 – Test Cross-Device/Mobile

## Information

- **Ticket ID:** S2-27
- **Tester:** Michaela Maart
- **Current QA status:** Testing In Progress

## Objective

Verify that the Employee Dashboard displays correctly across desktop browsers and mobile screen sizes, including a 360px mobile viewport. Confirm that dashboard content remains readable, accessible and properly positioned without layout issues.

## Subtasks

- [x] Test Desktop Layout: Verify that the dashboard displays correctly on desktop browsers.
- [x] Test Mobile Layout: Verify that the dashboard fits a 360px mobile screen.
- [x] Verify Dashboard Heading: Confirm that the dashboard heading is fully visible and readable.
- [x] Verify Dashboard Cards: Confirm that the Today's Hours and Weekly Hours cards display correctly.
- [x] Verify Attendance Status: Confirm that the IN/OUT status badge is visible.
- [x] Verify Attendance Records: Confirm that recent attendance records remain visible and readable.
- [x] Verify Interactive Elements: Confirm that buttons and interactive elements are accessible.
- [ ] Verify Mobile Navigation: Confirm that the mobile navbar matches the approved mobile design.
- [ ] Capture and Attach Evidence: Save desktop and final mobile screenshots.

## Acceptance Criteria

- [x] The desktop dashboard uses the available screen space correctly.
- [x] The desktop sidebar is correctly positioned and fully visible.
- [x] Dashboard headings and text are readable.
- [x] Today's Hours and Weekly Hours cards are properly aligned.
- [x] The IN/OUT status badge displays correctly.
- [x] Recent attendance records are visible and readable.
- [x] The dashboard fits a 360px mobile screen without horizontal scrolling.
- [x] Mobile dashboard content does not overlap or become cut off.
- [ ] The mobile navbar matches the approved mobile design.
- [ ] Final mobile retesting is completed after the navigation update.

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
| CD-TC-09 | Verify mobile dashboard at 360px | Dashboard fits the screen without horizontal scrolling | PASS – Initial test |
| CD-TC-10 | Verify mobile headings and cards | Headings and dashboard cards display correctly | PASS – Initial test |
| CD-TC-11 | Verify mobile attendance status and records | IN/OUT badge and attendance records remain visible | PASS – Initial test |
| CD-TC-12 | Verify mobile navigation | Mobile navbar matches the approved mobile design | PENDING – Developer update |

## Testing Observations

### Desktop Testing

- Opened the Employee Dashboard in Microsoft Edge.
- Maximised the browser window.
- Checked the overall dashboard layout and positioning.
- Verified that the sidebar was fully visible.
- Checked dashboard headings and text readability.
- Verified that Today's Hours and Weekly Hours cards were correctly aligned.
- Confirmed that the IN/OUT status badge displayed correctly.
- Checked that recent attendance records were visible and readable.
- Tested the available buttons and interactive elements.
- Checked for overlapping, cut-off content and unexpected horizontal scrolling.

**Result:** PASS – 8/8 desktop checks passed.

### Mobile Testing – 360px

- Opened the Employee Dashboard using a 360px mobile viewport.
- Checked that the dashboard fitted the screen without horizontal scrolling.
- Verified that the dashboard heading was fully visible and readable.
- Checked that Today's Hours and Weekly Hours cards displayed correctly.
- Confirmed that the IN/OUT status badge was visible.
- Checked that recent attendance records were readable.
- Verified that buttons and interactive elements were accessible.
- Checked for overlapping and cut-off content.

**Results:**

- Dashboard layout displayed correctly.
- Headings and dashboard cards were visible and readable.
- IN/OUT status badge was visible.
- Attendance records were readable, although the text appeared slightly small.
- No overlapping or cut-off content was identified.
- No unexpected horizontal scrolling was observed.
- Mobile navigation did not match the approved mobile design.

**Result:** PASS – Initial mobile layout checks, with navigation outstanding.

### Mobile Navigation Observation

During the initial mobile test, the mobile navbar was present but did not match the approved mobile design.

The dashboard layout itself was displaying correctly. The outstanding issue was limited to the mobile navigation.

The developer is currently working on the mobile navigation update.

**Result:** PENDING – Final verification required after the developer completes the changes.

## Testing History

### 2 December 2026 – QA Testing

**Tester:** Michaela Maart

**Ticket:** S2-27 – Test Cross-Device/Mobile

**Environment:**
- Operating System: Windows
- Development environment: Local development environment
- Browser: Microsoft Edge
- Desktop viewport: Maximised browser window
- Mobile viewport: 360px
- Device testing: Responsive browser viewport
- Data: Test staff data

### Expected Result

- The Employee Dashboard should display correctly on desktop and mobile screens.
- Dashboard headings and text should remain readable.
- Dashboard cards should be correctly positioned.
- The IN/OUT status badge should be visible.
- Recent attendance records should remain accessible.
- Buttons and interactive elements should work correctly.
- The mobile layout should fit a 360px screen without horizontal scrolling.
- The mobile navbar should match the approved mobile design.
- No overlapping, cut-off content or unexpected layout issues should occur.

### Actual Result

- Desktop dashboard layout displayed correctly.
- All eight desktop checks passed.
- Mobile dashboard layout displayed correctly at 360px.
- Dashboard headings and cards were fully visible.
- IN/OUT status badge was visible.
- Recent attendance records were readable, although the text appeared slightly small.
- Buttons and interactive elements were accessible.
- No unexpected horizontal scrolling or overlapping content was identified.
- The mobile navbar did not match the approved mobile design and requires an update.

### Overall Result

**Testing In Progress**

Desktop testing was completed successfully, with all eight checks passing.

Initial mobile testing confirmed that the Employee Dashboard layout, headings, cards, attendance status and records displayed correctly at 360px.

The only outstanding mobile issue identified was the navigation bar, which did not match the approved mobile design.

Final mobile verification must be completed after the developer updates the navigation.

### Bug Reference

- No confirmed desktop layout defects identified.
- Mobile navbar design mismatch identified.
- Developer is working on the mobile navigation update.
- Final verification is pending before determining whether a bug report is required.

### Evidence

- **CD-01:** Desktop Employee Dashboard showing the sidebar, dashboard heading, Today's Hours and Weekly Hours cards, IN/OUT status badge and recent attendance records.
- **CD-02:** Mobile Employee Dashboard at 360px showing the mobile layout and navigation after the developer update.

**Evidence status:** Desktop screenshot and final mobile screenshot still need to be captured.

### Notes

- Testing was performed using test staff data.
- Desktop and mobile dashboard layouts were tested separately.
- The mobile navbar issue was isolated from the rest of the dashboard layout.
- Mobile navigation retesting is pending the developer's changes.
- The attendance record text was slightly small but remained readable during initial testing.

## Outstanding Testing Actions

- [ ] Capture and attach CD-01 desktop screenshot.
- [ ] Wait for the developer to complete the mobile navbar update.
- [ ] Retest the updated mobile navbar at 360px.
- [ ] Confirm that the updated navigation matches the approved mobile design.
- [ ] Capture and attach CD-02 final mobile screenshot.
- [ ] Confirm branch name and commit SHA.
- [ ] Update the ticket after final mobile verification.

**Final QA Status:** Testing In Progress
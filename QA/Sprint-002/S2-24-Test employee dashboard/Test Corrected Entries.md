# S2-27 – Test Corrected Entries

## Information

- **Ticket ID:** S2-27
- **Tester:** Michaela Maart
- **Assigned Developer:** Not recorded
- **Current QA Status:** Testing In Progress – Live API verification outstanding

## Objective

Verify that manually corrected attendance records are displayed accurately on the frontend, including the visual indicators and correction details explaining the changes.

## Acceptance Criteria

- [x] Corrected attendance entries are visually distinguishable from ordinary attendance activity.
- [x] An Edited label is displayed directly below the employee's name.
- [x] A Modified badge is displayed alongside the relevant attendance information inside the tooltip.
- [x] Hovering over the employee's name displays the correction details.
- [x] The correction reason is displayed correctly in the tooltip.
- [ ] Live API-backed corrected attendance entries display accurately.
- [ ] Correction information reflects actual saved attendance changes.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| CE-TC-01 | Verify corrected entry indicator | Information icon appears beside the employee's name and the Edited label directly below it | PASS – Dummy data |
| CE-TC-02 | Verify Modified badge | M badge appears next to the corrected clock-out information inside the tooltip | PASS – Dummy data |
| CE-TC-03 | Verify correction details tooltip | Hovering over the employee's name displays the correction information | PASS – Dummy data |
| CE-TC-04 | Verify correction information | Tooltip displays employee name, staff ID, clock-in, clock-out and correction reason | PASS – Dummy data |
| CE-TC-05 | Verify live corrected entries | Corrected entries received from the backend API display accurately | BLOCKED – Live API verification outstanding |

## Linked Bugs

- No confirmed frontend defects were identified during the completed dummy-data tests.
- No bug report was required for the tested visual behaviour.
- Live API verification remains outstanding.

## Testing History

### 2 December 2026 – Initial QA Testing

**Tester:** Michaela Maart

**Test Case IDs:** CE-TC-01, CE-TC-02, CE-TC-03, CE-TC-04 and CE-TC-05

**Branch:** Not recorded

**Commit SHA:** Not recorded

**Environment:**
- Operating System: Windows
- Development environment: Local development environment
- Frontend: JavaScript
- Browser: Microsoft Edge
- Data source: Frontend dummy JSON data

**Preconditions:**
- Frontend dependencies installed.
- Attendance History page accessible.
- Dummy attendance data available.
- Corrected attendance activity present in the Recent Activity section.

#### Steps to Reproduce

1. Open the Attendance History page in the browser.
2. Locate the Recent Activity section.
3. Find the corrected attendance entry for Prue Halliwell.
4. Verify the information icon beside the employee's name.
5. Confirm that the Edited label appears directly below the employee's name.
6. Hover over Prue Halliwell's name.
7. Verify that the correction details tooltip appears automatically.
8. Check the employee name, staff ID, clock-in time, clock-out time and correction reason.
9. Confirm that the M (Modified) badge is visible inside the tooltip.

#### Expected Result

- Corrected attendance entries are visually distinguishable.
- The Edited label appears directly below the employee's name.
- The Modified badge appears alongside the corrected clock-out information inside the tooltip.
- Hovering over the employee's name reveals the correction details without requiring a click.
- The tooltip displays the employee and attendance information.
- The correction reason is visible and readable.
- The frontend handles corrected entries without visual errors.

#### Actual Result

- The corrected entry for Prue Halliwell was displayed.
- The information icon appeared beside the employee's name.
- The Edited label appeared directly below the employee's name.
- The Modified badge appeared alongside the clock-out information inside the tooltip.
- Hovering over the employee's name automatically displayed the correction details.
- The tooltip displayed the following information:
  - **Employee:** Prue Halliwell
  - **Staff ID:** LC-322
  - **Clock-in:** 08:26
  - **Clock-out:** 15:20
  - **Modified badge:** M
  - **Reason:** Prue Halliwell left early for an appointment.
- The frontend used dummy JSON data rather than verified live API data.

#### Result

**PASS – Dummy-data visual verification completed.**

CE-TC-01 to CE-TC-04 passed. All tested visual indicators and correction details displayed as expected.

**BLOCKED – Live API verification outstanding.**

CE-TC-05 could not be completed because the frontend was configured to use dummy data.

#### Bug Reference

- No confirmed frontend defect identified.
- No bug report required for the tested visual behaviour.
- Any defects discovered during live-data testing must be documented and linked to the relevant bug report.

#### Evidence

- **CE-01:** Corrected attendance entry showing the employee name, information icon and Edited label.
- **CE-02:** Open correction details tooltip showing employee information, attendance times, Modified badge and correction reason.

**Evidence status:** Both screenshots captured and saved.

#### Notes

- Testing was performed using the existing dummy attendance data.
- The corrected entry used for testing was Prue Halliwell (LC-322).
- The frontend implementation checks for an activity action of `Time Corrected` and a non-empty correction reason before displaying the corrected-entry indicators.
- Dummy-data testing must be recorded separately from live API verification.
- Backend persistence and live-data accuracy were not verified as part of this frontend visual test.

## Outstanding Testing Actions

- [ ] Verify corrected entries using live backend API data.
- [ ] Confirm that manually corrected attendance records display the correct visual indicators.
- [ ] Verify that correction details received from the API are accurate.
- [x] Capture and save CE-01 and CE-02 screenshots.
- [ ] Confirm branch name and commit SHA.
- [ ] Update the ticket when live-data verification is available.

**Final QA Status:** Testing In Progress – Frontend visual checks passed using dummy data; live API verification remains outstanding.
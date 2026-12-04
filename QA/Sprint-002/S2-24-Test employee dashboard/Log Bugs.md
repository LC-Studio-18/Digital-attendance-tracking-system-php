# S2-27 – Log Bugs

## Information

- **Ticket ID:** S2-27
- **Tester:** Michaela Maart
- **Assigned Developer:** Multiple developers / Not recorded
- **Current QA Status:** Testing In Progress – Outstanding verification and evidence

## Objective

Review and document frontend defects identified during S2-27 QA testing. Record confirmed issues, track resolved defects and ensure that outstanding testing items are clearly documented.

The purpose of this document is to maintain a record of bugs identified during testing of the Employee Dashboard, including corrected attendance entries, cross-device compatibility and error handling.

## Acceptance Criteria

- [x] Review the results from all S2-27 frontend QA testing activities.
- [x] Identify and document the initial mobile navbar mismatch.
- [x] Record the mobile navbar update and successful retest.
- [x] Confirm whether any outstanding frontend defects were identified.
- [x] Distinguish between confirmed application defects and unverified behaviour.
- [ ] Complete outstanding live API verification for corrected attendance entries.
- [ ] Verify application-specific offline error handling.
- [ ] Attach all outstanding QA evidence.
- [ ] Update the ticket once outstanding verification is complete.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| BUG-TC-01 | Review Corrected Entries QA results | Confirm whether corrected-entry indicators and tooltip display correctly | PASS – Dummy data |
| BUG-TC-02 | Review Cross-Device/Mobile QA results | Confirm dashboard layout and mobile navigation match the approved design | PASS – Navbar issue resolved |
| BUG-TC-03 | Review Error Handling QA results | Confirm loading and recovery behaviour and identify any confirmed errors | PASS – Loading and recovery |
| BUG-TC-04 | Review outstanding frontend defects | Confirm that unresolved, verified frontend defects are documented | PASS – No outstanding confirmed defects |
| BUG-TC-05 | Review outstanding verification | Identify behaviour that still requires testing | PENDING – Live API and application-specific offline handling |

## Linked Bugs

### Confirmed Outstanding Bugs

No outstanding confirmed frontend bugs were identified during the completed QA checks.

### Resolved Issue – Mobile Navbar

- **Issue:** Initial mobile navbar did not match the approved mobile design.
- **Affected Area:** Employee Dashboard – Mobile navigation.
- **Status:** Resolved.
- **Action Taken:** Developer updated the mobile navbar.
- **Retest Date:** 3 December 2026.
- **Retest Result:** PASS – The updated navbar matched the approved mobile design at 360px.
- **Bug Reference:** No separate bug ID recorded.

### Items Requiring Further Verification

These items are not confirmed defects and should not be logged as bugs without further testing:

1. **Live Corrected Entries:** The frontend currently uses dummy data (`USE_DUMMY = true`) from `assets/data/attendance-history.json`. Live API-backed corrected entries have not been verified.
2. **Application Offline Handling:** Browser Offline mode displayed "No internet connection". This was browser-provided feedback, so the application's own offline error handling remains unverified.

## Testing History

### 2 December 2026 – Initial QA Bug Review

**Tester:** Michaela Maart

**Test Case IDs:** BUG-TC-01, BUG-TC-02 and BUG-TC-03

**Branch:** Not recorded

**Commit SHA:** Not recorded

**Environment:**
- Operating System: Windows
- Development environment: Local development environment
- Browser: Microsoft Edge
- Testing areas: Corrected Entries, Cross-Device/Mobile and Error Handling
- Network testing: Browser Developer Tools Network throttling

**Preconditions:**
- Employee Dashboard accessible in the local development environment.
- Attendance History page accessible.
- Dummy attendance data available.
- Browser Developer Tools available for network testing.
- Desktop and mobile viewport testing available.

#### Steps to Reproduce

1. Review the Corrected Entries QA results.
2. Verify the corrected attendance entry for Prue Halliwell.
3. Check the information icon, Edited label and correction details tooltip.
4. Review the Cross-Device/Mobile QA results.
5. Inspect the Employee Dashboard at desktop and 360px mobile viewport sizes.
6. Review the mobile navbar against the approved mobile design.
7. Open Developer Tools and navigate to the Network tab.
8. Enable Slow 3G and refresh the dashboard.
9. Verify the loading message.
10. Enable Offline mode and refresh the dashboard.
11. Observe the offline feedback displayed by the browser.
12. Restore No throttling and refresh the dashboard.
13. Confirm that the dashboard loads normally again.
14. Record confirmed defects separately from outstanding verification items.

#### Expected Result

- Corrected attendance entries display the expected visual indicators and correction information.
- The Employee Dashboard displays correctly across desktop and mobile screen sizes.
- The mobile navbar matches the approved design.
- A loading message appears while dashboard data is being retrieved.
- Network failure provides appropriate feedback.
- The dashboard recovers after the network connection is restored.
- Confirmed frontend defects are documented accurately.
- Unverified behaviour is not incorrectly recorded as a confirmed bug.

#### Actual Result

**Corrected Entries:**
- The information icon appeared beside Prue Halliwell's name.
- The Edited label appeared directly below the employee's name.
- The Modified badge appeared inside the correction details tooltip.
- Hovering over the employee's name displayed the correction information.
- All tested correction details appeared correctly using dummy data.
- Live API verification remained outstanding.

**Cross-Device/Mobile:**
- Desktop dashboard checks passed.
- The dashboard displayed correctly at a 360px mobile viewport.
- The initial mobile navbar did not match the approved design.
- This issue was recorded for developer correction and subsequent retesting.

**Error Handling:**
- The loading message appeared under Slow 3G conditions.
- Browser Offline mode displayed "No internet connection".
- The application-specific offline error handling was not confirmed.
- The dashboard loaded normally after restoring the network connection.

#### Result

**PASS – QA review completed for the tested frontend behaviour.**

The initial mobile navbar mismatch was identified and recorded for correction.

No other confirmed frontend defects were identified during the initial QA review.

Live corrected entries and application-specific offline handling remained outstanding verification items.

#### Bug Reference

- Initial mobile navbar mismatch – resolved following developer update and retesting on 3 December 2026.
- No separate bug ID recorded.
- No other confirmed frontend defects identified.

#### Evidence

- **BUG-01:** Updated Employee Dashboard mobile navbar showing the corrected navigation design at 360px.

**Evidence status:** BUG-01 screenshot captured and available. Other supporting evidence is recorded in the individual QA documents.

#### Notes

- Corrected Entries testing used dummy JSON data and did not verify live API responses.
- The mobile navbar mismatch was an observed issue and was later resolved.
- The offline message was browser-provided feedback, not a confirmed application error message.
- No unverified behaviour was recorded as a confirmed bug.

---

### 3 December 2026 – Mobile Navbar Retesting

**Tester:** Michaela Maart

**Test Case ID:** BUG-TC-02

**Branch:** Not recorded

**Commit SHA:** Not recorded

**Environment:**
- Operating System: Windows
- Development environment: Local development environment
- Browser: Microsoft Edge
- Viewport: 360px mobile screen size

**Preconditions:**
- Developer had updated the mobile navbar.
- Updated Employee Dashboard available for retesting.
- Approved mobile design available for comparison.

#### Steps to Reproduce

1. Open the updated Employee Dashboard.
2. Set the viewport width to 360px.
3. Inspect the mobile navbar.
4. Compare the navigation layout with the approved mobile design.
5. Check that the navigation elements are positioned correctly.
6. Confirm that the navbar displays consistently with the approved design.

#### Expected Result

- The updated mobile navbar matches the approved mobile design.
- Navigation elements are positioned correctly.
- The navbar displays properly at the 360px mobile viewport.

#### Actual Result

- The developer's navbar update was visible.
- The mobile navbar matched the approved mobile design.
- The previously identified mismatch was no longer present.

#### Result

**PASS – Issue resolved.**

The updated mobile navbar successfully passed retesting at 360px.

#### Bug Reference

- Initial mobile navbar mismatch – resolved.
- No separate bug ID recorded.

#### Evidence

- **BUG-01:** Updated mobile navbar screenshot at 360px.

**Evidence status:** Screenshot captured and available.

#### Notes

- The initial navbar mismatch should remain documented as a resolved issue.
- No further defect was identified during the retest.

## Outstanding Testing Actions

- [ ] Verify corrected attendance entries using live backend API data.
- [ ] Verify application-specific offline error handling.
- [ ] Capture and attach any remaining supporting screenshots to the relevant QA documents.
- [x] Record the initial mobile navbar mismatch.
- [x] Retest the updated mobile navbar at 360px.
- [x] Record the navbar issue as resolved.
- [x] Review completed frontend QA findings.
- [ ] Update the ticket once outstanding verification is complete.
- [ ] Confirm branch name and commit SHA where required.

## Final Bug Summary

| Area | Finding | Status |
|---|---|---|
| Corrected Entries | Visual indicators and tooltip passed using dummy data | PASS – Live API unverified |
| Cross-Device/Mobile | Initial navbar mismatch corrected and retested | RESOLVED |
| Error Handling | Loading and network recovery checks passed | PASS – Application offline handling unverified |
| Outstanding Defects | No confirmed outstanding frontend defects | None identified |

**Final QA Status:** Testing In Progress – No outstanding confirmed frontend defects. Live API verification, application-specific offline handling and remaining evidence are still outstanding.
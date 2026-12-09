# ST-09 - Re-test Fixes

## Information
- Ticket ID: Not provided
- Assigned developer: Saajidah
- Tester: Saajidah
- Current QA status: Blocked - Pending integration into `develop`

## Objective
- Re-test reported bugs after developers have applied fixes to confirm that the issues are resolved and that the fixes do not introduce new problems.

## Acceptance Criteria
- [ ] Previously reported bugs are re-tested after fixes have been implemented.
- [ ] Each bug is tested using its original reproduction steps.
- [ ] The actual result is compared with the expected result.
- [ ] Fixed bugs are marked as resolved only after successful retesting.
- [ ] Bugs that still occur are documented and returned for further investigation.
- [ ] Retesting results and supporting evidence are recorded.
- [ ] All High-severity bugs are fixed and successfully retested before QA signoff.

## Test Cases
| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Re-test a bug after a developer has applied a fix | The original issue no longer occurs | Pending |
| TC-02 | Follow the original bug reproduction steps | The issue cannot be reproduced after the fix | Pending |
| TC-03 | Compare actual behaviour with expected behaviour | The application behaves as expected | Pending |
| TC-04 | Re-test a bug that was not successfully fixed | The issue is documented and returned for further investigation | Pending |
| TC-05 | Check whether the fix introduced another issue | No new related issues are identified | Pending |
| TC-06 | Verify a High-severity bug fix | The High-severity issue is resolved and successfully retested | Pending |
| TC-07 | Update the bug tracker after retesting | The bug status and retesting results are accurately recorded | Pending |

## Linked Bugs
- Pending - Previously reported bugs will be linked here for retesting.

## Testing History

### 08 December 2026 - Retesting Preparation
- Tester: Saajidah
- Test case ID: TC-01 to TC-07
- Branch: Pending integration into `develop`
- Commit SHA / Figma version: Not provided / Not applicable
- Environment: Windows, VS Code, browser, XAMPP and MySQL
- Preconditions:
  - All teams have integrated their work into `develop`.
  - Previously reported bugs have been assigned and fixed by developers.
  - The updated code is available for testing.
  - Original bug reports and reproduction steps are available.

#### Steps to Reproduce

1. Open the bug tracker and select a bug marked as fixed.
2. Review the original bug description and reproduction steps.
3. Set up the required test conditions.
4. Follow the original reproduction steps.
5. Compare the actual behaviour with the expected result.
6. Check whether the fix has introduced any related issues.
7. Record the retesting result and attach supporting evidence.
8. Update the bug status in the bug tracker.

#### Expected Result

- The original issue no longer occurs after the fix.
- The application behaves according to the expected result.
- Any issue that remains is documented and returned for further investigation.
- Retesting results are recorded accurately in the bug tracker.

#### Actual Result

- Retesting requirements and test cases have been prepared.
- No fixes have been retested yet because integration and bug fixes are pending.

#### Result

Pending

#### Bug Reference

Pending

#### Evidence

- Screenshot or recording showing the original issue is resolved.
- Retesting results linked to the original bug report.
- Updated bug tracker status.
- Evidence of any issue that remains after the fix.

#### Notes

- Use the original reproduction steps when retesting each bug.
- Do not mark a bug as resolved until the fix has been verified.
- Bugs that still occur must be returned for further investigation.
- All High-severity bugs must be successfully retested before QA signoff.
- Testing will begin once all teams have integrated their work into `develop`.
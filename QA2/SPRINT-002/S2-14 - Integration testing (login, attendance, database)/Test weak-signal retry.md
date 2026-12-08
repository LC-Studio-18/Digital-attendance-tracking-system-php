# ST-06 - Test Weak-Signal Retry

## Information
- Ticket ID: Not provided
- Assigned developer: Saajidah
- Current QA status: Pending integration and test execution

## Objective
Verify that attendance requests can be retried under weak network conditions or after losing connectivity without creating duplicate attendance records or incorrectly changing the employee's attendance status.

## Acceptance Criteria
- [ ] Attendance requests can be retried under Slow 3G network conditions.
- [ ] Retrying an attendance request under Slow 3G does not create duplicate attendance records.
- [ ] Attendance requests can be retried after an offline interruption.
- [ ] Retrying an attendance request after reconnecting does not create duplicate attendance records.
- [ ] Repeated requests using the same request token preserve the original result.
- [ ] The database contains only one attendance record after a successful retried request.
- [ ] The displayed attendance status matches the database after the retry.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Perform a clock-in request under Slow 3G network conditions. | The request is processed correctly without creating duplicate records. | Pending |
| TC-02 | Retry a clock-in request when the network response is delayed. | The retry does not create an additional attendance record. | Pending |
| TC-03 | Perform a clock-in request while offline. | The system handles the unavailable connection without creating an incorrect or duplicate record. | Pending |
| TC-04 | Restore the network connection and retry the attendance request. | The request is handled correctly and only one attendance record exists. | Pending |
| TC-05 | Repeat an attendance request using the same request token. | The original result is preserved and no duplicate attendance record is created. | Pending |
| TC-06 | Verify the database after a successful retry. | Only one attendance record exists for the attendance action. | Pending |
| TC-07 | Verify the attendance status after a successful retry. | The displayed status matches the employee's actual attendance status in the database. | Pending |

## Linked Bugs
- Pending

## Testing History

### 08 December 2026 - Test case preparation
- Tester: Saajidah
- Test case ID: TC-01 to TC-07
- Branch: Pending integration into develop
- Commit SHA / Figma version: Not provided
- Environment: Windows / XAMPP / MySQL / Browser / Browser Developer Tools
- Preconditions:
  - An active staff test account must be available.
  - All teams must integrate their work into the develop branch.
  - Attendance functionality and retry handling must be integrated.
  - Database access must be available.
  - Network throttling and offline simulation must be available.

#### Steps to Reproduce
1. Log in using an active staff test account.
2. Open the attendance page.
3. Enable Slow 3G network throttling through the browser's Developer Tools.
4. Perform a clock-in request.
5. Retry the request if the response is delayed.
6. Verify the attendance record in the database.
7. Enable offline mode through Developer Tools.
8. Attempt an attendance request while offline.
9. Restore the network connection and retry the request.
10. Verify the attendance records and displayed status.
11. Repeat a request using the same request token and check that the original result is preserved.

#### Expected Result
Attendance requests should be handled correctly under Slow 3G and offline conditions. Retrying a request should not create duplicate attendance records. The original result should be preserved when the same request token is reused, and the displayed attendance status should match the database.

#### Actual Result
Test cases have been prepared. Network retry testing and database verification are pending integration of all teams' work into develop.

#### Result
Pending

#### Bug Reference
Pending

#### Evidence
Pending

#### Notes
- Use browser Developer Tools to simulate Slow 3G and offline conditions.
- Verify attendance records directly in phpMyAdmin.
- Check that retries do not create duplicate records.
- Verify that the same request token preserves the original result.
- Do not mark test cases as passed until testing has been completed.
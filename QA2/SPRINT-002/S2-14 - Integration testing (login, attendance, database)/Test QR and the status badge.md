# ST-05 - Test QR Check-in and Attendance Status Badge

## Information
- Ticket ID: Not provided
- Assigned developer: Saajidah
- Current QA status: Pending integration and test execution

## Objective
Verify that QR check-in works correctly over HTTPS on Android and iPhone devices, produces attendance results consistent with manual clock-in, and that the attendance status badge accurately reflects the employee's current status in the database.

## Acceptance Criteria
- [ ] QR check-in works over HTTPS on an Android device.
- [ ] QR check-in works over HTTPS on an iPhone device.
- [ ] QR check-in produces attendance results consistent with manual clock-in.
- [ ] The QR check-in is associated with the correct employee.
- [ ] The attendance status badge displays IN after a successful clock-in.
- [ ] The attendance status badge displays OUT after a successful clock-out.
- [ ] The status badge matches the employee's actual attendance status in the database after every attendance action.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Perform QR check-in using an Android device over HTTPS. | QR check-in completes successfully and records the employee's attendance. | Pending |
| TC-02 | Perform QR check-in using an iPhone over HTTPS. | QR check-in completes successfully and records the employee's attendance. | Pending |
| TC-03 | Verify the attendance record created through QR check-in. | The record is associated with the correct employee and reflects the QR check-in action. | Pending |
| TC-04 | Compare QR check-in with manual clock-in. | Both methods produce consistent attendance results. | Pending |
| TC-05 | Check the status badge after a successful manual clock-in. | The badge displays IN and matches the database status. | Pending |
| TC-06 | Check the status badge after a successful clock-out. | The badge displays OUT and matches the database status. | Pending |
| TC-07 | Check the status badge after a successful QR check-in. | The badge displays IN and matches the database status. | Pending |
| TC-08 | Verify the status badge against the database after each attendance action. | The displayed status consistently matches the employee's recorded attendance status. | Pending |

## Linked Bugs
- Pending

## Testing History

### 08 December 2026 - Test case preparation
- Tester: Saajidah
- Test case ID: TC-01 to TC-08
- Branch: Pending integration into develop
- Commit SHA / Figma version: Not provided
- Environment: Windows / XAMPP / MySQL / phpMyAdmin / Android / iPhone / HTTPS
- Preconditions:
  - Active staff test accounts must be available.
  - QR check-in functionality must be integrated.
  - All teams must integrate their work into the develop branch.
  - HTTPS access and Android and iPhone devices must be available for testing.
  - Database access must be available for verification.

#### Steps to Reproduce
1. Open the application using HTTPS on an Android device.
2. Log in using an active staff test account.
3. Perform a QR check-in.
4. Verify the attendance record in the database.
5. Repeat the QR check-in test using an iPhone.
6. Perform a manual clock-in and compare its attendance result with QR check-in.
7. Check the status badge after a successful manual clock-in.
8. Perform a clock-out and check whether the badge changes to OUT.
9. Perform a QR check-in and check whether the badge changes to IN.
10. Compare the displayed badge status with the corresponding database records after each action.

#### Expected Result
QR check-in should work over HTTPS on both Android and iPhone devices and produce attendance results consistent with manual clock-in. The status badge should accurately display IN or OUT according to the employee's actual attendance status in the database.

#### Actual Result
Test cases have been prepared. QR check-in execution and status badge verification are pending integration of all teams' work into develop.

#### Result
Pending

#### Bug Reference
Pending

#### Evidence
Pending

#### Notes
- Verify attendance records directly in phpMyAdmin.
- Compare the QR check-in and manual clock-in results.
- Check the badge after each attendance action.
- Record any mismatch between the displayed status and database status as a bug.
- Do not mark test cases as passed until testing has been completed.
# ST-01 - Write Test Cases from the Acceptance Criteria

## Information
- **Ticket ID:** S2-14
- **Subtask:** Write test cases from the acceptance criteria
- **Assigned developer:** Saajidah
- **Tester:** Saajidah
- **Current QA status:** Not Started (Awaiting developer merge)

## Objective
- Prepare integration test cases from the acceptance criteria to verify that login, attendance, database operations, QR check-in, retry handling and GPS location persistence work correctly together.

## Acceptance Criteria
- [ ] Test cases cover the acceptance criteria of S2-05, S2-06, S2-08, S2-09, S2-10, S2-11A, S2-11B, S2-12A, S2-12B, S2-13A and S2-13B.
- [ ] Each test case includes clear steps and expected results.
- [ ] Login and logout are covered for staff and admin accounts.
- [ ] Incorrect passwords and deactivated accounts are covered.
- [ ] Staff and admin role permissions are covered.
- [ ] Manual clock-in and clock-out functionality is covered.
- [ ] Duplicate clock-in prevention and double submissions are covered.
- [ ] QR check-in functionality is covered.
- [ ] IN/OUT badge synchronisation with the database is covered.
- [ ] Slow network, offline requests and idempotent retries are covered.
- [ ] Database records are verified after each attendance action.
- [ ] GPS location persistence is covered for manual clock-in, manual clock-out and QR check-in.
- [ ] Correct staff association and mandatory location validation are covered.
- [ ] Idempotent retries preserve the original GPS location.
- [ ] Admin attendance history and CSV location exports are covered.
- [ ] Log files are checked for plaintext GPS coordinates.

## Test Cases

| Test ID | Test Scenario | Expected Result | Result |
|---|---|---|---|
| TC-01 | Login using valid staff credentials | Staff member logs in successfully. | Not Started |
| TC-02 | Login using valid admin credentials | Admin logs in successfully. | Not Started |
| TC-03 | Login using an incorrect password | Login is rejected with a clear error message. | Not Started |
| TC-04 | Login using a deactivated account | Access is denied. | Not Started |
| TC-05 | Staff attempts to access an admin page directly through its URL | Access is blocked. | Not Started |
| TC-06 | Admin accesses an admin page | Access is permitted. | Not Started |
| TC-07 | Staff and admin logout | User session ends successfully. | Not Started |
| TC-08 | Manual clock-in | Exactly one attendance record is created for the correct employee with a SAST timestamp and correct entry method. | Not Started |
| TC-09 | Manual clock-out after clock-in | Active attendance record is closed with the correct duration. | Not Started |
| TC-10 | Clock-out without an active clock-in | A clear error message is displayed and no incorrect record is created. | Not Started |
| TC-11 | Second clock-in while already clocked in | Duplicate clock-in is rejected. | Not Started |
| TC-12 | Double-tap clock-in or clock-out | Only one attendance action is recorded. | Not Started |
| TC-13 | QR check-in over HTTPS | QR check-in creates an attendance record using the correct entry method and site metadata. | Not Started |
| TC-14 | QR check-in using an Android device | QR check-in works correctly over HTTPS. | Not Started |
| TC-15 | QR check-in using an iPhone | QR check-in works correctly over HTTPS. | Not Started |
| TC-16 | Verify IN/OUT badge after clock-in | Badge displays IN and matches the database. | Not Started |
| TC-17 | Verify IN/OUT badge after clock-out | Badge displays OUT and matches the database. | Not Started |
| TC-18 | Retry attendance action on Slow 3G | Retry returns the original result without creating a duplicate record. | Not Started |
| TC-19 | Retry attendance action while offline | No duplicate attendance record is created when connectivity returns. | Not Started |
| TC-20 | Verify database after each attendance action | Database records match the information displayed on screen. | Not Started |
| TC-21 | Manual clock-in with GPS location | Latitude, longitude, accuracy and timestamp are stored correctly. | Not Started |
| TC-22 | Manual clock-out with GPS location | Clock-out location is stored correctly alongside the clock-in location according to the S2-34 schema. | Not Started |
| TC-23 | QR check-in with GPS location | QR attendance record contains the correct GPS information and site metadata. | Not Started |
| TC-24 | Verify GPS location association with the correct staff member | Location is associated with the logged-in employee and does not affect another employee's records. | Not Started |
| TC-25 | Submit clock-in, clock-out or QR check-in without GPS location | Request is rejected and no attendance record is created. | Not Started |
| TC-26 | Retry attendance action using the same request token | Original attendance result and GPS location are preserved without duplicate records. | Not Started |
| TC-27 | Admin views attendance history containing GPS information | Admin history endpoint and page return the correct stored location. | Not Started |
| TC-28 | Admin downloads attendance CSV export | CSV contains the required GPS location columns and correct attendance information. | Not Started |
| TC-29 | Inspect application error and access logs | Plaintext GPS coordinates are not exposed in log files. | Not Started |

## Linked Bugs
- None recorded at this stage.

## Testing History
- **Tester:** Saajidah
- **Test Case IDs:** TC-01 to TC-29
- **Branch:** QA2
- **Commit SHA / Figma version:** Pending developer merge.
- **Environment:** Windows, VS Code, XAMPP, MySQL and browser.
- **Preconditions:** Developer implementation must be merged into the development branch and pulled into QA2 before execution.

### Steps
1. Prepare integration test cases using the S2-14 acceptance criteria.
2. Identify the required test accounts, roles and attendance scenarios.
3. Prepare database verification checks for each attendance action.
4. Prepare GPS location and idempotent retry test scenarios.
5. Wait for the developer to merge the implementation.
6. Pull the updated development changes into QA2.
7. Execute the prepared test cases and record actual results.
8. Capture screenshots and database evidence.
9. Log any defects with reproduction steps and severity.

### Expected Result
- Integration test cases cover all relevant acceptance criteria.
- Each test case includes a clear scenario and expected result.
- Test cases are ready for execution once the implementation is available.

### Actual Result
- Test cases have been prepared based on the S2-14 acceptance criteria.
- Actual execution is pending the developer's merge.
- Database verification and GPS location testing have not yet been performed.

### Result
Not Started – Awaiting developer merge.

### Bug Reference
- None at this stage.
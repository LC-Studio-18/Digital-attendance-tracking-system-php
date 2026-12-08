# ST-07 - Check Database Records Directly

## Information

- Ticket ID: Not provided
- Assigned developer: Saajidah
- Current QA status: Blocked pending integration into develop

## Objective

Verify directly in the MySQL database that attendance records match the information displayed on the application after each attendance test, including the correct employee, timestamps, entry method, attendance duration and GPS location data.

## Acceptance Criteria

- [ ] Attendance records are checked directly in the MySQL database after each test.
- [ ] Database records match the attendance information displayed on the application.
- [ ] Clock-in records contain the correct employee, SAST timestamp and entry method.
- [ ] Clock-out records contain the correct clock-out information and attendance duration.
- [ ] QR check-in records contain the correct employee and QR entry method.
- [ ] GPS latitude, longitude and accuracy/timestamp are correctly persisted in the attendance records.
- [ ] Clock-in, clock-out and QR check-in locations are associated with the correct staff member.
- [ ] Retried attendance requests do not create duplicate records or change the original stored location.
- [ ] No attendance record is created when mandatory location information is missing.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Check the database after a successful manual clock-in. | Exactly one record exists with the correct employee, SAST timestamp and entry method. | Pending |
| TC-02 | Check the database after a successful manual clock-out. | The existing attendance record is closed with the correct clock-out timestamp and duration. | Pending |
| TC-03 | Check the database after a successful QR check-in. | The record contains the correct employee and QR entry method. | Pending |
| TC-04 | Compare the application's displayed attendance information with the database record after each attendance action. | The screen and database contain matching attendance information. | Pending |
| TC-05 | Verify manual clock-in GPS information in the database. | Latitude, longitude and accuracy/timestamp are stored in the attendance record. | Pending |
| TC-06 | Verify manual clock-out GPS information in the database. | Clock-out location information is stored alongside the clock-in location according to the S2-34 schema. | Pending |
| TC-07 | Verify QR check-in GPS information in the database. | Location information is stored with the QR method and site metadata. | Pending |
| TC-08 | Clock in as Staff A and inspect the attendance records for Staff A and Staff B. | The location is associated with Staff A and Staff B's records remain untouched. | Pending |
| TC-09 | Submit a clock-in request without location information and inspect the database. | The request is rejected and no attendance record is created. | Pending |
| TC-10 | Submit a clock-out request without location information and inspect the database. | The request is rejected and no attendance record is created. | Pending |
| TC-11 | Submit a QR check-in request without location information and inspect the database. | The request is rejected and no attendance record is created. | Pending |
| TC-12 | Retry the same attendance action using the same request token. | The original result and location are preserved, with no duplicate attendance record. | Pending |
| TC-13 | Inspect the database after a duplicate clock-in or retry attempt. | Only one attendance record exists for the successful attendance action. | Pending |

## Linked Bugs

- Pending

## Testing History

### 08 December 2026 - Test case preparation

- Tester: Saajidah
- Test case ID: TC-01 to TC-13
- Branch: Pending integration into develop
- Commit SHA / Figma version: Not provided / Not applicable
- Environment: Windows, XAMPP, MySQL, phpMyAdmin and browser
- Preconditions:
  - All teams must integrate their work into the develop branch.
  - The application and MySQL database must be available.
  - Active staff test accounts must be prepared.
  - Manual clock-in, clock-out, QR check-in and retry functionality must be integrated.
  - S2-34 GPS location capture and persistence must be integrated.

#### Steps to Reproduce

1. Wait until all teams have integrated their work into the develop branch.
2. Open the application and log in using an active staff test account.
3. Perform a manual clock-in.
4. Open phpMyAdmin and inspect the corresponding attendance record.
5. Compare the employee details, timestamp, entry method and GPS information with the application.
6. Perform a manual clock-out and inspect the updated attendance record.
7. Perform a QR check-in and inspect the resulting database record.
8. Compare the displayed attendance information with the database after each action.
9. Repeat the relevant checks using Staff A and Staff B to verify correct staff association.
10. Test attendance requests submitted without location information and inspect whether any record was created.
11. Retry an attendance request using the same request token.
12. Inspect the database to confirm that the original location remains unchanged and no duplicate record exists.

#### Expected Result

- Attendance records in MySQL accurately match the information displayed on the application.
- Each attendance record is associated with the correct employee.
- Clock-in and clock-out timestamps, duration and entry method are recorded correctly.
- GPS information is persisted for manual clock-in, manual clock-out and QR check-in.
- Retrying an attendance request with the same request token does not create duplicate records or alter the original location.
- Requests submitted without mandatory location information are rejected without creating attendance records.

#### Actual Result

Test cases have been prepared. Direct database verification has not yet been performed because testing is pending integration of all teams' work into the develop branch.

#### Result

Pending

#### Bug Reference

Pending

#### Evidence

- MySQL attendance records inspected through phpMyAdmin.
- Screenshots of database records after manual clock-in, manual clock-out and QR check-in.
- Evidence comparing application attendance information with database records.
- Database evidence confirming GPS location persistence and correct staff association.
- Evidence of retry and duplicate-record verification.

#### Notes

- Database verification must be performed directly through phpMyAdmin or MySQL.
- Compare the database records with the information displayed on the application after each attendance test.
- Verify all three clock paths: manual clock-in, manual clock-out and QR check-in.
- Use separate staff accounts to verify that location information is not associated with another employee.
- Do not mark any test case as passed until the database checks have been performed.
- Testing remains blocked until all teams have integrated their work into develop.
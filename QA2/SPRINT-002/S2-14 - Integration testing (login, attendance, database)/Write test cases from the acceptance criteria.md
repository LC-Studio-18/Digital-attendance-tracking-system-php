# ST-01 - Write Test Cases from the Acceptance Criteria

## Information

- Ticket ID: Not provided in the description.
- Assigned developer: Saajidah
- Current QA status: Test case preparation; execution pending integration of all teams' work into develop.

## Objective

- Create test cases from the acceptance criteria covering login, role permissions, clock-in, clock-out, duplicate prevention, QR check-in, attendance status, retry handling, database verification and GPS location persistence.

## Acceptance Criteria

- [ ] A test case document exists with steps and expected results for each acceptance criterion of S2-05, 06, 08, 09, 10, 11, 12A, 12B, 13A and 13B.
- [ ] Test cases cover valid staff login, valid admin login, incorrect passwords and deactivated accounts.
- [ ] Test cases verify that staff cannot access admin pages directly through a URL and that admins can access them.
- [ ] Test cases verify that clock-in creates exactly one record with the correct employee, SAST timestamp and entry method.
- [ ] Test cases verify that clock-out closes the open record with the correct duration and that clock-out without clock-in displays a clear message.
- [ ] Test cases cover second clock-in attempts and double-tap duplicate prevention.
- [ ] Test cases cover QR check-in over HTTPS on at least one Android and one iPhone.
- [ ] Test cases verify that the IN/OUT badge matches the database after every action.
- [ ] Test cases cover retries on Slow 3G and offline without creating duplicate records.
- [ ] Test cases verify that database records match the information displayed on screen.
- [ ] Test cases cover bug documentation, including reproduction steps, expected results, actual results, screenshots and severity.
- [ ] Test cases cover sharing the pass/fail results table with the Product Owner.
- [ ] Test cases cover fixing and retesting all High-severity bugs before sign-off.
- [ ] Test cases cover written QA sign-off before the first deployment.
- [ ] Test cases cover GPS location persistence for manual clock-in, manual clock-out and QR check-in.
- [ ] Test cases verify that location is associated with the correct staff member.
- [ ] Test cases verify that attendance actions submitted without GPS location are rejected without creating records.
- [ ] Test cases verify that idempotent retries preserve the original location and do not create duplicate records.
- [ ] Test cases verify that location is available in admin attendance history and CSV exports.
- [ ] Test cases verify that plaintext GPS coordinates are not exposed in log files.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Login using a valid staff account | Staff member successfully logs in and receives staff access. | Pending |
| TC-02 | Login using a valid admin account | Admin successfully logs in and receives admin access. | Pending |
| TC-03 | Attempt login using an incorrect password | Login is rejected and the expected error message is displayed. | Pending |
| TC-04 | Attempt login using a deactivated account | Login is rejected and access is denied. | Pending |
| TC-05 | Test logout for staff and admin accounts | Both users are logged out and their sessions are ended. | Pending |
| TC-06 | Staff attempts to access an admin page directly through its URL | Access is blocked. | Pending |
| TC-07 | Admin accesses an admin page | Access is granted. | Pending |
| TC-08 | Perform a manual clock-in | Exactly one attendance record is created with the correct staff member, SAST timestamp and entry method. | Pending |
| TC-09 | Perform a manual clock-out after clocking in | The existing open attendance record is closed with the correct duration. | Pending |
| TC-10 | Attempt clock-out without an existing clock-in | A clear message is displayed and no incorrect attendance record is created. | Pending |
| TC-11 | Attempt a second clock-in while already clocked in | The second clock-in is rejected and only one open attendance record exists. | Pending |
| TC-12 | Double-tap the clock-in button | Duplicate submission is prevented and only one attendance record is created. | Pending |
| TC-13 | Perform QR check-in over HTTPS using an Android device | QR check-in creates the expected attendance record. | Pending |
| TC-14 | Perform QR check-in over HTTPS using an iPhone | QR check-in creates the expected attendance record. | Pending |
| TC-15 | Verify the IN/OUT badge after clock-in and clock-out | The displayed attendance status matches the database after each action. | Pending |
| TC-16 | Retry an attendance action using Slow 3G | The retry does not create duplicate attendance records. | Pending |
| TC-17 | Retry an attendance action while offline | No duplicate attendance records are created. | Pending |
| TC-18 | Compare the attendance record in MySQL with the displayed screen information | The employee, timestamp, entry method and attendance information match. | Pending |
| TC-19 | Perform a manual clock-in with GPS location enabled | Latitude, longitude and accuracy/timestamp are stored in the attendance record. | Pending |
| TC-20 | Perform a manual clock-out with GPS location enabled | Clock-out location is stored alongside the clock-in location according to the S2-34 schema. | Pending |
| TC-21 | Perform QR check-in with GPS location enabled | Location is stored in the attendance record with the QR method and site metadata. | Pending |
| TC-22 | Clock in as Staff A and verify the associated location record | Location is associated with Staff A's session and Staff B's records remain unchanged. | Pending |
| TC-23 | Submit manual clock-in without GPS location | The request is rejected and no attendance record is created. | Pending |
| TC-24 | Submit manual clock-out without GPS location | The request is rejected and no attendance record is created. | Pending |
| TC-25 | Submit QR check-in without GPS location | The request is rejected and no attendance record is created. | Pending |
| TC-26 | Retry the same clock action using the same request token | The original result is returned, the stored location remains unchanged and no duplicate record is created. | Pending |
| TC-27 | Verify attendance history after clock-in/out with GPS location | The admin attendance history endpoint returns the location and the history page displays it. | Pending |
| TC-28 | Download and inspect the admin CSV export after clock-in/out | The CSV export includes the required location columns. | Pending |
| TC-29 | Inspect error and access log files after an attendance action | Plaintext GPS coordinates are not present in the log files. | Pending |
| TC-30 | Record bugs identified during integration testing | Each identified bug contains reproduction steps, expected result, actual result, screenshot and severity. | Pending |
| TC-31 | Prepare and share the pass/fail results table | A results table is shared with the Product Owner. | Pending |
| TC-32 | Verify High-severity bugs have been fixed and retested | All High-severity bugs are fixed and successfully retested before sign-off. | Pending |
| TC-33 | Verify QA sign-off before the first deployment | Written QA sign-off is provided to the Product Owner before deployment. | Pending |

## Linked Bugs

- Pending - Bugs will be recorded in S2-31 when identified during integration testing.

## Testing History

### 08 December 2026 - Test case preparation and preliminary code review

- Tester: Saajidah.
- Test case ID: TC-01 to TC-33 (documented; execution pending).
- Branch: Develop source snapshot supplied through Repomix; exact branch and commit SHA not provided.
- Commit SHA / Figma version: Not provided. Figma not applicable.
- Environment: Windows, supplied PHP/MySQL project source reviewed through Repomix XML. No runtime testing performed.
- Preconditions: Test case preparation based on the ticket description and supplied source code. End-to-end execution requires all teams to integrate their work into develop.

#### Steps to Reproduce

1. Review the acceptance criteria for S2-05, S2-06, S2-08, S2-09, S2-10, S2-11, S2-12A, S2-12B, S2-13A and S2-13B.
2. Review the supplied source code for the login, logout, staff/admin permissions and attendance functionality.
3. Review the manual clock-in and clock-out implementations.
4. Review the QR check-in endpoint and its request-token handling.
5. Review the attendance database schema and the available attendance records and status implementations.
6. Review the S2-34 location persistence requirements against the supplied source code.
7. Identify the scenarios required to verify the ticket's acceptance criteria.
8. Document the test cases with their respective steps, expected results and pending statuses.
9. Prepare the test cases for execution once all teams have integrated their work into develop.

#### Expected Result

- A complete test case document covers all acceptance criteria specified in the ticket description.
- Each test case contains clear testing steps and expected results.
- Staff and admin authentication and permission scenarios are covered.
- Manual clock-in, manual clock-out and QR check-in scenarios are covered.
- Database records and displayed attendance statuses can be compared.
- Retry handling and duplicate prevention are covered.
- GPS location persistence, mandatory-location enforcement, correct staff association and idempotent retry are covered.
- Admin history, CSV export and log-file verification are covered.
- All test cases are ready for execution after integration.

#### Actual Result

- Test cases have been prepared based on the ticket description and supplied code.
- Login, logout, role permissions, manual attendance actions, QR check-in, status synchronization and idempotency implementations were identified in the supplied source.
- The supplied database schema does not contain latitude, longitude or GPS accuracy fields in the attendance table.
- The QR check-in endpoint indicates that site and QR-code metadata are returned in the response but are not persisted in the attendance record.
- GPS location persistence and mandatory-location enforcement could not be established from the supplied source.
- No runtime tests or database verification were performed.

#### Result

Pending - Test case documentation prepared. End-to-end execution pending integration of all teams' work into develop.

#### Bug Reference

Pending - No bugs formally recorded at this stage.

#### Evidence

- `repomix-output.xml` - Supplied project source snapshot.
- `backend/database/schema.sql` - Attendance database structure reviewed.
- `backend/api/attendance/qr-clock-in.php` - QR check-in implementation reviewed.
- `backend/controllers/clock-in.php` - Manual clock-in implementation reviewed.
- `backend/controllers/clock-out.php` - Manual clock-out implementation reviewed.
- `backend/includes/functions.php` - Authentication and admin permission checks reviewed.
- Test case documentation containing TC-01 to TC-33.

#### Notes

- Test cases are based on the ticket description and the supplied project source.
- All acceptance criteria and test case statuses remain unchecked or Pending for verification.
- The supplied source does not establish that S2-34 GPS location persistence and mandatory-location enforcement are implemented.
- QR site metadata is returned by the supplied implementation but is not currently persisted in the attendance record according to the endpoint comments.
- These observations are preliminary code-review findings, not confirmed runtime defects.
- End-to-end testing must only begin once all teams have integrated their work into develop.
- Security and performance testing, general cross-browser testing, employee dashboard testing and client UAT remain outside this ticket's scope.
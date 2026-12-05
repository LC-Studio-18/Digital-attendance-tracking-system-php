# S2-23 - Set Up Routing & Redirect

## Information
- Ticket ID: S2-23
- Subtask: Set Up Routing & Redirect
- Assigned developer: Imaan Abrahams
- Tester: Michaela Maart
- Current QA status: Partially Passed - Bug Identified

## Objective
- Ensure staff are automatically redirected to the correct employee dashboard after successfully logging in.
- Ensure logout redirects users back to the login page.
- Prevent logged-out users from accessing the employee dashboard through direct URL navigation.

## Acceptance Criteria
- [x] Staff are redirected to the employee dashboard after successful login.
- [x] The dashboard loads automatically without requiring a manual refresh or URL entry.
- [x] The correct employee information is displayed after login.
- [x] Users are redirected to the login page after logging out.
- [x] Logged-out users cannot return to the dashboard using the browser's Back button.
- [x] Users can log in again and access the employee dashboard.
- [ ] Direct dashboard access without authentication is prevented.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Log in using valid employee credentials | User is redirected to the employee dashboard | Pass |
| TC-02 | Observe automatic dashboard navigation after login | Dashboard loads without manual refresh or URL entry | Pass |
| TC-03 | Verify employee information after login | Correct employee name is displayed | Pass |
| TC-04 | Log out from the employee dashboard | User is redirected to the login page | Pass |
| TC-05 | Press the browser's Back button after logout | User remains on or is redirected to the login page | Pass |
| TC-06 | Log in again after logging out | User successfully returns to the employee dashboard | Pass |
| TC-07 | Attempt to access dashboard directly after logout | Unauthenticated user is redirected to the login page | Fail |

## Linked Bugs
- Authentication protection issue identified during TC-07. Logged-out users can still access the employee dashboard through its direct URL. Refer to the separate Bug Documentation.

## Testing History

### 5 December 2026 - Routing and Redirect Testing

- Tester: Michaela Maart.
- Test case IDs: TC-01 to TC-07.
- Branch: `QA3-b`.
- Commit SHA / Figma version: Not recorded.
- Environment: Windows, local PHP development environment.
- Application URL: `http://localhost:8000`.
- Testing scope: Frontend testing.

#### Preconditions
- Application was running locally.
- Employee login was accessible.
- Valid employee login credentials were available.

#### Steps to Reproduce
1. Open the application in the browser.
2. Enter valid employee login credentials.
3. Click the Login button.
4. Observe the page displayed after successful login.
5. Check whether the employee dashboard loads automatically.
6. Verify that the correct employee name is displayed.
7. Click the Logout button.
8. Observe whether the application redirects to the login page.
9. Press the browser's Back button after logging out.
10. Log in again and observe whether the employee dashboard loads successfully.
11. Log out of the application.
12. Open a new browser tab.
13. Enter the direct employee dashboard URL: `http://localhost:8000/pages/staff/dashboard.php`.
14. Press Enter and observe whether the dashboard is accessible.
15. Check whether employee information is still displayed.

#### Expected Result
- After successful login, the employee should automatically land on the employee dashboard.
- The dashboard should display the correct employee information.
- No manual page refresh or URL entry should be required.
- After logout, the user should be redirected to the login page.
- Pressing the browser's Back button after logout should not allow access to the previous dashboard.
- Logged-out users should not be able to access the dashboard through its direct URL.
- The employee should be able to log in again successfully.

#### Actual Result
- Successful login redirected the employee to `pages/staff/dashboard.php`.
- The dashboard loaded automatically without requiring a manual refresh or entering the URL.
- The correct employee name was displayed on the dashboard.
- Clicking Logout redirected the user back to the login page.
- Pressing the browser's Back button after logout returned the user to the login page instead of reopening the dashboard.
- Logging in again successfully redirected the user to the employee dashboard.
- However, after logging out, entering the direct dashboard URL in a new browser tab opened the employee dashboard.
- The employee's name and dashboard information remained visible despite the user having logged out.

#### Result
Partial Pass - TC-01 to TC-06 passed. TC-07 failed because the employee dashboard remained accessible through its direct URL after logout.

#### Bug Reference
- See separate Bug Documentation for the authentication protection issue identified during TC-07.

#### Evidence
- Screenshots to be added if available:
  - Successful login and employee dashboard.
  - Logout and login page.
  - Direct dashboard access after logout.

#### Notes
- Login and logout redirects behaved as expected during normal navigation.
- Direct URL access after logout exposed a possible authentication protection issue.
- The dashboard continued displaying employee information after logout.
- Developer investigation and retesting are required.
- Testing was limited to the frontend behaviour available in the local PHP development environment.
# S2-23 / BUG-S2-23-01 - Employee dashboard remains accessible after logout in Google Chrome

## Bug Information
- Ticket ID: S2-23
- Linked subtask: Set Up Routing & Redirect
- Linked test case: TC-07
- Date reported: 5 December 2026
- Reported by: Michaela Maart
- Assigned developer: Imaan Abrahams
- Severity: High (proposed QA classification)
- Status: Open

## Environment
- Branch: `QA3-b`
- Commit SHA / Figma version: Not recorded
- Browser: Google Chrome and Microsoft Edge
- Operating system: Windows
- Device: Desktop
- Local application URL: `http://localhost:8000`
- Dashboard URL: `http://localhost:8000/pages/staff/dashboard.php`

## Preconditions
- Application is running locally.
- User has successfully logged into the employee application.
- Employee dashboard is accessible.
- Same employee account is used for testing in both browsers.

## Steps to Reproduce
1. Open the application in Google Chrome.
2. Log in using valid employee credentials.
3. Confirm that the employee dashboard loads successfully.
4. Click the Logout button.
5. Confirm that the application redirects to the login page.
6. Open a new browser tab.
7. Enter the direct employee dashboard URL: `http://localhost:8000/pages/staff/dashboard.php`.
8. Press Enter.
9. Observe whether the dashboard is accessible.
10. Check whether the employee's name and dashboard information are still displayed.
11. Repeat the same steps in Microsoft Edge using the same employee account and dashboard URL.

## Expected Result
- Logged-out users should not be able to access the employee dashboard.
- Attempting to access the dashboard through its direct URL without an active login session should redirect the user to the login page or deny access.
- Employee information should only be accessible to authenticated users.
- The expected authentication behaviour should be consistent across supported browsers.

## Actual Result
- After logging out, the application redirects the user to the login page.
- In Google Chrome, entering the direct employee dashboard URL in a new browser tab opens the dashboard.
- The employee's name and dashboard information remain visible in Chrome despite the user having logged out.
- In Microsoft Edge, entering the same dashboard URL after logout redirects the user to the login page as expected.
- The issue was reproduced in Google Chrome but not in Microsoft Edge during testing.

## Evidence
- Expected Result: Logged-out users should be redirected to the login page or denied access when attempting to access the employee dashboard directly.
- Actual Result: Google Chrome displays the employee dashboard after logout, while Microsoft Edge redirects to the login page.
- Screenshots to be added:
  - Google Chrome showing the dashboard after logout.
  - Microsoft Edge showing the login page after attempting direct dashboard access.
- Both browsers were tested using the same employee account and dashboard URL.
- Evidence establishes the browser-dependent behaviour observed during testing. The underlying cause has not yet been confirmed.

## Fix and Retest History
- Date fixed: Pending
- Fix commit: Pending
- Retest date: Pending
- Retest result: Pending
- Notes: Investigate the browser-dependent dashboard access behaviour. Retest direct dashboard access after logout in both Google Chrome and Microsoft Edge. Confirm that unauthenticated users cannot access employee information.

## Resolution
Open - Pending developer investigation and QA retesting.
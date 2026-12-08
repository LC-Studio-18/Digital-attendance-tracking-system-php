# ST-03 - Test Login and Roles

## Information
- Ticket ID: Not provided
- Assigned developer: Saajidah
- Current QA status: Pending integration and test execution

## Objective
Verify that staff and admin users can log in and log out successfully, that incorrect credentials and deactivated accounts are rejected, and that access to admin pages is restricted according to user roles.

## Acceptance Criteria
- [ ] An active staff account can log in successfully.
- [ ] An active admin account can log in successfully.
- [ ] Login attempts with an incorrect password are rejected.
- [ ] A deactivated account cannot log in.
- [ ] Staff and admin users can log out successfully.
- [ ] Staff users are prevented from accessing admin pages through direct URL navigation.
- [ ] Admin users can access the permitted admin pages.
- [ ] Login and access restrictions behave according to the account's assigned role and status.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Log in using valid active staff credentials. | Staff user logs in successfully and receives the appropriate staff access. | Pending |
| TC-02 | Log in using valid active admin credentials. | Admin user logs in successfully and receives the appropriate admin access. | Pending |
| TC-03 | Attempt to log in using an incorrect password. | Login is rejected and an appropriate error message is displayed. | Pending |
| TC-04 | Attempt to log in using the deactivated staff account. | Login is rejected and the user cannot access the system. | Pending |
| TC-05 | Log out using the active staff account. | Staff session ends and the user is logged out. | Pending |
| TC-06 | Log out using the active admin account. | Admin session ends and the user is logged out. | Pending |
| TC-07 | Attempt to access an admin page directly using a staff account. | Access is denied and the staff user cannot view the admin page. | Pending |
| TC-08 | Access an admin page using the active admin account. | Admin user can access the permitted admin page. | Pending |

## Linked Bugs
- Pending

## Testing History

### 08 December 2026 - Test case preparation
- Tester: Saajidah
- Test case ID: TC-01 to TC-08
- Branch: Pending integration into develop
- Commit SHA / Figma version: Not provided
- Environment: Windows / XAMPP / MySQL / Browser
- Preconditions:
  - The test accounts from ST-02 must be prepared.
  - All teams must integrate their work into the develop branch.
  - The application must be available for testing.

#### Steps to Reproduce
1. Open the application login page.
2. Test login using the active staff account.
3. Log out and repeat using the active admin account.
4. Attempt login using an incorrect password.
5. Attempt login using the deactivated staff account.
6. Test logout for both active accounts.
7. Log in as staff and attempt to access an admin page through its direct URL.
8. Log in as admin and access the permitted admin page.

#### Expected Result
Staff and admin users should be able to log in and access only the pages permitted for their roles. Incorrect credentials and deactivated accounts should be rejected. Both active account types should be able to log out successfully.

#### Actual Result
Test cases have been prepared. Execution is pending integration of all teams' work into develop.

#### Result
Pending

#### Bug Reference
Pending

#### Evidence
Pending

#### Notes
- Use the test accounts prepared in ST-02.
- Verify access restrictions through direct URL navigation, not only sidebar visibility.
- Record any unexpected login or permission behaviour as a bug.
- Do not mark test cases as passed until execution is completed.
# ST-02 - Prepare Test Accounts (Staff, Admin, Deactivated)

## Information
- Ticket ID: Not provided
- Assigned developer: Saajidah
- Current QA status: Preparation pending

## Objective
Prepare three test accounts representing an active staff member, an active admin and a deactivated staff member. These accounts will be used to verify login, role-based access and deactivated account restrictions during end-to-end testing.

## Acceptance Criteria
- [ ] An active staff test account is available for login testing.
- [ ] An active admin test account is available for login and admin access testing.
- [ ] A deactivated staff test account is available for login restriction testing.
- [ ] Each account has the correct role and account status in the database.
- [ ] Test account details are recorded securely and are available for the QA testing process.
- [ ] The accounts can be identified separately during testing to avoid confusion between staff and admin permissions.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Prepare an active staff test account. | A staff account exists with the correct staff role and active status. | Pending |
| TC-02 | Prepare an active admin test account. | An admin account exists with the correct admin role and active status. | Pending |
| TC-03 | Prepare a deactivated staff test account. | A staff account exists with the correct staff role and deactivated status. | Pending |
| TC-04 | Verify the role and account status of each test account in the database. | Each account has the correct role and active/deactivated status. | Pending |
| TC-05 | Verify that the three test accounts can be identified separately for testing. | Each account is clearly distinguishable and its details are recorded securely. | Pending |

## Linked Bugs
- Pending

## Testing History

### 08 December 2026 - Test account preparation documentation
- Tester: Saajidah
- Test case ID: TC-01 to TC-05
- Branch: Pending integration into develop
- Commit SHA / Figma version: Not provided
- Environment: Windows / XAMPP / MySQL / phpMyAdmin
- Preconditions:
  - All teams must integrate their work into the develop branch before end-to-end testing begins.
  - Database access must be available.
  - The required account roles and status fields must be available.

#### Steps to Reproduce
1. Identify the three required test account types: active staff, active admin and deactivated staff.
2. Prepare the required accounts using the project's existing account setup process.
3. Verify each account's role and active/deactivated status in the database.
4. Record the account details securely for later login and permissions testing.

#### Expected Result
Three separate test accounts are available, each with the correct role and account status.

#### Actual Result
Test account requirements and preparation scenarios have been documented. Account creation and database verification are pending.

#### Result
Pending

#### Bug Reference
Pending

#### Evidence
Pending

#### Notes
- Do not use real employee accounts for testing.
- Test account credentials must be stored securely.
- Login and access restrictions will be tested during the relevant end-to-end test cases.
- Actual account preparation and verification remain pending.
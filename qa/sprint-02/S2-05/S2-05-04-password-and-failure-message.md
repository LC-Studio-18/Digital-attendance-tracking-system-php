# S2-05-04 - Check Password and Return Generic Failure Message

## Information
- Parent ticket: S2-05 - Login and Logout with PHP Sessions
- Assigned developer: Lisekho
- QA status: Pass in isolated SQLite-backed controller retest; MySQL/HTTP retest unavailable
- Build / commit SHA: `9e16dd8` (`origin/team1`)
- Figma design / version tested: [Open Figma design](https://www.figma.com/design/Tlkxebvj6tGK2rqH57wFXN/S1-08?node-id=0-1&t=0aqGnI5ErYzrNuwV-1) - version:
- Test environment: Windows/XAMPP; PHP 8.0.30; dedicated MySQL fixtures and local PHP built-in server.

## Objective
- Verify the supplied password against the stored hash and use one failure message for wrong passwords, unknown emails, and deactivated accounts.

## Acceptance Criteria
- [x] Password verification uses the stored hash safely.
- [x] Invalid password, unknown email, and deactivated account produce the same generic message.
- [x] Failed authentication does not create an authenticated session.

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Attempt login with a wrong password, unknown email, and deactivated account | All attempts show the same generic failure response and do not authenticate | On `9e16dd8`, SQLite-backed controller checks returned the same generic failure for wrong password, unknown email, inactive account, and empty fields; valid staff/admin cases succeeded without returning password hashes. | Passed in isolated controller checks | MySQL-backed and HTTP failure paths were unavailable because no MySQL listener is running. |

## Test History

| Date | Tester | Test / retest / regression | Version tested | Result | Notes |
|---|---|---|---|---|---|
| 2026-11-26 | QA | backend test | `f16502f` | Pass | Negative responses were uniform; valid hashes authenticated in isolation. |
| 2026-11-26 | QA | MySQL/HTTP retest | `f16502f` + MySQL QA fixtures | Pass | Valid hashes and uniform HTTP failure feedback verified with the dedicated MySQL fixtures. |
| 2026-11-30 | QA | team1 controller retest | `9e16dd8` (`origin/team1`) | Pass | SQLite-backed tests returned the same generic error for wrong password, unknown email, inactive account, and empty fields; MySQL and HTTP paths were unavailable. |

## Linked Bugs
None recorded.

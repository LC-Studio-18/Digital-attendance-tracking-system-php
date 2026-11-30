# S2-04-12 - Test Supported Browsers

## Information
- Parent ticket: S2-04 - Shared Layout and Login Page
- Assigned developer: Anela (Nithaam retests shared layout)
- QA status: Partial - Chromium navigation smoke test passed; supported browser matrix remains unspecified
- Build / commit SHA: `7f468e7` (`origin/team1`)
- Figma design / version tested: [Open Figma design](https://www.figma.com/design/Tlkxebvj6tGK2rqH57wFXN/S1-08?node-id=0-1&t=0aqGnI5ErYzrNuwV-1) - version:
- Test environment: Windows/XAMPP; integrated Chromium browser.

## Objective
- Test the login page in supported browsers and retest the shared layout.

## Acceptance Criteria
- [ ] Supported browsers are identified and recorded.
- [ ] Login page and shared layout are checked in each supported browser.
- [ ] Browser-specific issues are recorded with reproducible details.

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Open the login page and follow the password-recovery navigation in Chromium | Login and recovery pages load; recovery and return links resolve without 404 | On `7f468e7`, clicking “Forgot password?” opened `/pages/auth/forgot-password.php` (HTTP 200); “Back to Login” returned to `/login.php` (HTTP 200). The reset page, recovery stylesheet, and logo also returned HTTP 200. No supported-browser list is specified, so cross-browser coverage cannot be determined. | Partial | Chromium route smoke test passed; identify supported browsers for cross-browser coverage. |

## Test History

| Date | Tester | Test / retest / regression | Version tested | Result | Notes |
|---|---|---|---|---|---|
| 2026-11-27 | QA | browser smoke test | `2ae8032` (`origin/team1`) | Blocked | Chromium checked; required cross-browser matrix is unspecified. |
| 2026-11-30 | QA | recovery navigation retest | `7f468e7` (`origin/team1`) | Partial | Login-to-forgot and back-to-login clicks resolved to HTTP 200 pages in Chromium; recovery assets also returned HTTP 200. Cross-browser matrix remains unspecified. |

## Linked Bugs
None recorded.

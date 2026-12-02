# S2-05-02 - Build Login Form Handler

## Information
- Parent ticket: S2-05 - Login and Logout with PHP Sessions
- Assigned developer: Lisekho
- QA status: Partial - success handler now redirects to the dashboard, but HTTP credential flow could not be retested without MySQL
- Build / commit SHA: `9e16dd8` (`origin/team1`)
- Figma design / version tested: [Open Figma design](https://www.figma.com/design/Tlkxebvj6tGK2rqH57wFXN/S1-08?node-id=0-1&t=0aqGnI5ErYzrNuwV-1) - version:
- Test environment: Windows/XAMPP; PHP 8.0.30; SQLite in-memory controller fixtures and local PHP built-in server. No MySQL listener was available.

## Objective
- Implement the PHP handler that receives and processes the login form data.

## Acceptance Criteria
- [x] Handler accepts the agreed POST fields and method.
- [x] Missing or malformed values are handled without an authenticated session.
- [x] Valid and invalid credentials follow the defined login flow.

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Submit the login form with valid, missing, and malformed values | Handler processes valid input and safely rejects invalid submissions | Controller tests passed with SQLite fixtures for valid staff/admin and invalid cases. The integrated HTTP POST was not tested because MySQL is unavailable. Source now redirects successful login to `/index.php`; login page/wrapper cookies lack HttpOnly and SameSite. | Partial | Database-backed authentication and successful HTTP redirect remain unverified; login cookie flags are incomplete. |

## Test History

| Date | Tester | Test / retest / regression | Version tested | Result | Notes |
|---|---|---|---|---|---|
| 2026-11-26 | QA | backend test | `f16502f` | Blocked | Input checks passed in isolation; endpoint requires local database configuration. |
| 2026-11-26 | QA | MySQL/HTTP retest | `f16502f` + MySQL QA fixtures | Blocked | GET/POST behavior and database-backed authentication tested; successful authentication reaches the existing 501 dashboard placeholder. |
| 2026-11-27 | QA | latest team1 sign-in retest | `cbcf8ae` (`origin/team1`) | Blocked | QA account authenticated and session passed the protected page; form response still returns HTTP 501 before routing. |
| 2026-11-27 | QA | latest team1 Chrome sign-in retest | `f2aa1a6` (`origin/team1`) | Blocked | Valid login POST returned 501 and authenticated protected route returned 200; invalid login returned 302 then 200. Guest redirect remains broken. |
| 2026-11-30 | QA | team1 retest | `9e16dd8` (`origin/team1`) | Partial | Controller tests pass with SQLite fixtures; HTTP login POST was not run because no MySQL listener is available. The source success handler now redirects to `/index.php`; frontend cookie flags remain incomplete. |

## Linked Bugs
None recorded.

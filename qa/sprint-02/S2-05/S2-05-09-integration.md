# S2-05-09 - Integrate Frontend and Backend Login/Logout Flows

## Information
- Parent ticket: S2-05 - Login and Logout with PHP Sessions
- Assigned developer: Avela
- QA status: Partial - guest and logout routing work; login cookie attributes remain incorrect and database-backed login could not be retested
- Build / commit SHA: `9e16dd8` (`origin/team1`)
- Figma design / version tested: [Open Figma design](https://www.figma.com/design/Tlkxebvj6tGK2rqH57wFXN/S1-08?node-id=0-1&t=0aqGnI5ErYzrNuwV-1) - version:
- Test environment: Windows/XAMPP; PHP 8.0.30; local PHP built-in server, CLI and SQLite in-memory fixtures. No MySQL listener was available.

## Objective
- Integrate the frontend and backend login/logout work, including the agreed form field names, POST target, and generic error-message handoff.

## Acceptance Criteria
- [ ] Login form fields and POST target match the backend handler.
- [ ] Successful login, failure feedback, and logout work across frontend/backend boundaries.
- [ ] Integration changes are reviewed and any blockers are documented.

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Exercise the integrated login success, failure, and logout flows | Frontend and backend exchange the agreed data and each flow behaves as specified | On `9e16dd8`, the login form and handler use matching fields/routes by source inspection; guest dashboard redirect and logout route passed local HTTP checks. Controller behavior passed isolated SQLite tests. Database-backed HTTP sign-in could not run because MySQL is unavailable. Login page/wrapper cookies lack HttpOnly/SameSite, and authenticated browser Back was not tested. | Partial | BUG-009 remains. Login integration and authenticated logout/browser coverage need retesting with MySQL and a browser. BUG-011 passes for the documented web-root configuration. |

## Test History

| Date | Tester | Test / retest / regression | Version tested | Result | Notes |
|---|---|---|---|---|---|
| 2026-11-26 | QA | backend test | `f16502f` | Blocked | Component checks only; end-to-end integration remains pending. |
| 2026-11-26 | QA | MySQL/HTTP retest | `f16502f` + MySQL QA fixtures | Blocked | Backend HTTP flow tested; frontend integration and dashboard routing remain incomplete. |
| 2026-11-27 | QA | merged frontend/backend retest | `2ae8032` (`origin/team1`) | Blocked | Browser login form and generic failure display verified; valid login still returns HTTP 501. Cookie checks found missing HttpOnly/SameSite on the frontend path and missing SameSite on direct backend login. |
| 2026-11-27 | QA | latest team1 integration retest | `cbcf8ae` (`origin/team1`) | Blocked | Valid QA login authenticated and passed the protected page, but the form response remained HTTP 501; cookie attributes were still missing, and the guest redirect led to 404. |
| 2026-11-27 | QA | isolated browser screenshot retest | `f2aa1a6` (`origin/team1`) | Blocked | Valid POST returned 501, authenticated protected route returned 200, and synthetic invalid login displayed the generic error. Guest redirect still ends at 404; no integrated logout route/control is available. Screenshots are linked above. |
| 2026-11-30 | QA | team1 integration retest | `9e16dd8` (`origin/team1`) | Partial | Login form fields and wrapper route are present; guest dashboard redirect and logout route work. HTTP credential flow was not run because MySQL is unavailable. Login-page/wrapper cookies lack HttpOnly/SameSite; authenticated browser Back remains unverified. |

## Linked Bugs
- BUG-009 - Session cookie SameSite=Lax is missing; frontend login path also omits HttpOnly.
- BUG-011 - Resolved for the documented `frontend/` web root; the guest redirect target `/login.php` returns HTTP 200.

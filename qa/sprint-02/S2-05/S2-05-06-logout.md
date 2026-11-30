# S2-05-06 - Build Logout and Protect Private Pages

## Information
- Parent ticket: S2-05 - Login and Logout with PHP Sessions
- Assigned developer: Caleb
- QA status: Partial - integrated logout route clears the cookie and redirects; authenticated browser Back remains unverified
- Build / commit SHA: `9e16dd8` (`origin/team1`)
- Figma design / version tested: [Open Figma design](https://www.figma.com/design/Tlkxebvj6tGK2rqH57wFXN/S1-08?node-id=0-1&t=0aqGnI5ErYzrNuwV-1) - version:
- Test environment: Windows/XAMPP; PHP 8.0.30; isolated authenticated CLI session fixture and local PHP built-in server. Browser Back was not tested.

## Objective
- Destroy the authenticated session on logout, redirect to the login page, and prevent access to private pages after logout.

## Acceptance Criteria
- [x] Logout destroys the authenticated session and redirects to login.
- [x] Private pages require an authenticated session.
- [ ] Browser Back after logout does not reveal private page content.

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Log out and use browser Back to revisit a private page | User is redirected to login and private content is not available | On `9e16dd8`, HTTP GET `/logout.php` returned 302 to `/login.php` and expired the cookie with HttpOnly/SameSite=Lax. The subsequent guest request to `/index.php` returned 302 to `/login.php`. The session used was anonymous; authenticated logout and browser Back were not tested. | Partial | Logout endpoint and guest protection pass; authenticated session invalidation and browser Back remain unverified. |

## Test History

| Date | Tester | Test / retest / regression | Version tested | Result | Notes |
|---|---|---|---|---|---|
| 2026-11-26 | QA | backend test | `f16502f` | Blocked | Session destruction verified; HTTP redirect and protected-route behavior remain unverified. |
| 2026-11-26 | QA | MySQL/HTTP retest | `f16502f` + MySQL QA fixtures | Blocked | HTTP redirect, cookie expiry, and server-side session destruction passed; protected-route/browser checks remain blocked. |
| 2026-11-27 | QA | latest team1 Chrome retest | `f2aa1a6` (`origin/team1`) | Blocked | Authenticated protected route returned 200, but no logout route/control was available to test logout or browser Back. |
| 2026-11-30 | QA | team1 logout route retest | `9e16dd8` (`origin/team1`) | Partial | HTTP GET `/logout.php` redirected to `/login.php` and expired the cookie with HttpOnly/SameSite=Lax. A subsequent guest request to `/index.php` redirected to login. The test used an anonymous session; authenticated logout and browser Back remain unverified. |

## Linked Bugs
None recorded.

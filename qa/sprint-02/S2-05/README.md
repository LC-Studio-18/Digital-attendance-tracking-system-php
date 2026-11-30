# S2-05 - Login and Logout with PHP Sessions

## Ticket Information
- Team: 1
- Sprint: 2
- QA tester: Ahlumile Totose
- Ticket link:
- Assigned developer(s): Lisekho, Caleb; integration coordination: Avela
- Feature branch(es): `team1-login-handler`, `team1-session-logout`
- Build / commit SHA: `9e16dd8` (`origin/team1`; retested 2026-11-30)
- Figma design / version tested: [Open Figma design](https://www.figma.com/design/Tlkxebvj6tGK2rqH57wFXN/S1-08?node-id=0-1&t=0aqGnI5ErYzrNuwV-1) - version:
- QA status: Partial - controller, session helper, guest redirect, role guard, and logout route checks pass in isolation/local HTTP; integrated login remains unverified because MySQL is unavailable, the login-form cookie lacks HttpOnly/SameSite, browser Back and PHP 8.2+ validation remain outstanding.

## Requirements
- User story and context: Authenticate active staff using email and password, establish a secure PHP session on success, and allow the user to log out. Failure feedback must not disclose whether an account exists or is deactivated.

## Acceptance Criteria
- [x] Login uses prepared database queries and accepts active accounts with valid passwords.
- [x] Wrong password, unknown email, and deactivated account receive the same generic failure message.
- [x] Successful login regenerates the session ID and stores the staff ID and role.
- [ ] Logout destroys the session, redirects to login, and private pages are not accessible through browser Back.
- [ ] Frontend and backend are integrated and the login/logout scenarios are QA tested.

## Definition of Done
- [ ] All linked subtasks are complete and reviewed.
- [ ] Login, logout, and failure scenarios have been verified and results recorded.

## Dependencies
- Anela and Lisekho must agree on the form field names and POST target.
- Caleb and Anela must agree on how the backend error message is passed to the login page.
- Nithaam's shared layout should be available on `team1` before frontend integration.

## Subtasks

| ID | Description | QA status | Report |
|---|---|---|---|
| S2-05-01 | Create test staff and admin accounts | Earlier fixture pass; current seeder fields match schema, but database retest unavailable | [Report](S2-05-01-test-accounts.md) |
| S2-05-02 | Build login form handler | Partial (valid route is implemented; HTTP credential flow awaits MySQL retest) | [Report](S2-05-02-login-handler.md) |
| S2-05-03 | Find staff by email and check active status | Pass in isolated SQLite-backed controller checks; MySQL retest unavailable | [Report](S2-05-03-account-lookup.md) |
| S2-05-04 | Check password and return generic failure message | Pass in isolated SQLite-backed controller checks; MySQL/HTTP retest unavailable | [Report](S2-05-04-password-and-failure-message.md) |
| S2-05-05 | Start session and store staff ID and role | Session helper passes; integrated login cookie still omits HttpOnly and SameSite | [Report](S2-05-05-session-creation.md) |
| S2-05-06 | Build logout and protect private pages after logout | Logout route clears cookie and redirects; authenticated browser Back coverage remains open | [Report](S2-05-06-logout.md) |
| S2-05-07 | Display login error message | Pass (generic error rendered from isolated session on current build) | [Report](S2-05-07-login-error-display.md) |
| S2-05-08 | QA test login/logout scenarios and record approval | Partial - local checks pass; database login, authenticated logout/back, and PHP 8.2+ validation remain | [Report](S2-05-08-qa-verification.md) |
| S2-05-09 | Integrate frontend and backend login/logout flows | Partial - guest/login/logout routes resolve; database-backed success flow and login-cookie flags remain blocked | [Report](S2-05-09-integration.md) |

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Sign in with valid active staff and admin credentials | Each valid user is authenticated with a regenerated session ID and the correct staff ID and role | On `9e16dd8`, SQLite-backed controller checks accepted valid staff/admin credentials and session-helper checks confirmed ID regeneration plus staff ID/role storage. The HTTP login POST was not tested because no MySQL server is listening; the success handler now redirects to `/index.php` in source. | Partial | MySQL-backed login and HTTP success flow remain unverified. The login-form request sets a cookie without HttpOnly or SameSite (BUG-009). PHP 8.2+ validation also remains outstanding. |
| TC-02 | Try a wrong password, unknown email, and deactivated account | Each attempt fails with the same generic message and creates no authenticated session | SQLite-backed controller checks returned the same generic error for wrong password, unknown email, inactive account, and empty fields. | Passed in isolated controller checks | MySQL and HTTP failure-path retest unavailable because no MySQL listener is running. |
| TC-03 | Log out, then use browser Back to revisit a private page | Session is destroyed, user is redirected to login, and private content is not available | On `9e16dd8`, HTTP GET `/logout.php` returned 302 to `/login.php` and expired the cookie with HttpOnly/SameSite=Lax. An authenticated CLI session fixture was destroyed; the session file was removed and a subsequent `requireLogin()` call did not retain authentication. A following guest HTTP request to `/index.php` also redirected to login. Browser Back was not tested. | Partial | Logout and post-logout guard pass; browser Back behavior remains unverified. |

## Linked Bugs
- BUG-009 - Session cookie SameSite=Lax is missing; the merged frontend login path also omits HttpOnly.
- BUG-010 - Current seeder includes all required staff columns by schema comparison; its database insert was not retested because MySQL was unavailable.
- BUG-011 - Resolved for the documented `frontend/` web root: guest dashboard requests redirect to `/login.php`, which returns HTTP 200.

## Testing Summary
- Total: 3
- Passed: 1
- Failed: 0
- Blocked: 2
- Not Run: 0

## QA Sign-off
- Status: Pending - partial verification; login-cookie flags, database-backed login, browser Back, and runtime checks remain.
- Tested version: `9e16dd8` (`origin/team1`)
- QA tester: Ahlumile Totose
- Date: 2026-11-30
- Notes: Retest on `9e16dd8` used PHP 8.0.30 (the project requires PHP 8.2+). All PHP files passed `php -l`. Isolated SQLite-backed controller tests passed for valid staff/admin, wrong password, unknown email, inactive account, and empty fields. The session helper regenerated the ID, stored staff ID and role, and configured HttpOnly/SameSite=Lax. An authenticated CLI session fixture was destroyed and a subsequent `requireLogin()` check did not retain authentication. Live HTTP checks confirmed `/index.php` redirects guests to `/login.php`, and logout clears the cookie then redirects to login. The login page and login-submit wrapper set cookies without HttpOnly/SameSite. MySQL was unavailable, so database-backed HTTP login and seeder execution were not retested. Browser Back after logout was not tested. QA sign-off remains pending cookie handling, MySQL/HTTP login verification, browser Back, and PHP 8.2+ validation.

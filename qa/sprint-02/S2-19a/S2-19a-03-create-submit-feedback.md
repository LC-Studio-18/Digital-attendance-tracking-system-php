# S2-19a-03 - Create submission and feedback

- Parent ticket: [S2-19a](README.md)
- Owner: Anela
- Tested build: Team 1 `49fa490` plus uncommitted local fixes
- Status: Passed locally - live create uses the documented route alias and refreshes the rendered directory.

## Scope

Validate the form, show loading while submitting, POST staff details, and provide success/error feedback. This retest exercises the live S2-19b integration.

## Acceptance checklist

- [x] Invalid forms send no request.
- [x] Valid submission disables the button and shows a spinner.
- [x] Live HTTP 200 displays the returned temporary password once.
- [x] HTTP 400 and network failures show an error and restore the button.
- [x] The temporary password is removed on dismissal and is not shown again after reload.
- [x] Live integration uses the documented `frontend/api/create_staff.php` route.

## QA notes

- A valid synthetic staff request posted JSON with a CSRF header to `frontend/api/create_staff.php`; XAMPP returned HTTP 200. The created row and Department appeared in the refreshed live roster.
- The temporary password appeared in the one-time notice and was absent after the page was reloaded. No plaintext password is included in this report.
- Duplicate email returned HTTP 400 with visible error feedback and restored the submit control. Invalid email sent no request. The earlier network-failure check also passed.
- The route is a thin frontend alias to the existing protected backend handler; the POST remains admin- and CSRF-protected.

## Test History

| Date | Build / runtime | Result |
|---|---|---|
| Baseline QA (see [parent history](README.md#test-history); sign-off date pending) | Team 1 `4d799f2`; PHP 8.0.30 | Static inspection found the mock/success UI omits `temporary_password`; submit-flow testing was blocked by the missing modal integration. Failed / blocked. |
| 2026-12-03 | Local Apache PHP 8.6.0 | Environment smoke check passed; create UI and feedback cases were not retested. |
| 2026-12-04 | Team 1 `8daf24a`; Apache PHP 8.6.0; local database; browser | Valid live create, delayed loading state, duplicate HTTP 400, simulated network failure, one-time password dismissal/reload, and page refresh checked. | Create and feedback paths mostly passed. Exact endpoint alias differs from the ticket and the post-create refresh empties the table; marked Partial. Synthetic account was deactivated by direct API request for cleanup. |
| 2026-12-04 | Team 1 `49fa490` plus uncommitted local fixes; XAMPP Apache/PHP 8.6.0; browser | Submitted a unique synthetic account through the UI, observed the route and CSRF header, verified HTTP 200 and refreshed row/Department; submitted an existing email and checked HTTP 400 feedback. | Live create used `frontend/api/create_staff.php`, returned HTTP 200 and refreshed the roster. Duplicate returned HTTP 400 with feedback; invalid-email validation sent no request. Temporary-password details were excluded from evidence. |

# S2-19a-05 - QA approval

- Parent ticket: [S2-19a](README.md)
- Owner: Team 1 QA
- Tested build: Team 1 `49fa490` plus uncommitted local fixes
- Status: Not approved - the route, redirect and row-control defects are fixed locally, but live UI deactivation, current non-admin access and exact design comparison remain open.

## Scope

Verify the Staff Directory integration, modal and validation, live create states, deactivation confirmation, and responsive behavior before approval.

## Approval checklist

- [ ] Admin-only Staff Directory page loads at desktop and mobile sizes and enforces the intended login redirect; the guest subfolder redirect now passes, but the current non-admin page case and exact design comparison remain open.
- [x] Modal fields, open/close, validation, loading and live create error/success paths pass through the documented frontend alias; the created row refreshes into the table.
- [x] Temporary password appears once in live success and is removed after dismissal/reload.
- [ ] Deactivate cancel passes with zero requests; successful row update passed with a controlled browser response, but live UI confirmation/deactivation was not conclusively verified.
- [ ] Integrated API routes and database behavior pass for the tested cases; route aliases, CSRF, create, validation and API cleanup work, but live UI deactivation and reset-flow criteria remain open.

## Current QA evidence

- Admin access loaded the Staff Directory locally under the XAMPP project subfolder. Guest navigation now reaches the project-local login page; admin login returns to the project-local dashboard.
- Modal validation blocked invalid email without a request. Live create used one POST with CSRF to `frontend/api/create_staff.php`, returned HTTP 200, and refreshed the new row with Department. Duplicate email returned HTTP 400 with error feedback and no password notice.
- Every rendered row received an ID-matched Deactivate control; inactive controls were disabled. Cancel left the row active and sent no request.
- A controlled browser response verified the UI's one-request/inactive-row update. The live confirmation automation timed out; the synthetic record was deactivated through the live API alias as safety cleanup and remained inactive after reload.
- Current non-admin page access and exact S2-15 Figma comparison were not retested. No plaintext password or credentials are recorded.
- See the parent [S2-19a report](README.md) for case-level results.

## Test History

| Date | Build / runtime | Result |
|---|---|---|
| Baseline QA (linked evidence dated 2026-12-02; sign-off date pending) | Team 1 `4d799f2`; PHP 8.0.30 | Admin directory loaded, but guest/staff redirects and modal integration failed; responsive and integrated flows remain incomplete. Not approved. |
| 2026-12-03 | Local Apache PHP 8.6.0 | Environment smoke check passed; no S2-19a approval cases were rerun. |
| 2026-12-04 | Team 1 `8daf24a`; Apache PHP 8.6.0; local database; browser | Ran the integrated S2-19a browser/API cases on the current local mount after applying the Department migration. | Not approved: four cases passed, three failed, one blocked and two partial. See parent test table. |
| 2026-12-04 | Team 1 `49fa490` plus uncommitted local fixes; XAMPP Apache/PHP 8.6.0; browser/API | Retested guest/admin subfolder redirects, live create/duplicate/invalid form paths, row refresh, row controls, cancellation, route aliases and API cleanup. | Route, redirect, create and action-rendering defects pass locally. Live UI deactivation confirmation remains unverified; the UI-state success was simulated. Not approved pending live UI deactivation, non-admin page access and design comparison. |

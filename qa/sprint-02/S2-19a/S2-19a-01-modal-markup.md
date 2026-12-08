# S2-19a-01 - Add Employee and Deactivate markup

- Parent ticket: [S2-19a](README.md)
- Owner: Nithaam
- Tested build: Team 1 `49fa490` plus uncommitted local fixes
- Status: Passed - each rendered row now receives a Deactivate control associated with its staff ID.

## Scope

Provide the Add Employee modal fields and the Deactivate control markup on the S2-19c Staff Directory page. S2-19c owns the page heading and `#add-employee-btn`.

## Acceptance checklist

- [x] Modal contains First Name, Last Name, Email and Department fields.
- [x] Modal uses the shared styles and has accessible labels and close controls.
- [x] Each staff row has a Deactivate control associated with that staff member's ID.
- [x] Modal markup hooks match the current JavaScript hooks.
- [x] The Staff Directory page includes the modal partial.

## QA notes

- The integrated page includes the modal partial and script. Browser checks confirmed all four fields, open/close controls, and responsive modal layout.
- The local fix listens for completion of the asynchronous roster render before adding row controls. Browser testing found one control per row with a matching row ID; inactive rows show a disabled Inactive control.

## Test History

| Date | Build / runtime | Result |
|---|---|---|
| Baseline QA (see [parent history](README.md#test-history); sign-off date pending) | Team 1 `4d799f2`; PHP 8.0.30 | Static inspection found the modal partial is not included and the row actions cell is empty. Failed. |
| 2026-12-03 | Local Apache PHP 8.6.0 | Environment smoke check passed; this markup subtask was not retested. |
| 2026-12-04 | Team 1 `8daf24a`; Apache PHP 8.6.0; browser | Modal fields and close controls were present and usable at desktop and 360px; table rows had empty Actions cells and zero Deactivate buttons. | Modal markup passed; row action markup failed. |
| 2026-12-04 | Team 1 `49fa490` plus uncommitted local fixes; XAMPP browser | Loaded the live roster and compared each row's `data-staff-id` with its action control; checked active and inactive row controls. | Each rendered row had one matching control; inactive controls were disabled. Markup/action-control criterion passes locally. |

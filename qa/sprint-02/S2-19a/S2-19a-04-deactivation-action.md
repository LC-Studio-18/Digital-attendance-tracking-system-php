# S2-19a-04 - Deactivation action

- Parent ticket: [S2-19a](README.md)
- Owner: Anela
- Tested build: Team 1 `49fa490` plus uncommitted local fixes
- Status: Partial - row controls and cancellation work; live UI confirmation/deactivation was not conclusively verified.

## Scope

Ask for confirmation, POST the selected staff ID, and update the existing row to Inactive after success. Cancellation must send no request.

## Acceptance checklist

- [x] Each row exposes a Deactivate button with the correct staff ID after the roster renders.
- [x] Cancel leaves the row unchanged and sends no request.
- [x] Confirm sends exactly one request for the selected staff member in the controlled browser-response test.
- [ ] A live UI deactivation leaves the selected row visible as Inactive; direct API cleanup does not by itself pass this criterion.
- [ ] UI failures show an error and do not mark the row inactive.

## QA notes

- The local fix dispatches a roster-rendered event and creates one action per populated row. Inactive rows render a disabled `Inactive` control.
- Browser testing confirmed that Cancel leaves the row unchanged and sends zero deactivation requests. A controlled successful response produced exactly one UI POST and rendered the row as Inactive; the endpoint response and refreshed roster were intercepted for this UI-state test.
- One additional synthetic account was created through the live UI. The real confirmation automation timed out, so the live `frontend/api/deactivate_staff.php` route was used as safety cleanup; it returned HTTP 200 and the record remained Inactive after reload. The account was not deleted.
- Deactivation error feedback through the UI and a fully live UI-confirmation-to-database flow remain unverified. No credentials or temporary passwords are recorded.

## Test History

| Date | Build / runtime | Result |
|---|---|---|
| Baseline QA (see [parent history](README.md#test-history); sign-off date pending) | Team 1 `4d799f2`; PHP 8.0.30 | Static inspection found no row action button, mismatched selectors and no successful row update. Confirm/cancel flow could not run. Failed. |
| 2026-12-03 | Local Apache PHP 8.6.0 | Environment smoke check passed; deactivation UI was not retested. |
| 2026-12-04 | Team 1 `8daf24a`; Apache PHP 8.6.0; browser | Checked populated Actions cells and attempted UI deactivation; no buttons were present. Direct API cleanup for the synthetic account returned HTTP 200; record remained visible as Inactive after reload. | UI flow failed; direct API cleanup does not satisfy the UI acceptance criteria. |
| 2026-12-04 | Team 1 `49fa490` plus uncommitted local fixes; XAMPP Apache/PHP 8.6.0; browser | Verified row controls and inactive state after asynchronous render; cancelled a deactivation; ran a controlled successful-response UI test; created one synthetic account through the live UI and used the live alias for safety cleanup. | Controls and cancel pass. The controlled response showed one POST and an Inactive row. Live cleanup returned HTTP 200 and the row remained Inactive. Browser automation timed out during the real confirm flow, so live UI deactivation and UI failure handling remain partial/not run. |

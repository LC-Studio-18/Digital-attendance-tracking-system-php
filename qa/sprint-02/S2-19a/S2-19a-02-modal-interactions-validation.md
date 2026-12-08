# S2-19a-02 - Modal interactions and validation

- Parent ticket: [S2-19a](README.md)
- Owner: Anela
- Tested build: Team 1 `8daf24a`
- Status: Passed - the integrated Add Employee trigger, dismiss controls and email validation work.

## Scope

Wire the S2-19c `#add-employee-btn` to open and close the modal; validate that email is present and contains `@`.

## Acceptance checklist

- [x] Add Employee opens the modal and focuses the first input.
- [x] Close, Cancel and Escape dismiss it without submitting. Backdrop dismissal was not separately retested.
- [x] Empty email and email without `@` prevent submission and show useful feedback.
- [x] Valid email is allowed to proceed to submission.

## QA results

- On the integrated page, `#add-employee-btn` opened the modal with First Name focused. The close icon, Cancel and Escape each closed it.
- Empty and malformed email values showed inline field errors and sent zero create requests.
- A valid email was permitted to reach the live submit path; see [S2-19a-03](S2-19a-03-create-submit-feedback.md).

## Retest

The selectors and hidden-state behavior work on the integrated page at `8daf24a`. Backdrop dismissal was not separately exercised.

## Test History

| Date | Build / runtime | Result |
|---|---|---|
| Baseline QA (see [parent history](README.md#test-history); sign-off date pending) | Team 1 `4d799f2`; PHP 8.0.30 | Isolated mock-host click left the modal hidden; email validation remained untested because the modal did not open. Failed. |
| 2026-12-03 | Local Apache PHP 8.6.0 | Environment smoke check passed; this interaction subtask was not retested. |
| 2026-12-04 | Team 1 `8daf24a`; Apache PHP 8.6.0; browser | Open, focus, close icon, Cancel, Escape, empty email and malformed email checked on the integrated page. | Passed. No create request was sent for either invalid email. Backdrop was not separately tested. |

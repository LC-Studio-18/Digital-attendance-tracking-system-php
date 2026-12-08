# S2-19b-03 - Password rules and inactive accounts

- Parent ticket: [S2-19b](README.md)
- Owner: Lisekho
- Tested build: Team 1 `49fa490` plus uncommitted local fixes
- Status: Partial - the shared validator exists and is used by create/reset; end-to-end reset remains unverified.

## Scope

Use the shared password-validation function for account creation and reset, and ensure inactive accounts cannot log in or complete password reset.

## Acceptance checklist

- [x] One reusable password validator exists under `backend/includes/`.
- [x] Create and reset flows apply the same rules.
- [ ] New active accounts can use the agreed reset flow.
- [ ] Inactive accounts cannot log in or reset their password.
- [ ] Public reset responses do not reveal account activity or sensitive details.

## QA notes

- Current source defines `validatePassword()` in `backend/includes/functions.php`; both staff creation and reset completion call it.
- Account creation generates a random temporary password rather than accepting a new password from the form.
- On Apache/PHP 8.6, inactive and unknown-account login attempts both returned the same generic login failure redirect.
- Reset completion uses the shared validator, but token issuance/completion has not been exercised end to end; earlier QA found the Composer autoloader and reset-token prerequisites unavailable.
- Inactive and synthetic-unknown reset requests returned the same generic redirect. Both short-circuit before account lookup because the Composer autoloader is unavailable; this is not counted as a functional reset pass.
- Direct create testing confirmed generated password hashing; source now calls the same validator used by reset completion.
- Boundary-case equivalence and the agreed reset workflow still need dynamic validation before this subtask can be approved.

## Test History

| Date | Build / runtime | Result |
|---|---|---|
| Previous QA baseline (exact date not recorded; see [parent history](README.md#test-history)) | Team 1 `4d799f2`; PHP 8.0.30 | Static inspection found no shared validator; inactive-account login was rejected generically. Password-reset behavior remains untested and the contract unresolved. |
| 2026-12-03 | Team 1 `4d799f2`; PHP 8.6.0 / MySQL | Retested inactive-account login through the application controller; linted login/create/reset files; checked password-validator search and reset prerequisites. | Inactive login rejection passed with the generic failure. Shared validator remains missing. Reset flow is blocked by missing Composer autoload and the absent QA `password_reset_tokens` table; no reset tokens or email were created. |
| 2026-12-04 | Team 1 `4d799f2`; local Apache PHP 8.6.0 | Compared inactive and unknown-account login redirects and reset-request redirects; inspected create/reset password validation and checked Composer autoload availability. | Login generic failure and matching reset redirects passed. Reset redirects are not an end-to-end reset pass because `vendor/autoload.php` is still missing. Shared validator remains absent; subtask is not approved. |
| 2026-12-04 | Team 1 `49fa490` plus uncommitted local fixes; source review | Checked validator call sites in create and reset handlers; no reset-token issuance/completion flow was run during this frontend integration retest. | Shared validator is present and used by both handlers. End-to-end reset and password-boundary cases remain unverified; status remains Partial. |

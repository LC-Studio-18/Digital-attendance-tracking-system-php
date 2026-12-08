# S2-19b-01 - Create staff API

- Parent ticket: [S2-19b](README.md)
- Owner: Lisekho
- Tested build: Team 1 `49fa490` plus uncommitted local fixes
- Status: Partial - frontend alias and live UI create now pass; remaining password-storage/log audits and reset-flow criteria are not fully retested.

## Scope

Create a POST-only admin endpoint that validates staff fields, generates a secure temporary password, stores only its hash, and returns the plaintext once in a no-cache success response.

## Acceptance checklist

- [ ] Guest and non-admin requests are denied with the agreed JSON status; guest-status agreement remains unresolved.
- [x] Required fields and email are validated; malformed and duplicate email return 400.
- [x] New records use the `staff` table, role `staff`, and `is_active = 1`.
- [x] Employee number is generated when omitted.
- [x] Source uses secure random generation and `password_hash()`; prior direct-route QA verified the returned password against the stored hash.
- [x] Success response includes the temporary password once and has no-cache headers.
- [x] Department is accepted and persisted.

## QA notes

- Guest and staff POSTs returned HTTP 403 JSON. An authenticated admin GET returned HTTP 405 with `Allow: POST`.
- A valid authenticated POST to the direct backend route returned HTTP 200 JSON. A generated employee number was returned, the created row had role `staff` and `is_active = 1`, and the one-time password verified against the stored `password_hash()`.
- The success response carried a no-cache header. Repeating the same email returned HTTP 400. Missing required fields and a JSON list body each returned HTTP 400.
- The local fix adds `frontend/api/create_staff.php` as a thin alias to the existing protected backend handler; the UI now posts live JSON with `X-CSRF-TOKEN`.
- A live UI create returned HTTP 200; the refreshed row showed role `staff`, active status, generated employee number and the submitted Department. Duplicate email returned HTTP 400; malformed email and unsupported role returned HTTP 400 in route checks.
- Previous direct-route QA verified `password_verify()` against the stored hash and no-cache behavior. This pass did not repeat hash, log, or persistent-storage audits.
- The synthetic account created through the UI was deactivated through the live alias for safety cleanup and remains Inactive. No plaintext password was recorded.

## Test History

| Date | Build / runtime | Result |
|---|---|---|
| Previous QA baseline (exact date not recorded; see [parent history](README.md#test-history)) | Team 1 `4d799f2`; PHP 8.0.30 | Authorization and syntax checks passed; authenticated create hit `array_is_list()` fatal error. Role and Department contract gaps were also found. Create success cases remain blocked. |
| 2026-12-03 | Local Apache PHP 8.6.0 | Environment smoke check passed; create endpoint cases were not rerun. |
| 2026-12-04 | Team 1 `4d799f2`; local Apache PHP 8.6.0 / MySQL | Valid create returned HTTP 200; stored hash verified; no-cache header present; duplicate returned 400; missing fields and list body returned 400. Requested frontend route returned 404. | Partial: functional direct-backend create passes; role restriction, Department persistence and frontend route/integration remain unresolved. |
| 2026-12-04 | Team 1 `49fa490` plus uncommitted local fixes; XAMPP Apache/PHP 8.6.0; browser/API | Created a synthetic account through the live UI alias; checked CSRF, HTTP 200, refreshed Department/status, duplicate/malformed inputs and API safety cleanup. | Frontend alias, live create, role, employee number, Department, duplicate/malformed validation and cleanup pass. Password hash/log audits were not repeated; anonymous status agreement and reset-flow acceptance remain open. |

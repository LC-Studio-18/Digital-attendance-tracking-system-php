# S2-19b-04 - Endpoint tests and integration

- Parent ticket: [S2-19b](README.md)
- Owners: Lisekho, Caleb, Team 1 QA
- Tested build: Team 1 `49fa490` plus uncommitted local fixes
- Status: Partial - frontend aliases, live create integration and route guards pass locally; live UI deactivation and reset-flow cases remain incomplete.

## Scope

Verify method handling, JSON shapes, status codes, authorization, CSRF, create/deactivate behavior, and the request contract with S2-19a.

## Acceptance checklist

- [x] Both frontend routes accept POST only and return 405 with `Allow: POST` for other methods after authorization.
- [ ] Guest and non-admin status behavior matches the agreed contract.
- [ ] JSON success/error structures and status codes match the frontend.
- [x] Frontend POST requests include the session's CSRF token.
- [x] Create/deactivate API and database assertions pass for the synthetic QA record; the live UI deactivation click remains unverified.
- [x] The frontend create/deactivate URLs and request fields match the backend handlers.

## QA results

- Direct backend guest and non-admin POSTs returned HTTP 403 JSON. Admin GET to both handlers returned HTTP 405 with `Allow: POST`; POST without CSRF returned HTTP 403.
- On Apache/PHP 8.6.0, valid create returned HTTP 200 JSON, the stored hash verified against the one-time response password, and the response had a no-cache header. Duplicate email, missing input and malformed JSON shape returned HTTP 400.
- Valid deactivation returned HTTP 200 and left the row present with `is_active = 0`; repeat returned 409, unknown ID 404, and invalid ID 400.
- The local fix adds `frontend/api/create_staff.php` and `frontend/api/deactivate_staff.php` aliases to the existing protected backend handlers. `USE_MOCK_API` is false; the live UI create sent one POST with CSRF to the create alias and returned HTTP 200.
- Admin GET to both aliases returned HTTP 405 with `Allow: POST`; create without CSRF returned HTTP 403, malformed/duplicate input returned HTTP 400, and unknown deactivation ID returned HTTP 404.
- A live synthetic create refreshed the roster with Department; the alias successfully deactivated the record for cleanup and it remained Inactive. UI cancel sent no request. Successful UI deactivation state was tested with a controlled browser response; the live confirmation automation timed out.
- Source review confirms create and reset completion share `validatePassword()`. Reset token issuance/completion remains outside this pass and was not verified end to end.
- Retest requests were issued with local `curl.exe`; the database hash and inactive-row checks used read-only queries. No temporary password was written to QA evidence.
- See the parent [S2-19b report](README.md) for full results.

## Test History

| Date | Build / runtime | Result |
|---|---|---|
| Previous QA baseline (exact date not recorded; see [parent history](README.md#test-history)) | Team 1 `4d799f2`; PHP 8.0.30 | Authorization, method, CSRF and syntax checks were run. Authenticated POSTs failed at `array_is_list()`; endpoint success and database mutation cases were not verified. |
| 2026-12-03 | Local Apache PHP 8.6.0 | Environment smoke check passed; endpoint integration cases were not rerun. |
| 2026-12-04 | Team 1 `4d799f2`; local Apache PHP 8.6.0 / MySQL | Retested authorization, method/CSRF, create/deactivate status codes and database state through direct backend routes; checked frontend aliases and current JS configuration. | Backend API tests pass for exercised cases. Frontend integration fails because aliases are 404, mock mode is enabled, and CSRF is not sent. Reset flow remains blocked by missing Composer autoload. |
| 2026-12-04 | Team 1 `49fa490` plus uncommitted local fixes; XAMPP Apache/PHP 8.6.0; browser/API | Exercised both frontend aliases, auth-session redirects, method/CSRF/validation errors, live create and refresh, duplicate handling, UI cancel, and live API cleanup. | Alias/API checks passed for exercised cases; live create and UI cancellation passed. A controlled response verified UI inactive rendering; live UI confirmation and reset-flow completion remain unverified. |

# S2-19b-02 - Deactivate staff API

- Parent ticket: [S2-19b](README.md)
- Owner: Caleb
- Tested build: Team 1 `49fa490` plus uncommitted local fixes
- Status: Passed for the tested API route behavior; full live UI-confirmation flow remains unverified.

## Scope

Create a POST-only admin endpoint that sets the selected staff row's `is_active` value to `0`, without deleting it.

## Acceptance checklist

- [ ] Guest and non-admin requests receive the agreed JSON denial; anonymous status still needs reconciliation.
- [x] Invalid IDs return 400; unknown IDs return 404.
- [x] An authorized request updates only the selected row to `is_active = 0`.
- [x] No row is deleted; repeat deactivation returns 409.
- [x] Self-deactivation is prevented.

## QA notes

- Guest and non-admin POSTs returned HTTP 403 JSON. Authenticated admin GET returned HTTP 405 with `Allow: POST`.
- Source uses a prepared `UPDATE`, preserves the row, checks for missing/already-inactive records, and rejects self-deactivation.
- A valid admin POST with CSRF returned HTTP 200; database verification confirmed the target row remained and `is_active` became `0`. Repeat deactivation returned HTTP 409, unknown ID returned HTTP 404, and invalid ID returned HTTP 400.
- The synthetic QA row used for this test remains inactive. No row was deleted.
- The local fix adds `frontend/api/deactivate_staff.php` as a thin alias to the protected backend handler. Admin GET returns HTTP 405 with `Allow: POST`; missing CSRF returns HTTP 403 and an unknown ID returns HTTP 404.
- The synthetic account created through the live UI was deactivated through this alias; it returned HTTP 200 and the row remained Inactive after reload. It was not deleted.
- A controlled browser response verified that the UI sends one request and renders an Inactive row, but the live browser confirmation flow timed out; do not treat that simulation as a live UI pass.

## Test History

| Date | Build / runtime | Result |
|---|---|---|
| Previous QA baseline (exact date not recorded; see [parent history](README.md#test-history)) | Team 1 `4d799f2`; PHP 8.0.30 | Guest denial, admin GET 405 and syntax checks passed; authenticated POST hit `array_is_list()` fatal error. Update and database-state cases remain blocked. |
| 2026-12-03 | Local Apache PHP 8.6.0 | App-configured MySQL connection and all 11 read-only connectivity/schema checks passed; deactivation endpoint cases were not rerun. |
| 2026-12-04 | Team 1 `4d799f2`; local Apache PHP 8.6.0 / MySQL | Guest/staff denials, admin GET, valid deactivate, repeat, unknown/invalid IDs, and row retention/state were retested. | Passed for direct backend route behavior; frontend alias is still missing. |
| 2026-12-04 | Team 1 `49fa490` plus uncommitted local fixes; XAMPP Apache/PHP 8.6.0; browser/API | Checked the new frontend alias, method/CSRF/unknown-ID responses, live synthetic-record cleanup and row retention. | Alias behavior passed for exercised API cases; live deactivation returned HTTP 200 and row remained Inactive. Full UI confirmation remains unverified. |

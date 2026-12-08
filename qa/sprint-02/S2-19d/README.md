# S2-19d - Admin Staff-List Endpoint

## Ticket Information
- Team: 1
- Sprint: 2
- QA tester: Team 1 QA
- Ticket link:
- Assigned developer(s): Avela
- Feature branch: Feature branch off `backend1` (name to be recorded)
- Build / commit SHA: Team 1 `49fa490` plus an uncommitted local working-tree patch (not pushed)
- QA status: Partial - access, method, response contract, migration and live Department value pass locally; varied-name ordering and dynamic database-failure behavior remain unverified

## Requirements
- User story and context: As an admin, I want a complete list of active and inactive staff, so I can view their identifying details, role and account status.
- Create `backend/api/admin/staff-list.php`, protected by the reusable S2-06 admin-only check.
- Accept GET only and return JSON for success and errors. The contract is consumed by S2-19c.
- Query with PDO prepared statements and exclude password hashes from the response.
- A database error must not expose SQL, credentials, stack traces or server details.
- Out of scope: Staff Directory page, creation/deactivation, search, filtering and pagination.

## JSON Contract

### Request
`GET /backend/api/admin/staff-list.php`

### Success (200)

```json
{
  "status": "success",
  "data": {
    "count": 1,
    "staff": [
      {
        "id": 42,
        "employee_id": "EMP-0042",
        "first_name": "Test",
        "last_name": "User",
        "email": "test.user@example.test",
        "department": "Operations",
        "role": "staff",
        "status": "Active"
      }
    ]
  }
}
```

Staff entries must include `id`, `employee_id`, `first_name`, `last_name`, `email`, `department`, `role` and `status`. `role` is `staff`, `manager` or `admin`; `status` is `Active` or `Inactive`. Include active and inactive accounts, ordered active first, then by last name and first name. `data.count` equals the number of returned entries.

### Errors

| HTTP status | Condition | Response contract |
|---|---|---|
| 401 | Guest / not logged in | Existing shared guard response: JSON `error` and `message` fields |
| 403 | Logged in but not an admin | Existing shared guard response: JSON `error` and `message` fields |
| 405 | Method other than GET | JSON error response |
| 500 | Database/server failure | `status: "error"` with a code and generic message: `Unable to load the staff list right now.` |

The shared guard currently uses a different response shape from the endpoint's standard `status`/`code`/`message` error envelope. S2-19c must treat any non-200 response as an error and display the available message; do not silently assume guard errors have the endpoint envelope.

## Acceptance Criteria
- [x] GET as an admin returns HTTP 200 with valid JSON and the documented success shape.
- [x] Response includes every active and inactive staff record with the documented fields and no password hash or other secret.
- [x] Staff records are ordered active first, then last name and first name; count matches the returned list length.
- [x] Guest receives 401 JSON and authenticated non-admin receives 403 JSON using shared-guard behavior.
- [x] Any method other than GET receives HTTP 405 JSON.
- [ ] Database failure returns HTTP 500 JSON with the generic message and no implementation/server details. Source matches the contract; runtime failure path remains untested.
- [x] Query uses PDO prepared statements and maps `staff_id` to `id`, `employee_number` to `employee_id`, and `is_active` to `status`.
- [x] Department migration is included and documented; it was applied to the local QA database and the endpoint returned the stored department value.
- [x] Endpoint contract and error behavior are documented for the S2-19c frontend.

## Definition of Done
- [x] Endpoint is integrated in the local Team 1 build and schema migration is applied in the local QA database.
- [ ] All endpoint test cases pass; varied-name ordering and database-failure runtime evidence remain outstanding.
- [x] JSON contract is used by S2-19c mocks and live fetch.
- [ ] The fourth subtask is confirmed as QA verification/approval (or corrected if the team assigns another scope).

## Dependencies
- S2-03 `staff` schema; the patch adds `department` to `database/schema.sql` and provides `database/migrations/20261203_add_staff_department.sql`. Apply the migration once per local database and verify the upgraded schema before QA.
- S2-05 login/session behavior and S2-06 reusable admin-only check.
- `team1-restructure-fix.patch` is a prerequisite for `s2-19d-staff-list.patch`.
- S2-19c frontend uses this endpoint and contract. The S2-19a/b create and deactivate work also depends on the Department schema addition.

## Subtasks

| ID | Description | Owner | QA status |
|---|---|---|---|
| S2-19d-01 | Build admin-protected GET roster query using PDO prepared statements | Avela | Passed for access and query execution |
| S2-19d-02 | Format success JSON, field mappings, status values and ordering; exclude password hashes | Avela | Passed locally; varied-name ordering fixture remains untested |
| S2-19d-03 | Return JSON method/server errors and document the frontend contract | Avela | Partial - method and generic DB-error response are verified in source; DB failure was not induced |
| S2-19d-04 | QA test endpoint, migration, access matrix and response contract; record approval | Team 1 QA | Partial - awaiting varied-name ordering and database-failure tests |

## Test Cases

| Test ID | Scenario / steps | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | GET endpoint as a guest | HTTP 401 JSON from shared guard; response exposes no roster data | Returned HTTP 401 JSON `{"error":"Unauthenticated","message":"Please log in to access this resource."}`. | Passed | Live request on 2026-12-04 |
| TC-02 | GET endpoint as an authenticated staff/non-admin user | HTTP 403 JSON from shared guard; response exposes no roster data | Returned HTTP 403 JSON with the shared guard's generic forbidden message; no roster data was returned. | Passed | Live request on 2026-12-04 |
| TC-03 | GET endpoint as an admin with active and inactive fixture staff | HTTP 200 JSON with `status: success`, `data.count` and `data.staff`; both active and inactive staff are included | Latest live GET returned HTTP 200 with the documented nested `data.count`/`data.staff` response and both active and inactive records. | Passed | Includes the retained inactive synthetic S2-19b record |
| TC-04 | Verify each returned record and compare the fixture to the response | Required keys and mappings are correct; role/status values are valid; count equals array size; no `password_hash` or other secret appears | Latest response contained the documented fields and valid role/status values; `data.count` matched the returned list, no password hash was exposed, and the Department value was returned for the newly created synthetic row. Older fixture rows may still have null Department. | Passed | |
| TC-05 | Seed multiple active and inactive names with varying last/first names and request the list | All active entries appear before inactive entries; within each group order is last name then first name | Latest live response ordering matched the contract for the returned records, and endpoint SQL orders by active status, last name, then first name. A deliberately varied-name fixture was not seeded. | Partial | Verify with a varied-name fixture |
| TC-06 | Send POST to the endpoint | HTTP 405 JSON response; no data is modified | Admin POST returned HTTP 405 JSON with `Allow: GET`; no data was modified. | Passed | Live request on 2026-12-04 |
| TC-07 | Stop or misconfigure the test database, then GET as admin | HTTP 500 JSON includes the generic message `Unable to load the staff list right now.`; SQL, credentials, stack trace and server details are absent | Database failure was not dynamically tested to avoid disrupting the QA database. Source catches PDO failures, logs technical details server-side only, and returns the required generic JSON message. | Partial | Induce a controlled database failure in an isolated test database |
| TC-08 | Apply the Department migration to a test database, then GET a staff row with a department | Migration succeeds; endpoint returns the correct `department` value and remains compatible with existing staff records | The local Department migration was applied to the configured QA database; the live-created synthetic record was returned with its stored Department value. Existing legacy rows without a department remain null. | Passed | Migration: `database/migrations/20261203_add_staff_department.sql` |
| TC-09 | Compare the response against the S2-19c mock/API contract | Field names, types, status values, ordering and error message handling match the documented contract; frontend handles guard error shape | The live endpoint and S2-19c frontend/mock use the nested `data.count`/`data.staff` contract. The frontend handles non-200 guard responses; exact varied-name ordering fixture and dynamic database-error behavior remain open. | Passed | See TC-05 and TC-07 for remaining runtime checks |

## Test History

| Date | Build / runtime | Test activity | Outcome |
|---|---|---|---|
| 2026-12-04 | Team 1 `4d799f2`; local Apache/PHP 8.6.0 / MySQL | Retested guest, staff and admin GET access, method rejection, live JSON rendering, current Department schema and the frontend's live-fetch behavior. | Guest 401, staff 403, admin GET 200 and POST 405 passed. JSON-shape, Department migration, order and DB-error contract gaps remain. Requests used this machine's configured project mount; host and mount prefix are environment-specific. |
| 2026-12-04 | Team 1 `49fa490` plus uncommitted local patch; XAMPP Apache/PHP 8.6.0 / MySQL | Retested the latest admin roster response and frontend contract; confirmed Department migration/field, current record order, guard responses and method rejection. Reviewed PDO failure handling in source; did not induce a database failure or seed a varied-name fixture. | Nested response shape, count, field mapping, secret exclusion, Department value and source ordering now match the contract. Database-error runtime and varied-name fixture remain unverified; QA approval remains pending. |

## Linked Bugs
- No current response-shape, Department migration, ordering-implementation or generic-error-message mismatch was found in the latest local build.
- Runtime behavior under database connection/query failure has not been exercised; current source returns the required generic JSON error and logs technical details server-side only.
- A deliberately varied-name fixture was not seeded to independently verify sorting beyond the returned records and source query.

## Testing Summary
- Total: 9
- Passed: 7
- Failed: 0
- Partial: 2
- Blocked: 0
- Not Run: 0

## QA Sign-off
- Status: Pending - local endpoint contract and migration checks pass; varied-name ordering and dynamic database-failure tests remain
- Tested version: Team 1 `49fa490` plus uncommitted local patch; XAMPP Apache/PHP 8.6.0 / MySQL
- QA tester: Team 1 QA
- Date: 2026-12-04
- Notes: Guest/staff/admin access, method rejection, live nested response, Department persistence and the frontend contract pass locally. The database-failure response is correct by source inspection but remains untested at runtime; a deliberately varied-name ordering fixture is also outstanding. Local changes are uncommitted and unpushed.

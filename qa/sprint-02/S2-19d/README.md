# S2-19d - Admin Staff-List Endpoint

## Ticket Information
- Team: 1
- Sprint: 2
- QA tester: Team 1 QA
- Ticket link:
- Assigned developer(s): Avela
- Feature branch: Feature branch off `backend1` (name to be recorded)
- Build / commit SHA: Patch `s2-19d-staff-list.patch`, applies on top of `team1-restructure-fix.patch`; merged build not yet QA-tested
- QA status: Not Run by Team 1 QA - developer reports local tests passed; QA retest and patch integration are pending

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
- [ ] GET as an admin returns HTTP 200 with valid JSON and the documented success shape.
- [ ] Response includes every active and inactive staff record with the documented fields and no password hash or other secret.
- [ ] Staff records are ordered active first, then last name and first name; count matches the returned list length.
- [ ] Guest receives 401 JSON and authenticated non-admin receives 403 JSON using shared-guard behavior.
- [ ] Any method other than GET receives HTTP 405 JSON.
- [ ] Database failure returns HTTP 500 JSON with the generic message and no implementation/server details.
- [ ] Query uses PDO prepared statements and maps `staff_id` to `id`, `employee_number` to `employee_id`, and `is_active` to `status`.
- [ ] Department migration is included and documented; QA database can apply it once and the endpoint returns the department value.
- [ ] Endpoint contract and error behavior are documented for the S2-19c frontend.

## Definition of Done
- [ ] Endpoint is integrated on the required base patch and schema migration is safely applied in the QA database.
- [ ] All endpoint test cases pass; request, response and database evidence is recorded.
- [ ] JSON contract is used by S2-19c mocks and live fetch.
- [ ] The fourth subtask is confirmed as QA verification/approval (or corrected if the team assigns another scope).

## Dependencies
- S2-03 `staff` schema; patch adds `department` to `backend/database/schema.sql` and provides `backend/database/migrations/001-add-staff-department.sql`. Apply the migration once per local database and verify the upgraded schema before QA.
- S2-05 login/session behavior and S2-06 reusable admin-only check.
- `team1-restructure-fix.patch` is a prerequisite for `s2-19d-staff-list.patch`.
- S2-19c frontend uses this endpoint and contract. The S2-19a/b create and deactivate work also depends on the Department schema addition.

## Subtasks

| ID | Description | Owner | QA status |
|---|---|---|---|
| S2-19d-01 | Build admin-protected GET roster query using PDO prepared statements | Avela | Developer reports local test; QA Not Run |
| S2-19d-02 | Format success JSON, field mappings, status values and ordering; exclude password hashes | Avela | Developer reports local test; QA Not Run |
| S2-19d-03 | Return JSON method/server errors and document the frontend contract | Avela | Developer reports local test; QA Not Run |
| S2-19d-04 | QA test endpoint, migration, access matrix and response contract; record approval | Team 1 QA | Not Run |

## Test Cases

| Test ID | Scenario / steps | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | GET endpoint as a guest | HTTP 401 JSON from shared guard; response exposes no roster data | Not run by Team 1 QA; developer reports local test passed | Not Run | Record actual shared-guard shape |
| TC-02 | GET endpoint as an authenticated staff/non-admin user | HTTP 403 JSON from shared guard; response exposes no roster data | Not run by Team 1 QA; developer reports local test passed | Not Run | |
| TC-03 | GET endpoint as an admin with active and inactive fixture staff | HTTP 200 JSON with `status: success`, `data.count` and `data.staff`; both active and inactive staff are included | Not run by Team 1 QA; developer reports local test passed | Not Run | |
| TC-04 | Verify each returned record and compare the fixture to the response | Required keys and mappings are correct; role/status values are valid; count equals array size; no `password_hash` or other secret appears | Not run by Team 1 QA; developer reports local test passed for no password fields | Not Run | |
| TC-05 | Seed multiple active and inactive names with varying last/first names and request the list | All active entries appear before inactive entries; within each group order is last name then first name | Not run by Team 1 QA; developer reports local test passed | Not Run | |
| TC-06 | Send POST to the endpoint | HTTP 405 JSON response; no data is modified | Not run by Team 1 QA; developer reports local test passed | Not Run | |
| TC-07 | Stop or misconfigure the test database, then GET as admin | HTTP 500 JSON includes the generic message `Unable to load the staff list right now.`; SQL, credentials, stack trace and server details are absent | Not run by Team 1 QA; developer reports local test passed | Not Run | Test in isolated local environment only |
| TC-08 | Apply the Department migration to a test database, then GET a staff row with a department | Migration succeeds; endpoint returns the correct `department` value and remains compatible with existing staff records | Not run | Not Run | Apply once; record pre/post schema and migration result |
| TC-09 | Compare the response against the S2-19c mock/API contract | Field names, types, status values, ordering and error message handling match the documented contract; frontend handles guard error shape | Not run | Not Run | Verify with Rushin during integration |

## Linked Bugs
None recorded.

## Testing Summary
- Total: 9
- Passed: 0
- Failed: 0
- Blocked: 0
- Not Run: 9

## QA Sign-off
- Status: Pending - developer reports are not a substitute for Team 1 QA retest
- Tested version: None by Team 1 QA
- QA tester: Team 1 QA
- Date: Pending
- Notes: Developer reports local passes for guest 401, staff 403, admin 200/order, password-field exclusion, POST 405 and generic JSON 500. Patch application, migration and all behaviors remain to be independently verified by QA.

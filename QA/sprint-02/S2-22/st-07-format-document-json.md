# S2-22 — ST-07: Format and Document JSON

## 1. Information

| Property | Details |
|---|---|
| Project | Digital Attendance Tracking System |
| Team | Team 3 |
| Sprint | Sprint 2 |
| Ticket | S2-22 — Employee dashboard endpoints |
| Subtask | ST-07 — Format and document JSON |
| QA | Aviv Arendse |
| Assessment date | 2026-12-05 |
| Branch | QA3 |
| Assessment baseline | 801445ca510cc2e72ee9ef35dfb26777c476757c |
| Final status | Fail |

## 2. Objective

Verify that the employee dashboard endpoint returns consistently
structured JSON responses and that its API documentation accurately
describes the implemented contract for frontend consumption.

## 3. Acceptance Criteria

- [x] Successful responses contain the documented core fields,
      based on historical HTTP evidence and source review.
- [x] Tested error scenarios return structured JSON responses,
      based on historical evidence.
- [ ] The documented endpoint matches the implemented endpoint.
- [ ] The documentation describes all implemented response fields.
- [ ] Documented error messages match the implementation.
- [ ] The API contract has been shared and agreed with frontend
      developers.

Unchecked criteria represent failed or unverified requirements.

## 4. Environment

| Property | Details |
|---|---|
| Environment | Local development |
| Backend | PHP 8.6.0 |
| Database | MySQL 8.0.46 |
| Timezone | Africa/Johannesburg (SAST) |
| Local endpoint | http://127.0.0.1:8080/backend/api/employee/dashboard.php |
| Testing approach | Static review and historical evidence reuse |

No fresh HTTP requests or database modifications were performed
during the ST-07 assessment.

## 5. Implementation and Supporting Files

- `backend/api/employee/dashboard.php`
- `backend/docs/api-dashboard.md`
- `backend/includes/dashboard-queries.php`
- `backend/config/database.php`
- `tests/dashboard-live-test.php`
- `tests/dashboard-queries-test.php`
- `tests/dashboard-security-test.md`

## 6. Testing Approach

The original proposed scope contained 16 test cases.

Due to project time constraints and substantial existing coverage
from other S2-22 subtasks, QA consolidated these into five formal
test cases.

Evidence was obtained through:

- Current endpoint source-code inspection.
- API documentation inspection.
- Developer test coverage inspection.
- PHP syntax validation.
- Reuse of historical S2-22 HTTP and query-level evidence.

Historical evidence is not presented as a fresh regression run.

## 7. Formal Test Cases

| ID | Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-01 | JSON response structure and data types | Documented core fields and appropriate JSON value types | Historical responses and current source support the expected core structure | Pass |
| TC-02 | JSON error responses | Tested error scenarios return appropriate HTTP codes and structured JSON errors | Historical 401, 405 and corrected 500 responses satisfy the tested scenarios | Pass |
| TC-03 | Documented endpoint accuracy | Documentation identifies the implemented endpoint | Documentation references the old endpoint | Fail |
| TC-04 | Documentation completeness and accuracy | All implemented fields and error messages are accurately documented | Missing fields, obsolete stub instructions and incorrect 500 message | Fail |
| TC-05 | Frontend contract agreement | Evidence of frontend agreement with the current API contract | Agreement has not been verified | Blocked |

TC-01 and TC-02 are scoped historical passes. Independent JSON
parser validation and fresh authenticated regression remain
outstanding.

## 8. Detailed Test Execution

### TC-01 — JSON response structure and data types

**Evidence sources:**

- ST-01 historical authenticated HTTP responses.
- ST-03 hours query results.
- ST-04 recent attendance query results.
- ST-06 corrected flag verification.
- Current endpoint source code, lines 152–182.

The implementation constructs a response containing:

- Employee name.
- Current attendance status.
- Today's and weekly hours.
- Monthly days present.
- Attendance rate.
- Weekly chart data.
- Recent attendance records.
- Response generation timestamp.

The endpoint explicitly casts hours to numeric values and
corrected flags to booleans.

Open attendance records return null for clock-out and per-record
hours.

Historical HTTP responses support the expected core response
structure.

**Limitation:** No fresh authenticated HTTP response was captured
or independently parsed during ST-07.

**Result: Pass — scoped historical evidence.**

### TC-02 — JSON error responses

Previously observed responses include:

| Scenario | HTTP Status | Response |
|---|---|---|
| Unauthenticated GET | 401 | `{"error":"Not authenticated"}` |
| Unsupported POST | 405 | `{"error":"Method not allowed"}` |
| Controlled database connection failure after fix | 500 | `{"error":"Something went wrong. Please try again."}` |

The current endpoint declares:

`Content-Type: application/json; charset=utf-8`

The response helper uses `json_encode()` to serialize payloads.

The corrected database failure response was previously verified
under BUG-S2-22-01.

**Limitations:**

- JSON validity was assessed through historical visual inspection.
- Independent parser validation remains outstanding.
- Existing malformed-session defects remain open.
- This result does not establish that every invalid session
  receives HTTP 401.

**Result: Pass — scoped historical evidence.**

### TC-03 — Documented endpoint accuracy

**Expected:**

The API documentation identifies the current supported endpoint.

**Actual:**

`backend/docs/api-dashboard.md` references:

`GET /api/dashboard`

The implemented and previously tested local endpoint is:

`GET /backend/api/employee/dashboard.php`

The temporary stub examples also reference the old endpoint.

`tests/dashboard-security-test.md` contains the same outdated
endpoint references.

No deployment-specific alias has been verified.

**Result: Fail.**

### TC-04 — Documentation completeness and accuracy

The following implemented field paths are missing from the
API documentation:

| Field | Implemented Type |
|---|---|
| `staff` | Object |
| `staff.first_name` | String under normal staff data |
| `staff.last_name` | String under normal staff data |
| `days_present` | Integer |
| `attendance_rate` | Number |
| `chart` | Object |
| `chart.labels` | Array of strings |
| `chart.hours` | Array of numbers |
| `recent_records[].attendance_status` | String |

The documentation retains temporary stub instructions even
though the real endpoint has replaced the stub.

The documented HTTP 500 message is:

`Something went wrong`

The implemented message is:

`Something went wrong. Please try again.`

The discrepancy is supported by source inspection and historical
database failure retest evidence.

**Result: Fail.**

### TC-05 — Frontend contract agreement

No communication record or explicit frontend approval of the
current complete API contract was available during this assessment.

The existence of API documentation does not establish that the
contract has been agreed.

**Result: Blocked.**

## 9. Linked Bugs

| Bug ID | Description | Status |
|---|---|---|
| BUG-S2-22-01 | Database failure response defect | Open — original correction verified, regression outstanding |
| BUG-S2-22-02 | Invalid numeric session IDs return HTTP 500 instead of 401 | Open |
| BUG-S2-22-03 | Incomplete session validation | Open |
| BUG-S2-22-04 | Employee dashboard API documentation is outdated and incomplete | Proposed Open |

BUG-S2-22-04 groups the related documentation defects into one
report. Its separate bug report is pending at the time of writing.

## 10. Additional Findings

| ID | Finding | Classification |
|---|---|---|
| ST07-F01 | Outdated endpoint URL | Documentation defect |
| ST07-F02 | Obsolete temporary stub documentation | Documentation defect |
| ST07-F03 | Nine undocumented response field paths | Documentation defect |
| ST07-F04 | Incorrect documented HTTP 500 message | Documentation defect |
| ST07-F05 | Unconfirmed attendance calculation rules | Requirements gap |
| ST07-F06 | Frontend contract agreement unverified | Blocker |
| ST07-F07 | Late attendance threshold requires confirmation | Requirements gap |
| ST07-F08 | JSON encoding failure is not explicitly handled | Potential robustness issue |
| ST07-F09 | No automated HTTP JSON contract validation identified in reviewed developer tests | Coverage gap |
| ST07-F10 | Outdated security testing documentation | Documentation defect |

### Attendance calculation rules

The API documentation still identifies the following decisions
as pending:

- Running hours for open attendance.
- Shifts crossing midnight.
- Week start day.

These are existing ST-03 and ST-05 requirements gaps and should
not be registered as duplicate bugs.

### Late attendance threshold

The implementation uses `08:00:00` as the late attendance cutoff.

Source-derived behaviour:

| Clock-in | Attendance Status |
|---|---|
| 07:59:59 | Present |
| 08:00:00 | Present |
| 08:00:01 | Late |

The source comment indicates that team confirmation is required.

No fresh boundary-value tests were executed.

### JSON encoding failure

The response helper does not explicitly check whether
`json_encode()` fails.

A serialization failure could potentially produce an empty body
despite the declared JSON Content-Type.

No runtime occurrence was demonstrated.

### Chart calculation consistency

The potential future-clock-out inconsistency identified in ST-05
remains applicable.

No duplicate finding or new runtime failure is claimed here.

## 11. Developer Test Coverage

| File | Coverage | Limitation |
|---|---|---|
| `tests/dashboard-live-test.php` | Database record ownership and isolation | Does not execute the HTTP endpoint |
| `tests/dashboard-queries-test.php` | Invalid staff IDs and mocked query execution | Does not validate JSON or returned values |
| `tests/dashboard-security-test.md` | Manual security procedures and documented query isolation results | Does not execute HTTP requests or parse JSON |

The developer tests were inspected but not rerun during ST-07.

The reviewed files do not provide automated HTTP JSON contract
validation.

## 12. Evidence Register

| ID | Evidence | Source |
|---|---|---|
| E01 | Clean QA3 baseline and implementation discovery | Batch 16A.1 |
| E02 | API documentation content and history | Batch 16A.2 |
| E03 | Endpoint source and PHP syntax validation | Batch 16A.3 |
| E04 | Developer test source and documentation | Batch 16A.4 |
| E05 | Historical successful HTTP responses | ST-01 |
| E06 | Historical session and error response tests | ST-02 |
| E07 | Historical hours and recent record verification | ST-03 and ST-04 |
| E08 | Historical corrected flag verification | ST-06 |
| E09 | Historical corrected database failure response | BUG-S2-22-01 retest |

### PHP syntax validation

Command:

```bash
php -l backend/api/employee/dashboard.php
```

Observed output:

```text
No syntax errors detected in backend/api/employee/dashboard.php
```

The working tree remained clean throughout the implementation
and documentation review.

## 13. Requirements Traceability

| Requirement | Related Tests | Result |
|---|---|---|
| Structured JSON response | TC-01 | Pass — historical |
| Structured JSON error response | TC-02 | Pass — tested historical scenarios |
| Accurate endpoint documentation | TC-03 | Fail |
| Complete and accurate response contract | TC-04 | Fail |
| Contract shared and agreed with frontend | TC-05 | Blocked |

## 14. Outstanding Testing and Dependencies

- Fresh authenticated HTTP regression.
- Independent JSON parser validation.
- HTTP-level empty attendance response verification.
- Full validation of additional response fields.
- Resolution of existing session validation defects.
- Confirmation of attendance calculation business rules.
- Confirmation of the late attendance threshold.
- Updated API and security testing documentation.
- Frontend agreement with the updated API contract.
- Deployment-specific endpoint verification.

These items were not completed as part of the reduced ST-07 scope.

## 15. Test Metrics

| Metric | Result |
|---|---|
| Total formal test cases | 5 |
| Passed | 2 |
| Failed | 2 |
| Blocked | 1 |
| Not Run | 0 |
| Definitive assessment rate | 80% |
| Assessed test pass rate | 50% |
| Overall test pass rate | 40% |
| Newly proposed bugs | 1 |

The metrics include reused historical evidence and static review.

They do not represent five newly executed runtime tests.

## 16. Overall Assessment

The employee dashboard endpoint implements the documented core
JSON response structure and additional response fields.

Previously tested successful and error responses provide scoped
evidence of structured JSON behaviour.

However, the API documentation is outdated and incomplete.
It does not accurately describe the current endpoint, complete
response structure or implemented HTTP 500 message.

Frontend agreement with the complete contract remains unverified.

These documentation failures prevent ST-07 from passing,
regardless of the outstanding runtime verification.

### Final Subtask Status: Fail

## 17. Notes

The reduced assessment scope was agreed due to project time
constraints and existing evidence from other S2-22 subtasks.

No implementation files or database records were modified.

Only QA may close confirmed bugs after appropriate verification.

ST-07 requires documentation correction and contract confirmation
before final sign-off.
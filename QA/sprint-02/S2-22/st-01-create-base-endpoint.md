# ST-01 - Create base endpoint

## Information

| Field | Details |
|---|---|
| Ticket ID | S2-22 |
| Subtask ID | ST-01 |
| Subtask | Create base endpoint |
| Assigned Developer | Migcobo |
| Related Requirements | AC-01, AC-02, AC-05, AC-06, Definition of Done |
| Historical QA Status | Fail |
| Current QA Status | Blocked |
| Total Test Cases | 5 |
| Passed | 2 |
| Failed | 0 |
| Blocked | 3 |
| Not Run | 0 |
| Confirmed Bugs | 1 |
| Open Bugs | 1 |
| Latest Retest Date | 5 December 2026 |
| Latest Tested Commit | 39817dcbd0fef24026945c35d46eefa3714ba24c |
| Developer Fix Commit | 7dd5c3e6d91d518bc5e1b123771e90658d95b85f |
| Original Defect Correction | Verified |
| Outstanding Regression | Normal authenticated dashboard requests |

The current test metrics reflect the latest regression
assessment. Historical test results remain preserved
in the original execution records.
## Objective

Verify that the employee dashboard backend endpoint provides a functional and accessible API through which authenticated employees can retrieve their personal attendance information.

Testing includes endpoint availability, authenticated employee responses, IN and OUT attendance status retrieval, HTTP request method validation, endpoint relocation verification, database connectivity and error response handling.

The endpoint must return valid JSON responses with appropriate HTTP status codes during successful requests and unsuccessful requests.

Testing also verifies that the endpoint remains operational following the relocation of the original dashboard implementation and the integration of the updated database connection configuration.

Detailed verification of session handling, attendance calculations, recent attendance records, corrected-entry flags, API documentation and employee data isolation is performed under the corresponding S2-22 subtasks.

## Acceptance Criteria

The following checklist represents the latest QA
verification status for this subtask.

- [x] The employee dashboard endpoint is available at its current implementation location.
- [ ] An authenticated employee with an open attendance record receives a successful JSON response containing IN status.
- [ ] An authenticated employee with a completed attendance record receives a successful JSON response containing OUT status.
- [x] Unsupported HTTP request methods are rejected with an appropriate HTTP status code and JSON error response.
- [x] Database connection failures return an appropriate HTTP status code and a valid, safe JSON error response.

The authenticated IN and OUT scenarios passed during
historical testing on 4 December 2026.

Their latest regression verification remains blocked
because the required authenticated testing preconditions
could not be established.

The unchecked criteria represent outstanding regression
verification rather than newly confirmed failures.

## Test Cases

| Test ID | Scenario | Expected Result | Historical Status | Latest Status |
|---|---|---|---|---|
| TC-01 | Verify authenticated employee dashboard response for IN status | HTTP 200 with valid JSON containing the authenticated employee's information and IN status | Pass | Blocked |
| TC-02 | Verify authenticated employee dashboard response for OUT status | HTTP 200 with valid JSON containing the authenticated employee's information and OUT status | Pass | Blocked |
| TC-03 | Verify unsupported HTTP request method handling | HTTP 405 with a valid JSON error response and Allow: GET header | Pass | Pass |
| TC-04 | Verify relocated employee dashboard endpoint accessibility | The relocated endpoint is operational and the obsolete direct endpoint is no longer available | Pass | Blocked |
| TC-05 | Verify database connection failure handling | HTTP 500 with a valid, generic JSON error response that does not expose sensitive database information | Fail | Pass |

### Test Status Interpretation

Historical statuses represent the testing completed
on 3 and 4 December 2026.

Latest statuses represent the regression assessment
completed on 5 December 2026.

TC-01 and TC-02 remain blocked because successful
authenticated dashboard requests could not be executed
against the latest implementation.

TC-04 remains blocked for complete regression verification.
The relocated endpoint returned the expected HTTP 401
response, but authenticated execution and the obsolete
direct endpoint were not independently retested.

TC-05 passed retesting against the corrected shared
database connection implementation.

The historical TC-05 failure remains part of the
original testing record.

Repeated executions and supporting verification points
are not counted as additional formal ST-01 test cases.
## Linked Bugs

| Bug ID | Description | Severity | Related Test Case | Status | Latest Retest |
|---|---|---|---|---|---|
| BUG-S2-22-01 | Employee dashboard returns invalid JSON when the database connection fails | Medium (proposed) | TC-05 | Open | Original defect correction verified; authenticated regression blocked |

### Bug Report

[BUG-S2-22-01 - Employee dashboard returns invalid JSON when the database connection fails](bugs/BUG-S2-22-01.md)

### Related Bugs

| Bug ID | Description | Related Subtask | Status |
|---|---|---|---|
| BUG-S2-03-02 | Database connection failure returns CLI exit code 0 | S2-03 ST-12 | Open |

BUG-S2-03-02 and BUG-S2-22-01 involve the shared database connection implementation.

BUG-S2-03-02 concerns incorrect process exit behaviour when database authentication fails during CLI execution.

BUG-S2-22-01 concerns incorrect HTTP response body formatting when database connectivity fails during employee dashboard API execution.

The defects have different observable outcomes and affect different application consumers.

They are documented separately to ensure that both CLI failure reporting and HTTP API error handling are independently verified after a correction is implemented.

### Related Findings

| Finding ID | Description | Classification |
|---|---|---|
| F-003 | Earlier employee dashboard implementation could not locate its expected local database credentials | Historical environment configuration issue - resolved locally |
| F-004 | Employee dashboard endpoint does not reuse the shared authentication guard | Authentication implementation observation |
| F-005 | Open attendance records continue accumulating hours across calendar days | Business rule clarification required |
| F-007 | Dashboard attendance status logic is not shared with the live IN/OUT status implementation | Implementation consistency observation |
| F-009 | Automatic session expiration behaviour has not been verified | Outstanding authentication verification |
| F-011 | Shared database connection failure handler returns a plain-text response instead of JSON | Confirmed defect |
| F-012 | Shared recent-record query returns numeric running hours for open entries while the endpoint returns null | Implementation and response contract observation |

Finding F-011 has been promoted to confirmed bug BUG-S2-22-01.

The remaining findings are retained for assessment under the relevant S2-22 subtasks.

## Testing History

### 3 December 2026 - Initial Employee Dashboard Backend Testing

| Field | Details |
|---|---|
| Tester | Team 3 QA |
| QA Branch | QA3 |
| Tested Commit | `4d5fc6043a98c879e517517daf6d2d30a66d6a6d` |
| Environment | Personal laptop - local development environment |
| Operating System | Windows |
| Terminal | Git Bash UCRT64 |
| PHP Version | 8.6.0 |
| MySQL Version | 8.0.46 |
| MySQL Host | 127.0.0.1 |
| MySQL Port | 3307 |
| Development Database | attendance_db |
| Application Database Account | attendance_app |
| Original Endpoint | backend/api/dashboard.php |
| Additional Endpoint Present | backend/api/employee/dashboard.php |
| Authentication Method | Controlled local PHP sessions |

Initial testing was performed against the integrated Team 3 implementation available on QA3.

Two employee dashboard endpoint implementations were present in the repository at that stage.

The original backend endpoint was located at:

```text
backend/api/dashboard.php
```

An additional employee dashboard implementation was located at:

```text
backend/api/employee/dashboard.php
```

The original backend endpoint was used as the primary implementation for the initial S2-22 backend assessment.

The shared dashboard query functions were also tested directly against the existing development database.

The initial testing established that:

- The shared dashboard status function returned IN for an employee with an open attendance record.
- The shared dashboard status function returned OUT for an employee with a completed attendance record.
- Unsupported POST requests were rejected.
- The original dashboard endpoint returned a successful authenticated JSON response.
- The additional employee dashboard implementation encountered a local database credentials configuration issue.

The additional implementation was not treated as the primary backend endpoint during the initial testing session.

Subsequent developer changes relocated the intended backend endpoint to the employee API directory.

The relocated endpoint was therefore included in the updated ST-01 regression testing scope.

### 4 December 2026 - Updated Endpoint Regression and Failure Handling Testing

| Field | Details |
|---|---|
| Tester | Team 3 QA |
| QA Branch | QA3 |
| Tested Commit | `1fc51ebab4828da5a98b76aa9615b46a4fa9ef81` |
| Developer Endpoint Revision | `6ef8877c2bd0e5d6c7c3012231dfb3ed3ea2e255` |
| Environment | Personal laptop - local development environment |
| Operating System | Windows |
| Terminal | Git Bash UCRT64 |
| PHP Version | 8.6.0 |
| MySQL Version | 8.0.46 |
| MySQL Host | 127.0.0.1 |
| MySQL Port | 3307 |
| Development Database | attendance_db |
| Application Database Account | attendance_app |
| Normal PHP Server | 127.0.0.1:8080 |
| Isolated Failure Testing Server | 127.0.0.1:8081 |
| Isolated Unavailable Database Port | 3399 |
| Database Session Timezone | +02:00 |
| Application Timezone | Africa/Johannesburg |
| Endpoint | backend/api/employee/dashboard.php |
| Authentication Method | Controlled local PHP sessions |

The updated Team 3 implementation and corrected developer endpoint were integrated into QA3 before regression testing.

The updated endpoint replaced the earlier employee dashboard implementation.

The original dashboard endpoint was removed from its previous location.

The corrected developer endpoint was verified against the integrated QA3 implementation.

The local database credentials configuration was updated to accommodate the revised database connection implementation.

The normal development database remained available throughout testing.

The isolated failure testing environment was created outside the repository and removed after testing.

### 5 December 2026 - Database Failure Correction Retesting

| Field | Details |
|---|---|
| Tester | Team 3 QA |
| QA Branch | QA3 |
| Tested Commit | `39817dcbd0fef24026945c35d46eefa3714ba24c` |
| Developer Fix Commit | `7dd5c3e6d91d518bc5e1b123771e90658d95b85f` |
| Environment | Personal laptop - local development environment |
| Operating System | Windows |
| Terminal | Git Bash UCRT64 |
| PHP Version | 8.6.0 |
| MySQL Version | 8.0.46 |
| Normal PHP Server | 127.0.0.1:8080 |
| Normal MySQL Port | 3307 |
| Isolated PHP Server | 127.0.0.1:8081 |
| Isolated Unavailable Database Port | 3399 |
| Application Timezone | Africa/Johannesburg |
| Related Bug | BUG-S2-22-01 |
| Original Defect Correction | Verified |
| Latest Regression Assessment | Blocked |

#### Developer Correction

The developer updated the shared database connection
implementation to provide appropriate failure responses
for HTTP API consumers and CLI consumers.

The correction was integrated into QA3 before retesting.

The relevant implementation file was:

`backend/config/database.php`

The developer implemented a central database failure
handler rather than allowing database connection
exceptions to propagate to individual application
consumers.

The updated handler records database connection failure
details internally and generates a generic response
appropriate to the execution environment.

For HTTP API requests, the handler returns an HTTP 500
response containing a JSON error object.

For CLI execution, the handler writes a generic error
message to standard error and terminates with exit code 1.

The correction retains direct script termination but
changes the response generation and CLI exit behaviour.

#### Isolated Database Failure Retesting

The original database connection failure scenario was
reproduced against the corrected implementation.

A separate temporary backend copy was created outside
the repository.

Dummy database credentials and an unavailable local
database port were used to reproduce the connection
failure without interrupting the normal development
database.

The isolated endpoint was verified before executing
the authenticated failure request.

A controlled local authenticated session was created
for the isolated test.

The authenticated request returned the following
relevant response information:

```text
HTTP/1.1 500 Internal Server Error
Date: Sat, 05 Dec 2026 17:28:54 GMT
Content-Type: application/json; charset=utf-8

{"error":"Something went wrong. Please try again."}
```

The response body contained a correctly structured
JSON error object rather than the plain-text response
observed during the original failure.

The original defect did not recur.

The response did not expose database credentials,
connection details or internal exception traces.

The isolated PHP server recorded the following
database connection failure:

```text
[Sat Dec  5 19:28:54 2026] Database connection failed: SQLSTATE[HY000] [2002] No connection could be made because the target machine actively refused it
```

The server also recorded the HTTP 500 response for
the employee dashboard GET request.

The observed response body was inspected for valid
JSON structure. An independent automated JSON parser
assertion was not recorded during this retest.

#### Original Failure and Retest Comparison

| Verification | Original Result - 4 December | Retest Result - 5 December |
|---|---|---|
| HTTP status | 500 | 500 |
| Content-Type | application/json; charset=utf-8 | application/json; charset=utf-8 |
| Response body format | Plain text | JSON |
| JSON error property | Missing | Present |
| Error message | A database error occurred. | Something went wrong. Please try again. |
| Sensitive database details exposed | No | No |
| Internal failure logging | Present | Present |
| TC-05 result | Fail | Pass |

The original response formatting defect was corrected
within the tested database connection refusal scenario.

#### Related CLI Failure Verification

The shared database connection correction was also
assessed using the CLI database connectivity script
inside the isolated failure environment.

The following results were observed:

| Verification | Result |
|---|---|
| Database connection failure | Confirmed |
| CLI process exit code | 1 |
| Standard output | Empty |
| Standard error | A database error occurred. |
| Internal failure logging | Present |

The corrected implementation returned a non-zero
process exit code during the tested database
connection refusal scenario.

This provides supporting evidence for the correction
associated with BUG-S2-03-02.

However, the original BUG-S2-03-02 reproduction
involved a database authentication failure rather
than a connection refusal.

The exact original database authentication failure
scenario remains outstanding.

BUG-S2-03-02 is not closed by this ST-01 assessment.

#### Isolated Environment Cleanup

The isolated PHP development server was stopped.

The temporary backend copy, dummy credentials,
temporary session directory and temporary CLI
output files were removed.

The normal PHP development server remained
available on port 8080.

The normal MySQL server remained available on
port 3307.

No active listeners remained on the isolated
server port or the unavailable database port.

The normal development database and its existing
credentials were preserved.

The Git working tree remained clean following
test execution and cleanup.

#### Normal Environment Regression Verification

The normal database connectivity verification
script was executed following the correction.

All twelve connectivity and database environment
checks passed.

The script returned exit code 0.

An unauthenticated GET request to the relocated
employee dashboard endpoint returned:

```text
HTTP/1.1 401 Unauthorized
Content-Type: application/json; charset=utf-8

{"error":"Not authenticated"}
```

An unsupported POST request returned:

```text
HTTP/1.1 405 Method Not Allowed
Content-Type: application/json; charset=utf-8
Allow: GET

{"error":"Method not allowed"}
```

The normal database connection, unauthenticated
request handling and tested unsupported method
handling remained operational.

#### Authenticated Regression Blocker

The existing test employee records and attendance
records remained available in the normal development
database.

However, successful authenticated dashboard requests
could not be established during the latest normal
environment regression testing.

Attempts to use the available login credentials
were unsuccessful.

The cause of the unsuccessful login attempts was
not independently established.

This observation is not classified as a confirmed
application login defect.

Valid authenticated testing preconditions must be
established before the normal successful dashboard
response scenarios can be retested.

The request for developer assistance with test
credentials and authentication setup has been
deferred until the consolidated S2-22 testing
handover.

The historical authenticated IN and OUT test results
remain preserved.

#### Latest ST-01 Regression Results

| Test Case | Historical Result | Latest Result | Explanation |
|---|---|---|---|
| TC-01 | Pass | Blocked | Normal authenticated IN response not reverified |
| TC-02 | Pass | Blocked | Normal authenticated OUT response not reverified |
| TC-03 | Pass | Pass | POST returned HTTP 405 with JSON and Allow: GET |
| TC-04 | Pass | Blocked | Relocated endpoint accessibility verified; complete authenticated and obsolete endpoint regression outstanding |
| TC-05 | Fail | Pass | Original invalid JSON response defect did not recur |

#### Bug Retest Assessment

The detailed BUG-S2-22-01 retest checklist contains
nine verification criteria.

Eight criteria passed and one criterion remains
blocked.

RT-06 remains blocked because normal authenticated
dashboard regression testing could not be completed.

The original defect correction has been verified.

BUG-S2-22-01 remains Open until the outstanding
regression verification and applicable closure
requirements have been satisfied.

Detailed retest evidence is retained in:

[BUG-S2-22-01 - Employee dashboard returns invalid JSON when the database connection fails](bugs/BUG-S2-22-01.md)

The bug retest criteria are supporting verification
points and are not counted as additional formal
ST-01 test cases.

#### Retest Evidence Limitations

The HTTP response excerpts above contain the relevant
recorded status codes, headers and response bodies.

They are not presented as complete verbatim terminal
transcripts.

Temporary isolated server and CLI output files were
removed following testing.

Relevant observed results were retained in the QA
testing records.

Historical commands and terminal excerpts throughout
this report are reconstructed from earlier testing
records unless independently verified verbatim.

The documented outcomes reflect the recorded testing
results.

No additional application testing was performed
during preparation of this documentation update.

### Implementation Files

The following files were relevant to this subtask:

- `backend/api/employee/dashboard.php`
- `backend/includes/dashboard-queries.php`
- `backend/includes/session.php`
- `backend/includes/functions.php`
- `backend/config/database.php`
- `backend/config/credentials.example.php`
- `backend/docs/api-dashboard.md`

The original endpoint location was:

```text
backend/api/dashboard.php
```

The updated endpoint location was:

```text
backend/api/employee/dashboard.php
```

The original local credentials file was located at:

```text
config/credentials.php
```

The updated database connection implementation expects the credentials file at:

```text
backend/config/credentials.php
```

The existing local credentials file was copied to the updated location after confirming that the destination file did not already exist.

The original credentials file was preserved.

Both credentials file locations were verified to be excluded from Git tracking.

No actual database passwords are included in this report.

### Preconditions

- The project repository is available locally.
- The QA3 branch contains the updated Team 3 implementation.
- The corrected developer dashboard endpoint is integrated into QA3.
- The QA working tree is clean before testing begins.
- PHP is installed and available through the terminal.
- The PDO MySQL extension is enabled.
- MySQL Server is running locally.
- The existing attendance_db development database is operational.
- The development database contains the required staff and attendance records.
- Valid local database credentials are configured.
- The PHP development server is available on port 8080.
- The shared PHP session implementation is available.
- Controlled authenticated sessions can be created for the existing test employees.
- The isolated failure testing server port is available before testing.
- The isolated unavailable database port has no active listener before testing.
- Existing attendance records must not be modified during testing.
- Existing database credentials must not be replaced with invalid credentials.
- The normal database server must not be stopped to simulate a connection failure.
- Tracked application source files must not be modified during QA execution.
- Frontend implementation testing is excluded from the current subtask.

### Testing Approach

Testing was divided into five stages:

1. Initial backend endpoint and shared query function verification.
2. Updated endpoint integration and local environment verification.
3. Authenticated dashboard response and HTTP method regression testing.
4. Isolated database connection failure testing.
5. Temporary environment cleanup and normal environment verification.

The initial testing was performed against the earlier integrated Team 3 implementation.

The developer subsequently relocated the backend endpoint and corrected its dependency import paths.

The updated Team 3 implementation and corrected endpoint were integrated into QA3 before regression testing continued.

The following dependency imports were reviewed in the relocated endpoint:

```php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/dashboard-queries.php';
require_once __DIR__ . '/../../includes/session.php';
```

The updated endpoint uses the shared database connection implementation.

The database connection implementation was reviewed to identify the expected local credentials file location.

The original local credentials file was copied to the updated location without overwriting an existing file.

PHP syntax verification was performed against the relevant implementation and configuration files.

The normal database connection was verified using a read-only database query.

The normal PHP development server was started on port 8080.

Authenticated requests were executed using controlled local PHP sessions created through the application's shared session helper.

The controlled sessions used existing staff identifiers from the development database.

Actual employee login credentials were not available during this testing session.

The controlled session approach allowed the backend endpoint to be tested without modifying staff passwords or bypassing the endpoint's session requirement.

This approach does not establish that the complete employee login process is operational.

Database connection failure testing was performed using a separate temporary copy of the backend implementation.

The temporary copy used dummy database credentials and an unavailable local database port.

The normal development database and its credentials were not modified to simulate the failure.

A separate PHP development server and session directory were used for the isolated test.

The isolated server was stopped and the temporary environment was removed after testing.

The normal endpoint and database connection were verified again following cleanup.

No attendance records were inserted, updated or deleted during ST-01.

### Baseline Database Records

The following existing staff records were relevant to the authenticated endpoint testing:

| Staff ID | First Name | Last Name | Role | Expected Dashboard Status |
|---|---|---|---|---|
| 1 | Test | Staff | staff | IN |
| 2 | Other | Staff | staff | OUT |

The following attendance records were verified through read-only database inspection:

| Record ID | Staff ID | Clock In | Clock Out |
|---|---|---|---|
| 1 | 1 | 2026-11-29 08:00:00 | 2026-11-29 16:00:00 |
| 2 | 1 | 2026-11-30 08:00:00 | 2026-11-30 17:00:00 |
| 3 | 1 | 2026-12-01 09:00:00 | 2026-12-01 17:00:00 |
| 4 | 1 | 2026-12-02 08:00:00 | NULL |
| 5 | 2 | 2026-12-01 08:00:00 | 2026-12-01 16:00:00 |

Staff ID 1 had four attendance records.

The most recent attendance record for Staff ID 1 had no clock-out timestamp.

Staff ID 2 had one attendance record.

The attendance record for Staff ID 2 contained both clock-in and clock-out timestamps.

These records provided the existing IN and OUT attendance scenarios required for TC-01 and TC-02.

The database inspection performed during regression testing returned the following database time:

```text
2026-12-04 12:14:26
```

The attendance records were inspected without modifying their contents.

## Test Execution

### TC-01 - Verify authenticated employee dashboard response for IN status

**Steps**

1. Inspect the existing attendance records for Staff ID 1.
2. Identify the most recent attendance record.
3. Verify that the most recent record contains a clock-in timestamp.
4. Verify that the most recent record does not contain a clock-out timestamp.
5. Verify that the normal PHP development server is available.
6. Create a controlled authenticated PHP session for Staff ID 1 using the shared session helper.
7. Verify the staff identifier and role stored in the session.
8. Send an authenticated GET request to the employee dashboard endpoint.
9. Inspect the HTTP status code.
10. Inspect the response Content-Type header.
11. Inspect the returned JSON response.
12. Verify the returned employee identity.
13. Verify that the returned attendance status is IN.
14. Destroy the temporary authenticated session.

**Expected**

The authenticated employee dashboard request returns HTTP 200.

The response contains valid JSON.

The response identifies the authenticated employee.

The employee's attendance status is IN because the most recent attendance record has no clock-out timestamp.

The response includes the expected dashboard information without exposing database credentials or internal error details.

**Actual**

Initial shared query function testing on 3 December 2026 returned IN for Staff ID 1.

The original dashboard endpoint also returned a successful authenticated response containing IN status.

Following integration of the updated endpoint, the test was repeated against:

```text
http://127.0.0.1:8080/backend/api/employee/dashboard.php
```

A controlled authenticated session was created for Staff ID 1 using the shared application session helper.

The session contained the following identity:

| Field | Observed Value |
|---|---|
| Staff ID | 1 |
| Role | staff |

The session identifier was not included in the recorded evidence.

The authenticated GET request completed successfully.

The following HTTP response information was observed:

```text
HTTP/1.1 200 OK
Content-Type: application/json; charset=utf-8
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
```

The response was generated at:

```text
2026-12-04 11:58:01
```

The following JSON response was returned, formatted for readability:

```json
{
    "staff": {
        "first_name": "Test",
        "last_name": "Staff"
    },
    "status": "IN",
    "hours": {
        "today": 11.97,
        "week": 68.97
    },
    "days_present": 2,
    "attendance_rate": 50,
    "chart": {
        "labels": [
            "Mon",
            "Tue",
            "Wed",
            "Thu",
            "Fri",
            "Sat",
            "Sun"
        ],
        "hours": [
            9,
            8,
            16,
            24,
            11.97,
            0,
            0
        ]
    },
    "recent_records": [
        {
            "record_id": 4,
            "clock_in": "2026-12-02 08:00:00",
            "clock_out": null,
            "hours": null,
            "is_corrected": false,
            "attendance_status": "Present"
        },
        {
            "record_id": 3,
            "clock_in": "2026-12-01 09:00:00",
            "clock_out": "2026-12-01 17:00:00",
            "hours": 8,
            "is_corrected": false,
            "attendance_status": "Late"
        },
        {
            "record_id": 2,
            "clock_in": "2026-11-30 08:00:00",
            "clock_out": "2026-11-30 17:00:00",
            "hours": 9,
            "is_corrected": true,
            "attendance_status": "Present"
        },
        {
            "record_id": 1,
            "clock_in": "2026-11-29 08:00:00",
            "clock_out": "2026-11-29 16:00:00",
            "hours": 8,
            "is_corrected": false,
            "attendance_status": "Present"
        }
    ],
    "generated_at": "2026-12-04 11:58:01"
}
```

The returned employee identity matched Staff ID 1.

The returned attendance status was IN.

The most recent attendance record was Record ID 4.

The most recent attendance record contained a null clock-out value.

The endpoint returned the expected successful response for an authenticated employee with an open attendance record.

| Verification | Expected | Actual | Result |
|---|---|---|---|
| HTTP status | 200 | 200 | Match |
| Response format | JSON | JSON | Match |
| Employee identity | Test Staff | Test Staff | Match |
| Attendance status | IN | IN | Match |
| Most recent record | Record ID 4 | Record ID 4 | Match |
| Open record clock-out | null | null | Match |

**Result:** Pass

**Testing Note**

The returned today and weekly hours are included as recorded response evidence.

Their inclusion does not establish that the underlying attendance calculation business rules have been approved.

The open attendance record began on 2 December 2026 and remained open on 4 December 2026.

The implementation continued accumulating attendance hours across calendar days.

Detailed verification of the attendance calculation rules is performed under ST-03 and ST-05.

The returned attendance rate and chart values are not independently approved by this test case.

**Authentication Note**

A controlled local PHP session was used because actual test employee login credentials were unavailable.

The session was created using the application's shared authenticated session helper.

The complete login-to-dashboard authentication flow was not executed.

---

### TC-02 - Verify authenticated employee dashboard response for OUT status

**Steps**

1. Inspect the existing attendance records for Staff ID 2.
2. Identify the most recent attendance record.
3. Verify that the record contains a clock-in timestamp.
4. Verify that the record contains a clock-out timestamp.
5. Create a controlled authenticated PHP session for Staff ID 2.
6. Verify the staff identifier and role stored in the session.
7. Send an authenticated GET request to the employee dashboard endpoint.
8. Inspect the HTTP status code.
9. Inspect the response Content-Type header.
10. Inspect the returned JSON response.
11. Verify the returned employee identity.
12. Verify that the returned attendance status is OUT.
13. Destroy the temporary authenticated session.

**Expected**

The authenticated employee dashboard request returns HTTP 200.

The response contains valid JSON.

The response identifies the authenticated employee.

The employee's attendance status is OUT because the most recent attendance record contains a clock-out timestamp.

**Actual**

Initial shared query function testing on 3 December 2026 returned OUT for Staff ID 2.

Following integration of the updated endpoint, an authenticated HTTP request was executed against:

```text
http://127.0.0.1:8080/backend/api/employee/dashboard.php
```

A controlled authenticated session was created using the following identity:

| Field | Observed Value |
|---|---|
| Staff ID | 2 |
| Role | staff |

The authenticated request completed successfully.

The following HTTP response information was observed:

```text
HTTP/1.1 200 OK
Content-Type: application/json; charset=utf-8
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
```

The response was generated at:

```text
2026-12-04 12:15:08
```

The following JSON response was returned, formatted for readability:

```json
{
    "staff": {
        "first_name": "Other",
        "last_name": "Staff"
    },
    "status": "OUT",
    "hours": {
        "today": 0,
        "week": 8
    },
    "days_present": 1,
    "attendance_rate": 25,
    "chart": {
        "labels": [
            "Mon",
            "Tue",
            "Wed",
            "Thu",
            "Fri",
            "Sat",
            "Sun"
        ],
        "hours": [
            0,
            8,
            0,
            0,
            0,
            0,
            0
        ]
    },
    "recent_records": [
        {
            "record_id": 5,
            "clock_in": "2026-12-01 08:00:00",
            "clock_out": "2026-12-01 16:00:00",
            "hours": 8,
            "is_corrected": false,
            "attendance_status": "Present"
        }
    ],
    "generated_at": "2026-12-04 12:15:08"
}
```

The returned employee identity matched Staff ID 2.

The returned attendance status was OUT.

The most recent attendance record was Record ID 5.

The record contained both clock-in and clock-out timestamps.

The employee had no attendance record for 4 December 2026.

The returned today hours value was 0.

The endpoint returned the expected successful response for an authenticated employee with a completed attendance record.

| Verification | Expected | Actual | Result |
|---|---|---|---|
| HTTP status | 200 | 200 | Match |
| Response format | JSON | JSON | Match |
| Employee identity | Other Staff | Other Staff | Match |
| Attendance status | OUT | OUT | Match |
| Most recent record | Record ID 5 | Record ID 5 | Match |
| Clock-out timestamp | 2026-12-01 16:00:00 | 2026-12-01 16:00:00 | Match |

**Result:** Pass

**Note**

The successful response verifies the OUT attendance scenario for the existing employee record.

An employee with no attendance history was not independently tested under this test case.

Detailed attendance calculation and recent-record verification are performed under ST-03 and ST-04.

Authenticated employee data isolation is assessed separately under ST-08.

---

### TC-03 - Verify unsupported HTTP request method handling

**Steps**

1. Inspect the employee dashboard endpoint implementation.
2. Identify the supported HTTP request method.
3. Verify that the endpoint is available through the normal PHP development server.
4. Send a POST request to the employee dashboard endpoint.
5. Inspect the returned HTTP status code.
6. Inspect the response Content-Type header.
7. Inspect the Allow response header.
8. Inspect the returned error response.
9. Verify that the request is rejected without returning employee attendance information.

**Expected**

The employee dashboard endpoint accepts GET requests.

An unsupported POST request is rejected with HTTP 405 Method Not Allowed.

The response contains valid JSON.

The Allow header identifies GET as the supported request method.

The error response does not contain employee attendance information.

**Actual**

Initial testing on 3 December 2026 confirmed that the original dashboard endpoint rejected POST requests.

The test was repeated against the relocated endpoint on 4 December 2026.

The representative request was:

```bash
curl -sS --max-time 10 -i \
    -X POST \
    -H "Accept: application/json" \
    "http://127.0.0.1:8080/backend/api/employee/dashboard.php"
```

The regression request was executed at approximately:

```text
2026-12-04 11:56:48 SAST
```

The following response information was observed:

```text
HTTP/1.1 405 Method Not Allowed
Content-Type: application/json; charset=utf-8
Allow: GET
```

The response body was:

```json
{
    "error": "Method not allowed"
}
```

The unsupported request was rejected.

The response contained a valid JSON error object.

The Allow header identified GET as the supported method.

No employee attendance information was returned.

| Verification | Expected | Actual | Result |
|---|---|---|---|
| Unsupported method | POST | POST | Match |
| HTTP status | 405 | 405 | Match |
| Response format | JSON | JSON | Match |
| Allow header | GET | GET | Match |
| Error message | Method not allowed | Method not allowed | Match |

**Result:** Pass

**Note**

POST was the unsupported request method independently executed during this test.

PUT, PATCH, DELETE, OPTIONS and HEAD were not independently executed as part of TC-03.

Static source code review identified a request method restriction that rejects methods other than GET.

The runtime result establishes the observed POST rejection behaviour.

It does not represent independent runtime verification of every unsupported HTTP method.

---

### TC-04 - Verify relocated employee dashboard endpoint accessibility

**Steps**

1. Inspect the original employee dashboard endpoint location.
2. Inspect the updated developer endpoint location.
3. Review the corrected endpoint dependency import paths.
4. Verify that the corrected developer implementation is integrated into QA3.
5. Verify that the updated endpoint matches the intended developer implementation.
6. Verify that the required backend dependencies are available.
7. Inspect the updated database credentials configuration.
8. Verify PHP syntax for the relevant implementation files.
9. Verify that the application can connect to the existing development database.
10. Start the normal PHP development server.
11. Send an unauthenticated GET request to the relocated endpoint.
12. Verify that the relocated endpoint executes and returns the expected authentication error.
13. Send a GET request to the original endpoint location.
14. Verify that the obsolete direct endpoint is no longer available.
15. Verify successful authenticated execution through TC-01 and TC-02.

**Expected**

The updated employee dashboard endpoint is available at its intended implementation location.

The required dependency imports resolve successfully.

The endpoint executes without PHP syntax or missing dependency errors.

The endpoint returns HTTP 401 with valid JSON when accessed without authentication.

The endpoint returns HTTP 200 with valid JSON when accessed through an appropriate authenticated session.

The obsolete direct endpoint is no longer available following its removal from the repository.

**Actual**

The original backend endpoint was located at:

```text
backend/api/dashboard.php
```

The developer relocated the endpoint to:

```text
backend/api/employee/dashboard.php
```

The corrected developer revision was:

```text
6ef8877c2bd0e5d6c7c3012231dfb3ed3ea2e255
```

The corrected endpoint was integrated into QA3.

The resulting QA3 revision was:

```text
1fc51ebab4828da5a98b76aa9615b46a4fa9ef81
```

The integrated endpoint was verified against the developer's corrected implementation.

The required database connection, dashboard query and session implementation files were present.

#### Endpoint Dependency Imports

The relocated endpoint contained the following corrected dependency imports:

```php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/dashboard-queries.php';
require_once __DIR__ . '/../../includes/session.php';
```

The corrected relative paths account for the additional employee directory in the endpoint location.

#### Local Database Credentials Configuration

The updated database connection implementation loads credentials from:

```text
backend/config/credentials.php
```

The previous local credentials file remained available at:

```text
config/credentials.php
```

The updated credentials destination did not initially exist.

The existing credentials file was copied using:

```bash
cp -n -- config/credentials.php backend/config/credentials.php
```

The original credentials file was preserved.

The copied credentials file was verified to match the original file.

Both local credentials files remained excluded from Git tracking.

No actual database credentials were committed.

#### PHP Syntax Verification

PHP syntax verification completed successfully for the following files:

| File | Result |
|---|---|
| backend/config/credentials.php | Pass |
| backend/config/database.php | Pass |
| backend/includes/session.php | Pass |
| backend/includes/dashboard-queries.php | Pass |
| backend/api/employee/dashboard.php | Pass |

All five checked PHP files passed syntax verification.

#### Database Connectivity Verification

The shared database connection implementation successfully connected to the existing development database.

The following values were observed during the preflight verification:

| Field | Observed Value |
|---|---|
| Database | attendance_db |
| Database Time | 2026-12-04 11:54:42 |
| Database Session Timezone | +02:00 |

#### Normal PHP Development Server

The normal PHP development server was started at:

```text
http://127.0.0.1:8080
```

The server was started with a dedicated local session directory.

The representative server command was:

```bash
php -d "$QA_SESSION_OPTION" \
    -S 127.0.0.1:8080 \
    -t .
```

The normal server remained available during the regression testing session.

#### Relocated Endpoint Verification

The relocated endpoint was accessed at:

```text
http://127.0.0.1:8080/backend/api/employee/dashboard.php
```

An unauthenticated GET request was executed at approximately:

```text
2026-12-04 11:56:47 SAST
```

The following response information was observed:

```text
HTTP/1.1 401 Unauthorized
Content-Type: application/json; charset=utf-8
```

The response body was:

```json
{
    "error": "Not authenticated"
}
```

The HTTP 401 response established that the relocated endpoint was accessible and that its unauthenticated request handling executed successfully.

Authenticated requests subsequently returned HTTP 200 under TC-01 and TC-02.

#### Original Endpoint Verification

The original endpoint was accessed at:

```text
http://127.0.0.1:8080/backend/api/dashboard.php
```

The request was executed at approximately:

```text
2026-12-04 11:56:49 SAST
```

The original endpoint returned HTTP 404 with an HTML response.

The original direct endpoint file had been removed from the updated implementation.

The HTTP 404 response was consistent with the removal of the obsolete endpoint file.

#### Endpoint Verification Summary

| Endpoint | Request Condition | Expected Status | Actual Status | Result |
|---|---|---:|---:|---|
| Relocated endpoint | Unauthenticated GET | 401 | 401 | Pass |
| Relocated endpoint | Authenticated Staff ID 1 GET | 200 | 200 | Pass |
| Relocated endpoint | Authenticated Staff ID 2 GET | 200 | 200 | Pass |
| Relocated endpoint | Unsupported POST | 405 | 405 | Pass |
| Original endpoint | Direct GET | 404 | 404 | Pass |

The relocated endpoint was operational within the tested local environment.

The corrected dependency imports resolved successfully.

The updated local database credentials configuration was operational.

**Result:** Pass

**Scope Note**

This test verifies direct endpoint accessibility through the local PHP development server.

The documented public API route remains a separate API contract and deployment consideration.

The removal of the original direct file path does not establish that all application consumers have been updated to use the relocated endpoint.

Frontend routing, reverse proxy configuration, public route aliases and xneelo deployment routing were not independently tested.

The obsolete direct endpoint returning HTTP 404 is not classified as an additional defect under this test case.

API documentation accuracy is assessed separately under ST-07.

---

### TC-05 - Verify database connection failure handling

**Related Bug:** BUG-S2-22-01

**Steps**

1. Inspect the employee dashboard endpoint error handling implementation.
2. Inspect the shared database connection implementation.
3. Inspect the documented API error response requirements.
4. Identify how database connection exceptions are handled.
5. Verify that the normal development database is operational.
6. Verify that ports 8081 and 3399 have no active listeners.
7. Create a temporary directory outside the project repository.
8. Export the tracked backend implementation into the temporary directory.
9. Create a separate temporary session directory.
10. Verify that the copied dashboard endpoint matches the tested implementation.
11. Verify that the copied database connection implementation matches the tested implementation.
12. Create a dummy credentials file inside the temporary backend copy.
13. Configure the dummy credentials to use an unavailable local database port.
14. Verify PHP syntax for the temporary credentials file.
15. Start an isolated PHP development server on port 8081.
16. Send an unauthenticated GET request to verify that the isolated endpoint is available.
17. Create a controlled authenticated session for Staff ID 1 using the isolated session directory.
18. Send an authenticated GET request to the isolated dashboard endpoint.
19. Inspect the returned HTTP status code.
20. Inspect the response Content-Type header.
21. Inspect the response body.
22. Verify whether the response body is valid JSON.
23. Inspect the isolated PHP server logs.
24. Verify that the database connection failure occurred.
25. Verify that sensitive database error details are not exposed in the HTTP response.
26. Destroy the temporary authenticated session.
27. Stop the isolated PHP development server.
28. Remove the isolated temporary environment.
29. Verify that the normal endpoint and database connection remain operational.

**Expected**

The employee dashboard endpoint handles database connection failures safely.

The endpoint returns HTTP 500 Internal Server Error.

The response Content-Type identifies JSON.

The response body contains a valid JSON error object.

The error response contains a generic message rather than database credentials, connection details or an internal exception trace.

The documented API error response uses the following structure:

```json
{
    "error": "Something went wrong"
}
```

The endpoint implementation contains a generic error response with the following message:

```json
{
    "error": "Something went wrong. Please try again."
}
```

Regardless of the final approved message wording, the response must contain valid JSON that conforms to the API error response structure.

The failure simulation must not interrupt the normal development database or modify the tracked application implementation.

**Actual**

Static source code review identified that the employee dashboard endpoint uses the shared database connection function inside its error handling structure.

The shared database connection implementation catches PDOException when the database connection fails.

The connection failure handler contains the following relevant behaviour:

```php
http_response_code(500);
exit('A database error occurred.');
```

The use of exit terminates PHP script execution directly.

The employee dashboard endpoint's exception handler cannot intercept the script termination as a thrown exception.

This creates a potential mismatch between the JSON response header set by the endpoint and the plain-text response body generated by the shared database connection implementation.

An isolated runtime test was performed to verify whether this behaviour occurred during an actual database connection failure.

#### Isolated Environment Preflight

Before the isolated environment was created, the following conditions were verified:

| Verification | Observed Result |
|---|---|
| QA branch | QA3 |
| Tested revision | 1fc51eb |
| Git working tree | Clean |
| Normal development server | Available on port 8080 |
| Isolated server port 8081 | No active listener |
| Unavailable database port 3399 | No active listener |

The normal development database remained operational.

No database server shutdown was performed.

#### Isolated Backend Preparation

A temporary directory was created outside the repository.

The temporary directory was located at:

```text
C:/Users/AVIVAR~1/AppData/Local/Temp/tmp.Q9NGS7BZWT
```

The tracked backend implementation was exported from the tested Git revision.

The representative preparation commands were:

```bash
QA_FAILURE_ROOT="$(mktemp -d)"

QA_FAILURE_ROOT_WIN="$(cygpath -m "$QA_FAILURE_ROOT")"

mkdir -p "$QA_FAILURE_ROOT/backend"

git archive HEAD backend | tar -xf - -C "$QA_FAILURE_ROOT"

mkdir -p "$QA_FAILURE_ROOT/sessions"
```

The temporary dashboard endpoint was compared with the original tracked endpoint.

The temporary database connection implementation was compared with the original tracked database connection implementation.

Both comparisons confirmed that the relevant copied implementation files matched the original files.

The actual local database credentials were not included in the exported tracked backend implementation.

A separate dummy credentials file was created inside the temporary backend copy.

The dummy configuration used the following connection values:

| Field | Temporary Configuration |
|---|---|
| Database Host | 127.0.0.1 |
| Database Port | 3399 |
| Database Name | qa_failure_test |
| Database Username | qa_failure_test |
| Application Timezone | Africa/Johannesburg |

The temporary credentials file contained dummy values only.

No actual database password was copied into the isolated environment.

PHP syntax verification of the temporary credentials file completed successfully.

The Git working tree remained clean.

#### Isolated PHP Development Server

The isolated PHP development server was started using the temporary backend copy as its document root.

A separate session directory was configured.

The representative server command was:

```bash
php -d "$QA_FAILURE_SESSION_OPTION" \
    -S 127.0.0.1:8081 \
    -t "$QA_FAILURE_ROOT_WIN"
```

The following server startup output was observed:

```text
[Fri Dec 4 12:26:19 2026] PHP 8.6.0 Development Server (http://127.0.0.1:8081) started
```

The isolated endpoint was available at:

```text
http://127.0.0.1:8081/backend/api/employee/dashboard.php
```

The isolated PHP server used a different port and session directory from the normal QA server.

#### Isolated Endpoint Availability Verification

An unauthenticated GET request was sent to the isolated endpoint.

The request was executed at:

```text
2026-12-04 12:27:01 SAST
```

The endpoint returned:

```text
HTTP/1.1 401 Unauthorized
Content-Type: application/json; charset=utf-8
```

The response body was:

```json
{
    "error": "Not authenticated"
}
```

The isolated endpoint was accessible.

The endpoint rejected unauthenticated requests before attempting to retrieve dashboard data.

This verification established that the isolated endpoint could execute before the authenticated database failure test was performed.

The unauthenticated smoke check was not counted as an additional formal ST-01 test case.

#### Controlled Authenticated Session

A controlled authenticated session was created using the shared session helper inside the isolated backend copy.

The session contained the following identity:

| Field | Observed Value |
|---|---|
| Staff ID | 1 |
| Role | staff |

The temporary session was stored in the isolated session directory.

The session identity was verified before the authenticated HTTP request was executed.

The session identifier was excluded from the recorded evidence.

The authenticated request was executed using the equivalent of:

```bash
curl -sS --max-time 15 -i \
    -H "Accept: application/json" \
    -H "Cookie: PHPSESSID=$SESSION_FAILURE" \
    -w '\nHTTP status: %{http_code}\nContent type: %{content_type}\n' \
    "$QA_FAILURE_ENDPOINT" | grep -vi '^Set-Cookie:'
```

The session identifier was supplied dynamically.

No reusable session identifier is included in this report.

The controlled session was configured for cleanup when the test command completed.

#### Database Connection Failure Response

The authenticated request returned the following output:

```text
HTTP/1.1 500 Internal Server Error
Date: Fri, 04 Dec 2026 10:27:57 GMT
Connection: close
X-Powered-By: PHP/8.6.0
Content-Type: application/json; charset=utf-8
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache

A database error occurred.
HTTP status: 500
Content type: application/json; charset=utf-8
```

The HTTP response was generated at:

```text
2026-12-04 12:27:57 SAST
```

The endpoint returned HTTP 500.

The Content-Type header identified the response as JSON.

However, the response body contained the following plain-text message:

```text
A database error occurred.
```

The response body was not a valid JSON document.

It did not contain the expected JSON error object.

The returned body did not expose database credentials or an internal exception trace.

#### Server-Side Failure Evidence

The isolated PHP development server returned the following recorded output:

```text
[Fri Dec 4 12:26:19 2026] PHP 8.6.0 Development Server (http://127.0.0.1:8081) started
[Fri Dec 4 12:27:01 2026] 127.0.0.1:54498 Accepted
[Fri Dec 4 12:27:01 2026] 127.0.0.1:54498 [401]: GET /backend/api/employee/dashboard.php
[Fri Dec 4 12:27:01 2026] 127.0.0.1:54498 Closing
[Fri Dec 4 12:27:55 2026] 127.0.0.1:59987 Accepted
[Fri Dec 4 12:27:57 2026] Database connection failed: SQLSTATE[HY000] [2002] No connection could be made because the target machine actively refused it
[Fri Dec 4 12:27:57 2026] 127.0.0.1:59987 [500]: GET /backend/api/employee/dashboard.php
[Fri Dec 4 12:27:57 2026] 127.0.0.1:59987 Closing
```

The server-side log confirmed that the database connection attempt failed because the configured target refused the connection.

The connection failure details were recorded in the server log.

The client received only the generic plain-text message.

The observed failure was consistent with the shared database connection implementation's direct script termination behaviour.

#### Expected and Actual Response Comparison

| Verification | Expected | Actual | Result |
|---|---|---|---|
| HTTP status | 500 | 500 | Match |
| Content-Type | application/json | application/json; charset=utf-8 | Match |
| Response body format | Valid JSON | Plain text | Mismatch |
| JSON error property | Present | Not present | Mismatch |
| Generic error message | Present | Present | Match |
| Database credentials exposed | No | No | Match |
| Internal exception trace exposed | No | No | Match |
| Database connection failure recorded | Yes | Yes | Match |

The endpoint returned the expected HTTP status code.

The endpoint did not expose sensitive database connection details in the HTTP response.

However, the response body did not match the declared JSON Content-Type or the expected API error response structure.

**Result:** Fail

### Defect Analysis

The employee dashboard endpoint declares its response format as JSON.

The endpoint uses the shared database connection function to establish a PDO connection.

The shared database connection function catches PDOException when the connection cannot be established.

The exception handler sets HTTP status code 500 and directly terminates PHP execution using:

```php
exit('A database error occurred.');
```

The exit statement outputs the supplied string and terminates the script.

It does not throw an exception that the calling dashboard endpoint can handle.

The dashboard endpoint's own exception handling logic is therefore not reached for this database connection failure path.

The endpoint's previously established JSON Content-Type header remains present.

The response body is generated by the shared database connection implementation as plain text.

This produces an inconsistent HTTP response:

- HTTP status indicates an internal server error.
- Content-Type indicates JSON.
- Response body contains plain text.

A client attempting to parse the response body as JSON would encounter a parsing error.

The underlying database connection failure is handled sufficiently to prevent sensitive database exception details from being returned to the client.

However, the API response contract is not preserved.

### Impact

The employee dashboard API cannot consistently provide its expected JSON response format during database connection failures.

This may:

- Prevent the frontend from parsing the error response using its normal JSON response handling.
- Prevent the frontend from accessing the expected error property.
- Cause an additional client-side JSON parsing exception.
- Interfere with the intended dashboard error message handling.
- Make temporary database outages more difficult for application consumers to handle consistently.
- Reduce the reliability of the documented API response contract.

The issue does not prevent successful authenticated dashboard requests when the database connection is operational.

The actual frontend behaviour during this failure was not independently tested.

The frontend consequences described above are potential effects of the confirmed invalid JSON response.

No employee attendance data loss or unauthorized data exposure was demonstrated.

### Classification

| Field | Details |
|---|---|
| Bug ID | BUG-S2-22-01 |
| Proposed Severity | Medium |
| Status | Open |
| Affected Component | Employee dashboard API and shared database connection handling |
| Related Test Case | TC-05 |
| Confirmed Failure | HTTP 500 response declares JSON but contains plain text |
| Related Defect | BUG-S2-03-02 |
| Tested Environment | Isolated local PHP development server |
| Production Reproduction | Not performed |

The proposed Medium severity reflects a confirmed API contract failure during an unsuccessful database connection.

The normal successful dashboard response remains operational.

The defect affects failure handling rather than every dashboard request.

The severity remains subject to team triage and assessment of the actual frontend error handling impact.

The bug requires developer correction and QA retesting.

## Additional Observations

### F-003 - Historical database credentials configuration issue

During initial testing on 3 December 2026, the additional employee dashboard implementation attempted to load database credentials from:

```text
backend/config/credentials.php
```

The available local credentials file was located at:

```text
config/credentials.php
```

The additional endpoint returned HTTP 500.

The recorded server-side error included:

```text
[employee-dashboard] Database credentials are not configured.
```

The original backend endpoint remained operational using its existing database connection configuration.

The updated Team 3 implementation subsequently changed the shared database connection credentials path.

The updated implementation expects:

```text
backend/config/credentials.php
```

The existing local credentials file was copied to the updated location.

The original credentials file was preserved.

The destination file was verified to match the original file.

The updated shared database connection was successfully established.

Authenticated requests to the relocated dashboard endpoint subsequently returned HTTP 200.

**Current Classification**

Historical environment configuration issue resolved within the tested local QA environment.

The local configuration correction does not establish that every developer environment or deployed environment has been updated.

No additional ST-01 defect has been assigned for the historical local credentials issue.

### F-004 - Shared authentication guard usage

The employee dashboard endpoint uses the shared PHP session implementation.

The endpoint checks whether a valid staff identifier is available in the session.

However, static source code review identified that the endpoint does not directly reuse the shared requireLogin authentication guard.

The shared authentication guard contains additional checks relating to staff account existence, account activity and permitted roles.

The dashboard endpoint's session identifier validation does not independently establish that all equivalent account validation checks are performed.

**Potential Impact**

A previously established session associated with a deleted or deactivated employee account may require additional validation before dashboard information is returned.

**Current Classification**

Authentication implementation observation.

Deleted-account and deactivated-account session scenarios were not independently reproduced during ST-01.

No confirmed authentication defect has been assigned from this observation alone.

Further assessment is required under ST-02.

### F-005 - Open attendance records continue accumulating hours

Staff ID 1 had an attendance record that began on:

```text
2026-12-02 08:00:00
```

The attendance record remained open during testing on 4 December 2026.

The authenticated dashboard response generated at 11:58:01 returned:

| Field | Observed Value |
|---|---:|
| Today's Hours | 11.97 |
| Weekly Hours | 68.97 |

The returned chart contained the following values:

| Day | Hours |
|---|---:|
| Monday | 9 |
| Tuesday | 8 |
| Wednesday | 16 |
| Thursday | 24 |
| Friday | 11.97 |
| Saturday | 0 |
| Sunday | 0 |

The weekly total matched the sum of the returned daily chart values.

The implementation treated the open attendance record as continuing across calendar days.

The arithmetic was consistent with the observed continuous open-record calculation behaviour.

However, the approved business rule for forgotten clock-out records has not been confirmed.

**Current Classification**

Business rule clarification required.

The returned attendance status was IN and satisfied TC-01.

The correctness of the accumulated attendance hours is not established by TC-01.

Detailed verification remains under ST-03 and ST-05.

### F-007 - Attendance status implementation consistency

Static source code review identified separate attendance status calculation logic in the employee dashboard implementation and the live IN/OUT status implementation.

The dashboard status function determines attendance status using the most recent attendance record.

The live status implementation uses separate logic involving open attendance records.

The tested development records produced the expected dashboard IN and OUT results.

However, the two implementations may produce different results if an employee has an older open attendance record and a newer completed attendance record.

**Potential Impact**

Different application components could display inconsistent attendance statuses for the same employee when unusual attendance record combinations exist.

**Current Classification**

Implementation consistency observation.

The potentially inconsistent record combination was not created or independently tested during ST-01.

The existing development database was not modified to reproduce the scenario.

The requirement for shared attendance status calculation logic requires further assessment.

### F-009 - Automatic session expiration

The employee dashboard endpoint rejected requests that did not contain an authenticated session.

Requests containing an invalid session identifier were also rejected during the broader S2-22 regression testing.

However, automatic session expiration was not independently reproduced.

The controlled authenticated sessions used during ST-01 were created specifically for local backend testing.

The configured PHP session garbage collection behaviour does not independently establish a deterministic application session expiration policy.

**Current Classification**

Outstanding authentication verification.

Further assessment is required under ST-02.

### F-011 - Invalid JSON database connection failure response

The shared database connection implementation terminates execution using a plain-text error message when a database connection fails.

The employee dashboard endpoint declares JSON as its response format.

The isolated runtime test returned HTTP 500 with a JSON Content-Type header and a plain-text response body.

The response body did not conform to the documented JSON error response structure.

Finding F-011 has been promoted to confirmed bug BUG-S2-22-01.

### F-012 - Open attendance record hours representation

The shared recent attendance records query calculates running attendance hours for open records.

The employee dashboard endpoint transforms open attendance records so that their per-record hours value is null.

The authenticated response for Staff ID 1 contained:

```json
{
    "record_id": 4,
    "clock_in": "2026-12-02 08:00:00",
    "clock_out": null,
    "hours": null,
    "is_corrected": false,
    "attendance_status": "Present"
}
```

The returned null hours value was consistent with the documented per-record representation for an open attendance entry.

The distinction between accumulated dashboard hours and individual open-record hours should remain clear in the API documentation.

**Current Classification**

Implementation and response contract observation.

No confirmed ST-01 defect has been assigned.

Further verification is performed under ST-04 and ST-07.

### Outdated API endpoint documentation

The existing API documentation references the following route:

```text
GET /api/dashboard
```

The updated backend implementation is located at:

```text
backend/api/employee/dashboard.php
```

The direct local endpoint used during testing was:

```text
http://127.0.0.1:8080/backend/api/employee/dashboard.php
```

The original direct endpoint returned HTTP 404 following its removal.

The existing API documentation also contains references to temporary stub behaviour.

The relationship between the documented public route and the updated implementation location has not been independently verified through deployed routing configuration.

**Potential Impact**

Developers consuming the employee dashboard API may use an outdated endpoint reference if the documentation is not updated or if the intended public route is not configured.

**Current Classification**

API documentation and routing observation.

Further assessment is required under ST-07.

### Attendance status classification threshold

The updated dashboard response includes an attendance_status property for recent attendance records.

The implementation uses an 08:00 threshold when determining whether an attendance record is classified as Late.

The authenticated Staff ID 1 response classified the attendance record beginning at 09:00 on 1 December 2026 as Late.

The approved attendance lateness threshold was not independently confirmed during ST-01.

**Current Classification**

Business rule clarification required.

No confirmed defect has been assigned against the attendance classification threshold.

### Response caching behaviour

The corrected developer endpoint no longer contains the same explicit cache-control handling as the earlier employee dashboard implementation.

However, the tested authenticated and unauthenticated GET responses contained the following headers:

```text
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
```

The PHP session handling supplied cache-related response headers during the tested requests.

No missing cache-control header was demonstrated for the tested GET scenarios.

**Current Classification**

Implementation observation.

The observed headers do not independently establish correct caching behaviour across every request method, intermediary cache or deployed environment.

### Changes to dashboard response fields

The earlier employee dashboard implementation contained additional weekly attendance metric fields.

The corrected developer endpoint no longer includes the following fields:

```text
week_days_present
week_working_days
week_attendance_rate
```

The corrected endpoint continues to return the core dashboard response fields, including:

- staff.
- status.
- hours.
- days_present.
- attendance_rate.
- chart.
- recent_records.
- generated_at.

The authenticated responses returned the core dashboard information successfully.

The effect of removing the additional weekly metric fields on frontend consumers was not independently assessed.

**Current Classification**

API response contract observation.

Further assessment is required under ST-07 and the relevant integration testing ticket.

### Response helper function declaration

The corrected dashboard endpoint declares its respond function without a function existence guard.

Static source code review identified this declaration as a potential integration consideration when the endpoint is included by another PHP script.

A duplicate function declaration could cause an execution error if another included component defines a function with the same name.

The direct endpoint requests completed successfully.

No duplicate function declaration failure was reproduced during ST-01.

**Current Classification**

Implementation observation.

No confirmed defect has been assigned.

### QA command execution issues

An initial authenticated regression request encountered a local cURL output handling issue.

The command attempted to use Bash process substitution with the native Windows cURL executable.

The native executable could not open the generated process substitution path.

The request returned HTTP status 000 and a cURL execution error.

The issue was corrected by using combined HTTP response output and filtering the Set-Cookie header through a standard pipeline.

The corrected authenticated request completed successfully.

The initial command execution issue was caused by the QA testing method rather than the employee dashboard implementation.

It was not counted as an application test failure or recorded as an application defect.

### Isolated environment cleanup

Following completion of the database failure test, the isolated PHP development server was stopped.

The following port verification command was executed:

```bash
netstat -ano | grep -E ':(8080|8081|3399)[[:space:]]' || true
```

The following output was observed:

```text
TCP    127.0.0.1:8080    0.0.0.0:0    LISTENING    18428
```

The normal QA server remained available on port 8080.

No listener was returned for the isolated server port 8081.

No listener was returned for the unavailable database port 3399.

The isolated temporary directory was verified against its expected path before deletion.

The temporary backend copy, dummy credentials file and isolated session directory were removed.

The following cleanup confirmation was observed:

```text
Isolated testing environment removed successfully
```

The Git working tree remained clean.

The normal development database and its credentials were not deleted or modified during cleanup.

### Normal environment verification

Following isolated environment cleanup, the normal employee dashboard endpoint was accessed without authentication.

The following response was observed:

```text
HTTP/1.1 401 Unauthorized
Date: Fri, 04 Dec 2026 10:31:35 GMT
Connection: close
X-Powered-By: PHP/8.6.0
Content-Type: application/json; charset=utf-8
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache

{"error":"Not authenticated"}
HTTP status: 401
Content type: application/json; charset=utf-8
```

The shared database connection was verified using the following read-only query:

```sql
SELECT
    DATABASE() AS database_name,
    NOW() AS database_now,
    @@session.time_zone AS timezone;
```

The following result was observed:

```json
{
    "database_name": "attendance_db",
    "database_now": "2026-12-04 12:31:36",
    "timezone": "+02:00"
}
```

The normal endpoint remained accessible.

The normal database connection remained operational.

The database session timezone remained configured to +02:00.

The Git branch status returned:

```text
## QA3...origin/QA3
```

The local and remote tracking branch divergence returned:

```text
0       0
```

No unexpected tracked or untracked repository changes were reported.

**Evidence Limitation**

The post-cleanup verification establishes that the normal endpoint remained accessible and the normal database connection remained operational.

A new authenticated dashboard request was not executed after cleanup.

Successful authenticated dashboard execution had already been verified before the isolated failure test.

The cleanup verification was not counted as an additional formal ST-01 test case.

## Evidence

### Repository and Implementation Verification Evidence

| Evidence | Observed Result |
|---|---|
| QA branch | QA3 |
| Initial tested revision | 4d5fc60 |
| Updated tested revision | 1fc51eb |
| Corrected developer endpoint revision | 6ef8877 |
| Corrected developer endpoint integrated | Yes |
| Updated endpoint implementation | Matched developer version |
| Original endpoint file | Removed |
| Relocated endpoint file | Available |
| Required backend dependencies | Available |
| Corrected relative dependency imports | Present |
| Relevant PHP syntax checks | 5 of 5 passed |
| Existing QA documentation | Preserved |
| Tracked application source modified during test execution | No |

### Local Environment Verification Evidence

| Evidence | Observed Result |
|---|---|
| PHP version | 8.6.0 |
| MySQL version | 8.0.46 |
| MySQL host | 127.0.0.1 |
| MySQL port | 3307 |
| Normal PHP server port | 8080 |
| Development database | attendance_db |
| Database connection | Successful |
| Database session timezone | +02:00 |
| Original local credentials file | Preserved |
| Updated local credentials file | Available |
| Original and copied credentials files | Matched |
| Local credentials tracked by Git | No |

### Authenticated IN Response Evidence

| Evidence | Observed Result |
|---|---|
| Test employee | Test Staff |
| Staff ID | 1 |
| Session role | staff |
| Request method | GET |
| HTTP status | 200 |
| Response format | JSON |
| Returned attendance status | IN |
| Most recent attendance record | Record ID 4 |
| Most recent record clock-out | null |
| Returned recent records | 4 |
| Response generated at | 2026-12-04 11:58:01 |
| Test result | Pass |

### Authenticated OUT Response Evidence

| Evidence | Observed Result |
|---|---|
| Test employee | Other Staff |
| Staff ID | 2 |
| Session role | staff |
| Request method | GET |
| HTTP status | 200 |
| Response format | JSON |
| Returned attendance status | OUT |
| Most recent attendance record | Record ID 5 |
| Most recent record clock-out | 2026-12-01 16:00:00 |
| Returned recent records | 1 |
| Response generated at | 2026-12-04 12:15:08 |
| Test result | Pass |

### HTTP Method Verification Evidence

| Evidence | Observed Result |
|---|---|
| Supported request method | GET |
| Tested unsupported request method | POST |
| HTTP status | 405 |
| Response format | JSON |
| Allow header | GET |
| Error message | Method not allowed |
| Employee attendance data returned | No |
| Test result | Pass |

### Endpoint Relocation Evidence

| Evidence | Observed Result |
|---|---|
| Original endpoint | backend/api/dashboard.php |
| Updated endpoint | backend/api/employee/dashboard.php |
| Updated endpoint unauthenticated GET | HTTP 401 |
| Updated endpoint authenticated IN request | HTTP 200 |
| Updated endpoint authenticated OUT request | HTTP 200 |
| Updated endpoint POST request | HTTP 405 |
| Original direct endpoint GET | HTTP 404 |
| Test result | Pass |

### Isolated Database Failure Testing Evidence

| Evidence | Observed Result |
|---|---|
| Isolated temporary backend copy | Created |
| Temporary endpoint comparison | Matched original |
| Temporary database implementation comparison | Matched original |
| Dummy credentials file | Created |
| Actual credentials copied into isolated environment | No |
| Temporary credentials syntax verification | Passed |
| Isolated PHP server port | 8081 |
| Unavailable database port | 3399 |
| Isolated session directory | Configured |
| Isolated unauthenticated request | HTTP 401 |
| Isolated authenticated request | HTTP 500 |
| Database connection failure | Confirmed |
| Database failure SQLSTATE | HY000 |
| Database failure driver code | 2002 |
| Declared response Content-Type | application/json; charset=utf-8 |
| Actual response body | A database error occurred. |
| Actual response format | Plain text |
| Valid JSON response | No |
| Sensitive database details exposed to client | No |
| Confirmed bug | BUG-S2-22-01 |
| Test result | Fail |

### Isolated Environment Cleanup Evidence

| Evidence | Observed Result |
|---|---|
| Isolated server stopped | Yes |
| Port 8081 listener after shutdown | None |
| Port 3399 listener after shutdown | None |
| Normal server port 8080 | Listening |
| Normal server process ID | 18428 |
| Temporary directory path verified before deletion | Yes |
| Temporary backend copy removed | Yes |
| Dummy credentials removed | Yes |
| Isolated session directory removed | Yes |
| Git working tree after cleanup | Clean |

### Post-Test Normal Environment Evidence

| Evidence | Observed Result |
|---|---|
| Normal endpoint accessible | Yes |
| Unauthenticated HTTP status | 401 |
| Unauthenticated response format | JSON |
| Normal database connection | Successful |
| Database name | attendance_db |
| Database time | 2026-12-04 12:31:36 |
| Database session timezone | +02:00 |
| Git branch | QA3 |
| Git working tree | Clean |
| Local commits ahead of remote tracking branch | 0 |
| Local commits behind remote tracking branch | 0 |

### Evidence Sources

- Git branch and working tree verification.
- Initial integrated Team 3 implementation inspection.
- Corrected developer endpoint revision inspection.
- Endpoint integration verification.
- Repository file location verification.
- Static PHP source code review.
- Shared database connection implementation inspection.
- Shared session implementation inspection.
- Shared dashboard query implementation inspection.
- API documentation inspection.
- Local credentials file location verification.
- Local credentials Git exclusion verification.
- PHP syntax verification output.
- Local database connectivity output.
- Read-only staff and attendance record queries.
- Initial shared dashboard status function execution.
- Initial authenticated dashboard HTTP response.
- Updated authenticated Staff ID 1 HTTP response.
- Updated authenticated Staff ID 2 HTTP response.
- Unsupported HTTP request method response.
- Original and relocated endpoint accessibility responses.
- Isolated backend export and implementation comparison.
- Temporary credentials syntax verification.
- Isolated PHP development server startup output.
- Isolated unauthenticated endpoint response.
- Isolated authenticated database failure response.
- Isolated PHP development server connection failure logs.
- Network port verification output.
- Temporary environment cleanup confirmation.
- Post-cleanup normal endpoint response.
- Post-cleanup database connectivity verification.
- Final Git branch status and remote tracking branch divergence verification.

The results documented above are based on the recorded testing sessions completed on 3 and 4 December 2026.

Representative commands explain the verification method and are not necessarily exact copies of every original terminal command.

JSON response bodies have been formatted for readability without intentionally changing their recorded values.

HTTP response excerpts include the relevant observed status codes and headers.

Complete HTTP output is included where necessary to demonstrate the confirmed database failure and post-cleanup verification.

No actual database passwords or reusable authenticated session identifiers are included.

Historical and regression executions of the same test scenario are counted as one formal test case.

No additional test execution was performed during report preparation.

## Outstanding Verification

### Required Bug Retesting

BUG-S2-22-01 remains Open.

The original database connection failure response
defect was successfully retested on 5 December 2026.

The corrected implementation returned HTTP 500 with
a generic JSON error object.

The original invalid JSON response did not recur.

#### Retest Verification Status

| Verification | Latest Status |
|---|---|
| Relocated endpoint accessibility | Pass |
| Normal database connectivity | Pass |
| Authenticated IN response | Blocked |
| Authenticated OUT response | Blocked |
| Unsupported POST request handling | Pass |
| Unauthenticated GET request handling | Pass |
| Database failure HTTP 500 response | Pass |
| Database failure JSON Content-Type | Pass |
| Database failure JSON structure | Pass - visual inspection |
| JSON error property | Pass |
| Generic error message | Pass - implemented wording |
| Sensitive database information protection | Pass |
| Internal database failure logging | Pass |
| Regression of all shared database consumers | Outstanding |
| Isolated environment cleanup | Pass |
| Normal endpoint and database recovery | Pass - connectivity and unauthenticated accessibility |

The response body was inspected for valid JSON
structure. An independent automated JSON parser
assertion remains outstanding.

Final approval of the generic error message wording
remains an API contract consideration under ST-07.

#### Remaining Regression Requirements

Before BUG-S2-22-01 can be considered for closure,
QA must:

1. Obtain valid test employee credentials or establish
   an appropriate controlled authenticated testing
   environment.

2. Verify successful authenticated HTTP 200 responses
   for the existing IN and OUT employee scenarios.

3. Verify that each response contains the correct
   employee identity, attendance status and personal
   attendance records.

4. Verify that successful authenticated requests do
   not introduce database errors or unexpected
   response changes.

5. Complete the outstanding response validation
   and applicable shared database consumer
   regression checks.

6. Record the remaining retest outcomes in the
   BUG-S2-22-01 report.

7. Confirm that the applicable bug closure
   requirements have been satisfied.

Only QA may close the bug following successful
verification.

The original defect correction is verified, but
complete regression approval has not been granted.

#### Remaining TC-04 Verification

The relocated endpoint returned the expected
unauthenticated HTTP 401 response during the
latest regression assessment.

Complete TC-04 verification still requires:

- Successful authenticated execution through
  TC-01 and TC-02.
- Independent verification that the obsolete direct
  backend endpoint remains unavailable.

The historical TC-04 Pass remains valid.

### Related Outstanding Defect

BUG-S2-03-02 remains Open under S2-03 ST-12.

The corrected shared database connection
implementation returned CLI exit code 1 during
the isolated database connection refusal test
on 5 December 2026.

The generic CLI error message was written to
standard error.

Standard output remained empty.

Internal database failure details were recorded
in the configured error log.

These results provide supporting evidence that
the corrected implementation reports the tested
connection failure appropriately.

However, the original BUG-S2-03-02 reproduction
involved a database authentication failure.

That exact failure scenario must still be
independently retested.

The HTTP API response correction and CLI process
exit correction remain separately assessed.

No closure decision has been made for BUG-S2-03-02.

### Additional Outstanding Verification - Historical Scope

The following list records scenarios identified
as outside the completed ST-01 test case set
during the original assessment on 4 December 2026.

Some of these scenarios have subsequently been
assessed under ST-02, ST-03, ST-04, ST-06 and ST-08.

The list is retained for historical traceability
and must not be interpreted as a current list
of entirely untested scenarios.

The corresponding subtask reports contain their
latest individual testing outcomes and outstanding
verification requirements.

- Complete employee login-to-dashboard authentication flow.
- Automatic session expiration behaviour.
- Session handling for deleted employee accounts.
- Session handling for deactivated employee accounts.
- Session role validation across all supported roles.
- Employee data isolation through manipulated request parameters.
- Employee data isolation through manipulated request bodies.
- Employees with no attendance history.
- Complete attendance calculation business rule verification.
- Forgotten clock-out handling.
- Midnight rollover handling.
- Weekly attendance calculation boundaries.
- Attendance lateness threshold confirmation.
- Recent attendance record limit verification using more than ten records.
- Recent attendance record ordering under identical timestamps.
- Corrected-entry audit verification.
- Complete API response contract verification.
- API documentation route accuracy.
- API contract agreement with frontend developers.
- Frontend handling of database failure responses.
- Independent execution of every unsupported HTTP request method.
- Database failure handling for every possible PDO connection error.
- Regression testing of all shared database connection consumers.
- Public API route configuration.
- xneelo deployment verification.
- Full employee dashboard integration testing.

The existing authenticated data isolation regression evidence is retained for assessment under ST-08.

The existing corrected-entry testing evidence is retained under ST-06.

These additional scenarios are not counted as failed or unexecuted ST-01 test cases because they are outside the defined ST-01 test case set.

The isolated failure testing environment has been removed successfully.

The normal PHP development server remains available on port 8080.

## Overall QA Result - Historical Assessment (4 December 2026)

| Metric | Result |
|---|---:|
| Total Test Cases | 5 |
| Passed | 4 |
| Failed | 1 |
| Blocked | 0 |
| Not Run | 0 |
| Test Execution Rate | 100% |
| Test Pass Rate | 80% |
| Confirmed Bugs Assigned Directly to ST-01 | 1 |
| Open Bugs Assigned Directly to ST-01 | 1 |
| Closed Bugs Assigned Directly to ST-01 | 0 |

### Historical Subtask Status: Fail

The employee dashboard backend endpoint was successfully located and inspected.

The corrected developer endpoint was integrated into QA3.

The updated endpoint dependency imports resolved successfully.

The relevant PHP implementation and configuration files passed syntax verification.

The updated local database credentials configuration was established successfully.

The shared database connection successfully connected to the existing attendance_db development database.

An authenticated employee with an open attendance record received HTTP 200 with valid JSON and IN status.

An authenticated employee with a completed attendance record received HTTP 200 with valid JSON and OUT status.

Unsupported POST requests were rejected with HTTP 405, a valid JSON error response and the Allow: GET header.

The relocated employee dashboard endpoint was accessible through the local PHP development server.

The original direct endpoint returned HTTP 404 following its removal.

The normal successful endpoint behaviour was verified within the tested local backend environment.

However, isolated database connection failure testing confirmed that the employee dashboard endpoint does not consistently preserve its expected JSON response format.

The endpoint returned HTTP 500 and declared application/json as its response Content-Type.

The actual response body contained the plain-text message:

```text
A database error occurred.
```

The response body was not valid JSON.

The shared database connection implementation directly terminated PHP execution before the dashboard endpoint could generate its intended JSON error response.

The database connection failure was confirmed through server-side logs.

No sensitive database connection details were exposed in the client response.

The issue has been documented as BUG-S2-22-01.

Four of the five planned ST-01 test cases passed.

One test case failed.

The subtask cannot receive an unconditional Pass result because the confirmed failure violates the expected API error response contract.

The successful test cases remain valid within their individual tested scenarios.

The Fail classification does not indicate that the entire employee dashboard endpoint is non-functional.

The isolated failure testing environment was stopped and removed successfully.

The normal endpoint remained accessible following cleanup.

The normal database connection remained operational.

No unexpected repository changes were reported.

The completed testing establishes that the employee dashboard endpoint supports successful authenticated IN and OUT responses, rejects the tested unsupported HTTP method and operates at its relocated implementation location.

It also establishes that database connection failure handling requires correction.

The completed ST-01 testing provides supporting evidence for the endpoint availability and attendance status portions of AC-02.

It does not independently establish complete compliance with AC-01, AC-02, AC-05 or AC-06.

Detailed employee data isolation, attendance calculations, API documentation and session handling requirements remain subject to their corresponding subtask assessments.

The completed testing does not establish that the employee dashboard is ready for production deployment or final integration sign-off.

Initial testing was completed on 3 December 2026 against revision 4d5fc60.

Updated endpoint regression testing and isolated database failure testing were completed on 4 December 2026 against revision 1fc51eb.

The final ST-01 assessment is based on the updated tested implementation.

Documentation was prepared on 4 December 2026 using the recorded testing results.

Repeated executions of existing test scenarios have not been counted as additional formal test cases.

At the conclusion of the 4 December 2026 assessment,
BUG-S2-22-01 remained open pending developer correction
and successful QA retesting.

The subsequent correction and regression assessment
are documented below.

## Overall QA Result - Latest Assessment (5 December 2026)

### Test Case Metrics

| Metric | Historical Assessment | Latest Assessment |
|---|---:|---:|
| Total Test Cases | 5 | 5 |
| Passed | 4 | 2 |
| Failed | 1 | 0 |
| Blocked | 0 | 3 |
| Not Run | 0 | 0 |
| Test Execution Rate | 100% | 40% |
| Executed Test Pass Rate | 80% | 100% |
| Overall Test Pass Rate | 80% | 40% |
| Confirmed Bugs Assigned Directly to ST-01 | 1 | 1 |
| Open Bugs Assigned Directly to ST-01 | 1 | 1 |
| Closed Bugs Assigned Directly to ST-01 | 0 | 0 |

### Metric Definitions

- Test Execution Rate = (Passed + Failed) / Total Test Cases.
- Executed Test Pass Rate = Passed / (Passed + Failed).
- Overall Test Pass Rate = Passed / Total Test Cases.

Blocked test cases are excluded from the executed
test pass rate but remain included in the total
planned test case count.

Partially completed regression scenarios are classified
as Blocked when their complete verification requirements
have not been satisfied.

The latest executed test pass rate of 100% does not
indicate complete subtask approval.

Three of the five formal test cases remain blocked
for complete latest regression verification.

### Latest Test Case Results

| Test Case | Latest Status | Assessment |
|---|---|---|
| TC-01 | Blocked | Authenticated IN response not reverified |
| TC-02 | Blocked | Authenticated OUT response not reverified |
| TC-03 | Pass | Unsupported POST request correctly rejected |
| TC-04 | Blocked | Relocated endpoint accessible; complete regression verification outstanding |
| TC-05 | Pass | Original database failure response defect corrected |

### Bug Retest Metrics

| Metric | Result |
|---|---:|
| Total Bug Retest Criteria | 9 |
| Passed | 8 |
| Failed | 0 |
| Blocked | 1 |
| Not Run | 0 |
| Retest Completion Rate | 88.89% |
| Executed Retest Pass Rate | 100% |

The bug retest metrics are recorded separately from
the five formal ST-01 test cases.

They represent supporting verification criteria
associated with BUG-S2-22-01.

They must not be added to the formal ST-01 test case
count.

The detailed retest criteria and their individual
outcomes are maintained in the linked bug report.

### Acceptance Criteria Traceability

| Requirement | Latest ST-01 Assessment |
|---|---|
| AC-01 | Partial supporting evidence; detailed assessment under ST-02 and ST-08 |
| AC-02 | Historical authenticated responses passed; latest authenticated regression blocked |
| AC-05 | Partial supporting evidence; complete API contract assessment under ST-07 |
| AC-06 | Unauthenticated request handling verified; complete session validation and expiration assessment under ST-02 |
| Definition of Done | Not fully satisfied |

ST-01 provides supporting evidence for the related
ticket acceptance criteria.

It does not independently establish complete
compliance with those requirements.

### Final Subtask Status: Blocked

The original ST-01 assessment identified a confirmed
database failure response defect.

The employee dashboard endpoint returned HTTP 500
with a JSON Content-Type header but a plain-text
response body.

The defect was documented as BUG-S2-22-01.

The developer subsequently corrected the shared
database connection failure handler.

The corrected implementation was integrated into
QA3 and retested on 5 December 2026 against:

39817dcbd0fef24026945c35d46eefa3714ba24c

The original database connection failure scenario
was successfully reproduced against the corrected
implementation.

The original response formatting defect did not recur.

The corrected endpoint returned HTTP 500 with a
generic JSON error object.

Sensitive database connection information was not
exposed in the HTTP response.

Internal database failure logging remained available.

The original defect correction is therefore verified
within the tested connection refusal scenario.

Normal database connectivity was also verified.

All twelve checks in the database connectivity
verification script passed.

Unauthenticated GET requests returned HTTP 401
with a JSON error response.

Unsupported POST requests returned HTTP 405
with a JSON error response and the Allow: GET header.

The isolated testing environment was removed
successfully.

The normal development environment remained available.

However, successful authenticated IN and OUT dashboard
responses could not be reverified against the latest
implementation.

The required authenticated testing preconditions
could not be established.

The available login credentials did not result in
successful authentication.

The cause was not independently established.

This observation does not constitute a newly confirmed
application defect.

Complete endpoint relocation regression verification
also remains outstanding because authenticated execution
and the obsolete direct endpoint were not independently
retested.

The historical successful authenticated test results
remain preserved.

No new ST-01 application defects were confirmed
during the latest retest.

The latest ST-01 status is Blocked rather than Fail
because the original confirmed failure was corrected,
but the remaining regression requirements could not
be completed.

The subtask cannot receive an unconditional Pass
until the outstanding regression verification has
been completed.

### Bug Closure Decision

| Bug ID | Original Defect Correction | Current Status |
|---|---|---|
| BUG-S2-22-01 | Verified | Open |
| BUG-S2-03-02 | Partial supporting verification | Open |

BUG-S2-22-01 remains Open because normal authenticated
dashboard regression testing remains outstanding.

BUG-S2-03-02 remains Open because its original
database authentication failure scenario has not
been independently retested.

The successful CLI connection refusal test does
not automatically establish that the original
database authentication failure defect is resolved.

Only QA may close these bugs after the applicable
closure requirements have been satisfied.

## Notes

- Historical test execution records have been preserved.
- Historical and latest test metrics are recorded separately.
- Repeated test executions are not counted as additional formal test cases.
- The original database failure response defect correction has been verified.
- Automated JSON parser verification was not independently recorded during the latest failure retest.
- Normal authenticated dashboard regression testing remains blocked.
- The cause of the unsuccessful login attempts remains unconfirmed.
- Developer assistance with authentication setup and test credentials will be requested during the consolidated S2-22 handover.
- The obsolete direct endpoint requires independent regression verification.
- BUG-S2-22-01 remains Open.
- BUG-S2-03-02 remains Open.
- No additional ST-01 bugs were confirmed during the latest retest.
- Frontend behaviour and deployed routing were not independently verified.
- Production readiness and final integration approval are outside this subtask assessment.
- Historical commands and terminal excerpts are reconstructed from earlier testing records unless independently verified verbatim.
- No additional application testing was performed during this documentation update.

**Historical Subtask Status: Fail**

**Original Defect Correction: Verified**

**Current Subtask Status: Blocked**

**BUG-S2-22-01 Status: Open**
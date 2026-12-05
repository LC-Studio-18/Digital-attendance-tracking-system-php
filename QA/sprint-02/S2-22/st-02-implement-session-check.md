# S2-22 — ST-02: Implement Session Check

## 1. Information

| Field | Details |
|---|---|
| Project | Digital Attendance Tracking System |
| Team | Team 3 |
| Sprint | Sprint 2 |
| Ticket ID | S2-22 |
| Ticket | Employee dashboard endpoints |
| Subtask ID | ST-02 |
| Subtask | Implement session check |
| Developer | Migcobo (endpoint owner; specific subtask assignment unconfirmed) |
| QA Tester | Aviv Arendse |
| QA Branch | QA3 |
| Related Requirements | AC-01, AC-06 |
| Current QA Status | Fail |
| Total Test Cases | 14 |
| Passed | 8 |
| Failed | 4 |
| Blocked | 2 |
| Not Run | 0 |
| Confirmed Defects | 2 |
| Execution Coverage | 85.71% |
| Executed Test Pass Rate | 66.67% |

---

## 2. Objective

Verify that the Employee Dashboard API correctly authenticates requests using server-side PHP sessions before returning protected employee attendance information.

The endpoint must derive the employee's identity from the authenticated session rather than trusting identifiers supplied through URL parameters or request bodies.

The testing also evaluates whether malformed, incomplete, invalidated and nonexistent-account sessions are rejected appropriately.

The objective is to establish that:

- Requests without authenticated sessions are rejected.
- Invalid session cookies are rejected.
- Valid authenticated sessions are accepted.
- Employee information is associated with the correct session identity.
- Missing and malformed staff identifiers are rejected.
- Non-positive staff identifiers are rejected.
- Incomplete authentication sessions are rejected.
- Sessions referencing nonexistent accounts are rejected.
- Sessions referencing deactivated accounts are rejected.
- Destroyed sessions cannot be reused.
- Expired sessions are rejected.
- Authentication failures return appropriate HTTP status codes.
- Authentication error responses contain valid JSON.
- Authentication failures do not expose protected employee information.
- Sensitive internal error details are not exposed to API consumers.

---

## 3. Acceptance Criteria

### 3.1 AC-01 — Session-based employee identity

The Employee Dashboard must return attendance information belonging only to the authenticated employee.

The staff identifier must be obtained from the server-side session.

The endpoint must not trust staff identifiers supplied through URL parameters or request bodies.

### 3.2 AC-06 — Invalid or expired sessions

Requests associated with invalid or expired authentication sessions must be rejected with HTTP 401 Unauthorized and an appropriate JSON error response.

Expected authentication error:

```json
{
    "error": "Not authenticated"
}
```

### 3.3 Shared authentication requirements

The shared authentication guard establishes additional authentication validation requirements relevant to this subtask.

These include:

- Presence of a valid staff identifier.
- Presence of a session role.
- Existence of the referenced staff account.
- Active account status.
- Valid database-backed role.

The missing-role, nonexistent-account and deactivated-account scenarios were included to assess consistency with the shared authentication implementation.

These scenarios are defensive authentication tests.

They do not independently establish that an external attacker can manipulate server-side session contents.

### 3.4 Scope boundaries

This subtask focuses on authentication validation within the Employee Dashboard API.

The following are outside the direct scope of this subtask:

- Full login workflow verification.
- Full logout workflow verification.
- Password validation.
- Password reset functionality.
- Session fixation testing across the complete login workflow.
- Frontend login and logout behaviour.
- Complete role-based access control testing.
- Deployment verification on xneelo.
- Full employee dashboard integration testing.
- Detailed attendance calculation verification.

Cross-user request manipulation is additionally covered under ST-08.

---

## 4. Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Request without a session cookie | HTTP 401 with valid JSON authentication error | Pass |
| TC-02 | Request with an invalid session cookie | HTTP 401 with valid JSON authentication error | Pass |
| TC-03 | Request with a valid Staff A session | HTTP 200 with Staff A's dashboard information | Pass |
| TC-04 | Request with a valid Staff B session | HTTP 200 with Staff B's dashboard information | Pass |
| TC-05 | Session without a staff identifier | HTTP 401 with valid JSON authentication error | Pass |
| TC-06 | Session containing a nonnumeric staff identifier | HTTP 401 with valid JSON authentication error | Pass |
| TC-07 | Session containing staff ID zero | HTTP 401 with valid JSON authentication error | Fail |
| TC-08 | Session containing a negative staff identifier | HTTP 401 with valid JSON authentication error | Fail |
| TC-09 | Session containing a valid numeric-string staff identifier | HTTP 200 with the correct employee's dashboard information | Pass |
| TC-10 | Session containing a valid staff identifier but no role | HTTP 401 with no protected employee information | Fail |
| TC-11 | Session referencing a nonexistent staff account | HTTP 401 with valid JSON authentication error | Fail |
| TC-12 | Session referencing a deactivated staff account | HTTP 401 with valid JSON authentication error | Blocked |
| TC-13 | Reuse of a previously valid but destroyed session | HTTP 401 with no protected employee information | Pass |
| TC-14 | Request using an expired session | HTTP 401 with valid JSON authentication error | Blocked |

Full test case references use the following convention:

```text
S2-22 ST-02 TC-01
S2-22 ST-02 TC-02
...
S2-22 ST-02 TC-14
```

Test case statuses represent the latest assessed result for each distinct scenario.

Repeated regression checks are not counted as additional test cases.

---

## 5. Linked Bugs

| Bug ID | Description | Related Test Cases | Proposed Severity | Status |
|---|---|---|---|---|
| BUG-S2-22-02 | Non-positive session staff identifiers return HTTP 500 instead of HTTP 401 | TC-07, TC-08 | Medium | Open |
| BUG-S2-22-03 | Dashboard accepts incomplete or nonexistent-account authentication sessions | TC-10, TC-11 | High | Open |

### 5.1 BUG-S2-22-02

Planned bug report:

`bugs/BUG-S2-22-02.md`

The endpoint accepts staff identifiers of zero and negative one during its initial session validation.

The dashboard query functions subsequently reject these identifiers by throwing an exception.

The endpoint converts the exception into HTTP 500 instead of rejecting the invalid authentication state with HTTP 401.

### 5.2 BUG-S2-22-03

Planned bug report:

`bugs/BUG-S2-22-03.md`

The endpoint accepts incomplete authentication sessions and sessions referencing nonexistent staff accounts.

A session containing a valid staff identifier but no role receives protected employee dashboard information.

A session referencing a nonexistent account receives HTTP 200 and an empty dashboard payload.

### 5.3 Bug grouping decision

The failures are grouped into two proposed bug reports.

BUG-S2-22-02 concerns incorrect rejection and error classification for invalid staff identifiers.

BUG-S2-22-03 concerns acceptance of authentication states that do not satisfy the shared authentication requirements.

Although both defects may be addressed through a common authentication guard, their observed behaviour, security implications and retest requirements differ.

The severity classifications remain proposed QA assessments.

The separate bug reports are pending creation at the time of preparing this subtask report.

---

## 6. Related Bugs

| Bug ID | Description | Relationship |
|---|---|---|
| BUG-S2-22-01 | Dashboard database connection failure returns a non-JSON response | Related API error-handling defect documented under ST-01 |
| BUG-S2-03-02 | Database connection test returns a successful CLI exit code when the connection fails | Related shared database error-handling behaviour |

These related defects are not counted as newly discovered ST-02 bugs.

BUG-S2-22-01 must also be considered when integrating the shared authentication guard because the guard performs database-backed account validation.

Database connection failures must not introduce non-JSON responses into the dashboard authentication flow.

---

## 7. Related Findings

| Finding | Description | Classification |
|---|---|---|
| Shared authentication guard not reused | Dashboard implements independent session validation | Source code finding supported by runtime failures |
| Active account validation absent | Dashboard does not explicitly validate active account status | Static finding; runtime verification blocked |
| Session expiration policy unconfirmed | No agreed deterministic expiration requirement available during testing | Requirements and testability gap |
| Forgotten open attendance record | Staff A's open attendance record continues accumulating hours across multiple days | Related ST-03 and ST-05 finding |
| Repeated requests to `/v1/models` | Unrelated local requests return HTTP 404 | Environmental observation |

The findings above are not counted as additional confirmed bugs unless separately investigated and documented.

---

## 8. Testing History

### 8.1 Initial authentication testing — 3 December 2026

| Field | Details |
|---|---|
| Date | 2026-12-03 |
| Tester | Aviv Arendse |
| Branch | QA3 |
| Environment | Local development environment |
| Operating System | Windows |
| Terminal | Git Bash / UCRT64 |
| PHP Version | 8.6.0 |
| MySQL Version | 8.0.46 |
| Database | attendance_db |
| Database Host | 127.0.0.1 |
| Database Port | 3307 |
| PHP Server | 127.0.0.1:8080 |
| Integrated Baseline | 4d5fc6043a98c879e517517daf6d2d30a66d6a6d |

Initial authentication testing was performed while the repository contained both the original dashboard endpoint and an additional employee dashboard endpoint.

The original endpoint was located at:

```text
backend/api/dashboard.php
```

The additional endpoint was located at:

```text
backend/api/employee/dashboard.php
```

Initial testing included:

- Requests without session cookies.
- Requests with invalid session cookies.
- Authenticated dashboard requests.
- Requests containing alternative staff identifiers.
- Verification of authentication error response formats.

The initial results provided historical authentication evidence.

Subsequent implementation changes required regression testing against the corrected endpoint.

Historical results are retained for traceability but are not counted as additional distinct ST-02 test cases.

### 8.2 Corrected endpoint regression testing — 4 December 2026

| Field | Details |
|---|---|
| Date | 2026-12-04 |
| Tester | Aviv Arendse |
| Branch | QA3 |
| Environment | Local development environment |
| Operating System | Windows |
| Terminal | Git Bash / UCRT64 |
| PHP Version | 8.6.0 |
| MySQL Version | 8.0.46 |
| Database | attendance_db |
| Database Host | 127.0.0.1 |
| Database Port | 3307 |
| PHP Server | 127.0.0.1:8080 |
| Tested Implementation Commit | 1fc51ebab4828da8da5a98b76aa9615b46a4fa9ef81 |
| Developer Endpoint Commit | 6ef8877c2bd0e5d6c7c3012231dfb3ed3ea2e255 |

The corrected endpoint was integrated into QA3.

The original dashboard endpoint was removed.

The active endpoint became:

```text
backend/api/employee/dashboard.php
```

Local API URL:

```text
http://127.0.0.1:8080/backend/api/employee/dashboard.php
```

Regression testing verified:

- Requests without authenticated sessions return HTTP 401.
- Requests with invalid session cookies return HTTP 401.
- Valid Staff A sessions return HTTP 200.
- Valid Staff B sessions return HTTP 200.
- Dashboard responses correspond to the authenticated staff identifier.
- Authentication error responses contain valid JSON.
- Session-related cache protection headers are present.

Additional cross-user request manipulation checks were performed.

Those checks are relevant to AC-01 and will be documented in detail under ST-08.

### 8.3 Extended session validation testing — 5 December 2026

| Field | Details |
|---|---|
| Date | 2026-12-05 |
| Tester | Aviv Arendse |
| Branch | QA3 |
| Environment | Personal laptop, local development environment |
| Operating System | Windows |
| Terminal | Git Bash / UCRT64 |
| PHP Version | 8.6.0 |
| MySQL Version | 8.0.46 |
| Database | attendance_db |
| Database Host | 127.0.0.1 |
| Database Port | 3307 |
| PHP Server | 127.0.0.1:8080 |
| QA HEAD | b0234f79fd7ca25d8c02faf8b83c8725b912856a |
| Tested Implementation Baseline | 1fc51ebab4828da8da5a98b76aa9615b46a4fa9ef81 |
| Timezone | Africa/Johannesburg |
| Session Storage | PHP file-based sessions |

Extended testing continued on the personal laptop after restoring the local QA environment.

The QA3 branch was synchronized with the locally recorded remote tracking branch before testing.

Existing local documentation was preserved during the environment recovery process.

The application implementation was not modified as part of the extended authentication tests.

The PHP development server was started at:

```text
2026-12-05 15:30:57 SAST
```

The extended testing covered:

- Missing staff identifiers.
- Nonnumeric staff identifiers.
- Zero staff identifiers.
- Negative staff identifiers.
- Valid numeric-string staff identifiers.
- Missing session roles.
- Nonexistent staff accounts.
- Deactivated staff account testability.
- Destroyed session reuse.
- Expired session testability.

The extended testing identified four failed test cases and two blocked test cases.

---

## 9. Implementation Files

### 9.1 Dashboard endpoint

```text
backend/api/employee/dashboard.php
```

Responsibilities relevant to ST-02:

- Start the PHP session.
- Retrieve the staff identifier from the session.
- Validate the staff identifier.
- Reject unauthenticated requests.
- Retrieve employee dashboard information.
- Return JSON responses.
- Handle application exceptions.

### 9.2 Shared session implementation

```text
backend/includes/session.php
```

Responsibilities relevant to ST-02:

- Configure and initialize PHP sessions.
- Create authenticated sessions.
- Provide shared authentication validation.
- Validate authenticated account information.
- Support session destruction.
- Provide session-related security configuration.

### 9.3 Dashboard query implementation

```text
backend/includes/dashboard-queries.php
```

Relevant functions:

```php
getStaffCurrentStatus()
getStaffHoursSummary()
getRecentAttendanceRecords()
```

These functions accept a staff identifier and retrieve attendance information associated with that identifier.

All three functions reject non-positive staff identifiers.

### 9.4 Shared database implementation

```text
backend/config/database.php
```

Responsibilities relevant to ST-02:

- Establish the PDO database connection.
- Configure database connection behaviour.
- Provide access to staff and attendance data.
- Configure the application and database timezone.

### 9.5 Local database credentials

```text
backend/config/credentials.php
```

The local credentials file was required by the corrected database implementation.

The credentials file was confirmed to be ignored and untracked during environment setup.

Credential values are intentionally excluded from this report.

### 9.6 API documentation

```text
backend/docs/api-dashboard.md
```

The API documentation was used as a reference for the expected dashboard response contract and authentication error behaviour.

The documented endpoint path and current implementation path require reconciliation as part of the API documentation review under ST-07.

---

## 10. Preconditions and Test Environment

### 10.1 Repository preconditions

Before testing:

- QA3 was the active branch.
- The corrected dashboard endpoint was available.
- The required session and query implementation files were available.
- PHP syntax checks passed for the relevant implementation files.
- The local database connection was functional.
- The required credentials file was available locally.
- Existing QA documentation was preserved.

The working tree remained clean throughout the extended session validation tests.

### 10.2 PHP environment

| Setting | Value |
|---|---|
| PHP Version | 8.6.0 |
| Session Support | Enabled |
| PDO MySQL Support | Enabled |
| Session Handler | Files |
| Strict Session Mode | Enabled |
| Session Cookie Lifetime | 0 |
| Session Garbage Collection Maximum Lifetime | 1440 seconds |
| Session Garbage Collection Probability | 1 |
| Session Garbage Collection Divisor | 1000 |

The local testing environment used a dedicated temporary session directory.

The PHP development server and PHP CLI commands were configured to use the same session storage directory.

This allowed controlled sessions to be created and tested without requiring real employee passwords.

Session identifiers are intentionally omitted from this report.

### 10.3 Database environment

| Setting | Value |
|---|---|
| Database Engine | MySQL |
| MySQL Version | 8.0.46 |
| Database | attendance_db |
| Host | 127.0.0.1 |
| Port | 3307 |
| Database Session Timezone | +02:00 |
| Application Timezone | Africa/Johannesburg |

Database inspection was performed using read-only queries.

No staff accounts were deactivated or deleted to create authentication test scenarios.

No attendance records were inserted, updated or deleted during the ST-02 testing.

### 10.4 Staff fixtures

| Staff ID | Name | Role | Account Status |
|---|---|---|---|
| 1 | Test Staff | staff | Active |
| 2 | Other Staff | staff | Active |
| 3 | Test Manager | manager | Active |
| 4 | No matching account | Not applicable | Nonexistent |

Staff ID 1 is referred to as Staff A.

Staff ID 2 is referred to as Staff B.

Staff ID 4 was selected for the nonexistent-account scenario only after a database query confirmed that no matching account existed.

No inactive staff account was available.

### 10.5 Attendance fixtures

| Record ID | Staff ID | Clock In | Clock Out |
|---|---|---|---|
| 1 | 1 | 2026-11-29 08:00:00 | 2026-11-29 16:00:00 |
| 2 | 1 | 2026-11-30 08:00:00 | 2026-11-30 17:00:00 |
| 3 | 1 | 2026-12-01 09:00:00 | 2026-12-01 17:00:00 |
| 4 | 1 | 2026-12-02 08:00:00 | NULL |
| 5 | 2 | 2026-12-01 08:00:00 | 2026-12-01 16:00:00 |

Staff A had an open attendance record.

Staff B had one completed attendance record.

These fixtures provided distinguishable dashboard responses for verifying session identity.

The relevant staff and attendance fixtures were inspected on both local testing computers.

The complete audit log contents were not independently compared between the two environments.

---

## 11. Testing Approach

### 11.1 Black-box API testing

HTTP requests were sent directly to the dashboard endpoint using cURL.

The following were inspected:

- HTTP status code.
- Content-Type header.
- JSON response body.
- Returned staff identity.
- Returned attendance records.
- Authentication error message.
- Cache-related response headers.
- Presence or absence of protected employee information.

The endpoint under test was:

```text
GET /backend/api/employee/dashboard.php
```

The requests used:

```http
Accept: application/json
```

Authenticated requests additionally supplied a PHP session cookie.

### 11.2 White-box source code inspection

Source code inspection was used to understand:

- How the endpoint obtains the staff identifier.
- How session identifiers are validated.
- Whether the shared authentication guard is used.
- How staff accounts are retrieved.
- How missing accounts are handled.
- How query functions validate staff identifiers.
- How exceptions are converted into HTTP responses.

Source code inspection was used to support runtime findings.

Static findings were not automatically treated as confirmed runtime failures.

### 11.3 Controlled session testing

Controlled sessions were created through PHP CLI commands using the same session storage directory as the development server.

Valid authentication sessions were created using the shared authenticated-session helper where appropriate.

Malformed session states were constructed using the shared session initialization function and controlled session values.

Examples included:

```php
$_SESSION = [
    "role" => "staff"
];
```

```php
$_SESSION = [
    "staff_id" => "invalid",
    "role" => "staff"
];
```

```php
$_SESSION = [
    "staff_id" => 0,
    "role" => "staff"
];
```

```php
$_SESSION = [
    "staff_id" => 1
];
```

This approach allowed the endpoint's defensive authentication behaviour to be tested independently of the login interface.

The ability to construct these sessions through local PHP CLI access does not establish that an external user can construct equivalent sessions through the deployed application.

### 11.4 Session cleanup

Temporary authenticated sessions were destroyed after the relevant tests.

Cleanup functions and shell exit traps were used during the controlled session tests.

Session cookies were excluded from captured response headers.

The destroyed-session test explicitly verified removal of the original session file.

An anonymous replacement session may be created when an invalid or destroyed cookie is submitted.

Complete removal of every anonymous temporary session file was not independently verified during this subtask.

### 11.5 Test data preservation

The testing approach deliberately avoided modifying existing database fixtures.

This decision preserved the integrity of the available attendance and staff data.

Where a required fixture was unavailable, the corresponding test was marked Blocked rather than manufacturing a passing or failing result.

### 11.6 Evidence collection

Evidence was collected from:

- cURL HTTP responses.
- PHP development server logs.
- PHP source code inspection.
- Read-only database queries.
- Session file verification.
- Git branch and working tree checks.

HTTP response timestamps are reported in GMT where taken from HTTP headers.

Local application and server timestamps are reported in SAST.

---

## 12. Baseline Authentication Implementation

**Source excerpt note:** PHP excerpts throughout this report include illustrative reconstructions of the inspected implementation. They should not be treated as verbatim source quotations unless independently verified against the tested implementation commit.

### 12.1 Endpoint session initialization

File:

```text
backend/api/employee/dashboard.php
```

Relevant lines: 49–58.

```php
startSession();

// SECURITY: staff_id comes ONLY from the session, never from URL or body.
$staffId = $_SESSION['staff_id'] ?? null;

// Valid = an int, or a string of digits only. Anything else = not logged in.
if (!is_int($staffId) && !(is_string($staffId) && ctype_digit($staffId))) {
    respond(401, ['error' => 'Not authenticated']);
}

$staffId = (int) $staffId;
```

The endpoint correctly retrieves the staff identifier from the server-side session.

It accepts integer staff identifiers and strings containing only digits.

However, the validation does not establish that:

- The integer is greater than zero.
- A session role is present.
- The staff account exists.
- The staff account is active.
- The session corresponds to an acceptable database-backed role.

### 12.2 Staff account retrieval

Relevant lines: 68–72.

```php
$nameStmt = $pdo->prepare(
    'SELECT first_name, last_name FROM staff WHERE staff_id = :staff_id'
);

$nameStmt->execute([':staff_id' => $staffId]);

$staff = $nameStmt->fetch(PDO::FETCH_ASSOC) ?: [
    'first_name' => '',
    'last_name' => ''
];
```

The endpoint retrieves the staff member's first and last names.

When no matching account is found, the endpoint substitutes empty names instead of rejecting the authentication session.

This behaviour is relevant to TC-11.

### 12.3 Dashboard query execution

Relevant lines: 145–147.

```php
$status  = getStaffCurrentStatus($pdo, $staffId);
$hours   = getStaffHoursSummary($pdo, $staffId);
$records = getRecentAttendanceRecords($pdo, $staffId);
```

The query functions receive the staff identifier accepted by the endpoint.

All three query functions contain validation rejecting non-positive staff identifiers.

### 12.4 Exception handling

Relevant lines: 183–187.

```php
} catch (Throwable $e) {
    // Real error goes to the server log; the user sees a safe message.
    error_log('[dashboard] ' . $e->getMessage());
    respond(500, ['error' => 'Something went wrong. Please try again.']);
}
```

The endpoint converts caught exceptions into HTTP 500 responses.

This prevents internal exception messages from being exposed to the API consumer.

However, invalid authentication identifiers that reach the query functions are incorrectly classified as internal server errors.

### 12.5 Shared authentication guard comparison

The shared authentication implementation contains a `requireLogin()` guard.

Earlier source code inspection established that the shared guard performs additional checks involving:

- Session staff identifier.
- Session role presence.
- Database-backed account existence.
- Active account status.
- Accepted database-backed role.

The dashboard endpoint does not call this shared guard.

This creates inconsistent authentication validation between the dashboard endpoint and the shared authentication implementation.

---

## 13. Test Execution

### 13.1 TC-01 — Request without a session cookie

#### Objective

Verify that a request without an authenticated session cannot retrieve employee dashboard information.

#### Preconditions

- PHP development server is running.
- Dashboard endpoint is accessible.
- No session cookie is supplied.

#### Test Steps

1. Send a GET request to the dashboard endpoint.
2. Include an Accept header requesting JSON.
3. Do not include a session cookie.
4. Inspect the HTTP status code.
5. Inspect the response body.
6. Verify that no employee information is returned.

#### Expected Result

```http
HTTP/1.1 401 Unauthorized
Content-Type: application/json; charset=utf-8
```

```json
{
    "error": "Not authenticated"
}
```

#### Actual Result

The endpoint returned HTTP 401 Unauthorized with a valid JSON authentication error.

No protected employee information was returned.

The corrected endpoint was verified on 4 December 2026.

A further regression smoke test was performed on 5 December 2026 after restoring the personal laptop environment.

#### Evidence

Regression response date:

```text
Sat, 05 Dec 2026 13:31:38 GMT
```

Relevant response:

```http
HTTP/1.1 401 Unauthorized
Content-Type: application/json; charset=utf-8
```

```json
{"error":"Not authenticated"}
```


Cache protection headers were present.

#### Test Result

**Pass**

#### Notes

The repeated regression check is counted under the same test case.

It is not counted as an additional passed test.

---

### 13.2 TC-02 — Request with an invalid session cookie

#### Objective

Verify that an invalid session identifier cannot be used to retrieve employee dashboard information.

#### Preconditions

- Dashboard endpoint is accessible.
- A session cookie value that does not identify an authenticated session is available.

#### Test Steps

1. Send a GET request to the dashboard endpoint.
2. Supply an invalid PHP session cookie.
3. Inspect the HTTP status code.
4. Inspect the response body.
5. Verify that no employee dashboard information is returned.

#### Expected Result

HTTP 401 Unauthorized with a valid JSON authentication error.

#### Actual Result

The corrected endpoint rejected the invalid session cookie.

HTTP 401 was returned with the expected authentication error.

No employee information was returned.

#### Evidence

Corrected endpoint regression testing was performed on 4 December 2026.

The invalid-cookie request returned:

```http
HTTP/1.1 401 Unauthorized
```

```json
{"error":"Not authenticated"}
```

#### Test Result

**Pass**

#### Notes

This scenario verifies rejection of an invalid session cookie.

It does not independently verify automatic session expiration.

---

### 13.3 TC-03 — Valid Staff A session

#### Objective

Verify that a valid authenticated Staff A session can retrieve the correct employee dashboard information.

#### Preconditions

- Staff ID 1 exists.
- Staff ID 1 is active.
- Staff ID 1 has the staff role.
- Staff A has attendance records.
- A controlled authenticated session can be created.

#### Test Steps

1. Create an authenticated session for staff ID 1.
2. Assign the staff role.
3. Send a GET request using the resulting session cookie.
4. Inspect the HTTP status code.
5. Verify the returned staff identity.
6. Verify the returned attendance record identifiers.
7. Verify that Staff B's attendance record is not returned.

#### Expected Result

HTTP 200 with valid JSON containing Staff A's dashboard information.

Expected staff identity:

```json
{
    "first_name": "Test",
    "last_name": "Staff"
}
```

Expected attendance status:

```text
IN
```

Expected recent attendance record identifiers:

```text
4, 3, 2, 1
```

#### Actual Result

The endpoint returned HTTP 200.

Staff A's correct identity and attendance records were returned.

Staff B's attendance record was not present.

#### Evidence

Corrected endpoint response generated at:

```text
2026-12-04 11:58:01 SAST
```

Relevant response fields:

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
    "generated_at": "2026-12-04 11:58:01"
}
```

Returned recent attendance record identifiers:

```text
4, 3, 2, 1
```

#### Test Result

**Pass**

#### Notes

This test verifies authenticated access and correct staff identity.

The reported hours are not independently signed off under this test case.

The treatment of forgotten open attendance records remains subject to ST-03 and ST-05 verification.

---

### 13.4 TC-04 — Valid Staff B session

#### Objective

Verify that a valid authenticated Staff B session can retrieve the correct employee dashboard information.

#### Preconditions

- Staff ID 2 exists.
- Staff ID 2 is active.
- Staff ID 2 has the staff role.
- Staff B has a completed attendance record.

#### Test Steps

1. Create an authenticated session for staff ID 2.
2. Assign the staff role.
3. Send a GET request using the session cookie.
4. Inspect the HTTP status code.
5. Verify the returned staff identity.
6. Verify the returned attendance records.
7. Verify that Staff A's records are not returned.

#### Expected Result

HTTP 200 with Staff B's dashboard information.

Expected staff identity:

```json
{
    "first_name": "Other",
    "last_name": "Staff"
}
```

Expected attendance status:

```text
OUT
```

Expected recent attendance record identifier:

```text
5
```

#### Actual Result

The endpoint returned HTTP 200.

The response contained Staff B's correct identity, OUT status and attendance record 5.

Staff A's attendance records were not returned.

#### Evidence

Corrected endpoint response generated at:

```text
2026-12-04 12:15:08 SAST
```

Relevant response fields:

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
    "generated_at": "2026-12-04 12:15:08"
}
```

Returned recent attendance record identifier:

```text
5
```

#### Test Result

**Pass**

#### Notes

Staff B was also used during the destroyed-session test on 5 December 2026.

That later test provided additional authenticated-access regression evidence without increasing the distinct test case count.

---

### 13.5 TC-05 — Session without a staff identifier

#### Objective

Verify that a session containing a role but no staff identifier is rejected.

#### Preconditions

- Dedicated local session storage is available.
- A controlled PHP session can be created.

#### Test Session

```php
$_SESSION = [
    "role" => "staff"
];
```

#### Test Steps

1. Initialize a PHP session.
2. Set the session role to staff.
3. Do not set a staff identifier.
4. Save the session.
5. Send a GET request using the session cookie.
6. Inspect the response.
7. Destroy the temporary session.

#### Expected Result

HTTP 401 Unauthorized.

```json
{
    "error": "Not authenticated"
}
```

No employee dashboard information should be returned.

#### Actual Result

The endpoint returned HTTP 401 Unauthorized.

The response contained the expected JSON authentication error.

No protected employee information was returned.

#### Evidence

Batch:

```text
10B.3
```

Scenario:

```text
missing_staff_id
```

HTTP response:

```http
HTTP/1.1 401 Unauthorized
Date: Sat, 05 Dec 2026 13:32:12 GMT
Connection: close
X-Powered-By: PHP/8.6.0
Content-Type: application/json; charset=utf-8
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
```

Response body:

```json
{"error":"Not authenticated"}
```


#### Test Result

**Pass**

#### Notes

The missing staff identifier resolves to null and fails the endpoint's initial type validation.

The response is consistent with the expected authentication behaviour.

---

### 13.6 TC-06 — Nonnumeric staff identifier

#### Objective

Verify that a session containing a nonnumeric staff identifier is rejected.

#### Test Session

```php
$_SESSION = [
    "staff_id" => "invalid",
    "role" => "staff"
];
```

#### Test Steps

1. Initialize a controlled PHP session.
2. Set the staff identifier to the string `invalid`.
3. Set the role to staff.
4. Save the session.
5. Send a GET request using the session cookie.
6. Inspect the response.
7. Destroy the temporary session.

#### Expected Result

HTTP 401 Unauthorized with a valid JSON authentication error.

#### Actual Result

The endpoint returned HTTP 401 Unauthorized.

No employee dashboard information was returned.

#### Evidence

Batch:

```text
10B.3
```

Scenario:

```text
invalid_staff_id
```

HTTP response:

```http
HTTP/1.1 401 Unauthorized
Date: Sat, 05 Dec 2026 13:32:12 GMT
Connection: close
X-Powered-By: PHP/8.6.0
Content-Type: application/json; charset=utf-8
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
```

Response body:

```json
{"error":"Not authenticated"}
```


#### Test Result

**Pass**

#### Notes

The endpoint correctly rejects a string that does not contain only digits.

The test output was supplied again during the testing conversation.

The duplicate output was not treated as an additional test execution result.

---

### 13.7 TC-07 — Zero staff identifier

#### Objective

Verify that staff ID zero is rejected during authentication.

#### Test Session

```php
$_SESSION = [
    "staff_id" => 0,
    "role" => "staff"
];
```

#### Test Steps

1. Initialize a controlled PHP session.
2. Set the staff identifier to integer zero.
3. Set the role to staff.
4. Save the session.
5. Send a GET request using the session cookie.
6. Inspect the HTTP status code.
7. Inspect the JSON response.
8. Review the corresponding server logs.
9. Destroy the temporary session.

#### Expected Result

```http
HTTP/1.1 401 Unauthorized
```

```json
{"error":"Not authenticated"}
```

The request should be rejected as an invalid authentication session.

#### Actual Result

The endpoint returned HTTP 500 Internal Server Error.

The response contained a generic JSON server error.

No employee dashboard information was returned.

#### Evidence

Batch:

```text
10B.4
```

Scenario:

```text
staff_id = 0
```

HTTP response:

```http
HTTP/1.1 500 Internal Server Error
Date: Sat, 05 Dec 2026 14:34:02 GMT
Connection: close
X-Powered-By: PHP/8.6.0
Content-Type: application/json; charset=utf-8
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
```

Response body:

```json
{"error":"Something went wrong. Please try again."}
```

Corresponding server logs:

```text
[Sat Dec  5 16:34:02 2026] 127.0.0.1:61092 Accepted
[Sat Dec  5 16:34:02 2026] [dashboard] Invalid staff ID.
[Sat Dec  5 16:34:02 2026] 127.0.0.1:61092 [500]: GET /backend/api/employee/dashboard.php
[Sat Dec  5 16:34:02 2026] 127.0.0.1:61092 Closing
```

#### Test Result

**Fail**

#### Linked Bug

```text
BUG-S2-22-02
```

#### Notes

The endpoint incorrectly accepts zero during its initial staff identifier validation because zero is an integer.

A downstream dashboard query function rejects the invalid identifier.

The endpoint catches the exception and returns HTTP 500.

The JSON response format and generic error message are appropriate for an internal server error, but the authentication failure is incorrectly classified.

---

### 13.8 TC-08 — Negative staff identifier

#### Objective

Verify that a negative staff identifier is rejected during authentication.

#### Test Session

```php
$_SESSION = [
    "staff_id" => -1,
    "role" => "staff"
];
```

#### Test Steps

1. Initialize a controlled PHP session.
2. Set the staff identifier to integer negative one.
3. Set the role to staff.
4. Save the session.
5. Send a GET request using the session cookie.
6. Inspect the HTTP status code.
7. Inspect the JSON response.
8. Review the corresponding server logs.
9. Destroy the temporary session.

#### Expected Result

HTTP 401 Unauthorized with a valid JSON authentication error.

#### Actual Result

The endpoint returned HTTP 500 Internal Server Error.

The response contained a generic JSON server error.

No protected employee information was returned.

#### Evidence

Batch:

```text
10B.4
```

Scenario:

```text
staff_id = -1
```

HTTP response:

```http
HTTP/1.1 500 Internal Server Error
Date: Sat, 05 Dec 2026 14:34:02 GMT
Connection: close
X-Powered-By: PHP/8.6.0
Content-Type: application/json; charset=utf-8
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
```

Response body:

```json
{"error":"Something went wrong. Please try again."}
```

Corresponding server logs:

```text
[Sat Dec  5 16:34:02 2026] 127.0.0.1:61094 Accepted
[Sat Dec  5 16:34:02 2026] [dashboard] Invalid staff ID.
[Sat Dec  5 16:34:02 2026] 127.0.0.1:61094 [500]: GET /backend/api/employee/dashboard.php
[Sat Dec  5 16:34:02 2026] 127.0.0.1:61094 Closing
```

#### Test Result

**Fail**

#### Linked Bug

```text
BUG-S2-22-02
```

#### Notes

The negative identifier passes the endpoint's integer type check.

The downstream query validation rejects the identifier.

The failure shares the same established validation defect as TC-07.

The two failed test cases are therefore associated with one proposed bug report.

---

### 13.9 TC-09 — Valid numeric-string staff identifier

#### Objective

Verify that a valid staff identifier stored as a numeric string is accepted.

The endpoint explicitly supports strings containing only digits.

#### Test Session

```php
$_SESSION = [
    "staff_id" => "1",
    "role" => "staff"
];
```

#### Test Steps

1. Initialize a controlled PHP session.
2. Set the staff identifier to string `"1"`.
3. Set the role to staff.
4. Save the session.
5. Send a GET request using the session cookie.
6. Inspect the HTTP status code.
7. Verify the returned employee identity.
8. Verify the returned attendance records.
9. Destroy the temporary session.

#### Expected Result

HTTP 200 with Staff A's correct dashboard information.

#### Actual Result

The endpoint accepted the numeric-string staff identifier.

HTTP 200 was returned with Staff A's correct identity and attendance records.

#### Evidence

Batch:

```text
10B.5
```

Scenario:

```text
numeric_string_staff_id
```

HTTP response:

```http
HTTP/1.1 200 OK
Date: Sat, 05 Dec 2026 14:42:37 GMT
Connection: close
X-Powered-By: PHP/8.6.0
Content-Type: application/json; charset=utf-8
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
```

Response body:

```json
{
    "staff": {
        "first_name": "Test",
        "last_name": "Staff"
    },
    "status": "IN",
    "hours": {
        "today": 16.71,
        "week": 97.71
    },
    "days_present": 2,
    "attendance_rate": 50,
    "chart": {
        "labels": ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
        "hours": [9, 8, 16, 24, 24, 16.71, 0]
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
    "generated_at": "2026-12-05 16:42:37"
}
```

#### Test Result

**Pass**

#### Notes

The endpoint converts the accepted numeric string into an integer before querying the database.

The returned staff identity and attendance records correspond to staff ID 1.

The weekly chart values are mathematically consistent with the returned weekly hours:

```text
9 + 8 + 16 + 24 + 24 + 16.71 + 0 = 97.71
```

However, the open attendance record continues accumulating hours across multiple days.

Whether this behaviour satisfies the agreed attendance business rules remains unresolved.

This test does not establish a passing result for ST-03 or ST-05.

---

### 13.10 TC-10 — Missing session role

#### Objective

Verify that an incomplete authentication session containing a staff identifier but no role is rejected.

#### Test Session

```php
$_SESSION = [
    "staff_id" => 1
];
```

#### Test Steps

1. Initialize a controlled PHP session.
2. Set the staff identifier to integer 1.
3. Do not set a session role.
4. Save the session.
5. Send a GET request using the session cookie.
6. Inspect the HTTP status code.
7. Inspect whether employee information is returned.
8. Destroy the temporary session.

#### Expected Result

HTTP 401 Unauthorized with a valid JSON authentication error.

No protected employee dashboard information should be returned.

The expected result is based on the shared authentication guard's session requirements.

#### Actual Result

The endpoint returned HTTP 200 OK.

The response contained Staff A's complete dashboard information despite the absence of a session role.

#### Evidence

Batch:

```text
10B.5
```

Scenario:

```text
missing_role
```

HTTP response:

```http
HTTP/1.1 200 OK
Date: Sat, 05 Dec 2026 14:42:38 GMT
Connection: close
X-Powered-By: PHP/8.6.0
Content-Type: application/json; charset=utf-8
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
```

Response body:

```json
{
    "staff": {
        "first_name": "Test",
        "last_name": "Staff"
    },
    "status": "IN",
    "hours": {
        "today": 16.71,
        "week": 97.71
    },
    "days_present": 2,
    "attendance_rate": 50,
    "chart": {
        "labels": ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
        "hours": [9, 8, 16, 24, 24, 16.71, 0]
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
    "generated_at": "2026-12-05 16:42:38"
}
```

#### Test Result

**Fail**

#### Linked Bug

```text
BUG-S2-22-03
```

#### Notes

The response demonstrates that the endpoint does not require a session role before returning protected employee dashboard information.

The returned information includes:

- Employee identity.
- Attendance status.
- Daily attendance hours.
- Weekly attendance hours.
- Attendance rate.
- Attendance chart.
- Recent attendance records.
- Attendance correction indicators.

The endpoint's authentication validation is therefore inconsistent with the shared authentication guard.

The session was deliberately constructed through local PHP CLI access.

This test does not establish that an unauthenticated external attacker can create or manipulate equivalent server-side session data.

It does establish that the endpoint accepts an incomplete authentication state when such a state exists.

---

### 13.11 TC-11 — Nonexistent staff account

#### Objective

Verify that a session referencing a staff account that does not exist is rejected.

#### Preconditions

The selected staff identifier must not correspond to an existing database account.

A read-only database query was executed before creating the test session.

```sql
SELECT COUNT(*)
FROM staff
WHERE staff_id = 4;
```

Actual precondition output:

```text
Staff ID 4 matching accounts: 0
```

The precondition was satisfied.

#### Test Session

```php
$_SESSION = [
    "staff_id" => 4,
    "role" => "staff"
];
```

#### Test Steps

1. Verify that staff ID 4 does not exist.
2. Initialize a controlled PHP session.
3. Set the staff identifier to integer 4.
4. Set the role to staff.
5. Save the session.
6. Send a GET request using the session cookie.
7. Inspect the HTTP status code.
8. Inspect the response body.
9. Destroy the temporary session.

#### Expected Result

HTTP 401 Unauthorized with a valid JSON authentication error.

The nonexistent account must not be treated as an authenticated employee.

#### Actual Result

The endpoint returned HTTP 200 OK.

The response contained an empty staff identity, OUT status, zero attendance metrics and an empty attendance record array.

#### Evidence

Batch:

```text
10B.6
```

Scenario:

```text
nonexistent staff account (ID 4)
```

HTTP response:

```http
HTTP/1.1 200 OK
Date: Sat, 05 Dec 2026 14:44:10 GMT
Connection: close
X-Powered-By: PHP/8.6.0
Content-Type: application/json; charset=utf-8
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
```

Response body:

```json
{
    "staff": {
        "first_name": "",
        "last_name": ""
    },
    "status": "OUT",
    "hours": {
        "today": 0,
        "week": 0
    },
    "days_present": 0,
    "attendance_rate": 0,
    "chart": {
        "labels": ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
        "hours": [0, 0, 0, 0, 0, 0, 0]
    },
    "recent_records": [],
    "generated_at": "2026-12-05 16:44:10"
}
```

#### Test Result

**Fail**

#### Linked Bug

```text
BUG-S2-22-03
```

#### Notes

The endpoint does not reject the request when the staff account lookup returns no matching record.

Instead, it substitutes empty staff names and continues generating the dashboard response.

No existing employee's private information was exposed in this scenario.

The defect is the acceptance of an authentication session referencing a nonexistent account.

This scenario is also relevant to stale sessions associated with accounts that have subsequently been removed.

The test used a controlled nonexistent-account session rather than deleting an existing account.

---

### 13.12 TC-12 — Deactivated staff account

#### Objective

Verify that a session referencing a deactivated staff account cannot retrieve employee dashboard information.

#### Required Preconditions

- A staff account exists.
- The staff account is inactive.
- A controlled session references the inactive account.
- The endpoint is accessible.

#### Planned Test Steps

1. Identify an inactive staff account in an authorized test environment.
2. Confirm the account's inactive status using a read-only database query.
3. Create a controlled session referencing the inactive account.
4. Send a GET request using the session cookie.
5. Inspect the HTTP status code.
6. Inspect whether employee dashboard information is returned.
7. Destroy the temporary session.

#### Expected Result

HTTP 401 Unauthorized with a valid JSON authentication error.

No protected employee information should be returned.

The expected result is based on the shared authentication guard's active-account validation.

#### Actual Result

The runtime test was not executed.

All available staff accounts were active.

No inactive-account fixture was available.

#### Source Code Observation

The dashboard endpoint does not explicitly validate the staff account's active status.

Its staff account query retrieves only:

```sql
SELECT first_name, last_name
FROM staff
WHERE staff_id = :staff_id
```

The endpoint does not use the shared authentication guard.

This indicates a potential active-account validation gap.

However, the runtime behaviour has not been verified.

#### Test Result

**Blocked**

#### Blocker

```text
No inactive staff account available in the local test database.
```

#### Unblocking Requirements

- Provide an authorized inactive-account test fixture; or
- Provide an isolated database environment in which the required fixture can safely be created.

#### Notes

Existing staff accounts were not deactivated solely to complete this test.

No database modifications were performed.

The static finding must not be reported as an independently confirmed runtime failure.

TC-12 should be included in the retest scope for BUG-S2-22-03 when an appropriate fixture becomes available.

---

### 13.13 TC-13 — Destroyed session

#### Objective

Verify that a previously valid session cannot be reused after its corresponding server-side session has been destroyed.

#### Preconditions

- Staff ID 2 exists and is active.
- A valid controlled authenticated session can be created.
- PHP file-based session storage is available.
- The PHP CLI and development server use the same session directory.

#### Test Session

```php
startAuthenticatedSession([
    "staff_id" => 2,
    "role" => "staff"
]);
```

#### Test Steps

1. Create an authenticated session for Staff B.
2. Save the session identifier.
3. Send a GET request using the session cookie.
4. Confirm HTTP 200 and the correct employee information.
5. Reopen the original session using PHP CLI.
6. Confirm that the original session identifier is available.
7. Clear the session contents.
8. Destroy the server-side session.
9. Verify that the original session file no longer exists.
10. Resubmit the original session cookie to the dashboard endpoint.
11. Inspect the HTTP status code.
12. Verify that protected employee information is no longer returned.

#### Expected Result

Before session destruction:

```http
HTTP/1.1 200 OK
```

After session destruction:

```http
HTTP/1.1 401 Unauthorized
```

```json
{"error":"Not authenticated"}
```

The original server-side session file should no longer exist.

#### Actual Result

All three test stages produced the expected results.

The valid session initially returned Staff B's dashboard information.

The original session was successfully destroyed.

The original session file no longer existed.

Reusing the destroyed session cookie returned HTTP 401 Unauthorized.

#### Evidence — Stage 1

Batch:

```text
10B.8
```

Stage:

```text
Valid session before destruction
```

HTTP response:

```http
HTTP/1.1 200 OK
Date: Sat, 05 Dec 2026 14:45:07 GMT
Connection: close
X-Powered-By: PHP/8.6.0
Content-Type: application/json; charset=utf-8
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
```

Response body:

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
        "labels": ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
        "hours": [0, 8, 0, 0, 0, 0, 0]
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
    "generated_at": "2026-12-05 16:45:07"
}
```

#### Evidence — Stage 2

Stage:

```text
Destroy server-side session
```

Actual terminal output:

```text
Session destroyed successfully
Original session file no longer exists
```

The session destruction command verified that the original session identifier was available before destruction.

It also verified that the original session file no longer existed after destruction.

#### Evidence — Stage 3

Stage:

```text
Reuse destroyed session cookie
```

HTTP response:

```http
HTTP/1.1 401 Unauthorized
Date: Sat, 05 Dec 2026 14:45:08 GMT
Connection: close
X-Powered-By: PHP/8.6.0
Content-Type: application/json; charset=utf-8
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
```

Response body:

```json
{"error":"Not authenticated"}
```

#### Test Result

**Pass**

#### Notes

The test confirms that the dashboard rejects a previously valid session cookie when its corresponding server-side session has been destroyed.

The test does not establish that the application's logout endpoint correctly destroys sessions.

It also does not establish that sessions automatically expire after a specified duration.

Those behaviours require separate verification.

---

### 13.14 TC-14 — Expired session

#### Objective

Verify that an authentication session is rejected after reaching its configured expiration condition.

#### Required Preconditions

- A valid authenticated session exists.
- The session expiration policy is defined.
- The expiration condition can be reproduced deterministically.
- The expected HTTP response is agreed.

#### Planned Test Steps

1. Obtain the agreed session expiration policy.
2. Create a valid authenticated session.
3. Verify that the dashboard initially returns HTTP 200.
4. Allow or cause the agreed expiration condition to occur.
5. Reuse the expired session cookie.
6. Inspect the HTTP status code.
7. Verify that no protected employee information is returned.

#### Expected Result

HTTP 401 Unauthorized with a valid JSON authentication error.

#### Environment Assessment

The inspected PHP session configuration was:

```text
session.save_handler = files
session.gc_maxlifetime = 1440
session.gc_probability = 1
session.gc_divisor = 1000
session.cookie_lifetime = 0
session.use_strict_mode = 1
```

The garbage collection maximum lifetime is:

```text
1440 seconds = 24 minutes
```

The configured garbage collection probability is:

```text
1 / 1000 = 0.001 = 0.1%
```

This configuration does not guarantee that a session becomes unusable exactly 24 minutes after creation or its last activity.

The garbage collection maximum lifetime determines when session data becomes eligible for garbage collection.

Garbage collection is not equivalent to a deterministic application-enforced inactivity timeout.

The cookie lifetime of zero also does not independently establish a fixed server-side session expiration duration.

#### Actual Result

The runtime expiration test was not executed.

The application-level expiration policy was not confirmed.

A deterministic expiration test could not be established against an agreed requirement.

#### Test Result

**Blocked**

#### Blocker

```text
Application session expiration policy has not been confirmed.
```

#### Unblocking Requirements

Clarification is required regarding:

- Maximum authenticated session lifetime.
- Inactivity timeout.
- Whether activity extends the session lifetime.
- Whether expiration is enforced by application logic.
- Whether expiration relies on PHP garbage collection.
- Expected behaviour after the configured expiration condition.

#### Notes

TC-13 confirms rejection of a destroyed session.

That result must not be reused as proof that automatic time-based session expiration works.

Waiting 24 minutes without an agreed application-level expiration policy would not establish a reliable pass or fail result.

---

## 14. Technical Analysis of Confirmed Defects

### 14.1 BUG-S2-22-02 — Non-positive staff identifiers

#### Affected implementation

```text
backend/api/employee/dashboard.php
```

Relevant lines: 52–58.

```php
$staffId = $_SESSION['staff_id'] ?? null;

if (!is_int($staffId) && !(is_string($staffId) && ctype_digit($staffId))) {
    respond(401, ['error' => 'Not authenticated']);
}

$staffId = (int) $staffId;
```

#### Root cause

The endpoint validates the staff identifier's data type without validating its permitted numeric range.

Both zero and negative one are valid PHP integers.

Consequently, both identifiers pass the initial authentication check.

The endpoint proceeds with database processing and dashboard query execution.

#### Downstream validation

File:

```text
backend/includes/dashboard-queries.php
```

The following functions contain non-positive identifier validation:

| Function | Relevant Lines |
|---|---|
| getStaffHoursSummary() | 12–16 |
| getRecentAttendanceRecords() | 112–116 |
| getStaffCurrentStatus() | 183–187 |

Example:

```php
function getStaffCurrentStatus(PDO $pdo, int $staffId): string
{
    if ($staffId <= 0) {
        throw new InvalidArgumentException('Invalid staff ID.');
    }
```

The query functions correctly reject invalid identifiers.

The first query function called by the endpoint is `getStaffCurrentStatus()`.

Based on the inspected execution order, this function is the likely source of the observed exception.

The server logs confirm the exception message but do not contain a complete stack trace.

#### Exception handling

The endpoint catches the exception:

```php
} catch (Throwable $e) {
    error_log('[dashboard] ' . $e->getMessage());
    respond(500, ['error' => 'Something went wrong. Please try again.']);
}
```

This results in HTTP 500 rather than HTTP 401.

#### Observed execution flow

```text
Invalid staff identifier
        |
        v
Endpoint type validation accepts integer
        |
        v
Database processing begins
        |
        v
Dashboard query validation rejects identifier
        |
        v
InvalidArgumentException
        |
        v
Endpoint catches exception
        |
        v
HTTP 500 Internal Server Error
```

#### Confirmed impact

- Invalid authentication state is not rejected at the authentication boundary.
- Incorrect HTTP status code is returned.
- Incorrect error classification is presented to the API consumer.
- Unnecessary database processing occurs before rejection.
- Authentication error handling is inconsistent.

#### Security impact limitations

No protected employee information was returned during TC-07 or TC-08.

No sensitive internal exception details were exposed in the client response.

External exploitability was not demonstrated.

#### Proposed severity

Medium.

The severity reflects incorrect authentication error handling without demonstrated unauthorized employee data disclosure.

#### Minimal proposed resolution

Validate the identifier after conversion:

```php
$staffId = (int) $staffId;

if ($staffId <= 0) {
    respond(401, ['error' => 'Not authenticated']);
}
```

This would address the non-positive identifier scenarios.

However, it would not independently address the missing-role, nonexistent-account or inactive-account validation gaps.

#### Important implementation note

The existing defensive validation in the dashboard query functions should be preserved.

Removing the query-level validation would not resolve the authentication defect.

The invalid authentication state should be rejected before reaching those functions.

---

### 14.2 BUG-S2-22-03 — Incomplete or nonexistent-account sessions accepted

#### Affected implementation

```text
backend/api/employee/dashboard.php
```

#### Root cause

The dashboard endpoint performs independent session validation based primarily on the presence and type of the staff identifier.

It does not call the shared authentication guard.

Consequently, it does not enforce all shared authentication requirements before returning protected dashboard information.

#### Missing-role behaviour

A session containing:

```php
$_SESSION = [
    "staff_id" => 1
];
```

passes the endpoint's staff identifier validation.

The endpoint does not reject the session because the role is absent.

The request proceeds to dashboard processing and returns HTTP 200 with Staff A's attendance information.

#### Nonexistent-account behaviour

A session containing:

```php
$_SESSION = [
    "staff_id" => 4,
    "role" => "staff"
];
```

passes the endpoint's staff identifier validation.

The staff account query returns no matching record.

The endpoint applies the following fallback:

```php
$staff = $nameStmt->fetch(PDO::FETCH_ASSOC) ?: [
    'first_name' => '',
    'last_name' => ''
];
```

The endpoint continues processing the request and returns HTTP 200 with an empty dashboard payload.

#### Confirmed impact

- An incomplete authentication session can retrieve protected employee dashboard information.
- A nonexistent-account session is treated as authenticated.
- Authentication validation differs from the shared authentication guard.
- The endpoint does not consistently enforce the application's shared authentication requirements.
- The API consumer receives a successful response for invalid authentication states.

#### Potential impact

If equivalent incomplete or stale session states can arise through the application, protected resources may remain accessible when the shared authentication requirements are no longer satisfied.

The absence of explicit active-account validation may also allow sessions associated with deactivated accounts to remain accepted.

The inactive-account scenario remains unverified at runtime.

#### Security impact limitations

TC-10 demonstrates protected employee data being returned from a deliberately constructed incomplete server-side session.

TC-11 demonstrates acceptance of a nonexistent-account session.

TC-11 did not expose another existing employee's private information.

The tests do not demonstrate:

- External manipulation of server-side session data.
- Session identifier theft.
- Session fixation.
- Authentication bypass through the public login interface.
- Cross-user data retrieval through ordinary request parameters.
- Successful access to a deployed production environment.

The findings establish insufficient defensive authentication validation rather than a demonstrated externally exploitable attack.

#### Proposed severity

High.

This is a provisional security-sensitive severity assessment based on the acceptance of invalid authentication states and the protected data returned during TC-10.

The final severity should consider whether such session states can arise through the application's normal or externally accessible workflows.

#### Proposed resolution

Investigate replacing the endpoint's independent authentication validation with the shared authentication guard.

The authentication flow should establish that:

1. A valid session exists.
2. The session contains an acceptable staff identifier.
3. The session satisfies the required role conditions.
4. The referenced account exists.
5. The account is active.
6. The account has an acceptable database-backed role.
7. Authentication failures produce an appropriate JSON response.
8. Dashboard processing only begins after successful authentication validation.

The exact implementation must be coordinated with the authentication developer.

The proposed resolution has not been implemented or retested.

---

## 15. Shared Authentication Guard Assessment

### 15.1 Validation comparison

| Validation Requirement | Dashboard Endpoint | Shared Authentication Guard |
|---|---|---|
| Session initialization | Present | Present |
| Staff identifier presence | Present | Present |
| Staff identifier validation | Partial | Present |
| Non-positive identifier rejection | Missing at endpoint boundary | Account and identifier validation available |
| Session role presence | Missing | Present |
| Staff account existence | Not enforced | Enforced |
| Active account status | Not enforced | Enforced |
| Database-backed role validation | Not enforced | Enforced |
| Authentication error handling | Present but incomplete | Shared authentication behaviour available |

The comparison is based on the inspected implementation.

The shared guard has not been integrated into the dashboard endpoint during this QA round.

Its complete behaviour when used by this specific endpoint therefore remains subject to integration and regression testing.

### 15.2 Recommended implementation direction

Centralized authentication validation is preferable to repeatedly implementing separate authentication checks in individual endpoints.

Reusing the shared guard could reduce:

- Duplicated authentication logic.
- Inconsistent session validation.
- Inconsistent account validation.
- Inconsistent authentication error handling.
- Maintenance overhead.

However, the developer must confirm that the shared guard is suitable for an API endpoint.

The guard must not introduce HTML redirects or non-JSON error responses where the dashboard API contract requires JSON.

Database connection failure handling must also be considered.

The existing BUG-S2-22-01 demonstrates that shared database connection failures can bypass the dashboard's normal JSON exception handling.

### 15.3 Regression requirements after implementation

Any authentication guard change must preserve:

- Successful access for valid staff sessions.
- Correct staff identity selection.
- Staff data isolation.
- Rejection of missing session cookies.
- Rejection of invalid session cookies.
- Rejection of malformed staff identifiers.
- Rejection of non-positive staff identifiers.
- Rejection of incomplete authentication sessions.
- Rejection of nonexistent accounts.
- Rejection of inactive accounts.
- Rejection of destroyed sessions.
- Appropriate JSON response formats.
- Appropriate HTTP status codes.
- Existing cache protection behaviour.

The supported numeric-string staff identifier behaviour should also be reviewed and preserved unless the authentication contract is explicitly changed.

---

## 16. Additional Observations

### 16.1 Cache protection headers

The inspected dashboard responses contained:

```http
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
```

These headers were observed on both successful and unsuccessful requests.

The headers provide evidence of cache-related protection for the inspected responses.

This does not establish that every browser, intermediary or deployment configuration handles sensitive responses correctly.

### 16.2 JSON response consistency

The extended ST-02 runtime responses used:

```http
Content-Type: application/json; charset=utf-8
```

The observed response bodies were valid JSON.

The HTTP 500 responses during TC-07 and TC-08 contained valid JSON.

The defect in those scenarios is incorrect authentication error classification rather than invalid JSON.

This differs from BUG-S2-22-01, where a database connection failure returned a non-JSON response.

### 16.3 Sensitive error details

The invalid identifier exceptions were logged on the server:

```text
[dashboard] Invalid staff ID.
```

The API consumer received:

```json
{"error":"Something went wrong. Please try again."}
```

Internal exception details were not exposed to the API consumer in these scenarios.

### 16.4 Forgotten open attendance record

Staff A's open attendance record began at:

```text
2026-12-02 08:00:00
```

The record remained open during the testing on 5 December 2026.

The dashboard continued accumulating attendance hours across multiple calendar days.

At 16:42:37 SAST on 5 December 2026, the response reported:

```json
{
    "today": 16.71,
    "week": 97.71
}
```

The chart reported:

```json
[9, 8, 16, 24, 24, 16.71, 0]
```

The returned weekly hours are consistent with the chart's total under the currently implemented continuous open-shift calculation.

The correct business treatment of forgotten clock-outs remains unresolved.

This observation is relevant to:

- ST-03 — Today and weekly hours query.
- ST-05 — Midnight rollover and open entries.

It does not affect the authentication-specific passing result for TC-09.

### 16.5 Unrelated local HTTP requests

The PHP development server received repeated requests to:

```text
GET /v1/models
```

These requests returned HTTP 404.


The route is not part of the Employee Dashboard API.

The requesting local application was not identified.

These requests were excluded from the S2-22 test case results and bug counts.

### 16.6 Environment recovery

Testing continued on a second local computer.

The personal laptop's QA environment required restoration before extended testing could proceed.

The recovery process included:

- Preserving existing local QA documentation.
- Synchronizing the local QA3 branch with the remote tracking branch.
- Restoring access to PHP and MySQL.
- Verifying the local database connection.
- Providing the credentials file at the corrected implementation path.
- Configuring dedicated session storage.
- Restarting the local PHP development server.
- Performing an unauthenticated endpoint smoke test.

Environment setup issues were distinguished from application defects.

No application source changes were made to force the authentication tests to pass.

### 16.7 Scope of data isolation evidence

Valid Staff A and Staff B sessions returned distinguishable employee information.

Earlier cross-user request manipulation checks also indicated that the endpoint ignored alternative staff identifiers supplied through URL parameters and request bodies.

Those results support the session-based identity requirement.

They do not eliminate the authentication validation defects identified in TC-07, TC-08, TC-10 and TC-11.

Detailed cross-user security testing will be documented separately under ST-08.

---

## 17. Evidence Summary

### 17.1 Extended testing timeline

| Local Time (SAST) | Batch | Scenario | HTTP Result |
|---|---|---|---|
| 2026-12-05 15:30:57 | Environment restoration | PHP development server started | Not applicable |
| 2026-12-05 15:31:38 | Regression smoke test | No authenticated session | 401 |
| 2026-12-05 15:32:12 | 10B.3 | Missing staff identifier | 401 |
| 2026-12-05 15:32:12 | 10B.3 | Nonnumeric staff identifier | 401 |
| 2026-12-05 16:34:02 | 10B.4 | Zero staff identifier | 500 |
| 2026-12-05 16:34:02 | 10B.4 | Negative staff identifier | 500 |
| After 16:34:02 | 10B.4A | Source code and server log inspection | Root cause established |
| 2026-12-05 16:42:37 | 10B.5 | Valid numeric-string staff identifier | 200 |
| 2026-12-05 16:42:38 | 10B.5 | Missing session role | 200 |
| 2026-12-05 16:44:10 | 10B.6 | Nonexistent staff account | 200 |
| Not executed | 10B.7 | Deactivated staff account | Blocked |
| 2026-12-05 16:45:07 | 10B.8 | Valid session before destruction | 200 |
| 2026-12-05 16:45:08 | 10B.8 | Reuse of destroyed session cookie | 401 |
| Not executed | 10B.9 | Expired session | Blocked |

### 17.2 Failed test evidence

| Test ID | Session Condition | Expected HTTP Status | Actual HTTP Status | Bug |
|---|---|---|---|---|
| TC-07 | staff_id = 0 | 401 | 500 | BUG-S2-22-02 |
| TC-08 | staff_id = -1 | 401 | 500 | BUG-S2-22-02 |
| TC-10 | Missing role | 401 | 200 | BUG-S2-22-03 |
| TC-11 | Nonexistent account | 401 | 200 | BUG-S2-22-03 |

### 17.3 Server log evidence

The server logs confirmed the invalid identifier exception for both non-positive identifier scenarios:

```text
[Sat Dec  5 16:34:02 2026] [dashboard] Invalid staff ID.
[Sat Dec  5 16:34:02 2026] 127.0.0.1:61092 [500]: GET /backend/api/employee/dashboard.php
```

```text
[Sat Dec  5 16:34:02 2026] [dashboard] Invalid staff ID.
[Sat Dec  5 16:34:02 2026] 127.0.0.1:61094 [500]: GET /backend/api/employee/dashboard.php
```

The source code inspection and server logs support the root cause analysis for BUG-S2-22-02.

### 17.4 Database evidence

The nonexistent-account precondition was verified using a read-only query.

Actual terminal output:

```text
Staff ID 4 matching accounts: 0
```

This establishes that the HTTP 200 response during TC-11 did not correspond to an existing staff account.

### 17.5 Session destruction evidence

Actual terminal output:

```text
Session destroyed successfully
Original session file no longer exists
```

The subsequent request returned:

```http
HTTP/1.1 401 Unauthorized
```

```json
{"error":"Not authenticated"}
```

This establishes rejection of the destroyed session.

### 17.6 Repository evidence

The working tree was checked throughout extended testing.

Final runtime testing output:

```text
## QA3...origin/QA3
```

No modified or untracked repository files were reported during the final runtime test.

Before creating this documentation file, the repository state was:

```text
QA3
## QA3...origin/QA3
```

Latest commit:

```text
b0234f7 test(S2-22): document BUG-S2-22-01
```

Local comparison with the recorded remote tracking reference:

```text
0       0
```

Existing S2-22 documentation:

```text
QA/sprint-02/S2-22/bugs/BUG-S2-22-01.md
QA/sprint-02/S2-22/st-01-create-base-endpoint.md
QA/sprint-02/S2-22/st-06-add-corrected-flags.md
```

No existing Git history was returned for the planned ST-02 report or the two planned bug reports.

The documentation preflight established that the report could be created without overwriting existing tracked QA documentation.

---

## 18. Acceptance Criteria Assessment

| Requirement | Assessment | Supporting Evidence |
|---|---|---|
| AC-01 — Session-based employee identity | Supported within tested scope | TC-03, TC-04, TC-09 |
| AC-06 — Invalid session rejection | Fail | TC-07, TC-08, TC-10, TC-11 |
| AC-06 — Expired session rejection | Blocked | TC-14 |
| Shared authentication consistency | Fail | TC-10, TC-11 |
| Active-account validation | Blocked | TC-12 |
| Destroyed session rejection | Pass | TC-13 |
| Authentication JSON response format | Pass within executed ST-02 scenarios | Observed HTTP responses |

### 18.1 AC-01 assessment

The endpoint retrieves the staff identifier from the server-side session.

Valid Staff A and Staff B sessions returned the corresponding employee information.

The numeric-string identifier test also returned the correct employee information.

Earlier cross-user request manipulation checks support the requirement that the endpoint does not trust alternative staff identifiers supplied through requests.

However, complete AC-01 security sign-off remains subject to the dedicated ST-08 assessment.

### 18.2 AC-06 assessment

The endpoint correctly rejects:

- Requests without authenticated sessions.
- Invalid session cookies.
- Sessions without staff identifiers.
- Sessions with nonnumeric staff identifiers.
- Previously valid sessions that have been destroyed.

The endpoint incorrectly handles:

- Sessions containing zero staff identifiers.
- Sessions containing negative staff identifiers.
- Sessions without required role information.
- Sessions referencing nonexistent staff accounts.

Automatic session expiration remains unverified.

AC-06 cannot be signed off.

---

## 19. Outstanding Verification

### 19.1 BUG-S2-22-02 retesting

After the developer provides a fix:

- Repeat TC-07 using staff ID zero.
- Repeat TC-08 using staff ID negative one.
- Verify HTTP 401.
- Verify valid JSON authentication errors.
- Verify that no employee information is returned.
- Verify that invalid identifiers do not reach dashboard query processing.
- Repeat valid-session regression tests.

### 19.2 BUG-S2-22-03 retesting

After the developer provides a fix:

- Repeat TC-10 using a session without a role.
- Repeat TC-11 using a nonexistent staff identifier.
- Verify HTTP 401.
- Verify that protected employee information is not returned.
- Verify that nonexistent accounts do not receive successful dashboard payloads.
- Execute TC-12 when an inactive-account fixture becomes available.
- Repeat valid Staff A and Staff B session tests.
- Repeat cross-user data isolation tests.

### 19.3 Inactive-account fixture

TC-12 requires an authorized inactive-account fixture or an isolated database environment.

The inactive-account behaviour must be verified before complete account validation sign-off.

### 19.4 Session expiration requirements

TC-14 requires an agreed session expiration policy.

The policy must provide a reproducible expiration condition against which the endpoint can be tested.

### 19.5 Shared guard integration

If the dashboard endpoint is changed to use the shared authentication guard, verify:

- API compatibility.
- JSON error handling.
- Correct HTTP status codes.
- Database connection failure behaviour.
- Valid session compatibility.
- Account existence validation.
- Active-account validation.
- Role validation.
- Session-based data isolation.

### 19.6 Deployment verification

All recorded ST-02 runtime testing was performed locally.

The deployed xneelo environment has not been verified as part of this subtask.

Deployment-specific session settings, cookie security configuration and authentication behaviour remain subject to deployment and integration testing.

### 19.7 Complete login and logout verification

Controlled sessions were used to isolate dashboard authentication behaviour.

The complete application login and logout workflows were not verified by these tests.

Integration testing must confirm that:

- Successful login creates the expected authentication session.
- Session values are populated correctly.
- Logout destroys or invalidates the authenticated session.
- The dashboard rejects subsequent requests using invalidated authentication state.

### 19.8 Documentation and bug communication

The separate bug reports must be created for:

```text
BUG-S2-22-02
BUG-S2-22-03
```

The developer must be notified of the confirmed failures.

The proposed severity classifications should be reviewed.

The bugs must remain Open until the developer provides fixes and QA completes the required retesting.

Only QA may close the bugs after successful verification.

---

## 20. Overall QA Result

### 20.1 Test execution summary

| Metric | Result |
|---|---|
| Total Test Cases | 14 |
| Passed | 8 |
| Failed | 4 |
| Blocked | 2 |
| Not Run | 0 |
| Executed Test Cases | 12 |
| Assessed Test Cases | 14 |
| Confirmed Defects | 2 |

### 20.2 Execution coverage

Execution coverage is calculated using the number of test cases that produced a passing or failing runtime result.

```text
Executed Test Cases = Passed + Failed

Executed Test Cases = 8 + 4

Executed Test Cases = 12
```

```text
Execution Coverage = Executed Test Cases / Total Test Cases × 100

Execution Coverage = 12 / 14 × 100

Execution Coverage = 85.71%
```

### 20.3 Executed test pass rate

```text
Executed Test Pass Rate = Passed / Executed Test Cases × 100

Executed Test Pass Rate = 8 / 12 × 100

Executed Test Pass Rate = 66.67%
```

### 20.4 Overall passing proportion

```text
Overall Passing Proportion = Passed / Total Test Cases × 100

Overall Passing Proportion = 8 / 14 × 100

Overall Passing Proportion = 57.14%
```

The executed test pass rate excludes blocked test cases.

The overall passing proportion includes all planned test cases in the denominator.

These metrics describe different aspects of the test results and must not be treated as interchangeable.

### 20.5 Failed test proportion

```text
Failed Test Proportion = Failed / Total Test Cases × 100

Failed Test Proportion = 4 / 14 × 100

Failed Test Proportion = 28.57%
```

### 20.6 Blocked test proportion

```text
Blocked Test Proportion = Blocked / Total Test Cases × 100

Blocked Test Proportion = 2 / 14 × 100

Blocked Test Proportion = 14.29%
```

### 20.7 Assessment completion

All 14 planned test cases were assessed.

Twelve test cases produced runtime results.

Two test cases were blocked by unavailable test prerequisites or unconfirmed requirements.

No test cases remain in the Not Run state.

Assessment completion does not mean that every test case was executed.

### 20.8 Confirmed defect summary

| Bug ID | Failed Test Cases | Proposed Severity | Status |
|---|---|---|---|
| BUG-S2-22-02 | TC-07, TC-08 | Medium | Open |
| BUG-S2-22-03 | TC-10, TC-11 | High | Open |

The two proposed bug reports represent four failed test cases.

The number of failed test cases must not be confused with the number of confirmed defects.

### 20.9 QA conclusion

The Employee Dashboard endpoint successfully handles several fundamental authentication scenarios.

Valid authenticated staff sessions are accepted and return the corresponding employee information.

Requests without authenticated sessions, invalid session cookies, missing staff identifiers and nonnumeric staff identifiers are rejected.

Previously valid sessions are also rejected after their corresponding server-side sessions have been destroyed.

However, the endpoint does not consistently enforce the application's shared authentication requirements.

Non-positive staff identifiers pass the endpoint's initial validation and produce HTTP 500 responses instead of HTTP 401 authentication errors.

A session without a role is accepted and receives protected employee dashboard information.

A session referencing a nonexistent staff account is accepted and receives an empty dashboard payload.

These behaviours establish insufficient authentication validation within the dashboard endpoint.

Active-account validation and automatic session expiration remain unverified.

The current implementation cannot receive QA sign-off for ST-02.

The developer should address the confirmed authentication validation defects and coordinate the endpoint's authentication behaviour with the shared authentication implementation.

The failed test cases must be retested after the fixes are available.

The blocked test cases must be executed once their prerequisites are satisfied.

### Final Subtask Status: Fail

**QA sign-off:** Not granted.

**Confirmed defects:** 2.

**Outstanding blocked test cases:** 2.

**Retesting required:** Yes.

**Deployment verification:** Outstanding.

**Separate bug documentation:** Pending.

**Assessment date:** 5 December 2026.

**QA Tester:** Aviv Arendse.
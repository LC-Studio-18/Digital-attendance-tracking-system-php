
# S2-24 — ST-06: Test Error Handling

## 1. Subtask Information

| Field | Details |
|---|---|
| Project | Digital Attendance Tracking System |
| Team | Team 3 |
| Sprint | Sprint 2 |
| Ticket | S2-24 — Employee Dashboard Integration Testing |
| Subtask | ST-06 — Test Error Handling |
| QA Tester | Aviv Arendse |
| Testing Date | 6 December 2026 |
| QA Branch | QA3 |
| Testing Baseline | 81a8f6d |
| Developer Correction Reference | 7dd5c3e |
| Testing Scope | Backend error handling and database regression |
| Related Tickets | S2-03, S2-22, S2-23, S2-24 |
| Final Subtask Status | Blocked |

ST-06 is a working QA reference assigned according to the order of subtasks in the S2-24 ticket.

Frontend loading states, network failure presentation and visual error handling remain within the frontend QA scope.

---

## 2. Objective

Verify that the employee dashboard backend handles applicable failure conditions correctly and consistently.

The assessment covers:

- Database connection failure responses.
- HTTP error status codes.
- JSON error response formatting.
- Generic error messages.
- Protection of internal database exception details.
- Application recovery following backend failure.
- CLI database failure exit-code regression.
- Previously documented database error-handling defects.

The assessment also determines whether the developer's corrective implementation remains present in the current QA3 baseline.

Static implementation verification and direct failure-handler execution are distinguished from complete integration regression testing.

---

## 3. Acceptance Criteria

### AC-06 — Error Handling

The employee dashboard must handle network and backend failure conditions using the applicable loading and error states.

Backend verification supports this acceptance criterion by establishing whether:

- Applicable HTTP error status codes are returned.
- API error responses contain valid JSON.
- Error messages are suitable for frontend consumption.
- Sensitive internal implementation information is not disclosed to the client.
- Normal application operation resumes following recovery from a backend failure.

Frontend verification includes:

- Loading indicator presentation.
- Error message presentation.
- Network failure handling.
- Recovery behaviour.
- Use of the intended shared loading and error components.

Frontend execution is outside this report's scope.

### Supporting Database Regression Requirement

BUG-S2-03-02 concerns the exit code returned by a failed CLI database operation.

Verification of this defect supports database reliability and regression coverage but is not a direct frontend acceptance criterion.

---

## 4. Test Cases

| Test Case ID | Description | Priority | Related AC | Final Status |
|---|---|---|---|---|
| S2-24 ST-06 TC-01 | Database failure response regression | P1 | AC-06 | Blocked |
| S2-24 ST-06 TC-02 | Backend error response consistency | P1 | AC-06 | Blocked |
| S2-24 ST-06 TC-03 | Recovery after backend failure | P1 | AC-06 | Blocked |
| S2-24 ST-06 TC-04 | CLI database failure exit-code regression | P1 | Supporting regression | Blocked |

### Test Status Interpretation

- Pass: All required verification steps and expected results have been satisfied.
- Fail: A required expected result has been contradicted by sufficient evidence.
- Blocked: Required verification cannot be completed because a prerequisite, dependency or test condition is unavailable.
- Not Run: The test case has not yet been assessed.

Supporting checks are recorded separately from formal integration test results.

The original test requirements established under ST-01 have been retained.

---

## 5. Related Bugs and Findings

### 5.1 Existing Bugs

| Bug ID | Description | Severity | Current Status |
|---|---|---|---|
| BUG-S2-22-01 | Incorrect database failure response | Medium | Open |
| BUG-S2-03-02 | Incorrect CLI database failure exit code | Medium | Open |

Both defects were documented under their original tickets.

Neither defect has been registered again under S2-24.

### 5.2 BUG-S2-22-01 — Incorrect Database Failure Response

#### Original Defect

The employee dashboard returned a plain-text database error message despite the API response declaring a JSON content type.

This created an inconsistency between the declared response format and the actual response body.

#### Developer Correction

The shared database failure handler was updated to identify applicable API requests and return a generic JSON error response.

The corrective implementation also includes HTTP 500 response handling.

#### Previous Verification

Controlled database failure evidence collected during S2-22 established that the corrected failure response returned HTTP 500 and a generic JSON error body.

Normal authenticated dashboard regression remained outstanding.

#### Current Verification

The corrective implementation remains present in the current QA3 baseline.

The shared database configuration and error-handling files are unchanged relative to the developer correction reference.

The dashboard endpoint itself differs from that reference.

No new authenticated HTTP database failure response was obtained during ST-06.

#### Current Status

Open.

The historical controlled failure correction remains supported by existing evidence.

Complete authenticated regression remains outstanding.

### 5.3 BUG-S2-03-02 — Incorrect CLI Database Failure Exit Code

#### Original Defect

A failed CLI database connection could terminate with exit code 0.

Exit code 0 conventionally indicates successful process completion.

This could cause a failed database operation to be incorrectly interpreted as successful by scripts or automation.

No actual CI pipeline failure was established.

#### Developer Correction

The database failure handler was updated to:

- Write a generic error message to STDERR.
- Terminate the CLI process using exit(1).

#### Current Verification

Direct execution of the failure handler with a synthetic PDOException produced:

- A database failure log message.
- A generic database error message.
- Process exit code 1.

The original database connection failure scenario was not repeated.

The terminal output was not independently separated into stdout and stderr streams.

The STDERR destination is supported by static implementation evidence.

#### Current Status

Open.

Handler-level corrective behaviour was verified.

Complete regression of the original connection failure scenario remains outstanding.

### 5.4 Other Related Existing Defects

The following inherited S2-22 defects remain relevant to broader API error response consistency:

- BUG-S2-22-02 — Invalid numeric session IDs produce an incorrect HTTP 500 response.
- BUG-S2-22-03 — Incomplete session validation.
- BUG-S2-22-04 — Outdated employee dashboard API documentation.

These defects were reviewed during earlier S2-24 assessments.

They were not independently reproduced or resolved during ST-06.

### 5.5 New Bug Registration

New confirmed S2-24 bugs identified during ST-06: 0.

No existing defect was closed.

No additional formal bug report is required solely on the basis of the ST-06 supporting checks.

---

## 6. Testing History

| Batch | Activity | Outcome |
|---|---|---|
| 6.1 | Establish error-handling test readiness | Partial verification possible |
| 6.1a | Compare current implementation with developer correction reference | Dashboard endpoint changed; shared database and error-handler files unchanged |
| 6.2 | Inspect database failure handler | Corrective CLI and HTTP handling logic present |
| 6.3 | Inspect error response body construction | Generic JSON and plain-text fallback present |
| 6.4 | Execute CLI failure handler with synthetic exception | Exit code 1; supporting check passed |
| 6.5 | Verify normal database connectivity | SELECT 1 returned 1; exit code 0 |
| 6.6 | Retrieve original test requirements | Initial heading search returned no output |
| 6.6a | Locate ST-06 test plan section | Section located at line 613 |
| 6.6b | Retrieve original ST-06 requirements | All four test requirements reviewed |
| 6.7 | Final test case classification | Four formal cases Blocked |
| 6.8 | Documentation preflight | Clean QA3 baseline; report absent |
| 6.9 | Documentation file preparation | Target report path prepared |
| 6.10 | Documentation | Results consolidated |

The unsuccessful initial test plan heading search was a documentation retrieval issue rather than an application defect.

---

## 7. Testing Environment

| Component | Details |
|---|---|
| Operating System | Windows |
| Terminal | Git Bash / UCRT64 |
| Backend Language | PHP |
| PHP Version | 8.6.0 |
| Database | MySQL |
| MySQL Version | 8.0.46 |
| Database Name | attendance_db |
| Database Port | 3307 |
| Database Connection | Shared PDO connection |
| Application Timezone | Africa/Johannesburg |
| MySQL Session Timezone | +02:00 |
| Local HTTP Server | 127.0.0.1:8080 |
| Dashboard Endpoint | /backend/api/employee/dashboard.php |
| QA Branch | QA3 |
| Testing Baseline | 81a8f6d |
| Testing Date | 6 December 2026 |

### Environment Verification

PHP availability, PDO support, database connectivity and database timezone configuration were established during earlier S2-24 environment preparation.

These earlier checks are reused environmental evidence.

A new read-only database connectivity check was executed during Batch 6.5.

### Authentication Limitation

Normal Staff authentication remained unavailable using the existing test credentials.

The cause of the authentication problem was not established.

No controlled session creation was used as a substitute for normal authentication.

### Failure Simulation Limitation

A synthetic PDOException was passed directly to the existing database failure handler.

No actual database outage was introduced.

No database credentials were changed.

The database service was not stopped.

---

## 8. Implementation Files

| File | Responsibility |
|---|---|
| backend/config/database.php | Shared PDO connection and database failure handling |
| backend/api/employee/dashboard.php | Employee dashboard API response construction |
| backend/includes/error-handler.php | Shared error-handling implementation |
| backend/includes/session.php | Session-related functionality |
| backend/includes/auth-guard.php | Authentication and authorization support |
| backend/includes/dashboard-queries.php | Employee dashboard data retrieval |

### 8.1 Implementation Comparison

The current QA3 implementation was compared against developer correction reference 7dd5c3e.

| File | Comparison Result |
|---|---|
| backend/config/database.php | No differences reported |
| backend/includes/error-handler.php | No differences reported |
| backend/api/employee/dashboard.php | Modified |

The shared database failure handler remains unchanged between the compared revisions.

The dashboard endpoint differs from the developer correction reference.

Relevant dashboard changes were previously reviewed during ST-02.

That earlier review established that the current dashboard implementation uses the shared database connection.

The complete dashboard diff was not repeated during ST-06.

### 8.2 Database Failure Handler

The following function was inspected:

failDatabaseConnection(PDOException $exception): never

The implementation includes:

- Internal exception logging.
- CLI-specific failure handling.
- Generic CLI error output.
- Non-zero CLI process termination.
- HTTP 500 response handling when headers have not been sent.
- JSON response detection.
- Generic JSON error response construction.
- Plain-text fallback for non-API requests.
- Execution termination.

### 8.3 Implementation Limitations

Static inspection confirms the presence of corrective logic.

It does not independently establish that every relevant application failure path reaches the handler or produces the intended HTTP response.

The shared error-handler.php file was included in the revision comparison but its complete implementation was not independently reviewed during ST-06.

---

## 9. Preconditions

| Precondition | Status | Notes |
|---|---|---|
| Approved QA3 baseline available | Satisfied | Existing QA branch |
| Local PHP available | Satisfied | CLI commands executed |
| Shared database configuration available | Satisfied | Existing configuration used |
| Local MySQL available | Satisfied | Read-only connectivity verified |
| Original defect evidence available | Satisfied | Existing S2-03 and S2-22 documentation |
| Developer correction reference available | Satisfied | Commit 7dd5c3e |
| Database failure handler available | Satisfied | Static and runtime inspection |
| Original ST-06 test plan available | Satisfied | Committed ST-01 report |
| Working Staff authentication | Blocked | Existing credentials unsuccessful |
| Authenticated dashboard request | Blocked | Normal authentication unavailable |
| Complete isolated connection failure procedure | Not established for this assessment | No actual connection failure introduced |
| Authenticated recovery procedure | Blocked | Authentication and failure simulation prerequisites unavailable |

---

## 10. Testing Approach

### 10.1 Revision Comparison

Relevant implementation files were compared against the developer correction reference.

The objective was to determine whether corrective implementation changes remained present in the current QA3 baseline.

An unchanged implementation supports the continued relevance of previous evidence but does not establish that all historical runtime results apply unchanged to the current integrated application.

### 10.2 Static Implementation Review

Targeted inspection of the shared database failure handler established:

- How CLI failures are handled.
- How HTTP status codes are assigned.
- How JSON responses are selected.
- How generic error messages are constructed.
- Whether internal exception details are directly included in the response body.

### 10.3 Direct CLI Handler Verification

The existing failure handler was called directly using a synthetic PDOException.

The objective was to verify the handler's runtime process termination behaviour without introducing an actual database outage.

This is a supporting handler-level regression check.

It is not equivalent to repeating the original failed database connection scenario.

### 10.4 Read-Only Connectivity Verification

A normal database connection was established using the existing shared PDO configuration.

A SELECT 1 query was executed to verify basic connectivity.

No application attendance data was modified.

### 10.5 Historical Evidence Reuse

Relevant evidence was reused from:

- S2-03 database testing.
- S2-22 employee dashboard API testing.
- S2-24 ST-02 data privacy testing.
- S2-23 frontend error-handling documentation.

Historical and reused results are identified separately.

They are not counted as newly executed formal test cases.

### 10.6 Scope Restrictions

The following activities were not performed:

- Application code modification.
- Database credential modification.
- Database service interruption.
- Actual database outage simulation.
- Database record creation or modification.
- Controlled session creation.
- Authenticated failure-path execution.
- Frontend execution.
- Cross-team branch integration.
- Production testing.

---

## 11. Test Execution

### S2-24 ST-06 TC-01 — Database Failure Response Regression

**Priority:** P1

**Test Type:** Negative integration and regression

**Acceptance Criterion:** AC-06

**Related Bug:** BUG-S2-22-01

#### Objective

Verify that the employee dashboard API returns an appropriate and safe error response when database connectivity fails.

#### Original Test Steps

1. Review the original defect evidence and developer correction.
2. Establish the approved database failure verification procedure.
3. Verify the dashboard API response under the applicable controlled failure condition.
4. Compare the result with the expected error contract.

#### Expected Result

- The API returns the appropriate HTTP 500 response.
- The response contains valid JSON.
- The response contains a generic error message.
- Internal database configuration and exception details are not exposed to the client.

#### Execution

Reviewed the existing defect and developer correction evidence.

Compared relevant implementation files against commit 7dd5c3e.

Inspected the current database failure handler and JSON response construction.

Referenced the historical controlled failure verification performed under S2-22.

#### Actual Result

The current shared database failure handler contains:

- HTTP 500 response handling.
- JSON response detection.
- JSON content-type handling.
- Generic JSON error response construction.

The expected response body derived from the inspected implementation is:

```json
{
    "error": "Something went wrong. Please try again."
}
```

Internal database exception details are passed to error_log() rather than directly included in the inspected response body.

Historical S2-22 evidence established that the controlled database failure correction returned HTTP 500 with a generic JSON response.

The current dashboard endpoint differs from the developer correction reference.

No current authenticated HTTP database failure request was executed.

#### Verification Matrix

| Requirement | Current Evidence | Assessment |
|---|---|---|
| HTTP 500 | Static implementation and historical controlled response | Supported |
| JSON content type | Static implementation and historical controlled response | Supported |
| Valid JSON body | Static construction and historical response | Supported |
| Generic error message | Static implementation and historical response | Supported |
| Internal exception details excluded | Static response construction | Supported within inspected handler |
| Current authenticated failure-path execution | No runtime response obtained | Unverified |

#### Limitations

- No actual database connection failure was introduced.
- No current authenticated HTTP 500 response was captured.
- No new independent HTTP JSON parsing check was performed.
- Normal Staff authentication remained unavailable.
- The dashboard endpoint differs from the developer correction reference.

#### Evidence

- Batch 6.1a.
- Batch 6.2.
- Batch 6.3.
- Supporting Evidence SE-01.
- Supporting Evidence SE-02.
- Supporting Evidence SE-03.
- Historical S2-22 BUG-S2-22-01 evidence.

#### Final Status

Blocked.

The corrective implementation remains present and previous controlled failure evidence is favourable.

However, complete regression through the current authenticated dashboard workflow remains unverified.

BUG-S2-22-01 remains Open.

---

### S2-24 ST-06 TC-02 — Backend Error Response Consistency

**Priority:** P1

**Test Type:** API contract

**Acceptance Criterion:** AC-06

#### Objective

Verify that applicable backend error conditions return consistent HTTP status codes and response formats.

#### Original Test Steps

1. Identify applicable backend error conditions.
2. Review the expected HTTP status and response format for each condition.
3. Collect the responses from approved test executions.
4. Verify response formatting and required error information.

#### Expected Result

- Error responses follow the applicable API contracts.
- HTTP status codes correspond to the relevant error conditions.
- JSON responses are valid and suitable for frontend consumption.
- Sensitive internal information is not disclosed.

Evidence already collected under other test cases may be referenced without repeating identical executions.

#### Execution

Referenced the unauthenticated dashboard response previously captured during ST-02.

Reviewed historical database failure response evidence from S2-22.

Reviewed the current shared database failure handler.

Considered existing session validation defects affecting broader error response consistency.

#### Actual Result

The unauthenticated dashboard request previously returned:

```text
HTTP/1.1 401 Unauthorized
Content-Type: application/json; charset=utf-8
```

Response body:

```json
{
    "error": "Not authenticated"
}
```

No protected attendance information was returned in that response.

The result was already recorded as a formal Pass under S2-24 ST-02 TC-03.

It was not executed again during ST-06.

The current database failure handler contains generic HTTP 500 JSON response construction.

Historical controlled failure evidence supports the corrected database failure response.

However, broader error response consistency remains unverified.

#### Error Condition Assessment

| Error Condition | Expected Behaviour | Evidence | Assessment |
|---|---|---|---|
| Unauthenticated dashboard request | HTTP 401 with JSON error | Current ST-02 runtime evidence | Verified |
| Database connection failure | HTTP 500 with generic JSON error | Historical controlled response and current static implementation | Partial verification |
| Invalid numeric session identity | Appropriate authentication rejection | Existing BUG-S2-22-02 | Regression outstanding |
| Incomplete session identity | Appropriate authentication rejection | Existing BUG-S2-22-03 | Regression outstanding |
| Other applicable backend errors | Relevant documented API contract | Insufficient current runtime evidence | Unverified |

Historical session defects remain documented under S2-22.

No new reproduction of those defects was performed during ST-06.

#### Limitations

- The complete applicable API error contract was not independently reconciled.
- Existing API documentation discrepancies remain outstanding.
- Normal authenticated error scenarios were unavailable.
- Historical controlled session evidence does not establish current normal authenticated behaviour.
- No new independent JSON parser verification was performed.

#### Evidence

- S2-24 ST-02 TC-03.
- Batch 6.2.
- Batch 6.3.
- Supporting Evidence SE-02.
- Supporting Evidence SE-03.
- Supporting Evidence SE-06.
- Existing S2-22 defect documentation.

#### Final Status

Blocked.

The previously verified HTTP 401 response supports the expected API contract.

However, the broader set of applicable error conditions could not be fully verified.

The existing ST-02 formal Pass is not counted again.

---

### S2-24 ST-06 TC-03 — Recovery After Backend Failure

**Priority:** P1

**Test Type:** Recovery integration

**Acceptance Criterion:** AC-06

#### Objective

Verify that the employee dashboard resumes normal operation following recovery from a backend failure.

#### Original Test Steps

1. Establish the applicable backend failure condition through the approved procedure.
2. Restore the normal test environment.
3. Confirm that database connectivity is available.
4. Perform a normal authenticated dashboard request.
5. Verify the resulting response and attendance information.

#### Expected Result

- The application resumes normal operation after recovery.
- The authenticated dashboard request succeeds.
- Returned attendance information is valid.
- No unintended persistent data changes result from the failure simulation.

#### Execution

Executed the database failure handler directly with a synthetic exception during Batch 6.4.

Subsequently established a normal shared PDO connection.

Executed a read-only SELECT 1 query.

#### Actual Result

```text
Database connectivity: 1
Exit code: 0
```

The normal database connection succeeded.

The query returned the expected value.

The CLI process terminated successfully.

#### Verification Matrix

| Requirement | Result |
|---|---|
| Synthetic failure-handler execution | Completed |
| Actual database outage introduced | No |
| Database service restoration required | No |
| Normal database connectivity | Verified |
| Authenticated dashboard request | Blocked |
| Returned attendance information | Unverified |
| Complete application recovery | Unverified |

The failure-handler invocation and successful connectivity check occurred in separate CLI processes.

The successful connectivity check establishes that normal database connectivity remained available.

It does not demonstrate application recovery from an actual database outage.

#### Data Integrity

No database write operation was performed.

No application data modification was introduced by the executed commands.

A comprehensive before-and-after database comparison was not performed.

#### Limitations

- No actual backend outage occurred.
- No service restoration procedure was required.
- Normal Staff authentication remained unavailable.
- No authenticated dashboard response was obtained.
- No attendance information was independently verified after recovery.

#### Evidence

- Batch 6.4.
- Batch 6.5.
- Supporting Evidence SE-04.
- Supporting Evidence SE-05.

#### Final Status

Blocked.

Normal database connectivity was verified.

Complete authenticated application recovery following an actual backend failure remains unverified.

---

### S2-24 ST-06 TC-04 — CLI Database Failure Exit-Code Regression

**Priority:** P1

**Test Type:** Regression

**Related Bug:** BUG-S2-03-02

**Acceptance Criterion:** Supporting database regression

#### Objective

Verify that a failed CLI database operation terminates with a non-zero exit code and an appropriate generic error message.

#### Original Test Steps

1. Review the original database failure exit-code defect.
2. Establish the approved regression procedure.
3. Verify the CLI process outcome under the controlled database failure condition.
4. Compare the resulting exit code and error output with the corrected implementation contract.

#### Expected Result

- The failed CLI operation returns a non-zero exit code.
- The generic error message is written to STDERR.
- The failed operation is not incorrectly reported as successful.

#### Execution

Reviewed the original S2-03 defect.

Inspected the current database failure handler.

Invoked the failure handler directly using a synthetic PDOException.

Captured the resulting terminal output and process exit code.

#### Actual Result

```text
Database connection failed: QA simulated database failure
A database error occurred.
Exit code: 1
```

The failure handler terminated with exit code 1.

The expected generic error message was displayed.

The current implementation explicitly writes the generic message using fwrite(STDERR, ...).

The output streams were not independently separated during the runtime check.

#### Verification Matrix

| Requirement | Expected | Actual | Assessment |
|---|---|---|---|
| Handler process exit code | Non-zero | 1 | Verified |
| Generic error message | Present | Present | Verified |
| STDERR destination | STDERR | Explicit implementation present | Static verification |
| Original failed connection path | Non-zero exit code | Not repeated | Unverified |

The subsequent normal database connectivity check returned exit code 0.

This demonstrates the observed distinction between the simulated handler failure process and a successful database connectivity process.

#### Limitations

- The exception was constructed directly.
- No actual database connection failure occurred.
- The complete connection failure path was not exercised.
- The original invalid-credentials failure scenario was not repeated.
- STDERR was not independently captured separately from other terminal output.

#### Evidence

- Batch 6.2.
- Batch 6.4.
- Batch 6.5.
- Supporting Evidence SE-02.
- Supporting Evidence SE-04.
- Supporting Evidence SE-05.
- Original BUG-S2-03-02 documentation.

#### Final Status

Blocked.

The corrective handler behaviour was verified at runtime.

However, complete regression of the original database connection failure scenario remains outstanding.

BUG-S2-03-02 remains Open.

---

## 12. Additional Observations

### 12.1 Corrective Implementation Retained

The shared database configuration and error-handling files are unchanged relative to developer correction reference 7dd5c3e.

The inspected database failure handler contains the intended corrective logic for both inherited database failure defects.

This is a favourable static regression result.

It does not independently establish successful integrated application behaviour.

### 12.2 Dashboard Endpoint Differences

The dashboard endpoint differs from the developer correction reference.

Earlier ST-02 review established that the current dashboard uses the shared database connection.

The differences do not independently establish a new error-handling defect.

They are relevant when determining whether historical runtime evidence can be applied to the current implementation.

### 12.3 Failure Handler Process Outcome

The synthetic exception invocation returned exit code 1.

The subsequent successful database connectivity operation returned exit code 0.

The observed process outcomes are consistent with the intended distinction between failure and success.

The original database connection failure scenario remains unverified.

### 12.4 Internal Error Information

The inspected failure handler logs the database exception message internally.

The inspected client-facing JSON and plain-text response bodies contain generic messages.

No internal exception details are directly included in those response constructions.

This does not establish that sensitive information cannot be exposed through other application error paths, server configuration or log access.

Those areas were not independently assessed during ST-06.

### 12.5 Historical Frontend Error Handling Evidence

Previously reviewed S2-23 frontend documentation recorded:

- A successful employee dashboard response.
- A simulated network request failure.
- Display of an error message.
- Recovery following restoration of the request and manual refresh.

The loading indicator was recorded as Not Observed.

The frontend report did not independently establish:

- Backend HTTP 500 response handling.
- Authenticated database failure recovery.
- Automatic recovery without manual refresh.
- Complete shared loading component behaviour.

These results remain historical frontend evidence.

They are not counted as current backend test execution.

The frontend loading observation is not registered as a new backend defect.

### 12.6 Documentation and Classification Decisions

The original ST-06 test plan was retrieved and reviewed before final classification.

All four formal test cases remain Blocked because their complete requirements were not satisfied.

The direct handler invocation and normal connectivity check are recorded as supporting runtime checks.

No new formal bug was registered.

No existing defect was closed.

---

## 13. Supporting Evidence

The following evidence records relevant observed terminal results, implementation excerpts and reused historical evidence.

Formatting may be adjusted for readability.

Where only selected response fields or implementation lines are included, the evidence is identified as an excerpt.

The section is not represented as a complete byte-for-byte terminal transcript.

### SE-01 — Implementation Comparison

**Source:** Batch 6.1a.

**Command:**

```bash
git --no-pager diff --name-status 7dd5c3e HEAD -- backend/config/database.php backend/api/employee/dashboard.php backend/includes/error-handler.php
```

**Observed output:**

```text
M       backend/api/employee/dashboard.php
```

Only the dashboard endpoint was reported as modified among the three compared files.

No differences were reported for database.php or error-handler.php.

---

### SE-02 — Database Failure Handler

**Source:** Batch 6.2.

**Command:**

```bash
git --no-pager grep -n -A 30 'function failDatabaseConnection' HEAD -- backend/config/database.php
```

**Relevant implementation excerpt:**

```php
function failDatabaseConnection(PDOException $exception): never
{
    error_log('Database connection failed: ' . $exception->getMessage());

    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, 'A database error occurred.' . PHP_EOL);
        exit(1);
    }

    if (!headers_sent()) {
        http_response_code(500);
    }
```

Observed location: lines 70–81.

The remaining inspected implementation identifies applicable JSON responses using:

- Existing JSON content-type headers.
- The request's Accept header.
- API request paths.

Observed location: lines 83–100.

The corrective CLI and HTTP handling logic remains present.

This is static implementation evidence.

---

### SE-03 — Generic Error Response Construction

**Source:** Batch 6.3.

**Command:**

```bash
git show HEAD:backend/config/database.php | sed -n '98,115p'
```

**Observed implementation:**

```php
    if ($wantsJson) {
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode(['error' => 'Something went wrong. Please try again.']);
    } else {
        if (!headers_sent()) {
            header('Content-Type: text/plain; charset=utf-8');
        }
        echo 'A database error occurred.';
    }

    exit;
}
```

The inspected implementation constructs a generic JSON error response for applicable API requests.

Non-API requests receive a generic plain-text fallback.

The response body derived from this implementation is not represented as a newly captured HTTP response.

---

### SE-04 — CLI Failure Handler Runtime Verification

**Source:** Batch 6.4.

**Command:**

```bash
php -r 'require "backend/config/database.php"; failDatabaseConnection(new PDOException("QA simulated database failure"));'

echo "Exit code: $?"
```

**Observed output:**

```text
Database connection failed: QA simulated database failure
A database error occurred.
Exit code: 1
```

**Supporting check result:** Pass.

The failure handler terminated with the expected non-zero exit code.

The generic error message was displayed.

The exception was synthetic.

No actual database connection failure was introduced.

---

### SE-05 — Normal Database Connectivity

**Source:** Batch 6.5.

**Command:**

```bash
php -r 'require "backend/config/database.php"; $pdo = getDatabaseConnection(); echo "Database connectivity: ".$pdo->query("SELECT 1")->fetchColumn().PHP_EOL;'

echo "Exit code: $?"
```

**Observed output:**

```text
Database connectivity: 1
Exit code: 0
```

**Supporting check result:** Pass.

The normal shared PDO connection succeeded.

The read-only query returned the expected value.

The process terminated successfully.

This is not evidence of authenticated application recovery from an actual database outage.

---

### SE-06 — Reused Unauthenticated Dashboard Response

**Source:** S2-24 ST-02 TC-03.

**Evidence type:** Previously executed runtime test.

**Relevant response excerpt:**

```text
HTTP/1.1 401 Unauthorized
Content-Type: application/json; charset=utf-8
```

**Response body:**

```json
{"error":"Not authenticated"}
```

The previously executed request returned the expected authentication rejection.

No protected attendance information was returned.

The original formal Pass remains recorded under ST-02.

The result is reused without additional execution or duplicate formal test counting.

---

### SE-07 — Historical Database Failure Regression

**Source:** S2-22 QA documentation and BUG-S2-22-01.

**Evidence type:** Historical controlled failure verification.

Previously collected evidence established:

- HTTP 500 response.
- JSON response formatting.
- Generic error message following the developer correction.

Normal authenticated dashboard regression remained outstanding.

The historical evidence is referenced rather than reproduced as a new terminal transcript.

The original S2-22 documentation remains the authoritative source for the historical execution details.

---

### SE-08 — Original CLI Failure Defect

**Source:** S2-03 QA documentation and BUG-S2-03-02.

**Evidence type:** Historical defect verification.

The original failed database connection scenario returned exit code 0.

The corrected implementation explicitly terminates CLI failure handling using exit(1).

Current handler-level execution returned exit code 1.

The original connection failure scenario was not repeated during ST-06.

---

### SE-09 — Original Test Plan Verification

**Source:** Batch 6.6b.

**Command:**

```bash
git show HEAD:QA/sprint-02/S2-24/st-01-write-test-cases.md |
awk 'NR>=613 {if(NR>613 && /^### /) exit; print}'
```

The committed ST-06 test plan was retrieved.

The original requirements cover:

- Database failure response regression.
- Backend error response consistency.
- Recovery following backend failure.
- CLI database failure exit-code regression.

The original expected results and prerequisites were retained during final classification.

The test plan's original Not Run statuses represent its planning checkpoint rather than the final ST-06 assessment.

---

## 14. Acceptance Criteria Traceability

### AC-06 — Error Handling

| Test Case | Supporting Evidence | Final Status |
|---|---|---|
| TC-01 | Corrective implementation retained; historical HTTP 500 JSON response | Blocked |
| TC-02 | Reused HTTP 401 response; partial error contract evidence | Blocked |
| TC-03 | Normal database connectivity verified | Blocked |

**Backend acceptance criterion status:** Blocked.

The available evidence supports selected backend error-handling behaviour.

Complete authenticated failure handling and application recovery remain unverified.

Frontend loading and error presentation remain within frontend QA scope.

### Supporting Database Regression

| Test Case | Related Bug | Supporting Evidence | Final Status |
|---|---|---|---|
| TC-04 | BUG-S2-03-02 | Synthetic exception handler returned exit code 1 | Blocked |

The corrective CLI failure handler behaviour was verified.

The original connection failure regression remains outstanding.

TC-04 is supporting regression coverage rather than a direct frontend acceptance criterion.

---

## 15. Outstanding Requirements

### 15.1 Authentication Dependencies

| Requirement | Status |
|---|---|
| Obtain working Staff test credentials | Outstanding |
| Confirm supported Staff login procedure | Outstanding |
| Verify normal authenticated dashboard request | Outstanding |

### 15.2 Database Failure Regression

| Requirement | Status |
|---|---|
| Establish approved isolated database failure verification procedure | Outstanding |
| Verify current authenticated HTTP 500 response | Outstanding |
| Independently validate HTTP JSON response | Outstanding |
| Verify generic client-facing error message | Outstanding at current HTTP runtime level |
| Verify internal exception details are not exposed through the applicable HTTP response | Outstanding at current HTTP runtime level |
| Repeat original CLI database connection failure scenario | Outstanding |
| Independently verify STDERR output if required | Outstanding |

### 15.3 Recovery Verification

The following remain outstanding:

- Establish an approved backend failure condition.
- Restore the normal test environment.
- Confirm database connectivity.
- Perform a normal authenticated dashboard request.
- Verify returned attendance information.
- Verify applicable data integrity requirements following recovery.

The successful SELECT 1 check may support the connectivity portion of future verification but does not replace the complete recovery scenario.

### 15.4 Existing Bug Retest Requirements

#### BUG-S2-22-01

Retest the current dashboard implementation through the applicable approved database failure procedure.

Verify:

- HTTP status.
- Response content type.
- JSON validity.
- Generic error message.
- Absence of exposed internal database details.
- Normal authenticated behaviour after restoration.

#### BUG-S2-03-02

Retest the original failed CLI database connection scenario using an approved isolated procedure.

Verify:

- Non-zero process exit code.
- Generic error output.
- STDERR destination where required.
- Successful process behaviour under normal connectivity.

Preserve the original defect evidence.

Record the new regression result before considering closure.

### 15.5 API Contract Requirements

The following remain relevant:

- Confirm applicable backend error response contracts.
- Reconcile outdated API documentation.
- Resolve existing session validation defects.
- Verify relevant error scenarios against the approved implementation.
- Confirm frontend compatibility with the backend error response format.

### 15.6 Frontend QA Coordination

Frontend QA should independently verify:

- Loading indicator behaviour.
- Network failure presentation.
- Backend error presentation where applicable.
- Recovery behaviour.
- Use of intended shared loading and error components.

Historical frontend results may support retest planning.

They do not establish current integrated behaviour.

### 15.7 Retest Conditions

Retesting should occur when:

- Normal Staff authentication is available.
- Applicable error response contracts are confirmed.
- An approved isolated failure verification procedure is available.
- The intended integrated implementation is available.
- Relevant inherited defects are ready for regression verification.

Only affected scenarios should be repeated unless broader regression testing is justified.

---

## 16. Test Metrics

### 16.1 Formal ST-06 Integration Test Results

| Metric | Count |
|---|---:|
| Total formal test cases | 4 |
| Pass | 0 |
| Fail | 0 |
| Blocked | 4 |
| Not Run | 0 |
| Assessed | 4 |
| Definitive results | 0 |

### 16.2 Formal ST-06 Rates

| Metric | Calculation | Result |
|---|---|---|
| Assessment coverage | (Pass + Fail + Blocked) / Total | 100.00% |
| Definitive execution coverage | (Pass + Fail) / Total | 0.00% |
| Pass rate across planned cases | Pass / Total | 0.00% |
| Blocked rate | Blocked / Total | 100.00% |
| Pass rate among definitive results | Pass / (Pass + Fail) | N/A |

No formal ST-06 test case reached a definitive Pass or Fail result.

A zero formal pass rate does not indicate that all test cases failed.

### 16.3 Supporting Runtime Checks

| Supporting Check | Expected Result | Actual Result | Status |
|---|---|---|---|
| CLI failure handler | Generic error and non-zero exit code | Generic error and exit code 1 | Pass |
| Normal database connectivity | SELECT 1 returns 1; exit code 0 | SELECT 1 returned 1; exit code 0 | Pass |

| Metric | Count |
|---|---:|
| Supporting runtime checks executed | 2 |
| Supporting checks passed | 2 |
| Supporting checks failed | 0 |

Supporting check agreement rate:

2 / 2 = 100.00%.

The two checks are not complete integration regression test cases.

Individual output fields within each check are not counted as additional independent checks.

Static implementation inspection and historical evidence reuse are excluded from this runtime check count.

### 16.4 Bug Metrics

| Metric | Count |
|---|---:|
| Primary inherited regression defects reviewed | 2 |
| New confirmed bugs | 0 |
| Existing bugs closed | 0 |

BUG-S2-22-01 and BUG-S2-03-02 remain Open.

### 16.5 Cumulative S2-24 Formal Test Metrics

The following represents the assessment checkpoint after ST-06.

| Subtask | Total | Pass | Fail | Blocked | Not Run |
|---|---:|---:|---:|---:|---:|
| ST-02 — Data privacy | 5 | 1 | 0 | 4 | 0 |
| ST-03 — Time accuracy | 12 | 0 | 0 | 12 | 0 |
| ST-04 — Corrected entries | 5 | 0 | 0 | 5 | 0 |
| ST-06 — Error handling | 4 | 0 | 0 | 4 | 0 |
| Total | 26 | 1 | 0 | 25 | 0 |

| Metric | Count |
|---|---:|
| Total planned backend integration test cases | 26 |
| Pass | 1 |
| Fail | 0 |
| Blocked | 25 |
| Not Run | 0 |
| Assessed | 26 |
| Definitive results | 1 |

### 16.6 Cumulative S2-24 Rates

| Metric | Calculation | Result |
|---|---|---|
| Assessment coverage | 26 / 26 | 100.00% |
| Definitive execution coverage | 1 / 26 | 3.85% |
| Pass rate across planned cases | 1 / 26 | 3.85% |
| Fail rate | 0 / 26 | 0.00% |
| Blocked rate | 25 / 26 | 96.15% |
| Not Run rate | 0 / 26 | 0.00% |
| Pass rate among definitive results | 1 / 1 | 100.00% |

The definitive pass rate is based on one formal test case only.

The 100% assessment coverage means that all planned backend integration test cases have received a status.

It does not mean that all test cases were successfully executed.

ST-01 test planning completion is not counted as an additional integration test pass.

ST-05 frontend cross-device testing is excluded from these backend metrics.

Supporting runtime checks and historical evidence are excluded from the formal integration test totals.

ST-07 bug tracking and consolidated QA documentation remain outstanding.

---

## 17. Overall Assessment

### Verified Supporting Behaviour

The available evidence establishes that:

- The shared database failure handler remains unchanged relative to the developer correction reference.
- The inspected handler contains CLI-specific error handling.
- The inspected handler explicitly uses exit(1) for CLI failure.
- The inspected handler contains HTTP 500 response handling.
- The inspected handler constructs a generic JSON error response for applicable API requests.
- The synthetic exception invocation returned exit code 1.
- Normal database connectivity succeeded.
- The normal database connectivity process returned exit code 0.

Both newly executed supporting runtime checks passed.

### Reused Evidence

Previously collected evidence supports:

- Corrected controlled database failure response behaviour under S2-22.
- Unauthenticated HTTP 401 response behaviour under S2-24 ST-02.
- Historical frontend network failure presentation and recovery following manual refresh.

These results are not counted as newly executed ST-06 tests.

### Outstanding Integration Verification

The following remain unverified:

- Current authenticated HTTP database failure response.
- Complete backend error response consistency.
- Independent current HTTP JSON parsing.
- Original CLI database connection failure regression.
- Application recovery following an actual backend failure.
- Authenticated dashboard attendance information following recovery.
- Complete frontend loading and error presentation.

### Existing Defect Assessment

BUG-S2-22-01 remains Open.

The corrective implementation remains present, but complete authenticated regression is outstanding.

BUG-S2-03-02 remains Open.

Handler-level corrective behaviour was verified, but the original connection failure scenario remains outstanding.

No new confirmed defect was identified during ST-06.

### Final Subtask Status

**Blocked**

### QA Sign-Off

**Withheld**

The available supporting evidence is favourable for the shared database failure handler and normal database connectivity.

However, the complete integration and regression requirements have not been satisfied.

The backend portion of AC-06 remains Blocked.

The ST-06 assessment is complete within the currently available baseline, environment and prerequisites.

This does not constitute successful completion of all required error-handling testing.

---

## 18. Notes

### Documentation and Evidence Integrity

This report preserves the distinction between:

- Formal integration test results.
- Supporting runtime checks.
- Static implementation verification.
- Historical regression evidence.
- Reused test execution results.
- Unverified application behaviour.

The original test case requirements were retained.

No supporting runtime check has been counted as a formal integration pass.

No previously recorded formal test result has been counted twice.

No existing defect has been closed.

No new formal bug has been registered.

### Testing Limitations

- Normal Staff authentication remained unavailable.
- The cause of the authentication problem was not established.
- No actual database outage was introduced.
- No actual failed database connection was induced during ST-06.
- The CLI exception was synthetic.
- STDERR was not independently separated from other terminal output.
- No authenticated HTTP 500 response was captured.
- No new independent HTTP JSON parsing check was performed.
- Complete backend error response consistency was not established.
- No authenticated application recovery was demonstrated.
- The dashboard endpoint differs from the developer correction reference.
- The complete shared error-handler implementation was not independently reviewed.
- No frontend execution was performed.
- No production environment was tested.

### Database Integrity

The normal database connectivity verification used a read-only SELECT 1 query.

No attendance records, staff records or audit records were created, modified or deleted by the executed checks.

No database credentials were changed.

The database service was not stopped.

No additional fixtures were introduced.

No database cleanup or rollback was required.

A comprehensive before-and-after database comparison was not performed.

### Repository Integrity

No application code was modified.

No other team's branch was pulled or integrated.

Testing used the existing QA3 baseline.

The report is intended to be committed as a documentation-only change.

### Related Documentation

- QA/sprint-02/S2-24/st-01-write-test-cases.md
- QA/sprint-02/S2-24/st-02-test-data-privacy.md
- QA/sprint-02/S2-24/st-03-test-time-accuracy.md
- QA/sprint-02/S2-24/st-04-test-corrected-entries.md
- QA/sprint-02/S2-03/
- QA/sprint-02/S2-22/

### Next Steps

Complete ST-06 documentation verification and remote publication.

Proceed with ST-07 bug tracking and findings consolidation.

Prepare the consolidated S2-24 QA summary.

Verify the complete S2-24 documentation directory remotely.

Prepare the developer and QA Command Centre handover.

Retain all outstanding regression and integration requirements.

Reassess blocked scenarios when the required dependencies become available.

---

**End of ST-06 QA Report**


# S2-24 — ST-02: Test Data Privacy

## 1. Information

| Field | Details |
|---|---|
| Project | Digital Attendance Tracking System |
| Team | Team 3 |
| Sprint | Sprint 2 |
| Ticket | S2-24 |
| Subtask | ST-02 — Test data privacy |
| QA Engineer | Aviv Arendse |
| Date | 6 December 2026 |
| Testing Scope | Backend authentication and employee data privacy |
| Repository Branch | QA3 |
| Testing Baseline | 4c0969c49127aaa944ef86d86b915d543179397f |
| Implementation Baseline | be255767af5fc6e7b2db80f19b16cd17713d2038 |
| Final Subtask Status | Blocked |

---

## 2. Objective

Verify that the Employee Dashboard API protects employee attendance information and restricts access to the appropriate authenticated employee.

The assessment covers:

- Authenticated employee identity.
- Employee attendance data isolation.
- Unauthenticated dashboard access.
- Session invalidation after logout.
- Regression of previously identified session validation defects.

The assessment is restricted to backend functionality.

Browser caching, frontend routing and visual behaviour after logout are assigned to frontend QA.

---

## 3. Acceptance Criteria

### AC-01 — Employee Data Privacy

Logged-in employees must not be able to access another employee's attendance information through manipulated URLs or request parameters.

Supporting security requirements include:

- Unauthenticated requests must be rejected.
- Employee identity must be determined from trusted authentication state.
- Protected employee information must not be disclosed to unauthorized users.
- Logout must invalidate authenticated access.
- Invalid session identities must be handled appropriately.

The supporting requirements are QA-derived verification requirements and do not constitute additional officially approved ticket acceptance criteria.

---

## 4. Test Cases

| Test ID | Description | Priority | Final Status |
|---|---|---|---|
| TC-01 | Authenticated employee data | P0 | Blocked |
| TC-02 | Employee data isolation | P0 | Blocked |
| TC-03 | Unauthenticated dashboard access | P0 | Pass |
| TC-04 | Session invalidation after logout | P0 | Blocked |
| TC-05 | Session validation regression | P0 | Blocked |

Full planned test procedures are documented in:

QA/sprint-02/S2-24/st-01-write-test-cases.md

Test identifiers in this report are local to ST-02.

---

## 5. Related Bugs and Findings

### 5.1 Existing Backend Defects

| Bug ID | Description | Severity | Status |
|---|---|---|---|
| BUG-S2-22-02 | Invalid numeric session identities produce HTTP 500 | Medium | Open |
| BUG-S2-22-03 | Incomplete session validation | High | Open |

Both defects were previously confirmed during S2-22 testing.

The original defect reports remain authoritative for reproduction evidence, expected behaviour and retest requirements.

Neither defect was independently reproduced or verified as resolved during this assessment.

### 5.2 Related Frontend Defect

| Bug ID | Description | Severity | Status |
|---|---|---|---|
| BUG-S2-23-01 | Dashboard remains accessible or visible after logout in reported Chrome scenario | High | Open |

The frontend defect was previously documented by Michaela Maart.

Browser-specific retesting remains assigned to frontend QA.

Backend logout invalidation remains within the scope of TC-04.

The historical browser observation does not independently establish a backend authentication defect.

### 5.3 Additional Findings

The following observations were identified during static implementation comparison:

- Dashboard implementation differs between the developer fix commit and the approved QA3 baseline.
- Weekly attendance statistics fields are absent from the current dashboard response construction.
- Explicit endpoint-level cache-control configuration differs between the compared implementations.
- Dashboard-specific database connection handling has been replaced by shared database connection handling in the current QA3 version.
- Demo and preview response functionality differs between the compared implementations.
- JSON response helper declaration behaviour differs.

These observations are not classified as new confirmed defects.

---

## 6. Testing History

| Batch | Activity | Outcome |
|---|---|---|
| 3.1 | Execution readiness assessment | Authentication prerequisites unavailable |
| 3.2 | Unauthenticated dashboard request | Pass |
| 3.3 | Relevant implementation file comparison | Dashboard implementation difference identified |
| 3.4 | Dashboard implementation review | Static discrepancies identified |
| 3.5 | Implementation history review | Differences documented; cause unverified |
| 3.6 | Final test assessment | 1 Pass, 4 Blocked |
| 3.7 | Documentation preflight | Pass |
| 3.8 | Documentation file preparation | Completed as reported by QA |
| 3.9 | Subtask report preparation | Prepared |

---

## 7. Testing Environment

| Component | Configuration |
|---|---|
| Operating System | Windows |
| Terminal | Git Bash |
| Backend | PHP |
| PHP Version | 8.6.0 |
| Database | MySQL |
| MySQL Version | 8.0.46 |
| Database Name | attendance_db |
| Database Port | 3307 |
| PHP Server Port | 8080 |
| Application Timezone | Africa/Johannesburg |
| Repository Branch | QA3 |
| Testing Baseline | 4c0969c49127aaa944ef86d86b915d543179397f |
| Dashboard Endpoint | http://127.0.0.1:8080/backend/api/employee/dashboard.php |

Environment readiness was established during S2-24 preparation.

Normal Staff authentication remained unavailable.

The cause of the unsuccessful authentication was not established.

---

## 8. Implementation Files

The following files were included in the relevant implementation comparison:

- backend/api/employee/dashboard.php
- backend/includes/session.php
- backend/includes/auth-guard.php
- backend/includes/login-controller.php
- backend/api/auth/login.php
- backend/api/auth/logout.php

Additional backend comparison identified:

- backend/api/dashboard.php

The current QA3 implementation was compared against developer commit:

7dd5c3e6d91d518bc5e1b123771e90658d95b85f

This comparison was performed using existing Git objects.

No additional branches were pulled or integrated.

---

## 9. Preconditions

| Precondition | Availability |
|---|---|
| Approved QA3 baseline | Available |
| Running local PHP server | Available |
| Application database connectivity | Previously verified |
| Dashboard endpoint | Available |
| Working Staff test account | Unavailable |
| Two distinct working Staff accounts | Unavailable |
| Successful normal authentication | Not established |
| Authenticated logout verification | Blocked |
| Approved session regression prerequisites | Not established |

The missing authentication prerequisites prevented complete execution of the planned employee privacy assessment.

---

## 10. Testing Approach

The assessment used the following evidence categories.

### 10.1 Runtime Verification

A normal unauthenticated GET request was submitted to the local Employee Dashboard API.

The HTTP response status, response headers and response body were inspected.

### 10.2 Static Implementation Review

Git comparisons were used to identify implementation differences between the current QA3 baseline and the previously identified developer commit.

Static observations were not treated as successful runtime integration tests.

### 10.3 Historical Evidence Review

Previously confirmed S2-22 session validation defects and the related S2-23 frontend logout defect were considered.

Historical failures were retained under their original defect identifiers.

They were not counted as newly executed S2-24 failures.

### 10.4 Blocked Test Assessment

Test cases requiring unavailable authentication or regression prerequisites were classified as Blocked.

No passing result was assigned solely on the basis of static implementation evidence.

No controlled session substitution was used to represent successful normal authentication.

---

## 11. Test Execution

### 11.1 TC-01 — Authenticated Employee Data

| Field | Details |
|---|---|
| Test Type | Positive integration |
| Expected Result | Dashboard returns only the authenticated employee's identity and attendance information |
| Actual Result | Required normal authentication could not be established |
| Evidence Type | Prerequisite assessment |
| Status | Blocked |

#### Assessment

Existing Staff credentials remained unsuccessful during preparation.

The authenticated dashboard response could therefore not be retrieved through the normal supported login procedure.

No conclusion can be made regarding the accuracy of authenticated employee identity or attendance ownership.

#### Outstanding Verification

- Obtain a working Staff test account.
- Complete normal authentication.
- Compare dashboard information against the corresponding employee database records.

---

### 11.2 TC-02 — Employee Data Isolation

| Field | Details |
|---|---|
| Test Type | Access-control integration |
| Expected Result | Employees receive only their own attendance information |
| Actual Result | Two working authenticated Staff accounts were unavailable |
| Evidence Type | Prerequisite assessment and supporting static review |
| Status | Blocked |

#### Assessment

The required employee-to-employee isolation verification could not be completed.

Static review indicates that the dashboard obtains its employee identifier from session state.

However, this does not independently establish that the complete authentication and authorization workflow prevents cross-employee information disclosure.

#### Outstanding Verification

- Obtain two distinct active Staff test accounts.
- Establish distinguishable attendance records for both accounts.
- Complete the approved employee isolation test procedure.
- Verify that each employee receives only their own attendance information.

---

### 11.3 TC-03 — Unauthenticated Dashboard Access

| Field | Details |
|---|---|
| Test Type | Negative integration |
| Execution Date | 6 December 2026 |
| Execution Time | 18:52:57 SAST |
| Request Method | GET |
| Authentication | None supplied |
| Expected HTTP Status | 401 Unauthorized |
| Actual HTTP Status | 401 Unauthorized |
| Expected Response | Appropriate JSON authentication error |
| Actual Response | JSON authentication error |
| Protected Employee Data Returned | None |
| Evidence Type | Runtime |
| Status | Pass |

#### Execution Procedure

1. Submit a normal GET request to the local dashboard endpoint without authentication.
2. Inspect the returned HTTP status.
3. Inspect the response content type.
4. Inspect the response body for protected employee information.

#### Expected Result

- The request is rejected.
- HTTP 401 Unauthorized is returned.
- The response follows the expected JSON error contract.
- No protected employee information is disclosed.

#### Actual Result

The endpoint returned HTTP 401 Unauthorized.

The response content type was:

    application/json; charset=utf-8

The response body was:

    {"error":"Not authenticated"}

No employee identity, attendance records or attendance totals were returned.

#### Additional Response Observations

- A PHP session cookie was issued.
- The cookie included HttpOnly.
- The cookie included SameSite=Lax.
- Cache-Control included no-store, no-cache and must-revalidate.
- Pragma included no-cache.

Issuing a session cookie during an unauthenticated request does not independently establish an authentication defect.

The session identifier has been redacted from the supporting evidence.

#### Conclusion

The observed response satisfied the expected unauthenticated access rejection behaviour.

This test passed.

The result does not establish authenticated employee isolation or logout invalidation.

---

### 11.4 TC-04 — Session Invalidation After Logout

| Field | Details |
|---|---|
| Test Type | Authentication integration |
| Expected Result | Logout invalidates authenticated dashboard access |
| Actual Result | Successful normal authentication could not be established |
| Evidence Type | Prerequisite assessment and historical evidence |
| Status | Blocked |

#### Assessment

A valid authenticated session is required before backend logout invalidation can be verified.

Existing Staff credentials remained unsuccessful.

Consequently, the complete authentication, dashboard access, logout and subsequent access verification sequence could not be performed.

#### Related Historical Evidence

BUG-S2-23-01 documents reported browser-specific dashboard behaviour after logout.

That historical observation does not independently establish whether the underlying server-side session remained authenticated.

#### Outstanding Verification

- Obtain a working Staff account.
- Establish successful normal dashboard access.
- Complete logout through the supported application procedure.
- Verify backend rejection of subsequent protected requests.
- Coordinate browser-specific regression testing with frontend QA.

---

### 11.5 TC-05 — Session Validation Regression

| Field | Details |
|---|---|
| Test Type | Regression |
| Related Bugs | BUG-S2-22-02, BUG-S2-22-03 |
| Expected Result | Previously identified session validation defects are resolved |
| Actual Result | Static review completed; runtime regression not completed |
| Evidence Type | Static and historical |
| Status | Blocked |

#### Static Review

The relevant implementation files were compared between developer commit 7dd5c3e and the current QA3 baseline.

The dashboard endpoint was the only modified file among the six initially selected implementation files.

The displayed session validation changes did not demonstrate additional positive employee identity validation or additional role and employee existence validation.

No demonstrated correction for either inherited session defect was established through the comparison.

#### Regression Assessment

The approved runtime regression prerequisites were not established.

Further runtime regression execution was deferred.

The original defect evidence remains applicable as historical evidence.

Neither defect is classified as resolved.

#### Outstanding Verification

- Obtain the applicable regression prerequisites.
- Confirm the intended developer corrections.
- Perform the original defect-specific retest procedures.
- Record new runtime evidence.
- Close the defects only if their applicable retest criteria are satisfied.

---

## 12. Additional Observations

### 12.1 Relevant Implementation File Comparison

| File | Comparison Result |
|---|---|
| backend/api/employee/dashboard.php | Modified |
| backend/includes/session.php | Unchanged |
| backend/includes/auth-guard.php | Unchanged |
| backend/includes/login-controller.php | Unchanged |
| backend/api/auth/login.php | Unchanged |
| backend/api/auth/logout.php | Unchanged |

The comparison establishes differences between two Git revisions.

It does not independently establish the chronological introduction of a change or the reason for the difference.

### 12.2 Broader Backend Comparison

The broader backend comparison returned:

| File | Difference |
|---|---|
| backend/api/dashboard.php | Deleted relative to comparison commit |
| backend/api/employee/dashboard.php | Modified relative to comparison commit |

No additional backend file differences were reported by this comparison.

### 12.3 Dashboard Implementation Differences

| Area | Developer Commit 7dd5c3e | Current QA3 |
|---|---|---|
| Database connection | Dashboard-specific connection helper | Shared database connection |
| Demo response functionality | Present | Absent from compared endpoint |
| Preview response functionality | Present | Absent from compared endpoint |
| Explicit endpoint cache-control header | Present | Absent |
| Weekly attendance statistics | Additional fields present | Additional fields absent |
| JSON response helper | Conditional declaration | Unconditional declaration |

These are static implementation differences.

Their complete functional impact has not been established.

### 12.4 Weekly Attendance Statistics Contract

The following fields were present in the compared developer implementation but absent from the current QA3 response construction:

- week_days_present
- week_working_days
- week_attendance_rate

Historical S2-23 frontend QA evidence included weekly attendance statistics.

The current frontend's dependency on these fields requires verification.

Potential impact includes incomplete or inconsistent weekly attendance statistics if the current frontend expects these response fields.

No authenticated runtime failure or frontend rendering failure was demonstrated during ST-02.

Classification:

Static API contract discrepancy — potential integration regression.

Carry forward to ST-03 and coordinate with frontend QA.

### 12.5 Cache-Control Behaviour

The current dashboard endpoint does not contain the same explicit cache-control declaration as the compared developer implementation.

However, TC-03 returned:

    Cache-Control: no-store, no-cache, must-revalidate

Therefore, the removal of the explicit endpoint declaration does not establish that cache-control protection is absent.

Authenticated response behaviour and browser-specific logout regression remain unverified.

### 12.6 Implementation History

The reviewed Git history included the following commits:

| Commit | Description |
|---|---|
| 6ef8877 | updated file paths and directories |
| 5a232c9 | Move dashboard endpoint to api/employee and update paths |
| 8fc1ae6 | Fix staff login through Team 3 dashboard API |
| 16b6ed1 | Move employee dashboard into Team 3 owned folders |

The history indicates changes involving dashboard endpoint placement and integration.

The precise reason for the current implementation discrepancy was not established.

Further history investigation was deferred to prioritize remaining integration assessments.

Developer clarification remains required.

---

## 13. Supporting Evidence

### 13.1 Runtime Request

    curl -sS -i "http://127.0.0.1:8080/backend/api/employee/dashboard.php"

### 13.2 Runtime Response

    HTTP/1.1 401 Unauthorized
    Date: Sun, 06 Dec 2026 16:52:57 GMT
    Connection: close
    X-Powered-By: PHP/8.6.0
    Content-Type: application/json; charset=utf-8
    Set-Cookie: PHPSESSID=[REDACTED]; path=/; HttpOnly; SameSite=Lax
    Expires: Thu, 19 Nov 1981 08:52:00 GMT
    Cache-Control: no-store, no-cache, must-revalidate
    Pragma: no-cache

    {"error":"Not authenticated"}

The session identifier was redacted.

The remaining response details are retained from the supplied terminal output.

### 13.3 Relevant Implementation Comparison

    M       backend/api/employee/dashboard.php

The comparison included six selected authentication and dashboard implementation files.

Only the dashboard endpoint was reported as modified.

### 13.4 Broader Backend Comparison

    D       backend/api/dashboard.php
    M       backend/api/employee/dashboard.php

### 13.5 Implementation Review Evidence

The full dashboard implementation comparison was reviewed during Batch 3.4.

The relevant differences are summarized in Section 12.

The full source-code diff is not duplicated in this report.

### 13.6 Related Documentation

- QA/sprint-02/S2-24/st-01-write-test-cases.md
- QA/sprint-02/S2-22/qa-summary.md
- Existing BUG-S2-22-02 defect report.
- Existing BUG-S2-22-03 defect report.
- Existing BUG-S2-23-01 frontend defect report.

---

## 14. Acceptance Criteria Traceability

| Requirement | Test Coverage | Verification Outcome |
|---|---|---|
| Authenticated employee identity | TC-01 | Blocked |
| Employee-to-employee data isolation | TC-02 | Blocked |
| Unauthenticated access rejection | TC-03 | Pass |
| Session invalidation after logout | TC-04 | Blocked |
| Existing session validation regression | TC-05 | Blocked |

### AC-01 Assessment

**Blocked — insufficient authenticated integration evidence.**

Unauthenticated access rejection was successfully verified.

However, the central employee-to-employee data isolation requirement could not be verified.

AC-01 cannot be considered satisfied based solely on TC-03.

---

## 15. Outstanding Requirements

| Reference | Requirement | Status |
|---|---|---|
| BL-01 | Working Staff test accounts | Blocked |
| BL-02 | Normal integrated authentication | Runtime verification blocked |
| BL-07 | Account activation rules | Clarification required |
| BL-08 | Session expiry behaviour | Clarification required |
| BL-10 | Existing session validation defects | Open |
| BL-11 | Authenticated regression testing | Blocked |

### Required Developer Actions

1. Provide or restore working Staff test accounts.
2. Confirm the supported authentication and logout procedures.
3. Clarify the intended dashboard implementation baseline.
4. Confirm whether corrections for BUG-S2-22-02 and BUG-S2-22-03 are available.
5. Clarify the expected weekly attendance statistics API contract.
6. Confirm whether the current implementation differences are intentional.

### Required QA Actions

1. Complete the four blocked test cases when their prerequisites become available.
2. Retest the inherited session defects against the approved corrected implementation.
3. Coordinate logout regression verification with frontend QA.
4. Carry the weekly attendance statistics contract discrepancy forward to ST-03.
5. Preserve original defect evidence and identifiers.
6. Update the consolidated S2-24 assessment after outstanding verification.

---

## 16. Test Metrics

### 16.1 Test Results

| Metric | Count |
|---|---:|
| Planned Test Cases | 5 |
| Test Cases Assessed | 5 |
| Pass | 1 |
| Fail | 0 |
| Blocked | 4 |
| Not Run | 0 |
| Definitive Test Results | 1 |
| New Runtime Test Cases Executed | 1 |
| New Confirmed Bugs | 0 |
| Inherited Backend Session Defects Remaining Open | 2 |

### 16.2 Coverage Metrics

| Metric | Result |
|---|---:|
| Assessment Coverage | 100% |
| Definitive Execution Coverage | 20% |
| Pass Rate Across Planned Cases | 20% |
| Pass Rate Among Definitive Results | 100% |
| Blocked Test Rate | 80% |

Calculations:

- Assessment coverage: 5 / 5 × 100 = 100%.
- Definitive execution coverage: 1 / 5 × 100 = 20%.
- Pass rate across planned cases: 1 / 5 × 100 = 20%.
- Pass rate among definitive results: 1 / 1 × 100 = 100%.
- Blocked test rate: 4 / 5 × 100 = 80%.

The 100% pass rate among definitive results applies to only one executed test.

It must not be interpreted as complete employee privacy verification.

Historical failures and static observations are excluded from new runtime test execution totals.

---

## 17. Overall Assessment

### Verified Behaviour

The Employee Dashboard API successfully rejected an unauthenticated request with HTTP 401 Unauthorized and an appropriate JSON error response.

No protected employee information was returned in the observed response.

### Unverified Behaviour

The following remain unverified:

- Authenticated employee identity accuracy.
- Employee-to-employee data isolation.
- Backend session invalidation after logout.
- Resolution of previously identified session validation defects.
- Complete authenticated dashboard response behaviour.

### Existing Defects

BUG-S2-22-02 and BUG-S2-22-03 remain Open.

The related frontend defect BUG-S2-23-01 remains Open pending applicable verification.

No new confirmed S2-24 defect was established during ST-02.

### Final Subtask Status

**BLOCKED — Required authenticated integration verification could not be completed.**

| Assessment Area | Result |
|---|---|
| Unauthenticated Access Rejection | Pass |
| Authenticated Data Privacy | Blocked |
| Employee Data Isolation | Blocked |
| Logout Session Invalidation | Blocked |
| Session Defect Regression | Blocked |
| AC-01 Verification | Blocked |
| Subtask Assessment | Concluded within available scope |
| Production Readiness | Not established |

The assessment is concluded for the currently available environment and prerequisites.

This does not establish successful completion of the employee data privacy requirement.

---

## 18. Notes

- Only one new runtime test case was executed.
- Four test cases were assessed as Blocked because required verification could not be completed.
- Blocked test cases are not counted as confirmed application failures.
- Static implementation findings are not counted as new runtime defects.
- Historical S2-22 failures remain associated with their original defect reports.
- The reason for the unsuccessful Staff authentication remains unknown.
- The reason for the dashboard implementation discrepancy remains unverified.
- Further implementation history investigation was deferred to prioritize remaining testing.
- The weekly attendance statistics contract discrepancy requires further integration review.
- No existing defects were closed.
- No new defects were confirmed.
- No application code was modified.
- No database records were intentionally modified.
- No additional team branches were integrated.
- The session identifier in the HTTP evidence was redacted.
- Frontend browser testing remains assigned to Michaela Maart.
- Production sign-off remains pending.

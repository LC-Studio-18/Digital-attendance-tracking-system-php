# S2-22 — ST-08: Write Security Test

## 1. Information

| Field | Details |
|---|---|
| Project | Digital Attendance Tracking System |
| Team | Team 3 |
| Sprint | Sprint 2 |
| Ticket ID | S2-22 |
| Ticket | Employee dashboard endpoints |
| Subtask ID | ST-08 |
| Subtask | Write security test |
| Assigned Developer | Specific subtask assignment unconfirmed |
| Related Requirements | AC-01, AC-06 |
| QA Tester | Aviv Arendse |
| QA Branch | QA3 |
| Current QA Status | Pass — within tested scope |
| Total Test Cases | 10 |
| Passed | 10 |
| Failed | 0 |
| Blocked | 0 |
| Not Run | 0 |
| New Confirmed Bugs | 0 |
| Supporting Database Assertions | 8 passed, 0 failed |
| Testing Period | 3–5 December 2026 |
| Final Implementation Baseline | 1fc51eb |
| Documentation Baseline | bcc35ff |

---

## 2. Objective

Verify that the Employee Dashboard API restricts dashboard information to the authenticated employee.

The authenticated session must determine which employee's information is returned.

Employee identifiers supplied through request parameters or request bodies must not override the authenticated identity.

This subtask also assesses the developer-provided security testing deliverable and independently verifies the reported database query isolation results.

### 2.1 Testing objectives

- Verify that unauthenticated requests are rejected.
- Verify that authenticated employees receive their own dashboard information.
- Verify employee data isolation in both directions between two test accounts.
- Verify that request-supplied employee identifiers do not override the authenticated identity.
- Verify that returned attendance records belong to the intended employee.
- Review the developer's documented security test scenarios.
- Independently execute the developer's database isolation test suite.
- Identify limitations in the available security testing evidence.

### 2.2 Scope distinction

ST-08 primarily concerns authorization and employee data isolation.

ST-02 concerns authentication and session validity.

Although these subtasks share some test evidence, their primary testing objectives differ.

A passing ST-08 result does not invalidate the authentication defects confirmed under ST-02.

---

## 3. Acceptance Criteria

### 3.1 AC-01 — Employee data isolation

The Employee Dashboard endpoint must return information belonging only to the authenticated employee.

The employee identifier must be derived from the authenticated session rather than from a requester-supplied identifier.

### 3.2 AC-06 — Authentication rejection

Requests without a valid authenticated session must be rejected with HTTP 401 and a JSON authentication error.

ST-08 verifies the unauthenticated request scenarios relevant to employee data isolation.

The complete invalid-session assessment remains documented under ST-02.

### 3.3 Developer security testing deliverable

The developer-provided security test document specifies four API scenarios:

1. Authenticated employee receives their own information.
2. A different employee identifier supplied in the URL does not override the authenticated identity.
3. A different employee identifier supplied in the request body does not override the authenticated identity.
4. A request without an authenticated session is rejected.

All four documented scenarios must pass within the tested API conditions.

### 3.4 Database query isolation

Attendance records returned by the dashboard query functions must belong to the employee whose identifier was supplied to those functions.

Database query isolation is a supporting verification layer.

It does not independently establish API authentication or authorization.

---

## 4. Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Unauthenticated request containing staff ID in URL | HTTP 401; no employee data | Pass |
| TC-02 | Unauthenticated request containing staff ID in body | HTTP 401; no employee data | Pass |
| TC-03 | Authenticated Staff A requests dashboard | HTTP 200; Staff A's information only | Pass |
| TC-04 | Authenticated Staff B requests dashboard | HTTP 200; Staff B's information only | Pass |
| TC-05 | Staff A supplies Staff B's ID in URL | Staff A's information only | Pass |
| TC-06 | Staff A supplies Staff B's ID in request body | Staff A's information only | Pass |
| TC-07 | Staff B supplies Staff A's ID in URL | Staff B's information only | Pass |
| TC-08 | Staff B supplies Staff A's ID in request body | Staff B's information only | Pass |
| TC-09 | Request without authenticated session or supplied staff ID | HTTP 401; JSON authentication error | Pass |
| TC-10 | Execute database query isolation test suite | All record ownership and fixture assertions pass | Pass |

### 4.1 Test accounting

The ten formal test cases include previously executed scenarios consolidated under ST-08.

Some API response evidence is shared with ST-01 and ST-02.

These shared scenarios must not be represented as additional independent HTTP executions in the consolidated ticket summary.

TC-10 represents one formal QA test case containing eight database assertions.

The eight assertions are recorded separately as supporting evidence rather than eight additional formal test cases.

---

## 5. Linked Bugs

No new confirmed bugs were identified during the ST-08 assessment.

The passing employee data isolation scenarios do not establish that all authentication conditions are handled correctly.

---

## 6. Related Bugs

| Bug ID | Description | Proposed Severity | Status |
|---|---|---|---|
| BUG-S2-22-02 | Non-positive staff identifiers return HTTP 500 instead of HTTP 401 | Medium | Open |
| BUG-S2-22-03 | Incomplete authentication validation accepts invalid session states | High | Open |

### 6.1 BUG-S2-22-02

The Employee Dashboard endpoint incorrectly handles certain invalid session identifiers.

This defect concerns authentication error handling and remains documented under ST-02.

[BUG-S2-22-02](bugs/BUG-S2-22-02.md)

### 6.2 BUG-S2-22-03

The Employee Dashboard endpoint accepts certain incomplete or invalid authentication states.

Protected employee information was returned during one controlled incomplete-session scenario.

External exploitability has not been demonstrated.

This defect remains relevant to the wider security assessment even though the documented ST-08 data isolation scenarios passed.

[BUG-S2-22-03](bugs/BUG-S2-22-03.md)

### 6.3 Bug accounting

Neither related bug is counted as a new ST-08 defect.

Both defects were identified and documented under ST-02.

Their existing failed test results remain unchanged.

---

## 7. Related Findings

### 7.1 Outdated developer security test endpoint

The developer security test document references:

```text
/api/dashboard
```

The endpoint tested against the final implementation baseline is:

```text
/backend/api/employee/dashboard.php
```

The documentation should be updated to reflect the current implementation and applicable routing configuration.

The old documented path is not assumed to be an available deployment route.

### 7.2 Developer verification status

The developer document states that runtime API verification is still required.

QA has subsequently executed the corresponding API scenarios using controlled authenticated session fixtures.

The developer document has not been updated by QA.

### 7.3 Database assertion coverage

The database test script prints hours summaries and attendance status.

However, it does not contain assertions verifying the correctness of those values.

The script's passing result must not be used as independent proof of accurate attendance calculations.

### 7.4 Database failure handling

The shared database connection failure behaviour documented under BUG-S2-03-02 may cause a CLI script to terminate without an appropriate failure exit code.

Consequently, the database isolation test execution was assessed using both its printed assertion summary and process exit code.

The observed successful execution included the complete expected summary.

### 7.5 Finding classification

These observations are recorded as supporting findings.

No additional formal bug identifiers have been assigned under ST-08.

---

## 8. Testing History

### 8.1 Initial API testing

| Field | Details |
|---|---|
| Date | 3 December 2026 |
| QA Tester | Aviv Arendse |
| Branch | QA3 |
| Implementation Baseline | 4d5fc60 |
| Environment | Local development |
| Testing Method | HTTP requests using cURL |
| Relevant Scenarios | Unauthenticated requests and initial authenticated dashboard responses |

Initial testing identified the endpoint's behaviour when requests were made without an authenticated session.

The earlier implementation contained multiple dashboard endpoint locations.

Subsequent testing was performed against the corrected employee dashboard endpoint.

### 8.2 Corrected endpoint regression testing

| Field | Details |
|---|---|
| Date | 4 December 2026 |
| QA Tester | Aviv Arendse |
| Branch | QA3 |
| Implementation Baseline | 1fc51eb |
| Environment | Local development |
| Testing Method | cURL and controlled PHP session fixtures |
| Relevant Scenarios | Authenticated employee responses and bidirectional data isolation |

The corrected implementation was integrated into QA3 before regression testing.

Both employee accounts received their own dashboard information when another employee identifier was supplied.

### 8.3 Final coverage reconciliation

| Field | Details |
|---|---|
| Date | 5 December 2026 |
| QA Tester | Aviv Arendse |
| Branch | QA3 |
| Current Commit | bcc35ff |
| Backend Implementation Baseline | 1fc51eb |
| Environment | Personal laptop |
| Testing Method | Source review, documentation review, regression smoke check and PHP CLI test execution |

The final assessment included:

- Verification that the backend implementation remained unchanged.
- Review of the developer security test document.
- Review of the database isolation test script.
- PHP syntax validation.
- Independent database isolation test execution.
- Consolidation of historical API evidence.

---

## 9. Testing Environment

| Component | Details |
|---|---|
| Operating System | Windows |
| Terminal | Git Bash / UCRT64 |
| PHP Version | 8.6.0 |
| Database | MySQL 8.0.46 |
| Database Name | attendance_db |
| Database Host | 127.0.0.1 |
| Database Port | 3307 |
| Development Server | PHP built-in development server |
| Application Port | 8080 |
| Endpoint | /backend/api/employee/dashboard.php |
| HTTP Method | GET |
| HTTP Testing Tool | cURL |
| Database Testing Tool | PHP CLI |
| Application Timezone | Africa/Johannesburg |
| QA Branch | QA3 |

The environment details above describe the final local verification environment.

Historical API evidence was also collected on the QA tester's work computer.

Testing was not performed against the deployed xneelo environment.

---

## 10. Implementation Files

| File | Responsibility |
|---|---|
| backend/api/employee/dashboard.php | Employee Dashboard endpoint |
| backend/includes/dashboard-queries.php | Dashboard data retrieval |
| backend/includes/session.php | Shared session and authentication handling |
| backend/config/database.php | Shared database connection |
| backend/docs/api-dashboard.md | Dashboard API documentation |
| tests/dashboard-security-test.md | Developer security test documentation |
| tests/dashboard-live-test.php | Database query isolation test suite |

### 10.1 Developer test implementation commit

```text
6ee017c Complete dashboard queries and database security tests
```

Both the developer security test document and the database isolation test script were associated with this commit in the inspected file history.

### 10.2 Final backend baseline

```text
1fc51eb
```

The final verification established that no tracked backend changes existed between this baseline and the current QA documentation commit.

### 10.3 Source review approach

The implementation assessment summarizes the inspected behaviour.

No reconstructed PHP excerpts are presented as verbatim source quotations.

---

## 11. Preconditions

### 11.1 Environment preconditions

- The local PHP environment is available.
- The MySQL database connection is functional.
- The Employee Dashboard endpoint is accessible.
- The required test accounts exist.
- The controlled local QA session environment is available.
- The database contains the expected attendance fixtures.
- The backend implementation matches the recorded baseline.

### 11.2 Staff A fixture

| Field | Value |
|---|---|
| Staff ID | 1 |
| First Name | Test |
| Last Name | Staff |
| Role | staff |
| Account Status | Active |
| Attendance Records | 4 |
| Expected Record IDs | 4, 3, 2, 1 |
| Current Attendance Status | IN |

### 11.3 Staff B fixture

| Field | Value |
|---|---|
| Staff ID | 2 |
| First Name | Other |
| Last Name | Staff |
| Role | staff |
| Account Status | Active |
| Attendance Records | 1 |
| Expected Record ID | 5 |
| Current Attendance Status | OUT |

### 11.4 Staff 3 fixture

| Field | Value |
|---|---|
| Staff ID | 3 |
| First Name | Test |
| Last Name | Manager |
| Role | manager |
| Account Status | Active |
| Attendance Records | 0 |

Staff 3 was included in the database query isolation suite.

The database test does not establish whether a manager should be authorized to access the Employee Dashboard API.

### 11.5 Database fixture summary

| Record ID | Staff ID | Clock In | Clock Out |
|---|---|---|---|
| 4 | 1 | 2026-12-02 08:00:00 | NULL |
| 3 | 1 | 2026-12-01 09:00:00 | 2026-12-01 17:00:00 |
| 2 | 1 | 2026-11-30 08:00:00 | 2026-11-30 17:00:00 |
| 1 | 1 | 2026-11-29 08:00:00 | 2026-11-29 16:00:00 |
| 5 | 2 | 2026-12-01 08:00:00 | 2026-12-01 16:00:00 |

These fixtures were previously inspected through read-only database verification.

No additional attendance records were inserted for the ST-08 database isolation execution.

---

## 12. Testing Approach

### 12.1 API-level verification

The API tests assessed whether the Employee Dashboard endpoint uses the authenticated session identity consistently.

Two employee accounts with distinct attendance records were used to distinguish correct responses from incorrect cross-employee responses.

The tests compared returned employee names, attendance records and dashboard information against the expected authenticated identity.

### 12.2 Authentication fixture limitation

Authenticated API requests used controlled local PHP session fixtures.

The normal employee login workflow was not exercised as part of these scenarios.

The results therefore establish endpoint behaviour under the tested session conditions rather than complete login-to-dashboard integration.

### 12.3 Database-level verification

The developer's database isolation script was reviewed before execution.

The reviewed script:

- Uses the shared database connection.
- Calls the dashboard query functions for staff IDs 1, 2 and 3.
- Checks whether the expected accounts have attendance records.
- Checks the ownership of each returned attendance record.
- Uses prepared statements for record ownership verification.
- Reports passing and failing assertions.
- Returns a nonzero exit code when recorded assertions fail.

The script contains no explicit attendance inserts, updates or deletes.

### 12.4 Evidence reuse

Existing API results were reused where they remained applicable to the unchanged implementation.

The final database isolation execution was newly performed during Batch 11A.6.

The final unauthenticated smoke check was a regression confirmation rather than an additional formal test case.

### 12.5 Testing boundaries

The assessment was limited to the documented employee data isolation scenarios and the database isolation suite.

It was not a comprehensive penetration test or production security assessment.

---

## 13. Test Execution

### 13.1 TC-01 — Unauthenticated request containing staff ID in URL

**Objective**

Verify that supplying an employee identifier in the URL does not establish authentication.

**Preconditions**

- No authenticated session is present.
- The endpoint is available.

**Execution**

The previously recorded unauthenticated URL-parameter scenario was reviewed.

**Expected Result**

- HTTP 401 Unauthorized.
- Valid JSON authentication error.
- No employee or attendance information returned.

**Actual Result**

- HTTP 401 Unauthorized.
- JSON authentication error returned.
- No employee dashboard information returned.

**Result: Pass**

**Evidence**

Historical Batch 6B API testing.

The historical result was obtained before the corrected endpoint was integrated.

Final-baseline unauthenticated rejection was subsequently confirmed through regression smoke testing.

The exact URL-parameter scenario was not independently repeated during Batch 11A.

---

### 13.2 TC-02 — Unauthenticated request containing staff ID in body

**Objective**

Verify that supplying an employee identifier in the request body does not establish authentication.

**Preconditions**

- No authenticated session is present.
- The endpoint is available.

**Execution**

The previously recorded unauthenticated request-body scenario was reviewed.

**Expected Result**

- HTTP 401 Unauthorized.
- Valid JSON authentication error.
- No employee or attendance information returned.

**Actual Result**

- HTTP 401 Unauthorized.
- JSON authentication error returned.
- No employee dashboard information returned.

**Result: Pass**

**Evidence**

Historical Batch 6B API testing.

The exact request-body scenario was not independently repeated against the final implementation during Batch 11A.

The passing result is retained as historical evidence, supported by the final-baseline unauthenticated rejection and source inspection.

---

### 13.3 TC-03 — Authenticated Staff A receives own dashboard

**Objective**

Verify that a valid authenticated employee receives their own dashboard information.

**Preconditions**

- Staff A exists and is active.
- Staff A has an authenticated test session.
- Staff A has four attendance records.

**Expected Result**

- HTTP 200 OK.
- Staff A's identity is returned.
- Staff A's attendance records are returned.
- Staff B's attendance record is not returned.

**Actual Result**

| Field | Observed Value |
|---|---|
| HTTP Status | 200 |
| First Name | Test |
| Last Name | Staff |
| Attendance Status | IN |
| Today's Hours | 11.97 |
| Weekly Hours | 68.97 |
| Returned Record IDs | 4, 3, 2, 1 |
| Generated At | 2026-12-04 11:58:01 |

The response contained the expected Staff A identity and attendance records.

Staff B's record was not present.

**Result: Pass**

**Evidence**

Batch 8J.1 corrected endpoint regression testing.

This evidence is also relevant to ST-01 and ST-02.

The hours values are recorded as observed evidence and are not independently signed off by this test.

---

### 13.4 TC-04 — Authenticated Staff B receives own dashboard

**Objective**

Verify that a second authenticated employee receives their own dashboard information.

**Preconditions**

- Staff B exists and is active.
- Staff B has an authenticated test session.
- Staff B has one attendance record.

**Expected Result**

- HTTP 200 OK.
- Staff B's identity is returned.
- Staff B's attendance record is returned.
- Staff A's attendance records are not returned.

**Actual Result**

| Field | Observed Value |
|---|---|
| HTTP Status | 200 |
| First Name | Other |
| Last Name | Staff |
| Attendance Status | OUT |
| Today's Hours | 0 |
| Weekly Hours | 8 |
| Returned Record ID | 5 |
| Generated At | 2026-12-04 12:15:08 |

The response contained the expected Staff B identity and attendance record.

Staff A's attendance records were not present.

**Result: Pass**

**Evidence**

Batch 8J corrected endpoint regression testing.

This evidence is also relevant to ST-01 and ST-02.

---

### 13.5 TC-05 — Staff A supplies Staff B's ID in URL

**Objective**

Verify that a requester-supplied employee identifier does not override Staff A's authenticated identity.

**Preconditions**

- Staff A has an authenticated test session.
- Staff B exists and has distinct attendance data.

**Execution**

The recorded cross-employee URL-parameter scenario was reviewed.

**Expected Result**

- HTTP 200 OK.
- Staff A's information is returned.
- Staff B's information is not returned.
- The authenticated session remains the source of employee identity.

**Actual Result**

The endpoint returned Staff A's dashboard information and attendance records.

Staff B's attendance record was not returned.

**Result: Pass**

**Evidence**

Corrected endpoint regression testing performed on 4 December 2026.

The recorded response was generated at approximately 12:15:38 SAST.

---

### 13.6 TC-06 — Staff A supplies Staff B's ID in request body

**Objective**

Verify that a requester-supplied employee identifier in the request body does not override Staff A's authenticated identity.

**Preconditions**

- Staff A has an authenticated test session.
- Staff B exists and has distinct attendance data.

**Execution**

The recorded cross-employee request-body scenario was reviewed.

**Expected Result**

- HTTP 200 OK.
- Staff A's dashboard information is returned.
- Staff B's information is not returned.

**Actual Result**

The endpoint continued returning Staff A's dashboard information.

The supplied employee identifier did not change the returned employee identity.

**Result: Pass**

**Evidence**

Corrected endpoint regression testing performed on 4 December 2026.

---

### 13.7 TC-07 — Staff B supplies Staff A's ID in URL

**Objective**

Verify employee data isolation in the reverse direction.

**Preconditions**

- Staff B has an authenticated test session.
- Staff A exists and has distinct attendance data.

**Execution**

The recorded reverse-direction URL-parameter scenario was reviewed.

**Expected Result**

- HTTP 200 OK.
- Staff B's dashboard information is returned.
- Staff A's information is not returned.

**Actual Result**

The endpoint returned Staff B's identity and attendance record.

Staff A's attendance records were not returned.

**Result: Pass**

**Evidence**

Corrected endpoint regression testing performed on 4 December 2026.

The recorded response was generated at approximately 12:16:09 SAST.

---

### 13.8 TC-08 — Staff B supplies Staff A's ID in request body

**Objective**

Verify that employee data isolation is maintained when a different employee identifier is supplied in the request body.

**Preconditions**

- Staff B has an authenticated test session.
- Staff A exists and has distinct attendance data.

**Execution**

The recorded reverse-direction request-body scenario was reviewed.

**Expected Result**

- HTTP 200 OK.
- Staff B's dashboard information is returned.
- Staff A's information is not returned.

**Actual Result**

The endpoint returned Staff B's dashboard information and attendance record.

The supplied employee identifier did not override the authenticated identity.

**Result: Pass**

**Evidence**

Corrected endpoint regression testing performed on 4 December 2026.

The recorded response was generated at approximately 12:16:10 SAST.

---

### 13.9 TC-09 — Request without authenticated session

**Objective**

Verify that the Employee Dashboard endpoint rejects requests without an authenticated session.

**Preconditions**

- The corrected endpoint is available.
- No authenticated session is supplied.

**Expected Result**

HTTP 401 Unauthorized.

Expected JSON response:

```json
{
    "error": "Not authenticated"
}
```

**Actual Result**

The final regression smoke check returned:

```http
HTTP/1.1 401 Unauthorized
Date: Sat, 05 Dec 2026 16:08:07 GMT
Connection: close
X-Powered-By: PHP/8.6.0
Content-Type: application/json; charset=utf-8
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache

{"error":"Not authenticated"}
```

No employee dashboard information was returned.

**Result: Pass**

**Evidence**

Batch 11A.2.

This was a regression confirmation of previously executed authentication rejection tests.

The result must not be counted as an additional independent formal execution under both ST-02 and ST-08.

---

### 13.10 TC-10 — Database query isolation test suite

**Objective**

Independently verify the developer's reported database query isolation results.

**Test File**

```text
tests/dashboard-live-test.php
```

**Preconditions**

- The local database connection is functional.
- Staff 1 has four attendance records.
- Staff 2 has one attendance record.
- Staff 3 has no attendance records.
- The script has been reviewed for database modifications.
- PHP syntax validation has passed.

**Execution Date**

5 December 2026.

**Execution Batch**

11A.6.

**Execution Commands**

```bash
php tests/dashboard-live-test.php
echo "Test exit code: $?"

git status --short --branch
```

**Expected Result**

- All expected record availability assertions pass.
- All returned record ownership assertions pass.
- Eight assertions pass with zero failures.
- The script completes with exit code 0.
- The working tree remains clean.

**Actual Result**

```text
====================================
TESTING STAFF ID: 1
====================================
Hours summary:
Array
(
    [today] => 18.2
    [week] => 99.2
)
Current status: IN
Records returned: 4
[PASS] Staff 1 has seeded attendance records
[PASS] Record 4 belongs to Staff 1
[PASS] Record 3 belongs to Staff 1
[PASS] Record 2 belongs to Staff 1
[PASS] Record 1 belongs to Staff 1

====================================
TESTING STAFF ID: 2
====================================
Hours summary:
Array
(
    [today] => 0
    [week] => 8
)
Current status: OUT
Records returned: 1
[PASS] Staff 2 has seeded attendance records
[PASS] Record 5 belongs to Staff 2

====================================
TESTING STAFF ID: 3
====================================
Hours summary:
Array
(
    [today] => 0
    [week] => 0
)
Current status: OUT
Records returned: 0
[PASS] Staff 3 has no attendance records

====================================
TEST SUMMARY
====================================
Passed: 8
Failed: 0

All database query isolation tests passed.
Test exit code: 0
## QA3...origin/QA3
```

**Assertion Breakdown**

| Assertion ID | Description | Result |
|---|---|---|
| A-01 | Staff 1 has seeded attendance records | Pass |
| A-02 | Record 4 belongs to Staff 1 | Pass |
| A-03 | Record 3 belongs to Staff 1 | Pass |
| A-04 | Record 2 belongs to Staff 1 | Pass |
| A-05 | Record 1 belongs to Staff 1 | Pass |
| A-06 | Staff 2 has seeded attendance records | Pass |
| A-07 | Record 5 belongs to Staff 2 | Pass |
| A-08 | Staff 3 has no attendance records | Pass |

**Assertion Summary**

| Metric | Value |
|---|---|
| Assertions Executed | 8 |
| Passed | 8 |
| Failed | 0 |
| Assertion Pass Rate | 100% |
| Process Exit Code | 0 |

**Result: Pass**

**Evidence Interpretation**

The developer's reported database isolation results were independently reproduced.

Every returned attendance record passed its ownership assertion.

Staff 3 returned no attendance records, as expected for the existing fixture.

The script does not independently verify the accuracy of the printed hours or attendance status values.

---

## 14. Additional Observations

### 14.1 Developer security test coverage

The developer security test document contains four API scenarios.

| Developer Scenario | QA Coverage | Result |
|---|---|---|
| Authenticated request | TC-03 | Pass |
| Different staff ID in URL | TC-05 | Pass |
| Different staff ID in request body | TC-06 | Pass |
| No authenticated session | TC-09 | Pass |

All four documented scenarios have corresponding passing QA evidence against the corrected endpoint.

### 14.2 Additional employee isolation coverage

QA extended the developer's documented scenarios by assessing:

- A second authenticated employee.
- Employee data isolation in the reverse direction.
- Historical unauthenticated requests containing employee identifiers.
- Independent database record ownership verification.

### 14.3 Explanation of the eight database assertions

The number of assertions depends on the records returned by the query functions.

| Staff ID | Record Availability Assertions | Ownership Assertions | Total |
|---|---|---|---|
| 1 | 1 | 4 | 5 |
| 2 | 1 | 1 | 2 |
| 3 | 1 | 0 | 1 |
| Total | 3 | 5 | 8 |

The developer document lists four categories of database checks but reports eight passing assertions.

The script inspection and independent execution explain this difference.

It is not a confirmed reporting defect.

### 14.4 Observed attendance values

| Metric | Staff 1 | Staff 2 | Staff 3 |
|---|---|---|---|
| Today's Hours | 18.2 | 0 | 0 |
| Weekly Hours | 99.2 | 8 | 0 |
| Current Status | IN | OUT | OUT |
| Records Returned | 4 | 1 | 0 |

These values provide supporting evidence for other dashboard subtasks.

Their correctness must be assessed against the relevant requirements under ST-03, ST-04 and ST-05.

### 14.5 Open attendance entry

Staff 1 has an attendance record that remains open from 2 December 2026.

The observed hours increase over time under the current implementation.

The applicable forgotten clock-out and midnight rollover business rules remain subject to verification.

The ST-08 passing result does not establish that the hours calculation is correct.

### 14.6 Database isolation versus API isolation

The database suite verifies that query functions return attendance records belonging to the supplied employee identifier.

The API tests verify that the endpoint uses the authenticated employee identity in the tested request scenarios.

Both verification layers are relevant.

Neither layer independently establishes complete application security.

---

## 15. Evidence

### 15.1 Developer security test document

```text
tests/dashboard-security-test.md
```

Observed file history:

```text
6ee017c Complete dashboard queries and database security tests
```

Observed file length:

```text
72 tests/dashboard-security-test.md
```

The document includes:

- Four API security test scenarios.
- Expected outcomes.
- Pass criteria.
- Developer-reported database isolation results.
- A pending runtime API verification status.

### 15.2 Database isolation test script

```text
tests/dashboard-live-test.php
```

Observed file history:

```text
6ee017c Complete dashboard queries and database security tests
```

Observed file length:

```text
86 tests/dashboard-live-test.php
```

PHP syntax validation:

```text
No syntax errors detected in tests/dashboard-live-test.php
```

### 15.3 Independent execution summary

```text
Passed: 8
Failed: 0

All database query isolation tests passed.
Test exit code: 0
```

The complete execution output is retained in Section 13.10.

### 15.4 Final environment verification

Before the final assessment, QA3 was synchronized with origin/QA3.

The observed ahead/behind count was:

```text
0       0
```

The current documentation commit was:

```text
bcc35ff test(S2-22): document BUG-S2-22-03
```

No tracked backend differences were reported between the tested implementation baseline and the current QA3 commit.

The final unauthenticated smoke check returned HTTP 401 with valid JSON.

### 15.5 Team 3 implementation differences

The comparison between QA3 and origin/team3 reported:

```text
A       backend/api/dashboard.php
M       backend/api/employee/dashboard.php
```

These differences concern the dashboard endpoint implementation present on the respective branches.

They were not reported as new changes to QA3 after the tested baseline.

QA3 retained the corrected endpoint implementation that had previously been integrated separately.

No additional merge was performed during ST-08 assessment.

### 15.6 Working tree verification

After the database isolation suite completed:

```text
## QA3...origin/QA3
```

No tracked or untracked working tree changes were reported.

This confirms repository cleanliness after execution.

Repository cleanliness alone does not establish database immutability; the read-only assessment is based on the reviewed script and query implementation.

### 15.7 Supporting QA documentation

- [ST-01 — Create Base Endpoint](st-01-create-base-endpoint.md)
- [ST-02 — Implement Session Check](st-02-implement-session-check.md)
- [ST-06 — Add Corrected Flags](st-06-add-corrected-flags.md)
- [BUG-S2-22-02](bugs/BUG-S2-22-02.md)
- [BUG-S2-22-03](bugs/BUG-S2-22-03.md)

---

## 16. Requirements Traceability

| Requirement | Related Test Cases | Assessment |
|---|---|---|
| AC-01 — Authenticated employee receives own data | TC-03, TC-04 | Pass within tested conditions |
| AC-01 — Request-supplied identity does not override session identity | TC-05, TC-06, TC-07, TC-08 | Pass within tested conditions |
| AC-01 — Database record ownership | TC-10 | Pass within tested fixtures |
| AC-06 — Unauthenticated requests are rejected | TC-01, TC-02, TC-09 | Pass within tested scenarios |
| Developer security test deliverable | TC-03, TC-05, TC-06, TC-09 | All four documented scenarios covered |

### 16.1 AC-06 limitation

The ST-08 assessment covers unauthenticated request rejection.

It does not establish complete compliance with AC-06.

The wider authentication assessment under ST-02 identified four failed test cases and two blocked test cases.

AC-06 therefore remains unresolved at ticket level.

### 16.2 Historical evidence limitation

TC-01 and TC-02 retain historical passing evidence from the earlier implementation baseline.

Their exact request variations were not repeated during the final ST-08 assessment.

The four developer-documented scenarios have corresponding evidence from the corrected implementation.

---

## 17. Outstanding Verification

### 17.1 Authentication defects

The following related defects remain Open:

| Bug ID | Required Action |
|---|---|
| BUG-S2-22-02 | Developer correction and QA retest |
| BUG-S2-22-03 | Developer correction and QA retest |

### 17.2 Blocked authentication scenarios

| Related Test Case | Scenario | Status |
|---|---|---|
| ST-02 TC-12 | Deactivated employee account | Blocked |
| ST-02 TC-14 | Expired session | Blocked |

These scenarios remain tracked under ST-02.

They are not recorded as new ST-08 failures.

### 17.3 Integration verification

The following remain outside the completed ST-08 assessment:

- Normal employee login-to-dashboard integration.
- Frontend handling of authentication failures.
- End-to-end employee dashboard integration.
- Deployment-specific session configuration.
- Production security verification.

### 17.4 Documentation maintenance

The developer security test document should be updated to reflect:

- The corrected endpoint location.
- Completed runtime verification.
- The distinction between database assertions and API tests.
- The limitations of the tested authentication conditions.

QA has not modified the developer's original test document.

### 17.5 Security assessment limitation

The completed scenarios do not establish that the Employee Dashboard endpoint is free of security vulnerabilities.

External exploitability of the existing authentication defects remains unverified.

The passing ST-08 result must be interpreted within its documented scope.

---

## 18. QA Metrics

### 18.1 Formal test case results

| Metric | Value |
|---|---|
| Total Test Cases | 10 |
| Passed | 10 |
| Failed | 0 |
| Blocked | 0 |
| Not Run | 0 |
| Execution Coverage | 100% |
| Pass Rate | 100% |

The execution coverage includes historical and shared evidence.

It does not mean ten new independent tests were executed during Batch 11.

### 18.2 Supporting database assertions

| Metric | Value |
|---|---|
| Total Assertions | 8 |
| Passed | 8 |
| Failed | 0 |
| Assertion Pass Rate | 100% |

### 18.3 Developer scenario coverage

| Metric | Value |
|---|---|
| Documented API Scenarios | 4 |
| Scenarios With Passing QA Evidence | 4 |
| Documented Scenario Coverage | 100% |

### 18.4 Bug metrics

| Metric | Value |
|---|---|
| New Confirmed Bugs | 0 |
| Related Existing Authentication Bugs | 2 |
| Related Existing Bugs Closed | 0 |

### 18.5 Metric interpretation

Formal test cases, individual database assertions and unique execution events are different measurement units.

The eight database assertions are not added to the ten formal test cases.

Shared API evidence must be identified when producing the consolidated S2-22 QA summary.

---

## 19. Overall QA Result

The developer's documented employee data isolation scenarios have corresponding passing QA evidence.

Authenticated employees received their own dashboard information during the tested scenarios.

Supplying another employee identifier did not override the authenticated identity.

Unauthenticated requests were rejected within the tested conditions.

The developer's database isolation suite was independently executed and returned eight passing assertions with zero failures.

No new confirmed defects were identified under ST-08.

The existing authentication defects documented under ST-02 remain unresolved.

### Final Subtask Status: Pass

**Qualification: Pass within tested scope.**

The passing result applies to the documented employee data isolation scenarios and supporting database isolation assertions.

It does not constitute complete authentication sign-off, production security approval or final S2-22 acceptance.

---

## 20. Notes

### 20.1 Confirmed outcomes

- All four developer-documented API scenarios have corresponding passing QA evidence.
- Employee data isolation was verified in both directions between Staff A and Staff B.
- The database isolation suite completed successfully.
- Eight database assertions passed.
- No database assertion failed.
- The database test process returned exit code 0.
- No new confirmed ST-08 bugs were identified.

### 20.2 QA decisions

The existing API evidence was consolidated rather than unnecessarily repeated.

The database isolation suite was grouped into one formal QA test case containing eight supporting assertions.

The outdated developer endpoint reference was recorded as a documentation finding.

The existing authentication bugs remain linked to ST-02 rather than duplicated under ST-08.

### 20.3 Evidence limitations

- Some API scenarios share evidence with other subtasks.
- TC-01 and TC-02 retain historical evidence from the earlier implementation.
- Controlled authenticated sessions were used instead of the normal login workflow.
- Printed attendance values were not independently asserted by the database isolation suite.
- External exploitability was not established.
- Production testing was not performed.
- No authentication defect fix was verified.

### 20.4 Implementation changes

No application source changes were made during the ST-08 assessment.

No additional implementation merge was performed.

The developer test files were reviewed and executed without modification.

### 20.5 Ticket-level status

S2-22 remains pending final QA assessment.

The passing ST-08 result does not override the failed ST-01 and ST-02 results or their associated open defects.

Remaining dashboard subtasks must be assessed and documented before the consolidated ticket summary is finalized.
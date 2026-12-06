
# S2-24 — ST-01: Write Test Cases

## 1. Information

| Field | Details |
|---|---|
| Project | Digital Attendance Tracking System |
| Team | Team 3 |
| Sprint | Sprint 2 |
| Ticket | S2-24 |
| Subtask | ST-01 — Write test cases |
| QA Engineer | Aviv Arendse |
| Supporting QA | Michaela Maart |
| Testing Scope | Backend and database integration |
| Date | 6 December 2026 |
| Repository Branch | QA3 |
| Implementation Baseline | be255767af5fc6e7b2db80f19b16cd17713d2038 |
| Document Type | Test planning and coverage documentation |

---

## 2. Objective

Design test cases for the integrated Employee Dashboard to verify:

- Employee data privacy and access control.
- Attendance status accuracy.
- Daily and weekly working hours.
- Open-shift calculations.
- Midnight and overnight attendance calculations.
- Recent attendance record accuracy.
- Clock-in and clock-out data consistency.
- Corrected attendance record propagation.
- Backend error handling and recovery.
- Regression of relevant existing defects.

The test plan focuses on integration between the Employee Dashboard API, authentication, session management, attendance operations and the MySQL database.

Frontend rendering, automatic visual updates, responsiveness and browser-specific behaviour are assigned to the frontend QA engineer.

---

## 3. Acceptance Criteria

The following identifiers are QA-assigned references for the S2-24 acceptance criteria.

| ID | Acceptance Criterion |
|---|---|
| AC-01 | Logged-in employees must not be able to access another employee's attendance data through manipulated request parameters or URLs. |
| AC-02 | Today's and weekly working hours must accurately reflect database records, including open attendance sessions. |
| AC-03 | Manually corrected attendance entries must be visually identifiable. |
| AC-04 | Clock-in and clock-out operations must be reflected immediately on the dashboard without requiring a manual refresh. |
| AC-05 | The dashboard must function correctly on mobile devices at 360px and desktop screens. |
| AC-06 | Appropriate shared loading and error states must be displayed when network requests fail. |

### Definition of Done

- Required test cases have been executed.
- Identified defects are documented in the S2-31 bug tracker with reproduction steps.
- High-priority defects have been fixed and verified through retesting.
- Production readiness has been approved by the Product Owner.

Completion of this test planning document does not establish that the Definition of Done has been satisfied.

---

## 4. Test Cases

Test case identifiers are local to their respective subtasks.

Example:

S2-24 ST-02 TC-01

All planned test cases initially have a status of Not Run.

Known execution blockers are recorded separately from test results.

### 4.1 ST-02 — Test Data Privacy

#### TC-01 — Authenticated Employee Data

| Field | Details |
|---|---|
| Test Type | Positive integration |
| Priority | P0 |
| Acceptance Criterion | AC-01 |
| Preconditions | Active Staff test account, successful normal authentication and corresponding database records |
| Status | Not Run |

Steps:

1. Authenticate using an approved Staff test account.
2. Request the Employee Dashboard API through the supported application flow.
3. Record the returned employee identity and attendance information.
4. Compare the response against the authenticated employee's database records.

Expected Result:

- The request succeeds.
- The returned employee identity corresponds to the authenticated account.
- Attendance information belongs exclusively to that employee.

#### TC-02 — Employee Data Isolation

| Field | Details |
|---|---|
| Test Type | Access-control integration |
| Priority | P0 |
| Acceptance Criterion | AC-01 |
| Preconditions | Two distinct active Staff test accounts with distinguishable attendance records |
| Status | Not Run |

Steps:

1. Establish the expected attendance records for both approved test accounts.
2. Review the dashboard request contract and employee identity handling.
3. Verify employee isolation using the approved access-control test procedure.
4. Compare the returned information with the expected authenticated employee records.

Expected Result:

- Each employee receives only their own attendance information.
- Client-supplied employee identifiers cannot override the authenticated identity.
- Another employee's personal attendance information is not disclosed.

#### TC-03 — Unauthenticated Dashboard Access

| Field | Details |
|---|---|
| Test Type | Negative integration |
| Priority | P0 |
| Acceptance Criterion | AC-01 |
| Preconditions | Running local application and no authenticated session |
| Status | Not Run |

Steps:

1. Request the dashboard API without an authenticated session.
2. Record the HTTP response status and response format.
3. Verify that no employee attendance information is returned.

Expected Result:

- The unauthenticated request is rejected.
- The response follows the established authentication error contract.
- No protected employee information is disclosed.

#### TC-04 — Session Invalidation After Logout

| Field | Details |
|---|---|
| Test Type | Authentication integration |
| Priority | P0 |
| Acceptance Criterion | AC-01 |
| Preconditions | Working Staff account and successful normal authentication |
| Status | Not Run |

Steps:

1. Authenticate through the supported login procedure.
2. Confirm successful dashboard API access.
3. Log out through the supported application procedure.
4. Verify that protected dashboard access is no longer available through the logged-out application session.

Expected Result:

- Logout invalidates the authenticated session.
- Subsequent protected requests are rejected until successful reauthentication.
- Employee attendance information is not returned to the logged-out session.

Browser caching and visual navigation behaviour are covered separately by frontend QA.

#### TC-05 — Session Validation Regression

| Field | Details |
|---|---|
| Test Type | Regression |
| Priority | P0 |
| Acceptance Criterion | AC-01 |
| Related Bugs | BUG-S2-22-02, BUG-S2-22-03 |
| Preconditions | Approved session validation procedure and applicable regression environment |
| Status | Not Run |

Steps:

1. Review the original defect reports and their expected validation behaviour.
2. Establish whether relevant corrections are available on the approved baseline.
3. Perform the approved regression checks when prerequisites are satisfied.
4. Compare the results with the original defect evidence.

Expected Result:

- Invalid employee identities are rejected appropriately.
- Required session identity and authorization conditions are enforced.
- Invalid authentication state does not expose employee information or produce unintended server errors.

The original defect reports remain authoritative for their specific retest requirements.

---

### 4.2 ST-03 — Test Time Accuracy

#### TC-01 — Today's Hours Accuracy

| Field | Details |
|---|---|
| Test Type | Database integration |
| Priority | P0 |
| Acceptance Criterion | AC-02 |
| Preconditions | Authenticated Staff account with known attendance records for the current SAST date |
| Status | Not Run |

Steps:

1. Identify the employee's attendance records for the current SAST date.
2. Independently calculate the expected daily working hours.
3. Retrieve the dashboard API response.
4. Compare the reported daily hours against the independently calculated result.

Expected Result:

- Daily hours match the applicable database records and approved calculation rules.
- Attendance belonging to other employees is excluded.
- Date boundaries are evaluated using SAST.

#### TC-02 — Weekly Hours Accuracy

| Field | Details |
|---|---|
| Test Type | Database integration |
| Priority | P0 |
| Acceptance Criterion | AC-02 |
| Preconditions | Authenticated Staff account with attendance records within the applicable week |
| Status | Not Run |

Steps:

1. Establish the applicable weekly reporting boundaries.
2. Identify the employee's attendance records within those boundaries.
3. Independently calculate the expected weekly hours.
4. Compare the calculation against the dashboard API response.

Expected Result:

- Weekly hours match the applicable attendance records.
- Records outside the reporting period are excluded.
- The approved weekly boundary rules are applied consistently.

#### TC-03 — Open-Shift Hours Calculation

| Field | Details |
|---|---|
| Test Type | Boundary and integration |
| Priority | P0 |
| Acceptance Criterion | AC-02 |
| Preconditions | Employee with an open attendance session and confirmed open-shift calculation rules |
| Status | Not Run |

Steps:

1. Identify the open attendance record.
2. Record its clock-in timestamp and the relevant observation time.
3. Calculate the expected working hours according to the approved open-shift policy.
4. Compare the expected result with the dashboard API response.

Expected Result:

- Open attendance sessions are handled according to the approved business rules.
- Working hours are calculated consistently.
- No unsupported or negative duration is reported.

#### TC-04 — Midnight Boundary Handling

| Field | Details |
|---|---|
| Test Type | Boundary value analysis |
| Priority | P0 |
| Acceptance Criterion | AC-02 |
| Preconditions | Suitable attendance records around midnight and confirmed midnight allocation rules |
| Status | Not Run |

Steps:

1. Identify suitable attendance records immediately before and after a SAST midnight boundary.
2. Establish the expected allocation of attendance hours to each date.
3. Compare database-derived expectations with the relevant dashboard calculations.
4. Record any discrepancy in date classification or duration.

Expected Result:

- Midnight boundaries are evaluated using SAST.
- Attendance hours are allocated according to the approved business rules.
- No hours are incorrectly omitted or counted twice.

#### TC-05 — Overnight Shift Calculation

| Field | Details |
|---|---|
| Test Type | Edge-case integration |
| Priority | P0 |
| Acceptance Criterion | AC-02 |
| Preconditions | Suitable overnight attendance record and confirmed overnight shift policy |
| Status | Not Run |

Steps:

1. Identify an attendance session spanning two calendar dates.
2. Independently calculate its total elapsed duration.
3. Establish the expected daily and weekly allocation.
4. Compare the expected results with the dashboard calculations.

Expected Result:

- Overnight duration is calculated accurately.
- Attendance hours are allocated consistently with the approved policy.
- No negative duration or duplicate allocation occurs.

#### TC-06 — Weekly Boundary Handling

| Field | Details |
|---|---|
| Test Type | Boundary value analysis |
| Priority | P0 |
| Acceptance Criterion | AC-02 |
| Preconditions | Attendance records around a weekly boundary and confirmed reporting-week rules |
| Status | Not Run |

Steps:

1. Identify attendance records immediately before and after the reporting-week boundary.
2. Establish which records belong to the relevant week.
3. Independently calculate the expected weekly total.
4. Compare the expected result with the dashboard API response.

Expected Result:

- Attendance records are included in the correct reporting week.
- Records outside the reporting week are excluded.
- Weekly hours follow the approved reporting boundaries.

#### TC-07 — Clock-In Data Consistency

| Field | Details |
|---|---|
| Test Type | Functional integration |
| Priority | P0 |
| Acceptance Criterion | AC-04 |
| Preconditions | Authenticated Staff account eligible to clock in and approved clock-in procedure |
| Status | Not Run |

Steps:

1. Record the employee's initial attendance state.
2. Complete a successful clock-in using the supported application procedure.
3. Verify the resulting database attendance record.
4. Retrieve the subsequent dashboard API response.
5. Compare the database record and dashboard attendance state.

Expected Result:

- A valid attendance record is created for the correct employee.
- The recorded clock-in timestamp is accurate.
- The subsequent dashboard response reflects the updated IN status.
- Relevant attendance information is consistent across components.

Automatic frontend refresh is verified separately by frontend QA.

#### TC-08 — Clock-Out Data Consistency

| Field | Details |
|---|---|
| Test Type | Functional integration |
| Priority | P0 |
| Acceptance Criterion | AC-04 |
| Preconditions | Authenticated Staff account with a valid open attendance session |
| Status | Not Run |

Steps:

1. Record the employee's existing open attendance record.
2. Complete a successful clock-out using the supported application procedure.
3. Verify the updated database record.
4. Independently calculate the completed attendance duration.
5. Retrieve the subsequent dashboard API response.
6. Compare the database values, calculated duration and dashboard state.

Expected Result:

- The appropriate attendance record is completed.
- The clock-out timestamp and duration are accurate.
- The subsequent dashboard response reflects the updated OUT status.
- Applicable attendance totals reflect the completed record.

#### TC-09 — Duplicate Open-Shift Prevention

| Field | Details |
|---|---|
| Test Type | Negative integration |
| Priority | P0 |
| Acceptance Criterion | AC-04; supporting attendance integrity |
| Preconditions | Employee with an existing open attendance session and approved repeat clock-in procedure |
| Status | Not Run |

Steps:

1. Establish the employee's existing open attendance state.
2. Perform the approved repeat clock-in verification.
3. Record the application outcome.
4. Verify the resulting database attendance state.
5. Compare the resulting dashboard status with the database.

Expected Result:

- The application prevents an unintended additional open attendance session.
- Existing attendance information remains consistent.
- The dashboard does not report a contradictory attendance state.

The required rejection or idempotency behaviour must follow the agreed clock-in contract.

#### TC-10 — Weekly Chart and Summary Consistency

| Field | Details |
|---|---|
| Test Type | Data consistency |
| Priority | P1 |
| Acceptance Criterion | AC-02 |
| Preconditions | Authenticated dashboard access and suitable weekly attendance records |
| Status | Not Run |

Steps:

1. Retrieve the dashboard weekly summary and chart data.
2. Independently calculate the expected attendance hours for each applicable day.
3. Compare the chart values against the expected daily values.
4. Compare the chart aggregate against the weekly summary, accounting for documented rounding and reporting rules.

Expected Result:

- Chart values accurately represent the applicable attendance records.
- Chart and summary calculations use consistent reporting boundaries and duration rules.
- Any permitted rounding differences are explainable.

#### TC-11 — Recent Attendance Records Accuracy

| Field | Details |
|---|---|
| Test Type | Database integration |
| Priority | P1 |
| Acceptance Criterion | ST-01 recent attendance records requirement |
| Preconditions | Authenticated Staff account with known attendance history |
| Status | Not Run |

Steps:

1. Identify the employee's attendance history in the database.
2. Establish the expected recent-record ordering and record limit.
3. Retrieve the dashboard API response.
4. Compare the returned records with the expected attendance history.
5. Verify the returned record count and employee ownership.

Expected Result:

- The response contains up to the latest ten applicable attendance records.
- Returned values correspond to the employee's database records.
- Records follow the established ordering rules.
- No unrelated employee records are included.

#### TC-12 — Shared IN/OUT Status Consistency

| Field | Details |
|---|---|
| Test Type | Cross-component integration |
| Priority | P0 |
| Acceptance Criterion | AC-04 |
| Preconditions | Suitable employee attendance state and available shared status functionality |
| Status | Not Run |

Steps:

1. Establish the employee's current attendance state from the database.
2. Retrieve the dashboard attendance status.
3. Retrieve the corresponding status through the supported shared status functionality.
4. Compare the reported states against the database.
5. Repeat for both IN and OUT states when suitable test data is available.

Expected Result:

- Dashboard and shared attendance status agree with the applicable database state.
- IN and OUT states are interpreted consistently across components.

---

### 4.3 ST-04 — Test Corrected Entries

#### TC-01 — Corrected Attendance Persistence

| Field | Details |
|---|---|
| Test Type | Database integration |
| Priority | P1 |
| Acceptance Criterion | AC-03 |
| Preconditions | Approved attendance correction procedure and suitable test record |
| Status | Not Run |

Steps:

1. Record the original attendance values.
2. Perform an authorized correction through the supported procedure.
3. Retrieve the resulting attendance record.
4. Compare the stored values with the approved correction.

Expected Result:

- The correction is persisted accurately.
- The intended attendance record is updated.
- Unrelated attendance records are unaffected.

#### TC-02 — Corrected Record API Propagation

| Field | Details |
|---|---|
| Test Type | API integration |
| Priority | P1 |
| Acceptance Criterion | AC-03 |
| Preconditions | Corrected attendance record and authenticated employee dashboard access |
| Status | Not Run |

Steps:

1. Establish the corrected attendance values in the database.
2. Retrieve the employee's dashboard API response.
3. Locate the corresponding attendance record.
4. Compare the returned values against the corrected database values.

Expected Result:

- The dashboard API returns the corrected attendance information.
- Superseded attendance values are not incorrectly returned as current values.

#### TC-03 — Corrected Hours Recalculation

| Field | Details |
|---|---|
| Test Type | Calculation integration |
| Priority | P1 |
| Acceptance Criterion | AC-02, AC-03 |
| Preconditions | Corrected attendance record affecting an applicable reporting period |
| Status | Not Run |

Steps:

1. Establish the original and corrected attendance durations.
2. Independently calculate the expected revised daily and weekly totals.
3. Retrieve the dashboard API response.
4. Compare the reported totals with the revised expected values.

Expected Result:

- Applicable attendance totals reflect the corrected record.
- The original duration is not incorrectly retained or counted twice.

#### TC-04 — Correction Metadata Availability

| Field | Details |
|---|---|
| Test Type | API contract integration |
| Priority | P1 |
| Acceptance Criterion | AC-03 |
| Preconditions | Corrected attendance record and agreed frontend/backend correction contract |
| Status | Not Run |

Steps:

1. Identify the correction-related metadata associated with the attendance record.
2. Retrieve the corresponding dashboard API data.
3. Compare the returned correction information against the agreed API contract.
4. Determine whether the frontend receives sufficient information to distinguish corrected entries.

Expected Result:

- Required correction metadata is available and accurate.
- Corrected entries can be distinguished using the agreed API contract.

Actual visual indicators are verified by frontend QA.

#### TC-05 — Correction Audit History Consistency

| Field | Details |
|---|---|
| Test Type | Database and audit integration |
| Priority | P1 |
| Acceptance Criterion | AC-03; supporting audit integrity |
| Preconditions | Authorized attendance correction and applicable audit requirements |
| Status | Not Run |

Steps:

1. Identify the corrected attendance record.
2. Identify the associated audit history.
3. Compare the recorded correction details against the authorized operation.
4. Verify consistency between the attendance record and its audit history.

Expected Result:

- Required audit information exists.
- Audit details correspond to the applicable attendance correction.
- Required actor, timestamp and change information are accurate according to the approved audit contract.

---

### 4.4 ST-06 — Test Error Handling

#### TC-01 — Database Failure Response Regression

| Field | Details |
|---|---|
| Test Type | Negative integration and regression |
| Priority | P1 |
| Acceptance Criterion | AC-06 |
| Related Bug | BUG-S2-22-01 |
| Preconditions | Approved isolated failure simulation and applicable regression environment |
| Status | Not Run |

Steps:

1. Review the original defect evidence and developer correction.
2. Establish the approved database failure verification procedure.
3. Verify the dashboard API response under the applicable controlled failure condition.
4. Compare the result with the expected error contract.

Expected Result:

- The API returns the appropriate HTTP 500 response.
- The response contains valid JSON.
- The response contains a generic error message.
- Internal database configuration and exception details are not exposed to the client.

Previously verified controlled failure evidence must be distinguished from outstanding authenticated regression evidence.

#### TC-02 — Backend Error Response Consistency

| Field | Details |
|---|---|
| Test Type | API contract |
| Priority | P1 |
| Acceptance Criterion | AC-06 |
| Preconditions | Available approved error scenarios and established response contracts |
| Status | Not Run |

Steps:

1. Identify applicable backend error conditions.
2. Review the expected HTTP status and response format for each condition.
3. Collect the responses from approved test executions.
4. Verify response formatting and required error information.

Expected Result:

- Error responses follow the applicable API contracts.
- HTTP status codes correspond to the relevant error conditions.
- JSON responses are valid and suitable for frontend consumption.
- Sensitive internal information is not disclosed.

Evidence already collected under other test cases may be referenced without repeating identical executions.

#### TC-03 — Recovery After Backend Failure

| Field | Details |
|---|---|
| Test Type | Recovery integration |
| Priority | P1 |
| Acceptance Criterion | AC-06 |
| Preconditions | Approved failure simulation, restored database connectivity and working Staff authentication |
| Status | Not Run |

Steps:

1. Establish the applicable backend failure condition through the approved procedure.
2. Restore the normal test environment.
3. Confirm that database connectivity is available.
4. Perform a normal authenticated dashboard request.
5. Verify the resulting response and attendance information.

Expected Result:

- The application resumes normal operation after recovery.
- The authenticated dashboard request succeeds.
- Returned attendance information is valid.
- No unintended persistent data changes result from the failure simulation.

#### TC-04 — CLI Database Failure Exit-Code Regression

| Field | Details |
|---|---|
| Test Type | Regression |
| Priority | P1 |
| Related Bug | BUG-S2-03-02 |
| Preconditions | Approved isolated CLI database failure verification procedure |
| Status | Not Run |

Steps:

1. Review the original database failure exit-code defect.
2. Establish the approved regression procedure.
3. Verify the CLI process outcome under the controlled database failure condition.
4. Compare the resulting exit code and error output with the corrected implementation contract.

Expected Result:

- The failed CLI operation returns a non-zero exit code.
- The generic error message is written to STDERR.
- The failed operation is not incorrectly reported as successful.

This is supporting database regression coverage rather than a direct frontend acceptance criterion.

---

## 5. Related Bugs and Findings

### 5.1 Inherited Backend Bugs

| Bug ID | Description | Severity | Status |
|---|---|---|---|
| BUG-S2-03-01 | Incorrect database setup documentation paths | Low | Open |
| BUG-S2-03-02 | Incorrect CLI database failure exit code | Medium | Open |
| BUG-S2-22-01 | Incorrect database failure API response | Medium | Open |
| BUG-S2-22-02 | Invalid numeric session identities produce HTTP 500 | Medium | Open |
| BUG-S2-22-03 | Incomplete session validation | High | Open |
| BUG-S2-22-04 | Outdated dashboard API documentation | Low | Open |

Severity classifications are inherited from the existing QA documentation and remain subject to the team's defect triage process.

### 5.2 Related Frontend Bug

| Bug ID | Description | Severity | Status |
|---|---|---|---|
| BUG-S2-23-01 | Dashboard remains accessible or visible after logout in reported Chrome scenario | High | Open |

Frontend browser retesting is assigned to Michaela.

Backend session invalidation and authenticated API regression remain within Aviv's scope.

The reported browser behaviour does not independently establish the backend root cause.

### 5.3 Additional Findings Requiring Verification

- Account activation values outside the intended boolean domain.
- Prevention of multiple open attendance sessions.
- Weekly chart and summary calculation consistency.
- Shared IN/OUT status consistency.
- Timestamp consistency across attendance components.
- Attendance correction metadata contract.
- Recent attendance record ordering.
- Dashboard API documentation consistency.
- Loading indicator observation reported by frontend QA.

These items are not automatically classified as confirmed new defects.

---

## 6. Testing History

| Batch | Activity | Outcome |
|---|---|---|
| 1A | Requirements review | Complete |
| 1B | Repository baseline verification | Complete |
| 1C | Existing defect and finding review | Complete |
| 1D | Relevant frontend QA evidence review | Complete |
| 1E | Local environment verification | Complete |
| 1F | Authentication and test account readiness | Concluded with blockers |
| 1G | Coverage and execution readiness | Complete |
| 2.1 | Proposed test coverage | Complete |
| 2.2 | Acceptance criteria traceability | Complete |
| 2.3 | Documentation preflight | Complete |
| 2.4 | Documentation file preparation | Completed as reported by QA |
| 2.5 | Test plan documentation | Prepared |

No formal ST-02, ST-03, ST-04 or ST-06 test execution results are recorded in this report.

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
| MySQL Port | 3307 |
| PHP Server Port | 8080 |
| PHP Configuration | C:\php\php.ini |
| PHP Default Timezone | UTC |
| Application-Initialized Timezone | Africa/Johannesburg |
| MySQL Application Session Timezone | +02:00 |
| PHP Database Driver | PDO MySQL |
| Repository Branch | QA3 |
| Implementation Baseline | be255767af5fc6e7b2db80f19b16cd17713d2038 |

### Environment Verification Results

- PHP and MySQL processes identified.
- Application PDO database connection successful.
- Expected database selected.
- PHP application timezone verified through CLI database initialization.
- MySQL application session timezone verified.
- PHP and MySQL timestamps matched during the connection check.
- Four database tables were present.
- All 37 tracked backend PHP files passed syntax validation.

The verified database tables were:

- attendance
- audit_logs
- password_reset_tokens
- staff

These are preparation results and are excluded from the formal integration test execution metrics.

---

## 8. Implementation Files

### Authentication and Session Management

- backend/api/auth/login.php
- backend/api/auth/logout.php
- backend/includes/login-controller.php
- backend/includes/session.php
- backend/includes/auth-guard.php

### Employee Dashboard

- backend/api/employee/dashboard.php
- backend/includes/dashboard-queries.php
- backend/includes/attendance-time.php

### Attendance Operations

- backend/controllers/clock-in.php
- backend/controllers/clock-out.php
- backend/controllers/clock-in-status.php
- backend/api/attendance/qr-clock-in.php
- backend/api/staff-onsite.php
- backend/includes/attendance_functions.php
- backend/models/AttendanceModel.php
- backend/services/QrClockInService.php
- backend/services/QrTokenService.php
- backend/includes/IdempotencyService.php

### Attendance Corrections

- backend/api/correct_attendance.php
- backend/includes/audit_log_helper.php
- backend/api/attendance-history.php
- backend/services/attendanceHistoryService.php

### Database and Error Handling

- backend/config/database.php
- backend/config/config.php
- backend/includes/error-handler.php

### Supporting Test Files

- backend/tests/QrClockInEndpointTest.php
- backend/tests/QrClockInServiceTest.php
- backend/tests/QrTokenServiceTest.php

File availability and syntax validation do not establish successful functional execution.

---

## 9. Preconditions

The following prerequisites apply to formal integration testing:

1. Approved QA3 implementation baseline.
2. Running local PHP and MySQL services.
3. Successful application database connectivity.
4. Suitable local attendance records.
5. Two distinct active Staff test accounts for employee isolation testing.
6. Supported authentication and logout procedures.
7. Approved clock-in and clock-out procedures.
8. Valid test QR token where required.
9. Authorized attendance correction procedure.
10. Confirmed attendance calculation rules.
11. Approved failure simulation procedure where required.
12. Explicit authorization before creating or modifying test fixtures.

Existing Staff credentials were retried during preparation but remained unsuccessful.

The cause of the unsuccessful authentication has not been established.

---

## 10. Testing Approach

### 10.1 Evidence Categories

| Evidence Type | Description |
|---|---|
| Runtime | Observed application behaviour during execution |
| Database | Direct verification of stored database values |
| Static | Review of committed implementation files |
| Historical | Applicable evidence from previous QA assessments |

Evidence categories must be identified in subsequent subtask reports.

Static or historical evidence must not be presented as a new successful authenticated integration execution.

### 10.2 Test Statuses

| Status | Meaning |
|---|---|
| Not Run | Formal test execution has not started |
| Pass | Actual results satisfy the expected result |
| Fail | Actual results contradict an established expected result |
| Blocked | Required verification cannot be completed because of an outstanding prerequisite |

### 10.3 Database Safety

- Prefer read-only database verification.
- Do not modify production data.
- Do not create or modify local test fixtures without explicit approval.
- Capture original values before any approved fixture modification.
- Use transactions and rollback where appropriate.
- Independently verify restoration after approved modifications.
- Account for transaction visibility when application requests use separate database connections.
- Do not assume rollback restores auto-increment counters.

### 10.4 Repository Safety

- Perform testing against the approved QA3 baseline.
- Do not modify application implementation files.
- Do not pull or integrate other teams' branches.
- Escalate missing cross-team functionality to the responsible Scrum Master or Product Owner.
- Stage and commit only the intended QA documentation files.

### 10.5 Defect Management

- Preserve existing bug identifiers.
- Do not create duplicate defect reports.
- Distinguish confirmed defects from static findings and unverified implications.
- Preserve original failure evidence during retesting.
- Close defects only after successful verification of the applicable retest criteria.

---

## 11. Test Execution Plan

| Subtask | Test Cases | Execution Order |
|---|---:|---|
| ST-02 — Data privacy | 5 | 1 |
| ST-03 — Time accuracy | 12 | 2 |
| ST-04 — Corrected entries | 5 | 3 |
| ST-06 — Error handling | 4 | 4 |
| ST-07 — Bug documentation | As required | Throughout and final consolidation |
| Total Planned Integration Cases | 26 | |

ST-05 cross-device testing is assigned to frontend QA and is excluded from Aviv's backend execution metrics.

The planned inventory may be refined when implementation contracts, prerequisites or business rules are clarified.

Any changes must be documented and reflected in the final test summary.

---

## 12. Additional Observations

### 12.1 Timezone Configuration

The PHP CLI initially reported UTC.

The application database connection explicitly initialized PHP to Africa/Johannesburg and configured the MySQL session to +02:00.

PHP and MySQL current timestamps matched during the verification.

No environment-level timezone defect was established.

Attendance calculation accuracy and HTTP endpoint timezone behaviour remain subject to integration verification.

### 12.2 Authentication Availability

Existing Staff test credentials remained unsuccessful during preparation.

Normal authenticated integration testing cannot currently be completed using those credentials.

This does not independently establish an authentication implementation defect.

### 12.3 Frontend Supporting Evidence

Relevant S2-23 frontend documentation was reviewed without merging the frontend QA branch.

Historical evidence includes:

- Successful employee login.
- Dashboard API data rendering.
- Daily and weekly hours displayed from API data.
- IN and OUT status rendering using separate accounts.
- Failed clock-in handling.
- Network request failure and subsequent recovery.
- Reported post-logout browser behaviour.

Limitations include:

- Exact frontend implementation revision was not established.
- Database accuracy was not independently demonstrated.
- Successful post-clock updates were not verified.
- Recent-record component evidence included dummy data.
- Corrected-entry integration was not established.
- The reported loading indicator was not observed during the relevant test.

Historical frontend evidence is supporting evidence only.

---

## 13. Supporting Evidence

### Repository Baseline

    Branch: QA3
    Commit: be255767af5fc6e7b2db80f19b16cd17713d2038
    Working tree: Clean at documentation preflight

### Database Connection Verification

    Database connection: Successful
    PHP timezone: Africa/Johannesburg
    PHP current time: 2026-12-06 18:27:52 +02:00
    Database name: attendance_db
    MySQL version: 8.0.46
    MySQL session timezone: +02:00
    MySQL global timezone: SYSTEM
    MySQL current time: 2026-12-06 18:27:52
    Exit code: 0

### Database Table Availability

    attendance
    audit_logs
    password_reset_tokens
    staff
    Total tables: 4
    Exit code: 0

### PHP Syntax Verification

    Files checked: 37
    Files passed: 37
    Files failed: 0

The evidence above is summarized from the preparation command results and is not presented as a complete verbatim terminal transcript.

### Historical QA Documentation

- QA/sprint-02/S2-03/qa-summary.md
- QA/sprint-02/S2-22/qa-summary.md
- Relevant S2-03 defect reports.
- Relevant S2-22 defect reports.
- Relevant S2-23 frontend QA reports on origin/QA3-b.

---

## 14. Acceptance Criteria Traceability

| Acceptance Criterion | Backend Coverage | Frontend Coverage |
|---|---|---|
| AC-01 | ST-02 TC-01 to TC-05 | Supporting authentication and navigation verification |
| AC-02 | ST-03 TC-01 to TC-06, TC-10; ST-04 TC-03 | Accurate rendering of API values |
| AC-03 | ST-04 TC-01 to TC-05 | Corrected-entry visual indicators |
| AC-04 | ST-03 TC-07 to TC-09, TC-12 | Automatic dashboard updates |
| AC-05 | Outside backend QA scope | ST-05 cross-device testing |
| AC-06 | ST-06 TC-01 to TC-03 | Shared loading and error states |

### Supporting Coverage

| Requirement | Test Case |
|---|---|
| Recent attendance records | ST-03 TC-11 |
| CLI database failure regression | ST-06 TC-04 |

### Coverage Allocation Decision

AC-04 does not have a dedicated subtask explicitly covering successful post-clock updates.

The backend portion has been allocated to ST-03 with QA approval.

Frontend automatic refresh behaviour remains assigned to Michaela.

This allocation is a QA planning decision and not an official amendment to the ticket.

---

## 15. Outstanding Requirements

### 15.1 Blocker and Prerequisite Register

| Reference | Requirement | Status |
|---|---|---|
| BL-01 | Working Staff test accounts | Blocked |
| BL-02 | Normal integrated authentication | Runtime verification blocked |
| BL-03 | Integrated clock-in/out functionality | Implementation present; runtime unverified |
| BL-04 | Integrated attendance correction functionality | Implementation present; runtime unverified |
| BL-05 | Attendance calculation business rules | Clarification required |
| BL-06 | Weekly reporting boundaries | Clarification required |
| BL-07 | Account activation rules | Clarification required |
| BL-08 | Session expiry behaviour | Clarification required |
| BL-09 | Local PHP and MySQL environment | Resolved |
| BL-10 | Existing session validation defects | Open |
| BL-11 | Authenticated regression testing | Blocked |
| BL-12 | Valid test QR token and supported procedure | Outstanding |

These references are internal QA planning identifiers, not defect identifiers.

### 15.2 Business Rules Requiring Clarification

- Forgotten clock-out handling.
- Open-shift working hours calculation.
- Multiple-day open attendance sessions.
- Midnight attendance allocation.
- Overnight shift calculation.
- Weekly reporting start and end boundaries.
- Overlapping attendance records.
- Late attendance threshold.
- Account activation enforcement.
- Session expiration and invalidation requirements.

Existing implementation behaviour must not automatically be treated as an approved business requirement.

### 15.3 Coordination Requirements

- Obtain two working Staff test accounts.
- Confirm the supported clock-in and clock-out procedures.
- Obtain a valid test QR token where required.
- Confirm the correction workflow and metadata contract.
- Reconcile dashboard endpoint documentation differences.
- Coordinate frontend retesting of BUG-S2-23-01.
- Confirm frontend corrected-entry coverage.
- Clarify the loading indicator observation.
- Confirm production release-blocking defect criteria.

---

## 16. Test Metrics

### 16.1 Planned Test Cases

| Subtask | Planned | Pass | Fail | Blocked | Not Run |
|---|---:|---:|---:|---:|---:|
| ST-02 | 5 | 0 | 0 | 0 | 5 |
| ST-03 | 12 | 0 | 0 | 0 | 12 |
| ST-04 | 5 | 0 | 0 | 0 | 5 |
| ST-06 | 4 | 0 | 0 | 0 | 4 |
| Total | 26 | 0 | 0 | 0 | 26 |

Known prerequisite blockers have not yet been assigned as formal individual test outcomes.

### 16.2 Execution Metrics

| Metric | Result |
|---|---|
| Planned Test Cases | 26 |
| Formal Tests Executed | 0 |
| Passed | 0 |
| Failed | 0 |
| Blocked Test Outcomes Recorded | 0 |
| Not Run | 26 |
| Definitive Execution Coverage | 0% |
| Pass Rate Across Planned Cases | 0% |
| Pass Rate Among Definitive Results | Not applicable |
| New S2-24 Bugs | 0 |

A pass rate of 0% across planned cases reflects the absence of executed passing tests, not a confirmed application failure rate.

### 16.3 Preparation Metrics

| Metric | Result |
|---|---|
| Preparation Batches Concluded | 7 |
| Backend PHP Files Syntax Checked | 37 |
| Backend PHP Files Passed | 37 |
| Backend PHP Files Failed | 0 |
| Database Tables Identified | 4 |
| Application Database Connection | Successful |

Preparation metrics are excluded from formal integration test totals.

---

## 17. Overall Assessment

### Test Planning Assessment

The backend integration test plan establishes 26 planned test cases covering:

- Employee data privacy.
- Authentication and session integration.
- Attendance time accuracy.
- Clock-in and clock-out consistency.
- Recent attendance records.
- Corrected attendance propagation.
- Audit history consistency.
- Backend error handling.
- Relevant defect regression.

Acceptance criteria have been mapped to the applicable backend and frontend testing responsibilities.

Known dependencies, limitations and outstanding requirements have been documented.

### Execution Readiness

| Area | Assessment |
|---|---|
| Test Case Design | Complete |
| Acceptance Criteria Traceability | Complete |
| Local Environment Readiness | Pass |
| Authentication Readiness | Blocked |
| Functional Integration Readiness | Partially ready |
| Formal Integration Testing | Not Run |
| Production Readiness | Not established |
| Production Sign-Off | Pending |

### Final Subtask Status

**PASS — Test case design and planning completed.**

This status applies exclusively to ST-01 within the documented backend QA scope.

It does not establish successful execution of the planned test cases, completion of S2-24 or production readiness.

---

## 18. Notes

- The implementation baseline must be recorded during subsequent test execution.
- Any approved implementation updates must be documented.
- Historical evidence must retain its original baseline and scope limitations.
- Existing defects remain open unless their applicable retest criteria are satisfied.
- Frontend testing results must not be attributed to backend QA.
- Test case counts must not include repeated supporting evidence as independent executions.
- Outstanding prerequisites must be reflected in individual test assessments.
- Test case priorities are QA planning priorities, not formally approved defect priorities.
- The proposed test inventory may require refinement during execution.
- No application code or database records were modified during preparation.
- No additional team branches were integrated.
- No new S2-24 defects were established during test planning.
- Production approval remains the responsibility of the Product Owner.


# S2-24 — ST-03: Test Time Accuracy

## 1. Subtask Information

| Field | Details |
|---|---|
| Project | Digital Attendance Tracking System |
| Team | Team 3 |
| Sprint | Sprint 2 |
| Ticket | S2-24 — Employee Dashboard Integration Testing |
| Subtask | ST-03 — Test Time Accuracy |
| QA Tester | Aviv Arendse |
| Testing Date | 6 December 2026 |
| QA Branch | QA3 |
| Testing Baseline | 93bcbdd91e93a91df6b6bf238fc99a570f97fca1 |
| Testing Scope | Backend and database integration |
| Related Tickets | S2-03, S2-22, S2-23, S2-24 |
| Final Subtask Status | Blocked |

The ST-03 identifier is a working QA reference assigned according to the order of subtasks in the S2-24 ticket.

Backend attendance state verification under AC-04 has been included in ST-03 according to the agreed QA coverage mapping.

Frontend rendering and automatic dashboard refresh verification remain outside this report's execution scope.

---

## 2. Objective

Verify that employee dashboard attendance calculations accurately reflect the underlying database records and remain consistent with attendance operations and related backend components.

The assessment covers:

- Today's attendance hours.
- Weekly attendance hours.
- Open attendance records.
- Midnight boundaries.
- Completed overnight attendance records.
- Weekly boundaries.
- Clock-in state propagation.
- Clock-out state propagation.
- Duplicate open-shift prevention.
- Weekly chart consistency.
- Recent attendance record accuracy.
- Shared IN/OUT status consistency.

The objective is to establish whether the integrated backend produces accurate attendance information rather than merely whether individual calculation functions operate successfully.

---

## 3. Acceptance Criteria

### AC-02 — Attendance Hours Accuracy

The employee dashboard's displayed hours for today and the current week must accurately match the underlying database records, including open attendance shifts.

Backend verification requires:

- Correct attendance record selection.
- Correct duration calculations.
- Correct calendar-day allocation.
- Correct weekly allocation.
- Consistent treatment of open attendance records.
- Consistent timezone handling.
- Accurate authenticated dashboard API responses.

Frontend display verification is the responsibility of the frontend QA tester.

### AC-04 — Immediate Attendance Updates

Successful clock-in and clock-out operations must be reflected in the employee dashboard without requiring a manual refresh.

Backend verification requires:

- Successful attendance operation execution.
- Correct database persistence.
- Correct employee identity association.
- Updated attendance status.
- Updated attendance hours where applicable.
- Updated recent attendance records.
- Consistency between dashboard and shared attendance status components.

Automatic browser refresh behaviour remains within frontend QA scope.

### Acceptance Criteria Limitations

The following attendance business rules have not been formally confirmed:

- Whether open shifts continuously accumulate working hours.
- How forgotten clock-outs must be handled.
- Whether multi-day open shifts are permitted.
- Whether overnight hours must be split across calendar days.
- Whether Monday is the approved start of the attendance week.
- How overlapping attendance records must be handled.
- Whether weekends contribute to attendance hours.
- Acceptable rounding differences between chart values and summary totals.

The current implementation was used as a provisional calculation reference.

Agreement with the implemented rules does not independently establish that those rules satisfy the client's requirements.

---

## 4. Test Cases

| Test Case ID | Description | Priority | Related AC | Final Status |
|---|---|---|---|---|
| S2-24 ST-03 TC-01 | Verify today's attendance hours against database records | P0 | AC-02 | Blocked |
| S2-24 ST-03 TC-02 | Verify weekly attendance hours against database records | P0 | AC-02 | Blocked |
| S2-24 ST-03 TC-03 | Verify open-shift hours | P0 | AC-02 | Blocked |
| S2-24 ST-03 TC-04 | Verify midnight boundary calculations | P0 | AC-02 | Blocked |
| S2-24 ST-03 TC-05 | Verify completed overnight-shift calculations | P0 | AC-02 | Blocked |
| S2-24 ST-03 TC-06 | Verify weekly boundary calculations | P0 | AC-02 | Blocked |
| S2-24 ST-03 TC-07 | Verify clock-in consistency across database and dashboard | P0 | AC-04 | Blocked |
| S2-24 ST-03 TC-08 | Verify clock-out consistency across database and dashboard | P0 | AC-04 | Blocked |
| S2-24 ST-03 TC-09 | Verify duplicate open-shift prevention | P0 | AC-04 | Blocked |
| S2-24 ST-03 TC-10 | Verify weekly chart and hours summary consistency | P1 | AC-02 | Blocked |
| S2-24 ST-03 TC-11 | Verify recent attendance record accuracy | P1 | Supporting requirement | Blocked |
| S2-24 ST-03 TC-12 | Verify shared IN/OUT status consistency | P0 | AC-04 | Blocked |

### Test Status Interpretation

- Pass: All required verification steps and expected results have been satisfied.
- Fail: A required expected result has been contradicted by sufficient evidence.
- Blocked: Required verification cannot be completed because a prerequisite, dependency, test condition or requirement clarification is unavailable.
- Not Run: The test case has not yet been assessed.

Supporting checks do not independently change a formal integration test case to Pass when required integration verification remains incomplete.

---

## 5. Related Bugs and Findings

### 5.1 Related Existing Bugs

| Bug ID | Description | Relevance | Status |
|---|---|---|---|
| BUG-S2-22-02 | Invalid numeric session IDs produce an incorrect HTTP 500 response | Authenticated dashboard reliability | Open |
| BUG-S2-22-03 | Incomplete session validation | Reliable authenticated employee identification | Open |
| BUG-S2-22-04 | Outdated employee dashboard API documentation | Dashboard API contract consistency | Open |
| BUG-S2-23-01 | Dashboard accessible through direct navigation after logout in Chrome | Related authentication and frontend integration dependency | Open |

These are inherited defects documented under their original tickets.

No existing bug has been closed or independently verified as resolved during ST-03.

BUG-S2-23-01 remains within the frontend QA tester's retest responsibility, with backend session invalidation verification supported separately where applicable.

### 5.2 ST-03 Findings Register

The following identifiers are local report references and are not formal bug IDs.

| Finding | Description | Classification |
|---|---|---|
| ST03-F01 | Existing open shift exceeds 107 elapsed hours | Confirmed database observation |
| ST03-F02 | Weekly hours exceed 124 hours for one employee | Confirmed calculation result |
| ST03-F03 | Three weekly attendance fields are absent from the current dashboard response | Confirmed static API contract discrepancy |
| ST03-F04 | Dashboard and shared status components use different IN/OUT determination logic | Static inconsistency risk |
| ST03-F05 | Weekly chart does not explicitly cap completed future clock-out timestamps at the current time | Reconfirmed static finding |
| ST03-F06 | Daily chart rounding differs from weekly summary rounding | Static observation |
| ST03-F07 | Open attendance records return null hours in the final dashboard response | Static API contract observation |

### 5.3 New Bug Registration

New confirmed S2-24 bugs identified during ST-03: 0.

The findings above require requirement clarification, contract confirmation or further runtime verification before their implications can be classified conclusively.

The absence of newly confirmed bugs does not establish that the integrated feature is defect-free.

---

## 6. Testing History

### Batch 4.1 — Testing Scope and Readiness

Established the ST-03 backend testing scope and reviewed the outstanding authentication, attendance operation and business-rule dependencies.

### Batch 4.2 — Existing Attendance Dataset Inspection

Inspected the existing attendance records using read-only database queries.

Established:

- Five attendance records.
- Two employees with attendance records.
- One open shift.
- Four completed shifts.
- No completed overnight shifts.

### Batch 4.3 — Database Attendance Consistency

Checked for:

- Reversed timestamps.
- Zero-duration shifts.
- Future clock-ins.
- Future clock-outs.
- Existing open-shift duration.

Identified a multi-day open attendance record.

### Batch 4.4 — Attendance Calculation Implementation Review

Reviewed the following functions:

- getStaffHoursSummary()
- getRecentAttendanceRecords()
- getStaffCurrentStatus()

Established the implemented attendance calculation and status determination rules.

### Batch 4.5 — Independent Database Hours Calculation

Calculated reference attendance totals directly through MySQL.

The reference calculations followed the currently implemented Monday-start and continuous open-shift rules.

### Batch 4.6 — PHP-to-Database Calculation Verification

Compared the PHP attendance summary function against the SQL reference calculations.

Four comparisons matched.

### Batch 4.7 — Attendance Status Consistency

Compared dashboard status helper results against the latest database attendance records.

Two comparisons matched.

### Batch 4.8 — Recent Attendance Records Consistency

Compared recent attendance record identifiers, ordering and counts against database reference queries.

Two comparisons matched.

### Batch 4.9 — Outstanding Integration Logic Review

Identified current frontend references to missing weekly attendance API fields.

Reviewed the shared clock-in status controller.

### Batch 4.10 — Targeted Integration Dependency Review

Reviewed the AttendanceModel active-session retrieval method and final dashboard response construction.

Confirmed the different status determination approaches and the missing weekly attendance response fields.

### Batch 4.11 — Shared Attendance Status Runtime Comparison

Compared dashboard status helper results against the shared AttendanceModel active-session method.

Two comparisons matched.

### Batch 4.12 — Final Weekly Chart Implementation Review

Reviewed weekly chart calculations, including:

- Week boundaries.
- Open attendance records.
- Calendar-day allocation.
- Future timestamp handling.
- Rounding.

### Batch 4.13 — Final Test Case Classification

Classified all 12 formal integration test cases as Blocked.

Recorded ten successful supporting runtime comparisons separately.

### Batch 4.14 — Documentation Preflight

Verified the QA3 branch, clean working tree, current baseline and absence of an existing ST-03 report.

### Batch 4.15 — Documentation File Preparation

Prepared the target path for the ST-03 report.

### Batch 4.16 — Documentation

Consolidated the available runtime evidence, static findings, test classifications and outstanding requirements into this report.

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
| Database Connection | Shared PDO database connection |
| Application Timezone | Africa/Johannesburg |
| MySQL Session Timezone | +02:00 |
| Local HTTP Server | 127.0.0.1:8080 |
| Dashboard Endpoint | /backend/api/employee/dashboard.php |
| QA Branch | QA3 |
| Testing Date | 6 December 2026 |

### Environment Verification

The environment readiness checks completed during earlier S2-24 preparation established:

- PHP was available.
- PDO and pdo_mysql were enabled.
- MySQL connectivity was available.
- The expected database tables were present.
- The shared database connection configured the application and database session timezone consistently.
- All 37 tracked backend PHP files passed syntax linting.

These environment checks are reused supporting evidence.

They are not newly executed ST-03 integration test cases.

### Authentication Limitation

Normal Staff authentication remained unavailable using the existing test credentials.

The cause of the authentication problem was not established.

No controlled session creation was used as a substitute for normal authentication during ST-03.

---

## 8. Implementation Files

### 8.1 Directly Reviewed Files

| File | Responsibility |
|---|---|
| backend/includes/dashboard-queries.php | Attendance hours, recent records and dashboard status calculations |
| backend/api/employee/dashboard.php | Dashboard API response construction and weekly chart calculations |
| backend/controllers/clock-in-status.php | Shared attendance status endpoint |
| backend/models/AttendanceModel.php | Attendance data access and active-session retrieval |
| frontend/assets/js/pages/employee-dashboard.js | Frontend dashboard API field consumption |
| backend/config/database.php | Shared PDO database connection and timezone configuration |

Frontend inspection was limited to static API contract verification.

No frontend execution was performed.

### 8.2 Related Dependencies

| File | Responsibility |
|---|---|
| backend/api/auth/login.php | Authentication |
| backend/api/auth/logout.php | Session termination |
| backend/includes/session.php | Session handling |
| backend/includes/auth-guard.php | Authentication and authorization checks |
| backend/controllers/clock-in.php | Clock-in operations |
| backend/controllers/clock-out.php | Clock-out operations |
| backend/api/attendance/qr-clock-in.php | QR-based attendance operations |
| backend/includes/attendance-time.php | Attendance time handling |

The presence of these files was established during earlier environment preparation.

Their complete runtime behaviour was not independently verified during ST-03.

---

## 9. Preconditions

| Precondition | Status | Notes |
|---|---|---|
| QA3 baseline available | Satisfied | Existing approved QA baseline |
| Local PHP environment available | Satisfied | PHP 8.6.0 |
| Local MySQL environment available | Satisfied | MySQL 8.0.46 |
| Shared database connection available | Satisfied | Read-only queries executed successfully |
| Existing attendance records available | Satisfied | Five records across two employees |
| Existing open attendance record available | Satisfied | One multi-day open shift |
| Existing completed attendance records available | Satisfied | Four completed records |
| Completed overnight attendance records available | Not satisfied | No completed overnight records |
| Dataset sufficient for ten-record boundary testing | Not satisfied | Maximum four records for one employee |
| Working Staff authentication | Blocked | Existing credentials unsuccessful |
| Successful authenticated dashboard response | Blocked | Normal authentication unavailable |
| Successful clock-in operation | Unverified | Required authentication and operation prerequisites unavailable or unverified |
| Successful clock-out operation | Unverified | Required authentication unavailable |
| Valid QR token and supported procedure | Unverified | Historical blocker not resolved through ST-03 |
| Approved attendance business rules | Outstanding | Client clarification required |

No additional database fixtures were introduced.

No existing attendance records were modified or deleted.

---

## 10. Testing Approach

### 10.1 Read-Only Database Inspection

Existing database records were inspected to establish:

- Available attendance scenarios.
- Record counts.
- Open and completed attendance states.
- Timestamp consistency.
- Reference attendance durations.
- Expected record identifiers.

All database queries executed during ST-03 were read-only.

### 10.2 Independent Reference Calculations

Attendance durations were calculated directly through MySQL rather than through the PHP dashboard calculation function.

The reference calculations used:

- CURDATE() for the current calendar-day boundary.
- WEEKDAY() to determine the Monday-start weekly boundary.
- NOW() as the current time.
- COALESCE() to substitute the current time for open shifts.
- LEAST() to cap attendance duration at the current time.
- GREATEST() to restrict attendance duration to the relevant time period.
- TIMESTAMPDIFF() to calculate elapsed seconds.
- ROUND() to produce two-decimal hour totals.

The SQL implementation provided an independently expressed calculation reference.

However, both the SQL reference and PHP implementation followed the same provisional attendance business rules.

### 10.3 Direct PHP Function Verification

Existing backend functions were called through PHP CLI using the local database connection.

The following functions were assessed:

- getStaffHoursSummary()
- getStaffCurrentStatus()
- getRecentAttendanceRecords()
- AttendanceModel::getActiveSession()

Direct function verification was used to obtain supporting evidence where authenticated endpoint execution was blocked.

### 10.4 Static Implementation Review

Reviewed the implementation to identify:

- Calculation rules.
- Timezone handling.
- API response construction.
- Attendance status determination.
- Weekly chart calculation differences.
- Frontend API field dependencies.

Static findings were not automatically classified as confirmed runtime failures.

### 10.5 Scope Restrictions

The following activities were not performed:

- Application code modification.
- Database fixture creation.
- Database record modification.
- Cross-team branch integration.
- Frontend execution.
- Production testing.
- Controlled session creation.
- Repetition of previously completed isolated S2-22 tests.

---

## 11. Test Execution

### S2-24 ST-03 TC-01 — Today's Attendance Hours Accuracy

**Priority:** P0

**Acceptance Criterion:** AC-02

#### Objective

Verify that the authenticated employee dashboard reports today's attendance hours accurately against the database.

#### Expected Result

The authenticated dashboard API returns today's attendance hours matching the employee's applicable database attendance records and approved calculation rules.

#### Execution

Calculated today's attendance hours directly through MySQL.

Compared the SQL results against getStaffHoursSummary().

#### Actual Result

| Employee | SQL Reference | PHP Result | Difference |
|---|---:|---:|---:|
| Staff ID 1 | 19.15 | 19.15 | 0.00 |
| Staff ID 2 | 0.00 | 0.00 | 0.00 |

Both supporting calculation comparisons matched.

The authenticated dashboard API response could not be verified because normal Staff authentication remained unavailable.

#### Evidence

- Batch 4.5.
- Batch 4.6.
- Supporting Evidence SE-03.
- Supporting Evidence SE-04.

#### Final Status

Blocked.

The underlying calculation function was verified for the existing dataset, but the complete authenticated integration scenario was not verified.

---

### S2-24 ST-03 TC-02 — Weekly Attendance Hours Accuracy

**Priority:** P0

**Acceptance Criterion:** AC-02

#### Objective

Verify that the authenticated employee dashboard reports accurate weekly attendance hours.

#### Expected Result

The dashboard API returns weekly attendance hours matching the applicable database records and approved weekly attendance rules.

#### Execution

Calculated weekly attendance hours using a Monday-start reference period.

Compared the SQL results against getStaffHoursSummary().

#### Actual Result

| Employee | SQL Reference | PHP Result | Difference |
|---|---:|---:|---:|
| Staff ID 1 | 124.15 | 124.15 | 0.00 |
| Staff ID 2 | 8.00 | 8.00 | 0.00 |

Both supporting comparisons matched.

Staff ID 1's weekly total included a multi-day open attendance record.

#### Evidence

- Batch 4.5.
- Batch 4.6.
- Supporting Evidence SE-03.
- Supporting Evidence SE-04.

#### Final Status

Blocked.

The calculation function matched the SQL reference, but authenticated dashboard integration and approved weekly attendance rules remain unverified.

---

### S2-24 ST-03 TC-03 — Open-Shift Hours

**Priority:** P0

**Acceptance Criterion:** AC-02

#### Objective

Verify that an open attendance record contributes the correct attendance duration to the employee dashboard.

#### Expected Result

Open-shift hours are calculated and returned according to the approved attendance business rules.

#### Execution

Identified the existing open attendance record.

Calculated its elapsed duration using the database current time.

Reviewed the PHP open-shift calculation logic.

Compared aggregate attendance hours against the SQL reference.

#### Actual Result

| Field | Value |
|---|---|
| Open-shift start | 2026-12-02 08:00:00 |
| Clock-out | NULL |
| Reference timestamp | 2026-12-06 19:07:36 |
| Elapsed duration | 107.13 hours |

The PHP implementation substitutes the current time for an open shift's missing clock-out timestamp.

The subsequent PHP-to-SQL summary comparison matched.

#### Findings

The existing shift remained open across multiple calendar days.

The implementation includes overnight and weekend elapsed time in the calculated duration.

Whether all elapsed time should be treated as valid working hours has not been confirmed.

#### Evidence

- Batch 4.3.
- Batch 4.4.
- Batch 4.5.
- Batch 4.6.
- ST03-F01.
- ST03-F02.

#### Final Status

Blocked.

The implemented calculation behaviour is supported by runtime evidence, but the expected business behaviour and authenticated response remain unverified.

---

### S2-24 ST-03 TC-04 — Midnight Boundary Calculations

**Priority:** P0

**Acceptance Criterion:** AC-02

#### Objective

Verify that attendance hours are allocated correctly when an attendance record crosses midnight.

#### Expected Result

Attendance duration is allocated to the appropriate calendar days according to the approved SAST attendance rules.

#### Execution

Reviewed the existing multi-day open attendance record.

Inspected the PHP calendar-day overlap calculations.

Compared today's aggregate attendance hours against the independent SQL reference.

#### Actual Result

The open attendance record began on 2 December 2026 and remained open on 6 December 2026.

At the Batch 4.3 reference timestamp, its calculated elapsed contributions were:

| Calendar Day | Expected Elapsed Contribution |
|---|---:|
| Wednesday, 2 December | 16.00 hours |
| Thursday, 3 December | 24.00 hours |
| Friday, 4 December | 24.00 hours |
| Saturday, 5 December | 24.00 hours |
| Sunday, 6 December | 19.13 hours |
| Total | 107.13 hours |

These values represent derived elapsed-time contributions from the open record, not independently observed daily chart values.

The subsequent SQL and PHP today's-hours calculations matched.

#### Limitations

- No controlled execution immediately before and after midnight.
- No authenticated dashboard response.
- No completed overnight attendance record.
- No approved multi-day attendance policy.

#### Final Status

Blocked.

Supporting evidence exists for current-day allocation, but the complete midnight boundary scenario remains unverified.

---

### S2-24 ST-03 TC-05 — Completed Overnight-Shift Calculations

**Priority:** P0

**Acceptance Criterion:** AC-02

#### Objective

Verify attendance duration allocation for a completed shift that starts on one calendar day and ends on another.

#### Expected Result

The completed overnight shift contributes the correct duration to each applicable calendar day and weekly attendance total.

#### Execution

Inspected the available attendance dataset.

Reviewed the implementation's overlap calculation logic.

#### Actual Result

The database contained:

- Four completed attendance records.
- Zero completed overnight attendance records.

The implementation contains logic for calculating attendance duration across calendar boundaries.

No completed overnight-shift runtime scenario was available.

#### Evidence

- Batch 4.2.
- Batch 4.4.
- Batch 4.12.

#### Final Status

Blocked.

The required completed overnight attendance scenario was unavailable.

No additional database fixtures were introduced.

---

### S2-24 ST-03 TC-06 — Weekly Boundary Calculations

**Priority:** P0

**Acceptance Criterion:** AC-02

#### Objective

Verify that attendance records are allocated to the correct attendance week.

#### Expected Result

The dashboard includes only attendance duration belonging to the applicable approved weekly period.

Attendance records overlapping a weekly boundary are allocated correctly.

#### Execution

Reviewed the existing dataset date range.

Reviewed the PHP Monday-start calculation.

Calculated SQL reference totals for the current week.

Compared the SQL and PHP weekly totals.

#### Actual Result

The existing attendance dataset included records starting between:

- 29 November 2026.
- 2 December 2026.

The implemented current week began on Monday, 30 November 2026.

The PHP and SQL weekly totals matched for both employees.

#### Limitations

The dataset spans a weekly boundary, but this does not establish that a single attendance record crosses that boundary.

A controlled weekly rollover scenario was not executed.

The approved weekly attendance policy remains unconfirmed.

#### Final Status

Blocked.

Current-week aggregate calculation consistency was supported, but the complete weekly boundary integration scenario remains unverified.

---

### S2-24 ST-03 TC-07 — Clock-In Consistency

**Priority:** P0

**Acceptance Criterion:** AC-04

#### Objective

Verify that a successful clock-in operation is correctly reflected in the database and employee dashboard.

#### Expected Result

Following a successful clock-in:

- An attendance record is persisted for the correct employee.
- The clock-in timestamp is accurate.
- The attendance record remains open.
- Dashboard status becomes IN.
- Recent attendance records reflect the new record.
- Attendance hours follow the approved open-shift rules.

#### Execution

Reviewed available authentication and attendance operation prerequisites.

Inspected existing open attendance data.

Verified supporting dashboard status and hours calculations.

#### Actual Result

The existing open attendance record was correctly interpreted as IN by the dashboard helper.

However, no new successful clock-in operation was executed during ST-03.

Normal authentication remained unavailable.

The valid QR token and supported clock-in procedure were not independently established during this subtask.

#### Final Status

Blocked.

Existing attendance state verification does not establish successful clock-in state propagation.

---

### S2-24 ST-03 TC-08 — Clock-Out Consistency

**Priority:** P0

**Acceptance Criterion:** AC-04

#### Objective

Verify that a successful clock-out operation updates the database and dashboard consistently.

#### Expected Result

Following a successful clock-out:

- The appropriate open attendance record is closed.
- The clock-out timestamp is accurate.
- The completed attendance duration is correct.
- Dashboard status becomes OUT.
- Dashboard attendance totals reflect the completed record.
- Recent attendance records reflect the updated attendance information.

#### Execution

Reviewed existing completed attendance records.

Compared the dashboard status helper against database records.

#### Actual Result

Staff ID 2 had a completed attendance record from 08:00 to 16:00 on 1 December 2026.

The dashboard helper correctly returned OUT.

The weekly attendance calculation returned eight hours.

No new clock-out operation was executed.

#### Final Status

Blocked.

Existing completed attendance records provide supporting evidence but do not establish successful clock-out state propagation.

---

### S2-24 ST-03 TC-09 — Duplicate Open-Shift Prevention

**Priority:** P0

**Acceptance Criterion:** AC-04

#### Objective

Verify that an employee cannot create an additional open attendance record while an existing attendance record remains open.

#### Expected Result

A duplicate clock-in attempt is rejected according to the approved attendance rules.

The database retains the correct existing open attendance record without creating an additional open record.

#### Execution

Inspected the existing attendance dataset.

Reviewed the historical S2-03 finding concerning database acceptance of multiple open attendance records.

#### Actual Result

The current dataset contained one open attendance record.

No duplicate clock-in operation was executed.

Historical S2-03 evidence established that the database itself permits multiple open records.

Application-level prevention remains to be verified.

#### Final Status

Blocked.

The required authenticated attendance operation was unavailable.

The absence of duplicate open records in the existing dataset does not prove duplicate prevention.

---

### S2-24 ST-03 TC-10 — Weekly Chart Consistency

**Priority:** P1

**Acceptance Criterion:** AC-02

#### Objective

Verify that weekly chart values accurately represent daily attendance durations and remain consistent with the weekly attendance summary.

#### Expected Result

The weekly chart:

- Contains the appropriate Monday-to-Sunday attendance values, subject to approved rules.
- Allocates attendance duration to the correct calendar days.
- Handles open shifts consistently.
- Does not include attendance duration beyond the current time.
- Remains consistent with the weekly summary within an approved rounding tolerance.

#### Execution

Reviewed the weekly chart calculation in the dashboard endpoint.

Compared its implementation against getStaffHoursSummary().

#### Actual Result

Both implementations:

- Use Africa/Johannesburg.
- Use Monday as the week start.
- Include records overlapping the current week.
- Count open shifts until the current time.
- Allocate duration according to relevant time boundaries.

Differences identified:

1. The hours summary caps completed future clock-out timestamps at the current time.
2. The chart does not explicitly apply the same cap.
3. The chart rounds individual daily values.
4. The weekly summary rounds the aggregate duration.

The current database contained no future clock-out timestamps.

No authenticated chart response was obtained.

#### Evidence

- Batch 4.12.
- ST03-F05.
- ST03-F06.

#### Final Status

Blocked.

Static implementation differences were established, but actual chart output and authenticated chart-to-summary consistency remain unverified.

---

### S2-24 ST-03 TC-11 — Recent Attendance Record Accuracy

**Priority:** P1

**Acceptance Criterion:** Supporting requirement

#### Objective

Verify that the employee dashboard returns the correct ten most recent attendance records belonging to the authenticated employee.

#### Expected Result

The response:

- Contains only the applicable employee's records.
- Returns records in descending clock-in order.
- Returns no more than ten records.
- Includes the correct attendance information.

#### Execution

Queried expected record identifiers directly from MySQL.

Called getRecentAttendanceRecords() for both employees represented in the existing attendance dataset.

Compared record identifiers, ordering and counts.

#### Actual Result

| Employee | Expected IDs | Actual IDs | Expected Count | Actual Count | Match |
|---|---|---|---:|---:|---|
| Staff ID 1 | 4, 3, 2, 1 | 4, 3, 2, 1 | 4 | 4 | Yes |
| Staff ID 2 | 5 | 5 | 1 | 1 | Yes |

Both supporting record comparisons matched.

No unexpected or missing record identifiers were identified.

#### Limitations

- The dataset contains fewer than ten records for each employee.
- The ten-record limit was not exercised.
- Identical clock-in timestamp ordering was not exercised.
- The reference query uses the same filtering and ordering rules as the implementation.
- The comparison did not independently verify every returned record field.
- Authenticated employee isolation remains unverified.

#### Evidence

- Batch 4.4.
- Batch 4.8.
- Supporting Evidence SE-06.

#### Final Status

Blocked.

Record selection and ordering were supported for the existing dataset, but complete authenticated API verification and boundary coverage remain outstanding.

---

### S2-24 ST-03 TC-12 — Shared IN/OUT Status Consistency

**Priority:** P0

**Acceptance Criterion:** AC-04

#### Objective

Verify that the employee dashboard and shared attendance status component return consistent attendance states.

#### Expected Result

Both components return the correct and consistent attendance state for the authenticated employee.

#### Execution

Compared getStaffCurrentStatus() against the latest database attendance records.

Reviewed the shared clock-in status controller.

Reviewed AttendanceModel::getActiveSession().

Compared both backend status determination functions using the existing database records.

#### Actual Result

Database-to-dashboard comparison:

| Employee | Expected Status | Dashboard Status | Match |
|---|---|---|---|
| Staff ID 1 | IN | IN | Yes |
| Staff ID 2 | OUT | OUT | Yes |

Dashboard-to-shared-model comparison:

| Employee | Dashboard Status | Shared Status | Match |
|---|---|---|---|
| Staff ID 1 | IN | IN | Yes |
| Staff ID 2 | OUT | OUT | Yes |

All four supporting status comparisons matched.

#### Static Finding

The dashboard determines attendance status using the latest attendance record.

The shared status component determines attendance status according to whether an open attendance record exists.

These approaches could disagree if an older attendance record remains open while the latest record is closed.

This hypothetical state was not reproduced during ST-03.

#### Evidence

- Batch 4.7.
- Batch 4.9.
- Batch 4.10.
- Batch 4.11.
- ST03-F04.
- Supporting Evidence SE-05.
- Supporting Evidence SE-07.

#### Final Status

Blocked.

The underlying functions agree for the existing dataset, but authenticated endpoint consistency and attendance state transitions remain unverified.

---

## 12. Additional Observations

### ST03-F01 — Multi-Day Open Attendance Record

#### Classification

Confirmed database observation.

#### Evidence

An attendance record remained open from:

2026-12-02 08:00:00

At the database reference timestamp:

2026-12-06 19:07:36

The elapsed duration was:

107.13 hours.

#### Potential Impact

If forgotten clock-outs are not handled appropriately, continuously accumulating elapsed time could inflate attendance totals.

#### Required Clarification

The client must confirm:

- Whether multi-day open shifts are permitted.
- Whether open shifts should continue accumulating indefinitely.
- Whether automatic closure or correction is required.
- Whether overnight and weekend elapsed time constitutes valid attendance.

No business-rule violation has been confirmed.

---

### ST03-F02 — High Weekly Attendance Total

#### Classification

Confirmed calculation result.

#### Evidence

Staff ID 1 produced the following weekly totals:

- Batch 4.5 SQL reference: 124.14 hours.
- Batch 4.6 SQL reference: 124.15 hours.
- Batch 4.6 PHP result: 124.15 hours.

The difference between the two execution batches is consistent with elapsed time increasing while the attendance record remained open.

At the Batch 4.5 reference timestamp, the weekly total was consistent with approximately:

- 107.14 elapsed open-shift hours.
- 17.00 completed attendance hours within the current week.

#### Potential Impact

The dashboard may report unusually high attendance totals when an attendance record remains open for multiple days.

#### Required Clarification

Confirm whether continuous elapsed duration is the intended attendance calculation rule.

The calculation is consistent with the provisional reference rules.

It has not been established that the resulting total is valid under the client's intended attendance policy.

---

### ST03-F03 — Missing Weekly Attendance API Fields

#### Classification

Confirmed static API contract discrepancy.

#### Affected Fields

- week_days_present
- week_working_days
- week_attendance_rate

#### Evidence

The current frontend references these fields in:

frontend/assets/js/pages/employee-dashboard.js

Relevant locations observed:

- Line 614.
- Line 615.
- Line 616.
- Line 784.
- Line 786.
- Lines 788–789.

The final dashboard API response in:

backend/api/employee/dashboard.php

does not include these fields.

The frontend converts missing values to null.

#### Historical Context

Earlier S2-24 inspection established that the developer revision 7dd5c3e included weekly attendance response fields that are absent from the current QA3 dashboard response.

The cause of this implementation difference has not been established.

#### Potential Impact

Weekly attendance information may be unavailable or handled differently by the frontend.

Actual rendering behaviour has not been verified.

#### Required Action

- Confirm the intended dashboard API contract.
- Confirm whether the three fields remain required.
- Reconcile backend response fields with frontend expectations.
- Coordinate with the frontend QA tester.
- Cross-reference BUG-S2-22-04 without assuming that both findings represent the same defect.

No new formal bug has been registered.

---

### ST03-F04 — Different Attendance Status Determination Logic

#### Classification

Static integration inconsistency risk.

#### Dashboard Implementation

getStaffCurrentStatus() retrieves the latest attendance record.

It returns:

- IN when the latest record is open.
- OUT when the latest record is closed.
- OUT when no attendance record exists.

#### Shared Status Implementation

AttendanceModel::getActiveSession() retrieves an open attendance record.

It filters records using:

clock_out IS NULL

The shared controller returns:

- IN when an active attendance record exists.
- OUT when no active attendance record exists.

#### Hypothetical Inconsistent State

| Record | Clock-in | Clock-out |
|---|---|---|
| Older record | Monday 08:00 | NULL |
| Latest record | Tuesday 08:00 | Tuesday 16:00 |

Under this hypothetical state:

- Dashboard status would be OUT.
- Shared attendance status would be IN.

#### Runtime Evidence

Both functions agreed for the two employees represented in the current dataset.

The hypothetical inconsistent state was not reproduced.

#### Required Action

Confirm the intended attendance status source of truth and whether normal application operations prevent the inconsistent database state.

---

### ST03-F05 — Future Clock-Out Chart Calculation

#### Classification

Reconfirmed static finding.

#### Evidence

getStaffHoursSummary() explicitly caps clock-out timestamps at the current time.

The weekly chart calculation uses the completed clock-out timestamp directly when one exists.

The chart restricts allocation to calendar-day boundaries but does not explicitly cap completed clock-out timestamps at the current time.

#### Potential Impact

A future completed clock-out timestamp could cause the weekly chart to include attendance duration not included in the weekly summary.

#### Current Dataset

Future clock-ins: 0.

Future clock-outs: 0.

#### Required Action

Confirm whether future attendance timestamps are prevented across all attendance creation and correction operations.

If necessary, verify chart and summary consistency using an approved boundary test scenario.

No runtime discrepancy was established.

---

### ST03-F06 — Daily Versus Weekly Rounding

#### Classification

Static observation.

#### Evidence

The weekly chart rounds each daily value to two decimal places.

The weekly summary rounds the combined attendance duration to two decimal places.

#### Potential Impact

The sum of individually rounded daily values may differ slightly from the rounded weekly total.

#### Required Action

Confirm the acceptable rounding tolerance and whether both components must use a common rounding policy.

No actual rounding discrepancy was demonstrated.

---

### ST03-F07 — Open-Shift Recent Record Hours

#### Classification

Static API contract observation.

#### Evidence

getRecentAttendanceRecords() calculates elapsed hours for open attendance records.

The final dashboard API response explicitly replaces the hours field with null when clock_out is null.

The attendance summary continues to include elapsed open-shift duration.

#### Potential Impact

The dashboard summary may include open-shift hours while the corresponding recent attendance record has no displayed duration.

#### Required Action

Confirm whether this difference is intentional under the approved dashboard API contract and frontend design.

The implementation comment indicates that the null value is intentional.

No defect has been established.

---

## 13. Supporting Evidence

The following evidence contains observed execution results and relevant command descriptions.

Formatted tables are summaries of the supplied terminal outputs.

They are not represented as verbatim terminal transcripts unless explicitly shown as JSON output.

### SE-01 — Existing Attendance Dataset

**Source:** Batch 4.2.

**Method:** Read-only aggregate query against the attendance table.

Observed output:

```json
{
    "total_records": 5,
    "staff_with_attendance": 2,
    "open_shifts": "1",
    "completed_shifts": "4",
    "overnight_shifts": "0",
    "earliest_clock_in": "2026-11-29 08:00:00",
    "latest_clock_in": "2026-12-02 08:00:00"
}
```

#### Interpretation

The dataset supports basic completed-shift and open-shift verification.

It does not contain completed overnight records or sufficient records to exercise the ten-record response limit.

---

### SE-02 — Timestamp Consistency and Open-Shift Duration

**Source:** Batch 4.3.

**Method:** Read-only aggregate timestamp consistency query.

Observed output:

```json
{
    "reversed_timestamps": 0,
    "zero_duration_shifts": 0,
    "future_clock_ins": 0,
    "future_clock_outs": 0,
    "open_shift_start": "2026-12-02 08:00:00",
    "open_shift_elapsed_hours": "107.13",
    "database_current_time": "2026-12-06 19:07:36"
}
```

#### Interpretation

No timestamp anomalies were identified by the four executed consistency checks.

The existing open attendance record spans multiple calendar days.

This is not proof that the application prevents invalid attendance timestamps.

---

### SE-03 — Independent Database Hours Reference

**Source:** Batch 4.5.

**Method:** SQL attendance overlap calculations.

Observed output:

```json
{
    "database_time": "2026-12-06 19:08:34",
    "expected_hours": [
        {
            "staff_id": 1,
            "total_records": 4,
            "open_shifts": "1",
            "expected_today_hours": "19.14",
            "expected_week_hours": "124.14"
        },
        {
            "staff_id": 2,
            "total_records": 1,
            "open_shifts": "0",
            "expected_today_hours": "0.00",
            "expected_week_hours": "8.00"
        }
    ]
}
```

#### Reference Calculation

Today's attendance hours were calculated using the overlap between each attendance record and the period from the beginning of the current day until the current time.

Weekly attendance hours were calculated using the overlap between each attendance record and the period from Monday midnight until the current time.

Open attendance records used the current time as their provisional end timestamp.

Negative overlap durations were restricted to zero.

---

### SE-04 — PHP-to-Database Hours Comparison

**Source:** Batch 4.6.

**Function:** getStaffHoursSummary().

Observed output:

```json
[
    {
        "staff_id": 1,
        "expected_today": 19.15,
        "actual_today": 19.15,
        "today_difference": 0,
        "expected_week": 124.15,
        "actual_week": 124.15,
        "week_difference": 0
    },
    {
        "staff_id": 2,
        "expected_today": 0,
        "actual_today": 0,
        "today_difference": 0,
        "expected_week": 8,
        "actual_week": 8,
        "week_difference": 0
    }
]
```

#### Result

Four supporting comparisons matched.

No calculation differences were observed.

#### Limitation

The SQL and PHP calculations capture their current timestamps separately.

A small rounding difference could occur if execution crosses a rounding boundary.

No such difference occurred in the observed execution.

---

### SE-05 — Database-to-Dashboard Status Comparison

**Source:** Batch 4.7.

**Function:** getStaffCurrentStatus().

Observed output:

```json
[
    {
        "staff_id": 1,
        "latest_clock_in": "2026-12-02 08:00:00",
        "latest_clock_out": null,
        "expected_status": "IN",
        "actual_status": "IN",
        "match": true
    },
    {
        "staff_id": 2,
        "latest_clock_in": "2026-12-01 08:00:00",
        "latest_clock_out": "2026-12-01 16:00:00",
        "expected_status": "OUT",
        "actual_status": "OUT",
        "match": true
    }
]
```

#### Result

Two supporting comparisons matched.

The dashboard status helper accurately interpreted the latest attendance records for both employees.

---

### SE-06 — Recent Attendance Record Comparison

**Source:** Batch 4.8.

**Function:** getRecentAttendanceRecords().

Observed output:

```json
[
    {
        "staff_id": 1,
        "expected_record_ids": [4, 3, 2, 1],
        "actual_record_ids": [4, 3, 2, 1],
        "expected_count": 4,
        "actual_count": 4,
        "records_match": true
    },
    {
        "staff_id": 2,
        "expected_record_ids": [5],
        "actual_record_ids": [5],
        "expected_count": 1,
        "actual_count": 1,
        "records_match": true
    }
]
```

#### Result

Two supporting comparisons matched.

Record identifiers, ordering and counts were consistent with the reference query.

The JSON array formatting above has been compacted for readability without changing the observed values.

---

### SE-07 — Dashboard-to-Shared Status Comparison

**Source:** Batch 4.11.

**Functions:**

- getStaffCurrentStatus().
- AttendanceModel::getActiveSession().

Observed output:

```json
[
    {
        "staff_id": 1,
        "dashboard_status": "IN",
        "shared_status": "IN",
        "match": true
    },
    {
        "staff_id": 2,
        "dashboard_status": "OUT",
        "shared_status": "OUT",
        "match": true
    }
]
```

#### Result

Two supporting comparisons matched.

Both backend status determination functions agreed for the existing attendance records.

---

### SE-08 — Static Implementation Evidence

**Sources:** Batches 4.4, 4.9, 4.10 and 4.12.

Relevant implementation inspection commands:

```bash
git --no-pager show HEAD:backend/includes/dashboard-queries.php

git --no-pager show HEAD:backend/controllers/clock-in-status.php

git --no-pager grep -n -A 35 'function getActiveSession' HEAD -- backend/models/AttendanceModel.php

git --no-pager show HEAD:backend/api/employee/dashboard.php | sed -n '140,300p'

git --no-pager show HEAD:backend/api/employee/dashboard.php | sed -n '60,144p'

git --no-pager grep -nE 'weekDaysPresent|weekWorkingDays|weekAttendanceRate|week_days_present|week_working_days|week_attendance_rate' HEAD -- frontend/assets/js/pages/employee-dashboard.js
```

#### Static Evidence Summary

| Implementation | Established Behaviour |
|---|---|
| Hours summary | Caps attendance duration at the current time |
| Weekly chart | Splits attendance duration across daily buckets |
| Weekly chart | Does not explicitly cap completed future clock-outs at the current time |
| Dashboard status | Uses the latest attendance record |
| Shared status | Searches for an open attendance record |
| Recent records | Filters by employee and limits results to ten |
| Recent records | Orders by clock-in timestamp descending |
| Final dashboard response | Omits three weekly attendance fields referenced by the frontend |
| Final dashboard response | Returns null hours for open recent attendance records |

Static evidence establishes implementation behaviour and potential inconsistencies.

It does not independently establish runtime failures.

---

## 14. Acceptance Criteria Traceability

### AC-02 — Attendance Hours Accuracy

| Test Case | Supporting Evidence | Final Status |
|---|---|---|
| TC-01 | Today's SQL and PHP totals matched | Blocked |
| TC-02 | Weekly SQL and PHP totals matched | Blocked |
| TC-03 | Open-shift elapsed duration and aggregate calculation verified | Blocked |
| TC-04 | Current-day allocation supported by existing multi-day shift | Blocked |
| TC-05 | Static overnight allocation logic reviewed | Blocked |
| TC-06 | Current-week SQL and PHP totals matched | Blocked |
| TC-10 | Weekly chart implementation reviewed | Blocked |

**Backend acceptance criterion status:** Blocked.

The calculation functions produced consistent results for the existing dataset.

The authenticated dashboard response, required boundary scenarios and approved attendance business rules remain outstanding.

### AC-04 — Immediate Attendance Updates

| Test Case | Supporting Evidence | Final Status |
|---|---|---|
| TC-07 | Existing open attendance state verified | Blocked |
| TC-08 | Existing completed attendance state verified | Blocked |
| TC-09 | Existing dataset inspected; historical database finding reviewed | Blocked |
| TC-12 | Dashboard and shared status functions matched | Blocked |

**Backend acceptance criterion status:** Blocked.

Successful attendance operations and their resulting dashboard state transitions were not executed.

Automatic frontend refresh behaviour was not assessed.

### Supporting Requirement — Recent Attendance Records

| Test Case | Supporting Evidence | Final Status |
|---|---|---|
| TC-11 | Record identifiers, ordering and counts matched | Blocked |

The existing dataset supports basic record retrieval verification.

The ten-record boundary and authenticated response remain outstanding.

---

## 15. Outstanding Requirements

### 15.1 Authentication and Environment Dependencies

| Requirement | Status |
|---|---|
| Obtain working Staff test credentials | Outstanding |
| Confirm supported Staff login procedure | Outstanding |
| Verify normal authenticated dashboard access | Outstanding |
| Confirm valid QR token and supported attendance procedure | Outstanding |
| Verify successful clock-in operation | Outstanding |
| Verify successful clock-out operation | Outstanding |

### 15.2 Attendance Business Rules

The client or Product Owner must confirm:

1. Whether open shifts accumulate attendance hours continuously.
2. Whether forgotten clock-outs require automatic closure or manual correction.
3. Whether multi-day open attendance records are permitted.
4. Whether overnight attendance hours must be split across calendar days.
5. Whether the attendance week begins on Monday.
6. Whether weekends contribute to attendance totals.
7. Whether overlapping attendance records are permitted.
8. Whether future attendance timestamps must be rejected.
9. What rounding tolerance is acceptable between daily chart values and weekly totals.

### 15.3 API Contract Requirements

Confirm:

- Whether week_days_present is required.
- Whether week_working_days is required.
- Whether week_attendance_rate is required.
- Whether open recent attendance records should return null hours.
- Whether the dashboard and shared status components must use identical attendance status rules.

### 15.4 Outstanding Runtime Scenarios

The following require further verification:

- Authenticated dashboard hours against database records.
- Open-shift behaviour under approved business rules.
- Midnight boundary execution.
- Completed overnight attendance.
- Attendance records crossing a weekly boundary.
- Successful clock-in state propagation.
- Successful clock-out state propagation.
- Duplicate open-shift prevention.
- Actual weekly chart response consistency.
- Ten-record response limit.
- Identical timestamp ordering.
- Authenticated dashboard and shared status endpoint consistency.

### 15.5 Retest Conditions

Retesting should occur after:

- Working Staff authentication becomes available.
- Required attendance operation prerequisites are available.
- Relevant attendance business rules are confirmed.
- The intended API contract is agreed.
- Suitable test data or explicitly approved fixtures are available.
- Relevant fixes are integrated through the approved team workflow.

Existing successful supporting checks should be reused where appropriate.

Only affected calculations and outstanding integration scenarios should be repeated unless a broader regression assessment is justified.

---

## 16. Test Metrics

### 16.1 Formal ST-03 Integration Test Results

| Metric | Count |
|---|---:|
| Total formal test cases | 12 |
| Pass | 0 |
| Fail | 0 |
| Blocked | 12 |
| Not Run | 0 |
| Assessed | 12 |
| Definitive results | 0 |

### 16.2 Formal ST-03 Rates

| Metric | Calculation | Result |
|---|---|---|
| Assessment coverage | (Pass + Fail + Blocked) / Total | 100.00% |
| Definitive execution coverage | (Pass + Fail) / Total | 0.00% |
| Pass rate across planned cases | Pass / Total | 0.00% |
| Blocked rate | Blocked / Total | 100.00% |
| Pass rate among definitive results | Pass / (Pass + Fail) | N/A |

The pass rate among definitive results is not applicable because no formal test case reached a definitive Pass or Fail result.

A zero formal pass rate must not be interpreted as a 100% failure rate.

### 16.3 Supporting Runtime Comparisons

| Supporting Assessment | Comparisons | Matched | Mismatched |
|---|---:|---:|---:|
| Today's attendance hours | 2 | 2 | 0 |
| Weekly attendance hours | 2 | 2 | 0 |
| Attendance status against database | 2 | 2 | 0 |
| Recent attendance records | 2 | 2 | 0 |
| Shared attendance status | 2 | 2 | 0 |
| Total | 10 | 10 | 0 |

Supporting comparison agreement rate:

10 / 10 = 100.00%.

These comparisons use the same existing dataset and related backend functions.

They must not be interpreted as ten independent end-to-end integration test cases.

They are excluded from the formal integration test metrics.

### 16.4 Findings and Bug Metrics

| Metric | Count |
|---|---:|
| Documented ST-03 findings | 7 |
| New confirmed bugs | 0 |
| Existing bugs closed | 0 |

The seven findings include database observations, calculation results, static discrepancies and potential inconsistency risks.

They are not seven confirmed defects.

### 16.5 Cumulative S2-24 Formal Test Metrics

The following represents the assessment checkpoint after ST-03.

| Metric | Count |
|---|---:|
| Total planned backend integration test cases | 26 |
| Pass | 1 |
| Fail | 0 |
| Blocked | 16 |
| Not Run | 9 |
| Assessed | 17 |
| Definitive results | 1 |

| Metric | Result |
|---|---:|
| Assessment coverage | 65.38% |
| Definitive execution coverage | 3.85% |
| Pass rate across planned cases | 3.85% |
| Blocked rate | 61.54% |
| Not Run rate | 34.62% |
| Pass rate among definitive results | 100.00% |

The definitive pass rate is based on one formal test case only.

It must not be interpreted as evidence that the integrated dashboard has achieved complete functional correctness.

ST-01 test planning completion is not counted as an additional integration test pass.

---

## 17. Overall Assessment

### Verified Supporting Behaviour

The available runtime evidence establishes that:

- Today's attendance calculations match the SQL reference for both employees.
- Weekly attendance calculations match the SQL reference for both employees.
- Dashboard attendance status matches the latest database records.
- Recent attendance record identifiers and ordering match the reference query.
- Dashboard and shared attendance status functions agree for the existing dataset.

All ten supporting runtime comparisons matched.

### Outstanding Integration Verification

The following remain unverified:

- Normal authenticated dashboard access.
- Authenticated attendance hours accuracy.
- Approved open-shift behaviour.
- Complete midnight and overnight boundary behaviour.
- Complete weekly boundary behaviour.
- Successful clock-in and clock-out state propagation.
- Duplicate open-shift prevention.
- Actual weekly chart response consistency.
- Ten-record response limit.
- Authenticated shared attendance status consistency.

### Risk Assessment

The most significant outstanding concerns are:

- Continuous accumulation of attendance hours for forgotten clock-outs.
- Unconfirmed multi-day attendance business rules.
- Missing weekly attendance response fields.
- Different attendance status determination approaches.
- Potential weekly chart and summary inconsistencies.
- Unavailable normal Staff authentication.

These concerns require clarification or additional verification.

They must not be represented as newly confirmed runtime defects without sufficient evidence.

### Final Subtask Status

**Blocked**

### QA Sign-Off

**Withheld**

The available supporting evidence is favourable for the underlying attendance calculation functions.

However, complete backend integration correctness has not been established.

AC-02 and the backend portion of AC-04 remain Blocked.

The ST-03 assessment is complete for the currently available environment, dataset and prerequisites.

This does not constitute successful completion of all required integration testing.

---

## 18. Notes

### Documentation and Evidence Integrity

This report preserves the distinction between:

- Formal integration test results.
- Supporting runtime comparisons.
- Confirmed database observations.
- Confirmed calculation results.
- Static implementation discrepancies.
- Hypothetical inconsistency scenarios.
- Unverified business-rule implications.

No supporting comparison has been counted as a formal integration pass.

No previously documented defect has been closed.

No new formal bug has been registered.

### Testing Limitations

- Normal Staff authentication remained unavailable.
- The cause of the authentication failure was not established.
- The existing dataset contained only five attendance records.
- No completed overnight attendance record was available.
- No ten-record boundary scenario was available.
- No controlled midnight or weekly rollover execution was performed.
- No successful attendance state transition was executed.
- No authenticated weekly chart response was obtained.
- Attendance business rules remain unconfirmed.
- No frontend execution was performed.
- No production environment was tested.

### Database Integrity

All ST-03 database operations were read-only.

No attendance records were created, modified or deleted.

No database fixtures were introduced.

No database cleanup or rollback was required for the executed read-only checks.

### Repository Integrity

No application code was modified during ST-03.

No other team's branch was pulled or integrated.

Testing used the existing QA3 baseline.

The report is intended to be committed as a documentation-only change.

### Related Documentation

- QA/sprint-02/S2-24/st-01-write-test-cases.md
- QA/sprint-02/S2-24/st-02-test-data-privacy.md
- QA/sprint-02/S2-03/
- QA/sprint-02/S2-22/

### Next Steps

Proceed with ST-04 backend verification of corrected attendance records.

Retain the ST-03 findings for the consolidated S2-24 QA summary and developer handover.

Reassess blocked ST-03 cases when the required authentication, attendance operation, test data and business-rule prerequisites become available.

---

**End of ST-03 QA Report**

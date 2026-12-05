# S2-22 — Employee Dashboard Endpoints: Consolidated QA Summary

## 1. Information

| Property | Details |
|---|---|
| Project | Digital Attendance Tracking System |
| Organisation | Life Choices Academy |
| Team | Team 3 |
| Sprint | Sprint 2 |
| Ticket | S2-22 — Employee dashboard endpoints |
| QA | Aviv Arendse |
| Assessment date | 2026-12-05 |
| Project deadline | 2026-12-04 |
| QA branch | QA3 |
| Repository | Digital-attendance-tracking-system-php |
| Backend | PHP |
| Database | MySQL |
| Assessment completion | 8 of 8 subtasks |
| Final ticket status | Fail |
| QA sign-off | Withheld |

## 2. Executive Summary

All eight identifiable S2-22 subtasks have been assessed within
the agreed QA scope.

Testing included source-code inspection, HTTP endpoint testing,
database query verification, session validation, employee data
isolation, controlled database fixtures, boundary-value testing,
documentation review and defect retesting.

A total of 73 formal test cases were assessed:

- 54 passed.
- 6 failed.
- 13 blocked.

Four confirmed bugs were documented. All four remain open.

The original database failure response defect was corrected
and its correction verified. However, authenticated regression
remains outstanding, preventing bug closure.

The endpoint demonstrates working core attendance functionality
under the tested conditions. However, session validation defects,
documentation discrepancies, unresolved attendance business rules
and outstanding regression prevent final QA approval.

## 3. Testing Scope

### In Scope

- Employee dashboard HTTP endpoint.
- PHP session enforcement.
- Employee-specific data isolation.
- Current IN/OUT status.
- Today's and weekly attendance hours.
- Recent attendance records.
- Midnight rollover and open attendance entries.
- Corrected attendance flags.
- JSON response formatting.
- API documentation accuracy.
- Developer security test coverage.
- Relevant defect verification and regression.

### Outside Final Sign-off Scope

- Complete employee dashboard frontend testing.
- Full end-to-end integration testing.
- Production deployment verification.
- Performance and load testing.
- Comprehensive security penetration testing.
- Full authentication system testing.

Frontend and integration verification are addressed through
related tickets S2-23 and S2-24.

## 4. Testing Environment

| Component | Environment |
|---|---|
| Operating system | Windows |
| Terminal | Git Bash |
| PHP | 8.6.0 |
| Database | MySQL 8.0.46 |
| Database name | attendance_db |
| Local database port | 3307 |
| Local HTTP port | 8080 |
| Timezone | Africa/Johannesburg (SAST) |
| QA branch | QA3 |

Local dashboard endpoint:

`http://127.0.0.1:8080/backend/api/employee/dashboard.php`

Testing was performed across multiple implementation baselines.
Individual subtask and bug reports identify their relevant
testing baselines and evidence.

## 5. Subtask Results

| Subtask | Description | Total | Pass | Fail | Blocked | Status |
|---|---|---:|---:|---:|---:|---|
| ST-01 | Create base endpoint | 5 | 2 | 0 | 3 | Blocked |
| ST-02 | Implement session check | 14 | 8 | 4 | 2 | Fail |
| ST-03 | Write today and weekly hours query | 12 | 11 | 0 | 1 | Blocked |
| ST-04 | Write recent records query | 11 | 11 | 0 | 0 | Pass |
| ST-05 | Handle midnight rollover and open entries | 12 | 6 | 0 | 6 | Blocked |
| ST-06 | Add corrected flags | 4 | 4 | 0 | 0 | Pass |
| ST-07 | Format and document JSON | 5 | 2 | 2 | 1 | Fail |
| ST-08 | Write security test | 10 | 10 | 0 | 0 | Pass |
| Total | | 73 | 54 | 6 | 13 | Fail |

The table uses the latest documented assessment for each
subtask, including the updated ST-01 regression status.

Historical results remain preserved in the individual reports.

## 6. Consolidated Test Metrics

| Metric | Result |
|---|---:|
| Subtasks assessed | 8/8 |
| Subtask assessment completion | 100% |
| Subtasks passed | 3 |
| Subtasks failed | 2 |
| Subtasks blocked | 3 |
| Formal test cases | 73 |
| Passed | 54 |
| Failed | 6 |
| Blocked | 13 |
| Not Run | 0 |
| Definitively assessed cases | 60 |
| Definitive assessment rate | 82.19% |
| Pass rate among definitive assessments | 90.00% |
| Overall test pass rate | 73.97% |

### Metric Definitions

- Definitive assessment rate: (54 + 6) / 73.
- Pass rate among definitive assessments: 54 / 60.
- Overall test pass rate: 54 / 73.

### Interpretation

These metrics include historical runtime evidence, static
assessments and shared evidence between related subtasks.

They do not represent 73 independent runtime executions or
a single regression run against the final implementation.

Assessment completion does not mean that all requirements
have passed or that the feature is ready for deployment.

## 7. Confirmed Bug Register

| Bug ID | Description | Severity | Status |
|---|---|---|---|
| BUG-S2-22-01 | Incorrect database failure response | Medium | Open |
| BUG-S2-22-02 | Invalid numeric session IDs return HTTP 500 instead of 401 | Medium | Open |
| BUG-S2-22-03 | Incomplete session validation | High | Open |
| BUG-S2-22-04 | Outdated and incomplete API documentation | Low | Open |

### BUG-S2-22-01 — Incorrect Database Failure Response

The original endpoint returned plain-text error content despite
declaring a JSON Content-Type during a database connection failure.

The developer corrected the database error handling.

The controlled database connection failure scenario was reproduced
against the corrected implementation. The original defect did
not recur.

The corrected endpoint returned HTTP 500 with a generic JSON
error response.

Normal authenticated regression remains outstanding.

Original defect correction: Verified.

Current bug status: Open.

### BUG-S2-22-02 — Invalid Numeric Session IDs

Controlled sessions containing zero or negative staff IDs
returned HTTP 500 rather than the expected HTTP 401.

Invalid session identities should be rejected before attendance
query execution.

Current bug status: Open.

### BUG-S2-22-03 — Incomplete Session Validation

Controlled sessions with missing role information or a
nonexistent staff account were accepted by the endpoint.

The observed behaviour demonstrates incomplete session
validation under the tested conditions.

No external exploitation or unauthorised session creation
has been demonstrated.

Inactive-account and session-expiry behaviour remain
unverified.

Current bug status: Open.

### BUG-S2-22-04 — API Documentation Discrepancies

The API documentation contains:

- Outdated endpoint references.
- Obsolete stub instructions.
- Nine undocumented response field paths.
- An incorrect documented HTTP 500 error message.
- Outdated security testing documentation.

No actual frontend malfunction resulting from these
documentation defects has been demonstrated.

Current bug status: Open.

## 8. Bug Metrics

| Metric | Count |
|---|---:|
| Confirmed bugs | 4 |
| Critical | 0 |
| High | 1 |
| Medium | 2 |
| Low | 1 |
| Open | 4 |
| Closed | 0 |
| Original defect corrections verified | 1 |

Verification of a correction does not constitute bug closure
when required regression testing remains outstanding.

## 9. Acceptance Criteria Assessment

| Requirement | Assessment | Explanation |
|---|---|---|
| Employee data restricted to the session-derived identity | Pass — scoped | Tested employee data isolation passed |
| Endpoint returns status, today/week hours and recent records | Blocked | Core behaviour verified historically; final authenticated regression and calculation policy confirmation outstanding |
| Shared forgotten clock-out and midnight rollover rules | Blocked | Mathematical behaviour tested; approved business rules unavailable |
| Corrected attendance flag | Pass — scoped | Corrected and uncorrected record representation verified |
| JSON response contract documented and shared | Fail | Documentation discrepancies confirmed; frontend agreement unverified |
| Invalid or expired sessions return HTTP 401 JSON | Fail | Invalid session cases failed; expiry remains unverified |

The acceptance criteria assessment distinguishes tested
behaviour from complete requirement satisfaction.

## 10. Key Verified Behaviour

Within the tested conditions, QA obtained evidence supporting:

- Employee-specific attendance record isolation.
- Session-derived employee identification.
- Rejection of requests without a valid session identifier.
- GET-only endpoint behaviour.
- Historical successful employee dashboard responses.
- Today and weekly hours calculations for tested scenarios.
- Exclusion of future attendance time in tested summary queries.
- Recent attendance record ordering.
- Maximum of ten recent records at query level.
- Corrected attendance flag representation.
- Mathematical splitting of attendance across midnight.
- Mathematical splitting across weekly boundaries.
- Corrected JSON database failure response.

These results remain subject to the limitations documented
in the corresponding subtask reports.

## 11. Outstanding Requirements and Findings

### 11.1 Attendance Business Rules

Confirmation is required for:

- Forgotten clock-out handling.
- Open attendance continuing across multiple days.
- Inclusion of running hours in daily and weekly totals.
- Midnight rollover policy.
- Week start day.
- Overlapping attendance entries.
- Late attendance threshold.

The implementation currently uses Monday as the week start
and 08:00:00 as the late attendance cutoff.

These implementation choices are not treated as approved
business requirements without stakeholder confirmation.

### 11.2 Authentication and Session Validation

Outstanding verification includes:

- Normal authenticated login and dashboard regression.
- Inactive staff account rejection.
- Session expiry enforcement.
- Appropriate rejection of malformed session identities.
- Account existence and role validation.
- Consistency with shared authentication and role guards.

Normal login attempts using the available test credentials
were unsuccessful. The cause has not been established.

### 11.3 Chart Calculation Consistency

Source inspection identified a potential inconsistency between
weekly chart calculations and attendance summary calculations.

The chart does not explicitly cap completed future clock-out
timestamps at the current time, unlike the summary query.

This could cause inconsistent attendance totals under
certain data conditions.

No corresponding HTTP-level failure has been demonstrated.

### 11.4 API Contract and Documentation

Outstanding work includes:

- Correcting the documented endpoint.
- Documenting all implemented response fields.
- Updating error response examples.
- Removing obsolete stub instructions.
- Updating security testing documentation.
- Confirming frontend agreement with the updated contract.
- Independently parsing and validating fresh JSON responses.

### 11.5 Additional Technical Findings

The following require further investigation or clarification:

- Consistency between employee and shared IN/OUT status logic.
- Potential UTC/SAST inconsistencies across attendance features.
- Handling of JSON serialization failures.
- Deterministic ordering when attendance timestamps are identical.
- Automated HTTP-level JSON contract coverage.

These are not counted as additional confirmed bugs.

## 12. Controlled Database Testing

Controlled transaction-based fixtures were used for:

- ST-03 — Hours calculations.
- ST-04 — Recent attendance record limits.
- ST-05 — Midnight rollover and open attendance entries.

The temporary attendance records were rolled back.

Independent post-test checks confirmed restoration of the
original attendance records and absence of the temporary
fixture records.

The attendance AUTO_INCREMENT counter advanced as an expected
side effect of the temporary inserts.

Complete restoration of every database table was not independently
verified. Trigger absence was also not conclusively established.

Detailed fixture evidence and restoration checks are retained
in the relevant subtask reports.

## 13. Related Ticket Dependencies

| Ticket | Dependency |
|---|---|
| S2-03 | MySQL database and attendance tables |
| S2-05 | Session management |
| S2-06 | Role-based access control |
| S2-08 | Clock-in functionality |
| S2-09 | Clock-out functionality |
| S2-12B | Shared live IN/OUT status |
| S2-20b | Attendance correction audit information |
| S2-23 | Employee dashboard frontend |
| S2-24 | Employee dashboard integration testing |
| S2-31 | Bug fixes |
| S2-32 | Deployment |

The S2-22 assessment does not establish that these related
tickets have independently passed QA.

## 14. Recommended Remediation Order

| Priority | Action |
|---|---|
| 1 | Resolve incomplete session validation under BUG-S2-22-03 |
| 2 | Correct invalid numeric session handling under BUG-S2-22-02 |
| 3 | Obtain working Staff test accounts and confirm session behaviour |
| 4 | Confirm attendance calculation and forgotten clock-out rules |
| 5 | Perform authenticated regression and complete BUG-S2-22-01 retesting |
| 6 | Correct API documentation under BUG-S2-22-04 |
| 7 | Confirm frontend agreement with the updated API contract |
| 8 | Investigate chart consistency and remaining technical findings |
| 9 | Complete employee dashboard integration and deployment verification |

This is a proposed QA remediation order, not an approved
developer task assignment.

## 15. Documentation Index

### Subtask Reports

| Subtask | Report |
|---|---|
| ST-01 | [Create base endpoint](st-01-create-base-endpoint.md) |
| ST-02 | [Implement session check](st-02-implement-session-check.md) |
| ST-03 | [Today and weekly hours query](st-03-write-today-weekly-hours-query.md) |
| ST-04 | [Recent records query](st-04-write-recent-records-query.md) |
| ST-05 | [Midnight rollover and open entries](st-05-handle-midnight-rollover-open-entries.md) |
| ST-06 | [Corrected flags](st-06-add-corrected-flags.md) |
| ST-07 | [JSON format and documentation](st-07-format-document-json.md) |
| ST-08 | [Security testing](st-08-write-security-test.md) |

### Bug Reports

| Bug | Report |
|---|---|
| BUG-S2-22-01 | [Database failure response](bugs/BUG-S2-22-01.md) |
| BUG-S2-22-02 | [Invalid numeric session IDs](bugs/BUG-S2-22-02.md) |
| BUG-S2-22-03 | [Incomplete session validation](bugs/BUG-S2-22-03.md) |
| BUG-S2-22-04 | [API documentation discrepancies](bugs/BUG-S2-22-04.md) |

All eight subtask reports and four bug reports were published
and remotely verified on QA3 before this summary was created.

## 16. Definition of Done Assessment

| Requirement | Status |
|---|---|
| Core endpoint implementation exists | Verified |
| All identifiable subtasks assessed | Complete |
| QA documentation published | Complete for individual reports |
| Employee data isolation tested | Pass — scoped |
| API contract accurate and agreed | Not satisfied |
| All acceptance criteria satisfied | Not satisfied |
| All confirmed bugs resolved and closed | Not satisfied |
| Full authenticated regression | Outstanding |
| Final implementation review and merge approval | Not independently verified |
| xneelo deployment verification | Not verified |
| Final QA sign-off | Withheld |

## 17. Assessment Limitations

- Testing occurred across multiple implementation baselines.
- Some formal test cases reuse historical or shared evidence.
- Controlled sessions do not establish successful normal login.
- Independent JSON parser validation remains outstanding.
- ST-07 was reduced from 16 proposed cases to five consolidated
  assessments due to time constraints.
- Full frontend and end-to-end integration testing were not
  completed within this ticket assessment.
- Production behaviour has not been verified.
- Business rule confirmation remains outstanding.
- Some historical evidence excerpts in individual reports
  are reconstructed or formatted summaries rather than
  independently verified verbatim terminal transcripts.
- Full byte-for-byte content review of every committed report
  was not independently performed.

The assessment does not claim complete functional, security
or production readiness.

## 18. Final QA Assessment

All eight S2-22 subtasks have been assessed within the agreed
scope, with supporting documentation and confirmed defects
recorded on the QA branch.

The employee dashboard backend demonstrates working core
functionality under the tested conditions.

However, confirmed session validation defects, inaccurate API
documentation, unresolved attendance business rules and
outstanding authenticated regression prevent final approval.

The original database failure response correction has been
verified, but the associated bug remains open pending regression.

### Final Ticket Status: Fail

### QA Sign-off: Withheld

### Assessment Activity: Complete Within Agreed Scope

Further developer remediation, stakeholder clarification
and QA retesting are required before final sign-off.

## 19. Notes

Only QA may close confirmed bugs after appropriate verification.

Historical failures must remain documented even after
successful corrections.

Blocked requirements must not be converted into passes
without supporting evidence.

This summary consolidates existing QA evidence and does not
introduce additional runtime test results.
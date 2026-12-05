# S2-23 – Handle Post-Clock Update

## Information
- **Ticket ID:** S2-23
- **Subtask:** Handle Post-Clock Update
- **Assigned Developer:** Imaan Abrahams
- **Tester:** Michaela Maart
- **Testing Date:** 5 December 2026
- **QA Status:** Partially Tested – Successful Clock Update Requires Further Testing

## Objective
To verify that the employee dashboard updates automatically after a clock-in or clock-out action, displaying the latest attendance status, clock times and working hours.

## Acceptance Criteria
- [x] Failed check-in displays an error message.
- [x] Error feedback is displayed underneath the Confirm Check-in button.
- [x] Attendance information remains unchanged after an unsuccessful check-in.
- [x] Dashboard Last Updated timestamp changes automatically.
- [ ] Successful clock-in updates the dashboard automatically.
- [ ] Successful clock-out updates the dashboard automatically.
- [ ] Updated attendance status and working hours are displayed correctly after a successful clock action.

## Test Cases

### TC-01: Invalid QR Token
**Steps:**
1. Navigate to the current QR Check-in page.
2. Open Manual Entry.
3. Enter an invalid QR token (`TEST12345`).
4. Click Confirm Check-in.

**Expected Result:**
The application should reject the invalid token and display an appropriate error message.

**Actual Result:**
The application displayed "Check-in failed" directly underneath the Confirm Check-in button.

**Status:** Pass

### TC-02: Attendance Status After Failed Check-in
**Steps:**
1. Submit an invalid QR token.
2. Navigate back to the employee dashboard.
3. Check the Current Status.

**Expected Result:**
The employee's attendance status should remain unchanged because the check-in was unsuccessful.

**Actual Result:**
Current Status remained IN.

**Status:** Pass

### TC-03: Clock-in Time After Failed Check-in
**Steps:**
1. Submit an invalid QR token.
2. Return to the employee dashboard.
3. Check the Clocked In At information.

**Expected Result:**
The original clock-in time should remain unchanged.

**Actual Result:**
Clocked In At remained 08:00 AM.

**Status:** Pass

### TC-04: Hours Today After Failed Check-in
**Steps:**
1. Submit an invalid QR token.
2. Return to the employee dashboard.
3. Check the Hours Today value.

**Expected Result:**
The hours worked should remain unchanged because no successful attendance action occurred.

**Actual Result:**
Hours Today remained unchanged.

**Status:** Pass

### TC-05: Automatic Last Updated Timestamp
**Steps:**
1. Submit an invalid QR token.
2. Return to the employee dashboard.
3. Observe the Last Updated timestamp without manually refreshing the page.

**Expected Result:**
The dashboard should display its latest update timestamp.

**Actual Result:**
The Last Updated timestamp changed automatically without manually refreshing the page.

**Status:** Pass

### TC-06: Successful Clock-in / Clock-out Update
**Steps:**
1. Perform a successful clock-in or clock-out using a valid test QR token.
2. Return to the employee dashboard.
3. Observe the attendance status, clock times and working hours.

**Expected Result:**
The dashboard should automatically display the updated attendance information without requiring a manual page refresh.

**Actual Result:**
Could not be tested because a valid test QR token was not available.

**Status:** Blocked

## Testing Environment
- **Operating System:** Windows
- **Browser:** Google Chrome
- **Application:** Local development environment
- **Application URL:** http://localhost:8000
- **Git Branch:** QA3-b

## Testing Notes
- Testing was limited to the frontend QA scope.
- An invalid QR token was used to avoid changing an actual attendance record.
- The current QR Check-in page is expected to be removed because QR scanning should not be handled through a separate page.
- The invalid-token test results document the behaviour of the current implementation, not necessarily the final QR scanning interface.
- The application displayed an inline error message after the invalid token was submitted.
- The employee's attendance status, clock-in time and hours worked remained unchanged.
- The Last Updated timestamp changed automatically after the failed check-in attempt.
- Successful clock-in and clock-out updates could not be verified because a valid test QR token was unavailable.
- The post-clock update functionality should be retested once QR scanning has been integrated into its intended location.

## Overall Result
**Partially Tested – Successful Clock Update Requires Further Testing.**

The current implementation correctly displayed an error after an unsuccessful check-in attempt, and the employee's attendance information remained unchanged. The dashboard's Last Updated timestamp also changed automatically.

However, successful clock-in and clock-out updates could not be verified. Further testing is required once the QR scanning functionality has been moved to its intended location and a valid test QR token is available.
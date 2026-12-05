# S2-23 – Build Status Badge Component

## Information
- **Ticket ID:** S2-23
- **Subtask:** Build Status Badge Component
- **Assigned Developer:** Phelisa Fani 
- **Tester:** Michaela Maart
- **Testing Date:** 5 December 2026
- **QA Status:** Passed

## Objective
To verify that the attendance status badge displays the correct employee status, uses the appropriate colours and remains visible and readable across different screen sizes.

## Acceptance Criteria
- [x] IN status displays correctly.
- [x] IN status uses a green badge.
- [x] OUT status displays correctly.
- [x] OUT status uses a grey badge.
- [x] Status text is clearly readable.
- [x] Badges have rounded corners.
- [x] Badges display correctly on mobile screens.
- [x] Badges display correctly on tablet screens.
- [x] Badges display correctly on desktop screens.
- [x] Badge displays the status returned by the API.

## Test Cases

### TC-01: Verify IN Status Badge
**Steps:**
1. Log in using a test employee account with an IN attendance status.
2. Open the employee dashboard.
3. Locate the Current Status section.

**Expected Result:**
The employee's current attendance status should display as IN inside a green badge.

**Actual Result:**
The IN status appeared inside a green rectangular badge.

**Status:** Pass

### TC-02: Verify IN Badge Appearance
**Steps:**
1. Observe the green IN badge.
2. Check the text readability and badge shape.

**Expected Result:**
The badge should have readable text and rounded corners.

**Actual Result:**
The IN text was clearly readable, and the badge had rounded corners.

**Status:** Pass

### TC-03: Verify Mobile Responsiveness
**Steps:**
1. Open Chrome DevTools.
2. Enable the device toolbar.
3. Set the screen size to 390 × 844.
4. Observe the IN status badge.

**Expected Result:**
The badge should remain visible and properly positioned on mobile screens.

**Actual Result:**
The green IN badge displayed correctly on the mobile screen.

**Status:** Pass

### TC-04: Verify Tablet Responsiveness
**Steps:**
1. Set the responsive screen size to 768 × 1024.
2. Observe the IN status badge.

**Expected Result:**
The badge should remain visible without overlapping or being cut off.

**Actual Result:**
The badge displayed correctly on the tablet screen.

**Status:** Pass

### TC-05: Verify Desktop Appearance
**Steps:**
1. Return to the normal desktop view.
2. Observe the IN status badge.

**Expected Result:**
The badge should display correctly on desktop screens.

**Actual Result:**
The badge displayed correctly on desktop.

**Status:** Pass

### TC-06: Verify API Status Matching
**Steps:**
1. Check the attendance status returned by the dashboard API.
2. Compare it with the status displayed on the dashboard.

**Expected Result:**
The badge should display the same attendance status returned by the API.

**Actual Result:**
The API returned IN, and the dashboard displayed a green IN badge.

**Status:** Pass

### TC-07: Verify OUT Status Badge
**Steps:**
1. Log out of the current employee account.
2. Log in using a test employee account with an OUT attendance status.
3. Open the employee dashboard.
4. Locate the Current Status section.

**Expected Result:**
The employee's current attendance status should display as OUT inside a grey badge.

**Actual Result:**
The OUT status appeared inside a grey rectangular badge.

**Status:** Pass

### TC-08: Verify OUT Badge Appearance
**Steps:**
1. Observe the grey OUT badge.
2. Check the text readability and badge shape.

**Expected Result:**
The badge should have readable text and rounded corners.

**Actual Result:**
The OUT text was clearly readable, and the badge had rounded corners.

**Status:** Pass

## Testing Environment
- **Operating System:** Windows
- **Browser:** Google Chrome
- **Application:** Local development environment
- **Application URL:** http://localhost:8000
- **Git Branch:** QA3-b
- **Testing Tool:** Chrome DevTools – Responsive Design Mode

## Testing Notes
- Two test employee accounts were used to verify both attendance states.
- The IN status displayed as a green badge.
- The OUT status displayed as a grey badge.
- Both badges had readable text and rounded corners.
- The badges remained visible and correctly positioned across mobile, tablet and desktop screen sizes.
- The IN badge matched the status returned by the dashboard API.
- Automatic badge updates immediately after a successful clock-in or clock-out action were not tested.

## Overall Result
**Passed – No visual issues identified during testing.**

Both IN and OUT attendance status badges displayed correctly using their respective colours. The text was readable, the badges had rounded corners, and the IN badge remained responsive across mobile, tablet and desktop screen sizes.

No visual issues were identified during the tests performed.
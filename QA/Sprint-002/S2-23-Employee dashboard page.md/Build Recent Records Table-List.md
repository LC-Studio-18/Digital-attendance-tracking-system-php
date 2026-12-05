# S2-23 – Build Recent Records Table List

## Information
- **Ticket ID:** S2-23
- **Subtask:** Build Recent Records Table List
- **Assigned Developer:** Imaan Abrahams
- **Tester:** Michaela Maart
- **Testing Date:** 5 December 2026
- **QA Status:** Passed

## Objective
To verify that the Recent Attendance Records table displays attendance information correctly, allows users to search for employees, filter records and remains responsive across different screen sizes.

## Acceptance Criteria
- [x] Recent attendance records are displayed in a table.
- [x] Date column displays correctly.
- [x] Clock In column displays correctly.
- [x] Clock Out column displays correctly.
- [x] Hours column displays correctly.
- [x] Status column displays correctly.
- [x] Staff search filters records correctly.
- [x] Department filter works correctly.
- [x] Date-range filter works correctly.
- [x] Clock-in time filter works correctly.
- [x] Clock-out time filter works correctly.
- [x] Filters can be cleared or reset.
- [x] Table displays correctly on mobile.
- [x] Table displays correctly on tablet.
- [x] Table displays correctly on desktop.

## Test Cases

### TC-01: Verify Recent Attendance Records Table
**Steps:**
1. Open the employee dashboard.
2. Scroll down to the Recent Attendance Records section.
3. Observe the attendance table.

**Expected Result:**
The table should display the available attendance records.

**Actual Result:**
The Recent Attendance Records table was visible and displayed dummy attendance records.

**Status:** Pass

### TC-02: Verify Table Columns
**Steps:**
1. Locate the Recent Attendance Records table.
2. Check the column headings.
3. Observe whether the columns display information.

**Expected Result:**
The table should display the following columns:
- Date
- Clock In
- Clock Out
- Hours
- Status

**Actual Result:**
All five columns were visible and displayed information.

**Status:** Pass

### TC-03: Verify Staff Search
**Steps:**
1. Locate the staff search field.
2. Enter an employee name available in the dummy data.
3. Search for Paige Matthews.
4. Observe the filtered results.

**Expected Result:**
The table should display only the attendance records matching the searched employee.

**Actual Result:**
The table successfully filtered and displayed Paige Matthews' attendance records.

**Status:** Pass

### TC-04: Verify Department Filter
**Steps:**
1. Clear the staff search field.
2. Locate the Department filter.
3. Select a department.
4. Observe the displayed records.

**Expected Result:**
The table should display records matching the selected department.

**Actual Result:**
The table filtered the records according to the selected department.

**Status:** Pass

### TC-05: Verify Date-Range Filter
**Steps:**
1. Locate the date-range filter.
2. Select a start date.
3. Select an end date.
4. Apply the filter.
5. Observe the displayed records.

**Expected Result:**
The table should display attendance records within the selected date range.

**Actual Result:**
The table updated and displayed records according to the selected date range.

**Status:** Pass

### TC-06: Verify Clock-in Time Filter
**Steps:**
1. Locate the Clock-in Time filter.
2. Select a different time.
3. Apply the filter if required.
4. Observe the displayed records.

**Expected Result:**
The table should update according to the selected clock-in time.

**Actual Result:**
The table updated when the clock-in time filter was changed.

**Status:** Pass

### TC-07: Verify Clock-out Time Filter
**Steps:**
1. Locate the Clock-out Time filter.
2. Select a different time.
3. Apply the filter if required.
4. Observe the displayed records.

**Expected Result:**
The table should update according to the selected clock-out time.

**Actual Result:**
The table updated when the clock-out time filter was changed.

**Status:** Pass

### TC-08: Verify Clearing and Resetting Filters
**Steps:**
1. Apply the available filters.
2. Clear the staff search.
3. Reset the Department filter to All Departments.
4. Clear the selected date range.
5. Reset the clock-in and clock-out time filters.
6. Observe the table.

**Expected Result:**
The filters should reset, and the table should return to displaying all available attendance records.

**Actual Result:**
The filters were successfully cleared, and all dummy attendance records were displayed again.

**Status:** Pass

### TC-09: Verify Mobile Responsiveness
**Steps:**
1. Open Chrome DevTools.
2. Enable the device toolbar.
3. Set the screen size to 390 × 844.
4. Navigate to the Recent Attendance Records table.

**Expected Result:**
The table should display correctly on mobile without important information being cut off or overlapping.

**Actual Result:**
The table displayed correctly on the mobile screen.

**Status:** Pass

### TC-10: Verify Tablet Responsiveness
**Steps:**
1. Set the responsive screen size to 768 × 1024.
2. Navigate to the Recent Attendance Records table.
3. Observe the columns and filter controls.

**Expected Result:**
The table and its controls should display correctly without overlapping or being cut off.

**Actual Result:**
The table displayed correctly on the tablet screen.

**Status:** Pass

### TC-11: Verify Desktop Responsiveness
**Steps:**
1. Return to the normal desktop view.
2. Navigate to the Recent Attendance Records table.
3. Observe the columns and filter controls.

**Expected Result:**
The table and its filter controls should display correctly on desktop.

**Actual Result:**
All columns and filter controls displayed correctly on desktop.

**Status:** Pass

## Testing Environment
- **Operating System:** Windows
- **Browser:** Google Chrome
- **Application:** Local development environment
- **Application URL:** http://localhost:8000
- **Git Branch:** QA3-b
- **Testing Tool:** Chrome DevTools – Responsive Design Mode

## Testing Notes
- Testing was performed using dummy attendance data.
- No real employee attendance records were used.
- The table displayed all five expected columns.
- Staff search successfully filtered records for Paige Matthews.
- Department, date-range, clock-in time and clock-out time filters all worked during testing.
- Clearing the filters restored the full list of dummy attendance records.
- The table displayed correctly across mobile, tablet and desktop screen sizes.
- No frontend display or filtering issues were identified during testing.

## Overall Result
**Passed – No frontend issues identified during testing.**

The Recent Attendance Records table successfully displayed the available dummy attendance records. All five columns were visible, staff search and filtering functionality worked correctly, and the filters could be cleared to restore the full list.

The table also displayed correctly across mobile, tablet and desktop screen sizes.

All tested acceptance criteria passed.
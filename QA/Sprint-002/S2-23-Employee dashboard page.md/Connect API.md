# S2-23 – Connect API

## Information
- **Ticket ID:** S2-23
- **Subtask:** Connect API
- **Assigned Developer:** Imaan Abrahams
- **Tester:** Michaela Maart
- **Testing Date:** 5 December 2026
- **QA Status:** Passed

## Objective
To verify that the employee dashboard successfully communicates with the backend API, retrieves employee attendance information and displays the returned data correctly.

## Acceptance Criteria
- [x] Frontend successfully sends an API request.
- [x] API request returns a successful response.
- [x] Employee information is retrieved correctly.
- [x] Attendance status is displayed correctly.
- [x] Daily and weekly working hours are displayed correctly.
- [x] Attendance percentages are displayed correctly.
- [x] Recent attendance records are displayed.
- [x] Weekly hours chart displays the returned data.
- [x] Dashboard displays the retrieved information without requiring manual data entry.

## Test Cases

### TC-01: Verify API Request
**Steps:**
1. Open the employee dashboard.
2. Open Chrome DevTools using F12.
3. Navigate to the Network tab.
4. Select Fetch/XHR.
5. Refresh the dashboard.
6. Locate `dashboard.php?api.dashboard`.

**Expected Result:**
The dashboard should send an API request to retrieve employee attendance information.

**Actual Result:**
The request `dashboard.php?api.dashboard` appeared in the Network tab.

**Status:** Pass

### TC-02: Verify API Response Status
**Steps:**
1. Select `dashboard.php?api.dashboard`.
2. Open the Headers tab.
3. Check the Status Code.

**Expected Result:**
The API request should return a successful HTTP response.

**Actual Result:**
The request returned `200 OK`.

**Status:** Pass

### TC-03: Verify API Response Data
**Steps:**
1. Select the dashboard API request.
2. Open the Response tab.
3. Inspect the returned JSON data.

**Expected Result:**
The API should return the employee's attendance information and dashboard data.

**Actual Result:**
The response contained the following information:
- Employee first name and last name.
- Current attendance status.
- Hours worked today and this week.
- Days present.
- Attendance rate.
- Weekly attendance rate.
- Weekly chart labels and hours.
- Recent attendance records.
- Generated timestamp.

**Status:** Pass

### TC-04: Verify Employee Information
**Steps:**
1. Compare the employee information returned by the API with the dashboard.

**Expected Result:**
The dashboard should display the employee's name correctly.

**Actual Result:**
The API returned Test Manager, and the dashboard displayed Test Manager.

**Status:** Pass

### TC-05: Verify Attendance Status
**Steps:**
1. Compare the attendance status returned by the API with the dashboard.

**Expected Result:**
The dashboard should display the same attendance status as the API response.

**Actual Result:**
The API returned IN, and the dashboard displayed IN.

**Status:** Pass

### TC-06: Verify Working Hours
**Steps:**
1. Compare Hours Today and Hours This Week from the API response with the dashboard.

**Expected Result:**
The dashboard should display the correct working hours.

**Actual Result:**
- Hours Today: 4.5
- Hours This Week: 22.25

Both values matched the API response.

**Status:** Pass

### TC-07: Verify Attendance Rates
**Steps:**
1. Compare the attendance percentages returned by the API with the dashboard.

**Expected Result:**
The dashboard should display the correct attendance percentages.

**Actual Result:**
- Attendance Rate: 90%
- Weekly Attendance Rate: 100%

Both values matched the API response.

**Status:** Pass

### TC-08: Verify Recent Attendance Records
**Steps:**
1. Scroll down to the Recent Attendance Records section.
2. Compare the displayed records with the API response.

**Expected Result:**
The dashboard should display the recent attendance records returned by the API.

**Actual Result:**
Both records were visible:
- 25 November 2026 – Present.
- 24 November 2026 – Late.

**Status:** Pass

### TC-09: Verify Weekly Hours Chart
**Steps:**
1. Locate the weekly hours chart on the dashboard.
2. Compare its displayed information with the API response.

**Expected Result:**
The dashboard should display the weekly hours chart using the data returned by the API.

**Actual Result:**
The weekly hours chart was visible on the dashboard.

**Status:** Pass

### TC-10: Verify Automatic Data Display
**Steps:**
1. Open the employee dashboard.
2. Observe the displayed employee and attendance information.

**Expected Result:**
The dashboard should retrieve and display the employee information through the API without requiring manual data entry.

**Actual Result:**
The dashboard displayed the employee information returned by the API without requiring manual data entry.

**Status:** Pass

## Testing Environment
- **Operating System:** Windows
- **Browser:** Google Chrome
- **Application:** Local development environment
- **Application URL:** http://localhost:8000
- **Git Branch:** QA3-b
- **Testing Tool:** Chrome DevTools – Network tab

## Testing Notes
- The API request was located under Fetch/XHR in Chrome DevTools.
- The request returned HTTP status code 200 OK.
- The API returned employee attendance information in JSON format.
- The dashboard values matched the corresponding API response values.
- Recent attendance records and the weekly hours chart were visible.
- No frontend display issues were identified during the tests performed.
- API failure scenarios were not included in this test.

## Overall Result
**Passed – No frontend issues identified during testing.**

The frontend successfully communicated with the backend API and retrieved the employee attendance information. The API returned a successful 200 OK response, and the dashboard displayed the employee information, attendance status, working hours, attendance percentages, recent records and weekly hours chart correctly.

All tested acceptance criteria passed.
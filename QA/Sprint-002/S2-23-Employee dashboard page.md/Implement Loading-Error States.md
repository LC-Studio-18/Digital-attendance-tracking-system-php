# S2-23 – Implement Loading & Error State

## Information
- Ticket ID: S2-23
- Subtask: Implement Loading & Error State
- Assigned Developer: Imaan Abrahams
- Current QA Status: Partially Passed – Loading State Needs Investigation
- Testing Date: 5 December 2026
- Tested By: Michaela Maart

## Objective
- Ensure a loading indicator appears while dashboard information is being retrieved.
- Ensure an appropriate error message appears when dashboard data fails to load.
- Ensure the dashboard can recover when the data request becomes available again.

## Acceptance Criteria
- [ ] A loading indicator is displayed while dashboard data is being retrieved.
- [x] An error message is displayed when the dashboard data request fails.
- [x] The error message provides the user with information about the problem.
- [x] The dashboard successfully loads again when the data request is restored.

## Test Cases

| Test Case | Description | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-01 | Refresh the dashboard and observe the loading state. | A loading indicator should appear while data is retrieved. | No visible loading indicator was observed. The dashboard briefly flickered before loading normally. | Not Observed |
| TC-02 | Check the dashboard data request in Network. | The request should successfully retrieve dashboard information. | Request returned status 200 and employee dashboard data was displayed in the Response tab. | Pass |
| TC-03 | Block the dashboard data request and refresh. | An appropriate error message should appear when data cannot be retrieved. | Application displayed: "Could not download dashboard. Try again." | Pass |
| TC-04 | Restore the blocked request and refresh the dashboard. | Dashboard information should load successfully again. | Dashboard returned to normal and employee information was displayed. | Pass |

## Testing Environment
- Operating System: Windows
- Browser: Google Chrome
- Application: Digital Attendance Tracking System
- Local URL: http://localhost:8000
- Branch: QA3-b
- Testing Tool: Chrome Developer Tools

## Testing History
- Refreshed the employee dashboard to observe the loading state.
- Observed brief flickering during page refresh.
- Checked the dashboard request using the Network tab.
- Confirmed the dashboard request returned status 200.
- Inspected the Response tab and confirmed employee information was returned.
- Used Chrome Request Blocking to simulate a failed dashboard data request.
- Confirmed that the application displayed an error message.
- Restored the blocked request and confirmed that the dashboard loaded normally again.

## Overall Result
**Partially Passed**

The dashboard successfully retrieves employee information and displays an appropriate error message when the data request fails. The dashboard also recovers successfully once the request is restored.

However, no visible loading indicator was observed during the refresh process. This part requires further investigation and confirmation from the developer.

## Linked Bugs
- Loading indicator not observed during dashboard data retrieval.
- Developer investigation required to confirm whether the loading state is implemented correctly.
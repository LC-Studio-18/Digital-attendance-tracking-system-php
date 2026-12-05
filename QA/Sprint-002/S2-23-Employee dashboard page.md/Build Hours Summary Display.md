# S2-23 – Build Hours Summary Display

**Project:** LC Attends – Digital Attendance Tracking System  
**Ticket:** S2-23  
**Subtask:** Build Hours Summary Display  
**Developer:** Phelisa Fani 
**Tester:** Michaela Maart  
**Testing Date:** 5 December 2026  
**Environment:** Local PHP development environment  
**Browser:** Google Chrome  
**Branch:** QA3-b  

## 1. Testing Objective

To verify that the employee dashboard correctly displays the hours summary, that the displayed values match the API response, and that the summary is readable and responsive across different screen sizes.

## 2. Test Cases and Results

| Test ID | Test Description | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-01 | Check Hours Today | Displays 4.5 hours, matching the API response. | Displayed 4.5 hours. | PASS |
| TC-02 | Check Hours This Week | Displays 22.25 hours, matching the API response. | Displayed 22.25 hours. | PASS |
| TC-03 | Check summary labels and readability | Both values are clearly labelled and easy to read. | Both labels and values were clear and readable. | PASS |
| TC-04 | Check mobile responsiveness (390 × 844) | Both values display correctly without overlapping or being cut off. | Displayed correctly. | PASS |
| TC-05 | Check tablet responsiveness (768 × 1024) | Both values display correctly without overlapping or being cut off. | Displayed correctly. | PASS |
| TC-06 | Check desktop responsiveness (1366 × 768) | Both values display correctly without overlapping or being cut off. | Displayed correctly. | PASS |

## 3. API Data Verification

The dashboard values were compared with the API response.

| Summary | API Value | Dashboard Value | Result |
|---|---:|---:|---|
| Hours Today | 4.5 hours | 4.5 hours | Match |
| Hours This Week | 22.25 hours | 22.25 hours | Match |

Both dashboard values matched the API response.

## 4. Responsive Testing

The Hours Summary section was tested at the following screen sizes:

- **Mobile:** 390 × 844 – Passed
- **Tablet:** 768 × 1024 – Passed
- **Desktop:** 1366 × 768 – Passed

No overlapping or cut-off text was observed.

## 5. Overall Testing Result

**Status: PASSED**

All six test cases passed. The Hours Summary section displayed the correct values, matched the API response, and remained readable across mobile, tablet, and desktop screen sizes.

No frontend issues were identified during testing.

## 6. Conclusion

The Build Hours Summary Display subtask was successfully tested. Both Hours Today and Hours This Week displayed the expected values, and the section remained responsive across all tested screen sizes.

**Final Result: PASSED**
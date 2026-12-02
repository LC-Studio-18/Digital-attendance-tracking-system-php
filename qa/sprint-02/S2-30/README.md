# S2-30 - Cross-browser and mobile testing

[QA home](../../README.md) | [Sprint 2](../README.md) | [Bugs](bugs/) | [Evidence](evidence/)

## Ticket Information
- Team: 4 QA
- Sprint: 2
- QA: Adam Jattiem (Team 4 QA). Individual tracker assignments apply.
- Tracker ticket owner: U0AR419E203
- Assigned subtask owners: U0ARP9HCB09, Adam Jattiem (U0ARSDGQPNE), U0ASB8657M1, U0AR419E203
- Tracker record: Rec0CLS7640DP
- Tracker delivery status: Not started / completed checkbox: false
- QA status: Not Run

*QA + FRONTEND*

• Test the Digital Attendance Tracking System across different web browsers, mobile devices and screen sizes to ensure that the system works correctly, remains accessible and provides a consistent user experience.
• Testing must cover the main system functionalities, including staff login, registration, attendance clock-in and clock-out, QR code scanning, GPS verification and the admin dashboard.
• The purpose is to identify and resolve browser compatibility issues, mobile display problems, broken functionality and inconsistencies before the system is prepared for final delivery.
## User Story
As a staff member or administrator, I want to access and use the Digital Attendance Tracking System across different browsers and mobile devices so that I can perform my attendance-related tasks without experiencing compatibility or display issues.

## Context
The Digital Attendance Tracking System must be accessible to staff and administrators using different devices and browsers. Since employees will primarily use their mobile phones to access attendance functionality, it is important to verify that the system works properly on mobile screens as well as desktop computers. Testing must confirm that the frontend communicates correctly with the PHP backend and SQL database across supported browsers and devices. This will help ensure that users experience a reliable and consistent system regardless of the device they use.

## Dependencies
*Hard Dependencies:*
• *S2-08 (Frontend), S2-09 (Frontend), S2-10 (Frontend), S2-11A, S2-12A, S2-13A* – Clock-in, clock-out, duplicate prevention, QR code scanning, IN/OUT badge, and shared loading/error UI (Team 2, Team 6: required to test core staff mobile attendance flows).
• *S2-16B* – Develop Live Onsite Staff Dashboard - FRONTEND (Team 3: provides admin live dashboard for cross-browser and device testing).
• *S2-17B & S2-18B* – Attendance history page and CSV export button (Team 4: provides history and export UI for browser testing).
• *S2-19a & S2-20a* – Staff management and admin time correction UIs (Team 1, Team 5: provides admin forms/modals for compatibility testing).
• *S2-23* – Employee dashboard page (Team 3: provides employee dashboard UI for cross-browser and mobile testing).
• *S2-25 & S2-26* – Mobile responsiveness and accessibility/UI consistency (Team 5: must be completed so responsive and accessibility fixes are verified across browsers).
Blocks:
• *S2-31* – Fix bugs found in testing (tracker only) (logs cross-browser and mobile compatibility bugs into the central tracker).
• *S2-32* – Deploy to Xneelo (requires cross-browser and mobile testing sign-off with zero critical unresolved issues before production deployment).
## Acceptance Criteria
• The system loads and displays correctly on the agreed supported browsers.
• The system is responsive and usable on mobile phones, tablets and desktop screens.
• Staff registration and login work correctly across supported browsers.
• QR code scanning and attendance clock-in and clock-out functionality work correctly on supported mobile devices.
• GPS verification works as expected on supported mobile devices.
• The admin dashboard displays correctly and its main functions remain accessible.
• Buttons, forms, navigation links and other interactive elements work correctly.
• Information is displayed consistently without overlapping text, broken layouts or missing elements.
• The frontend successfully communicates with the PHP backend, and attendance information is correctly retrieved from and stored in the SQL database.
• Any compatibility issues or bugs discovered during testing are documented and communicated to the relevant team for resolution.
• Critical functionality works correctly after identified issues have been resolved and retested.
## Definition of Done
• Cross-browser testing has been completed on the agreed supported browsers.
• Mobile and tablet responsiveness has been tested on different screen sizes.
• Main staff and administrator functionalities have been tested.
• QR scanning, clock-in, clock-out and GPS verification have been tested on supported mobile devices.
• Frontend and backend communication has been verified.
• Identified bugs and compatibility issues have been documented.
• Critical and high-impact issues have been resolved and retested.
• QA has completed testing and confirmed that the system meets the acceptance criteria.
• Frontend team has addressed the identified frontend compatibility and responsiveness issues.
• Testing results have been reviewed and shared with the Product Owner.
• No critical unresolved issues remain before the ticket is accepted.
## Out of Scope
• Introducing new system functionalities or features.
• Redesigning the existing user interface.
• Changing the PHP backend or SQL database structure.
• Adding support for browsers or devices outside the agreed testing requirements.
• Performance and load testing beyond issues directly identified during compatibility testing.
• Implementing new authentication or attendance verification methods.
## Figma
figma.com/design/…/S1-08?node-id=…

## Subtasks

| ID | Tracker description | Assigned owner | Tracker delivery status | QA status | Report |
|---|---|---|---|---|---|
| ST-01 | QA + Frontend: Retest resolved issues and confirm that the system meets the acceptance criteria. | U0ARP9HCB09 (tracker). Adam and Phumezile share the retest per discussion. | Not started / completed checkbox: false | Not Run | [Report](ST-01-qa-frontend-retest-resolved-issues-and-confirm-that.md) |
| ST-02 | QA: Compile and share the final testing results with the Product Owner. | Adam Jattiem (U0ARSDGQPNE) | Not started / completed checkbox: false | Not Run | [Report](ST-02-qa-compile-and-share-the-final-testing-results.md) |
| ST-03 | Frontend: Verify that the interface displays correctly across supported screen sizes and browsers. | U0ASB8657M1 | Not started / completed checkbox: false | Not Run | [Report](ST-03-frontend-verify-that-the-interface-displays-correctly-across.md) |
| ST-04 | Frontend: Fix identified frontend display, responsiveness and browser compatibility issues. | U0ARP9HCB09 | Not started / completed checkbox: false | Not Run | [Report](ST-04-frontend-fix-identified-frontend-display-responsiveness-and-browser.md) |
| ST-05 | QA: Document browser compatibility issues, mobile display problems and functional bugs. | Adam Jattiem (U0ARSDGQPNE) | Not started / completed checkbox: false | Not Run | [Report](ST-05-qa-document-browser-compatibility-issues-mobile-display-problems.md) |
| ST-06 | QA: Check responsiveness, layout consistency, buttons, forms and navigation. | U0AR419E203 | Not started / completed checkbox: false | Not Run | [Report](ST-06-qa-check-responsiveness-layout-consistency-buttons-forms-and.md) |
| ST-07 | QA: Test the admin dashboard and its main functionalities. | Adam Jattiem (U0ARSDGQPNE) | Not started / completed checkbox: false | Not Run | [Report](ST-07-qa-test-the-admin-dashboard-and-its-main.md) |
| ST-08 | QA: Test QR code scanning, clock-in, clock-out and GPS verification on mobile devices. | Adam Jattiem (U0ARSDGQPNE) | Not started / completed checkbox: false | Not Run | [Report](ST-08-qa-test-qr-code-scanning-clock-in-clock.md) |
| ST-09 | QA: Test staff registration and login across supported browsers. | Adam Jattiem (U0ARSDGQPNE) | Not started / completed checkbox: false | Not Run | [Report](ST-09-qa-test-staff-registration-and-login-across-supported.md) |
| ST-10 | QA: Prepare cross-browser and mobile testing scenarios. | Adam Jattiem (U0ARSDGQPNE) | Not started / completed checkbox: false | Not Run | [Report](ST-10-qa-prepare-cross-browser-and-mobile-testing-scenarios.md) |
| ST-11 | QA: Identify the agreed browsers and devices to be included in the testing process. | Adam Jattiem (U0ARSDGQPNE) | Not started / completed checkbox: false | Not Run | [Report](ST-11-qa-identify-the-agreed-browsers-and-devices-to.md) |

## Requirements to Clarify
- Agreed browser versions, devices and screen sizes are unspecified.
- Complete Figma reference is missing.

## Linked Bugs
None recorded here.

## Testing Summary
- Prepared: 11
- Not Run: 11
- Executed: 0

## QA Sign-off
- Status: Pending
- QA: Adam Jattiem (Team 4 QA). Individual tracker assignments apply.
- Tested version: Not recorded
- Date: Pending

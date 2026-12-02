# S2-32 - Deploy to Xneelo

[QA home](../../README.md) | [Sprint 2](../README.md) | [Bugs](bugs/) | [Evidence](evidence/)

## Ticket Information
- Team: 4 QA
- Sprint: 2
- QA: Adam Jattiem (Team 4 QA). Individual tracker assignments apply.
- Tracker ticket owner: U0AR419E203
- Assigned subtask owners: U0AR419E203, Adam Jattiem (U0ARSDGQPNE), U0ARYBWJ71T
- Tracker record: Rec0CLS9CDSHF
- Tracker delivery status: Not started / completed checkbox: false
- QA status: Not Run

*FULLSTACK*

Prepare and deploy the Digital Attendance Tracking System to the Xneelo hosting environment. This includes configuring the hosting environment, connecting the PHP application to the MySQL database, setting up the required environment settings, and ensuring that the system is accessible and functional online. The Full Stack team is responsible for carrying out the technical deployment, while the Product Owner receives technical support throughout the process and confirms that the deployed system is ready for final review.

## User Story
As a Product Owner, I want the Digital Attendance Tracking System deployed to Xneelo so that the system can be accessed and tested online in its intended hosting environment.

## Context
The project must be deployed to Xneelo before the final deadline. The application uses PHP, HTML, CSS and MySQL. The deployment must ensure that the application and database communicate correctly in the hosted environment. The Full Stack team is responsible for the technical deployment work and must provide the Product Owner with the necessary technical guidance, assistance and support throughout the process. The Product Owner is not expected to handle the technical deployment independently. Their role is to receive the required support, review the deployed system and confirm that it is ready for final review.

## Dependencies
*Hard Dependencies:*
• *S2-01* – Set up PHP project and folder structure (Team 1: requires project structure and initial Xneelo hosting findings).
• *S2-14* – Integration testing (login, attendance, database) (Team 2: requires QA written sign-off on core integration testing).
• *S2-24* – Test employee dashboard (Team 3: requires QA sign-off on employee dashboard).
• *S2-27* – Automated MySQL backups (Team 6: requires tested backup script, cron setup and restore documentation; corrected from outdated S2-23 reference).
• *S2-28* – Error logging, monitoring, alerts (Team 6: requires error logging, friendly error handling, alerts and health.php check; corrected from outdated S2-24 reference).
• *S2-29* – Security and performance testing (Team 5: requires zero unresolved critical security vulnerabilities).
• *S2-30* – Cross-browser and mobile testing (Team 4: requires cross-browser and mobile sign-off).
• *S2-31* – Fix bugs found in testing (tracker only) (requires zero unresolved critical or high-priority bugs).
*Blocks:*
• *S2-27* – Automated MySQL backups (Soft/post-deploy verification: QA verifies one automated cron backup on the live server after deployment).
• *S2-33 A* – Draft user guide for staff clock in/out flow (requires deployed/stable environment for final visual verification).
• *S2-33 B* – Draft admin guide for managing staff, reading the dashboard, exporting to Google sheets (requires deployed/stable environment for final visual verification).
• *S2-34 B* – Run client UAT session and collect sign-off (requires stable hosted Xneelo staging/production environment for client UAT).
• *S2-35 A* – Compile final technical documentation pack (requires final code freeze and deployed system configuration).
## Acceptance Criteria
• The Xneelo hosting environment is prepared for the application.
• The PHP application files are uploaded and configured correctly.
• The MySQL database is created or configured on Xneelo.
• The application is successfully connected to the hosted MySQL database.
• Required database credentials and configuration settings are handled securely.
• The application can be accessed through its deployed web address.
• Login and role-based access work in the hosted environment.
• Core attendance functionality is checked after deployment.
• Any deployment errors are identified and addressed.
• The Product Owner receives the necessary technical support and deployment information.
• The Product Owner can access and review the deployed system.
• The deployed system is available for final testing and review.
## Definition of Done
• The application has been successfully deployed to Xneelo.
• PHP and MySQL configurations are working correctly.
• The database connection has been tested successfully.
• The deployed application is accessible online.
• Login and essential attendance functions have been tested on the hosted version.
• No critical deployment issues remain unresolved.
• The Full Stack team has completed the technical deployment and provided the necessary support to the Product Owner.
• The Product Owner has received the necessary technical guidance and deployment details.
• The Product Owner has reviewed the deployed system and confirmed that it is ready for final review.
## Out of Scope
• Developing new system features.
• Redesigning existing interfaces.
• Changing the agreed PHP and MySQL technology stack.
• Adding functionality that is not part of the approved project scope.
• Ongoing hosting maintenance after the project handover.
• Fixing unrelated bugs that are not caused by deployment. These should be handled through the relevant bug-fix process.
## Figma
Not Applicable

## Subtasks

| ID | Tracker description | Assigned owner | Tracker delivery status | QA status | Report |
|---|---|---|---|---|---|
| ST-01 | Assist the Product Owner with any technical issues encountered during the deployment process. | U0AR419E203 | Not started / completed checkbox: false | Not Run | [Report](ST-01-assist-the-product-owner-with-any-technical-issues.md) |
| ST-02 | Obtain the Product Owner’s confirmation that the deployed system is ready for final review. | U0AR419E203 | Not started / completed checkbox: false | Not Run | [Report](ST-02-obtain-the-product-owner-s-confirmation-that-the.md) |
| ST-03 | Carry out a final deployment check with the Product Owner. | U0AR419E203 | Not started / completed checkbox: false | Not Run | [Report](ST-03-carry-out-a-final-deployment-check-with-the.md) |
| ST-04 | Provide the Product Owner with technical guidance on accessing and managing the deployed application. | U0AR419E203 | Not started / completed checkbox: false | Not Run | [Report](ST-04-provide-the-product-owner-with-technical-guidance-on.md) |
| ST-05 | Identify and resolve deployment-related errors. | U0AR419E203 | Not started / completed checkbox: false | Not Run | [Report](ST-05-identify-and-resolve-deployment-related-errors.md) |
| ST-06 | Test the core attendance functionality on the hosted version. | Adam Jattiem (U0ARSDGQPNE) | Not started / completed checkbox: false | Not Run | [Report](ST-06-test-the-core-attendance-functionality-on-the-hosted.md) |
| ST-07 | Test login and role-based access on the deployed application. | Adam Jattiem (U0ARSDGQPNE) | Not started / completed checkbox: false | Not Run | [Report](ST-07-test-login-and-role-based-access-on-the.md) |
| ST-08 | Test the connection between the hosted PHP application and MySQL database. | U0ARYBWJ71T | Not started / completed checkbox: false | Not Run | [Report](ST-08-test-the-connection-between-the-hosted-php-application.md) |
| ST-09 | Configure the required environment settings and database credentials securely. | U0AR419E203 | Not started / completed checkbox: false | Not Run | [Report](ST-09-configure-the-required-environment-settings-and-database-credentials.md) |
| ST-10 | Upload the application files to the correct hosting directory. | U0AR419E203 | Not started / completed checkbox: false | Not Run | [Report](ST-10-upload-the-application-files-to-the-correct-hosting.md) |
| ST-11 | Configure the database connection details in the PHP application. | U0ARYBWJ71T | Not started / completed checkbox: false | Not Run | [Report](ST-11-configure-the-database-connection-details-in-the-php.md) |
| ST-12 | Create or configure the MySQL database on Xneelo. | U0ARYBWJ71T | Not started / completed checkbox: false | Not Run | [Report](ST-12-create-or-configure-the-mysql-database-on-xneelo.md) |
| ST-13 | Prepare the hosting environment for the PHP application. | U0AR419E203 | Not started / completed checkbox: false | Not Run | [Report](ST-13-prepare-the-hosting-environment-for-the-php-application.md) |
| ST-14 | Confirm access to the Xneelo hosting control panel and required hosting details. | U0AR419E203 | Not started / completed checkbox: false | Not Run | [Report](ST-14-confirm-access-to-the-xneelo-hosting-control-panel.md) |
| ST-15 | Review Xneelo hosting requirements and confirm that the hosting package supports the project. | U0AR419E203 | Not started / completed checkbox: false | Not Run | [Report](ST-15-review-xneelo-hosting-requirements-and-confirm-that-the.md) |

## Requirements to Clarify
- Deployed URL and release version are unspecified.

## Linked Bugs
None recorded here.

## Testing Summary
- Prepared: 15
- Not Run: 15
- Executed: 0

## QA Sign-off
- Status: Pending
- QA: Adam Jattiem (Team 4 QA). Individual tracker assignments apply.
- Tested version: Not recorded
- Date: Pending

# S2-04-10 - Verify Responsive Layouts

## Information
- Parent ticket: S2-04 - Shared Layout and Login Page
- Assigned developer: Nithaam (shared layout), Anela (login page)
- QA status: Partial - desktop and 360px login renders fit the viewport; footer text readability and Figma comparison still need review
- Build / commit SHA: `7f468e7` (`origin/team1`; retested 2026-12-02)
- Figma design / version tested: [Open Figma design](https://www.figma.com/design/Tlkxebvj6tGK2rqH57wFXN/S1-08?node-id=0-1&t=0aqGnI5ErYzrNuwV-1) - version:
- Test environment: Windows/XAMPP; Chromium at 360px x 800px and 1366px x 900px (2026-12-02 retest). Earlier checks also covered 390px and 1440px.

## Objective
- Ensure the shared header, navigation, footer, and login page work on mobile and desktop.

## Acceptance Criteria
- [ ] Shared layout and login page are checked at 360px viewport width.
- [ ] Shared layout and login page are checked at desktop width.
- [ ] No unintended horizontal overflow or inaccessible controls are present.

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | View the integrated login page at 360px and desktop width | Content adapts without unintended overflow and controls remain usable | On `7f468e7`, the login page rendered at 1366px and 360px without horizontal overflow. At 360px, the page content stacks and wraps. The footer text on the separate shared-layout fixture still needs readability review. | Partial | [Desktop login](../evidence/TC-012-team1-login-desktop-2026-12-02.png); [360px login](../evidence/TC-014-team1-mobile-login-360px-2026-12-02.png). Figma comparison and shared-footer readability remain open. |

## Test History

| Date | Tester | Test / retest / regression | Version tested | Result | Notes |
|---|---|---|---|---|---|
| 2026-11-27 | QA | responsive retest | `2ae8032` (`origin/team1`) | Partial | Tested login and shared components at 360px, 390px, and 1440px in Chromium. |
| 2026-12-02 | QA | Team 1 mobile/desktop evidence refresh | `7f468e7` (`origin/team1`) | Partial | Login rendered without horizontal overflow at 360px and 1366px. Figma comparison and shared-footer readability remain open. |

## Linked Bugs
No bug ID assigned. Review shared-footer text readability against the approved design.

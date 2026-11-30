# S2-04-06 - Style the Login Page

## Information
- Parent ticket: S2-04 - Shared Layout and Login Page
- Assigned developer: Anela
- QA status: Partial - CSS loading and responsive behavior retested; Figma comparison pending
- Build / commit SHA: `7f468e7` (`origin/team1`)
- Figma design / version tested: [Open Figma design](https://www.figma.com/design/Tlkxebvj6tGK2rqH57wFXN/S1-08?node-id=0-1&t=0aqGnI5ErYzrNuwV-1) - version:
- Test environment: Windows/XAMPP; PHP 8.0.30; Chromium at 360px, 390px, and 1440px.

## Objective
- Style the login page using the shared styles and page-specific CSS.

## Acceptance Criteria
- [ ] Login styling uses the shared styles where applicable.
- [ ] Login layout, typography, and controls match the approved design.
- [ ] Form remains usable at mobile and desktop widths.

## Test Cases

| Test ID | Scenario | Expected result | Actual result | Status | Evidence / bug |
|---|---|---|---|---|---|
| TC-01 | Render the login page and confirm the page stylesheet is applied | Login theme, layout, and controls render from the expected CSS assets | On `7f468e7`, browser inspection found a stray `git add ...` command at the start of `login.css`; its removal restored the CSS token rules. The refreshed page loaded all five stylesheets; computed body background was `rgb(14, 24, 31)` and login card width was 499px. The approved Figma frame/version was not available for comparison. | Partial | CSS loading now passes; exact design match remains unverified. |

## Test History

| Date | Tester | Test / retest / regression | Version tested | Result | Notes |
|---|---|---|---|---|---|
| 2026-11-27 | QA | frontend retest | `2ae8032` (`origin/team1`) | Partial | Mobile and desktop control visibility/no-overflow passed; Figma comparison is blocked. |
| 2026-11-30 | QA | login stylesheet regression retest | `7f468e7` (`origin/team1`) | Partial | Removed stray non-CSS command from `login.css`; browser computed styles confirmed the dark page background and 499px login card. Figma comparison remains pending. |

## Linked Bugs
No bug ID assigned. Figma design comparison remains pending.

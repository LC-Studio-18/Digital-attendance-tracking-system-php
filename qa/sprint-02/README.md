# Sprint 2 - Team 1 QA

## Sprint Information
- QA tester: Ahlumile Totose
- Start date: 23 November 2026
- End date: 04 December 2026
- Last updated: 07 December 2026

## Sprint Goal
Not recorded.

## Assigned Tickets

| Ticket | Description | QA status |
|---|---|---|
| [S2-04](S2-04/README.md) | Shared layout and login page | Blocked |
| [S2-05](S2-05/README.md) | Login and logout with PHP sessions | Not Run |
| [S2-06](S2-06/README.md) | Staff and admin role permissions | Not Run |
| [S2-19c](S2-19c/README.md) | Staff Directory page (frontend) | Partial - local integration checks pass; design and current non-admin check remain open |
| [S2-19d](S2-19d/README.md) | Admin staff-list endpoint (backend) | Partial - response and Department pass; current ordering matches and SQL is correct, but varied-name and database-failure runtime tests remain |
| [S2-19a](S2-19a/README.md) | Staff Directory frontend and Add Employee / Deactivate actions | Partial - local fixes pass; live UI deactivation remains unverified |
| [S2-19b](S2-19b/README.md) | Admin-only staff creation and deactivation API endpoints | Partial - frontend aliases and tested API cases pass; reset/status-contract questions remain |

## Testing Summary
The latest local retest used Team 1 `49fa490` plus uncommitted working-tree changes on 07 December 2026. The earlier live checks for project-subfolder redirects, create/deactivate aliases, account creation and roster refresh remain recorded below. This pass verified the 16-character secure password generator, sidebar Add Employee modal hook, Attendance Log route, and zero document-level horizontal overflow at desktop and mobile widths. The Attendance Log currently has no database records. A controlled browser response verified the UI inactive-row update; the real UI confirmation automation timed out, so the synthetic account was deactivated through the live API alias and remains Inactive. No credentials or temporary passwords were recorded.

## Outstanding Issues
- The route/redirect/action and Department/list-contract findings are resolved in the local patch, which is not committed or pushed. Full live UI deactivation confirmation/error handling remains unverified.
- The local Department migration was applied to this machine's database; this does not update shared databases. Some older QA rows still have empty Department values, while the newly created test row persisted its Department.
- S2-19c remains partial because the exact approved S2-15 Figma frame and a current non-admin page check are still open. See [S2-19c findings](S2-19c/README.md).
- S2-19a remains partial because live UI confirmation/deactivation and UI deactivation error handling were not conclusively tested. See [S2-19a findings](S2-19a/README.md) and [S2-19a-04](S2-19a/S2-19a-04-deactivation-action.md).
- S2-19b remains partial because password-storage/log audits, reset-flow completion, and the guest 401 versus ticket 403 expectation need follow-up. See [S2-19b findings](S2-19b/README.md).

## QA Sign-off
- Status: Pending
- QA tester: Ahlumile Totose
- Date: Pending

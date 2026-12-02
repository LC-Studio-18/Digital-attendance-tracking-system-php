# Sprint 2 - Team 1 QA

## Sprint Information
- QA tester: Ahlumile Totose
- Start date: 23 November 2026
- End date: 04 December 2026
- Last updated: 01 December 2026

## Sprint Goal
Not recorded.

## Assigned Tickets

| Ticket | Description | QA status |
|---|---|---|
| [S2-04](S2-04/README.md) | Shared layout and login page | Not Run |
| [S2-05](S2-05/README.md) | Login and logout with PHP sessions | Not Run |
| [S2-06](S2-06/README.md) | Staff and admin role permissions | Not Run |
| [S2-19c](S2-19c/README.md) | Staff Directory page (frontend) | Not Run |
| [S2-19d](S2-19d/README.md) | Admin staff-list endpoint (backend) | Not Run |
| [S2-19a](S2-19a/README.md) | Staff Directory frontend and Add Employee / Deactivate actions | Not Run |
| [S2-19b](S2-19b/README.md) | Admin-only staff creation and deactivation API endpoints | Not Run |

## Testing Summary
No S2-19 implementation testing has started by Team 1 QA. QA plans and unrun test cases are recorded for S2-19a, S2-19b, S2-19c and S2-19d; update this summary when execution begins.

## Outstanding Issues
- S2-19b requires clarification of anonymous endpoint status (403 in the ticket QA checklist versus 401 in the S2-06 QA record).
- Apply and integrate the S2-19d Department schema migration before QA tests that create or list staff; the existing schema also requires a unique `employee_number`, whose input/generation contract must be confirmed.
- S2-19c owns the Staff Directory page and Add Employee button; S2-19a supplies the modal and deactivation behavior on that page.

## QA Sign-off
- Status: Pending
- QA tester: Ahlumile Totose
- Date: Pending

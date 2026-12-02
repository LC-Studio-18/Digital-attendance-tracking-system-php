# ST-04 - Make cells that start with =, +, - or @ safe so they cannot run as formulas.

[Ticket](README.md) | [Sprint 2](../README.md)

## Information
- Ticket ID: S2-18a
- Assigned developer / task owner: U0ARYBWJ71T
- Tracker record: Rec0CLJHGFA3F
- Tracker delivery status: Not started / completed checkbox: false
- Current QA status: Not Run

## Objective
Make cells that start with =, +, - or @ safe so they cannot run as formulas.


## Acceptance Criteria
See [ticket acceptance criteria](README.md#acceptance-criteria).

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Export dummy cells starting with =, +, - and @; inspect file and open in Excel | Each prefix remains inert text, with no formula evaluation | Not Run |

### TC-01
- Preconditions: Record the exact build or artifact and confirm approved environment, access and applicable criteria. Use dummy data only until Zaarah authorises real data.
- Steps: Export dummy cells starting with =, +, - and @; inspect file and open in Excel
- Expected result: Each prefix remains inert text, with no formula evaluation

## Linked Bugs
None recorded.

## Testing History
No runs recorded.

## Discussion
No discussion in export.

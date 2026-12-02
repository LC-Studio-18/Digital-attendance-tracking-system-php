# ST-08 - Stream the rows using fputcsv() to php://output with CSV download headers.

[Ticket](README.md) | [Sprint 2](../README.md)

## Information
- Ticket ID: S2-18a
- Assigned developer / task owner: U0AR419E203
- Tracker record: Rec0CLRNKGJU9
- Tracker delivery status: Not started / completed checkbox: false
- Current QA status: Not Run

## Objective
Stream the rows using fputcsv() to php://output with CSV download headers.


## Acceptance Criteria
See [ticket acceptance criteria](README.md#acceptance-criteria).

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Inspect the implementation and download headers, then export 10,000 dummy rows | fputcsv streams to php://output and all rows download without timeout | Not Run |

### TC-01
- Preconditions: Record the exact build or artifact and confirm approved environment, access and applicable criteria. Use dummy data only until Zaarah authorises real data.
- Steps: Inspect the implementation and download headers, then export 10,000 dummy rows
- Expected result: fputcsv streams to php://output and all rows download without timeout

## Linked Bugs
None recorded.

## Testing History
No runs recorded.

## Discussion
No discussion in export.

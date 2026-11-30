# Staff User Guide — Employee Dashboard

Team 3 / S2-23. The employee dashboard is served from:

```text
frontend/pages/staff/dashboard.php
```

For local UI development without a session or database:

```text
/pages/staff/dashboard.php?preview=1
```

Local demo accounts (no database required):

```text
staff1@example.com / Password123!       (staff)
manager@example.com / Password123!      (manager)
admin@test.com / Admin123!              (admin -> onsite dashboard)
intern@lifechoices.test / LCAttends2026! (QA staff account)
```

The page loads its data from its own API route:

```text
GET /pages/staff/dashboard.php?api=dashboard
```

The implementation lives in `backend/api/employee/dashboard.php`; the page only
proxies the request so `backend/` does not need to be publicly served.

## What the dashboard shows

- Current IN/OUT status and the time of the latest clock-in/clock-out.
- Hours worked today and for the current week.
- A seven-day chart of hours worked, Monday to Sunday.
- Days present out of weekdays so far this week, plus the attendance rate.
- The ten most recent attendance records, with `Late` / `Present` status pills.

The page refreshes every 30 seconds while the tab is visible. It also refreshes
after clock events such as `attendance:clock-updated`.

## Dashboard JSON contract

All timestamps are SAST (`Africa/Johannesburg`) in `YYYY-MM-DD HH:mm:ss` format.
`staff_id` is read only from the PHP session. Responses use
`Cache-Control: no-store`.

```json
{
  "staff": { "first_name": "Test", "last_name": "Staff" },
  "status": "IN",
  "hours": { "today": 4.5, "week": 22.25 },
  "days_present": 18,
  "attendance_rate": 90.0,
  "week_days_present": 5,
  "week_working_days": 5,
  "week_attendance_rate": 100.0,
  "chart": {
    "labels": ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
    "hours": [4.5, 6, 5.25, 7.5, 4, 0, 0]
  },
  "recent_records": [
    {
      "record_id": 4,
      "clock_in": "2026-11-25 08:00:00",
      "clock_out": null,
      "hours": null,
      "is_corrected": false,
      "attendance_status": "Present"
    }
  ],
  "generated_at": "2026-11-25 12:30:00"
}
```

| Field | Meaning |
|---|---|
| `status` | `IN` when the newest record is open, otherwise `OUT` |
| `hours.today`, `hours.week` | Decimal hours; open shifts count up to now |
| `days_present` | Distinct clock-in days this month |
| `attendance_rate` | Monthly percentage, capped at 100 |
| `week_days_present` | Distinct clock-in days this week |
| `week_working_days` | Mon–Fri days from Monday up to today |
| `week_attendance_rate` | Weekly percentage, capped at 100 |
| `chart` | Seven labels and matching decimal hours for the current week |
| `recent_records` | Newest ten records; `clock_out: null` means still open |
| `attendance_status` | `Late` when clock-in is after 08:00:00, otherwise `Present` |

## Errors

| HTTP code | Body | When |
|---|---|---|
| 401 | `{"error":"Not authenticated"}` | No session and not loopback preview |
| 405 | `{"error":"Method not allowed"}` | Method other than GET |
| 500 | `{"error":"Something went wrong. Please try again."}` | Query or database failure |

Whole-number hours may arrive as `8` rather than `8.0`; the dashboard formats
them for display.

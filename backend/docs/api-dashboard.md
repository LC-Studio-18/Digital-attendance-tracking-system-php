# GET /api/dashboard

Owner: Team 3 (frontend) and Backend 3. All times are SAST (`Africa/Johannesburg`),
formatted as `YYYY-MM-DD HH:mm:ss` with no timezone suffix.

The endpoint is served through the front controller:

```text
GET /index.php?api=dashboard
GET /api/dashboard          (when the web server rewrites /api/* to index.php)
```

`staff_id` is read only from the PHP session. Nothing is read from the URL or body.
Responses are `Content-Type: application/json` and `Cache-Control: no-store`.

## Successful response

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

| Field | Type | Notes |
|---|---|---|
| `staff` | object | First and last name of the signed-in staff member |
| `status` | string | `IN` when the newest record is open, otherwise `OUT` |
| `hours.today`, `hours.week` | number | Decimal hours, 2 d.p. Open shifts count up to now; overnight shifts are split by calendar day. Week starts Monday |
| `days_present` | integer | Distinct days with a clock-in this month |
| `attendance_rate` | number | `days_present` / weekdays so far this month, capped at 100 |
| `week_days_present` | integer | Distinct days with a clock-in this week |
| `week_working_days` | integer | Mon-Fri days from Monday up to today |
| `week_attendance_rate` | number | Weekly percentage, capped at 100 |
| `chart` | object | Seven labels (Mon-Sun) and matching hours for the current week |
| `recent_records` | array | Max 10, newest first by `clock_in`, `[]` if none |
| `record_id` | integer | |
| `clock_in` | string | Never null |
| `clock_out` | string or null | `null` means the shift is still open |
| `hours` | number or null | `null` while the shift is open |
| `is_corrected` | boolean | `true` when an audit log exists for the record |
| `attendance_status` | string | `Late` when clock-in is after 08:00:00, otherwise `Present` |
| `generated_at` | string | Time the response was built |

Whole-number hours may arrive without decimals (`8` rather than `8.0`); format
them in the UI. The frontend converts `chart` to `{ label, value }` points and
uses `week_*` fields for the "This Week" card.

## Errors

Always `{ "error": "message" }`, never raw PHP output.

| HTTP code | When | `error` |
|---|---|---|
| 401 | No valid session and not a loopback preview | `Not authenticated` |
| 405 | Method other than GET | `Method not allowed` |
| 500 | Query, configuration or database failure | `Something went wrong. Please try again.` |

A 405 response also includes `Allow: GET`.

## Local preview

`index.php?api=dashboard&preview=1` from `127.0.0.1` or `::1` returns the sample
payload above without requiring a session or database connection. This is for
UI development only; remote clients cannot enable it.

# Attendance History API Documentation

## 1. Overview

The Attendance History API allows administrators to retrieve historical attendance records using date and employee filters.

**Endpoint:**
`GET /backend/api/admin/attendance-history.php`

**Authentication:** Required (Admin only)

**Response format:** JSON

## 2. Query Parameters

| Parameter | Description | Required |
|---|---|---|
| `date_from` | Filter records from this date (YYYY-MM-DD) | No |
| `date_to` | Filter records up to and including this date (YYYY-MM-DD) | No |
| `employee` | Search by partial employee name or employee number | No |
| `page` | Select the results page | No (defaults to 1) |

Filters can be used individually or together.

## 3. Successful Response

**HTTP 200 OK**

Example:

```json
{
  "records": [
    {
      "record_id": 4,
      "employee_number": "EMP001",
      "first_name": "Test",
      "last_name": "Staff",
      "clock_in": "2026-11-26 08:00:00",
      "clock_out": null,
      "status": "Still IN",
      "duration": null
    }
  ],
  "pagination": {
    "current_page": 1,
    "per_page": 25,
    "total_records": 5,
    "total_pages": 1
  },
  "recent_activity": [
    {
      "time": "2026-11-26 14:09:59",
      "name": "Test Staff",
      "employee_number": "EMP001",
      "action": "Attendance corrected",
      "old_clock_in": "2026-11-26 08:00:00",
      "old_clock_out": "2026-11-26 16:00:00",
      "new_clock_in": "2026-11-26 08:00:00",
      "new_clock_out": "2026-11-26 17:00:00",
      "reason": "Employee forgot to clock out on time"
    },
    {
      "time": "2026-11-26 08:00:00",
      "name": "Test Staff",
      "employee_number": "EMP001",
      "action": "Clocked in",
      "old_clock_in": null,
      "old_clock_out": null,
      "new_clock_in": null,
      "new_clock_out": null,
      "reason": null
    }
  ]
}
```

## 4. Response Fields

### Attendance record

- `record_id`: Unique attendance record ID.
- `employee_number`: Employee identification number.
- `first_name`: Employee's first name.
- `last_name`: Employee's surname.
- `clock_in`: Clock-in date and time.
- `clock_out`: Clock-out date and time, or null if the employee has not clocked out.
- `status`: Attendance status (`Completed` or `Still IN`).
- `duration`: Total attendance duration, or null if the employee is still clocked in.

### Pagination

- `current_page`: Current results page.
- `per_page`: Maximum records per page (25).
- `total_records`: Total number of matching records.
- `total_pages`: Total number of pages.

Results are returned newest first.

### Recent activity

- `recent_activity`: Array containing the five most recent attendance activity events. Returns an empty array (`[]`) when no events exist.
- `time`: Date and time of the activity (`YYYY-MM-DD HH:MM:SS`).
- `name`: Full name of the employee whose attendance was affected.
- `employee_number`: Employee number associated with the activity.
- `action`: Activity description. Possible values:
  - `Clocked in`
  - `Clocked out`
  - `Attendance corrected`
- `old_clock_in`, `old_clock_out`: Times before a correction, or `null` for clock events.
- `new_clock_in`, `new_clock_out`: Corrected times, or `null` for clock events.
- `reason`: The correction reason, or `null` for clock events.

Recent activity is ordered newest first and is independent of the attendance-history filters and pagination.
Correction entries include the before-and-after times and reason used by the Recent Activity details popup.

## 5. HTTP Status Codes

| Status | Description |
|---|---|
| 200 | Request successful |
| 400 | Invalid filter or date range |
| 401 | Authentication required |
| 403 | Access denied – admin privileges required |
| 405 | HTTP method not allowed (GET only) |

## 6. Example Requests

Get all attendance history:

```http
GET /backend/api/admin/attendance-history.php
```

Filter by date:

```http
GET /backend/api/admin/attendance-history.php?date_from=2026-11-25&date_to=2026-11-25
```

Search by employee number:

```http
GET /backend/api/admin/attendance-history.php?employee=EMP001
```

Get page 2:

```http
GET /backend/api/admin/attendance-history.php?page=2
```

## 7. Security

- Only authenticated administrators can access the endpoint.
- Unauthenticated requests return HTTP 401.
- Authenticated staff accounts receive HTTP 403.
- The endpoint accepts GET requests only.
- Prepared statements are used for database filtering.

## 8. Frontend Integration

The Frontend developer can call this endpoint using GET requests and pass the required filters as query parameters.

The endpoint returns attendance records and pagination metadata in JSON format, allowing the frontend to display the history table and pagination controls.
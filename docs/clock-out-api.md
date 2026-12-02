# Clock-out API contract (S2-09B / S2-10B)

`POST clock-out-submit.php` (in `frontend/`, handled by `backend/controllers/clock-out.php`)

Closes the logged-in user's open session, records the clock-out time and saves the duration.

## Request

- Auth: PHP session cookie (user must be logged in)
- Body: `{ "request_token": "<unique string, max 64 chars>" }`
- Use a new token for each user action, and the same token when retrying it.
- The server sets the clock-out time.

## Success: 200

```json
{
  "status": "success",
  "message": "Clock-out recorded.",
  "code": "CLOCK_OUT_RECORDED",
  "data": {
    "record": {
      "record_id": 4,
      "clock_in": "2026-11-26 08:30:15",
      "clock_out": "2026-11-26 17:00:00",
      "duration_seconds": 30585
    }
  }
}
```

A retry with the same token returns the same record with code `CLOCK_ALREADY_RECORDED`.

## Errors

```json
{ "status": "error", "message": "...", "code": "NO_ACTIVE_SESSION" }
```

| HTTP | code                    | When                          |
|------|-------------------------|-------------------------------|
| 400  | `INVALID_REQUEST_TOKEN` | Missing or invalid token      |
| 403  | `TOKEN_USER_MISMATCH`   | Token belongs to another user |
| 405  | `METHOD_NOT_ALLOWED`    | Request was not a POST        |
| 409  | `NO_ACTIVE_SESSION`     | No open session               |
| 500  | `INTERNAL_SERVER_ERROR` | Unexpected server error       |

Not logged in returns 401 as `{ "error": "Unauthenticated", "message": "..." }`.
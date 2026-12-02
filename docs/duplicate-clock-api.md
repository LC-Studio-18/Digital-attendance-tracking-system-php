# Duplicate clock-in / clock-out contract (S2-10B)

Endpoints (in `frontend/`): `POST clock-in-submit.php`, `POST clock-out-submit.php`

Request body: `{ "request_token": "<unique string, max 64 chars>" }`
Generate a new token for every user action, and reuse the same token only when
retrying that same action. All times are SAST (Africa/Johannesburg).

## Response shape

    {
      "status":  "success" | "error",
      "message": "Human-readable text",
      "code":    "MACHINE_READABLE_CODE",
      "data":    { ... }          // only on success, when there is a record
    }

## Codes

| HTTP | code                     | Endpoint  | Meaning                                              |
|------|--------------------------|-----------|------------------------------------------------------|
| 201  | `ATTENDANCE_RECORDED`    | clock-in  | New session opened                                   |
| 200  | `CLOCK_OUT_RECORDED`     | clock-out | Session closed                                       |
| 200  | `CLOCK_ALREADY_RECORDED` | both      | Same request_token retried; original record returned |
| 409  | `ALREADY_CLOCKED_IN`     | clock-in  | User already has an open session                     |
| 409  | `NO_ACTIVE_SESSION`      | clock-out | No open session (never clocked in, or already out)  |
| 400  | `INVALID_REQUEST_TOKEN`  | both      | Missing or invalid request_token                     |
| 403  | `TOKEN_USER_MISMATCH`    | both      | Token belongs to another user                        |
| 405  | `METHOD_NOT_ALLOWED`     | both      | Request was not a POST                               |
| 500  | `REQUEST_FAILED`         | clock-in  | The record could not be saved                        |
| 500  | `INTERNAL_SERVER_ERROR`  | both      | Unexpected server error                              |

## Guarantees

- A user can never have two open sessions. This is enforced by a database
  unique index, not just by application checks.
- If several requests for the same user arrive at the same moment (double-tap,
  two browser tabs), exactly one succeeds and the rest receive a 409.
- Retrying a request with the same `request_token` is safe: it returns the
  original result with HTTP 200 and never creates a second record.

## Not logged in

An unauthenticated request returns HTTP 401 in an older shape:
`{ "error": "Unauthenticated", "message": "..." }`.
Clients should rely on the HTTP status for 401, not on `code`.

## Suggested frontend handling

- `ALREADY_CLOCKED_IN`: refresh the status and show the clocked-in state.
- `NO_ACTIVE_SESSION`: refresh the status and show the clocked-out state.
- Both are expected under double-taps and should not be shown as failures.
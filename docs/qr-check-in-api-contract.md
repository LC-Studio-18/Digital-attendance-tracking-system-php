# QR check-in API contract

**Ticket:** S2-11A
**Team:** frontend6
**Feature branch:** `s2-11a-frontend6-feature/qr-check-in`
**Task:** 2 — integrate the QR check-in API with a duplicate-scan lock.
**Status:** Aligned with the integrated S2-11B endpoint (Team 1 session, Ticket 8
attendance persistence, Ticket 11 QR validation, Team 6 idempotency/envelope).
**Owner:** QR check-in (frontend + backend).
**Purpose:** Fix the request/response shape so the UI can translate error codes
into clear messages without guessing.

The check-in form in `frontend/check-in.php` carries `data-checkin-endpoint`,
built from `BASE_URL`. `frontend/assets/js/check-in.js` POSTs to it.

---

## 1. Endpoint

| Item | Value |
|---|---|
| Method | `POST` |
| Route | `/api/qr-clock-in` (front controller route to `backend/api/attendance/qr-clock-in.php`) |
| Content-Type | `application/json` |
| Accept | `application/json` |
| Auth | Required: an active PHP session with `$_SESSION['staff_id']` |

The staff identity always comes from the session. Any `staff_id`, `user_id` or
`id` field sent by the browser is ignored.

Other methods return `405` with the standard error envelope.

## 2. Request body

```json
{
  "qrToken": "64-character-hex-token",
  "request_token": "stable-idempotency-key"
}
```

Notes:

- `qrToken` is required and must be a non-empty string.
- `request_token` is required and must be 1–64 characters. The browser creates
  it once per check-in action with `StatusStates.makeToken()` (or a local
  fallback) and **reuses the same token on retry**. It is replaced only after a
  successful response, so a lost reply cannot create a second attendance row.
- The QR code may encode either the raw token or the issuer's clock-in URL
  (`<app-url>/clock-in?qrToken=<token>`). The UI extracts the `qrToken` query
  parameter before submitting, and also pre-fills it when that URL is opened.
- The token service accepts 64 lowercase hex characters; anything else returns
  `INVALID_QR`.
- `?qrToken=` on `check-in.php` pre-fills the form but never auto-submits; an
  empty `qrToken=` counts as no token, and repeat submits are ignored while a
  request is in flight.

## 3. Success response — HTTP 201

```json
{
  "status": "success",
  "message": "You have been clocked in successfully.",
  "code": "CLOCKED_IN",
  "data": {
    "record": {
      "record_id": 123,
      "staff_id": 45,
      "clock_in": "2026-11-27 08:00:00",
      "clock_out": null
    },
    "clock_in": "2026-11-27 08:00:00",
    "qr": {
      "site_id": 2,
      "qr_code_id": 9,
      "method": "QR"
    }
  }
}
```

- `record` is the Ticket 8 `AttendanceModel::clockIn()` row.
- `qr` is returned for UI/audit consumers. The shared attendance schema has no
  QR columns, so `site_id` / `qr_code_id` / `method` are **not** persisted in
  `attendance`.
- `clock_in` uses the server-owned SAST timestamp (`Y-m-d H:i:s`).
- A top-level `message`, when present, is shown as the confirmation title.
  Otherwise the UI uses "You're clocked in." The clock-in time from `data` is
  rendered separately in the confirmation card's detail line.

## 4. Replayed request — HTTP 200

If the same `request_token` is sent again by the same staff member, no second
attendance row is created. The existing record is returned:

```json
{
  "status": "success",
  "message": "Attendance already recorded for this request.",
  "code": "CLOCK_ALREADY_RECORDED",
  "data": {
    "record": {
      "record_id": 123,
      "staff_id": 45,
      "request_token": "stable-idempotency-key",
      "clock_in": "2026-11-27 08:00:00",
      "clock_out": null
    }
  }
}
```

The UI treats this exactly like a fresh success: it shows the confirmation and
refreshes attendance status, then discards the token.

## 5. Error responses

Errors use the standard S2-13B envelope. `message` is safe to show to a user;
detailed diagnostics belong in server logs.

```json
{
  "status": "error",
  "message": "This QR code has expired.",
  "code": "EXPIRED_QR"
}
```

| HTTP | `code` | Meaning |
|---|---|---|
| 400 | `INVALID_QR` | Malformed, unknown, or inactive QR token. |
| 400 | `EXPIRED_QR` | QR token is known but past its UTC expiry. |
| 400 | `INVALID_REQUEST_TOKEN` | Missing, empty, or >64-character request token. |
| 401 | `UNAUTHORIZED` | No active session / not logged in. |
| 403 | `TOKEN_USER_MISMATCH` | Request token belongs to a different staff member. |
| 405 | `METHOD_NOT_ALLOWED` | Anything other than `POST`. |
| 409 | `ALREADY_CLOCKED_IN` | The staff member already has an active shift. |
| 500 | `REQUEST_FAILED` | The record was created but the request token could not be bound. |
| 500 | `INTERNAL_SERVER_ERROR` | Unexpected failure; show a generic message. |

The legacy manual-code codes (`INVALID_CODE`, `DUPLICATE_SCAN`, `UNKNOWN_CODE`,
`ALREADY_CHECKED_IN`, `RATE_LIMITED`) are retained in the UI mapping for
backwards compatibility but are not produced by this endpoint.

## 6. Frontend message mapping

If `body.code` is known, the UI uses these messages; otherwise it falls back to
`body.message`, then to a generic message.

| Code | User-facing message |
|---|---|
| `INVALID_QR` | "This QR code is invalid. Check the code and try again." |
| `EXPIRED_QR` | "This QR code has expired. Ask for a new one." |
| `UNAUTHORIZED` | "Please log in first, then try your QR code again." |
| `ALREADY_CLOCKED_IN` | "You are already clocked in." |
| `INVALID_REQUEST_TOKEN` | "The request could not be verified. Please try again." |
| `TOKEN_USER_MISMATCH` | "This request belongs to a different user. Please try again." |
| `CLOCK_ALREADY_RECORDED` | "You are already clocked in." |
| `DUPLICATE_REQUEST` | "This check-in request was already processed. Please check your attendance status." |
| `METHOD_NOT_ALLOWED` | "That check-in method is not supported. Please try again." |
| `REQUEST_FAILED` | "We couldn't clock you in right now. Please try again later." |
| `INTERNAL_SERVER_ERROR` | "We couldn't clock you in right now. Please try again later." |
| `SERVER_ERROR` | "We couldn't clock you in right now. Please try again later." |

Technical detail from a backend `message` (for example `SQLSTATE`, stack traces,
or password text) is never displayed; it is replaced with the generic message
for the mapped code. `retryAfter` is accepted at the top level or inside `data`.

## 7. Shared loading/error/retry and status

- `check-in.js` uses `StatusStates.renderState()` for submission loading and
  error/retry cards, and keeps the existing inline result/confirmation as a
  fallback when the shared script is unavailable.
- The page fetches the live attendance status from `/api/clock-status` and uses
  `data.status === "IN"` as the active clocked-in state. It reads the timestamp
  from `data.timestamp`, falling back to `body.timestamp`,
  `data.attendance.clock_in`, or `data.clock_in`.
- Both `attendance:clock-success` and `attendance:clock-updated` are dispatched
  after a confirmed clock-in with `{ action: 'clock-in', clockInTime }`, so the
  S2-08a dashboard listener and the S2-12A status store can refresh.
- If `window.StatusApi` is loaded, the page also calls
  `StatusApi.getStore('/api/clock-status').refresh()` so every status badge
  updates without a reload.
- If `window.Dashboard` is loaded (S2-08a), the page calls
  `Dashboard.refresh()` and writes the `attendance:clock-success` Web Storage
  marker, which the dashboard's cross-tab `storage` listener already watches.
  All of these hooks are optional, so the page still works when the shared
  scripts are absent.
- After a confirmed clock-in the page re-fetches `/api/clock-status` so the
  status panel immediately reflects the new IN state.

## 8. Example

Request:

```bash
curl -i -X POST http://localhost:8000/api/qr-clock-in \
  -H 'Content-Type: application/json' \
  -H 'Cookie: PHPSESSID=<session>' \
  -d '{"qrToken":"0123456789abcdef0123456789abcdef0123456789abcdef0123456789abcdef","request_token":"a1b2c3d4"}'
```

Success:

```http
HTTP/1.1 201 Created
Content-Type: application/json
```

Error:

```http
HTTP/1.1 409 Conflict
Content-Type: application/json
```

# QR check-in mobile camera test

**Ticket:** S2-11A
**Team:** frontend6
**Feature branch:** `s2-11a-frontend6-feature/qr-check-in`
**Task:** 5 — unit/component tests and physical mobile camera checks.
**Owner:** QR check-in (Ticket 11).
**Purpose:** Verify the real camera path on a phone, because desktop browsers
and the Node scanner tests cannot reproduce mobile permission prompts, the rear
camera, or the OS camera indicator.

The manual QA page is [`frontend/tests/camera-check.html`](../frontend/tests/camera-check.html).
It loads the production `qr-scanner.js`, reports the environment, runs a live
preview, and produces a copyable result report. It never submits a check-in.

---

## 1. Before testing

- The page must be served over **HTTPS** or **localhost**. Phone access to a
  plain `http://<laptop-ip>` address is not a secure context, so `getUserMedia`
  is blocked by the browser. Use a deployed/hosted copy or an HTTPS tunnel.
- Use a phone with a rear camera and a current Chrome (Android) or Safari (iOS).
- Have a QR code ready that encodes either:
  - a 64-character hex token, or
  - `<app-url>/clock-in?qrToken=<token>`.
- Log in as a staff member in the same browser profile; `/check-in.php` needs
  `$_SESSION['staff_id']`.

## 2. Camera page checklist

Open `/tests/camera-check.html` on the phone and record Pass/Fail for
each row in the page's **Record your result** panel.

| Check | Steps | Expected |
|---|---|---|
| Environment | Read the Environment panel | Secure context **yes**, BarcodeDetector **yes**, QR format supported, permission not denied |
| Preview | Tap **Start camera** and accept the prompt | Rear camera preview appears; status says scanning |
| Decode | Point the camera at the QR code | Last decoded code shows the token; preview stops after capture |
| Stop | Tap **Start camera**, then **Stop camera** | Preview stops and the OS camera indicator turns off |
| Permission fallback | Deny the permission prompt | A clear "Camera permission was denied" message appears, and manual entry still works |
| Background | Start the camera, then switch apps or lock the phone | Camera is released (indicator off); returning shows a stopped state |

Use **Copy report** and attach the result to the ticket.

## 3. Full check-in page checklist

Open `/check-in.php` on the same phone.

| Check | Steps | Expected |
|---|---|---|
| Live status | Load the page | Shows "Checking…" then the current IN/OUT state, or a retryable unavailable message |
| Scan | Tap **Start camera**, scan the QR code | Code is placed in the form; the page asks for confirmation instead of auto-submitting |
| Success UI | Tap **Confirm check-in** | Confirmation card shows "You're clocked in." (or the server message) and the server clock-in time |
| Global state | After success, open the dashboard in another tab | Dashboard refresh listener and status badge move to the IN state without a manual reload |
| Duplicate | Submit the same QR again | Friendly "already clocked in" message, not a second attendance row |
| Error mapping | Try an expired/invalid QR | A clear user-facing message appears; no `SQLSTATE`/stack trace is shown |
| Retry token | Cause a network failure, restore the connection, retry | Retry succeeds without creating a second record; the request token is reused |

## 4. Automated coverage

The parts that can run without a device are covered by:

- `tests/qr-scanner.test.js` — permission denial, insecure context, unsupported
  browser/format, duplicate decode window, track release on stop, and late
  stream handling.
- `tests/check-in.test.js` — camera fallback, manual entry, status panel,
  error-code mapping, success confirmation, and global store sync.

Run them with:

```bash
node --test tests/check-in.test.js tests/qr-scanner.test.js
```

Physical-device rows above must be recorded manually; they are not simulated by
the Node tests.

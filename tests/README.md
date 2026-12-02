# QR check-in tests (S2-11A · frontend6 · Task 5)

**Ticket:** S2-11A
**Team:** frontend6
**Feature branch:** `s2-11a-frontend6-feature/qr-check-in`
**Task:** 5 — write unit/component tests and test camera behaviour on a mobile device.

This folder contains the tests for the QR check-in scanner work. Everything here is
new and only exercises the QR check-in files; no other contributor's code is touched.

## What is here

| File | Purpose |
|---|---|
| `fake-dom.js` | Dependency-free stand-ins for the browser APIs used by our scripts. Loads the real browser files in Node's `vm` so we do not need jsdom or a bundler. |
| `qr-scanner.test.js` | Unit tests for `frontend/assets/js/qr-scanner.js`: support detection, permission errors, camera lifecycle, frame decoding, duplicate suppression and detector failures. |
| `check-in.test.js` | Component tests for `frontend/assets/js/check-in.js`: fallback UI, scan-to-form behaviour, local validation, POST hook, success confirmation, backend error-code mapping, global state-store sync and camera cleanup. |
| `camera-check-page.test.js` | Guards the manual mobile QA page wiring: viewport, real scanner script, start/stop and report controls, and device checklist. |
| `../frontend/tests/camera-check.html` | Manual QA page to run on a real phone with the real camera component. |
| `../frontend/tests/camera-check.js` | Controller for that page; reports environment facts and scanner events. |

## Running the automated tests

Requires Node 18+ (uses the built-in `node:test` runner; no `npm install` needed).

From the project root:

```powershell
node --test tests/*.test.js
```

Current result: 36+ tests, all passing (run the command above for the exact
count). They cover the QR-token POST shape, both supported response envelopes,
the success confirmation card and timestamp, QR/S2-13B error-code mapping,
`retryAfter`, technical-detail filtering, clock-in URL/query pre-fill, duplicate
submit protection, malformed/empty tokens, non-JSON replies, and the
compatibility badge-refresh events (`attendance:clock-success` and
`attendance:clock-updated`) with the same detail payload, the S2-08a dashboard /
S2-12A store refresh hooks, the cross-tab storage marker, in addition to the
camera behaviour: page-hide/tab-hide cleanup and stopping during the permission
prompt. The tests use fake cameras and fake detector results, so they are
deterministic and never ask for real permission.

The full physical-device checklist lives in
[`docs/qr-check-in-mobile-test.md`](../docs/qr-check-in-mobile-test.md).

## What the automated tests do not cover

They cannot prove that a physical camera works. For that, use the mobile page.

## Mobile camera check

1. Serve the project over HTTP from the `frontend/` web root, for example:

   ```powershell
   php -S 0.0.0.0:8000 -t frontend
   ```

2. Open `http://<your-computer-ip>:8000/tests/camera-check.html` on your phone.
   Plain HTTP on a phone will **not** grant camera access; use HTTPS (a tunnel
   such as ngrok, or your deployed HTTPS URL) if the phone is not on localhost.
3. Check the Environment panel:
   - Secure context: **yes**
   - BarcodeDetector: **available** (Safari/Firefox will usually say not available)
   - Formats should include `qr_code`
   - Camera permission should change to `granted` after you accept
4. Tap **Start camera** and accept the prompt. The rear camera should be used and
   the preview should appear.
5. Hold any QR code in front of the lens. The decoded value should appear next to
   "Last decoded code", and the log should show a `result` entry.
6. Tap **Stop camera**. The preview clears and the log shows `stopped`; the phone's
   camera indicator should turn off.
7. Revoke camera permission in the browser's site settings, reload, and start
   again. The log should show `error: permission-denied` and a clear message.
8. Open `../check-in.php` on the phone and confirm that blocking the camera
   reveals the manual-entry form with a readable explanation.
9. Fill in **Record your result** on the QA page and tap **Copy report**. Paste
   the report into the ticket with the phone model, OS version and browser.

If BarcodeDetector is unsupported, that is expected on some browsers; the
manual-entry fallback is the intended behaviour there. The generated report
includes the environment facts, pass/fail choices and the full scanner log so a
failure can be reproduced without guessing.

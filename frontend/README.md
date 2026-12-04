# S2-12A Live IN/OUT Badge (PHP + HTML/CSS/JS)

## Run locally with XAMPP
Start Apache and MySQL in XAMPP, then open the frontend through the project root:

    http://localhost/Digital-attendance-tracking-system-php/frontend/index.php

The live badge requires the backend database to be configured and an authenticated PHP session.
To test the frontend without the real backend, start PHP's built-in server from this folder and use the harness:

    php -S localhost:8000
    http://localhost:8000/dev/harness.php

## Files
| File | Purpose |
|---|---|
| `partials/status-badge.php` | `render_status_badge()` - the one reusable markup (`['show_detail' => true]` adds "You are currently Clocked In / Since 08:30") |
| `assets/css/status-badge.css` | The four visual states (LC Attends palette, Inter) |
| `assets/css/status-card.css` | Placeholder dark card + header from the Figma. Replace with S2-04 shared styles |
| `assets/js/status-api.js` | Fetch + response parsing + refresh logic (no DOM) |
| `assets/js/status-badge.js` | Rendering, screen-reader announcements, and retryable read errors |
| `assets/img/lc-favicon.png` | LC logo (page favicon + header mark) |
| `config.php` | Configures the relative S2-12B attendance status endpoint |
| `assets/css/component.css`, `assets/js/status-states.js` | Shared loading/error/retry feedback |
| `dev/stub.php`, `dev/harness.php` | TEMPORARY test tools. Do not commit or deploy. |

## Use on another page (dashboard, S2-23, S2-16B)
    <?php require 'partials/status-badge.php'; ?>
    <link rel="stylesheet" href="assets/css/status-badge.css">
    <link rel="stylesheet" href="assets/css/component.css">
    <script src="assets/js/status-api.js" defer></script>
    <script src="assets/js/status-states.js" defer></script>
    <script src="assets/js/status-badge.js" defer></script>
    ...
    <?php render_status_badge(); ?>

## Hook into the existing clock-in/out code
Call this only after the backend confirms the action succeeded:

    StatusBadge.notifyClockSuccess('in');   // or 'out'

Do not call it when the action fails; the badge then stays as it is.

## Confirmed backend contract

The configured endpoint resolves to `/backend/api/attendance/status.php` under the application root, including when the project is installed in a subdirectory. It uses the active PHP session and accepts GET requests. A successful response contains `status: "success"` and `data.status` (`IN` or `OUT`) plus `data.timestamp` (an ISO 8601 SAST timestamp or `null`). The badge converts timestamps to SAST for display.

The shared loading/error component is used for retryable status-read failures. `StatusStates.postJson()` remains for POST clock actions; it must not be used for this GET endpoint.

Run the frontend response/time-format tests from the project root with `node tests/test_status_api.js`.

## Still to confirm
1. Xneelo deployment path and authenticated-session behavior.
2. Label wording: pill says IN/OUT (ticket); Figma says "Clocked In/Out". Change in `LABELS` in `status-badge.js` if the designer/PO decides otherwise.
3. Figma shows a lime pill for BOTH states; here OUT is white (ink text) so colour also separates the states. Change in `status-badge.css` if the Figma version is required.
4. Mobile Figma frames: layout follows a standard single-column phone layout.

## Contrast (calculated, WCAG AA needs 4.5:1 for text)
| State | Text/background |
|---|---|
| IN (ink on lime) | 12.85:1 |
| OUT (ink on white) | 17.96:1 |
| Checking... (white on teal) | 6.03:1 |
| Status unavailable (ink on white) | 17.96:1 |

## Test results (do not tick Jira subtasks from this table until you have re-run these yourself)
Browser checks were run in headless Chromium against a static copy of the markup, with the status
responses intercepted by the test script. PHP is not installed in the build environment, so the
PHP files, the stub and the harness have NOT been run.

| Test | Result |
|---|---|
| Parsing/format logic (13 cases: IN, OUT, lowercase, missing, null, bad time) | Pass (Node) |
| Loading shows "Checking..." and not IN/OUT | Pass (Chromium, 360px) |
| IN and OUT shown as returned | Pass (Chromium) |
| Unusable data (wrong field, lowercase "in", not JSON) -> "Status unavailable" | Pass (Chromium) |
| Server error on refresh -> "Status unavailable" | Pass (Chromium) |
| Update after success, no page reload | Pass; 0.04 s with an instant mocked response. Re-test with the real endpoint for the 2-second limit |
| Failed clock action leaves badge unchanged, no extra request | Pass for the badge logic. Not tested against your real clock code |
| Two rapid success events -> one request | Pass (Chromium) |
| No horizontal scroll, badge inside card at 360px and 1280px | Pass (Chromium) |
| Greyscale: all four states distinguishable | Pass on screenshots (text + icon + border differ) |
| Contrast ratios | Calculated above |
| Screen reader announcements | Live-region text checked only. Needs a real screen reader (NVDA/VoiceOver) |
| PHP partial, stub, harness, index.php | Not run |
| Real S2-12B endpoint | Not run (blocked) |
| Xneelo test URL | Not run |

## Shared Status Components (loading, success, error, slow, offline)

Reusable UI for any action that calls the server. It shows a loading spinner,
"Slow connection..." after 5 seconds, an offline message, a success message and
an error message with a "Try again" button. Retries are safe: the same
`request_token` is re-sent, so the server records the action only once.

### 1. Include the files

```html
<link rel="stylesheet" href="assets/css/component.css">
<script src="assets/js/status-states.js"></script>
<div id="status-box"></div>
```

Use a dedicated, empty container (`#status-box`). The component replaces its contents.

### 2. Use it

```javascript
const runner = StatusStates.createActionRunner({
  container: document.getElementById('status-box'),
  loadingText: 'Saving...',
  slowText: 'Slow connection...',
  successText: 'Clock-in recorded.',
  errorText: 'Something went wrong. Please try again.',
  offlineText: "You’re offline. Your action was not sent.",
  retryLabel: 'Try again',
  request: ({ token }) => StatusStates.postJson('/backend/api/clock-in.php', {}, token)
});

button.addEventListener('click', () => runner.start());
```

Call `runner.start()` for each new user action. "Try again" is handled for you.

### Options

| Option | Purpose |
|---|---|
| `container` | Element where the states are shown |
| `request` | Function that receives `{ token }` and returns a promise |
| `loadingText`, `slowText`, `successText`, `errorText`, `offlineText`, `retryLabel` | The messages shown to the user |

`successText` can also be a function, e.g. `(res) => res.data.time`.

### Behaviour

- Loading appears after 300 ms; "Slow connection..." after 5 s.
- When offline, "You’re offline" shows and nothing is sent.
- The retry button is disabled while a request is running, so rapid taps send once.
- One `request_token` is created per action and reused on retry. A new one is made only after success.

### Backend contract (S2-13B)

Send `request_token` in the JSON body. Responses look like:

```json
{ "status": "success", "code": "CLOCKED_IN", "message": "Clock-in recorded.", "data": {} }
{ "status": "error", "code": "TOKEN_USER_MISMATCH", "message": "Plain-language message." }
```

`postJson` shows the error `message` on the error card. A retry of an already-saved
request returns `"status": "success"`, so it appears as success.
Use a fixed `successText` rather than `res.message`, since a replayed
response may carry different wording.
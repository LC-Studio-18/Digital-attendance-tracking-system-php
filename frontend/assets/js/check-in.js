/**
 * Check-in page controller for check-in.php.
 *
 * Ticket: S2-11A | Team: frontend6 | Feature: s2-11a-frontend6-feature/qr-check-in
 * Tasks: 2 (API and duplicate lock), 3 (success UI and error mapping),
 *        4 (global clock-in state sync)
 *
 * What it does:
 *  - finds the page elements through `data-checkin-*` hooks,
 *  - turns scanner states and error reasons into visible messages/button states,
 *  - places a scanned QR token into the manual form for user confirmation,
 *  - accepts either a raw token or the clock-in URL encoded in the QR code,
 *  - offers manual entry whenever the camera cannot be used,
 *  - POSTs the token to the configured check-in route and maps API errors,
 *  - shows a structured confirmation only after the backend confirms success.
 *
 * It is loaded after qr-scanner.js and creates one QrScanner instance. The
 * scanner never submits data itself: this file is the only place that decides
 * what a scanned value means for the check-in flow.
 */
(function () {
    'use strict';

    // Element hooks. Using data attributes instead of IDs keeps the markup and
    // behaviour loosely coupled; the guard below exits quietly if any are
    // missing (for example, if the page template changes).
    const status = document.querySelector('[data-checkin-status]');
    const video = document.querySelector('[data-checkin-video]');
    const placeholder = document.querySelector('[data-checkin-placeholder]');
    const cameraButton = document.querySelector('[data-checkin-camera]');
    const stopButton = document.querySelector('[data-checkin-stop]');
    const manualButton = document.querySelector('[data-checkin-manual]');
    const fallback = document.querySelector('[data-checkin-fallback]');
    const fallbackMessage = document.querySelector('[data-checkin-fallback-message]');
    const form = document.querySelector('[data-checkin-form]');
    const codeInput = document.querySelector('[data-checkin-code]');
    const submitButton = document.querySelector('[data-checkin-submit]');
    const result = document.querySelector('[data-checkin-result]');
    const confirmation = document.querySelector('[data-checkin-confirmation]');
    const confirmationTitle = document.querySelector('[data-checkin-confirmation-title]');
    const confirmationDetail = document.querySelector('[data-checkin-confirmation-detail]');
    // Optional shared-component hooks (S2-13A). They are looked up but not
    // required, so the page still works before the shared assets land.
    const feedback = document.querySelector('[data-checkin-feedback]');
    const liveStatus = document.querySelector('[data-checkin-live-status]');
    const statusStates = (typeof window !== 'undefined' && window.StatusStates) || null;

    // All user-facing scanner messages live here so wording stays consistent.
    // Keys match the states/reasons emitted by QrScanner.
    const MESSAGES = {
        idle: 'Ready to scan. Start the camera when you are ready.',
        requesting: 'Requesting camera access…',
        scanning: 'Camera ready. Hold your QR code inside the frame.',
        stopped: 'Camera stopped. Start it again to scan another code.',
        captured: 'QR code captured. Confirm the check-in below.',
        manual: 'Enter the code printed on your staff badge instead.',
        'permission-denied': 'Camera access was blocked. Allow camera access in your browser settings, then try again, or enter your code manually below.',
        'no-camera': 'No camera was found on this device. Enter your code manually below.',
        'camera-busy': 'Your camera is in use by another app. Close it and try again, or enter your code manually below.',
        'camera-unavailable': 'The camera could not be started with the requested settings. Try again, or enter your code manually below.',
        'insecure-context': 'Camera access requires HTTPS or localhost. Enter your code manually below.',
        unsupported: 'This browser cannot scan QR codes with the camera. Enter your code manually below.',
        'unsupported-format': 'This browser cannot detect QR codes with the camera. Enter your code manually below.',
        'camera-error': 'The camera could not be started. Enter your code manually below.',
        'detect-error': 'QR detection stopped unexpectedly. Try again, or enter your code manually below.'
    };

    // User-facing wording for API error codes. The backend sends a safe
    // `message` too, but a known code always wins so wording stays consistent.
    // The older manual-code codes are kept for the draft contract in docs/.
    const ERROR_MESSAGES = {
        // S2-11B QR flow and the documented manual-code fallback.
        INVALID_QR: 'This QR code is invalid. Check the code and try again.',
        EXPIRED_QR: 'This QR code has expired. Ask for a new one.',
        UNAUTHORIZED: 'Please log in first, then try your QR code again.',
        ALREADY_CLOCKED_IN: 'You are already clocked in.',
        ALREADY_CHECKED_IN: 'You are already checked in.',
        INVALID_REQUEST: 'Something went wrong with the request. Please try again.',
        INVALID_CODE: "That code doesn't look right. Check it and try again.",
        DUPLICATE_SCAN: 'That code was just scanned. Please wait a moment before trying again.',
        DUPLICATE_REQUEST: 'This check-in request was already processed. Please check your attendance status.',
        UNKNOWN_CODE: "We couldn't find that code. Ask your supervisor to check it.",
        RATE_LIMITED: 'Too many attempts. Please wait a moment and try again.',
        SERVER_ERROR: "We couldn't clock you in right now. Please try again later.",
        METHOD_NOT_ALLOWED: 'That check-in method is not supported. Please try again.',

        // S2-13B shared API/error-handler codes.
        INTERNAL_SERVER_ERROR: "We couldn't clock you in right now. Please try again later.",
        REQUEST_FAILED: "We couldn't clock you in right now. Please try again later.",
        INVALID_REQUEST_TOKEN: 'The request could not be verified. Please try again.',
        TOKEN_USER_MISMATCH: 'This request belongs to a different user. Please try again.',
        CLOCK_ALREADY_RECORDED: 'You are already clocked in.',
        ATTENDANCE_RECORDED: "You're already recorded for this shift."
    };

    // Raw exception text must never become a user-facing message, even if an
    // endpoint has not adopted the S2-13B sanitising helper yet.
    const TECHNICAL_MESSAGE = /(SQLSTATE|PDOException|Exception:|stack\s*trace|password\s*=|passwd\s*=)/i;

    /** True when backend text contains diagnostics that must not be shown. */
    function isTechnicalMessage(message) {
        return TECHNICAL_MESSAGE.test(String(message || ''));
    }

    /** Returns backend copy only when it is safe to display to a user. */
    function safeBackendMessage(message) {
        const text = String(message || '').trim();
        return text && !isTechnicalMessage(text) ? text : '';
    }

    // Public event/storage names shared with the S2-08a dashboard clock-in card
    // and the S2-12A status store. Keeping them here makes the cross-module
    // contract explicit instead of scattering string literals.
    const CLOCK_SUCCESS_EVENT = 'attendance:clock-success';
    const CLOCK_UPDATED_EVENT = 'attendance:clock-updated';

    // scanner is created at the end of this file; hasCapturedCode lets the
    // "stopped" event know whether to say "captured" or "camera stopped".
    let scanner = null;
    let hasCapturedCode = false;
    // Guards against a second POST while the first one is still in flight.
    let submitting = false;
    // Duplicate-scan lock (task 2): a stable idempotency key for the current
    // check-in action. It is reused when the user retries and replaced only
    // after a successful response, so a slow or lost reply cannot create a
    // second attendance record.
    let requestToken = null;
    let csrfToken = null;

    async function getCsrfToken() {
        if (csrfToken) return csrfToken;
        csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || null;
        return csrfToken;
    }

    if (!status || !video || !placeholder || !cameraButton || !stopButton || !manualButton ||
        !fallback || !fallbackMessage || !form || !codeInput || !submitButton || !result ||
        !confirmation || !confirmationTitle || !confirmationDetail) {
        return;
    }

    /** True when the shared S2-13A loading/error/retry component is available. */
    function hasSharedStates() {
        return Boolean(feedback && statusStates && typeof statusStates.renderState === 'function');
    }

    /** Creates the idempotency key, preferring the shared S2-13A generator. */
    function makeRequestToken() {
        if (statusStates && typeof statusStates.makeToken === 'function') {
            return statusStates.makeToken();
        }
        if (typeof window !== 'undefined' && window.crypto && typeof window.crypto.randomUUID === 'function') {
            return window.crypto.randomUUID();
        }
        return String(Date.now()) + '-' + Math.random().toString(36).slice(2, 10);
    }

    /** Draws a submit state through StatusStates, or returns false when absent. */
    function renderSharedState(options) {
        if (!hasSharedStates()) {
            return false;
        }
        if (options.state === 'loading' || options.state === 'error' || options.state === 'offline') {
            feedback.hidden = false;
        }
        statusStates.renderState(feedback, options);
        return true;
    }

    /** Updates the live status text and its styling state. */
    function setStatus(message, state) {
        status.textContent = message;
        status.dataset.state = state;
    }

    /** Reveals form feedback; data-state controls its colour. */
    function setResult(message, state) {
        result.textContent = message;
        result.dataset.state = state;
        result.hidden = false;
    }

    /** Hides the structured confirmation when a new action starts. */
    function hideConfirmation() {
        confirmation.hidden = true;
        confirmationDetail.hidden = true;
        confirmationDetail.textContent = '';
    }

    /** Shows the confirmed check-in with its timestamp kept separate. */
    function showConfirmation(message, clockInTime) {
        confirmationTitle.textContent = message || "You're clocked in.";
        if (clockInTime) {
            confirmationDetail.textContent = 'Clock-in time: ' + clockInTime;
            confirmationDetail.hidden = false;
        } else {
            confirmationDetail.hidden = true;
        }
        confirmation.hidden = false;
        result.hidden = true;
        if (feedback) {
            feedback.hidden = true;
        }
    }

    /** Opens manual entry and updates the toggle label. */
    function showFallback(message) {
        if (message) {
            fallbackMessage.textContent = message;
        }
        fallback.hidden = false;
        manualButton.textContent = 'Hide manual entry';
    }

    /** Closes manual entry and restores the toggle label. */
    function hideFallback() {
        fallback.hidden = true;
        manualButton.textContent = 'Enter code manually';
    }

    /** Shows only the controls that make sense for the current scanner state. */
    function setCameraControls(state) {
        const busy = state === 'requesting' || state === 'scanning';
        cameraButton.hidden = busy;
        stopButton.hidden = state !== 'scanning';
        cameraButton.textContent = state === 'error' ? 'Try camera again' : 'Start camera';
    }

    /**
     * Called by QrScanner for every lifecycle change. Errors always reveal the
     * manual form so a camera problem never blocks check-in.
     */
    function handleState(state, reason) {
        setCameraControls(state);
        placeholder.hidden = state === 'requesting' || state === 'scanning';

        if (state === 'error') {
            const message = MESSAGES[reason] || MESSAGES['camera-error'];
            setStatus(message, 'error');
            showFallback(MESSAGES.manual);
            return;
        }

        if (state === 'requesting') {
            setStatus(MESSAGES.requesting, 'pending');
            return;
        }

        if (state === 'scanning') {
            setStatus(MESSAGES.scanning, 'scanning');
            return;
        }

        if (state === 'stopped') {
            setStatus(
                hasCapturedCode ? MESSAGES.captured : MESSAGES.stopped,
                hasCapturedCode ? 'success' : 'idle'
            );
            return;
        }

        setStatus(MESSAGES.idle, 'idle');
    }

    /**
     * Accepts either a raw QR token or the clock-in URL that the token issuer
     * encodes in the QR code, e.g. .../clock-in?qrToken=<token>.
     */
    function extractQrToken(rawValue) {
        const trimmed = String(rawValue == null ? '' : rawValue).trim();
        // `*` (not `+`) so an empty qrToken= is caught by local validation
        // instead of being submitted as the whole URL.
        const match = trimmed.match(/[?&]qrToken=([^&#]*)/i);

        if (!match) {
            return trimmed;
        }

        try {
            return decodeURIComponent(match[1]).trim();
        } catch (error) {
            return match[1].trim();
        }
    }

    /** Finds a clock-in timestamp in either supported success envelope. */
    function clockInTimeFrom(body) {
        const data = (body && body.data) || {};
        const record = data.record || {};
        const attendance = data.attendance || {};
        return data.timestamp || data.clock_in_utc || data.clocked_in_at_utc || data.clock_in_time ||
            data.clock_in || record.clock_in || attendance.clock_in || '';
    }

    /**
     * Accepts the canonical S2-12B envelope
     * `{ status, message, code, data: { status, timestamp } }`, the direct
     * `{ status, timestamp }` shape, and the older dashboard shape
     * `{ success, data: { status, attendance: { clock_in } } }`.
     */
    function attendanceStatusFrom(body) {
        const data = (body && body.data) || {};
        const attendance = data.attendance || {};
        let current = data.status;

        // Prefer data.status, then the legacy top-level status. Anything that
        // is not exactly IN or OUT falls back to OUT so the UI never claims a
        // clock-in that the server did not confirm.
        if (current !== 'IN' && current !== 'OUT') {
            current = body && body.status;
        }
        if (current !== 'IN' && current !== 'OUT') {
            current = 'OUT';
        }

        // The timestamp lives in different places depending on which status
        // route version is deployed; try each known field in order.
        return {
            status: current,
            timestamp: data.timestamp || (body && body.timestamp) ||
                attendance.clock_in || data.clock_in || ''
        };
    }

    /** Renders the live IN/OUT panel, using StatusStates for loading/error. */
    function renderLiveStatus(message, state, onRetry) {
        if (!liveStatus) {
            return;
        }

        if (statusStates && typeof statusStates.renderState === 'function') {
            if (state === 'loading' || state === 'success' || state === 'error') {
                statusStates.renderState(liveStatus, {
                    state: state,
                    loadingText: message,
                    successText: message,
                    errorText: message,
                    retryLabel: 'Try again',
                    onRetry: onRetry
                });
                return;
            }
        }

        liveStatus.textContent = message;
    }

    /** Fetches the signed-in staff member's current attendance status. */
    async function loadLiveStatus() {
        if (!liveStatus || !liveStatus.dataset.statusEndpoint) {
            return;
        }

        const endpoint = liveStatus.dataset.statusEndpoint;
        renderLiveStatus('Checking your attendance status…', 'loading');

        try {
            // A plain GET is enough: the session cookie identifies the staff
            // member, exactly like the clock-in POST.
            const response = await fetch(endpoint, {
                method: 'GET',
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json' }
            });

            // Parse defensively; a proxy or error page may not be JSON.
            let body = null;
            try {
                body = await response.json();
            } catch (error) {
                body = null;
            }

            if (!response.ok || !body || typeof body !== 'object' ||
                body.status === 'error' || body.ok === false) {
                throw new Error('Status unavailable');
            }

            const attendance = attendanceStatusFrom(body);
            if (attendance.status === 'IN') {
                // Show the server time next to the state; it is the clock-in
                // time, not a value calculated in the browser.
                renderLiveStatus(
                    attendance.timestamp
                        ? 'You are clocked in. Clock-in time: ' + attendance.timestamp
                        : 'You are clocked in.',
                    'success'
                );
            } else {
                renderLiveStatus(
                    'You are not currently clocked in. Scan a QR code to check in.',
                    'idle'
                );
            }
        } catch (error) {
            // Never guess: an unavailable status is shown as an error with a
            // retry action rather than as OUT.
            renderLiveStatus(
                'Your attendance status is unavailable right now. Please try again.',
                'error',
                loadLiveStatus
            );
        }
    }

    /**
     * Announces a confirmed clock-in to every state consumer in the app.
     *
     * S2-08a/S2-12A do not share a module with this page, so the sync happens
     * through the public contracts they already expose:
     *  - the two attendance events are what the dashboard refresh listener and
     *    StatusApi store subscribe to,
     *  - StatusApi.getStore(...).refresh() updates all live status badges,
     *  - window.Dashboard.refresh() updates the S2-08a clock-in card,
     *  - a localStorage marker lets other open tabs run the same refresh.
     *
     * Every hook is optional and looked up at call time, so the page still works
     * before the shared scripts are merged in.
     */
    function announceClockIn(clockInTime) {
        const detail = { action: 'clock-in', clockInTime: clockInTime };
        const endpoint = liveStatus && liveStatus.dataset.statusEndpoint;

        if (typeof window.CustomEvent === 'function' && typeof window.dispatchEvent === 'function') {
            window.dispatchEvent(new window.CustomEvent(CLOCK_SUCCESS_EVENT, { detail: detail }));
            window.dispatchEvent(new window.CustomEvent(CLOCK_UPDATED_EVENT, { detail: detail }));
        }

        // S2-12A: one shared store backs every status badge on the page.
        if (endpoint && window.StatusApi && typeof window.StatusApi.getStore === 'function') {
            const store = window.StatusApi.getStore(endpoint);
            if (store && typeof store.refresh === 'function') {
                store.refresh();
            }
        }

        // S2-08a: the dashboard exposes its refresh function on window.Dashboard.
        if (window.Dashboard && typeof window.Dashboard.refresh === 'function') {
            window.Dashboard.refresh();
        }

        // Other tabs cannot receive the custom event, so mirror the same key
        // their 'storage' listener already watches. Storage can be blocked
        // (private mode), hence the guard.
        try {
            if (window.localStorage) {
                window.localStorage.setItem(CLOCK_SUCCESS_EVENT, JSON.stringify(detail));
            }
        } catch (error) {
            // A storage failure must never break the confirmation UI.
        }
    }

    /** Handles a scanned QR value: stop the camera, fill the form, ask to confirm. */
    function handleScan(code) {
        hasCapturedCode = true;
        requestToken = null;
        if (scanner) {
            scanner.stop();
        }

        // textContent (not innerHTML) is used everywhere for scanned values.
        codeInput.value = extractQrToken(code);
        result.hidden = true;
        hideConfirmation();
        showFallback(MESSAGES.captured);
        setStatus(MESSAGES.captured, 'success');
        codeInput.focus();
    }

    /** Starts the camera and shows a generic error if start() itself rejects. */
    function startCamera() {
        if (!scanner) {
            return;
        }

        hasCapturedCode = false;
        requestToken = null;
        result.hidden = true;
        hideConfirmation();

        try {
            const started = scanner.start();
            if (started && typeof started.catch === 'function') {
                started.catch(function () {
                    setStatus(MESSAGES['camera-error'], 'error');
                    showFallback(MESSAGES.manual);
                });
            }
        } catch (error) {
            setStatus(MESSAGES['camera-error'], 'error');
            showFallback(MESSAGES.manual);
        }
    }

    /** Releases the camera; also used when the page is being left. */
    function stopCamera() {
        if (scanner) {
            scanner.stop();
        }
    }

    /**
     * POSTs the token to the configured check-in route. Backend services return
     * { ok, code, data }; the proposed { status, data } envelope is accepted as
     * well so the UI keeps working if that shape is adopted later. An empty
     * endpoint returns { pending: true } so no fake success is shown.
     */
    async function submitCheckIn(qrToken, token) {
        const endpoint = form.dataset.checkinEndpoint;

        if (!endpoint) {
            return { pending: true };
        }

        const csrf = await getCsrfToken();
        // Location is required: throws a friendly error (shown with "Try again") if it fails.
        const location = await window.SignInLocation.captureRequired();

        const response = await fetch(endpoint, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf
            },
            body: JSON.stringify(Object.assign({ qrToken: qrToken, request_token: token, method: 'QR' }, location))
        });

        // The contract promises JSON. An HTML 200 from a proxy or a 404 page
        // must not be treated as a successful check-in.
        let body = null;
        try {
            body = await response.json();
        } catch (error) {
            body = null;
        }

        const reportedFailure = body && (body.ok === false || body.status === 'error');

        if (!response.ok || reportedFailure || !body || typeof body !== 'object') {
            const error = new Error(
                safeBackendMessage(body && body.message) || 'Check-in failed. Please try again.'
            );
            error.code = (body && body.code) || (!response.ok ? '' : 'SERVER_ERROR');
            const data = (body && body.data) || {};
            error.retryAfter = (body && body.retryAfter) || data.retryAfter || null;
            error.httpStatus = response.status;
            throw error;
        }

        return {
            message: body.message || "You're clocked in.",
            clockInTime: clockInTimeFrom(body),
            pending: false
        };
    }

    /** Turns an API error into a safe, consistent user-facing message. */
    function messageForError(error) {
        const code = String((error && error.code) || '');
        const backendMessage = (error && error.message) || '';
        let message = ERROR_MESSAGES[code] ||
            safeBackendMessage(backendMessage) ||
            'Check-in failed. Please try again.';

        const retryAfter = Number(error && error.retryAfter);
        if (Number.isFinite(retryAfter) && retryAfter > 0) {
            message += ' Try again in ' + Math.ceil(retryAfter) + ' seconds.';
        }

        return message;
    }

    /** Shows the in-flight state through StatusStates when available. */
    function showCheckingIn() {
        if (renderSharedState({
            state: 'loading',
            loadingText: 'Checking you in…',
            slowText: 'This is taking longer than usual. Please keep this page open.'
        })) {
            result.hidden = true;
            return;
        }

        setResult('Checking in…', 'idle');
    }

    /** Shows a retryable error through StatusStates, or the inline result. */
    function showCheckInError(message, onRetry) {
        if (renderSharedState({
            state: 'error',
            errorText: message,
            retryLabel: 'Try again',
            onRetry: onRetry
        })) {
            result.hidden = true;
            return;
        }

        setResult(message, 'error');
    }

    /**
     * Runs one check-in attempt. `requestToken` is created once per action and
     * reused for every retry; it is discarded only after a confirmed success.
     */
    async function performCheckIn(qrToken) {
        if (submitting) {
            return;
        }

        submitting = true;
        submitButton.disabled = true;
        hideConfirmation();

        if (!requestToken) {
            requestToken = makeRequestToken();
        }
        const activeToken = requestToken;

        showCheckingIn();

        try {
            const response = await submitCheckIn(qrToken, activeToken);

            if (response.pending) {
                requestToken = null;
                setResult('Code ready. Backend check-in will be connected in the next task.', 'idle');
            } else {
                // Success replaces the token so the next check-in gets a new one.
                requestToken = null;
                showConfirmation(response.message, response.clockInTime);
                announceClockIn(response.clockInTime);
                loadLiveStatus();
            }
        } catch (error) {
            // The failed token is intentionally kept for the retry button.
            showCheckInError(messageForError(error), function () {
                performCheckIn(extractQrToken(codeInput.value));
            });
        } finally {
            submitting = false;
            submitButton.disabled = false;
        }
    }

    // Camera controls.
    cameraButton.addEventListener('click', startCamera);
    stopButton.addEventListener('click', function () {
        if (scanner) {
            scanner.stop();
        }
    });

    // Manual toggle: opening it also stops the camera to save battery.
    manualButton.addEventListener('click', function () {
        if (fallback.hidden) {
            showFallback(MESSAGES.manual);
            stopCamera();
            codeInput.focus();
        } else {
            hideFallback();
        }
    });

    // Clear old feedback once the user edits the code. A changed QR value is a
    // new action, so the idempotency key is replaced as well.
    codeInput.addEventListener('input', function () {
        result.hidden = true;
        hideConfirmation();
        if (feedback) {
            feedback.hidden = true;
        }
        requestToken = null;
    });

    // Form submission: validate locally, ignore repeat submits while a request
    // is in flight, and always re-enable the button afterwards.
    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (submitting) {
            return;
        }

        const qrToken = extractQrToken(codeInput.value);
        if (!qrToken) {
            setResult('Enter your check-in code before confirming.', 'error');
            codeInput.focus();
            return;
        }

        await performCheckIn(qrToken);
    });

    // Browsers keep the camera indicator on until tracks stop, so release it
    // when navigating away or when the tab goes into the background.
    window.addEventListener('pagehide', stopCamera);
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            stopCamera();
        }
    });

    // Final wiring: construct the scanner if the component file loaded,
    // otherwise disable the camera button and go straight to manual entry.
    if (typeof window.QrScanner === 'function') {
        scanner = new window.QrScanner(video, {
            onResult: handleScan,
            onStateChange: handleState
        });
    } else {
        cameraButton.hidden = true;
        setStatus(MESSAGES.unsupported, 'error');
        showFallback(MESSAGES.manual);
    }

    // Live IN/OUT status from S2-12B, and refresh hooks emitted after a
    // confirmed check-in so the panel reflects the new state immediately.
    if (liveStatus && liveStatus.dataset.statusEndpoint) {
        loadLiveStatus();
    }
    window.addEventListener(CLOCK_SUCCESS_EVENT, loadLiveStatus);
    window.addEventListener(CLOCK_UPDATED_EVENT, loadLiveStatus);

    // The token issuer encodes .../clock-in?qrToken=<token> in the QR code.
    // Opening that link pre-fills the token for confirmation; it never submits
    // automatically, so a stray visit cannot clock someone in by accident.
    const locationSearch = (window.location && window.location.search) || '';
    const initialToken = extractQrToken(locationSearch);
    if (initialToken) {
        codeInput.value = initialToken;
        result.hidden = true;
        showFallback(MESSAGES.captured);
        setStatus(MESSAGES.captured, 'success');
    }
})();

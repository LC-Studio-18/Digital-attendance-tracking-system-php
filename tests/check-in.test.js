/**
 * Component tests for frontend/assets/js/check-in.js.
 *
 * Ticket: S2-11A | Team: frontend6 | Task: 5 (unit/component tests)
 *
 * These verify that scanner states become the right UI state, that a scanned
 * code is placed in the form for confirmation, and that the POST hook behaves
 * correctly. The later cases cover the two integration points added for Ticket
 * 11: a stable request_token that is reused on retry, and the live IN/OUT panel
 * fed by /api/clock-status in both the canonical and legacy response shapes.
 *
 * Run with: node --test tests/check-in.test.js
 */

'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const { createControllerHarness } = require('./fake-dom');

test('a permission error reveals manual entry with a helpful message', () => {
    const harness = createControllerHarness();

    harness.scanners[0].callbacks.onStateChange('error', 'permission-denied');

    assert.equal(harness.elements.fallback.hidden, false);
    assert.equal(harness.elements.status.dataset.state, 'error');
    assert.match(harness.elements.status.textContent, /blocked/i);
    assert.equal(harness.elements.cameraButton.textContent, 'Try camera again');
});

test('a scanned code stops the camera and fills the confirmation form', () => {
    const harness = createControllerHarness();

    harness.scanners[0].callbacks.onResult('STAFF-9');

    assert.equal(harness.scanners[0].stopCount, 1);
    assert.equal(harness.elements.codeInput.value, 'STAFF-9');
    assert.equal(harness.elements.fallback.hidden, false);
    assert.equal(harness.elements.status.dataset.state, 'success');
});

test('an empty submission is rejected locally without a network call', async () => {
    const harness = createControllerHarness({ endpoint: '/api/check-in.php' });

    await harness.elements.form.emit('submit');

    assert.equal(harness.fetchCalls.length, 0);
    assert.equal(harness.elements.result.dataset.state, 'error');
    assert.match(harness.elements.result.textContent, /Enter your check-in code/);
});

test('a configured endpoint receives a JSON POST with the QR token', async () => {
    const harness = createControllerHarness({ endpoint: '/api/check-in.php' });
    harness.elements.codeInput.value = 'STAFF-42';

    await harness.elements.form.emit('submit');

    assert.equal(harness.fetchCalls.length, 1);
    assert.equal(harness.fetchCalls[0].url, '/api/check-in.php');
    assert.equal(harness.fetchCalls[0].init.method, 'POST');
    const sentBody = JSON.parse(harness.fetchCalls[0].init.body);
    assert.equal(sentBody.qrToken, 'STAFF-42');
    assert.equal(sentBody.request_token, 'request-token-1');
    assert.equal(sentBody.location_status, 'captured');
    assert.equal(sentBody.latitude, -33.9249);
    assert.equal(harness.elements.confirmation.hidden, false);
    assert.match(harness.elements.confirmationTitle.textContent, /clocked in/i);
    assert.match(harness.elements.confirmationDetail.textContent, /2026-11-27 08:00:00/);
    assert.equal(harness.elements.result.hidden, true);
    assert.equal(harness.elements.submitButton.disabled, false);
    // Both names are emitted: S2-08a/Dashboard listens for either, and
    // StatusApi's refresh listener uses attendance:clock-success.
    assert.equal(harness.dispatchedEvents.length, 2);
    assert.deepEqual(harness.dispatchedEvents.map((event) => event.type), [
        'attendance:clock-success',
        'attendance:clock-updated'
    ]);
    assert.equal(harness.dispatchedEvents[0].detail.action, 'clock-in');
    assert.equal(harness.dispatchedEvents[0].detail.clockInTime, '2026-11-27 08:00:00');
    assert.deepEqual(harness.dispatchedEvents[1].detail, harness.dispatchedEvents[0].detail);
});

test('a successful check-in syncs the global clock-in state store', async () => {
    const harness = createControllerHarness({
        endpoint: '/api/check-in.php',
        statusEndpoint: '/api/clock-status',
        statusApi: true,
        dashboard: true
    });
    harness.elements.codeInput.value = 'token';

    await harness.elements.form.emit('submit');

    // S2-12A: every badge backed by the shared status store refreshes once.
    assert.deepEqual(harness.storeRefreshes, ['/api/clock-status']);
    // S2-08a: the dashboard clock-in card refreshes without a page reload.
    assert.equal(harness.dashboardRefreshes, 1);
    // Other tabs receive the refresh marker their storage listener watches.
    const stored = JSON.parse(harness.localStorageWrites['attendance:clock-success']);
    assert.equal(stored.action, 'clock-in');
    assert.equal(stored.clockInTime, '2026-11-27 08:00:00');
});

test('the proposed status/data envelope is also accepted', async () => {
    const harness = createControllerHarness({
        endpoint: '/api/check-in.php',
        fetchImpl: async () => ({
            ok: true,
            json: async () => ({
                status: 'success',
                data: { id: 9, clock_in_utc: '2026-11-27T08:00:00Z' }
            })
        })
    });
    harness.elements.codeInput.value = 'token-9';

    await harness.elements.form.emit('submit');

    assert.equal(harness.elements.confirmation.hidden, false);
    assert.match(harness.elements.confirmationTitle.textContent, /clocked in/i);
    assert.match(harness.elements.confirmationDetail.textContent, /2026-11-27T08:00:00Z/);
});

test('a backend error message is shown instead of a fake success', async () => {
    const harness = createControllerHarness({
        endpoint: '/api/check-in.php',
        fetchImpl: async () => ({
            ok: false,
            json: async () => ({ message: 'This code was already used.' })
        })
    });
    harness.elements.codeInput.value = 'STAFF-42';

    await harness.elements.form.emit('submit');

    assert.equal(harness.elements.result.dataset.state, 'error');
    assert.match(harness.elements.result.textContent, /already used/);
    assert.equal(harness.elements.submitButton.disabled, false);
    assert.equal(harness.dispatchedEvents.length, 0);
});


test('a backend error message is shown instead of a fake success', async () => {
    const harness = createControllerHarness({
        endpoint: '/api/check-in.php',
        fetchImpl: async () => ({
            ok: false,
            json: async () => ({ message: 'This code was already used.' })
        })
    });
    harness.elements.codeInput.value = 'STAFF-42';

    await harness.elements.form.emit('submit');

    assert.equal(harness.elements.result.dataset.state, 'error');
    assert.match(harness.elements.result.textContent, /already used/);
    assert.equal(harness.elements.submitButton.disabled, false);
    assert.equal(harness.dispatchedEvents.length, 0);
});


test('QR-specific error codes map to friendly messages', async () => {
    const cases = [
        ['INVALID_QR', 400, /invalid/i],
        ['EXPIRED_QR', 400, /expired/i],
        ['UNAUTHORIZED', 401, /log in first/i],
        ['ALREADY_CLOCKED_IN', 409, /already clocked in/i],
        ['METHOD_NOT_ALLOWED', 405, /not supported/i],
        ['INTERNAL_SERVER_ERROR', 500, /try again later/i],
        ['REQUEST_FAILED', 500, /couldn't clock you in/i],
        ['INVALID_REQUEST_TOKEN', 400, /could not be verified/i],
        ['TOKEN_USER_MISMATCH', 403, /different user/i],
        ['CLOCK_ALREADY_RECORDED', 409, /already clocked in/i],
        ['DUPLICATE_REQUEST', 409, /already processed|attendance status/i]
    ];

    for (const [code, status, pattern] of cases) {
        const harness = createControllerHarness({
            endpoint: '/api/check-in.php',
            fetchImpl: async () => ({
                ok: false,
                status,
                json: async () => ({ ok: false, code, message: 'Raw backend detail.' })
            })
        });
        harness.elements.codeInput.value = 'token';

        await harness.elements.form.emit('submit');

        assert.equal(harness.elements.result.dataset.state, 'error', code);
        assert.match(harness.elements.result.textContent, pattern, code);
        assert.equal(harness.dispatchedEvents.length, 0, code);
    }
});

test('a status:error body is a failure even when HTTP reports success', async () => {
    const harness = createControllerHarness({
        endpoint: '/api/check-in.php',
        fetchImpl: async () => ({
            ok: true,
            status: 200,
            json: async () => ({
                status: 'error',
                code: 'EXPIRED_QR',
                message: 'This QR code has expired.'
            })
        })
    });
    harness.elements.codeInput.value = 'token';

    await harness.elements.form.emit('submit');

    assert.equal(harness.elements.result.dataset.state, 'error');
    assert.match(harness.elements.result.textContent, /expired/i);
});

test('retryAfter is shown in the rate-limit message', async () => {
    const harness = createControllerHarness({
        endpoint: '/api/check-in.php',
        fetchImpl: async () => ({
            ok: false,
            status: 429,
            json: async () => ({
                ok: false,
                code: 'RATE_LIMITED',
                message: 'Too many attempts.',
                retryAfter: 25
            })
        })
    });
    harness.elements.codeInput.value = 'token';

    await harness.elements.form.emit('submit');

    assert.match(harness.elements.result.textContent, /Try again in 25 seconds/);
});

test('a scanned clock-in URL is reduced to its qrToken', () => {
    const harness = createControllerHarness();

    harness.scanners[0].callbacks.onResult(
        'https://attendance.example.com/clock-in?qrToken=abc123%2Ddef'
    );

    assert.equal(harness.elements.codeInput.value, 'abc123-def');
});

test('a qrToken query parameter pre-fills the form without submitting', async () => {
    const harness = createControllerHarness({
        endpoint: '/api/check-in.php',
        search: '?qrToken=from-url'
    });

    assert.equal(harness.elements.codeInput.value, 'from-url');
    assert.equal(harness.elements.fallback.hidden, false);
    assert.equal(harness.fetchCalls.length, 0);
});

test('no endpoint yet shows a pending message and makes no request', async () => {
    const harness = createControllerHarness();
    harness.elements.codeInput.value = 'STAFF-7';

    await harness.elements.form.emit('submit');

    assert.equal(harness.fetchCalls.length, 0);
    assert.match(harness.elements.result.textContent, /Backend check-in will be connected/);
});

test('manual toggle opens the form, stops the camera and focuses the input', async () => {
    const harness = createControllerHarness();

    await harness.elements.manualButton.emit('click');

    assert.equal(harness.elements.fallback.hidden, false);
    assert.equal(harness.scanners[0].stopCount, 1);
    assert.equal(harness.elements.codeInput.focused, true);
});

test('leaving the page releases the camera', () => {
    const harness = createControllerHarness();

    harness.windowEvents.pagehide();

    assert.equal(harness.scanners[0].stopCount, 1);
});

test('hiding the tab releases the camera', () => {
    const harness = createControllerHarness();

    harness.sandbox.document.hidden = true;
    harness.documentEvents.visibilitychange();

    assert.equal(harness.scanners[0].stopCount, 1);
});

test('a missing scanner component disables camera use and offers manual entry', () => {
    const harness = createControllerHarness({ scannerAvailable: false });

    assert.equal(harness.elements.cameraButton.hidden, true);
    assert.equal(harness.elements.fallback.hidden, false);
    assert.equal(harness.elements.status.dataset.state, 'error');
    assert.match(harness.elements.status.textContent, /cannot scan/i);
});

test('a second submit is ignored while the first request is in flight', async () => {
    const harness = createControllerHarness({ endpoint: '/api/check-in.php' });
    harness.elements.codeInput.value = 'token';

    const first = harness.elements.form.emit('submit');
    const second = harness.elements.form.emit('submit');
    await Promise.all([first, second]);

    assert.equal(harness.fetchCalls.length, 1);
    assert.equal(harness.elements.submitButton.disabled, false);
});

test('an empty qrToken query parameter does not pre-fill with the URL', () => {
    const harness = createControllerHarness({ search: '?qrToken=' });

    assert.equal(harness.elements.codeInput.value, '');
    assert.equal(harness.elements.fallback.hidden, true);
});

test('a URL with a malformed percent escape keeps the raw token', () => {
    const harness = createControllerHarness();

    harness.scanners[0].callbacks.onResult(
        'https://attendance.example.com/clock-in?qrToken=%E0%A4%A'
    );

    assert.equal(harness.elements.codeInput.value, '%E0%A4%A');
});

test('a server success message is shown instead of the generic text', async () => {
    const harness = createControllerHarness({
        endpoint: '/api/check-in.php',
        fetchImpl: async () => ({
            ok: true,
            status: 201,
            json: async () => ({
                ok: true,
                message: 'Welcome back, Alice.',
                data: { clocked_in_at_utc: '2026-11-27 08:00:00' }
            })
        })
    });
    harness.elements.codeInput.value = 'token';

    await harness.elements.form.emit('submit');

    assert.equal(harness.elements.confirmation.hidden, false);
    assert.match(harness.elements.confirmationTitle.textContent, /Welcome back, Alice/);
    assert.match(harness.elements.confirmationDetail.textContent, /2026-11-27 08:00:00/);
    assert.equal(harness.elements.result.hidden, true);
});

test('a non-JSON error reply falls back to a generic message', async () => {
    const harness = createControllerHarness({
        endpoint: '/api/check-in.php',
        fetchImpl: async () => ({
            ok: false,
            status: 500,
            json: async () => { throw new Error('not JSON'); }
        })
    });
    harness.elements.codeInput.value = 'token';

    await harness.elements.form.emit('submit');

    assert.equal(harness.elements.result.dataset.state, 'error');
    assert.match(harness.elements.result.textContent, /Check-in failed/);
});

test('a pending endpoint shows no confirmation and dispatches no refresh event', async () => {
    const harness = createControllerHarness();
    harness.elements.codeInput.value = 'STAFF-7';

    await harness.elements.form.emit('submit');

    assert.equal(harness.elements.confirmation.hidden, true);
    assert.match(harness.elements.result.textContent, /Backend check-in will be connected/);
    assert.equal(harness.dispatchedEvents.length, 0);
});

test('a non-JSON success reply is treated as a failure with a friendly message', async () => {
    const harness = createControllerHarness({
        endpoint: '/api/check-in.php',
        fetchImpl: async () => ({
            ok: true,
            status: 200,
            json: async () => { throw new Error('not JSON'); }
        })
    });
    harness.elements.codeInput.value = 'token';

    await harness.elements.form.emit('submit');

    assert.equal(harness.elements.result.dataset.state, 'error');
    assert.match(harness.elements.result.textContent, /couldn't clock you in/i);
    assert.equal(harness.elements.confirmation.hidden, true);
    assert.equal(harness.dispatchedEvents.length, 0);
});

test('technical backend details never become user-facing messages', async () => {
    const harness = createControllerHarness({
        endpoint: '/api/check-in.php',
        fetchImpl: async () => ({
            ok: false,
            status: 500,
            json: async () => ({
                ok: false,
                code: 'SERVER_ERROR',
                message: 'SQLSTATE[HY000]: PDOException: password=secret'
            })
        })
    });
    harness.elements.codeInput.value = 'token';

    await harness.elements.form.emit('submit');

    assert.match(harness.elements.result.textContent, /couldn't clock you in/i);
    assert.doesNotMatch(harness.elements.result.textContent, /SQLSTATE|PDOException|password=/i);
});

test('retryAfter inside data is shown in the rate-limit message', async () => {
    const harness = createControllerHarness({
        endpoint: '/api/check-in.php',
        fetchImpl: async () => ({
            ok: false,
            status: 429,
            json: async () => ({
                ok: false,
                code: 'RATE_LIMITED',
                message: 'Too many attempts.',
                data: { retryAfter: 8 }
            })
        })
    });
    harness.elements.codeInput.value = 'token';

    await harness.elements.form.emit('submit');

    assert.match(harness.elements.result.textContent, /Try again in 8 seconds/);
});

test('editing the code hides a previous confirmation', async () => {
    const harness = createControllerHarness({ endpoint: '/api/check-in.php' });
    harness.elements.codeInput.value = 'token';
    await harness.elements.form.emit('submit');
    assert.equal(harness.elements.confirmation.hidden, false);

    await harness.elements.codeInput.emit('input');

    assert.equal(harness.elements.confirmation.hidden, true);
    assert.equal(harness.elements.confirmationDetail.textContent, '');
});

// Idempotency: the browser must keep the same request_token across retries of
// the same action, so a lost response cannot create a second attendance row.
test('a failed request reuses its request_token on retry and replaces it after success', async () => {
    let attempt = 0;
    const harness = createControllerHarness({
        endpoint: '/api/check-in.php',
        fetchImpl: async () => {
            attempt += 1;
            if (attempt === 1) {
                return {
                    ok: false,
                    status: 500,
                    json: async () => ({
                        status: 'error',
                        code: 'REQUEST_FAILED',
                        message: 'Unable to process your request right now.'
                    })
                };
            }
            return {
                ok: true,
                status: 201,
                json: async () => ({
                    status: 'success',
                    code: 'CLOCKED_IN',
                    message: 'You have been clocked in successfully.',
                    data: { clock_in: '2026-11-27 08:00:00' }
                })
            };
        }
    });
    harness.elements.codeInput.value = 'token';

    await harness.elements.form.emit('submit');
    const first = JSON.parse(harness.fetchCalls[0].init.body);
    assert.equal(first.request_token, 'request-token-1');

    // No edit between attempts: the retry must reuse the same key.
    await harness.elements.form.emit('submit');
    const second = JSON.parse(harness.fetchCalls[1].init.body);
    assert.equal(second.request_token, 'request-token-1');

    // A new action after success gets a fresh key.
    harness.elements.codeInput.value = 'another-token';
    await harness.elements.form.emit('submit');
    const third = JSON.parse(harness.fetchCalls[2].init.body);
    assert.equal(third.request_token, 'request-token-2');
});

// A changed QR value is a different action, so it must not reuse the old key.
test('editing the QR value after a failure starts a new request_token', async () => {
    const harness = createControllerHarness({
        endpoint: '/api/check-in.php',
        fetchImpl: async () => ({
            ok: false,
            status: 500,
            json: async () => ({ status: 'error', code: 'REQUEST_FAILED', message: 'Try again.' })
        })
    });
    harness.elements.codeInput.value = 'token';
    await harness.elements.form.emit('submit');
    assert.equal(JSON.parse(harness.fetchCalls[0].init.body).request_token, 'request-token-1');

    harness.elements.codeInput.value = 'different-token';
    await harness.elements.codeInput.emit('input');
    await harness.elements.form.emit('submit');

    assert.equal(JSON.parse(harness.fetchCalls[1].init.body).request_token, 'request-token-2');
});

// Ticket 8 status contract: data.status "IN" is the active clocked-in state and
// data.timestamp is the server-owned clock-in time.
test('the live status panel treats canonical data.status IN as clocked in', async () => {
    const harness = createControllerHarness({
        statusEndpoint: '/api/clock-status',
        fetchImpl: async () => ({
            ok: true,
            status: 200,
            json: async () => ({
                status: 'success',
                message: 'Attendance status retrieved successfully.',
                code: 'ATTENDANCE_STATUS_RETRIEVED',
                data: {
                    status: 'IN',
                    timestamp: '2026-11-26T08:00:00+02:00'
                }
            })
        })
    });

    await new Promise((resolve) => setImmediate(resolve));

    assert.equal(harness.fetchCalls[0].url, '/api/clock-status');
    assert.equal(harness.fetchCalls[0].init.method, 'GET');
    assert.match(harness.elements.liveStatus.textContent, /clocked in/i);
    assert.match(harness.elements.liveStatus.textContent, /2026-11-26T08:00:00\+02:00/);
});

// The integrated /api/clock-status route still returns the older dashboard
// shape, so the controller must read it without breaking the canonical one.
test('the live status panel also reads the legacy attendance shape', async () => {
    const harness = createControllerHarness({
        statusEndpoint: '/api/clock-status',
        fetchImpl: async () => ({
            ok: true,
            status: 200,
            json: async () => ({
                success: true,
                data: {
                    status: 'IN',
                    attendance: { clock_in: '2026-11-27 08:00:00' }
                }
            })
        })
    });

    await new Promise((resolve) => setImmediate(resolve));

    assert.match(harness.elements.liveStatus.textContent, /clocked in/i);
    assert.match(harness.elements.liveStatus.textContent, /2026-11-27 08:00:00/);
});

test('an OUT status does not claim the user is clocked in', async () => {
    const harness = createControllerHarness({
        statusEndpoint: '/api/clock-status',
        fetchImpl: async () => ({
            ok: true,
            status: 200,
            json: async () => ({
                status: 'success',
                code: 'ATTENDANCE_STATUS_RETRIEVED',
                data: { status: 'OUT', timestamp: null }
            })
        })
    });

    await new Promise((resolve) => setImmediate(resolve));

    assert.match(harness.elements.liveStatus.textContent, /not currently clocked in/i);
    assert.doesNotMatch(harness.elements.liveStatus.textContent, /clock-in time/i);
});

test('a failed status request shows a retryable unavailable message', async () => {
    const harness = createControllerHarness({
        statusEndpoint: '/api/clock-status',
        fetchImpl: async () => ({
            ok: false,
            status: 401,
            json: async () => ({ status: 'error', message: 'Not authenticated' })
        })
    });

    await new Promise((resolve) => setImmediate(resolve));

    assert.match(harness.elements.liveStatus.textContent, /unavailable/i);
});

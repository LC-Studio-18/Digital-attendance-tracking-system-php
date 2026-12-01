/**
 * Component tests for frontend/assets/js/check-in.js.
 *
 * These verify that scanner states become the right UI state, that a scanned
 * code is placed in the form for confirmation, and that the POST hook behaves
 * correctly. Run with: node --test tests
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
    assert.deepEqual(JSON.parse(harness.fetchCalls[0].init.body), { qrToken: 'STAFF-42' });
    assert.equal(harness.elements.confirmation.hidden, false);
    assert.match(harness.elements.confirmationTitle.textContent, /clocked in/i);
    assert.match(harness.elements.confirmationDetail.textContent, /2026-11-27 08:00:00/);
    assert.equal(harness.elements.result.hidden, true);
    assert.equal(harness.elements.submitButton.disabled, false);
    // Compatibility bridge: emit both names until S2-08a/store owners confirm the canonical event.
    assert.equal(harness.dispatchedEvents.length, 2);
    assert.deepEqual(harness.dispatchedEvents.map((event) => event.type), [
        'attendance:clock-success',
        'attendance:clock-updated'
    ]);
    assert.equal(harness.dispatchedEvents[0].detail.action, 'clock-in');
    assert.equal(harness.dispatchedEvents[0].detail.clockInTime, '2026-11-27 08:00:00');
    assert.deepEqual(harness.dispatchedEvents[1].detail, harness.dispatchedEvents[0].detail);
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

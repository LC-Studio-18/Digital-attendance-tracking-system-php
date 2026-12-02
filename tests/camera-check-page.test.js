/**
 * Guards the manual mobile camera QA page.
 *
 * Ticket: S2-11A | Team: frontend6 | Task: 5 (mobile camera checks)
 *
 * The real camera path cannot run in Node, but the page that testers use must
 * keep loading the production scanner and expose the controls the mobile
 * checklist depends on. This test fails if that wiring is accidentally removed.
 *
 * Run with: node --test tests/camera-check-page.test.js
 */

'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const ROOT = path.resolve(__dirname, '..');
const HTML = fs.readFileSync(
    path.join(ROOT, 'frontend/tests/camera-check.html'),
    'utf8'
);
const SCRIPT = fs.readFileSync(
    path.join(ROOT, 'frontend/tests/camera-check.js'),
    'utf8'
);

test('mobile camera page is responsive and loads the real scanner', () => {
    assert.match(HTML, /<meta name="viewport" content="width=device-width, initial-scale=1">/);
    assert.match(HTML, /src="\.\.\/assets\/js\/qr-scanner\.js"/);
    assert.match(HTML, /src="camera-check\.js"/);
});

test('mobile camera page exposes the start/stop and result controls', () => {
    for (const id of [
        'qr-checkin-test-start',
        'qr-checkin-test-stop',
        'qr-checkin-test-video',
        'qr-checkin-test-code',
        'qr-checkin-test-copy',
        'qr-checkin-test-report'
    ]) {
        assert.match(HTML, new RegExp('id="' + id + '"'), id);
    }
});

test('mobile camera page keeps the device checklist and fallback guidance', () => {
    assert.match(HTML, /Mobile checklist/);
    assert.match(HTML, /Denied permission reveals manual entry/i);
    assert.match(HTML, /Record your result/i);
    assert.match(SCRIPT, /new\s+window\.QrScanner/);
    assert.match(SCRIPT, /Copy report|buildReport/);
});

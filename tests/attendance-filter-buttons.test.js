'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const page = fs.readFileSync(
    path.join(__dirname, '../frontend/pages/admin/history.php'),
    'utf8'
);
const script = fs.readFileSync(
    path.join(__dirname, '../frontend/assets/js/pages/attendance-history.js'),
    'utf8'
);
const styles = fs.readFileSync(
    path.join(__dirname, '../frontend/assets/css/pages/attendance-history.css'),
    'utf8'
);

test('attendance summary buttons are enabled and expose their selected state', () => {
    assert.match(page, /data-status="onsite" aria-pressed="false"/);
    assert.match(page, /data-status="" aria-pressed="false"/);
    assert.match(page, /data-status="offsite" aria-pressed="false"/);
    assert.doesNotMatch(page, /data-status="(?:onsite|offsite)" disabled/);
});

test('attendance summary buttons update the status filter', () => {
    assert.match(script, /pill\.dataset\.status/);
    assert.match(script, /go\(\{ status: pill\.dataset\.status, page: 1 \}\)/);
    assert.match(script, /status: "status"/);
});

test('attendance filter controls are enabled and wired to the API', () => {
    assert.match(page, /id="department" name="department"/);
    assert.match(page, /id="status" name="status"/);
    assert.match(page, /id="clock-in-time" name="clock_in_time"/);
    assert.match(page, /id="clock-out-time" name="clock_out_time"/);
    assert.doesNotMatch(page, /(?:department|status|clock-in-time|clock-out-time)[^>]*disabled/);
    assert.match(script, /clock_in_time: element\("clock-in-time"\)\.value/);
    assert.match(script, /clock_out_time: element\("clock-out-time"\)\.value/);
    assert.match(script, /department: "",\s*status: "",\s*clock_in_time: "",\s*clock_out_time: ""/);
});

test('date range popup is positioned relative to its trigger', () => {
    assert.match(styles, /\.range\{position:relative\}/);
    assert.match(styles, /#rangePanel\{[\s\S]*?position:absolute/);
    assert.match(styles, /width:min\(435px,calc\(100vw - 24px\)\)/);
});

test('date range popup uses the mobile viewport width', () => {
    assert.match(
        styles,
        /@media \(max-width:639px\)\{[\s\S]*?#rangePanel\{[\s\S]*?left:50%;[\s\S]*?width:min\(435px,calc\(100vw - 24px\)\);[\s\S]*?transform:translateX\(-50%\)/
    );
});

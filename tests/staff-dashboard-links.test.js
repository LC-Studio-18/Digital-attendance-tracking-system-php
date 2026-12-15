'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const navigation = fs.readFileSync(
    path.join(__dirname, '../frontend/includes/navigation.php'),
    'utf8'
);
const dashboard = fs.readFileSync(
    path.join(__dirname, '../frontend/assets/js/pages/employee-dashboard.js'),
    'utf8'
);

test('mobile logout appears in the profile dropdown only', () => {
    assert.doesNotMatch(navigation, /bottom-navigation__link--logout/);
    assert.match(navigation, /profile-dropdown__logout/);
});

test('employee dashboard links point to real destinations', () => {
    assert.match(dashboard, /href="pages\/staff\/attendance-log\.php"/);
    assert.match(dashboard, /href="mailto:lcattends@gmail\.com\?subject=HR%20Assistance"/);
});

test('employee dashboard renders recorded clock-in location', () => {
    assert.match(dashboard, /Clock-in Location/);
    assert.match(dashboard, /location\.status === "captured"/);
});

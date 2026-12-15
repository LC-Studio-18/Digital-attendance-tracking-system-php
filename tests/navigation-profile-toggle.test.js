'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const pages = [
    'frontend/dashboard-admin.php',
    'frontend/check-in.php',
    'frontend/pages/clock-in.php',
    'frontend/pages/clock-out.php',
    'frontend/pages/admin/history.php',
    'frontend/pages/admin/staff-directory.php',
    'frontend/pages/staff/attendance-log.php',
    'frontend/pages/staff/dashboard.php'
];

test('every shared-navigation page loads the profile toggle script', () => {
    for (const relativePath of pages) {
        const page = fs.readFileSync(path.join(__dirname, '..', relativePath), 'utf8');
        assert.match(
            page,
            /assets\/js\/pages\/navigation\.js/,
            `${relativePath} is missing navigation.js`
        );
    }
});

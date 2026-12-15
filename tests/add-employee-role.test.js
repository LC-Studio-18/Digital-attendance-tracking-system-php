'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const modal = fs.readFileSync(
    path.join(__dirname, '../frontend/includes/add-employee-modal.php'),
    'utf8'
);
const script = fs.readFileSync(
    path.join(__dirname, '../frontend/assets/js/pages/admin-staff.js'),
    'utf8'
);
const endpoint = fs.readFileSync(
    path.join(__dirname, '../backend/api/auth/admin/create-staff.php'),
    'utf8'
);

test('add employee form offers staff and admin roles', () => {
    assert.match(modal, /id="role"[\s\S]*?<option value="staff" selected>Staff<\/option>/);
    assert.match(modal, /<option value="admin">Admin<\/option>/);
});

test('add employee client submits the selected role', () => {
    assert.match(script, /const role = \(document\.getElementById\('role'\)\?\.value \|\| ''\)\.trim\(\)/);
    assert.match(script, /\['staff', 'admin'\]\.includes\(role\)/);
    assert.match(script, /department,\s*role/);
});

test('add employee endpoint accepts staff and admin roles', () => {
    assert.match(endpoint, /!in_array\(\$role, \['staff', 'admin'\], true\)/);
});

'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('path');

const page = fs.readFileSync(
    path.join(__dirname, '../frontend/pages/admin/staff-directory.php'),
    'utf8'
);
const script = fs.readFileSync(
    path.join(__dirname, '../frontend/assets/js/pages/admin-staff.js'),
    'utf8'
);
const endpoint = fs.readFileSync(
    path.join(__dirname, '../backend/api/auth/admin/delete-staff.php'),
    'utf8'
);

test('inactive staff accounts expose a delete confirmation modal', () => {
    assert.match(page, /id="staff-delete-modal"/);
    assert.match(script, /data-delete-staff-id/);
    assert.match(script, /openDeleteModal/);
    assert.match(page, /deactivate-button\.css\?v=<\?php echo filemtime/);
});

test('delete endpoint requires an inactive account without attendance history', () => {
    assert.match(endpoint, /\(int\) \$staff\['is_active'\] !== 0/);
    assert.match(endpoint, /attendance_count/);
    assert.match(endpoint, /audit_count/);
    assert.match(endpoint, /cannot be deleted/);
});

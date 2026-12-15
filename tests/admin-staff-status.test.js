'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const page = fs.readFileSync(
    path.join(__dirname, '../frontend/dashboard-admin.php'),
    'utf8'
);
const navigation = fs.readFileSync(
    path.join(__dirname, '../frontend/includes/navigation.php'),
    'utf8'
);
const script = fs.readFileSync(
    path.join(__dirname, '../frontend/assets/js/pages/admin-staff.js'),
    'utf8'
);
const endpoint = fs.readFileSync(
    path.join(__dirname, '../backend/api/auth/admin/deactivate-staff.php'),
    'utf8'
);

test('admin dashboard has one attendance log action', () => {
    assert.equal(
        (page.match(/href="pages\/admin\/history\.php"/g) || []).length,
        1
    );
});

test('mobile logout remains in the profile dropdown only', () => {
    assert.doesNotMatch(navigation, /bottom-navigation__link--logout/);
    assert.match(navigation, /profile-dropdown__logout/);
});

test('staff status action supports deactivate and reactivate', () => {
    assert.match(script, /isInactive \? 'Reactivate' : 'Deactivate'/);
    assert.match(script, /sendStaffStatusRequest\(staffId, !isActive\)/);
    assert.match(endpoint, /\$isActive/);
    assert.match(endpoint, /Staff member reactivated\./);
});

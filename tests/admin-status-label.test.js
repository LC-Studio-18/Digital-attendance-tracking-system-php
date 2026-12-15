'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const script = fs.readFileSync(
    path.join(__dirname, '../frontend/assets/js/pages/dashboard-admin.js'),
    'utf8'
);
const page = fs.readFileSync(
    path.join(__dirname, '../frontend/dashboard-admin.php'),
    'utf8'
);

test('admin dashboard uses Clocked Out for completed sessions', () => {
    assert.match(script, /absent:'Clocked Out'/);
    assert.match(page, /data-t="absent"[^>]*>[\s\S]*?Clocked Out/);
    assert.doesNotMatch(page, /data-t="absent"[^>]*>[\s\S]*?(?:Absent|Clocked In)/);
});

test('admin dashboard loads the latest status script', () => {
    assert.match(
        page,
        /assets\/js\/pages\/dashboard-admin\.js\?v=<\?php echo filemtime/
    );
});

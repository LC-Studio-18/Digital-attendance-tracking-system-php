'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const page = fs.readFileSync(
    path.join(__dirname, '../frontend/login.php'),
    'utf8'
);
const script = fs.readFileSync(
    path.join(__dirname, '../frontend/assets/js/pages/password-toggle.js'),
    'utf8'
);

test('login page renders one custom password toggle', () => {
    assert.equal(
        (page.match(/id="togglePasswordBtn"/g) || []).length,
        1
    );
});

test('browser-native password reveal icon is hidden', () => {
    assert.match(
        page,
        /\.login-input\[type="password"\]::-ms-reveal\s*\{\s*display:\s*none;\s*\}/
    );
});

test('password toggle changes the input type independently', () => {
    assert.match(page, /src="\.\/assets\/js\/pages\/password-toggle\.js"/);
    assert.match(script, /passwordInput\.type = isHidden \? 'text' : 'password'/);
    assert.match(script, /toggleButton\.classList\.toggle\('is-visible', isHidden\)/);
});

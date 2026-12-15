'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const loginApi = fs.readFileSync(
    path.join(__dirname, '../backend/api/auth/login.php'),
    'utf8'
);

test('login rate limit allows five failed attempts', () => {
    assert.match(loginApi, /const LOGIN_MAX_ATTEMPTS = 5;/);
    assert.match(
        loginApi,
        /fetchColumn\(\)\s*>=\s*LOGIN_MAX_ATTEMPTS/
    );
});

test('login rate limit waits five minutes', () => {
    assert.match(loginApi, /const LOGIN_LOCKOUT_MINUTES = 5;/);
    assert.match(loginApi, /INTERVAL ' \. LOGIN_LOCKOUT_MINUTES \. ' MINUTE/);
    assert.match(loginApi, /Try again in ' \. LOGIN_LOCKOUT_MINUTES \. ' minutes\./);
    assert.doesNotMatch(loginApi, /INTERVAL 15 MINUTE|Try again in 15 minutes\./);
});

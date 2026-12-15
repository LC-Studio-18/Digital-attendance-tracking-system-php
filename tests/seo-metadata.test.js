'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('path');

const login = fs.readFileSync(
    path.join(__dirname, '../frontend/login.php'),
    'utf8'
);
const forgot = fs.readFileSync(
    path.join(__dirname, '../frontend/pages/auth/forgot-password.php'),
    'utf8'
);
const reset = fs.readFileSync(
    path.join(__dirname, '../frontend/pages/auth/reset-password.php'),
    'utf8'
);
const robots = fs.readFileSync(
    path.join(__dirname, '../frontend/robots.txt'),
    'utf8'
);

test('authentication pages use descriptive titles and shared SEO metadata', () => {
    assert.match(login, /<title>Sign In \| LC Attends Staff Attendance Portal<\/title>/);
    assert.match(login, /renderSeoMetadata\(/);
    assert.match(forgot, /<title>Forgot Password \| LC Attends<\/title>/);
    assert.match(reset, /<title>Create New Password \| LC Attends<\/title>/);
});

test('private application routes are excluded from search indexing', () => {
    assert.match(robots, /Disallow: \/frontend\/pages\//);
    assert.match(robots, /Disallow: \/frontend\/dashboard-admin\.php/);
    assert.match(robots, /Allow: \/frontend\/login\.php/);
});

test('SEO metadata includes favicon and touch icon links', () => {
    assert.match(login, /renderSeoMetadata\(/);
    const helper = fs.readFileSync(
        path.join(__dirname, '../frontend/includes/seo.php'),
        'utf8'
    );
    assert.match(helper, /rel="icon" type="image\/png" sizes="32x32"/);
    assert.match(helper, /rel="apple-touch-icon"/);
    assert.match(helper, /lc-favicon\.png/);
});

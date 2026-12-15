'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const handler = fs.readFileSync(
    path.join(__dirname, '../backend/forgot-password.php'),
    'utf8'
);
const mailer = fs.readFileSync(
    path.join(__dirname, '../backend/includes/password-reset-mailer.php'),
    'utf8'
);

test('password reset uses a real email send result', () => {
    assert.match(handler, /sendPasswordResetEmail\(\$credentials, \$email, \$resetUrl\)/);
    assert.match(handler, /throw new RuntimeException\('Password reset email could not be sent\.'\)/);
});

test('password reset mailer supports SMTP and hosted mail fallback', () => {
    assert.match(mailer, /\$smtpConfigured/);
    assert.match(mailer, /\$mailer->send\(\)/);
    assert.match(mailer, /function_exists\('mail'\)/);
    assert.match(mailer, /mail\(\$recipient, \$subject, \$body, implode\("\\r\\n", \$headers\)\)/);
});

test('password reset email contains tappable HTML and plain-text links', () => {
    assert.match(mailer, /target="_blank" rel="noopener noreferrer"/);
    assert.match(mailer, /\$safeResetUrl \. '<\/a><\/p>'/);
    assert.match(mailer, /\$textBody = 'Use this link to reset your password\. It expires in 30 minutes:'/);
});

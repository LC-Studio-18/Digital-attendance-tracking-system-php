'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const historyPage = fs.readFileSync(
    path.join(__dirname, '../frontend/pages/admin/history.php'),
    'utf8'
);

test('attendance export feedback loads before the export handler', () => {
    const feedbackPosition = historyPage.indexOf(
        'assets/js/pages/export-feedback.js'
    );
    const exportPosition = historyPage.indexOf(
        'assets/js/pages/export-csv.js'
    );

    assert.notEqual(feedbackPosition, -1);
    assert.notEqual(exportPosition, -1);
    assert.ok(
        feedbackPosition < exportPosition,
        'export-feedback.js must initialize before export-csv.js'
    );
});

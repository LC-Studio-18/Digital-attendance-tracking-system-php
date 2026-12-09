const assert = require('assert');
const fs = require('fs');
const path = require('path');
const vm = require('vm');

const source = fs.readFileSync(
  path.join(__dirname, '..', 'frontend', 'assets', 'js', 'status-api.js'),
  'utf8'
);
const window = { addEventListener: function () {} };
vm.runInNewContext(source, { window: window });

const api = window.StatusApi;

assert.strictEqual(api.parseStatus({
  status: 'success',
  data: { status: 'IN', timestamp: '2026-12-04T08:30:00+02:00' }
}), 'IN');
assert.strictEqual(api.parseStatus({
  status: 'success',
  data: { status: 'OUT', timestamp: null }
}), 'OUT');
assert.strictEqual(api.parseStatus({ status: 'success', statusValue: 'IN' }), null);
assert.strictEqual(api.parseStatus({
  status: 'error',
  data: { status: 'IN' }
}), null);
assert.strictEqual(api.parseStatus({
  status: 'success',
  data: { status: 'UNKNOWN' }
}), null);

assert.strictEqual(api.formatSince('2026-12-04T08:30:00Z'), '10:30');
assert.strictEqual(api.formatSince('2026-12-04 08:30:00'), '08:30');
assert.strictEqual(api.formatSince('8:30'), '08:30');
assert.strictEqual(api.formatSince(null), null);
assert.strictEqual(api.formatSince('not a timestamp'), null);
assert.strictEqual(api.formatDate('2026-12-04T08:30:00Z'), '04 Dec 2026');
assert.strictEqual(api.formatDate('2026-12-04 23:30:00'), '04 Dec 2026');
assert.strictEqual(api.formatDate(null), null);

console.log('status-api tests passed');

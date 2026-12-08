const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

const SOURCE = fs.readFileSync(
  path.join(__dirname, '..', 'frontend', 'assets', 'js', 'geolocation.js'), 'utf8');

function load(geolocation, extra = {}) {
  const sandbox = {
    navigator: geolocation ? { geolocation } : {},
    setTimeout, clearTimeout,
    ...extra
  };
  sandbox.window = sandbox;
  vm.createContext(sandbox);
  vm.runInContext(SOURCE, sandbox);
  return sandbox.SignInLocation;
}

test('captures and rounds a position', async () => {
  const geo = { getCurrentPosition: (ok) =>
    ok({ coords: { latitude: -33.924912345678, longitude: 18.4241, accuracy: 12.345 } }) };
  const r = await load(geo).capture();
  assert.equal(r.location_status, 'captured');
  assert.equal(r.latitude, -33.92491235);
  assert.equal(r.location_accuracy_m, 12.35);
});

test('maps error codes to statuses', async () => {
  for (const [code, status] of [[1, 'denied'], [3, 'timeout'], [2, 'unavailable']]) {
    const geo = { getCurrentPosition: (ok, fail) => fail({ code }) };
    assert.equal((await load(geo).capture()).location_status, status);
  }
});

test('unavailable when the browser has no geolocation', async () => {
  assert.equal((await load(null).capture()).location_status, 'unavailable');
});

test('unavailable on an insecure context', async () => {
  const geo = { getCurrentPosition: () => assert.fail('must not be called') };
  const r = await load(geo, { isSecureContext: false }).capture();
  assert.equal(r.location_status, 'unavailable');
});

test('captureRequired rejects with a user message when not captured', async () => {
  const geo = { getCurrentPosition: (ok, fail) => fail({ code: 1 }) };
  await assert.rejects(load(geo).captureRequired(),
    (e) => e.code === 'LOCATION_DENIED' && /blocked/i.test(e.userMessage));
});
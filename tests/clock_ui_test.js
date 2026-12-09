// S2-10A UI guard tests. No dependencies. Run from the project root:
//   node --test tests/clock_ui_test.js
const test = require("node:test");
const assert = require("node:assert");
const fs = require("node:fs");
const path = require("node:path");
const vm = require("node:vm");

const read = (name) => fs.readFileSync(path.join(__dirname, "../frontend/assets/js", name), "utf8");
const wait = (ms = 20) => new Promise((resolve) => setTimeout(resolve, ms));

function element() {
  const listeners = {};
  return {
    hidden: false, disabled: false, open: false, textContent: "", innerHTML: "",
    parentElement: { hidden: false },
    addEventListener(type, fn) { (listeners[type] ||= []).push(fn); },
    emit(type) { (listeners[type] || []).forEach((fn) => fn({ preventDefault() {} })); },
    showModal() { this.open = true; },
    close() { this.open = false; this.emit("close"); },
    setAttribute() {}, focus() {}, replaceChildren() { this.innerHTML = ""; },
    querySelector() { return null; },
  };
}

// Loads a page script against a fake page and a fake server.
function load(script, server) {
  const elements = {};
  const byId = (id) => (elements[id] ||= element());
  const page = { posts: 0, redirects: [], timers: [], byId };
  const documentListeners = {};
  const document = {
    visibilityState: "visible",
    getElementById: byId,
    querySelector: () => ({ content: "test-csrf" }),
    querySelectorAll: () => [],
    addEventListener(type, fn) { documentListeners[type] = fn; },
  };
  const window = {
    location: { replace: (url) => page.redirects.push(url) },
    addEventListener() {},
    navigator: { onLine: true },
    SignInLocation: {
      captureRequired: async () => ({
        latitude: -33.9249,
        longitude: 18.4241,
        location_accuracy_m: 10,
        location_status: "captured",
      }),
    },
    crypto: globalThis.crypto,
    setTimeout, clearTimeout,
  };
  const reply = (status, body) => ({ ok: status < 400, status, json: async () => body });
  const fetch = async (url, options = {}) => {
    if (options.method === "POST") {
      page.posts += 1;
      await wait(30);
      return reply(...server.post());
    }
    if (server.statusGate) await server.statusGate;
    return reply(200, { status: "success", data: { status: server.status, attendance: { clock_in: "2026-12-02 08:00:00" } } });
  };
  const context = vm.createContext({
    window, document, fetch, AbortController, Intl, Date, console, clearTimeout,
    SignInLocation: window.SignInLocation,
    setInterval: () => 0,
    // Long timers (redirects, request timeouts) are recorded, not waited for.
    setTimeout: (fn, ms) => (ms >= 3000 ? page.timers.push({ fn, ms }) : setTimeout(fn, ms)),
  });
  vm.runInContext(read("status-states.js"), context);
  context.StatusStates = window.StatusStates;
  vm.runInContext(read(script), context);
  page.returnToTab = () => documentListeners.visibilitychange();
  return page;
}

const record = { clock_in: "2026-12-02 08:00:00", clock_out: "2026-12-02 17:00:00", duration_seconds: 32400 };
const success = () => [200, { status: "success", data: { record } }];
const conflict = (code) => () => [409, { status: "error", code, message: "Conflict" }];

for (const [kind, ready] of [["in", "OUT"], ["out", "IN"]]) {
  const script = `clock-${kind}.js`;
  const buttonId = `clock-${kind}-button`;

  test(`clock-${kind}: button stays locked until status is loaded`, async () => {
    let release;
    const server = { status: ready, statusGate: new Promise((r) => (release = r)), post: success };
    const page = load(script, server);
    await wait();
    assert.strictEqual(page.byId(buttonId).disabled, true);
    release();
    await wait();
    assert.strictEqual(page.byId(buttonId).disabled, false);
  });

  test(`clock-${kind}: rapid clicks send one request`, async () => {
    const server = { status: ready, post: success };
    const page = load(script, server);
    await wait();
    page.byId(buttonId).emit("click");
    for (let i = 0; i < 10; i++) page.byId("confirm-button").emit("click");
    assert.strictEqual(page.byId(buttonId).disabled, true);
    await wait(80);
    assert.strictEqual(page.posts, 1);
  });

  test(`clock-${kind}: success screen resyncs after a change elsewhere`, async () => {
    const server = { status: ready, post: success };
    const page = load(script, server);
    await wait();
    page.byId(buttonId).emit("click");
    page.byId("confirm-button").emit("click");
    await wait(80);
    server.status = ready; // changed back in another tab
    page.returnToTab();
    await wait();
    assert.strictEqual(page.byId("success-panel").hidden, true);
    assert.strictEqual(page.byId(buttonId).disabled, false);
  });
}

test("clock-in: a 409 shows a message and the clocked-in state", async () => {
  const server = { status: "OUT", post: conflict("ALREADY_CLOCKED_IN") };
  const page = load("clock-in.js", server);
  await wait();
  page.byId("clock-in-button").emit("click");
  server.status = "IN";
  page.byId("confirm-button").emit("click");
  await wait(80);
  assert.strictEqual(page.byId("success-panel").hidden, false);
  assert.match(page.byId("sync-notice").textContent, /already clocked in/);
});

test("clock-out: a 409 shows a message, then syncs without a click", async () => {
  const server = { status: "IN", post: conflict("NO_ACTIVE_SESSION") };
  const page = load("clock-out.js", server);
  await wait();
  page.byId("clock-out-button").emit("click");
  page.byId("confirm-button").emit("click");
  await wait(400);
  assert.match(page.byId("status-box").innerHTML, /no active clock-in session/);
  page.timers.filter((t) => t.ms === 3000).forEach((t) => t.fn());
  assert.deepStrictEqual(page.redirects, ["pages/clock-in.php"]);
});
/**
 * Minimal browser test doubles for the QR check-in browser scripts.
 *
 * Ticket: S2-11A | Team: frontend6 | Task: 5 (test support)
 *
 * Why this exists: qr-scanner.js and check-in.js are plain browser scripts with
 * no framework or bundler. Instead of adding a heavyweight dependency (jsdom),
 * this file runs them in Node's `vm` with small stubs for the browser APIs they
 * actually use. That keeps the tests fast and dependency-free.
 *
 * Exports two harness builders:
 *  - createScannerHarness(): loads qr-scanner.js with a fake camera/detector.
 *  - createControllerHarness(): loads check-in.js with fake page elements.
 */

'use strict';

const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

const PROJECT_ROOT = path.resolve(__dirname, '..');
const SCANNER_SOURCE = fs.readFileSync(
    path.join(PROJECT_ROOT, 'frontend/assets/js/qr-scanner.js'),
    'utf8'
);
const CONTROLLER_SOURCE = fs.readFileSync(
    path.join(PROJECT_ROOT, 'frontend/assets/js/check-in.js'),
    'utf8'
);

/** Small stand-in for a DOM element: attributes, listeners, text and visibility. */
class FakeElement {
    constructor(tagName = 'div') {
        this.tagName = tagName.toUpperCase();
        this.dataset = {};
        this.hidden = false;
        this.textContent = '';
        this.value = '';
        this.disabled = false;
        this.focused = false;
        this._listeners = new Map();
    }

    addEventListener(type, handler) {
        if (!this._listeners.has(type)) {
            this._listeners.set(type, []);
        }
        this._listeners.get(type).push(handler);
    }

    /** Calls listeners; async so the controller's submit handler can settle. */
    async emit(type, event = {}) {
        const eventObject = Object.assign({ preventDefault() {} }, event);
        for (const handler of this._listeners.get(type) || []) {
            await handler(eventObject);
        }
    }

    focus() {
        this.focused = true;
    }

    setAttribute(name, value) {
        this[name] = value;
    }

    getAttribute(name) {
        return this[name];
    }
}

/** Video stub with the readyState/size properties the scanner reads. */
class FakeVideo extends FakeElement {
    constructor() {
        super('video');
        this.srcObject = null;
        this.muted = false;
        this.playsInline = false;
        this.readyState = 2; // HAVE_CURRENT_DATA
        this.videoWidth = 640;
        this.videoHeight = 480;
    }

    play() {
        return Promise.resolve();
    }
}

/** Canvas stub; records drawImage calls so tests can confirm frames are copied. */
class FakeCanvas extends FakeElement {
    constructor() {
        super('canvas');
        this.width = 0;
        this.height = 0;
        this.drawCalls = 0;
        this.context = {
            drawImage: () => {
                this.drawCalls += 1;
            }
        };
    }

    getContext() {
        return this.context;
    }
}

/** A MediaStream with one track whose stop() is observable. */
class FakeTrack {
    constructor() {
        this.stopped = false;
    }

    stop() {
        this.stopped = true;
    }
}

class FakeStream {
    constructor() {
        this.tracks = [new FakeTrack()];
    }

    getTracks() {
        return this.tracks;
    }
}

/**
 * Manual animation-frame queue. Tests call run() to advance exactly one frame
 * instead of waiting on real time, which keeps detection tests deterministic.
 */
function createFrameScheduler() {
    let nextId = 1;
    const queued = new Map();

    return {
        requestAnimationFrame(callback) {
            const id = nextId;
            nextId += 1;
            queued.set(id, callback);
            return id;
        },
        cancelAnimationFrame(id) {
            queued.delete(id);
        },
        pending() {
            return queued.size;
        },
        async run(timestamp = 1000) {
            const callbacks = [...queued.values()];
            queued.clear();
            for (const callback of callbacks) {
                await callback(timestamp);
            }
        }
    };
}

/**
 * Loads qr-scanner.js into a fake browser and returns handles for assertions.
 * Options: secure, supported, formats, detectionResults, detectionError,
 * getUserMedia, and video.
 */
function createScannerHarness(options = {}) {
    const {
        secure = true,
        supported = true,
        formats = ['qr_code'],
        detectionResults = [],
        detectionError = null,
        getUserMedia = null,
        video = new FakeVideo()
    } = options;

    const frames = createFrameScheduler();
    const events = [];
    const stream = new FakeStream();
    let now = 0;
    let getUserMediaCalls = 0;

    // A controllable clock makes the duplicate-scan window testable.
    const Clock = class extends Date {
        static now() {
            return now;
        }
    };

    class BarcodeDetectorStub {
        constructor(config) {
            this.config = config;
        }

        static async getSupportedFormats() {
            return formats;
        }

        async detect() {
            if (detectionError) {
                throw detectionError;
            }
            return detectionResults;
        }
    }

    const sandbox = {
        console,
        Date: Clock,
        HTMLVideoElement: FakeVideo,
        isSecureContext: secure,
        navigator: {
            mediaDevices: {
                getUserMedia: async (constraints) => {
                    getUserMediaCalls += 1;
                    if (getUserMedia) {
                        return getUserMedia(constraints, stream);
                    }
                    return stream;
                }
            }
        },
        document: {
            createElement: (tagName) => (
                tagName === 'canvas' ? new FakeCanvas() : new FakeElement(tagName)
            )
        },
        requestAnimationFrame: frames.requestAnimationFrame,
        cancelAnimationFrame: frames.cancelAnimationFrame
    };

    if (supported) {
        sandbox.BarcodeDetector = BarcodeDetectorStub;
    }

    // The scripts use `window` both as a global and as the export target.
    sandbox.window = sandbox;
    vm.createContext(sandbox);
    vm.runInContext(SCANNER_SOURCE, sandbox);

    const scanner = new sandbox.QrScanner(video, {
        onResult: (code) => events.push({ type: 'result', code }),
        onStateChange: (state, reason) => events.push({ type: 'state', state, reason })
    });

    return {
        sandbox,
        scanner,
        video,
        stream,
        frames,
        events,
        getUserMediaCalls: () => getUserMediaCalls,
        advance: (milliseconds) => {
            now += milliseconds;
        }
    };
}

// data-checkin-* hooks used by check-in.js, mapped to friendly test keys.
const SELECTORS = {
    status: '[data-checkin-status]',
    video: '[data-checkin-video]',
    placeholder: '[data-checkin-placeholder]',
    cameraButton: '[data-checkin-camera]',
    stopButton: '[data-checkin-stop]',
    manualButton: '[data-checkin-manual]',
    fallback: '[data-checkin-fallback]',
    fallbackMessage: '[data-checkin-fallback-message]',
    form: '[data-checkin-form]',
    codeInput: '[data-checkin-code]',
    submitButton: '[data-checkin-submit]',
    result: '[data-checkin-result]',
    confirmation: '[data-checkin-confirmation]',
    confirmationTitle: '[data-checkin-confirmation-title]',
    confirmationDetail: '[data-checkin-confirmation-detail]',
    feedback: '[data-checkin-feedback]',
    liveStatus: '[data-checkin-live-status]'
};

/**
 * Loads check-in.js into a fake page and returns handles for assertions.
 *
 * Options:
 *  - scannerAvailable: whether window.QrScanner is defined.
 *  - endpoint: value written to data-checkin-endpoint (empty means "no backend").
 *  - search: location.search used to test ?qrToken= prefill.
 *  - fetchImpl: async (url, init) => response stub; calls are recorded in
 *    fetchCalls so tests can inspect the POST body and request_token.
 *  - statusEndpoint: value written to data-status-endpoint. When set, the
 *    controller fetches it on load and after a successful clock-in.
 */
function createControllerHarness(options = {}) {
    const {
        scannerAvailable = true,
        endpoint = '',
        search = '',
        fetchImpl = null,
        statusEndpoint = '',
        statusApi = false,
        dashboard = false,
        location = 'captured'      // NEW: 'captured', or 'denied' | 'unavailable' | 'timeout'
    } = options;

    const bySelector = new Map();
    const elements = {};

    for (const [key, selector] of Object.entries(SELECTORS)) {
        const element = new FakeElement('div');
        bySelector.set(selector, element);
        elements[key] = element;
    }

    // Mirror the initial HTML: these three elements start with `hidden`.
    elements.status.dataset.state = 'idle';
    elements.result.dataset.state = 'idle';
    elements.result.hidden = true;
    elements.confirmation.dataset.state = 'success';
    elements.confirmation.hidden = true;
    elements.confirmationDetail.hidden = true;
    elements.fallback.hidden = true;
    elements.stopButton.hidden = true;
    elements.form.dataset.checkinEndpoint = endpoint;
    // Shared S2-13A feedback card and the live status panel are optional in the
    // real page; the harness still exposes them so their fallback behaviour is
    // testable.
    elements.feedback.hidden = true;
    elements.liveStatus.dataset.statusEndpoint = statusEndpoint;

    // Deterministic request tokens: each call to crypto.randomUUID() advances
    // the counter, so tests can assert when a token is reused vs replaced.
    let uuidCounter = 0;
    const scanners = [];

    class StubScanner {
        constructor(video, callbacks) {
            this.video = video;
            this.callbacks = callbacks;
            this.stopCount = 0;
            scanners.push(this);
        }

        async start() {
            this.callbacks.onStateChange('requesting');
            this.callbacks.onStateChange('scanning');
        }

        stop() {
            this.stopCount += 1;
            this.callbacks.onStateChange('stopped');
        }
    }

    const fetchCalls = [];
    const fetchStub = async (url, init) => {
        fetchCalls.push({ url, init });
        if (fetchImpl) {
            return fetchImpl(url, init);
        }
        return {
            ok: true,
            status: 201,
            json: async () => ({
                ok: true,
                code: 'CLOCKED_IN',
                data: {
                    id: 123,
                    user_id: 45,
                    clocked_in_at_utc: '2026-11-27 08:00:00'
                }
            })
        };
    };

    const windowEvents = {};
    const documentEvents = {};
    const dispatchedEvents = [];
    const storeRefreshes = [];
    const localStorageWrites = {};

    // Minimal Web Storage stub so tests can assert the cross-tab refresh marker
    // without depending on Node globals.
    const localStorageStub = {
        setItem: (key, value) => {
            localStorageWrites[key] = String(value);
        },
        getItem: (key) => (Object.prototype.hasOwnProperty.call(localStorageWrites, key)
            ? localStorageWrites[key]
            : null),
        removeItem: (key) => {
            delete localStorageWrites[key];
        }
    };

    const sandbox = {
        console,
        crypto: {
            randomUUID: () => {
                uuidCounter += 1;
                return 'request-token-' + uuidCounter;
            }
        },
        localStorage: localStorageStub,
        document: {
            hidden: false,
            querySelector: (selector) => bySelector.get(selector) || null,
            addEventListener: (type, handler) => {
                documentEvents[type] = handler;
            }
        },
        fetch: fetchStub,
        location: { search: search },
        CustomEvent: class CustomEvent {
            constructor(type, options) {
                this.type = type;
                this.detail = (options && options.detail) || null;
            }
        },
        dispatchEvent: (event) => {
            dispatchedEvents.push(event);
        },
        addEventListener: (type, handler) => {
            windowEvents[type] = handler;
        }
    };

    // Optional shared stores. They are only present when a test asks for them,
    // which also proves the controller works when S2-08a/S2-12A are absent.
    if (statusApi) {
        sandbox.StatusApi = {
            getStore: (storeEndpoint) => ({
                refresh: () => storeRefreshes.push(storeEndpoint)
            })
        };
    }
    if (dashboard) {
        sandbox.Dashboard = {
            refreshes: 0,
            refresh: function () {
                this.refreshes += 1;
                return undefined;
            }
        };
    }

    if (scannerAvailable) {
        sandbox.QrScanner = StubScanner;
    }
    sandbox.SignInLocation = {
        captureRequired: async function () {
            if (location !== 'captured') {
                const error = new Error('Location unavailable');
                error.userMessage = 'Location unavailable';
                error.code = 'LOCATION_' + location.toUpperCase();
                throw error;
            }
            return {
                latitude: -33.9249,
                longitude: 18.4241,
                location_accuracy_m: 10,
                location_status: 'captured'
            };
        }
    };
    sandbox.window = sandbox;

    vm.createContext(sandbox);
    vm.runInContext(CONTROLLER_SOURCE, sandbox);

    return {
        elements,
        scanners,
        fetchCalls,
        windowEvents,
        documentEvents,
        dispatchedEvents,
        storeRefreshes,
        localStorageWrites,
        get dashboardRefreshes() {
            return sandbox.Dashboard ? sandbox.Dashboard.refreshes : 0;
        },
        sandbox
    };
}

module.exports = {
    FakeElement,
    FakeVideo,
    FakeCanvas,
    FakeStream,
    createFrameScheduler,
    createScannerHarness,
    createControllerHarness
};

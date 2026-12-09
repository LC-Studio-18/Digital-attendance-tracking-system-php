/**
 * status-api.js  (S2-12A)  - API layer only. No DOM code here.
 *
 * One store per endpoint, shared by every badge on the page, so several
 * badges never trigger duplicate requests.
 *
 * Reads the S2-12B session-authenticated GET endpoint. Clock actions remain
 * separate POST requests and should notify this store after succeeding.
 */
(function (global) {
  'use strict';

  var CONTRACT = {
    successValue: 'success',
    dataField: 'data',
    statusField: 'status',
    timestampField: 'timestamp',
    inValue: 'IN',
    outValue: 'OUT'
  };
  var TIMEOUT_MS = 8000;
  var CLOCK_SUCCESS_EVENT = 'attendance:clock-success';

  var options = {
    // Return extra request headers if S2-12B needs them (e.g. an Authorization token).
    headers: function () { return {}; }
  };
  var stores = {};

  function parseStatus(json) {
    if (!json || typeof json !== 'object' || json.status !== CONTRACT.successValue) return null;
    var data = json[CONTRACT.dataField];
    if (!data || typeof data !== 'object') return null;
    var value = data[CONTRACT.statusField];
    if (value === CONTRACT.inValue) return 'IN';
    if (value === CONTRACT.outValue) return 'OUT';
    return null;
  }

  function pad(n) { n = String(n); return n.length < 2 ? '0' + n : n; }

  function parseDate(value) {
    if (typeof value !== 'string' || !value.trim()) return null;
    var text = value.trim();
    if (/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/.test(text)) {
      text = text.replace(' ', 'T') + '+02:00';
    }
    var date = new Date(text);
    return isNaN(date.getTime()) ? null : date;
  }

  // "08:30", "8:30:15" or an ISO timestamp -> "08:30" in SAST.
  function formatSince(value) {
    if (typeof value !== 'string' || !value.trim()) return null;
    var text = value.trim();
    var m = /^(\d{1,2}):(\d{2})(:\d{2})?$/.exec(text);
    if (m) return pad(m[1]) + ':' + m[2];
    var d = parseDate(text);
    if (!d) return null;
    return new Intl.DateTimeFormat('en-GB', {
      timeZone: 'Africa/Johannesburg',
      hour: '2-digit',
      minute: '2-digit',
      hourCycle: 'h23'
    }).format(d);
  }

  function formatDate(value) {
    var d = parseDate(value);
    if (!d) return null;
    return new Intl.DateTimeFormat('en-GB', {
      timeZone: 'Africa/Johannesburg',
      day: '2-digit',
      month: 'short',
      year: 'numeric'
    }).format(d);
  }

  function createStore(endpoint) {
    var listeners = [];
    var state = { status: 'loading' };
    var started = false;
    var seq = 0;
    var controller = null;

    function emit(next) {
      state = next;
      listeners.slice().forEach(function (fn) { fn(state); });
    }

    function refresh() {
      started = true;
      var mySeq = ++seq;
      if (controller) controller.abort(); // a newer request replaces an older one
      var ctl = (controller = new AbortController());
      var timer = setTimeout(function () { ctl.abort(); }, TIMEOUT_MS);
      emit({ status: 'loading' });

      var headers = Object.assign({ Accept: 'application/json' }, options.headers());
      return fetch(endpoint, {
        method: 'GET',
        headers: headers,
        credentials: 'same-origin',
        cache: 'no-store',
        signal: ctl.signal
      })
        .then(function (res) {
          if (!res.ok) throw new Error('HTTP ' + res.status);
          return res.json();
        })
        .then(function (json) {
          if (mySeq !== seq) return; // superseded by a newer request
          var status = parseStatus(json);
          if (!status) throw new Error('Unusable status data');
          var data = json[CONTRACT.dataField];
          var timestamp = data[CONTRACT.timestampField];
          if (!timestamp && status === 'IN' && data.attendance) {
            timestamp = data.attendance.clock_in;
          }
          emit({
            status: status,
            since: formatSince(timestamp),
            date: formatDate(timestamp)
          });
        })
        .catch(function (err) {
          if (mySeq !== seq) return;
          emit({ status: 'unavailable', reason: err && err.message });
        })
        .then(function () { clearTimeout(timer); });
    }

    return {
      refresh: refresh,
      subscribe: function (fn) {
        listeners.push(fn);
        fn(state);
        if (!started) refresh(); // first subscriber triggers the one initial request
      }
    };
  }

  function getStore(endpoint) {
    if (!stores[endpoint]) stores[endpoint] = createStore(endpoint);
    return stores[endpoint];
  }

  // Refresh once after the backend confirms a clock action succeeded.
  // Several events in the same tick are merged into one refresh per endpoint.
  var scheduled = false;
  global.addEventListener(CLOCK_SUCCESS_EVENT, function () {
    if (scheduled) return;
    scheduled = true;
    setTimeout(function () {
      scheduled = false;
      Object.keys(stores).forEach(function (key) { stores[key].refresh(); });
    }, 0);
  });

  global.StatusApi = {
    getStore: getStore,
    parseStatus: parseStatus,
    formatSince: formatSince,
    formatDate: formatDate,
    CLOCK_SUCCESS_EVENT: CLOCK_SUCCESS_EVENT,
    configure: function (opts) { Object.assign(options, opts || {}); }
  };
})(window);

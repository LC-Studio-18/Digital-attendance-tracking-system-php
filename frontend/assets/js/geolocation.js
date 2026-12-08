// Shared location helper for check-in (standard + QR) and check-out.
// Usage:  const location = await SignInLocation.captureRequired();
//         then add ...location to the request body.
(function (global) {
  'use strict';

  var TIMEOUT_MS = 15000; // how long we wait for a position before giving up

  var MESSAGES = {
    denied: 'Location access is blocked. Allow location for this site in your browser settings, then tap Try again.',
    unavailable: 'We could not find your location. Check that location services are on, then tap Try again.',
    timeout: 'Finding your location took too long. Move to a spot with better signal, then tap Try again.',
    insecure: 'Location needs a secure (https) connection. Open this site with https, then tap Try again.'
  };

  function empty(status) {
    return { latitude: null, longitude: null, location_accuracy_m: null, location_status: status };
  }

  function round(value, places) {
    var factor = Math.pow(10, places);
    return Math.round(value * factor) / factor;
  }

  // Always resolves (never rejects) with the payload fields:
  // latitude, longitude, location_accuracy_m, location_status.
  function capture(options) {
    var timeoutMs = (options && options.timeoutMs) || TIMEOUT_MS;

    return new Promise(function (resolve) {
      var geo = global.navigator && global.navigator.geolocation;

      if (!geo || global.isSecureContext === false) {
        resolve(empty('unavailable'));
        return;
      }

      var finished = false;
      var guard = null;

      function finish(result) {
        if (finished) return;
        finished = true;
        global.clearTimeout(guard);
        resolve(result);
      }

      // The browser's own timeout does not count time spent on the permission prompt,
      // so this guard makes sure we never wait forever.
      guard = global.setTimeout(function () {
        finish(empty('timeout'));
      }, timeoutMs + 1000);

      try {
        geo.getCurrentPosition(
          function (position) {
            var c = position.coords;
            finish({
              latitude: round(c.latitude, 8),
              longitude: round(c.longitude, 8),
              location_accuracy_m: typeof c.accuracy === 'number' ? round(c.accuracy, 2) : null,
              location_status: 'captured'
            });
          },
          function (error) {
            var code = error && error.code;
            finish(empty(code === 1 ? 'denied' : code === 3 ? 'timeout' : 'unavailable'));
          },
          { enableHighAccuracy: false, timeout: timeoutMs, maximumAge: 0 }
        );
      } catch (e) {
        finish(empty('unavailable'));
      }
    });
  }

  // Resolves with the payload fields, or throws an Error whose userMessage
  // tells the person what happened. The shared "Try again" card shows it.
  function captureRequired(options) {
    return capture(options).then(function (location) {
      if (location.location_status === 'captured') return location;

      var insecure = global.isSecureContext === false;
      var message = insecure ? MESSAGES.insecure : MESSAGES[location.location_status];
      var error = new Error(message);
      error.userMessage = message;
      error.code = 'LOCATION_' + location.location_status.toUpperCase();
      error.location = location;
      throw error;
    });
  }

  global.SignInLocation = { capture: capture, captureRequired: captureRequired, messages: MESSAGES };
})(window);
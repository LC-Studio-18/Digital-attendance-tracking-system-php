/**
 * status-badge.js  (S2-12A)  - presentation only. Data comes from StatusApi.
 * Auto-initialises every element with [data-status-badge].
 */
(function (global) {
  'use strict';

  var LABELS = {
    loading: 'Checking...',
    IN: 'IN',
    OUT: 'OUT',
    unavailable: 'Status unavailable'
  };
  var CARD_VALUES = {
    loading: '...',
    IN: 'IN',
    OUT: 'OUT',
    unavailable: '--'
  };
  var CARD_COPY = {
    loading: 'Checking status',
    IN: 'Clocked In',
    OUT: 'Clocked Out',
    unavailable: 'Status unavailable'
  };
  var CARD_ICONS = {
    IN: '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>',
    OUT: '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 12h12"/></svg>'
  };

  // Announced to screen readers only when the confirmed status changes.
  var ANNOUNCE = {
    IN: 'Attendance status updated: you are clocked in.',
    OUT: 'Attendance status updated: you are clocked out.',
    unavailable: 'Attendance status is unavailable.'
  };

  // Supporting line under the badge (only rendered when show_detail is set in the PHP partial).
  var DETAIL = {
    IN: 'You are currently Clocked In',
    OUT: 'You are currently Clocked Out'
  };

  // Each state has its own shape, so state is never colour-only.
  var SVG = '<svg viewBox="0 0 20 20" width="20" height="20" focusable="false" aria-hidden="true">';
  var ICONS = {
    loading: SVG + '<circle cx="10" cy="10" r="7" fill="none" stroke="currentColor" stroke-width="2.5" stroke-dasharray="28 16" stroke-linecap="round"/></svg>',
    IN: SVG + '<circle cx="10" cy="10" r="9" fill="currentColor"/><path d="M5.8 10.4l2.8 2.8 5.6-5.8" fill="none" style="stroke:var(--sb-bg)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    OUT: SVG + '<circle cx="10" cy="10" r="8" fill="none" stroke="currentColor" stroke-width="2.4"/><path d="M6 10h8" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>',
    unavailable: SVG + '<path d="M10 2.2L18.6 17H1.4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M10 7.6v4.2" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/><circle cx="10" cy="14.4" r="1.2" fill="currentColor"/></svg>'
  };

  // Optional hooks for pages that need to observe badge state changes.
  var feedback = {
    onLoading: function (el) {},
    onResolved: function (el, status) {},
    onError: function (el, reason) {}
  };

  function init(el) {
    if (el.__statusBadgeReady) return;
    el.__statusBadgeReady = true;

    var iconEl = el.querySelector('.status-badge__icon');
    var labelEl = el.querySelector('.status-badge__label');
    var wrap = el.closest('.status-badge-wrap');
    var liveEl = wrap ? wrap.querySelector('.status-badge__live') : null;
    var detailEl = wrap ? wrap.querySelector('.status-badge__detail') : null;
    var feedbackEl = wrap ? wrap.querySelector('.status-badge__feedback') : null;
    var detailTextEl = detailEl ? detailEl.querySelector('.status-badge__detail-text') : null;
    var sinceEl = detailEl ? detailEl.querySelector('.status-badge__since') : null;
    var isCard = el.getAttribute('data-card') === 'true';
    var statusCopyEl = isCard ? el.querySelector('[data-status-copy]') : null;
    var timeLabelEl = isCard ? el.querySelector('[data-status-time-label]') : null;
    var timeValueEl = isCard ? el.querySelector('[data-status-time]') : null;
    var dateEl = isCard ? el.querySelector('[data-status-date]') : null;
    var lastResolved = null;

    function renderFeedback(state, onRetry) {
      if (!feedbackEl || !global.StatusStates) return;
      if (state.status !== 'unavailable') {
        global.StatusStates.renderState(feedbackEl, { state: 'idle' });
        return;
      }

      var isOffline = global.navigator && global.navigator.onLine === false;
      global.StatusStates.renderState(feedbackEl, {
        state: isOffline ? 'offline' : 'error',
        errorText: 'Unable to check attendance status. Please try again.',
        offlineText: 'You appear to be offline. Check your connection and try again.',
        retryLabel: 'Try again',
        onRetry: onRetry
      });
    }

    // Shows "You are currently Clocked In" + "Since 08:30" only for a confirmed status.
    // The time is shown only when the backend supplied one.
    function showDetail(status, since) {
      if (!detailEl) return;
      if (!DETAIL[status]) { detailEl.hidden = true; return; }
      detailTextEl.textContent = DETAIL[status];
      if (since) { sinceEl.textContent = 'Since ' + since; sinceEl.hidden = false; }
      else { sinceEl.textContent = ''; sinceEl.hidden = true; }
      detailEl.hidden = false;
    }

    function apply(status, state) {
      el.setAttribute('data-state', status);
      labelEl.textContent = isCard ? CARD_VALUES[status] : LABELS[status];
      iconEl.innerHTML = isCard && CARD_ICONS[status] ? CARD_ICONS[status] : ICONS[status];
      if (isCard) {
        el.classList.remove('pf-status-card--loading', 'pf-status-card--in', 'pf-status-card--out', 'pf-status-card--unavailable');
        el.classList.add('pf-status-card--' + status.toLowerCase());
        statusCopyEl.textContent = CARD_COPY[status];
        timeLabelEl.textContent = 'Clocked In At';
        timeValueEl.textContent = state && state.since ? state.since : '--:--';
        dateEl.textContent = state && state.date ? state.date : '';
        dateEl.hidden = !(state && state.date);
      }
    }

    function announce(status) {
      if (!liveEl) return;
      var changed = lastResolved !== null && lastResolved !== status;
      var firstFailure = lastResolved === null && status === 'unavailable';
      if (changed || firstFailure) liveEl.textContent = ANNOUNCE[status];
      lastResolved = status;
    }

    var endpoint = el.getAttribute('data-endpoint');
    if (!endpoint) {
      console.warn('[status-badge] No endpoint set. Showing "Status unavailable".');
      apply('unavailable');
      showDetail('unavailable');
      feedback.onError(el, 'No endpoint configured');
      return;
    }

    apply('loading');
    var store = global.StatusApi.getStore(endpoint);
    store.subscribe(function (state) {
      apply(state.status, state);
      showDetail(state.status, state.since);
      renderFeedback(state, function () { store.refresh(); });
      if (state.status === 'loading') {
        feedback.onLoading(el);
        return;
      }
      announce(state.status);
      if (state.status === 'unavailable') feedback.onError(el, state.reason);
      else feedback.onResolved(el, state.status);
    });
  }

  function initAll(root) {
    (root || document).querySelectorAll('[data-status-badge]').forEach(init);
  }

  // Call this from the existing clock code ONLY after the backend confirms success.
  function notifyClockSuccess(action) {
    global.dispatchEvent(new CustomEvent(global.StatusApi.CLOCK_SUCCESS_EVENT, { detail: { action: action } }));
  }

  global.StatusBadge = { init: init, initAll: initAll, feedback: feedback, notifyClockSuccess: notifyClockSuccess };

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { initAll(); });
  else initAll();
})(window);

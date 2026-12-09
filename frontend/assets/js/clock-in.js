(() => {
  const CLOCK_IN_ENDPOINT = "clock-in-submit.php";
  const STATUS_ENDPOINT = "clock-in-status.php";
  const TIME_ZONE = "Africa/Johannesburg";
  const REQUEST_TIMEOUT = 15000;
  let csrfToken = null;

  async function getCsrfToken() {
    if (csrfToken) return csrfToken;
    csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || null;
    return csrfToken;
  }

  const byId = (id) => document.getElementById(id);
  const button = byId("clock-in-button");
  const dialog = byId("clock-dialog");

  const state = {
    view: "checking", // checking | ready | confirming | processing | clockedIn
    busy: false, // true while a clock-in request is running
    syncing: false, // true while status is refreshed after returning to the tab
    notice: "", // message shown after a 409 conflict
    clockedInAt: null,
  };

  function render() {
    const { view } = state;
    const showSplit = view === "checking" || view === "clockedIn";

    byId("split-view").hidden = !showSplit;
    byId("clock-view").hidden = showSplit;
    byId("checking-panel").hidden = view !== "checking";
    byId("success-panel").hidden = view !== "clockedIn";
    byId("dashboard-link").hidden = view !== "clockedIn";
    byId("clock-in-time").textContent = state.clockedInAt
      ? formatTime(state.clockedInAt)
      : "";

    if (view === "clockedIn") {
      // Team 6's shared success state (S2-13A).
      StatusStates.renderState(byId("success-box"), {
        state: "success",
        successText: "Clocked In!",
      });
    }

    byId("sync-notice").textContent = state.notice;
    byId("sync-notice").hidden = !state.notice;

    button.disabled = view !== "ready" || state.syncing;
    byId("close-button").hidden = state.busy;

    byId("confirm-step").hidden = view === "processing";
    byId("processing-step").hidden = view !== "processing";
    dialog.setAttribute(
      "aria-labelledby",
      view === "processing" ? "processing-step" : "confirm-title",
    );

    const dialogNeeded = view === "confirming" || view === "processing";
    if (dialogNeeded && !dialog.open) {
      dialog.showModal();
    } else if (!dialogNeeded && dialog.open) {
      dialog.close();
    }
  }
  function formatTime(date) {
    return new Intl.DateTimeFormat("en-ZA", {
      hour: "2-digit",
      minute: "2-digit",
      hour12: true,
      timeZone: TIME_ZONE,
    })
      .format(date)
      .toUpperCase();
  }

  // The backend sends SAST as "YYYY-MM-DD HH:MM:SS". Not every browser reads that format.
  function parseServerTime(value) {
    const date = new Date(`${String(value).replace(" ", "T")}+02:00`);
    return Number.isNaN(date.getTime()) ? null : date;
  }
  function renderDateAndGreeting() {
    const now = new Date();
    const hour = Number(
      new Intl.DateTimeFormat("en-GB", {
        hour: "2-digit",
        hourCycle: "h23",
        timeZone: TIME_ZONE,
      }).format(now),
    );
    const greeting =
      hour < 12
        ? "Good Morning!"
        : hour < 18
          ? "Good Afternoon!"
          : "Good Evening!";
    const date = new Intl.DateTimeFormat("en-ZA", {
      weekday: "long",
      day: "numeric",
      month: "long",
      year: "numeric",
      timeZone: TIME_ZONE,
    }).format(now);
    const time = formatTime(now);

    document.querySelectorAll(".js-greeting").forEach((element) => {
      setText(element, greeting);
    });
    setText(byId("date-line"), `${date} • ${time}`);
    setText(byId("card-time"), time);
    setText(byId("card-date"), date);
  }

  // Only touch the DOM when the text really changed, so the per-second tick doesn't repaint everything.
  const lastText = new WeakMap();
  function setText(element, text) {
    if (lastText.get(element) === text) return;
    lastText.set(element, text);
    element.textContent = text;
  }

  // Tell a dashboard open in another tab to refresh (it listens for this key).
  function notifyDashboard() {
    try {
      localStorage.setItem("attendance:clock-updated", String(Date.now()));
    } catch {
      // Storage can be blocked. The dashboard still refreshes on its own timer.
    }
    if (window.StatusBadge && typeof window.StatusBadge.notifyClockSuccess === "function") {
      window.StatusBadge.notifyClockSuccess("clock-in");
    }
  }

  // userMessage is the text Team 6's error card displays.
  const fail = (message, code = null, status = null) =>
    Object.assign(new Error(message), { userMessage: message, code, status });

  // Returns the response data, or throws an Error with a user-friendly message.
  // Accepts both the current backend format (success) and S2-13B (status).
  async function requestJson(url, options = {}) {
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), REQUEST_TIMEOUT);
    let response;
    let result = null;

    try {
      response = await fetch(url, {
        ...options,
        headers: { Accept: "application/json", ...options.headers },
        credentials: "same-origin",
        signal: controller.signal,
      });
      try {
        result = await response.json();
      } catch {
        // Not JSON, or the connection dropped. Handled below.
      }
    } catch {
      throw fail("Connection problem. Check your network and try again.");
    } finally {
      clearTimeout(timer);
    }

    if (!result) {
      throw fail("We could not read the server response. Please try again.");
    }

    if (
      !response.ok ||
      (result.status !== "success" && result.success !== true)
    ) {
      throw fail(
        response.status === 401
          ? "Your session has ended. Please log in again."
          : result.error?.message ||
              result.message ||
              "Unable to complete your request. Please try again.",
        result.error?.code || result.code || null,
        response.status,
      );
    }

    return result.data || {};
  }

  // Shows the clocked-in screen if there is an active shift. Returns true if there is.
  async function loadStatus() {
    const data = await requestJson(STATUS_ENDPOINT);

    if (data.status !== "IN" && data.status !== "OUT") {
      throw fail("We could not read your attendance status.");
    }

    if (data.status === "IN") {
      state.clockedInAt = parseServerTime(data.attendance?.clock_in);
      state.view = "clockedIn";
    }

    return data.status === "IN";
  }

  // The request run by Team 6's action runner. The runner supplies the token.
  async function sendClockIn({ token }) {
    state.busy = true;
    render();

    try {
            // Location is required: throws a friendly error (shown with "Try again") if it fails.
      const location = await SignInLocation.captureRequired();
      const csrf = await getCsrfToken();
      const data = await requestJson(CLOCK_IN_ENDPOINT, {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
        body: JSON.stringify({ request_token: token, method: "MANUAL", ...location }),
      });
      const record = data.record || data;

      state.clockedInAt = parseServerTime(record.clock_in);
      state.view = "clockedIn";
      notifyDashboard();
    } catch (error) {
      // The shift may already be open, e.g. the first reply was lost.
      if (!(await loadStatus().catch(() => false))) {
        // The runner shows this message with a "Try again" button.
        throw error;
      }
      // 409 = another tab or device already clocked this user in.
      if (error.status === 409) {
        state.notice =
          "You were already clocked in, possibly on another tab or device. This page now shows your current status.";
      }
    } finally {
      state.busy = false;
      render();
      if (state.view === "clockedIn") {
        byId("success-panel").focus();
      }
    }
  }

  // Team 6's shared loading, slow, offline, error and retry states (S2-13A).
  const sharedText = {
    slowText: "Slow connection...",
    retryLabel: "Try again",
  };

  const statusRunner = StatusStates.createActionRunner({
    ...sharedText,
    container: byId("checking-box"),
    loadingText: "Checking Status...",
    successText: "",
    errorText: "We could not check your attendance status.",
    offlineText: "You’re offline. We could not check your status.",
    request: async () => {
      if (!(await loadStatus())) {
        state.view = "ready";
      }
      render();
    },
  });

  const clockRunner = StatusStates.createActionRunner({
    ...sharedText,
    container: byId("status-box"),
    loadingText: "Processing",
    successText: "Clocked In!",
    errorText: "Unable to clock in. Please try again.",
    offlineText: "You’re offline. Your action was not sent.",
    request: sendClockIn,
  });

  function clockIn() {
    if (state.busy || state.view !== "confirming") {
      return;
    }
    state.view = "processing";
    byId("status-box").replaceChildren();
    render();
    byId("processing-step").focus();

    // After a failure the runner keeps the token, so trying again reuses it.
    if (clockRunner.getToken()) {
      clockRunner.retry();
    } else {
      clockRunner.start();
    }
  }

  button.addEventListener("click", () => {
    if (state.busy || state.view !== "ready") {
      return;
    }
    state.view = "confirming";
    render();
  });
  byId("confirm-button").addEventListener("click", clockIn);
  byId("cancel-button").addEventListener("click", () => dialog.close());
  byId("close-button").addEventListener("click", () => dialog.close());

  // Escape cannot close the pop-up while a request is running.
  dialog.addEventListener("cancel", (event) => {
    if (state.busy) {
      event.preventDefault();
    }
  });
  dialog.addEventListener("close", () => {
    if (dialog.open) {
      return;
    }
    if (state.busy) {
      dialog.showModal();
    } else if (state.view === "confirming" || state.view === "processing") {
      state.view = "ready";
      render();
    }
  });
  // S2-10A: the shift may have changed in another tab or device while this page
  // was in the background. Lock the button and re-fetch before enabling it.
  async function resyncStatus() {
    if (state.busy || state.syncing || !["ready", "clockedIn"].includes(state.view)) {
      return;
    }
    state.syncing = true;
    render();
    try {
      // loadStatus() switches to the clocked-in screen if a shift is open.
      if (!(await loadStatus()) && state.view === "clockedIn") {
        // Clocked out elsewhere: the success screen is out of date.
        state.view = "ready";
        state.notice = "";
      }
    } catch {
      // Keep the current screen. The server still rejects duplicates.
    } finally {
      state.syncing = false;
      render();
    }
  }

  document.addEventListener("visibilitychange", () => {
    if (document.visibilityState === "visible") {
      resyncStatus();
    }
  });
  window.addEventListener("pageshow", (event) => {
    if (event.persisted) {
      resyncStatus();
    }
  });
  renderDateAndGreeting();
  setInterval(renderDateAndGreeting, 1000);
  render();
  statusRunner.start();
})();

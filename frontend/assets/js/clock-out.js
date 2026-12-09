(() => {
  const CLOCK_OUT_ENDPOINT = "clock-out-submit.php";
  const STATUS_ENDPOINT = "clock-in-status.php";
  const CLOCK_IN_PAGE = "pages/clock-in.php";
  const LOGIN_PAGE = "login.php";
  const TIME_ZONE = "Africa/Johannesburg";
  const REQUEST_TIMEOUT = 15000;
  let csrfToken = null;

  async function getCsrfToken() {
    if (csrfToken) return csrfToken;
    csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || null;
    return csrfToken;
  }

  const byId = (id) => document.getElementById(id);
  const button = byId("clock-out-button");
  const dialog = byId("clock-dialog");

  const state = {
    view: "checking", // checking | ready | confirming | processing | clockedOut
    busy: false, // true while a clock-out request is running
    syncing: false, // true while status is refreshed after returning to the tab
    clockedOutAt: null,
    durationSeconds: null,
    redirectOnClose: null, // where to go when the pop-up is closed after a dead-end error
  };

  function render() {
    const { view } = state;
    const showSplit = view === "checking" || view === "clockedOut";

    byId("split-view").hidden = !showSplit;
    byId("clock-view").hidden = showSplit;
    byId("checking-panel").hidden = view !== "checking";
    byId("success-panel").hidden = view !== "clockedOut";
    byId("dashboard-link").hidden = view !== "clockedOut";
    byId("hero-brand").hidden = view === "clockedOut";
    byId("hero-farewell").hidden = view !== "clockedOut";
    byId("clock-out-time").textContent = state.clockedOutAt
      ? formatTime(state.clockedOutAt)
      : "";
    byId("shift-duration").textContent =
      state.durationSeconds === null
        ? ""
        : formatDuration(state.durationSeconds);
    byId("shift-duration").parentElement.hidden =
      state.durationSeconds === null;

    if (view === "clockedOut") {
      // Team 6's shared success state (S2-13A).
      StatusStates.renderState(byId("success-box"), {
        state: "success",
        successText: "Clocked Out!",
      });
    }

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

  // 30585 seconds -> "8h 29m"
  function formatDuration(totalSeconds) {
    const minutes = Math.max(0, Math.floor(totalSeconds / 60));
    return `${Math.floor(minutes / 60)}h ${String(minutes % 60).padStart(2, "0")}m`;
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
      window.StatusBadge.notifyClockSuccess("clock-out");
    }
  }

  // userMessage is the text Team 6's error card displays.
  const fail = (message, code = null) =>
    Object.assign(new Error(message), { userMessage: message, code });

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
      const code =
        response.status === 401
          ? "UNAUTHENTICATED"
          : result.error?.code || result.code || null;
      throw fail(
        response.status === 401
          ? "Your session has ended. Please log in again."
          : result.error?.message ||
              result.message ||
              "Unable to complete your request. Please try again.",
        code,
      );
    }

    return result.data || {};
  }

  // Returns "IN" or "OUT", or throws a user-friendly Error.
  async function loadStatus() {
    const data = await requestJson(STATUS_ENDPOINT);
    if (data.status !== "IN" && data.status !== "OUT") {
      throw fail("We could not read your attendance status.");
    }
    return data.status;
  }

  // The request run by Team 6's action runner. The runner supplies the token.
  async function sendClockOut({ token }) {
    state.busy = true;
    render();

    try {
      const location = await SignInLocation.captureRequired();
      const csrf = await getCsrfToken();
      const data = await requestJson(CLOCK_OUT_ENDPOINT, {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
        body: JSON.stringify({ request_token: token, ...location }),

      });

      const record = data.record || data;
      state.clockedOutAt = parseServerTime(record.clock_out);
      state.durationSeconds = Number.isFinite(Number(record.duration_seconds))
        ? Number(record.duration_seconds)
        : null;
      state.view = "clockedOut";
      notifyDashboard();
    } catch (error) {
      if (error.code === "NO_ACTIVE_SESSION") {
        // No open shift (409). The page never offers clock-out in that case,
        // so after the pop-up is closed, go back to clock-in.
        state.redirectOnClose = CLOCK_IN_PAGE;
        // S2-10A: show the message briefly, then sync without waiting for Close.
        setTimeout(() => window.location.replace(CLOCK_IN_PAGE), 3000);
        throw fail(
          "You have no active clock-in session. You may already be clocked out.",
          error.code,
        );
      }
      if (error.code === "UNAUTHENTICATED") {
        state.redirectOnClose = LOGIN_PAGE;
      }
      // Team 6's error card shows this message with a "Try again" button.
      throw error;
    } finally {
      state.busy = false;
      render();
      if (state.view === "clockedOut") {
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
      if ((await loadStatus()) === "OUT") {
        // Nothing to clock out of.
        window.location.replace(CLOCK_IN_PAGE);
        return;
      }
      state.view = "ready";
      render();
    },
  });

  const clockRunner = StatusStates.createActionRunner({
    ...sharedText,
    container: byId("status-box"),
    loadingText: "Processing",
    successText: "Clocked Out!",
    errorText: "Unable to clock out. Please try again.",
    offlineText: "You’re offline. Your action was not sent.",
    request: sendClockOut,
  });

  function clockOut() {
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
  byId("confirm-button").addEventListener("click", clockOut);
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
    } else if (state.redirectOnClose) {
      window.location.replace(state.redirectOnClose);
    } else if (state.view === "confirming" || state.view === "processing") {
      state.view = "ready";
      render();
    }
  });
    async function resyncStatus() {
    if (state.busy || state.syncing || !["ready", "clockedOut"].includes(state.view)) {
      return;
    }
    state.syncing = true;
    render();
    try {
      const status = await loadStatus();
      if (state.view === "ready" && status === "OUT") {
        // Clocked out elsewhere: nothing left to clock out of.
        window.location.replace(CLOCK_IN_PAGE);
      } else if (state.view === "clockedOut" && status === "IN") {
        // Clocked in again elsewhere: the success screen is out of date.
        state.view = "ready";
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

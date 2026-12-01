(() => {
  // TEMP stand-ins for S2-08B. When the real backend is ready, use:
  //   '../backend/controllers/clock-in.php' and '../backend/controllers/clock-in-status.php'
  const CLOCK_IN_ENDPOINT = "temp/clock-in.temp.php";
  const STATUS_ENDPOINT = "temp/clock-in-status.temp.php";
  const TIME_ZONE = "Africa/Johannesburg";
  const REQUEST_TIMEOUT = 15000;

  const byId = (id) => document.getElementById(id);
  const button = byId("clock-in-button");
  const dialog = byId("clock-dialog");

  const state = {
    view: "checking", // checking | ready | confirming | processing | clockedIn
    busy: false, // true while a clock-in request is running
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

    button.disabled = view !== "ready";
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
      element.textContent = greeting;
    });
    byId("date-line").textContent = `${date} • ${time}`;
    byId("card-time").textContent = time;
    byId("card-date").textContent = date;
  }

  // userMessage is the text Team 6's error card displays.
  const fail = (message) =>
    Object.assign(new Error(message), { userMessage: message });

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
      const data = await requestJson(CLOCK_IN_ENDPOINT, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ request_token: token }),
      });
      const record = data.record || data;

      state.clockedInAt = parseServerTime(record.clock_in);
      state.view = "clockedIn";
    } catch (error) {
      // The shift may already be open, e.g. the first reply was lost.
      if (!(await loadStatus().catch(() => false))) {
        // The runner shows this message with a "Try again" button.
        throw error;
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
    if (state.view !== "confirming") {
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

  button.addEventListener("click", clockIn);
  button.addEventListener("click", () => {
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
  renderDateAndGreeting();
  setInterval(renderDateAndGreeting, 1000);
  render();
  statusRunner.start();
})();

(() => {
  "use strict";

  const element = (id) => document.getElementById(id);
  const root = element("attendanceHistory");
  // Keep each results page small and easy to read.
  const perPage = 25;
  const urlFields = {
    employee: "search",
    department: "department",
    status: "status",
    clock_in_time: "clock-in-time",
    clock_out_time: "clock-out-time",
    date_from: "from",
    date_to: "to"
  };
  const colours = ["#8f1d1d", "#2d3a7a", "#3b8a2a", "#ad4a00", "#5149a1", "#8d218a", "#951b36"];
  const lifeChoices = { latitude: -33.985627, longitude: 18.492746, radiusMeters: 50 };
  const rows = element("records");
  const table = rows.closest(".table-scroll");
  const list = element("pagination");
  const range = element("rangePanel");
  const monthLabel = new Intl.DateTimeFormat("en-ZA", { month: "long", timeZone: "UTC" });
  const dayLabel = new Intl.DateTimeFormat("en-ZA", { dateStyle: "full", timeZone: "UTC" });
  const todayLabel = new Intl.DateTimeFormat("sv-SE", { timeZone: "Africa/Johannesburg" });
  let calendarDate;
  let choosingEnd = false;
  let currentRecords = [];
  let activeRequest;
  let state;
  let activeActivityCard;

  // Add text safely so names cannot become HTML code.
  function valueNode(tag, value, className) {
    const node = document.createElement(tag);
    node.textContent = value;
    if (className) node.className = className;
    return node;
  }

  function button(label, onClick, className) {
    const node = valueNode("button", label, className);
    node.type = "button";
    node.addEventListener("click", onClick);
    return node;
  }

  // Restore the filters and page number from the URL.
  function readState() {
    const params = new URLSearchParams(location.search);
    const page = Number(params.get("page"));
    return {
      employee: (params.get("employee") || "").trim(),
      department: params.get("department") || "",
      date_from: params.get("date_from") || "",
      date_to: params.get("date_to") || "",
      status: ["onsite", "offsite"].includes(params.get("status")) ? params.get("status") : "",
      clock_in_time: /^\d{2}:\d{2}$/.test(params.get("clock_in_time") || "")
        ? params.get("clock_in_time")
        : "",
      clock_out_time: /^\d{2}:\d{2}$/.test(params.get("clock_out_time") || "")
        ? params.get("clock_out_time")
        : "",
      page: /^[1-9]\d*$/.test(params.get("page") || "") && Number.isSafeInteger(page) ? page : 1
    };
  }

  // Use the filter names expected by the history API.
  function queryFor(filters) {
    const query = new URLSearchParams();
    Object.keys(urlFields).forEach((key) => {
      if (filters[key]) query.set(key, filters[key]);
    });
    if (filters.page > 1) query.set("page", filters.page);
    return query;
  }

  // Save the current filters so the page can be shared or revisited.
  function updateUrl(replace = false) {
    const query = queryFor(state).toString();
    const url = location.pathname + (query ? "?" + query : "") + location.hash;
    history[replace ? "replaceState" : "pushState"](
      history.state, "", url
    );
  }

  // Update the controls to match the saved filters.
  function restoreControls() {
    for (const [field, id] of Object.entries(urlFields)) element(id).value = state[field];
    const fields = [state.date_from, state.date_to].filter(Boolean);
    element("rangeBtn").textContent = fields.length ? fields.join(" – ") + " ▾" : "Date Range ▾";
    element("rangeBtn").classList.toggle("on", fields.length > 0);
    for (const pill of element("pills").querySelectorAll("[data-status]")) {
      const active = pill.dataset.status === state.status;
      pill.classList.toggle("on", active);
      pill.setAttribute("aria-pressed", String(active));
    }
    element("dateError").hidden = true;
  }

  // Apply a change and load the matching records.
  function go(next, focusResults = false) {
    const previous = JSON.stringify(state);
    state = { ...state, ...next };
    if (previous !== JSON.stringify(state)) updateUrl();
    restoreControls();
    load(focusResults);
  }

  // Check that a date is real and uses the expected format.
  function validDate(value) {
    if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) return false;
    const date = new Date(value + "T00:00:00Z");
    return !Number.isNaN(date.valueOf()) && date.toISOString().slice(0, 10) === value;
  }

  function timestamp(value) {
    if (typeof value !== "string") return null;
    const match = /^(\d{4}-\d{2}-\d{2})[ T]((?:[01]\d|2[0-3]):[0-5]\d)(?::[0-5]\d)?$/.exec(value);
    return match && validDate(match[1]) ? { date: match[1], time: match[2] } : null;
  }

  function formatCorrectionTime(value) {
    if (value === null) return "Not set";
    const parsed = timestamp(value);
    return parsed ? parsed.time : "Unavailable";
  }

  function coordinate(value, minimum, maximum) {
    if (value === null || value === undefined || value === "") return null;
    const number = Number(value);
    return Number.isFinite(number) && number >= minimum && number <= maximum
      ? number
      : null;
  }

  function distanceInMeters(latitude, longitude) {
    const radians = (degrees) => degrees * Math.PI / 180;
    const deltaLatitude = radians(latitude - lifeChoices.latitude);
    const deltaLongitude = radians(longitude - lifeChoices.longitude);
    const startLatitude = radians(lifeChoices.latitude);
    const endLatitude = radians(latitude);
    const haversine = Math.sin(deltaLatitude / 2) ** 2 +
      Math.cos(startLatitude) * Math.cos(endLatitude) *
      Math.sin(deltaLongitude / 2) ** 2;
    const boundedHaversine = Math.min(1, Math.max(0, haversine));
    return 6371000 * 2 * Math.atan2(
      Math.sqrt(boundedHaversine),
      Math.sqrt(1 - boundedHaversine)
    );
  }

  // Turn one backend record into the fields this page displays.
  function adaptRecord(raw) {
    const clockIn = timestamp(raw?.clock_in);
    const clockOut = timestamp(raw?.clock_out);
    const latitude = coordinate(raw?.latitude, -90, 90);
    const longitude = coordinate(raw?.longitude, -180, 180);
    const accuracy = coordinate(raw?.location_accuracy_m, 0, 999999.99);
    const locationStatus = ["captured", "denied", "unavailable", "timeout"].includes(raw?.location_status)
      ? raw.location_status
      : null;
    if (!raw || !/^[1-9]\d*$/.test(String(raw.record_id)) || !clockIn ||
        (raw.clock_out !== null && !clockOut) ||
        ![raw.employee_number, raw.first_name, raw.last_name].every((value) => typeof value === "string")) {
      throw new Error("Unexpected attendance record");
    }

    return {
      id: String(raw.record_id),
      employee: raw.employee_number,
      name: `${raw.first_name} ${raw.last_name}`.trim() || "Unnamed employee",
      date: clockIn.date,
      clockIn: clockIn.time,
      clockOut: clockOut?.time ?? "",
      clockOutDate: clockOut?.date ?? "",
      status: raw.clock_out === null ? "Still IN" : "Completed",
      department: typeof raw.department === "string" ? raw.department : "",
      late: raw.late === true,
      location: latitude !== null && longitude !== null &&
        (locationStatus === null || locationStatus === "captured")
        ? {
          status: "captured",
          latitude,
          longitude,
          accuracy,
          isLifeChoices: distanceInMeters(latitude, longitude) <= lifeChoices.radiusMeters
        }
        : {
          status: locationStatus === "captured" ? "unavailable" : (locationStatus || "not_recorded"),
          latitude: null,
          longitude: null,
          accuracy: null
        }
    };
  }

  function adaptActivity(raw) {
    const eventTime = timestamp(raw?.time);
    if (!raw || !eventTime || typeof raw.name !== "string" || typeof raw.action !== "string") {
      return null;
    }

    const activity = {
      time: eventTime.time,
      name: raw.name,
      employeeNumber: typeof raw.employee_number === "string" ? raw.employee_number : "",
      action: raw.action
    };

    if (raw.action === "Attendance corrected") {
      activity.correction = {
        clockIn: formatCorrectionTime(raw.new_clock_in),
        clockOut: formatCorrectionTime(raw.new_clock_out),
        reason: typeof raw.reason === "string" ? raw.reason : ""
      };
    }

    return activity;
  }

  // Check the response before displaying its records and page counts.
  function adaptResponse(payload) {
    if (payload?.data && typeof payload.data === "object") {
      payload = payload.data;
    }
    if (!Array.isArray(payload?.records)) throw new Error("Missing attendance records");
    const records = payload.records.map(adaptRecord);
    if (new Set(records.map((record) => record.id)).size !== records.length) {
      throw new Error("Duplicate attendance record IDs");
    }
    const page = payload.pagination;
    const validPage = page?.per_page === perPage && Number.isSafeInteger(page.current_page) &&
      page.current_page >= 1 && Number.isSafeInteger(page.total_records) && page.total_records >= 0 &&
      page.total_pages === Math.ceil(page.total_records / perPage);
    if ((!validPage || records.length !== Math.min(perPage,
      Math.max(0, page.total_records - (page.current_page - 1) * perPage)))) {
      throw new Error("Unexpected pagination response");
    }
    const summary = payload.summary;
    return {
      records,
      pagination: page,
      summary: ["onsite", "all_staff", "offsite"].every((key) =>
        Number.isSafeInteger(summary?.[key]) && summary[key] >= 0) ? summary : null,
      activity: Array.isArray(payload.recent_activity)
        ? payload.recent_activity.map(adaptActivity).filter(Boolean)
        : null
    };
  }

  class HistoryError extends Error {
    constructor(message, retry = false) {
      super(message);
      this.retry = retry;
    }
  }

  // Request the attendance history API.
  async function fetchData(filters, signal) {
    if (!root.dataset.endpoint) throw new HistoryError("The attendance history service is not configured.");
    const url = new URL("includes/attendance-history-bridge.php", document.baseURI);
    if (url.origin !== location.origin || !["https:", "http:"].includes(url.protocol)) {
      throw new HistoryError("The attendance history service is not configured for this site.");
    }
    for (const key of [...Object.keys(urlFields), "page"]) url.searchParams.delete(key);
    for (const [key, value] of queryFor(filters)) url.searchParams.set(key, value);

    const response = await fetch(url, {
      method: "GET",
      credentials: "same-origin",
      redirect: "error",
      signal,
      cache: "no-store",
      headers: { Accept: "application/json" }
    });
    if (response.status === 401) throw new HistoryError("Your session has expired. Sign in again to view attendance history.");
    if (response.status === 403) throw new HistoryError("Administrator access is required to view attendance history.");
    if (!response.ok && response.status !== 400) {
      throw new HistoryError("Attendance history could not be loaded. Try again.", true);
    }
    const payload = await response.json();
    if (response.status === 400) {
      throw new HistoryError(typeof payload?.error === "string" && payload.error
        ? payload.error : "Check the date range and search filters.");
    }

    return adaptResponse(payload);
  }

  // Use the shared status component when available, with a local fallback.
  function showState(kind, message = "", retry = false) {
    const shared = element("sharedHistoryState");
    const useShared = typeof window.StatusStates?.renderState === "function" &&
      (kind === "loading" || ((kind === "error" || kind === "offline") && retry));
    shared.hidden = !useShared;
    shared.replaceChildren();
    if (useShared) {
      window.StatusStates.renderState(shared, {
        state: kind,
        loadingText: message,
        errorText: message,
        offlineText: message,
        retryLabel: "Try again",
        onRetry: () => load(true)
      });
    }
    const status = element("message");
    status.hidden = useShared || !message;
    status.textContent = useShared ? "" : message;
    element("emptyHistoryIcon").toggleAttribute("hidden", kind !== "empty");
    element("clearEmptyFilters").hidden = kind !== "empty";
    element("retryHistory").hidden = useShared || !retry;
  }

  function positionActivityCard(marker, card) {
    const markerRect = marker.getBoundingClientRect();
    const cardRect = card.getBoundingClientRect();
    const edge = 12;
    const spaceAbove = markerRect.top - edge;
    const spaceBelow = window.innerHeight - markerRect.bottom - edge;
    const placeBelow = spaceAbove < cardRect.height + edge && spaceBelow > spaceAbove;
    const preferredTop = placeBelow
      ? markerRect.bottom + edge
      : markerRect.top - cardRect.height - edge;
    const maxTop = Math.max(edge, window.innerHeight - cardRect.height - edge);
    const top = Math.min(Math.max(edge, preferredTop), maxTop);
    const maxLeft = Math.max(edge, window.innerWidth - cardRect.width - edge);
    const markerCenter = markerRect.left + markerRect.width / 2;
    const left = Math.min(Math.max(edge, markerCenter - cardRect.width), maxLeft);
    const tailLeft = Math.min(cardRect.width - 16, Math.max(16, markerCenter - left));

    card.classList.toggle("activity-change-card--below", placeBelow);
    card.style.left = left + "px";
    card.style.top = top + "px";
    card.style.setProperty("--tail-left", tailLeft + "px");
  }

  document.addEventListener("pointerdown", (event) => {
    const active = activeActivityCard;
    if (active && !active.marker.contains(event.target) && !active.card.contains(event.target)) {
      active.close();
    }
  });

  window.addEventListener("resize", () => {
    if (activeActivityCard) activeActivityCard.position();
  });

  function attachActivityCard(marker, card) {
    let closeTimer;

    const close = () => {
      clearTimeout(closeTimer);
      card.classList.remove("is-open");
      marker.setAttribute("aria-expanded", "false");
      if (activeActivityCard?.card === card) activeActivityCard = null;
    };

    const open = () => {
      clearTimeout(closeTimer);
      if (activeActivityCard && activeActivityCard.card !== card) activeActivityCard.close();
      card.classList.add("is-open");
      marker.setAttribute("aria-expanded", "true");
      positionActivityCard(marker, card);
      activeActivityCard = {
        marker,
        card,
        close,
        position: () => positionActivityCard(marker, card)
      };
    };

    const closeLater = (event) => {
      if (event.relatedTarget && (marker.contains(event.relatedTarget) || card.contains(event.relatedTarget))) {
        return;
      }
      clearTimeout(closeTimer);
      closeTimer = setTimeout(() => {
        if (!marker.matches(":hover, :focus") && !card.matches(":hover")) close();
      }, 100);
    };

    marker.addEventListener("mouseenter", open);
    marker.addEventListener("mouseleave", closeLater);
    marker.addEventListener("focus", open);
    marker.addEventListener("blur", closeLater);
    marker.addEventListener("click", open);
    marker.addEventListener("keydown", (event) => {
      if (event.key === "Escape") close();
    });
    card.addEventListener("mouseenter", () => clearTimeout(closeTimer));
    card.addEventListener("mouseleave", closeLater);
  }

  function createActivityChangeCard(item, index) {
    const card = valueNode("div", "", "activity-change-card");
    card.id = "activity-change-card-" + index;
    card.setAttribute("role", "tooltip");

    const header = valueNode("div", "", "activity-change-card__header");
    const initials = item.name.trim().split(/\s+/).filter(Boolean)
      .slice(0, 2).map((part) => Array.from(part)[0].toUpperCase()).join("");
    const avatar = valueNode("span", initials || "?", "activity-change-card__avatar");
    const hash = [...(item.employeeNumber || item.name)].reduce((total, char) =>
      total + char.codePointAt(0), 0);
    avatar.style.backgroundColor = colours[hash % colours.length];
    avatar.setAttribute("aria-hidden", "true");

    const identity = valueNode("span", "", "activity-change-card__identity");
    identity.append(
      valueNode("strong", item.name),
      valueNode("span", item.employeeNumber || item.action)
    );
    header.append(avatar, identity);

    const body = valueNode("div", "", "activity-change-card__body");
    if (item.correction) {
      const times = valueNode("div", "", "activity-change-card__times");
      const clockIn = valueNode("div", "", "activity-change-card__field");
      clockIn.append(
        valueNode("span", "Clock In"),
        valueNode("strong", item.correction.clockIn)
      );
      const clockOut = valueNode("div", "", "activity-change-card__field activity-change-card__field--out");
      clockOut.append(
        valueNode("span", "Clock Out"),
        valueNode("strong", item.correction.clockOut)
      );
      times.append(clockIn, clockOut);

      const reasonLabel = valueNode("strong", "Reason for Change", "activity-change-card__reason-label");
      const reason = valueNode(
        "div",
        item.correction.reason || "No reason recorded",
        "activity-change-card__reason"
      );
      body.append(times, reasonLabel, reason);
    } else {
      const action = valueNode("div", "", "activity-change-card__field");
      action.append(valueNode("span", "Activity"), valueNode("strong", item.action));
      const time = valueNode("div", "", "activity-change-card__field");
      time.append(valueNode("span", "Time"), valueNode("strong", item.time));
      body.append(action, time);
    }

    card.append(header, body);
    return card;
  }

  // Show activity details using only values returned by the attendance API.
  function renderOptional(data) {
    for (const [id, field] of [["cOnsite", "onsite"], ["cAll", "all_staff"], ["cOffsite", "offsite"]]) {
      element(id).textContent = data?.summary?.[field] ?? "—";
    }
    const activity = data?.activity;
    element("activityLabel").textContent = activity?.length
      ? "Latest updates"
      : (activity ? "No recent activity" : "Activity unavailable");
    const items = (activity || []).map((item, index) => {
      const row = document.createElement("li");
      const description = valueNode("span", "", "activity-person");
      const name = valueNode("span", item.name, "activity-person__name");
      const action = valueNode(
        "em",
        item.action,
        item.action === "Attendance corrected" ? "activity-edited" : ""
      );
      description.append(name, action);

      const marker = valueNode("button", "+", "activity-marker");
      marker.type = "button";
      marker.setAttribute("aria-label", "Show activity details for " + item.name);
      marker.setAttribute("aria-controls", "activity-change-card-" + index);
      marker.setAttribute("aria-expanded", "false");
      const card = createActivityChangeCard(item, index);
      marker.setAttribute("aria-describedby", card.id);
      attachActivityCard(marker, card);

      row.append(valueNode("span", item.time), description, marker, card);
      return row;
    });
    if (activeActivityCard) activeActivityCard.close();
    element("activity").replaceChildren(...items);
  }

  function renderLocation(record) {
    const cell = valueNode("td", "", "location");
    const location = record.location;

    if (location.status === "captured" && location.isLifeChoices) {
      cell.append(valueNode("span", "Life Choices", "location-label location-label--onsite"));
      return cell;
    }

    if (location.status === "captured") {
      let coordinates = `Not Life Choices · ${location.latitude.toFixed(6)}, ${location.longitude.toFixed(6)}`;
      if (location.accuracy !== null) {
        coordinates += ` (±${Math.round(location.accuracy)} m)`;
      }
      cell.append(valueNode("span", coordinates, "location-label location-label--offsite"));
      return cell;
    }

    const statusLabels = {
      denied: "Permission denied",
      unavailable: "Unavailable",
      timeout: "Timed out",
      not_recorded: "Not recorded"
    };
    cell.append(valueNode(
      "span",
      statusLabels[location.status] || "Not recorded",
      "location-label location-label--unavailable"
    ));
    return cell;
  }

  // Build a safe table row and pass the record details to Edit Time.
  function renderRow(record) {
    const row = document.createElement("tr");
    row.className = "rec";
    row.dataset.recordId = record.id;

    const hash = [...record.employee].reduce((total, char) => total + char.codePointAt(0), 0);
    const parts = record.name.split(/\s+/);
    const initials = [parts[0], parts.length > 1 ? parts.at(-1) : ""]
      .map((word) => Array.from(word)[0] || "").join("").toUpperCase();
    const avatar = valueNode("span", initials, "av");
    avatar.setAttribute("aria-hidden", "true");
    avatar.style.backgroundColor = colours[hash % colours.length];
    const identity = valueNode("span", "", "who");
    identity.append(valueNode("strong", record.name), valueNode("small", record.employee));

    const staff = valueNode("th", "", "staff-cell");
    staff.scope = "row";
    const staffDetails = valueNode("span", "", "staff-details");
    staffDetails.append(avatar, identity);
    staff.append(staffDetails);
    const status = document.createElement("td");
    const pill = record.status === "Still IN"
      ? (record.late ? "pill late-onsite" : "pill") : "pill off";
    status.append(valueNode("span", record.late && record.status === "Still IN" ? "Still IN · Late" : record.status, pill));

    const actions = valueNode("td", "", "row-actions");
    const edit = valueNode("button", "", "edit-time-row-button");
    edit.type = "button";
    edit.dataset.editTimeOpen = "";
    edit.dataset.recordId = record.id;
    edit.dataset.editTimeStaffName = record.name;
    edit.dataset.editTimeStaffId = record.employee;
    edit.dataset.editTimeDate = record.date;
    edit.dataset.editTimeClockIn = record.clockIn;
    edit.dataset.editTimeClockOut = record.clockOut;
    edit.dataset.editTimeClockOutDate = record.clockOutDate;
    edit.setAttribute("aria-haspopup", "dialog");
    edit.setAttribute("aria-controls", "edit-time-modal");
    edit.setAttribute("aria-label", "View attendance times for " + record.name + " (" + record.employee + ")");
    edit.append(element("historyPencil").content.cloneNode(true));
    actions.append(edit);

    row.append(staff, valueNode("td", record.department || "Unavailable", "dept"), status,
      valueNode("td", record.date, "c"), valueNode("td", record.clockIn, "c"),
      renderLocation(record), valueNode("td", record.clockOut || "Still IN", "c"), actions);
    return row;
  }

  // Show the total and controls for moving between result pages.
  function renderPages(page) {
    const current = page.current_page;
    const last = page.total_pages;
    element("recordCount").textContent = page.total_records === 0
      ? "0 matching records"
      : ((current - 1) * perPage + 1) + "–" + Math.min(current * perPage, page.total_records) +
        " of " + page.total_records + " matching records";
    list.replaceChildren();
    list.hidden = last < 2;
    if (last < 2) return;

    const previous = button("Previous", () => go({ page: current - 1 }, true));
    previous.disabled = current === 1;
    list.append(previous);

    const pages = [...new Set([1, current - 1, current, current + 1, last])]
      .filter((number) => number >= 1 && number <= last).sort((a, b) => a - b);
    pages.forEach((number, index) => {
      if (index && number - pages[index - 1] > 1) list.append(valueNode("span", "…"));
      const control = button(String(number), () => go({ page: number }, true));
      control.setAttribute("aria-label", "Page " + number);
      if (number === current) {
        control.setAttribute("aria-current", "page");
        control.disabled = true;
      }
      list.append(control);
    });

    const next = button("Next", () => go({ page: current + 1 }, true));
    next.disabled = current === last;
    list.append(next);
  }

  // Cancel older requests so their results cannot replace newer ones.
  async function load(focusResults = false) {
    activeRequest?.abort();
    const request = new AbortController();
    activeRequest = request;
    const filters = state;
    currentRecords = [];
    rows.replaceChildren();
    table.hidden = true;
    list.hidden = true;
    list.replaceChildren();
    element("recordCount").textContent = "";
    renderOptional(null);
    showState("loading", "Loading attendance records…");
    let timedOut = false;
    const timeout = setTimeout(() => { timedOut = true; request.abort(); }, 12000);

    try {
      for (const [key, label] of [["date_from", "start"], ["date_to", "end"]]) {
        if (filters[key] && !validDate(filters[key])) throw new HistoryError("Invalid " + label + " date. Use YYYY-MM-DD.");
      }
      if (filters.date_from && filters.date_to && filters.date_from > filters.date_to) {
        throw new HistoryError("The start date cannot be later than the end date.");
      }

      const data = await fetchData(filters, request.signal);
      if (activeRequest !== request) return;

      const page = data.pagination;
      const last = Math.max(page.total_pages, 1);
      if (filters.page > last) {
        state = { ...filters, page: last };
        updateUrl(true);
        return load(focusResults);
      }
      if (page.current_page !== filters.page) throw new Error("Unexpected attendance page");
      currentRecords = data.records;
      rows.replaceChildren(...currentRecords.map(renderRow));
      table.hidden = !currentRecords.length;
      renderOptional(data);
      renderPages(page);
      showState(currentRecords.length ? "idle" : "empty",
        currentRecords.length ? "" : "No attendance records match these filters.");
      if (focusResults) element("recordCount").focus({ preventScroll: true });
    } catch (error) {
      console.error("FRONTEND FETCH ERROR:", error);
      if (activeRequest !== request) return;
      const known = error instanceof HistoryError;
      const offline = !navigator.onLine && !known;
      showState(offline ? "offline" : "error", offline ? "You are offline. Check your connection and try again." : timedOut ? "The attendance history request timed out. Try again."
        : (known ? error.message : "Attendance history could not be loaded. Check your connection and try again."),
      timedOut || !known || error.retry);
    } finally {
      clearTimeout(timeout);
    }
  }

  function dateKey(date) {
    return date.toISOString().slice(0, 10);
  }

  // Choose the start and end of the date range.
  function selectDate(date) {
    const from = element("from");
    const to = element("to");
    if (!choosingEnd) {
      from.value = date;
      to.value = "";
    } else if (date < from.value) {
      to.value = from.value;
      from.value = date;
    } else {
      to.value = date;
    }
    choosingEnd = !choosingEnd;
    renderCalendar(date);
  }

  // Draw the calendar and highlight the selected dates.
  function renderCalendar(focusDate = "") {
    const year = calendarDate.getUTCFullYear();
    const month = calendarDate.getUTCMonth();
    element("calendarMonth").value = String(month);
    element("calendarYear").textContent = String(year);
    const weekdayOffset = (calendarDate.getUTCDay() + 6) % 7;
    const from = element("from").value;
    const to = element("to").value;
    const focusKey = focusDate || (from?.slice(0, 7) === dateKey(calendarDate).slice(0, 7) ? from : dateKey(calendarDate));
    const controls = [];
    for (let i = 0; i < 42; i++) {
      const date = new Date(calendarDate);
      date.setUTCDate(i - weekdayOffset + 1);
      const key = dateKey(date);
      const selected = key === from || key === to;
      const control = button(String(date.getUTCDate()), () => selectDate(key));
      control.dataset.date = key;
      control.tabIndex = key === focusKey ? 0 : -1;
      control.setAttribute("aria-label", dayLabel.format(date));
      control.setAttribute("aria-pressed", String(selected));
      control.classList.toggle("adjacent", date.getUTCMonth() !== month);
      control.classList.toggle("between", !!(from && to && key >= from && key <= to));
      controls.push(control);
    }
    element("calendarDays").replaceChildren(...controls);
    if (focusDate) controls.find((control) => control.dataset.date === focusDate)?.focus();
  }

  function showRange(open, returnFocus = false) {
    range.hidden = !open;
    element("rangeBtn").setAttribute("aria-expanded", String(open));
    if (open) {
      element("from").value = state.date_from;
      element("to").value = state.date_to;
      element("dateError").hidden = true;
      choosingEnd = false;
      const reference = validDate(state.date_from) ? state.date_from : todayLabel.format(new Date());
      calendarDate = new Date(reference.slice(0, 7) + "-01T00:00:00Z");
      renderCalendar();
    }
    if (returnFocus) element("rangeBtn").focus();
  }

  function moveMonth(delta) {
    calendarDate.setUTCMonth(calendarDate.getUTCMonth() + delta);
    renderCalendar();
  }

  // Fill the date range from a shortcut such as last week.
  function setPreset(trigger) {
    const end = new Date(todayLabel.format(new Date()) + "T00:00:00Z");
    const start = new Date(end);
    const period = trigger.dataset.rangePeriod;
    if (period) {
      end.setUTCDate(0);
      start.setUTCDate(1);
      start.setUTCMonth(start.getUTCMonth() - (period === "quarter" ? 3 : 1));
    } else {
      const days = Number(trigger.dataset.rangeDays);
      start.setUTCDate(start.getUTCDate() - days);
      if (days === 1 || days === 7) end.setUTCDate(end.getUTCDate() - 1);
    }
    element("from").value = dateKey(start);
    element("to").value = dateKey(end);
    calendarDate = new Date(dateKey(end).slice(0, 7) + "-01T00:00:00Z");
    choosingEnd = false;
    renderCalendar();
  }

  // Reset the filters and return to the first page.
  function clearFilters() {
    showRange(false);
    go({
      employee: "",
      department: "",
      status: "",
      clock_in_time: "",
      clock_out_time: "",
      date_from: "",
      date_to: "",
      page: 1
    });
    element("search").focus();
  }

  element("filters").addEventListener("submit", (event) => {
    event.preventDefault();
    go({
      employee: element("search").value.trim(),
      department: element("department").value,
      status: element("status").value,
      clock_in_time: element("clock-in-time").value,
      clock_out_time: element("clock-out-time").value,
      page: 1
    });
  });


  element("calendarMonth").replaceChildren(...Array.from({ length: 12 }, (_, month) =>
    new Option(monthLabel.format(new Date(Date.UTC(2000, month, 1))), String(month))));
  element("calendarMonth").addEventListener("change", () => {
    calendarDate.setUTCMonth(Number(element("calendarMonth").value));
    renderCalendar();
  });
  element("calendarDays").addEventListener("keydown", (event) => {
    const offsets = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 };
    const offset = offsets[event.key];
    if (offset === undefined || !event.target.dataset.date) return;
    event.preventDefault();
    const date = new Date(event.target.dataset.date + "T00:00:00Z");
    date.setUTCDate(date.getUTCDate() + offset);
    const next = dateKey(date);
    calendarDate = new Date(next.slice(0, 7) + "-01T00:00:00Z");
    renderCalendar(next);
  });
  element("previousMonth").addEventListener("click", () => moveMonth(-1));
  element("nextMonth").addEventListener("click", () => moveMonth(1));
  for (const preset of range.querySelectorAll(".range-presets button")) {
    preset.addEventListener("click", () => setPreset(preset));
  }
  for (const id of ["from", "to"]) {
    element(id).addEventListener("change", () => {
      choosingEnd = false;
      element("dateError").hidden = true;
      renderCalendar();
    });
  }
  element("rangeBtn").addEventListener("click", () => showRange(range.hidden));
  for (const pill of element("pills").querySelectorAll("[data-status]")) {
    pill.addEventListener("click", () => {
      go({ status: pill.dataset.status, page: 1 });
    });
  }
  document.addEventListener("click", (event) => {
    if (!range.hidden && !event.composedPath().includes(range.parentElement)) showRange(false);
  });
  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && !range.hidden) showRange(false, true);
  });
  element("clearDates").addEventListener("click", () => {
    element("from").value = "";
    element("to").value = "";
    element("dateError").hidden = true;
    choosingEnd = false;
    renderCalendar();
  });
  element("applyDates").addEventListener("click", () => {
    const from = element("from").value;
    const to = element("to").value;
    if (from && to && from > to) {
      element("dateError").textContent = "The start date cannot be later than the end date.";
      element("dateError").hidden = false;
      return;
    }
    showRange(false, true);
    go({ employee: element("search").value.trim(), date_from: from, date_to: to, page: 1 });
  });

  element("clearFilters").addEventListener("click", clearFilters);
  element("clearEmptyFilters").addEventListener("click", clearFilters);
  element("retryHistory").addEventListener("click", () => load(true));
  window.addEventListener("popstate", () => {
    state = readState();
    showRange(false);
    restoreControls();
    load();
  });

  window.EditTime = window.EditTime || {};
  window.EditTime.reloadAttendanceHistory = () => load();
  // Let the corrections team update the matching row after a successful edit.
  window.EditTime.updateAttendanceRow = function (recordId, clockIn, clockOut, clockInDate, clockOutDate) {
    const record = currentRecords.find((item) => item.id === String(recordId));
    const currentRow = [...rows.children].find((row) => row.dataset.recordId === String(recordId));
    if (!record || !currentRow) throw new Error("The attendance record is not on this page.");

    const timePattern = /^(?:[01]\d|2[0-3]):[0-5]\d$/;
    const datePattern = /^\d{4}-\d{2}-\d{2}$/;
    if (!timePattern.test(clockIn) || (clockOut && !timePattern.test(clockOut)) ||
        !datePattern.test(clockInDate) || (clockOutDate && !datePattern.test(clockOutDate))) {
      throw new Error("The corrected times are invalid.");
    }
    record.date = clockInDate;
    record.clockIn = clockIn;
    record.clockOut = clockOut || "";
    record.clockOutDate = clockOutDate || "";
    record.status = record.clockOut ? "Completed" : "Still IN";
    currentRow.replaceWith(renderRow(record));
  };

  state = readState();
  updateUrl(true);
  restoreControls();
  load();
})();


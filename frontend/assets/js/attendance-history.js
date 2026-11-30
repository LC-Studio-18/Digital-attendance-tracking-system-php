// ---- Dummy data switch: set USE_DUMMY to false ONLY after the go-ahead ----
const USE_DUMMY = true;
const BASE_URL = "";                    // real API base URL goes here
const ENDPOINT = "/attendance/history"; // confirm with Khanya G (S2-17a)

// URL parameter names (send these to Zaarah for the Export CSV button)
const FILTERS = ["search", "department", "status", "in", "out", "from", "to"];
const COLOURS = ["#8f1d1d", "#2d3a7a", "#3b8a2a", "#f08a1a", "#5b5bd6", "#b02ab0", "#b0182a", "#e5333a"];

const $ = (id) => document.getElementById(id);
const esc = (s) => String(s ?? "").replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
const urlParams = new URLSearchParams(location.search);
const state = Object.fromEntries(FILTERS.map((k) => [k, urlParams.get(k) || ""]));
let data = null;

function syncUrl() {
  const p = new URLSearchParams();
  FILTERS.forEach((k) => state[k] && p.set(k, state[k]));
  const qs = p.toString();
  history.replaceState(null, "", qs ? "?" + qs : location.pathname);
}

async function load() {
  const url = USE_DUMMY ? "assets/data/attendance-history.json" : BASE_URL + ENDPOINT + location.search;
  const res = await fetch(url);
  if (!res.ok) throw new Error("HTTP " + res.status);
  return res.json();
}

// Only used with dummy data. With the real endpoint the backend does the filtering.
function applyFilters(records) {
  const q = state.search.trim().toLowerCase();
  return records.filter((r) =>
    (!q || r.name.toLowerCase().includes(q) || r.staff_id.toLowerCase().includes(q)) &&
    (!state.department || r.department === state.department) &&
    (!state.status || r.status === state.status) &&
    (!state.in || (r.clock_in && r.clock_in >= state.in)) &&
    (!state.out || (r.clock_out && r.clock_out <= state.out)) &&
    (!state.from || r.date >= state.from) &&
    (!state.to || r.date <= state.to));
}

const initials = (n) => { const p = n.trim().split(/\s+/); return (p[0][0] + p[p.length - 1][0]).toUpperCase(); };
// Avatar colours copied from the Figma for the dummy staff; any other staff get a colour from their ID.
const AVATARS = { "LC-322": "#8f1d1d", "LC-245": "#2d3a7a", "LC-298": "#3b8a2a", "LC-320": "#f08a1a", "LC-210": "#5b5bd6", "LC-324": "#b02ab0", "LC-213": "#b0182a", "LC-145": "#e5333a" };
const colour = (id) => AVATARS[id] || COLOURS[[...id].reduce((a, c) => a + c.charCodeAt(0), 0) % COLOURS.length];

// S2-17b: small clock icon for the Late Onsite pill.
const CLOCK_ICON = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>';

function statusCell(r) {
  if (r.status === "onsite") {
    // S2-17b: any onsite record with late: true gets the red Late Onsite pill.
    if (r.late) return '<span class="pill late-onsite">' + CLOCK_ICON + "Late Onsite</span>";
    return '<span class="pill">Onsite</span>';
  }
  if (r.status === "offsite") return '<span class="pill off">Offsite</span>';
  return '<span class="muted">Not Checked In</span>';
}

function render() {
  const rows = USE_DUMMY ? applyFilters(data.records) : data.records;
  $("records").innerHTML = rows.map((r) => {
    // S2-17b: the clock-in time stays in the normal text style, late or not.
    const inTime = r.clock_in ? esc(r.clock_in) : "&mdash;";
    const recordId = esc(r.record_id ?? "");
    const editButton = '<button class="edit-time-row-button" type="button" data-edit-time-open data-record-id="' + recordId + '"' +
      ' data-edit-time-staff-name="' + esc(r.name) + '"' +
      ' data-edit-time-staff-id="' + esc(r.staff_id) + '"' +
      ' data-edit-time-clock-in="' + esc(r.clock_in || "") + '"' +
      ' data-edit-time-clock-out="' + esc(r.clock_out || "") + '"' +
      ' aria-haspopup="dialog" aria-controls="edit-time-modal"' +
      ' aria-label="' + esc("Edit attendance times for " + r.name + " (" + r.staff_id + ")") + '">' +
      '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' +
      '<path d="m14.7 5.3 4 4M4 20l4.5-1 10.1-10.1a2.1 2.1 0 0 0-3-3L5.5 16 4 20Z"></path>' +
      "</svg></button>";
    return '<li class="rec" data-record-id="' + recordId + '"><span class="av" style="background:' + colour(r.staff_id) + '">' + esc(initials(r.name)) + "</span>" +
      '<div class="who"><strong>' + esc(r.name) + "</strong><small>" + esc(r.staff_id) + "</small></div>" +
      '<span class="dept">' + esc(r.department) + '</span><div class="st">' + statusCell(r) + "</div>" +
      '<div class="c"><span class="lbl">In</span>' + inTime + "</div>" +
      '<div class="c"><span class="lbl">Out</span>' + esc(r.clock_out || "\u2014") + "</div>" +
      '<div class="row-actions edit-time-row-actions" data-staff-id="' + esc(r.staff_id) + '">' + editButton + "</div></li>";
  }).join("");
  showMessage(rows.length ? "" : "No records match these filters. Clear a filter to see more.");
  $("status").value = state.status;
  $("rangeBtn").classList.toggle("on", !!(state.from || state.to));
  ["in", "out"].forEach((k) => $(k).classList.toggle("has-value", !!state[k]));
  document.querySelectorAll("#pills button").forEach((b) => b.classList.toggle("on", b.dataset.status === state.status && state.status !== ""));
}

function showMessage(text) { const m = $("message"); m.textContent = text; m.hidden = !text; }

function renderStatic() {
  $("cOnsite").textContent = data.summary.onsite;
  $("cAll").textContent = data.summary.all_staff;
  $("cOffsite").textContent = data.summary.offsite;
  const depts = [...new Set(data.records.map((r) => r.department))].sort();
  $("department").innerHTML = '<option value="">All Departments</option>' + depts.map((d) => '<option value="' + esc(d) + '">' + esc(d) + "</option>").join("");
  $("activity").innerHTML = data.recent_activity.map((a) =>
    "<li><span>" + esc(a.time) + "</span><span>" + esc(a.name) + (a.action ? "<em>&bull;" + esc(a.action) + "</em>" : "") + "</span></li>").join("");
}

window.EditTime = window.EditTime || {};
window.EditTime.updateAttendanceRow = function (recordId, clockIn, clockOut) {
  if (!data) {
    throw new Error("Attendance records are not loaded.");
  }

  const record = data.records.find((item) => String(item.record_id) === String(recordId));
  if (!record) {
    throw new Error("The attendance record could not be found. Refresh the page and try again.");
  }

  record.clock_in = clockIn || null;
  record.clock_out = clockOut || null;
  data.recent_activity.unshift({
    time: new Intl.DateTimeFormat(undefined, { hour: "2-digit", minute: "2-digit", hour12: false }).format(new Date()),
    name: record.name,
    action: "Time Corrected"
  });

  renderStatic();
  render();
};

function setFilter(key, value) { state[key] = value; syncUrl(); render(); }

let timer;
$("search").addEventListener("input", (e) => { clearTimeout(timer); timer = setTimeout(() => setFilter("search", e.target.value), 250); });
["department", "status", "in", "out", "from", "to"].forEach((k) => $(k).addEventListener("change", (e) => setFilter(k, e.target.value)));
$("pills").addEventListener("click", (e) => { const b = e.target.closest("button"); if (b) setFilter("status", b.dataset.status); });
function toggleRange(open) {
  $("rangePanel").hidden = !open;
  $("rangeBtn").setAttribute("aria-expanded", open);
}
$("rangeBtn").addEventListener("click", () => toggleRange($("rangePanel").hidden));
document.addEventListener("click", (e) => { if (!e.target.closest(".range")) toggleRange(false); });
document.addEventListener("keydown", (e) => { if (e.key === "Escape") toggleRange(false); });
$("clearDates").addEventListener("click", () => {
  $("from").value = ""; $("to").value = ""; state.from = ""; state.to = "";
  syncUrl(); render();
});

(async function init() {
  $("search").value = state.search; $("in").value = state.in; $("out").value = state.out; $("from").value = state.from; $("to").value = state.to;
  showMessage("Loading attendance records...");
  try {
    data = await load();
    renderStatic();
    $("department").value = state.department;
    render();
  } catch (err) {
    showMessage("Could not load attendance records. Check your connection and refresh the page.");
  }
})();
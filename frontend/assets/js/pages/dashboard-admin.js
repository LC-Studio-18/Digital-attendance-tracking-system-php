// S2-16b Live Onsite Dashboard: fetch, 30s refresh, loading/empty/error states.
const DATA_URL = window.F4_ONSITE_URL || 'health.php?onsite=1';
const REFRESH_MS = 30000, TIMEOUT_MS = 10000;
const COLORS = ['#b4e61d','#2f6b6b','#ff6fd8','#ffb347','#6c8cff','#8e44ad'];
const LABEL = {present:'Present',absent:'Clocked Out',not_checked_in:'Not Checked In',away:'Away'};
const NO_RECORDS_MESSAGE = 'No records yet.';
const $ = id => document.getElementById('f4-dashboard-admin-' + id);
let data = null, lastOk = null, tab = 'all', busy = false, refreshAfterCurrent = false;

const h = (tag, cls, text) => { const e = document.createElement(tag); if (cls) e.className = cls; if (text != null) e.textContent = text; return e; };
const hhmm = iso => iso ? new Date(iso).toLocaleTimeString('en-ZA',{timeZone:'Africa/Johannesburg',hour:'2-digit',minute:'2-digit',hour12:false}) : '——';
const initials = n => n.split(/\s+/).map(w => w[0]).slice(0,2).join('').toUpperCase();
const isPrevDay = iso => iso && new Date(iso).toLocaleDateString('en-ZA',{timeZone:'Africa/Johannesburg'}) !== new Date().toLocaleDateString('en-ZA',{timeZone:'Africa/Johannesburg'});
const onsite = s => s.status === 'present' && s.clock_in && !s.clock_out;
function ago(iso){ const m = Math.max(0, Math.round((Date.now() - new Date(iso)) / 60000));
  return m < 1 ? 'just now' : m < 60 ? m + 'm ago' : m < 1440 ? Math.floor(m/60) + 'h ago' : Math.floor(m/1440) + 'd ago'; }

function header(){
  const now = new Date(), hr = now.getHours();
  $('date').textContent = now.toLocaleDateString('en-ZA',{weekday:'long',day:'numeric',month:'long',year:'numeric'});
  $('greet-text').textContent = hr < 12 ? 'Good morning' : hr < 18 ? 'Good afternoon' : 'Good evening';
}

function setState(kind, msg) {
    const state = $('state');
    const tableWrapper = $('rows').parentElement.parentElement;

    state.replaceChildren();

    state.className = 'f4-dashboard-admin__state';

    state.hidden = !kind;

    tableWrapper.setAttribute(
        'aria-busy',
        kind === 'loading' ? 'true' : 'false'
    );

    if (!kind) return;

    // Loading state
    if (kind === 'loading') {
        const spinner = h('div', 'f4-dashboard-admin__spin');
        state.append(spinner);
    }

    // Message
    const message = h('div', null, msg);
    state.append(message);

    // Error state with retry button
    if (kind === 'error') {
        state.classList.add('f4-dashboard-admin__state--error');

        const retryButton = h(
            'button',
            'f4-dashboard-admin__button',
            'Try again'
        );

        retryButton.type = 'button';

        retryButton.addEventListener('click', () => {
            load(true);
        });

        state.append(retryButton);
    }
}

function renderRows(){
  const body = $('rows'); body.replaceChildren();
  const list = data.staff.filter(s => tab === 'all' || s.status === tab);
  if (!list.length){ setState('empty', tab === 'all' ? NO_RECORDS_MESSAGE : NO_RECORDS_MESSAGE.replace('.', ' for ' + LABEL[tab] + '.')); return; }
  setState(null);
  list.forEach(s => {
    const prev = s.previous_day === true || s.is_previous_day === true;
    const tr = h('tr', prev ? 'f4-dashboard-admin__row--previous-day' : '');

    const m = h('td');
    const w = h('div','f4-dashboard-admin__member');
    const a = h('span','f4-dashboard-admin__av',initials(s.name));

    a.style.background = COLORS[s.id % COLORS.length];

    // Employee name and ID
    const details = h('div', 'f4-dashboard-admin__member-details');
    const name = h('span', 'f4-dashboard-admin__member-name', s.name);
    const employeeId = h('small', 'f4-dashboard-admin__employee-id', s.employee_id || '');

    details.append(name, employeeId);
    w.append(a, details);
    m.append(w);

    const st = h('td'); st.append(h('span','f4-dashboard-admin__pill f4-dashboard-admin__pill--' + s.status, LABEL[s.status] || s.status));
    const inn = h('td', null, hhmm(s.clock_in));
    if (prev){ const f = h('span','f4-dashboard-admin__flag','Previous day'); f.title = 'Clocked in ' + new Date(s.clock_in).toLocaleDateString('en-ZA',{day:'numeric',month:'short'}) + ' and not clocked out'; inn.append(f); }
    tr.append(m, h('td',null,s.department), st, inn, h('td',null,hhmm(s.clock_out)));
    body.append(tr);
  });
}


function renderStats() {
  const summary = data.summary || {};

  $('lead').textContent =
    'Live attendance data. ' + data.total_count +
    ' staff currently onsite.';

  $('s-on').textContent = summary.onsite ?? data.total_count;
  $('s-off').textContent = summary.offsite ?? 0;
  $('s-nci').textContent = summary.not_checked_in ?? 0;
  $('s-late').textContent = summary.late ?? 0;
}


function renderFeed(){
  const f = $('feed'); f.replaceChildren(); const items = data.activity || [];
  $('feed-state').textContent = NO_RECORDS_MESSAGE;
  $('feed-state').hidden = items.length > 0;
  items.forEach(a => { const li = h('li'); li.append(h('time',null,ago(a.at)), h('b',null,a.name), h('span',null,a.action + ' at ' + hhmm(a.at))); f.append(li); });
}

const BAR_COLORS = ['#2f9bff','#2cf24a','#ff2d4a','#ff8c1a','#ff1f87'];
const PIE_COLORS = ['#2f9bff','#ff3b4e','#2cf27a','#8a4dff','#ff9a2e','#ff5cf0'];
const lighten = (hex, t) => '#' + [1,3,5].map(k => Math.round(parseInt(hex.slice(k, k + 2), 16) * (1 - t) + 255 * t).toString(16).padStart(2, '0')).join('');
const sv = (tag, attrs, text) => { const e = document.createElementNS('http://www.w3.org/2000/svg', tag); for (const k in attrs) e.setAttribute(k, attrs[k]); if (text != null) e.textContent = text; return e; };

function renderCharts(){ renderWeek(); renderDepartments(); }

function renderWeek(){
  const host = $('bars'); host.replaceChildren();
  const wk = data.week || [], ymax = Math.ceil(Math.max(1, ...wk.map(d => d.count)) / 10) * 10;
  if (!wk.length) {
    host.append(h('div', 'f4-dashboard-admin__empty-s', NO_RECORDS_MESSAGE));
    $('wk-leg').replaceChildren();
    return;
  }
  const plot = h('div','f4-dashboard-admin__plot'), cols = h('div','f4-dashboard-admin__cols'), days = h('div','f4-dashboard-admin__days');
  for (let i = 0; i <= 4; i++){ const g = h('div','f4-dashboard-admin__gridline'); g.style.bottom = (i * 25) + '%'; g.append(h('span',null,Math.round(ymax * i / 4))); plot.append(g); }
  wk.forEach((d,i) => {
    const c = BAR_COLORS[i % BAR_COLORS.length], col = h('div','f4-dashboard-admin__col'), val = h('em',null,d.count), bar = h('span');
    val.style.color = c; bar.style.height = (d.count / ymax * 100) + '%'; bar.style.background = 'linear-gradient(to bottom, ' + c + ', ' + lighten(c, .65) + ')';
    col.append(val, bar); cols.append(col); days.append(h('span',null,d.day));
  });
  plot.append(cols); host.append(plot, days);
  const wl = $('wk-leg'); wl.replaceChildren();
  wk.forEach((d,i) => { const x = h('span',null,d.day), dot = h('i'); dot.style.background = BAR_COLORS[i % BAR_COLORS.length]; x.prepend(dot); wl.append(x); });
}

function renderDepartments(){
  let list = data.departments;
  if (!Array.isArray(list)){ const m = {}; data.staff.filter(onsite).forEach(s => m[s.department] = (m[s.department] || 0) + 1); list = Object.keys(m).map(k => ({ name:k, count:m[k] })); }
  const total = list.reduce((n,d) => n + d.count, 0), host = $('pie'), lg = $('legend'); host.replaceChildren(); lg.replaceChildren();
  if (!total){ host.append(h('div','f4-dashboard-admin__empty-s',NO_RECORDS_MESSAGE)); return; }
  const svg = sv('svg',{ viewBox:'0 0 340 250', role:'img', 'aria-label':'Staff by department' }), defs = sv('defs',{}), cx = 170, cy = 125, r = 80;
  svg.append(defs); let a0 = -Math.PI / 2;
  list.forEach((d,i) => {
    const c = PIE_COLORS[i % PIE_COLORS.length], a1 = a0 + d.count / total * 2 * Math.PI, id = 'f4da-g' + i;
    const g = sv('linearGradient',{ id:id, x1:0, y1:0, x2:0, y2:1 }); g.append(sv('stop',{ offset:'0%', 'stop-color':c }), sv('stop',{ offset:'100%', 'stop-color':lighten(c, .6) })); defs.append(g);
    if (list.length === 1) svg.append(sv('circle',{ cx:cx, cy:cy, r:r, fill:'url(#' + id + ')' }));
    else svg.append(sv('path',{ d:'M' + cx + ' ' + cy + ' L' + (cx + r * Math.cos(a0)) + ' ' + (cy + r * Math.sin(a0)) + ' A' + r + ' ' + r + ' 0 ' + (a1 - a0 > Math.PI ? 1 : 0) + ' 1 ' + (cx + r * Math.cos(a1)) + ' ' + (cy + r * Math.sin(a1)) + ' Z', fill:'url(#' + id + ')' }));
    const mid = (a0 + a1) / 2, cs = Math.cos(mid), sn = Math.sin(mid), lx = cx + (r + 12) * cs, ly = cy + (r + 12) * sn + (sn < -0.5 ? -6 : sn > 0.5 ? 6 : 0);
    const anchor = cs > 0.3 ? 'start' : cs < -0.3 ? 'end' : 'middle';
    svg.append(sv('text',{ x:lx, y:ly, 'text-anchor':anchor, 'font-size':10, fill:'#0e2b33' }, d.name + ':'), sv('text',{ x:lx, y:ly + 11, 'text-anchor':anchor, 'font-size':10, fill:'#0e2b33' }, String(d.count)));
    const li = h('li',null,d.name), dot = h('i'); dot.style.background = c; li.prepend(dot); lg.append(li);
    a0 = a1;
  });
  host.append(svg);
}

function renderEarly() {
  const e = data.early || {};
  const rows = [...(e.rows || [])]
    .sort((a, b) => {
      // Most early days first
      if (b.early_days !== a.early_days) {
        return b.early_days - a.early_days;
      }

      // Earliest arrival breaks ties
      return a.earliest.localeCompare(b.earliest);
    })
    .slice(0, 5);

  const body = $('early-rows');
  body.replaceChildren();

  $('early-sub').textContent =
    (e.week_label || '') +
    '. Early means clocked in before ' +
    (e.threshold || '08:00');

  $('early-state').textContent = NO_RECORDS_MESSAGE;
  $('early-state').hidden = rows.length > 0;

  rows.forEach((r, i) => {
    const tr = h('tr');
    const member = h('td');
    const wrapper = h('div', 'f4-dashboard-admin__member');

    wrapper.append(
      h('span', 'f4-dashboard-admin__oval'),
      h('span', null, r.name)
    );

    member.append(wrapper);

    tr.append(
      h('td', null, (i + 1) + '.'),
      member,
      h('td', null, r.department),
      h('td', null, r.early_days + ' OF ' + r.total_days),
      h('td', null, r.earliest)
    );

    body.append(tr);
  });
}

function banner(msg, retry){
  const b = $('banner'); b.replaceChildren(); b.hidden = !msg; if (!msg) return;
  b.append(h('span',null,msg));
  if (retry){
    const r = h('button', null, 'Retry now');
    r.onclick = () => {
      const msgEl = b.querySelector('span');
      if (msgEl) msgEl.textContent = 'Retrying…';
      r.textContent = 'Retrying…'; r.disabled = true;
      load(true).finally(() => { r.disabled = false; r.textContent = 'Retry now'; });
    };
    b.append(r);
  }
}


function render(){
  renderStats();
  renderRows();
  renderFeed();
  renderCharts();
  renderEarly();

  const stamp = lastOk.toLocaleTimeString('en-ZA',{
    hour:'2-digit',
    minute:'2-digit',
    second:'2-digit',
    hour12:false
  });

  const liveTag = $('live-tag');
  if (liveTag) {
    liveTag.title = 'Updated ' + stamp;
  }

  const updated = $('updated');
  if (updated) {
    updated.textContent = stamp;
  }
}

function refreshAfterCorrection() {
  if (busy) {
    refreshAfterCurrent = true;
    return;
  }
  load(false);
}


async function load(manual) {
  if (busy) return;
  busy = true;

  if (!data) {
    setState('loading', 'Loading staff onsite…');
  }

  try {
    if (manual) {
      await new Promise(resolve => setTimeout(resolve, 700));
    }

    const response = await fetch(DATA_URL, {
      method: 'GET',
      cache: 'no-store',
      credentials: 'same-origin',
      signal: AbortSignal.timeout(TIMEOUT_MS)
    });

    if (!response.ok) {
      throw new Error('HTTP ' + response.status);
    }

    const result = await response.json();

    if (
      !result ||
      result.success !== true ||
      !Array.isArray(result.data)
    ) {
      throw new Error(result.message || 'Unexpected API response');
    }

    const staff = result.data.map((person, index) => ({
      ...person,
      id: person.staff_id ?? index,
      status: person.status || 'present',
      clock_out: person.clock_out ?? null
    }));

    data = {
      staff,
      total_count: result.total_count ?? staff.length,
      summary: result.summary || {},
      activity: result.activity || [],
      week: result.week || [],
      departments: result.departments || [],
      early: result.early || { rows: [] },
    };

    lastOk = new Date();

    banner(null);
    render();

  } catch (error) {
    console.error('Onsite refresh failed:', error);

    if (data) {
      banner(
        'Could not refresh. Showing data from ' +
        lastOk.toLocaleTimeString('en-ZA', {
          hour: '2-digit',
          minute: '2-digit',
          hour12: false
        }) +
        '. Trying again in 30 seconds.',
        true
      );

      if (manual) {
        const b = $('banner');
        b.classList.remove('f4-dashboard-admin__banner--flash');
        void b.offsetWidth;
        b.classList.add('f4-dashboard-admin__banner--flash');
      }

    } else {
      setState(
        'error',
        'Could not load staff data. Check your connection or admin login and try again.'
      );
    }

  } finally {
    busy = false;
    if (refreshAfterCurrent) {
      refreshAfterCurrent = false;
      load(false);
    }
  }
}

$('tabs').addEventListener('click', e => {
  const b = e.target.closest('button[data-t]'); if (!b) return; tab = b.dataset.t;
  document.querySelectorAll('[role=tab]').forEach(x => x.setAttribute('aria-selected', x === b));
  if (data) renderRows();
});
header();
load();
setInterval(() => {
    header();
    load();
}, REFRESH_MS);

if (typeof BroadcastChannel === 'function') {
  const activityChannel = new BroadcastChannel('lc-attendance-activity');
  activityChannel.addEventListener('message', event => {
    if (event.data?.type === 'attendance-corrected') {
      refreshAfterCorrection();
    }
  });
}

(function () {
    var btn = document.getElementById('f4-dashboard-admin-profile-btn');
    var panel = document.getElementById('f4-dashboard-admin-profile');
    var backdrop = document.getElementById('f4-dashboard-admin-profile-backdrop');
    var close = document.getElementById('f4-dashboard-admin-profile-close');
    if (!btn || !panel || !backdrop || !close) return;

    function setOpen(open) {
        panel.hidden = !open;
        backdrop.hidden = !open;
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.style.overflow = open ? 'hidden' : '';
        (open ? close : btn).focus();
    }

    btn.addEventListener('click', function () { setOpen(panel.hidden); });
    close.addEventListener('click', function () { setOpen(false); });
    backdrop.addEventListener('click', function () { setOpen(false); });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !panel.hidden) setOpen(false);
    });
    window.matchMedia('(min-width: 901px)').addEventListener('change', function (e) {
        if (e.matches) setOpen(false);
    });
})();
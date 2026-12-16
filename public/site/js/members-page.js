/* Members page behavior: member cards, search, status filter and the details pop-up.
   The member list comes from the database: the Blade view (resources/views/site/members.blade.php)
   prints it as `window.MEMBERS` just before this script loads. */
(function () {
  'use strict';

  var MEMBERS = window.MEMBERS || [];

  /* ---------- helpers ---------- */
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  var esc = function (s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  };
  function parseDate(iso) { var p = iso.split('-'); return new Date(+p[0], +p[1] - 1, +p[2]); }
  function fmtDate(iso) {
    try { return parseDate(iso).toLocaleDateString('en-PH', { year: 'numeric', month: 'long', day: 'numeric' }); }
    catch (e) { return iso; }
  }
  function ageOf(iso) {
    var b = parseDate(iso), n = new Date();
    var a = n.getFullYear() - b.getFullYear();
    var m = n.getMonth() - b.getMonth();
    if (m < 0 || (m === 0 && n.getDate() < b.getDate())) a--;
    return a;
  }
  function initials(name) {
    var p = String(name).trim().split(/\s+/).filter(Boolean);
    if (!p.length) return '?';
    return (p[0].charAt(0) + (p.length > 1 ? p[p.length - 1].charAt(0) : '')).toUpperCase();
  }
  var PAIRS = [['#17335F', '#1B6B78'], ['#0F1D36', '#9A6F0A'], ['#1B6B78', '#17335F'], ['#2E2A63', '#17335F'], ['#7C5300', '#0F1D36'], ['#0E4D57', '#223454'], ['#2B3A67', '#9A6F0A'], ['#16406B', '#0E4D57']];
  function avatarUri(m, i) {
    var c = PAIRS[i % PAIRS.length];
    var svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200">' +
      '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="' + c[0] + '"/><stop offset="1" stop-color="' + c[1] + '"/></linearGradient></defs>' +
      '<rect width="200" height="200" fill="url(#g)"/>' +
      '<g fill="none" stroke="#E2A71B" stroke-opacity=".28" stroke-width="1.5"><circle cx="150" cy="40" r="40"/><circle cx="150" cy="40" r="62"/><circle cx="150" cy="40" r="84"/><circle cx="40" cy="170" r="30"/><circle cx="40" cy="170" r="52"/></g>' +
      '<text x="100" y="104" text-anchor="middle" dominant-baseline="central" font-family="Arial Narrow, Arial, sans-serif" font-weight="800" font-size="78" fill="#EEF2F8" letter-spacing="2">' + esc(initials(m.name)) + '</text></svg>';
    return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
  }
  function portrait(m, i, alt) {
    var img = document.createElement('img');
    img.alt = alt || '';
    img.decoding = 'async';
    var fallback = avatarUri(m, i);
    var swapped = false;
    img.addEventListener('error', function () {
      if (swapped) return; // never retry the fallback itself, or a bad image would loop forever
      swapped = true;
      img.src = fallback;
    });
    img.src = m.photo || fallback;
    return img;
  }

  /* ---------- roster ---------- */
  var grid = $('#grid'), emptyMsg = $('#empty'), countLabel = $('#countLabel'), search = $('#q');
  var visible = MEMBERS.map(function (m, i) { return i; });
  var statusFilter = 'All';
  var tabs = $('#statusTabs');
  var counts = { All: $('#nAll'), Active: $('#nActive'), Inactive: $('#nInactive') };
  var lastFocus = null;

  var ICON_GO = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3l5 5-5 5"/></svg>';

  function renderGrid() {
    grid.innerHTML = '';
    visible.forEach(function (idx, pos) {
      var m = MEMBERS[idx];
      var li = document.createElement('li');
      li.style.setProperty('--i', pos);
      li.innerHTML =
        '<button class="card" type="button" data-idx="' + idx + '">' +
          '<span class="avatar"></span>' +
          '<span>' +
            '<span class="role">' + esc(m.role) + '</span>' +
            '<span class="name">' + esc(m.name) + '</span>' +
            '<span class="meta">' +
              '<span class="k">Invested</span><span>' + esc(fmtDate(m.date_invested)) + '</span>' +
              '<span class="k">Church</span><span>' + esc(m.church) + '</span>' +
            '</span>' +
          '</span>' +
          '<span class="go" aria-hidden="true">' + ICON_GO + '</span>' +
        '</button>';
      $('.avatar', li).appendChild(portrait(m, idx, 'Portrait of ' + m.name));
      grid.appendChild(li);
    });
    emptyMsg.hidden = visible.length !== 0;
    if (visible.length === 0) {
      var q = search.value.trim();
      var word = statusFilter === 'All' ? '' : statusFilter.toLowerCase() + ' ';
      emptyMsg.textContent = q
        ? 'No ' + word + 'members match that search.'
        : 'No ' + word + 'members yet.';
    }
    countLabel.textContent = visible.length === MEMBERS.length
      ? MEMBERS.length + (MEMBERS.length === 1 ? ' member' : ' members')
      : visible.length + ' of ' + MEMBERS.length + ' members';
  }

  function applyFilters() {
    var q = search.value.trim().toLowerCase();
    var perStatus = { All: 0, Active: 0, Inactive: 0 };
    visible = [];
    MEMBERS.forEach(function (m, i) {
      var hay = (m.name + ' ' + m.role + ' ' + m.church).toLowerCase();
      if (q && hay.indexOf(q) === -1) return;
      perStatus.All++;
      if (perStatus[m.status] !== undefined) perStatus[m.status]++;
      if (statusFilter === 'All' || m.status === statusFilter) visible.push(i);
    });
    // The tab counts follow the search box, so they always match what each tab would show.
    Object.keys(counts).forEach(function (k) { counts[k].textContent = perStatus[k]; });
    renderGrid();
  }
  search.addEventListener('input', applyFilters);
  tabs.addEventListener('click', function (e) {
    var b = e.target.closest('.tab'); if (!b) return;
    statusFilter = b.dataset.status;
    $$('.tab', tabs).forEach(function (t) { t.setAttribute('aria-pressed', t === b ? 'true' : 'false'); });
    applyFilters();
  });

  /* ---------- modal ---------- */
  var dlg = $('#dlg');

  function fillDialog(idx) {
    var m = MEMBERS[idx];
    var av = $('#dlgAvatar'); av.innerHTML = '';
    av.appendChild(portrait(m, idx, 'Portrait of ' + m.name));
    $('#dlgRole').textContent = m.role;
    $('#dlgName').textContent = m.name;
    $('#dlgDob').textContent = fmtDate(m.dob);
    $('#dlgAge').textContent = ageOf(m.dob) + ' years old';
    $('#dlgAddr').textContent = m.address;
    $('#dlgChurch').textContent = m.church;
    $('#dlgInvested').textContent = fmtDate(m.date_invested);
    var st = $('#dlgStatus');
    st.textContent = m.status;
    st.classList.toggle('is-active', m.status === 'Active');
  }
  function openMember(idx, trigger) {
    lastFocus = trigger || null;
    fillDialog(idx);
    if (!dlg.open) {
      if (typeof dlg.showModal === 'function') dlg.showModal(); else dlg.setAttribute('open', '');
      document.documentElement.classList.add('lock');
    }
    dlg.scrollTop = 0;
  }
  grid.addEventListener('click', function (e) {
    var btn = e.target.closest('.card');
    if (btn) openMember(+btn.dataset.idx, btn);
  });
  $('#dlgClose').addEventListener('click', function () { dlg.close(); });
  dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
  dlg.addEventListener('close', function () {
    document.documentElement.classList.remove('lock');
    if (lastFocus && document.contains(lastFocus)) lastFocus.focus();
  });

  /* ---------- start ---------- */
  applyFilters();
})();

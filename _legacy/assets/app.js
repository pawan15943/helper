/* Helper — shared page script (Phase 1) */
(function () {
  'use strict';

  function get(k) { try { return localStorage.getItem(k); } catch (e) { return null; } }
  function set(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }

  var root = document.documentElement;

  /* ---------- Language (same key the tool pages use) ---------- */
  function applyLang(lang) {
    root.lang = lang;
    document.querySelectorAll('[data-hi]').forEach(function (el) {
      if (!el.hasAttribute('data-en')) el.setAttribute('data-en', el.innerHTML);
      el.innerHTML = lang === 'hi' ? el.getAttribute('data-hi') : el.getAttribute('data-en');
    });
    ['placeholder', 'aria-label', 'content'].forEach(function (attr) {
      document.querySelectorAll('[data-hi-' + attr + ']').forEach(function (el) {
        var keep = 'data-en-' + attr;
        if (!el.hasAttribute(keep)) el.setAttribute(keep, el.getAttribute(attr) || '');
        el.setAttribute(attr, lang === 'hi' ? el.getAttribute('data-hi-' + attr) : el.getAttribute(keep));
      });
    });
    var t = document.querySelector('[data-title-hi]');
    if (t) {
      if (!t.dataset.titleEn) t.dataset.titleEn = document.title;
      document.title = lang === 'hi' ? t.dataset.titleHi : t.dataset.titleEn;
    }
    document.querySelectorAll('[data-lang-btn]').forEach(function (b) {
      b.setAttribute('aria-pressed', b.getAttribute('data-lang-btn') === lang ? 'true' : 'false');
    });
    renderStats();
  }

  var q = new URLSearchParams(location.search).get('lang');
  if (q === 'hi' || q === 'en') set('helper-lang', q);
  var lang = get('helper-lang') === 'hi' ? 'hi' : 'en';

  document.querySelectorAll('[data-lang-btn]').forEach(function (b) {
    b.addEventListener('click', function () {
      lang = b.getAttribute('data-lang-btn');
      set('helper-lang', lang);
      applyLang(lang);
    });
  });

  /* ---------- Theme ---------- */
  var themeBtn = document.getElementById('themeBtn');
  function isDark() {
    var t = root.getAttribute('data-theme');
    if (t) return t === 'dark';
    return window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches;
  }
  function paintThemeBtn() {
    if (!themeBtn) return;
    themeBtn.innerHTML = '<i data-lucide="' + (isDark() ? 'sun' : 'moon') + '"></i>';
    themeBtn.setAttribute('aria-label', lang === 'hi'
      ? (isDark() ? 'लाइट मोड' : 'डार्क मोड')
      : (isDark() ? 'Switch to light mode' : 'Switch to dark mode'));
    icons();
  }
  if (themeBtn) {
    themeBtn.addEventListener('click', function () {
      var next = isDark() ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      set('helper-theme', next);
      paintThemeBtn();
    });
  }

  /* ---------- Search + filter (home only) ---------- */
  var input = document.getElementById('toolSearch');
  var chips = document.querySelectorAll('[data-filter]');
  var rows = document.querySelectorAll('[data-tool]');
  var groups = document.querySelectorAll('[data-group]');
  var empty = document.getElementById('emptyState');
  var current = 'all';

  function norm(s) { return (s || '').toLowerCase().replace(/\s+/g, ' ').trim(); }

  function filter() {
    if (!rows.length) return;
    var term = norm(input ? input.value : '');
    var shown = 0;
    rows.forEach(function (r) {
      var okCat = current === 'all' || r.getAttribute('data-cat') === current;
      var extra = Array.prototype.map.call(r.querySelectorAll('[data-hi],[data-en]'), function (n) { return (n.getAttribute('data-hi') || '') + ' ' + (n.getAttribute('data-en') || ''); }).join(' ');
      var hay = norm(r.textContent + ' ' + extra + ' ' + (r.getAttribute('data-k') || ''));
      var okTerm = !term || term.split(' ').every(function (w) { return hay.indexOf(w) !== -1; });
      var show = okCat && okTerm;
      r.hidden = !show;
      if (show) shown++;
    });
    groups.forEach(function (g) {
      g.hidden = !g.querySelector('[data-tool]:not([hidden])');
    });
    if (empty) empty.classList.toggle('show', shown === 0);
    var box = input && input.closest('.search');
    if (box) box.classList.toggle('has-text', !!(input && input.value));
  }

  if (input) {
    input.addEventListener('input', filter);
    var clear = document.getElementById('clearSearch');
    if (clear) clear.addEventListener('click', function () { input.value = ''; filter(); input.focus(); });
  }
  chips.forEach(function (c) {
    c.addEventListener('click', function () {
      current = c.getAttribute('data-filter');
      chips.forEach(function (x) { x.setAttribute('aria-pressed', x === c ? 'true' : 'false'); });
      filter();
    });
  });
  var hash = location.hash.replace('#', '');
  if (hash && document.querySelector('[data-filter="' + hash + '"]')) {
    document.querySelector('[data-filter="' + hash + '"]').click();
  }

  /* ---------- Honest visitor count (counter.php) ---------- */
  var stats = null;
  function visitorId() {
    var k = 'helper_visitor_id', v = get(k);
    if (!v) { v = 'v_' + Math.random().toString(36).slice(2, 12) + '_' + Date.now(); set(k, v); }
    return v;
  }
  function renderStats() {
    var el = document.getElementById('statLine');
    if (!el || !stats || !stats.totalVisitors) return;
    var n = Number(stats.totalVisitors).toLocaleString('en-IN');
    el.innerHTML = lang === 'hi'
      ? '<b>' + n + '</b> लोगों ने अब तक Helper इस्तेमाल किया'
      : '<b>' + n + '</b> people have used Helper so far';
  }
  function loadStats() {
    if (location.protocol.indexOf('http') !== 0) return;
    var page = document.body.getAttribute('data-page') || 'index.html';
    fetch('./counter.php?page=' + encodeURIComponent(page) + '&vid=' + encodeURIComponent(visitorId()), { cache: 'no-store' })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (d) { if (d && d.success) { stats = d; renderStats(); } })
      .catch(function () {});
  }

  /* ---------- Icons ---------- */
  function icons() {
    if (window.lucide && window.lucide.createIcons) window.lucide.createIcons({ attrs: { 'aria-hidden': 'true' } });
  }

  applyLang(lang);
  paintThemeBtn();
  filter();
  icons();
  loadStats();
})();

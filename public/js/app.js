/* Helper — shared page script (language, theme, menus, home search, visitor count) */
(function () {
  'use strict';

  function get(k) { try { return localStorage.getItem(k); } catch (e) { return null; } }
  function set(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
  var root = document.documentElement;
  var lang = root.lang === 'hi' ? 'hi' : 'en';
  var stats = null;

  /* ---------- Icons ---------- */
  function icons() {
    if (window.lucide && window.lucide.createIcons) window.lucide.createIcons({ attrs: { 'aria-hidden': 'true' } });
  }

  /* ---------- Language ---------- */
  function applyLang(next, announce) {
    lang = next;
    root.lang = lang;
    // <option> can't hold the bilingual spans, so it carries data-en / data-hi instead
    document.querySelectorAll('option[data-hi]').forEach(function (o) {
      o.textContent = lang === 'hi' ? o.getAttribute('data-hi') : (o.getAttribute('data-en') || o.textContent);
    });
    ['placeholder', 'aria-label', 'alt'].forEach(function (attr) {
      document.querySelectorAll('[data-hi-' + attr + ']').forEach(function (el) {
        var keep = 'data-en-' + attr;
        if (!el.hasAttribute(keep)) el.setAttribute(keep, el.getAttribute(attr) || '');
        el.setAttribute(attr, lang === 'hi' ? el.getAttribute('data-hi-' + attr) : el.getAttribute(keep));
      });
    });
    var t = document.querySelector('[data-title-hi]');
    if (t) {
      if (!t.dataset.titleEn) t.dataset.titleEn = document.title;
      document.title = lang === 'hi' && t.dataset.titleHi ? t.dataset.titleHi : t.dataset.titleEn;
    }
    document.querySelectorAll('[data-lang-btn]').forEach(function (b) {
      b.setAttribute('aria-pressed', b.getAttribute('data-lang-btn') === lang ? 'true' : 'false');
    });
    paintThemeBtn();
    renderStats();
    if (announce) window.dispatchEvent(new Event('helper:lang')); // tool pages listen for this
  }
  document.querySelectorAll('[data-lang-btn]').forEach(function (b) {
    b.addEventListener('click', function () {
      var to = b.getAttribute('data-lang-btn');
      set('helper-lang', to);
      // pages with one URL per language (e-Mitra services) open the other URL instead of swapping text
      if (root.hasAttribute('data-lang-fixed')) { if (to !== lang) location.href = root.getAttribute('data-href-' + to); return; }
      applyLang(to, true);
    });
  });

  /* ---------- Theme ---------- */
  var themeBtn = document.getElementById('themeBtn');
  function isDark() { return root.getAttribute('data-theme') === 'dark'; }
  function paintThemeBtn() {
    if (!themeBtn) return;
    themeBtn.innerHTML = '<i data-lucide="' + (isDark() ? 'sun' : 'moon') + '"></i>';
    themeBtn.setAttribute('aria-label', lang === 'hi' ? (isDark() ? 'लाइट मोड' : 'डार्क मोड') : (isDark() ? 'Switch to light mode' : 'Switch to dark mode'));
    icons();
  }
  function setTheme(next) {
    root.setAttribute('data-theme', next);
    set('helper-theme', next);
    var m = document.querySelector('meta[name=theme-color]');
    if (m) m.setAttribute('content', next === 'dark' ? '#000000' : '#f5f5f7');
    paintThemeBtn();
    window.dispatchEvent(new Event('helper:theme'));
  }
  if (themeBtn) themeBtn.addEventListener('click', function () { setTheme(isDark() ? 'light' : 'dark'); });
  // follow the phone's setting until the visitor picks one themselves
  if (window.matchMedia) {
    var mq = matchMedia('(prefers-color-scheme: dark)');
    var follow = function (e) { if (!get('helper-theme')) { root.setAttribute('data-theme', e.matches ? 'dark' : 'light'); paintThemeBtn(); } };
    if (mq.addEventListener) mq.addEventListener('change', follow);
  }

  /* ---------- Header dropdowns ---------- */
  var dds = document.querySelectorAll('.dd');
  function closeDds(except) { dds.forEach(function (d) { if (d !== except) { d.classList.remove('open'); d.firstElementChild.setAttribute('aria-expanded', 'false'); } }); }
  function canHover() { return matchMedia('(hover:hover)').matches; }
  dds.forEach(function (d) {
    var btn = d.firstElementChild, closeTimer = null;
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      // with a mouse the hover already opened it, so a click must not toggle it shut; keyboard (detail 0) still toggles
      var open = (canHover() && e.detail > 0) ? true : !d.classList.contains('open');
      closeDds(d);
      d.classList.toggle('open', open);
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    d.addEventListener('mouseenter', function () { if (canHover()) { clearTimeout(closeTimer); closeDds(d); d.classList.add('open'); btn.setAttribute('aria-expanded', 'true'); } });
    // short delay so a slightly diagonal move from the button to the panel does not close it
    d.addEventListener('mouseleave', function () { if (canHover()) { clearTimeout(closeTimer); closeTimer = setTimeout(function () { d.classList.remove('open'); btn.setAttribute('aria-expanded', 'false'); }, 150); } });
  });
  document.addEventListener('click', function () { closeDds(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeDds(); closeSheet(); } });

  /* ---------- Tools sheet (phone tab bar) ---------- */
  var sheetBtns = document.querySelectorAll('[data-open-sheet]');
  function closeSheet() {
    document.body.classList.remove('sheet-open');
    sheetBtns.forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
  }
  sheetBtns.forEach(function (b) {
    b.addEventListener('click', function () {
      var open = !document.body.classList.contains('sheet-open');
      document.body.classList.toggle('sheet-open', open);
      b.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });
  var bd = document.getElementById('sheetBackdrop');
  if (bd) bd.addEventListener('click', closeSheet);
  document.querySelectorAll('[data-close-sheet]').forEach(function (b) { b.addEventListener('click', closeSheet); });

  /* quick-nav search */
  var qn = document.getElementById('qnSearch');
  if (qn) {
    qn.addEventListener('input', function () {
      var term = norm(qn.value), shown = 0;
      document.querySelectorAll('.qn-row').forEach(function (r) {
        var ok = !term || term.split(' ').every(function (w) { return norm(r.textContent + ' ' + (r.getAttribute('data-k') || '')).indexOf(w) !== -1; });
        r.hidden = !ok; if (ok) shown++;
      });
      document.querySelectorAll('.qn-group').forEach(function (g) { g.hidden = !g.querySelector('.qn-row:not([hidden])'); });
      var em = document.getElementById('qnEmpty'); if (em) em.classList.toggle('show', shown === 0);
    });
  }
  var fab = document.getElementById('quickNavFab');
  if (fab) fab.addEventListener('click', function () { if (document.body.classList.contains('sheet-open') && qn && matchMedia('(min-width:860px)').matches) setTimeout(function () { qn.focus(); }, 60); });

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
      var hay = norm(r.textContent + ' ' + (r.getAttribute('data-k') || ''));
      var okTerm = !term || term.split(' ').every(function (w) { return hay.indexOf(w) !== -1; });
      r.hidden = !(okCat && okTerm);
      if (!r.hidden) shown++;
    });
    groups.forEach(function (g) { g.hidden = !g.querySelector('[data-tool]:not([hidden])'); });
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
  /* #calc, #pdf … in the address picks that filter — on load, and when a link on this page changes it
     (e.g. "All calculators" in the menu while already on the home page) */
  function hashFilter() {
    var hash = location.hash.replace('#', ''), chip = hash && document.querySelector('[data-filter="' + hash + '"]');
    if (!chip) return;
    chip.click();
    var box = document.querySelector('.filters');
    if (box && location.hash) setTimeout(function () { box.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 30);
  }
  hashFilter();
  window.addEventListener('hashchange', hashFilter);

  /* ---------- Visitor count ---------- */
  function visitorId() {
    var k = 'helper_visitor_id', v = get(k);
    if (!v) { v = 'v_' + Math.random().toString(36).slice(2, 12) + '_' + Date.now(); set(k, v); }
    return v;
  }
  function renderStats() {
    var el = document.getElementById('statLine');
    if (!el || !stats || !stats.totalVisitors) return;
    var n = Number(stats.totalVisitors).toLocaleString('en-IN');
    el.innerHTML = lang === 'hi' ? '<b>' + n + '</b> लोगों ने अब तक Helper इस्तेमाल किया' : '<b>' + n + '</b> people have used Helper so far';
  }
  function loadStats() {
    if (location.protocol.indexOf('http') !== 0) return;
    var page = document.body.getAttribute('data-page') || 'home';
    var base = document.body.getAttribute('data-visit-url');
    if (!base) return;
    // every load is a view; the server counts each visitor only once per page
    fetch(base + '?page=' + encodeURIComponent(page) + '&vid=' + encodeURIComponent(visitorId()), { cache: 'no-store' })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (d) { if (d && d.success) { stats = d; renderStats(); } })
      .catch(function () {});
  }

  /* ---------- Feedback card ---------- */
  var fb = document.getElementById('feedback');
  if (fb) {
    var votes = fb.querySelectorAll('.fb-vote'), step1 = fb.querySelector('.fb-form'), more = fb.querySelector('.fb-more'),
        done = fb.querySelector('.fb-done'), err = fb.querySelector('.fb-err'), saved = null;
    function post(body) {
      var token = document.querySelector('meta[name=csrf-token]');
      var t = document.querySelector('[data-title-hi]');
      body.page = fb.getAttribute('data-page');
      body.page_title = (lang === 'hi' && t && t.getAttribute('data-title-hi')) || document.title;
      body.lang = lang;
      body.vid = visitorId();
      return fetch(fb.getAttribute('data-url'), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token ? token.content : '' },
        body: JSON.stringify(body)
      }).then(function (r) { if (!r.ok) throw new Error('bad'); return r.json(); });
    }
    function finish() { step1.hidden = true; more.hidden = true; done.hidden = false; }
    // step 1: one tap on 👍 / 👎 saves straight away
    votes.forEach(function (b) {
      b.addEventListener('click', function () {
        if (saved) return;
        votes.forEach(function (x) { x.disabled = true; x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
        err.hidden = true;
        post({ helpful: b.getAttribute('data-helpful') === '1' }).then(function (d) {
          saved = d; step1.hidden = true; more.hidden = false;
          more.querySelector('textarea').focus({ preventScroll: true });
        }).catch(function () {
          votes.forEach(function (x) { x.disabled = false; x.setAttribute('aria-pressed', 'false'); });
          err.hidden = false;
        });
      });
    });
    // step 2 (optional): comment + email are added to the answer saved above
    more.addEventListener('submit', function (e) {
      e.preventDefault();
      var comment = more.comment.value.trim(), email = more.email.value.trim();
      if (!comment && !email) { finish(); return; }
      if (email && !more.email.checkValidity()) { more.email.focus(); return; }
      var send = more.querySelector('.fb-send');
      send.disabled = true;
      post({ id: saved.id, token: saved.token, comment: comment, email: email, website: more.website.value })
        .then(finish)
        .catch(function () { send.disabled = false; send.textContent = lang === 'hi' ? 'दोबारा कोशिश करें' : 'Try again'; });
    });
    more.querySelector('.fb-skip').addEventListener('click', finish);
  }

  applyLang(lang, false);
  paintThemeBtn();
  filter();
  icons();
  loadStats();
})();

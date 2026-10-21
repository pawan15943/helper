/* Helper admin — small UI helpers: icons, theme, mobile menu, toasts, confirm dialog, list filters, dialogs. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  function icons() { if (window.lucide) lucide.createIcons(); }
  icons();

  /* theme */
  var tb = $('#themeBtnAd');
  if (tb) tb.addEventListener('click', function () {
    var n = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', n); try { localStorage.setItem('helper-theme', n); } catch (e) {}
  });

  /* user menu closes on outside click */
  document.addEventListener('click', function (e) { var m = $('#umenu'); if (m && m.open && !m.contains(e.target)) m.open = false; });
  document.addEventListener('keydown', function (e) { var m = $('#umenu'); if (e.key === 'Escape' && m) m.open = false; });

  /* mobile menu */
  var mb = $('#menuBtn'), scrim = $('#scrim');
  if (mb) mb.addEventListener('click', function () { document.body.classList.toggle('nav-open'); });
  if (scrim) scrim.addEventListener('click', function () { document.body.classList.remove('nav-open'); });

  /* toasts auto-hide */
  $$('.toast').forEach(function (t) { setTimeout(function () { t.classList.add('out'); setTimeout(function () { t.remove(); }, 300); }, 4200); });

  /* confirm dialog for destructive forms */
  var dlg = $('#confirmDlg'), pending = null;
  $$('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (f.dataset.ok) return;
      e.preventDefault(); pending = f;
      $('#cfMsg').textContent = f.getAttribute('data-confirm');
      $('#cfTitle').textContent = f.getAttribute('data-title') || 'Are you sure?';
      if (dlg.showModal) dlg.showModal(); else if (confirm(f.getAttribute('data-confirm'))) { f.dataset.ok = 1; f.submit(); }
    });
  });
  if (dlg) {
    $('#cfNo').addEventListener('click', function () { dlg.close(); pending = null; });
    $('#cfYes').addEventListener('click', function () { dlg.close(); if (pending) { pending.dataset.ok = 1; pending.submit(); } });
  }

  /* generic dialogs: <button data-open="#id"> */
  $$('[data-open]').forEach(function (b) { b.addEventListener('click', function () { var d = $(b.getAttribute('data-open')); if (d && d.showModal) d.showModal(); }); });
  $$('[data-close]').forEach(function (b) { b.addEventListener('click', function () { var d = b.closest('dialog'); if (d) d.close(); }); });
  $$('dialog.dlg').forEach(function (d) { d.addEventListener('click', function (e) { if (e.target === d) d.close(); }); });

  /* list filters: container[data-list] > rows[data-row] with data-text, data-status, data-cat */
  $$('[data-list]').forEach(function (box) {
    var q = $('[data-q]', box), rows = $$('[data-row]', box), empty = $('[data-empty]', box), chips = $$('[data-chip]', box), cur = 'all';
    function apply() {
      var term = (q ? q.value : '').toLowerCase().trim(), shown = 0;
      rows.forEach(function (r) {
        var okT = !term || (r.getAttribute('data-text') || '').toLowerCase().indexOf(term) !== -1;
        var okC = cur === 'all' || r.getAttribute('data-status') === cur || r.getAttribute('data-cat') === cur;
        r.hidden = !(okT && okC); if (!r.hidden) shown++;
      });
      if (empty) empty.hidden = shown !== 0;
    }
    if (q) q.addEventListener('input', apply);
    chips.forEach(function (c) { c.addEventListener('click', function () { cur = c.getAttribute('data-chip'); chips.forEach(function (x) { x.setAttribute('aria-pressed', x === c ? 'true' : 'false'); }); apply(); }); });
  });

  /* keep unsaved-form warning light: focus first invalid field */
  $$('form').forEach(function (f) { f.addEventListener('invalid', function (e) { e.target.scrollIntoView({ block: 'center' }); }, true); });

  /* ===== interactive extras ===== */
  var csrf = (document.querySelector('meta[name=csrf-token]') || {}).content || '';
  function toast(msg, kind) {
    var box = $('#toasts'); if (!box) return;
    var t = document.createElement('div'); t.className = 'toast ' + (kind || 'ok');
    t.innerHTML = '<i data-lucide="' + (kind === 'err' ? 'alert-circle' : 'check-circle-2') + '"></i><span></span>'; t.querySelector('span').textContent = msg;
    box.appendChild(t); icons();
    setTimeout(function () { t.classList.add('out'); setTimeout(function () { t.remove(); }, 300); }, 2600);
  }
  function post(url, body) {
    return fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' }, body: body ? JSON.stringify(body) : '{}' })
      .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); });
  }
  window.AdminToast = toast;

  /* live / hidden switch (no page reload) */
  $$('input[data-toggle]').forEach(function (cb) {
    cb.addEventListener('change', function () {
      var want = cb.checked; cb.disabled = true;
      post(window.ADMIN_ROUTES.toggle + '/' + cb.getAttribute('data-toggle') + '/' + cb.getAttribute('data-id')).then(function (r) {
        cb.checked = r.active; var st = cb.parentNode.querySelector('[data-state]');
        if (st) st.textContent = r.active ? st.getAttribute('data-on') : st.getAttribute('data-off');
        var row = cb.closest('[data-row]'); if (row && row.hasAttribute('data-status')) row.setAttribute('data-status', r.active ? 'live' : 'hidden');
        toast(r.active ? 'Now visible on the site' : 'Hidden from the site');
      }).catch(function () { cb.checked = !want; toast('Could not change it. Please try again.', 'err'); }).then(function () { cb.disabled = false; });
    });
  });

  /* drag to reorder (rows with the same data-group) */
  var drag = null;
  $$('[data-row][draggable]').forEach(function (row) {
    row.addEventListener('dragstart', function (e) { drag = row; row.classList.add('dragging'); e.dataTransfer.effectAllowed = 'move'; try { e.dataTransfer.setData('text/plain', row.getAttribute('data-id')); } catch (x) {} });
    row.addEventListener('dragend', function () { row.classList.remove('dragging'); $$('.over-top,.over-bottom').forEach(function (r) { r.classList.remove('over-top', 'over-bottom'); }); drag = null; });
    row.addEventListener('dragover', function (e) {
      if (!drag || drag === row || drag.getAttribute('data-group') !== row.getAttribute('data-group')) return;
      e.preventDefault(); var before = e.clientY < row.getBoundingClientRect().top + row.offsetHeight / 2;
      row.classList.toggle('over-top', before); row.classList.toggle('over-bottom', !before);
    });
    row.addEventListener('dragleave', function () { row.classList.remove('over-top', 'over-bottom'); });
    row.addEventListener('drop', function (e) {
      if (!drag || drag === row || drag.getAttribute('data-group') !== row.getAttribute('data-group')) return;
      e.preventDefault(); var before = row.classList.contains('over-top');
      row.parentNode.insertBefore(drag, before ? row : row.nextSibling);
      // keep a parent's children right under it on menus
      var group = row.getAttribute('data-group'), kind = row.getAttribute('data-kind');
      var ids = $$('[data-row][data-group="' + group + '"]').map(function (r) { return +r.getAttribute('data-id'); });
      post(window.ADMIN_ROUTES.reorder + '/' + kind, { ids: ids }).then(function () { toast('Order saved'); if (kind === 'menu') setTimeout(function () { location.reload(); }, 500); }).catch(function () { toast('Could not save the order.', 'err'); });
    });
  });

  /* command palette: Ctrl/Cmd + K, or "/" */
  var pal = $('#palette'), palIn = $('#palIn'), palList = $('#palList'), palSel = 0, palItems = [];
  var isMac = /Mac|iPhone|iPad/.test(navigator.platform); var pk = $('#palKey'); if (pk) pk.textContent = isMac ? '⌘ K' : 'Ctrl K';
  function palRender() {
    var q = (palIn.value || '').toLowerCase().trim(), idx = window.ADMIN_INDEX || [], out = [], last = '';
    palItems = idx.filter(function (it) { return !q || (it.label + ' ' + it.hint + ' ' + it.group).toLowerCase().indexOf(q) !== -1; }).slice(0, 40);
    palList.innerHTML = '';
    if (!palItems.length) { palList.innerHTML = '<div class="pal-empty">Nothing found.</div>'; return; }
    palItems.forEach(function (it, i) {
      if (it.group !== last) { var h = document.createElement('div'); h.className = 'pal-sec'; h.textContent = it.group; palList.appendChild(h); last = it.group; }
      var a = document.createElement('a'); a.className = 'pal-it' + (i === palSel ? ' sel' : ''); a.href = it.url; if (it.group === 'Site') a.target = '_blank';
      a.innerHTML = '<span class="ic" style="--c:' + it.color + '"><i data-lucide="' + it.icon + '"></i></span><span></span><small></small>';
      a.children[1].textContent = it.label; a.children[2].textContent = it.hint || ''; a.setAttribute('data-i', i); palList.appendChild(a);
    });
    icons();
  }
  function palOpen() { if (!pal || !pal.showModal) return; palIn.value = ''; palSel = 0; palRender(); pal.showModal(); palIn.focus(); }
  function palMove(d) { palSel = Math.max(0, Math.min(palItems.length - 1, palSel + d)); palRender(); var el = palList.querySelector('.sel'); if (el) el.scrollIntoView({ block: 'nearest' }); }
  if (pal) {
    $('#palBtn').addEventListener('click', palOpen);
    palIn.addEventListener('input', function () { palSel = 0; palRender(); });
    palIn.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowDown') { e.preventDefault(); palMove(1); } else if (e.key === 'ArrowUp') { e.preventDefault(); palMove(-1); }
      else if (e.key === 'Enter') { e.preventDefault(); var it = palItems[palSel]; if (it) { if (it.group === 'Site') window.open(it.url, '_blank'); else location.href = it.url; } }
    });
    pal.addEventListener('click', function (e) { if (e.target === pal) pal.close(); });
  }
  document.addEventListener('keydown', function (e) {
    var tag = (e.target.tagName || '').toLowerCase(), typing = tag === 'input' || tag === 'textarea' || tag === 'select' || e.target.isContentEditable;
    if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); palOpen(); }
    else if (e.key === '/' && !typing) { e.preventDefault(); palOpen(); }
    else if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 's') { var f = $('form .savebar') && $('form .savebar').closest('form'); if (f) { e.preventDefault(); dirtyOk = true; if (f.requestSubmit) f.requestSubmit(); else f.submit(); } }
  });

  /* forms: unsaved-changes bar, Ctrl+S, SEO counters, Google preview */
  var dirtyOk = false;
  $$('form').forEach(function (f) {
    var bar = $('.savebar', f); if (!bar) return;
    var msg = $('span', bar), orig = msg.textContent, dirty = false;
    function mark() { if (dirty) return; dirty = true; bar.classList.add('dirty'); msg.textContent = 'Unsaved changes — press Save (or ' + (isMac ? '⌘' : 'Ctrl') + '+S)'; }
    f.addEventListener('input', mark); f.addEventListener('change', mark);
    f.addEventListener('submit', function () { dirtyOk = true; });
    window.addEventListener('beforeunload', function (e) { if (dirty && !dirtyOk) { e.preventDefault(); e.returnValue = ''; } });
  });
  [['meta_title_en', 60], ['meta_title_hi', 60], ['meta_desc_en', 160], ['meta_desc_hi', 160]].forEach(function (c) {
    var el = document.getElementById('f_' + c[0]); if (!el) return;
    var n = document.createElement('div'); n.className = 'cnt'; el.parentNode.insertBefore(n, el.nextSibling);
    function upd() { var l = el.value.length; n.textContent = l + ' / ' + c[1] + ' recommended'; n.className = 'cnt' + (l > c[1] * 1.15 ? ' bad' : l > c[1] ? ' warn' : ''); }
    el.addEventListener('input', upd); upd();
  });
  var snip = $('#snip');
  if (snip) {
    var gt = document.getElementById('f_meta_title_en'), gd = document.getElementById('f_meta_desc_en'), gs = document.getElementById('f_slug');
    var upd2 = function () {
      var t = (gt.value || 'Page title').slice(0, 70), d = (gd.value || 'Your description appears here.').slice(0, 170);
      $('[data-t]', snip).textContent = t + (gt.value.length > 70 ? '…' : ''); $('[data-d]', snip).textContent = d + (gd.value.length > 170 ? '…' : '');
      $('[data-u]', snip).textContent = location.origin + '/…/' + (gs.value || 'your-page');
    };
    [gt, gd, gs].forEach(function (e) { e && e.addEventListener('input', upd2); }); upd2();
  }

})();

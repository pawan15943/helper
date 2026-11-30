/* Helper admin — service editor: English / हिन्दी / side-by-side switch, empty-field counters, page sections builder */
(function () {
  'use strict';
  var form = document.getElementById('svcForm');
  if (!form) return;
  function icons() { if (window.lucide) lucide.createIcons(); }
  function get(k) { try { return localStorage.getItem(k); } catch (e) { return null; } }
  function set(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }

  /* ---------- language view ---------- */
  var btns = form.querySelectorAll('[data-view-btn]');
  function view(v) {
    form.setAttribute('data-view', v);
    btns.forEach(function (b) { b.setAttribute('aria-selected', b.getAttribute('data-view-btn') === v ? 'true' : 'false'); });
    set('helper-admin-langview', v);
  }
  btns.forEach(function (b) { b.addEventListener('click', function () { view(b.getAttribute('data-view-btn')); }); });
  view(get('helper-admin-langview') || 'both');

  // count Hindi fields that are empty while the English one has text (and the other way round)
  function counts() {
    var miss = { en: 0, hi: 0 };
    form.querySelectorAll('.pair').forEach(function (p) {
      var en = p.querySelector('[data-lang="en"] input[type=text], [data-lang="en"] textarea'),
          hi = p.querySelector('[data-lang="hi"] input[type=text], [data-lang="hi"] textarea');
      if (!en || !hi) return;
      var e = en.value.trim() !== '', h = hi.value.trim() !== '';
      var hf = hi.closest('.f'); if (hf) hf.classList.toggle('empty-hi', e && !h);
      if (e && !h) miss.hi++;
      if (h && !e) miss.en++;
    });
    form.querySelectorAll('[data-empty]').forEach(function (el) {
      var n = miss[el.getAttribute('data-empty')];
      el.textContent = n ? n + ' empty' : '';
    });
  }
  form.addEventListener('input', counts);
  counts();

  /* ---------- sections ---------- */
  var list = form.querySelector('[data-sections]'), tpl = document.getElementById('secTpl'), seq = 0;
  function renumber() {
    list.querySelectorAll('[data-section]').forEach(function (b, i) { b.querySelector('[data-num]').textContent = i + 1; });
  }
  function wire(b) {
    var sel = b.querySelector('[data-type-select]'), title = b.querySelector('[data-title-input]'), sum = b.querySelector('[data-summary]');
    sel.addEventListener('change', function () { b.setAttribute('data-type', sel.value); });
    if (title) title.addEventListener('input', function () { sum.textContent = title.value; });
    b.querySelector('[data-remove]').addEventListener('click', function () {
      var typed = Array.prototype.some.call(b.querySelectorAll('textarea, input[type=text]'), function (x) { return x.value.trim() !== ''; });
      if (typed && !confirm('Remove this section? Its text (and picture) will be deleted when you save.')) return;
      b.remove(); renumber(); counts();
    });
    b.querySelectorAll('[data-move]').forEach(function (m) {
      m.addEventListener('click', function () {
        var dir = +m.getAttribute('data-move'), sib = dir < 0 ? b.previousElementSibling : b.nextElementSibling;
        if (!sib) return;
        if (dir < 0) list.insertBefore(b, sib); else list.insertBefore(sib, b);
        renumber(); b.classList.remove('flash'); void b.offsetWidth; b.classList.add('flash');
      });
    });
    b.querySelector('[data-collapse]').addEventListener('click', function () { b.classList.toggle('folded'); });
  }
  list.querySelectorAll('[data-section]').forEach(wire);
  renumber();

  form.querySelectorAll('[data-add]').forEach(function (a) {
    a.addEventListener('click', function () {
      var key = 'n' + Date.now().toString(36) + (seq++);
      var wrap = document.createElement('div');
      wrap.innerHTML = tpl.innerHTML.replace(/__KEY__/g, key);
      var b = wrap.firstElementChild;
      b.setAttribute('data-type', a.getAttribute('data-add'));
      b.querySelector('[data-type-select]').value = a.getAttribute('data-add');
      list.appendChild(b); wire(b); renumber(); icons(); counts();
      b.scrollIntoView({ behavior: 'smooth', block: 'center' });
      var first = b.querySelector(form.getAttribute('data-view') === 'hi' ? '[data-lang="hi"] input' : '[data-lang="en"] input');
      if (first) setTimeout(function () { first.focus({ preventScroll: true }); }, 300);
      b.classList.add('flash');
    });
  });

  // warn before leaving with unsaved changes
  var dirty = false;
  form.addEventListener('input', function () { dirty = true; });
  form.addEventListener('submit', function () { dirty = false; });
  window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
})();

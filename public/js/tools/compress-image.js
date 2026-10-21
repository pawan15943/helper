/* Helper — Compress Image. Up to 10 images, 10 MB each, all on the device.
   Quality mode keeps the old page's maths (fixed quality, palette PNG, stored ZIP).
   KB mode lowers quality, then pixel size, until each file is under the limit. */
(function () {
  'use strict';
  var H = window.HelperImg, T = H.T, $ = function (id) { return document.getElementById(id); };
  var MAX_FILES = 10, MAX_BYTES = 10 * 1048576;
  var MIME = { jpg: 'image/jpeg', jpeg: 'image/jpeg', png: 'image/png', webp: 'image/webp' };
  var EXT = { 'image/jpeg': 'jpg', 'image/png': 'png', 'image/webp': 'webp' };

  var st = { items: [], fmt: 'jpg', mode: 'quality', q: 80, kb: 50, max: 0, busy: false, ver: 0, cmp: null };

  function uid() { return Math.random().toString(36).slice(2); }

  /* ---------- adding files ---------- */
  function add(files) {
    var good = files.filter(H.okType);
    if (!good.length) return H.toast(T('No supported images found. Please choose JPG, JPEG, PNG or WebP files.', 'कोई सही इमेज नहीं मिली। JPG, JPEG, PNG या WebP फ़ाइल चुनें।'));
    var msgs = [];
    if (good.length < files.length) msgs.push(T('Some files were skipped. Only JPG, JPEG, PNG and WebP work.', 'कुछ फ़ाइलें छोड़ दी गईं। सिर्फ़ JPG, JPEG, PNG और WebP चलती हैं।'));
    var room = MAX_FILES - st.items.length, big = 0, over = 0;
    good.forEach(function (f) {
      if (f.size > MAX_BYTES) { big++; return; }
      if (room <= 0) { over++; return; }
      room--;
      st.items.push({ id: uid(), file: f, thumb: URL.createObjectURL(f), blob: null, url: null, name: f.name, note: '' });
    });
    if (big) msgs.push(big === 1 ? T('1 file is over 10 MB and was skipped.', '1 फ़ाइल 10 MB से बड़ी है, उसे छोड़ दिया गया।') : T(big + ' files are over 10 MB and were skipped.', big + ' फ़ाइलें 10 MB से बड़ी हैं, उन्हें छोड़ दिया गया।'));
    if (over) msgs.push(T('You can add up to 10 images at a time. Extra files were skipped.', 'एक बार में 10 इमेज तक डाल सकते हैं। बाकी छोड़ दी गईं।'));
    if (msgs.length) H.toast(msgs.join(' '));
    st.ver++; st.busy = false;
    render();
  }

  function dropResult(it) { if (it.url) URL.revokeObjectURL(it.url); it.blob = null; it.url = null; it.note = ''; it.name = it.file.name; }
  /* any setting change: forget results and stop a running batch */
  function reset() { st.items.forEach(dropResult); st.ver++; st.busy = false; st.cmp = null; render(); }

  /* ---------- compressing ---------- */
  async function one(it) {
    var type = MIME[st.fmt], src = await H.load(it.file), d = H.dims(src), w = d.w, h = d.h, m = st.max, big = Math.max(w, h);
    if (m && big > m) { w = Math.round(w * m / big); h = Math.round(h * m / big); }
    var cv = H.canvas(w, h), ctx = cv.getContext('2d');
    if (type === 'image/jpeg') { ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, w, h); }
    ctx.imageSmoothingQuality = 'high'; ctx.drawImage(src, 0, 0, w, h);
    if (src.close) src.close();

    var ft = it.file.type === 'image/jpg' ? 'image/jpeg' : it.file.type, resized = w !== d.w || h !== d.h, b, limit = 0, fits = true, outW = w, outH = h;
    if (st.mode === 'kb' && type !== 'image/png') {
      limit = st.kb * 1024;
      if (ft === type && !resized && it.file.size <= limit) { b = it.file; it.note = 'under'; }
      else {
        var r = await H.toTarget(cv, type, limit, { shrink: true });
        b = r.blob; fits = r.fits; outW = r.canvas.width; outH = r.canvas.height;
      }
    } else {
      var q = st.mode === 'kb' ? 80 : st.q;
      b = await H.encode(cv, type, q / 100);
      if (type === 'image/png' && q < 95) { var p = await H.palettePng(cv, q); if (p && (!b || p.size < b.size)) b = p; }
      if (st.mode === 'kb') it.note = 'pngkb';
    }

    if (b === it.file) { it.name = it.file.name; }
    else if (!b || b.type !== type) { b = it.file; it.name = it.file.name; it.note = 'unsupported'; }
    else if (st.mode === 'quality' && type === ft && b.size >= it.file.size && !resized) { b = it.file; it.name = it.file.name; it.note = 'small'; }
    else it.name = H.baseName(it.file.name) + '-compressed.' + (st.fmt === 'jpeg' ? 'jpeg' : EXT[type]);
    if (!fits) it.note = 'over';
    it.blob = b; it.w = outW; it.h = outH;
    it.url = URL.createObjectURL(b);
  }

  function run() {
    if (st.busy || !pending().length) return;
    if (st.mode === 'kb' && !(st.kb >= 5)) { $('ciKb').focus(); return H.toast(T('Type a size of at least 5 KB.', 'कम से कम 5 KB लिखें।')); }
    var v = ++st.ver; st.busy = true; render();
    (async function () {
      for (var i = 0; i < st.items.length; i++) {
        var it = st.items[i];
        if (v !== st.ver) return;
        if (it.blob) continue;
        it.working = true; renderList();
        try { await one(it); } catch (e) { it.blob = it.file; it.name = it.file.name; it.note = 'error'; it.url = URL.createObjectURL(it.file); }
        it.working = false;
        if (v !== st.ver) { dropResult(it); return; }
        renderList();
      }
      st.busy = false;
      var firstDone = st.items.filter(function (x) { return x.blob && x.blob !== x.file; })[0];
      if (firstDone && !st.cmp) st.cmp = firstDone.id;
      render();
      if (window.innerWidth < 1000) $('ciDone').scrollIntoView({ behavior: 'smooth', block: 'start' });
    })();
  }

  function pending() { return st.items.filter(function (i) { return !i.blob; }); }
  function done() { return st.items.filter(function (i) { return i.blob; }); }

  /* ---------- downloads ---------- */
  async function bundle() {
    var list = done();
    if (list.length === 1) return { blob: list[0].blob, name: list[0].name };
    return { blob: await H.zip(list.map(function (i) { return { name: i.name, blob: i.blob }; })), name: 'compressed-images.zip' };
  }

  /* ---------- drawing the page ---------- */
  function noteText(it) {
    return {
      small: T('Already small — original kept', 'पहले से छोटी — मूल फ़ाइल रखी'),
      under: T('Already under the limit — original kept', 'पहले से सीमा से कम — मूल फ़ाइल रखी'),
      unsupported: T('This browser cannot make this type — original kept', 'यह ब्राउज़र यह प्रकार नहीं बना सकता — मूल फ़ाइल रखी'),
      error: T('Could not open — original kept', 'खुल नहीं पाई — मूल फ़ाइल रखी'),
      over: T('Could not get under the limit', 'सीमा से कम नहीं हो पाई'),
      pngkb: T('PNG has no KB limit', 'PNG पर KB सीमा नहीं')
    }[it.note] || '';
  }

  function renderList() {
    var ul = $('ciList'); ul.innerHTML = '';
    st.items.forEach(function (it) {
      var li = document.createElement('li'); li.className = 'nt-file';
      var ob = it.file.size, nb = it.blob ? it.blob.size : 0, smaller = it.blob && nb < ob, pc = smaller ? Math.round((1 - nb / ob) * 100) : 0;
      var th = document.createElement('div'); th.className = 'th'; th.style.backgroundImage = 'url("' + it.thumb + '")'; li.appendChild(th);
      var mid = document.createElement('div'); mid.style.minWidth = '0';
      var nm = document.createElement('div'); nm.className = 'nm'; nm.textContent = it.name; mid.appendChild(nm);
      var mt = document.createElement('div'); mt.className = 'mt';
      var status = it.working ? T('Working…', 'काम चल रहा है…') : it.blob ? (smaller ? '−' + pc + '%' : (it.blob.size > ob ? T('Bigger than before', 'पहले से बड़ी') : '')) : T('Ready', 'तैयार');
      var extra = noteText(it);
      mt.textContent = H.size(ob) + (it.blob ? ' → ' + H.size(nb) : '') + (it.blob && it.w ? ' · ' + it.w + '×' + it.h : '') + (status ? ' · ' + status : '') + (extra ? ' · ' + extra : '');
      if (it.note === 'over' || it.note === 'error') mt.style.color = '#b3261e';
      mid.appendChild(mt);
      var bar = document.createElement('div'); bar.className = 'bar'; var bi = document.createElement('i');
      bi.style.width = (it.blob ? Math.max(3, Math.min(100, Math.round(nb / ob * 100))) : 100) + '%';
      bi.style.background = !it.blob ? '#d2d2d7' : smaller ? '#248a3d' : '#c7c7cc';
      bar.appendChild(bi); mid.appendChild(bar); li.appendChild(mid);
      var acts = document.createElement('div'); acts.className = 'acts';
      if (it.blob && it.blob !== it.file) acts.appendChild(iconBtn('columns-2', T('Compare', 'तुलना'), function () { st.cmp = it.id; renderDone(); $('ciCmpWrap').scrollIntoView({ behavior: 'smooth', block: 'nearest' }); }));
      if (it.blob) acts.appendChild(iconBtn('download', T('Download', 'डाउनलोड'), function () { H.save(it.blob, it.name); }, 'go'));
      acts.appendChild(iconBtn('x', T('Remove', 'हटाएँ'), function () { remove(it.id); }));
      li.appendChild(acts);
      ul.appendChild(li);
    });
    if (window.lucide) window.lucide.createIcons();
  }
  function iconBtn(icon, label, fn, cls) {
    var b = document.createElement('button'); b.type = 'button'; b.className = 'nt-ib' + (cls ? ' ' + cls : '');
    b.setAttribute('aria-label', label); b.title = label; b.innerHTML = '<i data-lucide="' + icon + '"></i>';
    b.addEventListener('click', fn); return b;
  }
  function remove(id) {
    var i = st.items.findIndex(function (x) { return x.id === id; }); if (i < 0) return;
    var it = st.items[i]; dropResult(it); URL.revokeObjectURL(it.thumb); st.items.splice(i, 1);
    if (st.cmp === id) st.cmp = null;
    if (it.working) st.ver++, st.busy = false;
    render();
  }

  function renderDone() {
    var list = done(), all = st.items.length && list.length === st.items.length && !st.busy;
    $('ciDone').hidden = !all;
    if (!all) return;
    var o = 0, n = 0; list.forEach(function (i) { o += i.file.size; n += i.blob.size; });
    var pc = Math.max(0, Math.round((1 - n / o) * 100));
    $('ciPct').textContent = T(pc + '% smaller', pc + '% छोटी');
    $('ciSaved').textContent = H.size(o) + ' → ' + H.size(n) + (o > n ? ' · ' + T('saved', 'बचत') + ' ' + H.size(o - n) : '');
    $('ciDlAll').querySelector('span').textContent = list.length > 1 ? T('Download all (ZIP)', 'सब डाउनलोड करें (ZIP)') : T('Download', 'डाउनलोड');
    var sh = $('ciShare'); sh.hidden = !(list.length === 1 && H.canShare(list[0].blob, list[0].name));
    var it = st.items.filter(function (x) { return x.id === st.cmp; })[0];
    $('ciCmpWrap').hidden = !it;
    if (it) { $('ciCmpA').src = it.thumb; $('ciCmpB').src = it.url; $('ciCmpName').textContent = '· ' + it.name; }
  }

  function renderRun() {
    var btn = $('ciRun'), p = pending().length, d = done().length, lbl;
    if (st.busy) lbl = T('Compressing…', 'कंप्रेस हो रहा है…');
    else if (p) lbl = d ? T('Compress remaining', 'बाकी कंप्रेस करें') : (p === 1 ? T('Compress 1 image', '1 इमेज कंप्रेस करें') : T('Compress ' + p + ' images', p + ' इमेज कंप्रेस करें'));
    else lbl = T('Done ✓ Change settings to redo', 'हो गया ✓ दोबारा के लिए सेटिंग बदलें');
    btn.querySelector('span').textContent = lbl;
    btn.disabled = st.busy || !p;
  }

  function renderNote() {
    var t;
    if (st.mode === 'kb') t = st.fmt === 'png' ? T('PNG is lossless, so it cannot be held under a KB size. Choose JPG or WebP.', 'PNG की क्वालिटी नहीं घटती, इसलिए KB सीमा नहीं लगती। JPG या WebP चुनें।')
      : T('Each file will be at most ' + st.kb + ' KB. Files already under it stay as they are.', 'हर फ़ाइल ज़्यादा से ज़्यादा ' + st.kb + ' KB होगी। जो पहले से कम हैं, वैसी ही रहेंगी।');
    else t = st.q >= 85 ? T('Looks the same to the eye, with a good saving.', 'आँख से वैसी ही दिखेगी, अच्छी बचत के साथ।')
      : st.q >= 70 ? T('Balanced. Best mix of size and sharpness for most photos.', 'संतुलित। ज़्यादातर फोटो के लिए साइज़ और साफ़ी का सबसे अच्छा मेल।')
      : T('Strong compression. Fine detail may soften; check the result.', 'ज़्यादा कंप्रेशन। बारीकी थोड़ी धुंधली हो सकती है; नतीजा देख लें।');
    if (st.mode === 'quality' && st.fmt === 'png') t += ' ' + T('PNG is reduced with a smart colour palette and transparency is kept.', 'PNG को स्मार्ट रंग-पैलेट से छोटा किया जाता है और पारदर्शिता बनी रहती है।');
    if (st.fmt === 'webp') t += ' ' + T('WebP files are usually the smallest.', 'WebP फ़ाइलें आमतौर पर सबसे छोटी होती हैं।');
    if (st.fmt === 'jpg' || st.fmt === 'jpeg') t += ' ' + T('Transparent parts become white in JPG.', 'JPG में पारदर्शी हिस्से सफ़ेद हो जाते हैं।');
    $('ciNote').querySelector('span').textContent = t;
  }

  function press(sel, attr, val) { document.querySelectorAll(sel).forEach(function (b) { b.setAttribute('aria-pressed', String(b.getAttribute(attr) === String(val))); }); }

  function render() {
    var has = st.items.length > 0;
    $('ciListWrap').hidden = !has;
    $('ciSettings').hidden = !has;
    document.body.classList.toggle('has-dock', has);
    $('ciDropTitle').textContent = has ? T('Add more images', 'और इमेज डालें') : T('Choose images', 'इमेज चुनें');
    $('ciDrop').hidden = st.items.length >= MAX_FILES;
    var o = 0; st.items.forEach(function (i) { o += i.file.size; });
    $('ciCount').textContent = '· ' + T(st.items.length + ' of 10 · ' + H.size(o), '10 में से ' + st.items.length + ' · ' + H.size(o));
    press('[data-fmt]', 'data-fmt', st.fmt);
    press('[data-mode]', 'data-mode', st.mode);
    press('[data-q]', 'data-q', st.q);
    press('[data-kb]', 'data-kb', st.kb);
    press('[data-max]', 'data-max', st.max);
    $('ciQualityBox').hidden = st.mode !== 'quality';
    $('ciKbBox').hidden = st.mode !== 'kb';
    $('ciQ').value = st.q; $('ciQV').textContent = st.q + '%';
    if (+$('ciMax').value !== st.max) $('ciMax').value = st.max;
    var allDone = has && !pending().length && !st.busy;
    document.querySelectorAll('.nt-steps [data-step]').forEach(function (s) {
      var n = +s.getAttribute('data-step'), cur = !has ? 1 : allDone ? 3 : 2;
      if (n === cur) s.setAttribute('aria-current', 'step'); else s.removeAttribute('aria-current');
      s.classList.toggle('done', n < cur);
    });
    renderList(); renderRun(); renderNote(); renderDone();
  }

  /* ---------- wiring ---------- */
  function init() {
    if (!$('ciApp')) return;
    H.picker($('ciDrop'), $('ciFile'), add);
    $('ciClear').addEventListener('click', function () { st.items.forEach(function (i) { dropResult(i); URL.revokeObjectURL(i.thumb); }); st.items = []; st.ver++; st.busy = false; st.cmp = null; render(); });
    document.querySelectorAll('[data-fmt]').forEach(function (b) { b.addEventListener('click', function () { st.fmt = b.getAttribute('data-fmt'); reset(); }); });
    document.querySelectorAll('[data-mode]').forEach(function (b) { b.addEventListener('click', function () { st.mode = b.getAttribute('data-mode'); reset(); }); });
    document.querySelectorAll('[data-q]').forEach(function (b) { b.addEventListener('click', function () { st.q = +b.getAttribute('data-q'); reset(); }); });
    document.querySelectorAll('[data-kb]').forEach(function (b) { b.addEventListener('click', function () { st.kb = +b.getAttribute('data-kb'); $('ciKb').value = st.kb; reset(); }); });
    document.querySelectorAll('[data-max]').forEach(function (b) { b.addEventListener('click', function () { st.max = +b.getAttribute('data-max'); reset(); }); });
    $('ciQ').addEventListener('input', function () { st.q = +this.value; reset(); });
    $('ciKb').addEventListener('input', function () { st.kb = Math.max(0, +this.value || 0); reset(); });
    $('ciMax').addEventListener('input', function () { st.max = Math.min(10000, Math.max(0, Math.round(+this.value || 0))); reset(); });
    $('ciRun').addEventListener('click', run);
    $('ciDlAll').addEventListener('click', async function () { var b = await bundle(); H.save(b.blob, b.name); });
    $('ciShare').addEventListener('click', async function () { var b = await bundle(); H.share(b.blob, b.name); });
    $('ciCmpR').addEventListener('input', function () { $('ciCmp').style.setProperty('--cut', this.value + '%'); });
    window.addEventListener('helper:lang', render);
    render();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();

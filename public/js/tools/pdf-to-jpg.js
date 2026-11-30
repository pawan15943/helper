/* Helper — PDF to JPG. Every page (or the chosen pages) of a PDF becomes a JPG / PNG picture, one file or a ZIP.
   "Select area" cuts one box out of a page — or the same box out of every page. Everything runs in the browser;
   only the free PDF reader (pdf.js) is downloaded once. */
(function () {
  'use strict';
  if (!document.getElementById('pjApp') || !window.HelperImg) return;

  var H = window.HelperImg, T = H.T, $ = function (id) { return document.getElementById(id); };
  var LIB = 'https://unpkg.com/pdfjs-dist@3.11.174/build/';
  var MAXPX = 16000000;   // phones (Safari) refuse canvases above ~16.7 million pixels
  var st = { pdf: null, name: 'pdf', n: 0, sizes: [], picked: [], mode: 'pages', page: 1, sel: null, fmt: 'jpg', busy: false };
  var tick = function () { return new Promise(function (r) { setTimeout(r, 0); }); };

  /* ---------- opening the PDF (same reader and password flow as Card Print) ---------- */
  var worker = null;
  function loadScript(src) { return new Promise(function (res, rej) { var x = document.createElement('script'); x.src = src; x.onload = res; x.onerror = function () { rej(new Error(src)); }; document.head.appendChild(x); }); }
  async function pdfjs() {
    if (!window.pdfjsLib) await loadScript(LIB + 'pdf.min.js');
    if (!worker) {   // a worker must come from our own origin, so the CDN copy is wrapped in a blob
      worker = URL.createObjectURL(new Blob([await (await fetch(LIB + 'pdf.worker.min.js')).text()], { type: 'text/javascript' }));
      window.pdfjsLib.GlobalWorkerOptions.workerSrc = worker;
    }
    return window.pdfjsLib;
  }
  var passWait = null;
  function askPassword(name, wrong) {
    $('pjPass').hidden = false; $('pjPassErr').hidden = !wrong;
    $('pjPassTitle').textContent = T('This PDF has a password: ', 'इस PDF पर पासवर्ड है: ') + name;
    $('pjPassIn').value = ''; $('pjPassIn').focus();
    return new Promise(function (res) { passWait = res; });
  }
  function sendPassword() { if (!passWait) return; var r = passWait; passWait = null; $('pjPass').hidden = true; r($('pjPassIn').value.trim()); }

  async function openFile(files) {
    var f = files[0]; if (!f || st.busy) return;
    if (!(/pdf$/i.test(f.type) || /\.pdf$/i.test(f.name))) { H.toast(T('Please choose a PDF file.', 'कृपया PDF फ़ाइल चुनें।')); return; }
    setBusy(true); $('pjDropTitle').textContent = T('Opening…', 'खुल रहा है…');
    try {
      var lib = await pdfjs(), bytes = new Uint8Array(await f.arrayBuffer()), pass, pdf;
      for (;;) {
        try { pdf = await lib.getDocument({ data: bytes.slice(), password: pass, isEvalSupported: false }).promise; break; }
        catch (e) { if (!e || e.name !== 'PasswordException') throw e; pass = await askPassword(f.name, pass !== undefined); }
      }
      if (st.pdf) st.pdf.destroy();
      st.pdf = pdf; st.name = H.baseName(f.name).replace(/[^\wऀ-ॿ-]+/g, '-') || 'pdf'; st.n = pdf.numPages;
      st.sizes = []; st.picked = []; st.page = 1; st.sel = null; $('pjRange').value = '';
      for (var i = 1; i <= st.n; i++) {
        var v = (await pdf.getPage(i)).getViewport({ scale: 1 });
        st.sizes.push([v.width, v.height]); st.picked.push(true);
      }
      $('pjInfo').hidden = false;
      $('pjInfo').textContent = f.name + ' · ' + st.n + (st.n === 1 ? T(' page', ' पेज') : T(' pages', ' पेज'));
      buildGrid();
    } catch (e) {
      if (window.console) console.error('pdf to jpg open failed', e);
      H.toast(T('Could not open ' + f.name + '. Check your internet (the PDF reader loads once) or try another file.', f.name + ' नहीं खुल सकी। इंटरनेट जाँचें (PDF रीडर एक बार लोड होता है) या दूसरी फ़ाइल आज़माएँ।'));
    }
    $('pjDropTitle').textContent = st.pdf ? T('Open another PDF', 'दूसरी PDF खोलें') : T('Choose PDF', 'PDF चुनें');
    setBusy(false); ui();
    if (st.pdf && st.mode === 'area') showPage();
  }

  /* ---------- rendering ---------- */
  /* Scale for a page at the chosen DPI, made smaller when the picture would be too big for the browser. */
  function scaleFor(w, h, dpi) { var s = dpi / 72; if (w * s * h * s > MAXPX) s = Math.sqrt(MAXPX / (w * h)); return s; }
  async function renderPage(n, dpi, box) {
    var pg = await st.pdf.getPage(n), v1 = pg.getViewport({ scale: 1 }), bw = box ? box.w : 1, bh = box ? box.h : 1;
    var s = scaleFor(v1.width * bw, v1.height * bh, dpi), v = pg.getViewport({ scale: s });
    var cv = H.canvas(v.width * bw, v.height * bh), x = cv.getContext('2d');
    x.fillStyle = '#fff'; x.fillRect(0, 0, cv.width, cv.height);   // JPG has no transparency: white paper behind the page
    await pg.render({ canvasContext: x, viewport: v, transform: box ? [1, 0, 0, 1, -box.x * v.width, -box.y * v.height] : null }).promise;
    pg.cleanup();
    return cv;
  }
  function encode(cv) { return st.fmt === 'png' ? H.encode(cv, 'image/png') : H.encode(cv, 'image/jpeg', +$('pjQ').value); }
  function ext() { return st.fmt === 'png' ? '.png' : '.jpg'; }
  function pad(n) { return String(n).padStart(String(st.n).length, '0'); }

  /* ---------- page grid ---------- */
  var queue = [], drawing = false, seen = null;
  function buildGrid() {
    var ul = $('pjGrid'); ul.innerHTML = ''; queue = [];
    if (seen) seen.disconnect();
    seen = 'IntersectionObserver' in window ? new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { seen.unobserve(e.target); queue.push(+e.target.dataset.n); pump(); } });
    }, { rootMargin: '300px' }) : null;
    for (var i = 1; i <= st.n; i++) {
      var li = document.createElement('li'); li.className = 'pj-item'; li.dataset.n = i; li.setAttribute('aria-selected', st.picked[i - 1] ? 'true' : 'false');
      li.innerHTML = '<button type="button" class="th" aria-label="' + T('Page ', 'पेज ') + i + '"><span class="ph"></span></button>' +
        '<div class="row"><label><input type="checkbox"' + (st.picked[i - 1] ? ' checked' : '') + '>' + T('Page ', 'पेज ') + i + '</label>' +
        '<button type="button" class="nt-ib" aria-label="' + T('Download page ', 'पेज डाउनलोड ') + i + '" title="' + T('Download this page', 'यह पेज डाउनलोड करें') + '"><i data-lucide="download"></i></button></div>';
      (function (n, li) {
        var cb = li.querySelector('input');
        cb.addEventListener('change', function () { pick(n, cb.checked); });
        li.querySelector('.th').addEventListener('click', function () { cb.checked = !cb.checked; pick(n, cb.checked); });
        li.querySelector('.nt-ib').addEventListener('click', function () { downloadPages([n]); });
      })(i, li);
      ul.appendChild(li);
      if (seen) seen.observe(li); else queue.push(i);
    }
    if (window.lucide) window.lucide.createIcons();
    pump();
  }
  async function pump() {   // thumbnails one at a time, only for pages near the screen
    if (drawing) return; drawing = true;
    var pdf = st.pdf;
    while (queue.length && pdf === st.pdf) {
      var n = queue.shift(), li = $('pjGrid').querySelector('[data-n="' + n + '"]');
      if (!li) continue;
      try {
        var w = st.sizes[n - 1][0], cv = await renderPage(n, 72 * 260 / Math.max(w, st.sizes[n - 1][1]));
        if (pdf !== st.pdf) break;
        var th = li.querySelector('.th'); th.innerHTML = ''; th.appendChild(cv);
      } catch (e) { /* leave the grey placeholder */ }
    }
    drawing = false;
  }
  function pick(n, on) {
    st.picked[n - 1] = on; $('pjRange').value = '';
    var li = $('pjGrid').querySelector('[data-n="' + n + '"]'); if (li) li.setAttribute('aria-selected', on ? 'true' : 'false');
    ui();
  }
  function pickAll(on) {
    st.picked = st.picked.map(function () { return on; }); $('pjRange').value = '';
    $('pjGrid').querySelectorAll('.pj-item').forEach(function (li) { li.setAttribute('aria-selected', on ? 'true' : 'false'); li.querySelector('input').checked = on; });
    ui();
  }

  /* "1-3, 5, 8" → [1, 2, 3, 5, 8]; null when it does not make sense. */
  function parseRange(t) {
    t = String(t || '').replace(/\s+/g, ''); if (!t) return null;
    var out = [], ok = true;
    t.split(',').forEach(function (part) {
      if (!part) return;
      var m = /^(\d+)(?:-(\d+))?$/.exec(part); if (!m) { ok = false; return; }
      var a = +m[1], b = m[2] ? +m[2] : a; if (a > b) { var x = a; a = b; b = x; }
      if (a < 1 || b > st.n) { ok = false; return; }
      for (var i = a; i <= b; i++) if (out.indexOf(i) < 0) out.push(i);
    });
    return ok && out.length ? out.sort(function (p, q) { return p - q; }) : null;
  }
  function chosen() {
    if ($('pjRange').value.trim()) return parseRange($('pjRange').value) || [];
    var out = []; st.picked.forEach(function (on, i) { if (on) out.push(i + 1); }); return out;
  }

  /* ---------- area mode ---------- */
  async function showPage() {
    if (!st.pdf) return;
    var c = $('pjCanvas'); $('pjLoading').hidden = false;
    try {
      var pg = await st.pdf.getPage(st.page), v1 = pg.getViewport({ scale: 1 }), v = pg.getViewport({ scale: Math.min(3, 1400 / v1.width) });
      c.width = Math.round(v.width); c.height = Math.round(v.height);
      var x = c.getContext('2d'); x.fillStyle = '#fff'; x.fillRect(0, 0, c.width, c.height);
      await pg.render({ canvasContext: x, viewport: v }).promise;
    } catch (e) { H.toast(T('Could not show this page.', 'यह पेज नहीं दिख सका।')); }
    $('pjLoading').hidden = true;
    $('pjPg').textContent = T('Page ', 'पेज ') + st.page + ' / ' + st.n;
    $('pjPrev').disabled = st.page <= 1; $('pjNext').disabled = st.page >= st.n;
    drawSel(); ui();
  }
  function areaPx(n) {
    var s = st.sel, z = st.sizes[n - 1]; if (!s || !z) return null;
    var w = z[0] * s.w, h = z[1] * s.h, k = scaleFor(w, h, +$('pjDpi').value);
    return [Math.round(w * k), Math.round(h * k)];
  }
  function drawSel() {
    var s = st.sel, el = $('pjSel'); el.hidden = !s;
    if (s) {
      el.style.left = s.x * 100 + '%'; el.style.top = s.y * 100 + '%'; el.style.width = s.w * 100 + '%'; el.style.height = s.h * 100 + '%';
      var px = areaPx(st.page); $('pjSize').textContent = px ? px[0] + ' × ' + px[1] + ' px' : '';
    }
    ui();
  }
  function pointAt(e) {
    var r = $('pjStage').getBoundingClientRect();
    return [Math.max(0, Math.min(1, (e.clientX - r.left) / r.width)), Math.max(0, Math.min(1, (e.clientY - r.top) / r.height))];
  }
  function startDrag(e) {
    if (!st.pdf || e.button > 0) return;
    e.preventDefault();
    var t = e.target, p0 = pointAt(e), s = st.sel, mode, anchor, off;
    if (t.classList.contains('pj-h') && s) {
      var c = t.dataset.c; mode = 'size';
      anchor = [c.indexOf('w') >= 0 ? s.x + s.w : s.x, c.indexOf('n') >= 0 ? s.y + s.h : s.y];
    } else if (s && (t === $('pjSel') || t === $('pjSize'))) { mode = 'move'; off = [p0[0] - s.x, p0[1] - s.y]; }
    else { mode = 'size'; anchor = p0; st.sel = { x: p0[0], y: p0[1], w: 0, h: 0 }; }
    $('pjStage').setPointerCapture(e.pointerId);
    function move(ev) {
      var p = pointAt(ev);
      if (mode === 'move') st.sel = { x: Math.max(0, Math.min(1 - s.w, p[0] - off[0])), y: Math.max(0, Math.min(1 - s.h, p[1] - off[1])), w: s.w, h: s.h };
      else st.sel = { x: Math.min(anchor[0], p[0]), y: Math.min(anchor[1], p[1]), w: Math.abs(p[0] - anchor[0]), h: Math.abs(p[1] - anchor[1]) };
      drawSel();
    }
    function up() {
      $('pjStage').removeEventListener('pointermove', move); $('pjStage').removeEventListener('pointerup', up); $('pjStage').removeEventListener('pointercancel', up);
      if (st.sel && (st.sel.w < 0.01 || st.sel.h < 0.01)) st.sel = null;
      drawSel();
    }
    $('pjStage').addEventListener('pointermove', move); $('pjStage').addEventListener('pointerup', up); $('pjStage').addEventListener('pointercancel', up);
  }

  /* ---------- output ---------- */
  function setBusy(b) { st.busy = b; ui(); }
  function msg(f, text) {
    $('pjProg').hidden = f === null; if (f !== null) $('pjProg').querySelector('i').style.width = Math.round(f * 100) + '%';
    $('pjMsg').hidden = !text; $('pjMsg').textContent = text || '';
  }
  /* Render the pages (whole, or the box) one by one; one file is saved as it is, more go into a ZIP. */
  async function make(list, box, tag) {
    if (st.busy || !list.length) return;
    setBusy(true);
    var dpi = +$('pjDpi').value, files = [], small = false;
    try {
      for (var i = 0; i < list.length; i++) {
        var n = list[i];
        msg(i / list.length * 0.95, T('Making page ', 'पेज बन रहा है ') + n + ' (' + (i + 1) + ' / ' + list.length + ')…'); await tick();
        var z = st.sizes[n - 1], w = z[0] * (box ? box.w : 1), h = z[1] * (box ? box.h : 1);
        if (scaleFor(w, h, dpi) < dpi / 72 - 1e-6) small = true;
        var cv = await renderPage(n, dpi, box), blob = await encode(cv);
        cv.width = cv.height = 0;
        files.push({ name: st.name + '-page-' + pad(n) + (tag || '') + ext(), blob: blob });
      }
      if (files.length === 1) H.save(files[0].blob, files[0].name);
      else { msg(0.97, T('Making ZIP…', 'ZIP बन रही है…')); await tick(); H.save(await H.zip(files), st.name + (tag || '') + '-' + st.fmt + '.zip'); }
      var total = files.reduce(function (a, f) { return a + f.blob.size; }, 0);
      msg(null, T('Done: ', 'हो गया: ') + files.length + (files.length === 1 ? T(' picture, ', ' फोटो, ') : T(' pictures, ', ' फोटो, ')) + H.size(total) + '.' +
        (small ? ' ' + T('Some pages were very large, so they were made a little less sharp to fit the browser.', 'कुछ पेज बहुत बड़े थे, इसलिए ब्राउज़र में आने के लिए थोड़े कम साफ़ बनाए गए।') : ''));
    } catch (e) {
      if (window.console) console.error('pdf to jpg failed', e);
      msg(null, T('Something went wrong. Try a lower DPI or fewer pages.', 'कुछ गड़बड़ हुई। कम DPI या कम पेज के साथ फिर से करें।'));
    }
    setBusy(false);
  }
  function downloadPages(list) { make(list || chosen(), null, ''); }

  /* ---------- UI ---------- */
  function ui() {
    var has = !!st.pdf, list = has ? chosen() : [], bad = has && $('pjRange').value.trim() && !parseRange($('pjRange').value);
    $('pjWorkCard').hidden = !has; $('pjOut').hidden = !has;
    document.querySelectorAll('[data-mode]').forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.mode === st.mode ? 'true' : 'false'); });
    $('pjPagesBox').hidden = st.mode !== 'pages'; $('pjAreaBox').hidden = st.mode !== 'area';
    $('pjPagesOut').hidden = st.mode !== 'pages'; $('pjAreaOut').hidden = st.mode !== 'area';
    $('pjQWrap').hidden = st.fmt !== 'jpg';
    document.querySelectorAll('[data-fmt]').forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.fmt === st.fmt ? 'true' : 'false'); });
    $('pjCount').textContent = has ? list.length + ' / ' + st.n + T(' chosen', ' चुने') : '';
    $('pjGo').disabled = !has || st.busy || !list.length;
    $('pjGoLbl').textContent = list.length > 1 ? T('Download ' + list.length + ' pages (ZIP)', list.length + ' पेज डाउनलोड (ZIP)') : T('Download page', 'पेज डाउनलोड');
    $('pjArea').disabled = $('pjAreaAll').disabled = !has || st.busy || !st.sel;
    $('pjAreaAll').hidden = st.n < 2;
    var dpi = +$('pjDpi').value, help = '';
    if (bad) help = T('Check the page list: use numbers from 1 to ' + st.n + ', like 1-3, 5.', 'पेज लिस्ट जाँचें: 1 से ' + st.n + ' तक के नंबर लिखें, जैसे 1-3, 5।');
    else if (has && st.mode === 'pages' && list.length) {
      var z = st.sizes[list[0] - 1], k = scaleFor(z[0], z[1], dpi);
      help = T('Page ' + list[0] + ' will be ', 'पेज ' + list[0] + ' का साइज़ ') + Math.round(z[0] * k) + ' × ' + Math.round(z[1] * k) + ' px' + T('.', ' होगा।');
    } else if (has && st.mode === 'area') {
      var px = areaPx(st.page);
      help = px ? T('The area will be ', 'हिस्से का साइज़ ') + px[0] + ' × ' + px[1] + ' px' + T('.', ' होगा।') : T('Draw a box on the page first.', 'पहले पेज पर बॉक्स बनाएँ।');
    }
    $('pjSizeHelp').textContent = help; $('pjSizeHelp').style.color = bad ? '#b3261e' : '';
    var step = !has ? 1 : (st.mode === 'area' ? !!st.sel : list.length > 0) ? 3 : 2;
    document.querySelectorAll('.nt-steps [data-step]').forEach(function (s) {
      var n = +s.dataset.step; s.classList.toggle('done', n < step);
      if (n === step) s.setAttribute('aria-current', 'step'); else s.removeAttribute('aria-current');
    });
  }

  /* ---------- wiring ---------- */
  H.picker($('pjDrop'), $('pjFile'), openFile);
  $('pjPassGo').addEventListener('click', sendPassword);
  $('pjPassIn').addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); sendPassword(); } });
  document.querySelectorAll('[data-mode]').forEach(function (b) {
    b.addEventListener('click', function () { st.mode = b.dataset.mode; ui(); if (st.mode === 'area') showPage(); });
  });
  document.querySelectorAll('[data-fmt]').forEach(function (b) { b.addEventListener('click', function () { st.fmt = b.dataset.fmt; ui(); }); });
  $('pjDpi').addEventListener('change', function () { drawSel(); });
  $('pjAll').addEventListener('click', function () { pickAll(true); });
  $('pjNone').addEventListener('click', function () { pickAll(false); });
  $('pjRange').addEventListener('input', ui);
  $('pjGo').addEventListener('click', function () { downloadPages(); });
  $('pjPrev').addEventListener('click', function () { if (st.page > 1) { st.page--; showPage(); } });
  $('pjNext').addEventListener('click', function () { if (st.page < st.n) { st.page++; showPage(); } });
  $('pjClearSel').addEventListener('click', function () { st.sel = null; drawSel(); });
  $('pjStage').addEventListener('pointerdown', startDrag);
  $('pjArea').addEventListener('click', function () { make([st.page], st.sel, '-area'); });
  $('pjAreaAll').addEventListener('click', function () { var all = []; for (var i = 1; i <= st.n; i++) all.push(i); make(all, st.sel, '-area'); });
  ui();

  window.HelperPdfJpg = { st: st, parseRange: parseRange, chosen: chosen };   // used by the QA script
})();

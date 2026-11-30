/* Helper — Document Scanner. Finds the page in a photo, lets the user move its 4 corners, straightens it,
   cleans it to a scanned look, then prints it or saves PDF / JPG. Everything runs in the browser. */
(function () {
  'use strict';
  if (!document.getElementById('dsApp') || !window.HelperImg) return;

  var H = window.HelperImg, T = H.T, $ = function (id) { return document.getElementById(id); };
  var MAXSRC = 3000, MAXPAGES = 20, PREV = 1400, THUMB = 300;
  var PAPER = { a4: [210, 297], letter: [215.9, 279.4], legal: [215.9, 355.6] };
  var FULL = [[0, 0], [1, 0], [1, 1], [0, 1]];
  var st = { pages: [], cur: -1, view: 'result', look: 'scan', bri: 0, thr: 185, busy: false };
  var tick = function () { return new Promise(function (r) { setTimeout(r, 16); }); };

  /* ---------- geometry ---------- */
  /* Put 4 points in TL, TR, BR, BL order, so crossed handles still give a sensible page. */
  function sortCorners(q) {
    var cx = 0, cy = 0; q.forEach(function (p) { cx += p[0] / 4; cy += p[1] / 4; });
    var s = q.slice().sort(function (a, b) { return Math.atan2(a[1] - cy, a[0] - cx) - Math.atan2(b[1] - cy, b[0] - cx); });
    var k = 0; s.forEach(function (p, i) { if (p[0] + p[1] < s[k][0] + s[k][1]) k = i; });
    return s.slice(k).concat(s.slice(0, k)).map(function (p) { return [p[0], p[1]]; });
  }
  function isFull(q) { return q.every(function (p, i) { return Math.abs(p[0] - FULL[i][0]) < 0.002 && Math.abs(p[1] - FULL[i][1]) < 0.002; }); }

  /* Homography that maps the output rectangle (0,0)-(w,h) onto the 4 source points. */
  function homography(w, h, s) {
    var d = [[0, 0], [w, 0], [w, h], [0, h]], A = [], i, j, k;
    for (i = 0; i < 4; i++) {
      var x = d[i][0], y = d[i][1], u = s[i][0], v = s[i][1];
      A.push([x, y, 1, 0, 0, 0, -u * x, -u * y, u]);
      A.push([0, 0, 0, x, y, 1, -v * x, -v * y, v]);
    }
    for (i = 0; i < 8; i++) {
      var m = i; for (j = i + 1; j < 8; j++) if (Math.abs(A[j][i]) > Math.abs(A[m][i])) m = j;
      var t = A[i]; A[i] = A[m]; A[m] = t;
      for (j = 0; j < 8; j++) if (j !== i) { var f = A[j][i] / A[i][i]; for (k = i; k < 9; k++) A[j][k] -= f * A[i][k]; }
    }
    return A.map(function (r, n) { return r[8] / r[n]; }).concat(1);
  }

  /* Cut the page out of the photo and make it a flat rectangle, long side at most maxSide. */
  function warp(src, quad, maxSide) {
    var sw = src.width, sh = src.height, P = quad.map(function (p) { return [p[0] * sw, p[1] * sh]; });
    var dist = function (a, b) { return Math.hypot(a[0] - b[0], a[1] - b[1]); };
    var W = Math.max(dist(P[0], P[1]), dist(P[3], P[2])), Hh = Math.max(dist(P[0], P[3]), dist(P[1], P[2]));
    var k = Math.min(1, maxSide / Math.max(W, Hh)); W = Math.max(8, Math.round(W * k)); Hh = Math.max(8, Math.round(Hh * k));
    var out = H.canvas(W, Hh), oc = out.getContext('2d');
    if (isFull(quad)) { oc.imageSmoothingQuality = 'high'; oc.drawImage(src, 0, 0, W, Hh); return out; }
    var m = homography(W, Hh, P), sd = src.getContext('2d').getImageData(0, 0, sw, sh).data;
    var od = oc.createImageData(W, Hh), o = od.data, n = 0;
    for (var y = 0; y < Hh; y++) {
      for (var x = 0; x < W; x++, n += 4) {
        var z = m[6] * x + m[7] * y + 1, u = (m[0] * x + m[1] * y + m[2]) / z, v = (m[3] * x + m[4] * y + m[5]) / z;
        if (u < 0) u = 0; else if (u > sw - 1.001) u = sw - 1.001;
        if (v < 0) v = 0; else if (v > sh - 1.001) v = sh - 1.001;
        var x0 = u | 0, y0 = v | 0, fx = u - x0, fy = v - y0, i0 = (y0 * sw + x0) * 4, i1 = i0 + sw * 4;
        for (var c = 0; c < 3; c++) {
          var a = sd[i0 + c] + (sd[i0 + 4 + c] - sd[i0 + c]) * fx, b = sd[i1 + c] + (sd[i1 + 4 + c] - sd[i1 + c]) * fx;
          o[n + c] = a + (b - a) * fy;
        }
        o[n + 3] = 255;
      }
    }
    oc.putImageData(od, 0, 0);
    return out;
  }

  /* Find a bright page on a darker background: Otsu threshold on a small copy, biggest bright blob, its 4 extreme corners.
     Falls back to the whole photo when the page fills the frame or nothing clear is found. */
  function detect(src) {
    var k = Math.min(1, 320 / Math.max(src.width, src.height)), w = Math.max(8, Math.round(src.width * k)), h = Math.max(8, Math.round(src.height * k));
    var c = H.canvas(w, h), x = c.getContext('2d'); x.drawImage(src, 0, 0, w, h);
    var d = x.getImageData(0, 0, w, h).data, g = new Uint8Array(w * h), hist = new Array(256).fill(0), i;
    for (i = 0; i < w * h; i++) { g[i] = (d[i * 4] * 0.299 + d[i * 4 + 1] * 0.587 + d[i * 4 + 2] * 0.114) | 0; hist[g[i]]++; }
    var tot = w * h, sum = 0, sB = 0, wB = 0, best = 0, thr = 128;
    for (i = 0; i < 256; i++) sum += i * hist[i];
    for (i = 0; i < 256; i++) {
      wB += hist[i]; if (!wB) continue; var wF = tot - wB; if (!wF) break;
      sB += i * hist[i]; var mB = sB / wB, mF = (sum - sB) / wF, b = wB * wF * (mB - mF) * (mB - mF);
      if (b > best) { best = b; thr = i; }
    }
    var mask = new Uint8Array(w * h); for (i = 0; i < w * h; i++) mask[i] = g[i] > thr ? 1 : 0;
    var edge = 0, en = 0;
    for (i = 0; i < w; i++) { edge += mask[i] + mask[(h - 1) * w + i]; en += 2; }
    for (i = 0; i < h; i++) { edge += mask[i * w] + mask[i * w + w - 1]; en += 2; }
    if (edge / en > 0.55) return FULL.map(function (p) { return p.slice(); });
    var lab = new Int32Array(w * h), bestN = 0, bestL = 0, L = 0, stack = [];
    for (i = 0; i < w * h; i++) {
      if (!mask[i] || lab[i]) continue;
      L++; var cnt = 0; stack.push(i); lab[i] = L;
      while (stack.length) {
        var p = stack.pop(), px = p % w, py = (p - px) / w; cnt++;
        if (px > 0 && mask[p - 1] && !lab[p - 1]) { lab[p - 1] = L; stack.push(p - 1); }
        if (px < w - 1 && mask[p + 1] && !lab[p + 1]) { lab[p + 1] = L; stack.push(p + 1); }
        if (py > 0 && mask[p - w] && !lab[p - w]) { lab[p - w] = L; stack.push(p - w); }
        if (py < h - 1 && mask[p + w] && !lab[p + w]) { lab[p + w] = L; stack.push(p + w); }
      }
      if (cnt > bestN) { bestN = cnt; bestL = L; }
    }
    if (bestN < tot * 0.15) return FULL.map(function (p) { return p.slice(); });
    var tl = [0, 0, 1e9], tr = [0, 0, -1e9], br = [0, 0, -1e9], bl = [0, 0, 1e9];
    for (i = 0; i < w * h; i++) {
      if (lab[i] !== bestL) continue;
      var X = i % w, Y = (i - X) / w;
      if (X + Y < tl[2]) tl = [X, Y, X + Y]; if (X + Y > br[2]) br = [X, Y, X + Y];
      if (X - Y > tr[2]) tr = [X, Y, X - Y]; if (X - Y < bl[2]) bl = [X, Y, X - Y];
    }
    return sortCorners([tl, tr, br, bl].map(function (p) { return [Math.min(1, (p[0] + 0.5) / w), Math.min(1, (p[1] + 0.5) / h)]; }));
  }

  /* ---------- the scanned look ---------- */
  function blur1(a, w, h, r, max) {   // separable box blur, or max filter when max is true
    var out = new Float32Array(w * h), tmp = new Float32Array(w * h), x, y, j;
    for (y = 0; y < h; y++) for (x = 0; x < w; x++) {
      var s = 0, n = 0;
      for (j = -r; j <= r; j++) { var xx = Math.min(w - 1, Math.max(0, x + j)), v = a[y * w + xx]; if (max) { if (v > s) s = v; } else { s += v; n++; } }
      tmp[y * w + x] = max ? s : s / n;
    }
    for (y = 0; y < h; y++) for (x = 0; x < w; x++) {
      var s2 = 0, n2 = 0;
      for (j = -r; j <= r; j++) { var yy = Math.min(h - 1, Math.max(0, y + j)), v2 = tmp[yy * w + x]; if (max) { if (v2 > s2) s2 = v2; } else { s2 += v2; n2++; } }
      out[y * w + x] = max ? s2 : s2 / n2;
    }
    return out;
  }

  /* Estimate the paper's light at every point (text removed by a max filter, then smoothed), so shadows and uneven light can be divided out. */
  function paperLight(cv) {
    var w = Math.max(4, Math.round(cv.width / 8)), h = Math.max(4, Math.round(cv.height / 8));
    var s = H.canvas(w, h), x = s.getContext('2d'); x.imageSmoothingQuality = 'high'; x.drawImage(cv, 0, 0, w, h);
    var d = x.getImageData(0, 0, w, h), p = d.data, i, ch;
    for (ch = 0; ch < 3; ch++) {   // each colour on its own, so yellowish paper also comes out white
      var L = new Float32Array(w * h);
      for (i = 0; i < w * h; i++) L[i] = p[i * 4 + ch];
      L = blur1(blur1(blur1(L, w, h, 3, true), w, h, 3, false), w, h, 3, false);
      for (i = 0; i < w * h; i++) p[i * 4 + ch] = L[i];
    }
    for (i = 0; i < w * h; i++) p[i * 4 + 3] = 255;
    x.putImageData(d, 0, 0);
    var big = H.canvas(cv.width, cv.height), bx = big.getContext('2d'); bx.imageSmoothingQuality = 'high'; bx.drawImage(s, 0, 0, cv.width, cv.height);
    return bx.getImageData(0, 0, cv.width, cv.height).data;
  }

  function applyLook(cv, look, bri, thr) {
    var c = cv.getContext('2d'), im = c.getImageData(0, 0, cv.width, cv.height), d = im.data, n = d.length, i;
    var add = bri * 2, cl = function (v) { return v < 0 ? 0 : v > 255 ? 255 : v; };
    if (look === 'orig') {
      if (add) for (i = 0; i < n; i += 4) { d[i] = cl(d[i] + add); d[i + 1] = cl(d[i + 1] + add); d[i + 2] = cl(d[i + 2] + add); }
      c.putImageData(im, 0, 0); return;
    }
    var bg = paperLight(cv), lo = 35, hi = 228 - add, span = 255 / Math.max(20, hi - lo), t = thr - add;
    for (i = 0; i < n; i += 4) {
      var r = d[i] * 255 / Math.max(40, bg[i]), g = d[i + 1] * 255 / Math.max(40, bg[i + 1]), b = d[i + 2] * 255 / Math.max(40, bg[i + 2]), l = r * 0.299 + g * 0.587 + b * 0.114;
      if (look === 'bw') { var v = cl((l - t) * 10 + 128); d[i] = d[i + 1] = d[i + 2] = v; continue; }
      if (look === 'gray') { var gv = cl((l - lo) * span); d[i] = d[i + 1] = d[i + 2] = gv; continue; }
      var L2 = cl((l - lo) * span), sat = 1.25;   // magic colour: levels on brightness, keep and lift the ink colour
      d[i] = cl(L2 + (r - l) * sat); d[i + 1] = cl(L2 + (g - l) * sat); d[i + 2] = cl(L2 + (b - l) * sat);
    }
    c.putImageData(im, 0, 0);
  }

  /* Page → finished canvas. Previews are cached per page until its corners or rotation change. */
  function render(p, maxSide) {
    var key = maxSide + '|' + JSON.stringify(p.quad);
    if (!p.cache || p.cache.key !== key) p.cache = { key: key, cv: warp(p.src, p.quad, maxSide) };
    var out = H.canvas(p.cache.cv.width, p.cache.cv.height); out.getContext('2d').drawImage(p.cache.cv, 0, 0);
    applyLook(out, st.look, st.bri, st.thr);
    return out;
  }
  function renderFinal(p, maxSide) { var cv = warp(p.src, p.quad, maxSide); applyLook(cv, st.look, st.bri, st.thr); return cv; }

  /* ---------- adding pages ---------- */
  async function addFiles(files) {
    var ok = files.filter(H.okType);
    if (ok.length < files.length) H.toast(T('Some files were skipped. Use JPG, PNG or WebP photos.', 'कुछ फ़ाइलें छोड़ दी गईं। JPG, PNG या WebP फोटो डालें।'));
    var room = MAXPAGES - st.pages.length;
    if (ok.length > room) { H.toast(T('Up to ' + MAXPAGES + ' pages at a time.', 'एक बार में ' + MAXPAGES + ' पेज तक।')); ok = ok.slice(0, room); }
    if (!ok.length) return;
    setBusy(true); var first = st.pages.length;
    for (var i = 0; i < ok.length; i++) {
      try {
        var im = await H.load(ok[i]), dm = H.dims(im), k = Math.min(1, MAXSRC / Math.max(dm.w, dm.h));
        var src = H.canvas(dm.w * k, dm.h * k), sx = src.getContext('2d'); sx.imageSmoothingQuality = 'high'; sx.drawImage(im, 0, 0, src.width, src.height);
        if (im.close) im.close();
        st.pages.push({ name: H.baseName(ok[i].name), src: src, quad: detect(src), cache: null, thumb: null });
      } catch (e) { H.toast(T('Could not open ' + ok[i].name + '.', ok[i].name + ' नहीं खुल सकी।')); }
      await tick();
    }
    setBusy(false);
    if (st.pages.length > first) { st.cur = first; show(); await refreshAll(); }
  }

  /* ---------- UI ---------- */
  function setBusy(b) { st.busy = b; $('dsBusy').hidden = !b; gate(); }
  function gate() {
    var ok = $('dsAgree').checked && st.pages.length > 0 && !st.busy;
    ['dsPrint', 'dsPdf', 'dsJpg'].forEach(function (id) { $(id).disabled = !ok; });
    $('dsJpgLbl').textContent = st.pages.length > 1 ? T('JPG (ZIP)', 'JPG (ZIP)') : 'JPG';
    var step = !st.pages.length ? 1 : $('dsAgree').checked ? 3 : 2;
    document.querySelectorAll('.nt-steps [data-step]').forEach(function (s) {
      var n = +s.dataset.step; s.classList.toggle('done', n < step);
      if (n === step) s.setAttribute('aria-current', 'step'); else s.removeAttribute('aria-current');
    });
  }

  function show() {
    var has = st.pages.length > 0;
    $('dsEditCard').hidden = !has; $('dsSettings').hidden = !has;
    if (!has) { st.cur = -1; gate(); return; }
    st.cur = Math.max(0, Math.min(st.cur, st.pages.length - 1));
    $('dsPageTitle').textContent = T('Page ', 'पेज ') + (st.cur + 1) + ' / ' + st.pages.length;
    $('dsUp').disabled = st.cur === 0; $('dsDown').disabled = st.cur === st.pages.length - 1;
    document.querySelectorAll('[data-view]').forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.view === st.view ? 'true' : 'false'); });
    $('dsCropBox').hidden = st.view !== 'crop'; $('dsResBox').hidden = st.view !== 'result';
    drawThumbs();
    if (st.view === 'crop') drawCrop();
    gate();
  }

  function drawThumbs() {
    var box = $('dsThumbs'); box.innerHTML = '';
    st.pages.forEach(function (p, i) {
      var b = document.createElement('button'); b.type = 'button'; b.className = 'ds-th'; b.setAttribute('aria-pressed', i === st.cur ? 'true' : 'false');
      b.setAttribute('aria-label', T('Page ', 'पेज ') + (i + 1));
      var c = p.thumb || H.canvas(1, 1);
      b.appendChild(c); var s = document.createElement('span'); s.textContent = i + 1; b.appendChild(s);
      b.addEventListener('click', function () { st.cur = i; show(); refreshCur(); });
      box.appendChild(b);
    });
    var add = document.createElement('button'); add.type = 'button'; add.className = 'ds-add';
    add.innerHTML = '<span><i data-lucide="plus"></i>' + T('Add page', 'पेज जोड़ें') + '</span>';
    add.addEventListener('click', function () { $('dsFile').click(); });
    box.appendChild(add);
    if (window.lucide) window.lucide.createIcons();
  }

  async function makeThumb(p) {
    var cv = render(p, THUMB); p.thumb = cv; p.cache = null;
  }
  async function refreshCur() {
    var p = st.pages[st.cur]; if (!p) return;
    setBusy(true); await tick();
    var cv = render(p, PREV), out = $('dsOut');
    out.width = cv.width; out.height = cv.height; out.getContext('2d').drawImage(cv, 0, 0);
    setBusy(false);
  }
  async function refreshAll() {
    await refreshCur();
    for (var i = 0; i < st.pages.length; i++) { var p = st.pages[i], keep = p.cache; await makeThumb(p); p.cache = keep; await tick(); }
    drawThumbs();
  }
  var lookTimer = 0;
  function lookChanged() {
    clearTimeout(lookTimer);
    lookTimer = setTimeout(function () { st.pages.forEach(function (p) { p.thumb = null; }); refreshAll(); }, 180);
  }

  /* ---------- corner editor ---------- */
  var handles = [];
  function drawCrop() {
    var p = st.pages[st.cur], c = $('dsSrc'), k = Math.min(1, 1200 / Math.max(p.src.width, p.src.height));
    c.width = Math.round(p.src.width * k); c.height = Math.round(p.src.height * k);
    c.getContext('2d').drawImage(p.src, 0, 0, c.width, c.height);
    $('dsSvg').setAttribute('viewBox', '0 0 1 1'); $('dsSvg').setAttribute('preserveAspectRatio', 'none');
    if (!handles.length) {
      for (var i = 0; i < 4; i++) {
        var h = document.createElement('div'); h.className = 'ds-h'; h.dataset.i = i; $('dsStage').appendChild(h); handles.push(h);
        h.addEventListener('pointerdown', drag);
      }
    }
    placeHandles();
  }
  function placeHandles() {
    var q = st.pages[st.cur].quad;
    handles.forEach(function (h, i) { h.style.left = (q[i][0] * 100) + '%'; h.style.top = (q[i][1] * 100) + '%'; });
    $('dsPoly').setAttribute('points', q.map(function (p) { return p[0] + ',' + p[1]; }).join(' '));
  }
  function drag(e) {
    e.preventDefault();
    var h = e.currentTarget, i = +h.dataset.i, r = $('dsStage').getBoundingClientRect(), p = st.pages[st.cur];
    h.setPointerCapture(e.pointerId);
    function move(ev) {
      p.quad[i] = [Math.max(0, Math.min(1, (ev.clientX - r.left) / r.width)), Math.max(0, Math.min(1, (ev.clientY - r.top) / r.height))];
      placeHandles();
    }
    function up() {
      h.removeEventListener('pointermove', move); h.removeEventListener('pointerup', up); h.removeEventListener('pointercancel', up);
      p.quad = sortCorners(p.quad); p.cache = null; p.thumb = null; placeHandles();
    }
    h.addEventListener('pointermove', move); h.addEventListener('pointerup', up); h.addEventListener('pointercancel', up);
  }

  function rotate(dir) {
    var p = st.pages[st.cur]; if (!p) return;
    var s = p.src, c = H.canvas(s.height, s.width), x = c.getContext('2d');
    x.translate(c.width / 2, c.height / 2); x.rotate(dir * Math.PI / 2); x.drawImage(s, -s.width / 2, -s.height / 2);
    p.src = c; p.cache = null; p.thumb = null;
    p.quad = sortCorners(p.quad.map(function (q) { return dir > 0 ? [1 - q[1], q[0]] : [q[1], 1 - q[0]]; }));
    show(); refreshCur().then(function () { makeThumb(p).then(function () { p.cache = null; drawThumbs(); }); });
  }

  /* ---------- output ---------- */
  function msg(f, text) {
    $('dsProg').hidden = f === null; if (f !== null) $('dsProg').querySelector('i').style.width = Math.round(f * 100) + '%';
    $('dsMsg').hidden = !text; $('dsMsg').textContent = text || '';
  }
  function layout(cv) {
    var m = +$('dsMargin').value, key = $('dsPaper').value, pw, ph;
    if (key === 'fit') { pw = 210 + 2 * m; ph = Math.round(210 * cv.height / cv.width * 10) / 10 + 2 * m; }
    else { pw = PAPER[key][0]; ph = PAPER[key][1]; if (cv.width > cv.height * 1.15) { var t = pw; pw = ph; ph = t; } }
    var aw = pw - 2 * m, ah = ph - 2 * m, k = Math.min(aw / cv.width, ah / cv.height), w = cv.width * k, h = cv.height * k;
    return { pw: pw, ph: ph, x: (pw - w) / 2, y: (ph - h) / 2, w: w, h: h };
  }
  async function finals(onEach) {
    var q = +$('dsQ').value, out = [];
    for (var i = 0; i < st.pages.length; i++) {
      msg(i / st.pages.length * 0.9, T('Making page ', 'पेज बन रहा है ') + (i + 1) + ' / ' + st.pages.length);
      await tick();
      var cv = renderFinal(st.pages[i], q), blob = await H.encode(cv, 'image/jpeg', st.look === 'bw' ? 0.8 : 0.85);
      out.push({ cv: cv, blob: blob, box: layout(cv) });
      if (onEach) onEach(cv);
    }
    return out;
  }

  /* each finished page → one paper page for H.pdfPages / H.printPages */
  function sheets(list) {
    return list.map(function (it) { var b = it.box; return { w: b.pw, h: b.ph, items: [{ blob: it.blob, px: [it.cv.width, it.cv.height], x: b.x, y: b.y, w: b.w, h: b.h }] }; });
  }

  function fileBase() { return (st.pages[0] ? st.pages[0].name : 'scan') + '-scan'; }

  async function run(kind) {
    if (st.busy || !st.pages.length) return;
    setBusy(true); $('dsBusy').hidden = true;
    try {
      var list = await finals();
      if (kind === 'pdf') {
        msg(0.95, T('Making PDF…', 'PDF बन रही है…')); await tick();
        H.save(await H.pdfPages(sheets(list)), fileBase() + '.pdf');
      } else if (kind === 'jpg') {
        if (list.length === 1) H.save(list[0].blob, fileBase() + '.jpg');
        else H.save(await H.zip(list.map(function (it, i) { return { name: fileBase() + '-' + (i + 1) + '.jpg', blob: it.blob }; })), fileBase() + '.zip');
      } else H.printPages(sheets(list));
      msg(null, T('Done. ', 'हो गया। ') + list.length + T(' page(s).', ' पेज।'));
    } catch (e) {
      if (window.console) console.error('scanner output failed', e);
      msg(null, T('Something went wrong. Try “Small file” quality or fewer pages.', 'कुछ गड़बड़ हुई। “छोटी फ़ाइल” क्वालिटी या कम पेज के साथ फिर से करें।'));
    }
    setBusy(false);
  }

  /* ---------- wiring ---------- */
  H.picker($('dsDrop'), $('dsFile'), addFiles);
  document.querySelectorAll('[data-view]').forEach(function (b) {
    b.addEventListener('click', function () { st.view = b.dataset.view; show(); if (st.view === 'result') refreshCur().then(function () { var p = st.pages[st.cur]; if (p && !p.thumb) makeThumb(p).then(function () { p.cache = null; drawThumbs(); }); }); });
  });
  document.querySelectorAll('[data-look]').forEach(function (b) {
    b.addEventListener('click', function () {
      st.look = b.dataset.look;
      document.querySelectorAll('[data-look]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
      $('dsThrWrap').hidden = st.look !== 'bw'; lookChanged();
    });
  });
  $('dsBri').addEventListener('input', function () { st.bri = +this.value; $('dsBriV').textContent = (st.bri > 0 ? '+' : '') + st.bri; lookChanged(); });
  $('dsThr').addEventListener('input', function () { st.thr = +this.value; $('dsThrV').textContent = st.thr; lookChanged(); });
  $('dsAuto').addEventListener('click', function () { var p = st.pages[st.cur]; p.quad = detect(p.src); p.cache = null; p.thumb = null; placeHandles(); });
  $('dsFull').addEventListener('click', function () { var p = st.pages[st.cur]; p.quad = FULL.map(function (q) { return q.slice(); }); p.cache = null; p.thumb = null; placeHandles(); });
  $('dsRotL').addEventListener('click', function () { rotate(-1); });
  $('dsRotR').addEventListener('click', function () { rotate(1); });
  function move(d) { var i = st.cur, j = i + d; if (j < 0 || j >= st.pages.length) return; var t = st.pages[i]; st.pages[i] = st.pages[j]; st.pages[j] = t; st.cur = j; show(); }
  $('dsUp').addEventListener('click', function () { move(-1); });
  $('dsDown').addEventListener('click', function () { move(1); });
  $('dsDel').addEventListener('click', function () { st.pages.splice(st.cur, 1); show(); if (st.pages.length) refreshCur(); });
  $('dsAgree').addEventListener('change', gate);
  $('dsPrint').addEventListener('click', function () { run('print'); });
  $('dsPdf').addEventListener('click', function () { run('pdf'); });
  $('dsJpg').addEventListener('click', function () { run('jpg'); });
  gate();

  window.HelperScan = { detect: detect, warp: warp, sortCorners: sortCorners, st: st };   // used by the QA script
})();

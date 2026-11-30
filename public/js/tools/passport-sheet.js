/* Helper — Passport Photo Sheet. 1 to 8 people, any number of copies each (1, 2, 4, 8, 16, 32 or typed), printed at
   the real photo size (35 × 45 mm by default) on 4×6 photo paper (8 a sheet), A4 portrait (30) or A4 landscape (32).
   More copies than one sheet holds simply continue on the next sheet. Same photo tools as the Passport Photo Maker:
   crop / zoom / rotate / flip, brightness, contrast, colour, border, name and date of birth.
   Output: print, PDF (all sheets), JPG / PNG (one file or a ZIP), and a single photo (optionally under a KB limit). */
(function () {
  'use strict';
  if (!document.getElementById('psApp') || !window.HelperImg) return;
  var H = window.HelperImg, T = H.T, $ = function (id) { return document.getElementById(id); };
  var MAXP = 8, DPI = 300, MAX_BYTES = 30 * 1048576;
  var PAPERS = { '4x6': [152.4, 101.6], a4p: [210, 297], a4l: [297, 210] };
  var PRESETS = [1, 2, 4, 8, 16, 32];
  var st = { people: [], paper: '4x6', size: [35, 45], bd: 3, bc: '#222222', gap: 1.5, newRow: true, cut: true, pos: 'tl', edge: 3, sheet: 0, at: 1, busy: false, ed: -1, etab: 'pos' };

  function freshP() { return { z: 1, x: 0, y: 0, rot: 0, ang: 0, flip: false, bri: 100, con: 100, sat: 100 }; }
  function ddmmyyyy(d) { return d ? d.split('-').reverse().join('-') : ''; }
  function px(mm) { return Math.round(mm / 25.4 * DPI); }

  /* ---------- drawing one photo (same maths as the Passport Photo Maker; x / y are fractions of the frame) ---------- */
  function drawPhoto(ctx, im, W, FH, p) {
    var d = H.dims(im), ang = (p.rot + (p.ang || 0)) * Math.PI / 180;
    var sw = p.rot % 180 !== 0, iw = sw ? d.h : d.w, ih = sw ? d.w : d.h;
    var k = Math.max(W / iw, FH / ih);
    if (p.ang) { var a = Math.abs(p.ang) * Math.PI / 180, c = Math.cos(a), s = Math.sin(a); k = Math.max((W * c + FH * s) / iw, (W * s + FH * c) / ih); }
    k *= p.z;
    var filt = 'brightness(' + p.bri + '%) contrast(' + p.con + '%) saturate(' + p.sat + '%)';
    var tgt = ctx, tmp = null;
    if (!H.filterOk) { tmp = H.canvas(ctx.canvas.width, ctx.canvas.height); tgt = tmp.getContext('2d'); tgt.setTransform(ctx.getTransform()); }
    tgt.save();
    if (H.filterOk) tgt.filter = filt;
    tgt.translate(W / 2 + p.x * W, FH / 2 + p.y * FH);
    tgt.rotate(ang); tgt.scale(p.flip ? -k : k, k);
    tgt.imageSmoothingQuality = 'high';
    tgt.drawImage(im, -d.w / 2, -d.h / 2);
    tgt.restore();
    if (tmp) { H.manualFilter(tmp, p.bri, p.con, p.sat); ctx.save(); ctx.setTransform(1, 0, 0, 1, 0, 0); ctx.drawImage(tmp, 0, 0); ctx.restore(); }
  }
  /* name + DOB in a white band at the bottom */
  function band(ctx, W, Hh, rows) {
    rows = rows.filter(Boolean); if (!rows.length) return;
    var rh = Math.round(Hh * 0.085), n = rows.length, bh = n * rh + Math.round(rh * 0.3);
    ctx.fillStyle = 'rgba(255,255,255,.9)'; ctx.fillRect(0, Hh - bh, W, bh);
    ctx.fillStyle = '#000'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
    rows.forEach(function (t, j) {
      var fs = Math.round(rh * 0.68), w8 = j === 0 ? '700 ' : '400 ';
      do { ctx.font = w8 + fs + 'px -apple-system, "Segoe UI", Roboto, Arial, sans-serif'; } while (ctx.measureText(t).width > W - W * 0.04 && --fs > 6);
      ctx.fillText(t, W / 2, Hh - n * rh - Math.round(rh * 0.15) + j * rh + rh / 2 + Math.round(rh * 0.3) / 2);
    });
  }
  /* one finished photo of a person at W × Hh pixels */
  function compose(pe, W, Hh) {
    var cv = H.canvas(W, Hh), c = cv.getContext('2d');
    W = cv.width; Hh = cv.height;
    c.fillStyle = '#fff'; c.fillRect(0, 0, W, Hh);
    drawPhoto(c, pe.img, W, Hh, pe.p);
    band(c, W, Hh, [pe.nm.trim(), pe.dob ? 'DOB: ' + ddmmyyyy(pe.dob) : '']);
    if (st.bd) { var b = st.bd * W / 413; c.lineWidth = b; c.strokeStyle = st.bc; c.strokeRect(b / 2, b / 2, W - b, Hh - b); }
    return cv;
  }

  /* ---------- sheet layout (mm) ---------- */
  function grid(paper) {
    var P = PAPERS[paper || st.paper], w = st.size[0], h = st.size[1], g = st.gap;
    var m = st.edge, fit = function (W, Hh) { return [Math.max(0, Math.floor((W - 2 * m + g) / (w + g))), Math.max(0, Math.floor((Hh - 2 * m + g) / (h + g)))]; };
    var a = fit(P[0], P[1]), out = { pw: P[0], ph: P[1], cols: a[0], rows: a[1] };
    if (paper === '4x6' || (!paper && st.paper === '4x6')) {   // photo paper can go either way: take the one that holds more
      var b = fit(P[1], P[0]);
      if (b[0] * b[1] > a[0] * a[1]) out = { pw: P[1], ph: P[0], cols: b[0], rows: b[1] };
    }
    out.cap = out.cols * out.rows;
    return out;
  }
  /* Every photo gets a cell; a person's copies run on, a new person can start on a new row, a full sheet starts the next. */
  function plan() {
    var G = grid(), sheets = [], cur = null, r = 0, c = 0;
    if (!G.cap) return { G: G, sheets: [] };
    function newSheet() { cur = []; sheets.push(cur); r = 0; c = 0; }
    st.people.forEach(function (pe, i) {
      if (!pe.img || pe.copies < 1) return;
      if (!cur) newSheet();
      if (st.newRow && c > 0) { r++; c = 0; if (r >= G.rows) newSheet(); }
      for (var k = 0; k < pe.copies; k++) {
        if (r >= G.rows) newSheet();
        cur.push({ who: i, r: r, c: c });
        if (++c >= G.cols) { c = 0; r++; }
      }
    });
    if (cur && !cur.length) sheets.pop();
    // place the cells in mm
    sheets = sheets.map(function (cells) {
      var usedC = 0, usedR = 0; cells.forEach(function (q) { usedC = Math.max(usedC, q.c + 1); usedR = Math.max(usedR, q.r + 1); });
      var bw = usedC * st.size[0] + (usedC - 1) * st.gap, bh = usedR * st.size[1] + (usedR - 1) * st.gap;
      // left / centre / right and top / middle / bottom, always at least "edge" mm from the paper's sides
      var m = st.edge, v = st.pos.charAt(0), hz = st.pos.charAt(1);
      var x0 = hz === 'l' ? m : hz === 'r' ? G.pw - m - bw : (G.pw - bw) / 2;
      var y0 = v === 't' ? m : v === 'b' ? G.ph - m - bh : (G.ph - bh) / 2;
      return cells.map(function (q) { return { who: q.who, x: x0 + q.c * (st.size[0] + st.gap), y: y0 + q.r * (st.size[1] + st.gap) }; });
    });
    return { G: G, sheets: sheets };
  }
  function drawSheet(ctx, k, G, cells, photos) {
    ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, G.pw * k, G.ph * k); ctx.imageSmoothingQuality = 'high';
    cells.forEach(function (q) { ctx.drawImage(photos[q.who], q.x * k, q.y * k, st.size[0] * k, st.size[1] * k); });
    if (st.cut) {
      ctx.strokeStyle = '#9a9aa0'; ctx.lineWidth = Math.max(1, 0.2 * k);
      cells.forEach(function (q) { ctx.strokeRect((q.x - 0.1) * k, (q.y - 0.1) * k, (st.size[0] + 0.2) * k, (st.size[1] + 0.2) * k); });
    }
  }

  /* ---------- people ---------- */
  function loadFile(f) {
    if (!/^image\//.test(f.type) && !H.okType(f)) { H.toast(T('That file is not an image. Please choose a JPG, PNG or WebP file.', 'यह फ़ाइल इमेज नहीं है। कृपया JPG, PNG या WebP फ़ाइल चुनें।')); return Promise.reject(); }
    if (f.size > MAX_BYTES) { H.toast(T('This image is too large (over 30 MB). Please choose a smaller one.', 'यह इमेज बहुत बड़ी है (30 MB से ऊपर)। कृपया छोटी इमेज चुनें।')); return Promise.reject(); }
    return H.load(f).catch(function () { H.toast(T('This image could not be opened. Try another file.', 'यह इमेज खुल नहीं पाई। दूसरी फ़ाइल आज़माएँ।')); throw new Error('x'); });
  }
  var replaceAt = -1;
  async function addFiles(files, at) {
    files = Array.prototype.slice.call(files || []);
    if (at == null && st.people.length + files.length > MAXP) { H.toast(T('Up to ' + MAXP + ' people on one job.', 'एक बार में ' + MAXP + ' लोगों तक।')); files = files.slice(0, MAXP - st.people.length); }
    for (var i = 0; i < files.length; i++) {
      try {
        var im = await loadFile(files[i]);
        if (at != null && st.people[at]) { st.people[at].img = im; st.people[at].p = freshP(); }
        else st.people.push({ img: im, nm: '', dob: '', copies: st.people.length ? 4 : 8, p: freshP() });
      } catch (e) { /* message already shown */ }
    }
    st.sheet = 0; renderPeople(); update();
  }

  function thumb(pe) { return compose(pe, 184, Math.round(184 * st.size[1] / st.size[0])); }

  function renderPeople() {
    var box = $('psPeople'); box.innerHTML = '';
    st.people.forEach(function (pe, i) {
      var d = document.createElement('div'); d.className = 'ps-person';
      d.innerHTML = '<div class="hd"><span class="no">' + (i + 1) + '</span><b>' + T('Person ', 'व्यक्ति ') + (i + 1) + '</b>' +
        '<button type="button" class="nt-ib" data-act="change" aria-label="' + T('Change photo', 'फोटो बदलें') + '" title="' + T('Change photo', 'फोटो बदलें') + '"><i data-lucide="replace"></i></button>' +
        '<button type="button" class="nt-ib" data-act="del" aria-label="' + T('Remove', 'हटाएँ') + '" title="' + T('Remove', 'हटाएँ') + '"><i data-lucide="trash-2"></i></button></div>' +
        '<div class="body"><button type="button" class="thumb" data-act="edit"><span class="cv"></span><span>' + T('Crop & edit', 'क्रॉप / एडिट') + '</span></button>' +
        '<div class="fields"><div class="nt-label" style="margin-bottom:6px">' + T('How many photos?', 'कितनी फोटो?') + '</div><div class="ps-copies">' +
        PRESETS.map(function (n) { return '<button type="button" data-n="' + n + '" aria-pressed="' + (pe.copies === n) + '">' + n + '</button>'; }).join('') +
        '<input type="number" inputmode="numeric" min="1" max="500" value="' + (PRESETS.indexOf(pe.copies) < 0 ? pe.copies : '') + '" placeholder="' + T('Other', 'अन्य') + '" aria-label="' + T('Other number of photos', 'फोटो की दूसरी संख्या') + '"></div>' +
        '<div class="nt-2" style="margin-top:10px"><div class="nt-f"><label>' + T('Name (optional)', 'नाम (ज़रूरी नहीं)') + '</label><input type="text" data-k="nm" maxlength="40" autocomplete="off" placeholder="' + T('Type name', 'नाम लिखें') + '"></div>' +
        '<div class="nt-f"><label>' + T('Date of birth (optional)', 'जन्मतिथि (ज़रूरी नहीं)') + '</label><input type="date" data-k="dob"></div></div></div></div>';
      d.querySelector('.cv').appendChild(thumb(pe));
      d.querySelector('[data-k=nm]').value = pe.nm; d.querySelector('[data-k=dob]').value = pe.dob;
      d.querySelectorAll('[data-k]').forEach(function (inp) {
        inp.addEventListener('input', function () { pe[inp.dataset.k] = inp.value; var c = d.querySelector('.cv'); c.innerHTML = ''; c.appendChild(thumb(pe)); later(); });
      });
      var num = d.querySelector('.ps-copies input');
      function setN(n, typed) { pe.copies = Math.max(1, Math.min(500, Math.round(n) || 1)); if (!typed) num.value = ''; d.querySelectorAll('[data-n]').forEach(function (b) { b.setAttribute('aria-pressed', String(+b.dataset.n === pe.copies)); }); num.classList.toggle('on', PRESETS.indexOf(pe.copies) < 0); st.sheet = 0; update(); }
      d.querySelectorAll('[data-n]').forEach(function (b) { b.addEventListener('click', function () { setN(+b.dataset.n); }); });
      num.addEventListener('input', function () { if (num.value !== '') setN(+num.value, true); });
      num.classList.toggle('on', PRESETS.indexOf(pe.copies) < 0);
      d.querySelector('[data-act=edit]').addEventListener('click', function () { openEd(i); });
      d.querySelector('[data-act=change]').addEventListener('click', function () { replaceAt = i; $('psOne').click(); });
      d.querySelector('[data-act=del]').addEventListener('click', function () { st.people.splice(i, 1); st.sheet = 0; renderPeople(); update(); });
      box.appendChild(d);
    });
    $('psAdd').hidden = !st.people.length; $('psAdd').disabled = st.people.length >= MAXP;
    $('psAddLbl').textContent = st.people.length >= MAXP ? T('Up to 8 people', '8 लोगों तक') : T('Add another person', 'एक और व्यक्ति जोड़ें');
    $('psDrop').hidden = st.people.length > 0;
    var who = $('psWho'); who.innerHTML = '';
    st.people.forEach(function (pe, i) { var o = document.createElement('option'); o.value = i; o.textContent = (i + 1) + '. ' + (pe.nm.trim() || T('Person ', 'व्यक्ति ') + (i + 1)); who.appendChild(o); });
    if (window.lucide) window.lucide.createIcons();
  }
  var tm = 0; function later() { clearTimeout(tm); tm = setTimeout(update, 150); }

  /* ---------- summary + preview ---------- */
  function update() {
    var R = plan(), G = R.G, total = st.people.reduce(function (a, pe) { return a + pe.copies; }, 0), has = st.people.length > 0;
    $('psOut').hidden = !has;
    document.querySelectorAll('[data-out],[data-single]').forEach(function (b) { b.disabled = !has || st.busy || !R.sheets.length; });
    var paperName = { '4x6': T('4×6 photo paper', '4×6 फोटो पेपर'), a4p: T('A4 portrait', 'A4 खड़ा'), a4l: T('A4 landscape', 'A4 आड़ा') }[st.paper];
    $('psCap').textContent = G.cap ? T(G.cap + ' photos of ' + st.size[0] + ' × ' + st.size[1] + ' mm fit on one ' + paperName + ' (' + G.cols + ' × ' + G.rows + ').', 'एक ' + paperName + ' पर ' + st.size[0] + ' × ' + st.size[1] + ' mm की ' + G.cap + ' फोटो आती हैं (' + G.cols + ' × ' + G.rows + ')।')
      : T('This photo size does not fit this paper. Pick a smaller size or less gap.', 'यह फोटो साइज़ इस पेपर पर नहीं आता। छोटा साइज़ या कम जगह चुनें।');
    $('psTotal').innerHTML = has ? '<span class="nt-chip">' + T(total + ' photos', total + ' फोटो') + '</span><span class="nt-chip green">' + T(R.sheets.length + (R.sheets.length === 1 ? ' sheet' : ' sheets'), R.sheets.length + ' शीट') + '</span>' +
      (st.people.length > 1 ? '<span class="nt-chip gray">' + T(st.people.length + ' people', st.people.length + ' लोग') + '</span>' : '') : '';
    st.sheet = Math.max(0, Math.min(st.sheet, R.sheets.length - 1));
    var c = $('psSheet'), k = 2.2; c.width = Math.round(G.pw * k); c.height = Math.round(G.ph * k);
    var photos = st.people.map(function (pe) { return pe.img ? compose(pe, Math.round(st.size[0] * k * 1.5), Math.round(st.size[1] * k * 1.5)) : null; });
    drawSheet(c.getContext('2d'), k, G, R.sheets[st.sheet] || [], photos);
    $('psNav').hidden = R.sheets.length < 2;
    $('psNavLbl').textContent = T('Sheet ', 'शीट ') + (st.sheet + 1) + ' / ' + Math.max(1, R.sheets.length);
    $('psPrev').disabled = st.sheet === 0; $('psNext').disabled = st.sheet >= R.sheets.length - 1;
    if (!has && st.at > 1) st.at = 1;
    steps();
    return R;
  }

  /* ---------- steps: one at a time, Back / Next at the bottom ---------- */
  var NEXT = { 1: ['Next: paper & position', 'आगे: पेपर व जगह'], 2: ['Next: download', 'आगे: डाउनलोड'] };
  function steps() {
    var has = st.people.length > 0;
    $('psApp').setAttribute('data-at', st.at);
    document.querySelectorAll('[data-pane]').forEach(function (p) { p.hidden = +p.dataset.pane !== st.at; });
    document.querySelectorAll('.ps-steps [data-step]').forEach(function (b) {
      var n = +b.dataset.step; b.disabled = n > 1 && !has; b.classList.toggle('done', n < st.at);
      if (n === st.at) b.setAttribute('aria-current', 'step'); else b.removeAttribute('aria-current');
    });
    $('psDock').hidden = !has;
    $('psBack').hidden = st.at === 1;
    $('psFwd').hidden = st.at === 3;
    if (NEXT[st.at]) $('psFwdLbl').textContent = T(NEXT[st.at][0], NEXT[st.at][1]);
  }
  function go(n) {
    if (n > 1 && !st.people.length) return H.toast(T('Add a photo first.', 'पहले फोटो डालें।'));
    st.at = Math.max(1, Math.min(3, n)); steps();
    var bar = document.querySelector('.ps-steps'), top = bar.getBoundingClientRect().top;
    if (top < 0 || top > window.innerHeight * 0.4) bar.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  /* ---------- editor ---------- */
  function edPaint() {
    var pe = st.people[st.ed]; if (!pe) return;
    var cv = $('psCv'), w = 300, h = Math.round(300 * st.size[1] / st.size[0]); cv.width = w; cv.height = h;
    cv.getContext('2d').drawImage(compose(pe, w * 2, h * 2), 0, 0, w, h);
    $('psZ').value = pe.p.z; $('psZV').textContent = Math.round(pe.p.z * 100) + '%';
    $('psAng').value = pe.p.ang; $('psAngV').textContent = pe.p.ang + '°';
    ['bri', 'con', 'sat'].forEach(function (k) { $('ps_' + k).value = pe.p[k]; $('ps_' + k + 'V').textContent = pe.p[k] + '%'; });
  }
  function openEd(i) {
    st.ed = i; $('psEdT').textContent = T('Crop & edit — person ', 'क्रॉप और एडिट — व्यक्ति ') + (i + 1);
    edPaint(); if ($('psEd').showModal) $('psEd').showModal(); else $('psEd').setAttribute('open', '');
  }
  function closeEd() { if ($('psEd').close) $('psEd').close(); else $('psEd').removeAttribute('open'); st.ed = -1; renderPeople(); update(); }
  function edP() { return st.people[st.ed] && st.people[st.ed].p; }
  (function bindDrag() {
    var stage = $('psStage'), pts = {}, last = null, pinch = null;
    stage.addEventListener('pointerdown', function (e) { if (!edP()) return; stage.setPointerCapture(e.pointerId); pts[e.pointerId] = [e.clientX, e.clientY]; last = [e.clientX, e.clientY]; pinch = null; });
    stage.addEventListener('pointermove', function (e) {
      var p = edP(); if (!p || !pts[e.pointerId]) return;
      pts[e.pointerId] = [e.clientX, e.clientY];
      var ids = Object.keys(pts);
      if (ids.length >= 2) { var a = pts[ids[0]], b = pts[ids[1]], d = Math.hypot(a[0] - b[0], a[1] - b[1]); if (!pinch) pinch = { d: d, z: p.z }; p.z = Math.max(1, Math.min(4, pinch.z * d / pinch.d)); }
      else if (last) { var r = $('psCv').getBoundingClientRect(); p.x += (e.clientX - last[0]) / r.width; p.y += (e.clientY - last[1]) / r.height; last = [e.clientX, e.clientY]; }
      edPaint();
    });
    function up(e) { delete pts[e.pointerId]; if (!Object.keys(pts).length) { last = null; pinch = null; } }
    stage.addEventListener('pointerup', up); stage.addEventListener('pointercancel', up);
    stage.addEventListener('wheel', function (e) { var p = edP(); if (!p) return; e.preventDefault(); p.z = Math.max(1, Math.min(4, p.z * (e.deltaY < 0 ? 1.06 : 0.94))); edPaint(); }, { passive: false });
  })();

  /* ---------- output ---------- */
  function msg(t) { $('psMsg').hidden = !t; $('psMsg').textContent = t || ''; }
  async function sheets() {
    var R = plan(), G = R.G, k = DPI / 25.4, wpx = px(st.size[0]), hpx = px(st.size[1]);
    var photos = st.people.map(function (pe) { return pe.img ? compose(pe, wpx, hpx) : null; });
    return R.sheets.map(function (cells) { var cv = H.canvas(G.pw * k, G.ph * k); drawSheet(cv.getContext('2d'), k, G, cells, photos); return { cv: cv, w: G.pw, h: G.ph }; });
  }
  function base() { var pe = st.people[0]; return 'passport-photos' + (pe && pe.nm.trim() ? '-' + pe.nm.trim().replace(/[^\wऀ-ॿ]+/g, '-').toLowerCase() : ''); }
  async function run(kind) {
    if (st.busy) return;
    st.busy = true; update(); msg(T('Making the sheets…', 'शीट बन रही हैं…'));
    await new Promise(function (r) { setTimeout(r, 30); });
    try {
      var list = await sheets(), name = base();
      if (kind === 'pdf' || kind === 'print') {
        var pages = [];
        for (var i = 0; i < list.length; i++) pages.push({ w: list[i].w, h: list[i].h, items: [{ blob: await H.encode(list[i].cv, 'image/jpeg', 0.95), px: [list[i].cv.width, list[i].cv.height], x: 0, y: 0, w: list[i].w, h: list[i].h }] });
        if (kind === 'pdf') H.save(await H.pdfPages(pages), name + '.pdf'); else H.printPages(pages);
      } else {
        var type = kind === 'png' ? 'image/png' : 'image/jpeg', ext = '.' + kind, files = [];
        for (var j = 0; j < list.length; j++) files.push({ name: name + (list.length > 1 ? '-sheet-' + (j + 1) : '') + ext, blob: await H.encode(list[j].cv, type, 0.95) });
        if (files.length === 1) H.save(files[0].blob, files[0].name); else H.save(await H.zip(files), name + '-' + kind + '.zip');
      }
      msg(T('Done: ', 'हो गया: ') + list.length + (list.length === 1 ? T(' sheet.', ' शीट।') : T(' sheets.', ' शीट।')) + ' ' + T('Print at 100% (Actual size).', '100% (Actual size) पर प्रिंट करें।'));
    } catch (e) {
      if (window.console) console.error('passport sheet failed', e);
      msg(T('Something went wrong. Please try again.', 'कुछ गड़बड़ हुई। कृपया फिर से करें।'));
    }
    st.busy = false; update();
  }
  async function single(kind) {
    var pe = st.people[+$('psWho').value]; if (!pe) return;
    var cv = compose(pe, px(st.size[0]), px(st.size[1])), name = 'photo-' + (pe.nm.trim() ? pe.nm.trim().replace(/[^\wऀ-ॿ]+/g, '-').toLowerCase() : (+$('psWho').value + 1));
    if (kind === 'png') { H.save(await H.encode(cv, 'image/png'), name + '.png'); return; }
    var kb = +$('psKb').value, r = await H.toTarget(cv, 'image/jpeg', kb > 0 ? kb * 1024 : 0, { shrink: true });
    H.save(r.blob, name + '.jpg');
    msg(T('Photo saved: ', 'फोटो सेव: ') + r.canvas.width + ' × ' + r.canvas.height + ' px, ' + H.size(r.blob.size) + (kb && !r.fits ? T(' (could not reach the KB limit)', ' (KB सीमा तक नहीं पहुँच सका)') : ''));
  }

  /* ---------- wiring ---------- */
  H.picker($('psDrop'), $('psFile'), function (fs) { addFiles(fs); });
  $('psAdd').addEventListener('click', function () { replaceAt = -1; $('psOne').click(); });
  $('psOne').addEventListener('change', function () { if (this.files.length) addFiles([this.files[0]], replaceAt >= 0 ? replaceAt : null); replaceAt = -1; this.value = ''; });
  document.querySelectorAll('[data-paper]').forEach(function (b) { b.addEventListener('click', function () { st.paper = b.dataset.paper; st.sheet = 0; document.querySelectorAll('[data-paper]').forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); }); update(); }); });
  $('psSize').addEventListener('change', function () { st.size = this.value.split('x').map(Number); st.sheet = 0; renderPeople(); update(); });
  document.querySelectorAll('[data-bd]').forEach(function (b) { b.addEventListener('click', function () { st.bd = +b.dataset.bd; document.querySelectorAll('[data-bd]').forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); }); renderPeople(); update(); }); });
  $('psBc').addEventListener('input', function () { st.bc = this.value; renderPeople(); later(); });
  $('psGap').addEventListener('input', function () { st.gap = +this.value; $('psGapV').textContent = st.gap; st.sheet = 0; update(); });
  $('psRow').addEventListener('change', function () { st.newRow = this.checked; st.sheet = 0; update(); });
  $('psCut').addEventListener('change', function () { st.cut = this.checked; update(); });
  var POS = { t: ['Top', 'ऊपर'], m: ['Middle', 'बीच में'], b: ['Bottom', 'नीचे'], l: ['left', 'बाएँ'], c: ['centre', 'बीच'], r: ['right', 'दाएँ'] };
  function posLabel() {
    var v = POS[st.pos.charAt(0)], hz = POS[st.pos.charAt(1)];
    if (st.pos === 'mc') return T('Centre of the paper', 'पेपर के बिल्कुल बीच में');
    return T(v[0] + ' ' + hz[0], v[1] + ' ' + hz[1]);
  }
  document.querySelectorAll('[data-pos]').forEach(function (b) {
    b.addEventListener('click', function () {
      st.pos = b.dataset.pos;
      document.querySelectorAll('[data-pos]').forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); });
      $('psPosLbl').textContent = posLabel(); update();
    });
  });
  $('psEdge').addEventListener('input', function () { st.edge = +this.value; $('psEdgeV').textContent = st.edge; st.sheet = 0; update(); });
  $('psPrev').addEventListener('click', function () { st.sheet--; update(); });
  $('psNext').addEventListener('click', function () { st.sheet++; update(); });
  document.querySelectorAll('.ps-steps [data-go]').forEach(function (b) { b.addEventListener('click', function () { go(+b.dataset.go); }); });
  $('psFwd').addEventListener('click', function () { go(st.at + 1); });
  $('psBack').addEventListener('click', function () { go(st.at - 1); });
  document.querySelectorAll('[data-out]').forEach(function (b) { b.addEventListener('click', function () { run(b.dataset.out); }); });
  document.querySelectorAll('[data-single]').forEach(function (b) { b.addEventListener('click', function () { single(b.dataset.single); }); });
  // editor
  $('psEdX').addEventListener('click', closeEd); $('psEdDone').addEventListener('click', closeEd);
  $('psEd').addEventListener('close', function () { if (st.ed >= 0) { st.ed = -1; renderPeople(); update(); } });
  $('psZ').addEventListener('input', function () { var p = edP(); if (p) { p.z = +this.value; edPaint(); } });
  document.querySelectorAll('[data-zoom]').forEach(function (b) { b.addEventListener('click', function () { var p = edP(); if (p) { p.z = Math.max(1, Math.min(4, Math.round((p.z + +b.dataset.zoom) * 100) / 100)); edPaint(); } }); });
  document.querySelectorAll('[data-rot]').forEach(function (b) { b.addEventListener('click', function () { var p = edP(); if (p) { p.rot = (p.rot + +b.dataset.rot) % 360; edPaint(); } }); });
  $('psFlip').addEventListener('click', function () { var p = edP(); if (p) { p.flip = !p.flip; edPaint(); } });
  $('psAng').addEventListener('input', function () { var p = edP(); if (p) { p.ang = +this.value; edPaint(); } });
  document.querySelectorAll('[data-adj]').forEach(function (i) { i.addEventListener('input', function () { var p = edP(); if (p) { p[i.dataset.adj] = +i.value; edPaint(); } }); });
  document.querySelectorAll('[data-etab]').forEach(function (b) {
    b.addEventListener('click', function () {
      st.etab = b.dataset.etab;
      document.querySelectorAll('[data-etab]').forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); });
      document.querySelectorAll('[data-epane]').forEach(function (p) { p.hidden = p.dataset.epane !== st.etab; });
    });
  });
  $('psEdReset').addEventListener('click', function () { var pe = st.people[st.ed]; if (pe) { pe.p = freshP(); edPaint(); } });
  window.addEventListener('helper:lang', function () { $('psPosLbl').textContent = posLabel(); renderPeople(); update(); steps(); });
  update();

  window.HelperPassSheet = { st: st, plan: plan, grid: grid };   // used by the QA script
})();

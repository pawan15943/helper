/* Helper — Passport Size Photo Maker (35 × 45 mm, 413 × 531 px at 300 dpi).
   Single person: 5-step wizard → 8 / 16 / 32 photos on A4 landscape, or 8 (top half) / 16 on A4 portrait.
   Multi person: 2 or 4 people, 32 photos on one A4.
   Maths follows the old page; fixes: fine-rotate covers the corners, default sheet is top-left at full 35 × 45 mm,
   multi "Adjust" moves the printed photo exactly as the preview shows, empty slots are left blank. */
(function () {
  'use strict';
  var H = window.HelperImg, T = H.T, $ = function (id) { return document.getElementById(id); };
  var PW = 413, PH = 531, A4W = 297, A4H = 210, MAX_BYTES = 30 * 1048576;

  /* ---------- shared drawing ---------- */
  function ddmmyyyy(d) { return d ? d.split('-').reverse().join('-') : ''; }

  /* photo inside a W×H frame: cover-fit, then the user's zoom / move / rotate / flip and light filters.
     Offsets x, y are in 413 × 531 output pixels. */
  // FH = frame height (not "H": that name is the HelperImg library in this file)
  function drawPhoto(ctx, im, W, FH, p, withSat) {
    var d = H.dims(im), ang = (p.rot + (p.ang || 0)) * Math.PI / 180;
    var sw = p.rot % 180 !== 0, iw = sw ? d.h : d.w, ih = sw ? d.w : d.h;
    var k = Math.max(W / iw, FH / ih);
    if (p.ang) { // the frame must stay covered after a small tilt too
      var a = Math.abs(p.ang) * Math.PI / 180, c = Math.cos(a), s = Math.sin(a);
      k = Math.max((W * c + FH * s) / iw, (W * s + FH * c) / ih);
    }
    k *= p.z;
    var filt = 'brightness(' + p.bri + '%) contrast(' + p.con + '%)' + (withSat ? ' saturate(' + p.sat + '%)' : '');
    var tgt = ctx, tmp = null;
    if (!H.filterOk) { tmp = H.canvas(ctx.canvas.width, ctx.canvas.height); tgt = tmp.getContext('2d'); tgt.setTransform(ctx.getTransform()); }
    tgt.save();
    if (H.filterOk) tgt.filter = filt;
    tgt.translate(W / 2 + p.x * (W / PW), FH / 2 + p.y * (FH / PH));
    tgt.rotate(ang); tgt.scale(p.flip ? -k : k, k);
    tgt.imageSmoothingQuality = 'high';
    tgt.drawImage(im, -d.w / 2, -d.h / 2);
    tgt.restore();
    if (tmp) { H.manualFilter(tmp, p.bri, p.con, withSat ? p.sat : 100); ctx.save(); ctx.setTransform(1, 0, 0, 1, 0, 0); ctx.drawImage(tmp, 0, 0); ctx.restore(); }
  }

  /* name + DOB band at the bottom (single: as typed, alpha .88; multi: upper case, alpha .92) */
  function band(ctx, W, Hh, rows, alpha) {
    rows = rows.filter(Boolean); if (!rows.length) return;
    var rh = Math.round(Hh * 0.085), n = rows.length, bh = n * rh + Math.round(rh * 0.3);
    ctx.fillStyle = 'rgba(255,255,255,' + alpha + ')'; ctx.fillRect(0, Hh - bh, W, bh);
    ctx.fillStyle = '#000'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
    rows.forEach(function (t, j) {
      var fs = Math.round(rh * 0.68), w8 = j === 0 ? '700 ' : '400 ';
      do { ctx.font = w8 + fs + 'px -apple-system, "Segoe UI", Roboto, Arial, sans-serif'; } while (ctx.measureText(t).width > W - 16 && --fs > 8);
      ctx.fillText(t, W / 2, Hh - n * rh - Math.round(rh * 0.15) + j * rh + rh / 2 + Math.round(rh * 0.3) / 2);
    });
  }

  function loadFile(f) {
    if (!/^image\//.test(f.type) && !H.okType(f)) { H.toast(T('That file is not an image. Please choose a JPG, PNG or WebP file.', 'यह फ़ाइल इमेज नहीं है। कृपया JPG, PNG या WebP फ़ाइल चुनें।')); return Promise.reject(); }
    if (f.size > MAX_BYTES) { H.toast(T('This image is too large (over 30 MB). Please choose a smaller one.', 'यह इमेज बहुत बड़ी है (30 MB से ऊपर)। कृपया छोटी इमेज चुनें।')); return Promise.reject(); }
    return H.load(f).catch(function () { H.toast(T('This image could not be opened. It may be damaged. Try another file.', 'यह इमेज खुल नहीं पाई। फ़ाइल ख़राब हो सकती है। दूसरी फ़ाइल आज़माएँ।')); throw new Error('x'); });
  }

  /* drag to move (output px), pinch / wheel to zoom */
  function bindDrag(stage, cv, get, onChange) {
    var pts = {}, last = null, pinch = null;
    stage.addEventListener('pointerdown', function (e) { if (!get()) return; stage.setPointerCapture(e.pointerId); pts[e.pointerId] = [e.clientX, e.clientY]; last = [e.clientX, e.clientY]; pinch = null; });
    stage.addEventListener('pointermove', function (e) {
      var p = get(); if (!p || !pts[e.pointerId]) return;
      pts[e.pointerId] = [e.clientX, e.clientY];
      var ids = Object.keys(pts);
      if (ids.length >= 2) {
        var a = pts[ids[0]], b = pts[ids[1]], d = Math.hypot(a[0] - b[0], a[1] - b[1]);
        if (!pinch) pinch = { d: d, z: p.z };
        p.z = Math.max(1, Math.min(4, pinch.z * d / pinch.d));
      } else if (last) {
        var r = cv.getBoundingClientRect();
        p.x += (e.clientX - last[0]) * PW / r.width; p.y += (e.clientY - last[1]) * PH / r.height;
        last = [e.clientX, e.clientY];
      }
      onChange();
    });
    function up(e) { delete pts[e.pointerId]; if (!Object.keys(pts).length) { last = null; pinch = null; } }
    stage.addEventListener('pointerup', up); stage.addEventListener('pointercancel', up);
    stage.addEventListener('wheel', function (e) { var p = get(); if (!p) return; e.preventDefault(); p.z = Math.max(1, Math.min(4, p.z * (e.deltaY < 0 ? 1.06 : 0.94))); onChange(); }, { passive: false });
  }

  async function output(kind, cv, name, w, h) {
    w = w || A4W; h = h || A4H;
    if (kind === 'print') return H.printCanvas(cv, w, h);
    if (kind === 'pdf') return H.save(await H.pdfFromCanvas(cv, w, h), name + '.pdf');
    H.save(await H.encode(cv, 'image/jpeg', 0.95), name + '.jpg');
  }

  function press(sel, attr, val) { document.querySelectorAll(sel).forEach(function (b) { b.setAttribute('aria-pressed', String(b.getAttribute(attr) === String(val))); }); }

  /* ================= single person ================= */
  var S = { step: 1, img: null, name: '', p: null, nm: '', dob: '', bd: 3, bc: '#222222', ok: false, count: 8, orient: 'land', align: 'tl', gap: 1.4, tab: 'pos' };
  function freshP() { return { z: 1, x: 0, y: 0, rot: 0, ang: 0, flip: false, bri: 100, con: 100, sat: 100 }; }
  S.p = freshP();

  function compose() {
    var cv = H.canvas(PW, PH), c = cv.getContext('2d');
    c.fillStyle = '#fff'; c.fillRect(0, 0, PW, PH);
    if (S.img) drawPhoto(c, S.img, PW, PH, S.p, true);
    band(c, PW, PH, [S.nm.trim(), S.dob ? 'DOB: ' + ddmmyyyy(S.dob) : ''], 0.88);
    if (S.bd) { c.lineWidth = S.bd; c.strokeStyle = S.bc; c.strokeRect(S.bd / 2, S.bd / 2, PW - S.bd, PH - S.bd); }
    return cv;
  }
  function paintTo(id) { var t = $(id), c = t.getContext('2d'); c.clearRect(0, 0, t.width, t.height); c.drawImage(compose(), 0, 0, t.width, t.height); }

  /* sheet layout in mm (old calculateA4Layout for an 8 × 4 grid, 3 mm margin, 0.3 mm cut border) */
  function pageW() { return S.orient === 'port' ? A4H : A4W; }
  function pageH() { return S.orient === 'port' ? A4W : A4H; }
  function layout() {
    if (S.orient === 'port') return layoutPort();
    var pw0 = PW / 300 * 25.4, ph0 = PH / 300 * 25.4, g = S.gap, mar = 3, n = S.count;
    var sc = Math.min(1, Math.min((A4W - 2 * mar - 7 * g - 0.6) / (8 * pw0), (A4H - 2 * mar - 3 * g - 0.6) / (4 * ph0)));
    var cw = pw0 * sc, ch = ph0 * sc, c = n <= 8 ? Math.ceil(n / 2) : 8, r = n <= 8 ? 2 : Math.ceil(n / 8);
    var x0 = S.align === 'tl' ? mar : (A4W - (c * cw + (c - 1) * g)) / 2, y0 = S.align === 'tl' ? mar : (A4H - (r * ch + (r - 1) * g)) / 2;
    var cells = []; for (var i = 0; i < n; i++) cells.push({ x: x0 + (i % c) * (cw + g), y: y0 + Math.floor(i / c) * (ch + g) });
    return { n: n, c: c, r: r, cw: cw, ch: ch, sc: sc, cells: cells, util: n * cw * ch / (A4W * A4H) * 100 };
  }
  /* portrait A4 (210 × 297): 8 = 4 × 2 inside the top half (148.5 mm), 16 = 4 × 4; photos stay full size */
  function layoutPort() {
    var pw0 = PW / 300 * 25.4, ph0 = PH / 300 * 25.4, g = S.gap, mar = 3, n = S.count, W = A4H, Hp = A4W;
    var c = 4, r = Math.ceil(n / 4), areaH = n <= 8 ? Hp / 2 : Hp;
    var sc = Math.min(1, (W - 2 * mar - (c - 1) * g - 0.6) / (c * pw0), (areaH - 2 * mar - (r - 1) * g - 0.6) / (r * ph0));
    var cw = pw0 * sc, ch = ph0 * sc;
    var x0 = S.align === 'tl' ? mar : (W - (c * cw + (c - 1) * g)) / 2, y0 = S.align === 'tl' ? mar : (areaH - (r * ch + (r - 1) * g)) / 2;
    var cells = []; for (var i = 0; i < n; i++) cells.push({ x: x0 + (i % c) * (cw + g), y: y0 + Math.floor(i / c) * (ch + g) });
    return { n: n, c: c, r: r, cw: cw, ch: ch, sc: sc, cells: cells, util: n * cw * ch / (W * Hp) * 100 };
  }
  function sheet(dpi) {
    var k = dpi / 25.4, cv = H.canvas(pageW() * k, pageH() * k), c = cv.getContext('2d'), L = layout(), P = compose();
    c.fillStyle = '#fff'; c.fillRect(0, 0, cv.width, cv.height); c.imageSmoothingQuality = 'high';
    c.strokeStyle = '#444'; c.lineWidth = Math.max(1, 0.3 * k);
    L.cells.forEach(function (q) {
      c.drawImage(P, q.x * k, q.y * k, L.cw * k, L.ch * k);
      c.strokeRect((q.x - 0.15) * k, (q.y - 0.15) * k, (L.cw + 0.3) * k, (L.ch + 0.3) * k);
    });
    return cv;
  }

  function goS(n) {
    if (n >= 2 && !S.img) return H.toast(T('Choose a photo first.', 'पहले फोटो चुनें।'));
    if (n === 5 && !S.ok) return H.toast(T('Please tick the box to confirm.', 'पुष्टि के लिए कृपया बॉक्स पर निशान लगाएँ।'));
    S.step = n; renderS();
    window.scrollTo({ top: $('ppApp').offsetTop - 70, behavior: 'smooth' });
  }

  function summary() {
    var rows = [
      [T('Photo size', 'फोटो साइज़'), '413 × 531 px (35 × 45 mm)'],
      [T('Name', 'नाम'), S.nm.trim() || '—'],
      [T('Date of birth', 'जन्मतिथि'), ddmmyyyy(S.dob) || '—'],
      [T('Border', 'बॉर्डर'), S.bd ? S.bd + ' px' : T('None', 'कोई नहीं')],
      [T('Brightness / contrast / colour', 'ब्राइटनेस / कंट्रास्ट / रंग'), S.p.bri + '% / ' + S.p.con + '% / ' + S.p.sat + '%']
    ];
    var box = $('ppSummary'); box.innerHTML = '';
    rows.forEach(function (r) { var d = document.createElement('div'); d.className = 'pp-row'; var a = document.createElement('span'), b = document.createElement('span'); a.textContent = r[0]; b.textContent = r[1]; d.appendChild(a); d.appendChild(b); box.appendChild(d); });
  }

  function sheetInfo() {
    var L = layout(), port = S.orient === 'port';
    return T(L.n + ' photos · ' + L.c + ' × ' + L.r + (port ? ' · A4 portrait' : ' · A4 landscape') + ' · each ' + L.cw.toFixed(1) + ' × ' + L.ch.toFixed(1) + ' mm' + (L.sc < 0.999 ? ' (' + Math.round(L.sc * 100) + '% of full size — lower the gap for full size)' : '') + ' · gap ' + S.gap + ' mm · ' + Math.round(L.util) + '% of page used',
      L.n + ' फोटो · ' + L.c + ' × ' + L.r + (port ? ' · A4 खड़ा' : ' · A4 लेटा') + ' · हर एक ' + L.cw.toFixed(1) + ' × ' + L.ch.toFixed(1) + ' mm' + (L.sc < 0.999 ? ' (पूरे साइज़ का ' + Math.round(L.sc * 100) + '% — पूरे साइज़ के लिए जगह कम करें)' : '') + ' · जगह ' + S.gap + ' mm · पेज का ' + Math.round(L.util) + '% इस्तेमाल');
  }

  function renderS() {
    document.querySelectorAll('#ppSingle [data-pane]').forEach(function (p) { p.hidden = +p.getAttribute('data-pane') !== S.step; });
    document.querySelectorAll('#ppSingle .nt-steps [data-step]').forEach(function (s) {
      var n = +s.getAttribute('data-step');
      if (n === S.step) s.setAttribute('aria-current', 'step'); else s.removeAttribute('aria-current');
      s.classList.toggle('done', n < S.step); s.style.cursor = n < S.step ? 'pointer' : 'default';
      s.setAttribute('tabindex', n < S.step ? '0' : '-1');
    });
    var c = $('ppContinue'); c.hidden = !S.img; c.querySelector('span').textContent = T('Continue with ', 'इसी के साथ आगे: ') + S.name;
    if (S.step === 2) {
      paintTo('ppEdit');
      $('ppZ').value = S.p.z; $('ppZV').textContent = Math.round(S.p.z * 100) + '%';
      $('ppAng').value = S.p.ang; $('ppAngV').textContent = S.p.ang + '°';
      ['bri', 'con', 'sat'].forEach(function (k) { $('pp_' + k).value = S.p[k]; $('pp_' + k + 'V').textContent = S.p[k] + '%'; });
      press('[data-tab]', 'data-tab', S.tab);
      document.querySelectorAll('[data-tabpane]').forEach(function (p) { p.hidden = p.getAttribute('data-tabpane') !== S.tab; });
      press('[data-bd]', 'data-bd', S.bd);
    }
    if (S.step === 3) paintTo('ppName');
    if (S.step === 4) { paintTo('ppFinal'); summary(); $('ppOk').checked = S.ok; }
    if (S.step === 5) {
      press('[data-orient]', 'data-orient', S.orient);
      document.querySelectorAll('[data-for]').forEach(function (b) { b.hidden = b.getAttribute('data-for') !== S.orient; });
      press('[data-for="' + S.orient + '"][data-count]', 'data-count', S.count); press('[data-align]', 'data-align', S.align);
      $('ppGap').value = S.gap; $('ppGapV').textContent = S.gap + ' mm';
      var pv = $('ppSheet'), c2 = pv.getContext('2d'), sh = sheet(60);
      pv.width = sh.width; pv.height = sh.height; c2.drawImage(sh, 0, 0); pv.classList.toggle('port', S.orient === 'port');
      $('ppSheetInfo').textContent = sheetInfo();
    }
  }

  function initSingle() {
    function take(fs) {
      var f = fs[0]; if (!f) return;
      loadFile(f).then(function (im) {
        if (S.img && S.img.close) S.img.close();
        S.img = im; S.name = f.name; var keep = { bri: S.p.bri, con: S.p.con, sat: S.p.sat };
        S.p = freshP(); S.p.bri = keep.bri; S.p.con = keep.con; S.p.sat = keep.sat; S.ok = false;
        goS(2);
      }, function () {}); // only a failed load is quiet (it already showed a message); drawing errors still reach the console
    }
    H.picker($('ppDrop'), $('ppFile'), take);
    $('ppCamBtn').addEventListener('click', function () { $('ppCam').click(); });
    $('ppCam').addEventListener('change', function () { if (this.files.length) take([this.files[0]]); this.value = ''; });
    $('ppContinue').addEventListener('click', function () { goS(2); });
    document.querySelectorAll('#ppSingle [data-go]').forEach(function (b) { b.addEventListener('click', function () { goS(+b.getAttribute('data-go')); }); });
    document.querySelectorAll('#ppSingle .nt-steps [data-step]').forEach(function (s) {
      function back() { var n = +s.getAttribute('data-step'); if (n < S.step) goS(n); }
      s.addEventListener('click', back); s.addEventListener('keydown', function (e) { if (e.key === 'Enter') back(); });
    });
    var edit = function () { S.ok = false; paintTo('ppEdit'); $('ppZ').value = S.p.z; $('ppZV').textContent = Math.round(S.p.z * 100) + '%'; };
    bindDrag($('ppStage'), $('ppEdit'), function () { return S.img && S.p; }, edit);
    $('ppZ').addEventListener('input', function () { S.p.z = +this.value; edit(); });
    document.querySelectorAll('[data-zoom]').forEach(function (b) { b.addEventListener('click', function () { S.p.z = Math.max(1, Math.min(4, Math.round((S.p.z + +b.getAttribute('data-zoom')) * 100) / 100)); edit(); }); });
    document.querySelectorAll('[data-rot]').forEach(function (b) { b.addEventListener('click', function () { S.p.rot = (S.p.rot + +b.getAttribute('data-rot')) % 360; edit(); }); });
    $('ppFlip').addEventListener('click', function () { S.p.flip = !S.p.flip; edit(); });
    $('ppAng').addEventListener('input', function () { S.p.ang = +this.value; $('ppAngV').textContent = S.p.ang + '°'; edit(); });
    document.querySelectorAll('[data-adj]').forEach(function (i) { i.addEventListener('input', function () { var k = i.getAttribute('data-adj'); S.p[k] = +i.value; $('pp_' + k + 'V').textContent = S.p[k] + '%'; edit(); }); });
    document.querySelectorAll('[data-tab]').forEach(function (b) { b.addEventListener('click', function () { S.tab = b.getAttribute('data-tab'); renderS(); }); });
    document.querySelectorAll('[data-bd]').forEach(function (b) { b.addEventListener('click', function () { S.bd = +b.getAttribute('data-bd'); press('[data-bd]', 'data-bd', S.bd); edit(); }); });
    $('ppBc').addEventListener('input', function () { S.bc = this.value; edit(); });
    $('ppReset').addEventListener('click', function () { S.p = freshP(); S.bd = 3; S.bc = '#222222'; $('ppBc').value = S.bc; renderS(); });
    $('ppNm').addEventListener('input', function () { S.nm = this.value; S.ok = false; paintTo('ppName'); });
    $('ppDob').addEventListener('input', function () { S.dob = this.value; S.ok = false; paintTo('ppName'); });
    $('ppSkip').addEventListener('click', function () { S.nm = ''; S.dob = ''; $('ppNm').value = ''; $('ppDob').value = ''; goS(4); });
    $('ppOk').addEventListener('change', function () { S.ok = this.checked; });
    $('ppConfirm').addEventListener('click', function () { goS(5); });
    document.querySelectorAll('[data-orient]').forEach(function (b) { b.addEventListener('click', function () { S.orient = b.getAttribute('data-orient'); if (S.orient === 'port' && S.count > 16) S.count = 16; renderS(); }); });
    document.querySelectorAll('[data-count]').forEach(function (b) { b.addEventListener('click', function () { S.count = +b.getAttribute('data-count'); renderS(); }); });
    document.querySelectorAll('[data-align]').forEach(function (b) { b.addEventListener('click', function () { S.align = b.getAttribute('data-align'); renderS(); }); });
    $('ppGap').addEventListener('input', function () { S.gap = Math.round(+this.value * 10) / 10; renderS(); });
    document.querySelectorAll('[data-out]').forEach(function (b) { b.addEventListener('click', function () { output(b.getAttribute('data-out'), sheet(300), 'passport-sheet-' + S.count + (S.orient === 'port' ? '-portrait' : ''), pageW(), pageH()); }); });
    $('ppOne').addEventListener('click', async function () { H.save(await H.encode(compose(), 'image/jpeg', 0.95), 'single-photo.jpg'); });
    H.encode(H.canvas(2, 2), 'image/jpeg', 0.9).then(function (b) { $('ppShare').hidden = !(b && H.canShare(b, 'single-photo.jpg')); });
    $('ppShare').addEventListener('click', async function () { H.share(await H.encode(compose(), 'image/jpeg', 0.95), 'single-photo.jpg'); });
    $('ppAgain').addEventListener('click', function () {
      if (S.img && S.img.close) S.img.close();
      S.img = null; S.name = ''; S.nm = ''; S.dob = ''; S.ok = false; S.p = freshP(); $('ppNm').value = ''; $('ppDob').value = ''; goS(1);
    });
  }

  /* ================= multi person ================= */
  var M = { n: 4, lay4: 'quad', lay2: 'topbot', cut: true, div: true, gap: 1.2, people: [], adj: -1 };
  function person() { return { img: null, file: '', nm: '', dob: '', p: freshP() }; }
  for (var i = 0; i < 4; i++) M.people.push(person());

  function mPhoto(i, W, Hh) {
    var cv = H.canvas(W, Hh), c = cv.getContext('2d'), P = M.people[i];
    c.fillStyle = '#fff'; c.fillRect(0, 0, W, Hh);
    if (!P.img) return cv;
    drawPhoto(c, P.img, W, Hh, P.p, false);
    band(c, W, Hh, [P.nm.trim().toUpperCase(), P.dob ? 'DOB: ' + ddmmyyyy(P.dob) : ''], 0.92);
    if (M.cut) { var lw = Math.max(1, Math.round(W * 0.005)); c.lineWidth = lw; c.strokeStyle = '#222222'; c.strokeRect(lw / 2, lw / 2, W - lw, Hh - lw); }
    return cv;
  }
  function owner(r, c) {
    return M.n === 2 ? (M.lay2 === 'col' ? (c < 4 ? 0 : 1) : (r < 2 ? 0 : 1)) : (M.lay4 === 'row' ? r : (r < 2 ? 0 : 2) + (c < 4 ? 0 : 1));
  }
  function mSheet(dpi) {
    var k = dpi / 25.4, cv = H.canvas(A4W * k, A4H * k), c = cv.getContext('2d'), g = M.gap;
    var ml = Math.max(0.5, (A4W - 280 - 7 * g) / 2), mt = Math.max(2, (A4H - 180 - 3 * g) / 2), pw = Math.round(35 * k), ph = Math.round(45 * k), cache = {};
    c.fillStyle = '#fff'; c.fillRect(0, 0, cv.width, cv.height); c.imageSmoothingQuality = 'high';
    for (var r = 0; r < 4; r++) for (var col = 0; col < 8; col++) {
      var who = owner(r, col); if (!M.people[who].img) continue;
      var tile = cache[who] || (cache[who] = mPhoto(who, pw, ph));
      c.drawImage(tile, Math.round((ml + col * (35 + g)) * k), Math.round((mt + r * (45 + g)) * k));
    }
    if (M.div) {
      c.save(); c.setLineDash([3 * k, 2 * k]); c.strokeStyle = '#94a3b8'; c.lineWidth = Math.max(1, 0.3 * k);
      var gridR = ml + 8 * 35 + 7 * g, gridB = mt + 4 * 45 + 3 * g;
      function vline(x) { c.beginPath(); c.moveTo(x * k, (mt - 5) * k); c.lineTo(x * k, (gridB + 5) * k); c.stroke(); }
      function hline(y) { c.beginPath(); c.moveTo((ml - 2) * k, y * k); c.lineTo((gridR + 2) * k, y * k); c.stroke(); }
      if (M.n === 4 && M.lay4 === 'quad') { vline(ml + 4 * 35 + 3.5 * g); hline(mt + 2 * 45 + 1.5 * g); }
      else if (M.n === 4) { for (var rr = 1; rr < 4; rr++) hline(mt + rr * 45 + (rr - 0.5) * g); }
      else if (M.lay2 === 'col') vline(ml + 4 * 35 + 3.5 * g);
      else hline(mt + 2 * 45 + 1.5 * g);
      c.restore();
    }
    return cv;
  }

  function renderM() {
    press('[data-mpn]', 'data-mpn', M.n); press('[data-lay4]', 'data-lay4', M.lay4); press('[data-lay2]', 'data-lay2', M.lay2);
    $('ppLay4').hidden = M.n !== 4; $('ppLay2').hidden = M.n !== 2;
    $('ppMg').value = M.gap; $('ppMgV').textContent = M.gap ? M.gap.toFixed(1) + ' mm' : '0 mm';
    var each = 32 / M.n;
    $('ppPeopleTitle').textContent = T('People photos (' + M.n + ' people · ' + each + ' photos each)', 'लोगों की फोटो (' + M.n + ' लोग · हर एक की ' + each + ' फोटो)');
    var box = $('ppPeople'); box.innerHTML = '';
    for (var i = 0; i < M.n; i++) box.appendChild(personCard(i, each));
    if (window.lucide) window.lucide.createIcons();
    var pv = $('ppMSheet'), sh = mSheet(65); pv.width = sh.width; pv.height = sh.height; pv.getContext('2d').drawImage(sh, 0, 0);
    var have = M.people.slice(0, M.n).filter(function (p) { return p.img; }).length;
    $('ppMInfo').textContent = T('A4 landscape · ' + M.n + ' people (' + each + ' photos each = 32) · 35×45 mm at 300 DPI · ' + have + ' of ' + M.n + ' photos added', 'A4 लेटा · ' + M.n + ' लोग (हर एक की ' + each + ' = 32) · 35×45 mm, 300 DPI · ' + M.n + ' में से ' + have + ' फोटो जोड़ी');
  }

  function personCard(i, each) {
    var P = M.people[i], el = document.createElement('div'); el.className = 'pp-person' + (P.img ? ' has' : '');
    var hd = document.createElement('div'); hd.className = 'hd';
    hd.innerHTML = '<span class="no">' + (i + 1) + '</span><span><b></b><small></small></span>';
    hd.querySelector('b').textContent = T('Person ', 'व्यक्ति ') + (i + 1) + (P.nm.trim() ? ' · ' + P.nm.trim().toUpperCase() : '');
    hd.querySelector('small').textContent = T(each + ' photos on the A4 sheet', 'A4 शीट पर ' + each + ' फोटो');
    el.appendChild(hd);
    var input = document.createElement('input'); input.type = 'file'; input.accept = 'image/*'; input.hidden = true; el.appendChild(input);
    function take(fs) { var f = fs[0]; if (!f) return; loadFile(f).then(function (im) { if (P.img && P.img.close) P.img.close(); P.img = im; P.file = f.name; P.p = freshP(); renderM(); }, function () {}); }
    input.addEventListener('change', function () { if (input.files.length) take([input.files[0]]); input.value = ''; });
    if (!P.img) {
      var dz = document.createElement('div'); dz.className = 'nt-drop'; dz.tabIndex = 0; dz.setAttribute('role', 'button');
      dz.innerHTML = '<b></b><small></small>';
      dz.querySelector('b').textContent = T('Add photo ', 'फोटो जोड़ें ') + (i + 1);
      dz.querySelector('small').textContent = T('Tap, or drop a JPG, PNG or WebP', 'टैप करें, या JPG, PNG, WebP छोड़ें');
      dz.addEventListener('click', function () { input.click(); });
      dz.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); } });
      dz.addEventListener('dragover', function (e) { e.preventDefault(); dz.classList.add('over'); });
      dz.addEventListener('dragleave', function () { dz.classList.remove('over'); });
      dz.addEventListener('drop', function (e) { e.preventDefault(); dz.classList.remove('over'); take(e.dataTransfer.files); });
      el.appendChild(dz);
    } else {
      var ph = document.createElement('div'); ph.className = 'ph';
      var th = mPhoto(i, 92, 118); th.style.width = '46px'; th.style.height = '58px'; ph.appendChild(th);
      var right = document.createElement('div'); right.style.minWidth = '0'; right.style.flex = '1';
      var fn = document.createElement('div'); fn.className = 'fn'; fn.textContent = P.file + ' · ' + (P.p.z > 1.001 ? T('Zoom ', 'ज़ूम ') + Math.round(P.p.z * 100) + '%' : T('Standard fit', 'सामान्य फिट')) + (P.p.rot ? ' · ' + P.p.rot + '°' : '');
      right.appendChild(fn);
      var acts = document.createElement('div'); acts.className = 'nt-actions'; acts.style.marginTop = '6px';
      acts.appendChild(btn('sliders-horizontal', T('Adjust', 'एडजस्ट'), function () { openAdj(i); }));
      acts.appendChild(btn('refresh-cw', T('Replace', 'बदलें'), function () { input.click(); }));
      acts.appendChild(btn('download', T('Download', 'डाउनलोड'), async function () { H.save(await H.encode(mPhoto(i, PW, PH), 'image/jpeg', 0.95), ((P.nm || 'person-' + (i + 1)).trim().replace(/\s+/g, '_') || 'passport') + '.jpg'); }));
      acts.appendChild(btn('x', T('Remove', 'हटाएँ'), function () { if (P.img && P.img.close) P.img.close(); M.people[i] = person(); renderM(); }));
      right.appendChild(acts); ph.appendChild(right); el.appendChild(ph);
    }
    var f1 = document.createElement('div'); f1.className = 'nt-f'; f1.innerHTML = '<label></label><input type="text" maxlength="40" autocomplete="off">';
    f1.querySelector('label').textContent = T('Name (optional)', 'नाम (ज़रूरी नहीं)');
    var ni = f1.querySelector('input'); ni.value = P.nm; ni.placeholder = T('e.g. RAHUL KUMAR', 'जैसे RAHUL KUMAR'); ni.id = 'ppmn' + i; f1.querySelector('label').htmlFor = ni.id;
    ni.addEventListener('input', function () { P.nm = ni.value; hd.querySelector('b').textContent = T('Person ', 'व्यक्ति ') + (i + 1) + (P.nm.trim() ? ' · ' + P.nm.trim().toUpperCase() : ''); redrawSheet(); });
    var f2 = document.createElement('div'); f2.className = 'nt-f'; f2.style.marginBottom = '0'; f2.innerHTML = '<label></label><input type="date">';
    f2.querySelector('label').textContent = T('Date / DOB (optional)', 'तारीख़ / जन्मतिथि (ज़रूरी नहीं)');
    var di = f2.querySelector('input'); di.value = P.dob; di.id = 'ppmd' + i; f2.querySelector('label').htmlFor = di.id;
    di.addEventListener('input', function () { P.dob = di.value; redrawSheet(); });
    el.appendChild(f1); el.appendChild(f2);
    return el;
  }
  function btn(icon, label, fn) { var b = document.createElement('button'); b.type = 'button'; b.className = 'nt-btn ghost sm'; b.innerHTML = '<i data-lucide="' + icon + '"></i><span></span>'; b.querySelector('span').textContent = label; b.addEventListener('click', fn); return b; }
  var sheetTimer = 0;
  function redrawSheet() { clearTimeout(sheetTimer); sheetTimer = setTimeout(function () { var pv = $('ppMSheet'), sh = mSheet(65); pv.getContext('2d').drawImage(sh, 0, 0); }, 120); }

  /* adjust dialog: offsets are stored in 413 × 531 px, so preview and print move the same */
  function openAdj(i) {
    M.adj = i; var P = M.people[i].p;
    $('ppAdjT').textContent = T('Adjust photo of person ', 'व्यक्ति ' ) + (i + 1) + T('', ' की फोटो एडजस्ट करें');
    $('ppAdjB').value = P.bri; $('ppAdjC').value = P.con;
    paintAdj();
    var d = $('ppAdj'); if (d.showModal) d.showModal(); else d.setAttribute('open', '');
  }
  function paintAdj() {
    if (M.adj < 0) return;
    var P = M.people[M.adj].p, cv = $('ppAdjCv');
    cv.getContext('2d').drawImage(mPhoto(M.adj, cv.width, cv.height), 0, 0);
    $('ppAdjZ').value = P.z; $('ppAdjZV').textContent = Math.round(P.z * 100) + '%';
  }
  function closeAdj() { var d = $('ppAdj'); if (d.close) d.close(); else d.removeAttribute('open'); M.adj = -1; renderM(); }

  function initMulti() {
    document.querySelectorAll('[data-mpn]').forEach(function (b) { b.addEventListener('click', function () { M.n = +b.getAttribute('data-mpn'); renderM(); }); });
    document.querySelectorAll('[data-lay4]').forEach(function (b) { b.addEventListener('click', function () { M.lay4 = b.getAttribute('data-lay4'); renderM(); }); });
    document.querySelectorAll('[data-lay2]').forEach(function (b) { b.addEventListener('click', function () { M.lay2 = b.getAttribute('data-lay2'); renderM(); }); });
    $('ppCut').addEventListener('change', function () { M.cut = this.checked; renderM(); });
    $('ppDiv').addEventListener('change', function () { M.div = this.checked; renderM(); });
    $('ppMg').addEventListener('input', function () { M.gap = Math.round(+this.value * 10) / 10; renderM(); });
    document.querySelectorAll('[data-mout]').forEach(function (b) {
      b.addEventListener('click', function () {
        if (!M.people.slice(0, M.n).some(function (p) { return p.img; })) return H.toast(T('Add at least one photo first.', 'पहले कम से कम एक फोटो जोड़ें।'));
        output(b.getAttribute('data-mout'), mSheet(300), 'multi-person-' + M.n + 'people-A4');
      });
    });
    var adjP = function () { return M.adj >= 0 && M.people[M.adj].img ? M.people[M.adj].p : null; };
    bindDrag($('ppAdjStage'), $('ppAdjCv'), adjP, paintAdj);
    $('ppAdjZ').addEventListener('input', function () { var p = adjP(); if (p) { p.z = +this.value; paintAdj(); } });
    document.querySelectorAll('[data-arot]').forEach(function (b) { b.addEventListener('click', function () { var p = adjP(); if (p) { p.rot = (p.rot + +b.getAttribute('data-arot')) % 360; paintAdj(); } }); });
    $('ppAdjFlip').addEventListener('click', function () { var p = adjP(); if (p) { p.flip = !p.flip; paintAdj(); } });
    $('ppAdjB').addEventListener('input', function () { var p = adjP(); if (p) { p.bri = +this.value; paintAdj(); } });
    $('ppAdjC').addEventListener('input', function () { var p = adjP(); if (p) { p.con = +this.value; paintAdj(); } });
    $('ppAdjReset').addEventListener('click', function () { if (M.adj < 0) return; M.people[M.adj].p = freshP(); $('ppAdjB').value = 100; $('ppAdjC').value = 100; paintAdj(); });
    $('ppAdjDone').addEventListener('click', closeAdj);
    $('ppAdjX').addEventListener('click', closeAdj);
    $('ppAdj').addEventListener('close', function () { if (M.adj >= 0) { M.adj = -1; renderM(); } });
  }

  /* ================= mode ================= */
  function setMode(m) {
    press('[data-mode]', 'data-mode', m);
    $('ppSingle').hidden = m !== 'single'; $('ppMulti').hidden = m !== 'multi';
    if (m === 'multi') renderM(); else renderS();
  }

  function init() {
    if (!$('ppApp')) return;
    document.body.classList.add('has-dock');
    initSingle(); initMulti();
    document.querySelectorAll('[data-mode]').forEach(function (b) { b.addEventListener('click', function () { setMode(b.getAttribute('data-mode')); }); });
    var q = new URLSearchParams(location.search);
    setMode(q.get('mode') === 'multi' || q.get('tab') === 'multi' || location.hash === '#multi' ? 'multi' : 'single');
    window.addEventListener('helper:lang', function () { if (!$('ppMulti').hidden) renderM(); else renderS(); });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();

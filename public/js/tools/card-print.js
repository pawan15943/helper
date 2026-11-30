/* Helper — PDF Card Print. Open a card PDF (e-Aadhaar, Jan Aadhaar, Voter ID…) or a picture, draw a box around the
   card part, and print 1–4 parts per A4 sheet at real card size. Everything runs in the browser. */
(function () {
  'use strict';
  if (!document.getElementById('cpApp') || !window.HelperImg) return;

  var H = window.HelperImg, T = H.T, $ = function (id) { return document.getElementById(id); };
  var LIB = 'https://unpkg.com/pdfjs-dist@3.11.174/build/', DPI = 300;
  var PW = 210, PH = 297, M = 10, G = 6;
  var st = { docs: [], doc: -1, page: 1, pt: null, sel: null, items: [], per: 4, size: 'id', exact: false, pos: 'tl', cut: true, fill: false, sheet: 0, busy: false };

  /* ---------- opening files ---------- */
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
    $('cpPass').hidden = false; $('cpPassErr').hidden = !wrong;
    $('cpPassTitle').textContent = T('This PDF has a password: ', 'इस PDF पर पासवर्ड है: ') + name;
    $('cpPassIn').value = ''; $('cpPassIn').focus();
    return new Promise(function (res) { passWait = res; });
  }
  function sendPassword() { if (!passWait) return; var r = passWait; passWait = null; $('cpPass').hidden = true; r($('cpPassIn').value.trim()); }

  async function openPdf(file) {
    var lib = await pdfjs(), bytes = new Uint8Array(await file.arrayBuffer()), pass, wrong = false;
    for (;;) {
      try { return await lib.getDocument({ data: bytes.slice(), password: pass, isEvalSupported: false }).promise; }
      catch (e) {
        if (!e || e.name !== 'PasswordException') throw e;
        wrong = pass !== undefined; pass = await askPassword(file.name, wrong);
      }
    }
  }

  async function addFiles(files) {
    if (st.busy) return;
    setBusy(true, T('Opening…', 'खुल रहा है…'));
    var first = st.docs.length;
    for (var i = 0; i < files.length; i++) {
      var f = files[i], isPdf = /pdf$/i.test(f.type) || /\.pdf$/i.test(f.name);
      try {
        if (isPdf) {
          var pdf = await openPdf(f);
          st.docs.push({ name: f.name, kind: 'pdf', pdf: pdf, pages: pdf.numPages });
        } else if (H.okType(f)) {
          var im = await H.load(f), d = H.dims(im), k = Math.min(1, 3000 / Math.max(d.w, d.h)), c = H.canvas(d.w * k, d.h * k);
          c.getContext('2d').drawImage(im, 0, 0, c.width, c.height);
          st.docs.push({ name: f.name, kind: 'img', img: c, pages: 1 });
        } else H.toast(T(f.name + ' is not a PDF or picture.', f.name + ' PDF या तस्वीर नहीं है।'));
      } catch (e) {
        if (window.console) console.error('card print open failed', e);
        H.toast(T('Could not open ' + f.name + '. Check your internet (the PDF reader loads once) or try another file.', f.name + ' नहीं खुल सकी। इंटरनेट जाँचें (PDF रीडर एक बार लोड होता है) या दूसरी फ़ाइल आज़माएँ।'));
      }
    }
    setBusy(false);
    if (st.docs.length > first) { st.doc = first; st.page = 1; fillDocs(); await showPage(); }
    ui();
  }

  /* ---------- page view ---------- */
  function fillDocs() {
    $('cpDoc').innerHTML = '';
    st.docs.forEach(function (d, i) { var o = document.createElement('option'); o.value = i; o.textContent = (i + 1) + '. ' + d.name; $('cpDoc').appendChild(o); });
    $('cpDoc').value = st.doc; $('cpDoc').hidden = st.docs.length < 2;
  }
  async function showPage() {
    var d = st.docs[st.doc], c = $('cpCanvas'); if (!d) return;
    st.sel = null; drawSel();
    setBusy(true, T('Opening…', 'खुल रहा है…'));
    try {
      if (d.kind === 'pdf') {
        var pg = await d.pdf.getPage(st.page), v1 = pg.getViewport({ scale: 1 }), s = Math.min(3, 1400 / v1.width), v = pg.getViewport({ scale: s });
        c.width = Math.round(v.width); c.height = Math.round(v.height);
        var x = c.getContext('2d'); x.fillStyle = '#fff'; x.fillRect(0, 0, c.width, c.height);
        await pg.render({ canvasContext: x, viewport: v }).promise;
        st.pt = [v1.width, v1.height];
      } else {
        var k = Math.min(1, 1400 / d.img.width); c.width = Math.round(d.img.width * k); c.height = Math.round(d.img.height * k);
        c.getContext('2d').drawImage(d.img, 0, 0, c.width, c.height); st.pt = null;
      }
    } catch (e) { H.toast(T('Could not show this page.', 'यह पेज नहीं दिख सका।')); }
    setBusy(false);
    $('cpPg').textContent = T('Page ', 'पेज ') + st.page + ' / ' + d.pages;
    $('cpPrev').disabled = st.page <= 1; $('cpNext').disabled = st.page >= d.pages;
    ui();
  }

  /* ---------- drawing the selection box ---------- */
  function drawSel() {
    var s = st.sel, el = $('cpSel'); el.hidden = !s; $('cpAdd').disabled = !s || st.busy;
    if (!s) return;
    el.style.left = s.x * 100 + '%'; el.style.top = s.y * 100 + '%'; el.style.width = s.w * 100 + '%'; el.style.height = s.h * 100 + '%';
    $('cpSize').textContent = st.pt ? Math.round(s.w * st.pt[0] * 25.4 / 72) + ' × ' + Math.round(s.h * st.pt[1] * 25.4 / 72) + ' mm' : '';
    $('cpSize').hidden = !st.pt;
  }
  function pointAt(e) {
    var r = $('cpStage').getBoundingClientRect();
    return [Math.max(0, Math.min(1, (e.clientX - r.left) / r.width)), Math.max(0, Math.min(1, (e.clientY - r.top) / r.height))];
  }
  /* Box from a fixed corner to the pointer. With the lock on, the box keeps the shape of the chosen print size
     (turned upright when dragged tall). */
  function boxFrom(a, p) {
    var c = $('cpCanvas'), ar = c.width / c.height, dx = p[0] - a[0], dy = p[1] - a[1];
    if ($('cpLock').checked) {
      var r = lockRatio(), sx = dx < 0 ? -1 : 1, sy = dy < 0 ? -1 : 1, R = Math.abs(dx) * ar >= Math.abs(dy) ? r : 1 / r;
      var w = Math.abs(dx), h = w * ar / R, maxH = sy > 0 ? 1 - a[1] : a[1];
      if (h > maxH) { h = maxH; w = h * R / ar; }
      dx = sx * w; dy = sy * h;
    }
    return { x: Math.min(a[0], a[0] + dx), y: Math.min(a[1], a[1] + dy), w: Math.abs(dx), h: Math.abs(dy) };
  }
  function startDrag(e) {
    if (!st.docs.length || st.busy || e.button > 0) return;
    e.preventDefault();
    var t = e.target, p0 = pointAt(e), s = st.sel, mode, anchor, off;
    if (t.classList.contains('cp-h') && s) {
      var c = t.dataset.c; mode = 'size';
      anchor = [c.indexOf('w') >= 0 ? s.x + s.w : s.x, c.indexOf('n') >= 0 ? s.y + s.h : s.y];
    } else if (t === $('cpSel') || t === $('cpSize')) { mode = 'move'; off = [p0[0] - s.x, p0[1] - s.y]; }
    else { mode = 'size'; anchor = p0; st.sel = { x: p0[0], y: p0[1], w: 0, h: 0 }; }
    $('cpStage').setPointerCapture(e.pointerId);
    function move(ev) {
      var p = pointAt(ev);
      if (mode === 'move') st.sel = { x: Math.max(0, Math.min(1 - s.w, p[0] - off[0])), y: Math.max(0, Math.min(1 - s.h, p[1] - off[1])), w: s.w, h: s.h };
      else st.sel = boxFrom(anchor, p);
      drawSel();
    }
    function up() {
      $('cpStage').removeEventListener('pointermove', move); $('cpStage').removeEventListener('pointerup', up); $('cpStage').removeEventListener('pointercancel', up);
      if (st.sel && (st.sel.w < 0.02 || st.sel.h < 0.01)) st.sel = null;
      drawSel();
    }
    $('cpStage').addEventListener('pointermove', move); $('cpStage').addEventListener('pointerup', up); $('cpStage').addEventListener('pointercancel', up);
  }

  /* ---------- cutting out the part ---------- */
  async function addPart() {
    var d = st.docs[st.doc], s = st.sel; if (!d || !s || st.busy) return;
    setBusy(true, T('Cutting…', 'काटा जा रहा है…'));
    try {
      var cv, mm = null;
      if (d.kind === 'pdf') {
        var pg = await d.pdf.getPage(st.page), k = DPI / 72, v = pg.getViewport({ scale: k });
        cv = H.canvas(s.w * v.width, s.h * v.height);
        var x = cv.getContext('2d'); x.fillStyle = '#fff'; x.fillRect(0, 0, cv.width, cv.height);
        await pg.render({ canvasContext: x, viewport: v, transform: [1, 0, 0, 1, -s.x * v.width, -s.y * v.height] }).promise;
        mm = [s.w * st.pt[0] * 25.4 / 72, s.h * st.pt[1] * 25.4 / 72];
      } else {
        cv = H.canvas(s.w * d.img.width, s.h * d.img.height);
        var y = cv.getContext('2d'); y.fillStyle = '#fff'; y.fillRect(0, 0, cv.width, cv.height);
        y.drawImage(d.img, s.x * d.img.width, s.y * d.img.height, cv.width, cv.height, 0, 0, cv.width, cv.height);
      }
      st.items.push({ cv: cv, mm: mm, label: H.baseName(d.name) + (d.pages > 1 ? ' · ' + T('p', 'पे') + st.page : ''), blob: null });
      H.toast(T('Added. Now select the next part, or print.', 'जुड़ गया। अब अगला हिस्सा चुनें, या प्रिंट करें।'), true);
    } catch (e) {
      if (window.console) console.error('card print cut failed', e);
      H.toast(T('Could not cut this part. Try a smaller box.', 'यह हिस्सा नहीं कट सका। छोटा बॉक्स बनाकर देखें।'));
    }
    setBusy(false); drawItems(); layoutChanged();
  }

  function drawItems() {
    var ul = $('cpItems'); ul.innerHTML = '';
    st.items.forEach(function (it, i) {
      var li = document.createElement('li'); li.className = 'cp-item';
      var th = document.createElement('canvas'), k = Math.min(1, 300 / Math.max(it.cv.width, it.cv.height));
      th.width = Math.round(it.cv.width * k); th.height = Math.round(it.cv.height * k); th.getContext('2d').drawImage(it.cv, 0, 0, th.width, th.height);
      li.appendChild(th);
      var nm = document.createElement('div'); nm.className = 'nm'; nm.textContent = (i + 1) + '. ' + it.label; li.appendChild(nm);
      var acts = document.createElement('div'); acts.className = 'acts';
      [['rotate-cw', T('Turn', 'घुमाएँ'), function () { turn(i); }], ['arrow-up', T('Earlier', 'पहले'), function () { moveItem(i, -1); }], ['trash-2', T('Remove', 'हटाएँ'), function () { st.items.splice(i, 1); drawItems(); layoutChanged(); }]]
        .forEach(function (a) { var b = document.createElement('button'); b.type = 'button'; b.className = 'nt-ib'; b.setAttribute('aria-label', a[1]); b.title = a[1]; b.innerHTML = '<i data-lucide="' + a[0] + '"></i>'; b.addEventListener('click', a[2]); acts.appendChild(b); });
      acts.children[1].disabled = i === 0;
      li.appendChild(acts); ul.appendChild(li);
    });
    $('cpItemsWrap').hidden = !st.items.length;
    if (window.lucide) window.lucide.createIcons();
  }
  function turn(i) {
    var it = st.items[i], s = it.cv, c = H.canvas(s.height, s.width), x = c.getContext('2d');
    x.translate(c.width / 2, c.height / 2); x.rotate(Math.PI / 2); x.drawImage(s, -s.width / 2, -s.height / 2);
    it.cv = c; it.blob = null; if (it.mm) it.mm = [it.mm[1], it.mm[0]];
    drawItems(); layoutChanged();
  }
  function moveItem(i, d) { var j = i + d; if (j < 0 || j >= st.items.length) return; var t = st.items[i]; st.items[i] = st.items[j]; st.items[j] = t; drawItems(); layoutChanged(); }

  /* ---------- sheet layout ---------- */
  var SIZES = { id: [85.6, 54], small: [90, 55], us: [88.9, 50.8], eu: [85, 55], medium: [100, 63], large: [120, 76],
    in23: [50.8, 76.2], cm57: [50, 70], in35: [76.2, 127], photo: [101.6, 152.4], pass: [35, 45], stamp: [20, 25], a6: [148, 105], a5: [210, 148] };
  /* Lamination pouches: the card is printed SEAL mm smaller on every side, so the pouch edges can stick together. */
  var POUCH = { p6090: [90, 60], p6595: [95, 65], p70100: [100, 70], p80110: [110, 80] }, SEAL = 3;
  function boxMm() {
    if (st.size === 'custom') return [Math.max(20, Math.min(PW, +$('cpCW').value || 90)), Math.max(15, Math.min(PH, +$('cpCH').value || 55))];
    if (POUCH[st.size]) return [POUCH[st.size][0] - 2 * SEAL, POUCH[st.size][1] - 2 * SEAL];
    return (SIZES[st.size] || SIZES.id).slice();
  }
  function lockRatio() { var b = st.size === 'actual' ? SIZES.id : boxMm(); return Math.max(b[0], b[1]) / Math.min(b[0], b[1]); }
  function relock() { if (st.sel && $('cpLock').checked) { st.sel = boxFrom([st.sel.x, st.sel.y], [st.sel.x + st.sel.w, st.sel.y + st.sel.h]); drawSel(); } }
  /* Printed size of one part. The chosen size is turned upright for upright parts. “Keep shape” fits the part inside it,
     “Exact size” stretches it to fill. Pictures have no real size, so “As in the PDF” prints them at ID card size. */
  function sizeOf(it) {
    var w = it.cv.width, h = it.cv.height, out;
    if (st.size === 'actual' && it.mm) out = it.mm.slice();
    else {
      var box = st.size === 'actual' ? SIZES.id.slice() : boxMm();
      if ((h > w) !== (box[1] > box[0])) box = [box[1], box[0]];
      if (st.exact) out = box; else { var k = Math.min(box[0] / w, box[1] / h); out = [w * k, h * k]; }
    }
    var fit = Math.min(1, (PW - 2 * M) / out[0], (PH - 2 * M - 2) / out[1]);   // never bigger than the paper
    return [out[0] * fit, out[1] * fit];
  }
  /* Rows from the top of the sheet (left or centred, or the whole block moved to the bottom); a new sheet starts after `per` parts or when the next one does not fit. */
  function plan() {
    var list = st.items.slice();
    if (st.fill && list.length) { var need = Math.ceil(list.length / st.per) * st.per; for (var i = list.length; i < need; i++) list.push(st.items[i % st.items.length]); }
    var sheets = [], sh = null, row = null;
    function newSheet() { sh = { rows: [], n: 0 }; sheets.push(sh); row = null; }
    list.forEach(function (it) {
      var sz = sizeOf(it);
      if (!sh || sh.n >= st.per) newSheet();
      if (!row || row.w + G + sz[0] > PW - 2 * M) {
        var y = row ? row.y + row.h + G : M + 2;
        if (y + sz[1] > PH - M) { newSheet(); y = M + 2; }
        row = { items: [], w: -G, h: 0, y: y }; sh.rows.push(row);
      }
      row.items.push({ it: it, w: sz[0], h: sz[1] }); row.w += G + sz[0]; row.h = Math.max(row.h, sz[1]); sh.n++;
    });
    return sheets.map(function (s) {
      var out = [], last = s.rows[s.rows.length - 1], dy = st.pos === 'bl' && last ? PH - M - (last.y + last.h) : 0;   // bottom: same block, pushed down
      s.rows.forEach(function (r) { var x = st.pos === 'tc' ? (PW - r.w) / 2 : M; r.items.forEach(function (c) { out.push({ it: c.it, x: x, y: r.y + dy, w: c.w, h: c.h }); x += c.w + G; }); });
      return out;
    });
  }

  function sizeHelp() {
    if (st.size === 'actual') return T('Exactly as big as the part is in the PDF.', 'हिस्सा PDF में जितना बड़ा है, ठीक उतना।') +
      (st.items.some(function (i) { return !i.mm; }) ? T(' Pictures have no real size, so they print at ID card size.', ' तस्वीरों का असली साइज़ नहीं होता, इसलिए वे आईडी कार्ड साइज़ में छपेंगी।') : '');
    var b = boxMm(), big = b[0] > PW - 2 * M || b[1] > PH - 2 * M - 2;
    var fits = function (w, h) { return Math.max(0, Math.floor((PW - 2 * M + G) / (w + G))) * Math.max(0, Math.floor((PH - 2 * M - 2 + G) / (h + G))); };
    var o = st.items[0], n = o ? fits.apply(null, sizeOf(o)) : fits(b[0], b[1]);   // count with the way the first part is turned
    var t = (st.exact ? T('Printed at exactly ', 'ठीक ') + b[0] + ' × ' + b[1] + T(' mm (stretched a little if the shape differs).', ' mm में छपेगा (आकार अलग हो तो थोड़ा खिंचेगा)।')
      : T('Fitted inside ', '') + b[0] + ' × ' + b[1] + T(' mm without stretching.', ' mm के अंदर, बिना खींचे।'));
    if (POUCH[st.size]) t = T('For a ' + POUCH[st.size][1] + ' × ' + POUCH[st.size][0] + ' mm pouch: ', POUCH[st.size][1] + ' × ' + POUCH[st.size][0] + ' mm पाउच के लिए: ') + t +
      T(' 3 mm is left on each side so the pouch seals well.', ' हर तरफ़ 3 mm जगह छोड़ी गई है ताकि पाउच अच्छे से चिपके।');
    if (big) return t + T(' This is bigger than the printable area of A4, so it is made smaller to fit.', ' यह A4 के छपने वाले हिस्से से बड़ा है, इसलिए इसे छोटा करके फ़िट किया जाएगा।');
    return t + ' ' + (n >= 4 ? T('4 fit on one A4 sheet.', 'एक A4 शीट पर 4 आ जाएँगे।') : T('Only ' + Math.max(1, n) + ' fit on one A4 sheet.', 'एक A4 शीट पर सिर्फ़ ' + Math.max(1, n) + ' आएँगे।'));
  }
  function drawSheet() {
    var sheets = plan(), c = $('cpSheet'), k = 3;
    st.sheet = Math.max(0, Math.min(st.sheet, sheets.length - 1));
    c.width = PW * k; c.height = PH * k;
    var x = c.getContext('2d'); x.fillStyle = '#fff'; x.fillRect(0, 0, c.width, c.height);
    (sheets[st.sheet] || []).forEach(function (p) {
      x.imageSmoothingQuality = 'high'; x.drawImage(p.it.cv, p.x * k, p.y * k, p.w * k, p.h * k);
      if (st.cut) { x.save(); x.setLineDash([6, 4]); x.strokeStyle = '#8c8c8c'; x.lineWidth = 1; x.strokeRect(p.x * k - 1.5, p.y * k - 1.5, p.w * k + 3, p.h * k + 3); x.restore(); }
    });
    $('cpSheetNav').hidden = sheets.length < 2;
    $('cpSLbl').textContent = T('Sheet ', 'शीट ') + (st.sheet + 1) + ' / ' + Math.max(1, sheets.length);
    $('cpSPrev').disabled = st.sheet === 0; $('cpSNext').disabled = st.sheet >= sheets.length - 1;
    $('cpSizeHelp').textContent = sizeHelp();
    return sheets;
  }
  function layoutChanged() { drawSheet(); ui(); }

  /* ---------- output ---------- */
  async function pages() {
    var sheets = plan(), out = [];
    for (var i = 0; i < sheets.length; i++) {
      var items = [];
      for (var j = 0; j < sheets[i].length; j++) {
        var p = sheets[i][j];
        if (!p.it.blob) p.it.blob = await H.encode(p.it.cv, 'image/jpeg', 0.93);
        items.push({ blob: p.it.blob, px: [p.it.cv.width, p.it.cv.height], x: p.x, y: p.y, w: p.w, h: p.h, cut: st.cut });
      }
      out.push({ w: PW, h: PH, items: items });
    }
    return out;
  }
  /* JPG for an online form: each part at its print size and 200 dpi, then made smaller until it is under the KB limit. */
  async function saveJpg() {
    if (st.busy || !st.items.length) return;
    setBusy(true); $('cpLoading').hidden = true;
    try {
      var limit = +$('cpKb').value * 1024, files = [], miss = 0;
      for (var i = 0; i < st.items.length; i++) {
        var it = st.items[i], mm = sizeOf(it), c = H.canvas(mm[0] * 200 / 25.4, mm[1] * 200 / 25.4), x = c.getContext('2d');
        x.fillStyle = '#fff'; x.fillRect(0, 0, c.width, c.height); x.imageSmoothingQuality = 'high'; x.drawImage(it.cv, 0, 0, c.width, c.height);
        var r = await H.toTarget(c, 'image/jpeg', limit, { shrink: true });
        if (!r.fits) miss++;
        files.push({ name: H.baseName(it.label).replace(/[^\w\u0900-\u097F-]+/g, '-') + '-' + (i + 1) + '.jpg', blob: r.blob, px: [r.canvas.width, r.canvas.height] });
      }
      if (files.length === 1) H.save(files[0].blob, files[0].name); else H.save(await H.zip(files), 'photos-' + files.length + '.zip');
      msg(files.map(function (f) { return f.px[0] + '×' + f.px[1] + ' px, ' + H.size(f.blob.size); }).join(' · ') +
        (miss ? T(' — could not reach the limit for ' + miss + ' file(s).', ' — ' + miss + ' फ़ाइल सीमा तक छोटी नहीं हो सकी।') : ''));
    } catch (e) {
      if (window.console) console.error('card print jpg failed', e);
      msg(T('Something went wrong. Please try again.', 'कुछ गड़बड़ हुई। फिर से कोशिश करें।'));
    }
    setBusy(false);
  }
  function msg(t) { $('cpMsg').hidden = !t; $('cpMsg').textContent = t || ''; }
  async function run(kind) {
    if (st.busy || !st.items.length) return;
    setBusy(true); $('cpLoading').hidden = true;
    try {
      var pg = await pages();
      if (kind === 'pdf') H.save(await H.pdfPages(pg), 'card-print-' + pg.length + '-sheet.pdf');
      else H.printPages(pg);
      msg(T('Ready: ', 'तैयार: ') + pg.length + T(' sheet(s).', ' शीट।'));
    } catch (e) {
      if (window.console) console.error('card print output failed', e);
      msg(T('Something went wrong. Please try again.', 'कुछ गड़बड़ हुई। फिर से कोशिश करें।'));
    }
    setBusy(false);
  }

  /* ---------- state of the screen ---------- */
  function setBusy(b, text) { st.busy = b; $('cpLoading').hidden = !b || !text; if (text) $('cpLoading').textContent = text; ui(); }
  function ui() {
    var has = st.docs.length > 0, items = st.items.length > 0;
    $('cpSelCard').hidden = !has; $('cpOut').hidden = !has;
    $('cpDropTitle').textContent = has ? T('Add another file', 'दूसरी फ़ाइल जोड़ें') : T('Choose PDF or photo', 'PDF या फोटो चुनें');
    $('cpAdd').disabled = !st.sel || st.busy;
    var ok = $('cpAgree').checked && items && !st.busy;
    $('cpPrint').disabled = !ok; $('cpPdf').disabled = !ok; $('cpJpg').disabled = !ok;
    var step = !has ? 1 : !items ? 2 : 3;
    document.querySelectorAll('.nt-steps [data-step]').forEach(function (s) {
      var n = +s.dataset.step; s.classList.toggle('done', n < step);
      if (n === step) s.setAttribute('aria-current', 'step'); else s.removeAttribute('aria-current');
    });
  }

  /* ---------- wiring ---------- */
  H.picker($('cpDrop'), $('cpFile'), addFiles);
  $('cpMore').addEventListener('click', function () { $('cpFile').click(); });
  $('cpPassGo').addEventListener('click', sendPassword);
  $('cpPassIn').addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); sendPassword(); } });
  $('cpDoc').addEventListener('change', function () { st.doc = +this.value; st.page = 1; showPage(); });
  $('cpPrev').addEventListener('click', function () { if (st.page > 1) { st.page--; showPage(); } });
  $('cpNext').addEventListener('click', function () { if (st.page < st.docs[st.doc].pages) { st.page++; showPage(); } });
  $('cpStage').addEventListener('pointerdown', startDrag);
  $('cpLock').addEventListener('change', relock);
  $('cpAdd').addEventListener('click', addPart);
  document.querySelectorAll('[data-per]').forEach(function (b) {
    b.addEventListener('click', function () { st.per = +b.dataset.per; st.sheet = 0; document.querySelectorAll('[data-per]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); }); layoutChanged(); });
  });
  $('cpSizeSel').addEventListener('change', function () { st.size = this.value; st.sheet = 0; $('cpCustom').hidden = st.size !== 'custom'; $('cpFitMode').hidden = st.size === 'actual'; relock(); layoutChanged(); });
  ['cpCW', 'cpCH'].forEach(function (id) { $(id).addEventListener('input', function () { st.sheet = 0; relock(); layoutChanged(); }); });
  document.querySelectorAll('[data-pos]').forEach(function (b) {
    b.addEventListener('click', function () { st.pos = b.dataset.pos; document.querySelectorAll('[data-pos]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); }); drawSheet(); });
  });
  $('cpJpg').addEventListener('click', saveJpg);
  document.querySelectorAll('[data-fit]').forEach(function (b) {
    b.addEventListener('click', function () { st.exact = b.dataset.fit === 'exact'; document.querySelectorAll('[data-fit]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); }); layoutChanged(); });
  });
  $('cpCut').addEventListener('change', function () { st.cut = this.checked; drawSheet(); });
  $('cpFill').addEventListener('change', function () { st.fill = this.checked; st.sheet = 0; layoutChanged(); });
  $('cpSPrev').addEventListener('click', function () { st.sheet--; drawSheet(); });
  $('cpSNext').addEventListener('click', function () { st.sheet++; drawSheet(); });
  $('cpAgree').addEventListener('change', ui);
  $('cpPrint').addEventListener('click', function () { run('print'); });
  $('cpPdf').addEventListener('click', function () { run('pdf'); });
  ui();

  window.HelperCard = { st: st, plan: plan };   // used by the QA script
})();

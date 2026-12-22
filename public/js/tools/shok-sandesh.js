/* Helper — Shok Sandesh (condolence card). Black-and-white cards in 4 traditional designs (title plate, ornamental
   corners or flower border, rituals block, शोकाकुल / भवदीय), drawn on a canvas. 4 cards go on one A4 landscape page
   (3508 × 2480 px = 300 dpi) that is saved as a JPG or printed. Everything stays in the browser; the form is
   remembered in localStorage. */
(function () {
  'use strict';
  if (!document.getElementById('ssApp') || !window.HelperImg) return;

  var H = window.HelperImg, T = H.T, $ = function (id) { return document.getElementById(id); };
  var KEY = 'helper-shok-sandesh-v3';
  var DAYS = ['रविवार', 'सोमवार', 'मंगलवार', 'बुधवार', 'गुरुवार', 'शुक्रवार', 'शनिवार'];
  var EV_NAMES = ['ब्रह्मभोज', 'ब्रह्मभोज व गंगोज की रसोई', 'तीये की बैठक', 'नवीं का न्हाण', 'बारहवाँ', 'तेरहवीं', 'पगड़ी दस्तूर', 'पगड़ी दस्तूर व गंगोज की रसोई', 'गंगोज की रसोई', 'उठावना', 'शोक सभा', 'श्रद्धांजलि सभा', 'शांति पाठ'];
  var INK = '#111111', WHITE = '#ffffff';

  /* page: A4 landscape, 5 mm margin, 4 mm gap between the cards */
  var PAGE = { w: 297, h: 210, m: 5, g: 4 }, DPI = 300;
  var CW = (PAGE.w - 2 * PAGE.m - PAGE.g) / 2, CH = (PAGE.h - 2 * PAGE.m - PAGE.g) / 2;
  var px = function (mm) { return Math.round(mm / 25.4 * DPI); };
  var VW = 1600, VH = Math.round(VW * CH / CW);   // a card is drawn in this virtual size, then scaled

  /* fonts */
  var FAM = { amita: '"Amita"', rozha: '"Rozha One"', yatra: '"Yatra One"', baloo: '"Baloo 2"', martel: '"Martel"', hind: '"Hind"', mukta: '"Mukta"', laila: '"Laila"', kalam: '"Kalam"' };
  function F(w, fam, size) { return w + ' ' + (+size).toFixed(1) + 'px ' + FAM[fam] + ', "Noto Sans Devanagari", sans-serif'; }

  /* the 4 designs */
  var DESIGNS = {
    classic: { frame: 'step', title: 'pill', tFam: 'amita', tW: 700, tSize: 68, subFam: 'rozha', subW: 400,
      body: 'martel', bW: 600, bB: 800, bSize: 42, head: 'rozha', hW: 400, ev: 'pill', bottom: 'plain', cx: 92, bx: 210 },
    royal: { frame: 'filigree', title: 'notch', tFam: 'baloo', tW: 800, tSize: 72, subFam: 'yatra', subW: 400,
      body: 'hind', bW: 500, bB: 700, bSize: 49, head: 'baloo', hW: 800, ev: 'text', bottom: 'plain', cx: 92, bx: 200 },
    flowers: { frame: 'flowers', title: 'pill', tFam: 'rozha', tW: 400, tSize: 64, subFam: 'rozha', subW: 400,
      body: 'mukta', bW: 500, bB: 700, bSize: 49, head: 'rozha', hW: 400, ev: 'tab', bottom: 'plain', cx: 104, bx: 112 },
    om: { frame: 'ornate', title: 'frame', tFam: 'baloo', tW: 800, tSize: 72, subFam: 'yatra', subW: 400, sides: true,
      body: 'laila', bW: 500, bB: 700, bSize: 46, head: 'laila', hW: 700, ul: true, ev: 'flourish', bottom: 'divider', cx: 92, bx: 200 }
  };

  var LABELS = { title: 'शोक सन्देश', sub: 'हरि इच्छा बलीयसी', side: 'ॐ शांति', salutation: 'मान्यवर,', toLabel: 'सेवा में,', toOn: '0',
    evTitle: '!! कार्यक्रम !!', fLabel: 'शोकाकुल :-', sLabel: 'भवदीय :-', cut: '1' };
  var CLOSING = 'अतः आप महानुभाव से निवेदन है कि उक्त तिथि पर पधार कर दिवंगत आत्मा की शांति हेतु ईश्वर से प्रार्थना करें।';
  var CONTENT = ['dname', 'ddate', 'informer', 'relation', 'venue', 'closing', 'note', 'ownOn', 'own', 'sName', 'addr', 'mobile', 'family', 'fEnd', 'list'];

  function iso(d) { return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2); }
  function plus(n) { var d = new Date(); d.setDate(d.getDate() + n); return iso(d); }
  function example() {
    return {
      v: Object.assign({}, LABELS, { dname: 'श्री रामलाल शर्मा', ddate: plus(-1), informer: '', relation: 'परम पूज्य पिताजी', venue: 'निवास स्थान, गांधी नगर, कोटा',
        closing: CLOSING, note: '', ownOn: false, own: '', sName: 'सुरेश शर्मा, महेश शर्मा', addr: 'गांधी नगर, कोटा (राज.)', mobile: '98765 43210',
        family: 'रमेश, दिनेश, राजेश, मुकेश', fEnd: 'एवं समस्त शर्मा परिवार', list: '' }),
      ev: [{ n: 'तीये की बैठक', d: plus(1) }, { n: 'ब्रह्मभोज', d: plus(11) }]
    };
  }
  var ex = example();
  var st = { v: ex.v, ev: ex.ev, photo: '', photoOn: false, design: 'classic', view: 'sheet', hiType: true };
  var photoImg = null, page = 0;

  /* ---------- text ---------- */
  function trim(s) { return String(s == null ? '' : s).trim(); }
  function dmy(s) { var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(s || ''); return m ? m[3] + '.' + m[2] + '.' + m[1] : ''; }
  function day(s) { var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(s || ''); return m ? DAYS[new Date(+m[1], m[2] - 1, +m[3]).getDay()] : ''; }

  /* message tokens: { t, b } (b = bold: the late person's name) or { br: true } */
  function message() {
    var v = st.v, name = trim(v.dname).replace(/\s+/g, ' '), out = [];
    if (v.ownOn) {
      String(v.own || '').split('\n').forEach(function (line, i) {
        if (i) out.push({ br: true });
        (name ? line.split(name) : [line]).forEach(function (p, j) { if (j) out.push({ t: name, b: true }); if (p.trim()) out.push({ t: p }); });
      });
      return out;
    }
    var who = trim(v.informer), rel = trim(v.relation);
    out.push({ t: 'बड़े ही दुःख के साथ सूचित करना पड़ रहा है कि ' + (who && who !== 'मेरे' ? who + ' के' : 'मेरे') + ' ' + rel });
    if (name) out.push({ t: name, b: true });
    out.push({ t: 'का स्वर्गवास ' + (v.ddate ? 'दिनांक ' + dmy(v.ddate) + ', दिन ' + day(v.ddate) + ' को ' : '') + 'हो गया है।' });
    return out;
  }
  function rituals() {
    return st.ev.filter(function (e) { return trim(e.n); }).map(function (e) {
      return { n: trim(e.n), d: e.d ? 'दिनांक ' + dmy(e.d) + ', ' + day(e.d) : 'दिनांक ____________' };
    });
  }
  function words(c, text, font) { return text.split(/\s+/).filter(Boolean).map(function (w) { return { w: w, f: font, ww: width(c, font, w) }; }); }
  function width(c, font, s) { c.font = font; return c.measureText(s).width; }
  function wrap(c, text, font, maxW) {
    var lines = [], cur = '';
    text.split(/\s+/).filter(Boolean).forEach(function (w) { var t = cur ? cur + ' ' + w : w; if (cur && width(c, font, t) > maxW) { lines.push(cur); cur = w; } else cur = t; });
    if (cur) lines.push(cur);
    return lines;
  }
  function fitText(c, text, fontFn, size, maxW) {
    while (size > 12) { c.font = fontFn(size); if (c.measureText(text).width <= maxW) break; size -= 2; }
    return size;
  }

  /* ---------- layout ---------- */
  function layout(c, key, k) {
    var D = DESIGNS[key], v = st.v, L = { D: D, k: k, secs: [] };
    var X0 = D.cx, X1 = VW - D.cx, fl = D.frame === 'flowers';
    L.X0 = X0; L.X1 = X1;

    /* title plate */
    var tFont = function (s) { return F(D.tW, D.tFam, s); }, tText = trim(v.title);
    var tSize = tText ? fitText(c, tText, tFont, D.tSize, 640) : D.tSize, tw = tText ? width(c, tFont(tSize), tText) : 0;
    L.title = { t: tText, f: tFont(tSize), size: tSize, w: tw + 130, h: fl ? 96 : 108, y: fl ? 14 : 38 };
    L.title.x = VW / 2 - L.title.w / 2;
    var y = L.title.y + L.title.h;

    /* line under the title, greeting, "सेवा में" */
    var rowH = 58, base = y + 64, sub = trim(v.sub), list = recipients().length > 0, to = v.toOn === '1' || list;
    L.sub = sub ? { t: sub, f: F(D.subW, D.subFam, 54), y: base } : null;
    L.salF = F(D.bB, D.body, D.bSize * 0.92);
    if (to) { L.toY = sub ? base + rowH : base; L.salY = L.toY + rowH; } else { L.toY = 0; L.salY = base; }
    if (!trim(v.salutation)) L.salY -= rowH;
    var top = (trim(v.salutation) || to || sub ? L.salY : y) + 16;

    /* photo beside the message */
    L.pb = st.photoOn ? { x: X0 + 8, y: top + 12, w: 176, h: 218 } : null;
    function range(lineTop) { return L.pb && lineTop < L.pb.y + L.pb.h + 4 ? [L.pb.x + L.pb.w + 30, X1] : [X0, X1]; }

    /* paragraphs */
    var bs = D.bSize * k, nF = F(D.bW, D.body, bs), bF = F(D.bB, D.body, bs), lh = bs * 1.5;
    L.nF = nF; L.bF = bF; L.sp = width(c, nF, ' ');
    function para(tokens, yTop, indent) {
      var ws = [];
      tokens.forEach(function (tk) {
        if (tk.br) ws.push({ br: true });
        else if (tk.b) ws.push({ w: tk.t, f: bF, ww: width(c, bF, tk.t) });   // the name never breaks
        else ws = ws.concat(words(c, tk.t, nF));
      });
      var lines = [], cur = [], yy = yTop, first = true;
      function flush(just) {
        var r = range(yy), x0 = r[0] + (first ? indent : 0);
        lines.push({ words: cur, x0: x0, x1: r[1], base: yy + bs * 1.05, just: just }); yy += lh; cur = []; first = false;
      }
      ws.forEach(function (w) {
        if (w.br) { flush(false); return; }
        var r = range(yy), used = cur.reduce(function (a, x) { return a + x.ww + L.sp; }, 0);
        if (cur.length && used + w.ww > r[1] - r[0] - (first ? indent : 0)) flush(true);
        cur.push(w);
      });
      if (cur.length) flush(false);
      return { lines: lines, h: yy - yTop };
    }
    var msg = para(message(), top, 70 * k);
    L.msg = msg.lines;
    var cursor = top + msg.h;

    /* rituals */
    var ev = rituals(), secs = L.secs;
    if (ev.length) {
      var rs = D.bSize * 0.97 * k, one = ev.length === 1, rF = F(D.bW, D.body, rs), rB = F(D.bB, D.body, rs), rh = rs * 1.5;
      var head = one ? '!! ' + ev[0].n + ' !!' : trim(v.evTitle);
      var rows = ev.map(function (e) { return one ? [{ t: e.d + ' को', f: rB }] : [{ t: e.d, f: rB }, { t: '  –  ' + e.n, f: rF }]; });
      rows.forEach(function (r) { r.w = 0; r.forEach(function (p) { p.ww = width(c, p.f, p.t); r.w += p.ww; }); });
      var rw = Math.max.apply(null, rows.map(function (r) { return r.w; }));
      if (D.ev === 'tab' && !one) {
        var tabW = 70 * k, pad = 16 * k, bh = Math.max(rows.length * rh + pad * 2, 4 * 34 * k + pad * 2), bw = tabW + rw + 64 * k;
        secs.push({ kind: 'tab', rows: rows, rh: rh, tabW: tabW, w: bw, h: bh, pad: pad });
        if (bw > X1 - X0) L.bad = true;
      } else {
        if (head) {
          var hs = D.ev === 'pill' ? 48 * k : D.ev === 'flourish' ? 60 * k : 56 * k;
          var hf = D.ev === 'pill' ? F(D.tW, D.tFam, hs) : F(D.hW, D.head, hs);
          secs.push({ kind: 'evhead', t: head, f: hf, size: hs, w: width(c, hf, head), h: D.ev === 'pill' ? hs * 1.65 : hs * 1.32 });
        }
        secs.push({ kind: 'rows', rows: rows, rh: rh, w: rw, h: rows.length * rh });
        if (rw > X1 - X0) L.bad = true;
      }
    }
    if (trim(v.venue)) {
      var vl = wrap(c, 'स्थान : ' + trim(v.venue), nF, (X1 - X0) * 0.9);
      secs.push({ kind: 'venue', lines: vl, f: nF, rh: lh, h: vl.length * lh, w: Math.max.apply(null, vl.map(function (t) { return width(c, nF, t); })) });
    }
    if (trim(v.closing)) secs.push({ kind: 'para', tokens: [{ t: trim(v.closing) }], h: 0 });
    if (trim(v.note)) {
      var noF = F(D.bW, D.body, 35 * k);
      secs.push({ kind: 'note', t: trim(v.note), f: noF, w: width(c, noF, trim(v.note)) + 50 * k, h: 35 * k * 1.85 });
    }

    /* bottom: शोकाकुल (left) and भवदीय (right), each centred in its column */
    var colW = (VW - 2 * D.bx) / 2 - 24, hF = F(D.hW, D.head, 50 * k), tF = F(D.bW, D.body, 38 * k), nB = F(D.bB, D.body, 42 * k);
    var lb = [], rb = [];
    if (trim(v.fLabel)) lb.push({ t: trim(v.fLabel), f: hF, fs: 50 * k, ul: D.ul });
    wrap(c, [trim(v.family), trim(v.fEnd)].filter(Boolean).join(' '), tF, colW).forEach(function (t) { lb.push({ t: t, f: tF, fs: 38 * k }); });
    if (trim(v.sLabel)) rb.push({ t: trim(v.sLabel), f: hF, fs: 50 * k, ul: D.ul });
    wrap(c, trim(v.sName), nB, colW).forEach(function (t) { rb.push({ t: t, f: nB, fs: 42 * k }); });
    wrap(c, trim(v.addr), tF, colW).forEach(function (t) { rb.push({ t: t, f: tF, fs: 38 * k }); });
    if (trim(v.mobile)) rb.push({ t: 'मो. ' + trim(v.mobile), f: tF, fs: 38 * k });
    function hgt(items) { return items.reduce(function (a, x) { return a + x.fs * 1.34; }, 0); }
    var BOT = VH - (fl ? 80 : 66), bh2 = Math.max(hgt(lb), hgt(rb));
    L.bot = { lb: lb, rb: rb, lc: D.bx + colW / 2, rc: VW - D.bx - colW / 2, y: BOT - bh2, h: bh2 };
    var limit = L.bot.y - (D.bottom === 'divider' ? 34 : 14) * k;

    /* stack the sections, then share the spare room */
    var gap = 8 * k;
    secs.forEach(function (s) {
      cursor += gap;
      /* centred blocks may sit beside the photo only if they do not reach it */
      if (L.pb && s.kind !== 'para' && cursor < L.pb.y + L.pb.h + 10) {
        var half = (s.w || 0) / 2 + (s.kind === 'evhead' ? (D.ev === 'flourish' ? 190 : 50) * k : 0) + (s.kind === 'tab' ? 0 : 0);
        if (VW / 2 - half < L.pb.x + L.pb.w + 28) cursor = L.pb.y + L.pb.h + 16;
      }
      if (s.kind === 'para') { var p = para(s.tokens, cursor, 70 * k); s.lines = p.lines; s.h = p.h; }
      s.y = cursor; cursor += s.h;
    });
    var extra = limit - cursor;
    L.fit = extra >= 0 && !L.bad;
    if (extra > 0) {
      var each = Math.min(extra / (secs.length + 1), 40);
      secs.forEach(function (s, i) { var d = each * (i + 1); s.y += d; if (s.lines && s.kind === 'para') s.lines.forEach(function (ln) { ln.base += d; }); });
    }
    return L;
  }

  var measure = H.canvas(10, 10).getContext('2d'), cache = {};
  function bestLayout(key) {
    var sig = JSON.stringify([st.v, st.ev, st.photoOn]);
    if (cache[key] && cache[key].sig === sig) return cache[key].L;
    var L;
    for (var k = 1; k >= 0.55; k -= 0.025) { L = layout(measure, key, k); if (L.fit) break; }
    cache[key] = { sig: sig, L: L };
    return L;
  }

  /* ---------- ornaments ---------- */
  function rrect(c, x, y, w, h, r) {
    c.beginPath(); c.moveTo(x + r, y); c.arcTo(x + w, y, x + w, y + h, r); c.arcTo(x + w, y + h, x, y + h, r); c.arcTo(x, y + h, x, y, r); c.arcTo(x, y, x + w, y, r); c.closePath();
  }
  function notch(c, x, y, w, h, n) {
    c.beginPath(); c.moveTo(x + n, y); c.lineTo(x + w - n, y); c.lineTo(x + w, y + n); c.lineTo(x + w, y + h - n); c.lineTo(x + w - n, y + h);
    c.lineTo(x + n, y + h); c.lineTo(x, y + h - n); c.lineTo(x, y + n); c.closePath();
  }
  function spiral(c, cx, cy, r, turns, start, dir) {
    c.beginPath();
    for (var i = 0; i <= 60; i++) { var t = i / 60, a = start + dir * t * turns * Math.PI * 2, rr = r * (1 - t * 0.82); var x = cx + Math.cos(a) * rr, y = cy + Math.sin(a) * rr; if (i) c.lineTo(x, y); else c.moveTo(x, y); }
    c.stroke();
  }
  function leaf(c, x, y, rx, ry, rot) { c.save(); c.translate(x, y); c.rotate(rot); c.beginPath(); c.ellipse(0, 0, rx, ry, 0, 0, Math.PI * 2); c.fill(); c.restore(); }
  function diamond(c, x, y, s) { c.save(); c.translate(x, y); c.rotate(Math.PI / 4); c.fillRect(-s / 2, -s / 2, s, s); c.restore(); }
  function flower(c, x, y, r) {
    c.fillStyle = INK;
    for (var i = 0; i < 8; i++) { var a = i * Math.PI / 4 + Math.PI / 8; leaf(c, x + Math.cos(a) * r * 0.55, y + Math.sin(a) * r * 0.55, r * 0.5, r * 0.22, a); }
    c.beginPath(); c.arc(x, y, r * 0.26, 0, Math.PI * 2); c.fill();
    c.fillStyle = WHITE; c.beginPath(); c.arc(x, y, r * 0.11, 0, Math.PI * 2); c.fill();
  }
  /* a curling scroll going right (dir 1) or left (dir -1) from (x, y) */
  function flourish(c, x, y, len, dir) {
    c.save(); c.strokeStyle = INK; c.fillStyle = INK; c.lineWidth = 3; c.lineCap = 'round';
    c.beginPath(); c.moveTo(x, y);
    c.bezierCurveTo(x + dir * len * 0.3, y - 22, x + dir * len * 0.55, y + 22, x + dir * len * 0.8, y);
    c.stroke();
    spiral(c, x + dir * len * 0.8 + dir * 12, y - 3, 14, 1.1, dir > 0 ? Math.PI : 0, dir);
    leaf(c, x + dir * len * 0.33, y - 16, 15, 5.5, dir * -0.5);
    leaf(c, x + dir * len * 0.6, y + 15, 13, 5, dir * 0.5);
    spiral(c, x + dir * 16, y + 10, 9, 1, dir > 0 ? -Math.PI / 2 : -Math.PI / 2, -dir);
    c.restore();
  }

  /* corners are drawn in the top-left frame (card corner at 0,0), then mirrored */
  function corners(c, fn) {
    [[0, 0, 1, 1], [VW, 0, -1, 1], [0, VH, 1, -1], [VW, VH, -1, -1]].forEach(function (p) { c.save(); c.translate(p[0], p[1]); c.scale(p[2], p[3]); fn(c); c.restore(); });
  }
  function stepCorner(c) {
    c.fillStyle = INK; c.strokeStyle = INK;
    c.beginPath(); c.moveTo(30, 30); c.lineTo(210, 30); c.lineTo(210, 46); c.lineTo(46, 46); c.lineTo(46, 210); c.lineTo(30, 210); c.closePath(); c.fill();
    c.lineWidth = 4; c.beginPath(); c.moveTo(60, 176); c.lineTo(60, 60); c.lineTo(176, 60); c.stroke();
    c.beginPath(); c.moveTo(72, 72); c.lineTo(150, 72); c.lineTo(72, 150); c.closePath(); c.fill();
    c.strokeStyle = WHITE; c.lineWidth = 3; spiral(c, 96, 96, 15, 1.2, 0, 1);
    c.fillStyle = WHITE; leaf(c, 120, 82, 12, 4, 0.3); leaf(c, 82, 120, 12, 4, 1.27);
    c.fillStyle = INK; diamond(c, 222, 38, 14); diamond(c, 38, 222, 14); diamond(c, 188, 60, 10); diamond(c, 60, 188, 10);
  }
  function filigreeCorner(c, big) {
    var s = big ? 1.15 : 1;
    c.fillStyle = INK; c.strokeStyle = INK;
    c.beginPath(); c.moveTo(30, 30); c.lineTo(30 + 64 * s, 30); c.lineTo(30, 30 + 64 * s); c.closePath(); c.fill();
    c.lineWidth = 4; c.beginPath(); c.arc(30, 30, 128 * s, 0, Math.PI / 2); c.stroke();
    c.lineWidth = 1.6; c.beginPath(); c.arc(30, 30, 112 * s, 0, Math.PI / 2); c.stroke();
    [0.32, 0.785, 1.25].forEach(function (a) { leaf(c, 30 + Math.cos(a) * 78 * s, 30 + Math.sin(a) * 78 * s, 30 * s, 9 * s, a); });
    [0.55, 1.02].forEach(function (a) { c.beginPath(); c.arc(30 + Math.cos(a) * 96 * s, 30 + Math.sin(a) * 96 * s, 5 * s, 0, Math.PI * 2); c.fill(); });
    function edge() {
      c.lineWidth = 3; c.lineCap = 'round';
      c.beginPath(); c.moveTo(158 * s, 34); c.bezierCurveTo(190 * s, 34, 196 * s, 64 * s, 228 * s, 56 * s); c.stroke();
      spiral(c, 236 * s, 50 * s, 13 * s, 1.1, Math.PI, 1);
      leaf(c, 186 * s, 52 * s, 13 * s, 4.5 * s, 0.7);
      c.lineWidth = 2; c.beginPath(); c.moveTo(160 * s, 30); c.lineTo(290 * s, 30); c.stroke();
    }
    edge(); c.save(); c.transform(0, 1, 1, 0, 0, 0); edge(); c.restore();
  }

  function frame(c, L) {
    var D = L.D; c.strokeStyle = INK; c.fillStyle = INK;
    if (D.frame === 'step') {
      c.lineWidth = 7; c.strokeRect(14, 14, VW - 28, VH - 28); c.lineWidth = 2; c.strokeRect(30, 30, VW - 60, VH - 60);
      corners(c, stepCorner);
    } else if (D.frame === 'filigree') {
      c.lineWidth = 9; c.strokeRect(14, 14, VW - 28, VH - 28); c.lineWidth = 2; c.strokeRect(30, 30, VW - 60, VH - 60);
      corners(c, function (g) { filigreeCorner(g, false); });
    } else if (D.frame === 'ornate') {
      c.lineWidth = 5; c.strokeRect(14, 14, VW - 28, VH - 28); c.lineWidth = 2.4; c.strokeRect(30, 30, VW - 60, VH - 60);
      corners(c, function (g) { filigreeCorner(g, true); });
    } else {
      c.lineWidth = 3; c.strokeRect(12, 12, VW - 24, VH - 24); c.lineWidth = 2.4; c.strokeRect(66, 66, VW - 132, VH - 132);
      var t = L.title, tags = [[250, 39], [VW - 250, 39], [VW / 2, VH - 39]], side = trim(st.v.side) || 'ॐ शांति', tagF = F(700, 'hind', 23), tagW = width(c, tagF, side) + 34;
      function clear(x, y) {
        if (y < 80 && x > t.x - 24 && x < t.x + t.w + 24) return false;
        return !tags.some(function (g) { return Math.abs(x - g[0]) < tagW / 2 + 22 && Math.abs(y - g[1]) < 30; });
      }
      var n = Math.round((VW - 78) / 46), step = (VW - 78) / n;
      for (var i = 0; i <= n; i++) { var x = 39 + i * step; if (clear(x, 39)) flower(c, x, 39, 21); if (clear(x, VH - 39)) flower(c, x, VH - 39, 21); }
      var m = Math.round((VH - 78) / 46), stepY = (VH - 78) / m;
      for (var j = 1; j < m; j++) { var y = 39 + j * stepY; flower(c, 39, y, 21); flower(c, VW - 39, y, 21); }
      tags.forEach(function (g) {
        c.fillStyle = INK; rrect(c, g[0] - tagW / 2, g[1] - 19, tagW, 38, 8); c.fill();
        c.fillStyle = WHITE; c.font = tagF; c.textAlign = 'center'; c.fillText(side, g[0], g[1] + 8);
      });
    }
  }

  function titlePlate(c, L) {
    var t = L.title, D = L.D; if (!t.t) return;
    c.fillStyle = INK; c.strokeStyle = INK;
    if (D.title === 'pill') {
      rrect(c, t.x, t.y, t.w, t.h, t.h / 2); c.fill();
      c.strokeStyle = WHITE; c.lineWidth = 2.4; rrect(c, t.x + 7, t.y + 7, t.w - 14, t.h - 14, (t.h - 14) / 2); c.stroke();
    } else if (D.title === 'notch') {
      c.lineWidth = 3; notch(c, t.x - 10, t.y - 10, t.w + 20, t.h + 20, 24); c.stroke();
      notch(c, t.x, t.y, t.w, t.h, 18); c.fill();
      c.strokeStyle = WHITE; c.lineWidth = 2.2; notch(c, t.x + 8, t.y + 8, t.w - 16, t.h - 16, 13); c.stroke();
    } else {
      c.lineWidth = 4; notch(c, t.x - 12, t.y - 12, t.w + 24, t.h + 24, 26); c.stroke();
      c.lineWidth = 1.6; notch(c, t.x - 5, t.y - 5, t.w + 10, t.h + 10, 21); c.stroke();
      notch(c, t.x, t.y, t.w, t.h, 18); c.fill();
    }
    c.fillStyle = WHITE; c.font = t.f; c.textAlign = 'center';
    c.fillText(t.t, VW / 2, t.y + t.h / 2 + t.size * (D.tFam === 'amita' ? 0.3 : 0.34));

    if (D.sides && trim(st.v.side)) {
      var sf = F(400, 'yatra', 44), sx1 = (L.X0 + 150 + t.x - 12) / 2, sx2 = VW - sx1, sy = t.y + t.h / 2 + 14;
      [sx1, sx2].forEach(function (sx) {
        c.fillStyle = INK; c.font = sf; c.textAlign = 'center'; c.fillText(trim(st.v.side), sx, sy);
        flourish(c, sx + 8, sy - 62, 64, 1); flourish(c, sx - 8, sy - 62, 64, -1);
        flourish(c, sx + 8, sy + 30, 64, 1); flourish(c, sx - 8, sy + 30, 64, -1);
        diamond(c, sx, sy - 62, 10); diamond(c, sx, sy + 30, 10);
      });
    }
  }

  function photo(c, L, preview) {
    var pb = L.pb; if (!pb) return;
    c.save(); c.strokeStyle = INK;
    if (photoImg) {
      var iw = photoImg.width, ih = photoImg.height, s = Math.max(pb.w / iw, pb.h / ih), sw = pb.w / s, sh = pb.h / s;
      c.drawImage(photoImg, (iw - sw) / 2, Math.max(0, (ih - sh) * 0.3), sw, sh, pb.x, pb.y, pb.w, pb.h);
      c.lineWidth = 4; c.strokeRect(pb.x, pb.y, pb.w, pb.h);
    } else {
      c.lineWidth = 2.4; c.strokeRect(pb.x, pb.y, pb.w, pb.h);
      if (preview) { c.fillStyle = '#b0b0b0'; c.textAlign = 'center'; c.font = F(500, 'hind', 24); c.fillText('फोटो', pb.x + pb.w / 2, pb.y + pb.h / 2 + 8); }
    }
    c.lineWidth = 1.4; c.strokeRect(pb.x - 7, pb.y - 7, pb.w + 14, pb.h + 14);
    c.restore();
  }

  function paintLines(c, L, lines) {
    c.fillStyle = INK; c.textAlign = 'left';
    lines.forEach(function (ln) {
      var sum = 0; ln.words.forEach(function (w) { sum += w.ww; });
      var n = ln.words.length, gap = ln.just && n > 1 ? Math.min((ln.x1 - ln.x0 - sum) / (n - 1), L.sp * 3) : L.sp, xx = ln.x0;
      ln.words.forEach(function (w) { c.font = w.f; c.fillText(w.w, xx, ln.base); xx += w.ww + gap; });
    });
  }

  function paintCard(c, x, y, w, rec, key, preview) {
    var L = bestLayout(key || st.design), D = L.D, v = st.v, cx = VW / 2;
    c.save(); c.translate(x, y); c.scale(w / VW, w / VW);
    c.fillStyle = WHITE; c.fillRect(0, 0, VW, VH);
    c.textBaseline = 'alphabetic'; c.lineCap = 'butt';
    frame(c, L); titlePlate(c, L);

    /* line under title, "सेवा में", greeting */
    c.fillStyle = INK;
    if (L.sub) { c.font = L.sub.f; c.textAlign = 'center'; c.fillText(L.sub.t, cx, L.sub.y); }
    if (L.toY) {
      var lbl = trim(v.toLabel), lf = L.salF; c.font = lf; c.textAlign = 'left';
      var a = lbl ? c.measureText(lbl).width + 14 : 0; if (lbl) c.fillText(lbl, L.X0, L.toY);
      var x1 = L.X0 + a, x2 = L.sub && L.toY === L.sub.y ? cx - 220 : L.X1;
      c.strokeStyle = INK; c.setLineDash([3, 6]); c.lineWidth = 2; c.beginPath(); c.moveTo(x1, L.toY + 5); c.lineTo(x2, L.toY + 5); c.stroke(); c.setLineDash([]);
      if (rec) {
        var val = [rec.name, rec.village].filter(Boolean).join(', '), hf = function (s) { return F(700, 'kalam', s); };
        fitText(c, val, hf, 36, x2 - x1 - 20); c.textAlign = 'center'; c.fillText(val, (x1 + x2) / 2, L.toY - 3);
      }
    }
    if (trim(v.salutation)) { c.font = L.salF; c.textAlign = 'left'; c.fillText(trim(v.salutation), L.X0, L.salY); }

    photo(c, L, preview);
    paintLines(c, L, L.msg);

    L.secs.forEach(function (s) {
      c.fillStyle = INK; c.strokeStyle = INK;
      if (s.kind === 'evhead') {
        var hb = s.y + s.h * 0.68;
        if (D.ev === 'pill') {
          var pw = s.w + 80 * L.k, ph = s.h; rrect(c, cx - pw / 2, s.y, pw, ph, ph / 2); c.fill();
          c.strokeStyle = WHITE; c.lineWidth = 2; rrect(c, cx - pw / 2 + 5, s.y + 5, pw - 10, ph - 10, (ph - 10) / 2); c.stroke();
          c.fillStyle = WHITE; hb = s.y + ph / 2 + s.size * 0.32;
        }
        c.font = s.f; c.textAlign = 'center'; c.fillText(s.t, cx, hb);
        if (D.ev === 'flourish') { flourish(c, cx - s.w / 2 - 22, hb - s.size * 0.3, 150 * L.k, -1); flourish(c, cx + s.w / 2 + 22, hb - s.size * 0.3, 150 * L.k, 1); }
      } else if (s.kind === 'rows') {
        s.rows.forEach(function (r, i) { var xx = cx - s.w / 2, b = s.y + s.rh * i + s.rh * 0.7; c.textAlign = 'left'; r.forEach(function (p) { c.font = p.f; c.fillText(p.t, xx, b); xx += p.ww; }); });
      } else if (s.kind === 'tab') {
        var bx = cx - s.w / 2;
        c.lineWidth = 3; c.strokeRect(bx, s.y, s.w, s.h); c.fillRect(bx, s.y, s.tabW, s.h);
        var letters = ['का', 'र्य', 'क्र', 'म'], ls = 30 * L.k, step = s.h / (letters.length + 0.4);
        c.fillStyle = WHITE; c.font = F(400, 'rozha', ls); c.textAlign = 'center';
        letters.forEach(function (t, i) { c.fillText(t, bx + s.tabW / 2, s.y + step * (i + 0.95)); });
        c.fillStyle = INK; c.textAlign = 'left';
        var ry = s.y + (s.h - s.rows.length * s.rh) / 2;
        s.rows.forEach(function (r, i) { var xx = bx + s.tabW + 30 * L.k, b = ry + s.rh * i + s.rh * 0.7; r.forEach(function (p) { c.font = p.f; c.fillText(p.t, xx, b); xx += p.ww; }); });
      } else if (s.kind === 'venue') {
        c.font = s.f; c.textAlign = 'center'; s.lines.forEach(function (t, i) { c.fillText(t, cx, s.y + s.rh * i + s.rh * 0.62); });
      } else if (s.kind === 'para') {
        paintLines(c, L, s.lines);
      } else if (s.kind === 'note') {
        c.lineWidth = 1.8; c.strokeRect(cx - s.w / 2, s.y, s.w, s.h);
        c.font = s.f; c.textAlign = 'center'; c.fillText(s.t, cx, s.y + s.h * 0.66);
      }
    });

    /* bottom blocks */
    var B = L.bot;
    if (D.bottom === 'divider') {
      c.strokeStyle = INK; c.lineWidth = 3; var dy = B.y - 18 * L.k;
      c.beginPath(); c.moveTo(L.X0 + 110, dy); c.lineTo(L.X1 - 110, dy); c.stroke();
      c.lineWidth = 2; c.beginPath(); c.moveTo(cx, B.y + 6); c.lineTo(cx, B.y + B.h); c.stroke();
      c.fillStyle = INK; var my = B.y + B.h / 2 + 3;
      c.beginPath(); c.ellipse(cx, my, 9, 28, 0, 0, Math.PI * 2); c.fill(); diamond(c, cx, B.y + 14, 12); diamond(c, cx, B.y + B.h - 8, 12);
    }
    function block(items, center) {
      var yy = B.y;
      items.forEach(function (it) {
        yy += it.fs * 1.34; var b = yy - it.fs * 0.36;
        c.font = it.f; c.fillStyle = INK; c.textAlign = 'center'; c.fillText(it.t, center, b);
        if (it.ul) { var tw = c.measureText(it.t).width; c.strokeStyle = INK; c.lineWidth = 2; c.beginPath(); c.moveTo(center - tw / 2, b + 7); c.lineTo(center + tw / 2, b + 7); c.stroke(); }
      });
    }
    block(B.rb, B.lc); block(B.lb, B.rc);   // भवदीय on the left, शोकाकुल on the right
    c.restore();
  }

  /* recipients: "village, name" per line */
  function recipients() {
    return String(st.v.list || '').split('\n').map(function (l) { return l.trim(); }).filter(Boolean).map(function (l) {
      var i = l.search(/[,|]/);
      return i < 0 ? { village: '', name: l } : { village: l.slice(0, i).trim(), name: l.slice(i + 1).trim() };
    });
  }
  function pages() { return Math.max(1, Math.ceil(recipients().length / 4)); }

  function drawSheet(cv, p, scale, preview) {
    var c = cv.getContext('2d'), rec = recipients(), mm = function (v) { return v / 25.4 * DPI * scale; };
    cv.width = Math.round(px(PAGE.w) * scale); cv.height = Math.round(px(PAGE.h) * scale);
    c.fillStyle = WHITE; c.fillRect(0, 0, cv.width, cv.height);
    for (var i = 0; i < 4; i++) paintCard(c, mm(PAGE.m + (i % 2) * (CW + PAGE.g)), mm(PAGE.m + (i >> 1) * (CH + PAGE.g)), mm(CW), rec[p * 4 + i], null, preview);
    if (st.v.cut === '1') {
      c.save(); c.strokeStyle = '#8a8a8a'; c.lineWidth = Math.max(1, 2 * scale); c.setLineDash([mm(2), mm(1.5)]);
      var x = mm(PAGE.m + CW + PAGE.g / 2), y = mm(PAGE.m + CH + PAGE.g / 2);
      c.beginPath(); c.moveTo(x, 0); c.lineTo(x, cv.height); c.moveTo(0, y); c.lineTo(cv.width, y); c.stroke(); c.restore();
    }
  }
  function drawCardOnly(cv, p, scale) {
    var w = px(CW) * scale; cv.width = Math.round(w); cv.height = Math.round(w * VH / VW);
    paintCard(cv.getContext('2d'), 0, 0, cv.width, recipients()[p * 4], null, true);
  }

  function fontsReady() {
    if (!document.fonts || !document.fonts.load) return Promise.resolve();
    var sample = 'शोक सन्देश अआ ॐ १२ abc', list = [F(700, 'kalam', 40), F(700, 'hind', 40), F(500, 'hind', 40), F(400, 'yatra', 40)];
    Object.keys(DESIGNS).forEach(function (k) { var D = DESIGNS[k]; list.push(F(D.tW, D.tFam, 40), F(D.subW, D.subFam, 40), F(D.bW, D.body, 40), F(D.bB, D.body, 40), F(D.hW, D.head, 40)); });
    return Promise.all(list.map(function (f) { return document.fonts.load(f, sample).catch(function () {}); }));
  }

  /* ---------- preview ---------- */
  function render() {
    page = Math.min(page, pages() - 1);
    cache = {};
    var cv = $('ssCanvas');
    if (st.view === 'card') drawCardOnly(cv, page, 0.8); else drawSheet(cv, page, 0.5, true);
    document.querySelectorAll('[data-design]').forEach(function (b) {
      var t = b.querySelector('canvas'); t.height = Math.round(t.width * VH / VW);
      paintCard(t.getContext('2d'), 0, 0, t.width, null, b.dataset.design, true);
    });
    var n = pages(), rc = recipients().length;
    $('ssPageNav').hidden = n < 2; $('ssPgLbl').textContent = T('Page ', 'पेज ') + (page + 1) + ' / ' + n;
    $('ssSmall').hidden = bestLayout(st.design).k > 0.86;
    $('ssListInfo').textContent = rc ? T(rc + ' names → ' + n + ' page' + (n > 1 ? 's' : ''), rc + ' नाम → ' + n + ' पेज') : '';
    $('ssJpgLbl').textContent = n > 1 ? T('Download ' + n + ' JPGs (ZIP)', n + ' JPG डाउनलोड (ZIP)') : T('Download JPG (HD)', 'JPG डाउनलोड (HD)');
    save();
  }
  var timer = 0;
  function soon() { clearTimeout(timer); timer = setTimeout(render, 90); }

  /* ---------- remember the form ---------- */
  function save() {
    try { localStorage.setItem(KEY, JSON.stringify(st)); }
    catch (e) { try { var c = JSON.parse(JSON.stringify(st)); c.photo = ''; localStorage.setItem(KEY, JSON.stringify(c)); } catch (e2) { /* storage off */ } }
  }
  function restore() {
    try {
      var o = JSON.parse(localStorage.getItem(KEY) || 'null');
      if (!o || typeof o !== 'object') return;
      if (o.v) st.v = Object.assign({}, st.v, o.v);
      if (Array.isArray(o.ev)) st.ev = o.ev;
      if (typeof o.photo === 'string') st.photo = o.photo;
      if (typeof o.photoOn === 'boolean') st.photoOn = o.photoOn;
      if (typeof o.hiType === 'boolean') st.hiType = o.hiType;
      if (DESIGNS[o.design]) st.design = o.design;
      if (o.view === 'card' || o.view === 'sheet') st.view = o.view;
    } catch (e) { /* storage off */ }
  }

  /* ---------- form ---------- */
  var FIELDS = Array.prototype.slice.call(document.querySelectorAll('#ssApp [data-k]'));
  function pressed(sel, fn) { document.querySelectorAll(sel).forEach(function (b) { b.setAttribute('aria-pressed', fn(b) ? 'true' : 'false'); }); }
  function toForm() {
    FIELDS.forEach(function (el) { var k = el.dataset.k; if (el.type === 'checkbox') el.checked = !!st.v[k]; else el.value = st.v[k] == null ? '' : st.v[k]; });
    $('ssOwnBox').hidden = !st.v.ownOn;
    syncRelation();
    pressed('[data-ssview]', function (b) { return b.dataset.ssview === st.view; });
    pressed('[data-design]', function (b) { return b.dataset.design === st.design; });
    pressed('[data-ssphoto]', function (b) { return (b.dataset.ssphoto === '1') === st.photoOn; });
    drawEvents(); paintPhoto();
  }
  function syncRelation() {
    var sel = $('ssRelSel'), known = Array.prototype.some.call(sel.options, function (o) { return o.value === st.v.relation && o.value !== '__other'; });
    sel.value = known ? st.v.relation : '__other'; $('ss_relation').hidden = known;
  }
  function drawEvents() {
    var box = $('ssEvents');
    box.innerHTML = st.ev.map(function (e, i) {
      var known = !e.n || EV_NAMES.indexOf(e.n) >= 0;
      return '<div class="ss-ev"><div class="nt-f"><label>' + T('Ritual', 'कार्यक्रम') + ' ' + (i + 1) + '</label>' +
        '<select data-evsel="' + i + '">' + EV_NAMES.map(function (n) { return '<option value="' + n + '"' + (n === e.n ? ' selected' : '') + '>' + n + '</option>'; }).join('') +
        '<option value="__other"' + (known ? '' : ' selected') + '>' + T('Other (type)', 'अन्य (खुद लिखें)') + '</option></select>' +
        '<input type="text" data-ev="n" data-i="' + i + '" maxlength="50" placeholder="' + T('Type the ritual', 'कार्यक्रम लिखें') + '"' + (known ? ' hidden' : '') + '></div>' +
        '<div class="nt-f"><label>' + T('Date', 'तारीख') + '</label><input type="date" data-ev="d" data-i="' + i + '"></div>' +
        '<button type="button" class="nt-btn ghost sm" data-evdel="' + i + '" aria-label="' + T('Remove', 'हटाएँ') + '"><i data-lucide="trash-2"></i></button></div>';
    }).join('');
    box.querySelectorAll('[data-ev]').forEach(function (el) { el.value = st.ev[+el.dataset.i][el.dataset.ev] || ''; });
    if (typeof hiWire === 'function') hiWire();
    if (window.lucide && window.lucide.createIcons) window.lucide.createIcons();
  }
  function paintPhoto() {
    var b = $('ssPhotoBox');
    b.classList.toggle('has', !!st.photo); b.style.backgroundImage = st.photo ? 'url("' + st.photo + '")' : '';
    $('ssPhotoDel').hidden = !st.photo; $('ssPhotoLbl').textContent = st.photo ? T('Change photo', 'फोटो बदलें') : T('Add photo', 'फोटो लगाएँ');
  }
  /* the photo is kept in black and white */
  function loadPhoto() {
    if (!st.photo) { photoImg = null; return Promise.resolve(); }
    return new Promise(function (res) {
      var i = new Image();
      i.onload = function () {
        var c = H.canvas(i.naturalWidth, i.naturalHeight), g = c.getContext('2d'); g.drawImage(i, 0, 0);
        var d = g.getImageData(0, 0, c.width, c.height), p = d.data;
        for (var j = 0; j < p.length; j += 4) { var l = 0.299 * p[j] + 0.587 * p[j + 1] + 0.114 * p[j + 2]; p[j] = p[j + 1] = p[j + 2] = l; }
        g.putImageData(d, 0, 0); photoImg = c; res();
      };
      i.onerror = function () { photoImg = null; res(); };
      i.src = st.photo;
    });
  }

  /* ---------- output ---------- */
  var busy = false;
  function msg(f, text) {
    $('ssProg').hidden = f === null; if (f !== null) $('ssProg').querySelector('i').style.width = Math.round(f * 100) + '%';
    $('ssMsg').hidden = !text; $('ssMsg').textContent = text || '';
  }
  function fileName() { return (trim(st.v.dname).replace(/^श्री\s*/, '').replace(/[\\/:*?"<>|\s]+/g, '-').slice(0, 40) || 'shok') + '-shok-sandesh'; }
  /* JPG with 300 dpi in its header, so it prints at A4 size */
  async function jpg(cv) {
    var b = await H.encode(cv, 'image/jpeg', 0.95), a = new Uint8Array(await b.arrayBuffer());
    if (a[6] === 0x4A && a[7] === 0x46 && a[8] === 0x49 && a[9] === 0x46) { a[13] = 1; a[14] = 1; a[15] = 0x2C; a[16] = 1; a[17] = 0x2C; }
    return new Blob([a], { type: 'image/jpeg' });
  }
  async function makePages() {
    var n = pages(), out = [];
    await fontsReady(); await loadPhoto(); cache = {};
    for (var p = 0; p < n; p++) {
      msg((p + 0.5) / n, T('Making page ', 'पेज बन रहा है ') + (p + 1) + ' / ' + n + '…');
      var cv = document.createElement('canvas'); drawSheet(cv, p, 1, false);
      out.push({ name: fileName() + (n > 1 ? '-page-' + (p + 1) : '') + '.jpg', blob: await jpg(cv) });
      cv.width = cv.height = 1;
      await new Promise(function (r) { setTimeout(r, 0); });
    }
    return out;
  }
  function lock(on) { busy = on; $('ssJpg').disabled = $('ssPrint').disabled = on; }
  async function download() {
    if (busy) return; lock(true);
    try {
      var list = await makePages();
      if (list.length === 1) H.save(list[0].blob, list[0].name); else H.save(await H.zip(list), fileName() + '.zip');
      msg(null, T('Done. Print on A4, landscape.', 'हो गया। A4 पर आड़ा (Landscape) प्रिंट करें।'));
    } catch (e) {
      if (window.console) console.error('shok sandesh jpg failed', e);
      msg(null, T('Could not make the JPG. Please try again.', 'JPG नहीं बन सकी। फिर से कोशिश करें।'));
    }
    lock(false);
  }
  async function print() {
    if (busy) return; lock(true);
    try {
      var list = await makePages();
      H.printPages(list.map(function (it) { return { w: PAGE.w, h: PAGE.h, items: [{ blob: it.blob, x: 0, y: 0, w: PAGE.w, h: PAGE.h }] }; }));
      msg(null, '');
    } catch (e) { msg(null, T('Could not print. Download the JPG instead.', 'प्रिंट नहीं हो सका। JPG डाउनलोड करके प्रिंट करें।')); }
    lock(false);
  }

  /* ---------- wiring ---------- */
  FIELDS.forEach(function (el) {
    var on = function () {
      st.v[el.dataset.k] = el.type === 'checkbox' ? el.checked : el.value;
      if (el.dataset.k === 'ownOn') {
        $('ssOwnBox').hidden = !el.checked;
        if (el.checked && !trim(st.v.own)) { st.v.own = message().map(function (t) { return t.br ? '\n' : t.t; }).join(' '); $('ss_own').value = st.v.own; }
      }
      soon();
    };
    el.addEventListener('input', on); el.addEventListener('change', on);
  });
  ['input', 'change'].forEach(function (t) {
    $('ssEvents').addEventListener(t, function (e) { var el = e.target; if (!el.dataset.ev) return; st.ev[+el.dataset.i][el.dataset.ev] = el.value; soon(); });
  });
  $('ssEvents').addEventListener('change', function (e) {
    var el = e.target; if (!el.dataset.evsel) return;
    var i = +el.dataset.evsel, inp = el.parentNode.querySelector('[data-ev="n"]'), other = el.value === '__other';
    inp.hidden = !other; st.ev[i].n = other ? '' : el.value; inp.value = st.ev[i].n; if (other) inp.focus();
    soon();
  });
  $('ssRelSel').addEventListener('change', function () {
    var other = this.value === '__other', inp = $('ss_relation');
    inp.hidden = !other; st.v.relation = other ? '' : this.value; inp.value = st.v.relation; if (other) inp.focus();
    soon();
  });
  $('ssEvents').addEventListener('click', function (e) { var b = e.target.closest('[data-evdel]'); if (!b) return; st.ev.splice(+b.dataset.evdel, 1); drawEvents(); render(); });
  $('ssAddEv').addEventListener('click', function () {
    if (st.ev.length >= 5) return; st.ev.push({ n: EV_NAMES[0], d: '' }); drawEvents(); render();
  });

  function pick() { $('ssPhotoFile').click(); }
  $('ssPhotoBtn').addEventListener('click', pick); $('ssPhotoBox').addEventListener('click', pick);
  $('ssPhotoFile').addEventListener('change', async function () {
    var f = this.files[0]; this.value = ''; if (!f) return;
    if (!H.okType(f)) { H.toast(T('Use a JPG, PNG or WebP picture.', 'JPG, PNG या WebP तस्वीर लगाएँ।')); return; }
    try {
      var im = await H.load(f), d = H.dims(im), k = Math.min(1, 900 / Math.max(d.w, d.h)), c = H.canvas(d.w * k, d.h * k);
      c.getContext('2d').drawImage(im, 0, 0, c.width, c.height);
      st.photo = c.toDataURL('image/jpeg', 0.92); st.photoOn = true;
      pressed('[data-ssphoto]', function (b) { return b.dataset.ssphoto === '1'; });
      paintPhoto(); await loadPhoto(); render();
    } catch (e) { H.toast(T('Could not open this picture.', 'यह तस्वीर नहीं खुल सकी।')); }
  });
  $('ssPhotoDel').addEventListener('click', function () { st.photo = ''; photoImg = null; paintPhoto(); render(); });
  document.querySelectorAll('[data-ssphoto]').forEach(function (b) {
    b.addEventListener('click', function () { st.photoOn = b.dataset.ssphoto === '1'; pressed('[data-ssphoto]', function (x) { return x === b; }); render(); });
  });
  document.querySelectorAll('[data-design]').forEach(function (b) {
    b.addEventListener('click', function () { st.design = b.dataset.design; pressed('[data-design]', function (x) { return x === b; }); render(); });
  });
  document.querySelectorAll('[data-ssview]').forEach(function (b) {
    b.addEventListener('click', function () { st.view = b.dataset.ssview; pressed('[data-ssview]', function (x) { return x === b; }); render(); });
  });

  $('ssExample').addEventListener('click', function () { var e = example(); CONTENT.forEach(function (k) { st.v[k] = e.v[k]; }); st.ev = e.ev; toForm(); render(); });
  $('ssClear').addEventListener('click', function () {
    CONTENT.forEach(function (k) { st.v[k] = k === 'ownOn' ? false : ''; });
    st.v.closing = CLOSING; st.ev = [{ n: 'ब्रह्मभोज', d: '' }]; st.photo = ''; photoImg = null; toForm(); render();
  });
  $('ssPrevPg').addEventListener('click', function () { page = (page - 1 + pages()) % pages(); render(); });
  $('ssNextPg').addEventListener('click', function () { page = (page + 1) % pages(); render(); });
  $('ssJpg').addEventListener('click', download);
  $('ssPrint').addEventListener('click', print);

  /* ---------- Hindi typing: an English word becomes Devanagari when space / comma / Enter is typed
     (suggestions from Google Input Tools, like the English-to-Hindi Typing tool; needs internet) ---------- */
  var HI = { cache: {}, box: null };
  function hiFields() { return document.querySelectorAll('#ssApp input[type="text"]:not([inputmode]), #ssApp textarea'); }
  function hiFetch(word) {
    var k = word.toLowerCase();
    if (HI.cache[k]) return Promise.resolve(HI.cache[k]);
    return fetch('https://inputtools.google.com/request?text=' + encodeURIComponent(k) + '&itc=hi-t-i0-und&num=6&cp=0&cs=1&ie=utf-8&oe=utf-8&app=demopage')
      .then(function (r) { return r.json(); })
      .then(function (j) { var c = j && j[0] === 'SUCCESS' && j[1][0] && j[1][0][1]; if (c && c.length) HI.cache[k] = c; return c || null; })
      .catch(function () { return null; });
  }
  function hiHide() { if (HI.box) HI.box.hidden = true; }
  function hiSet(el, start, oldText, text) {
    if (el.value.slice(start, start + oldText.length) !== oldText) return false;
    var caret = el.selectionStart, focused = document.activeElement === el;
    el.value = el.value.slice(0, start) + text + el.value.slice(start + oldText.length);
    if (focused) { var cpos = caret > start ? caret + text.length - oldText.length : caret; el.setSelectionRange(cpos, cpos); }
    el.dispatchEvent(new Event('input', { bubbles: true }));
    return true;
  }
  function hiSuggest(el, start, current, list) {
    if (!HI.box) {
      HI.box = document.createElement('div'); HI.box.className = 'ss-sug'; HI.box.hidden = true; document.body.appendChild(HI.box);
      HI.box.addEventListener('mousedown', function (e) { e.preventDefault(); });
    }
    HI.box.innerHTML = '';
    list.forEach(function (w) {
      var b = document.createElement('button'); b.type = 'button'; b.textContent = w;
      b.addEventListener('click', function () { if (hiSet(el, start, current, w)) current = w; hiHide(); el.focus(); });
      HI.box.appendChild(b);
    });
    var r = el.getBoundingClientRect();
    HI.box.style.left = Math.max(8, r.left + window.scrollX) + 'px'; HI.box.style.top = (r.bottom + window.scrollY + 6) + 'px';
    HI.box.hidden = false;
  }
  function hiConvert(el, end) {
    var before = el.value.slice(0, end), m = /([A-Za-z]+)([,;।!?]*)$/.exec(before);
    if (!m) return;
    var word = m[1], start = end - m[2].length - word.length;
    hiFetch(word).then(function (list) {
      if (!list || !list.length) return;
      if (hiSet(el, start, word, list[0]) && list.length > 1 && document.activeElement === el) hiSuggest(el, start, list[0], list.slice(0, 6));
    });
  }
  function hiWire() {
    hiFields().forEach(function (el) {
      if (el.dataset.hiOn) return; el.dataset.hiOn = '1';
      el.addEventListener('input', function (e) {
        if (!st.hiType) return;
        if (e.inputType === 'insertText' && /^[\s,;।!?]$/.test(e.data || '')) { hiHide(); hiConvert(el, el.selectionStart - 1); }
        else if (e.inputType === 'insertLineBreak') { hiHide(); hiConvert(el, el.selectionStart - 1); }
        else if (e.inputType) hiHide();
      });
      el.addEventListener('blur', function () { setTimeout(hiHide, 150); if (st.hiType) hiConvert(el, el.value.length); });
    });
  }
  $('ssHiType').addEventListener('change', function () { st.hiType = this.checked; if (!this.checked) hiHide(); save(); });
  window.addEventListener('scroll', hiHide, { passive: true });

  restore(); toForm(); render();
  $('ssHiType').checked = st.hiType; hiWire();
  Promise.all([fontsReady(), loadPhoto()]).then(render);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(render);
  window.HelperShok = { st: st, render: render, drawSheet: drawSheet, setPhoto: function (url) { st.photo = url; st.photoOn = !!url; paintPhoto(); return loadPhoto().then(render); } };   // used by the QA script
})();

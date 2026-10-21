/* Helper — Certificate Maker.
   Pick or upload a background, place text / logo / signature, fill the details one by one or load a table (CSV / Excel)
   and download every certificate in one PDF. Everything is drawn in the browser; nothing is uploaded.
   Pure helpers are exported on window.HelperCert for testing. */
(function () {
  'use strict';

  /* ================= pure helpers ================= */
  function parseTable(text) {
    text = String(text || '').replace(/^﻿/, '');
    var first = text.split(/\r?\n/)[0] || '';
    var delim = first.indexOf('\t') !== -1 ? '\t' : (first.split(';').length > first.split(',').length ? ';' : ',');
    var rows = [], row = [], cur = '', q = false, i, ch;
    for (i = 0; i < text.length; i++) {
      ch = text[i];
      if (q) {
        if (ch === '"') { if (text[i + 1] === '"') { cur += '"'; i++; } else q = false; } else cur += ch;
      } else if (ch === '"') q = true;
      else if (ch === delim) { row.push(cur); cur = ''; }
      else if (ch === '\n' || ch === '\r') { if (ch === '\r' && text[i + 1] === '\n') i++; row.push(cur); cur = ''; rows.push(row); row = []; }
      else cur += ch;
    }
    if (cur !== '' || row.length) { row.push(cur); rows.push(row); }
    return rows.filter(function (r) { return r.some(function (c) { return String(c).trim() !== ''; }); });
  }

  function tableToRecords(table) {
    if (!table.length) return { headers: [], rows: [] };
    var headers = table[0].map(function (h) { return String(h).trim(); });
    var rows = table.slice(1).map(function (r) {
      var o = {}; headers.forEach(function (h, i) { o[h.toLowerCase()] = String(r[i] === undefined ? '' : r[i]).trim(); }); return o;
    });
    return { headers: headers, rows: rows };
  }

  function variablesIn(text) {
    var out = [], re = /\{\{\s*([^}]+?)\s*\}\}/g, m;
    while ((m = re.exec(text || ''))) { var k = m[1]; if (k !== '#' && k.toLowerCase() !== 'today' && out.indexOf(k) === -1) out.push(k); }
    return out;
  }

  /* vars: record keyed by lower-case name. placeholder=true shows «Name» for empty values (editor preview). */
  function resolveText(text, vars, serial, placeholder) {
    return String(text || '').replace(/\{\{\s*([^}]+?)\s*\}\}/g, function (m, k) {
      if (k === '#') return String(serial);
      if (k.toLowerCase() === 'today') return new Date().toLocaleDateString('en-GB');
      var v = vars && vars[k.toLowerCase()];
      if (v !== undefined && v !== '') return v;
      return placeholder ? '«' + k + '»' : '';
    });
  }

  /* measure(str) → width in px. Returns lines that fit maxW; honours manual line breaks. */
  function wrapLines(measure, text, maxW) {
    var lines = [];
    String(text).split(/\r?\n/).forEach(function (para) {
      var words = para.split(/\s+/).filter(Boolean), line = '';
      if (!words.length) { lines.push(''); return; }
      words.forEach(function (w) {
        var t = line ? line + ' ' + w : w;
        if (measure(t) <= maxW || !line) line = t; else { lines.push(line); line = w; }
      });
      lines.push(line);
    });
    return lines;
  }

  function splitParts(n, per) { var out = []; for (var i = 0; i < n; i += per) out.push([i, Math.min(n, i + per)]); return out; }

  window.HelperCert = { parseTable: parseTable, tableToRecords: tableToRecords, variablesIn: variablesIn, resolveText: resolveText, wrapLines: wrapLines, splitParts: splitParts };

  if (typeof document === 'undefined' || !document.getElementById('ceApp')) return;

  /* ================= page ================= */
  var $ = function (id) { return document.getElementById(id); };
  var T = function (en, hi) { return document.documentElement.lang === 'hi' ? hi : en; };
  var esc = function (s) { return String(s).replace(/[&<>"]/g, function (m) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[m]; }); };
  var LONG = 1754; // A4 at 150 dpi
  var MAX_ROWS = 2000;

  var FONTS = [
    ['Playfair Display', 'Playfair (elegant)'], ['Cormorant Garamond', 'Cormorant (classic)'], ['Great Vibes', 'Great Vibes (script)'], ['Poppins', 'Poppins (modern)'],
    ['Noto Sans Devanagari', 'Noto Sans हिंदी'], ['Noto Serif Devanagari', 'Noto Serif हिंदी'], ['Mukta', 'Mukta हिंदी'], ['Hind', 'Hind हिंदी'],
    ['Kalam', 'Kalam (handwriting) हिंदी'], ['Rozha One', 'Rozha One (bold) हिंदी'], ['Yatra One', 'Yatra One (heading) हिंदी'], ['Tiro Devanagari Hindi', 'Tiro हिंदी']
  ];

  /* ---------- built-in backgrounds ---------- */
  var DESIGNS = {
    plain: { en: 'Plain', hi: 'सादा', draw: function (x, W, H, c) { x.fillStyle = '#fff'; x.fillRect(0, 0, W, H); } },
    classic: { en: 'Classic gold', hi: 'क्लासिक', draw: function (x, W, H, c) {
      x.fillStyle = '#fffdf6'; x.fillRect(0, 0, W, H);
      var m = W * 0.03; x.strokeStyle = c; x.lineWidth = W * 0.008; x.strokeRect(m, m, W - 2 * m, H - 2 * m);
      var m2 = m + W * 0.014; x.lineWidth = W * 0.002; x.strokeRect(m2, m2, W - 2 * m2, H - 2 * m2);
      x.fillStyle = c; var s = W * 0.022;
      [[m2, m2], [W - m2, m2], [m2, H - m2], [W - m2, H - m2]].forEach(function (p) { x.beginPath(); x.arc(p[0], p[1], s, 0, 7); x.fill(); x.fillStyle = '#fffdf6'; x.beginPath(); x.arc(p[0], p[1], s * 0.45, 0, 7); x.fill(); x.fillStyle = c; });
    } },
    royal: { en: 'Royal blue', hi: 'रॉयल', draw: function (x, W, H, c) {
      x.fillStyle = '#fff'; x.fillRect(0, 0, W, H); x.fillStyle = c; var b = W * 0.028;
      x.fillRect(0, 0, W, b); x.fillRect(0, H - b, W, b); x.fillRect(0, 0, b, H); x.fillRect(W - b, 0, b, H);
      x.strokeStyle = '#c9a227'; x.lineWidth = W * 0.004; x.strokeRect(b * 1.6, b * 1.6, W - b * 3.2, H - b * 3.2);
      x.fillStyle = '#c9a227'; var t = W * 0.05;
      [[b * 1.6, b * 1.6, 1, 1], [W - b * 1.6, b * 1.6, -1, 1], [b * 1.6, H - b * 1.6, 1, -1], [W - b * 1.6, H - b * 1.6, -1, -1]].forEach(function (p) { x.beginPath(); x.moveTo(p[0], p[1]); x.lineTo(p[0] + p[2] * t, p[1]); x.lineTo(p[0], p[1] + p[3] * t); x.closePath(); x.fill(); });
    } },
    modern: { en: 'Modern bands', hi: 'मॉडर्न', draw: function (x, W, H, c) {
      x.fillStyle = '#fff'; x.fillRect(0, 0, W, H);
      x.fillStyle = c; x.beginPath(); x.moveTo(0, 0); x.lineTo(W * 0.24, 0); x.lineTo(0, H * 0.42); x.closePath(); x.fill();
      x.globalAlpha = 0.35; x.beginPath(); x.moveTo(0, 0); x.lineTo(W * 0.34, 0); x.lineTo(0, H * 0.58); x.closePath(); x.fill();
      x.globalAlpha = 1; x.fillStyle = c; x.beginPath(); x.moveTo(W, H); x.lineTo(W * 0.76, H); x.lineTo(W, H * 0.58); x.closePath(); x.fill();
      x.globalAlpha = 0.35; x.beginPath(); x.moveTo(W, H); x.lineTo(W * 0.66, H); x.lineTo(W, H * 0.42); x.closePath(); x.fill(); x.globalAlpha = 1;
    } },
    green: { en: 'Scalloped', hi: 'स्कैलप', draw: function (x, W, H, c) {
      x.fillStyle = '#f6fbf6'; x.fillRect(0, 0, W, H); x.fillStyle = c; var r = W * 0.012, gap = r * 2.2, i;
      for (i = r; i < W; i += gap) { x.beginPath(); x.arc(i, r, r, 0, 7); x.fill(); x.beginPath(); x.arc(i, H - r, r, 0, 7); x.fill(); }
      for (i = r; i < H; i += gap) { x.beginPath(); x.arc(r, i, r, 0, 7); x.fill(); x.beginPath(); x.arc(W - r, i, r, 0, 7); x.fill(); }
      x.strokeStyle = c; x.lineWidth = W * 0.003; x.strokeRect(W * 0.04, W * 0.04, W * 0.92, H - W * 0.08);
    } },
    minimal: { en: 'Minimal line', hi: 'मिनिमल', draw: function (x, W, H, c) {
      x.fillStyle = '#fff'; x.fillRect(0, 0, W, H); x.strokeStyle = c; x.lineWidth = W * 0.0035; var m = W * 0.045; x.strokeRect(m, m, W - 2 * m, H - 2 * m);
      x.fillStyle = c; x.fillRect(W / 2 - W * 0.06, m - W * 0.004, W * 0.12, W * 0.008);
    } },
    ribbon: { en: 'Top ribbon', hi: 'रिबन', draw: function (x, W, H, c) {
      x.fillStyle = '#fff'; x.fillRect(0, 0, W, H); x.fillStyle = c; x.fillRect(0, 0, W, H * 0.13);
      x.globalAlpha = 0.55; x.fillRect(0, H * 0.13, W, H * 0.012); x.globalAlpha = 1; x.fillRect(0, H * 0.955, W, H * 0.045);
      x.fillStyle = '#e6b800'; x.beginPath(); x.arc(W / 2, H * 0.955, W * 0.045, 0, 7); x.fill(); x.fillStyle = '#fff'; x.beginPath(); x.arc(W / 2, H * 0.955, W * 0.032, 0, 7); x.fill();
      x.fillStyle = '#e6b800'; x.beginPath(); x.arc(W / 2, H * 0.955, W * 0.02, 0, 7); x.fill();
    } }
  };

  /* ---------- starting points (certificate types) ---------- */
  function L(text, x, y, o) { return Object.assign({ kind: 'text', text: text, x: x, y: y, w: 0.8, size: 2.2, font: 'Playfair Display', bold: false, italic: false, color: '#333333', align: 'center', upper: false, spacing: 0 }, o || {}); }
  var PRESETS = [
    { id: 'participation', en: 'Participation', hi: 'सहभागिता', design: 'classic', accent: '#b8962e', orient: 'landscape', layers: [
      L('CERTIFICATE', 0.5, 0.2, { size: 6, bold: true, color: '#b8962e', spacing: 6 }), L('OF PARTICIPATION', 0.5, 0.29, { size: 2.6, spacing: 8 }),
      L('This is proudly presented to', 0.5, 0.41, { size: 1.9, italic: true, color: '#555555' }), L('{{Name}}', 0.5, 0.52, { size: 5.2, font: 'Great Vibes', color: '#1d1d1f' }),
      L('for participating in {{Event}} held on {{Date}} at {{Place}}.', 0.5, 0.65, { size: 2, w: 0.7 }),
      L('Organizer', 0.25, 0.84, { size: 1.7, color: '#555555' }), L('Director', 0.75, 0.84, { size: 1.7, color: '#555555' })] },
    { id: 'achievement', en: 'Achievement / Winner', hi: 'उपलब्धि / विजेता', design: 'royal', accent: '#14346b', orient: 'landscape', layers: [
      L('CERTIFICATE OF ACHIEVEMENT', 0.5, 0.22, { size: 4.4, bold: true, color: '#14346b', spacing: 3 }), L('Awarded to', 0.5, 0.36, { size: 1.9, italic: true, color: '#555555' }),
      L('{{Name}}', 0.5, 0.48, { size: 5, font: 'Playfair Display', bold: true, color: '#1d1d1f' }), L('for securing {{Position}} in {{Event}}', 0.5, 0.62, { size: 2.1, w: 0.7 }),
      L('{{Date}}', 0.5, 0.74, { size: 1.8, color: '#555555' }), L('Signature', 0.5, 0.86, { size: 1.6, color: '#555555' })] },
    { id: 'course', en: 'Course completion', hi: 'कोर्स पूर्णता', design: 'modern', accent: '#0a66c2', orient: 'landscape', layers: [
      L('Certificate of Completion', 0.56, 0.2, { size: 4.6, bold: true, font: 'Poppins', color: '#0a66c2', w: 0.7 }), L('This certifies that', 0.56, 0.34, { size: 1.9, font: 'Poppins', color: '#555555', w: 0.7 }),
      L('{{Name}}', 0.56, 0.46, { size: 4.6, font: 'Playfair Display', bold: true, w: 0.7 }), L('has successfully completed the course', 0.56, 0.58, { size: 1.9, font: 'Poppins', color: '#555555', w: 0.7 }),
      L('{{Course}}', 0.56, 0.66, { size: 3, font: 'Poppins', bold: true, w: 0.7 }), L('Duration: {{Duration}}   ·   Date: {{Date}}', 0.56, 0.76, { size: 1.7, font: 'Poppins', color: '#555555', w: 0.7 }),
      L('Authorised signatory', 0.56, 0.9, { size: 1.5, font: 'Poppins', color: '#777777', w: 0.4 })] },
    { id: 'appreciation', en: 'Appreciation', hi: 'प्रशंसा', design: 'ribbon', accent: '#7a1f5c', orient: 'landscape', layers: [
      L('CERTIFICATE OF APPRECIATION', 0.5, 0.07, { size: 3.6, bold: true, color: '#ffffff', font: 'Poppins', spacing: 3 }), L('Presented to', 0.5, 0.3, { size: 1.9, italic: true, color: '#555555' }),
      L('{{Name}}', 0.5, 0.43, { size: 5.2, font: 'Great Vibes', color: '#7a1f5c' }), L('in appreciation of valuable contribution and dedicated service to {{Event}}.', 0.5, 0.6, { size: 2, w: 0.66 }),
      L('Date: {{Date}}', 0.25, 0.8, { size: 1.6, color: '#555555' }), L('Signature', 0.75, 0.8, { size: 1.6, color: '#555555' })] },
    { id: 'internship', en: 'Internship / Training', hi: 'इंटर्नशिप / प्रशिक्षण', design: 'minimal', accent: '#1d6b3a', orient: 'landscape', layers: [
      L('CERTIFICATE OF TRAINING', 0.5, 0.2, { size: 4, bold: true, font: 'Poppins', color: '#1d6b3a', spacing: 3 }), L('This is to certify that', 0.5, 0.33, { size: 1.9, color: '#555555' }),
      L('{{Name}}', 0.5, 0.45, { size: 4.6, font: 'Playfair Display', bold: true }), L('has completed training in {{Course}} from {{Duration}} with sincerity and good performance.', 0.5, 0.6, { size: 2, w: 0.7 }),
      L('Place: {{Place}}   ·   Date: {{Date}}', 0.5, 0.74, { size: 1.7, color: '#555555' }), L('Authorised signatory', 0.75, 0.88, { size: 1.6, color: '#555555' })] },
    { id: 'hindi', en: 'Hindi participation', hi: 'हिंदी प्रमाण पत्र', design: 'green', accent: '#b45309', orient: 'landscape', layers: [
      L('प्रमाण पत्र', 0.5, 0.2, { size: 7, font: 'Rozha One', color: '#b45309' }), L('यह प्रमाणित किया जाता है कि', 0.5, 0.36, { size: 2.3, font: 'Noto Serif Devanagari', color: '#444444' }),
      L('{{Name}}', 0.5, 0.48, { size: 5, font: 'Yatra One', color: '#1d1d1f' }), L('ने {{Event}} में दिनांक {{Date}} को स्थान {{Place}} पर सक्रिय भागीदारी की।', 0.5, 0.63, { size: 2.3, font: 'Noto Serif Devanagari', w: 0.72 }),
      L('आयोजक', 0.25, 0.84, { size: 2, font: 'Noto Serif Devanagari', color: '#555555' }), L('निदेशक', 0.75, 0.84, { size: 2, font: 'Noto Serif Devanagari', color: '#555555' })] },
    { id: 'attendance', en: 'Attendance / Blank', hi: 'उपस्थिति / खाली', design: 'plain', accent: '#333333', orient: 'portrait', layers: [
      L('ATTENDANCE CERTIFICATE', 0.5, 0.18, { size: 5, bold: true, w: 0.8, font: 'Poppins' }), L('This is to certify that {{Name}} attended {{Event}} on {{Date}}.', 0.5, 0.4, { size: 2.6, w: 0.76, font: 'Poppins' }),
      L('Signature', 0.75, 0.82, { size: 2, color: '#555555', font: 'Poppins' })] }
  ];

  /* ---------- state ---------- */
  var st = {
    design: 'classic', accent: '#b8962e', orient: 'landscape', bgImg: null,
    W: LONG, H: Math.round(LONG / Math.SQRT2), layers: [], sel: null, nid: 1,
    mode: 'single', headers: [], rows: [], single: {}, prev: 0, drag: null, busy: false
  };
  var canvas = $('ceCanvas'), ctx2 = canvas.getContext('2d');

  function uid() { return 'l' + (st.nid++); }
  function layerById(id) { for (var i = 0; i < st.layers.length; i++) if (st.layers[i].id === id) return st.layers[i]; return null; }
  function setSize() {
    if (st.bgImg) { var r = st.bgImg.naturalWidth / st.bgImg.naturalHeight; st.W = r >= 1 ? LONG : Math.round(LONG * r); st.H = r >= 1 ? Math.round(LONG / r) : LONG; }
    else if (st.orient === 'portrait') { st.W = Math.round(LONG / Math.SQRT2); st.H = LONG; } else { st.W = LONG; st.H = Math.round(LONG / Math.SQRT2); }
  }

  /* ---------- drawing ---------- */
  function fontSpec(l, px) { return (l.italic ? 'italic ' : '') + (l.bold ? '700 ' : '400 ') + px + 'px "' + l.font + '", "Noto Sans Devanagari", serif'; }

  function currentVars() {
    if (st.mode === 'bulk' && st.rows.length) return st.rows[Math.min(st.prev, st.rows.length - 1)];
    return st.single;
  }

  function draw(x, W, H, vars, serial, ui) {
    var scale = W / LONG;
    if (st.bgImg) x.drawImage(st.bgImg, 0, 0, W, H); else DESIGNS[st.design].draw(x, W, H, st.accent);
    st.layers.forEach(function (l) {
      if (l.kind === 'image') {
        if (!l.img) return;
        var w = l.w * W, h = w * l.img.naturalHeight / l.img.naturalWidth, left = l.x * W - w / 2, top = l.y * H - h / 2;
        x.drawImage(l.img, left, top, w, h); l._box = { x: left, y: top, w: w, h: h }; return;
      }
      var px = l.size / 100 * W, maxW = l.w * W;
      x.font = fontSpec(l, px); x.fillStyle = l.color; x.textBaseline = 'alphabetic';
      if ('letterSpacing' in x) x.letterSpacing = (l.spacing * scale) + 'px';
      var raw = resolveForDraw(l.text, vars, serial, ui);
      if (l.upper) raw = raw.toUpperCase();
      var lines = wrapLines(function (s) { return x.measureText(s).width; }, raw, maxW), lh = px * 1.3, total = lines.length * lh;
      var top = l.y * H - total / 2, left, widest = 0;
      lines.forEach(function (ln, i) {
        var w = x.measureText(ln).width; widest = Math.max(widest, w);
        var tx = l.align === 'left' ? l.x * W : l.align === 'right' ? l.x * W - w : l.x * W - w / 2;
        x.fillText(ln, tx, top + i * lh + px * 0.95);
      });
      left = l.align === 'left' ? l.x * W : l.align === 'right' ? l.x * W - widest : l.x * W - widest / 2;
      l._box = { x: left, y: top, w: Math.max(widest, px), h: Math.max(total, px) };
      if ('letterSpacing' in x) x.letterSpacing = '0px';
    });
    if (ui && st.sel) {
      var s = layerById(st.sel);
      if (s && s._box) { x.save(); x.strokeStyle = '#0071e3'; x.lineWidth = Math.max(2, W / 600); x.setLineDash([W / 150, W / 220]); x.strokeRect(s._box.x - 8, s._box.y - 8, s._box.w + 16, s._box.h + 16); x.restore(); }
    }
  }
  function resolveForDraw(text, vars, serial, ui) { return resolveText(text, vars, serial, ui && st.mode === 'single' ? true : ui && !(vars && Object.keys(vars).length)); }

  var rafPending = false;
  function render() {
    if (rafPending) return; rafPending = true;
    requestAnimationFrame(function () {
      rafPending = false; setSize();
      if (canvas.width !== st.W || canvas.height !== st.H) { canvas.width = st.W; canvas.height = st.H; }
      draw(ctx2, st.W, st.H, currentVars(), st.mode === 'bulk' ? st.prev + 1 : 1, true);
    });
  }

  var fontCache = {};
  function loadFonts(sample) {
    var jobs = [];
    if (!document.fonts || !document.fonts.load) return Promise.resolve();
    st.layers.forEach(function (l) {
      if (l.kind !== 'text') return;
      var key = [l.font, l.bold, l.italic].join('|');
      if (fontCache[key]) return;
      var spec = (l.italic ? 'italic ' : '') + (l.bold ? '700 ' : '400 ') + '40px "' + l.font + '"';
      jobs.push(document.fonts.load(spec, 'AaBb अआइक ' + (sample || '')).then(function () { fontCache[key] = 1; }, function () {}));
    });
    return Promise.all(jobs);
  }
  function refresh() { loadFonts('').then(render); render(); }

  /* ---------- layers: list + editor ---------- */
  function layerLabel(l) { return l.kind === 'image' ? '🖼 ' + (l.name || T('Picture', 'तस्वीर')) : 'Aa ' + (l.text.replace(/\s+/g, ' ').slice(0, 26) || T('(empty)', '(खाली)')); }

  function renderLayers() {
    var box = $('ceLayers'); box.innerHTML = '';
    st.layers.forEach(function (l) {
      var b = document.createElement('button'); b.type = 'button'; b.className = 'nt-pick'; b.style.padding = '9px 12px';
      b.setAttribute('aria-pressed', l.id === st.sel ? 'true' : 'false');
      b.innerHTML = '<span><b style="font-size:14.5px;font-weight:600">' + esc(layerLabel(l)) + '</b></span>';
      b.addEventListener('click', function () { st.sel = l.id; renderLayers(); renderEditor(); render(); });
      box.appendChild(b);
    });
    if (!st.layers.length) box.innerHTML = '<p class="nt-help" style="margin:0">' + esc(T('No text yet. Add text below.', 'अभी कोई टेक्स्ट नहीं। नीचे से टेक्स्ट जोड़ें।')) + '</p>';
  }

  function renderEditor() {
    var l = layerById(st.sel), box = $('ceEditor');
    box.hidden = !l; if (!l) return;
    $('ceTextWrap').hidden = l.kind !== 'text'; $('ceTextOpts').hidden = l.kind !== 'text'; $('ceImgOpts').hidden = l.kind !== 'image';
    if (l.kind === 'text') {
      $('ceText').value = l.text; $('ceFont').value = l.font; $('ceSize').value = l.size; $('ceSizeV').textContent = l.size.toFixed(1);
      $('ceColor').value = l.color; $('ceWidth').value = Math.round(l.w * 100); $('ceWidthV').textContent = Math.round(l.w * 100) + '%';
      $('ceSpace').value = l.spacing; $('ceSpaceV').textContent = l.spacing;
      document.querySelectorAll('[data-cealign]').forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-cealign') === l.align ? 'true' : 'false'); });
      $('ceBold').setAttribute('aria-pressed', l.bold ? 'true' : 'false'); $('ceItalic').setAttribute('aria-pressed', l.italic ? 'true' : 'false'); $('ceUpper').setAttribute('aria-pressed', l.upper ? 'true' : 'false');
    } else { $('ceImgW').value = Math.round(l.w * 100); $('ceImgWV').textContent = Math.round(l.w * 100) + '%'; }
    $('ceX').value = Math.round(l.x * 100); $('ceY').value = Math.round(l.y * 100);
    renderVarChips();
  }

  function renderVarChips() {
    var box = $('ceVarChips'); box.innerHTML = '';
    var names = st.mode === 'bulk' && st.headers.length ? st.headers : ['Name', 'Event', 'Date', 'Place', 'Course', 'Position'];
    var title = document.createElement('span'); title.className = 'nt-help'; title.style.margin = '0 4px 0 0'; title.textContent = T('Insert detail:', 'जानकारी जोड़ें:'); box.appendChild(title);
    names.forEach(function (n) {
      var c = document.createElement('button'); c.type = 'button'; c.className = 'nt-chip'; c.style.cssText = 'border:0;cursor:pointer'; c.textContent = '{{' + n + '}}';
      c.addEventListener('click', function () {
        var l = layerById(st.sel); if (!l || l.kind !== 'text') return;
        var ta = $('ceText'), s = ta.selectionStart || ta.value.length, e = ta.selectionEnd || s;
        ta.value = ta.value.slice(0, s) + '{{' + n + '}}' + ta.value.slice(e); l.text = ta.value; afterTextChange();
      });
      box.appendChild(c);
    });
  }

  function afterTextChange() { renderLayers(); renderSingleForm(); refresh(); }

  function addText() {
    var l = L(T('New text', 'नया टेक्स्ट'), 0.5, 0.5, { id: uid() }); st.layers.push(l); st.sel = l.id; renderLayers(); renderEditor(); refresh();
    var ta = $('ceText'); ta.focus(); ta.select();
  }
  function addImage(file) {
    if (!file) return;
    var url = URL.createObjectURL(file), img = new Image();
    img.onload = function () {
      var l = { kind: 'image', id: uid(), img: img, name: (file.name || '').slice(0, 20), x: 0.5, y: 0.5, w: 0.18 }; st.layers.push(l); st.sel = l.id; renderLayers(); renderEditor(); render();
    };
    img.src = url;
  }
  function sel() { return layerById(st.sel); }
  function bindRange(id, valId, fn) { var el = $(id); el.addEventListener('input', function () { var l = sel(); if (!l) return; fn(l, +el.value); if (valId) $(valId).textContent = el.value + (valId === 'ceWidthV' || valId === 'ceImgWV' ? '%' : ''); render(); }); }

  $('ceText').addEventListener('input', function () { var l = sel(); if (l && l.kind === 'text') { l.text = $('ceText').value; afterTextChange(); } });
  var fsel = $('ceFont'); FONTS.forEach(function (f) { var o = document.createElement('option'); o.value = f[0]; o.textContent = f[1]; fsel.appendChild(o); });
  fsel.addEventListener('change', function () { var l = sel(); if (l) { l.font = fsel.value; refresh(); } });
  bindRange('ceSize', 'ceSizeV', function (l, v) { l.size = v; $('ceSizeV').textContent = v.toFixed(1); });
  bindRange('ceWidth', 'ceWidthV', function (l, v) { l.w = v / 100; });
  bindRange('ceSpace', 'ceSpaceV', function (l, v) { l.spacing = v; });
  bindRange('ceImgW', 'ceImgWV', function (l, v) { l.w = v / 100; });
  $('ceColor').addEventListener('input', function () { var l = sel(); if (l) { l.color = $('ceColor').value; render(); } });
  $('ceX').addEventListener('input', function () { var l = sel(); if (l) { l.x = Math.max(0, Math.min(1, $('ceX').value / 100)); render(); } });
  $('ceY').addEventListener('input', function () { var l = sel(); if (l) { l.y = Math.max(0, Math.min(1, $('ceY').value / 100)); render(); } });
  document.querySelectorAll('[data-cealign]').forEach(function (b) { b.addEventListener('click', function () { var l = sel(); if (l) { l.align = b.getAttribute('data-cealign'); renderEditor(); render(); } }); });
  [['ceBold', 'bold'], ['ceItalic', 'italic'], ['ceUpper', 'upper']].forEach(function (p) { $(p[0]).addEventListener('click', function () { var l = sel(); if (l) { l[p[1]] = !l[p[1]]; renderEditor(); refresh(); } }); });
  $('ceAddText').addEventListener('click', addText);
  $('ceAddImg').addEventListener('click', function () { $('ceImgFile').click(); });
  $('ceImgFile').addEventListener('change', function () { addImage(this.files[0]); this.value = ''; });
  $('ceDel').addEventListener('click', function () { st.layers = st.layers.filter(function (l) { return l.id !== st.sel; }); st.sel = st.layers.length ? st.layers[st.layers.length - 1].id : null; renderLayers(); renderEditor(); renderSingleForm(); render(); });
  $('ceDup').addEventListener('click', function () { var l = sel(); if (!l) return; var c = Object.assign({}, l, { id: uid(), x: Math.min(1, l.x + 0.03), y: Math.min(1, l.y + 0.04) }); st.layers.push(c); st.sel = c.id; renderLayers(); renderEditor(); render(); });
  $('ceUp').addEventListener('click', function () { var i = st.layers.indexOf(sel()); if (i > -1 && i < st.layers.length - 1) { var t = st.layers[i]; st.layers[i] = st.layers[i + 1]; st.layers[i + 1] = t; renderLayers(); render(); } });
  $('ceDown').addEventListener('click', function () { var i = st.layers.indexOf(sel()); if (i > 0) { var t = st.layers[i]; st.layers[i] = st.layers[i - 1]; st.layers[i - 1] = t; renderLayers(); render(); } });

  /* ---------- drag on the preview ---------- */
  function pt(e) { var r = canvas.getBoundingClientRect(); return { x: (e.clientX - r.left) / r.width * st.W, y: (e.clientY - r.top) / r.height * st.H }; }
  function hit(p) {
    for (var i = st.layers.length - 1; i >= 0; i--) { var b = st.layers[i]._box; if (b && p.x >= b.x - 10 && p.x <= b.x + b.w + 10 && p.y >= b.y - 10 && p.y <= b.y + b.h + 10) return st.layers[i]; }
    return null;
  }
  canvas.addEventListener('pointerdown', function (e) {
    var p = pt(e), l = hit(p); if (!l) { st.sel = null; renderLayers(); renderEditor(); render(); return; }
    st.sel = l.id; st.drag = { id: l.id, dx: p.x - l.x * st.W, dy: p.y - l.y * st.H };
    canvas.setPointerCapture(e.pointerId); renderLayers(); renderEditor(); render();
  });
  canvas.addEventListener('pointermove', function (e) {
    if (!st.drag) { canvas.style.cursor = hit(pt(e)) ? 'grab' : 'default'; return; }
    var l = layerById(st.drag.id), p = pt(e); if (!l) return;
    l.x = Math.max(0, Math.min(1, (p.x - st.drag.dx) / st.W)); l.y = Math.max(0, Math.min(1, (p.y - st.drag.dy) / st.H));
    $('ceX').value = Math.round(l.x * 100); $('ceY').value = Math.round(l.y * 100); render();
  });
  ['pointerup', 'pointercancel'].forEach(function (ev) { canvas.addEventListener(ev, function () { st.drag = null; }); });

  /* ---------- design chooser ---------- */
  function renderDesigns() {
    var box = $('ceDesigns'); box.innerHTML = '';
    Object.keys(DESIGNS).forEach(function (id) {
      var b = document.createElement('button'); b.type = 'button'; b.className = 'nt-pick'; b.style.cssText = 'flex-direction:column;align-items:stretch;padding:8px;gap:6px';
      b.setAttribute('aria-pressed', !st.bgImg && st.design === id ? 'true' : 'false');
      var c = document.createElement('canvas'); c.width = 220; c.height = 156; c.style.cssText = 'width:100%;height:auto;border-radius:8px;box-shadow:0 0 0 .5px rgba(0,0,0,.2)';
      DESIGNS[id].draw(c.getContext('2d'), 220, 156, st.accent); b.appendChild(c);
      var s = document.createElement('small'); s.style.textAlign = 'center'; s.textContent = T(DESIGNS[id].en, DESIGNS[id].hi); b.appendChild(s);
      b.addEventListener('click', function () { st.bgImg = null; st.design = id; $('ceBgName').textContent = ''; renderDesigns(); render(); });
      box.appendChild(b);
    });
  }
  $('ceAccent').addEventListener('input', function () { st.accent = $('ceAccent').value; renderDesigns(); render(); });
  document.querySelectorAll('[data-ceorient]').forEach(function (b) {
    b.addEventListener('click', function () {
      st.orient = b.getAttribute('data-ceorient'); document.querySelectorAll('[data-ceorient]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
      if (!st.bgImg) { var oldW = st.W; setSize(); } render();
    });
  });
  $('ceBgBtn').addEventListener('click', function () { $('ceBgFile').click(); });
  $('ceBgFile').addEventListener('change', function () {
    var f = this.files[0]; this.value = ''; if (!f) return;
    var url = URL.createObjectURL(f), img = new Image();
    img.onload = function () { st.bgImg = img; $('ceBgName').textContent = '✓ ' + (f.name || '').slice(0, 30); renderDesigns(); render(); };
    img.onerror = function () { alert(T('This image could not be opened.', 'यह इमेज खुल नहीं सकी।')); };
    img.src = url;
  });
  $('ceBgClear').addEventListener('click', function () { st.bgImg = null; $('ceBgName').textContent = ''; renderDesigns(); render(); });

  function loadPreset(id) {
    var p = PRESETS.filter(function (x) { return x.id === id; })[0]; if (!p) return;
    st.design = p.design; st.accent = p.accent; st.orient = p.orient; st.bgImg = null; $('ceAccent').value = p.accent; $('ceBgName').textContent = '';
    document.querySelectorAll('[data-ceorient]').forEach(function (x) { x.setAttribute('aria-pressed', x.getAttribute('data-ceorient') === p.orient ? 'true' : 'false'); });
    var keepImgs = st.layers.filter(function (l) { return l.kind === 'image'; });
    st.layers = p.layers.map(function (l) { return Object.assign({}, l, { id: uid() }); }).concat(keepImgs);
    st.sel = st.layers[0] ? st.layers[0].id : null;
    renderDesigns(); renderLayers(); renderEditor(); renderSingleForm(); refresh();
  }
  var psel = $('cePreset'); PRESETS.forEach(function (p) { var o = document.createElement('option'); o.value = p.id; o.textContent = p.en + ' / ' + p.hi; psel.appendChild(o); });
  psel.addEventListener('change', function () { loadPreset(psel.value); });

  /* ---------- data: single + bulk ---------- */
  function allVars() {
    var v = [];
    st.layers.forEach(function (l) { if (l.kind === 'text') variablesIn(l.text).forEach(function (n) { if (v.indexOf(n) === -1) v.push(n); }); });
    return v;
  }
  function renderSingleForm() {
    var box = $('ceSingle'); box.innerHTML = ''; var names = allVars();
    if (!names.length) { box.innerHTML = '<p class="nt-help" style="margin:0">' + esc(T('Write details like {{Name}} inside your text to make them fill-able here.', 'अपने टेक्स्ट में {{Name}} जैसी जानकारी लिखें, तब वह यहाँ भरने के लिए दिखेगी।')) + '</p>'; return; }
    names.forEach(function (n) {
      var w = document.createElement('div'); w.className = 'nt-f'; var l = document.createElement('label'); l.textContent = n; w.appendChild(l);
      var i = document.createElement('input'); i.type = 'text'; i.value = st.single[n.toLowerCase()] || ''; i.placeholder = n;
      i.addEventListener('input', function () { st.single[n.toLowerCase()] = i.value; render(); }); w.appendChild(i); box.appendChild(w);
    });
  }

  function setMode(m) {
    st.mode = m; document.querySelectorAll('[data-cemode]').forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-cemode') === m ? 'true' : 'false'); });
    $('ceSingleBox').hidden = m !== 'single'; $('ceBulkBox').hidden = m !== 'bulk'; $('ceRowNav').hidden = !(m === 'bulk' && st.rows.length);
    renderVarChips(); renderExportInfo(); render();
  }
  document.querySelectorAll('[data-cemode]').forEach(function (b) { b.addEventListener('click', function () { setMode(b.getAttribute('data-cemode')); }); });

  function setTable(table) {
    var rec = tableToRecords(table); st.headers = rec.headers; st.rows = rec.rows.slice(0, MAX_ROWS); st.prev = 0;
    var tbl = $('ceTable');
    if (!rec.headers.length) { tbl.innerHTML = ''; $('ceDataInfo').textContent = T('No data found.', 'कोई डेटा नहीं मिला।'); return; }
    var h = '<table class="nt-tbl"><thead><tr><th>#</th>' + rec.headers.map(function (x) { return '<th>' + esc(x) + '</th>'; }).join('') + '</tr></thead><tbody>';
    rec.rows.slice(0, 6).forEach(function (r, i) { h += '<tr><td>' + (i + 1) + '</td>' + rec.headers.map(function (x) { return '<td>' + esc(r[x.toLowerCase()] || '') + '</td>'; }).join('') + '</tr>'; });
    tbl.innerHTML = h + '</tbody></table>';
    var extra = rec.rows.length > MAX_ROWS ? ' ' + T('(only the first ' + MAX_ROWS + ' rows are used)', '(केवल पहली ' + MAX_ROWS + ' पंक्तियाँ ली गईं)') : '';
    $('ceDataInfo').textContent = st.rows.length + ' ' + T('rows loaded', 'पंक्तियाँ मिलीं') + extra;
    var missing = allVars().filter(function (n) { return rec.headers.map(function (x) { return x.toLowerCase(); }).indexOf(n.toLowerCase()) === -1; });
    var m = $('ceMissing'); m.hidden = !missing.length;
    m.querySelector('span').textContent = T('These details are in your text but not in the table columns: ', 'ये जानकारी आपके टेक्स्ट में है पर टेबल के कॉलम में नहीं: ') + missing.join(', ');
    $('ceRowNav').hidden = !(st.mode === 'bulk' && st.rows.length); updateRowNav(); renderVarChips(); renderExportInfo(); render();
  }
  function updateRowNav() { $('ceRowLbl').textContent = T('Row ', 'पंक्ति ') + (st.prev + 1) + ' / ' + st.rows.length; }
  $('cePrevRow').addEventListener('click', function () { if (st.rows.length) { st.prev = (st.prev - 1 + st.rows.length) % st.rows.length; updateRowNav(); render(); } });
  $('ceNextRow').addEventListener('click', function () { if (st.rows.length) { st.prev = (st.prev + 1) % st.rows.length; updateRowNav(); render(); } });

  function loadScript(src) {
    return new Promise(function (res, rej) { var s = document.createElement('script'); s.src = src; s.onload = res; s.onerror = function () { rej(new Error('load ' + src)); }; document.head.appendChild(s); });
  }
  $('ceDataFile').addEventListener('change', function () {
    var f = this.files[0]; this.value = ''; if (!f) return;
    if (/\.(xlsx|xls)$/i.test(f.name)) {
      var rd = new FileReader();
      rd.onload = function () {
        (window.XLSX ? Promise.resolve() : loadScript('https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js')).then(function () {
          var wb = XLSX.read(new Uint8Array(rd.result), { type: 'array' }), ws = wb.Sheets[wb.SheetNames[0]];
          setTable(XLSX.utils.sheet_to_json(ws, { header: 1, raw: false, defval: '' }));
        }).catch(function () { $('ceDataInfo').textContent = T('Could not read this Excel file (internet is needed once). Save it as CSV and try again.', 'यह Excel फ़ाइल नहीं पढ़ी जा सकी (एक बार इंटरनेट चाहिए)। इसे CSV में सेव करके दोबारा आज़माएँ।'); });
      };
      rd.readAsArrayBuffer(f);
    } else {
      var r2 = new FileReader(); r2.onload = function () { setTable(parseTable(r2.result)); }; r2.readAsText(f);
    }
  });
  $('cePaste').addEventListener('input', function () { setTable(parseTable($('cePaste').value)); });
  $('ceSample').addEventListener('click', function () {
    var names = allVars(); if (!names.length) names = ['Name', 'Event', 'Date'];
    var csv = names.join(',') + '\n' + [1, 2, 3].map(function (i) { return names.map(function (n) { return n.toLowerCase() === 'name' ? 'Person ' + i : n.toLowerCase() === 'date' ? '01/01/2026' : n + ' ' + i; }).join(','); }).join('\n') + '\n';
    var a = document.createElement('a'); a.href = URL.createObjectURL(new Blob(['﻿' + csv], { type: 'text/csv' })); a.download = 'certificate-data-sample.csv'; document.body.appendChild(a); a.click(); a.remove();
  });

  /* ---------- export ---------- */
  function exportPx() { return +$('ceQuality').value; }
  function renderExportInfo() {
    var n = st.mode === 'bulk' ? st.rows.length : 1, per = Math.max(1, +$('cePer').value || 100), parts = splitParts(n, per).length;
    $('ceCount').textContent = n ? n + ' ' + T(n === 1 ? 'certificate' : 'certificates', 'प्रमाण पत्र') + (parts > 1 ? ' · ' + parts + ' PDF (ZIP)' : ' · 1 PDF') : T('Load your data first', 'पहले अपना डेटा लोड करें');
    updateGate();
  }
  function updateGate() {
    var ok = $('ceAgree').checked && !st.busy && (st.mode === 'single' || st.rows.length > 0);
    $('ceGo').disabled = !ok; $('cePng').disabled = !$('ceAgree').checked || st.busy;
  }
  $('ceAgree').addEventListener('change', updateGate);
  $('ceQuality').addEventListener('change', renderExportInfo); $('cePer').addEventListener('input', renderExportInfo);

  function renderOne(vars, serial, px) {
    var ratio = st.W / st.H, W = ratio >= 1 ? px : Math.round(px * ratio), H = ratio >= 1 ? Math.round(px / ratio) : px;
    var c = document.createElement('canvas'); c.width = W; c.height = H; draw(c.getContext('2d'), W, H, vars, serial, false); return c;
  }
  function pageMm() { var r = st.W / st.H; return r >= 1 ? [297, 297 / r] : [297 * r, 297]; }
  function tick() { return new Promise(function (r) { setTimeout(r, 0); }); }
  function setProgress(f, msg) { $('ceProg').hidden = false; $('ceProg').querySelector('i').style.width = Math.round(f * 100) + '%'; $('ceProgLbl').hidden = false; $('ceProgLbl').textContent = msg; }

  function allSample() { return st.rows.slice(0, 50).map(function (r) { return Object.keys(r).map(function (k) { return r[k]; }).join(' '); }).join(' ') + ' ' + Object.keys(st.single).map(function (k) { return st.single[k]; }).join(' '); }

  async function generate() {
    if (st.busy) return; st.busy = true; updateGate();
    try {
      await (window.jspdf ? Promise.resolve() : loadScript('https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js'));
      await loadFonts(allSample());
      var rows = st.mode === 'bulk' ? st.rows : [st.single], per = Math.max(1, +$('cePer').value || 100), parts = splitParts(rows.length, per), mm = pageMm(), px = exportPx(), files = [], done = 0;
      for (var p = 0; p < parts.length; p++) {
        var pdf = new window.jspdf.jsPDF({ orientation: mm[0] >= mm[1] ? 'l' : 'p', unit: 'mm', format: mm });
        for (var i = parts[p][0]; i < parts[p][1]; i++) {
          if (i > parts[p][0]) pdf.addPage(mm, mm[0] >= mm[1] ? 'l' : 'p');
          var c = renderOne(rows[i], i + 1, px);
          pdf.addImage(c.toDataURL('image/jpeg', 0.92), 'JPEG', 0, 0, mm[0], mm[1], undefined, 'FAST');
          done++; setProgress(done / rows.length, T('Making certificates… ', 'प्रमाण पत्र बन रहे हैं… ') + done + ' / ' + rows.length);
          if (done % 3 === 0) await tick();
        }
        files.push({ name: parts.length > 1 ? 'certificates-part-' + (p + 1) + '.pdf' : 'certificates.pdf', blob: pdf.output('blob') });
      }
      if (files.length === 1) save(files[0].blob, files[0].name);
      else {
        await (window.JSZip ? Promise.resolve() : loadScript('https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js'));
        var zip = new JSZip(); files.forEach(function (f) { zip.file(f.name, f.blob); });
        save(await zip.generateAsync({ type: 'blob' }), 'certificates.zip');
      }
      setProgress(1, T('Done. Your download has started.', 'हो गया। आपका डाउनलोड शुरू हो गया है।'));
    } catch (e) {
      if (window.console) console.error('certificate export failed', e);
      setProgress(0, T('Something went wrong. Try fewer certificates per PDF or lower quality.', 'कुछ गड़बड़ हुई। हर PDF में कम प्रमाण पत्र रखें या क्वालिटी घटाएँ।'));
    }
    st.busy = false; updateGate();
  }
  function save(blob, name) { var a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = name; document.body.appendChild(a); a.click(); a.remove(); setTimeout(function () { URL.revokeObjectURL(a.href); }, 5000); }
  $('ceGo').addEventListener('click', generate);
  $('cePng').addEventListener('click', function () {
    loadFonts(allSample()).then(function () { var c = renderOne(currentVars(), st.mode === 'bulk' ? st.prev + 1 : 1, exportPx()); c.toBlob(function (b) { save(b, 'certificate.png'); }); });
  });

  window.addEventListener('helper:lang', function () { renderLayers(); renderSingleForm(); renderExportInfo(); updateRowNav(); });

  /* ---------- start ---------- */
  renderDesigns(); loadPreset('participation'); renderExportInfo(); setMode('single');
  if (window.lucide) lucide.createIcons();
})();

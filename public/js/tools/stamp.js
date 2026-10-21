/* Helper — Stamp Typing (UI). Templates come from stamp-data.js. Everything stays in the browser. */
(function () {
  'use strict';
  if (typeof document === 'undefined' || !document.getElementById('stApp') || !window.StampData) return;

  var D = window.StampData, TPL = D.templates, esc = D.esc;
  var $ = function (id) { return document.getElementById(id); };
  var T = function (en, hi) { return document.documentElement.lang === 'hi' ? hi : en; };

  var GROUPS = [
    ['agreement', 'Agreements', 'अनुबंध'], ['affidavit', 'Affidavits', 'शपथ पत्र'],
    ['declaration', 'Declarations & NOC', 'घोषणा व NOC'], ['receipt', 'Receipts', 'रसीद']
  ];
  var FONTS = [
    ['Noto Sans Devanagari', 'Noto Sans (clear)'], ['Mukta', 'Mukta'], ['Hind', 'Hind'],
    ['Noto Serif Devanagari', 'Noto Serif (formal)'], ['Tiro Devanagari Hindi', 'Tiro (book style)'], ['Times New Roman', 'Times New Roman (English)']
  ];

  var st = { paper: 'a4', orient: 'p', margin: 'normal', chosen: false, step: 1, id: TPL[0].id, v: {}, lang: 'hi', font: 'Noto Sans Devanagari', fs: 13, lh: 1.7, gap: 0, edited: false };

  function tpl() { return TPL.filter(function (t) { return t.id === st.id; })[0]; }
  function lbl(o, k) { return document.documentElement.lang === 'hi' ? (o[k + 'Hi'] || o.hi || o.en) : o.en; }
  function name(t) { return document.documentElement.lang === 'hi' ? t.hi : t.en; }

  /* ---- template list ---- */
  function renderList() {
    var q = ($('stSearch').value || '').toLowerCase().trim(), box = $('stList'); box.innerHTML = '';
    GROUPS.forEach(function (g) {
      var items = TPL.filter(function (t) {
        return t.group === g[0] && (!q || (t.en + ' ' + t.hi + ' ' + t.d_en + ' ' + t.d_hi).toLowerCase().indexOf(q) !== -1);
      });
      if (!items.length) return;
      var h = document.createElement('div'); h.className = 'st-gh';
      h.textContent = T(g[1], g[2]); box.appendChild(h);
      var wrap = document.createElement('div'); wrap.className = 'st-grid';
      items.forEach(function (t) {
        var b = document.createElement('button'); b.type = 'button'; b.className = 'nt-pick';
        b.setAttribute('aria-pressed', t.id === st.id ? 'true' : 'false');
        b.innerHTML = '<span class="ic">' + t.icon + '</span><span><b>' + esc(name(t)) + '</b><small>' + esc(T(t.d_en, t.d_hi)) + '</small></span>';
        b.addEventListener('click', function () { st.id = t.id; st.edited = false; st.chosen = true; renderList(); renderForm(); renderDoc(); goStep(2); });
        wrap.appendChild(b);
      });
      box.appendChild(wrap);
    });
    if (!box.children.length) box.innerHTML = '<p class="nt-help">' + esc(T('No template found.', 'कोई टेम्पलेट नहीं मिला।')) + '</p>';
  }

  /* ---- form (grouped into sections; the first is open, the rest open on click) ---- */
  var timer = null;
  function onChange() { clearTimeout(timer); timer = setTimeout(renderDoc, 140); updateCounters(); }

  var SEC_TITLES = { prop: ['Property & terms', 'संपत्ति व शर्तें'], wit: ['Witnesses', 'गवाह'] };
  function sections(t) {
    var out = [], cur = null;
    t.fields.forEach(function (f) {
      var fresh = false, title;
      if (f.gen) { fresh = true; title = [f.gen, f.genHi]; }
      else if (!cur || f.sep) { fresh = true; title = SEC_TITLES[f.group] || (cur ? ['More details', 'और जानकारी'] : ['Basics', 'मूल जानकारी']); }
      if (fresh) { cur = { title: title, fields: [] }; out.push(cur); }
      cur.fields.push(f);
    });
    return out;
  }
  function isText(f) { return f.t !== 'select'; }

  function makeField(f) {
    if (st.v[f.k] === undefined) st.v[f.k] = f.def !== undefined ? f.def : (f.t === 'select' ? f.opts[0][0] : '');
    var wrap = document.createElement('div'); wrap.className = 'nt-f';
    var l = document.createElement('label'); l.textContent = T(f.en, f.hi); l.htmlFor = 'stf_' + f.k; wrap.appendChild(l);
    var el;
    if (f.t === 'textarea') { el = document.createElement('textarea'); el.rows = f.rows || 3; }
    else if (f.t === 'select') {
      el = document.createElement('select');
      f.opts.forEach(function (o) { var op = document.createElement('option'); op.value = o[0]; op.textContent = o[1]; el.appendChild(op); });
    } else { el = document.createElement('input'); el.type = f.t === 'number' ? 'number' : f.t === 'date' ? 'date' : 'text'; if (f.t === 'number') { el.min = 0; el.inputMode = 'numeric'; } }
    el.id = 'stf_' + f.k; if (f.ph && f.t !== 'select' && f.t !== 'date') el.placeholder = f.ph;
    el.value = st.v[f.k];
    el.addEventListener('input', function () { st.v[f.k] = el.value; onChange(); });
    el.addEventListener('change', function () { st.v[f.k] = el.value; onChange(); });
    wrap.appendChild(el); return wrap;
  }

  function renderForm() {
    var t = tpl(), box = $('stForm'); box.innerHTML = '';
    $('stFormTitle').textContent = name(t);
    var secs = sections(t);
    secs.forEach(function (sec, i) {
      var d = document.createElement('details'); d.className = 'acc'; if (i === 0) d.open = true;
      var sm = document.createElement('summary');
      sm.innerHTML = '<i data-lucide="chevron-right"></i><span>' + esc(T(sec.title[0], sec.title[1])) + '</span><span class="pill" data-cnt></span>';
      d.appendChild(sm);
      var body = document.createElement('div'); body.className = 'acc-b';
      sec.fields.forEach(function (f) { body.appendChild(makeField(f)); });
      d._fields = sec.fields; d.appendChild(body); box.appendChild(d);
    });
    updateCounters();
    if (window.lucide) lucide.createIcons();
  }

  function updateCounters() {
    document.querySelectorAll('#stForm .acc').forEach(function (d) {
      var fs = (d._fields || []).filter(isText), n = fs.filter(function (f) { return String(st.v[f.k] || '').trim() !== ''; }).length;
      var pill = d.querySelector('[data-cnt]'); if (!pill) return;
      pill.textContent = fs.length ? n + ' / ' + fs.length : '✓';
      pill.classList.toggle('full', fs.length > 0 && n === fs.length);
    });
  }

  /* ---- steps ---- */
  function goStep(n) {
    if (n > 1 && !st.chosen) n = 1;
    st.step = n;
    ['stP1', 'stP2', 'stP3'].forEach(function (id, i) { $(id).hidden = i + 1 !== n; });
    $('stLayout').classList.toggle('one', n === 1);
    document.querySelectorAll('.st-step').forEach(function (b) {
      var k = +b.getAttribute('data-step');
      if (k === n) b.setAttribute('aria-current', 'step'); else b.removeAttribute('aria-current');
      b.classList.toggle('done', st.chosen && k < n);
      b.disabled = k > 1 && !st.chosen;
    });
    var top = $('stApp').getBoundingClientRect().top + window.pageYOffset - 70;
    if (window.pageYOffset > top) window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
    if (window.lucide) lucide.createIcons();
  }
  document.querySelectorAll('.st-step').forEach(function (b) { b.addEventListener('click', function () { goStep(+b.getAttribute('data-step')); }); });
  document.querySelectorAll('[data-go]').forEach(function (b) { b.addEventListener('click', function () { goStep(+b.getAttribute('data-go')); }); });

  /* ---- document ---- */
  function blocksToHtml(blocks) {
    var n = 0, out = '';
    blocks.forEach(function (b) {
      if (!b) return;
      if (b.t !== 'li') n = 0;
      switch (b.t) {
        case 'title': out += '<h2 class="d-title">' + b.x + '</h2>'; break;
        case 'title2': out += '<h3 class="d-title2">' + b.x + '</h3>'; break;
        case 'center': out += '<p class="d-center">' + b.x + '</p>'; break;
        case 'right': out += '<p class="d-right">' + b.x + '</p>'; break;
        case 'li': n++; out += '<p class="d-li"><span class="n">' + n + '.</span><span class="t">' + b.x + '</span></p>'; break;
        case 'sign':
          out += '<div class="d-sign">' + b.cols.map(function (c) { return '<div class="c"><div class="line"></div><div class="l">' + c.l + '</div>' + (c.n ? '<div class="nm">' + c.n + '</div>' : '') + '</div>'; }).join('') + '</div>'; break;
        default: out += '<p>' + b.x + '</p>';
      }
    });
    return out;
  }

  function docCss(forOutput) {
    return '.d-sec{font-family:"' + st.font + '","Noto Sans Devanagari","Times New Roman",serif;font-size:' + st.fs + 'pt;line-height:' + st.lh + ';color:#000}' +
      '.d-sec p{margin:0 0 .55em;text-align:justify}' +
      '.d-title{text-align:center;font-size:1.25em;margin:0 0 .9em;text-decoration:underline;text-underline-offset:4px}' +
      '.d-title2{text-align:center;font-size:1.05em;margin:1.1em 0 .5em}' +
      '.d-center{text-align:center!important;font-weight:700}.d-right{text-align:right!important;font-weight:700}' +
      '.d-li{display:flex;gap:.5em}.d-li .n{flex:none;min-width:1.6em}.d-li .t{flex:1;text-align:justify}' +
      '.blank{letter-spacing:1px;color:#555}' +
      '.d-sign{display:flex;justify-content:space-between;gap:30px;margin-top:2.6em;page-break-inside:avoid}.d-sign .c{flex:1;text-align:center}' +
      '.d-sign .line{border-top:1px solid #000;margin:0 10% .3em}.d-sign .l{font-weight:700}' +
      '.d-gap{height:' + st.gap + 'cm}.d-break{page-break-before:always;break-before:page}';
  }

  function buildHtml() {
    var t = tpl(), langs = st.lang === 'both' ? ['hi', 'en'] : [st.lang], html = '';
    langs.forEach(function (L, i) {
      html += '<div class="d-sec' + (i ? ' d-break' : '') + '"><div class="d-gap"></div>' + blocksToHtml(t.build(st.v, L)) + '</div>';
    });
    return html;
  }

  function renderDoc() {
    var doc = $('stDoc');
    var sheet = $('stCss'); if (!sheet) { sheet = document.createElement('style'); sheet.id = 'stCss'; document.head.appendChild(sheet); }
    sheet.textContent = docCss(false) + '#stDoc .d-break{border-top:2px dashed #c7c7cc;margin-top:28px;padding-top:28px}#stDoc .d-gap{background:repeating-linear-gradient(135deg,#f2f2f7,#f2f2f7 6px,#fff 6px,#fff 12px);border-radius:8px;display:' + (st.gap > 0 ? 'block' : 'none') + '}';
    ensureFont();
    doc.innerHTML = buildHtml(); st.edited = false; $('stEdited').hidden = true;
  }
  function ensureFont() {
    var id = 'stFont'; var l = $(id); if (l) return;
    l = document.createElement('link'); l.id = id; l.rel = 'stylesheet';
    l.href = 'https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;700&family=Mukta:wght@400;700&family=Hind:wght@400;700&family=Noto+Serif+Devanagari:wght@400;700&family=Tiro+Devanagari+Hindi&display=swap';
    document.head.appendChild(l);
  }

  /* ---- paper ---- */
  var PAPERS = { a4: ['A4', 210, 297], a3: ['A3', 297, 420], a5: ['A5', 148, 210], legal: ['Legal', 215.9, 355.6], foolscap: ['Foolscap', 210, 330], letter: ['Letter', 215.9, 279.4] };
  var MARGINS = { normal: [1.8, 2, 2, 2.5], narrow: [1.2, 1.2, 1.2, 1.5], wide: [2.5, 3, 2.5, 3] }; // top, right, bottom, left (cm)
  function spec() {
    var p = PAPERS[st.paper], land = st.orient === 'l', m = MARGINS[st.margin];
    return { name: p[0], w: land ? p[2] : p[1], h: land ? p[1] : p[2], m: m, land: land };
  }
  function pageCss(sp) { return '@page{size:' + sp.w + 'mm ' + sp.h + 'mm;margin:' + sp.m[0] + 'cm ' + sp.m[1] + 'cm ' + sp.m[2] + 'cm ' + sp.m[3] + 'cm}'; }
  function paperInfo() { var sp = spec(); $('stPaperInfo').textContent = sp.name + ' · ' + sp.w + ' × ' + sp.h + ' mm · ' + (sp.land ? T('Landscape', 'आड़ा') : T('Portrait', 'खड़ा')); }

  /* heights (px) of blocks → pages that never split a block (a block taller than a page gets a page of its own). */
  function paginate(heights, pageH) {
    var pages = [[]], used = 0;
    heights.forEach(function (h, i) {
      if (used + h > pageH && pages[pages.length - 1].length) { pages.push([]); used = 0; }
      pages[pages.length - 1].push(i); used += h;
    });
    return pages;
  }
  window.StampPaginate = paginate;

  /* ---- output ---- */
  function outputHtml() { return $('stDoc').innerHTML; }

  function printDoc() {
    var fr = document.createElement('iframe'); fr.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0';
    document.body.appendChild(fr);
    var css = pageCss(spec()) + 'html,body{margin:0}.d-gap{background:none!important}.d-break{border:0!important;margin:0!important;padding:0!important}' + docCss(true);
    fr.srcdoc = '<!doctype html><html><head><meta charset="utf-8"><link href="' + $('stFont').href + '" rel="stylesheet"><style>' + css + '</style></head><body>' + outputHtml() +
      '<script>document.fonts.ready.then(function(){setTimeout(function(){window.focus();window.print()},250)})<\/script></body></html>';
    setTimeout(function () { fr.remove(); }, 90000);
  }


  /* ---- Save as PDF (file download). Each page is drawn as a picture, so Hindi text looks exactly like the preview. ---- */
  function loadScript(src) { return new Promise(function (res, rej) { var x = document.createElement('script'); x.src = src; x.onload = res; x.onerror = function () { rej(new Error(src)); }; document.head.appendChild(x); }); }
  function pdfMsg(f, msg) { $('stProg').hidden = f === null; if (f !== null) $('stProg').querySelector('i').style.width = Math.round(f * 100) + '%'; $('stPdfMsg').hidden = !msg; $('stPdfMsg').textContent = msg || ''; }

  async function downloadPdf() {
    var btn = $('stPdf'); if (btn.disabled) return; btn.disabled = true;
    var sp = spec(), PX = 96 / 25.4, wPx = Math.round(sp.w * PX), hPx = Math.round(sp.h * PX), cm = 96 / 2.54;
    var padT = sp.m[0] * cm, padR = sp.m[1] * cm, padB = sp.m[2] * cm, padL = sp.m[3] * cm, innerW = wPx - padL - padR, innerH = hPx - padT - padB;
    var host = document.createElement('div'); host.style.cssText = 'position:fixed;left:-20000px;top:0;background:#fff;color:#000';
    var style = document.createElement('style'); style.textContent = docCss(true) + '.d-gap{background:none}'; host.appendChild(style);
    document.body.appendChild(host);
    try {
      pdfMsg(0.02, T('Preparing…', 'तैयार हो रहा है…'));
      await Promise.all([window.html2canvas ? 0 : loadScript('https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js'), window.jspdf ? 0 : loadScript('https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js')]);
      if (document.fonts && document.fonts.ready) await document.fonts.ready;

      /* 1) measure every block at the real content width */
      var meas = document.createElement('div'); meas.style.cssText = 'width:' + innerW + 'px'; meas.innerHTML = $('stDoc').innerHTML; host.appendChild(meas);
      var pages = []; // each page = array of html strings
      Array.prototype.forEach.call(meas.querySelectorAll('.d-sec'), function (sec) {
        var kids = Array.prototype.slice.call(sec.children), hs = kids.map(function (k) { var cs = getComputedStyle(k); return k.getBoundingClientRect().height + (parseFloat(cs.marginTop) || 0) + (parseFloat(cs.marginBottom) || 0); });
        paginate(hs, innerH).forEach(function (idx) { pages.push({ cls: sec.className.replace('d-break', '').trim(), html: idx.map(function (i) { return kids[i].outerHTML; }).join('') }); });
      });
      if (!pages.length) throw new Error('empty');
      host.removeChild(meas);

      /* 2) draw each page and add it to the PDF */
      var pdf = new window.jspdf.jsPDF({ orientation: sp.land ? 'l' : 'p', unit: 'mm', format: [sp.w, sp.h] });
      for (var i = 0; i < pages.length; i++) {
        var box = document.createElement('div');
        box.style.cssText = 'width:' + wPx + 'px;height:' + hPx + 'px;box-sizing:border-box;background:#fff;overflow:hidden;padding:' + padT + 'px ' + padR + 'px ' + padB + 'px ' + padL + 'px';
        box.innerHTML = '<div class="' + pages[i].cls + '">' + pages[i].html + '</div>'; host.appendChild(box);
        var cv = await window.html2canvas(box, { scale: 2, backgroundColor: '#ffffff', logging: false });
        if (i) pdf.addPage([sp.w, sp.h], sp.land ? 'l' : 'p');
        pdf.addImage(cv.toDataURL('image/jpeg', 0.92), 'JPEG', 0, 0, sp.w, sp.h, undefined, 'FAST');
        host.removeChild(box); pdfMsg((i + 1) / pages.length * 0.95, T('Making page ', 'पेज बन रहा है ') + (i + 1) + ' / ' + pages.length);
      }
      var a = document.createElement('a'); a.href = URL.createObjectURL(pdf.output('blob')); a.download = tpl().id + '-' + st.lang + '-' + sp.name + '.pdf';
      document.body.appendChild(a); a.click(); a.remove(); setTimeout(function () { URL.revokeObjectURL(a.href); }, 5000);
      pdfMsg(1, T('Done. ' + pages.length + ' page(s), ' + sp.name + '.', 'हो गया। ' + pages.length + ' पेज, ' + sp.name + '।'));
    } catch (e) {
      if (window.console) console.error('stamp pdf failed', e);
      pdfMsg(null, T('Could not make the PDF here (internet is needed once). Use Print and choose “Save as PDF” instead.', 'यहाँ PDF नहीं बन सकी (एक बार इंटरनेट चाहिए)। इसके बदले प्रिंट दबाकर “Save as PDF” चुनें।'));
    }
    if (host.parentNode) host.parentNode.removeChild(host); btn.disabled = false;
  }

  function downloadWord() {
    var css = pageCss(spec()) + 'body{margin:0}' + docCss(true) + '.d-gap{background:none}';
    var html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40"><head><meta charset="utf-8"><title>' + esc(name(tpl())) + '</title><style>' + css + '</style></head><body>' + outputHtml() + '</body></html>';
    var a = document.createElement('a'); a.href = URL.createObjectURL(new Blob(['﻿', html], { type: 'application/msword' }));
    a.download = tpl().id + '-' + st.lang + '.doc'; document.body.appendChild(a); a.click(); a.remove(); setTimeout(function () { URL.revokeObjectURL(a.href); }, 4000);
  }

  function copyText() {
    var text = $('stDoc').innerText, b = $('stCopy');
    var done = function () { var o = b.innerHTML; b.textContent = T('Copied ✓', 'कॉपी हो गया ✓'); setTimeout(function () { b.innerHTML = o; if (window.lucide) lucide.createIcons(); }, 1500); };
    if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(text).then(done); else { var ta = document.createElement('textarea'); ta.value = text; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); ta.remove(); done(); }
  }

  /* ---- controls ---- */
  function fillExample() {
    tpl().fields.forEach(function (f) { if (f.ph && f.t !== 'select' && f.t !== 'date' && !String(st.v[f.k] || '').trim()) st.v[f.k] = f.ph; });
    tpl().fields.forEach(function (f) { if (f.t === 'date' && !st.v[f.k]) st.v[f.k] = new Date().toISOString().slice(0, 10); });
    renderForm(); renderDoc();
  }
  function clearForm() { st.v = {}; renderForm(); renderDoc(); }

  document.querySelectorAll('[data-stlang]').forEach(function (b) {
    b.addEventListener('click', function () {
      st.lang = b.getAttribute('data-stlang');
      document.querySelectorAll('[data-stlang]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
      if (st.lang === 'en' && st.font !== 'Times New Roman') { /* keep user's font */ }
      renderDoc();
    });
  });
  var fsel = $('stFont'); FONTS.forEach(function (f) { var o = document.createElement('option'); o.value = f[0]; o.textContent = f[1]; fsel.appendChild(o); });
  fsel.value = st.font;
  fsel.addEventListener('change', function () { st.font = fsel.value; renderDoc(); });
  [['stSize', 'fs', 'stSizeV', function (x) { return x + ' pt'; }], ['stLh', 'lh', 'stLhV', function (x) { return x; }], ['stGap', 'gap', 'stGapV', function (x) { return x + ' cm'; }]].forEach(function (c) {
    var el = $(c[0]); el.value = st[c[1]]; $(c[2]).textContent = c[3](el.value);
    el.addEventListener('input', function () { st[c[1]] = +el.value; $(c[2]).textContent = c[3](el.value); renderDoc(); });
  });
  $('stSearch').addEventListener('input', renderList);
  $('stPrint').addEventListener('click', printDoc);
  $('stPdf').addEventListener('click', downloadPdf);
  document.querySelectorAll('[data-paper]').forEach(function (b) { b.addEventListener('click', function () { st.paper = b.getAttribute('data-paper'); document.querySelectorAll('[data-paper]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); }); paperInfo(); }); });
  document.querySelectorAll('[data-orient]').forEach(function (b) { b.addEventListener('click', function () { st.orient = b.getAttribute('data-orient'); document.querySelectorAll('[data-orient]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); }); paperInfo(); }); });
  $('stMargin').addEventListener('change', function () { st.margin = $('stMargin').value; });
  window.addEventListener('helper:lang', paperInfo);
  $('stWord').addEventListener('click', downloadWord);
  $('stCopy').addEventListener('click', copyText);
  $('stExample').addEventListener('click', fillExample);
  $('stClear').addEventListener('click', clearForm);
  $('stDoc').addEventListener('input', function () { st.edited = true; $('stEdited').hidden = false; });
  window.addEventListener('helper:lang', function () { renderList(); renderForm(); });

  renderList(); renderForm(); renderDoc(); paperInfo(); goStep(1);
  if (window.lucide) lucide.createIcons();
})();

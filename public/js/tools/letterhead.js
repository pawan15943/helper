/* Helper — Letterhead Maker. The user's details are placed on an A4 / Letter page in one of four designs,
   then printed or saved as PDF. Everything stays in the browser; the form is remembered in localStorage. */
(function () {
  'use strict';
  if (!document.getElementById('lhApp') || !window.HelperImg) return;

  var H = window.HelperImg, T = H.T, $ = function (id) { return document.getElementById(id); };
  var KEY = 'helper-letterhead-v1';
  var PAPER = { a4: [210, 297], letter: [215.9, 279.4] };
  var FIELDS = Array.prototype.slice.call(document.querySelectorAll('#lhApp [data-k]'));
  var st = { tpl: 'classic', color: '#0b3d91', font: 'Poppins', paper: 'a4', nameSize: 26, logoSize: 22, logo: '', v: {} };

  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
  var ICONS = {
    phone: '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
    mail: '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
    globe: '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
    pin: '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>'
  };
  function ic(n, c) { return '<svg class="lh-ic" viewBox="0 0 24 24" fill="none" stroke="' + c + '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' + ICONS[n] + '</svg>'; }

  /* ---------- the page ---------- */
  function pageCss() {
    var p = PAPER[st.paper];
    return '.lh-page{width:' + p[0] + 'mm;height:' + p[1] + 'mm;background:#fff;color:#222;font-family:"' + st.font + '","Noto Sans Devanagari",sans-serif;position:relative;overflow:hidden;display:flex;flex-direction:column;box-sizing:border-box;-webkit-print-color-adjust:exact;print-color-adjust:exact}' +
      '.lh-page *{box-sizing:border-box}.lh-page img{filter:none!important}' +
      '.lh-ic{display:inline-block;width:3.3mm;height:3.3mm;vertical-align:-.55mm;margin-right:1.3mm;flex:none}' +
      '.lh-nm{font-weight:700;line-height:1.15;overflow-wrap:anywhere}.lh-tg{font-size:10.5pt;margin-top:1mm;line-height:1.35}' +
      '.lh-main{flex:1;min-height:0;display:flex;flex-direction:column}' +
      '.lh-body{flex:1;min-height:0;overflow:hidden;white-space:pre-wrap;overflow-wrap:anywhere;font-size:11.5pt;line-height:1.65;margin-top:6mm}' +
      '.lh-sign{white-space:pre-line;text-align:right;font-size:11pt;line-height:1.5;margin:4mm 0 6mm;font-weight:600}' +
      '.lh-ref{display:flex;justify-content:space-between;gap:6mm;font-size:10.5pt;margin-top:7mm}';
  }

  function build(preview) {
    var v = st.v, C = esc(st.color), N = st.nameSize, ghost = !v.name && preview;
    var name = ghost ? '<span style="opacity:.3">' + esc(T('Your name', 'आपका नाम')) + '</span>' : esc(v.name);
    var nm = function (color) { return '<div class="lh-nm" style="font-size:' + N + 'pt;color:' + color + '">' + name + '</div>'; };
    var tg = function (color) { return v.tag ? '<div class="lh-tg" style="color:' + color + '">' + esc(v.tag) + '</div>' : ''; };
    var logo = function (extra) { return st.logo ? '<img src="' + st.logo + '" alt="" style="height:' + st.logoSize + 'mm;max-width:' + (st.logoSize * 2.4) + 'mm;object-fit:contain;display:block;' + (extra || '') + '">' : ''; };
    var contacts = function (color) {
      return [['phone', v.phone], ['mail', v.email], ['globe', v.web]].filter(function (x) { return x[1]; })
        .map(function (x) { return '<span style="white-space:nowrap">' + ic(x[0], color) + esc(x[1]) + '</span>'; });
    };
    var addr = function (color) { return v.addr ? '<span>' + ic('pin', color) + esc(v.addr).replace(/\n/g, ', ') + '</span>' : ''; };
    var side = st.tpl === 'modern' ? '0 18mm 0 22mm' : '0 18mm', hd = '', ft = '', extra = '';

    if (st.tpl === 'classic') {
      var line = contacts(C).join('<span style="margin:0 2.5mm;color:#aaa">|</span>');
      hd = '<div style="padding:12mm 18mm 0;text-align:center">' + logo('margin:0 auto 2.5mm') + nm(C) + tg('#555') +
        (v.addr || line ? '<div style="font-size:9pt;color:#333;margin-top:2.5mm;line-height:1.6">' + (v.addr ? esc(v.addr).replace(/\n/g, ', ') + '<br>' : '') + line + '</div>' : '') +
        '<div style="margin-top:3.5mm;border-top:.7mm solid ' + C + ';border-bottom:.25mm solid ' + C + ';height:1.3mm"></div></div>';
      ft = v.extra ? '<div style="margin:0 18mm 9mm;border-top:.3mm solid ' + C + ';padding-top:2mm;text-align:center;font-size:8.5pt;color:#555">' + esc(v.extra) + '</div>' : '<div style="height:12mm"></div>';
    } else if (st.tpl === 'split') {
      hd = '<div style="padding:12mm 18mm 0"><div style="display:flex;align-items:center;gap:5mm">' + logo('flex:none') +
        '<div style="flex:1;min-width:0">' + nm(C) + tg('#555') + (v.extra ? '<div style="font-size:8.5pt;color:#666;margin-top:1mm">' + esc(v.extra) + '</div>' : '') + '</div>' +
        '<div style="text-align:right;font-size:8.8pt;line-height:1.75;color:#333;max-width:72mm;display:flex;flex-direction:column;align-items:flex-end">' + contacts(C).join('') + '</div></div>' +
        '<div style="margin-top:4mm;height:1.1mm;background:' + C + '"></div></div>';
      ft = v.addr ? '<div style="margin:0 18mm 9mm;border-top:.3mm solid ' + C + ';padding-top:2mm;text-align:center;font-size:8.8pt;color:#444">' + addr(C) + '</div>' : '<div style="height:12mm"></div>';
    } else if (st.tpl === 'band') {
      var cs = contacts(C);
      hd = '<div style="background:' + C + ';padding:8mm 18mm;display:flex;align-items:center;gap:5mm"><div style="flex:1;min-width:0">' + nm('#fff') + tg('rgba(255,255,255,.88)') + '</div>' +
        (st.logo ? '<div style="background:#fff;border-radius:2.5mm;padding:2mm;flex:none">' + logo('') + '</div>' : '') + '</div>' +
        (cs.length ? '<div style="padding:2.5mm 18mm;font-size:8.8pt;color:#333;display:flex;flex-wrap:wrap;justify-content:center;gap:1mm 7mm;border-bottom:.3mm solid #ddd">' + cs.join('') + '</div>' : '');
      ft = v.addr || v.extra ? '<div style="background:' + C + ';color:#fff;padding:3.2mm 18mm;font-size:8.6pt;text-align:center;line-height:1.55">' + addr('#fff') + (v.addr && v.extra ? '<br>' : '') + esc(v.extra) + '</div>' : '<div style="height:7mm;background:' + C + '"></div>';
    } else {
      extra = '<div style="position:absolute;left:0;top:0;bottom:0;width:7mm;background:' + C + '"></div><div style="position:absolute;left:8.6mm;top:0;bottom:0;width:1.2mm;background:' + C + ';opacity:.35"></div>';
      hd = '<div style="padding:14mm 18mm 0 22mm;display:flex;align-items:flex-start;gap:5mm"><div style="flex:1;min-width:0">' + nm(C) + tg('#555') + '</div>' + logo('flex:none') + '</div>' +
        '<div style="margin:4mm 18mm 0 22mm;border-top:.3mm solid #ccc"></div>';
      var all = contacts(C); if (v.addr) all.push(addr(C)); if (v.extra) all.push('<span>' + esc(v.extra) + '</span>');
      ft = all.length ? '<div style="margin:0 18mm 9mm 22mm;border-top:.3mm solid ' + C + ';padding-top:2.5mm;font-size:8.5pt;color:#444;display:flex;flex-wrap:wrap;gap:1mm 6mm;line-height:1.5">' + all.join('') + '</div>' : '<div style="height:12mm"></div>';
    }

    var hi = v.refLang === 'hi', blank = '<span style="display:inline-block;min-width:32mm;border-bottom:.25mm solid #999">&nbsp;</span>';
    var ref = v.refOn ? '<div class="lh-ref"><span>' + (hi ? 'पत्रांक: ' : 'Ref. No.: ') + (v.ref ? esc(v.ref) : blank) + '</span><span>' + (hi ? 'दिनांक: ' : 'Date: ') + (v.date ? esc(v.date) : blank) + '</span></div>' : '';
    var main = '<div class="lh-main" style="padding:' + side + '">' + ref + '<div class="lh-body"' + (preview ? ' id="lhBody"' : '') + '>' + esc(v.body) + '</div>' +
      (v.sign ? '<div class="lh-sign">' + esc(v.sign) + '</div>' : '') + '</div>';
    return extra + hd + main + ft;
  }

  /* ---------- preview ---------- */
  function render() {
    var p = PAPER[st.paper], page = $('lhPage'), fit = $('lhFit');
    $('lhStyle').textContent = pageCss();
    page.innerHTML = build(true);
    var pw = p[0] * 96 / 25.4, ph = p[1] * 96 / 25.4, avail = fit.parentNode.clientWidth - parseFloat(getComputedStyle(fit.parentNode).paddingLeft) * 2;
    var s = Math.min(1, Math.max(0.2, avail / pw));
    fit.style.width = Math.floor(pw * s) + 'px'; fit.style.height = Math.floor(ph * s) + 'px'; page.style.transform = 'scale(' + s + ')';
    var b = $('lhBody'); $('lhOverflow').hidden = !(b && b.scrollHeight > b.clientHeight + 2);
    gate(); save();
  }
  var timer = 0;
  function soon() { clearTimeout(timer); timer = setTimeout(render, 90); }

  function gate() {
    var ok = $('lhAgree').checked && !!(st.v.name || '').trim() && !busy;
    $('lhPrint').disabled = !ok; $('lhPdf').disabled = !ok;
  }

  /* ---------- remember the form ---------- */
  function save() {
    try { localStorage.setItem(KEY, JSON.stringify(st)); }
    catch (e) { try { var c = JSON.parse(JSON.stringify(st)); c.logo = ''; localStorage.setItem(KEY, JSON.stringify(c)); } catch (e2) { /* storage off */ } }
  }
  function restore() {
    try { var o = JSON.parse(localStorage.getItem(KEY) || 'null'); if (o && typeof o === 'object') Object.keys(st).forEach(function (k) { if (o[k] !== undefined) st[k] = o[k]; }); } catch (e) { /* storage off */ }
  }
  function toForm() {
    FIELDS.forEach(function (el) { var k = el.dataset.k; if (el.type === 'checkbox') el.checked = !!st.v[k]; else el.value = st.v[k] || (el.tagName === 'SELECT' ? el.options[0].value : ''); st.v[k] = el.type === 'checkbox' ? el.checked : el.value; });
    $('lhRefBox').hidden = !st.v.refOn;
    document.querySelectorAll('[data-tpl]').forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.tpl === st.tpl ? 'true' : 'false'); });
    paintColor();
    $('lhFont').value = st.font; $('lhPaper').value = st.paper;
    $('lhNameSize').value = st.nameSize; $('lhNameSizeV').textContent = st.nameSize;
    $('lhLogoSize').value = st.logoSize; $('lhLogoSizeV').textContent = st.logoSize;
    paintLogo();
  }
  function paintColor() {
    document.querySelectorAll('[data-color]').forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.color === st.color ? 'true' : 'false'); });
    $('lhColor').value = st.color;
    document.querySelectorAll('.lh-mini').forEach(function (m) { m.style.setProperty('--c', st.color); });
  }
  function paintLogo() {
    $('lhLogoImg').hidden = !st.logo; if (st.logo) $('lhLogoImg').src = st.logo; else $('lhLogoImg').removeAttribute('src');
    $('lhLogoDel').hidden = !st.logo; $('lhLogoLbl').textContent = st.logo ? T('Change logo', 'लोगो बदलें') : T('Add logo', 'लोगो जोड़ें');
  }

  /* ---------- output ---------- */
  var busy = false;
  function msg(f, text) {
    $('lhProg').hidden = f === null; if (f !== null) $('lhProg').querySelector('i').style.width = Math.round(f * 100) + '%';
    $('lhMsg').hidden = !text; $('lhMsg').textContent = text || '';
  }
  function fileName() { return (String(st.v.name || 'letterhead').trim().replace(/[\\/:*?"<>|\s]+/g, '-').slice(0, 50) || 'letterhead') + '-letterhead'; }

  function printPage() {
    var p = PAPER[st.paper], fr = document.createElement('iframe');
    fr.setAttribute('aria-hidden', 'true'); fr.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;visibility:hidden';
    fr.srcdoc = '<!doctype html><html><head><meta charset="utf-8"><title>' + esc(fileName()) + '</title><link rel="stylesheet" href="' + $('lhFonts').href + '"><style>@page{size:' + p[0] + 'mm ' + p[1] + 'mm;margin:0}html,body{margin:0}' + pageCss() + '</style></head><body><div class="lh-page">' + build(false) + '</div>' +
      '<script>Promise.all([document.fonts.ready].concat([].map.call(document.images,function(i){return i.complete?0:new Promise(function(r){i.onload=i.onerror=r})}))).then(function(){setTimeout(function(){window.focus();window.print()},200)})<\/script></body></html>';
    document.body.appendChild(fr);
    setTimeout(function () { fr.remove(); }, 90000);
  }

  function loadScript(src) { return new Promise(function (res, rej) { var x = document.createElement('script'); x.src = src; x.onload = res; x.onerror = function () { rej(new Error(src)); }; document.head.appendChild(x); }); }
  async function savePdf() {
    if (busy) return; busy = true; gate();
    var host = null;
    try {
      msg(0.1, T('Preparing…', 'तैयार हो रहा है…'));
      await Promise.all([window.html2canvas ? 0 : loadScript('https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js'), window.jspdf ? 0 : loadScript('https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js')]);
      if (document.fonts && document.fonts.ready) await document.fonts.ready;
      msg(0.4, T('Making PDF…', 'PDF बन रही है…'));
      var p = PAPER[st.paper];
      host = document.createElement('div'); host.style.cssText = 'position:fixed;left:-10000px;top:0';
      host.innerHTML = '<div class="lh-page">' + build(false) + '</div>'; document.body.appendChild(host);
      var cv = await window.html2canvas(host.firstChild, { scale: 2.6, backgroundColor: '#ffffff', logging: false });
      var pdf = new window.jspdf.jsPDF({ orientation: 'p', unit: 'mm', format: [p[0], p[1]] });
      pdf.addImage(cv.toDataURL('image/jpeg', 0.93), 'JPEG', 0, 0, p[0], p[1], undefined, 'FAST');
      H.save(pdf.output('blob'), fileName() + '.pdf');
      msg(null, T('Done. Your PDF is downloaded.', 'हो गया। आपकी PDF डाउनलोड हो गई।'));
    } catch (e) {
      if (window.console) console.error('letterhead pdf failed', e);
      msg(null, T('Could not make the PDF. Check your internet, or use Print and choose “Save as PDF”.', 'PDF नहीं बन सकी। इंटरनेट जाँचें, या प्रिंट में “Save as PDF” चुनें।'));
    }
    if (host) host.remove();
    busy = false; gate();
  }

  /* ---------- wiring ---------- */
  var styleEl = document.createElement('style'); styleEl.id = 'lhStyle'; document.head.appendChild(styleEl);
  FIELDS.forEach(function (el) {
    var on = function () {
      st.v[el.dataset.k] = el.type === 'checkbox' ? el.checked : el.value;
      if (el.dataset.k === 'refOn') $('lhRefBox').hidden = !el.checked;
      soon();
    };
    el.addEventListener('input', on); el.addEventListener('change', on);
  });
  document.querySelectorAll('[data-tpl]').forEach(function (b) {
    b.addEventListener('click', function () { st.tpl = b.dataset.tpl; document.querySelectorAll('[data-tpl]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); }); render(); });
  });
  document.querySelectorAll('[data-color]').forEach(function (b) { b.addEventListener('click', function () { st.color = b.dataset.color; paintColor(); render(); }); });
  $('lhColor').addEventListener('input', function () { st.color = this.value; paintColor(); soon(); });
  $('lhFont').addEventListener('change', function () { st.font = this.value; render(); if (document.fonts) document.fonts.ready.then(render); });
  $('lhPaper').addEventListener('change', function () { st.paper = this.value; render(); });
  $('lhNameSize').addEventListener('input', function () { st.nameSize = +this.value; $('lhNameSizeV').textContent = st.nameSize; soon(); });
  $('lhLogoSize').addEventListener('input', function () { st.logoSize = +this.value; $('lhLogoSizeV').textContent = st.logoSize; soon(); });
  $('lhLogoBtn').addEventListener('click', function () { $('lhLogoFile').click(); });
  $('lhLogoFile').addEventListener('change', async function () {
    var f = this.files[0]; this.value = ''; if (!f) return;
    if (!H.okType(f)) { H.toast(T('Use a JPG, PNG or WebP picture.', 'JPG, PNG या WebP तस्वीर लगाएँ।')); return; }
    try {
      var im = await H.load(f), d = H.dims(im), k = Math.min(1, 600 / Math.max(d.w, d.h)), c = H.canvas(d.w * k, d.h * k);
      c.getContext('2d').drawImage(im, 0, 0, c.width, c.height);
      st.logo = c.toDataURL(/png|webp/i.test(f.type) ? 'image/png' : 'image/jpeg', 0.9); paintLogo(); render();
    } catch (e) { H.toast(T('Could not open this picture.', 'यह तस्वीर नहीं खुल सकी।')); }
  });
  $('lhLogoDel').addEventListener('click', function () { st.logo = ''; paintLogo(); render(); });
  $('lhExample').addEventListener('click', function () {
    var hi = document.documentElement.lang === 'hi';
    st.v = hi ? { name: 'शर्मा ई-मित्र केंद्र', tag: 'सभी ऑनलाइन सेवाएँ एक ही जगह', addr: 'मेन बाज़ार, बस स्टैंड के पास, जयपुर, राजस्थान – 302001', phone: '+91 98765 43210', email: 'sharma.emitra@example.com', web: '', extra: 'कियोस्क आईडी: K-123456', refOn: true, refLang: 'hi', ref: '', date: '', body: '', sign: 'कृते शर्मा ई-मित्र केंद्र\n\nअधिकृत हस्ताक्षरकर्ता' }
      : { name: 'Sharma e-Mitra Kendra', tag: 'All online services under one roof', addr: 'Main Market, Near Bus Stand, Jaipur, Rajasthan – 302001', phone: '+91 98765 43210', email: 'sharma.emitra@example.com', web: 'www.example.com', extra: 'Kiosk ID: K-123456', refOn: true, refLang: 'en', ref: '', date: '', body: '', sign: 'For Sharma e-Mitra Kendra\n\nAuthorised Signatory' };
    toForm(); render();
  });
  $('lhClear').addEventListener('click', function () { st.v = {}; st.logo = ''; toForm(); render(); });
  $('lhAgree').addEventListener('change', gate);
  $('lhPrint').addEventListener('click', printPage);
  $('lhPdf').addEventListener('click', savePdf);
  if (window.ResizeObserver) new ResizeObserver(function () { soon(); }).observe($('lhFit').parentNode);
  else window.addEventListener('resize', soon);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(render);

  restore(); toForm(); render();
  window.HelperLetterhead = { st: st, render: render };   // used by the QA script
})();

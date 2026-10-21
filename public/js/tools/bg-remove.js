/* Helper — Background Remover.
   1) SENSE: look at the border of the photo to find the background colour and how plain it is.
   2) REMOVE: plain-colour cut-out (instant, on-device) or AI cut-out (model downloaded once from a CDN, still on-device).
   Core maths lives in window.HelperBG so it can be tested without a page. */
(function () {
  'use strict';

  /* ---------------- core (no DOM) ---------------- */
  function dist2(d, i, c) { var r = d[i] - c[0], g = d[i + 1] - c[1], b = d[i + 2] - c[2]; return r * r + g * g + b * b; }

  function colourName(c) {
    var r = c[0], g = c[1], b = c[2], mx = Math.max(r, g, b), mn = Math.min(r, g, b), l = (mx + mn) / 2, s = mx - mn;
    if (s < 28) return l > 215 ? 'white' : l > 120 ? 'grey' : 'black';
    if (mx === b) return 'blue';
    if (mx === g) return 'green';
    if (r > 180 && g > 120 && b < 120) return g > 170 ? 'yellow' : 'orange';
    return 'red';
  }

  /* Look at the outer ring of pixels; find the most common colour and how many ring pixels agree with it. */
  function sense(d, w, h) {
    var rw = Math.max(2, Math.round(Math.min(w, h) * 0.03)), step = Math.max(1, Math.round(Math.max(w, h) / 600));
    var buckets = {}, ringN = 0, transparent = 0, i, x, y;
    function isRing(x, y) { return x < rw || y < rw || x >= w - rw || y >= h - rw; }
    for (y = 0; y < h; y += step) {
      for (x = 0; x < w; x += step) {
        if (!isRing(x, y)) { x = Math.max(x, w - rw - 1); continue; }
        i = (y * w + x) * 4; ringN++;
        if (d[i + 3] < 200) { transparent++; continue; }
        var k = ((d[i] >> 4) << 8) | ((d[i + 1] >> 4) << 4) | (d[i + 2] >> 4), b = buckets[k] || (buckets[k] = [0, 0, 0, 0]);
        b[0]++; b[1] += d[i]; b[2] += d[i + 1]; b[3] += d[i + 2];
      }
    }
    if (!ringN) return { kind: 'busy', bg: [255, 255, 255], coverage: 0, subjectPct: 0, name: 'white' };
    if (transparent / ringN > 0.5) return { kind: 'transparent', bg: [255, 255, 255], coverage: 0, subjectPct: 100, name: 'none' };

    var best = null, key;
    for (key in buckets) if (!best || buckets[key][0] > best[0]) best = buckets[key];
    var bg = [Math.round(best[1] / best[0]), Math.round(best[2] / best[0]), Math.round(best[3] / best[0])];

    var close = 0, thr = 40 * 40;
    for (y = 0; y < h; y += step) {
      for (x = 0; x < w; x += step) {
        if (!isRing(x, y)) { x = Math.max(x, w - rw - 1); continue; }
        i = (y * w + x) * 4;
        if (d[i + 3] >= 200 && dist2(d, i, bg) <= thr) close++;
      }
    }
    var coverage = close / ringN;

    var tot = 0, subj = 0, st2 = Math.max(step, Math.round(Math.min(w, h) / 200));
    for (y = 0; y < h; y += st2) for (x = 0; x < w; x += st2) { tot++; if (dist2(d, (y * w + x) * 4, bg) > thr) subj++; }

    return {
      kind: coverage >= 0.85 ? 'plain' : coverage >= 0.6 ? 'mostly' : 'busy',
      bg: bg, coverage: coverage, subjectPct: tot ? Math.round(100 * subj / tot) : 0, name: colourName(bg)
    };
  }

  /* Box blur of a Float32 alpha plane (two passes ~ soft gaussian). */
  function blurPlane(a, w, h, r) {
    if (r < 1) return a;
    var tmp = new Float32Array(a.length), out = new Float32Array(a.length), x, y, k, sum, cnt, i, p;
    for (var pass = 0; pass < 2; pass++) {
      var src = pass === 0 ? a : out;
      for (y = 0; y < h; y++) {                       // horizontal
        sum = 0; cnt = 0; p = y * w;
        for (k = 0; k <= r && k < w; k++) { sum += src[p + k]; cnt++; }
        for (x = 0; x < w; x++) {
          tmp[p + x] = sum / cnt;
          if (x + r + 1 < w) { sum += src[p + x + r + 1]; cnt++; }
          if (x - r >= 0) { sum -= src[p + x - r]; cnt--; }
        }
      }
      for (x = 0; x < w; x++) {                       // vertical
        sum = 0; cnt = 0;
        for (k = 0; k <= r && k < h; k++) { sum += tmp[k * w + x]; cnt++; }
        for (y = 0; y < h; y++) {
          out[y * w + x] = sum / cnt;
          if (y + r + 1 < h) { sum += tmp[(y + r + 1) * w + x]; cnt++; }
          if (y - r >= 0) { sum -= tmp[(y - r) * w + x]; cnt--; }
        }
      }
    }
    return out;
  }

  /* opts: {tol (colour distance 5..120), global (also remove matching colour inside the subject), soft (0..6 px)} */
  function removePlain(src, w, h, bg, opts) {
    var tol = opts.tol, thr = tol * tol, n = w * h, out = new Uint8ClampedArray(src), isBg = new Uint8Array(n), i, x, y;

    function test(p) { return dist2(src, p * 4, bg) <= thr || src[p * 4 + 3] < 8; }

    if (opts.global) {
      for (i = 0; i < n; i++) if (test(i)) isBg[i] = 1;
    } else {
      var stack = new Int32Array(n), sp = 0;
      function push(p) { if (!isBg[p] && test(p)) { isBg[p] = 1; stack[sp++] = p; } }
      for (x = 0; x < w; x++) { push(x); push((h - 1) * w + x); }
      for (y = 0; y < h; y++) { push(y * w); push(y * w + w - 1); }
      while (sp) {
        var p = stack[--sp], px = p % w;
        if (px > 0) push(p - 1);
        if (px < w - 1) push(p + 1);
        if (p >= w) push(p - w);
        if (p < n - w) push(p + w);
      }
    }

    var alpha = new Float32Array(n);
    for (i = 0; i < n; i++) alpha[i] = isBg[i] ? 0 : 1;
    if (opts.soft > 0) {
      alpha = blurPlane(alpha, w, h, Math.round(opts.soft));
      for (i = 0; i < n; i++) {                       // keep the edge crisp: smoothstep(0.2, 0.8)
        var t = (alpha[i] - 0.2) / 0.6; t = t < 0 ? 0 : t > 1 ? 1 : t; alpha[i] = t * t * (3 - 2 * t);
      }
    }
    for (i = 0; i < n; i++) {
      var a = alpha[i], o = i * 4;
      if (a <= 0) { out[o + 3] = 0; continue; }
      if (a < 1) {                                    // remove the background tint from edge pixels
        out[o] = clamp((src[o] - bg[0] * (1 - a)) / a);
        out[o + 1] = clamp((src[o + 1] - bg[1] * (1 - a)) / a);
        out[o + 2] = clamp((src[o + 2] - bg[2] * (1 - a)) / a);
      }
      out[o + 3] = Math.round(a * (src[o + 3] / 255) * 255);
    }
    return out;
  }
  function clamp(v) { return v < 0 ? 0 : v > 255 ? 255 : Math.round(v); }

  window.HelperBG = { sense: sense, removePlain: removePlain, blurPlane: blurPlane, colourName: colourName };

  /* ---------------- page (DOM) ---------------- */
  if (typeof document === 'undefined' || !document.getElementById('bgApp')) return;

  var $ = function (id) { return document.getElementById(id); };
  var T = function (en, hi) { return document.documentElement.lang === 'hi' ? hi : en; };
  var MAX_SIDE = 2400;

  var st = { name: 'photo', srcCanvas: null, srcBlob: null, w: 0, h: 0, sensed: null, cut: null, mode: 'auto', bgColor: 'none', view: 'result', busy: false, ai: null };

  var fileIn = $('bgFile'), drop = $('bgDrop'), stage = $('bgStage'), view = $('bgView');

  function setStatus(kind, msg) {
    var el = $('bgStatus');
    el.hidden = !msg;
    el.className = 'nt-note ' + (kind || 'info');
    el.querySelector('span').textContent = msg || '';
  }

  /* ---- load ---- */
  function loadFile(file) {
    if (!file) return;
    if (!/^image\/(jpeg|png|webp|bmp|gif)$/.test(file.type) && !/\.(jpe?g|png|webp|bmp|gif)$/i.test(file.name)) {
      setStatus('warn', T('Please choose a JPG, PNG or WebP photo.', 'कृपया JPG, PNG या WebP फोटो चुनें।')); return;
    }
    if (file.size > 25 * 1048576) { setStatus('warn', T('This photo is over 25 MB. Please choose a smaller one.', 'यह फोटो 25 MB से बड़ी है। छोटी फोटो चुनें।')); return; }
    var url = URL.createObjectURL(file), img = new Image();
    img.onload = function () {
      var s = Math.min(1, MAX_SIDE / Math.max(img.naturalWidth, img.naturalHeight));
      var c = document.createElement('canvas');
      c.width = Math.max(1, Math.round(img.naturalWidth * s)); c.height = Math.max(1, Math.round(img.naturalHeight * s));
      c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
      URL.revokeObjectURL(url);
      st.srcCanvas = c; st.srcBlob = file; st.w = c.width; st.h = c.height; st.cut = null; st.view = 'result';
      st.name = (file.name || 'photo').replace(/\.[^.]+$/, '').replace(/[^\w\-]+/g, '_').slice(0, 40) || 'photo';
      document.body.classList.add('bg-has-image');
      $('bgWork').hidden = false; drop.hidden = true;
      setStatus('', '');
      senseImage();
    };
    img.onerror = function () { URL.revokeObjectURL(url); setStatus('warn', T('This file could not be opened as a photo.', 'यह फ़ाइल फोटो की तरह नहीं खुल सकी।')); };
    img.src = url;
  }

  /* ---- 1. sense ---- */
  function senseImage() {
    var ctx = st.srcCanvas.getContext('2d'), data = ctx.getImageData(0, 0, st.w, st.h).data;
    var r = window.HelperBG.sense(data, st.w, st.h); st.sensed = r;
    paintSense();

    // sensible defaults
    st.mode = 'auto';
    syncModeButtons();
    render();
    if (r.kind === 'transparent') { st.cut = st.srcCanvas; render(); updateDownload(); return; }
    if (r.kind === 'busy') { setStatus('info', T('Busy background: press “Remove background” to use AI mode.', 'भरा हुआ बैकग्राउंड: AI मोड के लिए “बैकग्राउंड हटाएँ” दबाएँ।')); return; }
    runRemove();
  }

  function paintSense() {
    var r = st.sensed; if (!r) return;
    var box = $('bgSense'), rgb = 'rgb(' + r.bg.join(',') + ')', pct = Math.round(r.coverage * 100);
    var kindTxt = {
      plain: T('Plain background found', 'सादा बैकग्राउंड मिला'),
      mostly: T('Mostly plain background', 'लगभग सादा बैकग्राउंड'),
      busy: T('Busy background (people, objects, patterns)', 'भरा हुआ बैकग्राउंड (लोग, चीज़ें, डिज़ाइन)'),
      transparent: T('This photo already has a transparent background', 'इस फोटो का बैकग्राउंड पहले से पारदर्शी है')
    }[r.kind];
    var rec = { plain: T('Quick colour mode will give a clean result.', 'क्विक कलर मोड से साफ़ नतीजा मिलेगा।'),
      mostly: T('Quick colour mode should work. Use AI mode if edges look rough.', 'क्विक कलर मोड चलेगा। किनारे खुरदुरे लगें तो AI मोड चुनें।'),
      busy: T('AI mode is recommended for this photo.', 'इस फोटो के लिए AI मोड सही रहेगा।'),
      transparent: T('Nothing to remove. You can still change the background colour.', 'हटाने को कुछ नहीं है। चाहें तो बैकग्राउंड का रंग बदल सकते हैं।') }[r.kind];
    box.innerHTML = '';
    var chips = document.createElement('div'); chips.className = 'nt-actions'; chips.style.marginBottom = '10px';
    function chip(cls, html) { var s = document.createElement('span'); s.className = 'nt-chip ' + cls; s.innerHTML = html; chips.appendChild(s); }
    if (r.kind !== 'transparent') {
      chip('gray', '<span style="width:14px;height:14px;border-radius:50%;background:' + rgb + ';box-shadow:0 0 0 1px rgba(0,0,0,.25) inset"></span>' + T('Background', 'बैकग्राउंड') + ': ' + r.name);
      chip(r.kind === 'busy' ? 'orange' : 'green', T('Edge match', 'किनारे का मिलान') + ' ' + pct + '%');
      chip('', T('Subject', 'मुख्य हिस्सा') + ' ~' + r.subjectPct + '%');
    }
    box.appendChild(chips);
    var p1 = document.createElement('div'); p1.style.cssText = 'font-weight:700;font-size:16px'; p1.textContent = kindTxt; box.appendChild(p1);
    var p2 = document.createElement('div'); p2.style.cssText = 'color:#6e6e73;font-size:14px;margin-top:2px'; p2.textContent = rec; box.appendChild(p2);
  }

  /* ---- 2. remove ---- */
  function plainOpts() {
    return { tol: +$('bgTol').value, soft: +$('bgSoft').value, global: $('bgGlobal').checked };
  }
  function runPlain() {
    var ctx = st.srcCanvas.getContext('2d'), src = ctx.getImageData(0, 0, st.w, st.h).data;
    var out = window.HelperBG.removePlain(src, st.w, st.h, st.sensed.bg, plainOpts());
    var c = document.createElement('canvas'); c.width = st.w; c.height = st.h;
    c.getContext('2d').putImageData(new ImageData(out, st.w, st.h), 0, 0);
    st.cut = c;
  }

  function loadAI() {
    if (!st.ai) st.ai = import('https://cdn.jsdelivr.net/npm/@imgly/background-removal@1.5.5/+esm');
    return st.ai;
  }
  function runAI() {
    var prog = $('bgProg'), bar = prog.querySelector('i'), lbl = $('bgProgLbl');
    prog.hidden = false; lbl.hidden = false; bar.style.width = '4%';
    lbl.textContent = T('Loading the AI model. This is a one-time download of about 40 MB…', 'AI मॉडल लोड हो रहा है। यह लगभग 40 MB का एक बार का डाउनलोड है…');
    return loadAI().then(function (m) {
      return m.removeBackground(st.srcBlob, {
        output: { format: 'image/png' },
        progress: function (key, cur, total) {
          var f = total ? cur / total : 0; bar.style.width = Math.max(4, Math.round(f * 100)) + '%';
          lbl.textContent = (/fetch/.test(key) ? T('Downloading AI model… ', 'AI मॉडल डाउनलोड हो रहा है… ') : T('Working on your photo… ', 'आपकी फोटो पर काम हो रहा है… ')) + Math.round(f * 100) + '%';
        }
      });
    }).then(function (blob) {
      return new Promise(function (res, rej) {
        var u = URL.createObjectURL(blob), im = new Image();
        im.onload = function () {
          var c = document.createElement('canvas'); c.width = im.naturalWidth; c.height = im.naturalHeight;
          c.getContext('2d').drawImage(im, 0, 0); URL.revokeObjectURL(u); st.cut = c; res();
        };
        im.onerror = function () { rej(new Error('decode')); };
        im.src = u;
      });
    }).then(function () { prog.hidden = true; lbl.hidden = true; });
  }

  function effectiveMode() {
    if (st.mode !== 'auto') return st.mode;
    return st.sensed && st.sensed.kind === 'busy' ? 'ai' : 'plain';
  }

  function runRemove() {
    if (!st.srcCanvas || st.busy) return;
    var mode = effectiveMode();
    st.busy = true; $('bgRun').disabled = true;
    var done = function () { st.busy = false; $('bgRun').disabled = false; render(); updateDownload(); };
    if (mode === 'plain') {
      setStatus('', '');
      setTimeout(function () { try { runPlain(); } catch (e) { setStatus('warn', T('Something went wrong. Try a smaller photo.', 'कुछ गड़बड़ हुई। छोटी फोटो आज़माएँ।')); } done(); }, 20);
    } else {
      setStatus('info', T('AI mode runs on your device. The photo is not uploaded.', 'AI मोड आपके डिवाइस पर चलता है। फोटो अपलोड नहीं होती।'));
      runAI().then(function () { setStatus('', ''); done(); }).catch(function () {
        $('bgProg').hidden = true; $('bgProgLbl').hidden = true;
        setStatus('warn', T('Could not load the AI model (internet needed the first time). Try Quick colour mode instead.', 'AI मॉडल लोड नहीं हो सका (पहली बार इंटरनेट चाहिए)। क्विक कलर मोड आज़माएँ।'));
        done();
      });
    }
  }

  /* ---- 3. show / download ---- */
  var BG_PRESETS = { none: null, white: '#ffffff', sky: '#bfd9f2', blue: '#0a66c2', red: '#c8102e', grey: '#e5e5ea' };
  function bgFill() {
    if (st.bgColor === 'custom') return $('bgCustom').value;
    return BG_PRESETS[st.bgColor] || null;
  }

  function compose(forExport) {
    var src = st.view === 'original' || !st.cut ? st.srcCanvas : st.cut;
    var c = document.createElement('canvas'); c.width = src.width; c.height = src.height;
    var x = c.getContext('2d'), fill = (st.view === 'result' && st.cut) || forExport ? bgFill() : null;
    if (fill) { x.fillStyle = fill; x.fillRect(0, 0, c.width, c.height); }
    x.drawImage(src, 0, 0);
    return c;
  }

  function render() {
    if (!st.srcCanvas) return;
    var c = compose(false);
    view.innerHTML = ''; view.appendChild(c);
    var transparent = (st.view === 'original') ? false : !bgFill();
    stage.classList.toggle('nt-checker', transparent && !!st.cut);
    document.querySelectorAll('[data-bgview]').forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-bgview') === st.view ? 'true' : 'false'); });
    document.querySelectorAll('[data-bgcolor]').forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-bgcolor') === st.bgColor ? 'true' : 'false'); });
    $('bgPlainOpts').hidden = effectiveMode() !== 'plain';
    $('bgFormatNote').hidden = !!bgFill();
  }

  function updateDownload() {
    var ok = !!st.cut && $('bgAgree').checked;
    $('bgDl').disabled = !ok;
    $('bgDl').setAttribute('aria-disabled', ok ? 'false' : 'true');
  }

  function download() {
    if (!st.cut) return;
    var fill = bgFill(), fmt = $('bgFmt').value, useJpg = fmt === 'jpg' || (fmt === 'auto' && !!fill);
    if (useJpg && !fill) { // JPG cannot be transparent: fall back to white
      var tmp = compose(true), x = tmp.getContext('2d'); x.globalCompositeOperation = 'destination-over'; x.fillStyle = '#ffffff'; x.fillRect(0, 0, tmp.width, tmp.height);
      return save(tmp, true);
    }
    save(compose(true), useJpg);
  }
  function save(canvas, jpg) {
    canvas.toBlob(function (b) {
      var a = document.createElement('a'); a.href = URL.createObjectURL(b); a.download = st.name + '-no-background.' + (jpg ? 'jpg' : 'png');
      document.body.appendChild(a); a.click(); a.remove(); setTimeout(function () { URL.revokeObjectURL(a.href); }, 4000);
    }, jpg ? 'image/jpeg' : 'image/png', 0.95);
  }

  /* ---- wiring ---- */
  function syncModeButtons() {
    document.querySelectorAll('[data-bgmode]').forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-bgmode') === st.mode ? 'true' : 'false'); });
  }
  document.querySelectorAll('[data-bgmode]').forEach(function (b) {
    b.addEventListener('click', function () { st.mode = b.getAttribute('data-bgmode'); syncModeButtons(); render(); });
  });
  document.querySelectorAll('[data-bgview]').forEach(function (b) { b.addEventListener('click', function () { st.view = b.getAttribute('data-bgview'); render(); }); });
  document.querySelectorAll('[data-bgcolor]').forEach(function (b) {
    b.addEventListener('click', function () { st.bgColor = b.getAttribute('data-bgcolor'); st.view = 'result'; render(); });
  });
  $('bgCustom').addEventListener('input', function () { st.bgColor = 'custom'; st.view = 'result'; render(); });

  var live = null;
  ['bgTol', 'bgSoft'].forEach(function (id) {
    $(id).addEventListener('input', function () {
      $(id + 'V').textContent = $(id).value;
      if (effectiveMode() !== 'plain' || !st.cut || st.busy) return;
      clearTimeout(live); live = setTimeout(function () { runPlain(); render(); }, 120);
    });
  });
  $('bgGlobal').addEventListener('change', function () { if (effectiveMode() === 'plain' && st.sensed && st.sensed.kind !== 'transparent') { runPlain(); render(); } });

  $('bgRun').addEventListener('click', runRemove);
  $('bgDl').addEventListener('click', download);
  $('bgAgree').addEventListener('change', updateDownload);
  $('bgReset').addEventListener('click', function () { fileIn.value = ''; st.srcCanvas = null; st.cut = null; $('bgWork').hidden = true; drop.hidden = false; setStatus('', ''); });
  $('bgAgain').addEventListener('click', function () { fileIn.click(); });

  drop.addEventListener('click', function () { fileIn.click(); });
  drop.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); fileIn.click(); } });
  ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('over'); }); });
  ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('over'); }); });
  drop.addEventListener('drop', function (e) { loadFile(e.dataTransfer.files[0]); });
  fileIn.addEventListener('change', function () { loadFile(fileIn.files[0]); });
  document.addEventListener('paste', function (e) {
    var items = (e.clipboardData || {}).items || [];
    for (var i = 0; i < items.length; i++) if (items[i].type.indexOf('image') === 0) { loadFile(items[i].getAsFile()); break; }
  });
  window.addEventListener('helper:lang', paintSense);

  $('bgTolV').textContent = $('bgTol').value; $('bgSoftV').textContent = $('bgSoft').value;
})();

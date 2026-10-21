/* Helper — Photo & Signature Resize. Exact pixel size and exact KB for exam / job forms.
   Same maths as the old "Photo + Sign" tool: cover-fit crop on white, quality binary search,
   JPEG padded with zero bytes to the exact KB. Added: units + DPI, presets, zoom / drag / rotate. */
(function () {
  'use strict';
  var H = window.HelperImg, T = H.T, $ = function (id) { return document.getElementById(id); };
  var MIME = { jpeg: 'image/jpeg', png: 'image/png', webp: 'image/webp' };
  var MAX_BYTES = 30 * 1048576;

  function group(w, h, kb) { return { w: w, h: h, kb: kb, img: null, iw: 0, ih: 0, name: '', z: 1, x: 0, y: 0, rot: 0, blob: null, key: '', timer: 0, token: 0 }; }
  var st = { step: 1, fmt: 'jpeg', unit: 'px', dpi: 300, nm: '', dob: '', g: { p: group(200, 230, 50), s: group(140, 60, 20) } };

  function px(v) {
    var n = +v || 0, d = st.dpi;
    return Math.round(st.unit === 'px' ? n : st.unit === 'in' ? n * d : st.unit === 'cm' ? n / 2.54 * d : n / 25.4 * d);
  }
  function size(g) { return { w: Math.min(4000, Math.max(10, px(g.w))), h: Math.min(4000, Math.max(10, px(g.h))) }; }
  function wanted(k) { var g = st.g[k]; return px(g.w) > 0 && px(g.h) > 0; }
  function ready(k) { return wanted(k) && st.g[k].img; }
  function label(k) { return k === 'p' ? T('Photo', 'फोटो') : T('Signature', 'सिग्नेचर'); }

  /* ---------- step 1 ---------- */
  function outText(k) {
    var g = st.g[k];
    if (!wanted(k)) return T('Not needed (leave empty to skip)', 'ज़रूरत नहीं (छोड़ने के लिए खाली रखें)');
    var s = size(g), t = T('Output: ', 'आउटपुट: ') + s.w + ' × ' + s.h + ' px';
    if (px(g.w) > 4000 || px(g.h) > 4000) t += ' ' + T('(largest is 4000 px)', '(सबसे बड़ा 4000 px)');
    if (+g.kb) t += st.fmt === 'png' ? ' · ' + T('KB limit needs JPG or WebP', 'KB सीमा के लिए JPG या WebP चुनें') : ', ' + (st.fmt === 'jpeg' ? T('exactly ', 'ठीक ') : T('under ', 'से कम ')) + g.kb + ' KB';
    return t;
  }

  /* ---------- painting (same as the old tool) ---------- */
  function paint(k) {
    var g = st.g[k], cv = $('ps' + k + 'Cv'), s = size(g), w = s.w, h = s.h;
    cv.width = w; cv.height = h;
    var t = cv.getContext('2d');
    t.fillStyle = '#ffffff'; t.fillRect(0, 0, w, h);
    if (g.img) {
      var sw = g.rot % 180 !== 0, iw = sw ? g.ih : g.iw, ih = sw ? g.iw : g.ih;
      var kk = Math.max(w / iw, h / ih) * g.z;
      t.save();
      t.translate(w / 2 + g.x / 100 * w / 2, h / 2 + g.y / 100 * h / 2);
      t.rotate(g.rot * Math.PI / 180); t.scale(kk, kk);
      t.drawImage(g.img, -g.iw / 2, -g.ih / 2);
      t.restore();
    }
    if (k === 'p' && (st.nm || st.dob)) {
      var lines = [st.nm.toUpperCase(), st.dob ? st.dob.split('-').reverse().join('-') : ''].filter(Boolean), bh = Math.round(h * (lines.length > 1 ? 0.2 : 0.12));
      t.fillStyle = '#fff'; t.fillRect(0, h - bh, w, bh); t.fillStyle = '#000'; t.textAlign = 'center'; t.textBaseline = 'middle';
      var fs = bh / lines.length * 0.8; t.font = '700 ' + fs + 'px Arial, sans-serif';
      var mw = Math.max.apply(null, lines.map(function (x) { return t.measureText(x).width; }));
      if (mw > w * 0.94) { fs *= w * 0.94 / mw; t.font = '700 ' + fs + 'px Arial, sans-serif'; }
      lines.forEach(function (x, n) { t.fillText(x, w / 2, h - bh + bh * (n + 0.5) / lines.length); });
    }
    return cv;
  }

  /* how far the picture can move before an empty edge shows (in the -100..100 offset units) */
  function limits(k) {
    var g = st.g[k], s = size(g), sw = g.rot % 180 !== 0, iw = sw ? g.ih : g.iw, ih = sw ? g.iw : g.ih;
    var kk = Math.max(s.w / iw, s.h / ih) * g.z;
    return { x: Math.max(0, (iw * kk - s.w) / s.w * 100), y: Math.max(0, (ih * kk - s.h) / s.h * 100) };
  }
  function clamp(k) {
    var g = st.g[k], l = limits(k);
    g.x = Math.max(-l.x, Math.min(l.x, g.x)); g.y = Math.max(-l.y, Math.min(l.y, g.y));
  }

  /* ---------- encoding (debounced; stale results are dropped) ---------- */
  function schedule(k) {
    var g = st.g[k];
    if (!ready(k)) return;
    var cv = paint(k), key = [cv.width, cv.height, g.z, g.x, g.y, g.rot, st.fmt, g.kb, g.name, k === 'p' ? st.nm + '|' + st.dob : ''].join('|');
    if (key === g.key && g.blob) return info(k);
    g.key = key; g.blob = null; info(k);
    clearTimeout(g.timer);
    var tok = ++g.token;
    g.timer = setTimeout(async function () {
      var mime = MIME[st.fmt], lim = (+g.kb || 0) * 1024;
      var r = await H.toTarget(cv, mime, lim, { exact: st.fmt === 'jpeg' });
      if (tok !== g.token) return;
      if (!r.blob) { g.blob = null; g.err = true; info(k); return; }
      g.err = false; g.blob = r.blob; g.fits = r.fits; info(k);
    }, 200);
  }

  function info(k) {
    var g = st.g[k], el = $('ps' + k + 'Info'), s = size(g), lim = +g.kb || 0;
    document.querySelector('[data-share="' + k + '"]').hidden = !(g.blob && H.canShare(g.blob, fileName(k)));
    if (g.err) { el.className = 'ps-info bad'; el.textContent = T('This browser cannot make this file type. Choose JPG.', 'यह ब्राउज़र यह फ़ाइल नहीं बना सकता। JPG चुनें।'); return; }
    if (!g.blob) { el.className = 'ps-info'; el.textContent = T('Preparing…', 'तैयार हो रहा है…'); return; }
    var kb = (g.blob.size / 1024).toFixed(1), t = s.w + ' × ' + s.h + ' px · ' + kb + ' KB', ok = true;
    if (lim) {
      if (st.fmt === 'png') { t += ' · ' + T('KB limit needs JPG or WebP', 'KB सीमा के लिए JPG या WebP चुनें'); ok = false; }
      else if (!g.fits) { t += ' · ' + T('cannot get under ' + lim + ' KB at this size', 'इस साइज़ पर ' + lim + ' KB से कम नहीं हो सकता'); ok = false; }
      else t += st.fmt === 'jpeg' ? ' ✓ ' + T('exact size', 'सही साइज़') : ' ✓ ' + T('under ' + lim + ' KB', lim + ' KB से कम');
    }
    el.className = 'ps-info ' + (ok ? 'ok' : 'bad'); el.textContent = t;
  }

  function fileName(k) { return (k === 'p' ? 'photo' : 'signature') + '.' + (st.fmt === 'jpeg' ? 'jpg' : st.fmt); }
  function download(k) {
    var g = st.g[k];
    if (!g.img) return H.toast(k === 'p' ? T('Choose the photo image first.', 'पहले फोटो चुनें।') : T('Choose the signature image first.', 'पहले सिग्नेचर चुनें।'));
    if (!g.blob) return H.toast(T('Still preparing. Try again in a moment.', 'अभी तैयार हो रहा है। एक पल बाद फिर कोशिश करें।'));
    H.save(g.blob, fileName(k));
  }

  /* ---------- images ---------- */
  function setImage(k, files) {
    var f = files[0]; if (!f) return;
    if (!/^image\//.test(f.type) && !H.okType(f)) return H.toast(T('That file is not an image. Please choose a JPG, PNG or WebP file.', 'यह फ़ाइल इमेज नहीं है। कृपया JPG, PNG या WebP फ़ाइल चुनें।'));
    if (f.size > MAX_BYTES) return H.toast(T('This image is too large (over 30 MB). Please choose a smaller one.', 'यह इमेज बहुत बड़ी है (30 MB से ऊपर)। कृपया छोटी इमेज चुनें।'));
    H.load(f).then(function (im) {
      var g = st.g[k], d = H.dims(im);
      if (g.img && g.img.close) g.img.close();
      if (g.url) URL.revokeObjectURL(g.url);
      g.img = im; g.iw = d.w; g.ih = d.h; g.name = f.name; g.url = URL.createObjectURL(f);
      g.z = 1; g.x = 0; g.y = 0; g.rot = 0; g.key = ''; g.blob = null;
      render();
    }).catch(function () { H.toast(T('This image could not be opened. Try another file.', 'यह इमेज खुल नहीं पाई। दूसरी फ़ाइल आज़माएँ।')); });
  }

  /* drag to move, pinch / wheel to zoom */
  function bindStage(k) {
    var stage = $('ps' + k + 'Stage'), cv = $('ps' + k + 'Cv'), pts = {}, last = null, pinch = null;
    stage.addEventListener('pointerdown', function (e) { if (!st.g[k].img) return; stage.setPointerCapture(e.pointerId); pts[e.pointerId] = [e.clientX, e.clientY]; last = [e.clientX, e.clientY]; pinch = null; });
    stage.addEventListener('pointermove', function (e) {
      if (!pts[e.pointerId]) return;
      pts[e.pointerId] = [e.clientX, e.clientY];
      var g = st.g[k], ids = Object.keys(pts);
      if (ids.length >= 2) {
        var a = pts[ids[0]], b = pts[ids[1]], d = Math.hypot(a[0] - b[0], a[1] - b[1]);
        if (!pinch) pinch = { d: d, z: g.z };
        g.z = Math.max(1, Math.min(4, pinch.z * d / pinch.d));
      } else if (last) {
        var r = cv.getBoundingClientRect(), s = size(g);
        g.x += (e.clientX - last[0]) * (s.w / r.width) / (s.w / 2) * 100;
        g.y += (e.clientY - last[1]) * (s.h / r.height) / (s.h / 2) * 100;
        last = [e.clientX, e.clientY];
      }
      clamp(k); syncZoom(k); schedule(k);
    });
    function up(e) { delete pts[e.pointerId]; if (!Object.keys(pts).length) { last = null; pinch = null; } }
    stage.addEventListener('pointerup', up); stage.addEventListener('pointercancel', up);
    stage.addEventListener('wheel', function (e) {
      var g = st.g[k]; if (!g.img) return; e.preventDefault();
      g.z = Math.max(1, Math.min(4, g.z * (e.deltaY < 0 ? 1.06 : 0.94))); clamp(k); syncZoom(k); schedule(k);
    }, { passive: false });
  }
  function syncZoom(k) { var g = st.g[k]; $('ps' + k + 'z').value = g.z; $('ps' + k + 'zV').textContent = Math.round(g.z * 100) + '%'; }

  /* ---------- steps ---------- */
  function go(n) {
    if (n >= 2 && !wanted('p') && !wanted('s')) return H.toast(T('Type a width and height for the photo or the signature.', 'फोटो या सिग्नेचर की चौड़ाई और ऊँचाई लिखें।'));
    if (n === 3 && !ready('p') && !ready('s')) return H.toast(T('Choose at least one image.', 'कम से कम एक इमेज चुनें।'));
    st.step = n; render();
    window.scrollTo({ top: $('psApp').offsetTop - 70, behavior: 'smooth' });
  }

  function render() {
    document.querySelectorAll('[data-pane]').forEach(function (p) { p.hidden = +p.getAttribute('data-pane') !== st.step; });
    document.querySelectorAll('.nt-steps [data-step]').forEach(function (s) {
      var n = +s.getAttribute('data-step');
      if (n === st.step) s.setAttribute('aria-current', 'step'); else s.removeAttribute('aria-current');
      s.classList.toggle('done', n < st.step);
    });
    document.body.classList.add('has-dock');
    $('psDpiRow').hidden = st.unit === 'px';
    document.querySelectorAll('[data-unit]').forEach(function (u) { u.textContent = '(' + st.unit + ')'; });
    ['p', 's'].forEach(function (k) {
      var g = st.g[k];
      $('ps' + k + 'Out').textContent = outText(k);
      // step 2
      var box = document.querySelector('[data-group="' + k + '"]'); box.hidden = !wanted(k);
      $('ps' + k + 'Drop').classList.toggle('has', !!g.img);
      $('ps' + k + 'Prev').hidden = !g.img; if (g.url) $('ps' + k + 'Prev').style.backgroundImage = 'url("' + g.url + '")';
      $('ps' + k + 'Name').textContent = g.img ? '✓ ' + g.name + ' · ' + T('tap to change', 'बदलने के लिए टैप करें') : T('Tap to choose, or drop a JPG, PNG or WebP', 'टैप करके चुनें, या JPG, PNG, WebP छोड़ें');
      var s = size(g); $('ps' + k + 'Need').textContent = wanted(k) ? T('needs ', 'चाहिए ') + s.w + ' × ' + s.h + ' px' : '';
      // step 3
      $('ps' + k + 'Card').hidden = !ready(k);
      if (st.step === 3 && ready(k)) { syncZoom(k); schedule(k); }
    });
    $('psDlBoth').hidden = !(ready('p') && ready('s'));
  }

  function setField(key, v) {
    var k = key[0], f = key.slice(1);
    st.g[k][f] = v === '' ? '' : Math.max(0, +v);
    $('ps' + k + 'Preset').value = '';
    render();
  }

  function init() {
    if (!$('psApp')) return;
    ['p', 's'].forEach(function (k) {
      var g = st.g[k];
      $('ps' + k + 'w').value = g.w; $('ps' + k + 'h').value = g.h; $('ps' + k + 'kb').value = g.kb;
      H.picker($('ps' + k + 'Drop'), $('ps' + k + 'File'), function (fs) { setImage(k, fs); });
      bindStage(k);
      $('ps' + k + 'z').addEventListener('input', function () { g.z = +this.value; clamp(k); syncZoom(k); schedule(k); });
      document.querySelector('[data-rot="' + k + '"]').addEventListener('click', function () { g.rot = (g.rot + 90) % 360; g.x = 0; g.y = 0; schedule(k); });
      document.querySelector('[data-center="' + k + '"]').addEventListener('click', function () { g.z = 1; g.x = 0; g.y = 0; syncZoom(k); schedule(k); });
      document.querySelector('[data-dl="' + k + '"]').addEventListener('click', function () { download(k); });
      document.querySelector('[data-share="' + k + '"]').addEventListener('click', function () { if (g.blob) H.share(g.blob, fileName(k)); });
      $('ps' + k + 'Preset').addEventListener('change', function () {
        if (!this.value) return;
        var v = this.value.split('|'), keep = this.value;
        st.unit = 'px'; $('psUnit').value = 'px';
        g.w = +v[0]; g.h = +v[1]; g.kb = +v[2];
        $('ps' + k + 'w').value = g.w; $('ps' + k + 'h').value = g.h; $('ps' + k + 'kb').value = g.kb || '';
        render(); this.value = keep;
      });
    });
    document.querySelectorAll('[data-k]').forEach(function (i) { i.addEventListener('input', function () { setField(i.getAttribute('data-k'), i.value); }); });
    $('psFmt').addEventListener('change', function () { st.fmt = this.value; render(); });
    $('psUnit').addEventListener('change', function () { st.unit = this.value; render(); });
    $('psDpi').addEventListener('input', function () { st.dpi = Math.min(1200, Math.max(72, +this.value || 300)); render(); });
    $('psNm').addEventListener('input', function () { st.nm = this.value; schedule('p'); });
    $('psDob').addEventListener('input', function () { st.dob = this.value; schedule('p'); });
    $('psTo2').addEventListener('click', function () { go(2); });
    $('psTo3').addEventListener('click', function () { go(3); });
    document.querySelectorAll('[data-go]').forEach(function (b) { b.addEventListener('click', function () { go(+b.getAttribute('data-go')); }); });
    $('psDlBoth').addEventListener('click', function () {
      if (!st.g.p.blob || !st.g.s.blob) return H.toast(T('Still preparing. Try again in a moment.', 'अभी तैयार हो रहा है। एक पल बाद फिर कोशिश करें।'));
      download('p'); setTimeout(function () { download('s'); }, 400);
    });
    window.addEventListener('helper:lang', render);
    render();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();

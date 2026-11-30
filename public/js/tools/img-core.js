/* Helper — shared image helpers for the photo tools (compress, resize, passport photo).
   Everything runs in the browser; no file ever leaves the device.
   window.HelperImg = { load, canvas, encode, palettePng, toTarget, zip, crc, save, share, canShare, size, T } */
(function () {
  'use strict';

  var T = function (en, hi) { return document.documentElement.lang === 'hi' ? hi : en; };

  function size(b) {
    if (b < 1024) return b + ' B';
    if (b < 1048576) return (b / 1024).toFixed(b < 10240 ? 1 : 0) + ' KB';
    return (b / 1048576).toFixed(2) + ' MB';
  }

  function okType(f) { return /^image\/(jpeg|jpg|png|webp)$/.test(f.type) || /\.(jpe?g|png|webp)$/i.test(f.name); }

  /* Decode a file into something drawable. Phone photos carry an EXIF rotation; both paths below apply it. */
  function load(file) {
    if (window.createImageBitmap) {
      return createImageBitmap(file, { imageOrientation: 'from-image' }).catch(function () { return loadImg(file); });
    }
    return loadImg(file);
  }
  function loadImg(file) {
    return new Promise(function (res, rej) {
      var u = URL.createObjectURL(file), i = new Image();
      i.onload = function () { res(i); };
      i.onerror = function () { URL.revokeObjectURL(u); rej(new Error('decode')); };
      i.src = u;
    });
  }
  function dims(im) { return { w: im.naturalWidth || im.width, h: im.naturalHeight || im.height }; }

  function canvas(w, h) { var c = document.createElement('canvas'); c.width = Math.max(1, Math.round(w)); c.height = Math.max(1, Math.round(h)); return c; }

  function encode(cv, type, q) {
    return new Promise(function (r) { cv.toBlob(r, type, type === 'image/png' ? undefined : q); });
  }

  /* Hit a KB limit by lowering quality (binary search, same steps as the old Photo + Sign tool).
     opts.exact: pad a JPEG with zero bytes after its end marker so it is exactly the limit (some forms want a minimum).
     opts.shrink: if even the lowest quality is too big, scale the picture down until it fits.
     Returns { blob, canvas, fits }. PNG ignores the limit (it is lossless). */
  async function toTarget(cv, type, limit, opts) {
    opts = opts || {};
    var get = function (c, q) { return encode(c, type, q); };
    var b = await get(cv, 0.95), out = cv;
    if (!b) return { blob: null, canvas: cv, fits: false };
    if (limit && type !== 'image/png' && b.size > limit) {
      var lo = 0.02, hi = 0.95; b = await get(cv, lo);
      if (b.size <= limit) {
        for (var n = 0; n < 8; n++) { var m = (lo + hi) / 2, t = await get(cv, m); if (t.size <= limit) { lo = m; b = t; } else hi = m; }
      } else if (opts.shrink) {
        var src = cv;
        while (b.size > limit && out.width > 16 && out.height > 16) {
          var k = Math.max(0.5, Math.min(0.9, Math.sqrt(limit / b.size)));
          var c2 = canvas(out.width * k, out.height * k), x = c2.getContext('2d');
          if (type === 'image/jpeg') { x.fillStyle = '#fff'; x.fillRect(0, 0, c2.width, c2.height); }
          x.imageSmoothingQuality = 'high'; x.drawImage(src, 0, 0, c2.width, c2.height);
          out = c2; b = await get(out, 0.6);
        }
        if (b.size <= limit) { lo = 0.6; hi = 0.95; for (n = 0; n < 6; n++) { m = (lo + hi) / 2; t = await get(out, m); if (t.size <= limit) { lo = m; b = t; } else hi = m; } }
      }
    }
    var fits = !limit || type === 'image/png' || b.size <= limit;
    if (limit && opts.exact && type === 'image/jpeg' && b.size < limit) b = new Blob([b, new Uint8Array(Math.floor(limit - b.size))], { type: type });
    return { blob: b, canvas: out, fits: fits };
  }

  /* CRC-32 (PNG chunks, ZIP entries) */
  var crcT = null;
  function crc(u8) {
    if (!crcT) { crcT = []; for (var n = 0; n < 256; n++) { var c = n; for (var k = 0; k < 8; k++) c = c & 1 ? 0xedb88320 ^ (c >>> 1) : c >>> 1; crcT[n] = c >>> 0; } }
    var x = 0xffffffff; for (var i = 0; i < u8.length; i++) x = crcT[(x ^ u8[i]) & 255] ^ (x >>> 8);
    return (x ^ 0xffffffff) >>> 0;
  }

  /* Smaller PNG with a colour palette (median cut + Floyd–Steinberg for photos). Transparency is kept.
     Same maths as the old Compress Image page. Needs CompressionStream; returns null without it. */
  async function palettePng(cv, cq) {
    if (!window.CompressionStream) return null;
    await new Promise(function (r) { setTimeout(r); });
    var w = cv.width, h = cv.height, p = cv.getContext('2d').getImageData(0, 0, w, h).data, n = w * h,
        K = cq >= 70 ? 256 : cq >= 50 ? 128 : 64, hist = new Map(), step = Math.max(1, Math.floor(n / 500000)), i, o, k;
    var trans = false; for (i = 0; i < n; i++) if (p[i * 4 + 3] < 255) { trans = true; break; }
    for (i = 0; i < n; i += step) { o = i * 4; k = ((p[o] >> 3) << 13) | ((p[o + 1] >> 3) << 8) | ((p[o + 2] >> 3) << 3) | (p[o + 3] >> 5); hist.set(k, (hist.get(k) || 0) + 1); }
    var ents = []; hist.forEach(function (c, key) { ents.push({ v: [((key >> 13) & 31) * 8 + 4, ((key >> 8) & 31) * 8 + 4, ((key >> 3) & 31) * 8 + 4, Math.round((key & 7) * 255 / 7)], c: c }); });
    function info(l) {
      var best = 0, ch = 0, tot = 0, j, e;
      for (j = 0; j < 4; j++) { var mn = 255, mx = 0; for (e = 0; e < l.length; e++) { if (l[e].v[j] < mn) mn = l[e].v[j]; if (l[e].v[j] > mx) mx = l[e].v[j]; } if (mx - mn > best) { best = mx - mn; ch = j; } }
      for (e = 0; e < l.length; e++) tot += l[e].c;
      return { l: l, ch: ch, score: l.length > 1 ? best * Math.sqrt(tot) : 0 };
    }
    var boxes = [info(ents)];
    while (boxes.length < K) {
      var bi = -1, bs = 0; boxes.forEach(function (b, ix) { if (b.score > bs) { bs = b.score; bi = ix; } }); if (bi < 0) break;
      var b = boxes[bi], ch = b.ch; b.l.sort(function (x, y) { return x.v[ch] - y.v[ch]; });
      var tot = 0; b.l.forEach(function (e) { tot += e.c; }); var acc = 0, cut = 1;
      for (i = 0; i < b.l.length - 1; i++) { acc += b.l[i].c; cut = i + 1; if (acc >= tot / 2) break; }
      boxes.splice(bi, 1, info(b.l.slice(0, cut)), info(b.l.slice(cut)));
    }
    var pal = boxes.map(function (bx) { var s = [0, 0, 0, 0], t = 0; bx.l.forEach(function (e) { for (var j = 0; j < 4; j++) s[j] += e.v[j] * e.c; t += e.c; }); return s.map(function (x) { return Math.round(x / t); }); });
    var cache = new Int16Array(262144).fill(-1), idx = new Uint8Array(n), photo = hist.size > K * 6;
    var er = new Int16Array((w + 2) * 3), en = new Int16Array((w + 2) * 3);
    var cl = function (x) { return x < 0 ? 0 : x > 255 ? 255 : x; };
    for (var y = 0; y < h; y++) {
      for (var x = 0; x < w; x++) {
        o = (y * w + x) * 4; var a = p[o + 3], i3 = (x + 1) * 3, r = p[o], g = p[o + 1], bl = p[o + 2];
        if (photo && a > 127) { r = cl(r + (er[i3] >> 4)); g = cl(g + (er[i3 + 1] >> 4)); bl = cl(bl + (er[i3 + 2] >> 4)); }
        var key2 = ((r >> 3) << 13) | ((g >> 3) << 8) | ((bl >> 3) << 3) | (a >> 5), j = cache[key2];
        if (j < 0) { var bd = 1e9; for (var q = 0; q < pal.length; q++) { var c = pal[q], d = (r - c[0]) * (r - c[0]) + (g - c[1]) * (g - c[1]) + (bl - c[2]) * (bl - c[2]) + (a - c[3]) * (a - c[3]); if (d < bd) { bd = d; j = q; } } cache[key2] = j; }
        idx[y * w + x] = j;
        if (photo && a > 127) { var pc = pal[j], e3 = [r - pc[0], g - pc[1], bl - pc[2]]; for (k = 0; k < 3; k++) { er[i3 + 3 + k] += e3[k] * 7; en[x * 3 + k] += e3[k] * 3; en[i3 + k] += e3[k] * 5; en[i3 + 3 + k] += e3[k]; } }
      }
      er = en; en = new Int16Array((w + 2) * 3);
    }
    var raw = new Uint8Array(h * (w + 1)); for (y = 0; y < h; y++) raw.set(idx.subarray(y * w, y * w + w), y * (w + 1) + 1);
    var z = new Uint8Array(await new Response(new Blob([raw]).stream().pipeThrough(new CompressionStream('deflate'))).arrayBuffer());
    function chunk(t, d) { var out = new Uint8Array(12 + d.length), v = new DataView(out.buffer); v.setUint32(0, d.length); for (var m = 0; m < 4; m++) out[4 + m] = t.charCodeAt(m); out.set(d, 8); v.setUint32(8 + d.length, crc(out.subarray(4, 8 + d.length))); return out; }
    var ih = new Uint8Array(13), iv = new DataView(ih.buffer); iv.setUint32(0, w); iv.setUint32(4, h); ih[8] = 8; ih[9] = 3;
    var plte = new Uint8Array(pal.length * 3); pal.forEach(function (c, ix) { plte[ix * 3] = c[0]; plte[ix * 3 + 1] = c[1]; plte[ix * 3 + 2] = c[2]; });
    var parts = [new Uint8Array([137, 80, 78, 71, 13, 10, 26, 10]), chunk('IHDR', ih), chunk('PLTE', plte)];
    if (trans) parts.push(chunk('tRNS', new Uint8Array(pal.map(function (c) { return c[3]; }))));
    parts.push(chunk('IDAT', z), chunk('IEND', new Uint8Array(0)));
    return new Blob(parts, { type: 'image/png' });
  }

  /* Stored (uncompressed) ZIP — images are already compressed. Same names → "1-name", "2-name". */
  async function zip(list) {
    var enc = new TextEncoder(), parts = [], cen = [], off = 0, used = {}, now = new Date(),
        dt = ((now.getFullYear() - 1980) << 9) | ((now.getMonth() + 1) << 5) | now.getDate(),
        tm = (now.getHours() << 11) | (now.getMinutes() << 5) | (now.getSeconds() >> 1);
    for (var i = 0; i < list.length; i++) {
      var it = list[i], nm = it.name; if (used[nm]) nm = (used[nm]++) + '-' + nm; else used[nm] = 1;
      var nb = enc.encode(nm), data = new Uint8Array(await it.blob.arrayBuffer()), c = crc(data);
      var lh = new DataView(new ArrayBuffer(30)); lh.setUint32(0, 0x04034b50, true); lh.setUint16(4, 20, true); lh.setUint16(6, 0x800, true); lh.setUint16(10, tm, true); lh.setUint16(12, dt, true); lh.setUint32(14, c, true); lh.setUint32(18, data.length, true); lh.setUint32(22, data.length, true); lh.setUint16(26, nb.length, true);
      parts.push(lh, nb, data);
      var ch = new DataView(new ArrayBuffer(46)); ch.setUint32(0, 0x02014b50, true); ch.setUint16(4, 20, true); ch.setUint16(6, 20, true); ch.setUint16(8, 0x800, true); ch.setUint16(12, tm, true); ch.setUint16(14, dt, true); ch.setUint32(16, c, true); ch.setUint32(20, data.length, true); ch.setUint32(24, data.length, true); ch.setUint16(28, nb.length, true); ch.setUint32(42, off, true);
      cen.push(ch, nb); off += 30 + nb.length + data.length;
    }
    var csz = 0; cen.forEach(function (x) { csz += x.byteLength; });
    var end = new DataView(new ArrayBuffer(22));
    end.setUint32(0, 0x06054b50, true); end.setUint16(8, list.length, true); end.setUint16(10, list.length, true); end.setUint32(12, csz, true); end.setUint32(16, off, true);
    return new Blob(parts.concat(cen, [end]), { type: 'application/zip' });
  }

  function save(blob, name) {
    var u = URL.createObjectURL(blob), a = document.createElement('a');
    a.href = u; a.download = name; document.body.appendChild(a); a.click(); a.remove();
    setTimeout(function () { URL.revokeObjectURL(u); }, 30000);
  }
  function canShare(blob, name) {
    try { return !!(navigator.canShare && navigator.canShare({ files: [new File([blob], name, { type: blob.type })] })); } catch (e) { return false; }
  }
  function share(blob, name) {
    var f = new File([blob], name, { type: blob.type });
    return navigator.share({ files: [f], title: name }).catch(function (e) { if (e && e.name !== 'AbortError') save(blob, name); });
  }

  var toastEl = null, toastTimer = 0;
  function toast(msg, ok) {
    if (!toastEl) { toastEl = document.createElement('div'); toastEl.className = 'nt-toast'; toastEl.setAttribute('role', 'status'); toastEl.addEventListener('click', function () { toastEl.hidden = true; }); document.body.appendChild(toastEl); }
    toastEl.textContent = msg; toastEl.classList.toggle('ok', !!ok); toastEl.hidden = false;
    clearTimeout(toastTimer); toastTimer = setTimeout(function () { toastEl.hidden = true; }, 5500);
  }

  /* Drop zone + hidden <input type=file>: click, Enter/Space, drag-and-drop and Ctrl+V paste all call onFiles(FileList|File[]). */
  function picker(zone, input, onFiles) {
    function open() { input.click(); }
    zone.addEventListener('click', open);
    zone.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); } });
    input.addEventListener('change', function () { if (input.files.length) onFiles(Array.prototype.slice.call(input.files)); input.value = ''; });
    [zone].concat(zone.dataset.dropAlso ? [document.querySelector(zone.dataset.dropAlso)] : []).forEach(function (el) {
      if (!el) return;
      el.addEventListener('dragover', function (e) { e.preventDefault(); zone.classList.add('over'); });
      el.addEventListener('dragleave', function () { zone.classList.remove('over'); });
      el.addEventListener('drop', function (e) { e.preventDefault(); zone.classList.remove('over'); if (e.dataTransfer.files.length) onFiles(Array.prototype.slice.call(e.dataTransfer.files)); });
    });
    document.addEventListener('paste', function (e) {
      if (/^(INPUT|TEXTAREA)$/.test((e.target || {}).tagName || '')) return;
      var fs = Array.prototype.filter.call((e.clipboardData || {}).files || [], function (f) { return /^image\//.test(f.type); });
      if (fs.length) onFiles(fs);
    });
  }

  /* One-page PDF holding a JPEG at an exact paper size (mm). Hand-written, no library — same as the old passport tool. */
  async function pdfFromCanvas(cv, wmm, hmm) {
    var jpg = new Uint8Array(await (await encode(cv, 'image/jpeg', 0.95)).arrayBuffer());
    var W = (wmm * 72 / 25.4).toFixed(2), Hh = (hmm * 72 / 25.4).toFixed(2), enc = new TextEncoder(), parts = [], offs = [], len = 0;
    function put(x) { var b = typeof x === 'string' ? enc.encode(x) : x; parts.push(b); len += b.length; }
    function obj(n, body) { offs[n] = len; put(n + ' 0 obj\n' + body + '\nendobj\n'); }
    put('%PDF-1.4\n%\xE2\xE3\xCF\xD3\n');
    obj(1, '<< /Type /Catalog /Pages 2 0 R >>');
    obj(2, '<< /Type /Pages /Kids [3 0 R] /Count 1 >>');
    obj(3, '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' + W + ' ' + Hh + '] /Resources << /XObject << /Im0 4 0 R >> >> /Contents 5 0 R >>');
    offs[4] = len; put('4 0 obj\n<< /Type /XObject /Subtype /Image /Width ' + cv.width + ' /Height ' + cv.height + ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ' + jpg.length + ' >>\nstream\n'); put(jpg); put('\nendstream\nendobj\n');
    var content = 'q ' + W + ' 0 0 ' + Hh + ' 0 0 cm /Im0 Do Q';
    obj(5, '<< /Length ' + content.length + ' >>\nstream\n' + content + '\nendstream');
    var xref = len, x = 'xref\n0 6\n0000000000 65535 f \n';
    for (var i = 1; i <= 5; i++) x += String(offs[i]).padStart(10, '0') + ' 00000 n \n';
    put(x + 'trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n' + xref + '\n%%EOF');
    return new Blob(parts, { type: 'application/pdf' });
  }

  /* Many-page PDF of JPEG pictures placed in mm.
     pages: [{ w, h, items: [{ blob (JPEG), px: [width, height], x, y, w, h, cut }] }] — x/y from the top-left; cut draws a dashed cutting line. */
  async function pdfPages(pages) {
    var enc = new TextEncoder(), parts = [], offs = [], len = 0, id = 2, k = 72 / 25.4, f = function (v) { return (v * k).toFixed(2); };
    function put(x) { var b = typeof x === 'string' ? enc.encode(x) : x; parts.push(b); len += b.length; }
    function obj(n, body) { offs[n] = len; put(n + ' 0 obj\n' + body + '\nendobj\n'); }
    function stream(n, dict, bytes) { offs[n] = len; put(n + ' 0 obj\n<< ' + dict + ' /Length ' + bytes.length + ' >>\nstream\n'); put(bytes); put('\nendstream\nendobj\n'); }
    put('%PDF-1.4\n%\xE2\xE3\xCF\xD3\n');
    var plan = pages.map(function (pg) { return { id: ++id, cs: ++id, ims: pg.items.map(function () { return ++id; }) }; });
    obj(1, '<< /Type /Catalog /Pages 2 0 R >>');
    obj(2, '<< /Type /Pages /Kids [' + plan.map(function (p) { return p.id + ' 0 R'; }).join(' ') + '] /Count ' + pages.length + ' >>');
    for (var i = 0; i < pages.length; i++) {
      var pg = pages[i], p = plan[i], cs = '';
      obj(p.id, '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' + f(pg.w) + ' ' + f(pg.h) + '] /Resources << /XObject << ' +
        pg.items.map(function (it, j) { return '/Im' + j + ' ' + p.ims[j] + ' 0 R'; }).join(' ') + ' >> >> /Contents ' + p.cs + ' 0 R >>');
      pg.items.forEach(function (it, j) {
        cs += 'q ' + f(it.w) + ' 0 0 ' + f(it.h) + ' ' + f(it.x) + ' ' + f(pg.h - it.y - it.h) + ' cm /Im' + j + ' Do Q\n';
        if (it.cut) cs += 'q 0.55 G 0.5 w [3 2] 0 d ' + f(it.x - 0.4) + ' ' + f(pg.h - it.y - it.h - 0.4) + ' ' + f(it.w + 0.8) + ' ' + f(it.h + 0.8) + ' re S Q\n';
      });
      stream(p.cs, '', enc.encode(cs));
      for (var j = 0; j < pg.items.length; j++) {
        var it = pg.items[j];
        stream(p.ims[j], '/Type /XObject /Subtype /Image /Width ' + it.px[0] + ' /Height ' + it.px[1] + ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode', new Uint8Array(await it.blob.arrayBuffer()));
      }
    }
    var xref = len, x = 'xref\n0 ' + (id + 1) + '\n0000000000 65535 f \n';
    for (var n = 1; n <= id; n++) x += String(offs[n]).padStart(10, '0') + ' 00000 n \n';
    put(x + 'trailer\n<< /Size ' + (id + 1) + ' /Root 1 0 R >>\nstartxref\n' + xref + '\n%%EOF');
    return new Blob(parts, { type: 'application/pdf' });
  }

  /* Print the same pages as pdfPages from a hidden frame, at 100% scale and no margins. */
  function printPages(pages) {
    var urls = [], html = pages.map(function (pg) {
      return '<div class="pg" style="width:' + pg.w + 'mm;height:' + pg.h + 'mm">' + pg.items.map(function (it) {
        var u = URL.createObjectURL(it.blob); urls.push(u);
        return '<img src="' + u + '" style="left:' + it.x + 'mm;top:' + it.y + 'mm;width:' + it.w + 'mm;height:' + it.h + 'mm' + (it.cut ? ';outline:0.2mm dashed #8c8c8c;outline-offset:0.4mm' : '') + '">';
      }).join('') + '</div>';
    }).join('');
    var fr = document.createElement('iframe');
    fr.setAttribute('aria-hidden', 'true'); fr.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;visibility:hidden';
    fr.srcdoc = '<!doctype html><style>@page{size:' + pages[0].w + 'mm ' + pages[0].h + 'mm;margin:0}html,body{margin:0}.pg{position:relative;overflow:hidden;break-after:page;page-break-after:always}.pg:last-child{break-after:auto;page-break-after:auto}img{position:absolute;display:block}</style>' + html +
      '<script>var im=document.images,n=im.length;function go(){if(--n<=0)setTimeout(function(){window.focus();window.print()},150)}for(var i=0;i<im.length;i++){if(im[i].complete)go();else{im[i].onload=go;im[i].onerror=go}}<\/script>';
    document.body.appendChild(fr);
    setTimeout(function () { fr.remove(); urls.forEach(URL.revokeObjectURL); }, 120000);
  }

  /* Print a canvas at an exact paper size from a hidden frame (100% scale, no margins). */
  function printCanvas(cv, wmm, hmm) {
    var fr = document.createElement('iframe');
    fr.setAttribute('aria-hidden', 'true'); fr.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;visibility:hidden';
    fr.srcdoc = '<!doctype html><style>@page{size:' + wmm + 'mm ' + hmm + 'mm;margin:0}html,body{margin:0;width:' + wmm + 'mm;height:' + hmm + 'mm;overflow:hidden}img{position:absolute;left:0;top:0;display:block;width:' + wmm + 'mm;height:' + hmm + 'mm}</style><img src="' + cv.toDataURL('image/jpeg', 0.95) + '" onload="setTimeout(function(){window.focus();window.print()},150)">';
    document.body.appendChild(fr);
    setTimeout(function () { fr.remove(); }, 60000);
  }

  /* ctx.filter is missing on older Safari: apply brightness / contrast / saturate to the pixels instead. */
  var filterOk = (function () { try { return typeof document.createElement('canvas').getContext('2d').filter === 'string'; } catch (e) { return false; } })();
  function manualFilter(cv, bri, con, sat) {
    if (bri === 100 && con === 100 && sat === 100) return;
    var c = cv.getContext('2d'), im = c.getImageData(0, 0, cv.width, cv.height), d = im.data, b = bri / 100, k = con / 100, s = sat / 100;
    for (var i = 0; i < d.length; i += 4) {
      var r = d[i] * b, g = d[i + 1] * b, bl = d[i + 2] * b;
      r = (r - 127.5) * k + 127.5; g = (g - 127.5) * k + 127.5; bl = (bl - 127.5) * k + 127.5;
      var l = 0.2126 * r + 0.7152 * g + 0.0722 * bl;
      d[i] = l + (r - l) * s; d[i + 1] = l + (g - l) * s; d[i + 2] = l + (bl - l) * s;
    }
    c.putImageData(im, 0, 0);
  }

  function baseName(n) { return String(n || 'image').replace(/\.[^.]+$/, ''); }

  window.HelperImg = { toast: toast, picker: picker, baseName: baseName, pdfFromCanvas: pdfFromCanvas, printCanvas: printCanvas, pdfPages: pdfPages, printPages: printPages, filterOk: filterOk, manualFilter: manualFilter, T: T, size: size, okType: okType, load: load, dims: dims, canvas: canvas, encode: encode, toTarget: toTarget, palettePng: palettePng, crc: crc, zip: zip, save: save, share: share, canShare: canShare };
})();

/* Helper — ID Card Print (front & back). Crop each side by its 4 corners (straightened to the card shape), fix colour and
   contrast, then lay both sides next to each other on A4 like the Aadhaar print: cut the strip, fold it in the middle and
   laminate. Everything runs in the browser. */
(function () {
  'use strict';
  if (!document.getElementById('icApp') || !window.HelperImg) return;

  var H = window.HelperImg, T = H.T, $ = function (id) { return document.getElementById(id); };
  var MAXSRC = 2600, PREV = 900, DPI = 450, PAGE = [210, 297], EDGE = 6, MARK = 5, RADIUS = 3.18;
  var SIZES = { id: [85.6, 54], visit: [90, 55], big: [100, 63] };
  var FULL = [[0, 0], [1, 0], [1, 1], [0, 1]];
  var SIDES = ['front', 'back'];
  function defAdj() { return { look: 'orig', bri: 0, con: 0, sat: 0, shp: 0, thr: 140 }; }
  var st = { sides: { front: null, back: null }, tab: 'front', view: 'crop', ori: 'land', oriAuto: true, copies: 1, pos: 'mid', pad: 2, busy: false };
  var tick = function () { return new Promise(function (r) { setTimeout(r, 16); }); };
  var cl = function (v) { return v < 0 ? 0 : v > 255 ? 255 : v; };
  var fullQuad = function () { return FULL.map(function (p) { return p.slice(); }); };

  /* ---------- geometry (same maths as the Document Scanner) ---------- */
  function sortCorners(q) {
    var cx = 0, cy = 0; q.forEach(function (p) { cx += p[0] / 4; cy += p[1] / 4; });
    var s = q.slice().sort(function (a, b) { return Math.atan2(a[1] - cy, a[0] - cx) - Math.atan2(b[1] - cy, b[0] - cx); });
    var k = 0; s.forEach(function (p, i) { if (p[0] + p[1] < s[k][0] + s[k][1]) k = i; });
    return s.slice(k).concat(s.slice(0, k)).map(function (p) { return [p[0], p[1]]; });
  }
  function isFull(q) { return q.every(function (p, i) { return Math.abs(p[0] - FULL[i][0]) < 0.002 && Math.abs(p[1] - FULL[i][1]) < 0.002; }); }

  function homography(w, h, s) {
    var d = [[0, 0], [w, 0], [w, h], [0, h]], A = [], i, j, k;
    for (i = 0; i < 4; i++) {
      var x = d[i][0], y = d[i][1], u = s[i][0], v = s[i][1];
      A.push([x, y, 1, 0, 0, 0, -u * x, -u * y, u]);
      A.push([0, 0, 0, x, y, 1, -v * x, -v * y, v]);
    }
    for (i = 0; i < 8; i++) {
      var m = i; for (j = i + 1; j < 8; j++) if (Math.abs(A[j][i]) > Math.abs(A[m][i])) m = j;
      var t = A[i]; A[i] = A[m]; A[m] = t;
      for (j = 0; j < 8; j++) if (j !== i) { var f = A[j][i] / A[i][i]; for (k = i; k < 9; k++) A[j][k] -= f * A[i][k]; }
    }
    return A.map(function (r, n) { return r[8] / r[n]; }).concat(1);
  }

  /* Cut the card out of the photo and stretch it to exactly W × Hh pixels (the card shape). */
  function warp(src, quad, W, Hh) {
    W = Math.max(8, Math.round(W)); Hh = Math.max(8, Math.round(Hh));
    var out = H.canvas(W, Hh), oc = out.getContext('2d');
    if (isFull(quad)) { oc.imageSmoothingQuality = 'high'; oc.drawImage(src, 0, 0, W, Hh); return out; }
    var sw = src.width, sh = src.height, P = quad.map(function (p) { return [p[0] * sw, p[1] * sh]; });
    // shrinking a lot: pre-scale the source first so the bilinear sampling does not alias
    var srcW = Math.hypot(P[1][0] - P[0][0], P[1][1] - P[0][1]), f = srcW / W;
    if (f > 2) {
      var k = Math.max(1 / f * 1.5, 0.05), s2 = H.canvas(sw * k, sh * k), x2 = s2.getContext('2d');
      x2.imageSmoothingQuality = 'high'; x2.drawImage(src, 0, 0, s2.width, s2.height);
      src = s2; sw = s2.width; sh = s2.height; P = quad.map(function (p) { return [p[0] * sw, p[1] * sh]; });
    }
    var m = homography(W, Hh, P), sd = src.getContext('2d').getImageData(0, 0, sw, sh).data;
    var od = oc.createImageData(W, Hh), o = od.data, n = 0;
    for (var y = 0; y < Hh; y++) {
      for (var x = 0; x < W; x++, n += 4) {
        var px = x + 0.5, py = y + 0.5, z = m[6] * px + m[7] * py + 1, u = (m[0] * px + m[1] * py + m[2]) / z - 0.5, v = (m[3] * px + m[4] * py + m[5]) / z - 0.5;
        if (u < 0) u = 0; else if (u > sw - 1.001) u = sw - 1.001;
        if (v < 0) v = 0; else if (v > sh - 1.001) v = sh - 1.001;
        var x0 = u | 0, y0 = v | 0, fx = u - x0, fy = v - y0, i0 = (y0 * sw + x0) * 4, i1 = i0 + sw * 4;
        for (var c = 0; c < 3; c++) {
          var a = sd[i0 + c] + (sd[i0 + 4 + c] - sd[i0 + c]) * fx, b = sd[i1 + c] + (sd[i1 + 4 + c] - sd[i1 + c]) * fx;
          o[n + c] = a + (b - a) * fy;
        }
        o[n + 3] = 255;
      }
    }
    oc.putImageData(od, 0, 0);
    return out;
  }

  /* Binary dilate / erode with a square window, separable (running counts). */
  function morph(mask, w, h, r, grow) {
    var tmp = new Uint8Array(w * h), out = new Uint8Array(w * h), x, y, j, need = grow ? 1 : 2 * r + 1;
    for (y = 0; y < h; y++) for (x = 0; x < w; x++) {
      var s = 0; for (j = -r; j <= r; j++) { var xx = x + j; s += (xx < 0 || xx >= w) ? (grow ? 0 : 1) : mask[y * w + xx]; }
      tmp[y * w + x] = s >= need ? 1 : 0;
    }
    for (y = 0; y < h; y++) for (x = 0; x < w; x++) {
      var s2 = 0; for (j = -r; j <= r; j++) { var yy = y + j; s2 += (yy < 0 || yy >= h) ? (grow ? 0 : 1) : tmp[yy * w + x]; }
      out[y * w + x] = s2 >= need ? 1 : 0;
    }
    return out;
  }

  /* Find the card: everything that differs from the colour around the photo's edge (works for a card on a dark table and for a
     card on a white scanner bed), closed into one blob, then the blob's 4 extreme corners. Whole photo when nothing clear is found. */
  function detect(src) {
    var k = Math.min(1, 360 / Math.max(src.width, src.height)), w = Math.max(8, Math.round(src.width * k)), h = Math.max(8, Math.round(src.height * k));
    var c = H.canvas(w, h), x = c.getContext('2d'); x.imageSmoothingQuality = 'high'; x.drawImage(src, 0, 0, w, h);
    var d = x.getImageData(0, 0, w, h).data, i, tot = w * h;
    var br = [], bg = [], bb = [];
    function edgePx(p) { br.push(d[p * 4]); bg.push(d[p * 4 + 1]); bb.push(d[p * 4 + 2]); }
    for (i = 0; i < w; i++) { edgePx(i); edgePx(w + i); edgePx((h - 1) * w + i); edgePx((h - 2) * w + i); }
    for (i = 0; i < h; i++) { edgePx(i * w); edgePx(i * w + 1); edgePx(i * w + w - 1); edgePx(i * w + w - 2); }
    var med = function (a) { a.sort(function (p, q) { return p - q; }); return a[a.length >> 1]; };
    var R = med(br), G = med(bg), B = med(bb);
    var diff = new Uint8Array(tot), hist = new Array(256).fill(0);
    for (i = 0; i < tot; i++) {
      var v = Math.max(Math.abs(d[i * 4] - R), Math.abs(d[i * 4 + 1] - G), Math.abs(d[i * 4 + 2] - B));
      diff[i] = v; hist[v]++;
    }
    var sum = 0, sB = 0, wB = 0, best = 0, thr = 30;
    for (i = 0; i < 256; i++) sum += i * hist[i];
    for (i = 0; i < 256; i++) {
      wB += hist[i]; if (!wB) continue; var wF = tot - wB; if (!wF) break;
      sB += i * hist[i]; var mB = sB / wB, mF = (sum - sB) / wF, b = wB * wF * (mB - mF) * (mB - mF);
      if (b > best) { best = b; thr = i; }
    }
    // a dull card on a white scanner bed differs from it by only ~20-40 levels, so stay low (but above JPEG noise)
    thr = Math.max(16, Math.min(thr * 0.5, 30));
    var mask = new Uint8Array(tot); for (i = 0; i < tot; i++) mask[i] = diff[i] > thr ? 1 : 0;
    var r = Math.max(2, Math.round(Math.min(w, h) / 70));
    mask = morph(morph(mask, w, h, r, true), w, h, r, false);
    var edge = 0, en = 0;
    for (i = 0; i < w; i++) { edge += mask[i] + mask[(h - 1) * w + i]; en += 2; }
    for (i = 0; i < h; i++) { edge += mask[i * w] + mask[i * w + w - 1]; en += 2; }
    if (edge / en > 0.45) return fullQuad();
    var lab = new Int32Array(tot), sizes = [0], bestN = 0, L = 0, stack = [];
    for (i = 0; i < tot; i++) {
      if (!mask[i] || lab[i]) continue;
      L++; var cnt = 0; stack.push(i); lab[i] = L;
      while (stack.length) {
        var p = stack.pop(), px = p % w, py = (p - px) / w; cnt++;
        if (px > 0 && mask[p - 1] && !lab[p - 1]) { lab[p - 1] = L; stack.push(p - 1); }
        if (px < w - 1 && mask[p + 1] && !lab[p + 1]) { lab[p + 1] = L; stack.push(p + 1); }
        if (py > 0 && mask[p - w] && !lab[p - w]) { lab[p - w] = L; stack.push(p - w); }
        if (py < h - 1 && mask[p + w] && !lab[p + w]) { lab[p + w] = L; stack.push(p + w); }
      }
      sizes[L] = cnt;
      if (cnt > bestN) bestN = cnt;
    }
    // the card can fall apart into pieces (white parts look like the bed): keep every big piece, drop specks
    var keep = new Uint8Array(L + 1), area = 0;
    for (var j = 1; j <= L; j++) if (sizes[j] >= Math.max(tot * 0.002, bestN * 0.05)) { keep[j] = 1; area += sizes[j]; }
    if (area < tot * 0.06) return fullQuad();
    var tl = [0, 0, 1e9], tr = [0, 0, -1e9], bR = [0, 0, -1e9], bl = [0, 0, 1e9];
    for (i = 0; i < tot; i++) {
      if (!keep[lab[i]]) continue;
      var X = i % w, Y = (i - X) / w;
      if (X + Y < tl[2]) tl = [X, Y, X + Y]; if (X + Y > bR[2]) bR = [X, Y + 1, X + Y];
      if (X - Y > tr[2]) tr = [X + 1, Y, X - Y]; if (X - Y < bl[2]) bl = [X, Y + 1, X - Y];
    }
    bR[0] += 1;
    return sortCorners([tl, tr, bR, bl].map(function (q) { return [Math.min(1, q[0] / w), Math.min(1, q[1] / h)]; }));
  }

  /* ---------- colour & contrast ---------- */
  function isPlain(a) { return a.look === 'orig' && !a.bri && !a.con && !a.sat && !a.shp; }

  function adjust(cv, a, scale) {
    if (isPlain(a)) return cv;
    var c = cv.getContext('2d'), w = cv.width, h = cv.height, im = c.getImageData(0, 0, w, h), d = im.data, n = d.length, i;
    if (a.shp) {   // unsharp mask with a 3×3 box blur (stronger on big output so it looks the same as the preview)
      var amt = a.shp / 100 * 1.6 * (scale || 1), s = new Uint8ClampedArray(d), W4 = w * 4;
      for (var y = 1; y < h - 1; y++) for (var x = 1; x < w - 1; x++) {
        var p = (y * w + x) * 4;
        for (var ch = 0; ch < 3; ch++) {
          var q = p + ch, bl = (s[q - W4 - 4] + s[q - W4] + s[q - W4 + 4] + s[q - 4] + s[q] + s[q + 4] + s[q + W4 - 4] + s[q + W4] + s[q + W4 + 4]) / 9;
          d[q] = s[q] + (s[q] - bl) * amt;
        }
      }
    }
    var lo = 0, hi = 255;
    if (a.look === 'auto') {   // levels: stretch the darkest 0.5% to black and the brightest 2% to white
      // skip a band at the edges: a crop a little outside the card would bring in the scanner bed and spoil the white point
      var hist = new Uint32Array(256), cnt = 0, bx = Math.round(w * 0.04), by = Math.round(h * 0.04);
      for (var yy = by; yy < h - by; yy += 2) for (var xx = bx; xx < w - bx; xx += 2) {
        var o = (yy * w + xx) * 4; hist[(d[o] * 0.299 + d[o + 1] * 0.587 + d[o + 2] * 0.114) | 0]++; cnt++;
      }
      var acc = 0, cut = cnt * 0.005;
      for (lo = 0; lo < 255; lo++) { acc += hist[lo]; if (acc > cut) break; }
      acc = 0; cut = cnt * 0.02; for (hi = 255; hi > 0; hi--) { acc += hist[hi]; if (acc > cut) break; }
      if (hi - lo < 60) { lo = 0; hi = 255; }
    }
    var cc = a.con * 2.55, kc = (259 * (cc + 255)) / (255 * (259 - cc)), add = a.bri * 2.2, lut = new Float32Array(256);
    for (i = 0; i < 256; i++) lut[i] = ((i - lo) * 255 / (hi - lo) - 128) * kc + 128 + add;
    var mono = a.look === 'gray' || a.look === 'bw', sat = mono ? 0 : (1 + a.sat / 100) * (a.look === 'auto' ? 1.12 : 1);
    for (i = 0; i < n; i += 4) {
      var r = lut[d[i]], g = lut[d[i + 1]], b = lut[d[i + 2]], l = r * 0.299 + g * 0.587 + b * 0.114;
      if (a.look === 'bw') { var v = cl((l - a.thr) * 6 + 128); d[i] = d[i + 1] = d[i + 2] = v; continue; }
      d[i] = cl(l + (r - l) * sat); d[i + 1] = cl(l + (g - l) * sat); d[i + 2] = cl(l + (b - l) * sat);
    }
    c.putImageData(im, 0, 0);
    return cv;
  }

  /* ---------- card size & sheet layout (all in mm) ---------- */
  function cardMM() {
    var s = $('icSize').value, a;
    if (s === 'custom') {
      var w = Math.min(140, Math.max(40, +$('icCW').value || 86)), h = Math.min(100, Math.max(25, +$('icCH').value || 54));
      a = [Math.max(w, h), Math.min(w, h)];
    } else a = SIZES[s];
    return st.ori === 'port' ? [a[1], a[0]] : [a[0], a[1]];
  }

  /* Like the Aadhaar print: each card sits in a white frame (border `pad` mm), front and back next to each other, so the fold
     falls in the white gap between them, exactly in the middle of the page. After folding the card has an even white edge.
     When two frames are too wide for A4 the back goes under the front instead, turned upside down, so it still reads the
     right way up after folding. */
  function layout() {
    var c = cardMM(), W = c[0], Hc = c[1], pad = st.pad, fw = W + 2 * pad, fh = Hc + 2 * pad;
    var side = 2 * fw + 2 * MARK + 2 * EDGE <= PAGE[0];
    var setW = side ? 2 * fw : fw, setH = side ? fh : 2 * fh, gap = 2 * MARK;   // strips touch margin to margin, marks never overlap
    var maxN = Math.max(1, Math.floor((PAGE[1] - 2 * (EDGE + MARK) + gap) / (setH + gap)));
    var n = Math.min(st.copies, maxN), block = n * setH + (n - 1) * gap;
    var y0 = st.pos === 'top' ? EDGE + MARK : st.pos === 'bot' ? PAGE[1] - EDGE - MARK - block : (PAGE[1] - block) / 2;
    var x0 = (PAGE[0] - setW) / 2, sets = [];
    for (var i = 0; i < n; i++) sets.push({ x: x0, y: y0 + i * (setH + gap) });
    return { W: W, Hc: Hc, pad: pad, fw: fw, fh: fh, side: side, setW: setW, setH: setH, n: n, maxN: maxN, sets: sets,
      cut: $('icCut').checked, fold: $('icFoldLn').checked, r: $('icRound').checked ? RADIUS : 0 };
  }

  function rrect(x, X, Y, w, h, r) {
    x.beginPath();
    if (r && x.roundRect) x.roundRect(X, Y, w, h, r);
    else if (r) { x.moveTo(X + r, Y); x.arcTo(X + w, Y, X + w, Y + h, r); x.arcTo(X + w, Y + h, X, Y + h, r); x.arcTo(X, Y + h, X, Y, r); x.arcTo(X, Y, X + w, Y, r); x.closePath(); }
    else x.rect(X, Y, w, h);
  }
  /* Frame outline without the edge on the fold (open: 0 top, 1 right, 2 bottom, 3 left), so the strip has one cutting line around it. */
  function openOutline(x, X, Y, w, h, r, open) {
    var C = [[X, Y], [X + w, Y], [X + w, Y + h], [X, Y + h]], e = open, a = C[e], b = C[(e + 1) % 4], len = Math.hypot(b[0] - a[0], b[1] - a[1]);
    var t = len ? Math.max(0, len - r) / len : 0;
    x.beginPath(); x.moveTo(a[0] + (b[0] - a[0]) * t, a[1] + (b[1] - a[1]) * t);
    for (var j = 1; j <= 4; j++) { var p = C[(e + j) % 4], q = C[(e + j + 1) % 4]; if (r) x.arcTo(p[0], p[1], q[0], q[1], r); else x.lineTo(p[0], p[1]); }
    if (!r) x.lineTo(a[0], a[1]);
    x.stroke();
  }

  /* Small scissors (two rings and two blades), drawn so it prints the same everywhere — no font needed. */
  function scissors(x, cx, cy, s) {
    x.save(); x.translate(cx, cy); x.lineWidth = s * 0.11; x.setLineDash([]);
    x.beginPath(); x.arc(-s * 0.32, -s * 0.2, s * 0.16, 0, Math.PI * 2); x.stroke();
    x.beginPath(); x.arc(-s * 0.32, s * 0.2, s * 0.16, 0, Math.PI * 2); x.stroke();
    x.beginPath(); x.moveTo(-s * 0.18, -s * 0.12); x.lineTo(s * 0.5, s * 0.14); x.moveTo(-s * 0.18, s * 0.12); x.lineTo(s * 0.5, -s * 0.14); x.stroke();
    x.restore();
  }

  /* Draw one front+back strip with its marks. (ox, oy) is the strip's top-left (outer cutting line) in mm; k is pixels per mm. */
  function drawSet(x, k, L, ox, oy, fcv, bcv) {
    var W = L.W * k, Hc = L.Hc * k, P = L.pad * k, FW = L.fw * k, FH = L.fh * k, X = ox * k, Y = oy * k, r = L.r * k;
    var sw = L.setW * k, sh = L.setH * k, hair = Math.max(1, 0.18 * k), line = Math.max(1, 0.25 * k), light = '#c7c7cc', thin = Math.max(1, 0.15 * k);   // cut marks: very light, just visible enough to cut on
    var bx = L.side ? X + FW : X, by = L.side ? Y : Y + FH;   // back frame
    [[fcv, X + P, Y + P, false], [bcv, bx + P, by + P, !L.side]].forEach(function (c) {
      x.save(); rrect(x, c[1], c[2], W, Hc, r); x.clip();
      if (c[0]) {
        x.imageSmoothingQuality = 'high';
        if (c[3]) { x.translate(c[1] + W, c[2] + Hc); x.rotate(Math.PI); x.drawImage(c[0], 0, 0, W, Hc); }
        else x.drawImage(c[0], c[1], c[2], W, Hc);
      } else { x.fillStyle = '#f2f2f4'; x.fillRect(c[1], c[2], W, Hc); }
      x.restore();
      if (P) { x.save(); x.strokeStyle = '#d1d1d6'; x.lineWidth = hair; rrect(x, c[1], c[2], W, Hc, r); x.stroke(); x.restore(); }   // thin card edge inside the white frame
    });
    x.save(); x.lineCap = 'butt';
    var fr = P ? Math.min(P, 1.5 * k) + r : r;   // outer corners: a little round when there is a white frame
    if (L.cut) {
      // dashed cutting line around the whole strip (one piece: front + back)
      x.strokeStyle = light; x.lineWidth = thin; x.setLineDash([1.6 * k, 1.2 * k]);
      openOutline(x, X, Y, FW, FH, fr, L.side ? 1 : 2);
      openOutline(x, bx, by, FW, FH, fr, L.side ? 3 : 0);
      x.setLineDash([]);
      x.strokeStyle = light; x.fillStyle = '#fff';
      if (k >= 3) { var sc = 3.2 * k; x.fillRect(X + 4 * k, Y - sc / 2, sc * 1.2, sc); scissors(x, X + 4 * k + sc * 0.6, Y, sc); }
      // corner marks outside the strip, also where the fold meets the edge
      x.strokeStyle = light; x.lineWidth = thin;
      var gp = 1.2 * k, len = 3.5 * k;
      [[X, Y, -1, -1], [X + sw, Y, 1, -1], [X + sw, Y + sh, 1, 1], [X, Y + sh, -1, 1]].forEach(function (m) {
        x.beginPath();
        x.moveTo(m[0] + m[2] * gp, m[1]); x.lineTo(m[0] + m[2] * (gp + len), m[1]);
        x.moveTo(m[0], m[1] + m[3] * gp); x.lineTo(m[0], m[1] + m[3] * (gp + len));
        x.stroke();
      });
    }
    if (L.fold) {
      x.strokeStyle = '#0071e3'; x.fillStyle = '#0071e3'; x.lineWidth = line; x.setLineDash([1.2 * k, 0.9 * k]);
      var g = 1 * k, l = 3.6 * k;
      x.beginPath();
      if (L.side) {
        x.moveTo(X + FW, Y - g); x.lineTo(X + FW, Y - g - l); x.moveTo(X + FW, Y + FH + g); x.lineTo(X + FW, Y + FH + g + l);
        if (P) { x.moveTo(X + FW, Y + fr); x.lineTo(X + FW, Y + FH - fr); }   // the fold line runs in the white gap, never over the card
      } else {
        x.moveTo(X - g, Y + FH); x.lineTo(X - g - l, Y + FH); x.moveTo(X + FW + g, Y + FH); x.lineTo(X + FW + g + l, Y + FH);
        if (P) { x.moveTo(X + fr, Y + FH); x.lineTo(X + FW - fr, Y + FH); }
      }
      x.stroke(); x.setLineDash([]);
      if (k >= 3) {
        x.font = '600 ' + (1.9 * k) + 'px system-ui, -apple-system, "Segoe UI", sans-serif'; x.textBaseline = 'middle';
        var lbl = T('fold', 'मोड़ें');
        if (L.side) { x.textAlign = 'left'; x.fillText(lbl, X + FW + 1 * k, Y - g - l / 2); }
        else { x.save(); x.translate(X - g - l / 2, Y + FH - 1 * k); x.rotate(-Math.PI / 2); x.textAlign = 'left'; x.fillText(lbl, 0, 0); x.restore(); }
      }
    }
    x.restore();
  }

  /* ---------- per-side rendering ---------- */
  function pxFor(longSide) { var c = cardMM(), k = longSide / Math.max(c[0], c[1]); return [Math.round(c[0] * k), Math.round(c[1] * k)]; }
  function render(s, longSide, scale) {
    var px = pxFor(longSide), key = px.join('x') + '|' + s.ver + '|' + JSON.stringify(s.quad);
    if (!s.cache || s.cache.key !== key) s.cache = { key: key, cv: warp(s.src, s.quad, px[0], px[1]) };
    var out = H.canvas(px[0], px[1]); out.getContext('2d').drawImage(s.cache.cv, 0, 0);
    return adjust(out, s.adj, scale);
  }
  function refreshPrev(name) { var s = st.sides[name]; if (s) s.prev = render(s, PREV, 1); }

  /* ---------- adding photos ---------- */
  async function loadSide(name, file) {
    if (!H.okType(file)) { H.toast(T('Use a JPG, PNG or WebP photo.', 'JPG, PNG या WebP फोटो डालें।')); return; }
    setBusy(true); await tick();
    try {
      var im = await H.load(file), dm = H.dims(im), k = Math.min(1, MAXSRC / Math.max(dm.w, dm.h));
      var src = H.canvas(dm.w * k, dm.h * k), sx = src.getContext('2d'); sx.imageSmoothingQuality = 'high'; sx.drawImage(im, 0, 0, src.width, src.height);
      if (im.close) im.close();
      var old = st.sides[name];
      st.sides[name] = { name: H.baseName(file.name), src: src, quad: detect(src), adj: old ? old.adj : defAdj(), ver: Date.now(), cache: null, prev: null };
      if (name === 'front') autoOri();
      st.tab = name; st.view = 'crop';
    } catch (e) { H.toast(T('Could not open ' + file.name + '.', file.name + ' नहीं खुल सकी।')); }
    setBusy(false);
    refreshAll();
  }

  /* Wide or tall card, from the front's cropped shape — until the user picks one. */
  function autoOri() {
    var s = st.sides.front; if (!st.oriAuto || !s) return;
    var P = s.quad.map(function (p) { return [p[0] * s.src.width, p[1] * s.src.height]; }), d = function (a, b) { return Math.hypot(a[0] - b[0], a[1] - b[1]); };
    var w = d(P[0], P[1]) + d(P[3], P[2]), h = d(P[0], P[3]) + d(P[1], P[2]);
    setOri(h > w * 1.1 ? 'port' : 'land');
  }
  function setOri(o) {
    st.ori = o;
    document.querySelectorAll('[data-ori]').forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.ori === o ? 'true' : 'false'); });
    SIDES.forEach(function (n) { var s = st.sides[n]; if (s) s.cache = null; });
  }

  /* One photo holding both sides: give the back the other half of it. */
  function sameAsFront() {
    var f = st.sides.front; if (!f) return;
    var wide = f.src.width >= f.src.height;
    if (isFull(f.quad)) f.quad = wide ? [[0, 0], [0.5, 0], [0.5, 1], [0, 1]] : [[0, 0], [1, 0], [1, 0.5], [0, 0.5]];
    var bq = wide ? [[0.5, 0], [1, 0], [1, 1], [0.5, 1]] : [[0, 0.5], [1, 0.5], [1, 1], [0, 1]];
    st.sides.back = { name: f.name, src: f.src, quad: bq, adj: JSON.parse(JSON.stringify(f.adj)), ver: f.ver, cache: null, prev: null };
    f.cache = null; f.prev = null; autoOri();
    st.tab = 'back'; st.view = 'crop';
    H.toast(T('Now move the 4 corners onto the back side of the card.', 'अब 4 कोनों को कार्ड के पीछे वाले हिस्से पर रखें।'), true);
    refreshAll();
  }

  /* ---------- UI ---------- */
  function setBusy(b) { st.busy = b; $('icBusy').hidden = !b; gate(); }
  function gate() {
    var has = !!st.sides.front, ok = $('icAgree').checked && has && !st.busy;
    $('icPrint').disabled = !ok; $('icPdf').disabled = !ok; $('icJpg').disabled = !ok;
    var step = !(st.sides.front || st.sides.back) ? 1 : $('icAgree').checked ? 3 : 2;
    document.querySelectorAll('.nt-steps [data-step]').forEach(function (s) {
      var n = +s.dataset.step; s.classList.toggle('done', n < step);
      if (n === step) s.setAttribute('aria-current', 'step'); else s.removeAttribute('aria-current');
    });
  }

  function drawSides() {
    SIDES.forEach(function (n) {
      var s = st.sides[n];
      $('icDrop-' + n).hidden = !!s; $('icThumb-' + n).hidden = !s; $('icActs-' + n).hidden = !s;
      if (s && s.prev) {
        var c = $('icThumb-' + n).querySelector('canvas'), k = Math.min(1, 360 / Math.max(s.prev.width, s.prev.height));
        c.width = Math.round(s.prev.width * k); c.height = Math.round(s.prev.height * k);
        var x = c.getContext('2d'); x.imageSmoothingQuality = 'high'; x.drawImage(s.prev, 0, 0, c.width, c.height);
      }
    });
    $('icSame').hidden = !st.sides.front || !!st.sides.back;
  }

  function showEditor() {
    var any = st.sides.front || st.sides.back, s = st.sides[st.tab];
    $('icEditCard').hidden = !any; $('icOutCard').hidden = !any;
    if (!any) return;
    document.querySelectorAll('[data-tab]').forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.tab === st.tab ? 'true' : 'false'); });
    document.querySelectorAll('[data-view]').forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.view === st.view ? 'true' : 'false'); });
    $('icEmpty').hidden = !!s;
    $('icCropBox').hidden = !s || st.view !== 'crop';
    $('icResBox').hidden = !s || st.view !== 'result';
    $('icToolRow').hidden = !s; $('icAdj').hidden = !s;
    $('icAuto').hidden = $('icFull').hidden = st.view !== 'crop';
    if (!s) return;
    syncAdj();
    if (st.view === 'crop') drawCrop();
    else if (s.prev) { var o = $('icOut'); o.width = s.prev.width; o.height = s.prev.height; o.getContext('2d').drawImage(s.prev, 0, 0); }
    $('icCopyLbl').textContent = st.tab === 'front' ? T('Use on back too', 'पीछे पर भी लगाएँ') : T('Use on front too', 'आगे पर भी लगाएँ');
    $('icCopyAdj').hidden = !st.sides[st.tab === 'front' ? 'back' : 'front'];
  }

  function syncAdj() {
    var a = st.sides[st.tab].adj;
    document.querySelectorAll('[data-look]').forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.look === a.look ? 'true' : 'false'); });
    ['bri', 'con', 'sat', 'shp', 'thr'].forEach(function (k) { $('ic-' + k).value = a[k]; $('ic-' + k + 'V').textContent = (k !== 'thr' && k !== 'shp' && a[k] > 0 ? '+' : '') + a[k]; });
    $('icThrWrap').hidden = a.look !== 'bw'; $('icSatWrap').hidden = a.look === 'gray' || a.look === 'bw';
  }

  function drawSheet() {
    var L = layout(), c = $('icSheet'), k = 2;
    c.width = PAGE[0] * k; c.height = PAGE[1] * k;
    var x = c.getContext('2d'); x.fillStyle = '#fff'; x.fillRect(0, 0, c.width, c.height);
    x.save(); x.strokeStyle = 'rgba(0,113,227,.18)'; x.setLineDash([3, 3]); x.beginPath(); x.moveTo(c.width / 2, 0); x.lineTo(c.width / 2, c.height); x.stroke(); x.restore();
    var f = st.sides.front && st.sides.front.prev, b = st.sides.back && st.sides.back.prev;
    L.sets.forEach(function (s) { drawSet(x, k, L, s.x, s.y, f, b); });
    var help = L.side ? T('Fold line is exactly in the middle of the A4 sheet.', 'मोड़ने की लाइन A4 शीट के ठीक बीच में है।')
      : T('Too wide to sit side by side: the back is printed under the front, upside down. Fold on the middle line.', 'साथ-साथ के लिए बहुत चौड़ा: पीछे वाला हिस्सा आगे वाले के नीचे उल्टा छपेगा। बीच की लाइन पर मोड़ें।');
    var fmm = function (v) { return (Math.round(v * 10) / 10).toString(); }, small = Math.min(L.fw, L.fh), big = Math.max(L.fw, L.fh);
    help += ' ' + T('Folded card: ' + fmm(L.fw) + ' × ' + fmm(L.fh) + ' mm', 'मोड़ने के बाद कार्ड: ' + fmm(L.fw) + ' × ' + fmm(L.fh) + ' mm');
    help += big <= 90 && small <= 60 ? T(' — fits a 65 × 95 mm pouch.', ' — 65 × 95 mm पाउच में आ जाएगा।')
      : big <= 105 && small <= 75 ? T(' — use a 80 × 110 mm pouch.', ' — 80 × 110 mm पाउच लें।') : '.';
    if (st.copies > L.maxN) help += ' ' + T('Only ' + L.maxN + ' fit on one A4 sheet.', 'एक A4 शीट पर सिर्फ़ ' + L.maxN + ' आएँगे।');
    if (!st.sides.back) help += ' ' + T('Back side is not added yet, so it stays blank.', 'पीछे वाला हिस्सा अभी नहीं डाला है, इसलिए वह खाली रहेगा।');
    $('icFitHelp').textContent = help;
    // after-fold preview
    [['icFoldF', f], ['icFoldB', b]].forEach(function (p) {
      var cv = $(p[0]), k2 = 240 / Math.max(L.fw, L.fh), pd = L.pad * k2, w = L.W * k2, h = L.Hc * k2, rr = L.r * k2;
      cv.width = Math.round(L.fw * k2); cv.height = Math.round(L.fh * k2);
      var cx = cv.getContext('2d'); cx.fillStyle = '#fff'; cx.fillRect(0, 0, cv.width, cv.height);
      cx.save(); rrect(cx, pd, pd, w, h, rr); cx.clip(); cx.fillStyle = '#f2f2f4'; cx.fillRect(pd, pd, w, h);
      if (p[1]) cx.drawImage(p[1], pd, pd, w, h);
      cx.restore();
      if (pd) { cx.strokeStyle = '#d1d1d6'; cx.lineWidth = 1; rrect(cx, pd, pd, w, h, rr); cx.stroke(); }
    });
  }

  function refreshAll() {
    SIDES.forEach(function (n) { var s = st.sides[n]; if (s && !s.prev) refreshPrev(n); });
    drawSides(); showEditor(); drawSheet(); gate();
    if (window.lucide) window.lucide.createIcons();
  }

  /* Re-render one side after a change, a moment after the user stops dragging a slider. */
  var timers = {};
  function sideChanged(name, delay) {
    clearTimeout(timers[name]);
    timers[name] = setTimeout(function () { refreshPrev(name); drawSides(); if (st.tab === name) showEditor(); drawSheet(); }, delay == null ? 120 : delay);
  }
  function layoutChanged() { SIDES.forEach(function (n) { var s = st.sides[n]; if (s) { s.cache = null; refreshPrev(n); } }); drawSides(); showEditor(); drawSheet(); }

  /* ---------- corner editor ---------- */
  var handles = [];
  function drawCrop() {
    var s = st.sides[st.tab], c = $('icSrc'), k = Math.min(1, 1200 / Math.max(s.src.width, s.src.height));
    c.width = Math.round(s.src.width * k); c.height = Math.round(s.src.height * k);
    c.getContext('2d').drawImage(s.src, 0, 0, c.width, c.height);
    if (!handles.length) {
      for (var i = 0; i < 4; i++) {
        var h = document.createElement('div'); h.className = 'ic-h'; h.dataset.i = i; $('icStage').appendChild(h); handles.push(h);
        h.addEventListener('pointerdown', drag);
      }
    }
    placeHandles();
  }
  function placeHandles() {
    var q = st.sides[st.tab].quad;
    handles.forEach(function (h, i) { h.style.left = (q[i][0] * 100) + '%'; h.style.top = (q[i][1] * 100) + '%'; });
    $('icPoly').setAttribute('points', q.map(function (p) { return p[0] + ',' + p[1]; }).join(' '));
  }
  function drag(e) {
    e.preventDefault();
    var h = e.currentTarget, i = +h.dataset.i, r = $('icStage').getBoundingClientRect(), s = st.sides[st.tab], name = st.tab;
    h.setPointerCapture(e.pointerId);
    function move(ev) {
      s.quad[i] = [Math.max(0, Math.min(1, (ev.clientX - r.left) / r.width)), Math.max(0, Math.min(1, (ev.clientY - r.top) / r.height))];
      placeHandles();
    }
    function up() {
      h.removeEventListener('pointermove', move); h.removeEventListener('pointerup', up); h.removeEventListener('pointercancel', up);
      s.quad = sortCorners(s.quad); s.cache = null; placeHandles();
      if (name === 'front') autoOri();
      sideChanged(name, 0);
    }
    h.addEventListener('pointermove', move); h.addEventListener('pointerup', up); h.addEventListener('pointercancel', up);
  }

  function rotate(dir) {
    var s = st.sides[st.tab]; if (!s) return;
    var o = s.src, c = H.canvas(o.height, o.width), x = c.getContext('2d');
    x.translate(c.width / 2, c.height / 2); x.rotate(dir * Math.PI / 2); x.drawImage(o, -o.width / 2, -o.height / 2);
    s.src = c; s.ver = Date.now(); s.cache = null;
    s.quad = sortCorners(s.quad.map(function (q) { return dir > 0 ? [1 - q[1], q[0]] : [q[1], 1 - q[0]]; }));
  }
  function rotated(n) { for (var i = 0; i < Math.abs(n); i++) rotate(n > 0 ? 1 : -1); if (st.tab === 'front') autoOri(); refreshPrev(st.tab); drawSides(); showEditor(); drawSheet(); }

  /* ---------- output ---------- */
  function msg(text) { $('icMsg').hidden = !text; $('icMsg').textContent = text || ''; }
  async function pages() {
    var L = layout(), k = DPI / 25.4, longPx = Math.max(L.W, L.Hc) * k, cv = {};
    for (var i = 0; i < SIDES.length; i++) {
      var s = st.sides[SIDES[i]];
      msg(T('Making ', 'बन रहा है: ') + (SIDES[i] === 'front' ? T('front', 'आगे') : T('back', 'पीछे')) + '…'); await tick();
      cv[SIDES[i]] = s ? render(s, longPx, longPx / PREV) : null;
    }
    SIDES.forEach(function (n) { var s = st.sides[n]; if (s) s.cache = null; });
    var sw = L.setW + 2 * MARK, sh = L.setH + 2 * MARK, set = H.canvas(sw * k, sh * k), x = set.getContext('2d');
    x.fillStyle = '#fff'; x.fillRect(0, 0, set.width, set.height);
    drawSet(x, set.width / sw, L, MARK, MARK, cv.front, cv.back);
    var blob = await H.encode(set, 'image/jpeg', 0.92);
    var out = [{ w: PAGE[0], h: PAGE[1], items: L.sets.map(function (p) { return { blob: blob, px: [set.width, set.height], x: p.x - MARK, y: p.y - MARK, w: sw, h: sh }; }) }];
    out.set = set;
    return out;
  }
  /* The whole A4 sheet as one JPG at 300 dpi (2480 × 3508), same layout as the PDF, so it prints at the right size from any photo app or shop. */
  async function sheetJpg(pg) {
    var k = 300 / 25.4, cv = H.canvas(PAGE[0] * k, PAGE[1] * k), x = cv.getContext('2d');
    x.fillStyle = '#fff'; x.fillRect(0, 0, cv.width, cv.height); x.imageSmoothingQuality = 'high';
    pg[0].items.forEach(function (it) { x.drawImage(pg.set, it.x * k, it.y * k, it.w * k, it.h * k); });
    return H.encode(cv, 'image/jpeg', 0.92);
  }
  async function run(kind) {
    if (st.busy || !st.sides.front) return;
    setBusy(true); $('icBusy').hidden = true;
    try {
      var pg = await pages();
      if (kind === 'pdf') { msg(T('Making PDF…', 'PDF बन रही है…')); await tick(); H.save(await H.pdfPages(pg), (st.sides.front.name || 'card') + '-print.pdf'); }
      else if (kind === 'jpg') { msg(T('Making JPG…', 'JPG बन रही है…')); await tick(); H.save(await sheetJpg(pg), (st.sides.front.name || 'card') + '-print-a4.jpg'); }
      else H.printPages(pg);
      msg(kind === 'jpg' ? T('Ready: A4 JPG at 300 dpi. Print it on A4 with “Fit” off / Actual size.', 'तैयार: 300 dpi की A4 JPG। इसे A4 पर “Fit” बंद / Actual size पर प्रिंट करें।')
        : T('Ready. Print at 100% scale on A4.', 'तैयार। A4 पर 100% स्केल पर प्रिंट करें।'));
    } catch (e) {
      if (window.console) console.error('id card output failed', e);
      msg(T('Something went wrong. Please try again.', 'कुछ गड़बड़ हुई। कृपया फिर से करें।'));
    }
    setBusy(false);
  }

  /* ---------- wiring ---------- */
  SIDES.forEach(function (n) {
    var zone = $('icDrop-' + n), input = $('icFile-' + n);
    function take(files) {
      files = Array.prototype.slice.call(files || []); if (!files.length) return;
      loadSide(n, files[0]).then(function () { if (n === 'front' && files[1] && !st.sides.back) loadSide('back', files[1]); });
    }
    zone.addEventListener('click', function () { input.click(); });
    zone.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); } });
    input.addEventListener('change', function () { take(input.files); input.value = ''; });
    [zone, $('icThumb-' + n)].forEach(function (el) {
      el.addEventListener('dragover', function (e) { e.preventDefault(); zone.classList.add('over'); });
      el.addEventListener('dragleave', function () { zone.classList.remove('over'); });
      el.addEventListener('drop', function (e) { e.preventDefault(); zone.classList.remove('over'); take(e.dataTransfer.files); });
    });
  });
  $('icFile-front').multiple = true;
  document.addEventListener('paste', function (e) {
    if (/^(INPUT|TEXTAREA|SELECT)$/.test((e.target || {}).tagName || '')) return;
    var f = Array.prototype.filter.call((e.clipboardData || {}).files || [], function (x) { return /^image\//.test(x.type); })[0];
    if (f) loadSide(!st.sides.front ? 'front' : !st.sides.back ? 'back' : st.tab, f);
  });
  document.querySelectorAll('[data-edit]').forEach(function (b) { b.addEventListener('click', function () { st.tab = b.dataset.edit; showEditor(); $('icEditCard').scrollIntoView({ behavior: 'smooth', block: 'start' }); }); });
  document.querySelectorAll('[data-change]').forEach(function (b) { b.addEventListener('click', function () { $('icFile-' + b.dataset.change).click(); }); });
  document.querySelectorAll('[data-remove]').forEach(function (b) {
    b.addEventListener('click', function () { st.sides[b.dataset.remove] = null; if (!st.sides[st.tab]) st.tab = st.sides.front ? 'front' : 'back'; refreshAll(); });
  });
  $('icSame').addEventListener('click', sameAsFront);
  document.querySelectorAll('[data-tab]').forEach(function (b) { b.addEventListener('click', function () { st.tab = b.dataset.tab; showEditor(); }); });
  document.querySelectorAll('[data-view]').forEach(function (b) { b.addEventListener('click', function () { st.view = b.dataset.view; showEditor(); }); });
  $('icAuto').addEventListener('click', function () { var s = st.sides[st.tab]; if (!s) return; s.quad = detect(s.src); s.cache = null; placeHandles(); if (st.tab === 'front') autoOri(); sideChanged(st.tab, 0); });
  $('icFull').addEventListener('click', function () { var s = st.sides[st.tab]; if (!s) return; s.quad = fullQuad(); s.cache = null; placeHandles(); if (st.tab === 'front') autoOri(); sideChanged(st.tab, 0); });
  $('icRotL').addEventListener('click', function () { rotated(-1); });
  $('icRotR').addEventListener('click', function () { rotated(1); });
  $('icRot180').addEventListener('click', function () { rotated(2); });

  document.querySelectorAll('[data-look]').forEach(function (b) {
    b.addEventListener('click', function () { var s = st.sides[st.tab]; if (!s) return; s.adj.look = b.dataset.look; syncAdj(); sideChanged(st.tab, 0); });
  });
  document.querySelectorAll('[data-adj]').forEach(function (el) {
    el.addEventListener('input', function () {
      var s = st.sides[st.tab]; if (!s) return; var k = el.dataset.adj;
      s.adj[k] = +el.value; $('ic-' + k + 'V').textContent = (k !== 'thr' && k !== 'shp' && s.adj[k] > 0 ? '+' : '') + s.adj[k];
      sideChanged(st.tab);
    });
  });
  $('icReset').addEventListener('click', function () { var s = st.sides[st.tab]; if (!s) return; s.adj = defAdj(); syncAdj(); sideChanged(st.tab, 0); });
  $('icCopyAdj').addEventListener('click', function () {
    var from = st.sides[st.tab], other = st.tab === 'front' ? 'back' : 'front', to = st.sides[other]; if (!from || !to) return;
    to.adj = JSON.parse(JSON.stringify(from.adj)); sideChanged(other, 0);
    H.toast(T('Same colour settings put on the other side.', 'वही रंग सेटिंग दूसरी तरफ़ भी लगा दी।'), true);
  });

  document.querySelectorAll('[data-ori]').forEach(function (b) { b.addEventListener('click', function () { st.oriAuto = false; setOri(b.dataset.ori); layoutChanged(); }); });
  document.querySelectorAll('[data-copies]').forEach(function (b) {
    b.addEventListener('click', function () { st.copies = +b.dataset.copies; document.querySelectorAll('[data-copies]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); }); drawSheet(); });
  });
  document.querySelectorAll('[data-pos]').forEach(function (b) {
    b.addEventListener('click', function () { st.pos = b.dataset.pos; document.querySelectorAll('[data-pos]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); }); drawSheet(); });
  });
  document.querySelectorAll('[data-pad]').forEach(function (b) {
    b.addEventListener('click', function () { st.pad = +b.dataset.pad; document.querySelectorAll('[data-pad]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); }); drawSheet(); });
  });
  $('icSize').addEventListener('change', function () { $('icCustom').hidden = this.value !== 'custom'; layoutChanged(); });
  ['icCW', 'icCH'].forEach(function (id) { $(id).addEventListener('change', layoutChanged); });
  ['icCut', 'icFoldLn', 'icRound'].forEach(function (id) { $(id).addEventListener('change', drawSheet); });
  $('icAgree').addEventListener('change', gate);
  $('icPrint').addEventListener('click', function () { run('print'); });
  $('icPdf').addEventListener('click', function () { run('pdf'); });
  $('icJpg').addEventListener('click', function () { run('jpg'); });
  gate();

  window.HelperIdCard = { st: st, detect: detect, layout: layout, adjust: adjust, warp: warp };   // used by the QA script
})();

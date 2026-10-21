/* Helper admin — interactive dashboard: date range, KPI tiles with trend + change, hover chart, table view. */
(function () {
  'use strict';
  var D = window.DASH; if (!D || !D.series) return;
  var $ = function (s) { return document.querySelector(s); }, $$ = function (s) { return Array.prototype.slice.call(document.querySelectorAll(s)); };
  var NAMES = { visitors: 'Visitors', views: 'Page views', uses: 'Tool uses' };
  var st = { range: 30, metric: 'views' };
  var NS = 'http://www.w3.org/2000/svg';
  var fmt = function (n) { return Number(n).toLocaleString('en-IN'); };
  var dfmt = function (iso, long) { var d = new Date(iso + 'T00:00:00'); return d.toLocaleDateString('en-GB', long ? { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' } : { day: 'numeric', month: 'short' }); };

  function slice(n, offset) { var s = D.series, end = s.length - (offset || 0); return s.slice(Math.max(0, end - n), end); }
  function sum(rows, k) { return rows.reduce(function (a, r) { return a + r[k]; }, 0); }

  /* ---- KPI tiles ---- */
  function kpis() {
    var cur = slice(st.range), prev = slice(st.range, st.range);
    $$('.kpi[data-metric]').forEach(function (el) {
      var k = el.getAttribute('data-metric'), now = sum(cur, k), before = sum(prev, k), d = el.querySelector('[data-d]');
      countTo(el.querySelector('[data-v]'), now);
      if (!before && !now) { d.textContent = 'No data yet'; d.className = 'k-d'; }
      else if (!before) { d.textContent = 'New this period'; d.className = 'k-d up'; }
      else { var ch = Math.round((now - before) / before * 100); d.textContent = (ch > 0 ? '↑ ' : ch < 0 ? '↓ ' : '') + Math.abs(ch) + '% vs previous ' + st.range + ' days'; d.className = 'k-d' + (ch > 0 ? ' up' : ch < 0 ? ' down' : ''); }
      spark(el.querySelector('.spark'), cur.map(function (r) { return r[k]; }));
      el.setAttribute('aria-pressed', k === st.metric ? 'true' : 'false');
    });
  }
  function spark(svg, vals) {
    var max = Math.max.apply(null, vals.concat([1])), n = vals.length, pts = vals.map(function (v, i) { return (n < 2 ? 60 : i / (n - 1) * 120).toFixed(2) + ',' + (32 - v / max * 28).toFixed(2); });
    svg.querySelector('[data-l]').setAttribute('points', pts.join(' '));
    svg.querySelector('[data-a]').setAttribute('d', 'M0,34 L' + pts.join(' L') + ' L120,34 Z');
  }
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  function countTo(el, to) {
    var from = +(el.getAttribute('data-now') || 0); el.setAttribute('data-now', to);
    if (reduce || from === to) { el.textContent = fmt(to); return; }
    var t0 = null; (function step(ts) { if (!t0) t0 = ts; var p = Math.min(1, (ts - t0) / 500), e = 1 - Math.pow(1 - p, 3); el.textContent = fmt(Math.round(from + (to - from) * e)); if (p < 1) requestAnimationFrame(step); })(performance.now());
  }

  /* ---- main chart ---- */
  var box = $('#chart'), svg = $('#chartSvg'), tip = $('#tip'), data = [];
  function el(name, attrs, parent) { var e = document.createElementNS(NS, name); for (var k in attrs) e.setAttribute(k, attrs[k]); if (parent) parent.appendChild(e); return e; }
  function niceMax(v) { if (v <= 4) return 4; var p = Math.pow(10, Math.floor(Math.log10(v))), m = v / p; return (m <= 1 ? 1 : m <= 2 ? 2 : m <= 5 ? 5 : 10) * p; }

  function chart() {
    data = slice(st.range);
    var k = st.metric, vals = data.map(function (r) { return r[k]; }), total = vals.reduce(function (a, b) { return a + b; }, 0);
    $('#chartTitle').textContent = NAMES[k];
    $('#chartSub').textContent = fmt(total) + ' in the last ' + st.range + ' days · ' + dfmt(data[0].d) + ' – ' + dfmt(data[data.length - 1].d);
    $('#chartEmpty').hidden = total > 0;
    var W = box.clientWidth || 600, H = box.clientHeight || 280, L = 40, R = 8, T = 12, B = 28, iw = W - L - R, ih = H - T - B;
    var ymax = niceMax(Math.max.apply(null, vals.concat([0]))), n = vals.length;
    var x = function (i) { return L + (n < 2 ? iw / 2 : i / (n - 1) * iw); }, y = function (v) { return T + ih - v / ymax * ih; };
    svg.setAttribute('viewBox', '0 0 ' + W + ' ' + H); svg.innerHTML = '';
    var defs = el('defs', {}, svg), g = el('linearGradient', { id: 'ga', x1: 0, y1: 0, x2: 0, y2: 1 }, defs);
    el('stop', { offset: '0%', 'stop-color': 'var(--accent)', 'stop-opacity': 0.22 }, g); el('stop', { offset: '100%', 'stop-color': 'var(--accent)', 'stop-opacity': 0 }, g);
    var grid = el('g', { class: 'grid' }, svg), axis = el('g', { class: 'axis' }, svg);
    for (var i = 0; i <= 4; i++) {
      var v = ymax / 4 * i, yy = y(v);
      el('line', { x1: L, x2: W - R, y1: yy, y2: yy }, grid);
      var t = el('text', { x: L - 8, y: yy + 4, 'text-anchor': 'end' }, axis); t.textContent = v >= 1000 ? (v / 1000) + 'k' : Math.round(v);
    }
    var ticks = Math.min(6, n), step = Math.max(1, Math.round((n - 1) / (ticks - 1)));
    for (i = 0; i < n; i += step) { var tx = el('text', { x: x(i), y: H - 8, 'text-anchor': i === 0 ? 'start' : 'middle' }, axis); tx.textContent = dfmt(data[i].d); }
    var pts = vals.map(function (v, i) { return x(i).toFixed(1) + ',' + y(v).toFixed(1); });
    el('path', { class: 'area', d: 'M' + x(0) + ',' + y(0) + ' L' + pts.join(' L') + ' L' + x(n - 1) + ',' + y(0) + ' Z' }, svg);
    el('polyline', { class: 'line', points: pts.join(' ') }, svg);
    var xh = el('line', { class: 'xh', y1: T, y2: T + ih, visibility: 'hidden' }, svg), dot = el('circle', { class: 'dot', r: 5, visibility: 'hidden' }, svg);
    box._hover = function (px) {
      var i = Math.round((px - L) / (iw || 1) * (n - 1)); i = Math.max(0, Math.min(n - 1, i));
      xh.setAttribute('x1', x(i)); xh.setAttribute('x2', x(i)); xh.setAttribute('visibility', 'visible');
      dot.setAttribute('cx', x(i)); dot.setAttribute('cy', y(vals[i])); dot.setAttribute('visibility', 'visible');
      tip.hidden = false; tip.querySelector('b').textContent = fmt(vals[i]) + ' ' + NAMES[k].toLowerCase(); tip.querySelector('span').textContent = dfmt(data[i].d, true);
      var left = x(i) / W * box.clientWidth; tip.style.left = Math.max(70, Math.min(box.clientWidth - 70, left)) + 'px';
    };
    box._leave = function () { xh.setAttribute('visibility', 'hidden'); dot.setAttribute('visibility', 'hidden'); tip.hidden = true; };
    table();
  }
  box.addEventListener('pointermove', function (e) { if (box._hover) { var r = box.getBoundingClientRect(); box._hover((e.clientX - r.left) / r.width * (box.clientWidth || r.width)); } });
  box.addEventListener('pointerleave', function () { if (box._leave) box._leave(); });
  box.tabIndex = 0; var kb = -1;
  box.addEventListener('keydown', function (e) {
    if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return; e.preventDefault();
    kb = Math.max(0, Math.min(data.length - 1, (kb < 0 ? data.length - 1 : kb) + (e.key === 'ArrowRight' ? 1 : -1)));
    var W = box.clientWidth || 600, L = 40, iw = W - L - 8; box._hover(L + (data.length < 2 ? iw / 2 : kb / (data.length - 1) * iw));
  });
  box.addEventListener('blur', function () { kb = -1; if (box._leave) box._leave(); });

  function table() {
    var t = $('#chartTable'), k = st.metric, rows = data.slice().reverse();
    var h = '<table class="tbl"><thead><tr><th>Date</th><th style="text-align:right">' + NAMES.visitors + '</th><th style="text-align:right">' + NAMES.views + '</th><th style="text-align:right">' + NAMES.uses + '</th></tr></thead><tbody>';
    rows.forEach(function (r) { h += '<tr><td>' + dfmt(r.d, true) + '</td><td style="text-align:right">' + fmt(r.visitors) + '</td><td style="text-align:right">' + fmt(r.views) + '</td><td style="text-align:right">' + fmt(r.uses) + '</td></tr>'; });
    t.innerHTML = h + '</tbody></table>';
  }
  $('#tblToggle').addEventListener('click', function () { var t = $('#chartTable'), open = t.hidden; t.hidden = !open; this.setAttribute('aria-expanded', open ? 'true' : 'false'); });

  /* ---- controls ---- */
  $$('[data-range]').forEach(function (b) {
    b.addEventListener('click', function () { st.range = +b.getAttribute('data-range'); $$('[data-range]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); }); try { localStorage.setItem('admin-range', st.range); } catch (e) {} render(); });
  });
  $$('.kpi[data-metric]').forEach(function (b) { b.addEventListener('click', function () { st.metric = b.getAttribute('data-metric'); render(); }); });

  function render() { kpis(); chart(); }
  try { var saved = +localStorage.getItem('admin-range'); if ([7, 30, 90].indexOf(saved) !== -1) { st.range = saved; $$('[data-range]').forEach(function (x) { x.setAttribute('aria-pressed', +x.getAttribute('data-range') === saved ? 'true' : 'false'); }); } } catch (e) {}
  var rt = null; window.addEventListener('resize', function () { clearTimeout(rt); rt = setTimeout(chart, 120); });
  render();
})();

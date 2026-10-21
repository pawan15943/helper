/* Helper — tool skin: tags the generated tool UI (inline-styled) with semantic classes so app.css can restyle it
   in one consistent Apple-like look. Pure presentation: no tool logic is touched. */
(function () {
  'use strict';
  var BLUE = 'rgb(0,113,227)', WHITE = 'rgb(255,255,255)';
  var scheduled = false;

  function c(v) { return (v || '').replace(/\s+/g, ''); }
  function px(v) { return parseFloat(v) || 0; }
  function add(el, cls) { if (!el.classList.contains(cls)) el.classList.add(cls); }

  function tag(el) {
    var st = el.style, tn = el.tagName;
    if (!st || !st.length) return;

    if (tn === 'INPUT') {
      if (/^(text|number|search|email|url|password|tel)$/.test(el.type)) add(el, 'ui-field');
      return;
    }
    if (tn === 'SELECT' || tn === 'TEXTAREA') { add(el, 'ui-field'); return; }

    if (st.letterSpacing === '0.06em') { add(el, 'ui-label'); return; }

    if (st.borderTopStyle === 'dashed') { add(el, 'ui-drop'); return; }

    var bg = c(st.backgroundColor), bcol = c(st.borderTopColor);

    if (tn === 'BUTTON') {
      if (el.getAttribute('role') === 'tab') { add(el, 'ui-tab'); return; }
      var col = c(st.color), minH = px(st.minHeight);
      if (col === WHITE && bg && bg !== 'transparent' && bg !== WHITE && minH >= 44) { add(el, 'ui-primary'); return; }
      if (bg === WHITE && bcol === BLUE) { add(el, 'ui-secondary'); return; }
      if (bg === WHITE && px(st.borderTopWidth) >= 1 && px(st.borderRadius) >= 10 && minH >= 40) { add(el, 'ui-choice'); el.classList.remove('on'); return; }
      if (bcol === BLUE && px(st.borderTopWidth) >= 1 && px(st.borderRadius) >= 10 && minH >= 40) { add(el, 'ui-choice'); add(el, 'on'); return; }
      return;
    }

    if ((tn === 'DIV' || tn === 'SECTION' || tn === 'ASIDE') && bg === WHITE && px(st.borderTopWidth) >= 1 && px(st.borderRadius) >= 16 && el.children.length) {
      add(el, 'ui-card');
    }
  }

  function run() {
    scheduled = false;
    var root = document.getElementById('dc-root');
    if (!root) return;
    var all = root.getElementsByTagName('*');
    for (var i = 0; i < all.length; i++) tag(all[i]);
  }
  function schedule() {
    if (scheduled) return;
    scheduled = true;
    (window.requestAnimationFrame || setTimeout)(run, 40);
  }

  function start() {
    var root = document.getElementById('dc-root');
    if (!root) { setTimeout(start, 80); return; }
    run();
    new MutationObserver(schedule).observe(root, { childList: true, subtree: true, attributes: true, attributeFilter: ['style'] });
    // React can draw before the observer is attached; tag once more after it settles
    window.addEventListener('load', schedule);
    setTimeout(schedule, 400);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start); else start();
})();

/* Helper — e-Mitra service pages: live search, document checklist, print, share, read aloud, video, questions */
(function () {
  'use strict';

  function get(k) { try { return localStorage.getItem(k); } catch (e) { return null; } }
  function set(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
  function vid() { return get('helper_visitor_id') || ''; }
  var hi = document.documentElement.lang === 'hi';

  /* ---------- live search (list page) ---------- */
  var form = document.getElementById('svcSearchForm'), input = document.getElementById('svcSearch');
  if (form && input) {
    var rows = document.querySelectorAll('[data-svc]'), empty = document.getElementById('svcEmpty'), timer = null, seq = 0;
    var clear = document.getElementById('svcClear');
    function paint(ids) {
      var shown = 0;
      rows.forEach(function (r) { var ok = !ids || ids.indexOf(+r.getAttribute('data-svc')) !== -1; r.hidden = !ok; if (ok) shown++; });
      document.querySelectorAll('[data-group]').forEach(function (g) { g.hidden = !g.querySelector('[data-svc]:not([hidden])'); });
      if (empty) empty.classList.toggle('show', shown === 0);
      form.classList.toggle('has-text', !!input.value);
    }
    function run() {
      var q = input.value.trim(), my = ++seq;
      var url = new URL(location.href); if (q) url.searchParams.set('q', q); else url.searchParams.delete('q');
      history.replaceState(null, '', url);
      if (!q) { paint(null); return; }
      // matching is done on the server, so Hindi, English and Hinglish spellings all work the same way
      fetch(form.getAttribute('data-search-url') + '?q=' + encodeURIComponent(q), { headers: { Accept: 'application/json' } })
        .then(function (r) { return r.ok ? r.json() : null; })
        .then(function (d) { if (d && my === seq) paint(d.ids); })
        .catch(function () {});
    }
    input.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(run, 160); });
    form.addEventListener('submit', function (e) { e.preventDefault(); clearTimeout(timer); run(); input.blur(); });
    if (clear) clear.addEventListener('click', function () { input.value = ''; run(); input.focus(); });
    form.classList.toggle('has-text', !!input.value);
  }

  var page = document.querySelector('[data-svc-page]');
  if (!page) return;

  /* ---------- document checklist (remembered on this device) ---------- */
  var list = page.querySelector('.svc-check'), count = page.querySelector('[data-doc-count]');
  if (list) {
    var key = 'helper-docs-' + list.getAttribute('data-key'), boxes = list.querySelectorAll('input[type=checkbox]');
    var saved = []; try { saved = JSON.parse(get(key) || '[]'); } catch (e) {}
    function tally() {
      var n = 0; boxes.forEach(function (b) { if (b.checked) n++; });
      if (count) count.textContent = count.getAttribute('data-tpl').replace(':n', n).replace(':t', boxes.length);
      if (count) count.classList.toggle('all', n === boxes.length);
    }
    boxes.forEach(function (b) {
      b.checked = saved.indexOf(b.getAttribute('data-doc')) !== -1;
      b.addEventListener('change', function () {
        var on = []; boxes.forEach(function (x) { if (x.checked) on.push(x.getAttribute('data-doc')); });
        set(key, JSON.stringify(on)); tally();
      });
    });
    tally();
  }

  /* ---------- tabs (e.g. How to apply: Online · e-Mitra · Tehsil) ---------- */
  page.querySelectorAll('[data-tabs]').forEach(function (box) {
    var tabs = box.querySelectorAll('[role=tab]'), panels = box.querySelectorAll('[data-panel]');
    box.classList.add('js-tabs');
    function pick(i, focus) {
      tabs.forEach(function (t, j) { t.setAttribute('aria-selected', j === i ? 'true' : 'false'); t.tabIndex = j === i ? 0 : -1; });
      panels.forEach(function (p, j) { p.hidden = j !== i; });
      if (focus) tabs[i].focus();
    }
    tabs.forEach(function (t, i) {
      t.addEventListener('click', function () { pick(i); });
      t.addEventListener('keydown', function (e) {
        var n = e.key === 'ArrowRight' ? i + 1 : e.key === 'ArrowLeft' ? i - 1 : e.key === 'Home' ? 0 : e.key === 'End' ? tabs.length - 1 : null;
        if (n === null) return; e.preventDefault(); pick((n + tabs.length) % tabs.length, true);
      });
    });
    pick(0);
  });
  window.addEventListener('beforeprint', function () { page.querySelectorAll('[data-panel]').forEach(function (p) { p.hidden = false; }); });

  /* ---------- table of contents: highlight the section on screen ---------- */
  var tocLinks = document.querySelectorAll('[data-toc]');
  if (tocLinks.length && 'IntersectionObserver' in window) {
    var spy = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        if (!e.isIntersecting) return;
        tocLinks.forEach(function (a) { a.classList.toggle('on', a.getAttribute('data-toc') === e.target.id); });
      });
    }, { rootMargin: '-90px 0px -65% 0px' });
    tocLinks.forEach(function (a) { var t = document.getElementById(a.getAttribute('data-toc')); if (t) spy.observe(t); });
  }
  document.querySelectorAll('.svc-toc-m a').forEach(function (a) { a.addEventListener('click', function () { a.closest('details').open = false; }); });

  /* ---------- print / save as PDF ---------- */
  var pr = page.querySelector('[data-print]');
  if (pr) pr.addEventListener('click', function () { page.querySelectorAll('.svc-faq details').forEach(function (d) { d.open = true; }); window.print(); });

  /* ---------- native share (phones) ---------- */
  var sh = page.querySelector('[data-share]');
  if (sh && navigator.share) {
    sh.hidden = false;
    sh.addEventListener('click', function () { navigator.share({ title: sh.getAttribute('data-title'), url: sh.getAttribute('data-url') }).catch(function () {}); });
  }

  /* ---------- read aloud ---------- */
  var listen = page.querySelector('[data-listen]'), synth = window.speechSynthesis;
  if (listen && synth && window.SpeechSynthesisUtterance) {
    listen.hidden = false;
    var label = listen.querySelector('span'), playing = false;
    function textToRead() {
      var parts = [];
      page.querySelectorAll('[data-read]').forEach(function (sec) {
        var c = sec.cloneNode(true);
        c.querySelectorAll('[data-noread], svg, .svc-count').forEach(function (x) { x.remove(); });
        c.querySelectorAll('li, h1, h2, p, summary').forEach(function (x) { x.append('. '); });
        parts.push(c.textContent);
      });
      return parts.join('. ').replace(/\s+/g, ' ').replace(/(\.\s*){2,}/g, '. ');
    }
    function stop() { playing = false; synth.cancel(); label.textContent = listen.getAttribute('data-label-play'); listen.setAttribute('aria-pressed', 'false'); }
    function voiceFor(lang) {
      var vs = synth.getVoices(), want = lang === 'hi' ? 'hi' : 'en-IN';
      return vs.filter(function (v) { return v.lang.replace('_', '-').indexOf(want) === 0; })[0]
        || (lang === 'en' ? vs.filter(function (v) { return v.lang.indexOf('en') === 0; })[0] : null);
    }
    listen.addEventListener('click', function () {
      if (playing) { stop(); return; }
      // speak sentence by sentence: some browsers stop long utterances after ~15 seconds
      var chunks = textToRead().match(/[^.!?।]+[.!?।]?/g) || [], v = voiceFor(hi ? 'hi' : 'en');
      synth.cancel(); playing = true;
      label.textContent = listen.getAttribute('data-label-stop'); listen.setAttribute('aria-pressed', 'true');
      chunks.forEach(function (t, i) {
        t = t.trim(); if (!t) return;
        var u = new SpeechSynthesisUtterance(t);
        u.lang = hi ? 'hi-IN' : 'en-IN'; if (v) u.voice = v; u.rate = 0.95;
        if (i === chunks.length - 1) u.onend = function () { if (playing) stop(); };
        synth.speak(u);
      });
    });
    window.addEventListener('pagehide', function () { synth.cancel(); });
  }

  /* ---------- video: load YouTube only when tapped ---------- */
  page.querySelectorAll('.yt[data-yt]').forEach(function (b) {
    b.addEventListener('click', function () {
      var f = document.createElement('iframe');
      f.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(b.getAttribute('data-yt')) + '?autoplay=1&rel=0';
      f.title = b.getAttribute('aria-label') || 'Video';
      f.allow = 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture';
      f.allowFullscreen = true; f.loading = 'lazy';
      b.replaceWith(f);
    });
  });

  /* ---------- Q&A bot ---------- */
  var chat = document.getElementById('svcChat');
  if (chat) {
    var log = chat.querySelector('.chat-log'), backdrop = document.querySelector('.chat-backdrop'),
        fab = document.querySelector('.chat-fab'), ask = chat.querySelector('.ask-form'), lastFocus = null;
    var err = ask.querySelector('.ask-err'), btn = ask.querySelector('.chat-send'), box = ask.body;

    function bubble(cls, html, isText) {
      var m = document.createElement('div'); m.className = 'msg ' + cls;
      if (isText) m.textContent = html; else m.innerHTML = html;
      log.appendChild(m); log.scrollTop = log.scrollHeight; return m;
    }
    function typing() { return bubble('bot', '<span class="typing" aria-label="…"><i></i><i></i><i></i></span>'); }
    function open() {
      lastFocus = document.activeElement;
      chat.hidden = false; backdrop.hidden = false; if (fab) fab.setAttribute('aria-expanded', 'true');
      document.body.classList.add('chat-open');
      log.scrollTop = log.scrollHeight;
      if (!box.disabled && matchMedia('(min-width: 860px)').matches) box.focus({ preventScroll: true });
    }
    function close() {
      chat.hidden = true; backdrop.hidden = true; if (fab) fab.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('chat-open');
      if (lastFocus && lastFocus.focus) lastFocus.focus({ preventScroll: true });
    }
    document.querySelectorAll('[data-chat-open]').forEach(function (b) { b.addEventListener('click', open); });
    document.querySelectorAll('[data-chat-close]').forEach(function (b) { b.addEventListener('click', close); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !chat.hidden) close(); });
    if (location.hash === '#ask') open();

    // FAQ chips: the question as the visitor's bubble, the reviewed answer as the bot's
    chat.querySelectorAll('[data-faq]').forEach(function (c) {
      c.addEventListener('click', function () {
        var t = chat.querySelector('template[data-faq-answer="' + c.getAttribute('data-faq') + '"]');
        bubble('me', c.textContent, true);
        var dots = typing();
        setTimeout(function () { dots.innerHTML = t ? t.innerHTML : ''; log.scrollTop = log.scrollHeight; }, 450);
      });
    });

    // textarea grows with the text; Enter sends on a computer, Shift+Enter makes a new line
    box.addEventListener('input', function () { box.style.height = 'auto'; box.style.height = Math.min(box.scrollHeight, 140) + 'px'; });
    box.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' && !e.shiftKey && matchMedia('(hover: hover)').matches) { e.preventDefault(); ask.requestSubmit ? ask.requestSubmit() : ask.dispatchEvent(new Event('submit')); }
    });

    function fail(msg) { err.textContent = msg; err.hidden = false; }
    ask.addEventListener('submit', function (e) {
      e.preventDefault(); err.hidden = true;
      if (btn.disabled) return;
      var body = box.value.trim();
      if (body.length < 8) { fail(hi ? 'कृपया अपना सवाल थोड़ा और लिखें।' : 'Please write your question in a little more detail.'); box.focus(); return; }
      if (ask.email.value && !ask.email.checkValidity()) { fail(hi ? 'ईमेल सही नहीं लगता।' : 'That email does not look right.'); ask.email.focus(); return; }
      btn.disabled = true;
      bubble('me', body, true);
      box.value = ''; box.style.height = '';
      var dots = typing();
      var token = document.querySelector('meta[name=csrf-token]');
      fetch(ask.getAttribute('data-url'), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token ? token.content : '' },
        body: JSON.stringify({ body: body, email: ask.email.value.trim(), phone: ask.phone.value.trim(), website: ask.website.value, lang: hi ? 'hi' : 'en', vid: vid() })
      }).then(function (r) {
        return r.json().catch(function () { return {}; }).then(function (d) { return { ok: r.ok, d: d }; });
      }).then(function (res) {
        btn.disabled = false;
        if (res.ok && res.d.success) { dots.textContent = ask.getAttribute('data-thanks'); log.scrollTop = log.scrollHeight; return; }
        dots.remove(); box.value = body;
        var m = res.d.message || (res.d.errors && Object.values(res.d.errors)[0][0]) || '';
        // server messages carry both languages as "English / हिंदी"
        if (m.indexOf(' / ') !== -1) m = m.split(' / ')[hi ? 1 : 0];
        fail(m || (hi ? 'भेज नहीं पाए। फिर से कोशिश करें।' : 'Could not send. Please try again.'));
      }).catch(function () {
        btn.disabled = false; dots.remove(); box.value = body;
        fail(hi ? 'भेज नहीं पाए। फिर से कोशिश करें।' : 'Could not send. Please try again.');
      });
    });
  }
})();

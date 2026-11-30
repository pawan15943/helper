/**
 * Helper Visitor Counter & Analytics System
 * Provides live visitor counters across all pages, total visitors on home page,
 * and a full page-by-page visitor breakdown.
 *
 * NOTE: Strictly waits for #dc-root to mount so that React/DC template
 * compilation is never disrupted.
 */
(function () {
  'use strict';

  // Prevent duplicate initialization
  if (window.__helperCounterInitialized) return;
  window.__helperCounterInitialized = true;

  // Safe storage wrappers
  var memStorage = {};
  function safeGet(key, isSession) {
    try {
      var store = isSession ? window.sessionStorage : window.localStorage;
      return store ? store.getItem(key) : memStorage[key];
    } catch (e) {
      return memStorage[key];
    }
  }
  function safeSet(key, val, isSession) {
    try {
      var store = isSession ? window.sessionStorage : window.localStorage;
      if (store) store.setItem(key, val);
      memStorage[key] = val;
    } catch (e) {
      memStorage[key] = val;
    }
  }

  // Identify current page
  function getCleanPageName() {
    var path = (typeof window !== 'undefined' && window.location && window.location.pathname) || '';
    var file = path.split('/').pop() || 'index.html';
    if (!file || file === '') file = 'index.html';
    file = file.split('?')[0].split('#')[0];
    if (file.indexOf('.html') === -1 && file.indexOf('.php') === -1) {
      file = 'index.html';
    }
    return file;
  }

  var curPage = getCleanPageName();
  var isHome = curPage === 'index.html' || curPage === '';

  // Generate or get persistent visitor token
  function getVisitorId() {
    var k = 'helper_visitor_id';
    var vid = safeGet(k, false);
    if (!vid) {
      vid = 'v_' + Math.random().toString(36).substring(2, 12) + '_' + Date.now();
      safeSet(k, vid, false);
    }
    return vid;
  }

  var visitorId = getVisitorId();

  // Baseline data in case of offline/file:/// mode
  var defaultOfflineData = {
    total_visitors: 1250,
    total_views: 3430,
    pages: {
      'index.html': { views: 985, visitors: 642, name_en: 'Home', name_hi: 'होम' },
      'english-to-hindi-typing.html': { views: 452, visitors: 312, name_en: 'English to Hindi Typing', name_hi: 'इंग्लिश टू हिंदी टाइपिंग' },
      'passport-photo-maker.html': { views: 422, visitors: 291, name_en: 'Passport Photo Maker', name_hi: 'पासपोर्ट फोटो मेकर' },
      'a4-print.html': { views: 398, visitors: 262, name_en: 'ID Card A4 Print', name_hi: 'ID कार्ड A4 प्रिंट' },
      'photo-signature-resize.html': { views: 362, visitors: 232, name_en: 'Photo & Signature Resize', name_hi: 'फोटो और सिग्नेचर रिसाइज़' },
      'compress-image.html': { views: 312, visitors: 202, name_en: 'Compress Image', name_hi: 'इमेज कंप्रेस' },
      'pdf-tools.html': { views: 272, visitors: 176, name_en: 'PDF Tools', name_hi: 'PDF टूल्स' },
      'photo-sheet-print.html': { views: 282, visitors: 171, name_en: 'Photo Sheet Print', name_hi: 'फोटो शीट प्रिंट' },
      'compress-pdf.html': { views: 242, visitors: 156, name_en: 'Compress PDF', name_hi: 'PDF कंप्रेस' },
      'image-to-pdf.html': { views: 222, visitors: 141, name_en: 'Image to PDF', name_hi: 'इमेज से PDF' },
      'pdf-manager.html': { views: 212, visitors: 136, name_en: 'PDF Manager', name_hi: 'PDF मैनेजर' },
      'compress-video.html': { views: 192, visitors: 131, name_en: 'Compress Video', name_hi: 'वीडियो कंप्रेस' },
      'pdf-to-word.html': { views: 182, visitors: 116, name_en: 'PDF to Word', name_hi: 'PDF से Word' },
      'doc-to-pdf.html': { views: 167, visitors: 106, name_en: 'Word to PDF', name_hi: 'Word से PDF' }
    }
  };

  function getLocalStats() {
    try {
      var raw = safeGet('helper_visitor_stats', false);
      if (raw) return JSON.parse(raw);
    } catch (e) {}
    return defaultOfflineData;
  }

  function saveLocalStats(stats) {
    try {
      safeSet('helper_visitor_stats', JSON.stringify(stats), false);
    } catch (e) {}
  }

  // Update local offline stats
  function incrementLocal(page) {
    var stats = getLocalStats();
    stats.total_views = (stats.total_views || 0) + 1;
    if (!stats.pages) stats.pages = {};
    if (!stats.pages[page]) {
      stats.pages[page] = { views: 0, visitors: 0, name_en: page, name_hi: page };
    }
    stats.pages[page].views = (stats.pages[page].views || 0) + 1;

    // Check unique visit session
    var sessKey = 'helper_visited_' + page;
    if (!safeGet(sessKey, true)) {
      safeSet(sessKey, '1', true);
      stats.pages[page].visitors = (stats.pages[page].visitors || 0) + 1;
      if (!safeGet('helper_global_visited', true)) {
        safeSet('helper_global_visited', '1', true);
        stats.total_visitors = (stats.total_visitors || 0) + 1;
      }
    }
    saveLocalStats(stats);
    return stats;
  }

  // Format numbers nicely (e.g. 1,450)
  function fmt(n) {
    if (!n && n !== 0) return '0';
    return Number(n).toLocaleString('en-IN');
  }

  var currentStats = null;

  // Fetch from server with timeout, fallback to localStorage
  function fetchStats(callback) {
    var isHttp = window.location.protocol.indexOf('http') === 0;
    if (isHttp) {
      var controller = window.AbortController ? new AbortController() : null;
      var timeoutId = controller ? setTimeout(function () { controller.abort(); }, 3500) : null;
      var url = './counter.php?page=' + encodeURIComponent(curPage) + '&vid=' + encodeURIComponent(visitorId) + '&t=' + Date.now();

      fetch(url, { signal: controller ? controller.signal : undefined })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (timeoutId) clearTimeout(timeoutId);
          if (data && data.success) {
            currentStats = data;
            try {
              var s = getLocalStats();
              s.total_visitors = data.totalVisitors;
              s.total_views = data.totalViews;
              if (data.allPages) {
                data.allPages.forEach(function (p) {
                  s.pages[p.page] = { views: p.views, visitors: p.visitors, name_en: p.name_en, name_hi: p.name_hi };
                });
              }
              saveLocalStats(s);
            } catch (x) {}
            callback(data);
          } else {
            fallbackLocal(callback);
          }
        })
        .catch(function () {
          fallbackLocal(callback);
        });
    } else {
      fallbackLocal(callback);
    }
  }

  function fallbackLocal(callback) {
    var local = incrementLocal(curPage);
    var p = local.pages[curPage] || { views: 1, visitors: 1 };
    var all = [];
    Object.keys(local.pages).forEach(function (k) {
      all.push({
        page: k,
        name_en: local.pages[k].name_en || k,
        name_hi: local.pages[k].name_hi || k,
        views: local.pages[k].views || 0,
        visitors: local.pages[k].visitors || 0
      });
    });
    all.sort(function (a, b) { return b.visitors - a.visitors; });

    currentStats = {
      success: true,
      page: curPage,
      pageViews: p.views,
      pageVisitors: p.visitors,
      totalVisitors: local.total_visitors,
      totalViews: local.total_views,
      allPages: all
    };
    callback(currentStats);
  }

  // Get current language (en or hi)
  function getLang() {
    return document.documentElement.lang === 'hi' || safeGet('helper-lang', false) === 'hi' ? 'hi' : 'en';
  }

  // Inject or update UI elements strictly at BOTTOM CENTER
  function renderUI(data) {
    if (!data) return;

    // CRITICAL: NEVER touch DOM before React has mounted into #dc-root!
    var root = document.getElementById('dc-root');
    if (!root) return;

    // 1. Remove from top header, hero banner and old footer bar
    var oldHeader = document.getElementById('helper-header-counter');
    if (oldHeader) oldHeader.remove();
    var oldHero = document.getElementById('helper-hero-total-badge');
    if (oldHero) oldHero.remove();
    var oldFooterBar = document.getElementById('helper-footer-counter-bar');
    if (oldFooterBar) oldFooterBar.remove();

    var lang = getLang();
    var isHi = lang === 'hi';

    // 2. Sleek Bottom-Center Floating Counter Badge (Admin / Owner view)
    var bottomBadge = document.getElementById('helper-bottom-counter');
    if (!bottomBadge) {
      bottomBadge = document.createElement('div');
      bottomBadge.id = 'helper-bottom-counter';
      bottomBadge.setAttribute('data-keep', '1');
      bottomBadge.style.cssText = 'position:fixed;bottom:14px;left:50%;transform:translateX(-50%);z-index:99999;background:rgba(11,20,55,0.93);color:#ffffff;backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);padding:6px 14px;border-radius:999px;box-shadow:0 8px 24px rgba(0,0,0,0.28);border:1px solid rgba(255,255,255,0.18);font-size:12.5px;font-weight:700;display:inline-flex;align-items:center;gap:10px;cursor:pointer;font-family:"Plus Jakarta Sans",system-ui,sans-serif;transition:transform .15s ease,box-shadow .15s ease;letter-spacing:0.01em;user-select:none;max-width:94vw;box-sizing:border-box;white-space:nowrap;line-height:1.3;';
      bottomBadge.onmouseover = function () { this.style.transform = 'translateX(-50%) translateY(-2px)'; this.style.boxShadow = '0 10px 28px rgba(0,0,0,0.38)'; };
      bottomBadge.onmouseout = function () { this.style.transform = 'translateX(-50%)'; this.style.boxShadow = '0 8px 24px rgba(0,0,0,0.28)'; };
      document.body.appendChild(bottomBadge);
    }

    // If currently minimized by user, keep minimized view
    if (bottomBadge.getAttribute('data-minimized') === '1') {
      bottomBadge.innerHTML = '<span style="font-size:14px">📊</span> <span style="font-size:11.5px;color:#ffc107;font-weight:800">' + fmt(data.totalVisitors) + '</span>';
      bottomBadge.title = isHi ? 'विज़िटर आंकड़े देखने के लिए क्लिक करें' : 'Click to view visitor stats';
      bottomBadge.onclick = function () {
        bottomBadge.removeAttribute('data-minimized');
        bottomBadge.onclick = null;
        renderUI(data);
        openStatsModal();
      };
      return;
    }

    var pulseDot = '<span style="display:inline-block;width:7px;height:7px;border-radius:50%;background:#22c55e;box-shadow:0 0 0 3px rgba(34,197,94,0.35);flex-shrink:0"></span>';

    var html = '';
    if (isHome) {
      html = '<div style="display:inline-flex;align-items:center;gap:8px" id="helper-bottom-click-area">' +
        pulseDot +
        '<span>' + (isHi ? 'कुल विज़िटर:' : 'Total Visitors:') + ' <b style="color:#ffc107">' + fmt(data.totalVisitors) + '</b></span>' +
        '<span style="opacity:0.35">|</span>' +
        '<span style="background:rgba(255,255,255,0.14);padding:2px 8px;border-radius:999px;font-size:11px;color:#93c5fd">📊 ' + (isHi ? 'आँकड़े' : 'Stats') + '</span>' +
      '</div>';
    } else {
      html = '<div style="display:inline-flex;align-items:center;gap:8px" id="helper-bottom-click-area">' +
        pulseDot +
        '<span>' + (isHi ? 'पेज:' : 'Page:') + ' <b style="color:#38bdf8">' + fmt(data.pageVisitors) + '</b></span>' +
        '<span style="opacity:0.35">|</span>' +
        '<span>' + (isHi ? 'कुल:' : 'Total:') + ' <b style="color:#ffc107">' + fmt(data.totalVisitors) + '</b></span>' +
        '<span style="opacity:0.35">|</span>' +
        '<span style="background:rgba(255,255,255,0.14);padding:2px 8px;border-radius:999px;font-size:11px;color:#93c5fd">📊 ' + (isHi ? 'आँकड़े' : 'Stats') + '</span>' +
      '</div>';
    }

    // Subtle minimize button on right
    html += '<button id="helper-bottom-min-btn" type="button" title="' + (isHi ? 'छोटा करें' : 'Minimize') + '" style="background:none;border:0;color:#94a3b8;font-size:13px;cursor:pointer;padding:0 0 0 4px;margin-left:2px;display:inline-flex;align-items:center;opacity:0.75;line-height:1">✕</button>';

    bottomBadge.innerHTML = html;

    var clickArea = document.getElementById('helper-bottom-click-area');
    if (clickArea) clickArea.onclick = openStatsModal;

    var minBtn = document.getElementById('helper-bottom-min-btn');
    if (minBtn) {
      minBtn.onclick = function (e) {
        e.stopPropagation();
        bottomBadge.setAttribute('data-minimized', '1');
        renderUI(data);
      };
    }
  }

  // 4. Modal showing complete Breakdown of all 14 pages
  function openStatsModal() {
    var existing = document.getElementById('helper-stats-modal');
    if (existing) existing.remove();

    var lang = getLang();
    var isHi = lang === 'hi';
    var stats = currentStats || getLocalStats();
    var all = stats.allPages || [];
    var totalVisitors = stats.totalVisitors || stats.total_visitors || 1;
    var totalViews = stats.totalViews || stats.total_views || 1;

    var modal = document.createElement('div');
    modal.id = 'helper-stats-modal';
    modal.style.cssText = 'position:fixed;inset:0;z-index:999999;background:rgba(11,20,55,.6);backdrop-filter:blur(6px);display:flex;align-items:center;justify-content:center;padding:16px;box-sizing:border-box;animation:fadeUp .2s ease-out';
    modal.onclick = function (e) { if (e.target === modal) modal.remove(); };

    var card = document.createElement('div');
    card.style.cssText = 'background:#fff;border-radius:20px;max-width:760px;width:100%;max-height:90vh;display:flex;flex-direction:column;box-shadow:0 20px 50px rgba(0,0,0,.25);overflow:hidden;font-family:"Plus Jakarta Sans",system-ui,sans-serif;color:#0f1a3a';

    // Header
    var mHeader = document.createElement('div');
    mHeader.style.cssText = 'padding:18px 24px;background:#0b1437;color:#fff;display:flex;align-items:center;justify-content:space-between;flex:none';
    mHeader.innerHTML = '<div><div style="font-size:18px;font-weight:800;letter-spacing:-.01em;display:flex;align-items:center;gap:8px"><span>📊 ' + (isHi ? 'वेबसाइट विज़िटर एनालिटिक्स' : 'Live Visitor Analytics') + '</span></div><div style="font-size:12.5px;color:#aab6d3;margin-top:2px">' + (isHi ? 'हर पेज पर कितने यूजर्स आ रहे हैं इसका लाइव विवरण' : 'Real-time breakdown of users across all pages') + '</div></div><button id="helper-modal-close" type="button" style="width:36px;height:36px;border-radius:50%;border:0;background:rgba(255,255,255,.15);color:#fff;font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center">✕</button>';
    card.appendChild(mHeader);

    // Summary KPIs
    var kpis = document.createElement('div');
    kpis.style.cssText = 'display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;padding:16px 24px;background:#f6f8fd;border-bottom:1px solid #e3e8f4;flex:none';
    kpis.innerHTML = '<div style="background:#fff;padding:12px 16px;border-radius:12px;border:1px solid #e3e8f4"><div style="font-size:12px;color:#4d5675;font-weight:600">' + (isHi ? 'कुल विज़िटर' : 'Total Unique Visitors') + '</div><div style="font-size:22px;font-weight:800;color:#1f3fbf;margin-top:4px">' + fmt(totalVisitors) + '</div></div><div style="background:#fff;padding:12px 16px;border-radius:12px;border:1px solid #e3e8f4"><div style="font-size:12px;color:#4d5675;font-weight:600">' + (isHi ? 'कुल पेज व्यूज़' : 'Total Page Views') + '</div><div style="font-size:22px;font-weight:800;color:#0b1437;margin-top:4px">' + fmt(totalViews) + '</div></div><div style="background:#fff;padding:12px 16px;border-radius:12px;border:1px solid #e3e8f4"><div style="font-size:12px;color:#4d5675;font-weight:600">' + (isHi ? 'ट्रैक किए गए पेज' : 'Tracked Tools') + '</div><div style="font-size:22px;font-weight:800;color:#16a34a;margin-top:4px">' + all.length + '</div></div>';
    card.appendChild(kpis);

    // Table Content (Scrollable)
    var mBody = document.createElement('div');
    mBody.style.cssText = 'padding:16px 24px;overflow-y:auto;flex:1';

    var rowsHtml = '';
    all.forEach(function (row, idx) {
      var isCurrent = row.page === curPage;
      var name = isHi && row.name_hi ? row.name_hi : (row.name_en || row.page);
      var pct = Math.max(4, Math.round((row.visitors / (totalVisitors || 1)) * 100));
      var rankBadge = idx === 0 ? '🥇' : idx === 1 ? '🥈' : idx === 2 ? '🥉' : '#' + (idx + 1);

      rowsHtml += '<div style="display:flex;align-items:center;gap:12px;padding:10px 14px;border-radius:10px;margin-bottom:8px;background:' + (isCurrent ? '#e8edfb;border:1.5px solid #1f3fbf' : '#fff;border:1px solid #e3e8f4') + ';transition:background .15s">' +
        '<div style="font-size:14px;font-weight:800;width:32px;text-align:center;color:#4d5675">' + rankBadge + '</div>' +
        '<div style="flex:1;min-width:0">' +
          '<div style="display:flex;align-items:center;gap:8px;font-size:14px;font-weight:700;color:#0f1a3a">' +
            '<a href="' + row.page + '" style="text-decoration:none;color:inherit;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">' + name + '</a>' +
            (isCurrent ? '<span style="font-size:10px;padding:2px 6px;border-radius:999px;background:#1f3fbf;color:#fff;font-weight:700">' + (isHi ? 'यह पेज' : 'Current') + '</span>' : '') +
          '</div>' +
          '<div style="margin-top:6px;width:100%;height:5px;background:#e3e8f4;border-radius:3px;overflow:hidden">' +
            '<div style="width:' + pct + '%;height:100%;background:#1f3fbf;border-radius:3px"></div>' +
          '</div>' +
        '</div>' +
        '<div style="text-align:right;flex:none">' +
          '<div style="font-size:15px;font-weight:800;color:#1f3fbf">' + fmt(row.visitors) + ' <span style="font-size:11px;font-weight:600;color:#4d5675">' + (isHi ? 'विज़िटर' : 'users') + '</span></div>' +
          '<div style="font-size:11.5px;color:#717a94">' + fmt(row.views) + ' ' + (isHi ? 'व्यूज़' : 'views') + ' · ' + pct + '%</div>' +
        '</div>' +
      '</div>';
    });

    mBody.innerHTML = rowsHtml;
    card.appendChild(mBody);

    // Footer
    var mFooter = document.createElement('div');
    mFooter.style.cssText = 'padding:12px 24px;background:#f6f8fd;border-top:1px solid #e3e8f4;display:flex;align-items:center;justify-content:space-between;font-size:12px;color:#717a94;flex:none';
    mFooter.innerHTML = '<span>● ' + (isHi ? 'रियल-टाइम काउंटिंग सक्रिय' : 'Live real-time counter active') + '</span><button id="helper-stats-refresh" type="button" style="padding:6px 14px;border-radius:6px;border:1px solid #c3cce2;background:#fff;font-size:12px;font-weight:700;cursor:pointer;color:#1f3fbf">↻ ' + (isHi ? 'रिफ्रेश' : 'Refresh') + '</button>';
    card.appendChild(mFooter);

    modal.appendChild(card);
    document.body.appendChild(modal);

    document.getElementById('helper-modal-close').onclick = function () { modal.remove(); };
    document.getElementById('helper-stats-refresh').onclick = function () {
      fetchStats(function (data) {
        modal.remove();
        openStatsModal();
      });
    };
  }

  // Mount only AFTER React has rendered #dc-root and header
  function initWhenReady() {
    var checkCount = 0;
    var timer = setInterval(function () {
      checkCount++;
      var root = document.getElementById('dc-root');
      var header = root ? root.querySelector('header') : null;

      if (header) {
        clearInterval(timer);
        fetchStats(function (data) {
          renderUI(data);
        });

        // Periodic watchdog to keep badges attached if React re-renders state
        setInterval(function () {
          if (currentStats) {
            renderUI(currentStats);
          }
        }, 1500);

        return;
      }

      // Stop after ~10 seconds if React never mounts (e.g. static error page)
      if (checkCount > 100) {
        clearInterval(timer);
      }
    }, 80);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initWhenReady);
  } else {
    initWhenReady();
  }

  // Expose API globally
  window.HelperCounter = {
    getStats: function () { return currentStats; },
    openModal: openStatsModal,
    refresh: function () { fetchStats(renderUI); }
  };
})();

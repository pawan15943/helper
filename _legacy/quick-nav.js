/**
 * Helper Quick Navigation System
 * Clean Bottom-Right Floating Action Button (FAB) + Minimal Popover Menu
 * Powered by Lucide Icon Pack for developer-grade visual uniformity.
 */
(function () {
  'use strict';

  if (window.__helperQuickNavInitialized) return;
  window.__helperQuickNavInitialized = true;

  // Load Lucide script if not present
  function ensureLucide(cb) {
    if (window.lucide) {
      if (cb) cb();
      return;
    }
    var s = document.createElement('script');
    s.src = './lucide.min.js';
    s.onload = function () {
      if (cb) cb();
    };
    document.head.appendChild(s);
  }

  // Get current page
  function getCurrentPage() {
    var p = (window.location && window.location.pathname) || '';
    var f = p.split('/').pop() || 'index.html';
    f = f.split('?')[0].split('#')[0];
    if (!f || (f.indexOf('.html') === -1 && f.indexOf('.php') === -1)) f = 'index.html';
    return f;
  }

  var curPage = getCurrentPage();

  // All 14 Tools with Lucide icons & clean names
  var TOOLS = [
    {
      id: 'passport-photo-maker.html',
      name: 'Passport Photo Maker',
      nameHi: 'पासपोर्ट फोटो मेकर',
      lucideIcon: 'camera',
      color: '#0071e3'
    },
    {
      id: 'photo-signature-resize.html',
      name: 'Photo & Signature Resize',
      nameHi: 'फोटो व सिग्नेचर रिसाइज़र',
      lucideIcon: 'pen-tool',
      color: '#0d9488'
    },
    {
      id: 'a4-print.html',
      name: 'A4 & ID Card Print',
      nameHi: 'A4 व आईडी कार्ड प्रिंट',
      lucideIcon: 'credit-card',
      color: '#7c3aed'
    },
    {
      id: 'photo-sheet-print.html',
      name: 'Photo Sheet Print',
      nameHi: 'फोटो शीट प्रिंटर',
      lucideIcon: 'layout-grid',
      color: '#2563eb'
    },
    {
      id: 'compress-image.html',
      name: 'Compress Image',
      nameHi: 'इमेज कम्प्रेस करें',
      lucideIcon: 'image-down',
      color: '#d97706'
    },
    {
      id: 'compress-pdf.html',
      name: 'Compress PDF',
      nameHi: 'पीडीएफ कम्प्रेस करें',
      lucideIcon: 'file-archive',
      color: '#dc2626'
    },
    {
      id: 'image-to-pdf.html',
      name: 'Image to PDF',
      nameHi: 'फोटो से पीडीएफ',
      lucideIcon: 'file-up',
      color: '#ea580c'
    },
    {
      id: 'pdf-tools.html',
      name: 'All-in-One PDF Tools',
      nameHi: 'ऑल-इन-वन पीडीएफ टूल्स',
      lucideIcon: 'wrench',
      color: '#4f46e5'
    },
    {
      id: 'pdf-manager.html',
      name: 'PDF Page Manager',
      nameHi: 'पीडीएफ पेज मैनेजर',
      lucideIcon: 'folder-tree',
      color: '#0891b2'
    },
    {
      id: 'pdf-to-word.html',
      name: 'PDF to Word (DOCX)',
      nameHi: 'पीडीएफ से वर्ड (DOCX)',
      lucideIcon: 'file-edit',
      color: '#2563eb'
    },
    {
      id: 'doc-to-pdf.html',
      name: 'Word to PDF',
      nameHi: 'वर्ड से पीडीएफ',
      lucideIcon: 'file-check-2',
      color: '#0284c7'
    },
    {
      id: 'english-to-hindi-typing.html',
      name: 'English to Hindi Typing',
      nameHi: 'इंग्लिश से हिंदी टाइपिंग',
      lucideIcon: 'keyboard',
      color: '#e11d48'
    },
    {
      id: 'compress-video.html',
      name: 'Compress Video',
      nameHi: 'वीडियो कम्प्रेस करें',
      lucideIcon: 'video',
      color: '#9333ea'
    },
    {
      id: 'index.html',
      name: 'All Tools (Home)',
      nameHi: 'मुख्य पृष्ठ (होम)',
      lucideIcon: 'home',
      color: '#1d1d1f'
    }
  ];

  function isHindi() {
    try {
      var q = new URLSearchParams(window.location.search).get('lang');
      var s = localStorage.getItem('helper-lang');
      return q === 'hi' || s === 'hi' || document.documentElement.lang === 'hi';
    } catch (e) {
      return false;
    }
  }

  function injectStyles() {
    if (document.getElementById('helper-quicknav-styles')) return;
    var style = document.createElement('style');
    style.id = 'helper-quicknav-styles';
    style.textContent = `
      /* Bottom-Right Floating Action Button (FAB) */
      #helper-quicknav-fab {
        position: fixed;
        right: 22px;
        bottom: 22px;
        z-index: 99992;
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: #1d1d1f;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 24px rgba(11, 20, 55, 0.35);
        cursor: pointer;
        border: 2px solid rgba(255, 255, 255, 0.25);
        transition: all 0.24s cubic-bezier(0.16, 1, 0.3, 1);
        user-select: none;
        -webkit-user-select: none;
      }
      #helper-quicknav-fab:hover {
        transform: scale(1.08) translateY(-2px);
        background: #0071e3;
        box-shadow: 0 12px 30px rgba(31, 63, 191, 0.45);
        border-color: #ff9500;
      }
      #helper-quicknav-fab:active {
        transform: scale(0.96);
      }
      #helper-quicknav-fab .fab-icon {
        width: 22px;
        height: 22px;
        stroke-width: 2.2;
        transition: transform 0.25s ease, opacity 0.2s ease;
      }
      #helper-quicknav-fab .fab-icon-close {
        display: none;
      }
      #helper-quicknav-fab.qn-active {
        background: #e11d48;
        border-color: #ffffff;
        transform: rotate(90deg);
      }
      #helper-quicknav-fab.qn-active .fab-icon-menu {
        display: none;
      }
      #helper-quicknav-fab.qn-active .fab-icon-close {
        display: block;
      }

      /* Popover Card (Anchored at Bottom-Right) */
      #helper-quicknav-popover {
        position: fixed;
        right: 22px;
        bottom: 84px;
        width: 310px;
        max-height: min(530px, calc(100vh - 105px));
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e5e5ea;
        box-shadow: 0 16px 40px rgba(11, 20, 55, 0.25);
        z-index: 99993;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        transform-origin: bottom right;
        transform: scale(0.9) translateY(12px);
        opacity: 0;
        pointer-events: none;
        transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease;
      }
      #helper-quicknav-popover.qn-open {
        transform: scale(1) translateY(0);
        opacity: 1;
        pointer-events: auto;
      }

      /* Popover Header */
      .qn-pop-header {
        padding: 12px 16px;
        background: #1d1d1f;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex: none;
      }
      .qn-pop-header-title {
        font-size: 13.5px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        letter-spacing: -0.01em;
      }
      .qn-pop-header-title i, .qn-pop-header-title svg {
        color: #ff9500;
        width: 16px;
        height: 16px;
      }
      .qn-pop-badge {
        font-size: 10.5px;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.16);
        color: #e5e5ea;
        padding: 2px 7px;
        border-radius: 999px;
      }

      /* Clean Tool List */
      .qn-pop-body {
        padding: 6px;
        overflow-y: auto;
        flex: 1;
        -webkit-overflow-scrolling: touch;
      }
      .qn-pop-body::-webkit-scrollbar {
        width: 5px;
      }
      .qn-pop-body::-webkit-scrollbar-thumb {
        background: #d2d2d7;
        border-radius: 4px;
      }

      /* Single Tool Item (Clean: Icon + Name Only) */
      .qn-pop-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 12px;
        border-radius: 10px;
        text-decoration: none;
        color: #1e293b;
        font-size: 13px;
        font-weight: 600;
        transition: background 0.15s ease, color 0.15s ease, transform 0.1s ease;
      }
      .qn-pop-item:hover {
        background: #f2f2f7;
        color: #0071e3;
        transform: translateX(3px);
      }
      .qn-pop-item.is-current {
        background: #eff6ff;
        color: #0071e3;
        font-weight: 600;
      }
      .qn-pop-item-icon {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex: none;
        background: #f8fafc;
        transition: transform 0.15s ease;
      }
      .qn-pop-item-icon i, .qn-pop-item-icon svg {
        width: 16px;
        height: 16px;
        stroke-width: 2;
      }
      .qn-pop-item:hover .qn-pop-item-icon {
        transform: scale(1.12);
      }
      .qn-pop-item-name {
        flex: 1;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
      }
      .qn-pop-active-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #22c55e;
        flex: none;
        box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.25);
      }

      /* Subtle Backdrop Overlay to Close on Outside Click */
      #helper-quicknav-backdrop {
        position: fixed;
        inset: 0;
        z-index: 99991;
        display: none;
        background: transparent;
      }
      #helper-quicknav-backdrop.qn-show {
        display: block;
      }

      @media (max-width: 480px) {
        #helper-quicknav-fab {
          right: 16px;
          bottom: 16px;
          width: 48px;
          height: 48px;
        }
        #helper-quicknav-popover {
          right: 16px;
          bottom: 74px;
          width: calc(100vw - 32px);
          max-height: calc(100vh - 90px);
        }
      }
    `;
    document.head.appendChild(style);
  }

  function createQuickNav() {
    injectStyles();

    var hi = isHindi();

    // 1. Bottom Right FAB Button
    var fab = document.createElement('div');
    fab.id = 'helper-quicknav-fab';
    fab.setAttribute('role', 'button');
    fab.setAttribute('tabindex', '0');
    fab.setAttribute('aria-label', hi ? 'त्वरित टूल्स खोलें' : 'Open Quick Navigation');
    fab.setAttribute('title', hi ? 'त्वरित टूल्स (Ctrl + K)' : 'Quick Tools (Ctrl + K)');
    fab.innerHTML = `
      <i data-lucide="layers" class="fab-icon fab-icon-menu"></i>
      <i data-lucide="x" class="fab-icon fab-icon-close"></i>
    `;

    // 2. Invisible Backdrop to close on click outside
    var backdrop = document.createElement('div');
    backdrop.id = 'helper-quicknav-backdrop';

    // 3. Popover Card (Clean Names Only)
    var popover = document.createElement('div');
    popover.id = 'helper-quicknav-popover';
    popover.setAttribute('role', 'dialog');
    popover.setAttribute('aria-modal', 'true');

    var headerHTML = `
      <div class="qn-pop-header">
        <div class="qn-pop-header-title">
          <i data-lucide="zap"></i>
          <span>${hi ? 'त्वरित टूल्स' : 'Quick Navigation'}</span>
        </div>
        <span class="qn-pop-badge">14 Tools</span>
      </div>
      <div class="qn-pop-body">
    `;

    var listHTML = '';
    TOOLS.forEach(function (tool) {
      var isCurrent = tool.id === curPage;
      var activeClass = isCurrent ? ' is-current' : '';
      var displayName = hi ? tool.nameHi : tool.name;

      listHTML += `
        <a href="${tool.id}" class="qn-pop-item${activeClass}" title="${displayName}">
          <span class="qn-pop-item-icon" style="background: ${tool.color}15; color: ${tool.color};">
            <i data-lucide="${tool.lucideIcon}"></i>
          </span>
          <span class="qn-pop-item-name">${displayName}</span>
          ${isCurrent ? '<span class="qn-pop-active-dot" title="Current Tool"></span>' : ''}
        </a>
      `;
    });

    popover.innerHTML = headerHTML + listHTML + '</div>';

    document.body.appendChild(backdrop);
    document.body.appendChild(popover);
    document.body.appendChild(fab);

    // Render Lucide icons
    ensureLucide(function () {
      if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
      }
    });

    function togglePopover() {
      var isOpen = popover.classList.contains('qn-open');
      if (isOpen) {
        closePopover();
      } else {
        openPopover();
      }
    }

    function openPopover() {
      popover.classList.add('qn-open');
      backdrop.classList.add('qn-show');
      fab.classList.add('qn-active');
      if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
      }
    }

    function closePopover() {
      popover.classList.remove('qn-open');
      backdrop.classList.remove('qn-show');
      fab.classList.remove('qn-active');
    }

    fab.addEventListener('click', togglePopover);
    backdrop.addEventListener('click', closePopover);

    // Keyboard support
    document.addEventListener('keydown', function (e) {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        togglePopover();
      } else if (e.key === 'Escape' && popover.classList.contains('qn-open')) {
        closePopover();
      }
    });
  }

  if (document.body) {
    createQuickNav();
  } else {
    document.addEventListener('DOMContentLoaded', createQuickNav);
  }
})();

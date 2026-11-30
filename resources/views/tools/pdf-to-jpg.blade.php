@extends('layouts.site', ['native' => true])

@push('head')
<link rel="stylesheet" href="{{ asset('css/native.css') }}?v={{ filemtime(public_path('css/native.css')) }}">
<style>
  .pj-bar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 12px; }
  .pj-bar .sp { flex: 1; }
  .pj-pg { font-size: 14px; font-weight: 600; color: #3a3a3c; font-variant-numeric: tabular-nums; }
  .pj-grid { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(auto-fill, minmax(132px, 1fr)); gap: 12px; }
  .pj-item { position: relative; background: #f5f5f7; border-radius: 14px; padding: 10px 10px 8px; display: flex; flex-direction: column; align-items: center; gap: 6px; box-shadow: 0 0 0 .5px rgba(60,60,67,.18); }
  .pj-item[aria-selected="true"] { box-shadow: 0 0 0 2.5px #0071e3; background: #f2f8ff; }
  .pj-item .th { width: 100%; aspect-ratio: 210 / 297; display: grid; place-items: center; cursor: pointer; border: 0; padding: 0; background: none; }
  .pj-item canvas { display: block; max-width: 100%; max-height: 100%; background: #fff; box-shadow: 0 1px 4px rgba(0,0,0,.14); }
  .pj-item .ph { width: 70%; height: 80%; background: #e5e5ea; border-radius: 4px; }
  .pj-item .row { width: 100%; display: flex; align-items: center; gap: 6px; }
  .pj-item .row label { display: flex; align-items: center; gap: 6px; font-size: 13.5px; font-weight: 600; color: #3a3a3c; cursor: pointer; flex: 1; }
  .pj-item .row input { width: 18px; height: 18px; accent-color: #0071e3; }
  .pj-item .nt-ib { width: 34px; height: 34px; }
  .pj-stage { position: relative; background: #e9e9ee; border-radius: 16px; overflow: hidden; touch-action: none; user-select: none; -webkit-user-select: none; cursor: crosshair; }
  .pj-stage canvas { display: block; width: 100%; height: auto; }
  .pj-sel { position: absolute; border: 2px solid #0a84ff; background: rgba(10,132,255,.1); box-shadow: 0 0 0 9999px rgba(0,0,0,.35); cursor: move; }
  .pj-sel[hidden] { display: none; }
  .pj-h { position: absolute; width: 26px; height: 26px; margin: -13px 0 0 -13px; border-radius: 50%; background: #fff; border: 3px solid #0a84ff; box-shadow: 0 1px 5px rgba(0,0,0,.35); }
  .pj-h[data-c="nw"] { left: 0; top: 0; cursor: nwse-resize; } .pj-h[data-c="ne"] { left: 100%; top: 0; cursor: nesw-resize; }
  .pj-h[data-c="se"] { left: 100%; top: 100%; cursor: nwse-resize; } .pj-h[data-c="sw"] { left: 0; top: 100%; cursor: nesw-resize; }
  .pj-size { position: absolute; left: 0; bottom: 100%; margin-bottom: 4px; background: #0a84ff; color: #fff; font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 6px; white-space: nowrap; pointer-events: none; }
  .pj-loading { position: absolute; inset: 0; display: grid; place-items: center; background: rgba(255,255,255,.7); font-weight: 600; }
  .pj-pass { margin-top: 14px; }
  html.is-tool[data-theme="dark"] .pj-stage { background: #c3c3c1; }
  html.is-tool[data-theme="dark"] .pj-item { background: #d3d3d1; }
</style>
@endpush

@section('content')
<main class="nt" id="pjApp" data-notr>
  <h1>{{ bi('PDF to JPG', 'PDF से JPG') }}</h1>
  <p class="nt-sub">{{ bi('Turn every page of a PDF into a JPG picture, or select just one part of a page — a photo, a signature, a table — and save it as a picture.', 'PDF के हर पेज को JPG फोटो में बदलें, या किसी पेज का सिर्फ़ एक हिस्सा — फोटो, साइन, टेबल — चुनकर फोटो के रूप में सेव करें।') }}</p>

  <div class="nt-steps" aria-label="Steps">
    <span data-step="1" aria-current="step">{{ bi('1 Open PDF', '1 PDF खोलें') }}</span>
    <span data-step="2">{{ bi('2 Pages or area', '2 पेज या हिस्सा') }}</span>
    <span data-step="3">{{ bi('3 Download', '3 डाउनलोड') }}</span>
  </div>

  <div class="nt-grid">
    <div class="nt-col">
      <div class="nt-card" id="pjDropCard">
        <div class="nt-step"><i>1</i>{{ bi('Open your PDF', 'अपनी PDF खोलें') }}</div>
        <div class="nt-drop" id="pjDrop" role="button" tabindex="0" aria-label="Choose PDF" data-hi-aria-label="PDF चुनें" data-drop-also="#pjDropCard">
          <span class="big"><i data-lucide="file-image"></i></span>
          <b id="pjDropTitle">{{ bi('Choose PDF', 'PDF चुनें') }}</b>
          <small>{{ bi('or drag it here · any number of pages · password PDFs work too', 'या यहाँ खींचकर छोड़ें · कितने भी पेज · पासवर्ड वाली PDF भी चलेगी') }}</small>
        </div>
        <input type="file" id="pjFile" accept=".pdf,application/pdf" hidden>
        <p class="nt-help" id="pjInfo" hidden style="margin:12px 0 0"></p>

        <div class="pj-pass" id="pjPass" hidden>
          <div class="nt-note warn" style="margin-bottom:12px"><i data-lucide="key-round"></i><div>
            <b id="pjPassTitle">{{ bi('This PDF has a password', 'इस PDF पर पासवर्ड है') }}</b>
            <ul>
              <li>{{ bi('e-Aadhaar: first 4 letters of the name in CAPITALS + year of birth. Example: SURE1990', 'ई-आधार: नाम के पहले 4 अक्षर CAPITAL में + जन्म का साल। उदाहरण: SURE1990') }}</li>
              <li>{{ bi('Other PDFs: use the password given where you downloaded it.', 'दूसरी PDF: जहाँ से डाउनलोड की, वहाँ बताया गया पासवर्ड डालें।') }}</li>
            </ul></div></div>
          <div class="nt-inline" style="align-items:stretch">
            <div class="nt-f" style="flex:1;margin:0"><input type="text" id="pjPassIn" autocomplete="off" autocapitalize="characters" spellcheck="false" aria-label="PDF password" data-hi-aria-label="PDF पासवर्ड" placeholder="Password" data-hi-placeholder="पासवर्ड"></div>
            <button type="button" class="nt-btn" id="pjPassGo">{{ bi('Open', 'खोलें') }}</button>
          </div>
          <p class="nt-help" id="pjPassErr" hidden style="margin:8px 0 0;color:#b3261e">{{ bi('Wrong password. Please check and try again.', 'पासवर्ड गलत है। जाँचकर फिर से डालें।') }}</p>
        </div>
        <p class="nt-safe"><i data-lucide="shield-check"></i>{{ bi('Your PDF stays on this device. Nothing is uploaded.', 'आपकी PDF इसी डिवाइस पर रहती है। कुछ भी अपलोड नहीं होता।') }}</p>
      </div>

      <div class="nt-card" id="pjWorkCard" hidden>
        <div class="nt-step"><i>2</i>{{ bi('Whole pages or a part of a page', 'पूरे पेज या पेज का एक हिस्सा') }}</div>
        <div class="nt-seg full" role="group" aria-label="Mode" style="margin-bottom:14px">
          <button type="button" data-mode="pages" aria-pressed="true"><span>{{ bi('Pages to JPG', 'पेज से JPG') }}</span></button>
          <button type="button" data-mode="area" aria-pressed="false"><span>{{ bi('Select area', 'हिस्सा चुनें') }}</span></button>
        </div>

        <div id="pjPagesBox">
          <div class="pj-bar">
            <button type="button" class="nt-btn soft sm" id="pjAll"><i data-lucide="square-check-big"></i>{{ bi('Select all', 'सभी चुनें') }}</button>
            <button type="button" class="nt-btn ghost sm" id="pjNone"><i data-lucide="square"></i>{{ bi('Clear', 'हटाएँ') }}</button>
            <span class="sp"></span>
            <span class="pj-pg" id="pjCount"></span>
          </div>
          <div class="nt-f" style="margin-bottom:12px"><label for="pjRange">{{ bi('Or type pages', 'या पेज लिखें') }}</label>
            <input type="text" id="pjRange" inputmode="numeric" autocomplete="off" placeholder="1-3, 5, 8" aria-describedby="pjRangeHint"><span class="hint" id="pjRangeHint">{{ bi('Example: 1-3, 5, 8. Leave empty to use the ticks below.', 'उदाहरण: 1-3, 5, 8। खाली छोड़ें तो नीचे वाले टिक काम आएँगे।') }}</span></div>
          <ul class="pj-grid" id="pjGrid"></ul>
        </div>

        <div id="pjAreaBox" hidden>
          <p class="nt-help" style="margin:0 0 10px">{{ bi('Drag on the page to draw a box around the part you need. Move the box or pull its corners to fit.', 'पेज पर खींचकर ज़रूरी हिस्से के चारों ओर बॉक्स बनाएँ। बॉक्स को खिसकाकर या कोने खींचकर ठीक करें।') }}</p>
          <div class="pj-bar">
            <button type="button" class="nt-ib" id="pjPrev" aria-label="Previous page" data-hi-aria-label="पिछला पेज"><i data-lucide="chevron-left"></i></button>
            <span class="pj-pg" id="pjPg"></span>
            <button type="button" class="nt-ib" id="pjNext" aria-label="Next page" data-hi-aria-label="अगला पेज"><i data-lucide="chevron-right"></i></button>
            <span class="sp"></span>
            <button type="button" class="nt-btn ghost sm" id="pjClearSel"><i data-lucide="x"></i>{{ bi('Clear box', 'बॉक्स हटाएँ') }}</button>
          </div>
          <div class="pj-stage" id="pjStage">
            <canvas id="pjCanvas"></canvas>
            <div class="pj-sel" id="pjSel" hidden><span class="pj-size" id="pjSize"></span><i class="pj-h" data-c="nw"></i><i class="pj-h" data-c="ne"></i><i class="pj-h" data-c="se"></i><i class="pj-h" data-c="sw"></i></div>
            <div class="pj-loading" id="pjLoading" hidden>{{ bi('Opening…', 'खुल रहा है…') }}</div>
          </div>
        </div>
      </div>
    </div>

    <div class="nt-col nt-sticky" id="pjOut" hidden>
      <div class="nt-card">
        <div class="nt-step"><i>3</i>{{ bi('Picture settings & download', 'फोटो सेटिंग व डाउनलोड') }}</div>

        <div class="nt-label" style="margin-bottom:8px">{{ bi('Format', 'फ़ॉर्मेट') }}</div>
        <div class="nt-seg full" role="group" aria-label="Format" style="margin-bottom:14px">
          <button type="button" data-fmt="jpg" aria-pressed="true">JPG</button>
          <button type="button" data-fmt="png" aria-pressed="false">PNG</button>
        </div>

        <div class="nt-f"><label for="pjDpi">{{ bi('Sharpness (DPI)', 'साफ़ी (DPI)') }}</label>
          <select id="pjDpi">
            <option value="96" data-en="96 DPI — screen, WhatsApp, small file" data-hi="96 DPI — स्क्रीन, WhatsApp, छोटी फ़ाइल">96 DPI — screen, WhatsApp, small file</option>
            <option value="150" selected data-en="150 DPI — clear, for forms and email" data-hi="150 DPI — साफ़, फ़ॉर्म व ईमेल के लिए">150 DPI — clear, for forms and email</option>
            <option value="200" data-en="200 DPI — sharp" data-hi="200 DPI — ज़्यादा साफ़">200 DPI — sharp</option>
            <option value="300" data-en="300 DPI — print quality" data-hi="300 DPI — प्रिंट क्वालिटी">300 DPI — print quality</option>
            <option value="600" data-en="600 DPI — very sharp (big file)" data-hi="600 DPI — बहुत साफ़ (बड़ी फ़ाइल)">600 DPI — very sharp (big file)</option>
          </select></div>
        <div class="nt-f" id="pjQWrap"><label for="pjQ">{{ bi('JPG quality', 'JPG क्वालिटी') }}</label>
          <select id="pjQ">
            <option value="0.95" data-en="Best" data-hi="सबसे अच्छी">Best</option>
            <option value="0.88" selected data-en="High" data-hi="हाई">High</option>
            <option value="0.75" data-en="Medium (smaller file)" data-hi="मीडियम (छोटी फ़ाइल)">Medium (smaller file)</option>
            <option value="0.6" data-en="Small file" data-hi="छोटी फ़ाइल">Small file</option>
          </select></div>
        <p class="nt-help" id="pjSizeHelp" style="margin:0 0 12px"></p>

        <div id="pjPagesOut" class="nt-actions">
          <button type="button" class="nt-btn green" id="pjGo" disabled><i data-lucide="download"></i><span id="pjGoLbl">{{ bi('Download', 'डाउनलोड') }}</span></button>
        </div>
        <div id="pjAreaOut" class="nt-actions" hidden>
          <button type="button" class="nt-btn green" id="pjArea" disabled><i data-lucide="crop"></i>{{ bi('Download this area', 'यह हिस्सा डाउनलोड') }}</button>
          <button type="button" class="nt-btn soft" id="pjAreaAll" disabled><i data-lucide="file-archive"></i>{{ bi('Same area, all pages (ZIP)', 'यही हिस्सा, सभी पेज (ZIP)') }}</button>
        </div>
        <div class="nt-progress" id="pjProg" hidden style="margin-top:12px"><i></i></div>
        <p class="nt-help" id="pjMsg" hidden style="margin:8px 0 0"></p>
        <div class="nt-note info" style="margin-top:14px"><i data-lucide="info"></i><span>{{ bi('One page downloads as one picture. Two or more pages come together in one ZIP file.', 'एक पेज एक फोटो के रूप में डाउनलोड होता है। दो या ज़्यादा पेज एक ZIP फ़ाइल में साथ आते हैं।') }}</span></div>
      </div>
    </div>
  </div>
</main>
@include('partials.tool-about')
@endsection

@push('scripts')
<script src="{{ asset('js/tools/img-core.js') }}?v={{ filemtime(public_path('js/tools/img-core.js')) }}" defer></script>
<script src="{{ asset('js/tools/pdf-to-jpg.js') }}?v={{ filemtime(public_path('js/tools/pdf-to-jpg.js')) }}" defer></script>
@endpush

@extends('layouts.site', ['native' => true])

@push('head')
<link rel="stylesheet" href="{{ asset('css/native.css') }}?v={{ filemtime(public_path('css/native.css')) }}">
<style>
  .cp-bar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 12px; }
  .cp-bar select { min-height: 40px; border: 0; border-radius: 11px; background: rgba(118,118,128,.1); padding: 0 12px; font: inherit; font-size: 14.5px; max-width: 100%; }
  .cp-bar .sp { flex: 1; }
  .cp-pg { font-size: 14px; font-weight: 600; color: #3a3a3c; font-variant-numeric: tabular-nums; }
  .cp-stage { position: relative; background: #e9e9ee; border-radius: 16px; overflow: hidden; touch-action: none; user-select: none; -webkit-user-select: none; cursor: crosshair; }
  .cp-stage canvas { display: block; width: 100%; height: auto; }
  .cp-sel { position: absolute; border: 2px solid #0a84ff; background: rgba(10,132,255,.12); box-shadow: 0 0 0 9999px rgba(0,0,0,.35); cursor: move; }
  .cp-sel[hidden] { display: none; }
  .cp-h { position: absolute; width: 26px; height: 26px; margin: -13px 0 0 -13px; border-radius: 50%; background: #fff; border: 3px solid #0a84ff; box-shadow: 0 1px 5px rgba(0,0,0,.35); }
  .cp-h[data-c="nw"] { left: 0; top: 0; cursor: nwse-resize; } .cp-h[data-c="ne"] { left: 100%; top: 0; cursor: nesw-resize; }
  .cp-h[data-c="se"] { left: 100%; top: 100%; cursor: nwse-resize; } .cp-h[data-c="sw"] { left: 0; top: 100%; cursor: nesw-resize; }
  .cp-size { position: absolute; left: 0; bottom: 100%; margin-bottom: 4px; background: #0a84ff; color: #fff; font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 6px; white-space: nowrap; pointer-events: none; }
  .cp-loading { position: absolute; inset: 0; display: grid; place-items: center; background: rgba(255,255,255,.7); font-weight: 600; }
  .cp-items { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px; }
  .cp-item { background: #f5f5f7; border-radius: 14px; padding: 8px; display: flex; flex-direction: column; gap: 6px; min-width: 0; }
  .cp-item canvas { width: 100%; height: 86px; object-fit: contain; background: #fff; border-radius: 8px; box-shadow: 0 0 0 .5px rgba(60,60,67,.2); }
  .cp-item .nm { font-size: 13px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .cp-item .acts { display: flex; gap: 6px; justify-content: space-between; }
  .cp-item .nt-ib { width: 36px; height: 36px; border-radius: 10px; }
  .cp-item .nt-ib svg { width: 17px; height: 17px; }
  .cp-sheet { background: #e9e9ee; border-radius: 18px; padding: 14px; display: grid; place-items: center; }
  .cp-sheet canvas { width: 100%; max-width: 360px; height: auto; background: #fff; box-shadow: 0 0 0 .5px rgba(60,60,67,.2), 0 8px 24px rgba(0,0,0,.1); }
  .cp-pass { margin-top: 14px; }
  html.is-tool[data-theme="dark"] .cp-stage, html.is-tool[data-theme="dark"] .cp-sheet { background: #c3c3c1; }
  html.is-tool[data-theme="dark"] .cp-item { background: #d3d3d1; }
</style>
@endpush

@section('content')
<main class="nt" id="cpApp" data-notr>
  <h1>{{ bi('Card & Photo Print – Aadhaar, Voter ID, Marriage Photo', 'कार्ड व फोटो प्रिंट – आधार, वोटर आईडी, मैरिज फोटो') }}</h1>
  <p class="nt-sub">{{ bi('Open a PDF or photo, select only the part you need, and print 1 to 4 on one sheet at the exact size — top left, top centre or bottom left.', 'PDF या फोटो खोलें, सिर्फ़ ज़रूरी हिस्सा चुनें, और एक शीट पर 1 से 4 बिल्कुल सही साइज़ में प्रिंट करें — ऊपर बाएँ, ऊपर बीच में या नीचे बाएँ।') }}</p>

  <div class="nt-steps" aria-label="Steps">
    <span data-step="1" aria-current="step">{{ bi('1 Open PDF', '1 PDF खोलें') }}</span>
    <span data-step="2">{{ bi('2 Select card', '2 कार्ड चुनें') }}</span>
    <span data-step="3">{{ bi('3 Print', '3 प्रिंट') }}</span>
  </div>

  <div class="nt-grid">
    <div class="nt-col">
      <div class="nt-card" id="cpDropCard">
        <div class="nt-step"><i>1</i>{{ bi('Open your PDF', 'अपनी PDF खोलें') }}</div>
        <div class="nt-drop" id="cpDrop" role="button" tabindex="0" aria-label="Choose PDF" data-hi-aria-label="PDF चुनें" data-drop-also="#cpDropCard">
          <span class="big"><i data-lucide="id-card"></i></span>
          <b id="cpDropTitle">{{ bi('Choose PDF or photo', 'PDF या फोटो चुनें') }}</b>
          <small>{{ bi('e-Aadhaar, Jan Aadhaar, Voter ID, PAN, marriage / joint photo… · PDF, JPG or PNG · you can add more files later', 'ई-आधार, जन आधार, वोटर आईडी, पैन, मैरिज / जॉइंट फोटो… · PDF, JPG या PNG · बाद में और फ़ाइलें जोड़ सकते हैं') }}</small>
        </div>
        <input type="file" id="cpFile" accept=".pdf,application/pdf,.jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple hidden>

        <div class="cp-pass" id="cpPass" hidden>
          <div class="nt-note warn" style="margin-bottom:12px"><i data-lucide="key-round"></i><div>
            <b id="cpPassTitle">{{ bi('This PDF has a password', 'इस PDF पर पासवर्ड है') }}</b>
            <ul>
              <li>{{ bi('e-Aadhaar: first 4 letters of the name in CAPITALS + year of birth. Example: SURE1990', 'ई-आधार: नाम के पहले 4 अक्षर CAPITAL में + जन्म का साल। उदाहरण: SURE1990') }}</li>
              <li>{{ bi('Other cards: use the password shown on the site where you downloaded it.', 'दूसरे कार्ड: जिस साइट से डाउनलोड किया, वहाँ बताया गया पासवर्ड डालें।') }}</li>
            </ul></div></div>
          <div class="nt-inline" style="align-items:stretch">
            <div class="nt-f" style="flex:1;margin:0"><input type="text" id="cpPassIn" autocomplete="off" autocapitalize="characters" spellcheck="false" aria-label="PDF password" data-hi-aria-label="PDF पासवर्ड" placeholder="Password" data-hi-placeholder="पासवर्ड"></div>
            <button type="button" class="nt-btn" id="cpPassGo">{{ bi('Open', 'खोलें') }}</button>
          </div>
          <p class="nt-help" id="cpPassErr" hidden style="margin:8px 0 0;color:#b3261e">{{ bi('Wrong password. Please check and try again.', 'पासवर्ड गलत है। जाँचकर फिर से डालें।') }}</p>
        </div>
        <p class="nt-safe"><i data-lucide="shield-check"></i>{{ bi('Your card stays on this device. Nothing is uploaded.', 'आपका कार्ड इसी डिवाइस पर रहता है। कुछ भी अपलोड नहीं होता।') }}</p>
      </div>

      <div class="nt-card" id="cpSelCard" hidden>
        <div class="nt-step"><i>2</i>{{ bi('Select the part to print', 'प्रिंट करने वाला हिस्सा चुनें') }}</div>
        <p class="nt-help">{{ bi('Drag on the page or photo to draw a box around the card or face. Move it or pull its corners to fit, then press “Add to sheet”. Pick the print size first, so the box takes its shape.', 'पेज या फोटो पर खींचकर कार्ड या चेहरे के चारों ओर बॉक्स बनाएँ। उसे खिसकाकर या कोने खींचकर ठीक करें, फिर “शीट में जोड़ें” दबाएँ। पहले प्रिंट साइज़ चुनें, ताकि बॉक्स उसी आकार का बने।') }}</p>
        <div class="cp-bar">
          <select id="cpDoc" aria-label="File" data-hi-aria-label="फ़ाइल"></select>
          <button type="button" class="nt-ib" id="cpPrev" aria-label="Previous page" data-hi-aria-label="पिछला पेज"><i data-lucide="chevron-left"></i></button>
          <span class="cp-pg" id="cpPg"></span>
          <button type="button" class="nt-ib" id="cpNext" aria-label="Next page" data-hi-aria-label="अगला पेज"><i data-lucide="chevron-right"></i></button>
          <span class="sp"></span>
          <label class="nt-agree" style="margin:0;font-size:14px"><input type="checkbox" id="cpLock" checked><span>{{ bi('Lock to print size shape', 'प्रिंट साइज़ के आकार में') }}</span></label>
        </div>
        <div class="cp-stage" id="cpStage">
          <canvas id="cpCanvas"></canvas>
          <div class="cp-sel" id="cpSel" hidden><span class="cp-size" id="cpSize"></span><i class="cp-h" data-c="nw"></i><i class="cp-h" data-c="ne"></i><i class="cp-h" data-c="se"></i><i class="cp-h" data-c="sw"></i></div>
          <div class="cp-loading" id="cpLoading" hidden>{{ bi('Opening…', 'खुल रहा है…') }}</div>
        </div>
        <div class="nt-actions" style="margin-top:12px">
          <button type="button" class="nt-btn" id="cpAdd" disabled><i data-lucide="plus"></i>{{ bi('Add to sheet', 'शीट में जोड़ें') }}</button>
          <button type="button" class="nt-btn ghost" id="cpMore"><i data-lucide="file-up"></i>{{ bi('Open another file', 'दूसरी फ़ाइल खोलें') }}</button>
        </div>

        <div id="cpItemsWrap" hidden style="margin-top:18px">
          <div class="nt-label" style="margin-bottom:8px">{{ bi('Parts on the sheet (in this order)', 'शीट पर आने वाले हिस्से (इसी क्रम में)') }}</div>
          <ul class="cp-items" id="cpItems"></ul>
        </div>
      </div>
    </div>

    <div class="nt-col nt-sticky" id="cpOut" hidden>
      <div class="nt-card">
        <div class="nt-step"><i>3</i>{{ bi('Sheet & print', 'शीट व प्रिंट') }}</div>
        <div class="nt-label" style="margin-bottom:8px">{{ bi('How many on one A4 sheet', 'एक A4 शीट पर कितने') }}</div>
        <div class="nt-seg full" id="cpPer" role="group" style="margin-bottom:14px">
          <button type="button" data-per="1" aria-pressed="false">1</button>
          <button type="button" data-per="2" aria-pressed="false">2</button>
          <button type="button" data-per="3" aria-pressed="false">3</button>
          <button type="button" data-per="4" aria-pressed="true">4</button>
        </div>
        <div class="nt-label" style="margin-bottom:8px">{{ bi('Where on the sheet', 'शीट पर कहाँ') }}</div>
        <div class="nt-seg full" id="cpPos" role="group" style="margin-bottom:14px">
          <button type="button" data-pos="tl" aria-pressed="true">{{ bi('Top left', 'ऊपर बाएँ') }}</button>
          <button type="button" data-pos="tc" aria-pressed="false">{{ bi('Top centre', 'ऊपर बीच में') }}</button>
          <button type="button" data-pos="bl" aria-pressed="false">{{ bi('Bottom left', 'नीचे बाएँ') }}</button>
        </div>
        <div class="nt-label" style="margin-bottom:8px">{{ bi('Print size', 'प्रिंट साइज़') }}</div>
        <div class="nt-f" style="margin-bottom:10px">
          <select id="cpSizeSel" aria-label="Print size" data-hi-aria-label="प्रिंट साइज़">
            @foreach ([
              ['Card / कार्ड', [
                ['id', 'ID / Aadhaar / PVC card — 85.6 × 54 mm', 'आईडी / आधार / PVC कार्ड — 85.6 × 54 mm'],
                ['small', 'Small card (visiting card) — 90 × 55 mm', 'छोटा कार्ड (विज़िटिंग कार्ड) — 90 × 55 mm'],
                ['us', 'Business card (US) — 88.9 × 50.8 mm', 'बिज़नेस कार्ड (US) — 88.9 × 50.8 mm'],
                ['eu', 'Business card (Europe) — 85 × 55 mm', 'बिज़नेस कार्ड (यूरोप) — 85 × 55 mm'],
                ['medium', 'Medium card — 100 × 63 mm', 'मीडियम कार्ड — 100 × 63 mm'],
                ['large', 'Large card — 120 × 76 mm', 'बड़ा कार्ड — 120 × 76 mm'],
              ]],
              ['Lamination pouch / लेमिनेशन पाउच', [
                ['p6090', '60 × 90 mm pouch — visiting, ATM, membership card', '60 × 90 mm पाउच — विज़िटिंग, ATM, मेंबरशिप कार्ड'],
                ['p6595', '65 × 95 mm pouch — visiting, ATM card', '65 × 95 mm पाउच — विज़िटिंग, ATM कार्ड'],
                ['p70100', '70 × 100 mm pouch — school/college ID, employee badge', '70 × 100 mm पाउच — स्कूल/कॉलेज आईडी, एम्प्लॉई बैज'],
                ['p80110', '80 × 110 mm pouch — Aadhaar, PAN, Voter ID, DL', '80 × 110 mm पाउच — आधार, पैन, वोटर आईडी, DL'],
              ]],
              ['Photo / फोटो', [
                ['in23', 'Marriage / joint photo — 2 × 3 in (51 × 76 mm)', 'मैरिज / जॉइंट फोटो — 2 × 3 इंच (51 × 76 mm)'],
                ['cm57', 'Joint photo — 5 × 7 cm', 'जॉइंट फोटो — 5 × 7 cm'],
                ['in35', 'Photo — 3 × 5 in (76 × 127 mm)', 'फोटो — 3 × 5 इंच (76 × 127 mm)'],
                ['photo', 'Photo / postcard — 4 × 6 in (102 × 152 mm)', 'फोटो / पोस्टकार्ड — 4 × 6 इंच (102 × 152 mm)'],
                ['pass', 'Passport photo — 35 × 45 mm', 'पासपोर्ट फोटो — 35 × 45 mm'],
                ['stamp', 'Stamp photo — 20 × 25 mm', 'स्टाम्प फोटो — 20 × 25 mm'],
              ]],
              ['Paper / कागज़', [
                ['a6', 'A6 — 148 × 105 mm', 'A6 — 148 × 105 mm'],
                ['a5', 'Half A4 (A5) — 210 × 148 mm', 'आधा A4 (A5) — 210 × 148 mm'],
              ]],
              ['Other / अन्य', [
                ['actual', 'As in the PDF (no change)', 'PDF जैसा (कोई बदलाव नहीं)'],
                ['custom', 'My own size…', 'अपना साइज़…'],
              ]],
            ] as [$g, $opts])
              <optgroup label="{{ $g }}">
                @foreach ($opts as [$v, $en, $hi])
                  <option value="{{ $v }}" data-en="{{ $en }}" data-hi="{{ $hi }}">{{ $en }}</option>
                @endforeach
              </optgroup>
            @endforeach
          </select>
        </div>
        <div class="nt-2" id="cpCustom" hidden>
          <div class="nt-f"><label for="cpCW">{{ bi('Width (mm)', 'चौड़ाई (mm)') }}</label><input type="number" id="cpCW" inputmode="decimal" min="20" max="190" step="0.1" value="90"></div>
          <div class="nt-f"><label for="cpCH">{{ bi('Height (mm)', 'ऊँचाई (mm)') }}</label><input type="number" id="cpCH" inputmode="decimal" min="15" max="275" step="0.1" value="55"></div>
        </div>
        <div class="nt-seg full" id="cpFitMode" role="group" style="margin-bottom:4px">
          <button type="button" data-fit="keep" aria-pressed="true">{{ bi('Keep shape', 'आकार न बिगड़े') }}</button>
          <button type="button" data-fit="exact" aria-pressed="false">{{ bi('Exact size', 'बिल्कुल यही साइज़') }}</button>
        </div>
        <p class="nt-help" id="cpSizeHelp" style="margin:6px 0 12px"></p>
        <label class="nt-agree" style="margin-top:0"><input type="checkbox" id="cpCut" checked><span>{{ bi('Dashed cutting line around each one', 'हर एक के चारों ओर कटिंग की डैश लाइन') }}</span></label>
        <label class="nt-agree"><input type="checkbox" id="cpFill"><span>{{ bi('Repeat copies to fill the count above', 'ऊपर चुनी गिनती तक कॉपी दोहराएँ') }}</span></label>

        <div class="cp-sheet" style="margin-top:14px"><canvas id="cpSheet"></canvas></div>
        <div class="cp-bar" style="justify-content:center;margin:10px 0 0" id="cpSheetNav" hidden>
          <button type="button" class="nt-ib" id="cpSPrev" aria-label="Previous sheet" data-hi-aria-label="पिछली शीट"><i data-lucide="chevron-left"></i></button>
          <span class="cp-pg" id="cpSLbl"></span>
          <button type="button" class="nt-ib" id="cpSNext" aria-label="Next sheet" data-hi-aria-label="अगली शीट"><i data-lucide="chevron-right"></i></button>
        </div>

        <div class="nt-note warn" style="margin-top:14px"><i data-lucide="shield-alert"></i><div>
          <b>{{ bi('For personal use only', 'केवल निजी उपयोग के लिए') }}</b>
          <ul>
            <li>{{ bi('Print only your own card or photo, or one its owner asked you to print.', 'केवल अपना कार्ड या फोटो प्रिंट करें, या वह जिसे प्रिंट करने के लिए उसके मालिक ने कहा है।') }}</li>
            <li>{{ bi('Do not change any detail, photo or QR code, and do not make fake cards.', 'कोई जानकारी, फोटो या QR कोड न बदलें, और नकली कार्ड न बनाएँ।') }}</li>
            <li>{{ bi('You are responsible for how the printout is used. Helper is not responsible for any misuse.', 'प्रिंट के उपयोग की ज़िम्मेदारी आपकी है। किसी भी गलत उपयोग के लिए Helper ज़िम्मेदार नहीं है।') }}</li>
          </ul></div></div>
        <label class="nt-agree"><input type="checkbox" id="cpAgree"><span>{{ bi('I agree: this card or photo is mine or I have the owner’s permission, and I will use it only for personal, lawful use.', 'मैं सहमत हूँ: यह कार्ड या फोटो मेरा है या मालिक की अनुमति है, और मैं इसका उपयोग केवल निजी व वैध काम के लिए करूँगा/करूँगी।') }}</span></label>

        <div class="nt-actions" style="margin-top:14px">
          <button type="button" class="nt-btn" id="cpPrint" disabled><i data-lucide="printer"></i>{{ bi('Print', 'प्रिंट') }}</button>
          <button type="button" class="nt-btn green" id="cpPdf" disabled><i data-lucide="file-down"></i>{{ bi('Save PDF', 'PDF सेव करें') }}</button>
        </div>
        <p class="nt-help" id="cpMsg" hidden style="margin:10px 0 0"></p>
        <div class="nt-label" style="margin:18px 0 8px">{{ bi('For an online form (JPG upload)', 'ऑनलाइन फॉर्म के लिए (JPG अपलोड)') }}</div>
        <div class="nt-inline" style="flex-wrap:wrap">
          <div class="nt-f" style="margin:0;flex:1;min-width:150px"><select id="cpKb" aria-label="Maximum file size" data-hi-aria-label="अधिकतम फ़ाइल साइज़">
            <option value="20" data-en="Under 20 KB" data-hi="20 KB से कम">Under 20 KB</option>
            <option value="50" data-en="Under 50 KB" data-hi="50 KB से कम">Under 50 KB</option>
            <option value="100" selected data-en="Under 100 KB" data-hi="100 KB से कम">Under 100 KB</option>
            <option value="200" data-en="Under 200 KB" data-hi="200 KB से कम">Under 200 KB</option>
            <option value="0" data-en="No limit" data-hi="कोई सीमा नहीं">No limit</option>
          </select></div>
          <button type="button" class="nt-btn soft" id="cpJpg" disabled><i data-lucide="image-down"></i>{{ bi('Download JPG', 'JPG डाउनलोड') }}</button>
        </div>
        <p class="nt-help" style="margin:8px 0 0">{{ bi('Each part is saved at the chosen print size (200 dpi) and made smaller until it is under the limit.', 'हर हिस्सा चुने गए प्रिंट साइज़ (200 dpi) में सेव होता है और सीमा से कम होने तक छोटा किया जाता है।') }}</p>
        <div class="nt-note info" style="margin-top:14px"><i data-lucide="printer"></i><span>{{ bi('In the print window choose A4, keep Scale at 100% (or “Actual size”) and turn off headers and footers. Then it comes out at the exact size.', 'प्रिंट विंडो में A4 चुनें, Scale 100% (या “Actual size”) रखें और हेडर-फ़ुटर बंद करें। तब यह बिल्कुल सही साइज़ में छपेगा।') }}</span></div>
      </div>
    </div>
  </div>
</main>
@include('partials.tool-about')
@endsection

@push('scripts')
<script src="{{ asset('js/tools/img-core.js') }}?v={{ filemtime(public_path('js/tools/img-core.js')) }}" defer></script>
<script src="{{ asset('js/tools/card-print.js') }}?v={{ filemtime(public_path('js/tools/card-print.js')) }}" defer></script>
@endpush

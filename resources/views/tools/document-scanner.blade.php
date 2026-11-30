@extends('layouts.site', ['native' => true])

@push('head')
<link rel="stylesheet" href="{{ asset('css/native.css') }}?v={{ filemtime(public_path('css/native.css')) }}">
<style>
  .ds-stage { position: relative; background: #2c2c2e; border-radius: 18px; overflow: hidden; touch-action: none; user-select: none; -webkit-user-select: none; }
  .ds-stage canvas { display: block; width: 100%; height: auto; }
  .ds-stage svg { position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; }
  .ds-stage polygon { fill: rgba(0, 113, 227, .16); stroke: #0a84ff; stroke-width: 2; vector-effect: non-scaling-stroke; }
  .ds-h { position: absolute; width: 34px; height: 34px; margin: -17px 0 0 -17px; border-radius: 50%; background: rgba(255,255,255,.35); border: 3px solid #0a84ff; box-shadow: 0 2px 8px rgba(0,0,0,.35); cursor: grab; touch-action: none; }
  .ds-h:active { cursor: grabbing; background: rgba(10,132,255,.35); }
  .ds-res { background: #e9e9ee; border-radius: 18px; padding: clamp(10px, 3vw, 22px); display: grid; place-items: center; min-height: 240px; }
  .ds-res canvas { max-width: 100%; max-height: 70vh; height: auto; background: #fff; box-shadow: 0 0 0 .5px rgba(60,60,67,.2), 0 8px 24px rgba(0,0,0,.12); }
  .ds-thumbs { display: flex; gap: 10px; overflow-x: auto; padding: 4px 2px 8px; }
  .ds-th { flex: none; position: relative; width: 84px; border: 0; padding: 0; background: none; cursor: pointer; font: inherit; text-align: center; }
  .ds-th canvas { display: block; width: 84px; height: 110px; object-fit: contain; border-radius: 10px; background: #f5f5f7; box-shadow: 0 0 0 .5px rgba(60,60,67,.2); }
  .ds-th[aria-pressed="true"] canvas { box-shadow: 0 0 0 2.5px #0071e3; }
  .ds-th span { display: block; font-size: 12.5px; font-weight: 600; color: #6e6e73; margin-top: 4px; }
  .ds-add { flex: none; width: 84px; height: 110px; border-radius: 10px; border: 1.5px dashed rgba(0,113,227,.5); background: #f6faff; color: #0071e3; cursor: pointer; display: grid; place-items: center; font: inherit; font-size: 12.5px; font-weight: 600; }
  .ds-add svg { width: 22px; height: 22px; display: block; margin: 0 auto 4px; }
  .ds-tools { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-top: 12px; }
  .ds-tools .sp { flex: 1; }
  .ds-busy { position: absolute; inset: 0; display: grid; place-items: center; background: rgba(0,0,0,.35); color: #fff; font-weight: 600; }
  html.is-tool[data-theme="dark"] .ds-res { background: #c3c3c1; }
  html.is-tool[data-theme="dark"] .ds-add { background: #d3d3d1; }
</style>
@endpush

@section('content')
<main class="nt" id="dsApp" data-notr>
  <h1>{{ bi('Document Scanner', 'डॉक्यूमेंट स्कैनर') }}</h1>
  <p class="nt-sub">{{ bi('Turn a phone photo of a page into a clean scanned copy. Crop the corners, pick a look, then print or save it as PDF.', 'पेज की मोबाइल फोटो को साफ़ स्कैन कॉपी में बदलें। कोने ठीक करें, लुक चुनें, फिर प्रिंट करें या PDF सेव करें।') }}</p>

  <div class="nt-steps" aria-label="Steps">
    <span data-step="1" aria-current="step">{{ bi('1 Add pages', '1 पेज डालें') }}</span>
    <span data-step="2">{{ bi('2 Crop & clean', '2 कोने व सफ़ाई') }}</span>
    <span data-step="3">{{ bi('3 Print / Save', '3 प्रिंट / सेव') }}</span>
  </div>

  <div class="nt-grid">
    <div class="nt-col">
      <div class="nt-card" id="dsDropCard">
        <div class="nt-step"><i>1</i>{{ bi('Add photos of your pages', 'अपने पेज की फोटो डालें') }}</div>
        <div class="nt-drop" id="dsDrop" role="button" tabindex="0" aria-label="Choose photos" data-hi-aria-label="फोटो चुनें" data-drop-also="#dsDropCard">
          <span class="big"><i data-lucide="scan-line"></i></span>
          <b>{{ bi('Choose photos', 'फोटो चुनें') }}</b>
          <small>{{ bi('or drag them here · JPG, PNG, WebP · up to 20 pages · on a phone you can take a photo', 'या यहाँ खींचकर छोड़ें · JPG, PNG, WebP · 20 पेज तक · मोबाइल पर सीधे फोटो खींच सकते हैं') }}</small>
        </div>
        <input type="file" id="dsFile" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple hidden>
        <p class="nt-help" style="margin:12px 0 0">{{ bi('Tip: keep the page on a darker table, in good light, and take the photo from straight above.', 'सुझाव: पेज को गहरे रंग की टेबल पर रखें, अच्छी रोशनी में, और ठीक ऊपर से फोटो लें।') }}</p>
        <p class="nt-safe"><i data-lucide="shield-check"></i>{{ bi('Your photos stay on this device. Nothing is uploaded.', 'आपकी फोटो इसी डिवाइस पर रहती हैं। कुछ भी अपलोड नहीं होता।') }}</p>
      </div>

      <div class="nt-card" id="dsEditCard" hidden>
        <div class="nt-step"><i>2</i><span id="dsPageTitle">{{ bi('Crop & clean', 'कोने व सफ़ाई') }}</span></div>
        <div class="ds-thumbs" id="dsThumbs" aria-label="Pages"></div>

        <div class="nt-seg full" role="group" aria-label="View" style="margin:6px 0 12px">
          <button type="button" data-view="crop" aria-pressed="false"><span>{{ bi('Adjust corners', 'कोने ठीक करें') }}</span></button>
          <button type="button" data-view="result" aria-pressed="true"><span>{{ bi('Scanned result', 'स्कैन रिज़ल्ट') }}</span></button>
        </div>

        <div id="dsCropBox" hidden>
          <p class="nt-help" style="margin:0 0 10px">{{ bi('Drag the 4 blue circles to the corners of the page.', '4 नीले गोलों को पेज के कोनों पर खींचें।') }}</p>
          <div class="ds-stage" id="dsStage"><canvas id="dsSrc"></canvas><svg id="dsSvg" aria-hidden="true"><polygon id="dsPoly"></polygon></svg></div>
          <div class="ds-tools">
            <button type="button" class="nt-btn soft sm" id="dsAuto"><i data-lucide="wand-sparkles"></i>{{ bi('Find page again', 'पेज दोबारा ढूँढें') }}</button>
            <button type="button" class="nt-btn ghost sm" id="dsFull"><i data-lucide="maximize"></i>{{ bi('Whole photo', 'पूरी फोटो') }}</button>
          </div>
        </div>

        <div id="dsResBox">
          <div class="ds-res" style="position:relative"><canvas id="dsOut"></canvas><div class="ds-busy" id="dsBusy" hidden>{{ bi('Working…', 'बन रहा है…') }}</div></div>
        </div>

        <div class="ds-tools">
          <button type="button" class="nt-ib" id="dsRotL" aria-label="Rotate left" data-hi-aria-label="बाएँ घुमाएँ"><i data-lucide="rotate-ccw"></i></button>
          <button type="button" class="nt-ib" id="dsRotR" aria-label="Rotate right" data-hi-aria-label="दाएँ घुमाएँ"><i data-lucide="rotate-cw"></i></button>
          <button type="button" class="nt-ib" id="dsUp" aria-label="Move page earlier" data-hi-aria-label="पेज पहले करें"><i data-lucide="arrow-up"></i></button>
          <button type="button" class="nt-ib" id="dsDown" aria-label="Move page later" data-hi-aria-label="पेज बाद में करें"><i data-lucide="arrow-down"></i></button>
          <span class="sp"></span>
          <button type="button" class="nt-btn ghost sm" id="dsDel"><i data-lucide="trash-2"></i>{{ bi('Remove page', 'पेज हटाएँ') }}</button>
        </div>
      </div>
    </div>

    <div class="nt-col nt-sticky" id="dsSettings" hidden>
      <div class="nt-card">
        <div class="nt-step"><i>3</i>{{ bi('Look & output', 'लुक व आउटपुट') }}</div>

        <div class="nt-label" style="margin-bottom:8px">{{ bi('Scan look (all pages)', 'स्कैन लुक (सभी पेज)') }}</div>
        <div class="nt-opts" style="margin-bottom:14px">
          @foreach ([['scan', 'Magic colour', 'मैजिक कलर', 'White paper, clear ink', 'सफ़ेद कागज़, साफ़ लिखावट'], ['bw', 'Black & white', 'ब्लैक एंड व्हाइट', 'Like a photocopy', 'फोटोकॉपी जैसा'], ['gray', 'Grayscale', 'ग्रेस्केल', 'Clean, no colour', 'साफ़, बिना रंग'], ['orig', 'Original', 'ओरिजिनल', 'Only crop', 'सिर्फ़ क्रॉप']] as [$v, $en, $hi, $sen, $shi])
            <button type="button" class="nt-pick" data-look="{{ $v }}" aria-pressed="{{ $v === 'scan' ? 'true' : 'false' }}"><span><b>{{ bi($en, $hi) }}</b><small>{{ bi($sen, $shi) }}</small></span></button>
          @endforeach
        </div>
        <div class="nt-f"><label for="dsBri">{{ bi('Brightness', 'चमक') }}</label><div class="nt-inline"><input type="range" id="dsBri" min="-40" max="40" step="1" value="0"><span class="nt-val" id="dsBriV">0</span></div></div>
        <div class="nt-f" id="dsThrWrap" hidden><label for="dsThr">{{ bi('Black & white strength', 'ब्लैक एंड व्हाइट गहराई') }}</label><div class="nt-inline"><input type="range" id="dsThr" min="120" max="235" step="1" value="185"><span class="nt-val" id="dsThrV">185</span></div></div>

        <div class="nt-2">
          <div class="nt-f"><label for="dsPaper">{{ bi('Paper', 'कागज़') }}</label>
            <select id="dsPaper"><option value="a4">A4</option><option value="letter">Letter</option><option value="legal">Legal</option><option value="fit" data-en="Same as page" data-hi="पेज जितना">Same as page</option></select></div>
          <div class="nt-f"><label for="dsMargin">{{ bi('Margin', 'हाशिया') }}</label>
            <select id="dsMargin"><option value="0" data-en="None" data-hi="नहीं">None</option><option value="6" selected data-en="Small" data-hi="थोड़ा">Small</option><option value="12" data-en="Normal" data-hi="सामान्य">Normal</option></select></div>
        </div>
        <div class="nt-f"><label for="dsQ">{{ bi('Quality', 'क्वालिटी') }}</label>
          <select id="dsQ"><option value="1600" data-en="Small file (email, WhatsApp)" data-hi="छोटी फ़ाइल (ईमेल, WhatsApp)">Small file (email, WhatsApp)</option><option value="2200" selected data-en="Standard (print)" data-hi="स्टैंडर्ड (प्रिंट)">Standard (print)</option><option value="3000" data-en="High" data-hi="हाई">High</option></select></div>

        <div class="nt-note warn" style="margin-top:4px"><i data-lucide="shield-alert"></i><div>
          <b>{{ bi('For personal use only', 'केवल निजी उपयोग के लिए') }}</b>
          <ul>
            <li>{{ bi('Scan only your own documents, or documents you have permission to copy.', 'केवल अपने दस्तावेज़ स्कैन करें, या वे जिनकी कॉपी बनाने की अनुमति आपके पास है।') }}</li>
            <li>{{ bi('A scan is a copy, not an original. Do not change, fake or misuse any document, ID or certificate.', 'स्कैन एक कॉपी है, ओरिजिनल नहीं। किसी भी दस्तावेज़, पहचान पत्र या प्रमाण पत्र को बदलें, नकली न बनाएँ और गलत उपयोग न करें।') }}</li>
            <li>{{ bi('You are responsible for how you use the scan. Helper is not responsible for any misuse.', 'स्कैन के उपयोग की ज़िम्मेदारी आपकी है। किसी भी गलत उपयोग के लिए Helper ज़िम्मेदार नहीं है।') }}</li>
          </ul></div></div>
        <label class="nt-agree"><input type="checkbox" id="dsAgree"><span>{{ bi('I agree: I will use these scans only for my personal, lawful use.', 'मैं सहमत हूँ: मैं इन स्कैन का उपयोग केवल अपने निजी व वैध काम के लिए करूँगा/करूँगी।') }}</span></label>

        <div class="nt-actions" style="margin-top:14px">
          <button type="button" class="nt-btn" id="dsPrint" disabled><i data-lucide="printer"></i>{{ bi('Print', 'प्रिंट') }}</button>
          <button type="button" class="nt-btn green" id="dsPdf" disabled><i data-lucide="file-down"></i>{{ bi('Save PDF', 'PDF सेव करें') }}</button>
          <button type="button" class="nt-btn soft" id="dsJpg" disabled><i data-lucide="image"></i><span id="dsJpgLbl">JPG</span></button>
        </div>
        <div class="nt-progress" id="dsProg" hidden style="margin-top:12px"><i></i></div>
        <p class="nt-help" id="dsMsg" hidden style="margin:8px 0 0"></p>
        <div class="nt-note info" style="margin-top:14px"><i data-lucide="printer"></i><span>{{ bi('In the print window keep Scale at 100% (or “Actual size”) and turn off headers and footers.', 'प्रिंट विंडो में Scale 100% (या “Actual size”) रखें और हेडर-फ़ुटर बंद करें।') }}</span></div>
      </div>
    </div>
  </div>
</main>
@include('partials.tool-about')
@endsection

@push('scripts')
<script src="{{ asset('js/tools/img-core.js') }}?v={{ filemtime(public_path('js/tools/img-core.js')) }}" defer></script>
<script src="{{ asset('js/tools/scanner.js') }}?v={{ filemtime(public_path('js/tools/scanner.js')) }}" defer></script>
@endpush

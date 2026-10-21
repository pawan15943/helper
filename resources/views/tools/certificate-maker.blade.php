@extends('layouts.site', ['native' => true])

@push('head')
<link rel="stylesheet" href="{{ asset('css/native.css') }}?v={{ filemtime(public_path('css/native.css')) }}">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Cormorant+Garamond:wght@400;700&family=Great+Vibes&family=Poppins:wght@400;700&family=Noto+Sans+Devanagari:wght@400;700&family=Noto+Serif+Devanagari:wght@400;700&family=Mukta:wght@400;700&family=Hind:wght@400;700&family=Kalam:wght@400;700&family=Rozha+One&family=Yatra+One&family=Tiro+Devanagari+Hindi:ital@0;1&display=swap">
<style>
  #ceCanvas { width: 100%; height: auto; display: block; border-radius: 10px; box-shadow: 0 0 0 0.5px rgba(60,60,67,.25), 0 10px 30px rgba(0,0,0,.1); touch-action: none; background: #fff; }
  #ceDesigns { display: grid; grid-template-columns: repeat(auto-fill, minmax(104px, 1fr)); gap: 8px; }
  .ce-tools { display: flex; flex-wrap: wrap; gap: 8px; margin: 10px 0; }
</style>
@endpush

@section('content')
<main class="nt" id="ceApp" data-notr>
  <h1>{{ bi('Certificate Maker', 'सर्टिफिकेट मेकर') }}</h1>
  <p class="nt-sub">{{ bi('Choose a design or your own picture, place your text and signature, then make one certificate or hundreds at once from a list and download them in a single PDF.', 'डिज़ाइन या अपनी तस्वीर चुनें, टेक्स्ट और हस्ताक्षर लगाएँ, फिर एक या सूची से सैकड़ों सर्टिफिकेट एक साथ बनाकर एक ही PDF में डाउनलोड करें।') }}</p>

  <div class="nt-grid rev">
    <div class="nt-col">
      <div class="nt-card">
        <div class="nt-step"><i>1</i>{{ bi('Pick a start and a design', 'शुरुआत और डिज़ाइन चुनें') }}</div>
        <div class="nt-f"><label for="cePreset">{{ bi('Certificate type (fills in sample text)', 'सर्टिफिकेट का प्रकार (नमूना टेक्स्ट भर देता है)') }}</label><select id="cePreset"></select></div>
        <div class="nt-label" style="margin-bottom:8px">{{ bi('Background design', 'बैकग्राउंड डिज़ाइन') }}</div>
        <div id="ceDesigns"></div>
        <div class="nt-2" style="margin-top:14px">
          <div class="nt-f"><label>{{ bi('Main colour', 'मुख्य रंग') }}</label><input type="color" id="ceAccent" value="#b8962e" aria-label="Colour"></div>
          <div class="nt-f"><label>{{ bi('Page', 'पेज') }}</label>
            <div class="nt-seg full"><button type="button" data-ceorient="landscape" aria-pressed="true">{{ bi('Landscape', 'आड़ा') }}</button><button type="button" data-ceorient="portrait" aria-pressed="false">{{ bi('Portrait', 'खड़ा') }}</button></div></div>
        </div>
        <div class="nt-actions">
          <button type="button" class="nt-btn soft" id="ceBgBtn"><i data-lucide="image-up"></i>{{ bi('Use my own picture', 'मेरी अपनी तस्वीर लगाएँ') }}</button>
          <button type="button" class="nt-btn ghost" id="ceBgClear"><i data-lucide="x"></i>{{ bi('Remove picture', 'तस्वीर हटाएँ') }}</button>
        </div>
        <input type="file" id="ceBgFile" accept="image/*" hidden>
        <p class="nt-help" id="ceBgName" style="margin:8px 0 0"></p>
        <p class="nt-help" style="margin:6px 0 0">{{ bi('Your own picture can be any certificate design (JPG or PNG). The page takes its shape.', 'आपकी अपनी तस्वीर कोई भी सर्टिफिकेट डिज़ाइन (JPG या PNG) हो सकती है। पेज उसी के आकार का बन जाता है।') }}</p>
      </div>

      <div class="nt-card">
        <div class="nt-step"><i>2</i>{{ bi('Text and pictures', 'टेक्स्ट और तस्वीरें') }}</div>
        <p class="nt-help">{{ bi('Tap a line to edit it. You can also drag it on the preview. Write &#123;&#123;Name&#125;&#125; or &#123;&#123;Date&#125;&#125; where details will change.', 'किसी लाइन पर टैप करके बदलें। प्रीव्यू में उसे खींच भी सकते हैं। जहाँ जानकारी बदलेगी वहाँ &#123;&#123;Name&#125;&#125; या &#123;&#123;Date&#125;&#125; लिखें।', true) }}</p>
        <div class="nt-list" id="ceLayers" style="margin-bottom:12px"></div>
        <div class="nt-actions" style="margin-bottom:6px">
          <button type="button" class="nt-btn soft sm" id="ceAddText"><i data-lucide="type"></i>{{ bi('Add text', 'टेक्स्ट जोड़ें') }}</button>
          <button type="button" class="nt-btn soft sm" id="ceAddImg"><i data-lucide="image-plus"></i>{{ bi('Add logo / signature / seal', 'लोगो / हस्ताक्षर / मुहर जोड़ें') }}</button>
        </div>
        <input type="file" id="ceImgFile" accept="image/*" hidden>

        <div id="ceEditor" hidden style="margin-top:16px;padding-top:16px;border-top:0.5px solid rgba(60,60,67,.18)">
          <div id="ceTextWrap" class="nt-f"><label for="ceText">{{ bi('Text', 'टेक्स्ट') }}</label><textarea id="ceText" rows="3"></textarea></div>
          <div id="ceVarChips" class="ce-tools" style="margin-top:-4px"></div>
          <div id="ceTextOpts">
            <div class="nt-2">
              <div class="nt-f"><label for="ceFont">{{ bi('Font', 'फ़ॉन्ट') }}</label><select id="ceFont"></select></div>
              <div class="nt-f"><label for="ceColor">{{ bi('Text colour', 'टेक्स्ट का रंग') }}</label><input type="color" id="ceColor" value="#333333"></div>
              <div class="nt-f"><label for="ceSize">{{ bi('Size', 'आकार') }}</label><div class="nt-inline"><input type="range" id="ceSize" min="0.8" max="12" step="0.1"><span class="nt-val" id="ceSizeV"></span></div></div>
              <div class="nt-f"><label for="ceWidth">{{ bi('Line width', 'लाइन की चौड़ाई') }}</label><div class="nt-inline"><input type="range" id="ceWidth" min="10" max="95"><span class="nt-val" id="ceWidthV"></span></div></div>
              <div class="nt-f"><label for="ceSpace">{{ bi('Letter spacing', 'अक्षरों की दूरी') }}</label><div class="nt-inline"><input type="range" id="ceSpace" min="0" max="16"><span class="nt-val" id="ceSpaceV"></span></div></div>
            </div>
            <div class="ce-tools">
              <div class="nt-seg"><button type="button" data-cealign="left" aria-pressed="false">{{ bi('Left', 'बायाँ') }}</button><button type="button" data-cealign="center" aria-pressed="true">{{ bi('Centre', 'बीच') }}</button><button type="button" data-cealign="right" aria-pressed="false">{{ bi('Right', 'दायाँ') }}</button></div>
              <div class="nt-seg"><button type="button" id="ceBold" aria-pressed="false"><b>B</b></button><button type="button" id="ceItalic" aria-pressed="false"><i>I</i></button><button type="button" id="ceUpper" aria-pressed="false">AA</button></div>
            </div>
          </div>
          <div id="ceImgOpts" hidden><div class="nt-f"><label for="ceImgW">{{ bi('Picture size', 'तस्वीर का आकार') }}</label><div class="nt-inline"><input type="range" id="ceImgW" min="4" max="60"><span class="nt-val" id="ceImgWV"></span></div></div></div>
          <div class="nt-2"><div class="nt-f"><label for="ceX">{{ bi('Left–right position %', 'बाएँ–दाएँ स्थान %') }}</label><input type="number" id="ceX" min="0" max="100"></div><div class="nt-f"><label for="ceY">{{ bi('Up–down position %', 'ऊपर–नीचे स्थान %') }}</label><input type="number" id="ceY" min="0" max="100"></div></div>
          <div class="nt-actions">
            <button type="button" class="nt-btn ghost sm" id="ceDup"><i data-lucide="copy"></i>{{ bi('Duplicate', 'कॉपी') }}</button>
            <button type="button" class="nt-btn ghost sm" id="ceUp"><i data-lucide="arrow-up"></i>{{ bi('Forward', 'आगे') }}</button>
            <button type="button" class="nt-btn ghost sm" id="ceDown"><i data-lucide="arrow-down"></i>{{ bi('Back', 'पीछे') }}</button>
            <button type="button" class="nt-btn red sm" id="ceDel"><i data-lucide="trash-2"></i>{{ bi('Delete', 'हटाएँ') }}</button>
          </div>
        </div>
      </div>

      <div class="nt-card">
        <div class="nt-step"><i>3</i>{{ bi('Names and details', 'नाम और जानकारी') }}</div>
        <div class="nt-seg full" style="margin-bottom:14px">
          <button type="button" data-cemode="single" aria-pressed="true">{{ bi('One certificate', 'एक सर्टिफिकेट') }}</button>
          <button type="button" data-cemode="bulk" aria-pressed="false">{{ bi('Many (bulk)', 'कई (बल्क)') }}</button>
        </div>
        <div id="ceSingleBox"><div id="ceSingle"></div></div>
        <div id="ceBulkBox" hidden>
          <p class="nt-help">{{ bi('Make a table where the first row has the detail names (Name, Event, Date…) and each next row is one person. Upload it as CSV or Excel, or paste it from Excel.', 'ऐसी टेबल बनाएँ जिसकी पहली पंक्ति में जानकारी के नाम (Name, Event, Date…) हों और हर अगली पंक्ति एक व्यक्ति की हो। उसे CSV या Excel में अपलोड करें, या Excel से पेस्ट करें।') }}</p>
          <div class="nt-actions" style="margin-bottom:12px">
            <button type="button" class="nt-btn soft" onclick="document.getElementById('ceDataFile').click()"><i data-lucide="file-spreadsheet"></i>{{ bi('Upload CSV / Excel', 'CSV / Excel अपलोड') }}</button>
            <button type="button" class="nt-btn ghost" id="ceSample"><i data-lucide="download"></i>{{ bi('Sample file', 'नमूना फ़ाइल') }}</button>
          </div>
          <input type="file" id="ceDataFile" accept=".csv,.txt,.xlsx,.xls" hidden>
          <div class="nt-f"><label for="cePaste">{{ bi('…or paste the table here', '…या टेबल यहाँ पेस्ट करें') }}</label><textarea id="cePaste" rows="4" placeholder="Name,Event,Date&#10;Asha Verma,Science Fair,12/01/2026"></textarea></div>
          <div class="nt-help" id="ceDataInfo" style="margin:0 0 8px"></div>
          <div class="nt-note warn" id="ceMissing" hidden style="margin-bottom:10px"><i data-lucide="triangle-alert"></i><span></span></div>
          <div class="nt-scroll" id="ceTable"></div>
        </div>
      </div>
    </div>

    <div class="nt-col nt-sticky">
      <div class="nt-card">
        <div class="nt-step"><i>4</i>{{ bi('Preview', 'प्रीव्यू') }}</div>
        <canvas id="ceCanvas" width="1754" height="1240"></canvas>
        <div class="nt-inline" id="ceRowNav" hidden style="justify-content:center;margin-top:12px">
          <button type="button" class="nt-btn ghost sm" id="cePrevRow" aria-label="Previous"><i data-lucide="chevron-left"></i></button>
          <span class="nt-val" id="ceRowLbl" style="min-width:110px;text-align:center"></span>
          <button type="button" class="nt-btn ghost sm" id="ceNextRow" aria-label="Next"><i data-lucide="chevron-right"></i></button>
        </div>
      </div>

      <div class="nt-card">
        <div class="nt-step"><i>5</i>{{ bi('Download', 'डाउनलोड') }}</div>
        <div class="nt-chip gray" id="ceCount" style="margin-bottom:12px"></div>
        <div class="nt-2">
          <div class="nt-f"><label for="ceQuality">{{ bi('Quality', 'क्वालिटी') }}</label>
            <select id="ceQuality"><option value="1240" data-en="Draft (fast)" data-hi="ड्राफ्ट (तेज़)">Draft (fast)</option><option value="1754" selected data-en="Standard (150 dpi)" data-hi="स्टैंडर्ड (150 dpi)">Standard (150 dpi)</option><option value="2480" data-en="High (210 dpi)" data-hi="हाई (210 dpi)">High (210 dpi)</option></select></div>
          <div class="nt-f"><label for="cePer">{{ bi('Certificates per PDF', 'हर PDF में सर्टिफिकेट') }}</label><input type="number" id="cePer" value="100" min="1" max="500"></div>
        </div>
        <p class="nt-help" style="margin-top:-6px">{{ bi('Bigger lists are split into several PDFs and given to you as one ZIP.', 'बड़ी सूची कई PDF में बँट जाती है और एक ZIP में मिलती है।') }}</p>

        <div class="nt-note danger" style="margin:6px 0 4px"><i data-lucide="shield-alert"></i><div>
          <b>{{ bi('Important — please read', 'ज़रूरी — कृपया पढ़ें') }}</b>
          <ul>
            <li>{{ bi('This tool is free. Please do not sell certificates made with it as official documents.', 'यह टूल मुफ़्त है। इससे बने सर्टिफिकेट को आधिकारिक दस्तावेज़ बताकर न बेचें।') }}</li>
            <li>{{ bi('Use it only for genuine, lawful certificates such as events, courses, training and appreciation.', 'इसका उपयोग केवल असली व वैध सर्टिफिकेट के लिए करें, जैसे कार्यक्रम, कोर्स, प्रशिक्षण और प्रशंसा।') }}</li>
            <li>{{ bi('Do not create or copy government, board, university, court, bank or any official certificates, seals or signatures, and do not use anyone’s logo or signature without permission.', 'सरकारी, बोर्ड, विश्वविद्यालय, न्यायालय, बैंक या किसी भी आधिकारिक सर्टिफिकेट, मुहर या हस्ताक्षर की नक़ल या निर्माण न करें, और किसी का लोगो या हस्ताक्षर उसकी अनुमति के बिना न लगाएँ।') }}</li>
            <li>{{ bi('You alone are responsible for what you create and how it is used. Helper and its makers are not responsible for any illegal or misleading use.', 'आप जो बनाते हैं और उसका जैसे उपयोग करते हैं, उसकी पूरी ज़िम्मेदारी केवल आपकी है। किसी भी अवैध या भ्रामक उपयोग के लिए Helper और इसके निर्माता ज़िम्मेदार नहीं हैं।') }}</li>
          </ul></div></div>
        <label class="nt-agree"><input type="checkbox" id="ceAgree"><span>{{ bi('I have read this, and I will use certificates only for lawful purposes.', 'मैंने यह पढ़ लिया है, और मैं सर्टिफिकेट का उपयोग केवल वैध उद्देश्य के लिए करूँगा/करूँगी।') }}</span></label>

        <div class="nt-actions" style="margin-top:14px">
          <button type="button" class="nt-btn green" id="ceGo" disabled><i data-lucide="file-down"></i>{{ bi('Download PDF', 'PDF डाउनलोड') }}</button>
          <button type="button" class="nt-btn ghost" id="cePng" disabled><i data-lucide="image"></i>{{ bi('This one as PNG', 'यह वाला PNG में') }}</button>
        </div>
        <div style="margin-top:12px"><div class="nt-progress" id="ceProg" hidden><i></i></div><div class="nt-help" id="ceProgLbl" hidden style="margin:8px 0 0"></div></div>
      </div>
    </div>
  </div>
</main>
@include('partials.tool-about')
@endsection

@push('scripts')
<script src="{{ asset('js/tools/certificate.js') }}?v={{ filemtime(public_path('js/tools/certificate.js')) }}" defer></script>
@endpush

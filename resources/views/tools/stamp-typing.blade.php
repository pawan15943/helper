@extends('layouts.site', ['native' => true])

@push('head')
<link rel="stylesheet" href="{{ asset('css/native.css') }}?v={{ filemtime(public_path('css/native.css')) }}">
<style>
  .st-steps { display: flex; gap: 8px; margin: 20px 0 0; flex-wrap: wrap; }
  .st-step { display: flex; align-items: center; gap: 10px; border: 0; cursor: pointer; font: inherit; background: #fff; border-radius: 16px; padding: 10px 16px 10px 10px; box-shadow: 0 0 0 0.5px rgba(60,60,67,.14); color: #6e6e73; font-weight: 600; font-size: 15px; transition: box-shadow .15s, color .15s; }
  .st-step i { width: 28px; height: 28px; border-radius: 50%; display: grid; place-items: center; font-style: normal; font-size: 14px; background: rgba(118,118,128,.14); color: #6e6e73; }
  .st-step[aria-current="step"] { color: #1d1d1f; box-shadow: 0 0 0 1.5px #0071e3; }
  .st-step[aria-current="step"] i { background: #0071e3; color: #fff; }
  .st-step.done i { background: #34c759; color: #fff; }
  .st-step:disabled { opacity: .5; cursor: not-allowed; }
  .st-layout { display: grid; grid-template-columns: minmax(0, 460px) minmax(0, 1fr); gap: 22px; align-items: start; margin-top: 18px; }
  .st-layout.one { grid-template-columns: minmax(0, 1fr); }
  .st-layout.one #stPreview { display: none; }
  @media (max-width: 1000px) { .st-layout { grid-template-columns: minmax(0, 1fr); } }
  .st-nav { display: flex; justify-content: space-between; gap: 10px; margin-top: 18px; }
  .st-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 10px; }
  .st-grid .nt-pick { align-items: flex-start; }
  .st-gh { margin: 18px 2px 8px; font-size: 13px; font-weight: 700; color: #6e6e73; text-transform: none; }
  .acc { border-radius: 16px; background: #f5f5f7; margin-bottom: 10px; overflow: hidden; }
  .acc > summary { list-style: none; display: flex; align-items: center; gap: 10px; padding: 14px 16px; cursor: pointer; font-weight: 600; font-size: 16px; min-height: 52px; }
  .acc > summary::-webkit-details-marker { display: none; }
  .acc > summary .pill { margin-left: auto; font-size: 12.5px; font-weight: 600; padding: 2px 10px; border-radius: 999px; background: rgba(118,118,128,.16); color: #6e6e73; }
  .acc > summary .pill.full { background: #e5f6ea; color: #17702f; }
  .acc > summary svg { width: 18px; height: 18px; color: #86868b; transition: transform .2s; flex: none; }
  .acc[open] > summary svg { transform: rotate(90deg); }
  .acc > .acc-b { padding: 4px 16px 4px; background: #fff; border-top: 0.5px solid rgba(60,60,67,.14); padding-top: 16px; }
  .fmt { display: grid; gap: 12px; }
  .more { margin-top: 12px; border-radius: 14px; background: #f5f5f7; }
  .more > summary { list-style: none; cursor: pointer; padding: 12px 14px; font-weight: 600; font-size: 14.5px; display: flex; align-items: center; gap: 8px; color: #0071e3; }
  .more > summary::-webkit-details-marker { display: none; }
  .more > summary svg { width: 16px; height: 16px; transition: transform .2s; }
  .more[open] > summary svg { transform: rotate(90deg); }
  .more > div { padding: 4px 14px 2px; }
  #stDoc { background: #fff; padding: clamp(18px, 5vw, 44px) clamp(18px, 6vw, 56px); border-radius: 6px; box-shadow: 0 0 0 0.5px rgba(60,60,67,.2), 0 10px 30px rgba(0,0,0,.08); min-height: 520px; outline: none; overflow-wrap: anywhere; }
  .st-paper-wrap { background: #e9e9ee; border-radius: 22px; padding: clamp(10px, 3vw, 26px); }
  .st-prev-h { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 12px; flex-wrap: wrap; }
  .st-prev-h b { font-size: 17px; letter-spacing: -.015em; }
</style>
@endpush

@section('content')
<main class="nt" id="stApp" data-notr>
  <h1>{{ bi('Stamp Typing', 'स्टाम्प टाइपिंग') }}</h1>
  <p class="nt-sub">{{ bi('Pick a ready draft, fill in the details, and print it on stamp paper in Hindi, English or both.', 'तैयार ड्राफ्ट चुनें, जानकारी भरें और हिंदी, English या दोनों में स्टाम्प पेपर पर प्रिंट करें।') }}</p>

  <div class="st-steps" role="tablist" aria-label="Steps">
    <button type="button" class="st-step" data-step="1" aria-current="step"><i>1</i>{{ bi('Choose draft', 'ड्राफ्ट चुनें') }}</button>
    <button type="button" class="st-step" data-step="2"><i>2</i>{{ bi('Details & style', 'जानकारी व स्टाइल') }}</button>
    <button type="button" class="st-step" data-step="3"><i>3</i>{{ bi('Print', 'प्रिंट') }}</button>
  </div>

  <div class="st-layout one" id="stLayout">
    <div>
      {{-- STEP 1 --}}
      <section class="nt-card" id="stP1">
        <div class="nt-step"><i>1</i>{{ bi('Which document do you need?', 'आपको कौन सा दस्तावेज़ चाहिए?') }}</div>
        <div class="nt-f" style="margin-bottom:0"><input type="search" id="stSearch" placeholder="Search: rent, affidavit, income…" data-hi-placeholder="खोजें: किराया, शपथ पत्र, आय…" aria-label="Search drafts"></div>
        <div id="stList"></div>
      </section>

      {{-- STEP 2 --}}
      <section id="stP2" hidden>
        <div class="nt-card">
          <div class="nt-step"><i>2</i><span id="stFormTitle">{{ bi('Details & style', 'जानकारी व स्टाइल') }}</span></div>

          <div class="fmt">
            <div class="nt-seg full" role="group" aria-label="Language">
              <button type="button" data-stlang="hi" aria-pressed="true">हिंदी</button>
              <button type="button" data-stlang="en" aria-pressed="false">English</button>
              <button type="button" data-stlang="both" aria-pressed="false">{{ bi('Both', 'दोनों') }}</button>
            </div>
            <div class="nt-f" style="margin:0"><label for="stFont">{{ bi('Font', 'फ़ॉन्ट') }}</label><select id="stFont"></select></div>
          </div>
          <details class="more">
            <summary><i data-lucide="chevron-right"></i>{{ bi('More page options', 'और पेज विकल्प') }}</summary>
            <div>
              <div class="nt-f"><label for="stSize">{{ bi('Text size', 'अक्षर का आकार') }}</label><div class="nt-inline"><input type="range" id="stSize" min="10" max="18" step="0.5"><span class="nt-val" id="stSizeV"></span></div></div>
              <div class="nt-f"><label for="stLh">{{ bi('Line spacing', 'लाइन की दूरी') }}</label><div class="nt-inline"><input type="range" id="stLh" min="1.2" max="2.4" step="0.1"><span class="nt-val" id="stLhV"></span></div></div>
              <div class="nt-f"><label for="stGap">{{ bi('Space at top for stamp', 'स्टाम्प के लिए ऊपर जगह') }}</label><div class="nt-inline"><input type="range" id="stGap" min="0" max="12" step="0.5"><span class="nt-val" id="stGapV"></span></div></div>
            </div>
          </details>

          <div class="nt-actions" style="margin:18px 0 14px">
            <button type="button" class="nt-btn soft sm" id="stExample"><i data-lucide="sparkles"></i>{{ bi('Fill example', 'उदाहरण भरें') }}</button>
            <button type="button" class="nt-btn ghost sm" id="stClear"><i data-lucide="eraser"></i>{{ bi('Clear', 'साफ़ करें') }}</button>
          </div>
          <div id="stForm"></div>
        </div>
        <div class="st-nav">
          <button type="button" class="nt-btn ghost" data-go="1"><i data-lucide="arrow-left"></i>{{ bi('Back', 'पीछे') }}</button>
          <button type="button" class="nt-btn" data-go="3">{{ bi('Next: Print', 'आगे: प्रिंट') }}<i data-lucide="arrow-right"></i></button>
        </div>
      </section>

      {{-- STEP 3 --}}
      <section id="stP3" hidden>
        <div class="nt-card">
          <div class="nt-step"><i>3</i>{{ bi('Print or save', 'प्रिंट या सेव करें') }}</div>
          <p class="nt-help">{{ bi('Check the preview on the right. You can type in it to fix any word.', 'दाहिनी तरफ़ प्रीव्यू देखें। किसी शब्द को ठीक करने के लिए उसमें सीधे टाइप कर सकते हैं।') }}</p>

          <div class="nt-label" style="margin-bottom:8px">{{ bi('Paper size', 'कागज़ का साइज़') }}</div>
          <div class="nt-seg" id="stPaper" role="group" aria-label="Paper size" style="margin-bottom:6px">
            <button type="button" data-paper="a4" aria-pressed="true">A4</button>
            <button type="button" data-paper="a3" aria-pressed="false">A3</button>
            <button type="button" data-paper="a5" aria-pressed="false">A5</button>
            <button type="button" data-paper="legal" aria-pressed="false">Legal</button>
            <button type="button" data-paper="foolscap" aria-pressed="false">{{ bi('Foolscap', 'फूलस्केप') }}</button>
            <button type="button" data-paper="letter" aria-pressed="false">Letter</button>
          </div>
          <p class="nt-help" id="stPaperInfo" style="margin:0 0 14px"></p>
          <div class="nt-2">
            <div class="nt-f"><label>{{ bi('Direction', 'दिशा') }}</label>
              <div class="nt-seg full" id="stOrient"><button type="button" data-orient="p" aria-pressed="true">{{ bi('Portrait', 'खड़ा') }}</button><button type="button" data-orient="l" aria-pressed="false">{{ bi('Landscape', 'आड़ा') }}</button></div></div>
            <div class="nt-f"><label for="stMargin">{{ bi('Margins', 'हाशिया') }}</label>
              <select id="stMargin"><option value="normal" data-en="Normal (left wider)" data-hi="सामान्य (बायाँ चौड़ा)">Normal (left wider)</option><option value="narrow" data-en="Narrow" data-hi="कम">Narrow</option><option value="wide" data-en="Wide" data-hi="ज़्यादा">Wide</option></select></div>
          </div>

          <div class="nt-actions" style="margin-top:4px">
            <button type="button" class="nt-btn" id="stPrint"><i data-lucide="printer"></i>{{ bi('Print', 'प्रिंट') }}</button>
            <button type="button" class="nt-btn green" id="stPdf"><i data-lucide="file-down"></i>{{ bi('Save as PDF', 'PDF सेव करें') }}</button>
            <button type="button" class="nt-btn soft" id="stWord"><i data-lucide="file-text"></i>Word</button>
            <button type="button" class="nt-btn ghost" id="stCopy"><i data-lucide="copy"></i>{{ bi('Copy text', 'टेक्स्ट कॉपी') }}</button>
          </div>
          <div class="nt-progress" id="stProg" hidden style="margin-top:12px"><i></i></div>
          <p class="nt-help" id="stPdfMsg" hidden style="margin:8px 0 0"></p>
          <div class="nt-note info" style="margin-top:16px"><i data-lucide="printer"></i><span>{{ bi('Print: in the print window keep Scale at 100% and turn off headers and footers. Save as PDF: makes a PDF file right away (pages are pictures, so the text cannot be selected). For a text PDF, choose “Save as PDF” as the printer in the Print window. Using pre-printed stamp paper? Go back and raise “Space at top for stamp”.', 'प्रिंट: प्रिंट विंडो में Scale 100% रखें और हेडर-फ़ुटर बंद करें। PDF सेव: तुरंत PDF फ़ाइल बनती है (पेज तस्वीर की तरह होते हैं, इसलिए टेक्स्ट चुना नहीं जा सकता)। टेक्स्ट वाली PDF के लिए प्रिंट विंडो में प्रिंटर की जगह “Save as PDF” चुनें। स्टाम्प पहले से छपे कागज़ पर प्रिंट कर रहे हैं? पीछे जाकर “स्टाम्प के लिए ऊपर जगह” बढ़ाएँ।') }}</span></div>
          <details class="more" style="margin-top:14px">
            <summary><i data-lucide="chevron-right"></i>{{ bi('Please read before using', 'उपयोग से पहले पढ़ें') }}</summary>
            <div class="nt-note warn" style="margin:0 0 14px"><i data-lucide="triangle-alert"></i><ul style="margin:0;padding-left:18px">
              <li>{{ bi('These are general sample drafts, not legal advice. Wording, stamp duty and rules differ by state and purpose.', 'ये सामान्य नमूना ड्राफ्ट हैं, कानूनी सलाह नहीं। शब्दावली, स्टाम्प शुल्क और नियम राज्य व उद्देश्य के अनुसार अलग हो सकते हैं।') }}</li>
              <li>{{ bi('Check the final text with your advocate, notary or the office that will accept it.', 'अंतिम पाठ अपने वकील, नोटरी या संबंधित कार्यालय से जँचवा लें।') }}</li>
              <li>{{ bi('Helper is free and is not responsible for how a document is used.', 'Helper मुफ़्त है और किसी दस्तावेज़ के उपयोग की ज़िम्मेदारी नहीं लेता।') }}</li>
            </ul></div>
          </details>
        </div>
        <div class="st-nav">
          <button type="button" class="nt-btn ghost" data-go="2"><i data-lucide="arrow-left"></i>{{ bi('Back to details', 'जानकारी पर वापस') }}</button>
          <button type="button" class="nt-btn soft" data-go="1">{{ bi('Choose another draft', 'दूसरा ड्राफ्ट चुनें') }}</button>
        </div>
      </section>
    </div>

    <div id="stPreview" class="nt-sticky">
      <div class="nt-card">
        <div class="st-prev-h"><b>{{ bi('Live preview', 'लाइव प्रीव्यू') }}</b><span class="nt-chip gray">{{ bi('You can type in it', 'इसमें टाइप कर सकते हैं') }}</span></div>
        <div class="nt-note info" id="stEdited" hidden style="margin-bottom:12px"><i data-lucide="pencil"></i><span>{{ bi('You edited by hand. Changing a detail on the left rebuilds the draft and replaces your edits, so edit by hand last.', 'आपने हाथ से बदलाव किया है। बायीं तरफ़ कोई जानकारी बदलने पर ड्राफ्ट दोबारा बनेगा और आपके बदलाव हट जाएँगे, इसलिए हाथ से बदलाव आख़िर में करें।') }}</span></div>
        <div class="st-paper-wrap"><div id="stDoc" contenteditable="true" spellcheck="false" aria-label="Document preview"></div></div>
      </div>
    </div>
  </div>
</main>
@include('partials.tool-about')
@endsection

@push('scripts')
<script src="{{ asset('js/tools/stamp-data.js') }}?v={{ filemtime(public_path('js/tools/stamp-data.js')) }}" defer></script>
<script src="{{ asset('js/tools/stamp.js') }}?v={{ filemtime(public_path('js/tools/stamp.js')) }}" defer></script>
@endpush

@extends('layouts.site', ['native' => true])

@push('head')
<link rel="stylesheet" href="{{ asset('css/native.css') }}?v={{ filemtime(public_path('css/native.css')) }}">
<style>
  .nt-stage.nt-checker { background-color: #fff; }
  #bgView canvas { max-height: 70vh; width: auto; margin: 0 auto; }
  body:not(.bg-has-image) .bg-after { display: none; }
  body:not(.bg-has-image) .nt-grid { grid-template-columns: minmax(0, 1fr); max-width: 760px; }
</style>
@endpush

@section('content')
<main class="nt" id="bgApp" data-notr>
  <h1>{{ bi('Background Remover', 'बैकग्राउंड रिमूवर') }}</h1>
  <p class="nt-sub">{{ bi('Add a photo. Helper first looks at the picture to understand its background, then removes it. Everything runs on your device.', 'फोटो डालें। Helper पहले तस्वीर को देखकर उसका बैकग्राउंड समझता है, फिर उसे हटा देता है। सब कुछ आपके डिवाइस पर ही होता है।') }}</p>

  <div class="nt-grid">
    <div class="nt-col">
      <div class="nt-card">
        <div class="nt-step"><i>1</i>{{ bi('Add your photo', 'अपनी फोटो डालें') }}</div>

        <div class="nt-drop" id="bgDrop" role="button" tabindex="0" aria-label="Choose photo">
          <span class="big"><i data-lucide="image-plus"></i></span>
          <b>{{ bi('Choose a photo', 'फोटो चुनें') }}</b>
          <small>{{ bi('or drag it here, or paste with Ctrl+V · JPG, PNG, WebP', 'या यहाँ खींचकर छोड़ें, या Ctrl+V से पेस्ट करें · JPG, PNG, WebP') }}</small>
        </div>
        <input type="file" id="bgFile" accept="image/*" hidden>

        <div id="bgWork" hidden>
          <div class="nt-inline" style="justify-content:space-between;flex-wrap:wrap;margin-bottom:12px">
            <div class="nt-seg" role="group" aria-label="View">
              <button type="button" data-bgview="original" aria-pressed="false">{{ bi('Original', 'पहले') }}</button>
              <button type="button" data-bgview="result" aria-pressed="true">{{ bi('Result', 'नतीजा') }}</button>
            </div>
            <div class="nt-actions">
              <button type="button" class="nt-btn ghost sm" id="bgAgain"><i data-lucide="refresh-cw"></i>{{ bi('Change photo', 'फोटो बदलें') }}</button>
              <button type="button" class="nt-btn ghost sm" id="bgReset"><i data-lucide="x"></i>{{ bi('Clear', 'हटाएँ') }}</button>
            </div>
          </div>
          <div class="nt-stage" id="bgStage"><div id="bgView"></div></div>
        </div>

        <div class="nt-note info" id="bgStatus" hidden style="margin-top:14px"><i data-lucide="info"></i><span></span></div>
        <div style="margin-top:12px">
          <div class="nt-progress" id="bgProg" hidden><i></i></div>
          <div class="nt-help" id="bgProgLbl" hidden style="margin:8px 0 0"></div>
        </div>
      </div>
    </div>

    <div class="nt-col nt-sticky bg-after">
      <div class="nt-card">
        <div class="nt-step"><i>2</i>{{ bi('What Helper sees', 'Helper को क्या दिखा') }}</div>
        <div id="bgSense"></div>
      </div>

      <div class="nt-card">
        <div class="nt-step"><i>3</i>{{ bi('Remove the background', 'बैकग्राउंड हटाएँ') }}</div>
        <div class="nt-seg full" role="group" aria-label="Mode" style="margin-bottom:12px">
          <button type="button" data-bgmode="auto" aria-pressed="true">{{ bi('Auto', 'ऑटो') }}</button>
          <button type="button" data-bgmode="plain" aria-pressed="false">{{ bi('Quick colour', 'क्विक कलर') }}</button>
          <button type="button" data-bgmode="ai" aria-pressed="false">AI</button>
        </div>
        <p class="nt-help">{{ bi('Auto picks Quick colour for plain backgrounds and AI for busy ones. AI downloads a model of about 40 MB the first time, then works offline.', 'ऑटो सादे बैकग्राउंड में क्विक कलर और भरे हुए में AI चुनता है। AI पहली बार लगभग 40 MB का मॉडल डाउनलोड करता है, फिर ऑफ़लाइन चलता है।') }}</p>

        <div id="bgPlainOpts">
          <div class="nt-f"><label>{{ bi('How close a colour is removed', 'कितना मिलता रंग हटे') }}</label>
            <div class="nt-inline"><input type="range" id="bgTol" min="8" max="120" value="40"><span class="nt-val" id="bgTolV"></span></div></div>
          <div class="nt-f"><label>{{ bi('Edge softness', 'किनारों की नरमी') }}</label>
            <div class="nt-inline"><input type="range" id="bgSoft" min="0" max="6" value="1"><span class="nt-val" id="bgSoftV"></span></div></div>
          <label class="nt-agree" style="margin:0 0 14px"><input type="checkbox" id="bgGlobal"><span>{{ bi('Also remove the same colour inside the photo (gaps between arm and body, etc.)', 'फोटो के अंदर वही रंग भी हटाएँ (हाथ और शरीर के बीच की जगह आदि)') }}</span></label>
        </div>
        <button type="button" class="nt-btn block" id="bgRun"><i data-lucide="wand-sparkles"></i>{{ bi('Remove background', 'बैकग्राउंड हटाएँ') }}</button>
      </div>

      <div class="nt-card">
        <div class="nt-step"><i>4</i>{{ bi('New background and download', 'नया बैकग्राउंड और डाउनलोड') }}</div>
        <div class="nt-label" style="margin-bottom:8px">{{ bi('Background colour', 'बैकग्राउंड का रंग') }}</div>
        <div class="nt-swatches" style="margin-bottom:14px">
          <button type="button" class="nt-sw none" data-bgcolor="none" aria-pressed="true" title="Transparent" aria-label="Transparent"></button>
          <button type="button" class="nt-sw" style="background:#ffffff" data-bgcolor="white" aria-pressed="false" title="White" aria-label="White"></button>
          <button type="button" class="nt-sw" style="background:#bfd9f2" data-bgcolor="sky" aria-pressed="false" title="Light blue" aria-label="Light blue"></button>
          <button type="button" class="nt-sw" style="background:#0a66c2" data-bgcolor="blue" aria-pressed="false" title="Blue" aria-label="Blue"></button>
          <button type="button" class="nt-sw" style="background:#c8102e" data-bgcolor="red" aria-pressed="false" title="Red" aria-label="Red"></button>
          <button type="button" class="nt-sw" style="background:#e5e5ea" data-bgcolor="grey" aria-pressed="false" title="Grey" aria-label="Grey"></button>
          <span class="nt-f" style="margin:0"><input type="color" id="bgCustom" value="#ffe08a" aria-label="Custom colour"></span>
        </div>
        <div class="nt-f"><label for="bgFmt">{{ bi('File type', 'फ़ाइल का प्रकार') }}</label>
          <select id="bgFmt"><option value="auto" data-en="Automatic" data-hi="अपने आप">Automatic</option><option value="png">PNG</option><option value="jpg">JPG</option></select>
          <span class="hint" id="bgFormatNote">{{ bi('Transparent needs PNG. JPG gets a white background.', 'पारदर्शी के लिए PNG चाहिए। JPG में सफ़ेद बैकग्राउंड मिलेगा।') }}</span></div>

        <div class="nt-note warn" style="margin-bottom:6px"><i data-lucide="triangle-alert"></i><span>{{ bi('Use this only on photos you have the right to edit. Do not change photos to deceive or to forge documents. Helper is free and is not responsible for how you use the result.', 'इसे सिर्फ़ उन फोटो पर इस्तेमाल करें जिन्हें बदलने का आपको हक़ है। धोखा देने या नकली दस्तावेज़ बनाने के लिए फोटो न बदलें। Helper मुफ़्त है और नतीजे के इस्तेमाल की ज़िम्मेदारी नहीं लेता।') }}</span></div>
        <label class="nt-agree"><input type="checkbox" id="bgAgree"><span>{{ bi('I understand and agree', 'मैं समझता/समझती हूँ और सहमत हूँ') }}</span></label>
        <button type="button" class="nt-btn green block" id="bgDl" disabled style="margin-top:14px"><i data-lucide="download"></i>{{ bi('Download', 'डाउनलोड') }}</button>
      </div>
    </div>
  </div>
</main>
@include('partials.tool-about')
@endsection

@push('scripts')
<script src="{{ asset('js/tools/bg-remove.js') }}?v={{ filemtime(public_path('js/tools/bg-remove.js')) }}" defer></script>
@endpush

@extends('layouts.site', ['native' => true])

@push('head')
<link rel="stylesheet" href="{{ asset('css/native.css') }}?v={{ filemtime(public_path('css/native.css')) }}">
<style>
  .ps-box { border-radius: 18px; background: #f5f5f7; padding: 14px 14px 2px; margin-bottom: 14px; }
  .ps-box h3 { margin: 0 0 10px; font-size: 16px; display: flex; align-items: center; gap: 8px; }
  .ps-box h3 svg { width: 18px; height: 18px; color: #0071e3; }
  .ps-box .nt-f input, .ps-box .nt-f select { background: #fff; }
  .ps-out { font-size: 13px; color: #6e6e73; margin: -6px 0 12px; font-variant-numeric: tabular-nums; }
  .ps-drops { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  @media (max-width: 640px) { .ps-drops { grid-template-columns: 1fr; } }
  .ps-drops .nt-drop { padding: 22px 14px; min-height: 200px; justify-content: center; }
  .ps-drops .nt-drop.has { border-color: #248a3d; border-style: solid; background: #f3fbf5; }
  .ps-prev { width: 100%; height: 150px; background: center / contain no-repeat; border-radius: 12px; }
  .ps-res { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
  @media (max-width: 900px) { .ps-res { grid-template-columns: 1fr; } }
  .ps-stage { min-height: 180px; padding: 14px; cursor: grab; touch-action: none; }
  .ps-stage:active { cursor: grabbing; }
  .ps-stage canvas { max-height: 320px; width: auto; box-shadow: 0 0 0 1px rgba(60, 60, 67, 0.25); }
  .ps-info { font-size: 13.5px; font-weight: 600; margin: 10px 0 12px; font-variant-numeric: tabular-nums; }
  .ps-info.ok { color: #17702f; } .ps-info.bad { color: #b3261e; }
</style>
@endpush

@section('content')
<main class="nt" id="psApp" data-notr>
  <h1>{{ bi('Photo & Signature Resize to Exact KB and Pixels', 'फोटो और सिग्नेचर को सही KB और पिक्सल में रिसाइज़ करें') }}</h1>
  <p class="nt-sub">{{ bi('Type the size and KB the form asks for, choose your images and download both files.', 'फॉर्म में मांगा गया साइज और KB लिखें, फोटो चुनें और दोनों फाइलें डाउनलोड करें।') }}</p>

  <div class="nt-steps" aria-label="Steps">
    <span data-step="1" aria-current="step">{{ bi('1 Sizes', '1 साइज़') }}</span>
    <span data-step="2">{{ bi('2 Images', '2 इमेज') }}</span>
    <span data-step="3">{{ bi('3 Adjust & download', '3 एडजस्ट और डाउनलोड') }}</span>
  </div>

  {{-- step 1: sizes --}}
  <section class="nt-card" data-pane="1" style="max-width:760px;margin-top:18px">
    <div class="nt-step"><i>1</i>{{ bi('Sizes the form asks for', 'फॉर्म में मांगा गया साइज़') }}</div>
    <div class="nt-2">
      <div class="nt-f"><label for="psFmt">{{ bi('File type', 'फ़ाइल का प्रकार') }}</label>
        <select id="psFmt"><option value="jpeg">JPG</option><option value="webp">WebP</option><option value="png" data-en="PNG (no KB limit)" data-hi="PNG (KB सीमा नहीं)">PNG (no KB limit)</option></select></div>
      <div class="nt-f"><label for="psUnit">{{ bi('Size is given in', 'साइज़ किसमें दिया है') }}</label>
        <select id="psUnit"><option value="px" data-en="Pixels (px)" data-hi="पिक्सल (px)">Pixels (px)</option><option value="cm" data-en="Centimetres (cm)" data-hi="सेंटीमीटर (cm)">Centimetres (cm)</option><option value="mm" data-en="Millimetres (mm)" data-hi="मिलीमीटर (mm)">Millimetres (mm)</option><option value="in" data-en="Inches (in)" data-hi="इंच (in)">Inches (in)</option></select></div>
    </div>
    <div class="nt-f" id="psDpiRow" hidden><label for="psDpi">{{ bi('DPI (dots per inch) — 300 if the form does not say', 'DPI — फॉर्म में न लिखा हो तो 300') }}</label>
      <input type="number" id="psDpi" inputmode="numeric" min="72" max="1200" step="1" value="300"></div>

    @foreach ([['p', 'Photo', 'फोटो', 'user-round', [['exam', 'Exam form photo · 200×230 px · 50 KB', 'परीक्षा फॉर्म फोटो · 200×230 px · 50 KB', 200, 230, 50], ['passport', 'Indian passport · 413×531 px', 'भारतीय पासपोर्ट · 413×531 px', 413, 531, 0], ['visa', 'US passport / visa · 600×600 px · 240 KB', 'US पासपोर्ट / वीज़ा · 600×600 px · 240 KB', 600, 600, 240]]],
               ['s', 'Signature', 'सिग्नेचर', 'pen-line', [['exam', 'Exam signature · 140×60 px · 12 KB', 'परीक्षा सिग्नेचर · 140×60 px · 12 KB', 140, 60, 12], ['app', 'Application form · 256×64 px · 20 KB', 'आवेदन फॉर्म · 256×64 px · 20 KB', 256, 64, 20], ['wide', 'Wide signature · 300×100 px · 30 KB', 'चौड़ा सिग्नेचर · 300×100 px · 30 KB', 300, 100, 30]]]] as [$k, $en, $hi, $icon, $presets])
      <div class="ps-box">
        <h3><i data-lucide="{{ $icon }}"></i>{{ bi($en, $hi) }}</h3>
        <div class="nt-f"><label for="ps{{ $k }}Preset">{{ bi('Common size (optional)', 'आम साइज़ (ज़रूरी नहीं)') }}</label>
          <select id="ps{{ $k }}Preset" data-preset="{{ $k }}">
            <option value="" data-en="Type my own" data-hi="खुद लिखें">Type my own</option>
            @foreach ($presets as [$id, $pen, $phi, $w, $h, $kb])<option value="{{ $w }}|{{ $h }}|{{ $kb }}" data-en="{{ $pen }}" data-hi="{{ $phi }}">{{ $pen }}</option>@endforeach
          </select></div>
        <div class="nt-3 keep">
          <div class="nt-f"><label for="ps{{ $k }}w">{{ bi('Width', 'चौड़ाई') }} <span data-unit></span></label><input type="number" id="ps{{ $k }}w" data-k="{{ $k }}w" inputmode="decimal" min="0" step="any"></div>
          <div class="nt-f"><label for="ps{{ $k }}h">{{ bi('Height', 'ऊँचाई') }} <span data-unit></span></label><input type="number" id="ps{{ $k }}h" data-k="{{ $k }}h" inputmode="decimal" min="0" step="any"></div>
          <div class="nt-f"><label for="ps{{ $k }}kb">{{ bi('Exact KB', 'सही KB') }}</label><input type="number" id="ps{{ $k }}kb" data-k="{{ $k }}kb" inputmode="decimal" min="0" step="any"></div>
        </div>
        <p class="ps-out" id="ps{{ $k }}Out"></p>
      </div>
    @endforeach
    <p class="nt-help" style="margin:0 0 4px">{{ bi('Leave a box empty if you only need one file. KB empty or 0 means no limit.', 'सिर्फ़ एक फ़ाइल चाहिए तो दूसरा खाली छोड़ दें। KB खाली या 0 = कोई सीमा नहीं।') }}</p>
    <div class="nt-dock"><button type="button" class="nt-btn block" id="psTo2">{{ bi('Next: choose images', 'आगे: इमेज चुनें') }}<i data-lucide="arrow-right"></i></button></div>
  </section>

  {{-- step 2: images --}}
  <section class="nt-card" data-pane="2" hidden style="max-width:760px;margin-top:18px">
    <div class="nt-step"><i>2</i>{{ bi('Choose images', 'इमेज चुनें') }}</div>
    <div class="ps-drops">
      @foreach ([['p', 'Photo', 'फोटो'], ['s', 'Signature', 'सिग्नेचर']] as [$k, $en, $hi])
        <div data-group="{{ $k }}">
          <div class="nt-drop" id="ps{{ $k }}Drop" role="button" tabindex="0" aria-label="Choose {{ strtolower($en) }}" data-hi-aria-label="{{ $hi }} चुनें">
            <b>{{ bi($en, $hi) }}</b>
            <div class="ps-prev" id="ps{{ $k }}Prev" hidden></div>
            <small id="ps{{ $k }}Name">{{ bi('Tap to choose, or drop a JPG, PNG or WebP', 'टैप करके चुनें, या JPG, PNG, WebP छोड़ें') }}</small>
            <small id="ps{{ $k }}Need"></small>
          </div>
          <input type="file" id="ps{{ $k }}File" accept="image/*" hidden>
        </div>
      @endforeach
    </div>
    <p class="nt-safe"><i data-lucide="shield-check"></i>{{ bi('Your files stay on this device. Nothing is uploaded.', 'आपकी फ़ाइलें इसी डिवाइस पर रहती हैं। कुछ भी अपलोड नहीं होता।') }}</p>
    <div class="nt-actions nt-dock" style="justify-content:space-between">
      <button type="button" class="nt-btn ghost" data-go="1"><i data-lucide="arrow-left"></i>{{ bi('Back', 'पीछे') }}</button>
      <button type="button" class="nt-btn" id="psTo3" style="flex:1">{{ bi('Next: adjust', 'आगे: एडजस्ट करें') }}<i data-lucide="arrow-right"></i></button>
    </div>
  </section>

  {{-- step 3: adjust + download --}}
  <section data-pane="3" hidden style="margin-top:18px">
    <div class="ps-res">
      @foreach ([['p', 'Photo', 'फोटो'], ['s', 'Signature', 'सिग्नेचर']] as [$k, $en, $hi])
        <div class="nt-card" id="ps{{ $k }}Card">
          <div class="nt-step">{{ bi($en, $hi) }}</div>
          <div class="nt-stage nt-checker ps-stage" id="ps{{ $k }}Stage" title="Drag to move"><canvas id="ps{{ $k }}Cv"></canvas></div>
          <p class="ps-info" id="ps{{ $k }}Info" aria-live="polite"></p>
          <div class="nt-f"><label for="ps{{ $k }}z">{{ bi('Zoom — drag the picture to move it', 'ज़ूम — खिसकाने के लिए तस्वीर को खींचें') }}</label>
            <div class="nt-inline"><input type="range" id="ps{{ $k }}z" min="1" max="4" step="0.01" value="1"><span class="nt-val" id="ps{{ $k }}zV">100%</span></div></div>
          <div class="nt-actions" style="margin-bottom:14px">
            <button type="button" class="nt-btn ghost sm" data-rot="{{ $k }}"><i data-lucide="rotate-cw"></i>{{ bi('Rotate', 'घुमाएँ') }}</button>
            <button type="button" class="nt-btn ghost sm" data-center="{{ $k }}"><i data-lucide="scan"></i>{{ bi('Fit again', 'फिर से फिट') }}</button>
          </div>
          @if ($k === 'p')
            <div class="nt-2">
              <div class="nt-f"><label for="psNm">{{ bi('Name on photo (optional)', 'फोटो पर नाम (ज़रूरी नहीं)') }}</label><input type="text" id="psNm" maxlength="40" autocomplete="name" placeholder="e.g. RAHUL KUMAR" data-hi-placeholder="जैसे RAHUL KUMAR"></div>
              <div class="nt-f"><label for="psDob">{{ bi('Date on photo (optional)', 'फोटो पर तारीख़ (ज़रूरी नहीं)') }}</label><input type="date" id="psDob"></div>
            </div>
          @endif
          <div class="nt-actions">
            <button type="button" class="nt-btn green" data-dl="{{ $k }}" style="flex:1"><i data-lucide="download"></i>{{ bi('Download '.strtolower($en), $hi.' डाउनलोड करें') }}</button>
            <button type="button" class="nt-btn soft" data-share="{{ $k }}" hidden><i data-lucide="share"></i>{{ bi('Share', 'शेयर') }}</button>
          </div>
        </div>
      @endforeach
    </div>
    <div class="nt-note warn" style="margin-top:18px"><i data-lucide="triangle-alert"></i><span>{{ bi('This tool only resizes, crops and compresses your own photo and signature. Do not use someone else\'s signature or put a signature on another document — that is forgery.', 'यह टूल सिर्फ़ आपकी अपनी फोटो और सिग्नेचर का साइज़ बदलता, क्रॉप और कंप्रेस करता है। किसी और का सिग्नेचर इस्तेमाल न करें और न ही किसी दूसरे दस्तावेज़ पर लगाएँ — यह जालसाज़ी है।') }}</span></div>
    <div class="nt-actions nt-dock" style="justify-content:space-between;max-width:760px">
      <button type="button" class="nt-btn ghost" data-go="2"><i data-lucide="arrow-left"></i>{{ bi('Back', 'पीछे') }}</button>
      <button type="button" class="nt-btn green" id="psDlBoth" style="flex:1"><i data-lucide="download"></i>{{ bi('Download both', 'दोनों डाउनलोड करें') }}</button>
    </div>
  </section>
</main>
@include('partials.tool-about')
@endsection

@push('scripts')
<script src="{{ asset('js/tools/img-core.js') }}?v={{ filemtime(public_path('js/tools/img-core.js')) }}" defer></script>
<script src="{{ asset('js/tools/photo-sign.js') }}?v={{ filemtime(public_path('js/tools/photo-sign.js')) }}" defer></script>
@endpush

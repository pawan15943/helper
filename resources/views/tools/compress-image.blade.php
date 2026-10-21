@extends('layouts.site', ['native' => true])

@push('head')
<link rel="stylesheet" href="{{ asset('css/native.css') }}?v={{ filemtime(public_path('css/native.css')) }}">
@endpush

@section('content')
<main class="nt" id="ciApp" data-notr>
  <h1>{{ bi('Compress Image – JPG, PNG, WebP', 'इमेज कंप्रेस करें – JPG, PNG, WebP') }}</h1>
  <p class="nt-sub">{{ bi('Make photos much smaller without visible loss, or bring them under the exact KB a form asks for.', 'फोटो को बिना दिखने वाली क्वालिटी खोए छोटा करें, या फॉर्म में मांगे गए KB से कम करें।') }}</p>

  <div class="nt-steps" aria-label="Steps">
    <span data-step="1" aria-current="step">{{ bi('1 Choose', '1 चुनें') }}</span>
    <span data-step="2">{{ bi('2 Settings', '2 सेटिंग') }}</span>
    <span data-step="3">{{ bi('3 Download', '3 डाउनलोड') }}</span>
  </div>

  <div class="nt-grid">
    <div class="nt-col">
      <div class="nt-card" id="ciDropCard">
        <div class="nt-step"><i>1</i>{{ bi('Add images', 'इमेज डालें') }}</div>
        <div class="nt-drop" id="ciDrop" role="button" tabindex="0" aria-label="Choose images" data-hi-aria-label="इमेज चुनें" data-drop-also="#ciDropCard">
          <span class="big"><i data-lucide="image-down"></i></span>
          <b id="ciDropTitle">{{ bi('Choose images', 'इमेज चुनें') }}</b>
          <small>{{ bi('or drag them here · JPG, PNG, WebP · up to 10 images, 10 MB each', 'या यहाँ खींचकर छोड़ें · JPG, PNG, WebP · 10 इमेज तक, हर एक 10 MB तक') }}</small>
        </div>
        <input type="file" id="ciFile" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple hidden>

        <div id="ciListWrap" hidden style="margin-top:16px">
          <div class="nt-inline" style="justify-content:space-between;flex-wrap:wrap;margin-bottom:10px">
            <div><b>{{ bi('Your images', 'आपकी इमेज') }}</b> <span class="nt-help" id="ciCount" style="margin:0"></span></div>
            <button type="button" class="nt-btn ghost sm" id="ciClear"><i data-lucide="x"></i>{{ bi('Clear all', 'सब हटाएँ') }}</button>
          </div>
          <ul class="nt-files" id="ciList"></ul>
        </div>
        <p class="nt-safe"><i data-lucide="shield-check"></i>{{ bi('Your files stay on this device. Nothing is uploaded.', 'आपकी फ़ाइलें इसी डिवाइस पर रहती हैं। कुछ भी अपलोड नहीं होता।') }}</p>
      </div>

      <div class="nt-card" id="ciDone" hidden>
        <div class="nt-step"><i>3</i>{{ bi('Download', 'डाउनलोड') }}</div>
        <div class="nt-big" id="ciPct"></div>
        <p class="nt-help" id="ciSaved" style="margin:8px 0 14px"></p>
        <div class="nt-actions">
          <button type="button" class="nt-btn green" id="ciDlAll"><i data-lucide="download"></i><span></span></button>
          <button type="button" class="nt-btn soft" id="ciShare" hidden><i data-lucide="share"></i>{{ bi('Share', 'शेयर') }}</button>
        </div>
        <div id="ciCmpWrap" hidden style="margin-top:18px">
          <div class="nt-label" style="margin-bottom:8px">{{ bi('Before and after — drag to compare', 'पहले और बाद — खींचकर तुलना करें') }} <span id="ciCmpName"></span></div>
          <div class="nt-compare" id="ciCmp">
            <img id="ciCmpA" alt="Original" data-hi-alt="मूल">
            <img id="ciCmpB" class="after" alt="Compressed" data-hi-alt="कंप्रेस की हुई">
            <span class="line"></span>
            <span class="tag l">{{ bi('Original', 'मूल') }}</span><span class="tag r">{{ bi('Compressed', 'कंप्रेस') }}</span>
            <input type="range" id="ciCmpR" min="0" max="100" value="50" aria-label="Compare" data-hi-aria-label="तुलना">
          </div>
        </div>
      </div>
    </div>

    <div class="nt-col nt-sticky" id="ciSettings" hidden>
      <div class="nt-card">
        <div class="nt-step"><i>2</i>{{ bi('Settings', 'सेटिंग') }}</div>

        <div class="nt-label" style="margin-bottom:8px">{{ bi('Output type', 'फ़ाइल का प्रकार') }}</div>
        <div class="nt-opts" style="margin-bottom:16px">
          @foreach ([['jpg', 'JPG', 'Best for photos', 'फोटो के लिए सबसे अच्छा'], ['jpeg', 'JPEG', 'Same as JPG, .jpeg name', 'JPG जैसा, नाम .jpeg'], ['png', 'PNG', 'Graphics, transparency', 'ग्राफ़िक्स, पारदर्शिता'], ['webp', 'WebP', 'Smallest, modern', 'सबसे छोटा, नया']] as [$v, $n, $en, $hi])
            <button type="button" class="nt-pick" data-fmt="{{ $v }}" aria-pressed="{{ $v === 'jpg' ? 'true' : 'false' }}"><span><b>{{ $n }}</b><small>{{ bi($en, $hi) }}</small></span></button>
          @endforeach
        </div>

        <div class="nt-label" style="margin-bottom:8px">{{ bi('How to make it smaller', 'कैसे छोटा करें') }}</div>
        <div class="nt-seg full" role="group" style="margin-bottom:14px">
          <button type="button" data-mode="quality" aria-pressed="true">{{ bi('By quality', 'क्वालिटी से') }}</button>
          <button type="button" data-mode="kb" aria-pressed="false">{{ bi('Under a KB size', 'KB साइज़ से कम') }}</button>
        </div>

        <div id="ciQualityBox">
          <div class="nt-list" style="margin-bottom:12px">
            @foreach ([[90, 'Best quality', 'सबसे अच्छी क्वालिटी', 'Looks identical', 'बिल्कुल वैसी ही दिखती है'], [80, 'Balanced', 'संतुलित', 'Recommended', 'सुझाया गया'], [65, 'Smallest', 'सबसे छोटा', 'Strong saving', 'बहुत बचत']] as [$q, $en, $hi, $sen, $shi])
              <button type="button" class="nt-pick" data-q="{{ $q }}" aria-pressed="{{ $q === 80 ? 'true' : 'false' }}"><span class="ic">{{ $q }}</span><span><b>{{ bi($en, $hi) }}</b><small>{{ bi($sen, $shi) }}</small></span></button>
            @endforeach
          </div>
          <div class="nt-f"><label for="ciQ">{{ bi('Quality', 'क्वालिटी') }}</label>
            <div class="nt-inline"><input type="range" id="ciQ" min="30" max="100" step="1" value="80"><span class="nt-val" id="ciQV">80%</span></div></div>
        </div>

        <div id="ciKbBox" hidden>
          <div class="nt-f"><label for="ciKb">{{ bi('Maximum size of each file (KB)', 'हर फ़ाइल का अधिकतम साइज़ (KB)') }}</label>
            <input type="number" id="ciKb" inputmode="decimal" min="5" max="5120" step="any" value="50">
            <span class="hint">{{ bi('Helper lowers the quality first, then the pixel size if needed. PNG cannot be limited — choose JPG or WebP.', 'Helper पहले क्वालिटी घटाता है, ज़रूरत हो तो फिर पिक्सल साइज़। PNG पर KB सीमा नहीं लगती — JPG या WebP चुनें।') }}</span></div>
          <div class="nt-pills" style="margin:-4px 0 14px">
            @foreach ([20, 50, 100, 200, 500] as $kb)<button type="button" data-kb="{{ $kb }}" aria-pressed="{{ $kb === 50 ? 'true' : 'false' }}">{{ $kb }} KB</button>@endforeach
          </div>
        </div>

        <div class="nt-label" style="margin-bottom:8px">{{ bi('Resize (optional) — longest side', 'साइज़ बदलें (ज़रूरी नहीं) — लंबी तरफ़') }}</div>
        <div class="nt-pills" style="margin-bottom:10px">
          @foreach ([0, 3000, 1920, 1280, 800] as $m)<button type="button" data-max="{{ $m }}" aria-pressed="{{ $m === 0 ? 'true' : 'false' }}">{!! $m ? $m.' px' : bi('Original', 'मूल') !!}</button>@endforeach
        </div>
        <div class="nt-f"><label for="ciMax">{{ bi('Or type a limit in px (0 = original)', 'या px में सीमा लिखें (0 = मूल)') }}</label>
          <input type="number" id="ciMax" inputmode="numeric" min="0" max="10000" step="1" value="0"></div>

        <div class="nt-note info" id="ciNote" style="margin-bottom:4px"><i data-lucide="info"></i><span></span></div>

        <div class="nt-dock">
          <button type="button" class="nt-btn block" id="ciRun"><i data-lucide="minimize-2"></i><span></span></button>
        </div>
      </div>
    </div>
  </div>
</main>
@include('partials.tool-about')
@endsection

@push('scripts')
<script src="{{ asset('js/tools/img-core.js') }}?v={{ filemtime(public_path('js/tools/img-core.js')) }}" defer></script>
<script src="{{ asset('js/tools/compress-image.js') }}?v={{ filemtime(public_path('js/tools/compress-image.js')) }}" defer></script>
@endpush

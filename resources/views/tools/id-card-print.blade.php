@extends('layouts.site', ['native' => true])

@push('head')
<link rel="stylesheet" href="{{ asset('css/native.css') }}?v={{ filemtime(public_path('css/native.css')) }}">
<style>
  .ic-sides { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .ic-side { position: relative; min-width: 0; }
  .ic-side .nt-drop { min-height: 170px; padding: 16px 10px; }
  .ic-side .nt-drop b { font-size: 15.5px; }
  .ic-thumb { position: relative; border-radius: 14px; background: #e9e9ee; padding: 10px; display: grid; place-items: center; min-height: 170px; }
  .ic-thumb canvas { display: block; max-width: 100%; max-height: 150px; height: auto; border-radius: 6px; background: #fff; box-shadow: 0 0 0 .5px rgba(60,60,67,.2), 0 4px 14px rgba(0,0,0,.12); }
  .ic-thumb .ic-tag { position: absolute; left: 10px; top: 10px; background: #1d1d1f; color: #fff; font-size: 12px; font-weight: 700; padding: 3px 9px; border-radius: 99px; }
  .ic-side-acts { display: flex; gap: 6px; justify-content: center; margin-top: 8px; flex-wrap: wrap; }
  .ic-same { margin-top: 8px; width: 100%; }
  .ic-stage { position: relative; background: #2c2c2e; border-radius: 18px; overflow: hidden; touch-action: none; user-select: none; -webkit-user-select: none; }
  .ic-stage canvas { display: block; width: 100%; height: auto; }
  .ic-stage svg { position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; pointer-events: none; }
  .ic-stage polygon { fill: rgba(0, 113, 227, .16); stroke: #0a84ff; stroke-width: 2; vector-effect: non-scaling-stroke; }
  .ic-h { position: absolute; width: 34px; height: 34px; margin: -17px 0 0 -17px; border-radius: 50%; background: rgba(255,255,255,.35); border: 3px solid #0a84ff; box-shadow: 0 2px 8px rgba(0,0,0,.35); cursor: grab; touch-action: none; }
  .ic-h:active { cursor: grabbing; background: rgba(10,132,255,.35); }
  .ic-res { position: relative; background: #e9e9ee; border-radius: 18px; padding: clamp(14px, 4vw, 28px); display: grid; place-items: center; min-height: 200px; }
  .ic-res canvas { display: block; max-width: 100%; max-height: 52vh; height: auto; background: #fff; box-shadow: 0 0 0 .5px rgba(60,60,67,.2), 0 10px 28px rgba(0,0,0,.16); }
  .ic-busy { position: absolute; inset: 0; display: grid; place-items: center; background: rgba(0,0,0,.35); color: #fff; font-weight: 600; border-radius: inherit; }
  .ic-tools { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-top: 12px; }
  .ic-tools .sp { flex: 1; }
  .ic-adj { margin-top: 16px; padding-top: 14px; border-top: .5px solid rgba(60,60,67,.18); }
  .ic-adj .nt-opts { grid-template-columns: repeat(auto-fill, minmax(118px, 1fr)); }
  .ic-sheet { background: #e9e9ee; border-radius: 18px; padding: 14px; display: grid; place-items: center; }
  .ic-sheet canvas { width: 100%; max-width: 340px; height: auto; background: #fff; box-shadow: 0 0 0 .5px rgba(60,60,67,.2), 0 8px 24px rgba(0,0,0,.1); }
  .ic-fold { display: flex; align-items: center; justify-content: center; gap: 14px; margin-top: 12px; flex-wrap: wrap; }
  .ic-fold figure { margin: 0; text-align: center; }
  .ic-fold canvas { display: block; width: 120px; height: auto; border-radius: 4px; box-shadow: 0 0 0 .5px rgba(60,60,67,.25), 0 3px 10px rgba(0,0,0,.14); background: #fff; }
  .ic-fold figcaption { font-size: 12.5px; font-weight: 600; color: #6e6e73; margin-top: 5px; }
  .ic-steps { margin: 0; padding-left: 20px; }
  .ic-steps li { margin: 2px 0; }
  html.is-tool[data-theme="dark"] .ic-res, html.is-tool[data-theme="dark"] .ic-sheet, html.is-tool[data-theme="dark"] .ic-thumb { background: #c3c3c1; }
  @media (max-width: 420px) { .ic-sides { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<main class="nt" id="icApp" data-notr>
  <h1>{{ bi('Duplicate ID (for Lamination)', 'डुप्लीकेट आईडी (लेमिनेशन के लिए)') }}</h1>
  <p class="nt-sub">{{ bi('Add the front and back of a card, crop and clean them, and print both sides next to each other like the Aadhaar print. Cut, fold in the middle and laminate.', 'कार्ड का आगे और पीछे का हिस्सा डालें, क्रॉप करें, रंग साफ़ करें और आधार प्रिंट की तरह दोनों तरफ़ एक साथ प्रिंट करें। काटें, बीच से मोड़ें और लेमिनेशन करें।') }}</p>

  <div class="nt-steps" aria-label="Steps">
    <span data-step="1" aria-current="step">{{ bi('1 Front & back', '1 आगे व पीछे') }}</span>
    <span data-step="2">{{ bi('2 Crop & colour', '2 क्रॉप व रंग') }}</span>
    <span data-step="3">{{ bi('3 Print & fold', '3 प्रिंट व मोड़ें') }}</span>
  </div>

  <div class="nt-grid">
    <div class="nt-col">
      <div class="nt-card">
        <div class="nt-step"><i>1</i>{{ bi('Add the front and the back', 'आगे और पीछे की फोटो डालें') }}</div>
        <div class="ic-sides">
          @foreach (['front' => ['Front side', 'आगे का हिस्सा', 'id-card'], 'back' => ['Back side', 'पीछे का हिस्सा', 'flip-horizontal-2']] as $k => [$en, $hi, $icon])
            <div class="ic-side" data-side="{{ $k }}">
              <div class="nt-drop" id="icDrop-{{ $k }}" role="button" tabindex="0" aria-label="Choose {{ strtolower($en) }}" data-hi-aria-label="{{ $hi }} चुनें">
                <span class="big"><i data-lucide="{{ $icon }}"></i></span>
                <b>{{ bi($en, $hi) }}</b>
                <small>{{ bi('Scan or photo · JPG, PNG, WebP', 'स्कैन या फोटो · JPG, PNG, WebP') }}</small>
              </div>
              <div class="ic-thumb" id="icThumb-{{ $k }}" hidden>
                <span class="ic-tag">{{ bi($en, $hi) }}</span>
                <canvas></canvas>
              </div>
              <div class="ic-side-acts" id="icActs-{{ $k }}" hidden>
                <button type="button" class="nt-btn soft sm" data-edit="{{ $k }}"><i data-lucide="crop"></i>{{ bi('Edit', 'एडिट') }}</button>
                <button type="button" class="nt-btn ghost sm" data-change="{{ $k }}"><i data-lucide="replace"></i>{{ bi('Change', 'बदलें') }}</button>
                <button type="button" class="nt-ib" data-remove="{{ $k }}" aria-label="Remove" data-hi-aria-label="हटाएँ"><i data-lucide="trash-2"></i></button>
              </div>
              @if ($k === 'back')
                <button type="button" class="nt-btn ghost sm ic-same" id="icSame" hidden><i data-lucide="copy"></i>{{ bi('Both sides are in the front photo', 'दोनों तरफ़ आगे वाली फोटो में हैं') }}</button>
              @endif
              <input type="file" id="icFile-{{ $k }}" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" hidden>
            </div>
          @endforeach
        </div>
        <p class="nt-help" style="margin:12px 0 0">{{ bi('Tip: a scanner copy works best. For a phone photo, keep the card on a dark table in good light and shoot from straight above.', 'सुझाव: स्कैनर की कॉपी सबसे अच्छी रहती है। मोबाइल फोटो के लिए कार्ड को गहरे रंग की टेबल पर अच्छी रोशनी में रखें और ठीक ऊपर से फोटो लें।') }}</p>
        <p class="nt-safe"><i data-lucide="shield-check"></i>{{ bi('Your photos stay on this device. Nothing is uploaded.', 'आपकी फोटो इसी डिवाइस पर रहती हैं। कुछ भी अपलोड नहीं होता।') }}</p>
      </div>

      <div class="nt-card" id="icEditCard" hidden>
        <div class="nt-step"><i>2</i>{{ bi('Crop & colour', 'क्रॉप व रंग') }}</div>
        <div class="nt-seg full" role="group" aria-label="Side" style="margin-bottom:10px">
          <button type="button" data-tab="front" aria-pressed="true">{{ bi('Front', 'आगे') }}</button>
          <button type="button" data-tab="back" aria-pressed="false">{{ bi('Back', 'पीछे') }}</button>
        </div>
        <div class="nt-seg full" role="group" aria-label="View" style="margin-bottom:12px">
          <button type="button" data-view="crop" aria-pressed="true"><span>{{ bi('Crop corners', 'कोने से क्रॉप') }}</span></button>
          <button type="button" data-view="result" aria-pressed="false"><span>{{ bi('Card result', 'कार्ड रिज़ल्ट') }}</span></button>
        </div>

        <p class="nt-help" id="icEmpty" hidden style="margin:0">{{ bi('Add this side in step 1 first.', 'पहले स्टेप 1 में यह हिस्सा डालें।') }}</p>

        <div id="icCropBox">
          <p class="nt-help" style="margin:0 0 10px">{{ bi('Drag the 4 blue circles exactly onto the 4 corners of the card. It is straightened to the card shape.', '4 नीले गोलों को कार्ड के ठीक 4 कोनों पर खींचें। कार्ड अपने आप सीधा होकर सही आकार में आ जाएगा।') }}</p>
          <div class="ic-stage" id="icStage"><canvas id="icSrc"></canvas><svg id="icSvg" viewBox="0 0 1 1" preserveAspectRatio="none" aria-hidden="true"><polygon id="icPoly"></polygon></svg></div>
        </div>

        <div id="icResBox" hidden>
          <div class="ic-res"><canvas id="icOut"></canvas><div class="ic-busy" id="icBusy" hidden>{{ bi('Working…', 'बन रहा है…') }}</div></div>
        </div>

        <div class="ic-tools" id="icToolRow">
          <button type="button" class="nt-btn soft sm" id="icAuto"><i data-lucide="wand-sparkles"></i>{{ bi('Find card', 'कार्ड ढूँढें') }}</button>
          <button type="button" class="nt-btn ghost sm" id="icFull"><i data-lucide="maximize"></i>{{ bi('Whole photo', 'पूरी फोटो') }}</button>
          <span class="sp"></span>
          <button type="button" class="nt-ib" id="icRotL" aria-label="Rotate left" data-hi-aria-label="बाएँ घुमाएँ"><i data-lucide="rotate-ccw"></i></button>
          <button type="button" class="nt-ib" id="icRotR" aria-label="Rotate right" data-hi-aria-label="दाएँ घुमाएँ"><i data-lucide="rotate-cw"></i></button>
          <button type="button" class="nt-ib" id="icRot180" aria-label="Turn upside down" data-hi-aria-label="उल्टा करें"><i data-lucide="refresh-cw"></i></button>
        </div>

        <div class="ic-adj" id="icAdj">
          <div class="nt-label" style="margin-bottom:8px">{{ bi('Colour look', 'कलर लुक') }}</div>
          <div class="nt-opts" style="margin-bottom:14px">
            @foreach ([['orig', 'Original', 'ओरिजिनल', 'As scanned', 'जैसा स्कैन'], ['auto', 'Auto fix', 'ऑटो फ़िक्स', 'Bright, clear colour', 'चमकदार, साफ़ रंग'], ['gray', 'Grayscale', 'ग्रेस्केल', 'No colour', 'बिना रंग'], ['bw', 'Black & white', 'ब्लैक एंड व्हाइट', 'Like a photocopy', 'फोटोकॉपी जैसा']] as [$v, $en, $hi, $sen, $shi])
              <button type="button" class="nt-pick" data-look="{{ $v }}" aria-pressed="{{ $v === 'orig' ? 'true' : 'false' }}"><span><b>{{ bi($en, $hi) }}</b><small>{{ bi($sen, $shi) }}</small></span></button>
            @endforeach
          </div>
          @foreach ([['bri', 'Brightness', 'चमक', -50, 50], ['con', 'Contrast', 'कंट्रास्ट', -50, 50], ['sat', 'Colour (saturation)', 'रंग (सैचुरेशन)', -100, 100], ['shp', 'Sharpness', 'शार्पनेस', 0, 100]] as [$k, $en, $hi, $min, $max])
            <div class="nt-f" @if ($k === 'sat') id="icSatWrap" @endif><label for="ic-{{ $k }}">{{ bi($en, $hi) }}</label><div class="nt-inline"><input type="range" id="ic-{{ $k }}" data-adj="{{ $k }}" min="{{ $min }}" max="{{ $max }}" step="1" value="0"><span class="nt-val" id="ic-{{ $k }}V">0</span></div></div>
          @endforeach
          <div class="nt-f" id="icThrWrap" hidden><label for="ic-thr">{{ bi('Black & white strength', 'ब्लैक एंड व्हाइट गहराई') }}</label><div class="nt-inline"><input type="range" id="ic-thr" data-adj="thr" min="60" max="200" step="1" value="140"><span class="nt-val" id="ic-thrV">140</span></div></div>
          <div class="ic-tools" style="margin-top:0">
            <button type="button" class="nt-btn ghost sm" id="icReset"><i data-lucide="undo-2"></i>{{ bi('Reset colour', 'रंग रीसेट') }}</button>
            <button type="button" class="nt-btn soft sm" id="icCopyAdj"><i data-lucide="copy"></i><span id="icCopyLbl">{{ bi('Use on back too', 'पीछे पर भी लगाएँ') }}</span></button>
          </div>
        </div>
      </div>
    </div>

    <div class="nt-col nt-sticky" id="icOutCard" hidden>
      <div class="nt-card">
        <div class="nt-step"><i>3</i>{{ bi('Print sheet', 'प्रिंट शीट') }}</div>

        <div class="nt-f"><label for="icSize">{{ bi('Card size', 'कार्ड साइज़') }}</label>
          <select id="icSize">
            <option value="id" data-en="Aadhaar, PAN, ID card — 85.6 × 54 mm" data-hi="आधार, पैन, आईडी कार्ड — 85.6 × 54 mm">Aadhaar, PAN, ID card — 85.6 × 54 mm</option>
            <option value="visit" data-en="Visiting card — 90 × 55 mm" data-hi="विज़िटिंग कार्ड — 90 × 55 mm">Visiting card — 90 × 55 mm</option>
            <option value="big" data-en="Large card — 100 × 63 mm" data-hi="बड़ा कार्ड — 100 × 63 mm">Large card — 100 × 63 mm</option>
            <option value="custom" data-en="My own size…" data-hi="अपना साइज़…">My own size…</option>
          </select></div>
        <div class="nt-2" id="icCustom" hidden>
          <div class="nt-f"><label for="icCW">{{ bi('Long side (mm)', 'लंबी साइड (mm)') }}</label><input type="number" id="icCW" inputmode="decimal" min="40" max="140" step="0.1" value="86"></div>
          <div class="nt-f"><label for="icCH">{{ bi('Short side (mm)', 'छोटी साइड (mm)') }}</label><input type="number" id="icCH" inputmode="decimal" min="25" max="100" step="0.1" value="54"></div>
        </div>

        <div class="nt-label" style="margin-bottom:8px">{{ bi('Card shape', 'कार्ड का आकार') }}</div>
        <div class="nt-seg full" role="group" aria-label="Card shape" style="margin-bottom:14px">
          <button type="button" data-ori="land" aria-pressed="true">{{ bi('Wide (Aadhaar)', 'चौड़ा (आधार)') }}</button>
          <button type="button" data-ori="port" aria-pressed="false">{{ bi('Tall (badge)', 'लंबा (बैज)') }}</button>
        </div>

        <div class="nt-label" style="margin-bottom:8px">{{ bi('White border around the card', 'कार्ड के चारों ओर सफ़ेद किनारा') }}</div>
        <div class="nt-seg full" role="group" aria-label="White border" style="margin-bottom:6px">
          @foreach ([[0, 'None', 'नहीं'], [1.5, '1.5 mm', '1.5 mm'], [2, '2 mm', '2 mm'], [3, '3 mm', '3 mm']] as [$v, $en, $hi])
            <button type="button" data-pad="{{ $v }}" aria-pressed="{{ $v == 2 ? 'true' : 'false' }}">{{ bi($en, $hi) }}</button>
          @endforeach
        </div>
        <p class="nt-help" style="margin:0 0 14px">{{ bi('Leaves a gap between front and back, so after folding the card has a neat white edge, like the Aadhaar print.', 'आगे और पीछे के बीच जगह छोड़ता है, ताकि मोड़ने के बाद कार्ड के चारों ओर साफ़ सफ़ेद किनारा रहे, बिल्कुल आधार प्रिंट की तरह।') }}</p>

        <div class="nt-label" style="margin-bottom:8px">{{ bi('Copies on one A4 sheet', 'एक A4 शीट पर कॉपी') }}</div>
        <div class="nt-seg full" role="group" aria-label="Copies" style="margin-bottom:14px">
          @foreach ([1, 2, 3, 4] as $n)
            <button type="button" data-copies="{{ $n }}" aria-pressed="{{ $n === 1 ? 'true' : 'false' }}">{{ $n }}</button>
          @endforeach
        </div>

        <div class="nt-label" style="margin-bottom:8px">{{ bi('Where on the sheet', 'शीट पर कहाँ') }}</div>
        <div class="nt-seg full" role="group" aria-label="Position" style="margin-bottom:6px">
          <button type="button" data-pos="top" aria-pressed="false">{{ bi('Top', 'ऊपर') }}</button>
          <button type="button" data-pos="mid" aria-pressed="true">{{ bi('Centre', 'बीच में') }}</button>
          <button type="button" data-pos="bot" aria-pressed="false">{{ bi('Bottom', 'नीचे') }}</button>
        </div>
        <p class="nt-help" id="icFitHelp" style="margin:0 0 10px"></p>

        <label class="nt-agree" style="margin-top:0"><input type="checkbox" id="icCut" checked><span>{{ bi('Dashed cutting line and corner marks', 'कटिंग की डैश लाइन और कोने के निशान') }}</span></label>
        <label class="nt-agree"><input type="checkbox" id="icFoldLn" checked><span>{{ bi('Fold line in the middle', 'बीच में मोड़ने की लाइन') }}</span></label>
        <label class="nt-agree"><input type="checkbox" id="icRound"><span>{{ bi('Rounded corners like a PVC card', 'PVC कार्ड जैसे गोल कोने') }}</span></label>

        <div class="ic-sheet" style="margin-top:14px"><canvas id="icSheet"></canvas></div>
        <div class="ic-fold" aria-label="After folding">
          <figure><canvas id="icFoldF"></canvas><figcaption>{{ bi('After fold: front', 'मोड़ने के बाद: आगे') }}</figcaption></figure>
          <figure><canvas id="icFoldB"></canvas><figcaption>{{ bi('Turn over: back', 'पलटें: पीछे') }}</figcaption></figure>
        </div>

        <div class="nt-note info" style="margin-top:14px"><i data-lucide="layers"></i><div>
          <b>{{ bi('Cut, fold and laminate', 'काटें, मोड़ें और लेमिनेशन करें') }}</b>
          <ol class="ic-steps">
            <li>{{ bi('Cut along the outer dashed line (✂). Front and back stay together as one strip.', 'बाहर की डैश लाइन (✂) पर काटें। आगे और पीछे एक पट्टी में साथ रहें।') }}</li>
            <li>{{ bi('Fold on the blue line in the white gap, printed sides outside. Front and back sit exactly back to back with an even white edge.', 'सफ़ेद जगह में नीली लाइन पर मोड़ें, छपी हुई तरफ़ बाहर रहे। आगे और पीछे ठीक पीठ से पीठ मिलेंगे और चारों ओर बराबर सफ़ेद किनारा रहेगा।') }}</li>
            <li>{{ bi('Put it in the middle of a 65 × 95 mm ID pouch, with equal gap on all sides, and laminate.', '65 × 95 mm के आईडी पाउच के बीच में रखें, चारों तरफ़ बराबर जगह छोड़ें, और लेमिनेशन करें।') }}</li>
            <li>{{ bi('Trim the pouch leaving about 2 mm edge around the card.', 'कार्ड के चारों ओर लगभग 2 mm किनारा छोड़कर पाउच काटें।') }}</li>
          </ol></div></div>

        <div class="nt-note warn" style="margin-top:12px"><i data-lucide="shield-alert"></i><div>
          <b>{{ bi('For personal use only', 'केवल निजी उपयोग के लिए') }}</b>
          <ul>
            <li>{{ bi('Print only your own card, or a card whose owner asked you to print it.', 'केवल अपना कार्ड प्रिंट करें, या वह कार्ड जिसके मालिक ने प्रिंट करने को कहा हो।') }}</li>
            <li>{{ bi('Do not change any detail and do not make fake cards. A print is a copy, not an original.', 'कोई भी जानकारी न बदलें और नकली कार्ड न बनाएँ। प्रिंट एक कॉपी है, ओरिजिनल नहीं।') }}</li>
          </ul></div></div>
        <label class="nt-agree"><input type="checkbox" id="icAgree"><span>{{ bi('I agree: I will use this print only for personal, lawful use.', 'मैं सहमत हूँ: मैं इस प्रिंट का उपयोग केवल निजी व वैध काम के लिए करूँगा/करूँगी।') }}</span></label>

        <div class="nt-actions" style="margin-top:14px">
          <button type="button" class="nt-btn" id="icPrint" disabled><i data-lucide="printer"></i>{{ bi('Print', 'प्रिंट') }}</button>
          <button type="button" class="nt-btn green" id="icPdf" disabled><i data-lucide="file-down"></i>{{ bi('Save PDF', 'PDF सेव करें') }}</button>
          <button type="button" class="nt-btn soft" id="icJpg" disabled><i data-lucide="image"></i>{{ bi('Download JPG', 'JPG डाउनलोड') }}</button>
        </div>
        <p class="nt-help" id="icMsg" hidden style="margin:8px 0 0"></p>
        <div class="nt-note info" style="margin-top:14px"><i data-lucide="printer"></i><span>{{ bi('In the print window choose A4, keep Scale at 100% (or “Actual size”) and turn off headers and footers, so the card comes out at its real size.', 'प्रिंट विंडो में A4 चुनें, Scale 100% (या “Actual size”) रखें और हेडर-फ़ुटर बंद करें, ताकि कार्ड असली साइज़ में छपे।') }}</span></div>
      </div>
    </div>
  </div>
</main>
@include('partials.tool-about')
@endsection

@push('scripts')
<script src="{{ asset('js/tools/img-core.js') }}?v={{ filemtime(public_path('js/tools/img-core.js')) }}" defer></script>
<script src="{{ asset('js/tools/id-card.js') }}?v={{ filemtime(public_path('js/tools/id-card.js')) }}" defer></script>
@endpush

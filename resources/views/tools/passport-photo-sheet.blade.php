@extends('layouts.site', ['native' => true])

@push('head')
<link rel="stylesheet" href="{{ asset('css/native.css') }}?v={{ filemtime(public_path('css/native.css')) }}">
<style>
  .ps-person { border-radius: 18px; background: #fff; padding: 14px; box-shadow: 0 0 0 1.5px #1d1d1f inset; }
  .ps-person .hd { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
  .ps-person .no { width: 30px; height: 30px; border-radius: 50%; background: #1d1d1f; color: #fff; display: grid; place-items: center; font-weight: 700; font-size: 15px; flex: none; }
  .ps-person .hd b { flex: 1; font-size: 16px; }
  .ps-person .body { display: flex; gap: 14px; align-items: flex-start; }
  .ps-person .thumb { flex: none; width: 92px; border: 0; padding: 0; background: none; cursor: pointer; }
  .ps-person .thumb canvas { display: block; width: 92px; height: auto; border-radius: 6px; box-shadow: 0 0 0 1px rgba(60,60,67,.25), 0 4px 12px rgba(0,0,0,.1); background: #fff; }
  .ps-person .thumb span { display: block; margin-top: 6px; font-size: 13px; font-weight: 600; color: #0071e3; text-align: center; }
  .ps-person .fields { flex: 1; min-width: 0; }
  .ps-person .fields .nt-f { margin-bottom: 10px; }
  .ps-person .nt-2 { gap: 10px; }
  .ps-copies { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
  .ps-copies button { border: 0; cursor: pointer; font: inherit; font-size: 16px; font-weight: 700; min-width: 48px; min-height: 44px; padding: 0 12px; border-radius: 12px; background: rgba(118,118,128,.12); color: #1d1d1f; }
  .ps-copies button[aria-pressed="true"] { background: #0071e3; color: #fff; }
  .ps-copies input { width: 84px; min-height: 44px; border: 0; border-radius: 12px; background: rgba(118,118,128,.12); font: inherit; font-size: 16px; font-weight: 700; text-align: center; }
  .ps-copies input:focus { outline: 2px solid #0071e3; background: #fff; }
  .ps-copies input.on { background: #0071e3; color: #fff; }
  .ps-copies input::placeholder { color: #6e6e73; font-weight: 600; }
  .ps-add { width: 100%; min-height: 56px; border-radius: 16px; border: 1.5px dashed rgba(0,113,227,.55); background: #f6faff; color: #0071e3; font: inherit; font-size: 16px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; }
  .ps-add svg { width: 20px; height: 20px; }
  .ps-add[disabled] { opacity: .45; cursor: default; }
  .ps-sheet-wrap { background: #e9e9ee; border-radius: 18px; padding: 14px; display: grid; place-items: center; }
  .ps-sheet-wrap canvas { width: 100%; max-width: 360px; height: auto; background: #fff; box-shadow: 0 0 0 .5px rgba(60,60,67,.2), 0 8px 24px rgba(0,0,0,.1); }
  .ps-nav { display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 10px; }
  .ps-nav span { font-size: 14px; font-weight: 600; font-variant-numeric: tabular-nums; }
  .ps-pos-row { display: flex; gap: 14px; align-items: center; }
  .ps-pos { flex: none; display: grid; grid-template-columns: repeat(3, 44px); grid-template-rows: repeat(3, 44px); gap: 4px; padding: 6px; border-radius: 14px; background: rgba(118,118,128,.12); }
  .ps-pos button { border: 0; border-radius: 9px; background: #fff; cursor: pointer; display: grid; place-items: center; padding: 0; box-shadow: 0 0 0 .5px rgba(60,60,67,.2); }
  .ps-pos button i { width: 14px; height: 14px; border-radius: 4px; background: #c7c7cc; }
  .ps-pos button:hover i { background: #8e8e93; }
  .ps-pos button[aria-pressed="true"] { background: #0071e3; box-shadow: none; }
  .ps-pos button[aria-pressed="true"] i { background: #fff; }
  .ps-pos button:focus-visible { outline: 2px solid #0071e3; outline-offset: 2px; }
  .ps-pos-txt { min-width: 0; font-size: 14px; color: #6e6e73; line-height: 1.45; }
  .ps-pos-txt b { display: block; font-size: 17px; color: #1d1d1f; margin-bottom: 2px; }
  html[data-theme="dark"] .ps-pos button { background: #e5e5e3; }
  /* steps you can tap (once a photo is in) */
  .ps-steps { max-width: 640px; scroll-margin-top: 76px; }
  .ps-steps button { flex: 1; border: 0; background: none; font: inherit; cursor: pointer; text-align: center; padding: 9px 6px; border-radius: 9px; font-size: 14px; font-weight: 600; color: #6e6e73; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; min-height: 40px; }
  .ps-steps button[aria-current="step"] { background: #fff; color: #1d1d1f; box-shadow: 0 1px 3px rgba(0,0,0,.14); }
  .ps-steps button.done { color: #248a3d; }
  .ps-steps button:disabled { cursor: default; opacity: .55; }
  .ps-grid { margin-top: 16px; }
  .ps-people { display: flex; flex-direction: column; gap: 12px; margin-top: 14px; }
  .ps-people:empty { display: none; }
  .ps-more { margin-top: 16px; border-radius: 14px; background: #f5f5f7; padding: 0 14px; }
  .ps-more summary { cursor: pointer; display: flex; align-items: center; gap: 8px; min-height: 50px; font-size: 15px; font-weight: 600; color: #0a58b8; list-style: none; }
  .ps-more summary::-webkit-details-marker { display: none; }
  .ps-more summary svg { width: 18px; height: 18px; flex: none; }
  .ps-more summary::after { content: '+'; margin-left: auto; font-size: 22px; font-weight: 400; color: #6e6e73; }
  .ps-more[open] summary::after { content: '−'; }
  .ps-more[open] { padding-bottom: 12px; }
  .ps-outs { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
  .ps-outs .nt-btn { min-height: 56px; font-size: 17px; justify-content: center; }
  .ps-dock { display: flex; gap: 10px; margin-top: 14px; }
  .ps-dock #psFwd { flex: 1; justify-content: center; min-height: 52px; font-size: 16.5px; }
  .ps-dock #psBack { min-height: 52px; }
  .ps-dock #psBack[hidden] { display: none; }
  .ps-prev { padding: 14px; }
  .ps-prev .ps-total { margin: 0 0 10px; }
  @media (max-width: 1000px) {
    /* phone / tablet: Back / Next stay above the bottom tab bar; the preview sits right under the step, kept short */
    .ps-dock { position: sticky; bottom: calc(var(--tabbar-h, 58px) + env(safe-area-inset-bottom, 0px) + 8px); z-index: 20; padding: 8px; margin: 14px -8px 0; border-radius: 18px; background: rgba(255,255,255,.92); -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); box-shadow: 0 6px 24px rgba(0,0,0,.12); }
    #psApp[data-at="2"] #psOut { order: -1; }   /* step 3: the download buttons come first, the preview under them */
    #psApp[data-at="3"] .ps-dock { position: static; margin: 14px 0 0; padding: 0; background: none; box-shadow: none; -webkit-backdrop-filter: none; backdrop-filter: none; }
    #psApp[data-at="1"] #psOut { display: none; }
    .qn-fab { display: none !important; }   /* the Next button sits there; tools are still in the tab bar */
    .ps-sheet-wrap canvas { max-height: 34vh; width: auto; max-width: 100%; }
  }
  .ps-total { display: flex; flex-wrap: wrap; gap: 8px; margin: 12px 0; }
  .ps-dialog { border: 0; border-radius: 24px; padding: 18px; width: min(94vw, 760px); max-height: 92vh; box-shadow: 0 20px 60px rgba(0,0,0,.3); }
  .ps-dialog::backdrop { background: rgba(0,0,0,.5); }
  .ps-dialog .grid { display: grid; grid-template-columns: 1fr; gap: 16px; }
  @media (min-width: 700px) { .ps-dialog .grid { grid-template-columns: 280px 1fr; } }
  .ps-stage { padding: 12px; touch-action: none; cursor: grab; display: grid; place-items: center; border-radius: 16px; }
  .ps-stage:active { cursor: grabbing; }
  .ps-stage canvas { width: min(100%, 250px); height: auto; box-shadow: 0 0 0 1px rgba(60,60,67,.25), 0 8px 24px rgba(0,0,0,.12); background: #fff; }
  .ps-dialog .top { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 12px; }
  .ps-dialog .top b { font-size: 18px; }
  html[data-theme="dark"] .ps-sheet-wrap { background: #c3c3c1; }
  html[data-theme="dark"] .ps-add { background: #d3d3d1; }
</style>
@endpush

@section('content')
<main class="nt" id="psApp" data-notr>
  <h1>{{ bi('Passport Photo Sheet – Any Number of Copies', 'पासपोर्ट फोटो शीट – कितनी भी कॉपी') }}</h1>
  <p class="nt-sub">{{ bi('Add 1 to 8 people, choose how many copies each one needs — 1, 2, 4, 8, 16, 32 or any number — and print them at real passport size on 4×6 photo paper or A4. Name, date of birth, colour, border and crop included.', '1 से 8 लोगों की फोटो डालें, हर एक की कितनी कॉपी चाहिए चुनें — 1, 2, 4, 8, 16, 32 या कोई भी संख्या — और 4×6 फोटो पेपर या A4 पर असली पासपोर्ट साइज़ में प्रिंट करें। नाम, जन्मतिथि, रंग, बॉर्डर और क्रॉप सब शामिल।') }}</p>

  <div class="nt-steps ps-steps" aria-label="Steps">
    <button type="button" data-step="1" data-go="1" aria-current="step">{{ bi('1 Photos', '1 फोटो') }}</button>
    <button type="button" data-step="2" data-go="2" disabled>{{ bi('2 Paper', '2 पेपर') }}</button>
    <button type="button" data-step="3" data-go="3" disabled>{{ bi('3 Download', '3 डाउनलोड') }}</button>
  </div>

  <div class="nt-grid ps-grid">
    <div class="nt-col">
      {{-- step 1: people and copies --}}
      <section class="nt-card" data-pane="1">
        <div class="nt-step"><i>1</i>{{ bi('Photos and how many copies', 'फोटो और कितनी कॉपी') }}</div>
        <div class="nt-drop" id="psDrop" role="button" tabindex="0" aria-label="Choose photos" data-hi-aria-label="फोटो चुनें">
          <span class="big"><i data-lucide="image-plus"></i></span>
          <b>{{ bi('Choose photo(s)', 'फोटो चुनें') }}</b>
          <small>{{ bi('One photo per person · up to 8 people · JPG, PNG, WebP · on a phone you can use the camera', 'हर व्यक्ति की एक फोटो · 8 लोगों तक · JPG, PNG, WebP · मोबाइल पर कैमरा भी चलेगा') }}</small>
        </div>
        <input type="file" id="psFile" accept="image/*" multiple hidden>
        <input type="file" id="psOne" accept="image/*" hidden>
        <div class="ps-people" id="psPeople"></div>
        <button type="button" class="ps-add" id="psAdd" hidden style="margin-top:12px"><i data-lucide="user-plus"></i><span id="psAddLbl">{{ bi('Add another person', 'एक और व्यक्ति जोड़ें') }}</span></button>
        <p class="nt-safe"><i data-lucide="shield-check"></i>{{ bi('Your photos stay on this device. Nothing is uploaded.', 'आपकी फोटो इसी डिवाइस पर रहती हैं। कुछ भी अपलोड नहीं होता।') }}</p>
      </section>

      {{-- step 2: paper, size, position (rarely needed settings folded away) --}}
      <section class="nt-card" data-pane="2" hidden>
        <div class="nt-step"><i>2</i>{{ bi('Paper and position', 'पेपर और जगह') }}</div>
        <div class="nt-label" style="margin-bottom:8px">{{ bi('Print on', 'किस पर प्रिंट') }}</div>
        <div class="nt-seg full" role="group" aria-label="Paper" style="margin-bottom:6px">
          <button type="button" data-paper="4x6" aria-pressed="true">{{ bi('4×6 photo paper', '4×6 फोटो पेपर') }}</button>
          <button type="button" data-paper="a4p" aria-pressed="false">{{ bi('A4 portrait', 'A4 खड़ा') }}</button>
          <button type="button" data-paper="a4l" aria-pressed="false">{{ bi('A4 landscape', 'A4 आड़ा') }}</button>
        </div>
        <p class="nt-help" id="psCap" style="margin:0 0 14px"></p>

        <div class="nt-f"><label for="psSize">{{ bi('Photo size', 'फोटो साइज़') }}</label>
          <select id="psSize">
            <option value="35x45" data-en="Passport (India) — 35 × 45 mm" data-hi="पासपोर्ट (भारत) — 35 × 45 mm">Passport (India) — 35 × 45 mm</option>
            <option value="51x51" data-en="Visa (USA) 2 × 2 inch — 51 × 51 mm" data-hi="वीज़ा (USA) 2 × 2 इंच — 51 × 51 mm">Visa (USA) 2 × 2 inch — 51 × 51 mm</option>
            <option value="35x35" data-en="Square — 35 × 35 mm" data-hi="चौकोर — 35 × 35 mm">Square — 35 × 35 mm</option>
            <option value="30x40" data-en="Small — 30 × 40 mm" data-hi="छोटा — 30 × 40 mm">Small — 30 × 40 mm</option>
            <option value="25x35" data-en="Stamp size — 25 × 35 mm" data-hi="स्टाम्प साइज़ — 25 × 35 mm">Stamp size — 25 × 35 mm</option>
            <option value="20x25" data-en="Mini stamp — 20 × 25 mm" data-hi="मिनी स्टाम्प — 20 × 25 mm">Mini stamp — 20 × 25 mm</option>
          </select></div>

        <div class="nt-label" style="margin-bottom:8px">{{ bi('Where on the paper', 'पेपर पर कहाँ') }}</div>
        <div class="ps-pos-row">
          <div class="ps-pos" role="group" aria-label="Where on the paper" data-hi-aria-label="पेपर पर कहाँ">
            @foreach ([['t', 'Top', 'ऊपर'], ['m', 'Middle', 'बीच'], ['b', 'Bottom', 'नीचे']] as [$v, $ven, $vhi])
              @foreach ([['l', 'left', 'बाएँ'], ['c', 'centre', 'बीच'], ['r', 'right', 'दाएँ']] as [$h, $hen, $hhi])
                <button type="button" data-pos="{{ $v }}{{ $h }}" aria-pressed="{{ $v.$h === 'tl' ? 'true' : 'false' }}"
                  aria-label="{{ $ven }} {{ $hen }}" data-hi-aria-label="{{ $vhi }} {{ $hhi }}" title="{{ $ven }} {{ $hen }}"><i></i></button>
              @endforeach
            @endforeach
          </div>
          <div class="ps-pos-txt">
            <b id="psPosLbl">{{ bi('Top left', 'ऊपर बाएँ') }}</b>
            <span>{{ bi('Tap a box to move all the photos to that side of the paper. Top left saves the most paper.', 'किसी खाने पर टैप करें, सारी फोटो पेपर के उसी तरफ़ चली जाएँगी। ऊपर बाएँ से सबसे ज़्यादा पेपर बचता है।') }}</span>
          </div>
        </div>

        <details class="ps-more">
          <summary><i data-lucide="sliders-horizontal"></i>{{ bi('More options — border, gap, edge, cutting line', 'और विकल्प — बॉर्डर, जगह, किनारा, कटिंग लाइन') }}</summary>
          <div class="nt-label" style="margin-bottom:8px">{{ bi('Border', 'बॉर्डर') }}</div>
          <div class="nt-inline" style="margin-bottom:14px;gap:10px">
            <div class="nt-pills" style="flex:1">
              @foreach ([[0, 'None', 'नहीं'], [3, 'Thin', 'पतला'], [6, 'Medium', 'मध्यम'], [10, 'Thick', 'मोटा']] as [$v, $en, $hi])
                <button type="button" data-bd="{{ $v }}" aria-pressed="{{ $v === 3 ? 'true' : 'false' }}">{{ bi($en, $hi) }}</button>
              @endforeach
            </div>
            <input type="color" id="psBc" value="#222222" aria-label="Border colour" data-hi-aria-label="बॉर्डर का रंग" style="width:52px;height:44px;border:0;border-radius:12px;background:rgba(118,118,128,.1);padding:3px">
          </div>
          <div class="nt-f"><label for="psGap">{{ bi('Gap between photos (mm)', 'फोटो के बीच जगह (mm)') }}</label>
            <div class="nt-inline"><input type="range" id="psGap" min="0" max="5" step="0.5" value="1.5"><span class="nt-val" id="psGapV">1.5</span></div></div>
          <div class="nt-f"><label for="psEdge">{{ bi('Distance from the paper edge (mm)', 'पेपर के किनारे से दूरी (mm)') }}</label>
            <div class="nt-inline"><input type="range" id="psEdge" min="0" max="15" step="0.5" value="3"><span class="nt-val" id="psEdgeV">3</span></div>
            <span class="hint">{{ bi('Raise it if your printer cuts off the photos at the edge.', 'अगर प्रिंटर किनारे पर फोटो काट देता है तो इसे बढ़ाएँ।') }}</span></div>
          <label class="nt-agree" style="margin-top:0"><input type="checkbox" id="psRow" checked><span>{{ bi('Start each person on a new row (easy to cut)', 'हर व्यक्ति नई लाइन से (काटना आसान)') }}</span></label>
          <label class="nt-agree"><input type="checkbox" id="psCut" checked><span>{{ bi('Thin cutting line around each photo', 'हर फोटो के चारों ओर पतली कटिंग लाइन') }}</span></label>
        </details>
      </section>

      {{-- step 3: download --}}
      <section class="nt-card" data-pane="3" hidden>
        <div class="nt-step"><i>3</i>{{ bi('Print or download', 'प्रिंट या डाउनलोड') }}</div>
        <div class="ps-outs">
          <button type="button" class="nt-btn" data-out="print" disabled><i data-lucide="printer"></i>{{ bi('Print', 'प्रिंट') }}</button>
          <button type="button" class="nt-btn green" data-out="pdf" disabled><i data-lucide="file-down"></i>PDF</button>
          <button type="button" class="nt-btn soft" data-out="jpg" disabled><i data-lucide="image"></i>JPG</button>
          <button type="button" class="nt-btn soft" data-out="png" disabled><i data-lucide="image"></i>PNG</button>
        </div>
        <p class="nt-help" id="psMsg" hidden style="margin:10px 0 0"></p>
        <div class="nt-note info" style="margin-top:14px"><i data-lucide="printer"></i><span>{{ bi('Print at 100% (Actual size), with “Fit to page” off, on the same paper you chose. Then the photos come out at exactly the passport size.', 'उसी पेपर पर 100% (Actual size) पर, “Fit to page” बंद करके प्रिंट करें। तब फोटो बिल्कुल पासपोर्ट साइज़ में छपेंगी।') }}</span></div>

        <details class="ps-more">
          <summary><i data-lucide="user-round"></i>{{ bi('Single photo for online forms (JPG / PNG, KB limit)', 'ऑनलाइन फ़ॉर्म के लिए एक फोटो (JPG / PNG, KB सीमा)') }}</summary>
          <div class="nt-2">
            <div class="nt-f"><label for="psWho">{{ bi('Person', 'व्यक्ति') }}</label><select id="psWho"></select></div>
            <div class="nt-f"><label for="psKb">{{ bi('Max size (KB, optional)', 'अधिकतम साइज़ (KB, ज़रूरी नहीं)') }}</label><input type="number" id="psKb" inputmode="numeric" min="5" max="2000" placeholder="50"></div>
          </div>
          <div class="nt-actions">
            <button type="button" class="nt-btn ghost" data-single="jpg" disabled><i data-lucide="download"></i>JPG</button>
            <button type="button" class="nt-btn ghost" data-single="png" disabled><i data-lucide="download"></i>PNG</button>
          </div>
        </details>
      </section>

      {{-- back / next, always at the bottom of the screen on a phone --}}
      <div class="ps-dock" id="psDock" hidden>
        <button type="button" class="nt-btn ghost" id="psBack"><i data-lucide="arrow-left"></i>{{ bi('Back', 'पीछे') }}</button>
        <button type="button" class="nt-btn" id="psFwd"><span id="psFwdLbl"></span><i data-lucide="arrow-right"></i></button>
      </div>
    </div>

    {{-- live preview, beside the steps on a computer, above the buttons on a phone --}}
    <div class="nt-col nt-sticky" id="psOut" hidden>
      <div class="nt-card ps-prev">
        <div class="ps-total" id="psTotal"></div>
        <div class="ps-sheet-wrap"><canvas id="psSheet"></canvas></div>
        <div class="ps-nav" id="psNav" hidden>
          <button type="button" class="nt-ib" id="psPrev" aria-label="Previous sheet" data-hi-aria-label="पिछली शीट"><i data-lucide="chevron-left"></i></button>
          <span id="psNavLbl"></span>
          <button type="button" class="nt-ib" id="psNext" aria-label="Next sheet" data-hi-aria-label="अगली शीट"><i data-lucide="chevron-right"></i></button>
        </div>
      </div>
    </div>
  </div>


  {{-- photo editor (opens for one person) --}}
  <dialog class="ps-dialog" id="psEd" aria-labelledby="psEdT">
    <div class="top"><b id="psEdT">{{ bi('Crop & edit', 'क्रॉप और एडिट') }}</b><button type="button" class="nt-ib" id="psEdX" aria-label="Close" data-hi-aria-label="बंद करें"><i data-lucide="x"></i></button></div>
    <div class="grid">
      <div>
        <div class="nt-stage nt-checker ps-stage" id="psStage"><canvas id="psCv"></canvas></div>
        <p class="nt-help" style="margin:8px 0 0;text-align:center">{{ bi('Drag to move · pinch or slider to zoom', 'खिसकाने को खींचें · ज़ूम के लिए पिंच या स्लाइडर') }}</p>
      </div>
      <div>
        <div class="nt-seg full" role="group" style="margin-bottom:14px">
          <button type="button" data-etab="pos" aria-pressed="true">{{ bi('Position', 'जगह') }}</button>
          <button type="button" data-etab="light" aria-pressed="false">{{ bi('Light & colour', 'रोशनी और रंग') }}</button>
        </div>
        <div data-epane="pos">
          <div class="nt-f"><label for="psZ">{{ bi('Zoom', 'ज़ूम') }}</label>
            <div class="nt-inline">
              <button type="button" class="nt-ib" data-zoom="-0.1" aria-label="Zoom out" data-hi-aria-label="ज़ूम घटाएँ"><i data-lucide="minus"></i></button>
              <input type="range" id="psZ" min="1" max="4" step="0.01" value="1">
              <button type="button" class="nt-ib" data-zoom="0.1" aria-label="Zoom in" data-hi-aria-label="ज़ूम बढ़ाएँ"><i data-lucide="plus"></i></button>
              <span class="nt-val" id="psZV">100%</span>
            </div></div>
          <div class="nt-actions" style="margin-bottom:14px">
            <button type="button" class="nt-btn ghost sm" data-rot="270"><i data-lucide="rotate-ccw"></i>{{ bi('Left', 'बाएँ') }}</button>
            <button type="button" class="nt-btn ghost sm" data-rot="90"><i data-lucide="rotate-cw"></i>{{ bi('Right', 'दाएँ') }}</button>
            <button type="button" class="nt-btn ghost sm" id="psFlip"><i data-lucide="flip-horizontal-2"></i>{{ bi('Flip', 'पलटें') }}</button>
          </div>
          <div class="nt-f"><label for="psAng">{{ bi('Fine rotate', 'बारीक घुमाव') }}</label>
            <div class="nt-inline"><input type="range" id="psAng" min="-30" max="30" step="0.5" value="0"><span class="nt-val" id="psAngV">0°</span></div></div>
        </div>
        <div data-epane="light" hidden>
          @foreach ([['bri', 'Brightness', 'ब्राइटनेस', 50, 150], ['con', 'Contrast', 'कंट्रास्ट', 50, 150], ['sat', 'Colour', 'रंग', 0, 200]] as [$id, $en, $hi, $min, $max])
            <div class="nt-f"><label for="ps_{{ $id }}">{{ bi($en, $hi) }}</label>
              <div class="nt-inline"><input type="range" id="ps_{{ $id }}" data-adj="{{ $id }}" min="{{ $min }}" max="{{ $max }}" step="1" value="100"><span class="nt-val" id="ps_{{ $id }}V">100%</span></div></div>
          @endforeach
        </div>
        <div class="nt-actions" style="margin-top:6px">
          <button type="button" class="nt-btn ghost sm" id="psEdReset"><i data-lucide="undo-2"></i>{{ bi('Reset', 'पहले जैसा') }}</button>
          <span style="flex:1"></span>
          <button type="button" class="nt-btn" id="psEdDone"><i data-lucide="check"></i>{{ bi('Done', 'हो गया') }}</button>
        </div>
      </div>
    </div>
  </dialog>
</main>
@include('partials.tool-about')
@endsection

@push('scripts')
<script src="{{ asset('js/tools/img-core.js') }}?v={{ filemtime(public_path('js/tools/img-core.js')) }}" defer></script>
<script src="{{ asset('js/tools/passport-sheet.js') }}?v={{ filemtime(public_path('js/tools/passport-sheet.js')) }}" defer></script>
@endpush

@extends('layouts.site', ['native' => true])

@push('head')
<link rel="stylesheet" href="{{ asset('css/native.css') }}?v={{ filemtime(public_path('css/native.css')) }}">
<style>
  .pp-mode { margin-top: 18px; }
  .pp-new { display: inline-block; margin-left: 6px; padding: 1px 7px; border-radius: 999px; background: #ff9500; color: #fff; font-size: 11px; font-weight: 700; vertical-align: 1px; }
  .pp-stage { padding: 14px; touch-action: none; cursor: grab; min-height: 0; }
  .pp-stage:active { cursor: grabbing; }
  .pp-stage canvas { width: min(100%, 300px); height: auto; aspect-ratio: 413 / 531; box-shadow: 0 0 0 1px rgba(60, 60, 67, 0.25), 0 8px 24px rgba(0, 0, 0, 0.12); background: #fff; }
  .pp-sheet { width: 100%; height: auto; display: block; border-radius: 6px; box-shadow: 0 0 0 1px rgba(60, 60, 67, 0.2), 0 8px 24px rgba(0, 0, 0, 0.08); background: #fff; }
  .pp-row { display: flex; justify-content: space-between; gap: 12px; padding: 9px 0; border-bottom: 0.5px solid rgba(60, 60, 67, 0.14); font-size: 15px; }
  .pp-row span:first-child { color: #6e6e73; }
  .pp-row span:last-child { font-weight: 600; text-align: right; }
  /* two cards side by side only when each gets 280 px; minmax(0, …) so a long file name cannot stretch a column */
  .pp-people { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr)); gap: 12px; }
  .pp-person { min-width: 0; border-radius: 18px; background: #f5f5f7; padding: 12px; box-shadow: 0 0 0 1.5px transparent inset; }
  .pp-person.has { box-shadow: 0 0 0 1.5px #1d1d1f inset; background: #fff; }
  .pp-person .hd { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
  .pp-person .no { width: 28px; height: 28px; border-radius: 50%; background: #1d1d1f; color: #fff; display: grid; place-items: center; font-weight: 700; font-size: 14px; flex: none; }
  .pp-person .hd b { display: block; font-size: 15px; } .pp-person .hd small { color: #6e6e73; font-size: 12.5px; }
  .pp-person .nt-drop { padding: 16px 10px; gap: 4px; border-radius: 16px; }
  .pp-person .nt-drop b { font-size: 15px; }
  .pp-person .ph { display: flex; gap: 10px; align-items: flex-start; margin-bottom: 10px; }
  .pp-person .ph > div { flex: 1; min-width: 0; }
  .pp-person .ph .nt-actions { flex-wrap: wrap; gap: 6px; }
  .pp-person .ph canvas { width: 46px; height: 58px; border-radius: 6px; box-shadow: 0 0 0 1px rgba(60, 60, 67, 0.2); flex: none; }
  .pp-person .ph .fn { font-size: 13px; color: #6e6e73; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .pp-person .nt-f input { background: #fff; }
  .pp-person.has .nt-f input { background: #f2f2f7; }   /* card is white once a photo is added */
  /* dark mode (page is inverted once — see app.css): same greys as the other blocks */
  html[data-theme="dark"] .pp-person { background: #d3d3d1; }
  html[data-theme="dark"] .pp-person.has { background: #d3d3d1; box-shadow: 0 0 0 1.5px #5e5e59 inset; }
  html[data-theme="dark"] .pp-person .nt-f input, html[data-theme="dark"] .pp-person.has .nt-f input { background: #c3c3c1; }
  .pp-dialog { border: 0; border-radius: 24px; padding: 20px; width: min(92vw, 420px); box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); }
  .pp-dialog::backdrop { background: rgba(0, 0, 0, 0.45); }
  .pp-dialog .pp-stage canvas { width: 200px; }
  .pp-sheet.port { max-width: 420px; margin: 0 auto; }
  .pp-guide ol { margin: 6px 0 0; padding-left: 20px; line-height: 1.6; }
</style>
@endpush

@section('content')
<main class="nt" id="ppApp" data-notr>
  <h1>{{ bi('Passport Size Photo Maker – Name, DOB & A4 Print', 'पासपोर्ट साइज फोटो मेकर – नाम, जन्म तिथि और A4 प्रिंट') }}</h1>
  <p class="nt-sub">{{ bi('Crop, add name and date of birth, then print 8, 16 or 32 photos on A4.', 'क्रॉप करें, नाम और जन्म तिथि जोड़ें, फिर A4 पर 8, 16 या 32 फोटो प्रिंट करें।') }}</p>

  <div class="nt-seg full pp-mode" role="group" aria-label="Mode" data-hi-aria-label="मोड" style="max-width:640px">
    <button type="button" data-mode="single" aria-pressed="true">{{ bi('1 person · 8/16/32 photos', '1 व्यक्ति · 8/16/32 फोटो') }}</button>
    <button type="button" data-mode="multi" aria-pressed="false">{{ bi('2 or 4 people on one A4', '2 या 4 लोग एक A4 पर') }}<span class="pp-new">{{ bi('NEW', 'नया') }}</span></button>
  </div>

  {{-- ================= single person ================= --}}
  <div id="ppSingle">
    <div class="nt-steps" aria-label="Steps" style="max-width:none">
      @foreach ([['Photo', 'फोटो'], ['Crop & edit', 'क्रॉप और एडिट'], ['Name & DOB', 'नाम और जन्मतिथि'], ['Confirm', 'पुष्टि'], ['Sheet', 'शीट']] as $i => [$en, $hi])
        <span data-step="{{ $i + 1 }}" role="button" tabindex="-1">{{ bi(($i + 1).' '.$en, ($i + 1).' '.$hi) }}</span>
      @endforeach
    </div>

    {{-- step 1 --}}
    <section class="nt-card" data-pane="1" style="max-width:760px;margin-top:18px">
      <div class="nt-step"><i>1</i>{{ bi('Choose your photo', 'अपनी फोटो चुनें') }}</div>
      <div class="nt-drop" id="ppDrop" role="button" tabindex="0" aria-label="Choose a photo" data-hi-aria-label="फोटो चुनें">
        <span class="big"><i data-lucide="image-plus"></i></span>
        <b>{{ bi('Choose a photo', 'फोटो चुनें') }}</b>
        <small>{{ bi('Tap here or drop a JPG, PNG or WebP file', 'यहाँ टैप करें या JPG, PNG, WebP फ़ाइल छोड़ें') }}</small>
      </div>
      <input type="file" id="ppFile" accept="image/*" hidden>
      <input type="file" id="ppCam" accept="image/*" capture="user" hidden>
      <div class="nt-actions" style="margin-top:12px">
        <button type="button" class="nt-btn soft" id="ppCamBtn"><i data-lucide="camera"></i>{{ bi('Take a photo with the camera', 'कैमरे से फोटो लें') }}</button>
        <button type="button" class="nt-btn ghost" id="ppContinue" hidden><i data-lucide="arrow-right"></i><span></span></button>
      </div>
      <p class="nt-help" style="margin:14px 0 0">{{ bi('Use a clear photo with the face straight to the camera and a plain light background. You will crop and adjust it in the next step.', 'साफ़ फोटो लें जिसमें चेहरा सीधा कैमरे की ओर हो और बैकग्राउंड सादा व हल्का हो। अगले कदम में आप इसे क्रॉप और एडजस्ट करेंगे।') }}</p>
      <p class="nt-safe"><i data-lucide="shield-check"></i>{{ bi('Your photo stays on this device. Nothing is uploaded.', 'आपकी फोटो इसी डिवाइस पर रहती है। कुछ भी अपलोड नहीं होता।') }}</p>
    </section>

    {{-- step 2 --}}
    <section data-pane="2" hidden>
      <div class="nt-grid rev">
        <div class="nt-col nt-sticky">
          <div class="nt-card">
            <div class="nt-label" style="margin-bottom:8px">{{ bi('Preview · drag to move, pinch or slider to zoom', 'प्रीव्यू · खिसकाने को खींचें, ज़ूम के लिए पिंच या स्लाइडर') }}</div>
            <div class="nt-stage nt-checker pp-stage" id="ppStage"><canvas id="ppEdit" width="413" height="531"></canvas></div>
            <p class="nt-help" style="margin:10px 0 0;text-align:center">413 × 531 px · 35 × 45 mm · 300 dpi</p>
          </div>
        </div>
        <div class="nt-col">
          <div class="nt-card">
            <div class="nt-step"><i>2</i>{{ bi('Crop & edit', 'क्रॉप और एडिट') }}</div>
            <div class="nt-seg full" role="group" style="margin-bottom:16px">
              <button type="button" data-tab="pos" aria-pressed="true">{{ bi('Position', 'जगह') }}</button>
              <button type="button" data-tab="light" aria-pressed="false">{{ bi('Light & colour', 'रोशनी और रंग') }}</button>
              <button type="button" data-tab="border" aria-pressed="false">{{ bi('Border', 'बॉर्डर') }}</button>
            </div>
            <div data-tabpane="pos">
              <div class="nt-f"><label for="ppZ">{{ bi('Zoom', 'ज़ूम') }}</label>
                <div class="nt-inline">
                  <button type="button" class="nt-ib" data-zoom="-0.1" aria-label="Zoom out" data-hi-aria-label="ज़ूम घटाएँ"><i data-lucide="minus"></i></button>
                  <input type="range" id="ppZ" min="1" max="4" step="0.01" value="1">
                  <button type="button" class="nt-ib" data-zoom="0.1" aria-label="Zoom in" data-hi-aria-label="ज़ूम बढ़ाएँ"><i data-lucide="plus"></i></button>
                  <span class="nt-val" id="ppZV">100%</span>
                </div></div>
              <div class="nt-label" style="margin-bottom:8px">{{ bi('Rotate', 'घुमाएँ') }}</div>
              <div class="nt-actions" style="margin-bottom:14px">
                <button type="button" class="nt-btn ghost sm" data-rot="270"><i data-lucide="rotate-ccw"></i>{{ bi('Left', 'बाएँ') }}</button>
                <button type="button" class="nt-btn ghost sm" data-rot="90"><i data-lucide="rotate-cw"></i>{{ bi('Right', 'दाएँ') }}</button>
                <button type="button" class="nt-btn ghost sm" id="ppFlip"><i data-lucide="flip-horizontal-2"></i>{{ bi('Flip', 'पलटें') }}</button>
              </div>
              <div class="nt-f"><label for="ppAng">{{ bi('Fine rotate', 'बारीक घुमाव') }}</label>
                <div class="nt-inline"><input type="range" id="ppAng" min="-30" max="30" step="0.5" value="0"><span class="nt-val" id="ppAngV">0°</span></div></div>
            </div>
            <div data-tabpane="light" hidden>
              @foreach ([['bri', 'Brightness', 'ब्राइटनेस', 50, 150], ['con', 'Contrast', 'कंट्रास्ट', 50, 150], ['sat', 'Colour', 'रंग', 0, 200]] as [$id, $en, $hi, $min, $max])
                <div class="nt-f"><label for="pp_{{ $id }}">{{ bi($en, $hi) }}</label>
                  <div class="nt-inline"><input type="range" id="pp_{{ $id }}" data-adj="{{ $id }}" min="{{ $min }}" max="{{ $max }}" step="1" value="100"><span class="nt-val" id="pp_{{ $id }}V">100%</span></div></div>
              @endforeach
            </div>
            <div data-tabpane="border" hidden>
              <div class="nt-label" style="margin-bottom:8px">{{ bi('Border', 'बॉर्डर') }}</div>
              <div class="nt-pills" style="margin-bottom:14px">
                @foreach ([[0, 'None', 'कोई नहीं'], [3, 'Thin', 'पतला'], [6, 'Medium', 'मध्यम'], [10, 'Thick', 'मोटा']] as [$v, $en, $hi])
                  <button type="button" data-bd="{{ $v }}" aria-pressed="{{ $v === 3 ? 'true' : 'false' }}">{{ bi($en, $hi) }}</button>
                @endforeach
              </div>
              <div class="nt-f"><label for="ppBc">{{ bi('Border colour', 'बॉर्डर का रंग') }}</label><input type="color" id="ppBc" value="#222222"></div>
            </div>
            <div class="nt-actions" style="margin-top:6px"><button type="button" class="nt-btn ghost sm" id="ppReset"><i data-lucide="undo-2"></i>{{ bi('Reset all', 'सब पहले जैसा') }}</button></div>
            <div class="nt-actions nt-dock" style="justify-content:space-between">
              <button type="button" class="nt-btn ghost" data-go="1"><i data-lucide="arrow-left"></i>{{ bi('Back', 'पीछे') }}</button>
              <button type="button" class="nt-btn" data-go="3" style="flex:1">{{ bi('Next: name & date', 'आगे: नाम और तारीख़') }}<i data-lucide="arrow-right"></i></button>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- step 3 --}}
    <section data-pane="3" hidden>
      <div class="nt-grid rev">
        <div class="nt-col nt-sticky"><div class="nt-card"><div class="nt-label" style="margin-bottom:8px">{{ bi('Your photo', 'आपकी फोटो') }}</div><div class="nt-stage nt-checker pp-stage" style="cursor:default"><canvas id="ppName" width="413" height="531"></canvas></div></div></div>
        <div class="nt-col"><div class="nt-card">
          <div class="nt-step"><i>3</i>{{ bi('Name & date of birth (optional)', 'नाम और जन्मतिथि (ज़रूरी नहीं)') }}</div>
          <p class="nt-help">{{ bi('If you add them, they print under the photo. Leave empty or tap Skip to continue without.', 'जोड़ने पर ये फोटो के नीचे छपेंगे। खाली छोड़ें या "छोड़ें" दबाकर आगे बढ़ें।') }}</p>
          <div class="nt-f"><label for="ppNm">{{ bi('Full name', 'पूरा नाम') }}</label><input type="text" id="ppNm" maxlength="40" autocomplete="name" placeholder="e.g. RAHUL KUMAR" data-hi-placeholder="जैसे RAHUL KUMAR"></div>
          <div class="nt-f"><label for="ppDob">{{ bi('Date of birth', 'जन्मतिथि') }}</label><input type="date" id="ppDob"></div>
          <div class="nt-actions nt-dock">
            <button type="button" class="nt-btn ghost" data-go="2"><i data-lucide="arrow-left"></i>{{ bi('Back', 'पीछे') }}</button>
            <button type="button" class="nt-btn ghost" id="ppSkip">{{ bi('Skip', 'छोड़ें') }}</button>
            <button type="button" class="nt-btn" data-go="4" style="flex:1">{{ bi('Make photo', 'फोटो बनाएँ') }}<i data-lucide="arrow-right"></i></button>
          </div>
        </div></div>
      </div>
    </section>

    {{-- step 4 --}}
    <section data-pane="4" hidden>
      <div class="nt-grid rev">
        <div class="nt-col nt-sticky"><div class="nt-card"><div class="nt-label" style="margin-bottom:8px">{{ bi('Final photo', 'अंतिम फोटो') }}</div><div class="nt-stage nt-checker pp-stage" style="cursor:default"><canvas id="ppFinal" width="413" height="531"></canvas></div></div></div>
        <div class="nt-col"><div class="nt-card">
          <div class="nt-step"><i>4</i>{{ bi('Check before you continue', 'आगे बढ़ने से पहले जाँचें') }}</div>
          <div id="ppSummary" style="margin-bottom:14px"></div>
          <div class="nt-note warn"><i data-lucide="triangle-alert"></i><span>{{ bi('Check the photo rules of the portal you are applying on (size, background, glasses, date). Helper makes a 35 × 45 mm photo; it does not check the rules for you.', 'जिस पोर्टल पर आवेदन कर रहे हैं उसके फोटो नियम (साइज़, बैकग्राउंड, चश्मा, तारीख़) ज़रूर देखें। Helper 35 × 45 mm फोटो बनाता है; नियमों की जाँच नहीं करता।') }}</span></div>
          <label class="nt-agree"><input type="checkbox" id="ppOk"><span>{{ bi('I have checked the photo, name and date of birth. They are correct.', 'मैंने फोटो, नाम और जन्मतिथि जाँच ली है। वे सही हैं।') }}</span></label>
          <div class="nt-actions" style="margin-top:12px"><button type="button" class="nt-btn ghost sm" data-go="2"><i data-lucide="pencil"></i>{{ bi('Edit photo again', 'फोटो फिर से एडिट करें') }}</button></div>
          <div class="nt-actions nt-dock">
            <button type="button" class="nt-btn ghost" data-go="3"><i data-lucide="arrow-left"></i>{{ bi('Back', 'पीछे') }}</button>
            <button type="button" class="nt-btn" id="ppConfirm" style="flex:1">{{ bi('Confirm & continue', 'पुष्टि करें और आगे बढ़ें') }}<i data-lucide="arrow-right"></i></button>
          </div>
        </div></div>
      </div>
    </section>

    {{-- step 5 --}}
    <section data-pane="5" hidden>
      <div class="nt-grid">
        <div class="nt-col">
          <div class="nt-card">
            <div class="nt-label" style="margin-bottom:8px">{{ bi('A4 preview', 'A4 प्रीव्यू') }}</div>
            <canvas class="pp-sheet" id="ppSheet" width="702" height="496"></canvas>
            <p class="nt-help" id="ppSheetInfo" style="margin:10px 0 0"></p>
          </div>
        </div>
        <div class="nt-col nt-sticky">
          <div class="nt-card">
            <div class="nt-step"><i>5</i>{{ bi('Arrange & print', 'लगाएँ और प्रिंट करें') }}</div>
            <div class="nt-label" style="margin-bottom:8px">{{ bi('Page direction', 'पेज की दिशा') }}</div>
            <div class="nt-seg full" role="group" style="margin-bottom:14px">
              <button type="button" data-orient="land" aria-pressed="true">{{ bi('Landscape', 'लेटा (Landscape)') }}</button>
              <button type="button" data-orient="port" aria-pressed="false">{{ bi('Portrait', 'खड़ा (Portrait)') }}</button>
            </div>
            <div class="nt-label" style="margin-bottom:8px">{{ bi('How many photos?', 'कितनी फोटो?') }}</div>
            <div class="nt-list" style="margin-bottom:14px">
              @foreach ([['land', 8, 'top-left corner', 'ऊपर बायाँ कोना'], ['land', 16, 'top half', 'ऊपर का आधा'], ['land', 32, 'full page', 'पूरा पेज'], ['port', 8, 'top half of the page (4 × 2)', 'पेज का ऊपरी आधा हिस्सा (4 × 2)'], ['port', 16, '4 × 4 from the top', 'ऊपर से 4 × 4']] as [$o, $n, $en, $hi])
                <button type="button" class="nt-pick" data-for="{{ $o }}" data-count="{{ $n }}" aria-pressed="{{ $n === 8 ? 'true' : 'false' }}" @if ($o === 'port') hidden @endif><span class="ic">{{ $n }}</span><span><b>{{ bi($n.' photos', $n.' फोटो') }}</b><small>{{ bi($en, $hi) }}</small></span></button>
              @endforeach
            </div>
            <div class="nt-label" style="margin-bottom:8px">{{ bi('Position on page', 'पेज पर जगह') }}</div>
            <div class="nt-seg full" role="group" style="margin-bottom:14px">
              <button type="button" data-align="tl" aria-pressed="true">{{ bi('Top-left', 'ऊपर बाएँ') }}</button>
              <button type="button" data-align="centre" aria-pressed="false">{{ bi('Centre', 'बीच में') }}</button>
            </div>
            <div class="nt-f"><label for="ppGap">{{ bi('Gap between photos', 'फोटो के बीच जगह') }}</label>
              <div class="nt-inline"><input type="range" id="ppGap" min="0" max="6" step="0.1" value="1.4"><span class="nt-val" id="ppGapV">1.4 mm</span></div></div>
            <div class="nt-actions" style="margin-bottom:10px">
              <button type="button" class="nt-btn" data-out="print"><i data-lucide="printer"></i>{{ bi('Print', 'प्रिंट') }}</button>
              <button type="button" class="nt-btn green" data-out="pdf"><i data-lucide="file-down"></i>PDF</button>
              <button type="button" class="nt-btn soft" data-out="jpg"><i data-lucide="image-down"></i>JPG</button>
            </div>
            <div class="nt-actions">
              <button type="button" class="nt-btn ghost sm" id="ppOne"><i data-lucide="download"></i>{{ bi('Download single photo (JPG)', 'एक फोटो डाउनलोड करें (JPG)') }}</button>
              <button type="button" class="nt-btn ghost sm" id="ppShare" hidden><i data-lucide="share"></i>{{ bi('Share photo', 'फोटो शेयर करें') }}</button>
            </div>
            <details class="nt-note info pp-guide" style="display:block;margin-top:14px">
              <summary style="cursor:pointer;font-weight:700">{{ bi('How to print perfectly', 'सही प्रिंट कैसे करें') }}</summary>
              <div data-l="en"><ol><li>Pick <b>8</b>, <b>16</b> or <b>32</b> photos.</li><li>Download the <b>PDF</b> (best) or <b>JPG</b>, then print it from your computer or any print shop.</li><li>Print on <b>A4</b> in the same direction you picked here (<b>Landscape</b> or <b>Portrait</b>), scale <b>100% / Actual size</b>, margins <b>None</b>. Do not choose "Fit to page".</li><li>Turn off headers and footers. Use photo paper or best quality if your printer has it.</li><li>Cut along the borders. A ruler should read 35 mm across and 45 mm down for each photo.</li><li>8 photos use the top-left corner and 16 the top half. Put the same paper in again to print on the blank part.</li><li>Portrait: 8 photos fit in the top half of the page, 16 photos in a 4 × 4 block.</li></ol></div>
              <div data-l="hi"><ol><li><b>8</b>, <b>16</b> या <b>32</b> फोटो चुनें।</li><li><b>PDF</b> (सबसे अच्छा) या <b>JPG</b> डाउनलोड करें, फिर कंप्यूटर या किसी भी प्रिंट शॉप से प्रिंट करें।</li><li><b>A4</b> पर वही दिशा चुनें जो यहाँ चुनी है (<b>लेटा / Landscape</b> या <b>खड़ा / Portrait</b>), स्केल <b>100% / Actual size</b>, मार्जिन <b>None</b> पर प्रिंट करें। "Fit to page" न चुनें।</li><li>हेडर और फ़ुटर बंद करें। प्रिंटर में हो तो फोटो पेपर या बेस्ट क्वालिटी चुनें।</li><li>बॉर्डर पर काटें। हर फोटो रूलर पर 35 mm चौड़ी और 45 mm ऊँची होनी चाहिए।</li><li>8 फोटो ऊपर बाएँ कोने में और 16 ऊपर के आधे हिस्से में आती हैं। खाली हिस्से पर छापने के लिए वही पेपर दोबारा डालें।</li><li>खड़ा (Portrait): 8 फोटो पेज के ऊपरी आधे हिस्से में और 16 फोटो 4 × 4 में आती हैं।</li></ol></div>
            </details>
            <div class="nt-actions" style="margin-top:14px">
              <button type="button" class="nt-btn ghost sm" data-go="4"><i data-lucide="arrow-left"></i>{{ bi('Back', 'पीछे') }}</button>
              <button type="button" class="nt-btn ghost sm" id="ppAgain"><i data-lucide="refresh-cw"></i>{{ bi('Start over with a new photo', 'नई फोटो के साथ दोबारा शुरू करें') }}</button>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  {{-- ================= multi person ================= --}}
  <div id="ppMulti" hidden>
    <div class="nt-grid">
      <div class="nt-col">
        <div class="nt-card">
          <div class="nt-2">
            <div>
              <div class="nt-label" style="margin-bottom:8px">{{ bi('How many people', 'कितने लोग') }}</div>
              <div class="nt-seg full" role="group" style="margin-bottom:14px">
                <button type="button" data-mpn="4" aria-pressed="true">{{ bi('4 people · 8 each', '4 लोग · 8-8') }}</button>
                <button type="button" data-mpn="2" aria-pressed="false">{{ bi('2 people · 16 each', '2 लोग · 16-16') }}</button>
              </div>
            </div>
            <div>
              <div class="nt-label" style="margin-bottom:8px">{{ bi('Arrangement', 'व्यवस्था') }}</div>
              <div class="nt-seg full" role="group" style="margin-bottom:14px" id="ppLay4">
                <button type="button" data-lay4="quad" aria-pressed="true">{{ bi('2×2 blocks', '2×2 ब्लॉक') }}</button>
                <button type="button" data-lay4="row" aria-pressed="false">{{ bi('4 rows', '4 पंक्तियाँ') }}</button>
              </div>
              <div class="nt-seg full" role="group" style="margin-bottom:14px" id="ppLay2" hidden>
                <button type="button" data-lay2="topbot" aria-pressed="true">{{ bi('Top / bottom', 'ऊपर / नीचे') }}</button>
                <button type="button" data-lay2="col" aria-pressed="false">{{ bi('Left / right', 'बाएँ / दाएँ') }}</button>
              </div>
            </div>
          </div>
          <div class="nt-2">
            <label class="nt-agree" style="margin:0 0 12px"><input type="checkbox" id="ppCut" checked><span>{{ bi('Cutting lines (border)', 'काटने की रेखाएँ (बॉर्डर)') }}</span></label>
            <label class="nt-agree" style="margin:0 0 12px"><input type="checkbox" id="ppDiv" checked><span>{{ bi('Section dividers (cut guide)', 'सेक्शन डिवाइडर (कट गाइड)') }}</span></label>
          </div>
          <div class="nt-f" style="margin-bottom:0"><label for="ppMg">{{ bi('Cutting gap', 'काटने की जगह') }}</label>
            <div class="nt-inline"><input type="range" id="ppMg" min="0" max="2.2" step="0.2" value="1.2"><span class="nt-val" id="ppMgV">1.2 mm</span></div></div>
        </div>
        <div class="nt-card">
          <div class="nt-step" id="ppPeopleTitle"></div>
          <div class="pp-people" id="ppPeople"></div>
        </div>
      </div>
      <div class="nt-col nt-sticky">
        <div class="nt-card">
          <div class="nt-label" style="margin-bottom:8px">{{ bi('A4 sheet preview', 'A4 शीट प्रीव्यू') }} · 35×45 mm · 300 DPI</div>
          <canvas class="pp-sheet" id="ppMSheet" width="760" height="537"></canvas>
          <p class="nt-help" id="ppMInfo" style="margin:10px 0 12px"></p>
          <div class="nt-actions nt-dock">
            <button type="button" class="nt-btn" data-mout="print"><i data-lucide="printer"></i>{{ bi('Print A4', 'A4 प्रिंट करें') }}</button>
            <button type="button" class="nt-btn green" data-mout="pdf"><i data-lucide="file-down"></i>PDF</button>
            <button type="button" class="nt-btn soft" data-mout="jpg"><i data-lucide="image-down"></i>JPG</button>
          </div>
          <div class="nt-note info" style="margin-top:14px"><i data-lucide="printer"></i><span>{{ bi('In the print window choose Paper: A4, Layout: Landscape, Scale: 100% (Actual size), Margins: None. Never choose "Fit to printable area".', 'प्रिंट विंडो में Paper: A4, Layout: Landscape, Scale: 100% (Actual size), Margins: None चुनें। "Fit to printable area" कभी न चुनें।') }}</span></div>
          <div class="nt-note warn" style="margin-top:10px"><i data-lucide="triangle-alert"></i><span>{{ bi('Check the photo rules of the portal you are applying on.', 'जिस पोर्टल पर आवेदन कर रहे हैं उसके फोटो नियम ज़रूर देखें।') }}</span></div>
        </div>
      </div>
    </div>
  </div>

  <dialog class="pp-dialog" id="ppAdj" aria-labelledby="ppAdjT">
    <div class="nt-inline" style="justify-content:space-between;margin-bottom:10px"><b id="ppAdjT" style="font-size:18px"></b><button type="button" class="nt-ib" id="ppAdjX" aria-label="Close" data-hi-aria-label="बंद करें"><i data-lucide="x"></i></button></div>
    <div class="nt-stage nt-checker pp-stage" id="ppAdjStage"><canvas id="ppAdjCv" width="240" height="308"></canvas></div>
    <p class="nt-help" style="margin:8px 0 12px;text-align:center">{{ bi('Drag on the photo to centre the face', 'चेहरा बीच में लाने के लिए फोटो पर खींचें') }}</p>
    <div class="nt-f"><label for="ppAdjZ">{{ bi('Zoom', 'ज़ूम') }}</label><div class="nt-inline"><input type="range" id="ppAdjZ" min="1" max="4" step="0.02" value="1"><span class="nt-val" id="ppAdjZV">100%</span></div></div>
    <div class="nt-actions" style="margin-bottom:12px">
      <button type="button" class="nt-btn ghost sm" data-arot="270"><i data-lucide="rotate-ccw"></i>{{ bi('Left', 'बाएँ') }}</button>
      <button type="button" class="nt-btn ghost sm" data-arot="90"><i data-lucide="rotate-cw"></i>{{ bi('Right', 'दाएँ') }}</button>
      <button type="button" class="nt-btn ghost sm" id="ppAdjFlip"><i data-lucide="flip-horizontal-2"></i>{{ bi('Flip', 'पलटें') }}</button>
    </div>
    <div class="nt-2">
      <div class="nt-f"><label for="ppAdjB">{{ bi('Brightness', 'ब्राइटनेस') }}</label><input type="range" id="ppAdjB" min="60" max="140" value="100"></div>
      <div class="nt-f"><label for="ppAdjC">{{ bi('Contrast', 'कंट्रास्ट') }}</label><input type="range" id="ppAdjC" min="60" max="140" value="100"></div>
    </div>
    <div class="nt-actions">
      <button type="button" class="nt-btn ghost" id="ppAdjReset">{{ bi('Reset', 'रीसेट') }}</button>
      <button type="button" class="nt-btn" id="ppAdjDone" style="flex:1">{{ bi('Done', 'हो गया') }}</button>
    </div>
  </dialog>
</main>
@include('partials.tool-about')
@endsection

@push('scripts')
<script src="{{ asset('js/tools/img-core.js') }}?v={{ filemtime(public_path('js/tools/img-core.js')) }}" defer></script>
<script src="{{ asset('js/tools/passport.js') }}?v={{ filemtime(public_path('js/tools/passport.js')) }}" defer></script>
@endpush

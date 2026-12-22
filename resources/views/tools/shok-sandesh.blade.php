@extends('layouts.site', ['native' => true])

@push('head')
<link rel="stylesheet" href="{{ asset('css/native.css') }}?v={{ filemtime(public_path('css/native.css')) }}">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Amita:wght@700&family=Rozha+One&family=Yatra+One&family=Baloo+2:wght@700;800&family=Martel:wght@600;800&family=Hind:wght@500;700&family=Mukta:wght@500;700&family=Laila:wght@500;700&family=Kalam:wght@700&display=swap">
<style>
  .ss-prev { background: #e9e9ee; border-radius: 22px; padding: clamp(8px, 2.4vw, 18px); }
  #ssCanvas { width: 100%; height: auto; display: block; background: #fff; box-shadow: 0 0 0 .5px rgba(60,60,67,.2), 0 10px 30px rgba(0,0,0,.1); }
  .ss-designs { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
  .ss-designs .nt-pick { flex-direction: column; align-items: stretch; gap: 8px; padding: 8px; text-align: center; }
  .ss-designs canvas { width: 100%; height: auto; display: block; border-radius: 6px; background: #fff; box-shadow: 0 0 0 .5px rgba(60,60,67,.2); }
  .ss-designs b { font-size: 14px; font-weight: 600; }
  .ss-photo { display: grid; grid-template-columns: 96px minmax(0, 1fr); gap: 14px; align-items: center; }
  .ss-photo .ss-ph { width: 96px; height: 120px; border-radius: 12px; border: 1.5px dashed rgba(60,60,67,.35); background: #f5f5f7 center / cover no-repeat; display: grid; place-items: center; color: #8e8e93; cursor: pointer; padding: 0; }
  .ss-photo .ss-ph.has { border: 0; box-shadow: 0 0 0 .5px rgba(60,60,67,.25); }
  .ss-photo .ss-ph.has svg { display: none; }
  .ss-photo .nt-actions { margin: 10px 0 0; }
  .ss-ev { display: grid; grid-template-columns: minmax(0, 1fr) 158px 44px; gap: 8px; align-items: end; margin-bottom: 10px; }
  .ss-ev .nt-f { margin: 0; }
  .ss-ev .nt-f input[type=text] { margin-top: 8px; }
  .ss-ev { align-items: start; }
  .ss-ev .nt-btn { margin-top: 26px; }
  .ss-ev .nt-btn { height: 44px; min-height: 44px; padding: 0; justify-content: center; }
  .ss-sec { margin: 4px 2px 10px; font-size: 13px; font-weight: 700; color: #6e6e73; }
  details.ss-more { margin-top: 6px; border-top: .5px solid rgba(60,60,67,.18); padding-top: 12px; }
  details.ss-more summary { cursor: pointer; font-weight: 600; font-size: 14.5px; color: #0071e3; list-style: none; display: flex; align-items: center; gap: 6px; }
  details.ss-more summary::-webkit-details-marker { display: none; }
  details.ss-more[open] summary { margin-bottom: 14px; }
  .ss-hi { display: flex; align-items: center; justify-content: flex-start; gap: 6px 18px; flex-wrap: wrap; padding: 12px 16px; border-radius: 16px; background: #eef6ff; margin: 0 0 18px; }
  .ss-hi .nt-agree { margin: 0; font-weight: 600; }
  .ss-hi small { color: #6e6e73; font-size: 13px; }
  .ss-sug { position: absolute; z-index: 80; display: flex; flex-wrap: wrap; gap: 4px; padding: 6px; border-radius: 12px; background: #fff; box-shadow: 0 0 0 .5px rgba(60,60,67,.2), 0 8px 24px rgba(0,0,0,.16); max-width: 92vw; }
  .ss-sug button { border: 0; background: #f2f2f7; border-radius: 8px; padding: 6px 10px; font: inherit; font-size: 16px; cursor: pointer; color: #1d1d1f; }
  .ss-sug button:first-child { background: #e8f2fe; color: #0071e3; font-weight: 600; }
  .ss-sug button:hover { background: #dfecff; }
  @media (max-width: 520px) { .ss-ev { grid-template-columns: minmax(0, 1fr) 44px; } .ss-ev .nt-f:first-child { grid-column: 1 / -1; } }
</style>
@endpush

@section('content')
<main class="nt" id="ssApp" data-notr>
  <h1>{{ bi('Shok Sandesh Card', 'शोक संदेश कार्ड') }}</h1>
  <p class="nt-sub">{{ bi('Pick a design and fill in the details. You get 4 black-and-white cards on one A4 page, ready to print.', 'डिज़ाइन चुनें और जानकारी भरें। एक A4 पेज पर 4 ब्लैक एंड व्हाइट कार्ड प्रिंट के लिए तैयार मिलेंगे।') }}</p>

  <div class="ss-hi">
    <label class="nt-agree"><input type="checkbox" id="ssHiType" checked><span>{{ bi('Hindi typing', 'हिंदी टाइपिंग') }}</span></label>
    <small>{{ bi('Type in English (e.g. "ramlal"), press space and it becomes हिंदी. Tap a suggestion to change the spelling.', 'English में लिखें (जैसे "ramlal"), space दबाते ही हिंदी बन जाएगा। दूसरी spelling के लिए सुझाव पर टैप करें।') }}</small>
  </div>

  <div class="nt-grid rev">
    <div class="nt-col">
      <div class="nt-card">
        <div class="nt-step"><i>1</i>{{ bi('Design', 'डिज़ाइन') }}</div>
        <div class="ss-designs" id="ssDesigns">
          <button type="button" class="nt-pick" data-design="classic" aria-pressed="true"><canvas width="320" height="222"></canvas><b>{{ bi('Traditional', 'पारंपरिक') }}</b></button>
          <button type="button" class="nt-pick" data-design="royal" aria-pressed="false"><canvas width="320" height="222"></canvas><b>{{ bi('Royal', 'शाही') }}</b></button>
          <button type="button" class="nt-pick" data-design="flowers" aria-pressed="false"><canvas width="320" height="222"></canvas><b>{{ bi('Flower border', 'पुष्प माला') }}</b></button>
          <button type="button" class="nt-pick" data-design="om" aria-pressed="false"><canvas width="320" height="222"></canvas><b>{{ bi('Om Shanti', 'ॐ शांति') }}</b></button>
        </div>
      </div>

      <div class="nt-card">
        <div class="nt-step"><i>2</i>{{ bi('Photo', 'फोटो') }}</div>
        <div class="ss-photo">
          <button type="button" class="ss-ph" id="ssPhotoBox" aria-label="Choose photo" data-hi-aria-label="फोटो चुनें"><i data-lucide="user-round"></i></button>
          <div>
            <div class="nt-seg full">
              <button type="button" data-ssphoto="1" aria-pressed="false">{{ bi('With photo', 'फोटो के साथ') }}</button>
              <button type="button" data-ssphoto="0" aria-pressed="true">{{ bi('No photo', 'बिना फोटो') }}</button>
            </div>
            <div class="nt-actions">
              <button type="button" class="nt-btn soft sm" id="ssPhotoBtn"><i data-lucide="upload"></i><span id="ssPhotoLbl">{{ bi('Add photo', 'फोटो लगाएँ') }}</span></button>
              <button type="button" class="nt-btn ghost sm" id="ssPhotoDel" hidden><i data-lucide="x"></i>{{ bi('Remove', 'हटाएँ') }}</button>
            </div>
          </div>
        </div>
        <input type="file" id="ssPhotoFile" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" hidden>
        <p class="nt-help" style="margin:12px 0 0">{{ bi('The photo is printed in black and white. With photo but none added? An empty frame is printed to stick one on.', 'फोटो ब्लैक एंड व्हाइट छपेगी। “फोटो के साथ” चुना पर फोटो नहीं लगाई? खाली फ्रेम छपेगा, उस पर फोटो चिपका सकते हैं।') }}</p>
      </div>

      <div class="nt-card">
        <div class="nt-step"><i>3</i>{{ bi('Details', 'जानकारी') }}</div>
        <div class="nt-actions" style="margin:-4px 0 14px">
          <button type="button" class="nt-btn soft sm" id="ssExample"><i data-lucide="sparkles"></i>{{ bi('Fill example', 'उदाहरण भरें') }}</button>
          <button type="button" class="nt-btn ghost sm" id="ssClear"><i data-lucide="eraser"></i>{{ bi('Clear', 'साफ़ करें') }}</button>
        </div>
        <div class="nt-2">
          <div class="nt-f"><label for="ss_dname">{{ bi('Late person’s name', 'स्वर्गीय का नाम') }}</label><input type="text" id="ss_dname" data-k="dname" maxlength="60" placeholder="श्री रामलाल शर्मा"></div>
          <div class="nt-f"><label for="ss_ddate">{{ bi('Date of passing', 'स्वर्गवास की तारीख') }}</label><input type="date" id="ss_ddate" data-k="ddate"></div>
        </div>
        <div class="nt-2">
          <div class="nt-f"><label for="ss_relation">{{ bi('Relation', 'रिश्ता') }}</label><select id="ssRelSel" aria-label="Relation"><option value="परम पूज्य पिताजी">परम पूज्य पिताजी</option><option value="परम पूज्या माताजी">परम पूज्या माताजी</option><option value="पूज्य दादाजी">पूज्य दादाजी</option><option value="पूज्या दादीजी">पूज्या दादीजी</option><option value="पूज्य नानाजी">पूज्य नानाजी</option><option value="पूज्या नानीजी">पूज्या नानीजी</option><option value="पूज्य ताऊजी">पूज्य ताऊजी</option><option value="पूज्या ताईजी">पूज्या ताईजी</option><option value="पूज्य चाचाजी">पूज्य चाचाजी</option><option value="पूज्या चाचीजी">पूज्या चाचीजी</option><option value="पूज्य मामाजी">पूज्य मामाजी</option><option value="पूज्या मामीजी">पूज्या मामीजी</option><option value="पूज्य फूफाजी">पूज्य फूफाजी</option><option value="पूज्या बुआजी">पूज्या बुआजी</option><option value="पूज्य मौसाजी">पूज्य मौसाजी</option><option value="पूज्या मौसीजी">पूज्या मौसीजी</option><option value="पूज्य ससुरजी">पूज्य ससुरजी</option><option value="पूज्या सासुजी">पूज्या सासुजी</option><option value="धर्मपत्नी">धर्मपत्नी</option><option value="धर्मपति">धर्मपति</option><option value="बड़े भाई साहब">बड़े भाई साहब</option><option value="छोटे भाई">छोटे भाई</option><option value="बड़ी बहन">बड़ी बहन</option><option value="छोटी बहन">छोटी बहन</option><option value="भाभीजी">भाभीजी</option><option value="जीजाजी">जीजाजी</option><option value="पुत्र">पुत्र</option><option value="पुत्री">पुत्री</option><option value="पुत्रवधू">पुत्रवधू</option><option value="दामाद">दामाद</option><option value="पौत्र">पौत्र</option><option value="पौत्री">पौत्री</option><option value="भतीजा">भतीजा</option><option value="भतीजी">भतीजी</option><option value="भांजा">भांजा</option><option value="भांजी">भांजी</option><option value="__other" data-en="Other (type)" data-hi="अन्य (खुद लिखें)">Other (type)</option></select>
            <input type="text" id="ss_relation" data-k="relation" maxlength="40" placeholder="जैसे: पूज्य बड़े पापा" hidden style="margin-top:8px"></div>
          <div class="nt-f"><label for="ss_informer">{{ bi('Whose (empty = “मेरे”)', 'किसके (खाली = “मेरे”)') }}</label><input type="text" id="ss_informer" data-k="informer" maxlength="60" placeholder="मेरे"></div>
        </div>
      </div>

      <div class="nt-card">
        <div class="nt-step"><i>4</i>{{ bi('Rituals', 'कार्यक्रम') }}</div>
        <div id="ssEvents"></div>
        <button type="button" class="nt-btn soft sm" id="ssAddEv"><i data-lucide="plus"></i>{{ bi('Add', 'जोड़ें') }}</button>
        <div class="nt-f" style="margin-top:16px"><label for="ss_venue">{{ bi('Place', 'स्थान') }}</label><input type="text" id="ss_venue" data-k="venue" maxlength="100" placeholder="निवास स्थान, गांधी नगर, कोटा"></div>
        <div class="nt-f"><label for="ss_closing">{{ bi('Request line', 'निवेदन') }}</label><textarea id="ss_closing" data-k="closing" rows="2" maxlength="220"></textarea></div>
        <div class="nt-f"><label for="ss_note">{{ bi('Note in a box (optional)', 'बॉक्स में लाइन (ज़रूरी नहीं)') }}</label><input type="text" id="ss_note" data-k="note" maxlength="80" placeholder="मामा व ससुराल की पहरावनी मान्य है।"></div>
        <details class="ss-more">
          <summary><i data-lucide="pencil"></i>{{ bi('Write the message myself', 'संदेश खुद लिखें') }}</summary>
          <label class="nt-agree" style="margin:0 0 12px"><input type="checkbox" id="ssOwnOn" data-k="ownOn"><span>{{ bi('Use my own message', 'मेरा लिखा संदेश लगाएँ') }}</span></label>
          <div class="nt-f" id="ssOwnBox" hidden><textarea id="ss_own" data-k="own" rows="5" maxlength="700" aria-label="Message"></textarea></div>
        </details>
      </div>

      <div class="nt-card">
        <div class="nt-step"><i>5</i>{{ bi('Family', 'परिवार') }}</div>
        <div class="ss-sec">{{ bi('Left: from (भवदीय)', 'बाएँ: भवदीय') }}</div>
        <div class="nt-2">
          <div class="nt-f"><label for="ss_sName">{{ bi('Name', 'नाम') }}</label><input type="text" id="ss_sName" data-k="sName" maxlength="60" placeholder="सुरेश शर्मा, महेश शर्मा"></div>
          <div class="nt-f"><label for="ss_mobile">{{ bi('Mobile', 'मोबाइल') }}</label><input type="text" id="ss_mobile" data-k="mobile" maxlength="30" inputmode="tel" placeholder="98765 43210"></div>
        </div>
        <div class="nt-f"><label for="ss_addr">{{ bi('Address', 'पता') }}</label><input type="text" id="ss_addr" data-k="addr" maxlength="60" placeholder="गांधी नगर, कोटा (राज.)"></div>
        <div class="ss-sec" style="margin-top:6px">{{ bi('Right: grieving family', 'दाएँ: शोकाकुल') }}</div>
        <div class="nt-f"><label for="ss_family">{{ bi('Names (with commas)', 'नाम (कॉमा से अलग)') }}</label><textarea id="ss_family" data-k="family" rows="2" maxlength="400" placeholder="रमेश, महेश, दिनेश"></textarea></div>
        <div class="nt-f"><label for="ss_fEnd">{{ bi('Last line', 'आखिरी लाइन') }}</label><input type="text" id="ss_fEnd" data-k="fEnd" maxlength="60" placeholder="एवं समस्त शर्मा परिवार"></div>
      </div>

      <div class="nt-card">
        <div class="nt-step"><i>6</i>{{ bi('To whom', 'किसको') }}</div>
        <div class="nt-f"><label for="ssToOn">{{ bi('“सेवा में” line on top', 'ऊपर “सेवा में” लाइन') }}</label>
          <select id="ssToOn" data-k="toOn"><option value="0" data-en="Hide" data-hi="छिपाएँ">Hide</option><option value="1" data-en="Show (write by hand)" data-hi="दिखाएँ (हाथ से लिखें)">Show (write by hand)</option></select></div>
        <div class="nt-f"><label for="ss_list">{{ bi('Or print names: one card per line (village, name)', 'या नाम छापें: हर लाइन में एक कार्ड (गांव, नाम)') }}</label><textarea id="ss_list" data-k="list" rows="3" maxlength="20000" placeholder="रामपुरा, मोहनलाल जी&#10;सांगोद, किशन जी"></textarea></div>
        <div class="nt-help" id="ssListInfo" style="margin:-4px 0 0"></div>
        <details class="ss-more">
          <summary><i data-lucide="settings-2"></i>{{ bi('Change headings', 'हेडिंग बदलें') }}</summary>
          <div class="nt-2">
            <div class="nt-f"><label for="ss_title">{{ bi('Title', 'शीर्षक') }}</label><input type="text" id="ss_title" data-k="title" maxlength="30"></div>
            <div class="nt-f"><label for="ss_sub">{{ bi('Line under title', 'शीर्षक के नीचे') }}</label><input type="text" id="ss_sub" data-k="sub" maxlength="40"></div>
          </div>
          <div class="nt-2">
            <div class="nt-f"><label for="ss_salutation">{{ bi('Greeting', 'संबोधन') }}</label><input type="text" id="ss_salutation" data-k="salutation" maxlength="30"></div>
            <div class="nt-f"><label for="ss_toLabel">{{ bi('“To” label', '“सेवा में” लेबल') }}</label><input type="text" id="ss_toLabel" data-k="toLabel" maxlength="40"></div>
          </div>
          <div class="nt-2">
            <div class="nt-f"><label for="ss_evTitle">{{ bi('Rituals heading', 'कार्यक्रम हेडिंग') }}</label><input type="text" id="ss_evTitle" data-k="evTitle" maxlength="30"></div>
            <div class="nt-f"><label for="ss_side">{{ bi('Side text (some designs)', 'किनारे का टेक्स्ट') }}</label><input type="text" id="ss_side" data-k="side" maxlength="20"></div>
          </div>
          <div class="nt-2">
            <div class="nt-f"><label for="ss_fLabel">{{ bi('Bottom right heading', 'नीचे दाएँ हेडिंग') }}</label><input type="text" id="ss_fLabel" data-k="fLabel" maxlength="30"></div>
            <div class="nt-f"><label for="ss_sLabel">{{ bi('Bottom left heading', 'नीचे बाएँ हेडिंग') }}</label><input type="text" id="ss_sLabel" data-k="sLabel" maxlength="30"></div>
          </div>
          <div class="nt-f"><label for="ssCut">{{ bi('Cutting lines', 'कटिंग लाइन') }}</label>
            <select id="ssCut" data-k="cut"><option value="1" data-en="Show" data-hi="दिखाएँ">Show</option><option value="0" data-en="Hide" data-hi="छिपाएँ">Hide</option></select></div>
        </details>
      </div>
    </div>

    <div class="nt-col nt-sticky">
      <div class="nt-card">
        <div class="nt-step"><i>7</i>{{ bi('Preview & download', 'प्रीव्यू व डाउनलोड') }}</div>
        <div class="nt-seg full" style="margin-bottom:12px">
          <button type="button" data-ssview="sheet" aria-pressed="true">{{ bi('A4 page (4 cards)', 'A4 पेज (4 कार्ड)') }}</button>
          <button type="button" data-ssview="card" aria-pressed="false">{{ bi('One card', 'एक कार्ड') }}</button>
        </div>
        <div class="ss-prev"><canvas id="ssCanvas" width="1754" height="1240"></canvas></div>
        <div class="nt-inline" id="ssPageNav" hidden style="justify-content:center;margin-top:12px">
          <button type="button" class="nt-btn ghost sm" id="ssPrevPg" aria-label="Previous"><i data-lucide="chevron-left"></i></button>
          <span class="nt-val" id="ssPgLbl" style="min-width:110px;text-align:center"></span>
          <button type="button" class="nt-btn ghost sm" id="ssNextPg" aria-label="Next"><i data-lucide="chevron-right"></i></button>
        </div>
        <div class="nt-note warn" id="ssSmall" hidden style="margin-top:12px"><i data-lucide="triangle-alert"></i><span>{{ bi('Too much text: it was made smaller to fit. Shorten it if needed.', 'टेक्स्ट ज़्यादा है, इसलिए छोटा किया गया। ज़रूरत हो तो कम करें।') }}</span></div>

        <div class="nt-actions" style="margin-top:14px">
          <button type="button" class="nt-btn green" id="ssJpg"><i data-lucide="image-down"></i><span id="ssJpgLbl">{{ bi('Download JPG (HD)', 'JPG डाउनलोड (HD)') }}</span></button>
          <button type="button" class="nt-btn ghost" id="ssPrint"><i data-lucide="printer"></i>{{ bi('Print', 'प्रिंट') }}</button>
        </div>
        <div class="nt-progress" id="ssProg" hidden style="margin-top:12px"><i></i></div>
        <p class="nt-help" id="ssMsg" hidden style="margin:8px 0 0"></p>
        <p class="nt-help" style="margin:10px 0 0">{{ bi('A4 at 300 dpi. Print landscape at 100%, then cut on the lines.', 'A4, 300 dpi। आड़ा (Landscape) 100% पर प्रिंट करें, फिर लाइनों पर काटें।') }}</p>
        <p class="nt-safe"><i data-lucide="shield-check"></i>{{ bi('Made in your browser. Nothing is uploaded.', 'आपके ब्राउज़र में बनता है। कुछ भी अपलोड नहीं होता।') }}</p>
      </div>
    </div>
  </div>
</main>
@include('partials.tool-about')
@endsection

@push('scripts')
<script src="{{ asset('js/tools/img-core.js') }}?v={{ filemtime(public_path('js/tools/img-core.js')) }}" defer></script>
<script src="{{ asset('js/tools/shok-sandesh.js') }}?v={{ filemtime(public_path('js/tools/shok-sandesh.js')) }}" defer></script>
@endpush

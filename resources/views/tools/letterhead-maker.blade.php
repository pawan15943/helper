@extends('layouts.site', ['native' => true])

@push('head')
<link rel="stylesheet" href="{{ asset('css/native.css') }}?v={{ filemtime(public_path('css/native.css')) }}">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" id="lhFonts" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Noto+Serif+Devanagari:wght@400;600;700&family=Mukta:wght@400;600;700&family=Noto+Sans+Devanagari:wght@400;600;700&family=Tiro+Devanagari+Hindi&display=swap">
<style>
  .lh-prev { background: #e9e9ee; border-radius: 22px; padding: clamp(10px, 3vw, 22px); }
  .lh-fit { position: relative; overflow: hidden; margin: 0 auto; box-shadow: 0 0 0 .5px rgba(60,60,67,.2), 0 10px 30px rgba(0,0,0,.1); background: #fff; }
  .lh-fit > .lh-page { position: absolute; left: 0; top: 0; transform-origin: 0 0; }
  .lh-tpls { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
  .lh-tpls .nt-pick { flex-direction: column; align-items: stretch; gap: 8px; padding: 10px; }
  .lh-mini { height: 54px; border-radius: 8px; background: #fff; box-shadow: 0 0 0 .5px rgba(60,60,67,.18); position: relative; overflow: hidden; }
  .lh-mini i { position: absolute; display: block; border-radius: 2px; background: var(--c, #0b3d91); }
  .lh-logo { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
  .lh-logo img { width: 56px; height: 56px; object-fit: contain; border-radius: 12px; background: #f5f5f7; box-shadow: 0 0 0 .5px rgba(60,60,67,.2); }
  .lh-sec { margin: 18px 2px 10px; font-size: 13px; font-weight: 700; color: #6e6e73; }
  #lhOverflow { margin-top: 12px; }
  html.is-tool[data-theme="dark"] .lh-prev { background: #c3c3c1; }
  html.is-tool[data-theme="dark"] .lh-mini { background: #f0f0ee; }
</style>
@endpush

@section('content')
<main class="nt" id="lhApp" data-notr>
  <h1>{{ bi('Letterhead Maker', 'लेटरहेड मेकर') }}</h1>
  <p class="nt-sub">{{ bi('Type your name, address and contact details once. Helper places them neatly on an A4 letterhead that you can print or save as PDF.', 'अपना नाम, पता और संपर्क एक बार लिखें। Helper उन्हें A4 लेटरहेड पर सही जगह सजा देता है, जिसे आप प्रिंट कर सकते हैं या PDF सेव कर सकते हैं।') }}</p>

  <div class="nt-grid rev">
    <div class="nt-col">
      <div class="nt-card">
        <div class="nt-step"><i>1</i>{{ bi('Your details', 'आपकी जानकारी') }}</div>
        <div class="nt-actions" style="margin:-4px 0 14px">
          <button type="button" class="nt-btn soft sm" id="lhExample"><i data-lucide="sparkles"></i>{{ bi('Fill example', 'उदाहरण भरें') }}</button>
          <button type="button" class="nt-btn ghost sm" id="lhClear"><i data-lucide="eraser"></i>{{ bi('Clear', 'साफ़ करें') }}</button>
        </div>
        <div class="nt-f"><label for="lh_name">{{ bi('Name (shop, office or your name)', 'नाम (दुकान, ऑफ़िस या आपका नाम)') }}</label><input type="text" id="lh_name" data-k="name" maxlength="80" placeholder="Sharma e-Mitra Kendra" data-hi-placeholder="शर्मा ई-मित्र केंद्र"></div>
        <div class="nt-f"><label for="lh_tag">{{ bi('Tagline (optional)', 'टैगलाइन (ज़रूरी नहीं)') }}</label><input type="text" id="lh_tag" data-k="tag" maxlength="120" placeholder="All online services under one roof" data-hi-placeholder="सभी ऑनलाइन सेवाएँ एक ही जगह"></div>
        <div class="nt-f"><label for="lh_addr">{{ bi('Address', 'पता') }}</label><textarea id="lh_addr" data-k="addr" rows="2" maxlength="220" placeholder="Main Market, Near Bus Stand, Jaipur, Rajasthan – 302001" data-hi-placeholder="मेन बाज़ार, बस स्टैंड के पास, जयपुर, राजस्थान – 302001"></textarea></div>
        <div class="nt-2">
          <div class="nt-f"><label for="lh_phone">{{ bi('Phone', 'फ़ोन') }}</label><input type="text" id="lh_phone" data-k="phone" maxlength="60" inputmode="tel" placeholder="+91 98765 43210"></div>
          <div class="nt-f"><label for="lh_email">{{ bi('Email', 'ईमेल') }}</label><input type="text" id="lh_email" data-k="email" maxlength="80" inputmode="email" placeholder="name@example.com"></div>
        </div>
        <div class="nt-2">
          <div class="nt-f"><label for="lh_web">{{ bi('Website (optional)', 'वेबसाइट (ज़रूरी नहीं)') }}</label><input type="text" id="lh_web" data-k="web" maxlength="80" placeholder="www.example.com"></div>
          <div class="nt-f"><label for="lh_extra">{{ bi('Reg. no. / GSTIN (optional)', 'रजि. नं. / GSTIN (ज़रूरी नहीं)') }}</label><input type="text" id="lh_extra" data-k="extra" maxlength="80" placeholder="GSTIN: 08ABCDE1234F1Z5"></div>
        </div>
        <div class="nt-f"><label>{{ bi('Logo (optional)', 'लोगो (ज़रूरी नहीं)') }}</label>
          <div class="lh-logo">
            <img id="lhLogoImg" alt="" hidden>
            <button type="button" class="nt-btn soft sm" id="lhLogoBtn"><i data-lucide="upload"></i><span id="lhLogoLbl">{{ bi('Add logo', 'लोगो जोड़ें') }}</span></button>
            <button type="button" class="nt-btn ghost sm" id="lhLogoDel" hidden><i data-lucide="x"></i>{{ bi('Remove', 'हटाएँ') }}</button>
          </div>
          <input type="file" id="lhLogoFile" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" hidden>
          <span class="hint">{{ bi('Use only your own logo. A PNG with a clear background looks best.', 'केवल अपना लोगो लगाएँ। साफ़ बैकग्राउंड वाला PNG सबसे अच्छा लगता है।') }}</span></div>
      </div>

      <div class="nt-card">
        <div class="nt-step"><i>2</i>{{ bi('Design', 'डिज़ाइन') }}</div>
        <div class="lh-tpls" id="lhTpls">
          <button type="button" class="nt-pick" data-tpl="classic" aria-pressed="true"><span class="lh-mini"><i style="left:44%;top:7px;width:12%;height:9px"></i><i style="left:25%;top:20px;width:50%;height:5px"></i><i style="left:15%;top:31px;width:70%;height:2px;opacity:.6"></i><i style="left:6%;top:38px;width:88%;height:2px"></i></span><b>{{ bi('Classic', 'क्लासिक') }}</b></button>
          <button type="button" class="nt-pick" data-tpl="split" aria-pressed="false"><span class="lh-mini"><i style="left:6%;top:8px;width:12%;height:16px"></i><i style="left:22%;top:10px;width:34%;height:5px"></i><i style="left:22%;top:19px;width:24%;height:3px;opacity:.6"></i><i style="right:6%;top:8px;width:22%;height:3px;opacity:.6"></i><i style="right:6%;top:14px;width:18%;height:3px;opacity:.6"></i><i style="right:6%;top:20px;width:20%;height:3px;opacity:.6"></i><i style="left:6%;top:31px;width:88%;height:3px"></i></span><b>{{ bi('Logo left', 'लोगो बाएँ') }}</b></button>
          <button type="button" class="nt-pick" data-tpl="band" aria-pressed="false"><span class="lh-mini"><i style="left:0;top:0;width:100%;height:20px;border-radius:0"></i><i style="left:0;bottom:0;width:100%;height:7px;border-radius:0"></i></span><b>{{ bi('Colour band', 'रंगीन पट्टी') }}</b></button>
          <button type="button" class="nt-pick" data-tpl="modern" aria-pressed="false"><span class="lh-mini"><i style="left:0;top:0;width:5px;height:100%;border-radius:0"></i><i style="left:12%;top:9px;width:42%;height:6px"></i><i style="left:12%;top:19px;width:28%;height:3px;opacity:.6"></i><i style="left:12%;bottom:6px;width:80%;height:2px;opacity:.6"></i></span><b>{{ bi('Modern', 'मॉडर्न') }}</b></button>
        </div>

        <div class="nt-label" style="margin:16px 0 8px">{{ bi('Colour', 'रंग') }}</div>
        <div class="nt-swatches" id="lhColors">
          @foreach (['#0b3d91', '#8e1b1b', '#1b5e20', '#c2410c', '#5b21b6', '#0f766e', '#222222'] as $c)
            <button type="button" class="nt-sw" data-color="{{ $c }}" style="background:{{ $c }}" aria-label="{{ $c }}" aria-pressed="{{ $c === '#0b3d91' ? 'true' : 'false' }}"></button>
          @endforeach
          <input type="color" id="lhColor" value="#0b3d91" aria-label="Pick any colour" data-hi-aria-label="कोई भी रंग चुनें" style="width:46px;height:40px;border:0;background:none;cursor:pointer">
        </div>

        <div class="nt-2" style="margin-top:16px">
          <div class="nt-f"><label for="lhFont">{{ bi('Font', 'फ़ॉन्ट') }}</label>
            <select id="lhFont">
              <option value="Poppins">Poppins</option>
              <option value="Noto Serif Devanagari" data-en="Noto Serif (formal)" data-hi="Noto Serif (औपचारिक)">Noto Serif (formal)</option>
              <option value="Mukta">Mukta</option>
              <option value="Noto Sans Devanagari">Noto Sans</option>
              <option value="Tiro Devanagari Hindi" data-en="Tiro (book style)" data-hi="Tiro (किताबी)">Tiro (book style)</option>
            </select></div>
          <div class="nt-f"><label for="lhPaper">{{ bi('Paper', 'कागज़') }}</label>
            <select id="lhPaper"><option value="a4">A4</option><option value="letter">Letter</option></select></div>
        </div>
        <div class="nt-2">
          <div class="nt-f"><label for="lhNameSize">{{ bi('Name size', 'नाम का आकार') }}</label><div class="nt-inline"><input type="range" id="lhNameSize" min="16" max="36" step="1" value="26"><span class="nt-val" id="lhNameSizeV">26</span></div></div>
          <div class="nt-f"><label for="lhLogoSize">{{ bi('Logo size', 'लोगो का आकार') }}</label><div class="nt-inline"><input type="range" id="lhLogoSize" min="12" max="34" step="1" value="22"><span class="nt-val" id="lhLogoSizeV">22</span></div></div>
        </div>
      </div>

      <div class="nt-card">
        <div class="nt-step"><i>3</i>{{ bi('Letter (optional)', 'पत्र (ज़रूरी नहीं)') }}</div>
        <p class="nt-help">{{ bi('Leave these empty to print a blank letterhead for writing by hand.', 'हाथ से लिखने के लिए खाली लेटरहेड चाहिए तो इन्हें खाली छोड़ दें।') }}</p>
        <label class="nt-agree" style="margin:0 0 14px"><input type="checkbox" id="lhRefOn" data-k="refOn"><span>{{ bi('Show “Ref. No.” and “Date” line', '“पत्रांक” और “दिनांक” लाइन दिखाएँ') }}</span></label>
        <div id="lhRefBox" hidden>
          <div class="nt-3">
            <div class="nt-f"><label for="lhRefLang">{{ bi('Labels in', 'लेबल की भाषा') }}</label><select id="lhRefLang" data-k="refLang"><option value="en">English</option><option value="hi">हिंदी</option></select></div>
            <div class="nt-f"><label for="lh_ref">{{ bi('Ref. No.', 'पत्रांक') }}</label><input type="text" id="lh_ref" data-k="ref" maxlength="40"></div>
            <div class="nt-f"><label for="lh_date">{{ bi('Date', 'दिनांक') }}</label><input type="text" id="lh_date" data-k="date" maxlength="40" placeholder="22/10/2026"></div>
          </div>
        </div>
        <div class="nt-f"><label for="lh_body">{{ bi('Letter text', 'पत्र का मैटर') }}</label><textarea id="lh_body" data-k="body" rows="7" maxlength="6000"></textarea></div>
        <div class="nt-f"><label for="lh_sign">{{ bi('Sign-off (bottom right)', 'हस्ताक्षर के पास (नीचे दाएँ)') }}</label><textarea id="lh_sign" data-k="sign" rows="3" maxlength="200" placeholder="For Sharma e-Mitra Kendra&#10;&#10;Authorised Signatory" data-hi-placeholder="कृते शर्मा ई-मित्र केंद्र&#10;&#10;अधिकृत हस्ताक्षरकर्ता"></textarea></div>
      </div>
    </div>

    <div class="nt-col nt-sticky">
      <div class="nt-card">
        <div class="nt-step"><i>4</i>{{ bi('Preview & print', 'प्रीव्यू व प्रिंट') }}</div>
        <div class="lh-prev"><div class="lh-fit" id="lhFit" data-keep><div class="lh-page" id="lhPage"></div></div></div>
        <div class="nt-note warn" id="lhOverflow" hidden><i data-lucide="triangle-alert"></i><span>{{ bi('The letter text is longer than one page and is cut off. Make it shorter.', 'पत्र का मैटर एक पेज से लंबा है और कट रहा है। इसे छोटा करें।') }}</span></div>

        <div class="nt-note warn" style="margin-top:14px"><i data-lucide="shield-alert"></i><div>
          <b>{{ bi('For personal use only', 'केवल निजी उपयोग के लिए') }}</b>
          <ul>
            <li>{{ bi('Make a letterhead only for yourself or your own shop, office or organisation.', 'लेटरहेड केवल अपने लिए या अपनी दुकान, ऑफ़िस या संस्था के लिए बनाएँ।') }}</li>
            <li>{{ bi('Do not use the name, logo, emblem or seal of any government office, company or person without permission.', 'किसी सरकारी कार्यालय, कंपनी या व्यक्ति का नाम, लोगो, चिह्न या मुहर बिना अनुमति के न लगाएँ।') }}</li>
            <li>{{ bi('You are responsible for what you print. Helper is not responsible for any misuse.', 'आप जो प्रिंट करते हैं उसकी ज़िम्मेदारी आपकी है। किसी भी गलत उपयोग के लिए Helper ज़िम्मेदार नहीं है।') }}</li>
          </ul></div></div>
        <label class="nt-agree"><input type="checkbox" id="lhAgree"><span>{{ bi('I agree: this letterhead is mine and only for my personal, lawful use.', 'मैं सहमत हूँ: यह लेटरहेड मेरा है और केवल मेरे निजी व वैध उपयोग के लिए है।') }}</span></label>

        <div class="nt-actions" style="margin-top:14px">
          <button type="button" class="nt-btn" id="lhPrint" disabled><i data-lucide="printer"></i>{{ bi('Print', 'प्रिंट') }}</button>
          <button type="button" class="nt-btn green" id="lhPdf" disabled><i data-lucide="file-down"></i>{{ bi('Save PDF', 'PDF सेव करें') }}</button>
        </div>
        <div class="nt-progress" id="lhProg" hidden style="margin-top:12px"><i></i></div>
        <p class="nt-help" id="lhMsg" hidden style="margin:8px 0 0"></p>
        <p class="nt-safe"><i data-lucide="shield-check"></i>{{ bi('Your details are kept only in this browser so you can come back to them.', 'आपकी जानकारी सिर्फ़ इसी ब्राउज़र में रहती है, ताकि अगली बार फिर से मिल जाए।') }}</p>
      </div>
    </div>
  </div>
</main>
@include('partials.tool-about')
@endsection

@push('scripts')
<script src="{{ asset('js/tools/img-core.js') }}?v={{ filemtime(public_path('js/tools/img-core.js')) }}" defer></script>
<script src="{{ asset('js/tools/letterhead.js') }}?v={{ filemtime(public_path('js/tools/letterhead.js')) }}" defer></script>
@endpush

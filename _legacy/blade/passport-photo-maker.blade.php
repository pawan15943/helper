@extends('layouts.site')

@section('content')
@verbatim
<x-dc>
<helmet><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Noto+Sans+Devanagari:wght@400;700&family=Noto+Serif+Devanagari:wght@400;700&family=Hind:wght@400;700&family=Mukta:wght@400;700&family=Kalam:wght@400;700&family=Baloo+2:wght@400;700&family=Tiro+Devanagari+Hindi&family=Rozha+One&family=Yatra+One&display=swap" rel="stylesheet"><style>body{margin:0;background:#f5f5f7;font-family:-apple-system,BlinkMacSystemFont,'SF Pro Text','Segoe UI',Roboto,'Noto Sans Devanagari',sans-serif;color:#1d1d1f;-webkit-text-size-adjust:100%}button{transition:background .15s,border-color .15s,transform .06s}button:active{transform:scale(.98)}button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:2px solid #0071e3;outline-offset:2px}html,body{overflow-x:clip;max-width:100%}html,body{-webkit-user-select:none;user-select:none;-webkit-touch-callout:none}input,textarea{-webkit-user-select:text;user-select:text}img{-webkit-user-drag:none}@media print{body{display:none!important}}nav::-webkit-scrollbar{display:none}@keyframes fadeUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}@keyframes floatA{0%,100%{transform:translate(0,0)}50%{transform:translate(18px,-22px)}}@keyframes floatB{0%,100%{transform:translate(0,0)}50%{transform:translate(-24px,16px)}}@keyframes pulseDot{0%,100%{box-shadow:0 0 0 0 rgba(255,159,28,.55)}70%{box-shadow:0 0 0 8px rgba(255,159,28,0)}}@keyframes logoIn{from{transform:rotate(-12deg) scale(.7);opacity:0}to{transform:none;opacity:1}}main{animation:fadeUp .45s cubic-bezier(.2,.7,.2,1) both}@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}img,canvas{max-width:100%}a{color:#0071e3}a:hover{color:#0062c4}input,button{font-family:inherit}@media(min-width:940px){.portal-nav-links{display:flex!important}.portal-cta-btn{display:inline-flex!important}}@media(max-width:768px){.portal-header-sub{display:none!important}}
@media(max-width:480px){
  .portal-lang-btn{padding:5px 8px!important;font-size:11px!important;min-height:26px!important}
  .portal-theme-btn{padding:6px 10px!important;min-height:34px!important}
  .portal-theme-lbl{display:none!important}
}
@media(max-width:640px){.portal-theme-lbl{display:none!important}}.portal-dropdown:hover .portal-dropdown-menu,.portal-dropdown:focus-within .portal-dropdown-menu{display:block!important}.portal-dropdown:hover .portal-arrow{transform:rotate(180deg)}.portal-drop-item{display:flex;flex-direction:column;padding:8px 10px;border-radius:8px;text-decoration:none;color:#1d1d1f;font-size:13px;font-weight:600;transition:all .15s ease}.portal-drop-item:hover{background:#f2f2f7;color:#0071e3;transform:translateX(2px)}.portal-drop-sub{font-size:11px;color:#6e6e73;font-weight:400;margin-top:1px}.portal-top-link:hover{background:#f2f2f7;color:#0071e3}</style></helmet>
<div style="min-height:100vh;display:flex;flex-direction:column">
<sc-if value="{{ toastOn }}" hint-placeholder-val="{{ false }}"><div role="alert" data-keep="1" onClick="{{ toastHide }}" style="position:fixed;left:50%;bottom:20px;transform:translateX(-50%);z-index:60;width:max-content;max-width:min(92vw,480px);display:flex;gap:12px;align-items:flex-start;padding:14px 16px;border-radius:14px;font-size:14px;font-weight:600;line-height:1.45;cursor:pointer;box-shadow:0 12px 32px rgba(0,0,0,.28);animation:fadeUp .3s ease both;background:{{ toastBg }};color:#fff"><span style="flex:none;width:22px;height:22px;border-radius:50%;background:rgba(255,255,255,.22);display:flex;align-items:center;justify-content:center;font-weight:800">{{ toastIcon }}</span><span>{{ toastMsg }}</span></div></sc-if>
<sc-if value="{{ notHome }}" hint-placeholder-val="{{ false }}"><div style="max-width:1200px;width:100%;box-sizing:border-box;margin:0 auto;padding:22px clamp(14px,4vw,32px) 0">
<button onClick="{{ goHome }}" style="background:none;border:0;padding:0;font-size:13px;font-weight:600;color:#0071e3;cursor:pointer;min-height:32px">← All tools</button>
<h1 style="margin:2px 0 0;font-size:clamp(22px,5vw,30px);font-weight:800;letter-spacing:-.02em">{{ xTitle }}</h1>
<div style="font-size:15px;color:#6e6e73;margin-top:4px;line-height:1.5">{{ xSub }}</div>
</div></sc-if>
<sc-if value="{{ isHome }}" hint-placeholder-val="{{ true }}"><main style="max-width:1200px;width:100%;box-sizing:border-box;margin:0 auto;padding:clamp(24px,6vw,56px) clamp(14px,4vw,32px) 48px;display:flex;flex-direction:column;gap:28px">
<div data-keep="1" style="position:relative;overflow:hidden;background:#1d1d1f;color:#fff;border-radius:clamp(18px,3vw,28px);padding:clamp(28px,6vw,64px)">
<div style="position:absolute;right:-60px;top:-70px;width:260px;height:260px;border-radius:50%;background:#0071e3;opacity:.55;animation:floatA 9s ease-in-out infinite"></div>
<div style="position:absolute;right:18%;bottom:-90px;width:180px;height:180px;border-radius:50%;background:#ff9500;opacity:.9;animation:floatB 11s ease-in-out infinite"></div>
<div style="position:absolute;left:46%;top:24px;width:56px;height:56px;border-radius:14px;border:2px solid rgba(255,255,255,.35);animation:floatB 7s ease-in-out infinite"></div>
<div style="position:relative;max-width:620px">
<h1 style="margin:0;font-size:clamp(32px,7vw,56px);font-weight:800;letter-spacing:-.035em;line-height:1.04;animation:fadeUp .7s cubic-bezier(.2,.7,.2,1) both">Small jobs, done in seconds.</h1>
<div style="font-size:clamp(15px,2.4vw,18px);color:#e5e5ea;margin-top:16px;line-height:1.6;animation:fadeUp .7s .12s cubic-bezier(.2,.7,.2,1) both">Made for e-Mitra and CSC counter owners: passport photos, signatures, ID card print, PDFs, compression and Hindi typing for daily form work. Everything runs in your browser, so your customers’ files never leave your device.</div>
<div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:24px;animation:fadeUp .7s .24s cubic-bezier(.2,.7,.2,1) both">
<span style="display:flex;align-items:center;gap:8px;padding:8px 14px;border-radius:999px;background:rgba(255,255,255,.12);font-size:14px;font-weight:600"><span style="width:8px;height:8px;border-radius:50%;background:#ff9500"></span>Private · stays on your device</span>
<span style="display:flex;align-items:center;gap:8px;padding:8px 14px;border-radius:999px;background:rgba(255,255,255,.12);font-size:14px;font-weight:600"><span style="width:8px;height:8px;border-radius:50%;background:#ff9500"></span>Free · no sign-up</span>
</div></div></div>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,260px),1fr));gap:14px">
<sc-for list="{{ homeCards }}" as="c" hint-placeholder-count="7"><div style="{{ c.wrap }}"><a href="{{ c.href }}" style="text-decoration:none;text-align:left;display:flex;flex-direction:column;gap:8px;padding:20px;border-radius:20px;border:1px solid #e5e5ea;background:#fff;cursor:pointer;min-height:150px;box-shadow:none;color:#1d1d1f;width:100%;height:100%;box-sizing:border-box;transition:transform .2s,box-shadow .2s,border-color .2s" style-hover="border-color:#0071e3;transform:translateY(-4px);box-shadow:0 12px 28px rgba(31,63,191,.16)">
<span style="display:flex;justify-content:space-between;align-items:center;gap:8px"><span style="width:48px;height:48px;border-radius:14px;background:#e8f2fe;color:#0071e3;display:flex;align-items:center;justify-content:center"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ c.d }}"></path></svg></span><span style="font-size:11px;font-weight:700;letter-spacing:.08em;color:#0071e3;background:#e8f2fe;border-radius:999px;padding:4px 10px">{{ c.tag }}</span></span>
<span style="font-size:19px;font-weight:700;letter-spacing:-.01em">{{ c.name }}</span>
<span style="font-size:14px;color:#6e6e73;line-height:1.5;flex:1">{{ c.desc }}</span>
<span style="font-size:14px;font-weight:700;color:#0071e3">Open →</span></a></div></sc-for>
</div></main></sc-if>
<sc-if value="{{ isCrop }}" hint-placeholder-val="{{ true }}">
<main style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr));gap:24px;padding:20px clamp(14px,4vw,32px) 40px;max-width:1200px;width:100%;box-sizing:border-box;margin:0 auto;align-items:start">

<section style="display:flex;flex-direction:column;gap:20px">
<div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">{{ cropHead }}</div>
<sc-if value="{{ xTypeToggle }}" hint-placeholder-val="{{ false }}"><div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
<button onClick="{{ pickPhoto }}" style="padding:14px;border-radius:12px;font-size:15px;font-weight:600;cursor:pointer;border:2px solid {{ photoBorder }};background:{{ photoBg }};color:{{ photoFg }}">Passport photo</button>
<button onClick="{{ pickSign }}" style="padding:14px;border-radius:12px;font-size:15px;font-weight:600;cursor:pointer;border:2px solid {{ signBorder }};background:{{ signBg }};color:{{ signFg }}">Signature</button>
</div></sc-if>
<div style="font-size:13px;color:#6e6e73">Format</div>
<div style="display:flex;flex-direction:column;gap:8px">
<sc-for list="{{ presets }}" as="p" hint-placeholder-count="4">
<button onClick="{{ p.pick }}" style="display:flex;justify-content:space-between;gap:12px;text-align:left;padding:10px 12px;border-radius:12px;cursor:pointer;font-size:14px;border:1px solid {{ p.border }};background:{{ p.bg }};color:#1d1d1f">
<span style="font-weight:600">{{ p.name }}</span><span style="color:#6e6e73">{{ p.desc }}</span></button>
</sc-for>
</div>
<div style="font-size:13px;color:#6e6e73">Or enter your own size</div>
<sc-if value="{{ true }}" hint-placeholder-val="{{ true }}">
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px">
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Width px<input type="number" min="20" max="4000" value="{{ cw }}" onChange="{{ setCw }}" style="padding:8px;border:1px solid #d2d2d7;border-radius:9px;font-size:14px;width:100%;box-sizing:border-box"></label>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Height px<input type="number" min="20" max="4000" value="{{ ch }}" onChange="{{ setCh }}" style="padding:8px;border:1px solid #d2d2d7;border-radius:9px;font-size:14px;width:100%;box-sizing:border-box"></label>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Max KB (0 = none)<input type="number" min="0" value="{{ ckb }}" onChange="{{ setCkb }}" style="padding:8px;border:1px solid #d2d2d7;border-radius:9px;font-size:14px;width:100%;box-sizing:border-box"></label>
</div>
</sc-if>
<div style="font-size:13px;color:#1d1d1f;background:#e8f2fe;border-radius:9px;padding:10px 12px">Output: <b>{{ outInfo }}</b></div>
</div>

<div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:12px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">2 · Upload image</div>
<div onClick="{{ openPicker }}" onDragOver="{{ dragOver }}" onDrop="{{ onDrop }}" style="border:2px dashed #c7c7cc;border-radius:12px;padding:28px 16px;text-align:center;cursor:pointer;font-size:14px;color:#6e6e73;background:#f5f5f7">
<div style="font-weight:600;color:#1d1d1f;margin-bottom:4px">{{ uploadTitle }}</div>
<div>Drop a file here or click to browse · JPG, PNG, WebP</div>
</div>
<input type="file" accept="image/*" ref="{{ fileRef }}" onChange="{{ onFile }}" style="display:none">
</div>
</section>

<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:16px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">3 · Adjust &amp; crop</div>
<div style="display:flex;justify-content:center;background:repeating-conic-gradient(#ebebf0 0% 25%,#f5f5f7 0% 50%) 0 0/16px 16px;border-radius:12px;padding:20px">
<div style="position:relative;line-height:0">
<canvas ref="{{ canvasRef }}" width="{{ dispW }}" height="{{ dispH }}" onPointerDown="{{ down }}" onPointerMove="{{ move }}" onPointerUp="{{ up }}" onWheel="{{ wheel }}" style="width:{{ dispW }}px;height:{{ dispH }}px;box-shadow:0 0 0 2px #0071e3,0 6px 20px rgba(0,0,0,.2);cursor:grab;touch-action:none;background:#fff"></canvas>
<sc-if value="{{ noImg }}" hint-placeholder-val="{{ true }}">
<div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;line-height:1.4;font-size:13px;color:#86868b;text-align:center;pointer-events:none;padding:12px">Upload an image to start</div>
</sc-if>
</div>
</div>
<div style="font-size:12px;color:#6e6e73;text-align:center">Drag to move · scroll or use the slider to zoom. The blue frame is the final crop.</div>

<div style="display:flex;align-items:center;gap:10px">
<button onClick="{{ zoomOut }}" aria-label="Zoom out" style="width:44px;height:44px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:22px;cursor:pointer">−</button>
<input type="range" min="1" max="5" step="0.01" value="{{ zoom }}" onChange="{{ setZoom }}" style="flex:1;accent-color:#0071e3">
<button onClick="{{ zoomIn }}" aria-label="Zoom in" style="width:44px;height:44px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:22px;cursor:pointer">+</button>
<div style="width:48px;font-size:13px;color:#6e6e73;text-align:right">{{ zoomPct }}</div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(110px,1fr));gap:8px">
<button onClick="{{ rotL }}" style="padding:11px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:14px;cursor:pointer;min-height:44px">Rotate ⟲ 90°</button>
<button onClick="{{ rotR }}" style="padding:11px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:14px;cursor:pointer;min-height:44px">Rotate ⟳ 90°</button>
<button onClick="{{ doFlip }}" style="padding:11px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:14px;cursor:pointer;min-height:44px">Flip</button>
<button onClick="{{ reset }}" style="padding:11px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:14px;cursor:pointer;min-height:44px">Reset</button>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:14px">
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Fine rotate {{ angleTxt }}<input type="range" min="-30" max="30" step="0.5" value="{{ angle }}" onChange="{{ setAngle }}" style="accent-color:#0071e3"></label>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Brightness {{ bri }}%<input type="range" min="50" max="150" value="{{ bri }}" onChange="{{ setBri }}" style="accent-color:#0071e3"></label>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Contrast {{ con }}%<input type="range" min="50" max="150" value="{{ con }}" onChange="{{ setCon }}" style="accent-color:#0071e3"></label>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Background<input type="color" value="{{ bg }}" onChange="{{ setBg }}" style="width:100%;height:32px;border:1px solid #d2d2d7;border-radius:9px;padding:2px;background:#fff"></label>
</div>

<button onClick="{{ download }}" style="padding:14px;border-radius:12px;border:0;background:{{ dlBg }};color:#fff;font-size:16px;font-weight:700;cursor:pointer;min-height:48px">Download JPG</button>
<div style="font-size:13px;color:#6e6e73;min-height:18px">{{ status }}</div>
</section>
</main>
</sc-if>
<sc-if value="{{ isPrint }}" hint-placeholder-val="{{ false }}">
<main style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr));gap:24px;padding:20px clamp(14px,4vw,32px) 40px;max-width:1200px;width:100%;box-sizing:border-box;margin:0 auto;align-items:start">
<section style="display:flex;flex-direction:column;gap:20px">
<div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">1 · Name on each photo</div>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Name<input type="text" value="{{ pname }}" onInput="{{ setName }}" placeholder="e.g. RAHUL KUMAR" style="padding:10px;border:1px solid #d2d2d7;border-radius:9px;font-size:15px;width:100%;box-sizing:border-box"></label>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Date (optional)<input type="text" value="{{ pdate }}" onInput="{{ setDate }}" placeholder="e.g. 05-10-2026" style="padding:10px;border:1px solid #d2d2d7;border-radius:9px;font-size:15px;width:100%;box-sizing:border-box"></label>
</div>
<div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">2 · Sheet layout</div>
<div style="font-size:13px;color:#6e6e73">Photos per sheet</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(90px,1fr));gap:10px">
<sc-for list="{{ counts }}" as="c" hint-placeholder-count="7">
<button onClick="{{ c.pick }}" style="padding:12px 6px;border-radius:12px;font-size:15px;font-weight:600;cursor:pointer;min-height:44px;border:2px solid {{ c.border }};background:{{ c.bg }};color:{{ c.fg }}">{{ c.label }}</button>
</sc-for>
</div>
<div style="font-size:12px;color:#6e6e73">Standard sizes: 8/16/24 → 35×45 mm · 32/40 → 25×35 mm · 48 → 20×25 mm. Gaps are equal in rows and columns. Full A4 uses the size set below.</div>
<div style="font-size:13px;color:#6e6e73">Paper</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
<button onClick="{{ paper46 }}" style="padding:12px;border-radius:12px;font-size:15px;font-weight:600;cursor:pointer;border:2px solid {{ p46b }};background:{{ p46bg }};color:{{ p46fg }}">4×6 in</button>
<button onClick="{{ paperA4 }}" style="padding:12px;border-radius:12px;font-size:15px;font-weight:600;cursor:pointer;border:2px solid {{ pa4b }};background:{{ pa4bg }};color:{{ pa4fg }}">A4</button>
</div>
<div style="font-size:13px;color:#6e6e73">Full A4 photo size</div>
<div style="display:flex;flex-direction:column;gap:8px">
<sc-for list="{{ sizes }}" as="z" hint-placeholder-count="3">
<button onClick="{{ z.pick }}" style="display:flex;justify-content:space-between;gap:12px;text-align:left;padding:10px 12px;border-radius:12px;cursor:pointer;font-size:14px;border:1px solid {{ z.border }};background:{{ z.bg }};color:#1d1d1f"><span style="font-weight:600">{{ z.name }}</span><span style="color:#6e6e73">{{ z.desc }}</span></button>
</sc-for>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Width mm<input type="number" min="15" max="100" step="0.5" value="{{ psw }}" onChange="{{ setPsw }}" style="padding:8px;border:1px solid #d2d2d7;border-radius:9px;font-size:14px;width:100%;box-sizing:border-box"></label>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Height mm<input type="number" min="15" max="100" step="0.5" value="{{ psh }}" onChange="{{ setPsh }}" style="padding:8px;border:1px solid #d2d2d7;border-radius:9px;font-size:14px;width:100%;box-sizing:border-box"></label>
</div>
<label style="display:flex;align-items:center;gap:10px;font-size:14px;cursor:pointer;min-height:32px"><input type="checkbox" checked="{{ pguides }}" onChange="{{ togGuides }}" style="width:18px;height:18px;accent-color:#0071e3">Show cutting lines</label>
</div>
<div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:12px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">3 · Photo</div>
<div onClick="{{ openPPicker }}" onDragOver="{{ dragOver }}" onDrop="{{ onDrop }}" style="border:2px dashed #c7c7cc;border-radius:12px;padding:22px 16px;text-align:center;cursor:pointer;font-size:14px;color:#6e6e73;background:#f5f5f7"><div style="font-weight:600;color:#1d1d1f;margin-bottom:4px">{{ uploadTitle }}</div><div>Drop a file or click to browse</div></div>
<input type="file" accept="image/*" ref="{{ pfileRef }}" onChange="{{ onFile }}" style="display:none">
<button onClick="{{ matchCropper }}" style="padding:11px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:14px;cursor:pointer;min-height:44px">Crop this photo to exactly {{ lpw }}×{{ lph }} mm →</button>
<div style="font-size:12px;color:#6e6e73">Zoom, move, rotate and brightness set in the crop tab are used on the sheet.</div>
</div>
</section>
<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px;position:sticky;top:12px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">Sheet preview</div>
<div style="background:#e5e5ea;border-radius:12px;padding:16px;display:flex;justify-content:center">
<canvas ref="{{ prevRef }}" style="width:100%;max-width:520px;height:auto;background:#fff;box-shadow:0 4px 16px rgba(0,0,0,.2)"></canvas>
</div>
<div style="font-size:13px;background:#e8f2fe;border-radius:9px;padding:10px 12px;line-height:1.5">{{ sheetInfo }}</div>
<div style="font-size:13px;color:#c93400;min-height:0">{{ warn }}</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
<button onClick="{{ printSheet }}" style="padding:14px;border-radius:12px;border:0;background:#0071e3;color:#fff;font-size:16px;font-weight:700;cursor:pointer;min-height:48px">Print sheet</button>
<button onClick="{{ dlSheet }}" style="padding:14px;border-radius:12px;border:2px solid #0071e3;background:#fff;color:#0071e3;font-size:16px;font-weight:700;cursor:pointer;min-height:48px">Download JPG</button>
</div>
<div style="font-size:12px;color:#6e6e73;line-height:1.5">Shop tip: in the print dialog set scale to <b>100% / Actual size</b> (not "Fit to page"), margins <b>None</b>, and use glossy photo paper for 4×6.</div>
</section>
</main>
</sc-if>
<sc-if value="{{ isA4 }}" hint-placeholder-val="{{ false }}">
<main style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr));gap:24px;padding:20px clamp(14px,4vw,32px) 40px;max-width:1200px;width:100%;box-sizing:border-box;margin:0 auto;align-items:start">
<section style="display:flex;flex-direction:column;gap:20px">
<div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">1 · Choose image</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
<button onClick="{{ viewSingle }}" style="padding:11px;border-radius:12px;font-size:14px;font-weight:600;cursor:pointer;min-height:44px;border:2px solid {{ vsb }};background:{{ vsbg }};color:{{ vsfg }}">Single image</button>
<button onClick="{{ viewId }}" style="padding:11px;border-radius:12px;font-size:14px;font-weight:600;cursor:pointer;min-height:44px;border:2px solid {{ vib }};background:{{ vibg }};color:{{ vifg }}">ID card · front &amp; back</button>
<button onClick="{{ viewHalf }}" style="grid-column:1/-1;padding:11px;border-radius:12px;font-size:14px;font-weight:600;cursor:pointer;min-height:44px;border:2px solid {{ vhb }};background:{{ vhbg }};color:{{ vhfg }}">Half &amp; half · two images on one A4</button>
</div>
<sc-if value="{{ aSingle }}" hint-placeholder-val="{{ true }}"><div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
<button onClick="{{ aUpload }}" style="padding:16px 12px;border-radius:12px;font-size:15px;font-weight:600;cursor:pointer;text-align:left;border:2px solid {{ aUb }};background:{{ aUbg }};color:#1d1d1f">Upload from device<div style="font-size:12px;font-weight:400;color:#6e6e73;margin-top:4px">{{ aUname }}</div></button>
<button onClick="{{ aCrop }}" style="padding:16px 12px;border-radius:12px;font-size:15px;font-weight:600;cursor:pointer;text-align:left;border:2px solid {{ aCb }};background:{{ aCbg }};color:#1d1d1f">Use cropped image<div style="font-size:12px;font-weight:400;color:#6e6e73;margin-top:4px">{{ aCnote }}</div></button>
</div>
<input type="file" accept="image/*" ref="{{ afileRef }}" onChange="{{ onAFile }}" style="display:none"></sc-if>
<sc-if value="{{ aId }}" hint-placeholder-val="{{ false }}"><div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
<button onClick="{{ pickFront }}" style="padding:16px 12px;border-radius:12px;font-size:15px;font-weight:600;cursor:pointer;text-align:left;border:2px solid {{ fb }};background:{{ fbg }};color:#1d1d1f">Front side<div style="font-size:12px;font-weight:400;color:#6e6e73;margin-top:4px">{{ fname }}</div></button>
<button onClick="{{ pickBack }}" style="padding:16px 12px;border-radius:12px;font-size:15px;font-weight:600;cursor:pointer;text-align:left;border:2px solid {{ bb }};background:{{ bbg }};color:#1d1d1f">Back side<div style="font-size:12px;font-weight:400;color:#6e6e73;margin-top:4px">{{ bname }}</div></button>
</div>
<input type="file" accept="image/*" ref="{{ ffileRef }}" onChange="{{ onFFile }}" style="display:none">
<input type="file" accept="image/*" ref="{{ bfileRef }}" onChange="{{ onBFile }}" style="display:none"></sc-if>
<sc-if value="{{ aHalf }}" hint-placeholder-val="{{ false }}"><div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
<button onClick="{{ hUp0 }}" style="padding:16px 12px;border-radius:12px;font-size:15px;font-weight:600;cursor:pointer;text-align:left;border:2px solid {{ hb0 }};background:{{ hbg0 }};color:#1d1d1f">Top half<div style="font-size:12px;font-weight:400;color:#6e6e73;margin-top:4px">{{ hn0 }}</div></button>
<button onClick="{{ hUp1 }}" style="padding:16px 12px;border-radius:12px;font-size:15px;font-weight:600;cursor:pointer;text-align:left;border:2px solid {{ hb1 }};background:{{ hbg1 }};color:#1d1d1f">Bottom half<div style="font-size:12px;font-weight:400;color:#6e6e73;margin-top:4px">{{ hn1 }}</div></button>
</div>
<button onClick="{{ hSame }}" style="padding:10px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:14px;cursor:pointer;min-height:44px">Use top image on both halves</button>
<input type="file" accept="image/*" ref="{{ hRef0 }}" onChange="{{ hFile0 }}" style="display:none">
<input type="file" accept="image/*" ref="{{ hRef1 }}" onChange="{{ hFile1 }}" style="display:none"></sc-if>
</div>
<sc-if value="{{ aSingle }}" hint-placeholder-val="{{ true }}"><div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">2 · Page setup</div>
<div style="font-size:13px;color:#6e6e73">Image size on page</div>
<div style="display:flex;flex-direction:column;gap:8px">
<sc-for list="{{ aModes }}" as="o" hint-placeholder-count="3">
<button onClick="{{ o.pick }}" style="display:flex;justify-content:space-between;gap:12px;text-align:left;padding:10px 12px;border-radius:12px;cursor:pointer;font-size:14px;border:1px solid {{ o.border }};background:{{ o.bg }};color:#1d1d1f"><span style="font-weight:600">{{ o.name }}</span><span style="color:#6e6e73">{{ o.desc }}</span></button>
</sc-for>
</div>
<sc-if value="{{ aCustom }}" hint-placeholder-val="{{ false }}">
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Width on paper (mm) — height follows the image shape<input type="number" min="10" max="297" value="{{ aw }}" onChange="{{ setAw }}" style="padding:8px;border:1px solid #d2d2d7;border-radius:9px;font-size:14px;width:100%;box-sizing:border-box"></label>
</sc-if>
<div style="font-size:13px;color:#6e6e73">Orientation</div>
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px">
<sc-for list="{{ aOrients }}" as="o" hint-placeholder-count="3">
<button onClick="{{ o.pick }}" style="padding:10px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:2px solid {{ o.border }};background:{{ o.bg }};color:{{ o.fg }}">{{ o.name }}</button>
</sc-for>
</div>
<div style="font-size:13px;color:#6e6e73">Page margin</div>
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px">
<sc-for list="{{ aMargins }}" as="o" hint-placeholder-count="4">
<button onClick="{{ o.pick }}" style="padding:10px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:2px solid {{ o.border }};background:{{ o.bg }};color:{{ o.fg }}">{{ o.name }}</button>
</sc-for>
</div>
</div>
</sc-if><sc-if value="{{ aId }}" hint-placeholder-val="{{ false }}"><div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">2 · Card setup</div>
<div style="font-size:13px;color:#6e6e73;line-height:1.5">Front is printed on top, back below it, centred on one A4 page.</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Card width mm (ID card = 85.6)<input type="number" min="40" max="190" step="0.1" value="{{ idw }}" onChange="{{ setIdw }}" style="padding:8px;border:1px solid #d2d2d7;border-radius:9px;font-size:14px;width:100%;box-sizing:border-box"></label>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Card height mm (ID card = 54)<input type="number" min="30" max="130" step="0.1" value="{{ idh }}" onChange="{{ setIdh }}" style="padding:8px;border:1px solid #d2d2d7;border-radius:9px;font-size:14px;width:100%;box-sizing:border-box"></label>
</div>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Gap between front and back (mm)<input type="number" min="0" max="100" value="{{ idgap }}" onChange="{{ setIdgap }}" style="padding:8px;border:1px solid #d2d2d7;border-radius:9px;font-size:14px;width:100%;box-sizing:border-box"></label>
<label style="display:flex;align-items:center;gap:10px;font-size:14px;cursor:pointer;min-height:32px"><input type="checkbox" checked="{{ idGuides }}" onChange="{{ togIdGuides }}" style="width:18px;height:18px;accent-color:#0071e3">Show cutting border</label>
</div></sc-if><sc-if value="{{ aHalf }}" hint-placeholder-val="{{ false }}"><div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">2 · Adjust image</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
<sc-for list="{{ hSlots }}" as="o" hint-placeholder-count="2"><button onClick="{{ o.pick }}" style="padding:10px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:2px solid {{ o.border }};background:{{ o.bg }};color:{{ o.fg }}">{{ o.name }}</button></sc-for>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
<sc-for list="{{ hModes }}" as="o" hint-placeholder-count="2"><button onClick="{{ o.pick }}" style="padding:10px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:2px solid {{ o.border }};background:{{ o.bg }};color:{{ o.fg }}">{{ o.name }}</button></sc-for>
</div>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Zoom {{ hzPct }}<input type="range" min="0.5" max="4" step="0.01" value="{{ hz }}" onChange="{{ setHz }}" style="accent-color:#0071e3"></label>
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px">
<button onClick="{{ hRotL }}" style="padding:10px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:1px solid #d2d2d7;background:#fff">Rotate ⟲</button>
<button onClick="{{ hRotR }}" style="padding:10px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:1px solid #d2d2d7;background:#fff">Rotate ⟳</button>
<button onClick="{{ hReset }}" style="padding:10px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:1px solid #d2d2d7;background:#fff">Reset</button>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Brightness {{ hbri }}%<input type="range" min="50" max="150" value="{{ hbri }}" onChange="{{ setHbri }}" style="accent-color:#0071e3"></label>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Contrast {{ hcon }}%<input type="range" min="50" max="150" value="{{ hcon }}" onChange="{{ setHcon }}" style="accent-color:#0071e3"></label>
</div>
<div style="font-size:12px;color:#6e6e73">Drag an image on the preview to move it.</div>
<div style="font-size:13px;color:#6e6e73">Page margin</div>
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px">
<sc-for list="{{ hMargins }}" as="o" hint-placeholder-count="4"><button onClick="{{ o.pick }}" style="padding:10px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:2px solid {{ o.border }};background:{{ o.bg }};color:{{ o.fg }}">{{ o.name }}</button></sc-for>
</div>
</div>
<div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:12px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">3 · Scan before print</div>
<div style="display:flex;flex-direction:column;gap:8px">
<sc-for list="{{ hScans }}" as="o" hint-placeholder-count="4"><button onClick="{{ o.pick }}" style="display:flex;justify-content:space-between;gap:12px;text-align:left;padding:10px 12px;border-radius:12px;cursor:pointer;font-size:14px;border:1px solid {{ o.border }};background:{{ o.bg }};color:#1d1d1f"><span style="font-weight:600">{{ o.name }}</span><span style="color:#6e6e73">{{ o.desc }}</span></button></sc-for>
</div>
<div style="font-size:12px;color:#6e6e73">Scan cleans the background, evens out light and sharpens text. Printing and download use the scanned look.</div>
</div></sc-if></section>
<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px;position:sticky;top:12px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">A4 preview</div>
<sc-if value="{{ hScanOn }}" hint-placeholder-val="{{ false }}"><div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
<button onClick="{{ showScan }}" style="padding:10px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:2px solid #0071e3;background:{{ ssbg }};color:{{ ssfg }}">Scanned</button>
<button onClick="{{ showOrig }}" style="padding:10px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:2px solid #0071e3;background:{{ sobg }};color:{{ sofg }}">Original</button>
</div></sc-if>
<div style="background:#e5e5ea;border-radius:12px;padding:16px;display:flex;justify-content:center">
<canvas ref="{{ aprevRef }}" onPointerDown="{{ aDown }}" onPointerMove="{{ aMove }}" onPointerUp="{{ aUp }}" style="width:100%;max-width:520px;height:auto;background:#fff;box-shadow:0 4px 16px rgba(0,0,0,.2);touch-action:{{ aTouch }}"></canvas>
</div>
<div style="font-size:13px;background:#e8f2fe;border-radius:9px;padding:10px 12px;line-height:1.5">{{ aInfo }}</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
<button onClick="{{ aPrint }}" style="padding:14px;border-radius:12px;border:0;background:#0071e3;color:#fff;font-size:16px;font-weight:700;cursor:pointer;min-height:48px">Print A4</button>
<button onClick="{{ aDl }}" style="padding:14px;border-radius:12px;border:2px solid #0071e3;background:#fff;color:#0071e3;font-size:16px;font-weight:700;cursor:pointer;min-height:48px">Download JPG</button>
</div>
<div style="font-size:12px;color:#6e6e73;line-height:1.5">In the print dialog choose paper <b>A4</b>, scale <b>100% / Actual size</b>, margins <b>None</b>.</div>
</section>
</main>
</sc-if>
<sc-if value="{{ isHindi }}" hint-placeholder-val="{{ false }}">
<main style="display:flex;flex-direction:column;gap:20px;padding:20px clamp(14px,4vw,32px) 40px;max-width:1200px;width:100%;box-sizing:border-box;margin:0 auto">
<div role="tablist" style="display:flex;gap:4px;padding:4px;background:#f2f2f7;border-radius:12px;align-self:flex-start;max-width:100%"><sc-for list="{{ hDirs }}" as="o" hint-placeholder-count="2"><button onClick="{{ o.pick }}" style="padding:10px 16px;border:0;border-radius:9px;font-size:15px;font-weight:700;cursor:pointer;min-height:44px;background:{{ o.bg }};color:{{ o.fg }}">{{ o.name }}</button></sc-for></div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr));gap:20px">
<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:12px">
<div style="display:flex;align-items:center;justify-content:space-between;gap:8px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">{{ hLblIn }}</div><div style="display:flex;gap:8px"><button onClick="{{ hCopyIn }}" aria-label="Copy" title="Copy" style="width:36px;height:36px;padding:0;border:1px solid #d2d2d7;border-radius:12px;background:#fff;color:#0071e3;cursor:pointer;display:flex;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 9h11v11H9zM5 15H4V4h11v1"></path></svg></button><button onClick="{{ hClearIn }}" aria-label="Empty" title="Empty" style="width:36px;height:36px;padding:0;border:1px solid #d2d2d7;border-radius:12px;background:#fff;color:#0071e3;cursor:pointer;display:flex;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"></path></svg></button></div></div>
<textarea value="{{ hin }}" onInput="{{ onHin }}" placeholder="{{ hPh }}" style="min-height:280px;padding:14px;border:1px solid #d2d2d7;border-radius:12px;font-size:18px;line-height:1.5;resize:vertical;width:100%;box-sizing:border-box;font-family:inherit"></textarea>
<sc-if value="{{ hHasWords }}" hint-placeholder-val="{{ false }}"><div style="background:#f5f5f7;border:1px solid #d2d2d7;border-radius:12px;padding:12px;display:flex;flex-direction:column;gap:10px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">Choose the right word</div>
<div style="font-size:12px;color:#6e6e73">Tap a word, then choose the right spelling for “{{ hActLbl }}”.</div>
<div style="display:flex;flex-wrap:wrap;gap:8px"><sc-for list="{{ hChips }}" as="c" hint-placeholder-count="3"><button onClick="{{ c.pick }}" style="padding:8px 14px;border-radius:12px;cursor:pointer;font-size:20px;min-height:44px;font-family:'Noto Sans Devanagari',Mangal,sans-serif;border:2px solid {{ c.border }};background:{{ c.bg }};color:{{ c.fg }}">{{ c.hi }}</button></sc-for></div>
<div style="display:flex;flex-wrap:wrap;gap:8px"><sc-for list="{{ hCands }}" as="c" hint-placeholder-count="4"><button onClick="{{ c.pick }}" style="padding:8px 14px;border-radius:12px;cursor:pointer;font-size:20px;min-height:44px;font-family:'Noto Sans Devanagari',Mangal,sans-serif;color:#1d1d1f;border:1px solid {{ c.border }};background:{{ c.bg }}">{{ c.x }}</button></sc-for></div>
</div></sc-if>
<div style="font-size:12px;color:#6e6e73;line-height:1.5">Type Hindi words in English letters; spellings come from an online Hindi dictionary (offline rules are used if it can’t be reached). Put English words inside curly brackets, like <b>&#123;school&#125;</b>, to keep them as they are.</div>
</section>
<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:12px">
<div style="display:flex;align-items:center;justify-content:space-between;gap:8px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">{{ hLblOut }}</div><div style="display:flex;gap:8px"><button onClick="{{ hCopyOut }}" aria-label="Copy" title="Copy" style="width:36px;height:36px;padding:0;border:1px solid #d2d2d7;border-radius:12px;background:#fff;color:#0071e3;cursor:pointer;display:flex;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 9h11v11H9zM5 15H4V4h11v1"></path></svg></button><button onClick="{{ hClearOut }}" aria-label="Empty" title="Empty" style="width:36px;height:36px;padding:0;border:1px solid #d2d2d7;border-radius:12px;background:#fff;color:#0071e3;cursor:pointer;display:flex;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"></path></svg></button></div></div>
<textarea value="{{ hout }}" onInput="{{ onHout }}" ref="{{ houtRef }}" placeholder="हिन्दी यहाँ दिखेगी" style="min-height:280px;padding:14px;border:1px solid #d2d2d7;border-radius:12px;resize:vertical;width:100%;box-sizing:border-box;font-size:{{ hfs }}px;line-height:{{ hlh }};font-weight:{{ hfw }};text-align:{{ hal }};font-family:{{ hff }}"></textarea>
<div style="font-size:12px;color:#6e6e73">{{ hCount }}</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:10px">
<button onClick="{{ hCopy }}" style="padding:14px;border-radius:12px;border:0;background:#0071e3;color:#fff;font-size:16px;font-weight:700;cursor:pointer;min-height:48px">{{ hCopyLbl }}</button>
<button onClick="{{ hTxt }}" style="padding:14px;border-radius:12px;border:2px solid #0071e3;background:#fff;color:#0071e3;font-size:16px;font-weight:700;cursor:pointer;min-height:48px">Download .txt</button>
<button onClick="{{ hClear }}" style="padding:14px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:16px;cursor:pointer;min-height:48px">Clear</button>
</div>
<label style="display:flex;align-items:center;gap:10px;font-size:14px;cursor:pointer;min-height:32px"><input type="checkbox" checked="{{ hAuto }}" onChange="{{ togAuto }}" style="width:18px;height:18px;accent-color:#0071e3">Copy automatically as I type</label>
<div style="border-top:1px solid #e5e5ea;padding-top:14px;display:flex;flex-direction:column;gap:12px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">Font &amp; style</div>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Font<select onChange="{{ setHfont }}" value="{{ hfont }}" style="padding:10px;border:1px solid #d2d2d7;border-radius:9px;font-size:15px;background:#fff"><sc-for list="{{ hFonts }}" as="o" hint-placeholder-count="3"><option value="{{ o.name }}">{{ o.name }}</option></sc-for></select></label>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Size {{ hfs }} px<input type="range" min="14" max="64" value="{{ hfs }}" onChange="{{ setHfs }}" style="accent-color:#0071e3"></label>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Line spacing {{ hlh }}<input type="range" min="1.2" max="2.4" step="0.1" value="{{ hlh }}" onChange="{{ setHlh }}" style="accent-color:#0071e3"></label>
</div>
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px">
<button onClick="{{ togBold }}" style="padding:10px;border-radius:12px;cursor:pointer;font-size:15px;font-weight:700;min-height:44px;border:2px solid #0071e3;background:{{ boldBg }};color:{{ boldFg }}">Bold</button>
<sc-for list="{{ hAligns }}" as="o" hint-placeholder-count="3"><button onClick="{{ o.pick }}" style="padding:10px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:2px solid #0071e3;background:{{ o.bg }};color:{{ o.fg }}">{{ o.name }}</button></sc-for>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
<button onClick="{{ hCopyRich }}" style="padding:12px;border-radius:12px;border:1px solid #0071e3;background:#fff;color:#0071e3;font-size:14px;font-weight:700;cursor:pointer;min-height:44px">{{ hRichLbl }}</button>
<button onClick="{{ hPrint }}" style="padding:12px;border-radius:12px;border:1px solid #0071e3;background:#fff;color:#0071e3;font-size:14px;font-weight:700;cursor:pointer;min-height:44px">Print / Save PDF</button>
</div>
<div style="font-size:12px;color:#6e6e73;line-height:1.5">“Copy with style” keeps the font when you paste into Word or Google Docs. Fonts only change how it looks here and in print — plain copy pastes text that uses the font of the place you paste into.</div>
</div>
</section>
</div>

<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:12px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">Typing guide</div>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:8px">
<sc-for list="{{ hGuide }}" as="g" hint-placeholder-count="12"><div style="display:flex;justify-content:space-between;gap:8px;padding:8px 10px;background:#f5f5f7;border:1px solid #e5e5ea;border-radius:9px;font-size:14px"><span style="color:#6e6e73">{{ g.k }}</span><span style="font-size:17px;font-family:'Noto Sans Devanagari',Mangal,sans-serif">{{ g.v }}</span></div></sc-for>
</div>
</section>
</main>
</sc-if>
<sc-if value="{{ isComp }}" hint-placeholder-val="{{ false }}">
<main style="display:flex;flex-wrap:wrap;gap:20px;align-items:flex-start;padding:20px clamp(14px,4vw,32px) 40px;max-width:1200px;width:100%;box-sizing:border-box;margin:0 auto">
<input type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple="{{ true }}" ref="{{ cFileRef }}" onChange="{{ onCFiles }}" style="display:none">
<section style="flex:1 1 440px;min-width:0;display:flex;flex-direction:column;gap:16px">
<sc-if value="{{ cNone }}" hint-placeholder-val="{{ true }}"><div onClick="{{ openC }}" onDragOver="{{ dragOver }}" onDrop="{{ onCDrop }}" style="border:2px dashed #c7c7cc;border-radius:20px;padding:clamp(36px,8vw,72px) 20px;text-align:center;cursor:pointer;background:#f5f5f7;display:flex;flex-direction:column;align-items:center;gap:14px">
<span style="width:64px;height:64px;border-radius:18px;background:#e8f2fe;color:#0071e3;display:flex;align-items:center;justify-content:center"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V4M7 9l5-5 5 5M4 20h16"></path></svg></span>
<div style="font-size:22px;font-weight:800;letter-spacing:-.02em">Drop images here</div>
<div style="font-size:14px;color:#6e6e73">or</div>
<span style="padding:14px 28px;border-radius:10px;background:#0071e3;color:#fff;font-size:16px;font-weight:700;min-height:48px;box-sizing:border-box;display:flex;align-items:center">Choose images</span>
<div style="display:flex;flex-wrap:wrap;gap:8px;justify-content:center"><span style="font-size:12px;font-weight:700;padding:4px 10px;border-radius:999px;background:#e8f2fe;color:#0071e3">JPG</span><span style="font-size:12px;font-weight:700;padding:4px 10px;border-radius:999px;background:#e8f2fe;color:#0071e3">JPEG</span><span style="font-size:12px;font-weight:700;padding:4px 10px;border-radius:999px;background:#e8f2fe;color:#0071e3">PNG</span><span style="font-size:12px;font-weight:700;padding:4px 10px;border-radius:999px;background:#e8f2fe;color:#0071e3">WebP</span></div>
<div style="font-size:13px;color:#6e6e73">Up to 10 images · 10 MB each · nothing is uploaded</div>
</div></sc-if>
<sc-if value="{{ cHas }}" hint-placeholder-val="{{ false }}"><div onDragOver="{{ dragOver }}" onDrop="{{ onCDrop }}" style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px">
<div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap"><div><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">Your images</div><div style="font-size:14px;color:#6e6e73;margin-top:4px">{{ cCount }}</div></div>
<div style="display:flex;gap:8px"><button onClick="{{ openC }}" style="display:{{ cAddDisp }};padding:10px 16px;border-radius:12px;border:2px solid #0071e3;background:#fff;color:#0071e3;font-size:14px;font-weight:700;cursor:pointer;min-height:44px">+ Add more</button><button onClick="{{ cClear }}" style="padding:10px 16px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;color:#1d1d1f;font-size:14px;font-weight:600;cursor:pointer;min-height:44px">Clear all</button></div></div>
<div style="display:{{ cDoneDisp }};background:#e9f7ee;border:1px solid #c6ebd0;border-radius:12px;padding:14px;flex-direction:column;gap:10px">
<div style="display:flex;align-items:baseline;gap:10px;flex-wrap:wrap"><span style="font-size:28px;font-weight:800;color:#248a3d;letter-spacing:-.02em">{{ cSavedBig }}</span><span style="font-size:14px;color:#1d1d1f">{{ cSavedTxt }}</span></div>
<button onClick="{{ cAll }}" style="padding:14px;border-radius:10px;border:0;background:#248a3d;color:#fff;font-size:16px;font-weight:700;cursor:pointer;min-height:48px">{{ cAllLbl }}</button></div>
<div style="display:flex;flex-direction:column;gap:10px">
<sc-for list="{{ cItems }}" as="it" hint-placeholder-count="0"><div style="display:grid;grid-template-columns:56px minmax(0,1fr) auto;gap:12px;align-items:center;padding:10px;border:1px solid #e5e5ea;border-radius:12px;background:#fff">
<div style="{{ it.thumbStyle }}"></div>
<div style="min-width:0;display:flex;flex-direction:column;gap:5px"><div style="font-size:14px;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ it.name }}</div><div style="font-size:13px;color:#6e6e73">{{ it.meta }}</div><div style="height:6px;background:#e5e5ea;border-radius:999px;overflow:hidden"><div style="width:{{ it.bar }};height:100%;background:{{ it.barCol }};transition:width .4s"></div></div></div>
<div style="display:flex;align-items:center;gap:8px"><span style="font-size:12px;font-weight:700;padding:4px 10px;border-radius:999px;white-space:nowrap;background:{{ it.badgeBg }};color:{{ it.badgeFg }}">{{ it.badge }}</span><button onClick="{{ it.dl }}" aria-label="Download" title="Download" style="display:{{ it.dlDisp }};width:40px;height:40px;padding:0;border-radius:12px;border:0;background:#0071e3;color:#fff;cursor:pointer;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v12M7 11l5 5 5-5M4 20h16"></path></svg></button><button onClick="{{ it.rm }}" aria-label="Remove" title="Remove" style="width:40px;height:40px;padding:0;border-radius:12px;border:1px solid #d2d2d7;background:#fff;color:#6e6e73;font-size:20px;cursor:pointer">×</button></div>
</div></sc-for></div></div></sc-if>
</section>
<aside style="flex:0 1 340px;min-width:min(100%,300px);display:flex;flex-direction:column;gap:16px;position:sticky;top:90px">
<sc-if value="{{ cNone }}" hint-placeholder-val="{{ true }}"><div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">How it works</div>
<div style="display:flex;gap:12px;align-items:flex-start"><span style="flex:none;width:28px;height:28px;border-radius:50%;background:#e8f2fe;color:#0071e3;font-weight:800;display:flex;align-items:center;justify-content:center">1</span><div style="font-size:14px;line-height:1.5"><b>Add up to 10 images</b><br><span style="color:#6e6e73">Drop them or choose from your device.</span></div></div>
<div style="display:flex;gap:12px;align-items:flex-start"><span style="flex:none;width:28px;height:28px;border-radius:50%;background:#e8f2fe;color:#0071e3;font-weight:800;display:flex;align-items:center;justify-content:center">2</span><div style="font-size:14px;line-height:1.5"><b>Pick type and quality</b><br><span style="color:#6e6e73">JPG, JPEG, PNG or WebP.</span></div></div>
<div style="display:flex;gap:12px;align-items:flex-start"><span style="flex:none;width:28px;height:28px;border-radius:50%;background:#e8f2fe;color:#0071e3;font-weight:800;display:flex;align-items:center;justify-content:center">3</span><div style="font-size:14px;line-height:1.5"><b>Compress and download</b><br><span style="color:#6e6e73">Files stay on your device. Metadata is removed.</span></div></div></div></sc-if>
<sc-if value="{{ cHas }}" hint-placeholder-val="{{ false }}"><div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px">
<div><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">Output type</div></div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px"><sc-for list="{{ cFmts }}" as="o" hint-placeholder-count="4"><button onClick="{{ o.pick }}" style="text-align:left;padding:10px 12px;border-radius:10px;cursor:pointer;display:flex;flex-direction:column;gap:2px;min-height:56px;border:2px solid {{ o.border }};background:{{ o.bg }};color:{{ o.fg }}"><span style="font-size:15px;font-weight:700">{{ o.name }}</span><span style="font-size:11.5px;opacity:.85;line-height:1.3">{{ o.desc }}</span></button></sc-for></div>
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">Quality</div>
<div style="display:flex;flex-direction:column;gap:8px"><sc-for list="{{ cQuals }}" as="o" hint-placeholder-count="3"><button onClick="{{ o.pick }}" style="display:flex;justify-content:space-between;align-items:center;gap:8px;padding:10px 12px;border-radius:10px;cursor:pointer;min-height:44px;border:2px solid {{ o.border }};background:{{ o.bg }};color:#1d1d1f"><span style="font-size:15px;font-weight:700">{{ o.name }}</span><span style="font-size:12.5px;color:#6e6e73">{{ o.desc }}</span></button></sc-for></div>
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">Resize (optional)</div>
<div style="display:flex;flex-wrap:wrap;gap:8px"><sc-for list="{{ cSizes }}" as="o" hint-placeholder-count="5"><button onClick="{{ o.pick }}" style="padding:8px 12px;border-radius:999px;cursor:pointer;font-size:13px;font-weight:600;min-height:40px;border:2px solid {{ o.border }};background:{{ o.bg }};color:{{ o.fg }}">{{ o.name }}</button></sc-for></div>
<button onClick="{{ togAdv }}" style="background:none;border:0;padding:0;text-align:left;font-size:13px;font-weight:700;color:#0071e3;cursor:pointer;min-height:32px">{{ cAdvLbl }}</button>
<div style="display:{{ cAdvDisp }};flex-direction:column;gap:12px;padding:12px;background:#f5f5f7;border-radius:10px">
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Quality {{ cq }}%<input type="range" min="30" max="100" value="{{ cq }}" onChange="{{ setCq }}" style="accent-color:#0071e3"></label>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Longest side limit, px (0 = original)<input type="number" min="0" max="10000" value="{{ cmax }}" onChange="{{ setCmax }}" style="padding:8px;border:1px solid #d2d2d7;border-radius:9px;font-size:14px;width:100%;box-sizing:border-box"></label></div>
<div style="font-size:12px;color:#6e6e73;line-height:1.5">{{ cqNote }} {{ cFmtNote }}</div>
<button onClick="{{ cCompress }}" style="padding:16px;border-radius:10px;border:0;background:{{ cBtnBg }};color:#fff;font-size:17px;font-weight:700;cursor:{{ cBtnCur }};min-height:52px">{{ cCompLbl }}</button>
</div></sc-if>
</aside>
</main>
</sc-if>
<sc-if value="{{ isVid }}" hint-placeholder-val="{{ false }}">
<main style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr));gap:24px;padding:20px clamp(14px,4vw,32px) 40px;max-width:1200px;width:100%;box-sizing:border-box;margin:0 auto;align-items:start">
<section style="display:flex;flex-direction:column;gap:20px">
<div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:12px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">1 · Add videos</div>
<div onClick="{{ openV }}" onDragOver="{{ dragOver }}" onDrop="{{ onVDrop }}" style="border:2px dashed #c7c7cc;border-radius:12px;padding:28px 16px;text-align:center;cursor:pointer;font-size:14px;color:#6e6e73;background:#f5f5f7"><div style="font-weight:600;color:#1d1d1f;margin-bottom:4px">Choose videos</div><div>Drop files here or click · MP4, MOV, MKV, WebM, AVI</div></div>
<input type="file" accept="video/*,.mkv,.avi,.mov" multiple="{{ true }}" ref="{{ vFileRef }}" onChange="{{ onVFiles }}" style="display:none">
</div>
<div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">2 · Quality</div>
<div style="display:flex;flex-direction:column;gap:8px">
<sc-for list="{{ vQuals }}" as="o" hint-placeholder-count="3"><button onClick="{{ o.pick }}" style="display:flex;justify-content:space-between;gap:12px;text-align:left;padding:10px 12px;border-radius:12px;cursor:pointer;font-size:14px;border:1px solid {{ o.border }};background:{{ o.bg }};color:#1d1d1f"><span style="font-weight:600">{{ o.name }}</span><span style="color:#6e6e73">{{ o.desc }}</span></button></sc-for>
</div>
<div style="font-size:13px;color:#6e6e73">Speed vs. size</div>
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px">
<sc-for list="{{ vSpeeds }}" as="o" hint-placeholder-count="3"><button onClick="{{ o.pick }}" style="padding:10px 4px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:2px solid {{ o.border }};background:{{ o.bg }};color:{{ o.fg }}">{{ o.name }}</button></sc-for>
</div>
<div style="font-size:13px;color:#6e6e73">Resolution (never upscaled)</div>
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px">
<sc-for list="{{ vRes }}" as="o" hint-placeholder-count="4"><button onClick="{{ o.pick }}" style="padding:10px 4px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:2px solid {{ o.border }};background:{{ o.bg }};color:{{ o.fg }}">{{ o.name }}</button></sc-for>
</div>
<label style="display:flex;align-items:center;gap:10px;font-size:14px;cursor:pointer;min-height:32px"><input type="checkbox" checked="{{ vmute }}" onChange="{{ togMute }}" style="width:18px;height:18px;accent-color:#0071e3">Remove audio</label>
<div style="font-size:12px;color:#6e6e73;line-height:1.5">Output is H.264 MP4, which plays everywhere. Frame rate is kept and audio is copied untouched when possible. Everything runs on your device — nothing is uploaded. The first run downloads the encoder (about 30 MB). Large files can take a while; keep this tab open.</div>
</div>
</section>
<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px">
<div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">Results</div>
<sc-if value="{{ vHas }}" hint-placeholder-val="{{ false }}">
<div style="font-size:14px;background:#e8f2fe;border-radius:9px;padding:10px 12px;line-height:1.5">{{ vSummary }}</div>
<div style="display:flex;flex-direction:column;gap:10px">
<sc-for list="{{ vItems }}" as="it" hint-placeholder-count="0"><div style="display:flex;flex-direction:column;gap:8px;padding:12px;border:1px solid #e5e5ea;border-radius:12px">
<div style="display:flex;justify-content:space-between;gap:10px;align-items:center"><div style="min-width:0"><div style="font-size:14px;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ it.name }}</div><div style="font-size:13px;color:#6e6e73">{{ it.line }}</div></div>
<div style="display:flex;gap:6px;flex:none"><button onClick="{{ it.dl }}" style="display:{{ it.dlShow }};padding:10px 14px;border-radius:12px;border:0;background:#0071e3;color:#fff;font-size:14px;font-weight:700;cursor:pointer;min-height:44px">Download</button><button onClick="{{ it.rm }}" aria-label="Remove" style="width:44px;height:44px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:18px;cursor:pointer">×</button></div></div>
<div style="height:6px;background:#e5e5ea;border-radius:3px;overflow:hidden"><div style="{{ it.barStyle }}"></div></div>
</div></sc-for>
</div>
<div style="font-size:13px;color:#c93400">{{ vErr }}</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
<button onClick="{{ vStart }}" style="padding:14px;border-radius:12px;border:0;background:{{ vStartBg }};color:#fff;font-size:16px;font-weight:700;cursor:pointer;min-height:48px">{{ vStartLbl }}</button>
<button onClick="{{ vClear }}" style="padding:14px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:16px;cursor:pointer;min-height:48px">{{ vClearLbl }}</button>
</div>
</sc-if>
<sc-if value="{{ vNone }}" hint-placeholder-val="{{ true }}"><div style="font-size:14px;color:#86868b;text-align:center;padding:40px 0">Add videos, then press Compress.</div></sc-if>
</section>
</main>
</sc-if>
<sc-if value="{{ isPdf }}" hint-placeholder-val="{{ false }}">
<main style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr));gap:24px;padding:20px clamp(14px,4vw,32px) 40px;max-width:1200px;width:100%;box-sizing:border-box;margin:0 auto;align-items:start">
<section style="display:flex;flex-direction:column;gap:20px">
<div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">1 · Choose a tool</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
<sc-for list="{{ xTools }}" as="o" hint-placeholder-count="4"><button onClick="{{ o.pick }}" style="text-align:left;padding:12px;border-radius:12px;cursor:pointer;min-height:64px;border:2px solid {{ o.border }};background:{{ o.bg }};color:{{ o.fg }}"><div style="font-size:15px;font-weight:700">{{ o.name }}</div><div style="font-size:12px;margin-top:2px;opacity:.85">{{ o.desc }}</div></button></sc-for>
</div></div>
<div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">2 · Add files</div>
<div onClick="{{ xOpen }}" onDragOver="{{ dragOver }}" onDrop="{{ xDrop }}" style="border:2px dashed #c7c7cc;border-radius:12px;padding:26px 16px;text-align:center;cursor:pointer;font-size:14px;color:#6e6e73;background:#f5f5f7"><div style="font-weight:600;color:#1d1d1f;margin-bottom:4px">{{ xAddTitle }}</div><div>{{ xAddHint }}</div></div>
<input type="file" accept="{{ xAccept }}" multiple="{{ true }}" ref="{{ xFileRef }}" onChange="{{ xOnFiles }}" style="display:none">
</div>
<sc-if value="{{ xImg }}" hint-placeholder-val="{{ false }}"><div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">3 · Page setup</div>
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px"><sc-for list="{{ xSizes }}" as="o" hint-placeholder-count="3"><button onClick="{{ o.pick }}" style="padding:10px 4px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:2px solid {{ o.border }};background:{{ o.bg }};color:{{ o.fg }}">{{ o.name }}</button></sc-for></div>
<div style="font-size:13px;color:#6e6e73">Orientation</div>
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px"><sc-for list="{{ xOrients }}" as="o" hint-placeholder-count="3"><button onClick="{{ o.pick }}" style="padding:10px 4px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:2px solid {{ o.border }};background:{{ o.bg }};color:{{ o.fg }}">{{ o.name }}</button></sc-for></div>
<div style="font-size:13px;color:#6e6e73">Margin</div>
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px"><sc-for list="{{ xMargins }}" as="o" hint-placeholder-count="4"><button onClick="{{ o.pick }}" style="padding:10px 4px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:2px solid {{ o.border }};background:{{ o.bg }};color:{{ o.fg }}">{{ o.name }}</button></sc-for></div>
<div style="font-size:12px;color:#6e6e73;line-height:1.5">JPG and PNG are placed into the PDF as they are, with no re-compression. Order follows the list on the right.</div></div></sc-if>
<sc-if value="{{ xCmp }}" hint-placeholder-val="{{ false }}"><div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">3 · Compression</div>
<div style="display:flex;flex-direction:column;gap:8px"><sc-for list="{{ xModes }}" as="o" hint-placeholder-count="2"><button onClick="{{ o.pick }}" style="display:flex;justify-content:space-between;gap:12px;text-align:left;padding:10px 12px;border-radius:12px;cursor:pointer;font-size:14px;border:1px solid {{ o.border }};background:{{ o.bg }};color:#1d1d1f"><span style="font-weight:600">{{ o.name }}</span><span style="color:#6e6e73">{{ o.desc }}</span></button></sc-for></div>
<sc-if value="{{ xStrong }}" hint-placeholder-val="{{ false }}"><div style="font-size:13px;color:#6e6e73">Target size (the tool finds the sharpest result that fits)</div><div style="display:grid;grid-template-columns:repeat(5,1fr);gap:6px"><sc-for list="{{ xTargets }}" as="o" hint-placeholder-count="5"><button onClick="{{ o.pick }}" style="padding:10px 2px;border-radius:12px;cursor:pointer;font-size:13px;font-weight:600;min-height:44px;border:2px solid {{ o.border }};background:{{ o.bg }};color:{{ o.fg }}">{{ o.name }}</button></sc-for></div>
<label style="display:flex;align-items:center;gap:10px;font-size:14px;cursor:pointer;min-height:32px"><input type="checkbox" checked="{{ pgray }}" onChange="{{ togGray }}" style="width:18px;height:18px;accent-color:#0071e3">Grayscale (much smaller for scanned text)</label>
<sc-if value="{{ xAuto }}" hint-placeholder-val="{{ true }}"><div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px"><sc-for list="{{ xDpis }}" as="o" hint-placeholder-count="3"><button onClick="{{ o.pick }}" style="padding:10px 4px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:2px solid {{ o.border }};background:{{ o.bg }};color:{{ o.fg }}">{{ o.name }}</button></sc-for></div></sc-if><div style="font-size:12px;color:#c93400;line-height:1.5">Strong turns every page into a picture. Size drops a lot, but text can no longer be selected or searched. 150 dpi is sharp for reading and printing.</div></sc-if>
<sc-if value="{{ xQ }}" hint-placeholder-val="{{ false }}"><label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Image quality {{ pcq }}%<input type="range" min="60" max="95" value="{{ pcq }}" onChange="{{ setPcq }}" style="accent-color:#0071e3"></label></sc-if>
<div style="font-size:12px;color:#6e6e73;line-height:1.5">Text, fonts, links and layout are never touched. Lossless only repacks the file, so savings are small. Smart re-encodes JPEG photos inside the PDF. If your PDF is a scan or was made from Word or a print, use Strong for a big saving.</div></div></sc-if>
<sc-if value="{{ xDoc }}" hint-placeholder-val="{{ false }}"><div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">3 · Notes</div><div style="font-size:13px;color:#6e6e73;line-height:1.6">Works with .docx and .txt. Your document is shown on the right. Press <b>Save as PDF</b> and choose <b>Save as PDF</b> as the printer in the dialog. Text stays sharp and selectable. Old .doc files: open in Word and save as .docx first.</div></div></sc-if>
<sc-if value="{{ xP2d }}" hint-placeholder-val="{{ false }}"><div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">3 · Notes</div><div style="font-size:13px;color:#6e6e73;line-height:1.6">Text is pulled out of the PDF into an editable .docx with page breaks. Complex tables and pictures are not kept. Scanned PDFs (photos of pages) have no text and can’t be converted without OCR.</div></div></sc-if>
</section>
<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">Files &amp; result</div>
<sc-if value="{{ xHas }}" hint-placeholder-val="{{ false }}">
<div style="display:flex;flex-direction:column;gap:8px">
<sc-for list="{{ xFiles }}" as="it" hint-placeholder-count="0"><div style="display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:10px;align-items:center;padding:8px;border:1px solid #e5e5ea;border-radius:12px">
<div style="{{ it.thumbStyle }}"></div>
<div style="min-width:0"><div style="font-size:14px;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ it.name }}</div><div style="font-size:12px;color:#6e6e73">{{ it.size }}</div></div>
<div style="display:flex;gap:4px"><button onClick="{{ it.up }}" aria-label="Move up" style="display:{{ it.mv }};width:36px;height:44px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;cursor:pointer">↑</button><button onClick="{{ it.down }}" aria-label="Move down" style="display:{{ it.mv }};width:36px;height:44px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;cursor:pointer">↓</button><button onClick="{{ it.rm }}" aria-label="Remove" style="width:44px;height:44px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:18px;cursor:pointer">×</button></div>
</div></sc-for></div>
<sc-if value="{{ xDoc }}" hint-placeholder-val="{{ false }}"><div ref="{{ xPrevRef }}" style="max-height:420px;overflow:auto;border:1px solid #e5e5ea;border-radius:12px;padding:24px;background:#fff;font-size:14px;line-height:1.5;font-family:'Noto Sans Devanagari',Calibri,Arial,sans-serif"></div></sc-if>
<button onClick="{{ xRun }}" style="padding:14px;border-radius:12px;border:0;background:{{ xRunBg }};color:#fff;font-size:16px;font-weight:700;cursor:pointer;min-height:48px">{{ xRunLbl }}</button>
<div style="font-size:13px;color:#6e6e73;min-height:18px">{{ xMsg }}</div>
<sc-for list="{{ xRes }}" as="r" hint-placeholder-count="0"><div style="display:flex;justify-content:space-between;gap:10px;align-items:center;padding:12px;border:1px solid #c6ebd0;background:#eef9f1;border-radius:12px"><div style="min-width:0"><div style="font-size:14px;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ r.name }}</div><div style="font-size:13px;color:#248a3d">{{ r.line }}</div></div><button onClick="{{ r.dl }}" style="padding:10px 14px;border-radius:12px;border:0;background:#0071e3;color:#fff;font-size:14px;font-weight:700;cursor:pointer;min-height:44px;flex:none">Download</button></div></sc-for>
</sc-if>
<sc-if value="{{ xNone }}" hint-placeholder-val="{{ true }}"><div style="font-size:14px;color:#86868b;text-align:center;padding:40px 0">Pick a tool and add files to begin.</div></sc-if>
</section>
</main>
</sc-if>
<sc-if value="{{ isPPW }}" hint-placeholder-val="{{ false }}">
<main style="display:flex;flex-direction:column;gap:20px;padding:20px clamp(14px,4vw,32px) 40px;max-width:1200px;width:100%;box-sizing:border-box;margin:0 auto">
<div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;background:#fff;border:1.5px solid #e5e5ea;border-radius:14px;padding:6px;box-shadow:0 1px 3px rgba(0,0,0,.06)">
<button onClick="{{ setPpSingle }}" style="flex:1;min-width:220px;display:flex;align-items:center;justify-content:center;gap:10px;padding:12px 18px;border-radius:10px;font-size:15px;font-weight:700;cursor:pointer;border:0;transition:all .15s;background:{{ ppSingleBg }};color:{{ ppSingleFg }};box-shadow:{{ ppSingleSh }}">
<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
<span>Single Person (1 व्यक्ति · 8/16/32 फ़ोटो)</span>
</button>
<button onClick="{{ setPpMulti }}" style="flex:1;min-width:220px;display:flex;align-items:center;justify-content:center;gap:10px;padding:12px 18px;border-radius:10px;font-size:15px;font-weight:700;cursor:pointer;border:0;transition:all .15s;background:{{ ppMultiBg }};color:{{ ppMultiFg }};box-shadow:{{ ppMultiSh }}">
<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
<span>Multi-Person A4 Print (2 या 4 लोग एक साथ)</span>
<span style="font-size:11px;font-weight:800;background:#ff9500;color:#fff;border-radius:999px;padding:2px 8px;letter-spacing:.04em">NEW</span>
</button>
</div>

<sc-if value="{{ isPpSingle }}" hint-placeholder-val="{{ true }}">
<div style="display:flex;gap:8px;overflow-x:auto;scrollbar-width:none;padding:2px"><sc-for list="{{ wSteps }}" as="s" hint-placeholder-count="5"><button onClick="{{ s.pick }}" style="flex:none;display:flex;align-items:center;gap:8px;padding:6px 14px 6px 6px;border-radius:999px;font-size:14px;font-weight:600;cursor:pointer;min-height:44px;border:1px solid {{ s.border }};background:{{ s.bg }};color:{{ s.fg }}"><span style="width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;background:{{ s.dot }};color:{{ s.dotfg }}">{{ s.mark }}</span><span>{{ s.label }}</span></button></sc-for></div>
<sc-if value="{{ w1 }}" hint-placeholder-val="{{ true }}"><section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:14px;box-shadow:none;display:flex;flex-direction:column;gap:14px;max-width:640px;width:100%;box-sizing:border-box;margin:0 auto;align-items:stretch"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#1d1d1f">Step 1 · Choose your photo</div>
<div onClick="{{ wOpen }}" onDragOver="{{ dragOver }}" onDrop="{{ wDrop }}" style="border:2px dashed #c7c7cc;border-radius:14px;padding:28px 16px;text-align:center;cursor:pointer;background:#f5f5f7;color:#6e6e73;font-size:14px"><div style="font-size:20px;font-weight:700;color:#1d1d1f;margin-bottom:6px">Choose a photo</div><div>Tap here or drop a JPG, PNG or WebP file</div></div>
<input type="file" accept="image/*" ref="{{ wFileRef }}" onChange="{{ wOnFile }}" style="display:none">
<div style="font-size:13px;color:#6e6e73;line-height:1.6">Use a clear photo with the face straight to the camera and a plain light background. You will crop and adjust it in the next step.</div>
<sc-if value="{{ wHasImg }}" hint-placeholder-val="{{ false }}"><button onClick="{{ wNext }}" style="padding:10px;border-radius:12px;border:0;background:#1d1d1f;color:#fff;font-size:16px;font-weight:700;cursor:pointer;min-height:44px">Continue with {{ wFn }}</button></sc-if></section></sc-if>
<sc-if value="{{ w2 }}" hint-placeholder-val="{{ false }}"><div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr));gap:20px;align-items:start;max-width:980px;width:100%;margin:0 auto">
<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:14px;box-shadow:none;display:flex;flex-direction:column;gap:10px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#1d1d1f;text-align:center">Preview · Drag to move, pinch or slider to zoom</div>
<div style="display:flex;justify-content:center;background:repeating-conic-gradient(#ebebf0 0% 25%,#f5f5f7 0% 50%) 0 0/16px 16px;border-radius:10px;padding:8px"><canvas ref="{{ wCropRef }}" width="{{ wDispW }}" height="{{ wDispH }}" onPointerDown="{{ wDown }}" onPointerMove="{{ wMove }}" onPointerUp="{{ wUp }}" onPointerCancel="{{ wUp }}" onWheel="{{ wWheel }}" style="width:{{ wDispW }}px;height:{{ wDispH }}px;box-shadow:0 0 0 2px #1d1d1f,0 6px 20px rgba(0,0,0,.2);cursor:grab;touch-action:none;background:#fff"></canvas></div>
</section>
<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:14px;box-shadow:none;display:flex;flex-direction:column;gap:10px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#1d1d1f;text-align:center">Step 2 · Crop &amp; edit</div>
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:4px;padding:4px;background:#f2f2f7;border-radius:10px"><sc-for list="{{ wTabs }}" as="t" hint-placeholder-count="3"><button onClick="{{ t.pick }}" style="padding:10px 6px;border-radius:12px;border:0;cursor:pointer;font-size:14px;font-weight:700;min-height:44px;background:{{ t.bg }};color:{{ t.fg }};box-shadow:{{ t.sh }}">{{ t.label }}</button></sc-for></div>
<sc-if value="{{ wt1 }}" hint-placeholder-val="{{ true }}"><div style="display:flex;flex-direction:column;gap:10px">
<div style="font-size:13px;font-weight:600;color:#1d1d1f;display:flex;flex-direction:column;gap:6px">Zoom<div style="display:flex;align-items:center;gap:10px"><button onClick="{{ wZoomOut }}" aria-label="Zoom out" style="width:40px;height:40px;border-radius:10px;border:1px solid #d2d2d7;background:#fff;font-size:24px;cursor:pointer;color:#1d1d1f">−</button><input type="range" min="1" max="4" step="0.01" value="{{ wZ }}" onChange="{{ setWZ }}" style="flex:1;accent-color:#1d1d1f"><button onClick="{{ wZoomIn }}" aria-label="Zoom in" style="width:40px;height:40px;border-radius:10px;border:1px solid #d2d2d7;background:#fff;font-size:24px;cursor:pointer;color:#1d1d1f">+</button></div></div>
<div style="font-size:13px;font-weight:600;color:#1d1d1f;display:flex;flex-direction:column;gap:6px">Rotate<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px"><button onClick="{{ wRotL }}" style="padding:10px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:1px solid #d2d2d7;background:#fff;color:#1d1d1f">⟲ Left</button><button onClick="{{ wRotR }}" style="padding:10px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:1px solid #d2d2d7;background:#fff;color:#1d1d1f">Right ⟳</button><button onClick="{{ wFlip }}" style="padding:10px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:1px solid #d2d2d7;background:#fff;color:#1d1d1f">Flip</button></div></div>
<label style="font-size:13px;font-weight:600;color:#1d1d1f;display:flex;flex-direction:column;gap:6px">Fine rotate {{ wAngTxt }}<input type="range" min="-30" max="30" step="0.5" value="{{ wAng }}" onChange="{{ setWAng }}" style="accent-color:#1d1d1f"></label>
<div style="font-size:12px;color:#6e6e73">Drag the photo to move it. Pinch or scroll to zoom.</div></div></sc-if>
<sc-if value="{{ wt2 }}" hint-placeholder-val="{{ false }}"><div style="display:flex;flex-direction:column;gap:10px">
<label style="font-size:13px;font-weight:600;color:#1d1d1f;display:flex;flex-direction:column;gap:6px">Brightness {{ wBri }}%<input type="range" min="50" max="150" value="{{ wBri }}" onChange="{{ setWBri }}" style="accent-color:#1d1d1f"></label>
<label style="font-size:13px;font-weight:600;color:#1d1d1f;display:flex;flex-direction:column;gap:6px">Contrast {{ wCon }}%<input type="range" min="50" max="150" value="{{ wCon }}" onChange="{{ setWCon }}" style="accent-color:#1d1d1f"></label>
<label style="font-size:13px;font-weight:600;color:#1d1d1f;display:flex;flex-direction:column;gap:6px">Colour {{ wSat }}%<input type="range" min="0" max="200" value="{{ wSat }}" onChange="{{ setWSat }}" style="accent-color:#1d1d1f"></label></div></sc-if>
<sc-if value="{{ wt3 }}" hint-placeholder-val="{{ false }}"><div style="display:flex;flex-direction:column;gap:10px">
<label style="font-size:13px;font-weight:600;color:#1d1d1f;display:flex;flex-direction:column;gap:6px">Background colour<input type="color" value="{{ wBg }}" onChange="{{ setWBg }}" style="width:100%;height:36px;border:1px solid #d2d2d7;border-radius:12px;padding:2px;background:#fff"></label>
<div style="font-size:13px;font-weight:600;color:#1d1d1f;display:flex;flex-direction:column;gap:6px">Border<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px"><sc-for list="{{ wBorders }}" as="o" hint-placeholder-count="4"><button onClick="{{ o.pick }}" style="padding:10px;border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;min-height:44px;border:2px solid {{ o.border }};background:{{ o.bg }};color:{{ o.fg }}">{{ o.name }}</button></sc-for></div></div>
<label style="font-size:13px;font-weight:600;color:#1d1d1f;display:flex;flex-direction:column;gap:6px">Border colour<input type="color" value="{{ wBc }}" onChange="{{ setWBc }}" style="width:100%;height:44px;border:1px solid #d2d2d7;border-radius:12px;padding:2px;background:#fff"></label></div></sc-if>
<div style="display:flex;justify-content:space-between;align-items:center;gap:10px"><div style="font-size:12px;color:#6e6e73">{{ wMm }}</div><button onClick="{{ wReset }}" style="padding:8px 14px;border-radius:12px;border:0;background:none;color:#1d1d1f;font-size:14px;font-weight:700;cursor:pointer;min-height:44px">Reset all</button></div>
<div style="display:grid;grid-template-columns:1fr 2fr;gap:10px"><button onClick="{{ wBack }}" style="padding:14px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:16px;font-weight:600;cursor:pointer;min-height:44px;color:#1d1d1f">Back</button><button onClick="{{ wNext }}" style="padding:10px;border-radius:12px;border:0;background:#1d1d1f;color:#fff;font-size:16px;font-weight:700;cursor:pointer;min-height:44px">Next: name &amp; date</button></div>
</section></div></sc-if>
<sc-if value="{{ w3 }}" hint-placeholder-val="{{ false }}"><div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr));gap:20px;align-items:start">
<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:14px;box-shadow:none;display:flex;flex-direction:column;gap:10px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#1d1d1f">Step 3 · Name &amp; date of birth (optional)</div>
<div style="font-size:13px;color:#6e6e73;line-height:1.6">Optional. If you add them, they print under the photo. Leave empty or tap Skip to continue without.</div>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Full name<input type="text" value="{{ wName }}" onInput="{{ setWName }}" placeholder="e.g. RAHUL KUMAR" style="padding:10px;border:1px solid #d2d2d7;border-radius:9px;font-size:15px;width:100%;box-sizing:border-box"></label>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Date of birth<input type="date" value="{{ wDob }}" onChange="{{ setWDob }}" style="padding:10px;border:1px solid #d2d2d7;border-radius:9px;font-size:15px;width:100%;box-sizing:border-box"></label>
</section>
<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:14px;box-shadow:none;display:flex;flex-direction:column;gap:10px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#1d1d1f">Your photo</div>
<div style="display:flex;justify-content:center;background:#f5f5f7;border-radius:10px;padding:8px"><canvas ref="{{ wFinRef }}" style="max-width:100%;max-height:calc(100vh - 400px);width:auto;height:auto;background:#fff;box-shadow:0 4px 16px rgba(0,0,0,.2)"></canvas></div>
<div style="display:grid;grid-template-columns:1fr 1fr 2fr;gap:10px"><button onClick="{{ wBack }}" style="padding:14px 6px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:15px;font-weight:600;cursor:pointer;min-height:44px;color:#1d1d1f">Back</button><button onClick="{{ wSkip }}" style="padding:14px 6px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:15px;font-weight:600;cursor:pointer;min-height:44px;color:#1d1d1f">Skip</button><button onClick="{{ wNext }}" style="padding:10px;border-radius:12px;border:0;background:#1d1d1f;color:#fff;font-size:16px;font-weight:700;cursor:pointer;min-height:44px">Generate photo</button></div>
</section></div></sc-if>
<sc-if value="{{ w4 }}" hint-placeholder-val="{{ false }}"><div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr));gap:20px;align-items:start">
<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:14px;box-shadow:none;display:flex;flex-direction:column;gap:10px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#1d1d1f">Step 4 · Check before you continue</div>
<div style="display:flex;flex-direction:column;gap:8px"><sc-for list="{{ wSummary }}" as="r" hint-placeholder-count="5"><div style="display:flex;justify-content:space-between;gap:12px;padding:10px 12px;background:#f5f5f7;border:1px solid #e5e5ea;border-radius:12px;font-size:14px"><span style="color:#6e6e73">{{ r.k }}</span><b style="text-align:right">{{ r.v }}</b></div></sc-for></div>
<label style="display:flex;align-items:flex-start;gap:12px;font-size:14px;line-height:1.5;cursor:pointer;padding:12px;border:2px solid {{ wOkBorder }};border-radius:10px"><input type="checkbox" checked="{{ wOk }}" onChange="{{ togWOk }}" style="width:22px;height:22px;accent-color:#1d1d1f;flex:none;margin-top:1px"><span>I have checked the photo, name and date of birth. They are correct.</span></label>
<button onClick="{{ wEdit }}" style="padding:12px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:15px;font-weight:600;cursor:pointer;min-height:44px;color:#1d1d1f">Edit photo again</button>
</section>
<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:14px;box-shadow:none;display:flex;flex-direction:column;gap:10px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#1d1d1f">Final photo</div>
<div style="display:flex;justify-content:center;background:#f5f5f7;border-radius:10px;padding:8px"><canvas ref="{{ wFinRef }}" style="max-width:100%;max-height:calc(100vh - 400px);width:auto;height:auto;background:#fff;box-shadow:0 4px 16px rgba(0,0,0,.2)"></canvas></div>
<div style="display:grid;grid-template-columns:1fr 2fr;gap:10px"><button onClick="{{ wBack }}" style="padding:14px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:16px;font-weight:600;cursor:pointer;min-height:44px;color:#1d1d1f">Back</button><button onClick="{{ wConfirm }}" style="padding:10px;border-radius:12px;border:0;background:#1d1d1f;color:#fff;font-size:16px;font-weight:700;cursor:pointer;min-height:44px">Confirm &amp; continue</button></div>
</section></div></sc-if>
<sc-if value="{{ w5 }}" hint-placeholder-val="{{ false }}"><div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr));gap:20px;align-items:start">
<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#1d1d1f">Step 5 · Arrange &amp; print</div>
<div style="font-size:13px;color:#6e6e73">How many photos? (A4 landscape)</div>
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px"><sc-for list="{{ wCounts }}" as="o" hint-placeholder-count="3"><button onClick="{{ o.pick }}" style="padding:12px 6px;border-radius:10px;cursor:pointer;font-size:22px;font-weight:800;min-height:64px;border:2px solid {{ o.bd }};background:{{ o.bg }};color:{{ o.fg }};display:flex;flex-direction:column;align-items:center;gap:2px"><span>{{ o.label }}</span><span style="font-size:12px;font-weight:600;opacity:.9">{{ o.sub }}</span></button></sc-for></div>
<div style="font-size:13px;color:#6e6e73">Position on page</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:4px;padding:4px;background:#f2f2f7;border-radius:10px"><sc-for list="{{ wAlign }}" as="t" hint-placeholder-count="2"><button onClick="{{ t.pick }}" style="padding:8px;border-radius:12px;border:0;cursor:pointer;font-size:14px;font-weight:700;min-height:40px;background:{{ t.bg }};color:{{ t.fg }};box-shadow:{{ t.sh }}">{{ t.label }}</button></sc-for></div>
<label style="font-size:13px;color:#6e6e73;display:flex;flex-direction:column;gap:6px"><span style="display:flex;justify-content:space-between"><span>Gap between photos</span><b style="color:#1d1d1f">{{ wGapTxt }}</b></span><input type="range" min="0" max="6" step="0.1" value="{{ wGap }}" onInput="{{ setWGap }}" style="width:100%;accent-color:#1d1d1f;min-height:32px"></label>
<div style="font-size:13px;background:#e8f2fe;border-radius:9px;padding:10px 12px;line-height:1.5">{{ wSheetInfo }}</div>
<button onClick="{{ wDlOne }}" style="padding:12px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:15px;font-weight:600;cursor:pointer;min-height:48px;color:#1d1d1f">Download single photo (JPG)</button>
<button onClick="{{ wBack }}" style="padding:12px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:15px;font-weight:600;cursor:pointer;min-height:48px;color:#1d1d1f">Back</button>
<button onClick="{{ wRestart }}" style="padding:12px;border-radius:12px;border:0;background:none;font-size:14px;font-weight:600;cursor:pointer;min-height:44px;color:#1d1d1f">Start over with a new photo</button>
</section>
<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#1d1d1f">A4 preview</div>
<div style="background:#e5e5ea;border-radius:10px;padding:16px;display:flex;justify-content:center"><canvas ref="{{ wSheetRef }}" style="width:100%;max-width:520px;height:auto;background:#fff;box-shadow:0 4px 16px rgba(0,0,0,.2)"></canvas></div>
<div style="display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:8px"><button onClick="{{ wPrint }}" style="padding:12px 6px;border-radius:12px;border:0;background:#1d1d1f;color:#fff;font-size:15px;font-weight:700;cursor:pointer;min-height:48px">Print</button><button onClick="{{ wPdf }}" style="padding:12px 6px;border-radius:12px;border:2px solid #1d1d1f;background:#fff;color:#1d1d1f;font-size:15px;font-weight:700;cursor:pointer;min-height:48px">PDF</button><button onClick="{{ wDl }}" style="padding:12px 6px;border-radius:12px;border:2px solid #1d1d1f;background:#fff;color:#1d1d1f;font-size:15px;font-weight:700;cursor:pointer;min-height:48px">JPG</button><button onClick="{{ togGuide }}" aria-label="How to print" title="How to print" style="width:48px;height:48px;border-radius:50%;border:2px solid #d2d2d7;background:#fff;color:#1d1d1f;cursor:pointer;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 11v5M12 8h.01"></path></svg></button></div>
<sc-if value="{{ wGuideOn }}" hint-placeholder-val="{{ false }}"><div style="background:#f5f5f7;border:1px solid #e5e5ea;border-radius:10px;padding:12px 14px;display:flex;flex-direction:column;gap:6px"><div style="font-size:14px;font-weight:700">How to print perfectly</div><ol style="margin:0;padding-left:20px;display:flex;flex-direction:column;gap:6px;font-size:13px;line-height:1.5;color:#3a3a3c"><li style="padding-left:2px">Pick <b>8</b>, <b>16</b> or <b>32</b> photos.</li><li style="padding-left:2px">Check the preview. Photos start at the top-left with equal gaps and a thin cutting border.</li><li style="padding-left:2px">Download the <b>PDF</b> (best) or <b>JPG</b>, then print it from your computer or any print shop.</li><li style="padding-left:2px">Print on <b>A4 landscape</b>, scale <b>100% / Actual size</b>, margins <b>None</b>. Do not choose “Fit to page”.</li><li style="padding-left:2px">Turn off headers and footers. Use photo paper or best quality if your printer has it.</li><li style="padding-left:2px">Cut along the borders. A ruler should read 35 mm across and 45 mm down for each photo.</li><li style="padding-left:2px">8 photos use the top-left corner, 16 the top half and 32 the full page. Put the same paper in again to print on the blank part.</li></ol></div></sc-if>
</section></div></sc-if>
</sc-if>

<sc-if value="{{ isPpMulti }}" hint-placeholder-val="{{ false }}">
<div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,20px);box-shadow:none;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px">
  <div style="display:flex;flex-direction:column;gap:6px">
    <div style="font-size:11.5px;font-weight:700;letter-spacing:.06em;color:#1d1d1f;text-transform:uppercase">Choose Configuration · विन्यास चुनें</div>
    <div style="display:flex;flex-wrap:wrap;gap:8px">
      <sc-for list="{{ mpCountTabs }}" as="c" hint-placeholder-count="2">
        <button onClick="{{ c.pick }}" style="display:flex;align-items:center;gap:8px;padding:10px 16px;border-radius:10px;font-size:14.5px;font-weight:700;cursor:pointer;border:2px solid {{ c.border }};background:{{ c.bg }};color:{{ c.fg }};transition:all .15s">
          <span>{{ c.icon }}</span>
          <span>{{ c.label }}</span>
        </button>
      </sc-for>
    </div>
  </div>
  <div style="display:flex;flex-direction:column;gap:6px">
    <div style="font-size:11.5px;font-weight:700;letter-spacing:.06em;color:#6e6e73;text-transform:uppercase">Grid Arrangement · लेआउट व्यवस्था</div>
    <div style="display:flex;gap:8px">
      <sc-for list="{{ mpArrangements }}" as="a" hint-placeholder-count="2">
        <button onClick="{{ a.pick }}" style="padding:9px 14px;border-radius:12px;font-size:13.5px;font-weight:600;cursor:pointer;border:1.5px solid {{ a.border }};background:{{ a.bg }};color:{{ a.fg }};transition:all .15s">
          <span>{{ a.label }}</span>
        </button>
      </sc-for>
    </div>
  </div>
  <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
    <label style="display:flex;align-items:center;gap:8px;font-size:13.5px;font-weight:600;color:#1d1d1f;cursor:pointer">
      <input type="checkbox" checked="{{ mpCutLines }}" onChange="{{ togMpCutLines }}" style="width:18px;height:18px;accent-color:#1d1d1f">
      <span>Cutting Lines (बॉर्डर)</span>
    </label>
    <label style="display:flex;align-items:center;gap:8px;font-size:13.5px;font-weight:600;color:#1d1d1f;cursor:pointer">
      <input type="checkbox" checked="{{ mpDivLines }}" onChange="{{ togMpDivLines }}" style="width:18px;height:18px;accent-color:#1d1d1f">
      <span>Section Dividers (कट गाइड)</span>
    </label>
    <div style="display:flex;align-items:center;gap:8px;background:#fafafc;border:1.5px solid #e5e5ea;border-radius:10px;padding:5px 12px;margin-left:auto">
      <span style="font-size:13px;font-weight:700;color:#1d1d1f;display:flex;align-items:center;gap:5px">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="6" cy="6" r="3"></circle><circle cx="6" cy="18" r="3"></circle><line x1="20" y1="4" x2="8.12" y2="15.88"></line><line x1="14.47" y1="14.48" x2="20" y2="20"></line><line x1="8.12" y1="8.12" x2="12" y2="12"></line></svg>
        <span>Cutting Gap:</span>
      </span>
      <button onClick="{{ decMpGap }}" aria-label="Decrease gap" title="Decrease gap" style="width:28px;height:28px;border-radius:9px;border:1px solid #d2d2d7;background:#fff;font-size:16px;font-weight:800;color:#1d1d1f;cursor:pointer;display:flex;align-items:center;justify-content:center;line-height:1;box-shadow:0 1px 2px rgba(0,0,0,.05)">−</button>
      <input type="range" min="0" max="2.4" step="0.2" value="{{ mpGap }}" onChange="{{ setMpGap }}" style="width:80px;accent-color:#1d1d1f;cursor:pointer">
      <button onClick="{{ incMpGap }}" aria-label="Increase gap" title="Increase gap" style="width:28px;height:28px;border-radius:9px;border:1px solid #d2d2d7;background:#fff;font-size:16px;font-weight:800;color:#1d1d1f;cursor:pointer;display:flex;align-items:center;justify-content:center;line-height:1;box-shadow:0 1px 2px rgba(0,0,0,.05)">+</button>
      <span style="font-size:12.5px;font-weight:700;color:#1d1d1f;min-width:44px;text-align:right">{{ mpGapTxt }}</span>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,360px),1fr));gap:24px;align-items:start">
  <div style="display:flex;flex-direction:column;gap:16px">
    <div style="display:flex;justify-content:space-between;align-items:center">
      <div style="font-size:14px;font-weight:700;letter-spacing:.04em;color:#1d1d1f">PEOPLE PHOTOS ({{ mpPeopleCount }} PERSONS)</div>
      <div style="font-size:12.5px;font-weight:600;color:#6e6e73;background:#e8f2fe;padding:3px 10px;border-radius:999px">{{ mpPerPersonCount }} Photos Each · Total 32</div>
    </div>

    <sc-for list="{{ mpCards }}" as="p" hint-placeholder-count="4">
      <div style="background:#fff;border:1.5px solid {{ p.cardBorder }};border-radius:14px;padding:16px;box-shadow:0 1px 3px rgba(0,0,0,.04);display:flex;flex-direction:column;gap:12px;transition:border-color .15s">
        <div style="display:flex;justify-content:space-between;align-items:center">
          <div style="display:flex;align-items:center;gap:10px">
            <span style="width:28px;height:28px;border-radius:50%;background:#1d1d1f;color:#fff;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800">{{ p.num }}</span>
            <div>
              <div style="font-size:15px;font-weight:700;color:#1d1d1f">{{ p.title }}</div>
              <div style="font-size:12px;color:#6e6e73">{{ p.quotaText }}</div>
            </div>
          </div>
          <div style="display:flex;gap:6px">
            <sc-if value="{{ p.hasImg }}" hint-placeholder-val="{{ false }}">
              <button onClick="{{ p.adjust }}" style="padding:6px 12px;border-radius:12px;border:1.5px solid #1d1d1f;background:#fff;color:#1d1d1f;font-size:12.5px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:5px">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                <span>Adjust</span>
              </button>
              <button onClick="{{ p.remove }}" aria-label="Remove photo" title="Remove photo" style="width:32px;height:32px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;color:#ff3b30;font-size:16px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center">×</button>
            </sc-if>
          </div>
        </div>

        <sc-if value="{{ p.noImg }}" hint-placeholder-val="{{ true }}">
          <div onClick="{{ p.openFile }}" onDragOver="{{ mpDragOver }}" onDrop="{{ p.onDrop }}" style="border:2px dashed #c7c7cc;border-radius:10px;padding:20px 14px;text-align:center;cursor:pointer;background:#fafafc;transition:all .15s">
            <div style="width:36px;height:36px;border-radius:50%;background:#e8f2fe;color:#1d1d1f;margin:0 auto 8px;display:flex;align-items:center;justify-content:center">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
            </div>
            <div style="font-size:14px;font-weight:700;color:#1d1d1f">Upload Photo {{ p.num }}</div>
            <div style="font-size:12px;color:#6e6e73;margin-top:2px">Click or drag &amp; drop (JPG, PNG, WebP)</div>
          </div>
        </sc-if>
        <sc-if value="{{ p.hasImg }}" hint-placeholder-val="{{ false }}">
          <div style="display:flex;gap:14px;align-items:center;background:#fafafc;border:1px solid #e5e5ea;border-radius:10px;padding:10px 12px">
            <div style="{{ p.thumbStyle }}"></div>
            <div style="min-width:0;flex:1">
              <div style="font-size:13.5px;font-weight:700;color:#1d1d1f;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ p.fileName }}</div>
              <div style="font-size:12px;color:#6e6e73;margin-top:2px">{{ p.cropDetails }}</div>
              <div style="display:flex;gap:8px;margin-top:6px">
                <button onClick="{{ p.openFile }}" style="font-size:11.5px;font-weight:600;color:#1d1d1f;background:none;border:none;padding:0;cursor:pointer;text-decoration:underline">Replace photo</button>
                <span style="color:#d2d2d7">·</span>
                <button onClick="{{ p.dlSingle }}" style="font-size:11.5px;font-weight:600;color:#1d1d1f;background:none;border:none;padding:0;cursor:pointer;text-decoration:underline">Download single</button>
              </div>
            </div>
          </div>
        </sc-if>
        <input type="file" accept="image/*" ref="{{ p.fileRef }}" onChange="{{ p.onFile }}" style="display:none">

        <div style="display:grid;grid-template-columns:1.5fr 1fr;gap:10px">
          <label style="font-size:12px;font-weight:600;color:#6e6e73;display:flex;flex-direction:column;gap:4px">
            Candidate Name (Optional)
            <input type="text" value="{{ p.name }}" onInput="{{ p.setName }}" placeholder="e.g. RAHUL KUMAR" style="padding:8px 10px;border:1px solid #d2d2d7;border-radius:7px;font-size:13.5px;width:100%;box-sizing:border-box">
          </label>
          <label style="font-size:12px;font-weight:600;color:#6e6e73;display:flex;flex-direction:column;gap:4px">
            Date / DOB (Optional)
            <input type="date" value="{{ p.dob }}" onChange="{{ p.setDob }}" style="padding:8px 10px;border:1px solid #d2d2d7;border-radius:7px;font-size:13.5px;width:100%;box-sizing:border-box">
          </label>
        </div>
      </div>
    </sc-for>
  </div>

  <div style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px;position:sticky;top:80px">
    <div style="display:flex;justify-content:space-between;align-items:center">
      <div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#1d1d1f">A4 sheet preview · लाइव शीट प्रीव्यू</div>
      <div style="font-size:12px;font-weight:700;color:#30b0c7;background:#eefafc;padding:3px 10px;border-radius:999px;border:1px solid #c3e9f0">35×45 mm · 300 DPI</div>
    </div>

    <div style="background:#e5e5ea;border-radius:10px;padding:14px;display:flex;justify-content:center">
      <canvas ref="{{ mpSheetRef }}" style="width:100%;max-width:560px;height:auto;background:#fff;box-shadow:0 4px 20px rgba(0,0,0,.18);border-radius:2px"></canvas>
    </div>

    <div style="font-size:13px;background:#e8f2fe;border-radius:12px;padding:10px 14px;line-height:1.5;color:#1d1d1f">
      <b>{{ mpSheetSummary }}</b>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px">
      <button onClick="{{ mpPrint }}" style="padding:13px 8px;border-radius:12px;border:0;background:#1d1d1f;color:#fff;font-size:15px;font-weight:700;cursor:pointer;min-height:48px;display:flex;align-items:center;justify-content:center;gap:6px;box-shadow:0 3px 10px rgba(0,0,0,.25)">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
        <span>Print A4</span>
      </button>
      <button onClick="{{ mpPdf }}" style="padding:13px 8px;border-radius:12px;border:2px solid #1d1d1f;background:#fff;color:#1d1d1f;font-size:15px;font-weight:700;cursor:pointer;min-height:48px;display:flex;align-items:center;justify-content:center;gap:6px">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
        <span>PDF</span>
      </button>
      <button onClick="{{ mpDlJpg }}" style="padding:13px 8px;border-radius:12px;border:2px solid #1d1d1f;background:#fff;color:#1d1d1f;font-size:15px;font-weight:700;cursor:pointer;min-height:48px;display:flex;align-items:center;justify-content:center;gap:6px">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
        <span>JPG</span>
      </button>
    </div>

    <div style="background:#fafafc;border:1px solid #e5e5ea;border-radius:12px;padding:12px;font-size:12.5px;color:#6e6e73;line-height:1.6">
      <b style="color:#1d1d1f">Shop Print Instructions:</b> In the print window, select Paper: <b>A4</b>, Layout: <b>Landscape</b>, Scale: <b>100% (Actual size)</b>, Margins: <b>None</b>. Never choose "Fit to printable area".
    </div>
  </div>
</div>

<sc-if value="{{ mpShowAdjust }}" hint-placeholder-val="{{ false }}">
  <div style="position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.72);backdrop-filter:blur(6px);display:flex;align-items:center;justify-content:center;padding:16px;box-sizing:border-box">
    <div style="background:#fff;border-radius:18px;max-width:540px;width:100%;padding:22px;box-shadow:0 24px 60px rgba(0,0,0,.35);display:flex;flex-direction:column;gap:16px;max-height:92vh;overflow-y:auto;box-sizing:border-box">
      <div style="display:flex;justify-content:space-between;align-items:center">
        <div style="font-size:17px;font-weight:800;color:#1d1d1f">Adjust Person {{ mpAdjPersonNum }} Photo</div>
        <button onClick="{{ mpCloseAdjust }}" aria-label="Close" style="width:36px;height:36px;border-radius:50%;border:1px solid #d2d2d7;background:#fff;font-size:20px;cursor:pointer;display:flex;align-items:center;justify-content:center">×</button>
      </div>

      <div style="display:flex;justify-content:center;background:repeating-conic-gradient(#ebebf0 0% 25%,#f5f5f7 0% 50%) 0 0/16px 16px;border-radius:12px;padding:14px">
        <canvas ref="{{ mpAdjRef }}" width="{{ mpAdjDispW }}" height="{{ mpAdjDispH }}" onPointerDown="{{ mpAdjDown }}" onPointerMove="{{ mpAdjMove }}" onPointerUp="{{ mpAdjUp }}" onWheel="{{ mpAdjWheel }}" style="width:{{ mpAdjDispW }}px;height:{{ mpAdjDispH }}px;box-shadow:0 0 0 2px #1d1d1f,0 8px 24px rgba(0,0,0,.25);cursor:grab;touch-action:none;background:#fff"></canvas>
      </div>
      <div style="font-size:12px;color:#6e6e73;text-align:center">Drag on photo to center face · Scroll or slider to zoom</div>

      <div style="display:flex;flex-direction:column;gap:12px">
        <label style="font-size:12.5px;font-weight:700;color:#1d1d1f;display:flex;flex-direction:column;gap:6px">
          <span style="display:flex;justify-content:space-between"><span>Zoom</span><b style="color:#1d1d1f">{{ mpAdjZoomPct }}</b></span>
          <input type="range" min="1" max="4" step="0.02" value="{{ mpAdjZoom }}" onChange="{{ setMpAdjZoom }}" style="width:100%;accent-color:#1d1d1f">
        </label>

        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px">
          <button onClick="{{ mpAdjRotL }}" style="padding:10px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:13.5px;font-weight:600;cursor:pointer">⟲ Left 90°</button>
          <button onClick="{{ mpAdjRotR }}" style="padding:10px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:13.5px;font-weight:600;cursor:pointer">Right 90° ⟳</button>
          <button onClick="{{ mpAdjFlip }}" style="padding:10px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:13.5px;font-weight:600;cursor:pointer">Flip ⇄</button>
        </div>

        <div style="display:flex;flex-direction:column;gap:6px">
          <span style="font-size:12px;font-weight:700;color:#6e6e73">Background Replacement</span>
          <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:6px">
            <sc-for list="{{ mpBgOpts }}" as="b" hint-placeholder-count="4">
              <button onClick="{{ b.pick }}" style="padding:8px 4px;border-radius:12px;font-size:12px;font-weight:700;cursor:pointer;border:2px solid {{ b.bd }};background:{{ b.bg }};color:{{ b.fg }};text-align:center">{{ b.name }}</button>
            </sc-for>
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <label style="font-size:12px;font-weight:600;color:#6e6e73;display:flex;flex-direction:column;gap:4px">
            Brightness {{ mpAdjBri }}%
            <input type="range" min="60" max="140" value="{{ mpAdjBri }}" onChange="{{ setMpAdjBri }}" style="accent-color:#1d1d1f">
          </label>
          <label style="font-size:12px;font-weight:600;color:#6e6e73;display:flex;flex-direction:column;gap:4px">
            Contrast {{ mpAdjCon }}%
            <input type="range" min="60" max="140" value="{{ mpAdjCon }}" onChange="{{ setMpAdjCon }}" style="accent-color:#1d1d1f">
          </label>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 2fr;gap:10px;margin-top:6px">
        <button onClick="{{ mpAdjReset }}" style="padding:12px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:14px;font-weight:600;cursor:pointer">Reset</button>
        <button onClick="{{ mpCloseAdjust }}" style="padding:12px;border-radius:12px;border:0;background:#1d1d1f;color:#fff;font-size:15px;font-weight:700;cursor:pointer">Done &amp; Apply</button>
      </div>
    </div>
  </div>
</sc-if>
</sc-if>
</main>
</sc-if>
<sc-if value="{{ isCps }}" hint-placeholder-val="{{ false }}">
<main style="display:flex;flex-direction:column;gap:20px;padding:20px clamp(14px,4vw,32px) 40px;max-width:1200px;width:100%;box-sizing:border-box;margin:0 auto">
<div style="display:flex;gap:8px;overflow-x:auto;scrollbar-width:none;padding:2px"><sc-for list="{{ cpSteps }}" as="s" hint-placeholder-count="3"><div style="flex:none;display:flex;align-items:center;gap:8px;padding:8px 14px;border-radius:999px;font-size:14px;font-weight:700;border:1px solid {{ s.bd }};background:{{ s.bg }};color:{{ s.fg }}"><span>{{ s.n }}</span><span>{{ s.label }}</span></div></sc-for></div>
<sc-if value="{{ cp1 }}" hint-placeholder-val="{{ true }}"><div style="display:grid;grid-template-columns:minmax(0,1fr);gap:20px;align-items:start;max-width:720px;width:100%;margin:0 auto">
<section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">1 · Output</div>
<div style="font-size:13px;color:#6e6e73">Sizes are in pixels. Type them exactly as the form asks.</div>
<label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Output format<select value="{{ cpFmt }}" onChange="{{ setCpFmt }}" style="padding:10px;border:1px solid #d2d2d7;border-radius:12px;font-size:16px;min-height:44px;width:100%;box-sizing:border-box"><option value="jpeg">JPG</option><option value="png">PNG (no KB limit)</option><option value="webp">WebP</option></select></label>
<div style="border-top:1px solid #e5e5ea"></div><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">2 · Exact size for each</div>
<sc-for list="{{ cpGroups }}" as="g" hint-placeholder-count="2"><div style="display:flex;flex-direction:column;gap:10px;padding:14px;border:1px solid #e5e5ea;border-radius:12px;background:#f5f5f7"><div style="font-size:15px;font-weight:700">{{ g.title }}</div>
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px"><label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Width (px)<input type="number" min="1" step="any" value="{{ g.w }}" onInput="{{ g.setW }}" style="padding:10px;border:1px solid #d2d2d7;border-radius:12px;font-size:16px;min-height:44px;width:100%;box-sizing:border-box"></label><label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Height (px)<input type="number" min="1" step="any" value="{{ g.h }}" onInput="{{ g.setH }}" style="padding:10px;border:1px solid #d2d2d7;border-radius:12px;font-size:16px;min-height:44px;width:100%;box-sizing:border-box"></label><label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Exact KB<input type="number" min="0" step="any" value="{{ g.kb }}" onInput="{{ g.setKb }}" style="padding:10px;border:1px solid #d2d2d7;border-radius:12px;font-size:16px;min-height:44px;width:100%;box-sizing:border-box"></label></div>
<div style="font-size:12px;color:#6e6e73">Output: {{ g.px }}</div></div></sc-for>
<button onClick="{{ cpNext }}" style="padding:14px;border-radius:12px;border:0;background:#0071e3;color:#fff;font-size:16px;font-weight:700;cursor:pointer;min-height:48px">Next: choose images →</button></section></div></sc-if>
<sc-if value="{{ cp2 }}" hint-placeholder-val="{{ false }}"><section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">3 · Choose images</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr));gap:14px"><sc-for list="{{ cpGroups }}" as="g" hint-placeholder-count="2"><div style="display:flex;flex-direction:column;gap:10px"><div onClick="{{ g.open }}" onDragOver="{{ cpDragOver }}" onDrop="{{ g.drop }}" style="border:2px dashed {{ g.bd }};border-radius:14px;padding:36px 14px;text-align:center;cursor:pointer;background:#f5f5f7;display:flex;flex-direction:column;gap:6px"><div style="font-size:17px;font-weight:700">{{ g.title }}</div><div style="font-size:14px;color:#6e6e73">{{ g.fileLbl }}</div><sc-if value="{{ g.has }}" hint-placeholder-val="{{ false }}"><div role="img" aria-label="Selected image" style="height:200px;width:100%;border-radius:12px;background-color:#fff;border:1px solid #e5e5ea;background-image:{{ g.bgi }};background-size:contain;background-repeat:no-repeat;background-position:center"></div></sc-if><div style="font-size:12px;color:#6e6e73">Tap or drop a JPG, PNG or WebP · needs {{ g.px }}</div></div><input type="file" accept="image/*" ref="{{ g.fileRef }}" onChange="{{ g.onFile }}" style="display:none"></div></sc-for></div>
<div style="display:grid;grid-template-columns:1fr 2fr;gap:10px"><button onClick="{{ cpBack }}" style="padding:14px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:16px;font-weight:600;cursor:pointer;min-height:48px;color:#1d1d1f">← Back</button><button onClick="{{ cpNext }}" style="padding:14px;border-radius:12px;border:0;background:#0071e3;color:#fff;font-size:16px;font-weight:700;cursor:pointer;min-height:48px">Next: fine-tune →</button></div></section></sc-if>
<sc-if value="{{ cp3 }}" hint-placeholder-val="{{ false }}"><div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr));gap:20px;align-items:start">
<sc-for list="{{ cpGroups }}" as="g" hint-placeholder-count="2"><section style="background:#fff;border:1px solid #e5e5ea;border-radius:20px;padding:clamp(14px,3vw,22px);box-shadow:none;display:flex;flex-direction:column;gap:14px"><div style="font-size:13px;font-weight:700;letter-spacing:.06em;color:#0071e3">{{ g.title }}</div>
<div style="display:flex;justify-content:center;background:repeating-conic-gradient(#ebebf0 0% 25%,#f5f5f7 0% 50%) 0 0/16px 16px;border-radius:10px;padding:14px"><canvas ref="{{ g.cv }}" width="10" height="10" style="max-width:100%;max-height:340px;width:auto;height:auto;background:#fff;box-shadow:0 2px 10px rgba(0,0,0,.2)"></canvas></div>
<div ref="{{ g.info }}" style="font-size:13px;font-weight:700;color:#1d1d1f"></div>
<sc-if value="{{ g.isPhoto }}" hint-placeholder-val="{{ false }}"><div style="display:grid;grid-template-columns:1fr 1fr;gap:10px"><label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Name<input type="text" value="{{ cpNm }}" onInput="{{ setCpNm }}" placeholder="e.g. RAHUL KUMAR" style="padding:10px;border:1px solid #d2d2d7;border-radius:12px;font-size:16px;min-height:44px;width:100%;box-sizing:border-box"></label><label style="font-size:12px;color:#6e6e73;display:flex;flex-direction:column;gap:4px">Date of birth<input type="date" value="{{ cpDob }}" onChange="{{ setCpDob }}" style="padding:10px;border:1px solid #d2d2d7;border-radius:12px;font-size:16px;min-height:44px;width:100%;box-sizing:border-box"></label></div></sc-if>
<button onClick="{{ g.dl }}" style="padding:14px;border-radius:12px;border:0;background:#0071e3;color:#fff;font-size:16px;font-weight:700;cursor:pointer;min-height:48px">Download {{ g.title }}</button></section></sc-for></div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;max-width:520px"><button onClick="{{ cpBack }}" style="padding:14px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:16px;font-weight:600;cursor:pointer;min-height:48px;color:#1d1d1f">← Back</button><button onClick="{{ cpAll }}" style="padding:14px;border-radius:12px;border:1px solid #d2d2d7;background:#fff;font-size:16px;font-weight:600;cursor:pointer;min-height:48px;color:#1d1d1f">Download both</button></div></sc-if>
</main></sc-if>
<template id="__bundler_thumbnail"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="#1d1d1f"/><text x="50" y="66" font-size="52" font-weight="800" text-anchor="middle" fill="#fff" font-family="Arial">H</text><circle cx="74" cy="30" r="7" fill="#ff9500"/></svg></template>
</div>
</x-dc>
@endverbatim
@include('partials.tool-about')
@verbatim
<script type="text/x-dc" data-dc-script>
class Component extends DCLogic {
  state = { ppMode: 'single', mpGap: 1.2, mpCount: 4, mpLayout4: 'quad', mpLayout2: 'topbot', mpCutLines: true, mpDivLines: true, mpEditIdx: null, mpPeople: [{ name: '', dob: '', z: 1, x: 0, y: 0, rot: 0, flip: false, bg: '#ffffff', bri: 100, con: 100, fn: '' }, { name: '', dob: '', z: 1, x: 0, y: 0, rot: 0, flip: false, bg: '#ffffff', bri: 100, con: 100, fn: '' }, { name: '', dob: '', z: 1, x: 0, y: 0, rot: 0, flip: false, bg: '#ffffff', bri: 100, con: 100, fn: '' }, { name: '', dob: '', z: 1, x: 0, y: 0, rot: 0, flip: false, bg: '#ffffff', bri: 100, con: 100, fn: '' }], wtab: 1, ppsheet: 'full', ppland: false, ppcols: 4, pprows: 2, ppox: 0, ppoy: 0, ppn: null, ppgap: 2, ppmar: 3, pporient: 'landscape', ppmode: 'half', ppcut: true, ppenl: false, ppalign: 'centre', ppstep: 1, ppname: '', ppdob: '', ppsz: 0, ppw: 413, pph: 531, ppz: 1, ppx: 0, ppy: 0, pprot: 0, ppang: 0, ppflip: false, ppbri: 100, ppcon: 100, ppsat: 100, ppbg: '#ffffff', ppbd: 3, ppbc: '#222222', ppcount: 8, ppok: false, ppfn: '', sigOnly: false, toast: null, lang: 'en', theme: 'light', type: 'photo', pi: 0, cw: 300, ch: 300, ckb: 100, hasImg: false, fileName: '', zoom: 1, ox: 0, oy: 0, rot: 0, angle: 0, flip: false, bri: 100, con: 100, bg: '#ffffff', status: '', ak: 'upload', amode: 'fit', aor: 'auto', amg: 10, aw: 100, aname: '', aview: 'single', idw: 85.6, idh: 54, idgap: 10, idGuides: true, fname: '', bname: '', tab: 'ppw', hdir: 'e2h', hbusy: false, cadv: false, hmg: 5, hsel: 0, hscan: 'off', hshow: 'scan', hname: ['', ''], hs: [{ zoom: 1, ox: 0, oy: 0, rot: 0, bri: 100, con: 100, mode: 'fit' }, { zoom: 1, ox: 0, oy: 0, rot: 0, bri: 100, con: 100, mode: 'fit' }], cfmt: 'jpg', cq: 85, cmax: 0, cbusy: false, cn: 0, ptool: 'img', pgs: 'a4', por: 'auto', pmg: 10, pcm: 'strong', pcq: 85, pdpi: 150, ptarget: 0, pgray: false, pbusy: false, pmsg: '', pnn: 0, vq: 'high', vsp: 'bal', vres: 0, vmute: false, vn: 0, hfont: 'Noto Sans Devanagari', hfs: 22, hlh: 1.6, hbold: false, hal: 'left', hrich: false, hin: '', hout: '', hwords: [], hact: '', hAuto: false, hcopied: false, pn: 8, paper: '46', psw: 35, psh: 45, pname: '', pdate: '', pguides: true, cp: { step: 1, unit: 'px', dpi: 300, bg: '#ffffff', fmt: 'jpeg', pw: 200, ph: 230, pkb: 50, sw: 140, sh: 60, skb: 20, pz: 1, px: 0, py: 0, sz: 1, sx: 0, sy: 0, pn: '', sn: '', f0: '', f1: '', nm: '', dob: '' } };
  mpImgs = [null, null, null, null];
  mpFRefs = [React.createRef(), React.createRef(), React.createRef(), React.createRef()];
  mpSheetRef = React.createRef();
  mpAdjRef = React.createRef();
  mpDrag = null;
  prevRef = React.createRef(); aprevRef = React.createRef(); afileRef = React.createRef(); aimg = null; fimg = null; bimg = null; ffileRef = React.createRef(); bfileRef = React.createRef();
  himg = [null, null]; hRef0 = React.createRef(); hRef1 = React.createRef(); hdrag = null;
  loadHalf(f, i) {
    if (!this.okImg(f)) return;
    const im = new Image();
    im.onload = () => { this.himg[i] = im; this.setState((q) => { const hn = q.hname.slice(); hn[i] = f.name; return { hname: hn, hsel: i }; }); };
    im.src = URL.createObjectURL(f);
  }
  updH(p) { this.setState((q) => { const hs = q.hs.slice(); hs[q.hsel] = { ...hs[q.hsel], ...p }; return { hs }; }); }
  scanCanvas(tc, mode) {
    const ctx = tc.getContext('2d'), d = ctx.getImageData(0, 0, tc.width, tc.height), p = d.data, hist = new Uint32Array(256); let n = 0;
    for (let i = 0; i < p.length; i += 4) { if (p[i + 3] < 200) continue; hist[((p[i] * 299 + p[i + 1] * 587 + p[i + 2] * 114) / 1000) | 0]++; n++; }
    if (!n) return;
    let c = 0, lo = 0, hi = 255;
    for (let v = 0; v < 256; v++) { c += hist[v]; if (c >= n * 0.01) { lo = v; break; } }
    c = 0; for (let v = 0; v < 256; v++) { c += hist[v]; if (c >= n * 0.85) { hi = v; break; } }
    hi = Math.max(hi, lo + 40); const sc = 255 / (hi - lo), cl = (x) => (x < 0 ? 0 : x > 255 ? 255 : x);
    for (let i = 0; i < p.length; i += 4) {
      if (p[i + 3] === 0) continue;
      if (mode === 'auto') { p[i] = cl((p[i] - lo) * sc); p[i + 1] = cl((p[i + 1] - lo) * sc); p[i + 2] = cl((p[i + 2] - lo) * sc); }
      else { let g = cl(((p[i] * 299 + p[i + 1] * 587 + p[i + 2] * 114) / 1000 - lo) * sc); if (mode === 'bw') g = g > 150 ? 255 : 0; p[i] = p[i + 1] = p[i + 2] = g; }
      p[i + 3] = 255;
    }
    ctx.putImageData(d, 0, 0);
  }
  renderHalf(dpi, useScan) {
    const s = this.state, k = dpi / 25.4, W = 210, H = 297, m = s.hmg;
    const cv = document.createElement('canvas'); cv.width = Math.round(W * k); cv.height = Math.round(H * k);
    const ctx = cv.getContext('2d'); ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, cv.width, cv.height);
    for (let i = 0; i < 2; i++) {
      const im = this.himg[i]; if (!im) continue;
      const q = s.hs[i], w = Math.round((W - 2 * m) * k), h = Math.round((H / 2 - 2 * m) * k);
      const tc = document.createElement('canvas'); tc.width = w; tc.height = h; const t = tc.getContext('2d');
      const sw = q.rot % 180 !== 0, iw = sw ? im.height : im.width, ih = sw ? im.width : im.height;
      const kk = (q.mode === 'fill' ? Math.max : Math.min)(w / iw, h / ih) * q.zoom;
      t.filter = 'brightness(' + q.bri + '%) contrast(' + q.con + '%)';
      t.translate(w / 2 + q.ox * k, h / 2 + q.oy * k); t.rotate((q.rot * Math.PI) / 180); t.scale(kk, kk);
      t.drawImage(im, -im.width / 2, -im.height / 2);
      if (useScan && s.hscan !== 'off') this.scanCanvas(tc, s.hscan);
      ctx.drawImage(tc, Math.round(m * k), Math.round((i * H / 2 + m) * k));
    }
    return { cv, W, H, mm: [W - 2 * m, H / 2 - 2 * m], land: false };
  }
  hdict = { hai: 'है', hain: 'हैं', ho: 'हो', hoon: 'हूँ', main: 'मैं', mai: 'मैं', mein: 'में', ka: 'का', ki: 'की', ke: 'के', ko: 'को', se: 'से', par: 'पर', aur: 'और', kya: 'क्या', kyun: 'क्यों', kyu: 'क्यों', nahi: 'नहीं', nahin: 'नहीं', mera: 'मेरा', meri: 'मेरी', mere: 'मेरे', tum: 'तुम', tumhara: 'तुम्हारा', aap: 'आप', hum: 'हम', ye: 'ये', yeh: 'यह', wo: 'वो', woh: 'वह', is: 'इस', us: 'उस', kaise: 'कैसे', kaun: 'कौन', kab: 'कब', kahan: 'कहाँ', kuch: 'कुछ', bahut: 'बहुत', accha: 'अच्छा', achha: 'अच्छा', theek: 'ठीक', dhanyavad: 'धन्यवाद', shukriya: 'शुक्रिया', namaste: 'नमस्ते', school: 'स्कूल', class: 'क्लास', sir: 'सर', madam: 'मैडम', please: 'प्लीज़', thanks: 'थैंक्स', ji: 'जी', haan: 'हाँ', na: 'ना', to: 'तो', bhi: 'भी', tha: 'था', thi: 'थी', the: 'थे', raha: 'रहा', rahi: 'रही', rahe: 'रहे', karna: 'करना', kar: 'कर', liye: 'लिए', jo: 'जो', jab: 'जब', tab: 'तब', agar: 'अगर', lekin: 'लेकिन', magar: 'मगर', ab: 'अब', abhi: 'अभी', sab: 'सब', koi: 'कोई', apna: 'अपना', iska: 'इसका', uska: 'उसका', hindi: 'हिंदी', bharat: 'भारत', india: 'इंडिया', name: 'नेम', mujhe: 'मुझे', tumhe: 'तुम्हें', humein: 'हमें', unka: 'उनका', unhe: 'उन्हें', ek: 'एक', do: 'दो', teen: 'तीन', char: 'चार', paanch: 'पाँच', rupaye: 'रुपये', ghar: 'घर', naam: 'नाम', pita: 'पिता', mata: 'माता', pitaji: 'पिताजी', kaam: 'काम', din: 'दिन', raat: 'रात', paani: 'पानी', khana: 'खाना' };
  hcons = [['ksh', 'क्ष'], ['chh', 'छ'], ['gy', 'ज्ञ'], ['kh', 'ख'], ['gh', 'घ'], ['ch', 'च'], ['jh', 'झ'], ['Th', 'ठ'], ['Dh', 'ढ'], ['th', 'थ'], ['dh', 'ध'], ['ph', 'फ'], ['bh', 'भ'], ['sh', 'श'], ['ng', 'ङ'], ['T', 'ट'], ['D', 'ड'], ['N', 'ण'], ['S', 'ष'], ['L', 'ळ'], ['k', 'क'], ['g', 'ग'], ['c', 'क'], ['j', 'ज'], ['t', 'त'], ['d', 'द'], ['n', 'न'], ['p', 'प'], ['b', 'ब'], ['m', 'म'], ['y', 'य'], ['r', 'र'], ['l', 'ल'], ['v', 'व'], ['w', 'व'], ['s', 'स'], ['h', 'ह'], ['f', 'फ'], ['z', 'ज'], ['q', 'क'], ['x', 'क्स']];
  hvow = [['aa', 'आ', 'ा'], ['ai', 'ऐ', 'ै'], ['au', 'औ', 'ौ'], ['ee', 'ई', 'ी'], ['ii', 'ई', 'ी'], ['oo', 'ऊ', 'ू'], ['uu', 'ऊ', 'ू'], ['a', 'अ', ''], ['i', 'इ', 'ि'], ['u', 'उ', 'ु'], ['e', 'ए', 'े'], ['o', 'ओ', 'ो']];
  hword(w) {
    const lw = w.toLowerCase(); if (this.hdict[lw]) return this.hdict[lw];
    w = w[0].toLowerCase() + w.slice(1);
    let o = '', pend = false, i = 0;
    while (i < w.length) {
      const rest = w.slice(i); let m;
      if ((m = this.hcons.find((c) => rest.startsWith(c[0])))) { if (pend) o += '्'; o += m[1]; pend = true; i += m[0].length; continue; }
      if ((m = this.hvow.find((v) => rest.toLowerCase().startsWith(v[0])))) { o += pend ? m[2] : m[1]; pend = false; i += m[0].length; continue; }
      const ch = w[i], sp = { M: 'ं', H: 'ः', '~': 'ँ' }[ch];
      o += sp || ch; pend = false; i++;
    }
    return o;
  }
  hconv(s) {
    return s.split(/(\{[^}]*\})/).map((p) => (p[0] === '{' && p.endsWith('}') ? p.slice(1, -1) : p.replace(/[A-Za-z~]+/g, (w) => this.hword(w)))).join('');
  }
  hcopy(txt) {
    const fb = () => { const r = this.houtRef.current; if (r) { r.select(); try { document.execCommand('copy'); } catch (e) {} } };
    if (navigator.clipboard && navigator.clipboard.writeText) return navigator.clipboard.writeText(txt).catch(fb);
    fb(); return Promise.resolve();
  }
  hfonts = { 'Noto Sans Devanagari': 'sans-serif', 'Noto Serif Devanagari': 'serif', Hind: 'sans-serif', Mukta: 'sans-serif', Kalam: 'cursive', 'Baloo 2': 'sans-serif', 'Tiro Devanagari Hindi': 'serif', 'Rozha One': 'serif', 'Yatra One': 'cursive', Mangal: 'sans-serif' };
  hhtml() {
    const s = this.state, esc = (x) => x.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/\n/g, '<br>');
    return '<div style="font-family:\'' + s.hfont + '\',Mangal,sans-serif;font-size:' + s.hfs + 'px;line-height:' + s.hlh + ';font-weight:' + (s.hbold ? 700 : 400) + ';text-align:' + s.hal + '">' + esc(s.hout) + '</div>';
  }
  houtRef = React.createRef(); hcache = {}; hpick = {}; hpend = {}; hedited = false;
  hbuild(v) {
    const words = []; let out = '';
    v.split(/(\{[^}]*\}|[A-Za-z~]+)/).forEach((p) => {
      if (!p) return;
      if (/^[A-Za-z~]+$/.test(p)) {
        const k = p.toLowerCase(), c = this.hcache[k], hi = this.hpick[k] || (c && c[0]) || this.hword(p);
        if (!c) this.hfetch(k);
        words.push({ w: k, hi }); out += hi;
      } else out += p[0] === '{' && p.endsWith('}') ? p.slice(1, -1) : p.replace(/\d\.\d|\.{2,}|\./g, (m) => (m === '.' ? '।' : m));
    });
    return { out, words };
  }
  hfetch(k) {
    if (this.hpend[k] || k.length > 40) return; this.hpend[k] = 1;
    fetch('https://inputtools.google.com/request?text=' + encodeURIComponent(k) + '&itc=hi-t-i0-und&num=8&cp=0&cs=1&ie=utf-8&oe=utf-8&app=demopage')
      .then((r) => r.json()).then((j) => { const c = j && j[0] === 'SUCCESS' && j[1][0][1]; if (c && c.length) this.hcache[k] = c; })
      .catch(() => {}).then(() => {
        delete this.hpend[k];
        if (this.hcache[k] && !this.hedited) { const b = this.hbuild(this.state.hin); this.setState({ hout: b.out, hwords: b.words }); if (this.state.hAuto && b.out) this.hcopy(b.out); }
      });
  }
  hrefresh(v, act) { if (this.state.hdir === 'r2e' || this.state.hdir === 'h2e') { this.setState({ hin: v, hwords: [], hact: '' }); this.r2e(v); return ''; } const b = this.hbuild(v); this.hedited = false; this.setState({ hin: v, hout: b.out, hwords: b.words, hact: act || (b.words.length ? b.words[b.words.length - 1].w : '') }); return b.out; }
  citems = []; cver = 0; cFileRef = React.createRef(); ctimer = null;
  cfmtSz(b) { return b < 1024 ? b + ' B' : b < 1048576 ? (b / 1024).toFixed(1) + ' KB' : (b / 1048576).toFixed(2) + ' MB'; }
  cAdd(files) {
    const ok = /^image\/(jpeg|png|webp)$/, all = [...files], good = all.filter((f) => ok.test(f.type) || /\.(jpe?g|png|webp)$/i.test(f.name));
    if (!good.length) return this.notify('No supported images found. Please choose JPG, JPEG, PNG or WebP files.');
    if (good.length < all.length) this.notify('Some files were skipped. Only JPG, JPEG, PNG and WebP are supported.');
    let room = 10 - this.citems.length, big = 0, over = 0;
    good.forEach((f) => { if (f.size > 10485760) { big++; return; } if (room <= 0) { over++; return; } room--; this.citems.push({ id: Math.random().toString(36).slice(2), file: f, thumb: URL.createObjectURL(f), blob: null, outName: f.name }); });
    if (big) this.notify(big + ' file' + (big > 1 ? 's are' : ' is') + ' over 10 MB and was skipped.'); else if (over) this.notify('You can add up to 10 images at a time. Extra files were skipped.');
    this.cver++; this.setState({ cn: Math.random(), cbusy: false });
  }
  cReset() { this.citems.forEach((i) => { i.blob = null; i.note = ''; }); this.cver++; this.setState({ cn: Math.random(), cbusy: false }); }
  cRun() {
    const v = ++this.cver, st = this.state; this.setState({ cbusy: true });
    (async () => {
      for (const it of this.citems.slice()) {
        if (v !== this.cver) return; if (it.blob) continue;
        try { await this.cOne(it, st); } catch (e) { it.blob = it.file; it.outName = it.file.name; }
        if (v === this.cver) this.setState({ cn: Math.random() });
      }
      if (v === this.cver) this.setState({ cbusy: false });
    })();
  }
  async cPng(cv, st) {
    if (!window.CompressionStream) return null;
    await new Promise((r) => setTimeout(r));
    const w = cv.width, h = cv.height, p = cv.getContext('2d').getImageData(0, 0, w, h).data, n = w * h, K = st.cq >= 70 ? 256 : st.cq >= 50 ? 128 : 64, hist = new Map(), step = Math.max(1, Math.floor(n / 500000));
    let trans = false; for (let i = 0; i < n; i++) if (p[i * 4 + 3] < 255) { trans = true; break; }
    for (let i = 0; i < n; i += step) { const o = i * 4, k = ((p[o] >> 3) << 13) | ((p[o + 1] >> 3) << 8) | ((p[o + 2] >> 3) << 3) | (p[o + 3] >> 5); hist.set(k, (hist.get(k) || 0) + 1); }
    const ents = [...hist].map(([k, c]) => ({ v: [((k >> 13) & 31) * 8 + 4, ((k >> 8) & 31) * 8 + 4, ((k >> 3) & 31) * 8 + 4, Math.round((k & 7) * 255 / 7)], c }));
    const info = (l) => { let best = 0, ch = 0, tot = 0; for (let j = 0; j < 4; j++) { let mn = 255, mx = 0; for (const e of l) { if (e.v[j] < mn) mn = e.v[j]; if (e.v[j] > mx) mx = e.v[j]; } if (mx - mn > best) { best = mx - mn; ch = j; } } for (const e of l) tot += e.c; return { l, ch, score: l.length > 1 ? best * Math.sqrt(tot) : 0 }; };
    const boxes = [info(ents)];
    while (boxes.length < K) {
      let bi = -1, bs = 0; boxes.forEach((b, i) => { if (b.score > bs) { bs = b.score; bi = i; } }); if (bi < 0) break;
      const b = boxes[bi], ch = b.ch; b.l.sort((x, y) => x.v[ch] - y.v[ch]); let tot = 0; for (const e of b.l) tot += e.c; let acc = 0, cut = 1;
      for (let i = 0; i < b.l.length - 1; i++) { acc += b.l[i].c; cut = i + 1; if (acc >= tot / 2) break; }
      boxes.splice(bi, 1, info(b.l.slice(0, cut)), info(b.l.slice(cut)));
    }
    const pal = boxes.map((b) => { let s = [0, 0, 0, 0], t = 0; for (const e of b.l) { for (let j = 0; j < 4; j++) s[j] += e.v[j] * e.c; t += e.c; } return s.map((x) => Math.round(x / t)); });
    const cache = new Int16Array(262144).fill(-1), idx = new Uint8Array(n), photo = hist.size > K * 6;
    let er = new Int16Array((w + 2) * 3), en = new Int16Array((w + 2) * 3);
    const cl = (x) => x < 0 ? 0 : x > 255 ? 255 : x;
    for (let y = 0; y < h; y++) {
      for (let x = 0; x < w; x++) {
        const o = (y * w + x) * 4, a = p[o + 3], i3 = (x + 1) * 3; let r = p[o], g = p[o + 1], b = p[o + 2];
        if (photo && a > 127) { r = cl(r + (er[i3] >> 4)); g = cl(g + (er[i3 + 1] >> 4)); b = cl(b + (er[i3 + 2] >> 4)); }
        const key = ((r >> 3) << 13) | ((g >> 3) << 8) | ((b >> 3) << 3) | (a >> 5); let j = cache[key];
        if (j < 0) { let bd = 1e9; for (let q = 0; q < pal.length; q++) { const c = pal[q], d = (r - c[0]) * (r - c[0]) + (g - c[1]) * (g - c[1]) + (b - c[2]) * (b - c[2]) + (a - c[3]) * (a - c[3]); if (d < bd) { bd = d; j = q; } } cache[key] = j; }
        idx[y * w + x] = j;
        if (photo && a > 127) { const c = pal[j], e = [r - c[0], g - c[1], b - c[2]]; for (let k = 0; k < 3; k++) { er[i3 + 3 + k] += e[k] * 7; en[x * 3 + k] += e[k] * 3; en[i3 + k] += e[k] * 5; en[i3 + 3 + k] += e[k]; } }
      }
      er = en; en = new Int16Array((w + 2) * 3);
    }
    const raw = new Uint8Array(h * (w + 1)); for (let y = 0; y < h; y++) raw.set(idx.subarray(y * w, y * w + w), y * (w + 1) + 1);
    const z = new Uint8Array(await new Response(new Blob([raw]).stream().pipeThrough(new CompressionStream('deflate'))).arrayBuffer());
    const chunk = (t, d) => { const o = new Uint8Array(12 + d.length), v = new DataView(o.buffer); v.setUint32(0, d.length); for (let i = 0; i < 4; i++) o[4 + i] = t.charCodeAt(i); o.set(d, 8); v.setUint32(8 + d.length, this.crc(o.subarray(4, 8 + d.length))); return o; };
    const ih = new Uint8Array(13), iv = new DataView(ih.buffer); iv.setUint32(0, w); iv.setUint32(4, h); ih[8] = 8; ih[9] = 3;
    const plte = new Uint8Array(pal.length * 3); pal.forEach((c, i) => { plte[i * 3] = c[0]; plte[i * 3 + 1] = c[1]; plte[i * 3 + 2] = c[2]; });
    const parts = [new Uint8Array([137, 80, 78, 71, 13, 10, 26, 10]), chunk('IHDR', ih), chunk('PLTE', plte)];
    if (trans) parts.push(chunk('tRNS', new Uint8Array(pal.map((c) => c[3]))));
    parts.push(chunk('IDAT', z), chunk('IEND', new Uint8Array(0)));
    return new Blob(parts, { type: 'image/png' });
  }
  async cOne(it, st) {
    const ft = it.file.type, same = st.cfmt === 'same', type = same ? (ft === 'image/png' ? 'image/png' : ft === 'image/webp' ? 'image/webp' : 'image/jpeg') : { jpg: 'image/jpeg', jpeg: 'image/jpeg', png: 'image/png', webp: 'image/webp' }[st.cfmt];
    const im = await new Promise((res, rej) => { const i = new Image(); i.onload = () => res(i); i.onerror = rej; i.src = it.thumb; });
    let w = im.naturalWidth, h = im.naturalHeight; const m = st.cmax, big = Math.max(w, h);
    if (m && big > m) { w = Math.round(w * m / big); h = Math.round(h * m / big); }
    const cv = document.createElement('canvas'); cv.width = w; cv.height = h; const ctx = cv.getContext('2d');
    if (type === 'image/jpeg') { ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, w, h); }
    ctx.imageSmoothingQuality = 'high'; ctx.drawImage(im, 0, 0, w, h);
    let b = await new Promise((r) => cv.toBlob(r, type, type === 'image/png' ? undefined : st.cq / 100));
    if (type === 'image/png' && st.cq < 95) { const q = await this.cPng(cv, st); if (q && (!b || q.size < b.size)) b = q; }
    const ext = { 'image/jpeg': 'jpg', 'image/png': 'png', 'image/webp': 'webp' }[type], base = it.file.name.replace(/\.[^.]+$/, '');
    if (!b || b.type !== type) { b = it.file; it.outName = it.file.name; it.note = 'format not supported'; }
    else if (type === (ft === 'image/jpg' ? 'image/jpeg' : ft) && b.size >= it.file.size && w === im.naturalWidth) { b = it.file; it.outName = it.file.name; }
    else it.outName = base + '-compressed.' + (st.cfmt === 'jpeg' ? 'jpeg' : ext);
    it.blob = b;
  }
  crc(u8) { if (!this.crcT) { this.crcT = []; for (let n = 0; n < 256; n++) { let c = n; for (let k = 0; k < 8; k++) c = c & 1 ? 0xedb88320 ^ (c >>> 1) : c >>> 1; this.crcT[n] = c >>> 0; } } let c = 0xffffffff; for (let i = 0; i < u8.length; i++) c = this.crcT[(c ^ u8[i]) & 255] ^ (c >>> 8); return (c ^ 0xffffffff) >>> 0; }
  async cZip(list) {
    const enc = new TextEncoder(), parts = [], cen = []; let off = 0; const used = {};
    for (const it of list) {
      let nm = it.outName; if (used[nm]) nm = (used[nm]++) + '-' + nm; else used[nm] = 1;
      const nb = enc.encode(nm), data = new Uint8Array(await it.blob.arrayBuffer()), crc = this.crc(data);
      const lh = new DataView(new ArrayBuffer(30)); lh.setUint32(0, 0x04034b50, true); lh.setUint16(4, 20, true); lh.setUint16(6, 0x800, true); lh.setUint32(14, crc, true); lh.setUint32(18, data.length, true); lh.setUint32(22, data.length, true); lh.setUint16(26, nb.length, true);
      parts.push(lh, nb, data);
      const ch = new DataView(new ArrayBuffer(46)); ch.setUint32(0, 0x02014b50, true); ch.setUint16(4, 20, true); ch.setUint16(6, 20, true); ch.setUint16(8, 0x800, true); ch.setUint32(16, crc, true); ch.setUint32(20, data.length, true); ch.setUint32(24, data.length, true); ch.setUint16(28, nb.length, true); ch.setUint32(42, off, true);
      cen.push(ch, nb); off += 30 + nb.length + data.length;
    }
    const csz = cen.reduce((s, x) => s + (x.byteLength || x.length), 0), end = new DataView(new ArrayBuffer(22));
    end.setUint32(0, 0x06054b50, true); end.setUint16(8, list.length, true); end.setUint16(10, list.length, true); end.setUint32(12, csz, true); end.setUint32(16, off, true);
    return new Blob([...parts, ...cen, end], { type: 'application/zip' });
  }
  cSave(blob, name) { const a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = name; a.click(); }
  vitems = []; vFileRef = React.createRef(); vff = null; vrun = false; vcancel = false; verr = '';
  vSz(b) { return b < 1048576 ? (b / 1024).toFixed(0) + ' KB' : b < 1073741824 ? (b / 1048576).toFixed(1) + ' MB' : (b / 1073741824).toFixed(2) + ' GB'; }
  vAdd(files) {
    if (![...files].some((f) => f.type.startsWith('video/') || /\.(mkv|avi|mov|m4v|webm|mp4|wmv|flv)$/i.test(f.name))) this.notify('No videos found. Please choose MP4, MOV, MKV, WebM or AVI files.');
    [...files].filter((f) => f.type.startsWith('video/') || /\.(mkv|avi|mov|m4v|webm|mp4|wmv|flv)$/i.test(f.name)).forEach((f) => this.vitems.push({ id: Math.random().toString(36).slice(2), file: f, st: 'wait', p: 0, blob: null, out: f.name }));
    this.setState({ vn: Math.random() });
  }
  vTick() { this.setState({ vn: Math.random() }); }
  async vLoad() {
    if (this.vff) return this.vff;
    const base = 'https://unpkg.com/@ffmpeg/', blobURL = async (u, type) => URL.createObjectURL(new Blob([await (await fetch(u)).arrayBuffer()], { type }));
    if (!window.FFmpegWASM) await new Promise((res, rej) => { const s = document.createElement('script'); s.src = base + 'ffmpeg@0.12.10/dist/umd/ffmpeg.js'; s.onload = res; s.onerror = rej; document.head.appendChild(s); });
    const ff = new window.FFmpegWASM.FFmpeg();
    await ff.load({ coreURL: await blobURL(base + 'core@0.12.6/dist/umd/ffmpeg-core.js', 'text/javascript'), wasmURL: await blobURL(base + 'core@0.12.6/dist/umd/ffmpeg-core.wasm', 'application/wasm'), classWorkerURL: await blobURL(base + 'ffmpeg@0.12.10/dist/umd/814.ffmpeg.js', 'text/javascript') });
    this.vff = ff; return ff;
  }
  async vStart() {
    if (this.vrun) { this.vcancel = true; if (this.vff) { try { this.vff.terminate(); } catch (e) {} this.vff = null; } return; }
    const todo = this.vitems.slice(); if (!todo.length) return;
    todo.forEach((x) => { x.st = 'wait'; x.p = 0; x.blob = null; }); this.vrun = true; this.vcancel = false; this.verr = ''; this.vTick();
    const st = this.state, CRF = { lossless: 18, high: 23, small: 28 }[st.vq], PRE = { fast: 'veryfast', bal: 'medium', best: 'slow' }[st.vsp];
    try {
      this.vload = true; this.vTick(); const ff = await this.vLoad(); this.vload = false;
      for (const it of todo) {
        if (this.vcancel) break;
        it.st = 'work'; this.vTick();
        const ext = (it.file.name.match(/\.([a-z0-9]+)$/i) || [, 'mp4'])[1].toLowerCase(), canCopy = /^(mp4|mov|m4v)$/.test(ext);
        const onP = ({ progress }) => { it.p = Math.max(0, Math.min(1, progress)); this.vTick(); }; ff.on('progress', onP);
        try {
          await ff.writeFile('in.' + ext, new Uint8Array(await it.file.arrayBuffer()));
          const args = ['-i', 'in.' + ext, '-c:v', 'libx264', '-crf', String(CRF), '-preset', PRE, '-pix_fmt', 'yuv420p'];
          if (st.vres) args.push('-vf', 'scale=-2:min(ih\\,' + st.vres + ')');
          if (st.vmute) args.push('-an'); else if (canCopy) args.push('-c:a', 'copy'); else args.push('-c:a', 'aac', '-b:a', '160k');
          args.push('-movflags', '+faststart', '-y', 'out.mp4');
          const code = await ff.exec(args);
          if (code !== 0) throw new Error('encode failed');
          const data = await ff.readFile('out.mp4'), blob = new Blob([data.buffer], { type: 'video/mp4' });
          if (blob.size >= it.file.size && !st.vres && canCopy && ext === 'mp4') { it.blob = it.file; it.note = 'already efficient — original kept'; it.out = it.file.name; }
          else { it.blob = blob; it.note = ''; it.out = it.file.name.replace(/\.[^.]+$/, '') + '-compressed.mp4'; }
          it.st = 'done'; it.p = 1;
        } catch (e) { if (!this.vcancel) { it.st = 'err'; this.verr = 'Could not compress ' + it.file.name + '. Try another quality or a different file.'; } }
        try { ff.off('progress', onP); await ff.deleteFile('in.' + ext); await ff.deleteFile('out.mp4'); } catch (e) {}
        this.vTick();
      }
    } catch (e) { this.verr = 'The encoder could not load. Check your internet connection and try again.'; }
    this.vload = false; this.vrun = false;
    if (this.vcancel) todo.forEach((x) => { if (x.st !== 'done') { x.st = 'wait'; x.p = 0; } });
    this.vTick();
  }
  pf = []; pres = []; pHtml = ''; pPrevRef = React.createRef(); xFileRef = React.createRef(); pLibs = {};
  xSz(b) { return b < 1048576 ? (b / 1024).toFixed(0) + ' KB' : (b / 1048576).toFixed(2) + ' MB'; }
  pScript(url) { return this.pLibs[url] || (this.pLibs[url] = new Promise((res, rej) => { const s = document.createElement('script'); s.src = url; s.onload = res; s.onerror = () => { delete this.pLibs[url]; rej(new Error('load')); }; document.head.appendChild(s); })); }
  pTick(msg) { this.setState({ pnn: Math.random(), ...(msg !== undefined ? { pmsg: msg } : {}) }); }
  pToolSet(k) { this.pf = []; this.pres = []; this.pHtml = ''; this.setState({ ptool: k, pmsg: '', pnn: Math.random() }); }
  async pAdd(files) {
    const k = this.state.ptool, ok = { img: (f) => f.type.startsWith('image/'), doc: (f) => /\.(docx|txt)$/i.test(f.name), p2d: (f) => /\.pdf$/i.test(f.name) || f.type === 'application/pdf', cmp: (f) => /\.pdf$/i.test(f.name) || f.type === 'application/pdf' }[k];
    let L = [...files].filter(ok); if (!L.length) { this.pTick('That file type isn’t supported for this tool.'); this.notify('That file type is not supported for this tool.'); return; }
    if (k === 'doc' || k === 'p2d') { L = [L[0]]; this.pf = []; }
    L.forEach((f) => this.pf.push({ id: Math.random().toString(36).slice(2), file: f, thumb: k === 'img' ? URL.createObjectURL(f) : '' }));
    this.pres = []; this.pTick('');
    if (k === 'doc') {
      try {
        this.pTick('Reading document…'); const f = L[0];
        if (/\.txt$/i.test(f.name)) this.pHtml = '<pre style="white-space:pre-wrap;font:inherit;margin:0">' + (await f.text()).replace(/&/g, '&amp;').replace(/</g, '&lt;') + '</pre>';
        else { await this.pScript('https://unpkg.com/mammoth@1.6.0/mammoth.browser.min.js'); this.pHtml = (await window.mammoth.convertToHtml({ arrayBuffer: await f.arrayBuffer() })).value; }
        this.pTick('');
      } catch (e) { this.pHtml = ''; this.pTick('Could not read this document.'); }
    }
  }
  paintPdf() { const el = this.pPrevRef.current; if (el && el.innerHTML !== this.pHtml) el.innerHTML = this.pHtml; }
  async pRun() {
    const st = this.state, k = st.ptool; if (!this.pf.length || st.pbusy) return;
    this.pres = []; this.setState({ pbusy: true, pmsg: 'Working…' });
    try {
      if (k === 'img') await this.pImg(); else if (k === 'doc') this.pPrint(); else if (k === 'p2d') await this.pToDoc(); else await this.pCmp();
    } catch (e) { this.notify('Something went wrong. Please try another file.'); this.pres = []; this.setState({ pmsg: 'Something went wrong' + (e && e.message === 'load' ? ' — could not load the tools. Check your internet connection.' : '. Try another file.') }); }
    this.setState({ pbusy: false, pnn: Math.random() });
  }
  pDone(name, blob, line) { this.pres.push({ name, blob, line }); }
  async pImg() {
    await this.pScript('https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js'); const st = this.state, doc = await PDFLib.PDFDocument.create(), mm = 72 / 25.4, m = st.pmg * mm;
    for (let n = 0; n < this.pf.length; n++) {
      const f = this.pf[n].file; this.setState({ pmsg: 'Adding image ' + (n + 1) + ' of ' + this.pf.length + '…' });
      let img, buf = await f.arrayBuffer();
      if (f.type === 'image/jpeg') img = await doc.embedJpg(buf); else if (f.type === 'image/png') img = await doc.embedPng(buf);
      else { const im = await new Promise((r, j) => { const i = new Image(); i.onload = () => r(i); i.onerror = j; i.src = this.pf[n].thumb; }), c = document.createElement('canvas'); c.width = im.naturalWidth; c.height = im.naturalHeight; const x = c.getContext('2d'); x.fillStyle = '#fff'; x.fillRect(0, 0, c.width, c.height); x.drawImage(im, 0, 0); img = await doc.embedJpg(await (await new Promise((r) => c.toBlob(r, 'image/jpeg', 0.95))).arrayBuffer()); }
      const iw = img.width, ih = img.height; let pw, ph, sc;
      if (st.pgs === 'fit') { sc = 0.75; pw = iw * sc + 2 * m; ph = ih * sc + 2 * m; }
      else { [pw, ph] = st.pgs === 'a4' ? [595.28, 841.89] : [612, 792]; const land = st.por === 'land' || (st.por === 'auto' && iw > ih); if (land) [pw, ph] = [ph, pw]; sc = Math.min((pw - 2 * m) / iw, (ph - 2 * m) / ih); }
      const pg = doc.addPage([pw, ph]); pg.drawImage(img, { x: (pw - iw * sc) / 2, y: (ph - ih * sc) / 2, width: iw * sc, height: ih * sc });
    }
    const b = new Blob([await doc.save()], { type: 'application/pdf' }); this.pDone('images.pdf', b, this.pf.length + ' page' + (this.pf.length > 1 ? 's' : '') + ' · ' + this.xSz(b.size)); this.setState({ pmsg: 'Done.' });
  }
  pPrint() {
    if (!this.pHtml) { this.setState({ pmsg: 'Add a document first.' }); return; }
    const fr = document.createElement('iframe'); fr.style.cssText = 'position:fixed;width:0;height:0;border:0'; document.body.appendChild(fr);
    fr.srcdoc = '<!doctype html><meta charset="utf-8"><link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;700&display=swap" rel="stylesheet"><style>@page{size:A4;margin:18mm}body{margin:0;font:12pt/1.5 "Noto Sans Devanagari",Calibri,Arial,sans-serif;color:#000}img{max-width:100%;height:auto}table{border-collapse:collapse}td,th{border:1px solid #999;padding:4px 6px}h1,h2,h3{line-height:1.25}</style>' + this.pHtml + '<script>document.fonts.ready.then(function(){setTimeout(function(){window.focus();window.print()},300)})<\/script>';
    setTimeout(() => fr.remove(), 120000); this.setState({ pmsg: 'In the print window choose “Save as PDF”.' });
  }
  async pToDoc() {
    await this.pScript('https://unpkg.com/pdfjs-dist@3.11.174/build/pdf.min.js'); await this.pScript('https://unpkg.com/docx@7.8.2/build/index.js');
    const lib = window.pdfjsLib; if (!this.pWorker) this.pWorker = URL.createObjectURL(new Blob([await (await fetch('https://unpkg.com/pdfjs-dist@3.11.174/build/pdf.worker.min.js')).text()], { type: 'text/javascript' })); lib.GlobalWorkerOptions.workerSrc = this.pWorker;
    const pdf = await lib.getDocument({ data: new Uint8Array(await this.pf[0].file.arrayBuffer()) }).promise, kids = []; let chars = 0;
    for (let n = 1; n <= pdf.numPages; n++) {
      this.setState({ pmsg: 'Reading page ' + n + ' of ' + pdf.numPages + '…' });
      const tc = await (await pdf.getPage(n)).getTextContent(), its = tc.items.filter((x) => x.str && x.str.trim()).map((x) => ({ s: x.str, x: x.transform[4], y: x.transform[5], h: Math.abs(x.transform[3]) || x.height || 12, w: x.width }));
      its.sort((a, b) => b.y - a.y || a.x - b.x); const lines = [];
      its.forEach((it) => { const L = lines[lines.length - 1]; if (L && Math.abs(L.y - it.y) < Math.max(3, it.h * 0.5)) L.its.push(it); else lines.push({ y: it.y, h: it.h, its: [it] }); });
      let first = true, para = null, prev = null;
      const flush = () => { if (para) { kids.push(new docx.Paragraph({ pageBreakBefore: first && n > 1, spacing: { after: 120 }, children: [new docx.TextRun({ text: para.t.trim(), size: Math.max(16, Math.min(80, Math.round(para.h * 2))) })] })); first = false; para = null; } };
      lines.forEach((L) => {
        L.its.sort((a, b) => a.x - b.x); let tx = '', end = null;
        L.its.forEach((it) => { if (end !== null && it.x - end > it.h * 0.2 && !/\s$/.test(tx) && !/^\s/.test(it.s)) tx += ' '; tx += it.s; end = it.x + it.w; });
        chars += tx.length;
        if (para && prev && prev.y - L.y < Math.max(prev.h, L.h) * 1.8 && Math.abs(prev.h - L.h) < 2) para.t += ' ' + tx; else { flush(); para = { t: tx, h: L.h }; }
        prev = L;
      });
      flush();
    }
    if (chars < 5) { this.setState({ pmsg: 'No selectable text found. This looks like a scanned PDF, which needs OCR.' }); return; }
    const b = await docx.Packer.toBlob(new docx.Document({ sections: [{ children: kids }] }));
    this.pDone(this.pf[0].file.name.replace(/\.pdf$/i, '') + '.docx', b, pdf.numPages + ' page' + (pdf.numPages > 1 ? 's' : '') + ' · ' + this.xSz(b.size)); this.setState({ pmsg: 'Done.' });
  }
  async pRaster(f, st) {
    await this.pScript('https://unpkg.com/pdfjs-dist@3.11.174/build/pdf.min.js'); const lib = window.pdfjsLib;
    if (!this.pWorker) this.pWorker = URL.createObjectURL(new Blob([await (await fetch('https://unpkg.com/pdfjs-dist@3.11.174/build/pdf.worker.min.js')).text()], { type: 'text/javascript' })); lib.GlobalWorkerOptions.workerSrc = this.pWorker;
    const pdf = await lib.getDocument({ data: new Uint8Array(await f.arrayBuffer()) }).promise, tgt = st.ptarget * 1024, auto = !tgt;
    const maxD = auto ? st.pdpi : pdf.numPages > 20 ? 150 : 200, pages = [];
    for (let n = 1; n <= pdf.numPages; n++) {
      this.setState({ pmsg: 'Reading page ' + n + ' of ' + pdf.numPages + '…' });
      const pg = await pdf.getPage(n), v1 = pg.getViewport({ scale: 1 }), vp = pg.getViewport({ scale: maxD / 72 }), c = document.createElement('canvas'); c.width = Math.round(vp.width); c.height = Math.round(vp.height);
      const x = c.getContext('2d'); x.fillStyle = '#fff'; x.fillRect(0, 0, c.width, c.height); await pg.render({ canvasContext: x, viewport: vp }).promise; pages.push({ c, w: v1.width, h: v1.height });
    }
    const enc = async (dpi, q) => { const sc = Math.min(1, dpi / maxD), out = []; let tot = 0;
      for (const p of pages) { const w = Math.max(1, Math.round(p.c.width * sc)), h = Math.max(1, Math.round(p.c.height * sc)), c = document.createElement('canvas'); c.width = w; c.height = h; const x = c.getContext('2d'); x.fillStyle = '#fff'; x.fillRect(0, 0, w, h); x.imageSmoothingQuality = 'high'; if (st.pgray) x.filter = 'grayscale(1)'; x.drawImage(p.c, 0, 0, w, h);
        const bl = await new Promise((r) => c.toBlob(r, 'image/jpeg', q)); out.push(bl); tot += bl.size + 1500; }
      return { out, tot }; };
    let best;
    if (auto) best = await enc(st.pdpi, st.pcq / 100);
    else {
      for (const d of [200, 170, 150, 130, 110, 100, 85, 72, 60, 50].filter((d) => d <= maxD)) {
        this.setState({ pmsg: 'Finding the best balance… ' + d + ' dpi' });
        let r = await enc(d, 0.55); best = r; if (r.tot > tgt) continue;
        let lo = 0.55, hi = 0.92; for (let i = 0; i < 3; i++) { const m = (lo + hi) / 2, t2 = await enc(d, m); if (t2.tot <= tgt) { lo = m; r = t2; } else hi = m; }
        best = r; break;
      }
    }
    const doc = await PDFLib.PDFDocument.create();
    for (let i = 0; i < pages.length; i++) { const im = await doc.embedJpg(await best.out[i].arrayBuffer()), p = doc.addPage([pages[i].w, pages[i].h]); p.drawImage(im, { x: 0, y: 0, width: pages[i].w, height: pages[i].h }); }
    return doc.save({ useObjectStreams: true });
  }
  async pCmp() {
    await this.pScript('https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js'); const st = this.state, P = PDFLib;
    for (let n = 0; n < this.pf.length; n++) {
      const f = this.pf[n].file; this.setState({ pmsg: 'Compressing ' + (n + 1) + ' of ' + this.pf.length + '…' });
      const src = await P.PDFDocument.load(await f.arrayBuffer(), { ignoreEncryption: true, updateMetadata: false });
      if (st.pcm === 'smart') { var hit;
        const ctx = src.context, N = (s) => P.PDFName.of(s); var hit = 0;
        for (const [ref, obj] of ctx.enumerateIndirectObjects()) {
          if (!(obj instanceof P.PDFRawStream)) continue; const d = obj.dict;
          if (d.get(N('Subtype')) !== N('Image') || d.get(N('Decode')) || d.get(N('ImageMask'))) continue;
          let fl = d.get(N('Filter')); if (fl instanceof P.PDFArray) { if (fl.size() !== 1) continue; fl = fl.get(0); } if (fl !== N('DCTDecode')) continue;
          const cs = d.get(N('ColorSpace')), c0 = cs instanceof P.PDFArray ? ctx.lookup(cs.get(0)) : cs;
          if (c0 !== N('DeviceRGB') && c0 !== N('DeviceGray') && c0 !== N('ICCBased') && c0 !== N('CalRGB') && c0 !== N('CalGray')) continue;
          try {
            const old = obj.contents, url = URL.createObjectURL(new Blob([old], { type: 'image/jpeg' })), im = await new Promise((r, j) => { const i = new Image(); i.onload = () => r(i); i.onerror = j; i.src = url; });
            let w = im.naturalWidth, h = im.naturalHeight; const big = Math.max(w, h); if (big > 3400) { w = Math.round(w * 3400 / big); h = Math.round(h * 3400 / big); }
            const c = document.createElement('canvas'); c.width = w; c.height = h; const x = c.getContext('2d'); x.fillStyle = '#fff'; x.fillRect(0, 0, w, h); x.imageSmoothingQuality = 'high'; x.drawImage(im, 0, 0, w, h); URL.revokeObjectURL(url);
            const nb = new Uint8Array(await (await new Promise((r) => c.toBlob(r, 'image/jpeg', st.pcq / 100))).arrayBuffer());
            if (nb.length < old.length * 0.95) { hit++; const nd = d.clone(ctx); nd.set(N('Width'), P.PDFNumber.of(w)); nd.set(N('Height'), P.PDFNumber.of(h)); nd.set(N('ColorSpace'), N('DeviceRGB')); nd.set(N('BitsPerComponent'), P.PDFNumber.of(8)); nd.set(N('Filter'), N('DCTDecode')); nd.delete(N('DecodeParms')); nd.set(N('Length'), P.PDFNumber.of(nb.length)); ctx.assign(ref, P.PDFRawStream.of(nd, nb)); }
          } catch (e) {}
        }
      }
      let out;
      if (st.pcm === 'strong') out = await this.pRaster(f, st);
      else out = await src.save({ useObjectStreams: true });
      const same = out.length >= f.size, b = same ? f : new Blob([out], { type: 'application/pdf' });
      this.pDone(same ? f.name : f.name.replace(/\.pdf$/i, '') + '-compressed.pdf', b, same ? this.xSz(f.size) + ' · cannot be made smaller this way' + (st.pcm === 'smart' ? ' — try Strong' : '') : this.xSz(f.size) + ' → ' + this.xSz(b.size) + ' · ' + Math.round((1 - b.size / f.size) * 100) + '% smaller');
    }
    this.setState({ pmsg: 'Done.' });
  }
  hasA() { return this.state.aview === 'half' ? !!(this.himg[0] || this.himg[1]) : this.state.aview === 'id' ? !!(this.fimg || this.bimg) : !!this.getSrc(); }
  loadSide(f, side) {
    if (!this.okImg(f)) return;
    const im = new Image();
    im.onload = () => { this[side === 'f' ? 'fimg' : 'bimg'] = im; this.setState({ [side + 'name']: f.name }); };
    im.src = URL.createObjectURL(f);
  }
  pfileRef = React.createRef();
  canvasRef = React.createRef();
  fileRef = React.createRef();
  img = null;
  drag = null;
  P = {
    photo: [
      { name: 'Indian passport', desc: '35×45 mm · 413×531', w: 413, h: 531, kb: 0 },
      { name: 'US passport / visa', desc: '2×2 in · 600×600', w: 600, h: 600, kb: 240 },
      { name: 'Exam form photo', desc: '200×230 · ≤50 KB', w: 200, h: 230, kb: 50 },
      { name: 'Custom size', desc: 'set your own', custom: true }
    ],
    sign: [
      { name: 'Exam signature', desc: '140×60 · ≤12 KB', w: 140, h: 60, kb: 12 },
      { name: 'Application form', desc: '256×64 · ≤20 KB', w: 256, h: 64, kb: 20 },
      { name: 'Wide signature', desc: '300×100 · ≤30 KB', w: 300, h: 100, kb: 30 },
      { name: 'Custom size', desc: 'set your own', custom: true }
    ]
  };
  cur() {
    const p = this.P[this.state.type][this.state.pi];
    if (p.custom) return { w: this.state.cw, h: this.state.ch, kb: this.state.ckb, custom: true };
    return p;
  }
  draw(ctx, W, H, s) {
    const st = this.state;
    ctx.fillStyle = st.bg; ctx.fillRect(0, 0, W, H);
    if (!this.img) return;
    const r = ((st.rot + st.angle) * Math.PI) / 180;
    const sw = st.rot % 180 !== 0;
    const iw = sw ? this.img.height : this.img.width, ih = sw ? this.img.width : this.img.height;
    const k = Math.max(W / iw, H / ih) * st.zoom;
    ctx.save();
    ctx.filter = `brightness(${st.bri}%) contrast(${st.con}%)`;
    ctx.translate(W / 2 + st.ox * s, H / 2 + st.oy * s);
    ctx.rotate(r);
    ctx.scale(st.flip ? -k : k, k);
    ctx.drawImage(this.img, -this.img.width / 2, -this.img.height / 2);
    ctx.restore();
  }
  disp() {
    const c = this.cur();
    const mw = Math.max(200, Math.min(380, (window.innerWidth || 380) - 104)), s = Math.min(mw / c.w, 420 / c.h);
    return { s, w: Math.round(c.w * s), h: Math.round(c.h * s) };
  }
  layout() {
    const s = this.state, a4 = s.paper === 'A4';
    const W = a4 ? 210 : 152.4, H = a4 ? 297 : 101.6, m = a4 ? 3 : 1, g = a4 ? 2.5 : 1;
    const has = !!(s.pname || s.pdate);
    const capH = !has ? 0 : a4 ? (s.pname && s.pdate ? 9 : 6) : 4;
    const STD = { 8: [35, 45], 16: [35, 45], 24: [35, 45], 32: [25, 35], 40: [25, 35], 48: [20, 25] };
    const [pw, ph] = s.pn === 999 ? [s.psw, s.psh] : STD[s.pn];
    const cellH = ph + capH;
    const maxC = Math.max(1, Math.floor((W - 2 * m + g) / (pw + g))), maxR = Math.max(0, Math.floor((H - 2 * m + g) / (cellH + g)));
    const cap = maxC * maxR, shown = Math.min(s.pn, cap);
    let cols = maxC;
    if (s.pn !== 999) { let be = 1e9; for (let c = 1; c <= maxC; c++) { const r = Math.ceil(shown / c); if (r > maxR) continue; const e = c * r - shown; if (e < be || (e === be && c > cols)) { be = e; cols = c; } } }
    cols = Math.max(1, Math.min(cols, shown));
    const rows = Math.max(1, Math.ceil(shown / cols));
    const gu = Math.max(g, Math.min(8, cols > 1 || rows > 1 ? Math.min(cols > 1 ? (W - 2 * m - cols * pw) / (cols - 1) : 99, rows > 1 ? (H - 2 * m - rows * cellH) / (rows - 1) : 99) : 0));
    const gx = cols > 1 ? gu : 0, gy = rows > 1 ? gu : 0;
    const gw = cols * pw + (cols - 1) * gx, gh = rows * cellH + (rows - 1) * gy;
    return { W, H, g, gx, gy, capH, pw, ph, cellH, cols, rows, shown, cap, x0: (W - gw) / 2, y0: (H - gh) / 2, a4 };
  }
  renderSheet(dpi) {
    const s = this.state, L = this.layout(), k = dpi / 25.4;
    const cv = document.createElement('canvas'); cv.width = Math.round(L.W * k); cv.height = Math.round(L.H * k);
    const ctx = cv.getContext('2d'); ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, cv.width, cv.height);
    const pwp = Math.round(L.pw * k), php = Math.round(L.ph * k);
    const pc = document.createElement('canvas'); pc.width = pwp; pc.height = php;
    const pctx = pc.getContext('2d');
    if (this.img) this.draw(pctx, pwp, php, pwp / this.cur().w);
    else { pctx.fillStyle = '#e4e2da'; pctx.fillRect(0, 0, pwp, php); pctx.fillStyle = '#86868b'; pctx.font = Math.round(php / 12) + 'px Helvetica,Arial,sans-serif'; pctx.textAlign = 'center'; pctx.fillText('PHOTO', pwp / 2, php / 2); }
    const cap = L.a4 ? [s.pname, s.pdate].filter(Boolean) : [[s.pname, s.pdate].filter(Boolean).join(' · ')].filter(Boolean);
    for (let i = 0; i < L.shown; i++) {
      const x = (L.x0 + (i % L.cols) * (L.pw + L.gx)) * k, y = (L.y0 + Math.floor(i / L.cols) * (L.cellH + L.gy)) * k;
      ctx.drawImage(pc, x, y);
      if (cap.length) {
        const lh = (L.capH * k) / cap.length;
        cap.forEach((txt, j) => {
          let fs = Math.min(lh * 0.7, 20 * k / 3.78); const bold = j === 0 && L.a4 ? 'bold ' : (L.a4 ? '' : 'bold ');
          ctx.font = bold + fs + 'px Helvetica,Arial,sans-serif';
          while (ctx.measureText(txt).width > pwp && fs > 4) { fs -= 1; ctx.font = bold + fs + 'px Helvetica,Arial,sans-serif'; }
          ctx.fillStyle = '#000'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
          ctx.fillText(txt, x + pwp / 2, php * 0 + y + php + lh * j + lh / 2);
        });
      }
      if (s.pguides) { ctx.strokeStyle = '#8a8a8a'; ctx.lineWidth = Math.max(1, dpi / 200); ctx.strokeRect(x, y, pwp, L.cellH * k); }
    }
    return cv;
  }
  getSrc() {
    if (this.state.ak === 'crop') {
      if (!this.img) return null;
      const c = this.cur(), cv = document.createElement('canvas'); cv.width = c.w; cv.height = c.h;
      this.draw(cv.getContext('2d'), c.w, c.h, 1); return cv;
    }
    return this.aimg;
  }
  renderId(dpi) {
    const s = this.state, k = dpi / 25.4, W = 210, H = 297;
    const cv = document.createElement('canvas'); cv.width = Math.round(W * k); cv.height = Math.round(H * k);
    const ctx = cv.getContext('2d'); ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, cv.width, cv.height);
    const cw = s.idw, ch = s.idh, x = (W - cw) / 2, tot = 2 * ch + s.idgap, y0 = Math.max(10, Math.min(20, (H - tot) / 2));
    [[this.fimg, y0], [this.bimg, y0 + ch + s.idgap]].forEach(([im, y]) => {
      if (im) {
        const sc = Math.min((cw * k) / im.width, (ch * k) / im.height), dw = im.width * sc, dh = im.height * sc;
        ctx.drawImage(im, (x + cw / 2) * k - dw / 2, (y + ch / 2) * k - dh / 2, dw, dh);
      } else { ctx.fillStyle = '#f0efea'; ctx.fillRect(x * k, y * k, cw * k, ch * k); }
      if (s.idGuides) { ctx.strokeStyle = '#8a8a8a'; ctx.lineWidth = Math.max(1, dpi / 200); ctx.strokeRect(x * k, y * k, cw * k, ch * k); }
    });
    return { cv, W, H, mm: [cw, ch], land: false };
  }
  renderA4(dpi, prev) {
    if (this.state.aview === 'half') return this.renderHalf(dpi, !prev || this.state.hshow === 'scan');
    if (this.state.aview === 'id') return this.renderId(dpi);
    const s = this.state, src = this.getSrc(), k = dpi / 25.4;
    const land = s.aor === 'land' || (s.aor === 'auto' && src && src.width > src.height);
    const W = land ? 297 : 210, H = land ? 210 : 297;
    const cv = document.createElement('canvas'); cv.width = Math.round(W * k); cv.height = Math.round(H * k);
    const ctx = cv.getContext('2d'); ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, cv.width, cv.height);
    let mm = null;
    if (src) {
      const x = s.amg * k, bw = (W - 2 * s.amg) * k, bh = (H - 2 * s.amg) * k;
      const sc = s.amode === 'fit' ? Math.min(bw / src.width, bh / src.height) : s.amode === 'fill' ? Math.max(bw / src.width, bh / src.height) : (s.aw * k) / src.width;
      const dw = src.width * sc, dh = src.height * sc;
      ctx.save(); ctx.beginPath(); ctx.rect(x, x, bw, bh); ctx.clip();
      ctx.drawImage(src, x + (bw - dw) / 2, x + (bh - dh) / 2, dw, dh); ctx.restore();
      mm = [Math.round(Math.min(dw, bw) / k), Math.round(Math.min(dh, bh) / k)];
    }
    return { cv, W, H, mm, land };
  }
  paintA4() {
    const el = this.aprevRef.current; if (!el) return;
    const r = this.renderA4(60, true); el.width = r.cv.width; el.height = r.cv.height;
    const ctx = el.getContext('2d'); ctx.drawImage(r.cv, 0, 0);
    if (this.state.aview === 'half') {
      const m = this.state.hmg * 60 / 25.4, hh = el.height / 2;
      [0, 1].forEach((i) => { if (this.himg[i]) return; ctx.fillStyle = '#f0efea'; ctx.fillRect(m, i * hh + m, el.width - 2 * m, hh - 2 * m); ctx.fillStyle = '#86868b'; ctx.font = '22px Helvetica,Arial,sans-serif'; ctx.textAlign = 'center'; ctx.fillText(i ? 'Bottom image' : 'Top image', el.width / 2, i * hh + hh / 2); });
      return;
    }
    if (!this.hasA()) { ctx.fillStyle = '#86868b'; ctx.font = '22px Helvetica,Arial,sans-serif'; ctx.textAlign = 'center'; ctx.fillText('Choose an image', el.width / 2, el.height / 2); }
  }
  printCv(cv, W, H) {
    const url = cv.toDataURL('image/jpeg', 0.95);
    const fr = document.createElement('iframe'); fr.style.cssText = 'position:fixed;width:0;height:0;border:0;right:0;bottom:0';
    document.body.appendChild(fr);
    fr.srcdoc = '<!doctype html><style>@page{size:' + W + 'mm ' + H + 'mm;margin:0}html,body{margin:0;width:' + W + 'mm;height:' + H + 'mm;overflow:hidden}img{position:absolute;left:0;top:0;display:block;width:' + W + 'mm;height:' + H + 'mm}</style><img src="' + url + '" onload="setTimeout(function(){window.focus();window.print()},150)">';
    setTimeout(() => fr.remove(), 60000);
  }
  loadA(f) {
    if (!this.okImg(f)) return;
    const im = new Image();
    im.onload = () => { this.aimg = im; this.setState({ ak: 'upload', aname: f.name }); };
    im.src = URL.createObjectURL(f);
  }
  paintPrint() {
    const cv = this.prevRef.current; if (!cv) return;
    const o = this.renderSheet(70); cv.width = o.width; cv.height = o.height;
    cv.getContext('2d').drawImage(o, 0, 0);
  }
  PAGE = {"h1":{"en":"Passport Size Photo Maker – Name, DOB & A4 Print","hi":"पासपोर्ट साइज फोटो मेकर – नाम, जन्म तिथि और A4 प्रिंट"},"sub":{"en":"Crop, add name and date of birth, then print 8, 16 or 32 photos on A4.","hi":"क्रॉप करें, नाम और जन्म तिथि जोड़ें, फिर A4 पर 8, 16 या 32 फोटो प्रिंट करें।"}};
  url(k, s) { const m = { home: 'index', ppw: 'passport-photo-maker', cps: 'photo-signature-resize', crop: 'photo-signature-resize', print: 'photo-sheet-print', a4: 'a4-print', hindi: 'english-to-hindi-typing', comp: 'compress-image', vid: 'compress-video', pdf: 'pdf-tools', pdfm: 'pdf-manager' }; if (k === 'pdf' && s) return { img: 'image-to-pdf', doc: 'doc-to-pdf', p2d: 'pdf-to-word', cmp: 'compress-pdf' }[s] + '.html'; return m[k] + '.html'; }
  nav(k, s) { window.location.href = this.url(k, s); }
  r2eT = null; r2eN = 0;
  r2e(v) {
    clearTimeout(this.r2eT); const id = ++this.r2eN;
    if (!v.trim()) { this.setState({ hout: '', hbusy: false }); return; }
    this.setState({ hbusy: true });
    this.r2eT = setTimeout(async () => {
      try {
        const src = this.state.hdir === 'h2e' ? 'Hindi (Devanagari script)' : 'Hinglish (Hindi written in English letters)'; const r = await window.claude.complete('Translate this ' + src + ' text into clear, professional, grammatically correct English suitable for work emails and formal requests. Fix grammar, use proper punctuation and capitalisation, and keep the original meaning. Reply with only the English translation, nothing else.\n\n' + v);
        if (id !== this.r2eN) return; const out = String(r).trim(); this.setState({ hout: out, hbusy: false }); if (this.state.hAuto && out) this.hcopy(out);
      } catch (e) { if (id !== this.r2eN) return; this.setState({ hbusy: false }); this.notify('Translation is not available right now. Please try again.'); }
    }, 700);
  }
  d2r(s) {
    const C = { 'क': 'k', 'ख': 'kh', 'ग': 'g', 'घ': 'gh', 'ङ': 'ng', 'च': 'ch', 'छ': 'chh', 'ज': 'j', 'झ': 'jh', 'ञ': 'ny', 'ट': 't', 'ठ': 'th', 'ड': 'd', 'ढ': 'dh', 'ण': 'n', 'त': 't', 'थ': 'th', 'द': 'd', 'ध': 'dh', 'न': 'n', 'प': 'p', 'फ': 'ph', 'ब': 'b', 'भ': 'bh', 'म': 'm', 'य': 'y', 'र': 'r', 'ल': 'l', 'व': 'v', 'श': 'sh', 'ष': 'sh', 'स': 's', 'ह': 'h', 'क्ष': 'ksh' },
      NK = { 'क': 'q', 'ख': 'kh', 'ग': 'g', 'ज': 'z', 'ड': 'r', 'ढ': 'rh', 'फ': 'f' },
      V = { 'अ': 'a', 'आ': 'aa', 'इ': 'i', 'ई': 'ee', 'उ': 'u', 'ऊ': 'oo', 'ऋ': 'ri', 'ए': 'e', 'ऐ': 'ai', 'ओ': 'o', 'औ': 'au', 'ऑ': 'o' },
      M = { 'ा': 'aa', 'ि': 'i', 'ी': 'ee', 'ु': 'u', 'ू': 'oo', 'ृ': 'ri', 'े': 'e', 'ै': 'ai', 'ो': 'o', 'ौ': 'au', 'ॉ': 'o', 'ॅ': 'e' },
      DG = '०१२३४५६७८९';
    return s.normalize('NFD').replace(/[\u0900-\u097F]+/g, (w) => {
      const u = []; let i = 0; const ch = [...w];
      while (i < ch.length) {
        const c = ch[i];
        if (C[c]) { let r = C[c], j = i + 1; if (ch[j] === '़') { r = NK[c] || r; j++; } let end = false, vow = null;
          if (ch[j] === '्') { j++; vow = ''; } else if (M[ch[j]]) { vow = M[ch[j]]; j++; } else vow = null;
          let nas = ''; while (ch[j] === 'ं' || ch[j] === 'ँ' || ch[j] === 'ः') { nas += ch[j] === 'ः' ? 'h' : 'n'; j++; }
          u.push({ r, vow, nas, cons: true }); i = j; }
        else if (V[c]) { let j = i + 1, nas = ''; while (ch[j] === 'ं' || ch[j] === 'ँ' || ch[j] === 'ः') { nas += ch[j] === 'ः' ? 'h' : 'n'; j++; } u.push({ r: '', vow: V[c], nas, cons: false }); i = j; }
        else if (DG.includes(c)) { u.push({ lit: String(DG.indexOf(c)) }); i++; }
        else if (c === '।') { u.push({ lit: '.' }); i++; }
        else { i++; }
      }
      return u.map((x, k) => { if (x.lit !== undefined) return x.lit; let v = x.vow;
        if (v === null) { const last = k === u.length - 1 || u[k + 1].lit !== undefined, prevV = k > 0 && u[k - 1].vow, nx = u[k + 1], nn = u[k + 2];
          v = last && !x.nas ? '' : (k > 0 && prevV && nx && nx.cons && nx.vow !== '' && k + 2 < u.length + 0 && nn !== undefined) ? '' : 'a'; }
        return x.r + v + x.nas; }).join('');
    }).replace(/\bhain\b/g, 'hain');
  }
  paint() {
    if (this.state.tab === 'cps') return this.cpPaint();
    if (this.state.tab === 'ppw') return this.paintPP();
    if (this.state.tab === 'pdf') return this.paintPdf();
    if (this.state.tab === 'a4') return this.paintA4();
    if (this.state.tab === 'print') return this.paintPrint();
    const cv = this.canvasRef.current; if (!cv) return;
    const d = this.disp();
    this.draw(cv.getContext('2d'), cv.width, cv.height, d.s);
  }
  HI = {...{"Multi-Person A4 Print":"मल्टी-पर्सन A4 प्रिंट","Single Person":"एक व्यक्ति","4 People (8-8-8-8 Photos)":"4 लोग (8-8-8-8 फ़ोटो)","2 People (16-16 Photos)":"2 लोग (16-16 फ़ोटो)","Quad Blocks (2×2 Quarters)":"4 ब्लॉक (2×2 Quarters)","Full Rows (4 Strips)":"4 पंक्तियाँ (Full Rows)","Top / Bottom Halves":"ऊपर / नीचे के हिस्से","Left / Right Halves":"बाएँ / दाएँ के हिस्से","Cutting Lines (बॉर्डर)":"काटने की रेखाएं (बॉर्डर)","Section Dividers (कट गाइड)":"सेक्शन डिवाइडर (कट गाइड)","Candidate Name (Optional)":"उम्मीदवार का नाम (वैकल्पिक)","Date / DOB (Optional)":"तारीख़ / जन्मतिथि (वैकल्पिक)","Adjust":"एडजस्ट","Done & Apply":"लागू करें","Signature resize":"हस्ताक्षर रीसाइज़","Signature":"हस्ताक्षर","1 · Signature size":"1 · हस्ताक्षर का साइज़","1 · SIGNATURE SIZE":"1 · हस्ताक्षर का साइज़","Step by step: crop, add name and date of birth, then print 8, 16 or 32 photos on A4.":"कदम-दर-कदम: क्रॉप करें, नाम और जन्मतिथि जोड़ें, फिर A4 पर 8, 16 या 32 फ़ोटो प्रिंट करें।","Resize a signature to the exact pixels and KB a form asks for.":"हस्ताक्षर को फ़ॉर्म में माँगे गए सही पिक्सल और KB में बदलें।","Five easy steps: choose, crop, add name, confirm, print.":"पाँच आसान कदम: चुनें, क्रॉप करें, नाम जोड़ें, पुष्टि करें, प्रिंट करें।","Pick a size, upload, crop and download.":"साइज़ चुनें, अपलोड करें, क्रॉप करें और डाउनलोड करें।","Photo":"फ़ोटो","Crop & edit":"क्रॉप और एडिट","Name & DOB":"नाम और जन्मतिथि","Confirm":"पुष्टि","Sheet":"शीट","Step 1 · Choose your photo":"कदम 1 · अपनी फ़ोटो चुनें","STEP 1 · CHOOSE YOUR PHOTO":"कदम 1 · अपनी फ़ोटो चुनें","Choose a photo":"फ़ोटो चुनें","Tap here or drop a JPG, PNG or WebP file":"यहाँ टैप करें या JPG, PNG, WebP फ़ाइल छोड़ें","Use a clear photo with the face straight to the camera and a plain light background. You will crop and adjust it in the next step.":"साफ़ फ़ोटो लें जिसमें चेहरा सीधा कैमरे की ओर हो और बैकग्राउंड सादा व हल्का हो। अगले कदम में आप इसे क्रॉप और एडजस्ट करेंगे।","Step 2 · Crop & edit":"कदम 2 · क्रॉप और एडिट","STEP 2 · CROP & EDIT":"कदम 2 · क्रॉप और एडिट","Photo size (India)":"फ़ोटो साइज़ (भारत)","PAN / stamp size":"PAN / स्टैंप साइज़","Small photo":"छोटी फ़ोटो","Width (px)":"चौड़ाई (px)","Height (px)":"ऊँचाई (px)","Colour":"रंग","Background colour":"बैकग्राउंड रंग","Border":"बॉर्डर","Border colour":"बॉर्डर का रंग","Thin":"पतला","Medium":"मध्यम","Thick":"मोटा","Preview · Drag to move, pinch or slider to zoom":"प्रीव्यू · खिसकाने को ड्रैग करें, ज़ूम के लिए पिंच या स्लाइडर","PREVIEW · DRAG TO MOVE, PINCH OR SLIDER TO ZOOM":"प्रीव्यू · खिसकाने को ड्रैग करें, ज़ूम के लिए पिंच या स्लाइडर","Back":"पीछे","Next: name & date":"आगे: नाम और तारीख़","STEP 3 · NAME & DATE OF BIRTH":"कदम 3 · नाम और जन्मतिथि","These appear under the photo, one row each: name first, then date of birth.":"ये फ़ोटो के नीचे दिखते हैं, हर एक अलग पंक्ति में: पहले नाम, फिर जन्मतिथि।","Full name":"पूरा नाम","Date of birth":"जन्मतिथि","Your photo":"आपकी फ़ोटो","YOUR PHOTO":"आपकी फ़ोटो","Skip":"छोड़ें","Generate photo":"फ़ोटो बनाएँ","Step 4 · Check before you continue":"कदम 4 · आगे बढ़ने से पहले जाँचें","STEP 4 · CHECK BEFORE YOU CONTINUE":"कदम 4 · आगे बढ़ने से पहले जाँचें","I have checked the photo, name and date of birth. They are correct.":"मैंने फ़ोटो, नाम और जन्मतिथि जाँच ली है। वे सही हैं।","Edit photo again":"फ़ोटो फिर से एडिट करें","Final photo":"अंतिम फ़ोटो","FINAL PHOTO":"अंतिम फ़ोटो","Confirm & continue":"पुष्टि करें और आगे बढ़ें","STEP 5 · MAKE THE SHEET":"कदम 5 · शीट बनाएँ","How many photos on one A4 page?":"एक A4 पेज पर कितनी फ़ोटो?","Download single photo (JPG)":"एक फ़ोटो डाउनलोड करें (JPG)","Start over with a new photo":"नई फ़ोटो के साथ दोबारा शुरू करें","Photo size":"फ़ोटो साइज़","Brightness / contrast / colour":"ब्राइटनेस / कंट्रास्ट / रंग","Choose a photo first.":"पहले फ़ोटो चुनें।","Please enter the name, or press Skip.":"कृपया नाम लिखें, या छोड़ें दबाएँ।","Please tick the box to confirm.":"पुष्टि के लिए कृपया बॉक्स पर निशान लगाएँ।","Width and height must be between 100 and 2000 px.":"चौड़ाई और ऊँचाई 100 से 2000 px के बीच होनी चाहिए।","e.g. RAHUL KUMAR":"जैसे RAHUL KUMAR"},"Helper":"Helper","Built by Techito":"Techito द्वारा बनाया गया","That file is not an image. Please choose a JPG, PNG or WebP file.":"यह फ़ाइल इमेज नहीं है। कृपया JPG, PNG या WebP फ़ाइल चुनें।","This image is too large (over 30 MB). Please choose a smaller one.":"यह इमेज बहुत बड़ी है (30 MB से ऊपर)। कृपया छोटी इमेज चुनें।","This image could not be opened. It may be damaged. Try another file.":"यह इमेज खुल नहीं सकी। हो सकता है यह खराब हो। दूसरी फ़ाइल आज़माएँ।","Add an image first.":"पहले इमेज जोड़ें।","Nothing to copy yet. Type some text first.":"अभी कॉपी करने को कुछ नहीं है। पहले कुछ लिखें।","Width and height must be between 20 and 4000 px.":"चौड़ाई और ऊँचाई 20 से 4000 px के बीच होनी चाहिए।","No videos found. Please choose MP4, MOV, MKV, WebM or AVI files.":"कोई वीडियो नहीं मिला। कृपया MP4, MOV, MKV, WebM या AVI फ़ाइलें चुनें।","No images found. Please choose JPG, PNG or WebP files.":"कोई इमेज नहीं मिली। कृपया JPG, PNG या WebP फ़ाइलें चुनें।","That file type is not supported for this tool.":"यह फ़ाइल प्रकार इस टूल के लिए समर्थित नहीं है।","Something went wrong. Please try another file.":"कुछ गड़बड़ हो गई। कृपया दूसरी फ़ाइल आज़माएँ।","Dark":"डार्क","Light":"लाइट","← All tools":"← सभी टूल","Small jobs, done in seconds.":"छोटे काम, कुछ ही सेकंड में।","Made for e-Mitra and CSC counter owners: passport photos, signatures, ID card print, PDFs, compression and Hindi typing for daily form work. Everything runs in your browser, so your customers’ files never leave your device.":"e-Mitra और CSC संचालकों के लिए: पासपोर्ट फ़ोटो, हस्ताक्षर, ID कार्ड प्रिंट, PDF, कंप्रेशन और रोज़ के फ़ॉर्म के काम की हिंदी टाइपिंग। सब कुछ आपके ब्राउज़र में चलता है, इसलिए ग्राहकों की फ़ाइलें आपके डिवाइस से बाहर नहीं जातीं।","Digital toolkit for e-Mitra owners":"e-Mitra संचालकों के लिए डिजिटल टूलकिट","Private · stays on your device":"निजी · आपके डिवाइस पर ही रहता है","Free · no sign-up":"मुफ़्त · साइन-अप नहीं","Open →":"खोलें →","Home":"होम","Resize":"रीसाइज़","Photo sheet":"फ़ोटो शीट","A4 print":"A4 प्रिंट","Hindi typing":"हिंदी टाइपिंग","Image compress":"इमेज कंप्रेस","Video compress":"वीडियो कंप्रेस","PDF tools":"PDF टूल","IMAGES":"इमेज","PRINT":"प्रिंट","LANGUAGE":"भाषा","VIDEO":"वीडियो","DOCUMENTS":"दस्तावेज़","Resize & crop":"रीसाइज़ और क्रॉप","Make passport photos and signatures the exact pixels and KB a form asks for.":"पासपोर्ट फ़ोटो और हस्ताक्षर को फ़ॉर्म में माँगे गए सही पिक्सल और KB में बनाएँ।","Fill an A4 or 4×6 sheet with passport photos, with name and cutting lines.":"A4 या 4×6 शीट को पासपोर्ट फ़ोटो से भरें, नाम और काटने की रेखाओं के साथ।","One image, ID card front and back, or two images on one page with scan clean-up.":"एक इमेज, ID कार्ड का आगे-पीछे, या एक पेज पर दो इमेज, स्कैन सफ़ाई के साथ।","Type in English letters, get Hindi. Fix words, pick a font, copy anywhere.":"अंग्रेज़ी अक्षरों में लिखें, हिंदी पाएँ। शब्द सुधारें, फ़ॉन्ट चुनें, कहीं भी कॉपी करें।","Make JPG, PNG and WebP files much smaller without visible loss.":"JPG, PNG और WebP फ़ाइलों को बिना दिखने वाले नुकसान के बहुत छोटा करें।","Shrink videos to H.264 MP4 and keep them sharp.":"वीडियो को H.264 MP4 में छोटा करें और साफ़ रखें।","Image to PDF, Doc to PDF, PDF to Doc, and PDF compression.":"इमेज से PDF, डॉक से PDF, PDF से डॉक और PDF कंप्रेशन।","Pick a format, upload, crop and download.":"फ़ॉर्मेट चुनें, अपलोड करें, क्रॉप करें और डाउनलोड करें।","Arrange passport photos on a sheet ready to print.":"पासपोर्ट फ़ोटो को प्रिंट के लिए शीट पर सजाएँ।","Print one image, an ID card, or two images on one A4 page.":"एक इमेज, ID कार्ड, या एक A4 पेज पर दो इमेज प्रिंट करें।","Type in English letters and get Hindi text you can paste anywhere.":"अंग्रेज़ी अक्षरों में लिखें और हिंदी टेक्स्ट पाएँ, जिसे कहीं भी पेस्ट कर सकें।","Smaller image files, same look. Works on many files at once.":"छोटी इमेज फ़ाइलें, वही रूप। कई फ़ाइलें एक साथ।","Reduce video size while keeping the picture quality.":"तस्वीर की क्वालिटी रखते हुए वीडियो का साइज़ घटाएँ।","Convert and shrink documents, all in one place.":"दस्तावेज़ बदलें और छोटे करें, सब एक जगह।","{{ cropHead }}":"1 · आपको क्या चाहिए?","Passport photo":"पासपोर्ट फ़ोटो","Signature":"हस्ताक्षर","Format":"फ़ॉर्मेट","Or enter your own size":"या अपना साइज़ डालें","Width px":"चौड़ाई px","Height px":"ऊँचाई px","Max KB (0 = none)":"अधिकतम KB (0 = कोई सीमा नहीं)","Output:":"आउटपुट:","2 · Upload image":"2 · इमेज अपलोड करें","2 · UPLOAD IMAGE":"2 · इमेज अपलोड करें","Drop a file here or click to browse · JPG, PNG, WebP":"फ़ाइल यहाँ छोड़ें या चुनने के लिए क्लिक करें · JPG, PNG, WebP","3 · Adjust & crop":"3 · एडजस्ट और क्रॉप","3 · ADJUST & CROP":"3 · एडजस्ट और क्रॉप","Upload an image to start":"शुरू करने के लिए इमेज अपलोड करें","Drag to move · scroll or use the slider to zoom. The blue frame is the final crop.":"खिसकाने के लिए ड्रैग करें · ज़ूम के लिए स्क्रॉल या स्लाइडर चलाएँ। नीला फ़्रेम अंतिम क्रॉप है।","Rotate ⟲ 90°":"घुमाएँ ⟲ 90°","Rotate ⟳ 90°":"घुमाएँ ⟳ 90°","Flip":"पलटें","Reset":"रीसेट","Background":"बैकग्राउंड","Download JPG":"JPG डाउनलोड करें","1 · Name on each photo":"1 · हर फ़ोटो पर नाम","1 · NAME ON EACH PHOTO":"1 · हर फ़ोटो पर नाम","Name":"नाम","Date (optional)":"तारीख़ (वैकल्पिक)","2 · Sheet layout":"2 · शीट लेआउट","2 · SHEET LAYOUT":"2 · शीट लेआउट","Photos per sheet":"प्रति शीट फ़ोटो","Standard sizes: 8/16/24 → 35×45 mm · 32/40 → 25×35 mm · 48 → 20×25 mm. Gaps are equal in rows and columns. Full A4 uses the size set below.":"मानक साइज़: 8/16/24 → 35×45 mm · 32/40 → 25×35 mm · 48 → 20×25 mm। पंक्तियों और स्तंभों में दूरी बराबर रहती है। Full A4 नीचे चुना साइज़ लेता है।","Paper":"कागज़","Full A4 photo size":"Full A4 फ़ोटो साइज़","Width mm":"चौड़ाई mm","Height mm":"ऊँचाई mm","Show cutting lines":"काटने की रेखाएँ दिखाएँ","3 · Photo":"3 · फ़ोटो","3 · PHOTO":"3 · फ़ोटो","Drop a file or click to browse":"फ़ाइल छोड़ें या चुनने के लिए क्लिक करें","Zoom, move, rotate and brightness set in the crop tab are used on the sheet.":"क्रॉप टैब में किए गए ज़ूम, मूव, रोटेट और ब्राइटनेस शीट पर लागू होते हैं।","Sheet preview":"शीट प्रीव्यू","SHEET PREVIEW":"शीट प्रीव्यू","Print sheet":"शीट प्रिंट करें","Shop tip: in the print dialog set scale to":"दुकान के लिए सुझाव: प्रिंट विंडो में scale को","(not \"Fit to page\"), margins":"रखें (\"Fit to page\" नहीं), margins","None":"None",", and use glossy photo paper for 4×6.":" रखें, और 4×6 के लिए glossy फ़ोटो पेपर लें।","1 · Choose image":"1 · इमेज चुनें","1 · CHOOSE IMAGE":"1 · इमेज चुनें","Single image":"एक इमेज","ID card · front & back":"ID कार्ड · आगे और पीछे","Half & half · two images on one A4":"आधा-आधा · एक A4 पर दो इमेज","Upload from device":"डिवाइस से अपलोड करें","Use cropped image":"क्रॉप की हुई इमेज लें","Front side":"आगे की ओर","Back side":"पीछे की ओर","Top half":"ऊपर का आधा","Bottom half":"नीचे का आधा","Use top image on both halves":"ऊपर वाली इमेज दोनों हिस्सों में लगाएँ","2 · Page setup":"2 · पेज सेटअप","2 · PAGE SETUP":"2 · पेज सेटअप","Image size on page":"पेज पर इमेज का साइज़","Width on paper (mm) — height follows the image shape":"कागज़ पर चौड़ाई (mm) — ऊँचाई इमेज के आकार से तय होगी","Orientation":"दिशा","Page margin":"पेज मार्जिन","2 · Card setup":"2 · कार्ड सेटअप","2 · CARD SETUP":"2 · कार्ड सेटअप","Front is printed on top, back below it, centred on one A4 page.":"आगे का हिस्सा ऊपर, पीछे का नीचे, एक A4 पेज पर बीच में छपता है।","Card width mm (ID card = 85.6)":"कार्ड चौड़ाई mm (ID कार्ड = 85.6)","Card height mm (ID card = 54)":"कार्ड ऊँचाई mm (ID कार्ड = 54)","Gap between front and back (mm)":"आगे और पीछे के बीच दूरी (mm)","Show cutting border":"काटने की बॉर्डर दिखाएँ","2 · Adjust image":"2 · इमेज एडजस्ट करें","2 · ADJUST IMAGE":"2 · इमेज एडजस्ट करें","Rotate ⟲":"घुमाएँ ⟲","Rotate ⟳":"घुमाएँ ⟳","Drag an image on the preview to move it.":"इमेज को खिसकाने के लिए प्रीव्यू पर उसे ड्रैग करें।","3 · Scan before print":"3 · प्रिंट से पहले स्कैन","3 · SCAN BEFORE PRINT":"3 · प्रिंट से पहले स्कैन","Scan cleans the background, evens out light and sharpens text. Printing and download use the scanned look.":"स्कैन बैकग्राउंड साफ़ करता है, रोशनी बराबर करता है और टेक्स्ट तीखा बनाता है। प्रिंट और डाउनलोड में स्कैन वाला रूप आता है।","A4 preview":"A4 प्रीव्यू","A4 PREVIEW":"A4 प्रीव्यू","Scanned":"स्कैन किया हुआ","Original":"मूल","Print A4":"A4 प्रिंट करें","In the print dialog choose paper":"प्रिंट विंडो में paper चुनें","Type in english":"अंग्रेज़ी में लिखें","TYPE IN ENGLISH":"अंग्रेज़ी में लिखें","Choose the right word":"सही शब्द चुनें","CHOOSE THE RIGHT WORD":"सही शब्द चुनें","Type Hindi words in English letters; spellings come from an online Hindi dictionary (offline rules are used if it can’t be reached). Put English words inside curly brackets, like":"हिंदी शब्द अंग्रेज़ी अक्षरों में लिखें; सही वर्तनी ऑनलाइन हिंदी शब्दकोश से आती है (न पहुँचे तो ऑफ़लाइन नियम चलते हैं)। अंग्रेज़ी शब्द को घुमावदार कोष्ठक में रखें, जैसे",", to keep them as they are.":", ताकि वे जैसे हैं वैसे रहें।","हिन्दी · HINDI (you can edit)":"हिन्दी (आप बदल सकते हैं)","Download .txt":".txt डाउनलोड करें","Clear":"साफ़ करें","Copy automatically as I type":"मेरे टाइप करते ही अपने-आप कॉपी करें","Font & style":"फ़ॉन्ट और स्टाइल","FONT & STYLE":"फ़ॉन्ट और स्टाइल","Font":"फ़ॉन्ट","Bold":"मोटा","Print / Save PDF":"प्रिंट / PDF सेव","“Copy with style” keeps the font when you paste into Word or Google Docs. Fonts only change how it looks here and in print — plain copy pastes text that uses the font of the place you paste into.":"“स्टाइल के साथ कॉपी” Word या Google Docs में पेस्ट करने पर फ़ॉन्ट बनाए रखता है। फ़ॉन्ट सिर्फ़ यहाँ और प्रिंट में दिखावट बदलते हैं — साधारण कॉपी वहीं के फ़ॉन्ट में पेस्ट होती है।","Typing guide":"टाइपिंग गाइड","TYPING GUIDE":"टाइपिंग गाइड","1 · ADD IMAGES":"1 · इमेज जोड़ें","Choose images":"इमेज चुनें","Drop files here or click · JPG, PNG, WebP · many at once":"फ़ाइलें यहाँ छोड़ें या क्लिक करें · JPG, PNG, WebP · कई एक साथ","2 · SETTINGS":"2 · सेटिंग","Output format":"आउटपुट फ़ॉर्मेट","Longest side limit, px (0 = keep original size)":"सबसे लंबी भुजा की सीमा, px (0 = मूल साइज़)","Everything runs on your device. Nothing is uploaded. Metadata (location, camera) is removed. If a file can’t get smaller, the original is kept.":"सब कुछ आपके डिवाइस पर चलता है। कुछ अपलोड नहीं होता। मेटाडेटा (लोकेशन, कैमरा) हट जाता है। जो फ़ाइल छोटी न हो सके, उसकी मूल कॉपी रखी जाती है।","Results":"नतीजे","RESULTS":"नतीजे","Download":"डाउनलोड","Download all (ZIP)":"सब डाउनलोड करें (ZIP)","Clear all":"सब साफ़ करें","Add images to see the smaller versions here.":"छोटे रूप यहाँ देखने के लिए इमेज जोड़ें।","1 · Add videos":"1 · वीडियो जोड़ें","1 · ADD VIDEOS":"1 · वीडियो जोड़ें","Choose videos":"वीडियो चुनें","Drop files here or click · MP4, MOV, MKV, WebM, AVI":"फ़ाइलें यहाँ छोड़ें या क्लिक करें · MP4, MOV, MKV, WebM, AVI","2 · Quality":"2 · क्वालिटी","2 · QUALITY":"2 · क्वालिटी","Speed vs. size":"गति बनाम साइज़","Resolution (never upscaled)":"रेज़ोल्यूशन (कभी बढ़ाया नहीं जाता)","Remove audio":"आवाज़ हटाएँ","Output is H.264 MP4, which plays everywhere. Frame rate is kept and audio is copied untouched when possible. Everything runs on your device — nothing is uploaded. The first run downloads the encoder (about 30 MB). Large files can take a while; keep this tab open.":"आउटपुट H.264 MP4 है, जो हर जगह चलता है। फ़्रेम रेट वही रहता है और हो सके तो आवाज़ बिना बदले कॉपी होती है। सब कुछ आपके डिवाइस पर होता है — कुछ अपलोड नहीं होता। पहली बार एन्कोडर (लगभग 30 MB) डाउनलोड होता है। बड़ी फ़ाइलों में समय लग सकता है; यह टैब खुला रखें।","Add videos, then press Compress.":"वीडियो जोड़ें, फिर Compress दबाएँ।","1 · Choose a tool":"1 · टूल चुनें","1 · CHOOSE A TOOL":"1 · टूल चुनें","2 · Add files":"2 · फ़ाइलें जोड़ें","2 · ADD FILES":"2 · फ़ाइलें जोड़ें","3 · Page setup":"3 · पेज सेटअप","3 · PAGE SETUP":"3 · पेज सेटअप","Margin":"मार्जिन","JPG and PNG are placed into the PDF as they are, with no re-compression. Order follows the list on the right.":"JPG और PNG बिना दोबारा कंप्रेस किए PDF में लगते हैं। क्रम दाईं ओर की सूची के अनुसार रहता है।","3 · Compression":"3 · कंप्रेशन","3 · COMPRESSION":"3 · कंप्रेशन","Target size (the tool finds the sharpest result that fits)":"लक्ष्य साइज़ (टूल उसमें आने वाला सबसे साफ़ नतीजा ढूँढता है)","Grayscale (much smaller for scanned text)":"ग्रेस्केल (स्कैन किए टेक्स्ट के लिए बहुत छोटा)","Strong turns every page into a picture. Size drops a lot, but text can no longer be selected or searched. 150 dpi is sharp for reading and printing.":"Strong हर पेज को तस्वीर बना देता है। साइज़ बहुत घटता है, पर टेक्स्ट चुना या खोजा नहीं जा सकता। पढ़ने और प्रिंट के लिए 150 dpi साफ़ रहता है।","Text, fonts, links and layout are never touched. Lossless only repacks the file, so savings are small. Smart re-encodes JPEG photos inside the PDF. If your PDF is a scan or was made from Word or a print, use Strong for a big saving.":"टेक्स्ट, फ़ॉन्ट, लिंक और लेआउट को कभी नहीं छुआ जाता। Lossless सिर्फ़ फ़ाइल दोबारा पैक करता है, इसलिए बचत कम होती है। Smart PDF के अंदर की JPEG फ़ोटो दोबारा कंप्रेस करता है। स्कैन या Word/प्रिंट से बनी PDF के लिए Strong से बड़ी बचत होती है।","3 · Notes":"3 · नोट","3 · NOTES":"3 · नोट","Works with .docx and .txt. Your document is shown on the right. Press":"यह .docx और .txt के साथ चलता है। आपका दस्तावेज़ दाईं ओर दिखता है। दबाएँ","Save as PDF":"Save as PDF","and choose":"और चुनें","as the printer in the dialog. Text stays sharp and selectable. Old .doc files: open in Word and save as .docx first.":"प्रिंटर के रूप में। टेक्स्ट साफ़ और चुनने लायक रहता है। पुरानी .doc फ़ाइल: पहले Word में खोलकर .docx में सेव करें।","Text is pulled out of the PDF into an editable .docx with page breaks. Complex tables and pictures are not kept. Scanned PDFs (photos of pages) have no text and can’t be converted without OCR.":"PDF से टेक्स्ट निकालकर पेज ब्रेक के साथ बदलने लायक .docx बनता है। जटिल टेबल और तस्वीरें नहीं रखी जातीं। स्कैन की हुई PDF (पन्नों की फ़ोटो) में टेक्स्ट नहीं होता और OCR के बिना नहीं बदलती।","Files & result":"फ़ाइलें और नतीजा","FILES & RESULT":"फ़ाइलें और नतीजा","Pick a tool and add files to begin.":"शुरू करने के लिए टूल चुनें और फ़ाइलें जोड़ें।","Indian passport":"भारतीय पासपोर्ट","US passport / visa":"US पासपोर्ट / वीज़ा","Exam form photo":"परीक्षा फ़ॉर्म फ़ोटो","Custom size":"अपना साइज़","set your own":"खुद तय करें","Exam signature":"परीक्षा हस्ताक्षर","Application form":"आवेदन फ़ॉर्म","Wide signature":"चौड़ा हस्ताक्षर","Stamp size":"स्टैंप साइज़","Full A4":"पूरा A4","Fit to page":"पेज में फिट","whole image, no cropping":"पूरी इमेज, कटाई नहीं","Fill page":"पेज भरें","covers page, edges trimmed":"पूरा पेज ढकता है, किनारे कटते हैं","Custom width":"अपनी चौड़ाई","set size in mm":"mm में साइज़ डालें","Auto":"ऑटो","Portrait":"खड़ा","Landscape":"लेटा","Fit whole image":"पूरी इमेज फिट","Fill half":"आधा भरें","Top image":"ऊपर की इमेज","Bottom image":"नीचे की इमेज","Off":"बंद","print as is":"जैसा है वैसा प्रिंट","Auto-enhance":"ऑटो-एन्हांस","colour, clean white":"रंगीन, साफ़ सफ़ेद","Grayscale":"ग्रेस्केल","document look":"दस्तावेज़ जैसा रूप","Black & white":"ब्लैक एंड व्हाइट","sharp text":"तीखा टेक्स्ट","Choose an image":"इमेज चुनें","JPG, PNG, WebP":"JPG, PNG, WebP","Choose file":"फ़ाइल चुनें","From the Resize & crop tab":"रीसाइज़ और क्रॉप टैब से","Upload in Resize & crop first":"पहले रीसाइज़ और क्रॉप में अपलोड करें","Same":"वही","Choose an image — replace":"इमेज चुनें","working…":"काम चल रहा है…","already optimal":"पहले से ठीक","Visually lossless":"दिखने में लॉसलेस","CRF 18 · biggest":"CRF 18 · सबसे बड़ी","High quality":"उच्च क्वालिटी","CRF 23 · recommended":"CRF 23 · सुझाया गया","Smaller file":"छोटी फ़ाइल","CRF 28 · smallest":"CRF 28 · सबसे छोटी","Fast":"तेज़","Balanced":"संतुलित","Smallest":"सबसे छोटा","Compress":"कंप्रेस करें","Stop":"रोकें","Left":"बाएँ","Center":"बीच","Right":"दाएँ","Image to PDF":"इमेज से PDF","Doc to PDF":"डॉक से PDF","PDF to Doc":"PDF से डॉक","Compress PDF":"PDF कंप्रेस","JPG, PNG, WebP ":"JPG, PNG, WebP","DOCX, TXT":"DOCX, TXT","editable .docx":"बदलने लायक .docx","smaller, same quality":"छोटी, वही क्वालिटी","Choose a document":"दस्तावेज़ चुनें","Choose a PDF":"PDF चुनें","Choose PDFs":"PDF चुनें","Drop files or click · many at once · reorder after":"फ़ाइलें छोड़ें या क्लिक करें · कई एक साथ · बाद में क्रम बदलें","Drop a .docx or .txt file or click":".docx या .txt फ़ाइल छोड़ें या क्लिक करें","Drop a PDF here or click":"PDF यहाँ छोड़ें या क्लिक करें","Drop PDFs here or click · many at once":"PDF यहाँ छोड़ें या क्लिक करें · कई एक साथ","Create PDF":"PDF बनाएँ","Convert to Word":"Word में बदलें","Lossless":"Lossless","repack only, small saving":"सिर्फ़ दोबारा पैक, कम बचत","Smart":"Smart","recompress JPEG photos":"JPEG फ़ोटो दोबारा कंप्रेस","Strong":"Strong","pages → images, biggest saving":"पेज → इमेज, सबसे ज़्यादा बचत","Working…":"काम चल रहा है…","Done.":"हो गया।","Copy Hindi text":"हिंदी टेक्स्ट कॉपी करें","Copied ✓":"कॉपी हो गया ✓","Copy with style":"स्टाइल के साथ कॉपी","Original size":"मूल साइज़","Upload an image first.":"पहले इमेज अपलोड करें।","Original ":"मूल","Near-lossless. PNG stays fully lossless; JPG/WebP get only a small saving.":"लगभग लॉसलेस। PNG पूरी तरह लॉसलेस रहता है; JPG/WebP में थोड़ी बचत।","Looks the same to the eye, much smaller. 75–85 is the best balance for photos.":"आँख को वही दिखता है, पर बहुत छोटा। फ़ोटो के लिए 75–85 सबसे अच्छा संतुलन है।","Strong compression. Fine detail may soften; check the result.":"तेज़ कंप्रेशन। बारीक डिटेल धुँधली हो सकती है; नतीजा जाँच लें।","Choose an image to see the preview.":"प्रीव्यू देखने के लिए इमेज चुनें।","Pick a tool and add files":"टूल चुनें और फ़ाइलें जोड़ें","Type here":"यहाँ लिखें"}; HPH = {"Adjust":"एडजस्ट","Replace photo":"फ़ोटो बदलें","Download single":"एक फ़ोटो डाउनलोड करें","Done & Apply":"लागू करें","Helper home":"Helper होम","Zoom out":"ज़ूम घटाएँ","Zoom in":"ज़ूम बढ़ाएँ","e.g. RAHUL KUMAR":"जैसे RAHUL KUMAR","e.g. 05-10-2026":"जैसे 05-10-2026","e.g. namaste, aap kaise hain?":"जैसे namaste, aap kaise hain?","Remove":"हटाएँ","Move up":"ऊपर करें","Move down":"नीचे करें","Language":"भाषा"}; HPAT = [[/^(\d+) photos$/,"$1 फ़ोटो"],[/^(\d+)% smaller$/,"$1% छोटी"],[/^(\d+) done · (.*)$/,"$1 पूरे · $2"],[/ · saved (\d+)%/," · $1% बचत"],[/^(\d+) images? · /,"$1 इमेज · "],[/^Compressing… (\d+)%$/,"कंप्रेस हो रहा है… $1%"],[/ · waiting$/," · प्रतीक्षा में"],[/^(\d+) videos? ready\. Press Compress to start\.$/,"$1 वीडियो तैयार। शुरू करने के लिए Compress दबाएँ।"],[/^Loading the encoder \(first time only\)…$/,"एन्कोडर लोड हो रहा है (सिर्फ़ पहली बार)…"],[/^Failed$/,"विफल"],[/^Reading page (\d+) of (\d+)…$/,"पेज $1 / $2 पढ़ रहा है…"],[/^Adding image (\d+) of (\d+)…$/,"इमेज $1 / $2 जोड़ रहा है…"],[/^Compressing (\d+) of (\d+)…$/,"कंप्रेस हो रहा है $1 / $2…"],[/^(\d+) words · (\d+) characters$/,"$1 शब्द · $2 अक्षर"],[/^Zoom (\d+%)$/,"ज़ूम $1"],[/^Size (\d+) px$/,"साइज़ $1 px"],[/^Line spacing ([\d.]+)$/,"पंक्ति दूरी $1"],[/^Quality (\d+)%$/,"क्वालिटी $1%"],[/^Image quality (\d+)%$/,"इमेज क्वालिटी $1%"],[/^Brightness (\d+)%$/,"ब्राइटनेस $1%"],[/^Contrast (\d+)%$/,"कंट्रास्ट $1%"],[/^Fine rotate (.+)$/,"बारीक घुमाव $1"],[/^Tap a word, then choose the right spelling for “(.*)”\.$/,"किसी शब्द पर टैप करें, फिर “$1” की सही वर्तनी चुनें।"],[/ · already compact — original kept$/," · पहले से छोटी — मूल रखी गई"],[/ · original kept$/," · मूल रखी गई"],[/^Output: ?$/,"आउटपुट:"],[/^Width px$/,"चौड़ाई px"],[/^Done\.$/,"हो गया।"],[/ · no size limit · JPG$/," · कोई सीमा नहीं · JPG"],[/up to (\d+) KB/,"अधिकतम $1 KB"]];
  cpImg = [null, null]; cpRef = [React.createRef(), React.createRef()]; cpInfo = [React.createRef(), React.createRef()]; cpF = [React.createRef(), React.createRef()]; cpKey = []; cpUrl = [null, null]; cpT = []; cpTok = []; cpOut = [null, null];
  cpPx(v) { const c = this.state.cp, n = +v || 0; return Math.round(c.unit === 'px' ? n : c.unit === 'in' ? n * c.dpi : c.unit === 'cm' ? n / 2.54 * c.dpi : n / 25.4 * c.dpi); }
  cpSet(o) { this.setState((q) => ({ cp: { ...q.cp, ...o } })); }
  cpLoad(i, f) {
    if (!this.okImg(f)) return; const p = i ? 's' : 'p', im = new Image(), url = URL.createObjectURL(f);
    im.onerror = () => this.notify('This image could not be opened. Try another file.');
    im.onload = () => { this.cpImg[i] = im; this.cpUrl[i] = url; this.cpKey = []; this.cpSet({ ['f' + i]: f.name, [p + 'z']: 1, [p + 'x']: 0, [p + 'y']: 0 }); };
    im.src = url;
  }
  cpPaint() {
    const cp = this.state.cp; if (cp.step !== 3) return;
    [0, 1].forEach((i) => {
      const p = i ? 's' : 'p', cv = this.cpRef[i].current; if (!cv) return;
      const w = Math.min(4000, Math.max(10, this.cpPx(cp[p + 'w']))), h = Math.min(4000, Math.max(10, this.cpPx(cp[p + 'h']))), im = this.cpImg[i];
      const key = [w, h, cp[p + 'z'], cp[p + 'x'], cp[p + 'y'], cp.bg, cp.fmt, cp[p + 'kb'], cp['f' + i], i ? '' : cp.nm + '|' + cp.dob].join('|');
      if (this.cpKey[i] === key) return; this.cpKey[i] = key;
      if (cv.width !== w) cv.width = w; if (cv.height !== h) cv.height = h;
      const t = cv.getContext('2d'); t.fillStyle = cp.bg; t.fillRect(0, 0, w, h);
      if (im) { const k = Math.max(w / im.width, h / im.height) * cp[p + 'z'], dw = im.width * k, dh = im.height * k; t.drawImage(im, (w - dw) / 2 + cp[p + 'x'] / 100 * w / 2, (h - dh) / 2 + cp[p + 'y'] / 100 * h / 2, dw, dh); }
      if (!i && (cp.nm || cp.dob)) {
        const lines = [cp.nm.toUpperCase(), cp.dob ? cp.dob.split('-').reverse().join('-') : ''].filter(Boolean), bh = Math.round(h * (lines.length > 1 ? 0.2 : 0.12));
        t.fillStyle = '#fff'; t.fillRect(0, h - bh, w, bh); t.fillStyle = '#000'; t.textAlign = 'center'; t.textBaseline = 'middle';
        let fs = bh / lines.length * 0.8; t.font = '700 ' + fs + 'px Arial, sans-serif'; const mw = Math.max(...lines.map((s) => t.measureText(s).width)); if (mw > w * 0.94) { fs *= w * 0.94 / mw; t.font = '700 ' + fs + 'px Arial, sans-serif'; }
        lines.forEach((s, n) => t.fillText(s, w / 2, h - bh + bh * (n + 0.5) / lines.length));
      }
      clearTimeout(this.cpT[i]); this.cpT[i] = setTimeout(() => this.cpEnc(i, cv, w, h), 200);
    });
  }
  async cpEnc(i, cv, w, h) {
    const cp = this.state.cp, p = i ? 's' : 'p', mime = { jpeg: 'image/jpeg', png: 'image/png', webp: 'image/webp' }[cp.fmt], lim = (+cp[p + 'kb'] || 0) * 1024, tok = (this.cpTok[i] = (this.cpTok[i] || 0) + 1);
    const get = (q) => new Promise((r) => cv.toBlob(r, mime, q));
    let b = await get(0.95), msg = '';
    if (lim && cp.fmt !== 'png' && b.size > lim) { let lo = 0.02, hi = 0.95; b = await get(lo); if (b.size <= lim) { const m0 = b; for (let n = 0; n < 8; n++) { const m = (lo + hi) / 2, t = await get(m); if (t.size <= lim) { lo = m; b = t; } else hi = m; } } }
    if (lim && cp.fmt === 'jpeg' && b.size <= lim) b = new Blob([b, new Uint8Array(lim - b.size)], { type: mime });
    if (tok !== this.cpTok[i]) return; this.cpOut[i] = b;
    const ok = !lim || b.size <= lim, el = this.cpInfo[i].current; if (!el) return;
    el.style.color = ok ? '#12805c' : '#b3261e';
    el.textContent = w + ' × ' + h + ' px · ' + (b.size / 1024).toFixed(1) + ' KB' + (!lim ? '' : cp.fmt === 'png' ? ' · KB limit needs JPG or WebP' : ok ? (cp.fmt === 'jpeg' ? ' ✓ exact size' : ' ✓ under ' + cp[p + 'kb'] + ' KB') : ' · cannot get under ' + cp[p + 'kb'] + ' KB at this size');
  }
  cpDl(i) { const cp = this.state.cp, p = i ? 's' : 'p', b = this.cpOut[i]; if (!this.cpImg[i]) return this.notify('Choose the ' + (i ? 'signature' : 'photo') + ' image first.'); if (!b) return this.notify('Still preparing. Try again in a moment.'); this.cSave(b, (cp[p + 'n'] || (i ? 'signature' : 'photo')) + '.' + (cp.fmt === 'jpeg' ? 'jpg' : cp.fmt)); }
  trHi(s) { const m = s.match(/^(\s*)([\s\S]*?)(\s*)$/), k = m[2]; if (!k) return null; let v = this.HI[k]; if (!v) { for (const [r, x] of this.HPAT) if (r.test(k)) { v = k.replace(r, x); break; } } return v && v !== k ? m[1] + v + m[3] : null; }
  applyTheme() {}
  applyLang() {
    const hi = this.state.lang === 'hi', root = document.body; this.tOrig = this.tOrig || new WeakMap(); this.tSet = this.tSet || new WeakMap();
    const w = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, { acceptNode: (n) => { const p = n.parentElement; return !p || p.closest('#about,[data-notr]') || /^(SCRIPT|STYLE|TEXTAREA|OPTION)$/.test(p.tagName) || (this.pPrevRef.current && this.pPrevRef.current.contains(n)) ? NodeFilter.FILTER_REJECT : NodeFilter.FILTER_ACCEPT; } }); const nodes = []; while (w.nextNode()) nodes.push(w.currentNode);
    nodes.forEach((n) => { const cur = n.nodeValue, mine = this.tSet.get(n) === cur;
      if (hi) { if (mine) return; const v = this.trHi(cur); if (v) { this.tOrig.set(n, cur); this.tSet.set(n, v); n.nodeValue = v; } }
      else if (mine && this.tOrig.has(n)) { n.nodeValue = this.tOrig.get(n); this.tSet.delete(n); } });
    root.querySelectorAll('[placeholder],[aria-label]').forEach((el) => ['placeholder', 'aria-label'].forEach((a) => { const dk = 'o' + a.replace('-', ''); const v = el.getAttribute(a); if (v === null) return;
      if (hi) { if (el.dataset[dk] !== undefined && this.HPH[el.dataset[dk]] === v) return; const t2 = this.HPH[v]; if (t2) { el.dataset[dk] = v; el.setAttribute(a, t2); } }
      else if (el.dataset[dk] !== undefined) { el.setAttribute(a, el.dataset[dk]); delete el.dataset[dk]; } }));
    document.documentElement.lang = hi ? 'hi' : 'en'; { const S = window.__SEO && window.__SEO[hi ? 'hi' : 'en']; if (S) { document.title = S.t; const m = document.querySelector('meta[name=description]'); if (m) m.setAttribute('content', S.d); } }
  }
  ppImg = null; wFileRef = React.createRef(); wCropRef = React.createRef(); wFinRef = React.createRef(); wSheetRef = React.createRef(); ppPtrs = {}; ppPinch = null; ppDrag = null;
  PPS = [{ n: 'Indian passport', d: '35×45 mm', w: 413, h: 531 }, { n: 'PAN / stamp size', d: '25×35 mm', w: 295, h: 413 }, { n: 'Small photo', d: '20×25 mm', w: 236, h: 295 }, { n: 'Custom size', d: 'set in px', custom: true }];
  ppLoad(f) {
    if (!this.okImg(f)) return; const im = new Image();
    im.onerror = () => this.notify('This image could not be opened. It may be damaged. Try another file.');
    im.onload = () => { this.ppImg = im; this.setState({ ppfn: f.name, ppz: 1, ppx: 0, ppy: 0, pprot: 0, ppang: 0, ppflip: false, ppstep: 2 }); };
    im.src = URL.createObjectURL(f);
  }
  ppDisp() { const s = this.state, mw = Math.max(200, Math.min(380, (window.innerWidth || 380) - 104)), k = Math.min(mw / s.ppw, Math.max(200, (window.innerHeight || 700) - 330) / s.pph); return { s: k, w: Math.round(s.ppw * k), h: Math.round(s.pph * k) }; }
  ppDraw(ctx, W, H, s) {
    const st = this.state; ctx.fillStyle = st.ppbg; ctx.fillRect(0, 0, W, H); const im = this.ppImg; if (!im) return;
    const sw = st.pprot % 180 !== 0, iw = sw ? im.height : im.width, ih = sw ? im.width : im.height, k = Math.max(W / iw, H / ih) * st.ppz;
    ctx.save(); ctx.filter = 'brightness(' + st.ppbri + '%) contrast(' + st.ppcon + '%) saturate(' + st.ppsat + '%)';
    ctx.translate(W / 2 + st.ppx * s, H / 2 + st.ppy * s); ctx.rotate(((st.pprot + st.ppang) * Math.PI) / 180); ctx.scale(st.ppflip ? -k : k, k); ctx.drawImage(im, -im.width / 2, -im.height / 2); ctx.restore();
  }
  ppDobTxt() { const d = this.state.ppdob; return d ? d.split('-').reverse().join('-') : ''; }
  ppCompose() {
    const s = this.state, W = s.ppw, H = s.pph, rows = [s.ppname.trim(), this.ppDobTxt() ? 'DOB: ' + this.ppDobTxt() : ''].filter(Boolean), rh = Math.round(H * 0.085), cap = 0;
    const cv = document.createElement('canvas'); cv.width = W; cv.height = H + cap; const ctx = cv.getContext('2d'); ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, cv.width, cv.height);
    ctx.save(); ctx.beginPath(); ctx.rect(0, 0, W, H); ctx.clip(); this.ppDraw(ctx, W, H, 1); ctx.restore();
    if (rows.length) { ctx.fillStyle = 'rgba(255,255,255,0.88)'; const bh = rows.length * rh + Math.round(rh * 0.3); ctx.fillRect(0, H - bh, W, bh); }
    rows.forEach((tx, j) => { let fs = Math.round(rh * 0.68); const b = j === 0 ? 'bold ' : ''; ctx.font = b + fs + 'px "Plus Jakarta Sans",Arial,sans-serif'; while (ctx.measureText(tx).width > W - 16 && fs > 8) { fs--; ctx.font = b + fs + 'px "Plus Jakarta Sans",Arial,sans-serif'; } ctx.fillStyle = '#000'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.fillText(tx, W / 2, H - rows.length * rh - Math.round(rh * 0.15) + j * rh + rh / 2 + Math.round(rh * 0.3) / 2); });
    if (s.ppbd) { ctx.strokeStyle = s.ppbc; ctx.lineWidth = s.ppbd; ctx.strokeRect(s.ppbd / 2, s.ppbd / 2, W - s.ppbd, cv.height - s.ppbd); }
    return cv;
  }
  calculateA4Layout(pw0, ph0, n, o) {
    o = o || {}; const PW = o.pageWidth || 210, PH = o.pageHeight || 297, gap = o.gap === undefined ? 2 : o.gap, mar = o.margin === undefined ? 3 : o.margin, b = o.border === undefined ? 0.3 : o.border, enl = !!o.enlarge, minGap = gap === 0 ? 0 : Math.max(0.6, 2 * b);
    const gaps = [gap, 1.5, 1, 0.8, minGap].filter((g, i, a) => g <= gap && g >= minGap && a.indexOf(g) === i).sort((x, y) => y - x); if (o.fixedGap) { gaps.length = 0; gaps.push(gap); } if (!gaps.length) gaps.push(gap);
    let best = null;
    for (const land of o.orient === 'portrait' ? [false] : o.orient === 'landscape' ? [true] : [false, true]) {
      const W = land ? PH : PW, H = land ? PW : PH;
      for (let c = 1; c <= n; c++) {
        const r = Math.ceil(n / c); let pick = null;
        for (const g of gaps) {
          const s0 = Math.min((W - 2 * mar - (c - 1) * g - 2 * b) / (c * pw0), (H - 2 * mar - (r - 1) * g - 2 * b) / (r * ph0)); if (s0 <= 0) continue;
          const s = enl ? s0 : Math.min(1, s0); if (!pick || s > pick.s + 1e-9) pick = { s, g }; if (s >= 1 - 1e-9 && !enl) break;
        }
        if (!pick) continue;
        const w = pw0 * pick.s, h = ph0 * pick.s, uw = c * w + (c - 1) * pick.g, uh = r * h + (r - 1) * pick.g, empty = c * r - n;
        const cand = { rows: r, columns: c, photoWidth: w, photoHeight: h, gapX: pick.g, gapY: pick.g, marginLeft: (W - uw) / 2, marginTop: (H - uh) / 2, totalUsedWidth: uw, totalUsedHeight: uh, utilizationPercentage: n * w * h / (W * H) * 100, scale: pick.s, landscape: land, pageWidth: W, pageHeight: H, count: n, empty, _fit: Math.abs(uw / uh - W / H) };
        const better = !best || cand.scale > best.scale + 1e-6 || (Math.abs(cand.scale - best.scale) <= 1e-6 && (cand.empty < best.empty || (cand.empty === best.empty && (cand.gapX > best.gapX + 1e-6 || (Math.abs(cand.gapX - best.gapX) <= 1e-6 && cand._fit < best._fit - 1e-6)))));
        if (better) best = cand;
      }
    }
    if (!best) best = { rows: n, columns: 1, photoWidth: pw0, photoHeight: ph0, gapX: gap, gapY: gap, marginLeft: mar, marginTop: mar, totalUsedWidth: pw0, totalUsedHeight: ph0, utilizationPercentage: 0, scale: 1, landscape: false, pageWidth: PW, pageHeight: PH, count: n, empty: 0 };
    delete best._fit; return best;
  }
  ppLayout(P, ov) {
    const s = { ...this.state, ...(ov || {}) }, E = this.calculateA4Layout(P.width / 300 * 25.4, P.height / 300 * 25.4, Math.max(1, s.ppcount), { pageHeight: s.ppsheet === 'half' ? 148.5 : 0, gap: s.ppgap, margin: s.ppmar, border: s.ppcut ? 0.3 : 0, enlarge: s.ppenl, orient: s.pporient });
    if (s.ppmode === 'half') {
      const cnt = Math.min(32, Math.max(1, s.ppcount)), pw0 = P.width / 300 * 25.4, ph0 = P.height / 300 * 25.4;
      const B = this.calculateA4Layout(pw0, ph0, 32, { orient: 'landscape', gap: s.ppgap, margin: s.ppmar, border: s.ppcut ? 0.3 : 0, enlarge: false, fixedGap: true }), bc = B.columns;
      let c, r; if (cnt <= bc) { r = Math.min(2, cnt); c = Math.ceil(cnt / r); } else { c = bc; r = Math.ceil(cnt / bc); }
      return { ...B, c, r, cw: B.photoWidth, ch: B.photoHeight, g: B.gapX, pw: B.pageWidth, ph: B.pageHeight, n: cnt, x0: s.ppalign === 'centre' ? (B.pageWidth - (c * B.photoWidth + (c - 1) * B.gapX)) / 2 + s.ppox : s.ppmar + s.ppox, y0: s.ppalign === 'centre' ? (B.pageHeight - (r * B.photoHeight + (r - 1) * B.gapY)) / 2 + s.ppoy : s.ppmar + s.ppoy, sc: B.scale, bw: s.ppcut ? 0.3 : 0, landscape: true, half: true, regs: 1, baseC: bc, baseR: B.rows, utilizationPercentage: cnt * B.photoWidth * B.photoHeight / (B.pageWidth * B.pageHeight) * 100 };
    }
    const tl = s.ppalign === 'tl';
    return { ...E, c: E.columns, r: E.rows, cw: E.photoWidth, ch: E.photoHeight, g: E.gapX, pw: E.pageWidth, ph: E.pageHeight, n: E.count, sc: E.scale, x0: (tl ? s.ppmar : E.marginLeft) + s.ppox, y0: (tl ? s.ppmar : E.marginTop) + s.ppoy, bw: s.ppcut ? 0.3 : 0 };
  }
  ppPdf(cv, wMm, hMm) {
    return new Promise((res) => cv.toBlob(async (bl) => {
      const jpg = new Uint8Array(await bl.arrayBuffer()), pt = (m) => (m * 72 / 25.4).toFixed(2), W = pt(wMm), H = pt(hMm), enc = new TextEncoder(), parts = [], offs = []; let len = 0;
      const add = (x) => { const u = typeof x === 'string' ? enc.encode(x) : x; parts.push(u); len += u.length; }, obj = (n, body) => { offs[n] = len; add(n + ' 0 obj\n' + body + '\nendobj\n'); };
      add('%PDF-1.4\n'); obj(1, '<< /Type /Catalog /Pages 2 0 R >>'); obj(2, '<< /Type /Pages /Kids [3 0 R] /Count 1 >>');
      obj(3, '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' + W + ' ' + H + '] /Resources << /XObject << /Im0 4 0 R >> >> /Contents 5 0 R >>');
      offs[4] = len; add('4 0 obj\n<< /Type /XObject /Subtype /Image /Width ' + cv.width + ' /Height ' + cv.height + ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ' + jpg.length + ' >>\nstream\n'); add(jpg); add('\nendstream\nendobj\n');
      const c = 'q ' + W + ' 0 0 ' + H + ' 0 0 cm /Im0 Do Q'; obj(5, '<< /Length ' + c.length + ' >>\nstream\n' + c + '\nendstream');
      const x = len; add('xref\n0 6\n0000000000 65535 f \n'); for (let n = 1; n <= 5; n++) add(String(offs[n]).padStart(10, '0') + ' 00000 n \n'); add('trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n' + x + '\n%%EOF');
      res(new Blob(parts, { type: 'application/pdf' }));
    }, 'image/jpeg', 0.95));
  }
  ppSheet(dpi, ov) {
    const P = this.ppCompose(), L = this.ppLayout(P, ov), k = dpi / 25.4, cv = document.createElement('canvas'); cv.width = Math.round(L.pw * k); cv.height = Math.round(L.ph * k);
    const ctx = cv.getContext('2d'); ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, cv.width, cv.height); ctx.imageSmoothingQuality = 'high';
    for (let i = 0; i < L.n; i++) {
      const rg = L.per ? Math.floor(i / L.per) : 0, j = L.per ? i % L.per : i, x = (L.regX ? L.regX[rg] : 0) + L.x0 + (j % L.c) * (L.cw + L.g), y = L.y0 + Math.floor(j / L.c) * (L.ch + L.g);
      ctx.drawImage(P, x * k, y * k, L.cw * k, L.ch * k);
      if (L.bw) { ctx.lineWidth = Math.max(1, L.bw * k); ctx.strokeStyle = '#444'; ctx.strokeRect((x - L.bw / 2) * k, (y - L.bw / 2) * k, (L.cw + L.bw) * k, (L.ch + L.bw) * k); }
    }
    if (L.half && L.regs > 1) { ctx.save(); ctx.setLineDash([2 * k, 1.3 * k]); ctx.strokeStyle = '#999'; ctx.lineWidth = Math.max(1, 0.2 * k); ctx.beginPath(); ctx.moveTo(L.pw / 2 * k, 0); ctx.lineTo(L.pw / 2 * k, L.ph * k); ctx.stroke(); ctx.restore(); }
    return { cv, L, P };
  }
  paintPP() {
    const s = this.state;
    if (s.ppMode === 'multi') return this.paintMultiPP();
    if (s.ppstep === 2 && this.wCropRef.current) { const cv = this.wCropRef.current, d = this.ppDisp(); this.ppDraw(cv.getContext('2d'), cv.width, cv.height, d.s); }
    if ((s.ppstep === 3 || s.ppstep === 4) && this.wFinRef.current) { const P = this.ppCompose(), el = this.wFinRef.current; el.width = P.width; el.height = P.height; el.getContext('2d').drawImage(P, 0, 0); }
    if (s.ppstep === 5 && this.wSheetRef.current) { const r = this.ppSheet(60), el = this.wSheetRef.current; el.width = r.cv.width; el.height = r.cv.height; el.getContext('2d').drawImage(r.cv, 0, 0); }
  }
  mpLoad(i, f) {
    if (!this.okImg(f)) return;
    const im = new Image(), url = URL.createObjectURL(f);
    im.onerror = () => this.notify('This image could not be opened. Try another file.');
    im.onload = () => {
      this.mpImgs[i] = im;
      this.setState((q) => {
        const p = q.mpPeople.slice();
        p[i] = { ...p[i], fn: f.name, z: 1, x: 0, y: 0, rot: 0, flip: false };
        return { mpPeople: p };
      });
    };
    im.src = url;
  }
  mpRemove(i) {
    this.mpImgs[i] = null;
    this.setState((q) => {
      const p = q.mpPeople.slice();
      p[i] = { ...p[i], fn: '', z: 1, x: 0, y: 0, rot: 0, flip: false };
      return { mpPeople: p, mpEditIdx: q.mpEditIdx === i ? null : q.mpEditIdx };
    });
  }
  mpUpd(i, patch) {
    this.setState((q) => {
      const p = q.mpPeople.slice();
      p[i] = { ...p[i], ...patch };
      return { mpPeople: p };
    });
  }
  renderMultiPhoto(i, W, H) {
    const s = this.state, p = s.mpPeople[i] || {}, im = this.mpImgs[i];
    const cv = document.createElement('canvas'); cv.width = W; cv.height = H;
    const ctx = cv.getContext('2d');
    ctx.fillStyle = (p.bg && p.bg !== 'none') ? p.bg : '#ffffff';
    ctx.fillRect(0, 0, W, H);
    if (im) {
      const sw = (p.rot || 0) % 180 !== 0;
      const iw = sw ? im.height : im.width, ih = sw ? im.width : im.height;
      const k = Math.max(W / iw, H / ih) * (p.z || 1);
      ctx.save();
      ctx.beginPath(); ctx.rect(0, 0, W, H); ctx.clip();
      ctx.filter = 'brightness(' + (p.bri || 100) + '%) contrast(' + (p.con || 100) + '%)';
      ctx.translate(W / 2 + (p.x || 0) * (W / 413), H / 2 + (p.y || 0) * (H / 531));
      ctx.rotate(((p.rot || 0) * Math.PI) / 180);
      ctx.scale(p.flip ? -k : k, k);
      ctx.drawImage(im, -im.width / 2, -im.height / 2);
      ctx.restore();
    } else {
      ctx.fillStyle = '#fafafc';
      ctx.fillRect(0, 0, W, H);
      ctx.fillStyle = '#94a3b8';
      ctx.font = 'bold ' + Math.max(10, Math.round(H * 0.075)) + 'px "Plus Jakarta Sans",Arial,sans-serif';
      ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
      ctx.fillText('Person ' + (i + 1), W / 2, H / 2 - 10);
      ctx.font = '600 ' + Math.max(9, Math.round(H * 0.052)) + 'px "Plus Jakarta Sans",Arial,sans-serif';
      ctx.fillStyle = '#d2d2d7';
      ctx.fillText('(Photo)', W / 2, H / 2 + 14);
    }
    const rows = [
      (p.name || '').trim().toUpperCase(),
      (p.dob || '') ? (p.dob.startsWith('DOB:') ? p.dob : 'DOB: ' + p.dob.split('-').reverse().join('-')) : ''
    ].filter(Boolean);
    if (rows.length) {
      const rh = Math.round(H * 0.085);
      const bh = rows.length * rh + Math.round(rh * 0.3);
      ctx.fillStyle = 'rgba(255,255,255,0.92)';
      ctx.fillRect(0, H - bh, W, bh);
      rows.forEach((tx, j) => {
        let fs = Math.round(rh * 0.68);
        const b = j === 0 ? 'bold ' : '';
        ctx.font = b + fs + 'px "Plus Jakarta Sans",Arial,sans-serif';
        while (ctx.measureText(tx).width > W - 16 && fs > 8) {
          fs--;
          ctx.font = b + fs + 'px "Plus Jakarta Sans",Arial,sans-serif';
        }
        ctx.fillStyle = '#000000';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(tx, W / 2, H - rows.length * rh - Math.round(rh * 0.15) + j * rh + rh / 2 + Math.round(rh * 0.3) / 2);
      });
    }
    if (s.mpCutLines) {
      ctx.strokeStyle = '#222222';
      ctx.lineWidth = Math.max(1, Math.round(W * 0.005));
      ctx.strokeRect(0, 0, W, H);
    }
    return cv;
  }
  renderMultiSheet(dpi) {
    const s = this.state, k = dpi / 25.4;
    const Wmm = 297, Hmm = 210;
    const cv = document.createElement('canvas');
    cv.width = Math.round(Wmm * k);
    cv.height = Math.round(Hmm * k);
    const ctx = cv.getContext('2d');
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, cv.width, cv.height);
    ctx.imageSmoothingQuality = 'high';

    const cols = 8, rows = 4;
    const pw = 35, ph = 45;
    const gap = Math.max(0, Math.min(2.4, s.mpGap !== undefined ? s.mpGap : 1.2));
    const gx = gap;
    const gy = gap;
    const ml = Math.max(0.5, (Wmm - cols * pw - (cols - 1) * gx) / 2);
    const mt = Math.max(2, (Hmm - rows * ph - (rows - 1) * gy) / 2);

    const photoPxW = Math.round(pw * k), photoPxH = Math.round(ph * k);
    const cachePhotos = [];
    const maxPersons = s.mpCount === 2 ? 2 : 4;
    for (let i = 0; i < maxPersons; i++) {
      cachePhotos[i] = this.renderMultiPhoto(i, photoPxW, photoPxH);
    }

    for (let r = 0; r < rows; r++) {
      for (let c = 0; c < cols; c++) {
        let pIdx = 0;
        if (s.mpCount === 2) {
          pIdx = (s.mpLayout2 === 'col') ? (c < 4 ? 0 : 1) : (r < 2 ? 0 : 1);
        } else {
          if (s.mpLayout4 === 'row') {
            pIdx = r;
          } else {
            pIdx = (r < 2 ? 0 : 2) + (c < 4 ? 0 : 1);
          }
        }
        const x_mm = ml + c * (pw + gx);
        const y_mm = mt + r * (ph + gy);
        const pcv = cachePhotos[pIdx];
        if (pcv) {
          ctx.drawImage(pcv, Math.round(x_mm * k), Math.round(y_mm * k), photoPxW, photoPxH);
        }
      }
    }

    if (s.mpDivLines) {
      ctx.save();
      ctx.setLineDash([3 * k, 2 * k]);
      ctx.strokeStyle = '#94a3b8';
      ctx.lineWidth = Math.max(1, 0.3 * k);

      if (s.mpCount === 2) {
        if (s.mpLayout2 === 'col') {
          const midX = (ml + 4 * pw + 3.5 * gx) * k;
          ctx.beginPath(); ctx.moveTo(midX, (mt - 5) * k); ctx.lineTo(midX, (mt + rows * ph + (rows - 1) * gy + 5) * k); ctx.stroke();
        } else {
          const midY = (mt + 2 * ph + 1.5 * gy) * k;
          ctx.beginPath(); ctx.moveTo((ml - 2) * k, midY); ctx.lineTo((ml + cols * pw + (cols - 1) * gx + 2) * k, midY); ctx.stroke();
        }
      } else {
        if (s.mpLayout4 === 'row') {
          for (let r = 1; r < 4; r++) {
            const lineY = (mt + r * ph + (r - 0.5) * gy) * k;
            ctx.beginPath(); ctx.moveTo((ml - 2) * k, lineY); ctx.lineTo((ml + cols * pw + (cols - 1) * gx + 2) * k, lineY); ctx.stroke();
          }
        } else {
          const midX = (ml + 4 * pw + 3.5 * gx) * k;
          const midY = (mt + 2 * ph + 1.5 * gy) * k;
          ctx.beginPath(); ctx.moveTo(midX, (mt - 5) * k); ctx.lineTo(midX, (mt + rows * ph + (rows - 1) * gy + 5) * k); ctx.stroke();
          ctx.beginPath(); ctx.moveTo((ml - 2) * k, midY); ctx.lineTo((ml + cols * pw + (cols - 1) * gx + 2) * k, midY); ctx.stroke();
        }
      }
      ctx.restore();
    }

    return { cv, Wmm, Hmm };
  }
  paintMultiPP() {
    const el = this.mpSheetRef.current;
    if (el) {
      const r = this.renderMultiSheet(65);
      el.width = r.cv.width;
      el.height = r.cv.height;
      el.getContext('2d').drawImage(r.cv, 0, 0);
    }
    const st = this.state;
    if (st.mpEditIdx !== null && this.mpAdjRef.current) {
      const aCv = this.mpAdjRef.current, p = st.mpPeople[st.mpEditIdx] || {}, im = this.mpImgs[st.mpEditIdx];
      const W = aCv.width, H = aCv.height;
      const ctx = aCv.getContext('2d');
      ctx.fillStyle = (p.bg && p.bg !== 'none') ? p.bg : '#ffffff';
      ctx.fillRect(0, 0, W, H);
      if (im) {
        const sw = (p.rot || 0) % 180 !== 0;
        const iw = sw ? im.height : im.width, ih = sw ? im.width : im.height;
        const k = Math.max(W / iw, H / ih) * (p.z || 1);
        ctx.save();
        ctx.beginPath(); ctx.rect(0, 0, W, H); ctx.clip();
        ctx.filter = 'brightness(' + (p.bri || 100) + '%) contrast(' + (p.con || 100) + '%)';
        ctx.translate(W / 2 + (p.x || 0) * (W / 240), H / 2 + (p.y || 0) * (H / 308));
        ctx.rotate(((p.rot || 0) * Math.PI) / 180);
        ctx.scale(p.flip ? -k : k, k);
        ctx.drawImage(im, -im.width / 2, -im.height / 2);
        ctx.restore();
      }
    }
  }
  mpPrint() {
    const r = this.renderMultiSheet(300);
    this.printCv(r.cv, r.Wmm, r.Hmm);
  }
  mpPdf() {
    const r = this.renderMultiSheet(300);
    this.ppPdf(r.cv, r.Wmm, r.Hmm).then((bl) => {
      this.cSave(bl, 'multi-person-' + this.state.mpCount + 'people-A4.pdf');
    });
  }
  mpDlJpg() {
    const r = this.renderMultiSheet(300);
    this.ppTxtFile(r.cv, 'multi-person-' + this.state.mpCount + 'people-A4.jpg');
  }
  mpDlSingle(i) {
    const cv = this.renderMultiPhoto(i, 413, 531);
    const p = this.state.mpPeople[i];
    const name = ((p.name || 'person-' + (i + 1)).trim().replace(/\s+/g, '_') || 'passport') + '.jpg';
    this.ppTxtFile(cv, name);
  }
  mpAdjDown(e) {
    const st = this.state;
    if (st.mpEditIdx === null || !this.mpImgs[st.mpEditIdx]) return;
    e.currentTarget.setPointerCapture(e.pointerId);
    this.mpDrag = { x: e.clientX, y: e.clientY };
  }
  mpAdjMove(e) {
    const st = this.state;
    if (!this.mpDrag || st.mpEditIdx === null || !this.mpImgs[st.mpEditIdx]) return;
    const dx = e.clientX - this.mpDrag.x, dy = e.clientY - this.mpDrag.y;
    this.mpDrag = { x: e.clientX, y: e.clientY };
    const p = st.mpPeople[st.mpEditIdx];
    this.mpUpd(st.mpEditIdx, { x: (p.x || 0) + dx, y: (p.y || 0) + dy });
  }
  mpAdjUp() {
    this.mpDrag = null;
  }
  mpAdjWheel(e) {
    const st = this.state;
    if (st.mpEditIdx === null || !this.mpImgs[st.mpEditIdx]) return;
    const p = st.mpPeople[st.mpEditIdx];
    const nz = Math.max(1, Math.min(4, (p.z || 1) * (e.deltaY < 0 ? 1.06 : 0.94)));
    this.mpUpd(st.mpEditIdx, { z: nz });
  }
  ppGo(n) { this.setState({ ppstep: n }); }
  ppNext() {
    const s = this.state, st = s.ppstep;
    if (st === 1) { if (!this.ppImg) return this.notify('Choose a photo first.'); return this.ppGo(2); }
    if (st === 2) { if (!(s.ppw >= 100 && s.ppw <= 2000 && s.pph >= 100 && s.pph <= 2000)) return this.notify('Width and height must be between 100 and 2000 px.'); return this.ppGo(3); }
    if (st === 3) { this.setState({ ppok: false }); return this.ppGo(4); }
  }
  ppTxtFile(cv, name) { cv.toBlob((b) => { const a = document.createElement('a'); a.href = URL.createObjectURL(b); a.download = name; a.click(); }, 'image/jpeg', 0.95); }
  notify(msg, kind) { clearTimeout(this.toastT); this.setState({ toast: { msg, kind: kind || 'error' } }); this.toastT = setTimeout(() => this.setState({ toast: null }), 5500); return false; }
  okImg(f) { if (!f) return false; if (!f.type.startsWith('image/')) return this.notify('That file is not an image. Please choose a JPG, PNG or WebP file.'); if (f.size > 30 * 1048576) return this.notify('This image is too large (over 30 MB). Please choose a smaller one.'); return true; }
  navScroll() { if (this.lastTab === this.state.tab) return; this.lastTab = this.state.tab; const b = document.querySelector('nav [data-active="1"]'), n = b && b.parentElement; if (n && n.scrollTo) n.scrollTo({ left: Math.max(0, b.offsetLeft - 20), behavior: 'smooth' }); }
  componentDidMount() { window.addEventListener('helper:lang', () => { try { this.setState({ lang: localStorage.getItem('helper-lang') === 'hi' ? 'hi' : 'en' }); } catch (e) {} });
    window.addEventListener('resize', () => this.forceUpdate());
    try {
      const l = localStorage.getItem('helper-lang');
      if (l === 'hi') this.setState({ lang: 'hi' });
      if (localStorage.getItem('helper-theme') === 'dark') this.setState({ theme: 'dark' });
      const q = new URLSearchParams(window.location.search);
      if (q.get('mode') === 'multi' || q.get('tab') === 'multi' || window.location.hash === '#multi') this.setState({ ppMode: 'multi' });
    } catch (e) {}
    this.paint(); this.lock(); this.applyLang(); this.applyTheme(); this.navScroll();
  }
  componentWillUnmount() { (this.unlock || (() => {}))(); }
  lock() {
    const d = document, ov = d.createElement('div'); ov.setAttribute('data-keep', '1'); ov.style.cssText = 'position:fixed;inset:0;z-index:2147483647;background:#1d1d1f;color:#fff;display:none;align-items:center;justify-content:center;text-align:center;padding:24px;font:600 18px/1.5 "Plus Jakarta Sans",Arial,sans-serif'; d.body.appendChild(ov);
    const show = (m) => { ov.textContent = m; ov.style.display = 'flex'; }, hide = () => { if (!this.devOpen) ov.style.display = 'none'; };
    const stop = (e) => { e.preventDefault(); e.stopPropagation(); return false; }, ed = (e) => e.target && /^(INPUT|TEXTAREA)$/.test(e.target.tagName);
    const ev = [['contextmenu', stop], ['copy', stop], ['cut', stop], ['paste', stop], ['dragstart', stop], ['selectstart', (e) => (ed(e) ? 0 : stop(e))]];
    ev.forEach(([n, h]) => d.addEventListener(n, h, true));
    const key = (e) => {
      const k = (e.key || '').toLowerCase(), c = e.ctrlKey || e.metaKey;
      if (k === 'f12' || (c && e.shiftKey && 'ijck'.includes(k)) || (c && 'usp'.includes(k) && !e.shiftKey) || (e.metaKey && e.altKey && 'iju'.includes(k)) || (c && 'cxva'.includes(k) && !ed(e) && k !== 'a')) { stop(e); }
      if (c && 'cxv'.includes(k)) stop(e);
      if (k === 'printscreen' || (e.metaKey && e.shiftKey && '345'.includes(k))) { try { navigator.clipboard.writeText(''); } catch (x) {} show('Screenshots are disabled on this page.'); setTimeout(hide, 1800); }
    };
    d.addEventListener('keydown', key, true); d.addEventListener('keyup', key, true);
    const vis = () => (d.hidden ? show('Paused. Return to this tab to continue.') : hide()); d.addEventListener('visibilitychange', vis);
    const chk = () => {
      if (window.top !== window.self) return;
      let open = false; const t0 = performance.now(); try { new Function('debugger')(); } catch (x) {} if (performance.now() - t0 > 150) open = true;
      if (open !== this.devOpen) { this.devOpen = open; open ? show('Developer tools detected. Close them to continue.') : hide(); }
    };
    const iv = setInterval(chk, 1200);
    this.unlock = () => { clearInterval(iv); ev.forEach(([n, h]) => d.removeEventListener(n, h, true)); d.removeEventListener('keydown', key, true); d.removeEventListener('keyup', key, true); d.removeEventListener('visibilitychange', vis); ov.remove(); };
  }
  componentDidUpdate() { this.paint(); this.applyLang(); this.navScroll(); }
  printSheet() {
    const L = this.layout(), url = this.renderSheet(300).toDataURL('image/jpeg', 0.95);
    const fr = document.createElement('iframe'); fr.style.cssText = 'position:fixed;width:0;height:0;border:0;right:0;bottom:0';
    document.body.appendChild(fr);
    fr.srcdoc = '<!doctype html><style>@page{size:' + L.W + 'mm ' + L.H + 'mm;margin:0}html,body{margin:0}html,body{width:' + L.W + 'mm;height:' + L.H + 'mm;overflow:hidden}img{position:absolute;left:0;top:0;display:block;width:' + L.W + 'mm;height:' + L.H + 'mm}</style><img src="' + url + '" onload="setTimeout(function(){window.focus();window.print()},150)">';
    setTimeout(() => fr.remove(), 60000);
  }
  load(f) {
    if (!this.okImg(f)) return;
    const url = URL.createObjectURL(f);
    const im = new Image();
    im.onerror = () => this.notify('This image could not be opened. It may be damaged. Try another file.'); im.onload = () => { this.img = im; this.setState({ hasImg: true, fileName: f.name, zoom: 1, ox: 0, oy: 0, rot: 0, angle: 0, flip: false, bri: 100, con: 100, status: `Loaded ${im.width}×${im.height} px` }); };
    im.src = url;
  }
  renderVals() {
    const st = this.state, c = this.cur(), d = this.disp();
    const sel = (a) => (a ? '#0071e3' : '#d2d2d7');
    const nm = (t) => ({ b: sel(st.type === t), bg: st.type === t ? '#0071e3' : '#fff', fg: st.type === t ? '#fff' : '#1d1d1f' });
    const ph = nm('photo'), sg = nm('sign');
    const ch = (t) => () => this.setState({ type: t, pi: 0, status: '' });
    const num = (k) => (e) => { const rw = +e.target.value; if (k !== 'ckb' && (rw < 20 || rw > 4000)) this.notify('Width and height must be between 20 and 4000 px.'); const v = Math.max(0, Math.min(k === 'ckb' ? 99999 : 4000, +e.target.value || 0)); this.setState({ cw: c.w, ch: c.h, ckb: c.kb || 0, [k]: Math.max(k === 'ckb' ? 0 : 20, v), pi: this.P[st.type].length - 1, status: '' }); };
    const B = (on) => ({ b: on ? '#0071e3' : '#d2d2d7', bg: on ? '#0071e3' : '#fff', fg: on ? '#fff' : '#1d1d1f' });
    const p46 = B(st.paper === '46'), pa4 = B(st.paper === 'A4');
    const L = this.layout();
    const SZ = [['Indian passport', '35×45 mm', 35, 45], ['US passport / visa', '51×51 mm', 51, 51], ['Stamp size', '25×35 mm', 25, 35]];
    const numMm = (k) => (e) => this.setState({ [k]: Math.max(15, Math.min(100, +e.target.value || 15)) });
    const setCount = (n) => () => this.setState({ pn: n, paper: 'A4' });
    const counts = [8, 16, 24, 32, 40, 48, 999].map((n) => { const on = st.pn === n; return { label: n === 999 ? 'Full A4' : n + ' photos', border: on ? '#0071e3' : '#d2d2d7', bg: on ? '#0071e3' : '#fff', fg: on ? '#fff' : '#1d1d1f', pick: setCount(n) }; });
    const AB = (on) => ({ border: on ? '#0071e3' : '#d2d2d7', bg: on ? '#0071e3' : '#fff', fg: on ? '#fff' : '#1d1d1f' });
    const A = st.aview === 'half' ? { mm: [0, 0], land: false } : this.renderA4(20);
    const hs = st.hs[st.hsel], isH = st.aview === 'half', SCANS = [['off', 'Off', 'print as is'], ['auto', 'Auto-enhance', 'colour, clean white'], ['gray', 'Grayscale', 'document look'], ['bw', 'Black & white', 'sharp text']];
    const hasSrc = this.hasA(), isId = st.aview === 'id';
    const dim = (k) => (e) => this.setState({ [k]: Math.max(0, +e.target.value || 0) });
    return {
      hDirs: [['e2h', 'English → Hindi'], ['h2e', 'Hindi → English'], ['r2e', 'Hinglish → English']].map(([k, name]) => ({ name, bg: st.hdir === k ? '#0071e3' : 'transparent', fg: st.hdir === k ? '#fff' : '#6e6e73', pick: () => { if (st.hdir === k) return; const v = st.hout; this.setState({ hdir: k, hin: '', hout: '', hwords: [], hact: '' }, () => this.hrefresh(v)); } })),
      hLblIn: st.hdir === 'h2e' ? 'Type in hindi' : st.hdir === 'r2e' ? 'Type in hinglish' : 'Type in english', hLblOut: (st.hdir === 'h2e' || st.hdir === 'r2e') ? (st.hbusy ? 'ENGLISH · translating…' : 'ENGLISH (you can edit)') : 'हिन्दी · HINDI (you can edit)',
      hPh: st.hdir === 'h2e' ? 'जैसे: नमस्ते, आप कैसे हैं?' : st.hdir === 'r2e' ? 'e.g. aaj muje chutti chaiye' : 'e.g. namaste, aap kaise hain?',
      hCopyIn: () => { if (!st.hin) return this.notify('Nothing to copy yet.'); this.hcopy(st.hin).then(() => this.notify('Copied', 'ok')); },
      hCopyOut: () => { if (!st.hout) return this.notify('Nothing to copy yet.'); this.hcopy(st.hout).then(() => this.notify('Copied', 'ok')); },
      hClearIn: () => this.setState({ hin: '', hout: '', hwords: [], hact: '' }), hClearOut: () => this.setState({ hout: '' }),
      isHindi: st.tab === 'hindi', goHindi: () => this.nav('hindi'),
      tabHiBg: st.tab === 'hindi' ? '#0071e3' : '#fff', tabHiFg: st.tab === 'hindi' ? '#fff' : '#0071e3',
      hin: st.hin, hout: st.hout, houtRef: this.houtRef, hAuto: st.hAuto,
      onHin: (e) => { const o = this.hrefresh(e.target.value); if (st.hAuto && o) this.hcopy(o); },
      onHout: (e) => { this.hedited = true; this.setState({ hout: e.target.value }); },
      hfont: st.hfont, hFonts: Object.keys(this.hfonts).map((name) => ({ name })), setHfont: (e) => this.setState({ hfont: e.target.value }),
      hff: "'" + st.hfont + "',Mangal,sans-serif", hfs: st.hfs, hlh: st.hlh, hfw: st.hbold ? 700 : 400, hal: st.hal,
      setHfs: (e) => this.setState({ hfs: +e.target.value }), setHlh: (e) => this.setState({ hlh: +e.target.value }),
      togBold: () => this.setState((q) => ({ hbold: !q.hbold })), boldBg: st.hbold ? '#0071e3' : '#fff', boldFg: st.hbold ? '#fff' : '#0071e3',
      hAligns: [['left', 'Left'], ['center', 'Center'], ['right', 'Right']].map(([k, name]) => ({ name, bg: st.hal === k ? '#0071e3' : '#fff', fg: st.hal === k ? '#fff' : '#0071e3', pick: () => this.setState({ hal: k }) })),
      hCount: (st.hout.trim() ? st.hout.trim().split(/\s+/).length : 0) + ' words · ' + st.hout.length + ' characters',
      hRichLbl: st.hrich ? 'Copied ✓' : 'Copy with style',
      hCopyRich: () => { if (!st.hout) return this.notify('Nothing to copy yet. Type some text first.'); const done = () => { this.setState({ hrich: true }); setTimeout(() => this.setState({ hrich: false }), 1500); };
        if (window.ClipboardItem && navigator.clipboard && navigator.clipboard.write) navigator.clipboard.write([new ClipboardItem({ 'text/html': new Blob([this.hhtml()], { type: 'text/html' }), 'text/plain': new Blob([st.hout], { type: 'text/plain' }) })]).then(done).catch(() => this.hcopy(st.hout).then(done));
        else this.hcopy(st.hout).then(done); },
      hPrint: () => { if (!st.hout) return this.notify('Nothing to copy yet. Type some text first.'); const fr = document.createElement('iframe'); fr.style.cssText = 'position:fixed;width:0;height:0;border:0'; document.body.appendChild(fr);
        fr.srcdoc = '<!doctype html><meta charset="utf-8"><link href="' + document.querySelector('link[href*="fonts.googleapis"]').href + '" rel="stylesheet"><style>@page{margin:20mm}body{margin:0}</style>' + this.hhtml() + '<script>document.fonts.ready.then(function(){setTimeout(function(){window.focus();window.print()},200)})<\/script>'; setTimeout(() => fr.remove(), 60000); },
      isComp: st.tab === 'comp', goComp: () => this.nav('comp'),
      tabCoBg: st.tab === 'comp' ? '#0071e3' : '#fff', tabCoFg: st.tab === 'comp' ? '#fff' : '#0071e3',
      cFileRef: this.cFileRef, openC: () => this.cFileRef.current && this.cFileRef.current.click(),
      onCFiles: (e) => { this.cAdd(e.target.files); e.target.value = ''; }, onCDrop: (e) => { e.preventDefault(); this.cAdd(e.dataTransfer.files); },
      cFmts: [['jpg', 'JPG', 'Best for photos'], ['jpeg', 'JPEG', 'Same as JPG, .jpeg name'], ['png', 'PNG', 'Graphics, transparency'], ['webp', 'WebP', 'Smallest, modern']].map(([k, name, desc]) => { const on = st.cfmt === k; return { name, desc, border: on ? '#0071e3' : '#d2d2d7', bg: on ? '#0071e3' : '#fff', fg: on ? '#fff' : '#1d1d1f', pick: () => { this.setState({ cfmt: k }, () => this.cReset()); } }; }),
      cQuals: [[90, 'Best quality', 'Looks identical'], [80, 'Balanced', 'Recommended'], [65, 'Smallest', 'Strong saving']].map(([v, name, desc]) => ({ name, desc, border: st.cq === v ? '#0071e3' : '#e5e5ea', bg: st.cq === v ? '#e8f2fe' : '#fff', pick: () => this.setState({ cq: v }, () => this.cReset()) })),
      cSizes: [[0, 'Original'], [3000, '3000 px'], [1920, '1920 px'], [1280, '1280 px'], [800, '800 px']].map(([v, name]) => ({ name, border: st.cmax === v ? '#0071e3' : '#d2d2d7', bg: st.cmax === v ? '#0071e3' : '#fff', fg: st.cmax === v ? '#fff' : '#1d1d1f', pick: () => this.setState({ cmax: v }, () => this.cReset()) })),
      togAdv: () => this.setState((q) => ({ cadv: !q.cadv })), cAdvLbl: st.cadv ? '− Hide advanced' : '+ Advanced', cAdvDisp: st.cadv ? 'flex' : 'none',
      cq: st.cq, setCq: (e) => { const v = +e.target.value; this.setState({ cq: v }, () => this.cReset()); },
      cqNote: st.cq >= 85 ? 'Looks the same to the eye, with a good saving.' : st.cq >= 70 ? 'Balanced. Best mix of size and sharpness for most photos.' : 'Strong compression. Fine detail may soften; check the result.',
      cFmtNote: st.cfmt === 'png' ? 'PNG is reduced with a smart colour palette and transparency is kept.' : st.cfmt === 'webp' ? 'WebP files are usually the smallest.' : '',
      cmax: st.cmax, setCmax: (e) => { this.setState({ cmax: Math.max(0, +e.target.value || 0) }, () => this.cReset()); },
      cHas: this.citems.length > 0, cNone: this.citems.length === 0, cAddDisp: this.citems.length < 10 ? 'block' : 'none',
      cCount: this.citems.length + ' of 10 images · ' + this.cfmtSz(this.citems.reduce((s, x) => s + x.file.size, 0)),
      cItems: this.citems.map((it) => { const ob = it.file.size, nb = it.blob ? it.blob.size : 0, pc = nb ? Math.round((1 - nb / ob) * 100) : 0, busy = st.cbusy && !it.blob;
        return { name: it.outName, thumbStyle: { width: '56px', height: '56px', borderRadius: '8px', background: '#ebebf0 url(' + it.thumb + ') center/cover' },
          meta: nb ? this.cfmtSz(ob) + ' → ' + this.cfmtSz(nb) : this.cfmtSz(ob), bar: nb ? Math.max(3, Math.min(100, Math.round(nb / ob * 100))) + '%' : '100%', barCol: nb ? (pc > 0 ? '#248a3d' : '#c7c7cc') : '#d2d2d7',
          badge: nb ? (pc > 0 ? '−' + pc + '%' : 'Already small') : busy ? 'Working…' : 'Ready', badgeBg: nb && pc > 0 ? '#e9f7ee' : '#f2f2f7', badgeFg: nb && pc > 0 ? '#248a3d' : '#6e6e73', dlDisp: nb ? 'flex' : 'none',
          dl: () => it.blob && this.cSave(it.blob, it.outName), rm: () => { this.citems = this.citems.filter((x) => x !== it); this.setState({ cn: Math.random() }); } }; }),
      ...(() => { const d = this.citems.filter((x) => x.blob), o = d.reduce((s, x) => s + x.file.size, 0), n = d.reduce((s, x) => s + x.blob.size, 0), all = d.length === this.citems.length && d.length > 0, pend = this.citems.some((x) => !x.blob);
        return { cDoneDisp: all ? 'flex' : 'none', cSavedBig: Math.max(0, Math.round((1 - n / (o || 1)) * 100)) + '% smaller', cSavedTxt: this.cfmtSz(o) + ' → ' + this.cfmtSz(n) + ' · saved ' + this.cfmtSz(Math.max(0, o - n)), cAllLbl: d.length > 1 ? 'Download all (ZIP)' : 'Download',
          cCompLbl: st.cbusy ? 'Compressing…' : pend ? (d.length ? 'Compress remaining' : 'Compress ' + this.citems.length + ' image' + (this.citems.length > 1 ? 's' : '')) : 'Done ✓ Change settings to redo', cBtnBg: pend && !st.cbusy ? '#0071e3' : '#8a94b5', cBtnCur: pend && !st.cbusy ? 'pointer' : 'default',
          cCompress: () => { if (pend && !st.cbusy) this.cRun(); } }; })(),
      cAll: async () => { const d = this.citems.filter((x) => x.blob); if (d.length === 1) return this.cSave(d[0].blob, d[0].outName); if (d.length) this.cSave(await this.cZip(d), 'compressed-images.zip'); },
      cClear: () => { this.citems = []; this.cver++; this.setState({ cn: Math.random(), cbusy: false }); },
      isVid: st.tab === 'vid', goVid: () => this.nav('vid'),
      tabVdBg: st.tab === 'vid' ? '#0071e3' : '#fff', tabVdFg: st.tab === 'vid' ? '#fff' : '#0071e3',
      vFileRef: this.vFileRef, openV: () => this.vFileRef.current && this.vFileRef.current.click(),
      onVFiles: (e) => { this.vAdd(e.target.files); e.target.value = ''; }, onVDrop: (e) => { e.preventDefault(); this.vAdd(e.dataTransfer.files); },
      vQuals: [['lossless', 'Visually lossless', 'CRF 18 · biggest'], ['high', 'High quality', 'CRF 23 · recommended'], ['small', 'Smaller file', 'CRF 28 · smallest']].map(([k, name, desc]) => ({ name, desc, border: st.vq === k ? '#0071e3' : '#d2d2d7', bg: st.vq === k ? '#e8f2fe' : '#fff', pick: () => this.setState({ vq: k }) })),
      vSpeeds: [['fast', 'Fast'], ['bal', 'Balanced'], ['best', 'Smallest']].map(([k, name]) => ({ name, ...AB(st.vsp === k), pick: () => this.setState({ vsp: k }) })),
      vRes: [[0, 'Original'], [1080, '1080p'], [720, '720p'], [480, '480p']].map(([k, name]) => ({ name, ...AB(st.vres === k), pick: () => this.setState({ vres: k }) })),
      vmute: st.vmute, togMute: () => this.setState((q) => ({ vmute: !q.vmute })),
      vHas: this.vitems.length > 0, vNone: this.vitems.length === 0,
      vItems: this.vitems.map((it) => { const nb = it.blob ? it.blob.size : 0, pc = nb ? Math.round((1 - nb / it.file.size) * 100) : 0;
        return { name: it.out, dlShow: it.st === 'done' ? 'block' : 'none',
          line: it.st === 'done' ? this.vSz(it.file.size) + ' → ' + this.vSz(nb) + (it.note ? ' · ' + it.note : pc > 0 ? ' · ' + pc + '% smaller' : '') : it.st === 'work' ? 'Compressing… ' + Math.round(it.p * 100) + '%' : it.st === 'err' ? 'Failed' : this.vSz(it.file.size) + ' · waiting',
          barStyle: { height: '100%', width: Math.round(it.p * 100) + '%', background: it.st === 'err' ? '#c93400' : it.st === 'done' ? '#248a3d' : '#0071e3', transition: 'width .3s' },
          dl: () => it.blob && this.cSave(it.blob, it.out), rm: () => { if (this.vrun) return; this.vitems = this.vitems.filter((x) => x !== it); this.setState({ vn: Math.random() }); } }; }),
      vSummary: (() => { const d = this.vitems.filter((x) => x.st === 'done'); if (this.vload) return 'Loading the encoder (first time only)…'; if (!d.length) return this.vitems.length + ' video' + (this.vitems.length > 1 ? 's' : '') + ' ready. Press Compress to start.'; const o = d.reduce((s, x) => s + x.file.size, 0), n = d.reduce((s, x) => s + x.blob.size, 0); return d.length + ' done · ' + this.vSz(o) + ' → ' + this.vSz(n) + ' · saved ' + Math.max(0, Math.round((1 - n / o) * 100)) + '%'; })(),
      vErr: this.verr, vStart: () => this.vStart(), vStartLbl: this.vrun ? 'Stop' : 'Compress', vStartBg: this.vrun ? '#c93400' : '#0071e3',
      vClear: () => { if (this.vrun) return; this.vitems = []; this.verr = ''; this.setState({ vn: Math.random() }); }, vClearLbl: 'Clear all',
      isPdf: st.tab === 'pdf', goPdf: () => this.nav('pdf'),
      tabPdBg: st.tab === 'pdf' ? '#0071e3' : '#fff', tabPdFg: st.tab === 'pdf' ? '#fff' : '#0071e3',
      xTools: [['img', 'Image to PDF', 'JPG, PNG, WebP'], ['doc', 'Doc to PDF', 'DOCX, TXT'], ['p2d', 'PDF to Doc', 'editable .docx'], ['cmp', 'Compress PDF', 'smaller, same quality']].map(([k, name, desc]) => ({ name, desc, border: st.ptool === k ? '#0071e3' : '#d2d2d7', bg: st.ptool === k ? '#0071e3' : '#fff', fg: st.ptool === k ? '#fff' : '#1d1d1f', href: this.url('pdf', k), pick: () => this.nav('pdf', k) })),
      xFileRef: this.xFileRef, xOpen: () => this.xFileRef.current && this.xFileRef.current.click(),
      xAccept: { img: 'image/*', doc: '.docx,.txt', p2d: '.pdf,application/pdf', cmp: '.pdf,application/pdf' }[st.ptool],
      xAddTitle: { img: 'Choose images', doc: 'Choose a document', p2d: 'Choose a PDF', cmp: 'Choose PDFs' }[st.ptool],
      xAddHint: { img: 'Drop files or click · many at once · reorder after', doc: 'Drop a .docx or .txt file or click', p2d: 'Drop a PDF here or click', cmp: 'Drop PDFs here or click · many at once' }[st.ptool],
      xOnFiles: (e) => { this.pAdd(e.target.files); e.target.value = ''; }, xDrop: (e) => { e.preventDefault(); this.pAdd(e.dataTransfer.files); },
      xImg: st.ptool === 'img', xDoc: st.ptool === 'doc', xP2d: st.ptool === 'p2d', xCmp: st.ptool === 'cmp', xSmart: st.pcm !== 'lossless', xQ: st.pcm === 'smart' || (st.pcm === 'strong' && !st.ptarget), xAuto: !st.ptarget, xStrong: st.pcm === 'strong',
      xTargets: [[0, 'Auto'], [1000, '1 MB'], [500, '500 KB'], [250, '250 KB'], [100, '100 KB']].map(([v, name]) => ({ name, ...AB(st.ptarget === v), pick: () => this.setState({ ptarget: v }) })),
      pgray: st.pgray, togGray: () => this.setState((q) => ({ pgray: !q.pgray })),
      xDpis: [100, 150, 200].map((v) => ({ name: v + ' dpi', ...AB(st.pdpi === v), pick: () => this.setState({ pdpi: v }) })),
      xSizes: [['a4', 'A4'], ['letter', 'Letter'], ['fit', 'Fit image']].map(([k, name]) => ({ name, ...AB(st.pgs === k), pick: () => this.setState({ pgs: k }) })),
      xOrients: [['auto', 'Auto'], ['port', 'Portrait'], ['land', 'Landscape']].map(([k, name]) => ({ name, ...AB(st.por === k), pick: () => this.setState({ por: k }) })),
      xMargins: [0, 5, 10, 20].map((v) => ({ name: v + ' mm', ...AB(st.pmg === v), pick: () => this.setState({ pmg: v }) })),
      xModes: [['lossless', 'Lossless', 'repack only, small saving'], ['smart', 'Smart', 'recompress JPEG photos'], ['strong', 'Strong', 'pages → images, biggest saving']].map(([k, name, desc]) => ({ name, desc, border: st.pcm === k ? '#0071e3' : '#d2d2d7', bg: st.pcm === k ? '#e8f2fe' : '#fff', pick: () => this.setState({ pcm: k }) })),
      pcq: st.pcq, setPcq: (e) => this.setState({ pcq: +e.target.value }),
      xHas: this.pf.length > 0, xNone: this.pf.length === 0,
      xFiles: this.pf.map((it, i) => ({ name: it.file.name, size: this.xSz(it.file.size), mv: st.ptool === 'img' && this.pf.length > 1 ? 'block' : 'none',
        thumbStyle: { width: '44px', height: '44px', borderRadius: '6px', background: it.thumb ? '#ebebf0 url(' + it.thumb + ') center/cover' : '#e8f2fe' },
        up: () => { if (i > 0) { [this.pf[i - 1], this.pf[i]] = [this.pf[i], this.pf[i - 1]]; this.pTick(); } }, down: () => { if (i < this.pf.length - 1) { [this.pf[i + 1], this.pf[i]] = [this.pf[i], this.pf[i + 1]]; this.pTick(); } },
        rm: () => { this.pf = this.pf.filter((x) => x !== it); this.pres = []; if (!this.pf.length) this.pHtml = ''; this.pTick(''); } })),
      xPrevRef: this.pPrevRef, xRun: () => this.pRun(), xMsg: st.pmsg, xRunBg: st.pbusy ? '#9aa3c4' : '#0071e3',
      xRunLbl: st.pbusy ? 'Working…' : { img: 'Create PDF', doc: 'Save as PDF', p2d: 'Convert to Word', cmp: 'Compress PDF' }[st.ptool],
      xRes: this.pres.map((r) => ({ name: r.name, line: r.line, dl: () => this.cSave(r.blob, r.name) })),
      hHasWords: st.hwords.length > 0,
      hChips: (() => { const seen = {}; return st.hwords.filter((x) => !seen[x.w] && (seen[x.w] = 1)).map((x) => ({ hi: this.hpick[x.w] || (this.hcache[x.w] && this.hcache[x.w][0]) || x.hi, border: x.w === st.hact ? '#0071e3' : '#d2d2d7', bg: x.w === st.hact ? '#0071e3' : '#fff', fg: x.w === st.hact ? '#fff' : '#1d1d1f', pick: () => this.setState({ hact: x.w }) })); })(),
      hCands: (() => { const a = st.hact, fb = a ? this.hword(a) : '', c = (this.hcache[a] || [fb]).slice(); if (fb && !c.includes(fb)) c.push(fb); const cur = this.hpick[a] || c[0]; return c.map((x) => ({ x, border: x === cur ? '#0071e3' : '#d2d2d7', bg: x === cur ? '#e8f2fe' : '#fff', pick: () => { this.hpick[a] = x; const o = this.hrefresh(st.hin, a); if (st.hAuto && o) this.hcopy(o); } })); })(),
      hActLbl: st.hact,
      togAuto: () => this.setState((q) => ({ hAuto: !q.hAuto })),
      hCopy: () => { if (!st.hout) return this.notify('Nothing to copy yet. Type some text first.'); this.hcopy(st.hout).then(() => { this.setState({ hcopied: true }); setTimeout(() => this.setState({ hcopied: false }), 1500); }); },
      hCopyLbl: st.hcopied ? 'Copied ✓' : 'Copy Hindi text',
      hClear: () => this.setState({ hin: '', hout: '' }),
      hTxt: () => { if (!st.hout) return this.notify('Nothing to copy yet. Type some text first.'); const a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([st.hout], { type: 'text/plain;charset=utf-8' })); a.download = 'hindi.txt'; a.click(); },
      hGuide: [['aa', 'आ'], ['ee / ii', 'ई'], ['oo / uu', 'ऊ'], ['ai', 'ऐ'], ['au', 'औ'], ['kh', 'ख'], ['chh', 'छ'], ['T / Th', 'ट / ठ'], ['D / Dh', 'ड / ढ'], ['sh', 'श'], ['S', 'ष'], ['ksh', 'क्ष'], ['gy', 'ज्ञ'], ['. (dot)', '।'], ['M', 'ं'], ['H', 'ः'], ['~', 'ँ']].map(([k, v]) => ({ k, v })),
      isA4: st.tab === 'a4', goA4: () => this.nav('a4'),
      tabA4Bg: st.tab === 'a4' ? '#0071e3' : '#fff', tabA4Fg: st.tab === 'a4' ? '#fff' : '#0071e3',
      afileRef: this.afileRef, aprevRef: this.aprevRef,
      onAFile: (e) => this.loadA(e.target.files[0]),
      aUpload: () => { this.setState({ ak: 'upload' }); this.afileRef.current && this.afileRef.current.click(); },
      aCrop: () => this.setState({ ak: 'crop' }),
      aUb: st.ak === 'upload' ? '#0071e3' : '#d2d2d7', aUbg: st.ak === 'upload' ? '#e8f2fe' : '#fff',
      aCb: st.ak === 'crop' ? '#0071e3' : '#d2d2d7', aCbg: st.ak === 'crop' ? '#e8f2fe' : '#fff',
      aUname: st.aname || 'JPG, PNG, WebP', aCnote: this.img ? 'From the Resize & crop tab' : 'Upload in Resize & crop first',
      aModes: [['fit', 'Fit to page', 'whole image, no cropping'], ['fill', 'Fill page', 'covers page, edges trimmed'], ['custom', 'Custom width', 'set size in mm']].map(([k, name, desc]) => ({ name, desc, border: st.amode === k ? '#0071e3' : '#d2d2d7', bg: st.amode === k ? '#e8f2fe' : '#fff', pick: () => this.setState({ amode: k }) })),
      aCustom: st.amode === 'custom', aw: st.aw, setAw: (e) => this.setState({ aw: Math.max(10, Math.min(297, +e.target.value || 100)) }),
      aOrients: [['auto', 'Auto'], ['port', 'Portrait'], ['land', 'Landscape']].map(([k, name]) => ({ name, ...AB(st.aor === k), pick: () => this.setState({ aor: k }) })),
      aMargins: [0, 5, 10, 15].map((m) => ({ name: m + ' mm', ...AB(st.amg === m), pick: () => this.setState({ amg: m }) })),
      aSingle: !isId && !isH, aId: isId, aHalf: isH,
      viewHalf: () => this.setState({ aview: 'half' }), vhb: isH ? '#0071e3' : '#d2d2d7', vhbg: isH ? '#0071e3' : '#fff', vhfg: isH ? '#fff' : '#1d1d1f',
      hRef0: this.hRef0, hRef1: this.hRef1, hFile0: (e) => this.loadHalf(e.target.files[0], 0), hFile1: (e) => this.loadHalf(e.target.files[0], 1),
      hUp0: () => this.hRef0.current && this.hRef0.current.click(), hUp1: () => this.hRef1.current && this.hRef1.current.click(),
      hn0: st.hname[0] || 'Choose file', hn1: st.hname[1] || 'Choose file',
      hb0: this.himg[0] ? '#0071e3' : '#d2d2d7', hbg0: this.himg[0] ? '#e8f2fe' : '#fff', hb1: this.himg[1] ? '#0071e3' : '#d2d2d7', hbg1: this.himg[1] ? '#e8f2fe' : '#fff',
      hSame: () => { if (!this.himg[0]) return; this.himg[1] = this.himg[0]; this.setState((q) => ({ hname: [q.hname[0], q.hname[0]], hs: [q.hs[0], { ...q.hs[0] }] })); },
      hSlots: ['Top image', 'Bottom image'].map((name, i) => ({ name, ...AB(st.hsel === i), pick: () => this.setState({ hsel: i }) })),
      hModes: [['fit', 'Fit whole image'], ['fill', 'Fill half']].map(([k, name]) => ({ name, ...AB(hs.mode === k), pick: () => this.updH({ mode: k }) })),
      hz: hs.zoom, hzPct: Math.round(hs.zoom * 100) + '%', setHz: (e) => this.updH({ zoom: +e.target.value }),
      hbri: hs.bri, hcon: hs.con, setHbri: (e) => this.updH({ bri: +e.target.value }), setHcon: (e) => this.updH({ con: +e.target.value }),
      hRotL: () => this.updH({ rot: (hs.rot + 270) % 360 }), hRotR: () => this.updH({ rot: (hs.rot + 90) % 360 }),
      hReset: () => this.updH({ zoom: 1, ox: 0, oy: 0, rot: 0, bri: 100, con: 100, mode: 'fit' }),
      hMargins: [0, 5, 10, 15].map((v) => ({ name: v + ' mm', ...AB(st.hmg === v), pick: () => this.setState({ hmg: v }) })),
      hScans: SCANS.map(([k, name, desc]) => ({ name, desc, border: st.hscan === k ? '#0071e3' : '#d2d2d7', bg: st.hscan === k ? '#e8f2fe' : '#fff', pick: () => this.setState({ hscan: k, hshow: 'scan' }) })),
      hScanOn: isH && st.hscan !== 'off', showScan: () => this.setState({ hshow: 'scan' }), showOrig: () => this.setState({ hshow: 'orig' }),
      ssbg: st.hshow === 'scan' ? '#0071e3' : '#fff', ssfg: st.hshow === 'scan' ? '#fff' : '#0071e3', sobg: st.hshow === 'orig' ? '#0071e3' : '#fff', sofg: st.hshow === 'orig' ? '#fff' : '#0071e3',
      aTouch: isH ? 'none' : 'auto',
      aDown: (e) => { if (!isH) return; const r = e.currentTarget.getBoundingClientRect(), i = e.clientY - r.top < r.height / 2 ? 0 : 1; e.currentTarget.setPointerCapture(e.pointerId); this.hdrag = { x: e.clientX, y: e.clientY, i, mm: 210 / r.width }; this.setState({ hsel: i }); },
      aMove: (e) => { const d = this.hdrag; if (!d || !this.himg[d.i]) return; const dx = (e.clientX - d.x) * d.mm, dy = (e.clientY - d.y) * d.mm; d.x = e.clientX; d.y = e.clientY; this.setState((q) => { const hs = q.hs.slice(); hs[d.i] = { ...hs[d.i], ox: hs[d.i].ox + dx, oy: hs[d.i].oy + dy }; return { hs }; }); },
      aUp: () => { this.hdrag = null; },
      viewSingle: () => this.setState({ aview: 'single' }), viewId: () => this.setState({ aview: 'id' }),
      vsb: isId ? '#d2d2d7' : '#0071e3', vsbg: isId ? '#fff' : '#0071e3', vsfg: isId ? '#1d1d1f' : '#fff',
      vib: isId ? '#0071e3' : '#d2d2d7', vibg: isId ? '#0071e3' : '#fff', vifg: isId ? '#fff' : '#1d1d1f',
      pickFront: () => this.ffileRef.current && this.ffileRef.current.click(), pickBack: () => this.bfileRef.current && this.bfileRef.current.click(),
      onFFile: (e) => this.loadSide(e.target.files[0], 'f'), onBFile: (e) => this.loadSide(e.target.files[0], 'b'),
      ffileRef: this.ffileRef, bfileRef: this.bfileRef,
      fname: st.fname || 'Choose file', bname: st.bname || 'Choose file',
      fb: this.fimg ? '#0071e3' : '#d2d2d7', fbg: this.fimg ? '#e8f2fe' : '#fff', bb: this.bimg ? '#0071e3' : '#d2d2d7', bbg: this.bimg ? '#e8f2fe' : '#fff',
      idw: st.idw, idh: st.idh, idgap: st.idgap, setIdw: dim('idw'), setIdh: dim('idh'), setIdgap: dim('idgap'),
      idGuides: st.idGuides, togIdGuides: () => this.setState((q) => ({ idGuides: !q.idGuides })),
      aInfo: isH ? 'A4 portrait · two halves of ' + (210 - 2 * st.hmg) + '×' + (148.5 - 2 * st.hmg) + ' mm · no border · scan: ' + SCANS.find((x) => x[0] === st.hscan)[1].toLowerCase() + ' · 300 dpi' : isId ? 'A4 portrait · front and back at ' + st.idw + '×' + st.idh + ' mm each · 300 dpi' : hasSrc ? 'A4 ' + (A.land ? 'landscape' : 'portrait') + ' · image prints at about ' + A.mm[0] + '×' + A.mm[1] + ' mm · 300 dpi' : 'Choose an image to see the preview.',
      aPrint: () => { if (!this.hasA()) return this.notify('Add an image first.'); const r = this.renderA4(300); this.printCv(r.cv, r.W, r.H); },
      aDl: () => { if (!this.hasA()) return this.notify('Add an image first.'); const r = this.renderA4(300); r.cv.toBlob((b) => { const a = document.createElement('a'); a.href = URL.createObjectURL(b); a.download = 'a4-print.jpg'; a.click(); }, 'image/jpeg', 0.95); },
      lang: st.lang, langOpts: [{ value: 'en', name: 'English' }, { value: 'hi', name: 'हिन्दी' }], setLang: (e) => { const k = e.target.value; try { localStorage.setItem('helper-lang', k); } catch (x) {} this.setState({ lang: k }); },
      themeLbl: st.theme === 'dark' ? (st.lang === 'hi' ? 'लाइट' : 'Light') : (st.lang === 'hi' ? 'डार्क' : 'Dark'), themeIcon: st.theme === 'dark' ? 'M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z' : 'M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z', togTheme: () => { const k = st.theme === 'dark' ? 'light' : 'dark'; try { localStorage.setItem('helper-theme', k); } catch (x) {} document.documentElement.setAttribute('data-theme', k); this.setState({ theme: k }); },
      langs: [['en', 'English'], ['hi', 'हिन्दी']].map(([k, name]) => ({ name, bg: st.lang === k ? '#1d1d1f' : '#fff', fg: st.lang === k ? '#fff' : '#1d1d1f', pick: () => { try { localStorage.setItem('helper-lang', k); } catch (e) {} this.setState({ lang: k }); } })),
      isHome: st.tab === 'home', notHome: st.tab !== 'home', goHome: () => this.nav('home'),
      wt1: st.wtab === 1, wt2: st.wtab === 2, wt3: st.wtab === 3,
      wTabs: [['Position', 1], ['Light & colour', 2], ['Background', 3]].map(([label, n]) => ({ label, bg: st.wtab === n ? '#fff' : 'transparent', fg: st.wtab === n ? '#0071e3' : '#6e6e73', sh: st.wtab === n ? '0 1px 3px rgba(0,0,0,.15)' : 'none', pick: () => this.setState({ wtab: n }) })),
      isPPW: st.tab === 'ppw',
      isPpSingle: st.ppMode !== 'multi',
      isPpMulti: st.ppMode === 'multi',
      setPpSingle: () => this.setState({ ppMode: 'single' }),
      setPpMulti: () => this.setState({ ppMode: 'multi' }),
      ppSingleBg: st.ppMode !== 'multi' ? '#1d1d1f' : 'transparent',
      ppSingleFg: st.ppMode !== 'multi' ? '#ffffff' : '#1d1d1f',
      ppSingleSh: st.ppMode !== 'multi' ? '0 2px 8px rgba(0,0,0,.2)' : 'none',
      ppMultiBg: st.ppMode === 'multi' ? '#1d1d1f' : 'transparent',
      ppMultiFg: st.ppMode === 'multi' ? '#ffffff' : '#1d1d1f',
      ppMultiSh: st.ppMode === 'multi' ? '0 2px 8px rgba(0,0,0,.2)' : 'none',
      mpPeopleCount: st.mpCount,
      mpPerPersonCount: st.mpCount === 2 ? 16 : 8,
      mpCutLines: st.mpCutLines,
      togMpCutLines: () => this.setState((q) => ({ mpCutLines: !q.mpCutLines })),
      mpDivLines: st.mpDivLines,
      togMpDivLines: () => this.setState((q) => ({ mpDivLines: !q.mpDivLines })),
      mpGap: st.mpGap !== undefined ? st.mpGap : 1.2,
      mpGapTxt: (st.mpGap !== undefined ? st.mpGap : 1.2) === 0 ? '0 mm' : (st.mpGap !== undefined ? st.mpGap : 1.2).toFixed(1) + ' mm',
      incMpGap: () => this.setState((q) => ({ mpGap: Math.min(2.4, Math.round(((q.mpGap !== undefined ? q.mpGap : 1.2) + 0.2) * 10) / 10) })),
      decMpGap: () => this.setState((q) => ({ mpGap: Math.max(0, Math.round(((q.mpGap !== undefined ? q.mpGap : 1.2) - 0.2) * 10) / 10) })),
      setMpGap: (e) => this.setState({ mpGap: Math.max(0, Math.min(2.4, +e.target.value || 0)) }),
      mpCountTabs: [
        { n: 4, label: '4 People (8-8-8-8 Photos)', icon: '👥👥' },
        { n: 2, label: '2 People (16-16 Photos)', icon: '👥' }
      ].map((t) => ({ ...t, border: st.mpCount === t.n ? '#1d1d1f' : '#d2d2d7', bg: st.mpCount === t.n ? '#1d1d1f' : '#fff', fg: st.mpCount === t.n ? '#fff' : '#1d1d1f', pick: () => this.setState({ mpCount: t.n }) })),
      mpArrangements: st.mpCount === 4 ? [
        { id: 'quad', label: 'Quad Blocks (2×2 Quarters)' },
        { id: 'row', label: 'Full Rows (4 Strips)' }
      ].map((a) => ({ ...a, border: st.mpLayout4 === a.id ? '#1d1d1f' : '#d2d2d7', bg: st.mpLayout4 === a.id ? '#1d1d1f' : '#fff', fg: st.mpLayout4 === a.id ? '#fff' : '#1d1d1f', pick: () => this.setState({ mpLayout4: a.id }) })) : [
        { id: 'topbot', label: 'Top / Bottom Halves' },
        { id: 'col', label: 'Left / Right Halves' }
      ].map((a) => ({ ...a, border: st.mpLayout2 === a.id ? '#1d1d1f' : '#d2d2d7', bg: st.mpLayout2 === a.id ? '#1d1d1f' : '#fff', fg: st.mpLayout2 === a.id ? '#fff' : '#1d1d1f', pick: () => this.setState({ mpLayout2: a.id }) })),
      mpCards: [0, 1, ...(st.mpCount === 4 ? [2, 3] : [])].map((i) => {
        const p = st.mpPeople[i] || {};
        const hasImg = !!this.mpImgs[i];
        const quota = st.mpCount === 2 ? 16 : 8;
        return {
          idx: i,
          num: i + 1,
          title: 'Person ' + (i + 1) + (p.name ? ' · ' + p.name.toUpperCase() : ''),
          quotaText: quota + ' Photos on A4 sheet',
          cardBorder: hasImg ? '#1d1d1f' : '#e5e5ea',
          hasImg,
          noImg: !hasImg,
          fileName: p.fn || 'photo_' + (i + 1) + '.jpg',
          cropDetails: (p.z > 1 ? 'Zoom ' + Math.round(p.z * 100) + '%' : 'Standard fit') + ((p.rot || 0) ? ' · ' + p.rot + '°' : ''),
          thumbStyle: {
            width: '46px',
            height: '58px',
            borderRadius: '6px',
            border: '1px solid #d2d2d7',
            backgroundColor: (p.bg && p.bg !== 'none') ? p.bg : '#ffffff',
            backgroundImage: hasImg ? 'url(' + (this.mpImgs[i] ? this.mpImgs[i].src : '') + ')' : 'none',
            backgroundSize: 'cover',
            backgroundPosition: 'center',
            flexShrink: 0
          },
          openFile: () => this.mpFRefs[i].current && this.mpFRefs[i].current.click(),
          fileRef: this.mpFRefs[i],
          onFile: (e) => { if (e.target.files && e.target.files[0]) { this.mpLoad(i, e.target.files[0]); e.target.value = ''; } },
          onDrop: (e) => { e.preventDefault(); if (e.dataTransfer.files && e.dataTransfer.files[0]) this.mpLoad(i, e.dataTransfer.files[0]); },
          name: p.name || '',
          setName: (e) => this.mpUpd(i, { name: e.target.value }),
          dob: p.dob || '',
          setDob: (e) => this.mpUpd(i, { dob: e.target.value }),
          adjust: () => this.setState({ mpEditIdx: i }),
          remove: () => this.mpRemove(i),
          dlSingle: () => this.mpDlSingle(i)
        };
      }),
      mpDragOver: (e) => e.preventDefault(),
      mpSheetRef: this.mpSheetRef,
      mpSheetSummary: st.mpCount === 4 ? 'A4 Landscape · 4 Persons (8 Photos Each = 32 Total) · 35×45mm at 300 DPI' : 'A4 Landscape · 2 Persons (16 Photos Each = 32 Total) · 35×45mm at 300 DPI',
      mpPrint: () => this.mpPrint(),
      mpPdf: () => this.mpPdf(),
      mpDlJpg: () => this.mpDlJpg(),
      mpShowAdjust: st.mpEditIdx !== null,
      mpAdjPersonNum: st.mpEditIdx !== null ? st.mpEditIdx + 1 : 1,
      mpAdjRef: this.mpAdjRef,
      mpAdjDispW: 240,
      mpAdjDispH: 308,
      mpCloseAdjust: () => this.setState({ mpEditIdx: null }),
      mpAdjZoom: st.mpEditIdx !== null ? (st.mpPeople[st.mpEditIdx].z || 1) : 1,
      mpAdjZoomPct: st.mpEditIdx !== null ? Math.round((st.mpPeople[st.mpEditIdx].z || 1) * 100) + '%' : '100%',
      setMpAdjZoom: (e) => this.mpUpd(st.mpEditIdx, { z: +e.target.value }),
      mpAdjRotL: () => { const idx = st.mpEditIdx; if (idx !== null) this.mpUpd(idx, { rot: ((st.mpPeople[idx].rot || 0) + 270) % 360 }); },
      mpAdjRotR: () => { const idx = st.mpEditIdx; if (idx !== null) this.mpUpd(idx, { rot: ((st.mpPeople[idx].rot || 0) + 90) % 360 }); },
      mpAdjFlip: () => { const idx = st.mpEditIdx; if (idx !== null) this.mpUpd(idx, { flip: !st.mpPeople[idx].flip }); },
      mpAdjBri: st.mpEditIdx !== null ? (st.mpPeople[st.mpEditIdx].bri || 100) : 100,
      setMpAdjBri: (e) => this.mpUpd(st.mpEditIdx, { bri: +e.target.value }),
      mpAdjCon: st.mpEditIdx !== null ? (st.mpPeople[st.mpEditIdx].con || 100) : 100,
      setMpAdjCon: (e) => this.mpUpd(st.mpEditIdx, { con: +e.target.value }),
      mpAdjReset: () => { const idx = st.mpEditIdx; if (idx !== null) this.mpUpd(idx, { z: 1, x: 0, y: 0, rot: 0, flip: false, bri: 100, con: 100, bg: '#ffffff' }); },
      mpBgOpts: [
        { name: 'White', color: '#ffffff' },
        { name: 'Light Blue', color: '#cfe2ff' },
        { name: 'Grey', color: '#e9ecef' },
        { name: 'Original', color: 'none' }
      ].map((b) => {
        const cur = st.mpEditIdx !== null ? (st.mpPeople[st.mpEditIdx].bg || '#ffffff') : '#ffffff';
        const active = cur === b.color;
        return {
          name: b.name,
          bd: active ? '#1d1d1f' : '#d2d2d7',
          bg: b.color === 'none' ? '#f2f2f7' : b.color,
          fg: active ? '#1d1d1f' : '#334155',
          pick: () => this.mpUpd(st.mpEditIdx, { bg: b.color })
        };
      }),
      mpAdjDown: (e) => this.mpAdjDown(e),
      mpAdjMove: (e) => this.mpAdjMove(e),
      mpAdjUp: () => this.mpAdjUp(),
      mpAdjWheel: (e) => this.mpAdjWheel(e),
      wDlOne: () => { const cv = this.ppCompose(); this.ppTxtFile(cv, 'single-photo.jpg'); },
      w1: st.ppstep === 1, w2: st.ppstep === 2, w3: st.ppstep === 3, w4: st.ppstep === 4, w5: st.ppstep === 5,
      wSteps: [['Photo', 1], ['Crop & edit', 2], ['Name & DOB', 3], ['Confirm', 4], ['Sheet', 5]].map(([label, n]) => { const cur = st.ppstep === n, done = st.ppstep > n; return { label, mark: done ? '✓' : String(n), border: cur ? '#0071e3' : done ? '#12805c' : '#e5e5ea', bg: cur ? '#0071e3' : '#fff', fg: cur ? '#fff' : '#1d1d1f', dot: cur ? 'rgba(255,255,255,.25)' : done ? '#12805c' : '#e8f2fe', dotfg: cur || done ? '#fff' : '#0071e3', pick: () => { if (n < st.ppstep) this.ppGo(n); } }; }),
      wOpen: () => this.wFileRef.current && this.wFileRef.current.click(), wFileRef: this.wFileRef, wOnFile: (e) => { this.ppLoad(e.target.files[0]); e.target.value = ''; }, wDrop: (e) => { e.preventDefault(); this.ppLoad(e.dataTransfer.files[0]); },
      wHasImg: !!this.ppImg, wFn: st.ppfn, wNext: () => this.ppNext(), wBack: () => this.ppGo(Math.max(1, st.ppstep - 1)),
      wSizes: this.PPS.map((p, i) => ({ name: p.n, desc: p.d, border: st.ppsz === i ? '#0071e3' : '#d2d2d7', bg: st.ppsz === i ? '#e8f2fe' : '#fff', pick: () => this.setState(p.custom ? { ppsz: i } : { ppsz: i, ppw: p.w, pph: p.h, ppz: 1, ppx: 0, ppy: 0 }) })),
      wCustom: st.ppsz === 3, wW: st.ppw, wH: st.pph,
      setWW: (e) => { const v = +e.target.value; if (!(v >= 100 && v <= 2000)) this.notify('Width and height must be between 100 and 2000 px.'); this.setState({ ppw: Math.max(100, Math.min(2000, v || 413)), ppsz: 3 }); },
      setWH: (e) => { const v = +e.target.value; if (!(v >= 100 && v <= 2000)) this.notify('Width and height must be between 100 and 2000 px.'); this.setState({ pph: Math.max(100, Math.min(2000, v || 531)), ppsz: 3 }); },
      wMm: st.ppw + ' × ' + st.pph + ' px · ' + (st.ppw / 300 * 25.4).toFixed(1) + ' × ' + (st.pph / 300 * 25.4).toFixed(1) + ' mm at 300 dpi',
      wZ: st.ppz, setWZ: (e) => this.setState({ ppz: +e.target.value }), wZoomIn: () => this.setState((q) => ({ ppz: Math.min(4, q.ppz + 0.1) })), wZoomOut: () => this.setState((q) => ({ ppz: Math.max(1, q.ppz - 0.1) })),
      wRotL: () => this.setState((q) => ({ pprot: (q.pprot + 270) % 360 })), wRotR: () => this.setState((q) => ({ pprot: (q.pprot + 90) % 360 })), wFlip: () => this.setState((q) => ({ ppflip: !q.ppflip })),
      wReset: () => this.setState({ ppz: 1, ppx: 0, ppy: 0, pprot: 0, ppang: 0, ppflip: false, ppbri: 100, ppcon: 100, ppsat: 100 }),
      wAng: st.ppang, wAngTxt: st.ppang + '°', setWAng: (e) => this.setState({ ppang: +e.target.value }), wBri: st.ppbri, setWBri: (e) => this.setState({ ppbri: +e.target.value }), wCon: st.ppcon, setWCon: (e) => this.setState({ ppcon: +e.target.value }), wSat: st.ppsat, setWSat: (e) => this.setState({ ppsat: +e.target.value }),
      wBg: st.ppbg, setWBg: (e) => this.setState({ ppbg: e.target.value }), wBc: st.ppbc, setWBc: (e) => this.setState({ ppbc: e.target.value }),
      wBorders: [[0, 'None'], [3, 'Thin'], [6, 'Medium'], [10, 'Thick']].map(([v, name]) => ({ name, ...AB(st.ppbd === v), pick: () => this.setState({ ppbd: v }) })),
      wCropRef: this.wCropRef, wDispW: this.ppDisp().w, wDispH: this.ppDisp().h,
      wDown: (e) => { if (!this.ppImg) return; e.currentTarget.setPointerCapture(e.pointerId); this.ppPtrs[e.pointerId] = { x: e.clientX, y: e.clientY }; const ks = Object.keys(this.ppPtrs); if (ks.length === 2) { const [p, q] = ks.map((k) => this.ppPtrs[k]); this.ppPinch = { d: Math.hypot(p.x - q.x, p.y - q.y) || 1, z: this.state.ppz }; this.ppDrag = null; } else this.ppDrag = { x: e.clientX, y: e.clientY }; },
      wMove: (e) => { if (this.ppPtrs[e.pointerId]) this.ppPtrs[e.pointerId] = { x: e.clientX, y: e.clientY }; const ks = Object.keys(this.ppPtrs); if (this.ppPinch && ks.length === 2) { const [p, q] = ks.map((k) => this.ppPtrs[k]); this.setState({ ppz: Math.max(1, Math.min(4, this.ppPinch.z * Math.hypot(p.x - q.x, p.y - q.y) / this.ppPinch.d)) }); return; } if (!this.ppDrag) return; const k = this.ppDisp().s, dx = (e.clientX - this.ppDrag.x) / k, dy = (e.clientY - this.ppDrag.y) / k; this.ppDrag = { x: e.clientX, y: e.clientY }; this.setState((q) => ({ ppx: q.ppx + dx, ppy: q.ppy + dy })); },
      wUp: (e) => { delete this.ppPtrs[e.pointerId]; if (Object.keys(this.ppPtrs).length < 2) this.ppPinch = null; this.ppDrag = null; },
      wWheel: (e) => { if (!this.ppImg) return; this.setState((q) => ({ ppz: Math.max(1, Math.min(4, q.ppz * (e.deltaY < 0 ? 1.06 : 0.94))) })); },
      wName: st.ppname, setWName: (e) => this.setState({ ppname: e.target.value }), wDob: st.ppdob, setWDob: (e) => this.setState({ ppdob: e.target.value }),
      wFinRef: this.wFinRef, wSkip: () => this.setState({ ppname: '', ppdob: '', ppok: false, ppstep: 4 }),
      wSummary: [{ k: 'Photo size', v: st.ppw + '×' + st.pph + ' px (' + (st.ppw / 300 * 25.4).toFixed(0) + '×' + (st.pph / 300 * 25.4).toFixed(0) + ' mm)' }, { k: 'Name', v: st.ppname.trim() || '—' }, { k: 'Date of birth', v: this.ppDobTxt() || '—' }, { k: 'Border', v: st.ppbd ? st.ppbd + ' px' : 'None' }, { k: 'Brightness / contrast / colour', v: st.ppbri + '% / ' + st.ppcon + '% / ' + st.ppsat + '%' }],
      wOk: st.ppok, togWOk: () => this.setState((q) => ({ ppok: !q.ppok })), wOkBorder: st.ppok ? '#12805c' : '#d2d2d7', wEdit: () => this.ppGo(2),
      wConfirm: () => { if (!this.state.ppok) return this.notify('Please tick the box to confirm.'); this.ppGo(5); },
      ...(() => {
        if (st.ppstep !== 5) return {};
        const P = this.ppCompose(), L = this.ppLayout(P);
        return {
          wCounts: [[8, 'top-left corner'], [16, 'top half'], [32, 'full page']].map(([n, sub]) => { const on = st.ppcount === n; return { label: String(n), sub, bd: on ? '#0071e3' : '#d2d2d7', bg: on ? '#0071e3' : '#fff', fg: on ? '#fff' : '#1d1d1f', pick: () => this.setState({ ppcount: n, ppmode: 'half', pporient: 'landscape', ppox: 0, ppoy: 0 }) }; }),
          wN: st.ppcount, setWN: (e) => this.setState({ ppcount: Math.max(1, Math.min(200, Math.round(+e.target.value) || 1)), ppox: 0, ppoy: 0 }),
          wSheetInfo: L.n + ' photos · ' + L.c + ' × ' + L.r + ' · A4 ' + (L.landscape ? 'landscape' : 'portrait') + (st.ppsheet === 'half' ? ' (half)' : '') + ' · each ' + L.cw.toFixed(1) + ' × ' + L.ch.toFixed(1) + ' mm' + (L.sc < 0.999 ? ' (' + Math.round(L.sc * 100) + '% of full size)' : '') + ' · gap ' + L.g + ' mm · ' + Math.round(L.utilizationPercentage) + '% of page used',
          wPaper: [['Full A4', 'full'], ['Half A4', 'half']].map(([label, v]) => ({ label, bg: st.ppsheet === v ? '#fff' : 'transparent', fg: st.ppsheet === v ? '#0071e3' : '#6e6e73', sh: st.ppsheet === v ? '0 1px 3px rgba(0,0,0,.15)' : 'none', pick: () => this.setState({ ppsheet: v }) })),
          wAlign: [['Centre', 'centre'], ['Top-left', 'tl']].map(([label, v]) => ({ label, bg: st.ppalign === v ? '#fff' : 'transparent', fg: st.ppalign === v ? '#0071e3' : '#6e6e73', sh: st.ppalign === v ? '0 1px 3px rgba(0,0,0,.15)' : 'none', pick: () => this.setState({ ppalign: v }) })),
          wOrient: [['Auto', 'auto'], ['Portrait', 'portrait'], ['Landscape', 'landscape']].map(([label, v]) => ({ label, bg: st.pporient === v ? '#fff' : 'transparent', fg: st.pporient === v ? '#0071e3' : '#6e6e73', sh: st.pporient === v ? '0 1px 3px rgba(0,0,0,.15)' : 'none', pick: () => this.setState({ pporient: v }) })),
          ...(() => {
            const pw0 = P.width / 300 * 25.4, ph0 = P.height / 300 * 25.4, ori = st.pporient, half = st.ppsheet === 'half', o = { pageHeight: half ? 148.5 : 0, orient: ori };
            const mxN = (opt) => { let best = 0; for (let n = 1; n <= 120; n++) { const E = this.calculateA4Layout(pw0, ph0, n, { ...o, ...opt }); if (E.scale >= 0.999 && E.empty === 0) best = n; } return best; };
            const tight = (() => { let b = 0; for (const land of ori === 'portrait' ? [false] : ori === 'landscape' ? [true] : [false, true]) { const W = land ? (half ? 148.5 : 297) : 210, H = land ? 210 : (half ? 148.5 : 297); b = Math.max(b, Math.floor(W / pw0 + 1e-6) * Math.floor(H / ph0 + 1e-6)); } return b; })();
            const safe = mxN({ gap: 2, margin: 3, border: 0.3 });
            return { wMaxTxt: 'Most photos at full size: ' + tight + ' with no gap or margin, or ' + safe + ' with cutting gaps and border.', wMaxTight: 'Max · ' + tight, wMaxSafe: 'Max with gaps · ' + safe, setMaxTight: () => this.setState({ ppcount: tight, ppgap: 0, ppmar: 0, ppcut: false, ppox: 0, ppoy: 0 }), setMaxSafe: () => this.setState({ ppcount: safe, ppgap: 2, ppmar: 3, ppcut: true, ppox: 0, ppoy: 0 }) };
          })(),
          wReady: [8, 16, 32].map((n) => {
            const ov = { ppcount: n, ppmode: 'half', pporient: 'landscape', ppsheet: 'full', ppgap: 1.4, ppmar: 3, ppcut: true, ppenl: false, ppalign: 'tl', wguide: false, ppox: 0, ppoy: 0 }, R = this.ppLayout(P, ov);
            return { title: n + ' photos', sub: (n <= 8 ? 'Top-left of A4 landscape' : n <= 16 ? 'Top half of A4 landscape' : 'Full A4 landscape') + ' · ' + R.c + ' × ' + R.r + ' · ' + R.cw.toFixed(0) + '×' + R.ch.toFixed(0) + ' mm' + (R.sc < 0.999 ? ' (' + Math.round(R.sc * 100) + '%)' : ''),
              print: () => { const r = this.ppSheet(300, ov); this.printCv(r.cv, r.L.pw, r.L.ph); },
              pdf: () => { const r = this.ppSheet(300, ov); this.ppPdf(r.cv, r.L.pw, r.L.ph).then((bl) => this.cSave(bl, 'passport-' + n + '-photos-A4.pdf')); },
              jpg: () => this.ppTxtFile(this.ppSheet(300, ov).cv, 'passport-' + n + '-photos-A4.jpg') };
          }),
          wHalf: st.ppmode === 'half', togWHalf: () => this.setState((q) => ({ ppmode: q.ppmode === 'half' ? 'std' : 'half', ppcount: Math.min(q.ppcount, 32) })),
          wGap: st.ppgap, setWGap: (e) => this.setState({ ppgap: Math.max(0, Math.min(6, Math.round((+e.target.value || 0) * 10) / 10)) }), wGapTxt: st.ppgap + ' mm',
          wGuideOn: st.wguide, togGuide: () => this.setState((q) => ({ wguide: !q.wguide })),
          wCut: st.ppcut, togWCut: () => this.setState((q) => ({ ppcut: !q.ppcut })), wEnl: st.ppenl, togWEnl: () => this.setState((q) => ({ ppenl: !q.ppenl })),
          wPrint: () => { const r = this.ppSheet(300); this.printCv(r.cv, r.L.pw, r.L.ph); }, wDl: () => this.ppTxtFile(this.ppSheet(300).cv, 'passport-sheet-' + L.n + '.jpg'),
          wPdf: () => { const r = this.ppSheet(300); this.ppPdf(r.cv, r.L.pw, r.L.ph).then((bl) => this.cSave(bl, 'passport-sheet-' + L.n + '.pdf')); },
        };
      })(),
      wSheetRef: this.wSheetRef,
      wRestart: () => { this.ppImg = null; this.setState({ ppstep: 1, ppname: '', ppdob: '', ppok: false, ppfn: '', ppz: 1, ppx: 0, ppy: 0, pprot: 0, ppang: 0, ppflip: false, ppbri: 100, ppcon: 100, ppsat: 100 }); },
      xTypeToggle: !st.sigOnly, cropHead: st.sigOnly ? '1 · Signature size' : '1 · WHAT DO YOU NEED?',
      toastOn: !!st.toast, toastMsg: st.toast ? st.toast.msg : '', toastBg: st.toast && st.toast.kind === 'ok' ? '#12805c' : '#b3261e', toastIcon: st.toast && st.toast.kind === 'ok' ? '✓' : '!', toastHide: () => this.setState({ toast: null }),
      navTabs: [['home', 'Home'], ['crop', 'Resize'], ['cps', 'Photo + Sign'], ['print', 'Photo sheet'], ['a4', 'A4 print'], ['hindi', 'Hindi typing'], ['comp', 'Image compress'], ['vid', 'Video compress'], ['pdf', 'PDF tools']].map(([k, name]) => ({ name, act: st.tab === k ? '1' : '0', d: {"ppw":"M4 4h16v16H4zM12 11a2.5 2.5 0 100-5 2.5 2.5 0 000 5zM7 18c.8-2.5 2.8-4 5-4s4.2 1.5 5 4","home":"M3 11l9-8 9 8M5 10v10h14V10M10 20v-6h4v6","crop":"M4 20h16M5 16l9-9 3 3-9 9H5z","print":"M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z","a4":"M6 9V3h12v6M6 18H4v-8h16v8h-2M7 14h10v7H7z","hindi":"M3 6h18v12H3zM7 10h.01M11 10h.01M15 10h.01M7 14h10","comp":"M4 4h16v16H4zM4 16l5-5 4 4 3-3 4 4M15 8h.01","vid":"M3 6h12v12H3zM15 10l6-3v10l-6-3","pdf":"M6 2h9l5 5v15H6zM14 2v6h6M9 14h6M9 18h6"}[{ home: 'home', crop: 'crop', cps: 'ppw', print: 'print', a4: 'a4', hindi: 'hindi', comp: 'comp', vid: 'vid', pdf: 'pdf' }[k]], border: st.tab === k ? '#0071e3' : '#e5e5ea', bg: st.tab === k ? '#0071e3' : '#fff', fg: st.tab === k ? '#fff' : '#1d1d1f', pick: () => this.nav(k) })),
      homeCards: [['cps', 'IMAGES', 'Photo + signature', 'Type the exact size and KB, choose images, get both files ready.'], ['ppw', 'IMAGES', 'Passport photo', 'Step by step: crop, add name and date of birth, then print 8, 16 or 32 photos on A4.'], ['a4', 'PRINT', 'A4 print', 'One image, ID card front and back, or two images on one page with scan clean-up.'], ['hindi', 'LANGUAGE', 'Hindi typing', 'Type in English letters, get Hindi. Fix words, pick a font, copy anywhere.'], ['comp', 'IMAGES', 'Image compress', 'Make JPG, PNG and WebP files much smaller without visible loss.'], ['vid', 'VIDEO', 'Video compress', 'Shrink videos to H.264 MP4 and keep them sharp.'], ['pdf', 'DOCUMENTS', 'PDF tools', 'Image to PDF, Doc to PDF, PDF to Doc, and PDF compression.'], ['pdfm', 'DOCUMENTS', 'PDF manager', 'Merge, split, rotate, delete pages and resize PDFs.']].map(([k, tag, name, desc], i) => ({ d: {"ppw":"M4 4h16v16H4zM12 11a2.5 2.5 0 100-5 2.5 2.5 0 000 5zM7 18c.8-2.5 2.8-4 5-4s4.2 1.5 5 4","home":"M3 11l9-8 9 8M5 10v10h14V10M10 20v-6h4v6","crop":"M4 20h16M5 16l9-9 3 3-9 9H5z","print":"M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z","a4":"M6 9V3h12v6M6 18H4v-8h16v8h-2M7 14h10v7H7z","hindi":"M3 6h18v12H3zM7 10h.01M11 10h.01M15 10h.01M7 14h10","comp":"M4 4h16v16H4zM4 16l5-5 4 4 3-3 4 4M15 8h.01","vid":"M3 6h12v12H3zM15 10l6-3v10l-6-3","pdf":"M6 2h9l5 5v15H6zM14 2v6h6M9 14h6M9 18h6","pdfm":"M4 4h7v7H4zM13 13h7v7h-7zM11 7.5h4v4M13 16.5H9v-4"}[k === 'cps' ? 'ppw' : k], wrap: { animation: 'fadeUp .6s cubic-bezier(.2,.7,.2,1) both', animationDelay: (300 + i * 70) + 'ms' }, tag, name, desc, href: this.url(k), pick: () => this.nav(k) })),
      xTitle: (this.PAGE.h1 && (this.PAGE.h1[st.lang] || this.PAGE.h1.en)) || { cps: 'Photo + signature', ppw: 'Passport photo', crop: 'Signature resize', print: 'Photo sheet', a4: 'A4 print', hindi: 'Hindi typing', comp: 'Image compress', vid: 'Video compress', pdf: 'PDF tools' }[st.tab] || '',
      xSub: (this.PAGE.sub && (this.PAGE.sub[st.lang] || this.PAGE.sub.en)) || { cps: 'Type the size, choose images, type the KB. Get both files.', ppw: 'Five easy steps: choose, crop, add name, confirm, print.', crop: 'Pick a size, upload, crop and download.', print: 'Arrange passport photos on a sheet ready to print.', a4: 'Print one image, an ID card, or two images on one A4 page.', hindi: 'Type in English letters and get Hindi text you can paste anywhere.', comp: 'Smaller image files, same look. Works on many files at once.', vid: 'Reduce video size while keeping the picture quality.', pdf: 'Convert and shrink documents, all in one place.' }[st.tab] || '',
      isCps: st.tab === 'cps', cp1: st.cp.step === 1, cp2: st.cp.step === 2, cp3: st.cp.step === 3,
      ...(() => {
        const cp = st.cp, set = (o) => this.cpSet(o), num = (k) => (e) => { this.cpKey = []; set({ [k]: e.target.value === '' ? '' : Math.max(0, +e.target.value) }); };
        const go = (n) => { this.cpKey = []; set({ step: n }); };
        return {
          cpSteps: [['Sizes', 1], ['Images', 2], ['Fine-tune & download', 3]].map(([label, n]) => ({ n, label, bd: cp.step === n ? '#0071e3' : '#e5e5ea', bg: cp.step === n ? '#0071e3' : '#fff', fg: cp.step === n ? '#fff' : '#1d1d1f' })),
          cpUnits: ['px', 'mm', 'cm', 'in'].map((u) => ({ name: u, bd: cp.unit === u ? '#0071e3' : '#d2d2d7', bg: cp.unit === u ? '#0071e3' : '#fff', fg: cp.unit === u ? '#fff' : '#1d1d1f', pick: () => { this.cpKey = []; set({ unit: u }); } })),
          cpNeedDpi: cp.unit !== 'px', cpUnit: cp.unit, cpDpi: cp.dpi, setCpDpi: (e) => { this.cpKey = []; set({ dpi: Math.max(1, +e.target.value || 300) }); },
          cpBg: cp.bg, setCpBg: (e) => { this.cpKey = []; set({ bg: e.target.value }); }, cpFmt: cp.fmt, setCpFmt: (e) => { this.cpKey = []; set({ fmt: e.target.value }); },
          cpGroups: [0, 1].map((i) => { const p = i ? 's' : 'p', has = !!this.cpImg[i];
            return { title: i ? 'Signature' : 'Photo', w: cp[p + 'w'], h: cp[p + 'h'], kb: cp[p + 'kb'], setW: num(p + 'w'), setH: num(p + 'h'), setKb: num(p + 'kb'), px: this.cpPx(cp[p + 'w']) + ' × ' + this.cpPx(cp[p + 'h']) + ' px' + (+cp[p + 'kb'] ? ', exactly ' + cp[p + 'kb'] + ' KB' : ''),
              open: () => this.cpF[i].current && this.cpF[i].current.click(), drop: (e) => { e.preventDefault(); this.cpLoad(i, e.dataTransfer.files[0]); }, onFile: (e) => { this.cpLoad(i, e.target.files[0]); e.target.value = ''; }, fileRef: this.cpF[i],
              bd: has ? '#12805c' : '#c7c7cc', bgi: this.cpUrl[i] ? 'url(' + this.cpUrl[i] + ')' : 'none', isPhoto: i === 0, fileLbl: has ? '✓ ' + cp['f' + i] : 'No image yet',
              cv: this.cpRef[i], info: this.cpInfo[i], has, z: cp[p + 'z'], zl: Math.round(cp[p + 'z'] * 100) + '%', x: cp[p + 'x'], y: cp[p + 'y'],
              setZ: num(p + 'z'), setX: (e) => { this.cpKey = []; set({ [p + 'x']: +e.target.value }); }, setY: (e) => { this.cpKey = []; set({ [p + 'y']: +e.target.value }); },
              name: cp[p + 'n'], setName: (e) => set({ [p + 'n']: e.target.value }), ph: i ? 'signature' : 'photo', dl: () => this.cpDl(i) }; }),
          cpNm: cp.nm, cpDob: cp.dob, setCpNm: (e) => { this.cpKey = []; set({ nm: e.target.value }); }, setCpDob: (e) => { this.cpKey = []; set({ dob: e.target.value }); },
          cpDragOver: (e) => e.preventDefault(),
          cpBack: () => go(cp.step - 1),
          cpNext: () => { if (cp.step === 1) { if (![cp.pw, cp.ph, cp.sw, cp.sh].every((v) => +v > 0)) return this.notify('Type a width and height for both the photo and the signature.'); return go(2); } if (!this.cpImg[0] && !this.cpImg[1]) return this.notify('Choose at least one image.'); go(3); },
          cpAll: () => { if (this.cpImg[0]) this.cpDl(0); if (this.cpImg[1]) setTimeout(() => this.cpDl(1), 400); },
        };
      })(),
      isCrop: st.tab === 'crop', isPrint: st.tab === 'print',
      goCrop: () => this.nav('crop'), goPrint: () => this.nav('print'),
      tabCropBg: st.tab === 'crop' ? '#0071e3' : '#fff', tabCropFg: st.tab === 'crop' ? '#fff' : '#0071e3',
      tabPrintBg: st.tab === 'print' ? '#0071e3' : '#fff', tabPrintFg: st.tab === 'print' ? '#fff' : '#0071e3',
      pname: st.pname, pdate: st.pdate, setName: (e) => this.setState({ pname: e.target.value }), setDate: (e) => this.setState({ pdate: e.target.value }),
      counts, lpw: L.pw, lph: L.ph, 
      paper46: () => this.setState({ paper: '46' }), paperA4: () => this.setState({ paper: 'A4' }),
      p46b: p46.b, p46bg: p46.bg, p46fg: p46.fg, pa4b: pa4.b, pa4bg: pa4.bg, pa4fg: pa4.fg,
      sizes: SZ.map(([name, desc, w, h]) => ({ name, desc, border: st.psw === w && st.psh === h ? '#0071e3' : '#d2d2d7', bg: st.psw === w && st.psh === h ? '#e8f2fe' : '#fff', pick: () => this.setState({ psw: w, psh: h }) })),
      psw: st.psw, psh: st.psh, setPsw: numMm('psw'), setPsh: numMm('psh'),
      pguides: st.pguides, togGuides: () => this.setState((q) => ({ pguides: !q.pguides })),
      pfileRef: this.pfileRef, prevRef: this.prevRef,
      openPPicker: () => this.pfileRef.current && this.pfileRef.current.click(),
      matchCropper: () => this.setState({ tab: 'home', type: 'photo', pi: 3, cw: Math.round(L.pw / 25.4 * 300), ch: Math.round(L.ph / 25.4 * 300), ckb: 0, zoom: 1, ox: 0, oy: 0, status: '' }),
      sheetInfo: L.shown + ' photos · ' + (L.a4 ? 'A4 (210×297 mm)' : '4×6 in (152×102 mm, landscape)') + ' · each ' + L.pw + '×' + L.ph + ' mm · 300 dpi',
      warn: L.shown < st.pn && st.pn !== 999 ? 'Only ' + L.shown + ' of ' + st.pn + ' photos fit at this size. Use A4 or reduce the photo size.' : (L.capH && !L.a4 ? 'Tight fit: print 4×6 borderless for best results.' : ''),
      printSheet: () => this.printSheet(),
      dlSheet: () => { this.renderSheet(300).toBlob((b) => { const a = document.createElement('a'); a.href = URL.createObjectURL(b); a.download = 'photo-sheet_' + L.shown + '_' + (L.a4 ? 'A4' : '4x6') + '.jpg'; a.click(); }, 'image/jpeg', 0.95); },
      photoBorder: ph.b, photoBg: ph.bg, photoFg: ph.fg, signBorder: sg.b, signBg: sg.bg, signFg: sg.fg,
      pickPhoto: ch('photo'), pickSign: ch('sign'),
      presets: this.P[st.type].map((p, i) => ({ name: p.name, desc: p.desc, border: sel(i === st.pi), bg: i === st.pi ? '#e8f2fe' : '#fff', pick: () => this.setState({ pi: i, status: '' }) })),
      cw: c.w, ch: c.h, ckb: c.kb || 0,
      setCw: num('cw'), setCh: num('ch'), setCkb: num('ckb'),
      outInfo: `${c.w}×${c.h} px · ${c.kb ? 'up to ' + c.kb + ' KB' : 'no size limit'} · JPG`,
      uploadTitle: st.hasImg ? st.fileName + ' — replace' : 'Choose an image',
      fileRef: this.fileRef, canvasRef: this.canvasRef,
      openPicker: () => this.fileRef.current && this.fileRef.current.click(),
      dragOver: (e) => e.preventDefault(),
      onDrop: (e) => { e.preventDefault(); this.load(e.dataTransfer.files[0]); },
      onFile: (e) => this.load(e.target.files[0]),
      dispW: d.w, dispH: d.h, noImg: !st.hasImg,
      down: (e) => { if (!this.img) return; e.currentTarget.setPointerCapture(e.pointerId); this.ptrs = this.ptrs || {}; this.ptrs[e.pointerId] = { x: e.clientX, y: e.clientY }; const ks = Object.keys(this.ptrs); if (ks.length === 2) { const [p, q] = ks.map((k) => this.ptrs[k]); this.pinch = { d: Math.hypot(p.x - q.x, p.y - q.y) || 1, z: this.state.zoom }; this.drag = null; } else this.drag = { x: e.clientX, y: e.clientY }; },
      move: (e) => { if (this.ptrs && this.ptrs[e.pointerId]) this.ptrs[e.pointerId] = { x: e.clientX, y: e.clientY }; if (this.pinch && this.ptrs && Object.keys(this.ptrs).length === 2) { const [p, q] = Object.keys(this.ptrs).map((k) => this.ptrs[k]); this.setState({ zoom: Math.max(1, Math.min(5, this.pinch.z * Math.hypot(p.x - q.x, p.y - q.y) / this.pinch.d)) }); return; } if (!this.drag) return; const dx = (e.clientX - this.drag.x) / d.s, dy = (e.clientY - this.drag.y) / d.s; this.drag = { x: e.clientX, y: e.clientY }; this.setState((q) => ({ ox: q.ox + dx, oy: q.oy + dy })); },
      up: (e) => { if (this.ptrs) delete this.ptrs[e.pointerId]; if (!this.ptrs || Object.keys(this.ptrs).length < 2) this.pinch = null; this.drag = null; },
      wheel: (e) => { if (!this.img) return; const z = this.state.zoom * (e.deltaY < 0 ? 1.06 : 0.94); this.setState({ zoom: Math.max(1, Math.min(5, z)) }); },
      zoom: st.zoom, zoomPct: Math.round(st.zoom * 100) + '%',
      setZoom: (e) => this.setState({ zoom: +e.target.value }),
      zoomIn: () => this.setState((q) => ({ zoom: Math.min(5, q.zoom + 0.1) })),
      zoomOut: () => this.setState((q) => ({ zoom: Math.max(1, q.zoom - 0.1) })),
      rotL: () => this.setState((q) => ({ rot: (q.rot + 270) % 360 })),
      rotR: () => this.setState((q) => ({ rot: (q.rot + 90) % 360 })),
      doFlip: () => this.setState((q) => ({ flip: !q.flip })),
      reset: () => this.setState({ zoom: 1, ox: 0, oy: 0, rot: 0, angle: 0, flip: false, bri: 100, con: 100 }),
      angle: st.angle, angleTxt: st.angle + '°', setAngle: (e) => this.setState({ angle: +e.target.value }),
      bri: st.bri, con: st.con, bg: st.bg,
      setBri: (e) => this.setState({ bri: +e.target.value }), setCon: (e) => this.setState({ con: +e.target.value }),
      setBg: (e) => this.setState({ bg: e.target.value }),
      dlBg: st.hasImg ? '#0071e3' : '#9aa3c4',
      status: st.status,
      download: () => {
        if (!this.img) { this.setState({ status: 'Upload an image first.' }); this.notify('Upload an image first.'); return; }
        const cv = document.createElement('canvas'); cv.width = c.w; cv.height = c.h;
        this.draw(cv.getContext('2d'), c.w, c.h, 1);
        const lim = c.kb * 1024;
        const get = (q) => new Promise((r) => cv.toBlob(r, 'image/jpeg', q));
        (async () => {
          let q = 0.92, b = await get(q);
          if (lim) { let lo = 0.05, hi = 0.92; b = await get(lo); if (b.size <= lim) { for (let i = 0; i < 8; i++) { const m = (lo + hi) / 2, t = await get(m); if (t.size <= lim) { lo = m; b = t; } else hi = m; } } }
          const kb = (b.size / 1024).toFixed(1);
          const a = document.createElement('a'); a.href = URL.createObjectURL(b);
          a.download = (st.type === 'photo' ? 'photo' : 'signature') + `_${c.w}x${c.h}.jpg`; a.click();
          this.setState({ status: lim && b.size > lim ? `Saved at ${kb} KB — still above ${c.kb} KB. Try a simpler background or smaller size.` : `Saved · ${c.w}×${c.h} px · ${kb} KB` });
        })();
      }
    };
  }
}
</script>
@endverbatim
@endsection

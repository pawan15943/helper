@php
    $isTool = isset($tool);
    $lang = app()->getLocale();
    $siteName = setting('site_name', 'Helper');
    $base = rtrim(setting('canonical_base') ?: url('/'), '/');
    $path = $meta['path'] ?? '/';
    $title = ($lang === 'hi' && !empty($meta['title_hi'])) ? $meta['title_hi'] : ($meta['title_en'] ?? $siteName);
    $desc = ($lang === 'hi' && !empty($meta['desc_hi'])) ? $meta['desc_hi'] : ($meta['desc_en'] ?? '');
    $canon = $base.($path === '/' ? '/' : $path);
    $enUrl = $canon;
    // ?lang=hi is the Hindi copy of the same page: it must name itself as canonical, or Google drops the hreflang pair
    $hiQuery = $lang === 'hi' && request()->query('lang') === 'hi';
    if ($hiQuery) $canon .= '?lang=hi';
    $desc = meta_desc($desc);
    $image = ($meta['image'] ?? null) ?: setting('og_image') ?: asset('img/og-default.jpg');
    $imageAlt = $meta['image_alt'] ?? $siteName.' – '.setting('site_tagline', 'Free online tools');
    $pageKey = $meta['page_key'] ?? ($isTool ? $tool->slug : ($path === '/' ? 'home' : trim($path, '/')));
    // pages with their own URL per language (/services/x and /hi/services/x): the URL decides the language
    $alt = $meta['alternates'] ?? null;
    if ($alt) $canon = $base.$alt[$lang];
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}" @class(['is-tool' => $isTool]) data-theme="light" @if ($alt) data-lang-fixed data-href-en="{{ url($alt['en']) }}" data-href-hi="{{ url($alt['hi']) }}" @endif>
<head>
<meta charset="utf-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>{{ $title }}</title>
@if ($desc)<meta name="description" content="{{ $desc }}">@endif
@if (!empty($meta['keywords']))<meta name="keywords" content="{{ $meta['keywords'] }}">@endif
<meta name="robots" content="{{ $meta['robots'] ?? 'index,follow,max-image-preview:large,max-snippet:-1' }}">
<link rel="canonical" href="{{ $canon }}">
@if ($alt)
<link rel="alternate" hreflang="en-IN" href="{{ $base.$alt['en'] }}">
<link rel="alternate" hreflang="hi-IN" href="{{ $base.$alt['hi'] }}">
<link rel="alternate" hreflang="x-default" href="{{ $base.$alt['en'] }}">
@else
<link rel="alternate" hreflang="en-IN" href="{{ $enUrl }}">
<link rel="alternate" hreflang="hi-IN" href="{{ $enUrl }}?lang=hi">
<link rel="alternate" hreflang="x-default" href="{{ $enUrl }}">
@endif
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:type" content="website">
<meta property="og:title" content="{{ $title }}">
@if ($desc)<meta property="og:description" content="{{ $desc }}">@endif
<meta property="og:url" content="{{ $canon }}">
<meta property="og:locale" content="{{ $lang === 'hi' ? 'hi_IN' : 'en_IN' }}">
<meta property="og:locale:alternate" content="{{ $lang === 'hi' ? 'en_IN' : 'hi_IN' }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:alt" content="{{ $imageAlt }}">
@if (empty($meta['image']) && !setting('og_image'))<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">@endif
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
@if ($desc)<meta name="twitter:description" content="{{ $desc }}">@endif
<meta name="twitter:image" content="{{ $image }}">
<meta name="theme-color" content="#f5f5f7">
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
<link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
{{-- the font loads without blocking the first paint (system font shows until it arrives) --}}
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap"></noscript>
<script>
/* language + theme are decided before first paint, so there is no flash */
try {
  var d = document.documentElement, q = new URLSearchParams(location.search).get('lang');
  if (q === 'hi' || q === 'en') localStorage.setItem('helper-lang', q);
  var l = localStorage.getItem('helper-lang'); if (l !== 'hi' && l !== 'en') l = d.lang === 'hi' ? 'hi' : 'en';
  if (d.hasAttribute('data-lang-fixed')) { l = d.lang; localStorage.setItem('helper-lang', l); }
  d.lang = l;
  var t = localStorage.getItem('helper-theme');
  if (t !== 'dark' && t !== 'light') t = (window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
  d.setAttribute('data-theme', t);
  if (t === 'dark') { var m = document.querySelector('meta[name=theme-color]'); if (m) m.setAttribute('content', '#000000'); }
@if ($isTool && empty($native))
  d.classList.add('sk'); var n = 0, iv = setInterval(function () { if (document.querySelector('#dc-root main') || ++n > 160) { d.classList.add('ready'); clearInterval(iv); } }, 50);
@endif
} catch (e) {}
</script>
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
@foreach (($meta['schema'] ?? []) as $block)
<script type="application/ld+json">{!! json_encode(schema_fix($block, $base), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endforeach
@if ($isTool && empty($native))
<link rel="preload" as="script" href="{{ asset('js/vendor/react.production.min.js') }}">
<link rel="preload" as="script" href="{{ asset('js/vendor/react-dom.production.min.js') }}">
{{-- React from this server instead of unpkg; with __resources set, support.js also skips re-downloading the page --}}
<script>window.__resources = {
  'https://unpkg.com/react@18.3.1/umd/react.production.min.js': @json(asset('js/vendor/react.production.min.js')),
  'https://unpkg.com/react-dom@18.3.1/umd/react-dom.production.min.js': @json(asset('js/vendor/react-dom.production.min.js'))
};</script>
<script src="{{ asset('js/support.js') }}?v={{ filemtime(public_path('js/support.js')) }}"></script>
@endif
@stack('head')
{!! setting('head_code') !!}
</head>
<body data-page="{{ $pageKey }}" data-visit-url="{{ route('visit') }}">
<a class="skip" href="#content">{{ bi('Skip to content', 'सीधे कंटेंट पर जाएँ') }}</a>
@include('partials.header')

<div id="content" tabindex="-1">
@if ($isTool)
    @include('partials.crumbs')
    @include('partials.tool-intro')
    <div id="sk" aria-hidden="true"><div class="spinner"></div></div>
@endif
@php
    $body = $__env->yieldContent('content');
    // Old tool pages: send the <x-dc> template as plain text, so the browser does not build it (and fetch its
    // template images and paths) before React draws it. support.js reads it back through x-dc.innerHTML.
    if ($isTool && empty($native)) {
        $body = preg_replace_callback('#<x-dc>(.*)</x-dc>#s',
            fn ($m) => '<x-dc></x-dc><script type="text/x-dc-tpl" id="dc-tpl">'.$m[1].'</script>', $body, 1) ?? $body;
    }
@endphp
{!! $body !!}
@if ($isTool && empty($native))
<script>(function () { var x = document.querySelector('x-dc'), t = document.getElementById('dc-tpl'); if (!x || !t) return;
  var raw = t.textContent; t.remove(); Object.defineProperty(x, 'innerHTML', { configurable: true, get: function () { return raw; } }); })();</script>
@endif
</div>

@include('partials.feedback')
@include('partials.footer')
@include('partials.tabbar')

<span hidden data-title-hi="{{ $meta['title_hi'] ?? '' }}"></span>
<script src="{{ asset('js/icons.js') }}?v={{ filemtime(public_path('js/icons.js')) }}" defer></script>
@if ($isTool && empty($native))<script src="{{ asset('js/tool-skin.js') }}?v={{ filemtime(public_path('js/tool-skin.js')) }}" defer></script>@endif
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
@stack('scripts')
{!! setting('footer_code') !!}
</body>
</html>

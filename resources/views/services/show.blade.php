@extends('layouts.site')

@php
    $s = $service;
    $hi = app()->getLocale() === 'hi';
    $L = fn ($en, $h) => $hi ? $h : $en;   // this page has its own URL per language, so it prints one language
    $docs = $s->lines('documents');
    $fees = $s->t('fees');
    $time = $s->t('time');
    $fallback = $hi && (collect(['summary', 'documents', 'fees'])->contains(fn ($f) => $s->missingHi($f))
        || $s->sections->contains(fn ($x) => filled($x->body_en) && blank($x->body_hi)));
    // sections next to each other with the same tab group become one tabbed block
    $blocks = [];
    foreach ($s->sections as $sec) {
        $n = count($blocks);
        if ($sec->group_en && $n && $blocks[$n - 1]['group'] === $sec->group_en) { $blocks[$n - 1]['items'][] = $sec; continue; }
        $blocks[] = ['group' => $sec->group_en ?: null, 'items' => [$sec]];
    }
    $typeIcon = ['text' => 'file-text', 'list' => 'list-checks', 'steps' => 'list-ordered', 'links' => 'file-down', 'note' => 'info'];
    $toc = [];
    if ($docs) $toc[] = ['documents', $L('Documents', 'दस्तावेज़')];
    foreach ($blocks as $b) {
        $first = $b['items'][0];
        $label = $b['group'] ? ($hi && $first->group_hi ? $first->group_hi : $first->group_en) : $first->t('title');
        if ($label) $toc[] = [$first->anchor(), $label];
    }
    if ($s->videos->isNotEmpty()) $toc[] = ['video', $L('Video', 'वीडियो')];
    if ($s->answers->isNotEmpty()) $toc[] = ['faq', $L('FAQ', 'सवाल-जवाब')];
    $toc[] = ['ask', $L('Ask a question', 'सवाल पूछें')];
    $shareText = $s->t('name').' – '.$L('documents, fees and how to apply', 'दस्तावेज़, फीस और आवेदन का तरीका');
@endphp

@section('content')
<main class="wrap-wide svc-page" data-svc-page data-lang="{{ $hi ? 'hi' : 'en' }}">
<div class="svc-layout">
<div class="svc svc-main">
  @if ($preview)
    <div class="svc-banner" role="status"><i data-lucide="eye"></i><div><b>Draft preview</b> — only admins can see this page. It is not public yet.
      <a href="{{ route('admin.services.edit', $s) }}">Edit in admin</a></div></div>
  @endif

  <nav class="crumbs" aria-label="{{ $L('Breadcrumb', 'ब्रेडक्रंब') }}">
    <a href="{{ url('/') }}">{{ $L('Home', 'होम') }}</a><i data-lucide="chevron-right"></i>
    <a href="{{ url($listUrl) }}">{{ $L('e-Mitra services', 'ई-मित्र सेवाएँ') }}</a><i data-lucide="chevron-right"></i>
    <span aria-current="page">{{ $s->t('name') }}</span>
  </nav>

  <header class="svc-head" data-read>
    @if ($s->category)<span class="svc-cat" style="--ic:{{ $s->category->color }}"><i data-lucide="{{ $s->category->icon }}"></i>{{ $hi && $s->category->name_hi ? $s->category->name_hi : $s->category->name_en }}</span>@endif
    <h1>{{ $s->t('name') }}</h1>
    @if ($sum = $s->t('summary'))<p class="svc-sum">{{ $sum }}</p>@endif
    <p class="svc-meta">
      @if ($s->content_updated_at)
        <span><i data-lucide="calendar-check"></i>{{ $L('Last updated', 'आख़िरी अपडेट') }}: <time datetime="{{ $s->content_updated_at->toDateString() }}">{{ $s->content_updated_at->format('d M Y') }}</time></span>
      @endif
      @if ($s->official_url)
        <span><i data-lucide="landmark"></i>{{ $L('Source', 'स्रोत') }}: <a href="{{ $s->official_url }}" target="_blank" rel="noopener nofollow">{{ $s->source_name ?: parse_url($s->official_url, PHP_URL_HOST) }}</a></span>
      @endif
    </p>
    @if ($fallback)
      <p class="svc-fallback"><i data-lucide="languages"></i>हिंदी अनुवाद तैयार हो रहा है, कुछ हिस्से अभी अंग्रेज़ी में हैं।</p>
    @endif
    @if ($s->reviewed_at && $s->isPublished())
      <p class="svc-byline"><span class="bot-av" aria-hidden="true"><i data-lucide="badge-check"></i></span>
        <span>{{ $L('Written and checked by the Helper team', 'Helper टीम द्वारा लिखा और जाँचा गया') }}<small>{{ $L('Checked against the official source on', 'आधिकारिक स्रोत से मिलाया गया:') }} {{ $s->reviewed_at->format('d M Y') }}</small></span></p>
    @endif
  </header>

  <div class="svc-actions" role="group" aria-label="{{ $L('Page actions', 'पेज के विकल्प') }}">
    <button type="button" class="svc-act" data-print><i data-lucide="printer"></i>{{ $L('Print / PDF', 'प्रिंट / PDF') }}</button>
    <a class="svc-act wa" href="https://wa.me/?text={{ rawurlencode($shareText.' '.$s->url()) }}" target="_blank" rel="noopener"><i data-lucide="message-circle"></i>WhatsApp</a>
    <button type="button" class="svc-act" data-listen hidden data-label-play="{{ $L('Listen', 'सुनें') }}" data-label-stop="{{ $L('Stop', 'रोकें') }}"><i data-lucide="volume-2"></i><span>{{ $L('Listen', 'सुनें') }}</span></button>
    <button type="button" class="svc-act" data-share hidden data-title="{{ $shareText }}" data-url="{{ $s->url() }}"><i data-lucide="share-2"></i>{{ $L('Share', 'शेयर') }}</button>
  </div>

  @if (count($toc) > 2)
    <details class="svc-toc-m">
      <summary><i data-lucide="list"></i>{{ $L('On this page', 'इस पेज पर') }}</summary>
      <ol>@foreach ($toc as [$a, $t])<li><a href="#{{ $a }}">{{ $t }}</a></li>@endforeach</ol>
    </details>
  @endif

  @if ($fees || $time)
    <section class="svc-facts" aria-label="{{ $L('Fees and time', 'फीस और समय') }}" data-read>
      @if ($fees)<div class="svc-fact"><span class="ico" style="--ic:#34c759"><i data-lucide="indian-rupee"></i></span><div><h2>{{ $L('Fees', 'फीस') }}</h2><p>{!! nl2br(e($fees)) !!}</p></div></div>@endif
      @if ($time)<div class="svc-fact"><span class="ico" style="--ic:#ff9500"><i data-lucide="clock"></i></span><div><h2>{{ $L('Time taken', 'लगने वाला समय') }}</h2><p>{{ $time }}</p></div></div>@endif
    </section>
  @endif

  @if ($docs)
    <section class="svc-card" id="documents" aria-labelledby="docsHead" data-read>
      <div class="svc-card-h">
        <h2 id="docsHead"><i data-lucide="file-check"></i>{{ $L('Documents you need', 'ज़रूरी दस्तावेज़') }}</h2>
        <span class="svc-count" data-doc-count data-tpl="{{ $L(':n of :t ready', ':t में से :n तैयार') }}" aria-live="polite"></span>
      </div>
      <p class="svc-hint" data-noread>{{ $L('Tick what you already have.', 'जो दस्तावेज़ आपके पास हैं, उन पर टिक करें।') }}</p>
      <ul class="svc-check" data-key="{{ $s->slug }}">
        @foreach ($docs as $i => $d)
          <li><label><input type="checkbox" data-doc="{{ $i }}"><span>{{ $d }}</span></label></li>
        @endforeach
      </ul>
    </section>
  @endif

  @foreach ($blocks as $bi => $b)
    @php $first = $b['items'][0]; @endphp
    @if ($b['group'] && count($b['items']) > 1)
      {{-- tabbed block, e.g. How to apply: Online · e-Mitra centre · Tehsil --}}
      <section class="svc-card svc-tabs" id="{{ $first->anchor() }}" data-tabs data-read>
        <h2><i data-lucide="signpost"></i>{{ $hi && $first->group_hi ? $first->group_hi : $first->group_en }}</h2>
        <div class="svc-tablist" role="tablist">
          @foreach ($b['items'] as $ti => $sec)
            <button type="button" role="tab" id="tab-{{ $bi }}-{{ $ti }}" aria-controls="pan-{{ $bi }}-{{ $ti }}" aria-selected="{{ $ti ? 'false' : 'true' }}" @if ($ti) tabindex="-1" @endif>{{ $sec->t('title') ?: ($ti + 1) }}</button>
          @endforeach
        </div>
        @foreach ($b['items'] as $ti => $sec)
          <div class="svc-panel" role="tabpanel" id="pan-{{ $bi }}-{{ $ti }}" aria-labelledby="tab-{{ $bi }}-{{ $ti }}" data-panel>
            <h3 class="svc-panel-h">{{ $sec->t('title') }}</h3>
            @include('services.section-body', ['sec' => $sec])
          </div>
        @endforeach
      </section>
    @else
      <section @class(['svc-card', 'svc-sec-'.$first->type]) id="{{ $first->anchor() }}" data-read>
        @if ($first->t('title'))<h2><i data-lucide="{{ $typeIcon[$first->type] ?? 'file-text' }}"></i>{{ $first->t('title') }}</h2>@endif
        @include('services.section-body', ['sec' => $first])
      </section>
    @endif
  @endforeach

  @if ($s->videos->isNotEmpty())
    <section class="svc-card svc-video" id="video" aria-labelledby="vidHead">
      <h2 id="vidHead"><i data-lucide="play"></i>{{ $L('Video guide', 'वीडियो गाइड') }}</h2>
      <p class="svc-vnote">{{ $L('A helpful video from a YouTube creator, not from the government. If it differs from the official portal, follow the portal.', 'YouTube क्रिएटर का मददगार वीडियो, सरकारी नहीं। अगर इसमें और आधिकारिक पोर्टल में फ़र्क़ हो, तो पोर्टल की बात मानें।') }}</p>
      @foreach ($s->videos as $v)
        @php $vt = $hi && $v->title_hi ? $v->title_hi : ($v->title_en ?: $v->title_hi); @endphp
        <figure>
          <button type="button" class="yt" data-yt="{{ $v->youtube_id }}" aria-label="{{ $L('Play video', 'वीडियो चलाएँ') }}{{ $vt ? ': '.$vt : '' }}">
            <img src="https://i.ytimg.com/vi/{{ $v->youtube_id }}/hqdefault.jpg" alt="" loading="lazy" width="480" height="360">
            <span class="yt-play"><i data-lucide="play"></i></span>
          </button>
          @if ($vt || $v->channel)<figcaption>{{ $vt }}@if ($v->channel) <small>· {{ $v->channel }}</small>@endif</figcaption>@endif
        </figure>
      @endforeach
    </section>
  @endif

  @if ($s->answers->isNotEmpty())
    <section class="svc-card" id="faq" aria-labelledby="faqHead" data-read>
      <h2 id="faqHead"><i data-lucide="circle-help"></i>{{ $L('Questions people ask', 'लोग जो पूछते हैं') }}</h2>
      <div class="svc-faq">
        @foreach ($s->answers as $a)
          <details>
            <summary>{{ $a->t('question') }}</summary>
            <div>{!! nl2br(e($a->t('answer'))) !!}</div>
          </details>
        @endforeach
      </div>
    </section>
  @endif

  <section class="svc-card svc-ask-cta" id="ask">
    <span class="bot-av" aria-hidden="true"><i data-lucide="bot"></i></span>
    <div class="grow">
      <h2>{{ $L('Have a question about this service?', 'इस सेवा के बारे में कोई सवाल?') }}</h2>
      <p class="svc-hint">{{ $L('Ask in Hindi, English or Hinglish. We answer here on this page.', 'हिंदी, अंग्रेज़ी या Hinglish में पूछें। हम इसी पेज पर जवाब देते हैं।') }}</p>
    </div>
    <button type="button" class="svc-btn" data-chat-open aria-controls="svcChat"><i data-lucide="message-circle-question"></i>{{ $L('Ask', 'पूछें') }}</button>
  </section>

  <section class="svc-official">
    @if ($s->official_url)
      <a class="svc-btn" href="{{ $s->official_url }}" target="_blank" rel="noopener nofollow"><i data-lucide="external-link"></i>{{ $L('Apply on the official portal', 'आधिकारिक पोर्टल पर आवेदन करें') }}</a>
    @endif
    <p><i data-lucide="info"></i>{{ $L(
        'Helper is not a government website and is not linked with Govt of Rajasthan or e-Mitra. Rules and fees can change — always check the official source before you apply.',
        'Helper सरकारी वेबसाइट नहीं है और राजस्थान सरकार या ई-मित्र से जुड़ी नहीं है। नियम और फीस बदल सकते हैं — आवेदन से पहले हमेशा आधिकारिक स्रोत पर जाँच लें।') }}</p>
  </section>

  @if ($related->isNotEmpty())
    <section class="svc-related" aria-labelledby="relHead">
      <h2 id="relHead" class="group-title">{{ $L('Related services', 'मिलती-जुलती सेवाएँ') }}</h2>
      <ul class="list">
        @foreach ($related as $r)
          @include('services.row', ['s' => $r, 'icon' => $s->category?->icon ?? 'file-text', 'color' => $s->category?->color ?? '#0a84ff'])
        @endforeach
      </ul>
    </section>
  @endif
</div>

@if (count($toc) > 2)
  <aside class="svc-toc" aria-label="{{ $L('On this page', 'इस पेज पर') }}">
    <b>{{ $L('On this page', 'इस पेज पर') }}</b>
    <ol>@foreach ($toc as [$a, $t])<li><a href="#{{ $a }}" data-toc="{{ $a }}">{{ $t }}</a></li>@endforeach</ol>
    @if ($s->official_url)<a class="svc-btn sm" href="{{ $s->official_url }}" target="_blank" rel="noopener nofollow"><i data-lucide="external-link"></i>{{ $L('Official portal', 'आधिकारिक पोर्टल') }}</a>@endif
  </aside>
@endif
</div>
</main>

{{-- Q&A bot: chat-style box. FAQ answers come from the admin; new questions go to the admin inbox. --}}
<button type="button" class="chat-fab" data-chat-open aria-controls="svcChat" aria-expanded="false"><i data-lucide="bot"></i><span>{{ $L('Ask a question', 'सवाल पूछें') }}</span></button>
<div class="chat-backdrop" data-chat-close hidden></div>
<section class="chat" id="svcChat" role="dialog" aria-modal="true" aria-labelledby="chatTitle" hidden>
  <header class="chat-h">
    <span class="bot-av" aria-hidden="true"><i data-lucide="bot"></i></span>
    <div class="grow"><b id="chatTitle">{{ $L('Helper assistant', 'Helper सहायक') }}</b><small>{{ $s->t('name') }}</small></div>
    <button type="button" class="icon-btn" data-chat-close aria-label="{{ $L('Close', 'बंद करें') }}"><i data-lucide="x"></i></button>
  </header>
  <div class="chat-log" aria-live="polite">
    <div class="msg bot">{{ str_replace(':name', $s->t('name'), $L('Namaste! 🙏 Ask me anything about “:name”. Our team answers every question here on this page.', 'नमस्ते! 🙏 “:name” के बारे में कुछ भी पूछें। हमारी टीम हर सवाल का जवाब इसी पेज पर देती है।')) }}</div>
    @if ($s->answers->isNotEmpty())
      <div class="msg bot">{{ $L('People often ask:', 'लोग अक्सर पूछते हैं:') }}</div>
      <div class="chat-chips">
        @foreach ($s->answers as $i => $a)
          <button type="button" data-faq="{{ $i }}">{{ $a->t('question') }}</button>
        @endforeach
      </div>
      @foreach ($s->answers as $i => $a)<template data-faq-answer="{{ $i }}">{!! nl2br(e($a->t('answer'))) !!}</template>@endforeach
    @endif
  </div>
  @if ($preview)
    <p class="chat-note">Draft preview: questions can be sent once this page is live.</p>
  @endif
  <form class="ask-form chat-form" data-url="{{ route('services.ask', $s->slug) }}" novalidate
        data-thanks="{{ $L('Thanks! Your question has reached us. The answer will appear on this page, usually within 3 days.', 'धन्यवाद! आपका सवाल हम तक पहुँच गया। जवाब इसी पेज पर आएगा, आमतौर पर 3 दिन में।') }}">
    <details class="chat-more">
      <summary>{{ $L('Want a reply by email? (optional)', 'ईमेल पर सूचना चाहिए? (ज़रूरी नहीं)') }}</summary>
      <div class="ask-row">
        <input name="email" type="email" inputmode="email" autocomplete="email" maxlength="190" placeholder="{{ $L('Email', 'ईमेल') }}" aria-label="{{ $L('Email', 'ईमेल') }}">
        <input name="phone" type="tel" inputmode="tel" autocomplete="tel" maxlength="20" placeholder="{{ $L('Phone', 'फ़ोन') }}" aria-label="{{ $L('Phone', 'फ़ोन') }}">
      </div>
    </details>
    <div class="fb-hp" aria-hidden="true"><label>Website <input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
    <p class="ask-err" role="alert" hidden></p>
    <div class="chat-input">
      <textarea name="body" rows="1" maxlength="1000" required @disabled($preview) placeholder="{{ $L('Type your question…', 'अपना सवाल लिखें…') }}" aria-label="{{ $L('Your question', 'आपका सवाल') }}"></textarea>
      <button type="submit" class="chat-send" @disabled($preview) aria-label="{{ $L('Send', 'भेजें') }}"><i data-lucide="send"></i></button>
    </div>
    <p class="chat-privacy">{{ $L('Do not write Aadhaar, bank or other private numbers.', 'आधार, बैंक या कोई निजी नंबर न लिखें।') }}</p>
  </form>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/services.js') }}?v={{ filemtime(public_path('js/services.js')) }}" defer></script>
@endpush

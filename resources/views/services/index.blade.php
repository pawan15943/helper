@extends('layouts.site')

@php
    $hi = app()->getLocale() === 'hi';
    $L = fn ($en, $h) => $hi ? $h : $en;   // this page has its own URL per language, so it prints one language
    $show = fn ($s) => $matches === null || in_array($s->id, $matches, true);
    $total = $categories->sum(fn ($c) => $c->services->count()) + $loose->count();
    $shown = $categories->sum(fn ($c) => $c->services->filter($show)->count()) + $loose->filter($show)->count();
@endphp

@section('content')
<main class="wrap svc-list">
  <nav class="crumbs" aria-label="{{ $L('Breadcrumb', 'ब्रेडक्रंब') }}">
    <a href="{{ url('/') }}">{{ $L('Home', 'होम') }}</a><i data-lucide="chevron-right"></i>
    <span aria-current="page">{{ $L('e-Mitra services', 'ई-मित्र सेवाएँ') }}</span>
  </nav>

  <section class="hero">
    <h1>{{ $L('e-Mitra services', 'ई-मित्र सेवाएँ') }}</h1>
    <p>{{ $L('Documents, fees, time and steps for each service — in simple words.', 'हर सेवा के दस्तावेज़, फीस, समय और आवेदन का तरीका — आसान शब्दों में।') }}</p>
    <form class="search" role="search" method="get" action="{{ url($hi ? '/hi/services' : '/services') }}" id="svcSearchForm" data-search-url="{{ route('services.search') }}">
      <i data-lucide="search"></i>
      <input id="svcSearch" name="q" type="search" value="{{ $q }}" autocomplete="off" enterkeyhint="search"
             placeholder="{{ $L('Search: income certificate, aay praman patra…', 'खोजें: आय प्रमाण पत्र, income certificate…') }}"
             aria-label="{{ $L('Search services', 'सेवा खोजें') }}">
      <button class="clear" id="svcClear" type="button" aria-label="{{ $L('Clear search', 'खोज साफ़ करें') }}"><i data-lucide="x"></i></button>
    </form>
  </section>

  @if ($admin)
    <p class="svc-banner" role="status"><i data-lucide="eye"></i><span>You are signed in as admin, so <b>draft</b> services are shown too. Visitors see only live ones.
      <a href="{{ route('admin.services.index') }}">Manage services</a></span></p>
  @endif

  @if ($total === 0)
    <p class="empty show">{{ $L('Service guides are coming soon.', 'सेवाओं की जानकारी जल्द आ रही है।') }}</p>
  @else
    <div class="svc-groups">
      @foreach ($categories as $c)
        <section data-group>
          <h2 class="group-title">{{ $hi && $c->name_hi ? $c->name_hi : $c->name_en }}</h2>
          <ul class="sv-list">
            @foreach ($c->services as $s)
              @include('services.item', ['s' => $s, 'icon' => $c->icon, 'color' => $c->color])
            @endforeach
          </ul>
        </section>
      @endforeach
      @if ($loose->isNotEmpty())
        <section data-group>
          <h2 class="group-title">{{ $L('Other services', 'अन्य सेवाएँ') }}</h2>
          <ul class="sv-list">
            @foreach ($loose as $s)
              @include('services.item', ['s' => $s, 'icon' => 'file-text', 'color' => '#0a84ff'])
            @endforeach
          </ul>
        </section>
      @endif
    </div>
    <p class="empty {{ $shown === 0 ? 'show' : '' }}" id="svcEmpty" aria-live="polite">{{ $L('No service found. Try another word, in Hindi or English.', 'कोई सेवा नहीं मिली। हिंदी या अंग्रेज़ी में दूसरा शब्द लिखकर देखें।') }}</p>
  @endif

  <p class="note svc-disclaimer"><i data-lucide="info"></i>{{ $L(
      'Helper is not a government website. We explain services in simple words; always check the official portal before you apply.',
      'Helper सरकारी वेबसाइट नहीं है। हम सेवाओं को आसान शब्दों में समझाते हैं; आवेदन से पहले हमेशा आधिकारिक पोर्टल पर जाँच लें।') }}</p>
</main>
@endsection

@push('scripts')
<script src="{{ asset('js/services.js') }}?v={{ filemtime(public_path('js/services.js')) }}" defer></script>
@endpush

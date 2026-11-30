{{-- Shared frame of every calculator page. Each calculator has its own view (tools/<slug>.blade.php) that passes:
     $calc (engine key in calc.js), $sub_en, $sub_hi, $items (list of ['field', [...]] / ['choice', [...]]) --}}
@extends('layouts.site', ['native' => true])

@push('head')
<link rel="stylesheet" href="{{ asset('css/native.css') }}?v={{ filemtime(public_path('css/native.css')) }}">
<link rel="stylesheet" href="{{ asset('css/calc.css') }}?v={{ filemtime(public_path('css/calc.css')) }}">
@endpush

@section('content')
<main class="nt calc" id="calcApp" data-calc="{{ $calc }}" data-notr>
  <h1>{{ bi($tool->name_en, $tool->name_hi) }}</h1>
  <p class="nt-sub">{{ bi($sub_en, $sub_hi) }}</p>

  <div class="nt-grid">
    <div class="nt-col">
      <div class="nt-card">
        <div class="nt-step"><i>1</i>{{ bi('Fill in your details', 'अपनी जानकारी भरें') }}</div>
        <form class="cf-form" onsubmit="return false" novalidate>
          @foreach ($items as [$type, $cfg])
            @if ($type === 'choice') @include('partials.calc-choice', ['c' => $cfg]) @else @include('partials.calc-field', ['f' => $cfg]) @endif
          @endforeach
        </form>
        <button type="button" class="nt-btn ghost" id="calcReset"><i data-lucide="rotate-ccw"></i>{{ bi('Start again', 'फिर से शुरू करें') }}</button>
      </div>
    </div>

    <div class="nt-col nt-sticky">
      <div class="nt-card">
        <div class="nt-step"><i>2</i>{{ bi('Your result', 'आपका नतीजा') }}</div>
        <div class="calc-res" id="calcRes" aria-live="polite"></div>
        <div class="nt-actions" style="margin-top:14px">
          <button type="button" class="nt-btn soft" id="calcShare"><i data-lucide="share-2"></i>{{ bi('Share result', 'नतीजा भेजें') }}</button>
          <button type="button" class="nt-btn ghost" id="calcPrint"><i data-lucide="printer"></i>{{ bi('Print', 'प्रिंट') }}</button>
        </div>
      </div>
    </div>
  </div>

  @php $more = $tool->category ? $tool->category->tools()->where('is_active', true)->where('id', '!=', $tool->id)->get() : collect(); @endphp
  @if ($more->isNotEmpty())
  <section class="calc-more" aria-labelledby="calcMoreHead">
    <h2 id="calcMoreHead">{{ bi('More calculators', 'और कैलकुलेटर') }}</h2>
    <ul>
      @foreach ($more as $t)
        <li><a href="{{ $t->url() }}"><span class="ico" style="--ic:{{ $t->color }}"><i data-lucide="{{ $t->icon }}"></i></span><span>{{ bi($t->name_en, $t->name_hi) }}</span></a></li>
      @endforeach
    </ul>
  </section>
  @endif
</main>
@include('partials.tool-about')
@endsection

@push('scripts')
<script src="{{ asset('js/tools/calc.js') }}?v={{ filemtime(public_path('js/tools/calc.js')) }}" defer></script>
@endpush

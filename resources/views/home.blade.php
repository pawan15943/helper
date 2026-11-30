@extends('layouts.site')

@section('content')
<main class="wrap">
  <section class="hero">
    <h1>{{ bset('home_hero_title') }}</h1>
    <p>{{ bset('home_hero_sub') }}</p>
    <div class="search" role="search">
      <i data-lucide="search"></i>
      <input id="toolSearch" type="search" autocomplete="off" enterkeyhint="search"
             placeholder="Search tools" data-hi-placeholder="टूल खोजें" aria-label="Search tools" data-hi-aria-label="टूल खोजें">
      <button class="clear" id="clearSearch" type="button" aria-label="Clear search" data-hi-aria-label="खोज साफ़ करें"><i data-lucide="x"></i></button>
    </div>
    @if (setting('show_visitor_count', '1') === '1')<p class="stat-line" id="statLine" aria-live="polite"></p>@endif
  </section>

  @if ($featured->isNotEmpty())
  <section class="sec" aria-labelledby="featHead">
    <div class="sec-head"><h2 id="featHead">{{ bset('home_featured_title') }}</h2></div>
    <div class="rail">
      @foreach ($featured as $t)
        <a class="tile" href="{{ $t->url() }}" style="--tile:{{ $t->color ?: $t->category?->color }}">
          <span class="tile-icon"><i data-lucide="{{ $t->icon }}"></i></span>
          <span>
            <h3>{{ bi($t->tile_title_en ?: $t->name_en, $t->tile_title_hi ?: $t->name_hi) }}</h3>
            <p>{{ bi($t->tile_desc_en ?: $t->desc_en, $t->tile_desc_hi ?: $t->desc_hi) }}</p>
          </span>
          <span class="open">{{ bi('Open', 'खोलें') }}</span>
        </a>
      @endforeach
    </div>
  </section>
  @endif

  @php $calcCat = $categories->firstWhere('slug', 'calc'); @endphp
  @if ($calcCat)
  {{-- popular calculators: big, easy buttons near the top; the full grouped list is under "All tools" --}}
  <section class="sec calc-home" aria-labelledby="calcHead">
    <div class="sec-head">
      <h2 id="calcHead">{{ $calcCat->emoji }} {{ bi('Calculators', 'कैलकुलेटर') }}</h2>
      <a class="sec-link" href="#calc">{{ bi('All ' . $calcCat->tools->count(), 'सभी ' . $calcCat->tools->count()) }}<i data-lucide="chevron-right"></i></a>
    </div>
    <ul class="calc-pop">
      @foreach (calc_popular($calcCat->tools) as $t)
        <li><a href="{{ $t->url() }}">
          <span class="ico" style="--ic:{{ $t->color ?: $calcCat->color }}"><i data-lucide="{{ $t->icon }}"></i></span>
          <span class="t">{{ bi(str_replace(' Calculator', '', $t->name_en), str_replace(' कैलकुलेटर', '', $t->name_hi)) }}<small>{{ bi($t->menu_sub_en, $t->menu_sub_hi) }}</small></span>
        </a></li>
      @endforeach
    </ul>
  </section>
  @endif

  <div class="filters">
    <div class="chips" role="group" aria-label="Filter tools" data-hi-aria-label="टूल फ़िल्टर करें">
      <button class="chip" type="button" data-filter="all" aria-pressed="true">{{ bi('All', 'सभी') }}</button>
      @foreach ($categories as $c)
        <button class="chip" type="button" data-filter="{{ $c->slug }}" aria-pressed="false">{{ bi($c->name_en, $c->name_hi) }}</button>
      @endforeach
    </div>
  </div>

  <section aria-labelledby="allHead">
    <h2 id="allHead" class="sec-head" style="margin-top:12px">{{ bi('All tools', 'सभी टूल्स') }}</h2>
    <div class="groups">
      @foreach ($categories as $c)
      @if ($c->slug === 'calc')
      {{-- calculators: full width, in three short groups instead of one long list --}}
      <section data-group="{{ $c->slug }}" id="{{ $c->slug }}" class="group-wide">
        <h3 class="group-title">{{ bi($c->name_en, $c->name_hi) }}</h3>
        <div class="calc-groups">
          @foreach (calc_groups($c->tools) as [$key, $en, $hi, $list])
          <section data-group="calc-{{ $key }}">
            <h4 class="calc-sub">{{ bi($en, $hi) }}</h4>
            <ul class="list">
              @foreach ($list as $t)
              <li class="row" data-tool data-cat="{{ $c->slug }}" data-k="{{ $t->search_keywords }} {{ $t->name_en }}">
                <a href="{{ $t->url() }}">
                  <span class="ico" style="--ic:{{ $t->color ?: $c->color }}"><i data-lucide="{{ $t->icon }}"></i></span>
                  <span class="row-text">
                    <span class="row-title">{{ bi($t->name_en, $t->name_hi) }}</span>
                    <span class="row-sub">{{ bi($t->menu_sub_en, $t->menu_sub_hi) }}</span>
                  </span>
                  <i data-lucide="chevron-right" class="chev"></i>
                </a>
              </li>
              @endforeach
            </ul>
          </section>
          @endforeach
        </div>
      </section>
      @continue
      @endif
      <section data-group="{{ $c->slug }}" id="{{ $c->slug }}">
        <h3 class="group-title">{{ bi($c->name_en, $c->name_hi) }}</h3>
        <ul class="list">
          @foreach ($c->tools as $t)
          <li class="row" data-tool data-cat="{{ $c->slug }}" data-k="{{ $t->search_keywords }} {{ $t->name_en }}">
            <a href="{{ $t->url() }}">
              <span class="ico" style="--ic:{{ $t->color ?: $c->color }}"><i data-lucide="{{ $t->icon }}"></i></span>
              <span class="row-text">
                <span class="row-title">{{ bi($t->name_en, $t->name_hi) }}@if ($t->badge_en) <span class="badge">{{ bi($t->badge_en, $t->badge_hi) }}</span>@endif</span>
                <span class="row-sub">{{ bi($t->desc_en, $t->desc_hi) }}@if ($u = uses_label((int) $t->views)) <span class="uses-dot">·</span> <span class="uses-tag"><i data-lucide="flame"></i>{{ $u }}</span>@endif</span>
              </span>
              <i data-lucide="chevron-right" class="chev"></i>
            </a>
          </li>
          @endforeach
        </ul>
      </section>
      @endforeach
    </div>
    <div class="empty" id="emptyState">{{ bi('No tool found. Try “photo” or “PDF”.', 'कोई टूल नहीं मिला। “photo” या “PDF” लिखकर देखें।') }}</div>
  </section>

  <section class="sec panel" aria-labelledby="privHead">
    <h2 id="privHead">{{ bset('home_privacy_title') }}</h2>
    <p>{{ bset('home_privacy_sub') }}</p>
    <ul class="facts">
      @foreach ([[1, 'shield-check'], [2, 'smartphone'], [3, 'keyboard']] as [$n, $icon])
      <li><span class="ico"><i data-lucide="{{ $icon }}"></i></span><div><strong>{{ bset("home_fact{$n}_title") }}</strong><span>{{ bset("home_fact{$n}_text") }}</span></div></li>
      @endforeach
    </ul>
  </section>
</main>
@endsection

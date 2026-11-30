@php
    $items = \App\Models\MenuItem::tree('header');
    $cats = nav_categories();
@endphp
<header class="topbar" data-notr>
  <div class="wrap-wide">
    <a class="brand" href="{{ url('/') }}" aria-label="{{ setting('site_name', 'Helper') }}">
      <img src="{{ asset(setting('logo') ?: 'favicon.svg') }}" alt="" height="30" style="width:auto;max-width:120px">
      <span>{{ setting('site_name', 'Helper') }}</span>
    </a>

    <nav class="nav-links" aria-label="Main">
      @foreach ($items as $item)
        @if ($item->type === 'tools')
          <div class="dd">
            <button type="button" aria-expanded="false" aria-haspopup="true">{{ bi($item->label_en, $item->label_hi) }}<i data-lucide="chevron-down"></i></button>
            @php $calcCat = $cats->firstWhere('slug', 'calc'); @endphp
            <div class="dd-panel mega">
              <div class="mega-top">
                @foreach ($cats->where('slug', '!=', 'calc') as $c)
                  <div class="dd-group">
                    <h4>{{ $c->emoji }} {{ bi($c->name_en, $c->name_hi) }}</h4>
                    @foreach ($c->tools as $t)
                      <a class="dd-item" href="{{ $t->url() }}">
                        <span class="ico" style="--ic:{{ $t->color ?: $c->color }}"><i data-lucide="{{ $t->icon }}"></i></span>
                        <span>{{ bi($t->name_en, $t->name_hi) }}@if ($t->menu_sub_en)<small>{{ bi($t->menu_sub_en, $t->menu_sub_hi) }}</small>@endif</span>
                      </a>
                    @endforeach
                  </div>
                @endforeach
              </div>
              @if ($calcCat)
                {{-- calculators: one band under the tools, split into short groups so the menu stays on screen --}}
                <div class="mega-band">
                  <div class="mega-band-head">
                    <h4>{{ $calcCat->emoji }} {{ bi($calcCat->name_en, $calcCat->name_hi) }} <span class="count">{{ $calcCat->tools->count() }}</span></h4>
                    <a class="mega-all" href="{{ url('/') }}#calc">{{ bi('All calculators', 'सभी कैलकुलेटर') }}<i data-lucide="arrow-right"></i></a>
                  </div>
                  <div class="mega-band-cols">
                    @foreach (calc_groups($calcCat->tools) as [$key, $en, $hi, $list])
                      <div class="dd-group">
                        <h5>{{ bi($en, $hi) }}</h5>
                        @foreach ($list as $t)
                          <a class="dd-item sm" href="{{ $t->url() }}">
                            <span class="ico" style="--ic:{{ $t->color ?: $calcCat->color }}"><i data-lucide="{{ $t->icon }}"></i></span>
                            <span>{{ bi(str_replace(' Calculator', '', $t->name_en), str_replace(' कैलकुलेटर', '', $t->name_hi)) }}</span>
                          </a>
                        @endforeach
                      </div>
                    @endforeach
                  </div>
                </div>
              @endif
            </div>
          </div>
        @elseif ($item->type === 'dropdown' || $item->children->isNotEmpty())
          <div class="dd">
            <button type="button" aria-expanded="false" aria-haspopup="true">{{ bi($item->label_en, $item->label_hi) }}<i data-lucide="chevron-down"></i></button>
            <div class="dd-panel">
              @foreach ($item->children as $ch)
                <a class="dd-item" href="{{ $ch->href() }}" @if ($ch->new_tab) target="_blank" rel="noopener" @endif>
                  <span>{{ bi($ch->label_en, $ch->label_hi) }}@if ($ch->sub_en)<small>{{ bi($ch->sub_en, $ch->sub_hi) }}</small>@endif</span>
                </a>
              @endforeach
            </div>
          </div>
        @else
          <a class="nav-link" href="{{ $item->href() }}" @if ($item->new_tab) target="_blank" rel="noopener" @endif
             @if (url()->current() === rtrim($item->href(), '/') || ($item->url === '/' && request()->is('/'))) aria-current="page" @endif>{{ bi($item->label_en, $item->label_hi) }}</a>
        @endif
      @endforeach
    </nav>

    <div class="top-actions">
      <div class="seg" role="group" aria-label="Language">
        <button type="button" data-lang-btn="en" aria-pressed="true">EN</button>
        <button type="button" data-lang-btn="hi" aria-pressed="false" lang="hi">हिं</button>
      </div>
      <button class="icon-btn" id="themeBtn" type="button" aria-label="Switch theme"></button>
    </div>
  </div>
</header>

@php $tabs = \App\Models\MenuItem::tree('tabbar'); @endphp
<nav class="tabbar" aria-label="Main" data-notr>
  <ul>
    @foreach ($tabs as $tab)
      <li>
        @if ($tab->type === 'tools')
          <button type="button" data-open-sheet aria-expanded="false" aria-controls="toolsSheet"><i data-lucide="{{ $tab->icon ?: 'layout-grid' }}"></i><span>{{ bi($tab->label_en, $tab->label_hi) }}</span></button>
        @else
          <a href="{{ $tab->href() }}" @if (($tab->url === '/' && request()->is('/')) || (trim((string) $tab->url, '/') !== '' && request()->is(trim(explode('#', (string) $tab->url)[0], '/')))) aria-current="page" @endif>
            <i data-lucide="{{ $tab->icon ?: 'circle' }}"></i><span>{{ bi($tab->label_en, $tab->label_hi) }}</span>
          </a>
        @endif
      </li>
    @endforeach
  </ul>
</nav>

<button type="button" class="qn-fab" id="quickNavFab" data-open-sheet aria-expanded="false" aria-controls="toolsSheet" aria-label="Quick tools">
  <i data-lucide="zap"></i><span>{{ bi('Quick tools', 'क्विक टूल्स') }}</span>
</button>

<div class="sheet-backdrop" id="sheetBackdrop"></div>
<aside class="sheet" id="toolsSheet" aria-label="Quick tools" data-notr>
  <div class="sheet-head">
    <h2>{{ bi('Quick tools', 'क्विक टूल्स') }}</h2>
    <button type="button" class="icon-btn" data-close-sheet aria-label="Close"><i data-lucide="x"></i></button>
  </div>
  <div class="search sheet-search">
    <i data-lucide="search"></i>
    <input id="qnSearch" type="search" autocomplete="off" placeholder="Search tools" data-hi-placeholder="टूल खोजें" aria-label="Search tools" data-hi-aria-label="टूल खोजें">
  </div>
  <div id="qnList">
  @foreach (nav_categories() as $c)
    <section class="qn-group">
      <h3 class="group-title">{{ $c->emoji }} {{ bi($c->name_en, $c->name_hi) }}</h3>
      @foreach ($c->slug === 'calc' ? calc_groups($c->tools) : [[null, null, null, $c->tools]] as [$gk, $gen, $ghi, $list])
      @if ($gk)<section class="qn-group"><h4 class="qn-sub">{{ bi($gen, $ghi) }}</h4>@endif
      <ul class="list">
        @foreach ($list as $t)
          @php $u = uses_label((int) $t->views); @endphp
          <li class="row qn-row" data-k="{{ $t->search_keywords }} {{ $t->name_en }} {{ $t->name_hi }}">
            <a href="{{ $t->url() }}" @if (isset($tool) && $tool->id === $t->id) aria-current="page" @endif>
              <span class="ico" style="--ic:{{ $t->color ?: $c->color }}"><i data-lucide="{{ $t->icon }}"></i></span>
              <span class="row-text"><span class="row-title">{{ bi($t->name_en, $t->name_hi) }}</span>@if ($u)<span class="row-sub">{{ $u }}</span>@endif</span>
              <i data-lucide="chevron-right" class="chev"></i>
            </a>
          </li>
        @endforeach
      </ul>
      @if ($gk)</section>@endif
      @endforeach
    </section>
  @endforeach
    <p class="empty" id="qnEmpty">{{ bi('No tool found.', 'कोई टूल नहीं मिला।') }}</p>
  </div>
</aside>

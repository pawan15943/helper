@extends('admin.layout')
@section('title', 'Tools')
@section('content')
@php $max = max(1, (int) $items->max('views')); @endphp
<div class="ad-head"><div><h1>Tools</h1><p>{{ $items->count() }} tools · {{ $items->where('is_active', true)->count() }} live</p></div>
  <div class="ad-actions"><a class="btn" href="{{ route('admin.tools.create') }}"><i data-lucide="plus"></i>New tool</a></div></div>

<div class="card flush" data-list>
  <div class="toolbar">
    <div class="search-box"><i data-lucide="search"></i><input type="search" data-q placeholder="Search tools…" aria-label="Search tools"></div>
    <div class="chips2">
      <button type="button" data-chip="all" aria-pressed="true">All</button>
      <button type="button" data-chip="live" aria-pressed="false">Live</button>
      <button type="button" data-chip="hidden" aria-pressed="false">Hidden</button>
      @foreach ($items->pluck('category')->filter()->unique('id') as $c)<button type="button" data-chip="c{{ $c->id }}" aria-pressed="false">{{ $c->name_en }}</button>@endforeach
    </div>
  </div>
  <ul class="rows grid" style="--cols: 18px 40px minmax(0,1fr) 140px 130px 130px 84px">
    <li class="rw-h"><span></span><span></span><span>Tool</span><span>Category</span><span>Uses</span><span>Status</span><span></span></li>
    @foreach ($items as $t)
    <li class="rw" data-row data-kind="tool" data-id="{{ $t->id }}" data-group="tools" draggable="true" data-text="{{ $t->name_en }} {{ $t->name_hi }} {{ $t->slug }}" data-status="{{ $t->is_active ? 'live' : 'hidden' }}" data-cat="c{{ $t->category_id }}">
      <span class="grip" title="Drag to reorder"><i data-lucide="grip-vertical"></i></span>
      <span class="tile" style="--c:{{ $t->color ?: $t->category?->color ?: '#0a84ff' }}"><i data-lucide="{{ $t->icon }}"></i></span>
      <div class="main">
        <div class="t">{{ $t->name_en }} @if ($t->is_featured)<span class="pill orange">Featured</span>@endif @if ($t->badge_en)<span class="pill blue">{{ $t->badge_en }}</span>@endif</div>
        <div class="s">{{ $t->name_hi }} · <a href="{{ $t->url() }}" target="_blank" rel="noopener">/{{ $t->slug }}</a></div>
      </div>
      <div class="cell">{{ $t->category?->name_en ?? '—' }}</div>
      <div class="cell"><b style="color:var(--text)">{{ number_format($t->views) }}</b> uses<div class="bar"><i style="width:{{ round($t->views / $max * 100) }}%"></i></div></div>
      <div class="cell">
        <label class="sw"><input type="checkbox" data-toggle="tool" data-id="{{ $t->id }}" @checked($t->is_active)><span data-state data-on="Live" data-off="Hidden">{{ $t->is_active ? 'Live' : 'Hidden' }}</span></label>
        @unless ($t->view)<span class="pill orange">No engine</span>@endunless
      </div>
      <div class="acts">
        <a class="icon-b" href="{{ route('admin.tools.edit', $t) }}" title="Edit"><i data-lucide="pencil"></i></a>
        <form method="post" action="{{ route('admin.tools.destroy', $t) }}" data-title="Delete “{{ $t->name_en }}”?" data-confirm="This removes the tool page from the site. This cannot be undone.">@csrf @method('DELETE')<button class="icon-b del" title="Delete"><i data-lucide="trash-2"></i></button></form>
      </div>
    </li>
    @endforeach
  </ul>
  <div class="empty-s" data-empty hidden><i data-lucide="search-x"></i><div>No tool matches your search.</div></div>
</div>
@endsection

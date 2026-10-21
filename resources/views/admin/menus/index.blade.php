@extends('admin.layout')
@section('title', 'Menus')
@section('content')
<div class="ad-head"><div><h1>Menus</h1><p>The <b>All tools</b> type fills itself with every live tool, grouped by category.</p></div>
  <div class="ad-actions"><button type="button" class="btn" data-open="#addMenu"><i data-lucide="plus"></i>Add menu item</button></div></div>

@foreach ($locations as $loc => $label)
@php $icons = ['header' => ['panel-top', '#0a84ff'], 'footer' => ['panel-bottom', '#8e8e93'], 'tabbar' => ['smartphone', '#34c759']][$loc]; @endphp
<div class="card flush">
  <div class="card-h"><h2 style="display:flex;align-items:center;gap:10px"><span class="tile" style="width:30px;height:30px;border-radius:9px;display:inline-grid;place-items:center;color:#fff;background:{{ $icons[1] }}"><i data-lucide="{{ $icons[0] }}" style="width:16px;height:16px"></i></span>{{ $label }}</h2>
    <button type="button" class="btn ghost sm" data-open="#addMenu" onclick="document.getElementById('f_location').value='{{ $loc }}'">+ Add here</button></div>
  <ul class="rows">
    @forelse ($trees[$loc] as $m)
      <li class="rw" data-row data-kind="menu" data-id="{{ $m->id }}" data-group="{{ $loc }}-top" draggable="true">
        <span class="grip" title="Drag to reorder"><i data-lucide="grip-vertical"></i></span>
      <span class="tile" style="--c:{{ $icons[1] }}"><i data-lucide="{{ $m->icon ?: ($m->type === 'tools' ? 'layout-grid' : ($m->type === 'dropdown' ? 'chevrons-down' : 'link')) }}"></i></span>
        <div class="main"><div class="t">{{ $m->label_en }} @if ($m->type === 'tools')<span class="pill blue">All tools · auto</span>@elseif ($m->type === 'dropdown')<span class="pill">Dropdown</span>@endif</div>
          <div class="s">{{ $m->label_hi }}{{ $m->url ? ' · '.$m->url : '' }}</div></div>
        <div class="cell" style="min-width:90px"><label class="sw"><input type="checkbox" data-toggle="menu" data-id="{{ $m->id }}" @checked($m->is_active)><span data-state data-on="On" data-off="Off">{{ $m->is_active ? 'On' : 'Off' }}</span></label></div>
        <div class="acts">
          <a class="icon-b" href="{{ route('admin.menus.edit', $m) }}" title="Edit"><i data-lucide="pencil"></i></a>
          <form method="post" action="{{ route('admin.menus.destroy', $m) }}" data-title="Delete “{{ $m->label_en }}”?" data-confirm="{{ $m->children->count() ? 'Its sub-links will be deleted too.' : 'This menu item will be removed.' }}">@csrf @method('DELETE')<button class="icon-b del" title="Delete"><i data-lucide="trash-2"></i></button></form>
        </div>
      </li>
      @foreach ($m->children as $ch)
      <li class="rw child" data-row data-kind="menu" data-id="{{ $ch->id }}" data-group="{{ $loc }}-{{ $m->id }}" draggable="true">
        <i data-lucide="corner-down-right" style="width:16px;height:16px;color:var(--text-3);flex:none"></i>
        <div class="main"><div class="t" style="font-weight:500">{{ $ch->label_en }}</div><div class="s">{{ $ch->label_hi }} · {{ $ch->url }}</div></div>
        <div class="cell" style="min-width:90px"><label class="sw"><input type="checkbox" data-toggle="menu" data-id="{{ $ch->id }}" @checked($ch->is_active)><span data-state data-on="On" data-off="Off">{{ $ch->is_active ? 'On' : 'Off' }}</span></label></div>
        <div class="acts">
          <a class="icon-b" href="{{ route('admin.menus.edit', $ch) }}" title="Edit"><i data-lucide="pencil"></i></a>
          <form method="post" action="{{ route('admin.menus.destroy', $ch) }}" data-title="Delete “{{ $ch->label_en }}”?" data-confirm="This sub-link will be removed.">@csrf @method('DELETE')<button class="icon-b del" title="Delete"><i data-lucide="trash-2"></i></button></form>
        </div>
      </li>
      @endforeach
    @empty
      <li class="empty-s"><i data-lucide="menu"></i><div>No items yet.</div></li>
    @endforelse
  </ul>
</div>
@endforeach

<dialog class="dlg wide" id="addMenu">
  <form method="post" action="{{ route('admin.menus.store') }}">@csrf
    <div class="dlg-b"><h3>Add a menu item</h3><p style="margin-bottom:16px">Choose where it shows and what it opens.</p>
      @include('admin.menus.fields', ['item' => $item])
    </div>
    <div class="dlg-f"><button type="button" class="btn ghost" data-close>Cancel</button><button class="btn">Add</button></div>
  </form>
</dialog>
@endsection

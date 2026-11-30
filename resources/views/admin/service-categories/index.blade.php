@extends('admin.layout')
@section('title', 'Service categories')
@section('content')
<div class="ad-head"><div><h1>Service categories</h1><p>Groups on the e-Mitra services list. Drag to reorder.</p></div>
  <div class="ad-actions"><a class="btn" href="{{ route('admin.service-categories.create') }}"><i data-lucide="plus"></i>New category</a></div></div>
<div class="card flush" data-list><ul class="rows grid" style="--cols: 18px 40px minmax(0,1fr) 110px 140px 84px">
  <li class="rw-h"><span></span><span></span><span>Category</span><span>Services</span><span>Status</span><span></span></li>
  @forelse ($items as $c)
  <li class="rw" data-row data-kind="svc-category" data-id="{{ $c->id }}" data-group="svccats" draggable="true">
    <span class="grip" title="Drag to reorder"><i data-lucide="grip-vertical"></i></span>
    <span class="tile" style="--c:{{ $c->color }}"><i data-lucide="{{ $c->icon }}"></i></span>
    <div class="main"><div class="t">{{ $c->name_en }} <span class="pill">{{ $c->slug }}</span></div><div class="s">{{ $c->name_hi }}</div></div>
    <div class="cell">{{ $c->services_count }} {{ $c->services_count === 1 ? 'service' : 'services' }}</div>
    <div class="cell"><label class="sw"><input type="checkbox" data-toggle="svc-category" data-id="{{ $c->id }}" @checked($c->is_active)><span data-state data-on="Visible" data-off="Hidden">{{ $c->is_active ? 'Visible' : 'Hidden' }}</span></label></div>
    <div class="acts">
      <a class="icon-b" href="{{ route('admin.service-categories.edit', $c) }}" title="Edit"><i data-lucide="pencil"></i></a>
      <form method="post" action="{{ route('admin.service-categories.destroy', $c) }}" data-title="Delete “{{ $c->name_en }}”?" data-confirm="Its services stay, under “Other services”.">@csrf @method('DELETE')<button class="icon-b del" title="Delete"><i data-lucide="trash-2"></i></button></form>
    </div>
  </li>
  @empty
  <li class="empty-s"><i data-lucide="folder-plus"></i><div>No categories yet.</div></li>
  @endforelse
</ul></div>
@endsection

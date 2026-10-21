@extends('admin.layout')
@section('title', 'Categories')
@section('content')
<div class="ad-head"><div><h1>Categories</h1><p>Groups used on the home page, menus and footer.</p></div>
  <div class="ad-actions"><a class="btn" href="{{ route('admin.categories.create') }}"><i data-lucide="plus"></i>New category</a></div></div>
<div class="card flush" data-list><ul class="rows grid" style="--cols: 18px 40px minmax(0,1fr) 110px 140px 84px">
  <li class="rw-h"><span></span><span></span><span>Category</span><span>Tools</span><span>Status</span><span></span></li>
  @foreach ($items as $c)
  <li class="rw" data-row data-kind="category" data-id="{{ $c->id }}" data-group="cats" draggable="true">
    <span class="grip" title="Drag to reorder"><i data-lucide="grip-vertical"></i></span>
      <span class="tile" style="--c:{{ $c->color }}"><i data-lucide="folder"></i></span>
    <div class="main"><div class="t">{{ $c->name_en }} <span class="pill">/{{ $c->slug }}</span></div><div class="s">{{ $c->name_hi }} · order {{ $c->sort }}</div></div>
    <div class="cell">{{ $c->tools_count }} {{ $c->tools_count === 1 ? 'tool' : 'tools' }}</div>
    <div class="cell"><label class="sw"><input type="checkbox" data-toggle="category" data-id="{{ $c->id }}" @checked($c->is_active)><span data-state data-on="Visible" data-off="Hidden">{{ $c->is_active ? 'Visible' : 'Hidden' }}</span></label></div>
    <div class="acts">
      <a class="icon-b" href="{{ route('admin.categories.edit', $c) }}" title="Edit"><i data-lucide="pencil"></i></a>
      <form method="post" action="{{ route('admin.categories.destroy', $c) }}" data-title="Delete “{{ $c->name_en }}”?" data-confirm="Its tools stay on the site but lose this category.">@csrf @method('DELETE')<button class="icon-b del" title="Delete"><i data-lucide="trash-2"></i></button></form>
    </div>
  </li>
  @endforeach
</ul></div>
@endsection

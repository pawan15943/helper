@extends('admin.layout')
@section('title', 'Pages')
@section('content')
<div class="ad-head"><div><h1>Pages</h1><p>Privacy, Terms and any extra page you add.</p></div>
  <div class="ad-actions"><a class="btn" href="{{ route('admin.pages.create') }}"><i data-lucide="plus"></i>New page</a></div></div>
<div class="card flush"><ul class="rows grid" style="--cols: 40px minmax(0,1fr) 150px 140px 84px">
  <li class="rw-h"><span></span><span>Page</span><span>Updated</span><span>Status</span><span></span></li>
  @forelse ($items as $p)
  <li class="rw">
    <span class="tile" style="--c:#34c759"><i data-lucide="file-text"></i></span>
    <div class="main"><div class="t">{{ $p->title_en }}</div><div class="s">{{ $p->title_hi }} · <a href="{{ url('/'.$p->slug) }}" target="_blank" rel="noopener">/{{ $p->slug }}</a></div></div>
    <div class="cell">{{ $p->updated_at?->diffForHumans() }}</div>
    <div class="cell"><label class="sw"><input type="checkbox" data-toggle="page" data-id="{{ $p->id }}" @checked($p->is_active)><span data-state data-on="Live" data-off="Hidden">{{ $p->is_active ? 'Live' : 'Hidden' }}</span></label></div>
    <div class="acts">
      <a class="icon-b" href="{{ route('admin.pages.edit', $p) }}" title="Edit"><i data-lucide="pencil"></i></a>
      <form method="post" action="{{ route('admin.pages.destroy', $p) }}" data-title="Delete “{{ $p->title_en }}”?" data-confirm="The page will disappear from the site.">@csrf @method('DELETE')<button class="icon-b del" title="Delete"><i data-lucide="trash-2"></i></button></form>
    </div>
  </li>
  @empty
  <li class="empty-s"><i data-lucide="file-plus"></i><div>No pages yet.</div></li>
  @endforelse
</ul></div>
@endsection

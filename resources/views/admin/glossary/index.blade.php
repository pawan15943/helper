@extends('admin.layout')
@section('title', 'Glossary')
@section('content')
<div class="ad-head"><div><h1>Glossary</h1><p>Official terms, so they read the same on every service page. The service editor warns when the Hindi text does not follow them.</p></div>
  <div class="ad-actions"><a class="btn" href="{{ route('admin.glossary.create') }}"><i data-lucide="plus"></i>New term</a></div></div>
<div class="card flush"><ul class="rows grid" style="--cols: minmax(0,1fr) minmax(0,1fr) 84px">
  <li class="rw-h"><span>English</span><span>हिन्दी (official)</span><span></span></li>
  @forelse ($items as $g)
  <li class="rw">
    <div class="main"><div class="t">{{ $g->term_en }}</div>@if ($g->note)<div class="s">{{ $g->note }}</div>@endif</div>
    <div class="main"><div class="t">{{ $g->term_hi }}</div>@if ($g->wrong_hi)<div class="s">Avoid: {{ $g->wrong_hi }}</div>@endif</div>
    <div class="acts">
      <a class="icon-b" href="{{ route('admin.glossary.edit', $g) }}" title="Edit"><i data-lucide="pencil"></i></a>
      <form method="post" action="{{ route('admin.glossary.destroy', $g) }}" data-title="Delete “{{ $g->term_en }}”?" data-confirm="The editor will stop checking this term.">@csrf @method('DELETE')<button class="icon-b del" title="Delete"><i data-lucide="trash-2"></i></button></form>
    </div>
  </li>
  @empty
  <li class="empty-s"><i data-lucide="book-a"></i><div>No terms yet.</div></li>
  @endforelse
</ul></div>
@endsection

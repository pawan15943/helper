@extends('admin.layout')
@section('title', 'Feedback')
@section('content')
@php $sel = 'height:38px;border:0;border-radius:10px;background:var(--field);color:var(--text);padding:0 12px;font:inherit'; @endphp
<div class="ad-head"><div><h1>Feedback</h1><p>What visitors say about each page.</p></div></div>

@if ($summary->isNotEmpty())
<div class="stats">
  @foreach ($summary->take(4) as $s)
  <a class="stat" href="{{ route('admin.feedback.index', ['page' => $s->page]) }}" style="color:var(--text)">
    <div class="ic" style="--c:#ff2d55"><i data-lucide="message-circle-heart"></i></div><b>👍 {{ (int) $s->yes }} · 👎 {{ (int) $s->no }}</b><span>/{{ $s->page }} · {{ $s->n }} {{ $s->n == 1 ? 'reply' : 'replies' }}</span>
  </a>
  @endforeach
</div>
@endif

<div class="card flush">
  <form class="toolbar" method="get">
    <select name="page" style="{{ $sel }}" aria-label="Page"><option value="">All pages</option>@foreach ($pages as $p)<option value="{{ $p }}" @selected(request('page') === $p)>/{{ $p }}</option>@endforeach</select>
    <select name="helpful" style="{{ $sel }}" aria-label="Helpful"><option value="">Helpful: any</option><option value="1" @selected(request('helpful') === '1')>👍 Yes</option><option value="0" @selected(request('helpful') === '0')>👎 No</option></select>
    <select name="status" style="{{ $sel }}" aria-label="Status"><option value="">Any status</option>@foreach (\App\Models\Feedback::STATUSES as $st)<option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>@endforeach</select>
    <button class="btn sm">Filter</button>
    @if (request()->hasAny(['page', 'helpful', 'status']))<a class="btn ghost sm" href="{{ route('admin.feedback.index') }}">Clear</a>@endif
  </form>
  <ul class="rows">
    @forelse ($items as $f)
    <li class="rw">
      <div class="main">
        <div class="t">
          <span title="{{ $f->helpful === null ? 'No answer' : ($f->helpful ? 'Helpful' : 'Not helpful') }}">{{ $f->helpful === null ? '💬' : ($f->helpful ? '👍' : '👎') }}</span>
          <a class="pill" href="{{ url($f->page === 'home' ? '/' : '/'.$f->page) }}" target="_blank" rel="noopener" title="{{ $f->page_title }}">/{{ $f->page === 'home' ? '' : $f->page }}</a>
          <span class="pill">{{ strtoupper($f->lang) }}</span>
          <span class="pill">{{ ucfirst($f->device) }}</span>
          <span class="pill" @if ($f->status === 'new') style="background:var(--accent);color:#fff" @endif>{{ ucfirst($f->status) }}</span>
        </div>
        <div class="s" style="white-space:normal;margin-top:3px;color:var(--text)">{{ $f->comment ?: 'No comment' }}</div>
        @if ($f->email)<div class="s" style="margin-top:3px"><a href="mailto:{{ $f->email }}">{{ $f->email }}</a></div>@endif
      </div>
      <div class="cell" style="min-width:110px">{{ $f->created_at->format('d M, H:i') }}</div>
      <div class="acts">
        @foreach (['read' => ['eye', 'Mark read'], 'done' => ['check-check', 'Mark done']] as $st => [$icon, $label])
          @if ($f->status !== $st)
          <form method="post" action="{{ route('admin.feedback.status', $f) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $st }}"><button class="icon-b" title="{{ $label }}" aria-label="{{ $label }}"><i data-lucide="{{ $icon }}"></i></button></form>
          @endif
        @endforeach
        <form method="post" action="{{ route('admin.feedback.destroy', $f) }}" data-title="Delete this feedback?" data-confirm="It will be removed permanently.">@csrf @method('DELETE')<button class="icon-b del" title="Delete" aria-label="Delete"><i data-lucide="trash-2"></i></button></form>
      </div>
    </li>
    @empty
    <li class="empty-s"><i data-lucide="message-circle"></i><div>No feedback yet.</div></li>
    @endforelse
  </ul>
  @if ($items->hasPages())<div>{{ $items->links('pagination::default') }}</div>@endif
</div>
@endsection

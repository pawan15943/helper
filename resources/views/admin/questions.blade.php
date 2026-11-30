@extends('admin.layout')
@section('title', 'Questions')
@section('content')
@php $sel = 'height:38px;border:0;border-radius:10px;background:var(--field);color:var(--text);padding:0 12px;font:inherit'; @endphp
<div class="ad-head"><div><h1>Questions</h1><p>Visitors ask on a service page. Answer once — the answer becomes a FAQ on that page.</p></div></div>

<div class="card flush">
  <form class="toolbar" method="get">
    <input type="hidden" name="status" value="{{ $status }}">{{-- a clicked chip comes later in the form, so it wins --}}
    <div class="chips2" role="group" aria-label="Status">
      @foreach (['new' => 'New', 'answered' => 'Answered', 'spam' => 'Spam'] as $k => $label)
        <button type="submit" name="status" value="{{ $k }}" aria-pressed="{{ $status === $k ? 'true' : 'false' }}">{{ $label }} · {{ $counts[$k] ?? 0 }}</button>
      @endforeach
    </div>
    <select name="service" style="{{ $sel }}" aria-label="Service" onchange="this.form.submit()"><option value="">All services</option>@foreach ($services as $sv)<option value="{{ $sv->id }}" @selected(request('service') == $sv->id)>{{ $sv->name_en }}</option>@endforeach</select>
  </form>
  <ul class="rows">
    @forelse ($items as $q)
    <li class="rw" style="align-items:flex-start;flex-direction:column;gap:8px">
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;width:100%">
        <a class="pill blue" href="{{ route('admin.services.edit', $q->service) }}">{{ $q->service->name_en }}</a>
        <span class="pill">{{ strtoupper($q->lang) }}</span><span class="pill">{{ ucfirst($q->device) }}</span>
        @if ($q->notified_at)<span class="pill ok">Visitor told {{ $q->notified_at->format('d M') }}</span>@endif
        <span class="muted" style="margin-left:auto;font-size:13px">{{ $q->created_at->format('d M Y, H:i') }}</span>
      </div>
      <div style="font-size:16px;white-space:pre-line">{{ $q->body }}</div>
      @if ($q->email || $q->phone)<div class="s muted" style="font-size:13.5px">@if ($q->email)<a href="mailto:{{ $q->email }}">{{ $q->email }}</a>@endif @if ($q->phone) · <a href="tel:{{ $q->phone }}">{{ $q->phone }}</a>@endif</div>@endif
      @if ($q->answer)<div class="s" style="white-space:normal;font-size:14px">↳ Linked answer: <b>{{ $q->answer->question_en }}</b> @if ($q->answer->is_published)<span class="pill ok">Live</span>@else<span class="pill">Hidden</span>@endif</div>@endif

      @if ($q->status === 'new')
        <details style="width:100%">
          <summary class="btn sm" style="display:inline-flex;list-style:none"><i data-lucide="message-square-text"></i>Answer</summary>
          <form method="post" action="{{ route('admin.questions.answer', $q) }}" style="margin-top:12px">@csrf
            @include('admin.services.answer-fields', ['a' => new \App\Models\Answer([
                'question_en' => $q->lang === 'en' ? $q->body : '', 'question_hi' => $q->lang === 'hi' ? $q->body : '', 'is_published' => true])])
            <div style="display:flex;justify-content:flex-end"><button class="btn sm"><i data-lucide="send"></i>Save answer</button></div>
          </form>
          @if ($q->service->answers->isNotEmpty())
            <form method="post" action="{{ route('admin.questions.answer', $q) }}" style="margin-top:14px;display:flex;gap:8px;flex-wrap:wrap;align-items:center">@csrf
              <span class="muted" style="font-size:14px">Same as an existing answer?</span>
              <select name="answer_id" style="{{ $sel }};max-width:420px">@foreach ($q->service->answers as $a)<option value="{{ $a->id }}">{{ \Illuminate\Support\Str::limit($a->question_en, 80) }}</option>@endforeach</select>
              <button class="btn ghost sm"><i data-lucide="git-merge"></i>Link (merge duplicate)</button>
            </form>
          @endif
        </details>
      @endif
      <div class="acts" style="margin-left:0">
        @if ($q->status !== 'spam')
          <form method="post" action="{{ route('admin.questions.status', $q) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="spam"><button class="btn ghost sm"><i data-lucide="ban"></i>Spam</button></form>
        @endif
        @if ($q->status !== 'new')
          <form method="post" action="{{ route('admin.questions.status', $q) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="new"><button class="btn ghost sm"><i data-lucide="undo-2"></i>Back to inbox</button></form>
        @endif
        <form method="post" action="{{ route('admin.questions.destroy', $q) }}" data-title="Delete this question?" data-confirm="This cannot be undone.">@csrf @method('DELETE')<button class="icon-b del" title="Delete"><i data-lucide="trash-2"></i></button></form>
      </div>
    </li>
    @empty
    <li class="empty-s"><i data-lucide="inbox"></i><div>No {{ $status }} questions.</div></li>
    @endforelse
  </ul>
</div>
{{ $items->links() }}
@endsection

@extends('admin.layout')
@section('title', 'e-Mitra services')
@section('content')
@php $sel = 'height:38px;border:0;border-radius:10px;background:var(--field);color:var(--text);padding:0 12px;font:inherit'; $st = request('status'); @endphp
<div class="ad-head"><div><h1>e-Mitra services</h1><p>Service guides in English and हिन्दी. A page goes live only after both languages are checked.</p></div>
  <div class="ad-actions"><a class="btn ghost" href="{{ url('/services') }}" target="_blank" rel="noopener"><i data-lucide="external-link"></i>View list</a><a class="btn" href="{{ route('admin.services.create') }}"><i data-lucide="plus"></i>New service</a></div></div>

<div class="card flush">
  <form class="toolbar" method="get">
    <div class="chips2" role="group" aria-label="Status">
      @foreach (['' => 'All · '.$counts['all'], 'published' => 'Live · '.$counts['published'], 'draft' => 'Draft · '.$counts['draft'], 'review' => 'Needs review · '.$counts['review']] as $k => $label)
        <button type="submit" name="status" value="{{ $k }}" aria-pressed="{{ (string) $st === (string) $k ? 'true' : 'false' }}">{{ $label }}</button>
      @endforeach
    </div>
    <div class="search-box"><i data-lucide="search"></i><input type="search" name="q" value="{{ request('q') }}" placeholder="Search services" aria-label="Search services"></div>
    <select name="category" style="{{ $sel }}" aria-label="Category" onchange="this.form.submit()"><option value="">All categories</option>@foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name_en }}</option>@endforeach</select>
  </form>
  <ul class="rows grid" style="--cols: 40px minmax(0,1fr) 170px 120px 190px">
    <li class="rw-h"><span></span><span>Service</span><span>Review</span><span>Status</span><span></span></li>
    @forelse ($items as $s)
    <li class="rw">
      <span class="tile" style="--c:{{ $s->category?->color ?? '#0a84ff' }}"><i data-lucide="{{ $s->category?->icon ?? 'file-text' }}"></i></span>
      <div class="main">
        <div class="t">{{ $s->name_en }}@if ($s->open_questions)<a class="pill blue" href="{{ route('admin.questions.index', ['service' => $s->id]) }}">{{ $s->open_questions }} {{ $s->open_questions === 1 ? 'question' : 'questions' }}</a>@endif</div>
        <div class="s">{{ $s->name_hi ?: '— no Hindi name yet' }} · /services/{{ $s->slug }}@if ($s->content_updated_at) · updated {{ $s->content_updated_at->format('d M Y') }}@endif · {{ number_format($s->views) }} views</div>
      </div>
      <div class="cell">
        <span class="pill {{ $s->en_reviewed ? 'ok' : 'orange' }}">EN {{ $s->en_reviewed ? '✓' : '…' }}</span>
        <span class="pill {{ $s->hi_reviewed ? 'ok' : 'orange' }}">HI {{ $s->hi_reviewed ? '✓' : '…' }}</span>
        @if ($s->hi_origin === 'ai_draft')<span class="pill orange" title="Hindi is an AI draft">AI</span>@endif
      </div>
      <div class="cell">@if ($s->isPublished())<span class="pill ok"><span class="d"></span>Live</span>@else<span class="pill">Draft</span>@endif</div>
      <div class="acts">
        <form method="post" action="{{ route('admin.services.status', $s) }}" style="display:inline"@unless ($s->isPublished()) onsubmit="return confirm('Publish this page?\n\nOnly continue if you checked the English and the Hindi against the official source. This marks both as checked.')"@endunless>
          @csrf @method('PATCH')
          @if ($s->isPublished())
            <button class="btn ghost sm" name="status" value="draft" title="Hide from visitors"><i data-lucide="eye-off"></i>Unpublish</button>
          @else
            <button class="btn sm" name="status" value="published" title="Make this page live"><i data-lucide="upload"></i>Publish</button>
          @endif
        </form>
        <a class="icon-b" href="{{ route('admin.services.edit', $s) }}" title="Edit"><i data-lucide="pencil"></i></a>
        <a class="icon-b" href="{{ $s->url('en') }}" target="_blank" rel="noopener" title="{{ $s->isPublished() ? 'Open' : 'Preview' }}"><i data-lucide="eye"></i></a>
      </div>
    </li>
    @empty
    <li class="empty-s"><i data-lucide="file-plus"></i><div>No services here yet.</div></li>
    @endforelse
  </ul>
</div>
@endsection

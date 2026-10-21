@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
@php
  $hour = (int) now()->format('G');
  $greet = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
  $first = explode(' ', auth()->user()->name)[0];
@endphp
<div class="ad-head">
  <div><h1>{{ $greet }}, {{ $first }}</h1><p>Here is how {{ setting('site_name', 'Helper') }} is doing.</p></div>
  <div class="seg-r" role="group" aria-label="Date range">
    <button type="button" data-range="7" aria-pressed="false">7 days</button>
    <button type="button" data-range="30" aria-pressed="true">30 days</button>
    <button type="button" data-range="90" aria-pressed="false">90 days</button>
  </div>
</div>

<div class="kpis">
  <button type="button" class="kpi" data-metric="visitors" aria-pressed="false">
    <span class="k-l">Visitors</span><b class="k-v" data-v>0</b><span class="k-d" data-d></span>
    <svg class="spark" viewBox="0 0 120 34" preserveAspectRatio="none" aria-hidden="true"><path data-a></path><polyline data-l></polyline></svg>
    <span class="k-f">All time {{ number_format($totals['visitors']) }}</span>
  </button>
  <button type="button" class="kpi" data-metric="views" aria-pressed="true">
    <span class="k-l">Page views</span><b class="k-v" data-v>0</b><span class="k-d" data-d></span>
    <svg class="spark" viewBox="0 0 120 34" preserveAspectRatio="none" aria-hidden="true"><path data-a></path><polyline data-l></polyline></svg>
    <span class="k-f">All time {{ number_format($totals['views']) }}</span>
  </button>
  <button type="button" class="kpi" data-metric="uses" aria-pressed="false">
    <span class="k-l">Tool uses</span><b class="k-v" data-v>0</b><span class="k-d" data-d></span>
    <svg class="spark" viewBox="0 0 120 34" preserveAspectRatio="none" aria-hidden="true"><path data-a></path><polyline data-l></polyline></svg>
    <span class="k-f">All time {{ number_format($totals['uses']) }}</span>
  </button>
  <a class="kpi" href="{{ route('admin.feedback.index') }}">
    <span class="k-l">Helpful</span><b class="k-v">{{ $helpful['pct'] === null ? '—' : $helpful['pct'].'%' }}</b>
    <span class="k-d">👍 {{ $helpful['yes'] }} · 👎 {{ $helpful['no'] }}</span>
    <span class="k-d">{{ $newFeedback }} new of {{ $feedbackCount }}</span>
    <span class="k-f">Open feedback →</span>
  </a>
</div>

<div class="card chart-card">
  <div class="cc-h">
    <div><div class="cc-t" id="chartTitle">Page views</div><div class="cc-s" id="chartSub"></div></div>
    <button type="button" class="btn ghost sm" id="tblToggle" aria-expanded="false"><i data-lucide="table-2"></i>Table</button>
  </div>
  <div class="chart" id="chart" role="img" aria-label="Chart">
    <svg id="chartSvg" aria-hidden="true"></svg>
    <div class="tip" id="tip" hidden><b></b><span></span></div>
    <div class="chart-empty" id="chartEmpty" hidden><i data-lucide="line-chart"></i><div>No data in this period yet.<br><small>Numbers start counting as people visit.</small></div></div>
  </div>
  <div class="tbl-wrap" id="chartTable" hidden></div>
</div>

<div class="cols2">
  <div class="card">
    <div class="cc-h"><div><div class="cc-t">Most used tools</div><div class="cc-s">All time · click a tool to edit it</div></div><a class="btn ghost sm" href="{{ route('admin.tools.index') }}">All tools</a></div>
    @php $max = max(1, (int) $top->max('views')); @endphp
    <div class="hbars">
      @foreach ($top as $t)
        <a class="hb" href="{{ route('admin.tools.edit', $t) }}" title="{{ $t->name_en }}: {{ number_format($t->views) }} uses">
          <span class="hb-l"><i data-lucide="{{ $t->icon }}"></i>{{ $t->name_en }}</span>
          <span class="hb-t"><i style="width:{{ max(1.5, $t->views / $max * 100) }}%"></i></span>
          <span class="hb-v">{{ number_format($t->views) }}</span>
        </a>
      @endforeach
    </div>
  </div>

  <div class="card">
    <div class="cc-h"><div><div class="cc-t">Was the page helpful?</div><div class="cc-s">Click a row to read those replies</div></div></div>
    @php $hmax = max(1, $helpful['yes'], $helpful['no']); @endphp
    <div class="hbars">
      @foreach ([['1', '👍 Yes', $helpful['yes']], ['0', '👎 No', $helpful['no']]] as [$v, $label, $n])
        <a class="hb" href="{{ route('admin.feedback.index', ['helpful' => $v]) }}" title="{{ $label }}: {{ $n }}">
          <span class="hb-l" style="min-width:64px">{{ $label }}</span>
          <span class="hb-t"><i style="width:{{ $n ? max(1.5, $n / $hmax * 100) : 0 }}%"></i></span>
          <span class="hb-v">{{ $n }}</span>
        </a>
      @endforeach
    </div>
    <div class="cc-h" style="margin-top:22px"><div><div class="cc-t">Top pages</div><div class="cc-s">All time · views and unique visitors</div></div></div>
    @php $pmax = max(1, (int) $topPages->max('views')); @endphp
    <div class="hbars">
      @forelse ($topPages as $p)
        <div class="hb" title="/{{ $p->page }}: {{ number_format($p->views) }} views, {{ number_format($p->visitors) }} visitors">
          <span class="hb-l">/{{ $p->page === 'home' ? '' : $p->page }}</span>
          <span class="hb-t"><i style="width:{{ max(1.5, $p->views / $pmax * 100) }}%"></i></span>
          <span class="hb-v">{{ number_format($p->views) }} · {{ number_format($p->visitors) }}</span>
        </div>
      @empty
        <p class="cap">No visits yet.</p>
      @endforelse
    </div>
    <div class="cc-h" style="margin-top:22px"><div><div class="cc-t">Uses by category</div><div class="cc-s">All time</div></div></div>
    @php $cmax = max(1, (int) $byCategory->max('uses')); @endphp
    <div class="hbars">
      @foreach ($byCategory as $c)
        <div class="hb" title="{{ $c['name'] }}: {{ number_format($c['uses']) }} uses from {{ $c['tools'] }} tools">
          <span class="hb-l">{{ $c['name'] }}</span>
          <span class="hb-t"><i style="width:{{ $c['uses'] ? max(1.5, $c['uses'] / $cmax * 100) : 0 }}%"></i></span>
          <span class="hb-v">{{ number_format($c['uses']) }}</span>
        </div>
      @endforeach
    </div>
  </div>
</div>

<div class="cols2">
  <div class="card flush">
    <div class="card-h"><h2>Latest feedback</h2><a class="btn ghost sm" href="{{ route('admin.feedback.index') }}">View all</a></div>
    <ul class="rows">
      @forelse ($latest as $f)
        <li class="rw"><div class="main"><div class="t">{{ $f->helpful === null ? '💬' : ($f->helpful ? '👍' : '👎') }} <span class="pill">/{{ $f->page }}</span>@if ($f->status === 'new') <span class="pill">New</span>@endif</div><div class="s">{{ $f->comment ?: 'No comment' }}</div></div><div class="cell" style="min-width:0">{{ $f->created_at->diffForHumans(null, true) }}</div></li>
      @empty
        <li class="empty-s"><i data-lucide="message-circle"></i><div>No feedback yet.</div></li>
      @endforelse
    </ul>
  </div>
  <div class="card">
    <h2>Quick actions</h2><p class="cap">{{ $counts['live'] }} of {{ $counts['tools'] }} tools live · {{ $counts['categories'] }} categories · {{ $counts['pages'] }} pages</p>
    <div class="quick">
      <a href="{{ route('admin.tools.create') }}"><i data-lucide="plus"></i>New tool</a>
      <a href="{{ route('admin.menus.index') }}"><i data-lucide="menu"></i>Edit menus</a>
      <a href="{{ route('admin.pages.create') }}"><i data-lucide="file-plus"></i>New page</a>
      @if (auth()->user()->isSuperAdmin())<a href="{{ route('admin.settings.index') }}"><i data-lucide="sliders-horizontal"></i>Home text</a>@endif
      <a href="{{ url('/') }}" target="_blank" rel="noopener"><i data-lucide="globe"></i>Open site</a>
      <button type="button" onclick="document.getElementById('palBtn').click()"><i data-lucide="search"></i>Search…</button>
    </div>
  </div>
</div>

<script>window.DASH = {!! json_encode(['series' => $series], JSON_HEX_TAG) !!};</script>
@endsection

@push('scripts')
<script src="{{ asset('js/admin-dashboard.js') }}?v={{ filemtime(public_path('js/admin-dashboard.js')) }}"></script>
@endpush

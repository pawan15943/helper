<li class="row" data-svc="{{ $s->id }}" @if (isset($show) && !$show($s)) hidden @endif>
  <a href="{{ $s->url() }}">
    <span class="ico" style="--ic:{{ $color }}"><i data-lucide="{{ $icon }}"></i></span>
    <span class="row-text">
      <span class="row-title">{{ $s->t('name') }}@unless ($s->isPublished()) <span class="badge">Draft</span>@endunless</span>
      @if ($sum = $s->t('summary'))<span class="row-sub svc-sub">{{ $sum }}</span>@endif
    </span>
    <i data-lucide="chevron-right" class="chev"></i>
  </a>
</li>

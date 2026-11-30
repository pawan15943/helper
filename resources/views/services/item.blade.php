{{-- one service card on the services list --}}
@php
    $hiC = app()->getLocale() === 'hi';
    $docs = count($s->lines('documents'));
    $other = $hiC ? $s->name_en : $s->name_hi;   // name in the other language
@endphp
<li class="sv-item" data-svc="{{ $s->id }}" @if (isset($show) && !$show($s)) hidden @endif>
  <a href="{{ $s->url() }}" style="--c:{{ $color }}">
    <span class="sv-ic"><i data-lucide="{{ $icon }}"></i></span>
    <span class="sv-txt">
      <span class="sv-name">{{ $s->t('name') }}@unless ($s->isPublished()) <span class="badge">Draft</span>@endunless</span>
      @if ($other && $other !== $s->t('name'))<span class="sv-alt">{{ $other }}</span>@endif
      @if ($sum = $s->t('summary'))<span class="sv-sum">{{ $sum }}</span>@endif
      <span class="sv-tags">
        @if ($docs)<span><i data-lucide="file-check"></i>{{ $docs }} {{ $hiC ? 'दस्तावेज़' : ($docs === 1 ? 'document' : 'documents') }}</span>@endif
        @if ($s->official_url)<span class="ok"><i data-lucide="badge-check"></i>{{ $hiC ? 'आधिकारिक लिंक' : 'Official link' }}</span>@endif
        @if ($s->content_updated_at)<span><i data-lucide="calendar-check"></i>{{ $s->content_updated_at->format('d M Y') }}</span>@endif
      </span>
    </span>
    <span class="sv-go" aria-hidden="true"><i data-lucide="chevron-right"></i></span>
  </a>
</li>

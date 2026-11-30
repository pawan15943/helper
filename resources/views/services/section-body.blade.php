{{-- body of one page section, by type --}}
@php $img = $sec->image; $cap = $sec->t('caption'); @endphp
@switch($sec->type)
  @case('list')
    <ul class="svc-bullets">@foreach ($sec->lines() as $l)<li>{{ $l }}</li>@endforeach</ul>
    @break
  @case('steps')
    <ol class="svc-steps">@foreach ($sec->lines() as $l)<li>{{ $l }}</li>@endforeach</ol>
    @break
  @case('links')
    <ul class="svc-links">
      @foreach ($sec->links() as [$label, $url])
        <li><a href="{{ $url }}" target="_blank" rel="noopener nofollow"><i data-lucide="{{ preg_match('/\.pdf(\?|$)/i', $url) ? 'file-down' : 'external-link' }}"></i><span>{{ $label }}<small>{{ parse_url($url, PHP_URL_HOST) }}</small></span></a></li>
      @endforeach
    </ul>
    @break
  @case('note')
    <div class="svc-note"><i data-lucide="info"></i><div class="svc-prose">{!! $sec->html() !!}</div></div>
    @break
  @default
    <div class="svc-prose">{!! $sec->html() !!}</div>
@endswitch
@if ($img)
  <figure class="svc-fig">
    <a href="{{ asset($img) }}" target="_blank" rel="noopener"><img src="{{ asset($img) }}" alt="{{ $cap ?: $sec->t('title') }}" loading="lazy" decoding="async"></a>
    @if ($cap)<figcaption>{{ $cap }}</figcaption>@endif
  </figure>
@endif

{{-- One calculator input: big label, big box (₹ / % / years), slider, min-max scale and the amount in words.
     $f: id, en, hi, kind (money|pct|num|int|date), pre, suf_en, suf_hi, min, max, step, value, slider (bool), show, help_en, help_hi --}}
@php
  $kind = $f['kind'] ?? 'num';
  $slider = ($f['slider'] ?? true) && $kind !== 'date';
  // Indian grouping (12,34,567) without the intl extension
  $inr = function ($v) { $n = (string) round((float) $v); $neg = str_starts_with($n, '-'); $n = ltrim($n, '-');
    if (strlen($n) > 3) { $last = substr($n, -3); $rest = substr($n, 0, -3); $n = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest).','.$last; }
    return ($neg ? '-' : '').$n; };
  $fmt = fn ($v) => $kind === 'money' ? '₹'.$inr($v) : rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');
  $val = $f['value'] ?? '';
  $shown = $kind === 'money' && $val !== '' ? $inr($val) : $val;
@endphp
<div class="cf" data-field="{{ $f['id'] }}" @isset($f['show']) data-show="{{ $f['show'] }}" @endisset>
  <label class="cf-lbl" for="cf-{{ $f['id'] }}">{{ bi($f['en'], $f['hi']) }}</label>
  <div class="cf-box">
    @if (!empty($f['pre']))<span class="cf-pre" aria-hidden="true">{{ $f['pre'] }}</span>@endif
    @if ($kind === 'date')
      <input id="cf-{{ $f['id'] }}" type="date" data-f="{{ $f['id'] }}" data-kind="date" value="{{ $val }}" @isset($f['max']) max="{{ $f['max'] }}" @endisset>
    @else
      <input id="cf-{{ $f['id'] }}" type="text" inputmode="decimal" autocomplete="off" spellcheck="false" data-f="{{ $f['id'] }}" data-kind="{{ $kind }}" value="{{ $shown }}" data-default="{{ $val }}">
    @endif
    @if (!empty($f['suf_en']))<span class="cf-suf">{{ bi($f['suf_en'], $f['suf_hi'] ?? $f['suf_en']) }}</span>@endif
  </div>
  @if ($slider)
    <input type="range" class="cf-range" data-r="{{ $f['id'] }}" min="{{ $f['min'] }}" max="{{ $f['max'] }}" step="{{ $f['step'] ?? 1 }}" value="{{ $val }}" aria-label="{{ $f['en'] }}" data-hi-aria-label="{{ $f['hi'] }}" tabindex="-1">
    <div class="cf-scale" aria-hidden="true"><span>{{ $fmt($f['min']) }}</span><span>{{ $fmt($f['max']) }}</span></div>
  @endif
  <p class="cf-words" data-words="{{ $f['id'] }}" aria-live="polite"></p>
  @if (!empty($f['help_en']))<p class="cf-help">{{ bi($f['help_en'], $f['help_hi'] ?? $f['help_en']) }}</p>@endif
</div>

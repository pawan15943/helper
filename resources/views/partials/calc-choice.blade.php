{{-- A row of big buttons for a choice (mode, GST rate, compounding…). $c: id, en, hi, value, options [[value, en, hi], …], show --}}
<div class="cf" data-choice-wrap="{{ $c['id'] }}" @isset($c['show']) data-show="{{ $c['show'] }}" @endisset>
  @if (!empty($c['en']))<div class="cf-lbl" id="cl-{{ $c['id'] }}">{{ bi($c['en'], $c['hi']) }}</div>@endif
  <div class="nt-seg full cf-seg" role="group" @if (!empty($c['en'])) aria-labelledby="cl-{{ $c['id'] }}" @endif>
    @foreach ($c['options'] as [$v, $en, $hi])
      <button type="button" data-choice="{{ $c['id'] }}" data-v="{{ $v }}" aria-pressed="{{ (string) $v === (string) $c['value'] ? 'true' : 'false' }}">{{ bi($en, $hi) }}</button>
    @endforeach
  </div>
</div>

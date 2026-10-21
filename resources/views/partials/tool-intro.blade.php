@php $uses = uses_label((int) $tool->views); @endphp
<section class="intro" data-notr aria-label="About this tool">
  <div class="intro-top">
    <span class="intro-pill uses">
      <i data-lucide="{{ $uses ? 'flame' : 'sparkles' }}"></i>
      @if ($uses){{ $uses }}@else{{ bi('Free · no sign-up', 'मुफ़्त · बिना लॉगिन') }}@endif
    </span>
    <span class="intro-pill safe"><i data-lucide="shield-check"></i>{{ bi('Stays on your device', 'आपके डिवाइस पर ही') }}</span>
  </div>
</section>

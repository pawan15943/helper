@php $links = \App\Models\MenuItem::tree('footer'); $cats = nav_categories(); @endphp
<div class="{{ isset($tool) ? 'wrap-wide' : 'wrap' }}" data-notr>
  <footer class="foot">
    <div class="foot-grid">
      <div class="foot-brand">
        <a class="brand" href="{{ url('/') }}"><img src="{{ asset(setting('logo') ?: 'favicon.svg') }}" alt="" height="34" style="width:auto;max-width:140px"><span>{{ setting('site_name', 'Helper') }}</span></a>
        <p class="foot-tag">{{ bset('site_tagline') }}</p>
        <ul class="foot-trust">
          <li><i data-lucide="shield-check"></i>{{ bi('Files stay on your device', 'फ़ाइलें आपके डिवाइस पर ही रहती हैं') }}</li>
          <li><i data-lucide="smartphone"></i>{{ bi('Works on your phone', 'फ़ोन पर पूरा काम') }}</li>
          <li><i data-lucide="badge-indian-rupee"></i>{{ bi('Free, no sign-up', 'मुफ़्त, बिना लॉगिन') }}</li>
        </ul>
      </div>

      @foreach ($cats as $c)
        <nav class="foot-col" aria-label="{{ $c->name_en }}">
          <h4><span class="dot" style="background:{{ $c->color }}"></span>{{ bi($c->name_en, $c->name_hi) }}</h4>
          <ul>
            @foreach ($c->slug === 'calc' ? calc_popular($c->tools) : $c->tools as $t)
              <li><a href="{{ $t->url() }}">{{ bi($t->name_en, $t->name_hi) }}</a></li>
            @endforeach
            @if ($c->slug === 'calc' && $c->tools->count() > 8)
              <li><a class="foot-all" href="{{ url('/') }}#calc">{{ bi('All '.$c->tools->count().' calculators', 'सभी '.$c->tools->count().' कैलकुलेटर') }} →</a></li>
            @endif
          </ul>
        </nav>
      @endforeach

      @if ($links->isNotEmpty())
        <nav class="foot-col" aria-label="Footer">
          <h4><span class="dot" style="background:var(--text-3)"></span>{{ bi('Information', 'जानकारी') }}</h4>
          <ul>
            @foreach ($links as $item)
              <li><a href="{{ $item->href() }}" @if ($item->new_tab) target="_blank" rel="noopener" @endif>{{ bi($item->label_en, $item->label_hi) }}</a></li>
            @endforeach
            @if (setting('contact_email'))<li><a href="mailto:{{ setting('contact_email') }}">{{ setting('contact_email') }}</a></li>@endif
            @if (setting('phone'))<li><a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a></li>@endif
            @if ($wa = preg_replace('/\D/', '', (string) setting('whatsapp')))<li><a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">{{ bi('WhatsApp', 'व्हाट्सऐप') }}</a></li>@endif
            @if (setting('address'))<li style="white-space:pre-line">{{ bset('address') }}</li>@endif
          </ul>
        </nav>
      @endif
    </div>

    <div class="foot-note">
      <i data-lucide="info"></i>
      <p>{{ bset('footer_disclaimer') }}</p>
    </div>

    <div class="foot-bottom">
      <span>{{ bset('copyright') }}</span>
      <a class="to-top" href="#top" onclick="window.scrollTo({top:0,behavior:'smooth'});return false"><i data-lucide="arrow-up"></i>{{ bi('Back to top', 'ऊपर जाएँ') }}</a>
    </div>
  </footer>
</div>

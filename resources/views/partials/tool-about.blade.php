<section id="about" class="about" data-notr>
  <div class="about-card">
    @if (trim((string) $tool->about_en) !== '')
      @if (trim((string) $tool->about_hi) !== '')
        <div data-l="en">{!! $tool->about_en !!}</div>
        <div data-l="hi">{!! $tool->about_hi !!}</div>
      @else
        {!! $tool->about_en !!}
      @endif
    @endif
    <nav class="more-tools" aria-label="More tools">
      <a href="{{ url('/') }}">{{ bi('All tools', 'सभी टूल्स') }}</a>
      @foreach (nav_categories() as $c)
        @foreach ($c->tools as $t)
          @if ($t->id !== $tool->id)
            <a href="{{ $t->url() }}">{{ bi($t->name_en, $t->name_hi) }}</a>
          @endif
        @endforeach
      @endforeach
    </nav>
  </div>
</section>

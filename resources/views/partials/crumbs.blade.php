<nav class="crumbs" aria-label="Breadcrumb" data-notr>
  <a href="{{ url('/') }}">{{ bi('Home', 'होम') }}</a>
  @if ($tool->category)
    <i data-lucide="chevron-right"></i>
    <a href="{{ url('/') }}#{{ $tool->category->slug }}">{{ bi($tool->category->name_en, $tool->category->name_hi) }}</a>
  @endif
  <i data-lucide="chevron-right"></i>
  <span aria-current="page">{{ bi($tool->name_en, $tool->name_hi) }}</span>
</nav>

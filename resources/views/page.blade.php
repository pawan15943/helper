@extends('layouts.site')

@section('content')
<main>
  <article class="doc">
    <h1>{{ bi($page->title_en, $page->title_hi) }}</h1>
    @if (trim((string) $page->body_hi) !== '')
      <div data-l="en">{!! $page->body_en !!}</div>
      <div data-l="hi">{!! $page->body_hi !!}</div>
    @else
      {!! $page->body_en !!}
    @endif
  </article>
</main>
@endsection

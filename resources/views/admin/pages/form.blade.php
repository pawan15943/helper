@extends('admin.layout')
@section('title', $item->exists ? 'Edit page' : 'New page')
@section('content')
<div class="ad-head"><div><h1>{{ $item->exists ? $item->title_en : 'New page' }}</h1><p>Write the page in English and हिन्दी.</p></div><div class="ad-actions"><a class="btn ghost" href="{{ route('admin.pages.index') }}"><i data-lucide="arrow-left"></i>Back</a></div></div>
<form method="post" action="{{ $item->exists ? route('admin.pages.update', $item) : route('admin.pages.store') }}">
  @csrf @if ($item->exists) @method('PUT') @endif
  <div class="card">
    <h2>Page details</h2>
    <div class="grid2" style="margin-top:14px">
      @include('admin.partials.field', ['name' => 'title_en', 'label' => 'Title (English)', 'value' => $item->title_en, 'required' => true])
      @include('admin.partials.field', ['name' => 'title_hi', 'label' => 'Title (हिन्दी)', 'value' => $item->title_hi])
      @include('admin.partials.field', ['name' => 'slug', 'label' => 'URL slug', 'value' => $item->slug, 'required' => true, 'help' => 'Opens at /your-slug'])
      <div></div>
      @include('admin.partials.field', ['name' => 'meta_desc_en', 'label' => 'SEO description (English)', 'type' => 'plain', 'rows' => 2, 'value' => $item->meta_desc_en])
      @include('admin.partials.field', ['name' => 'meta_desc_hi', 'label' => 'SEO description (हिन्दी)', 'type' => 'plain', 'rows' => 2, 'value' => $item->meta_desc_hi])
    </div>
  </div>
  <div class="card">
    <h2>Content</h2><p class="cap">Simple HTML such as &lt;h2&gt;, &lt;p&gt;, &lt;ul&gt;. Styling is automatic in light and dark.</p>
    @include('admin.partials.field', ['name' => 'body_en', 'label' => 'English', 'type' => 'textarea', 'rows' => 14, 'value' => $item->body_en])
    @include('admin.partials.field', ['name' => 'body_hi', 'label' => 'हिन्दी', 'type' => 'textarea', 'rows' => 14, 'value' => $item->body_hi])
  </div>
  <div class="card"><label class="chk" style="margin:0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active))> Live on the site</label></div>
  <div class="savebar"><span>Changes appear on the site immediately.</span><button class="btn"><i data-lucide="check"></i>Save page</button></div>
</form>
@endsection

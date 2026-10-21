@extends('admin.layout')
@section('title', $item->exists ? 'Edit category' : 'New category')
@section('content')
<div class="ad-head"><div><h1>{{ $item->exists ? $item->name_en : 'New category' }}</h1><p>Categories group tools on the home page, menus and footer.</p></div><div class="ad-actions"><a class="btn ghost" href="{{ route('admin.categories.index') }}"><i data-lucide="arrow-left"></i>Back</a></div></div>
<form method="post" action="{{ $item->exists ? route('admin.categories.update', $item) : route('admin.categories.store') }}">
  @csrf @if ($item->exists) @method('PUT') @endif
  <div class="card">
    <div class="grid2">
      @include('admin.partials.field', ['name' => 'name_en', 'label' => 'Name (English)', 'value' => $item->name_en, 'required' => true])
      @include('admin.partials.field', ['name' => 'name_hi', 'label' => 'Name (हिन्दी)', 'value' => $item->name_hi])
      @include('admin.partials.field', ['name' => 'slug', 'label' => 'Slug', 'value' => $item->slug, 'required' => true, 'help' => 'Letters, numbers, dashes. Used for the home filter, e.g. #photo'])
      @include('admin.partials.field', ['name' => 'emoji', 'label' => 'Emoji', 'value' => $item->emoji])
      @include('admin.partials.field', ['name' => 'color', 'label' => 'Colour', 'type' => 'color', 'value' => $item->color])
      @include('admin.partials.field', ['name' => 'sort', 'label' => 'Order', 'type' => 'number', 'value' => $item->sort])
    </div>
    <label class="chk" style="margin:0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active))> Visible on the site</label>
  </div>
  <div class="savebar"><span>Changes appear on the site immediately.</span><button class="btn"><i data-lucide="check"></i>Save</button></div>
</form>
@endsection

@extends('admin.layout')
@section('title', $item->exists ? 'Edit service category' : 'New service category')
@section('content')
<div class="ad-head"><div><h1>{{ $item->exists ? $item->name_en : 'New service category' }}</h1><p>Groups services on the e-Mitra list.</p></div><div class="ad-actions"><a class="btn ghost" href="{{ route('admin.service-categories.index') }}"><i data-lucide="arrow-left"></i>Back</a></div></div>
<form method="post" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.service-categories.update', $item) : route('admin.service-categories.store') }}">
  @csrf @if ($item->exists) @method('PUT') @endif
  <div class="card">
    <div class="grid2">
      @include('admin.partials.field', ['name' => 'name_en', 'label' => 'Name (English)', 'value' => $item->name_en, 'required' => true])
      @include('admin.partials.field', ['name' => 'name_hi', 'label' => 'Name (हिन्दी)', 'value' => $item->name_hi])
      @include('admin.partials.field', ['name' => 'slug', 'label' => 'Slug', 'value' => $item->slug, 'required' => true])
      @include('admin.partials.field', ['name' => 'icon', 'label' => 'Icon (Lucide name)', 'value' => $item->icon, 'required' => true, 'help' => 'e.g. file-badge, id-card, users — see lucide.dev/icons'])
      @include('admin.partials.field', ['name' => 'color', 'label' => 'Colour', 'type' => 'color', 'value' => $item->color, 'help' => 'Banner background and card icons'])
      @include('admin.partials.field', ['name' => 'desc_en', 'label' => 'One line on the banner (English)', 'type' => 'plain', 'rows' => 2, 'value' => $item->desc_en])
      @include('admin.partials.field', ['name' => 'desc_hi', 'label' => 'One line on the banner (हिन्दी)', 'type' => 'plain', 'rows' => 2, 'value' => $item->desc_hi])
    </div>
  </div>
  <div class="card">
    <h2>Banner image</h2>
    <p class="cap">Pick a built-in illustration, or upload your own photo (JPG, PNG or WebP, up to 1 MB, wide like 1200 × 500). Use only images you have the right to use.</p>
    <div style="border-radius:18px;overflow:hidden;margin-bottom:16px;max-width:560px;aspect-ratio:12/5;position:relative;background:linear-gradient(135deg,{{ $item->color ?: '#0a84ff' }},color-mix(in srgb,{{ $item->color ?: '#0a84ff' }} 55%,#000))">
      <img src="{{ $item->bannerUrl() }}" alt="Current banner" style="position:absolute;{{ $item->bannerIsPhoto() ? 'inset:0;width:100%;height:100%;object-fit:cover' : 'right:0;bottom:0;height:100%' }}">
    </div>
    <div class="grid2">
      @include('admin.partials.field', ['name' => 'art', 'label' => 'Built-in illustration', 'type' => 'select', 'options' => ['' => '— keep current —'] + \App\Models\ServiceCategory::ARTS, 'value' => $item->bannerIsPhoto() ? '' : $item->banner])
      <div class="f"><label for="f_banner_file">Upload a photo</label><input id="f_banner_file" type="file" name="banner_file" accept="image/jpeg,image/png,image/webp"></div>
    </div>
    @if ($item->bannerIsPhoto())<label class="chk" style="margin:0"><input type="checkbox" name="remove_photo" value="1"> Remove the uploaded photo and use the illustration chosen above</label>@endif
  </div>
  <div class="card">
    <label class="chk" style="margin:0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active))> Visible on the site</label>
  </div>
  <div class="savebar"><span>Changes appear on the site immediately.</span><button class="btn"><i data-lucide="check"></i>Save</button></div>
</form>
@endsection

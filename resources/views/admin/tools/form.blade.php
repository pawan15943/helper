@extends('admin.layout')
@section('title', $item->exists ? 'Edit tool' : 'New tool')
@section('content')
<div class="ad-head"><div><h1>{{ $item->exists ? $item->name_en : 'New tool' }}</h1><p>{{ $item->exists ? 'Edit this tool. Changes appear on the site immediately.' : 'Create a tool page entry.' }}</p></div>
  <div class="ad-actions">@if ($item->exists && $item->is_active)<a class="btn soft" href="{{ $item->url() }}" target="_blank" rel="noopener"><i data-lucide="external-link"></i>View</a>@endif<a class="btn ghost" href="{{ route('admin.tools.index') }}"><i data-lucide="arrow-left"></i>Back</a></div></div>
<form method="post" action="{{ $item->exists ? route('admin.tools.update', $item) : route('admin.tools.store') }}">
  @csrf @if ($item->exists) @method('PUT') @endif

  <div class="card">
    <h2>Basics</h2>
    <div class="grid2">
      @include('admin.partials.field', ['name' => 'name_en', 'label' => 'Name (English)', 'value' => $item->name_en, 'required' => true])
      @include('admin.partials.field', ['name' => 'name_hi', 'label' => 'Name (हिन्दी)', 'value' => $item->name_hi])
      @include('admin.partials.field', ['name' => 'slug', 'label' => 'URL slug', 'value' => $item->slug, 'required' => true, 'help' => 'Page opens at /your-slug'])
      @include('admin.partials.field', ['name' => 'view', 'label' => 'Tool engine (code)', 'type' => 'select', 'value' => $item->view, 'options' => ['' => '— none (page will not open) —'] + $views->mapWithKeys(fn ($v) => [$v => $v])->all(), 'help' => 'Each engine is a Blade file in resources/views/tools. New engines need a developer.'])
      @include('admin.partials.field', ['name' => 'category_id', 'label' => 'Category', 'type' => 'select', 'value' => $item->category_id, 'options' => ['' => '— none —'] + $categories->pluck('name_en', 'id')->all()])
      @include('admin.partials.field', ['name' => 'icon', 'label' => 'Icon (Lucide name)', 'value' => $item->icon, 'required' => true, 'help' => 'e.g. camera, file-text, keyboard — see lucide.dev/icons'])
      @include('admin.partials.field', ['name' => 'color', 'label' => 'Colour (optional, overrides category)', 'type' => 'color', 'value' => $item->color ?: '#0a84ff'])
      @include('admin.partials.field', ['name' => 'sort', 'label' => 'Order', 'type' => 'number', 'value' => $item->sort])
    </div>
    <label class="chk" style="margin:0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active))> Live on the site</label>
  </div>

  <div class="card">
    <h2>Menu and home list text</h2>
    <div class="grid2">
      @include('admin.partials.field', ['name' => 'menu_sub_en', 'label' => 'Menu small line (English)', 'value' => $item->menu_sub_en])
      @include('admin.partials.field', ['name' => 'menu_sub_hi', 'label' => 'Menu small line (हिन्दी)', 'value' => $item->menu_sub_hi])
      @include('admin.partials.field', ['name' => 'desc_en', 'label' => 'Home list description (English)', 'value' => $item->desc_en])
      @include('admin.partials.field', ['name' => 'desc_hi', 'label' => 'Home list description (हिन्दी)', 'value' => $item->desc_hi])
      @include('admin.partials.field', ['name' => 'badge_en', 'label' => 'Badge (English)', 'value' => $item->badge_en, 'help' => 'Small tag like New / Online'])
      @include('admin.partials.field', ['name' => 'badge_hi', 'label' => 'Badge (हिन्दी)', 'value' => $item->badge_hi])
      @include('admin.partials.field', ['name' => 'search_keywords', 'label' => 'Search keywords', 'value' => $item->search_keywords, 'class' => '', 'help' => 'Extra words the home search should match (both languages)'])
    </div>
  </div>

  <div class="card">
    <h2>Featured tile on home</h2>
    <label class="chk"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $item->is_featured))> Show in “Most used”</label>
    <div class="grid2">
      @include('admin.partials.field', ['name' => 'tile_title_en', 'label' => 'Tile title (English)', 'value' => $item->tile_title_en])
      @include('admin.partials.field', ['name' => 'tile_title_hi', 'label' => 'Tile title (हिन्दी)', 'value' => $item->tile_title_hi])
      @include('admin.partials.field', ['name' => 'tile_desc_en', 'label' => 'Tile text (English)', 'value' => $item->tile_desc_en])
      @include('admin.partials.field', ['name' => 'tile_desc_hi', 'label' => 'Tile text (हिन्दी)', 'value' => $item->tile_desc_hi])
      @include('admin.partials.field', ['name' => 'featured_sort', 'label' => 'Tile order', 'type' => 'number', 'value' => $item->featured_sort])
    </div>
  </div>

  <div class="card">
    <h2>SEO</h2>
    <div class="snip-h">How it may look in Google (English)</div>
    <div class="snip" id="snip"><div class="u" data-u></div><div class="t" data-t></div><div class="d" data-d></div></div>
    <div class="grid2">
      @include('admin.partials.field', ['name' => 'meta_title_en', 'label' => 'Page title (English)', 'value' => $item->meta_title_en])
      @include('admin.partials.field', ['name' => 'meta_title_hi', 'label' => 'Page title (हिन्दी)', 'value' => $item->meta_title_hi])
      @include('admin.partials.field', ['name' => 'meta_desc_en', 'label' => 'Description (English)', 'type' => 'plain', 'rows' => 3, 'value' => $item->meta_desc_en])
      @include('admin.partials.field', ['name' => 'meta_desc_hi', 'label' => 'Description (हिन्दी)', 'type' => 'plain', 'rows' => 3, 'value' => $item->meta_desc_hi])
      @include('admin.partials.field', ['name' => 'meta_keywords', 'label' => 'Keywords', 'type' => 'plain', 'rows' => 2, 'value' => $item->meta_keywords])
      @include('admin.partials.field', ['name' => 'og_image', 'label' => 'Share image URL', 'type' => 'url', 'value' => $item->og_image])
    </div>
    @include('admin.partials.field', ['name' => 'schema_json', 'label' => 'Structured data (JSON list: WebApplication, Breadcrumb, FAQ…)', 'type' => 'textarea', 'rows' => 8, 'value' => $item->schema_json])
  </div>

  <div class="card">
    <h2>About / FAQ section (shown under the tool)</h2>
    <p style="color:var(--text-2);margin-top:0">Simple HTML: &lt;h2&gt; &lt;h3&gt; &lt;p&gt; &lt;ul&gt;&lt;li&gt; &lt;strong&gt;. Styling is automatic (light and dark).</p>
    @include('admin.partials.field', ['name' => 'about_en', 'label' => 'English', 'type' => 'textarea', 'rows' => 12, 'value' => $item->about_en])
    @include('admin.partials.field', ['name' => 'about_hi', 'label' => 'हिन्दी', 'type' => 'textarea', 'rows' => 12, 'value' => $item->about_hi])
  </div>

  <div class="savebar"><span>Changes appear on the site immediately.</span><button class="btn"><i data-lucide="check"></i>Save tool</button></div>
</form>
@endsection

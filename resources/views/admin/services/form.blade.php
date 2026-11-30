@extends('admin.layout')
@section('title', $item->exists ? 'Edit service' : 'New service')
@section('content')
@php
    $pair = function ($field, $label, $type = 'plain', $rows = 3, $help = null) use ($item) {
        return view('admin.services.pair', compact('item', 'field', 'label', 'type', 'rows', 'help'))->render();
    };
    $catOptions = ['' => '— none —'] + $categories->pluck('name_en', 'id')->all();
@endphp
<div class="ad-head">
  <div><h1>{{ $item->exists ? $item->name_en : 'New service' }}</h1>
    <p>English on the left, हिन्दी on the right — check both side by side before publishing.</p></div>
  <div class="ad-actions">
    <a class="btn ghost" href="{{ route('admin.services.index') }}"><i data-lucide="arrow-left"></i>Back</a>
    @if ($item->exists)
      <a class="btn ghost" href="{{ $item->url('en') }}" target="_blank" rel="noopener"><i data-lucide="eye"></i>English page</a>
      <a class="btn ghost" href="{{ $item->url('hi') }}" target="_blank" rel="noopener"><i data-lucide="eye"></i>हिन्दी page</a>
    @endif
  </div>
</div>

@if (!empty($issues))
  <div class="card" style="box-shadow:0 0 0 1.5px #ff9500">
    <h2><i data-lucide="book-a" style="width:18px;height:18px;vertical-align:-3px;color:#ff9500"></i> Glossary check</h2>
    <p class="cap">Official terms should read the same on every page. <a href="{{ route('admin.glossary.index') }}">Open the glossary</a></p>
    <ul style="margin:0;padding-left:20px">@foreach ($issues as $i)<li>{{ $i }}</li>@endforeach</ul>
  </div>
@endif

<form method="post" enctype="multipart/form-data" class="lv" data-view="both" id="svcForm" action="{{ $item->exists ? route('admin.services.update', $item) : route('admin.services.store') }}">
  @csrf @if ($item->exists) @method('PUT') @endif

  {{-- language switch: write one language at a time, or both side by side --}}
  <div class="lang-bar" role="tablist" aria-label="Language">
    <button type="button" role="tab" data-view-btn="en">English <em data-empty="en"></em></button>
    <button type="button" role="tab" data-view-btn="hi">हिन्दी <em data-empty="hi"></em></button>
    <button type="button" role="tab" data-view-btn="both" aria-selected="true"><i data-lucide="columns-2"></i>Side by side</button>
    <span class="lang-tip">Empty Hindi fields fall back to English on the Hindi page.</span>
  </div>

  <div class="card">
    <h2>Basics</h2>
    <div class="grid2 pair">
      <div data-lang="en">@include('admin.partials.field', ['name' => 'name_en', 'label' => 'Service name — English', 'value' => $item->name_en, 'required' => true])</div>
      <div data-lang="hi">@include('admin.partials.field', ['name' => 'name_hi', 'label' => 'सेवा का नाम — हिन्दी', 'value' => $item->name_hi])</div>
    </div>
    <div class="grid2">
      @include('admin.partials.field', ['name' => 'slug', 'label' => 'URL slug', 'value' => $item->slug, 'required' => true, 'help' => 'Hinglish works best, e.g. jati-praman-patra → /services/jati-praman-patra and /hi/services/jati-praman-patra'])
      @include('admin.partials.field', ['name' => 'service_category_id', 'label' => 'Category', 'type' => 'select', 'options' => $catOptions, 'value' => $item->service_category_id])
      @include('admin.partials.field', ['name' => 'aliases', 'label' => 'Other names people search for', 'value' => $item->aliases, 'help' => 'Comma separated, any language: caste certificate, jati praman patra, जाति प्रमाण पत्र'])
      @include('admin.partials.field', ['name' => 'sort', 'label' => 'Order in the list', 'type' => 'number', 'value' => $item->sort ?? 0])
      @include('admin.partials.field', ['name' => 'official_url', 'label' => 'Official link (apply / source)', 'type' => 'url', 'value' => $item->official_url, 'help' => 'Always link the official source.'])
      @include('admin.partials.field', ['name' => 'source_name', 'label' => 'Source name (credit line)', 'value' => $item->source_name, 'help' => 'e.g. e-Mitra portal, Govt of Rajasthan'])
    </div>
  </div>

  <div class="card">
    <h2>Top of the page</h2>
    <p class="cap">Intro, the document checklist and the quick facts. One document per line.</p>
    {!! $pair('summary', 'Intro (2–3 lines)', 'plain', 3) !!}
    {!! $pair('documents', 'Documents needed (one per line)', 'plain', 8) !!}
    {!! $pair('fees', 'Fees', 'plain', 2) !!}
    {!! $pair('time', 'Time taken', 'plain', 2) !!}
    {!! $pair('meta_desc', 'Google description (optional, ~155 characters)', 'plain', 2) !!}
  </div>

  @php
      // after a failed save, show what was typed; otherwise the saved sections
      $secs = old('sections') !== null
          ? collect(old('sections'))->map(fn ($row) => new \App\Models\ServiceSection(array_intersect_key($row, array_flip(['type', 'title_en', 'title_hi', 'body_en', 'body_hi', 'group_en', 'group_hi', 'caption_en', 'caption_hi']))))
              ->each(function ($sec, $k) use ($item) { $row = old("sections.$k"); if (!empty($row['id'])) { $sec->id = (int) $row['id']; $sec->image = $item->sections->firstWhere('id', $sec->id)?->image; } })
          : $item->sections->keyBy(fn ($sec) => 'e'.$sec->id);
  @endphp
  <div class="card" id="sections">
    <h2>Page sections</h2>
    <p class="cap">Build the guide like an article: Benefits, Who can apply, How to apply (tabs: Online · e-Mitra · Tehsil), Check status… Each section can have a screenshot.</p>
    <div class="sec-list" data-sections>
      @foreach ($secs as $k => $sec)
        @include('admin.services.section-block', ['k' => $k, 'sec' => $sec])
      @endforeach
    </div>
    <div class="sec-add">
      <span>Add a section:</span>
      @foreach (\App\Models\ServiceSection::TYPES as $tk => $tl)
        <button type="button" class="btn ghost sm" data-add="{{ $tk }}"><i data-lucide="plus"></i>{{ $tl }}</button>
      @endforeach
    </div>
    <template id="secTpl">@include('admin.services.section-block', ['k' => '__KEY__', 'sec' => new \App\Models\ServiceSection(['type' => 'text'])])</template>
  </div>

  <div class="card" id="review">
    <h2>Review and publish</h2>
    <p class="cap">Nothing goes live until a person has checked both languages.</p>
    <div class="grid2">
      @include('admin.partials.field', ['name' => 'hi_origin', 'label' => 'Where the Hindi text comes from', 'type' => 'select', 'options' => \App\Models\Service::HI_ORIGINS, 'value' => $item->hi_origin])
      @include('admin.partials.field', ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['draft' => 'Draft (only admins can see it)', 'published' => 'Live on the site'], 'value' => $item->status])
    </div>
    <label class="chk"><input type="checkbox" name="en_reviewed" value="1" @checked(old('en_reviewed', $item->en_reviewed))> English checked against the official source</label>
    <label class="chk"><input type="checkbox" name="hi_reviewed" value="1" @checked(old('hi_reviewed', $item->hi_reviewed))> हिन्दी checked (official terms, same meaning as English)</label>
    @if ($item->isPublished())
      <label class="chk" style="margin:0"><input type="checkbox" name="bump_date" value="1" checked> Change the public “Last updated” date if the content changed (untick for a small typo fix)</label>
    @endif
    @if ($item->reviewed_at)<p class="cap" style="margin:12px 0 0">Last checked {{ $item->reviewed_at->format('d M Y, H:i') }}@if ($item->content_updated_at) · public date {{ $item->content_updated_at->format('d M Y') }}@endif</p>@endif
  </div>

  <div class="savebar"><span>{{ $item->isPublished() ? 'This page is live — changes show at once.' : 'Drafts are visible only to admins.' }}</span><span style="display:flex;gap:8px">@if ($item->exists && !$item->isPublished())<button class="btn ghost" name="publish_now" value="1" onclick="return confirm('Publish this page?\n\nOnly continue if you checked the English and the Hindi against the official source. This marks both as checked.')"><i data-lucide="upload"></i>Save &amp; publish</button>@endif<button class="btn"><i data-lucide="check"></i>Save service</button></span></div>
</form>

@if ($item->exists)
  {{-- FAQ answers --}}
  <div class="card" id="faq" style="margin-top:26px">
    <h2>FAQ on this page</h2>
    <p class="cap">Answers to visitor questions. Published ones show on the page and in Google (FAQ schema).
      @if ($item->questions->isNotEmpty())<a href="{{ route('admin.questions.index', ['service' => $item->id]) }}"><b>{{ $item->questions->count() }} new {{ $item->questions->count() === 1 ? 'question' : 'questions' }} waiting</b></a>@endif</p>
    @foreach ($item->answers as $a)
      <details class="svc-ans" style="border-top:0.5px solid var(--sep);padding:10px 0">
        <summary style="cursor:pointer;font-weight:600">{{ $a->question_en }} @if ($a->is_published)<span class="pill ok">Live</span>@else<span class="pill">Hidden</span>@endif @if (!$a->question_hi || !$a->answer_hi)<span class="pill orange">No Hindi</span>@endif</summary>
        <form method="post" action="{{ route('admin.answers.update', $a) }}" style="margin-top:12px">@csrf @method('PUT')
          @include('admin.services.answer-fields', ['a' => $a])
          <div style="display:flex;gap:8px;justify-content:flex-end"><button class="btn sm"><i data-lucide="check"></i>Save answer</button></div>
        </form>
        <form method="post" action="{{ route('admin.answers.destroy', $a) }}" data-title="Delete this answer?" data-confirm="It disappears from the page. Linked questions go back to the inbox." style="margin-top:6px">@csrf @method('DELETE')<button class="btn ghost sm"><i data-lucide="trash-2"></i>Delete</button></form>
      </details>
    @endforeach
    <details style="border-top:0.5px solid var(--sep);padding:12px 0 0" @if ($item->answers->isEmpty()) open @endif>
      <summary style="cursor:pointer;font-weight:600;color:var(--accent)">+ Add a FAQ answer</summary>
      <form method="post" action="{{ route('admin.services.answers.store', $item) }}" style="margin-top:12px">@csrf
        @include('admin.services.answer-fields', ['a' => new \App\Models\Answer(['is_published' => true])])
        <div style="display:flex;justify-content:flex-end"><button class="btn sm"><i data-lucide="plus"></i>Add answer</button></div>
      </form>
    </details>
  </div>

  {{-- videos --}}
  <div class="card" id="videos">
    <h2>Official videos</h2>
    <p class="cap">Paste a YouTube link from an official channel. Videos are embedded, never copied to this server.</p>
    @if ($item->videos->isNotEmpty())
      <ul class="rows" style="margin-bottom:14px">
        @foreach ($item->videos as $v)
          <li class="rw" style="padding-left:0;padding-right:0">
            <img src="https://i.ytimg.com/vi/{{ $v->youtube_id }}/default.jpg" alt="" width="80" height="60" style="border-radius:8px;object-fit:cover">
            <div class="main"><div class="t">{{ $v->title_en ?: $v->title_hi ?: $v->youtube_id }} @if ($v->status !== 'approved')<span class="pill orange">{{ ucfirst($v->status) }}</span>@endif</div>
              <div class="s">{{ $v->channel }} · <a href="https://www.youtube.com/watch?v={{ $v->youtube_id }}" target="_blank" rel="noopener">youtube.com/watch?v={{ $v->youtube_id }}</a></div></div>
            <div class="acts"><form method="post" action="{{ route('admin.videos.destroy', $v) }}" data-title="Remove this video?" data-confirm="It disappears from the page.">@csrf @method('DELETE')<button class="icon-b del" title="Remove"><i data-lucide="trash-2"></i></button></form></div>
          </li>
        @endforeach
      </ul>
    @endif
    <form method="post" action="{{ route('admin.services.videos.store', $item) }}">@csrf
      <div class="grid2">
        @include('admin.partials.field', ['name' => 'youtube', 'label' => 'YouTube link', 'value' => '', 'required' => true])
        @include('admin.partials.field', ['name' => 'channel', 'label' => 'Channel name', 'value' => ''])
        @include('admin.partials.field', ['name' => 'title_en', 'label' => 'Title (English)', 'value' => ''])
        @include('admin.partials.field', ['name' => 'title_hi', 'label' => 'Title (हिन्दी)', 'value' => ''])
      </div>
      <div style="display:flex;justify-content:flex-end"><button class="btn sm"><i data-lucide="plus"></i>Add video</button></div>
    </form>
  </div>

  <div class="card" style="box-shadow:0 0 0 1px rgba(255,59,48,.35)">
    <h2>Delete service</h2><p class="cap">Removes the page, its FAQ, videos and questions.</p>
    <form method="post" action="{{ route('admin.services.destroy', $item) }}" data-title="Delete “{{ $item->name_en }}”?" data-confirm="The page, its FAQ, videos and questions are deleted.">@csrf @method('DELETE')<button class="btn danger sm"><i data-lucide="trash-2"></i>Delete service</button></form>
  </div>
@endif
@endsection

@push('scripts')
<script src="{{ asset('js/admin-services.js') }}?v={{ filemtime(public_path('js/admin-services.js')) }}"></script>
@endpush

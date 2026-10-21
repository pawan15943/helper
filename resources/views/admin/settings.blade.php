@extends('admin.layout')
@section('title', 'Site settings')
@section('content')
@php
  $names = ['general' => ['General', 'Logo, name, contact details and footer text.'], 'home' => ['Home page text', 'The words visitors see on the home page.'], 'seo' => ['SEO', 'How the site appears in search and when shared.'], 'code' => ['Custom code', 'Analytics or verification tags. Only add code you trust.']];
  $one = ['phone', 'whatsapp', 'contact_email', 'og_image', 'canonical_base', 'show_visitor_count', 'head_code', 'footer_code'];
@endphp
<div class="ad-head"><div><h1>Site settings</h1><p>Each text has an English box and a हिन्दी box.</p></div></div>
<form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">@csrf @method('PUT')
  @foreach ($groups as $g => $rows)
  <div class="card">
    <h2>{{ $names[$g][0] ?? ucfirst($g) }}</h2><p class="cap">{{ $names[$g][1] ?? '' }}</p>
    @foreach ($rows as $s)
      @php $single = in_array($s->key, $one, true); $area = $s->type === 'textarea'; @endphp
      <div class="srow">
        <label>{{ $s->label ?: $s->key }}</label>
        <div class="pair {{ $single ? 'one' : '' }}">
          @if ($s->type === 'image')
            <div class="img-set">
              @if ($s->value_en)<img src="{{ asset($s->value_en) }}" alt="Current {{ $s->label }}" style="height:48px;width:auto;max-width:160px;border-radius:8px;background:var(--field);padding:4px">@endif
              <input type="file" name="img[{{ $s->key }}]" accept=".png,.svg,.webp,image/png,image/svg+xml,image/webp">
              @if ($s->value_en)<label style="display:inline-flex;gap:6px;align-items:center;font-weight:400"><input type="checkbox" name="remove[{{ $s->key }}]" value="1"> Remove (use the default icon)</label>@endif
              @error("img.{$s->key}")<span class="help" style="color:#ff3b30">{{ $message }}</span>@enderror
            </div>
          @elseif ($area)
            <textarea name="s[{{ $s->key }}][en]" rows="3" placeholder="English">{{ old("s.{$s->key}.en", $s->value_en) }}</textarea>
            @unless ($single)<textarea name="s[{{ $s->key }}][hi]" rows="3" placeholder="हिन्दी">{{ old("s.{$s->key}.hi", $s->value_hi) }}</textarea>@endunless
          @else
            <input type="{{ in_array($s->type, ['email', 'url']) ? $s->type : 'text' }}" name="s[{{ $s->key }}][en]" value="{{ old("s.{$s->key}.en", $s->value_en) }}" placeholder="English">
            @unless ($single)<input type="text" name="s[{{ $s->key }}][hi]" value="{{ old("s.{$s->key}.hi", $s->value_hi) }}" placeholder="हिन्दी">@endunless
          @endif
        </div>
      </div>
    @endforeach
  </div>
  @endforeach
  <div class="savebar"><span>Changes appear on the site immediately.</span><button class="btn"><i data-lucide="check"></i>Save settings</button></div>
</form>
@endsection

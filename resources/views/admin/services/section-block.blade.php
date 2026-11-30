{{-- one page section in the editor. $k = form key, $sec = ServiceSection (may be new / from old input) --}}
@php
    $types = \App\Models\ServiceSection::TYPES;
    $n = "sections[$k]";
    $hint = ['text' => 'Paragraphs. Leave an empty line between paragraphs. Simple HTML (<b>, <a href>) works.',
             'list' => 'One point per line.', 'steps' => 'One step per line — numbers are added automatically.',
             'links' => 'One per line:  Label | https://link  (official forms, portals)', 'note' => 'A short highlighted tip or warning.'];
@endphp
<div class="sec-block" data-section data-type="{{ $sec->type }}">
  <div class="sec-bar">
    <span class="grip-n" data-num></span>
    <select name="{{ $n }}[type]" data-type-select aria-label="Section type">
      @foreach ($types as $tk => $tl)<option value="{{ $tk }}" @selected($sec->type === $tk)>{{ $tl }}</option>@endforeach
    </select>
    <span class="sec-sum" data-summary>{{ $sec->title_en ?: $sec->title_hi }}</span>
    <button type="button" class="icon-b" data-move="-1" title="Move up"><i data-lucide="arrow-up"></i></button>
    <button type="button" class="icon-b" data-move="1" title="Move down"><i data-lucide="arrow-down"></i></button>
    <button type="button" class="icon-b" data-collapse title="Fold / unfold"><i data-lucide="chevrons-up-down"></i></button>
    <button type="button" class="icon-b del" data-remove title="Remove section"><i data-lucide="trash-2"></i></button>
  </div>
  <div class="sec-body">
    @if ($sec->id)<input type="hidden" name="{{ $n }}[id]" value="{{ $sec->id }}">@endif
    <div class="grid2 pair">
      <div data-lang="en" class="f"><label>Heading — English</label><input type="text" name="{{ $n }}[title_en]" value="{{ $sec->title_en }}" data-title-input></div>
      <div data-lang="hi" class="f"><label>Heading — हिन्दी</label><input type="text" name="{{ $n }}[title_hi]" value="{{ $sec->title_hi }}"></div>
    </div>
    <div class="grid2 pair">
      <div data-lang="en" class="f"><label>Content — English</label><textarea class="plain" rows="6" name="{{ $n }}[body_en]">{{ $sec->body_en }}</textarea></div>
      <div data-lang="hi" class="f"><label>Content — हिन्दी</label><textarea class="plain" rows="6" name="{{ $n }}[body_hi]">{{ $sec->body_hi }}</textarea></div>
    </div>
    <p class="help sec-hint">@foreach ($hint as $tk => $h)<span data-hint="{{ $tk }}">{{ $h }}</span>@endforeach</p>

    <details class="sec-more" @if ($sec->group_en || $sec->image) open @endif>
      <summary>Tabs and picture (optional)</summary>
      <div class="grid2 pair">
        <div data-lang="en" class="f"><label>Tab group — English</label><input type="text" name="{{ $n }}[group_en]" value="{{ $sec->group_en }}" placeholder="e.g. How to apply"><span class="help">Sections next to each other with the same group show as tabs; each heading becomes a tab.</span></div>
        <div data-lang="hi" class="f"><label>Tab group — हिन्दी</label><input type="text" name="{{ $n }}[group_hi]" value="{{ $sec->group_hi }}" placeholder="जैसे: आवेदन कैसे करें"></div>
      </div>
      <div class="sec-img">
        @if ($sec->image)
          <img src="{{ asset($sec->image) }}" alt="" loading="lazy">
          <label class="chk" style="margin:0"><input type="checkbox" name="{{ $n }}[remove_image]" value="1"> Remove picture</label>
        @endif
        <div class="f" style="margin:0"><label>{{ $sec->image ? 'Replace picture' : 'Picture / screenshot' }} (JPG, PNG, WebP · 1 MB)</label><input type="file" name="{{ $n }}[image_file]" accept="image/jpeg,image/png,image/webp"></div>
      </div>
      <div class="grid2 pair">
        <div data-lang="en" class="f"><label>Picture caption — English</label><input type="text" name="{{ $n }}[caption_en]" value="{{ $sec->caption_en }}"></div>
        <div data-lang="hi" class="f"><label>Picture caption — हिन्दी</label><input type="text" name="{{ $n }}[caption_hi]" value="{{ $sec->caption_hi }}"></div>
      </div>
    </details>
  </div>
</div>

<div class="grid2">
  @include('admin.partials.field', ['name' => 'location', 'label' => 'Where', 'type' => 'select', 'value' => $item->location, 'options' => $locations])
  @include('admin.partials.field', ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'value' => $item->type, 'options' => ['link' => 'Link', 'tools' => 'All tools (auto dropdown / sheet)', 'dropdown' => 'Dropdown with sub-links (header)']])
  @include('admin.partials.field', ['name' => 'label_en', 'label' => 'Label (English)', 'value' => $item->label_en, 'required' => true])
  @include('admin.partials.field', ['name' => 'label_hi', 'label' => 'Label (हिन्दी)', 'value' => $item->label_hi])
  @include('admin.partials.field', ['name' => 'url', 'label' => 'Link', 'value' => $item->url, 'help' => 'e.g. /privacy, /#pdf, or https://…  (not needed for tools / dropdown)'])
  @include('admin.partials.field', ['name' => 'parent_id', 'label' => 'Put under (header dropdown)', 'type' => 'select', 'value' => $item->parent_id, 'options' => ['' => '— top level —'] + $parents->pluck('label_en', 'id')->all(), 'help' => 'Sub-links always belong to the header menu'])
  @include('admin.partials.field', ['name' => 'sub_en', 'label' => 'Small line (English, sub-links)', 'value' => $item->sub_en])
  @include('admin.partials.field', ['name' => 'sub_hi', 'label' => 'Small line (हिन्दी)', 'value' => $item->sub_hi])
  @include('admin.partials.field', ['name' => 'icon', 'label' => 'Icon (Lucide, phone bar)', 'value' => $item->icon, 'help' => 'e.g. house, camera, file-text'])
  @include('admin.partials.field', ['name' => 'sort', 'label' => 'Order', 'type' => 'number', 'value' => $item->sort])
</div>
<label class="chk"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active))> Visible</label>
<label class="chk"><input type="checkbox" name="new_tab" value="1" @checked(old('new_tab', $item->new_tab))> Open in a new tab</label>

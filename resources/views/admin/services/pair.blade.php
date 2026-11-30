{{-- one content field in English and Hindi; the language switch on the form shows one or both --}}
<div class="grid2 pair">
  <div data-lang="en">@include('admin.partials.field', ['name' => $field.'_en', 'label' => $label.' — English', 'type' => $type, 'rows' => $rows, 'value' => $item->{$field.'_en'}, 'help' => $help ?? null])</div>
  <div data-lang="hi">@include('admin.partials.field', ['name' => $field.'_hi', 'label' => $label.' — हिन्दी', 'type' => $type, 'rows' => $rows, 'value' => $item->{$field.'_hi'}, 'help' => $help ?? null])</div>
</div>

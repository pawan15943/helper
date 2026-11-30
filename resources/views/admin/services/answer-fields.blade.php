<div class="grid2">
  @include('admin.partials.field', ['name' => 'question_en', 'label' => 'Question — English', 'type' => 'plain', 'rows' => 2, 'value' => $a->question_en])
  @include('admin.partials.field', ['name' => 'question_hi', 'label' => 'सवाल — हिन्दी', 'type' => 'plain', 'rows' => 2, 'value' => $a->question_hi])
  @include('admin.partials.field', ['name' => 'answer_en', 'label' => 'Answer — English', 'type' => 'plain', 'rows' => 4, 'value' => $a->answer_en])
  @include('admin.partials.field', ['name' => 'answer_hi', 'label' => 'जवाब — हिन्दी', 'type' => 'plain', 'rows' => 4, 'value' => $a->answer_hi])
</div>
<label class="chk"><input type="checkbox" name="is_published" value="1" @checked($a->is_published)> Show on the page</label>

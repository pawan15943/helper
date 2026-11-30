@extends('admin.layout')
@section('title', $item->exists ? 'Edit term' : 'New term')
@section('content')
<div class="ad-head"><div><h1>{{ $item->exists ? $item->term_en : 'New term' }}</h1><p>Use the exact wording of the official source.</p></div><div class="ad-actions"><a class="btn ghost" href="{{ route('admin.glossary.index') }}"><i data-lucide="arrow-left"></i>Back</a></div></div>
<form method="post" action="{{ $item->exists ? route('admin.glossary.update', $item) : route('admin.glossary.store') }}">
  @csrf @if ($item->exists) @method('PUT') @endif
  <div class="card"><div class="grid2">
    @include('admin.partials.field', ['name' => 'term_en', 'label' => 'English term', 'value' => $item->term_en, 'required' => true, 'help' => 'e.g. Domicile certificate'])
    @include('admin.partials.field', ['name' => 'term_hi', 'label' => 'Official हिन्दी term', 'value' => $item->term_hi, 'required' => true, 'help' => 'e.g. मूल निवास प्रमाण पत्र'])
    @include('admin.partials.field', ['name' => 'wrong_hi', 'label' => 'Spellings to avoid (comma separated)', 'value' => $item->wrong_hi, 'help' => 'e.g. निवास पत्र, डोमिसाइल'])
    @include('admin.partials.field', ['name' => 'note', 'label' => 'Note (optional)', 'value' => $item->note])
  </div></div>
  <div class="savebar"><span>Used by the glossary check in the service editor.</span><button class="btn"><i data-lucide="check"></i>Save term</button></div>
</form>
@endsection

@extends('admin.layout')
@section('title', 'Edit menu item')
@section('content')
<div class="ad-head"><div><h1>{{ $item->label_en }}</h1><p>Edit this menu item.</p></div><div class="ad-actions"><a class="btn ghost" href="{{ route('admin.menus.index') }}"><i data-lucide="arrow-left"></i>Back</a></div></div>
<form method="post" action="{{ route('admin.menus.update', $item) }}">@csrf @method('PUT')
  <div class="card">@include('admin.menus.fields', ['item' => $item])</div>
  <div class="savebar"><span>Changes appear on the site immediately.</span><button class="btn"><i data-lucide="check"></i>Save</button></div>
</form>
@endsection

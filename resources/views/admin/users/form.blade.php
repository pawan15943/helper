@extends('admin.layout')
@section('title', $item->exists ? 'Edit user' : 'New user')
@section('content')
<div class="ad-head"><div><h1>{{ $item->exists ? $item->name : 'New user' }}</h1><p>Super admin can manage everything. Admin can edit tools, menus and pages.</p></div><div class="ad-actions"><a class="btn ghost" href="{{ route('admin.users.index') }}"><i data-lucide="arrow-left"></i>Back</a></div></div>
<form method="post" action="{{ $item->exists ? route('admin.users.update', $item) : route('admin.users.store') }}">
  @csrf @if ($item->exists) @method('PUT') @endif
  <div class="card"><div class="grid2">
    @include('admin.partials.field', ['name' => 'name', 'label' => 'Name', 'value' => $item->name, 'required' => true])
    @include('admin.partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $item->email, 'required' => true])
    @include('admin.partials.field', ['name' => 'role', 'label' => 'Role', 'type' => 'select', 'value' => $item->role, 'options' => ['admin' => 'Admin', 'superadmin' => 'Super admin']])
    @include('admin.partials.field', ['name' => 'password', 'label' => $item->exists ? 'New password (leave empty to keep)' : 'Password', 'type' => 'password', 'help' => 'At least 8 characters', 'required' => !$item->exists])
  </div></div>
  <div class="savebar"><span>&nbsp;</span><button class="btn"><i data-lucide="check"></i>Save</button></div>
</form>
@endsection

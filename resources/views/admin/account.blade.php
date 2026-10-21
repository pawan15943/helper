@extends('admin.layout')
@section('title', 'My account')
@section('content')
<div class="ad-head"><div><h1>My account</h1><p>Your name, email and password.</p></div></div>
<form method="post" action="{{ route('admin.account.update') }}">@csrf @method('PUT')
  <div class="card"><h2>Profile</h2>
    <div class="grid2" style="margin-top:14px">
      @include('admin.partials.field', ['name' => 'name', 'label' => 'Name', 'value' => $user->name, 'required' => true])
      @include('admin.partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $user->email, 'required' => true])
    </div></div>
  <div class="card"><h2>Change password</h2><p class="cap">Leave empty to keep your current password.</p>
    <div class="grid3">
      @include('admin.partials.field', ['name' => 'current_password', 'label' => 'Current password', 'type' => 'password'])
      @include('admin.partials.field', ['name' => 'password', 'label' => 'New password', 'type' => 'password'])
      @include('admin.partials.field', ['name' => 'password_confirmation', 'label' => 'Repeat new password', 'type' => 'password'])
    </div></div>
  <div class="savebar"><span>&nbsp;</span><button class="btn"><i data-lucide="check"></i>Save</button></div>
</form>
@endsection

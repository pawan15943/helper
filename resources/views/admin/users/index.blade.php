@extends('admin.layout')
@section('title', 'Admin users')
@section('content')
<div class="ad-head"><div><h1>Admin users</h1><p><b>Super admin</b> manages everything. <b>Admin</b> edits tools, menus and pages only.</p></div>
  <div class="ad-actions"><a class="btn" href="{{ route('admin.users.create') }}"><i data-lucide="user-plus"></i>New user</a></div></div>
<div class="card flush"><ul class="rows grid" style="--cols: 40px minmax(0,1fr) 150px 84px">
  <li class="rw-h"><span></span><span>User</span><span>Role</span><span></span></li>
  @foreach ($items as $u)
  <li class="rw">
    <span class="avatar" style="width:40px;height:40px">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span>
    <div class="main"><div class="t">{{ $u->name }} @if ($u->id === auth()->id())<span class="pill blue">You</span>@endif</div><div class="s">{{ $u->email }}</div></div>
    <div class="cell"><span class="pill {{ $u->isSuperAdmin() ? 'ok' : '' }}">{{ $u->isSuperAdmin() ? 'Super admin' : 'Admin' }}</span></div>
    <div class="acts">
      <a class="icon-b" href="{{ route('admin.users.edit', $u) }}" title="Edit"><i data-lucide="pencil"></i></a>
      @if ($u->id !== auth()->id())
      <form method="post" action="{{ route('admin.users.destroy', $u) }}" data-title="Delete {{ $u->name }}?" data-confirm="This person will no longer be able to sign in.">@csrf @method('DELETE')<button class="icon-b del" title="Delete"><i data-lucide="trash-2"></i></button></form>
      @endif
    </div>
  </li>
  @endforeach
</ul></div>
@endsection

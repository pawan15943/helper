<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title>Admin login · {{ setting('site_name', 'Helper') }}</title>
<link rel="icon" href="{{ asset('favicon.svg') }}">
<script>try{var t=localStorage.getItem('helper-theme');if(t!=='dark'&&t!=='light')t=matchMedia('(prefers-color-scheme:dark)').matches?'dark':'light';document.documentElement.setAttribute('data-theme',t)}catch(e){}</script>
<link rel="stylesheet" href="{{ asset('css/app.css') }}"><link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body class="admin">
<div class="login">
  <form class="card" method="post" action="{{ route('admin.login') }}">@csrf
    <img src="{{ asset('favicon.svg') }}" alt="" width="52" height="52" style="border-radius:14px">
    <h1>{{ setting('site_name', 'Helper') }} Admin</h1>
    <p>Sign in to manage tools, menus and pages.</p>
    @if ($errors->any())<div class="flash err">{{ $errors->first() }}</div>@endif
    @include('admin.partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => '', 'required' => true])
    @include('admin.partials.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'required' => true])
    <label class="chk"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
    <button class="btn" style="width:100%;min-height:46px;font-size:16px">Sign in</button>
  </form>
</div>
</body>
</html>

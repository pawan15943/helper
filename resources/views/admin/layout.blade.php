<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Admin') · {{ setting('site_name', 'Helper') }}</title>
<link rel="icon" href="{{ asset('favicon.svg') }}">
<script>try{var t=localStorage.getItem('helper-theme');if(t!=='dark'&&t!=='light')t=matchMedia('(prefers-color-scheme:dark)').matches?'dark':'light';document.documentElement.setAttribute('data-theme',t)}catch(e){}</script>
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body class="admin">
@php
    $u = auth()->user();
    $on = fn ($p) => request()->routeIs($p) ? 'on' : '';
    $initial = mb_strtoupper(mb_substr($u->name, 0, 1));
    $groups = [
        '' => [['admin.dashboard', 'admin.dashboard', 'layout-dashboard', 'Dashboard', null]],
        'Content' => [
            ['admin.tools.index', 'admin.tools.*', 'wrench', 'Tools', \App\Models\Tool::count()],
            ['admin.categories.index', 'admin.categories.*', 'folder', 'Categories', null],
            ['admin.pages.index', 'admin.pages.*', 'file-text', 'Pages', null],
            ['admin.menus.index', 'admin.menus.*', 'menu', 'Menus', null],
        ],
        'e-Mitra' => [
            ['admin.services.index', 'admin.services.*', 'landmark', 'Services', \App\Models\Service::count() ?: null],
            ['admin.questions.index', 'admin.questions.*', 'message-circle-question', 'Questions', \App\Models\Question::where('status', 'new')->count() ?: null],
            ['admin.service-categories.index', 'admin.service-categories.*', 'folders', 'Service categories', null],
            ['admin.glossary.index', 'admin.glossary.*', 'book-a', 'Glossary', null],
        ],
        'Insights' => [['admin.feedback.index', 'admin.feedback.*', 'message-circle-heart', 'Feedback', \App\Models\Feedback::count() ?: null]],
    ];
    if ($u->isSuperAdmin()) {
        $groups['Site'] = [
            ['admin.settings.index', 'admin.settings.*', 'sliders-horizontal', 'Settings', null],
            ['admin.users.index', 'admin.users.*', 'users', 'Admin users', null],
        ];
    }
@endphp
<div class="app">
  <aside class="side" id="side" aria-label="Admin navigation">
    <a class="side-brand" href="{{ route('admin.dashboard') }}"><img src="{{ asset('favicon.svg') }}" alt="" width="28" height="28"><span><b>{{ setting('site_name', 'Helper') }}</b><small>Admin</small></span></a>
    @foreach ($groups as $label => $items)
      @if ($label)<div class="side-label">{{ $label }}</div>@endif
      @foreach ($items as [$route, $pattern, $icon, $text, $badge])
        <a class="nav-i {{ $on($pattern) }}" href="{{ route($route) }}" @if ($on($pattern)) aria-current="page" @endif><i data-lucide="{{ $icon }}"></i><span>{{ $text }}</span>@if ($badge)<em>{{ $badge }}</em>@endif</a>
      @endforeach
    @endforeach
    <div class="grow"></div>
    <a class="nav-i" href="{{ url('/') }}" target="_blank" rel="noopener"><i data-lucide="globe"></i><span>View site</span><i data-lucide="arrow-up-right" class="ext"></i></a>
  </aside>
  <div class="scrim" id="scrim"></div>

  <div class="main-wrap">
    <header class="top">
      <div class="top-in">
        <button type="button" class="icon-b menu-btn" id="menuBtn" aria-label="Menu"><i data-lucide="panel-left"></i></button>
        <div class="crumb">@yield('title', 'Admin')</div>
        <div class="sp"></div>
        <button type="button" class="search-btn" id="palBtn" aria-label="Search the admin"><i data-lucide="search"></i><span>Search…</span><span class="kbd" id="palKey">Ctrl K</span></button>
        <button type="button" class="icon-b" id="themeBtnAd" aria-label="Dark or light" title="Dark / light"><i data-lucide="moon"></i></button>
        <details class="umenu" id="umenu">
          <summary><span class="avatar">{{ $initial }}</span><b>{{ $u->name }}</b><i data-lucide="chevron-down"></i></summary>
          <div class="pop">
            <div class="who"><b>{{ $u->name }}</b><small>{{ $u->isSuperAdmin() ? 'Super admin' : 'Admin' }} · {{ $u->email }}</small></div>
            <a href="{{ route('admin.account') }}"><i data-lucide="user-round"></i>My account</a>
            <a href="{{ url('/') }}" target="_blank" rel="noopener"><i data-lucide="external-link"></i>View site</a>
            <form method="post" action="{{ route('admin.logout') }}">@csrf<button type="submit"><i data-lucide="log-out"></i>Log out</button></form>
          </div>
        </details>
      </div>
    </header>
    <main class="content">
      @if ($errors->any())<div class="flash err">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
      @yield('content')
    </main>
  </div>
</div>

<div class="toasts" id="toasts">
  @if (session('ok'))<div class="toast ok"><i data-lucide="check-circle-2"></i><span>{{ session('ok') }}</span></div>@endif
</div>

@php
  $index = [];
  $add = function ($group, $label, $url, $icon, $color, $hint = '') use (&$index) { $index[] = compact('group', 'label', 'url', 'icon', 'color', 'hint'); };
  $add('Go to', 'Dashboard', route('admin.dashboard'), 'layout-dashboard', '#0a84ff');
  $add('Go to', 'Tools', route('admin.tools.index'), 'wrench', '#ff9500');
  $add('Go to', 'Categories', route('admin.categories.index'), 'folder', '#5e5ce6');
  $add('Go to', 'Pages', route('admin.pages.index'), 'file-text', '#34c759');
  $add('Go to', 'Menus', route('admin.menus.index'), 'menu', '#af52de');
  $add('Go to', 'Feedback', route('admin.feedback.index'), 'message-circle-heart', '#ff2d55');
  $add('Go to', 'e-Mitra services', route('admin.services.index'), 'landmark', '#0a84ff');
  $add('Go to', 'Questions', route('admin.questions.index'), 'message-circle-question', '#ff9500');
  $add('Go to', 'Glossary', route('admin.glossary.index'), 'book-a', '#5e5ce6');
  $add('Create', 'New service', route('admin.services.create'), 'plus', '#0a84ff');
  foreach (\App\Models\Service::orderBy('name_en')->get(['id', 'name_en', 'name_hi', 'slug']) as $sv) $add('Edit a service', $sv->name_en, route('admin.services.edit', $sv), 'landmark', '#0a84ff', $sv->name_hi.' /services/'.$sv->slug);
  $add('Go to', 'My account', route('admin.account'), 'user-round', '#8e8e93');
  if ($u->isSuperAdmin()) { $add('Go to', 'Site settings', route('admin.settings.index'), 'settings', '#8e8e93'); $add('Go to', 'Admin users', route('admin.users.index'), 'users', '#30b0c7'); }
  $add('Create', 'New tool', route('admin.tools.create'), 'plus', '#ff9500');
  $add('Create', 'New page', route('admin.pages.create'), 'file-plus', '#34c759');
  $add('Create', 'New category', route('admin.categories.create'), 'folder-plus', '#5e5ce6');
  foreach (\App\Models\Tool::orderBy('sort')->get(['id', 'name_en', 'name_hi', 'slug', 'icon', 'color']) as $t) $add('Edit a tool', $t->name_en, route('admin.tools.edit', $t), $t->icon, $t->color ?: '#0a84ff', $t->name_hi.' /'.$t->slug);
  foreach (\App\Models\Page::orderBy('title_en')->get(['id', 'title_en', 'title_hi', 'slug']) as $p) $add('Edit a page', $p->title_en, route('admin.pages.edit', $p), 'file-text', '#34c759', $p->title_hi.' /'.$p->slug);
  $add('Site', 'Open the website', url('/'), 'external-link', '#0071e3');
@endphp
<dialog class="pal" id="palette" aria-label="Search the admin">
  <div class="pal-in"><i data-lucide="search"></i><input id="palIn" type="text" autocomplete="off" placeholder="Type to search tools, pages, settings…" aria-label="Search"><span class="kbd">Esc</span></div>
  <div class="pal-list" id="palList"></div>
</dialog>
<script>window.ADMIN_INDEX = {!! json_encode($index, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}; window.ADMIN_ROUTES = { toggle: "{{ url('admin/quick/toggle') }}", reorder: "{{ url('admin/quick/reorder') }}" };</script>

<dialog class="dlg" id="confirmDlg">
  <div class="dlg-b"><h3 id="cfTitle">Are you sure?</h3><p id="cfMsg"></p></div>
  <div class="dlg-f split"><button type="button" class="btn ghost" id="cfNo">Cancel</button><button type="button" class="btn danger" id="cfYes">Delete</button></div>
</dialog>

<script src="{{ asset('js/lucide.min.js') }}"></script>
<script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}"></script>
@stack('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') · Warkop Aisyah</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f3f1eb; color: #282a27; font: 14px Arial, sans-serif; }
        .shell { min-height: 100vh; display: grid; grid-template-columns: 228px minmax(0, 1fr); }
        aside { padding: 24px 16px; background: #263d35; color: #f7f4ed; }
        .brand { padding: 0 10px 26px; font: 700 17px Georgia, serif; }
        .brand small { display: block; margin-top: 6px; color: #b8c7bc; font: 11px Arial, sans-serif; }
        nav { display: grid; gap: 5px; }
        nav a { padding: 11px 12px; border-radius: 3px; color: #d8e1d9; text-decoration: none; }
        nav a.active, nav a:hover { background: #39564a; color: white; }
        .logout { width: 100%; margin-top: 22px; padding: 11px 12px; border: 1px solid #668073; border-radius: 3px; background: transparent; color: white; text-align: left; cursor: pointer; }
        .user { margin: 26px 4px 0; color: #c0cec4; font-size: 11px; }
        .user-label { margin: 0 8px 9px; }
        .profile-link { display: flex; align-items: center; gap: 10px; padding: 9px 8px; border: 1px solid transparent; border-radius: 4px; color: #f7f4ed; text-decoration: none; }
        .profile-link:hover, .profile-link.active { border-color: #668073; background: #304a3f; }
        .profile-avatar { display: grid; width: 34px; height: 34px; flex: 0 0 34px; place-items: center; border: 1px solid #91aa9a; border-radius: 50%; background: #dce7de; color: #2b5140; font: 700 15px Georgia, serif; }
        .profile-meta { min-width: 0; line-height: 1.45; }
        .profile-meta strong, .profile-meta small { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .profile-meta strong { font-size: 12px; }
        .profile-meta small { color: #c0cec4; font-size: 10px; }
        .main { min-width: 0; padding: 30px clamp(18px, 4vw, 54px); }
        .top { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 25px; }
        .top h1 { margin: 0; font: 30px Georgia, serif; }
        .top time { color: #73776e; font-size: 12px; }
        .flash { margin: 0 0 18px; padding: 12px 14px; border-left: 3px solid #397b56; background: #e8f1e9; color: #28573b; }
        .flash.error { border-color: #b84335; background: #fff0ed; color: #8f2c22; }
        .metrics { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 24px; }
        .metric { padding: 17px; border-top: 2px solid #d94332; background: #fffdf9; }
        .metric span { display: block; color: #73776e; font-size: 12px; }
        .metric strong { display: block; margin-top: 8px; font: 23px Georgia, serif; }
        .section { margin-bottom: 22px; padding: 20px; background: #fffdf9; }
        .section h2 { margin: 0 0 16px; font: 20px Georgia, serif; }
        .toolbar { display: flex; justify-content: space-between; align-items: end; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
        .toolbar h2 { margin: 0; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 11px 10px; border-bottom: 1px solid #e8e5de; vertical-align: middle; }
        th { color: #72766e; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        td { font-size: 13px; }
        .muted { color: #767970; font-size: 12px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        label { display: block; margin-bottom: 5px; color: #5d625b; font-size: 12px; font-weight: 700; }
        input, select, textarea { width: 100%; min-height: 38px; padding: 9px 10px; border: 1px solid #d8d8cf; border-radius: 3px; background: white; color: #282a27; font: inherit; }
        input[type=checkbox] { width: auto; min-height: 0; }
        button, .button { display: inline-block; padding: 9px 12px; border: 0; border-radius: 3px; background: #d94332; color: white; font: 700 12px Arial, sans-serif; text-decoration: none; cursor: pointer; }
        .button.secondary, button.secondary { background: #e8e6df; color: #333831; }
        .button.danger, button.danger { background: #f5e5e1; color: #a13126; }
        .inline { display: flex; align-items: end; gap: 8px; flex-wrap: wrap; }
        .inline label { min-width: 120px; }
        .status { display: inline-block; padding: 5px 7px; background: #f1eddf; color: #705a27; font-size: 11px; white-space: nowrap; }
        .status.paid, .status.completed, .status.ready { background: #e5f0e6; color: #346143; }
        .status.cancelled { background: #f6e6e3; color: #9a362d; }
        details summary { color: #a83c2e; cursor: pointer; font-size: 12px; }
        .errors { margin: 0 0 16px; color: #a52820; }
        .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
        .pagination { margin-top: 16px; }
        @media (max-width: 900px) { .metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 650px) {
            .shell { display: block; }
            aside { padding: 13px 14px; }
            .brand { padding: 0 4px 10px; }
            nav { display: flex; gap: 4px; overflow-x: auto; scrollbar-width: none; }
            nav::-webkit-scrollbar { display: none; }
            nav a { flex: 0 0 auto; padding: 9px; font-size: 12px; }
            .logout { position: absolute; top: 14px; right: 14px; width: auto; margin: 0; padding: 8px; font-size: 11px; }
            .user { display: none; }
            .main { padding: 23px 14px; }
            .top h1 { font-size: 25px; }
            .metrics { gap: 8px; }
            .metric { padding: 13px; }
            .metric strong { font-size: 19px; }
            .section { padding: 15px; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="shell">
    <aside>
        <div class="brand">Warkop Aisyah<small>OPERASIONAL</small></div>
        <nav aria-label="Navigasi panel">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">▦ Ringkasan</a>
            <a href="{{ route('admin.pos') }}" class="{{ request()->routeIs('admin.pos*') ? 'active' : '' }}">＋ Kasir</a>
            <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}">◷ Pesanan</a>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}">☷ Menu</a>
                <a href="{{ route('admin.table-qrs') }}" class="{{ request()->routeIs('admin.table-qrs') ? 'active' : '' }}">▦ QR Meja</a>
                <a href="{{ route('admin.report') }}" class="{{ request()->routeIs('admin.report') ? 'active' : '' }}">▤ Laporan</a>
            @endif
            <a href="{{ route('home') }}">↗ Situs pelanggan</a>
        </nav>
        <div class="user">
            <div class="user-label">Masuk sebagai</div>
            <a href="{{ route('admin.profile') }}" class="profile-link {{ request()->routeIs('admin.profile*') ? 'active' : '' }}" aria-label="Buka profil {{ auth()->user()->name }}">
                <span class="profile-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="profile-meta"><strong>{{ auth()->user()->name }}</strong><small>Profil · {{ ucfirst(auth()->user()->role) }}</small></span>
            </a>
        </div>
        <form action="{{ route('logout') }}" method="POST">@csrf<button class="logout" type="submit">Keluar</button></form>
    </aside>
    <main class="main">
        @unless (View::yieldContent('hideTop'))
            <header class="top"><h1>@yield('heading')</h1><time>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</time></header>
        @endunless
        @if (session('success')) <div class="flash">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="flash error">{{ session('error') }}</div> @endif
        @if ($errors->any()) <ul class="errors">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul> @endif
        @yield('content')
    </main>
</div>
</body>
</html>
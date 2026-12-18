<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin') - Tanya DIVA</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ time() }}">
</head>
<body>
@php
    // Ganti path di bawah kalau URL admin kamu beda
    $menus = [
        ['📊', 'Dashboard',          '/admin',                 'admin'],
        ['👥', 'Anggota DPRD',       '/admin/anggota',         'admin/anggota*'],
        ['🏛️', 'AKD',                '/admin/akd',             'admin/akd*'],
        ['📢', 'Pengumuman',         '/admin/pengumuman',      'admin/pengumuman*'],
        ['📖', 'Panduan',            '/admin/panduan',         'admin/panduan*'],
        ['❓', 'FAQ',                '/admin/faq',             'admin/faq*'],
        ['🏢', 'Profil Sekretariat', '/admin/profil-sekretariat', 'admin/profil-sekretariat*'],
        ['🔑', 'Kode Akses',         '/admin/kode-akses',      'admin/kode-akses*'],
        ['🧑‍💼', 'Pengguna',          '/admin/pengguna',        'admin/pengguna*'],
        ['🗺️', 'Fraksi & Dapil',     '/admin/fraksi-dapil',    'admin/fraksi-dapil*'],
    ];
@endphp

<aside class="sidebar" id="sidebar">
    <div class="sidebar-profile">
        <img src="{{ asset('images/logo.png') }}" alt="Tanya DIVA">
        <div class="name">PANEL ADMIN</div>
        <div class="role">Tanya DIVA • DPRD Wonosobo</div>
    </div>

    <ul class="menu">
        @foreach($menus as [$icon, $label, $url, $pattern])
            <li>
                <a href="{{ url($url) }}" class="{{ request()->is($pattern) ? 'active' : '' }}">
                    <span class="ic">{{ $icon }}</span> {{ $label }}
                </a>
            </li>
        @endforeach
    </ul>

    <div class="sidebar-foot">
        {{-- Sesuaikan action/route logout dengan punyamu --}}
        <form method="POST" action="{{ url('/admin/logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Keluar</button>
        </form>
    </div>
</aside>

<div class="main">
    <div class="topbar">
        <div style="display:flex;align-items:center;gap:12px">
            <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
            <h1>@yield('title', 'Dashboard')</h1>
        </div>
        <div class="date">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</div>
    </div>

    @yield('content')
</div>
</body>
</html>
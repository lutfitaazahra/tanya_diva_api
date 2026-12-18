<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Admin') - Tanya DIVA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <style>
        :root {
            --krem: #FAF5E9;
            --krem-tua: #EFE6D2;
            --biru: #6F9FD8;
            --biru-tua: #3B5F8A;
            --biru-muda: #DCE9F7;
            --teks: #2B3A4A;
            --teks-redup: #6B7A8C;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--krem);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--teks);
        }
        .bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 24px;
            background: var(--biru-muda);
            border-bottom: 1px solid #C5D8EE;
        }
        .bar .kiri { display: flex; flex-wrap: wrap; align-items: center; gap: 4px; }
        .bar .merek {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            margin-right: 16px;
        }
        .bar .merek img {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 12px;
            display: block;
        }
        .bar .merek span {
            font-weight: 700;
            font-size: 15px;
            color: var(--biru-tua);
        }
        .bar a.menu {
            color: var(--biru-tua);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 6px;
        }
        .bar a.menu:hover { background: #C5D8EE; }
        .bar a.menu.aktif { background: var(--biru-tua); color: #ffffff; }
        .bar .pisah {
            width: 1px;
            height: 22px;
            background: #B5CBE3;
            margin: 0 10px;
        }
        .bar form { margin: 0; }
        .btn-keluar {
            padding: 8px 14px;
            border: 1px solid var(--biru);
            border-radius: 8px;
            background: #ffffff;
            color: var(--biru-tua);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-keluar:hover { background: var(--krem); }
        .isi { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
        h1 { margin: 0 0 20px; font-size: 24px; color: var(--biru-tua); }
        .notif {
            margin-bottom: 16px;
            padding: 10px 14px;
            background: #DDEFE3;
            color: #2F6B45;
            border-radius: 8px;
            font-size: 14px;
        }
        .notif.galat { background: #F8DEDE; color: #8C3030; }
    </style>
    @stack('gaya')
</head>
<body>
    @php
        // Menu informasi yang sedang dibuka (untuk menandai menu aktif)
        $grupAktif = request()->routeIs('admin.informasi.*')
            ? ($grup ?? request('kategori', 'pengumuman'))
            : null;
    @endphp

    <div class="bar">
        <div class="kiri">
            <a class="merek" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Tanya DIVA">
                <span>Panel Admin</span>
            </a>

            <a class="menu {{ request()->routeIs('admin.dashboard') ? 'aktif' : '' }}"
               href="{{ route('admin.dashboard') }}">Dashboard</a>

            <span class="pisah"></span>

            <a class="menu {{ request()->routeIs('admin.anggota.*') ? 'aktif' : '' }}"
               href="{{ route('admin.anggota.index') }}">Anggota DPRD</a>
            <a class="menu {{ request()->routeIs('admin.akd.*') ? 'aktif' : '' }}"
               href="{{ route('admin.akd.index') }}">Alat Kelengkapan Dewan</a>
            <a class="menu {{ request()->routeIs('admin.fraksi-dapil.*') ? 'aktif' : '' }}"
               href="{{ route('admin.fraksi-dapil.index') }}">Fraksi &amp; Dapil</a>

            <span class="pisah"></span>

            <a class="menu {{ $grupAktif === 'pengumuman' ? 'aktif' : '' }}"
               href="{{ route('admin.informasi.index', ['kategori' => 'pengumuman']) }}">Pengumuman</a>
            <a class="menu {{ $grupAktif === 'panduan-faq' ? 'aktif' : '' }}"
               href="{{ route('admin.informasi.index', ['kategori' => 'panduan-faq']) }}">Panduan &amp; FAQ</a>
            <a class="menu {{ $grupAktif === 'profil' ? 'aktif' : '' }}"
               href="{{ route('admin.informasi.index', ['kategori' => 'profil']) }}">Profil Sekretariat</a>

            <span class="pisah"></span>

            <a class="menu {{ request()->routeIs('admin.pengguna.*') ? 'aktif' : '' }}"
               href="{{ route('admin.pengguna.index') }}">Pengguna</a>
            <a class="menu {{ request()->routeIs('admin.kode-akses.*') ? 'aktif' : '' }}"
               href="{{ route('admin.kode-akses.index') }}">Kode Akses</a>
        </div>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn-keluar">Keluar</button>
        </form>
    </div>

    <div class="isi">
        @if (session('sukses'))
            <div class="notif">{{ session('sukses') }}</div>
        @endif
        @if (session('galat'))
            <div class="notif galat">{{ session('galat') }}</div>
        @endif

        @yield('isi')
    </div>
</body>
</html>
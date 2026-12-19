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
            --lebar-sidebar: 260px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--krem);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--teks);
        }

        /* ===== Sidebar ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--lebar-sidebar);
            display: flex;
            flex-direction: column;
            background: var(--biru-muda);
            border-right: 1px solid #C5D8EE;
            z-index: 30;
            transition: transform .25s ease;
        }
        .sidebar .merek {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 16px 18px;
            text-decoration: none;
            border-bottom: 1px solid #C5D8EE;
        }
        .sidebar .merek img {
            width: 44px;
            height: 44px;
            object-fit: cover;
            border-radius: 12px;
            display: block;
        }
        .sidebar .merek span {
            font-weight: 700;
            font-size: 16px;
            color: var(--biru-tua);
        }
        .sidebar nav {
            flex: 1;
            overflow-y: auto;
            padding: 12px;
        }
        .sidebar a.menu {
            display: block;
            color: var(--biru-tua);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 2px;
        }
        .sidebar a.menu:hover { background: #C5D8EE; }
        .sidebar a.menu.aktif { background: var(--biru-tua); color: #ffffff; }
        .sidebar .pisah {
            height: 1px;
            background: #B5CBE3;
            margin: 10px 4px;
        }
        .sidebar .bawah {
            padding: 14px 12px;
            border-top: 1px solid #C5D8EE;
        }
        .sidebar .bawah form { margin: 0; }
        .btn-keluar {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--biru);
            border-radius: 8px;
            background: #ffffff;
            color: var(--biru-tua);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-keluar:hover { background: var(--krem); }

        /* ===== Konten ===== */
        .konten { margin-left: var(--lebar-sidebar); min-height: 100vh; }
        .isi { max-width: 1100px; margin: 24px auto; padding: 0 24px; }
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

        /* ===== Bar atas (hanya tampil di layar kecil) ===== */
        .bar-mobile {
            display: none;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            background: var(--biru-muda);
            border-bottom: 1px solid #C5D8EE;
        }
        .btn-menu {
            border: 1px solid var(--biru);
            background: #ffffff;
            color: var(--biru-tua);
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
        }
        .bar-mobile strong { color: var(--biru-tua); }
        .lapisan {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(43, 58, 74, .35);
            z-index: 20;
        }

        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.terbuka { transform: translateX(0); }
            .lapisan.terbuka { display: block; }
            .konten { margin-left: 0; }
            .bar-mobile { display: flex; }
            .isi { padding: 0 16px; }
        }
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

    <aside class="sidebar" id="sidebar">
        <a class="merek" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Tanya DIVA">
            <span>Panel Admin</span>
        </a>

        <nav>
            <a class="menu {{ request()->routeIs('admin.dashboard') ? 'aktif' : '' }}"
               href="{{ route('admin.dashboard') }}">Dashboard</a>

            <div class="pisah"></div>

            <a class="menu {{ request()->routeIs('admin.anggota.*') ? 'aktif' : '' }}"
               href="{{ route('admin.anggota.index') }}">Anggota DPRD</a>
            <a class="menu {{ request()->routeIs('admin.akd.*') ? 'aktif' : '' }}"
               href="{{ route('admin.akd.index') }}">Alat Kelengkapan Dewan</a>
            <a class="menu {{ request()->routeIs('admin.fraksi-dapil.*') ? 'aktif' : '' }}"
               href="{{ route('admin.fraksi-dapil.index') }}">Fraksi &amp; Dapil</a>

            <div class="pisah"></div>

            <a class="menu {{ $grupAktif === 'pengumuman' ? 'aktif' : '' }}"
               href="{{ route('admin.informasi.index', ['kategori' => 'pengumuman']) }}">Pengumuman</a>
            <a class="menu {{ $grupAktif === 'panduan-faq' ? 'aktif' : '' }}"
               href="{{ route('admin.informasi.index', ['kategori' => 'panduan-faq']) }}">Panduan &amp; FAQ</a>
            <a class="menu {{ $grupAktif === 'profil' ? 'aktif' : '' }}"
               href="{{ route('admin.informasi.index', ['kategori' => 'profil']) }}">Profil Sekretariat</a>

            <div class="pisah"></div>

            <a class="menu {{ request()->routeIs('admin.pengguna.*') ? 'aktif' : '' }}"
               href="{{ route('admin.pengguna.index') }}">Pengguna</a>
            <a class="menu {{ request()->routeIs('admin.kode-akses.*') ? 'aktif' : '' }}"
               href="{{ route('admin.kode-akses.index') }}">Kode Akses</a>

            <div class="pisah"></div>

            <a class="menu {{ request()->routeIs('admin.sinkronisasi.*') ? 'aktif' : '' }}"
               href="{{ route('admin.sinkronisasi.index') }}">Sinkronisasi Setwan</a>
        </nav>

        <div class="bawah">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn-keluar">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="lapisan" id="lapisan"></div>

    <div class="konten">
        <div class="bar-mobile">
            <button type="button" class="btn-menu" id="btnMenu" aria-label="Buka menu">&#9776;</button>
            <strong>Panel Admin</strong>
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
    </div>

    <script>
        (function () {
            var sidebar = document.getElementById('sidebar');
            var lapisan = document.getElementById('lapisan');
            var tombol = document.getElementById('btnMenu');
            function toggle() {
                sidebar.classList.toggle('terbuka');
                lapisan.classList.toggle('terbuka');
            }
            tombol.addEventListener('click', toggle);
            lapisan.addEventListener('click', toggle);
        })();
    </script>
</body>
</html>
@extends('admin.layouts.app')

@section('judul', 'Dashboard')

@push('gaya')
    <style>
        .sapaan {
            padding: 24px 28px; margin-bottom: 20px; border-radius: 16px; color: #ffffff;
            background: linear-gradient(135deg, var(--biru-tua), #6f9fd0);
        }
        .sapaan h1 { margin: 0 0 4px; font-size: 24px; color: #ffffff; }
        .sapaan p { margin: 0; font-size: 14px; opacity: 0.9; }
        .kotak { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 20px; }
        .kotak.terakhir { margin-bottom: 28px; }
        .kartu {
            padding: 20px; background: #ffffff; border: 1px solid var(--krem-tua); border-radius: 16px;
            box-shadow: 0 2px 12px rgba(59, 95, 138, 0.08); transition: transform .2s, box-shadow .2s;
        }
        .kartu:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(59, 95, 138, 0.16); }
        .kartu .label { margin: 0 0 12px; color: var(--teks-redup); font-size: 13px; font-weight: 600; }
        .kartu .angka { margin: 0; font-size: 44px; font-weight: 700; color: var(--biru-tua); line-height: 1.1; }
        .kartu .ket { margin: 4px 0 0; font-size: 13px; color: var(--teks-redup); }
        .kartu.sorot { border-left: 5px solid var(--biru-tua); }
        .baris { margin-bottom: 10px; font-size: 14px; text-transform: capitalize; }
        .baris div { display: flex; justify-content: space-between; margin-bottom: 4px; }
        .baris strong { color: var(--biru-tua); }
        .jalur { height: 8px; background: var(--biru-muda); border-radius: 99px; overflow: hidden; }
        .isi-jalur { display: block; height: 100%; background: var(--biru-tua); border-radius: 99px; }
        .judul-tabel { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
        .judul-tabel h2 { margin: 0; font-size: 18px; color: var(--biru-tua); }
        .judul-tabel a { font-size: 14px; font-weight: 600; color: var(--biru-tua); text-decoration: none; }
        .bungkus {
            overflow-x: auto; background: #ffffff; border: 1px solid var(--krem-tua); border-radius: 16px;
            box-shadow: 0 2px 12px rgba(59, 95, 138, 0.08);
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 16px; text-align: left; font-size: 14px; border-bottom: 1px solid var(--krem-tua); }
        th { background: var(--biru-muda); color: var(--biru-tua); font-weight: 600; white-space: nowrap; }
        tbody tr:hover { background: var(--krem); }
        tr:last-child td { border-bottom: 0; }
        .orang { display: flex; align-items: center; gap: 10px; }
        .avatar {
            flex: 0 0 34px; height: 34px; display: grid; place-items: center; border-radius: 50%;
            background: var(--biru-muda); color: var(--biru-tua); font-weight: 700;
        }
        .lencana {
            display: inline-block; padding: 3px 10px; border-radius: 99px; font-size: 12px; font-weight: 600;
            text-transform: capitalize; background: var(--biru-muda); color: var(--biru-tua);
        }
        .lencana.aktif { background: #dcf5e4; color: #1e7a41; }
        .tgl { white-space: nowrap; color: var(--teks-redup); }
        .kosong { padding: 20px; text-align: center; color: var(--teks-redup); }
    </style>
@endpush

@section('isi')
    <div class="sapaan">
        <h1>Halo, Admin 👋</h1>
        <p>Ringkasan Tanya DIVA, {{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
    </div>

    {{-- Ringkasan akun yang registrasi lewat aplikasi --}}
    <div class="kotak">
        <div class="kartu sorot">
            <p class="label">📲 Akun Registrasi</p>
            <p class="angka">{{ $totalTerdaftar ?? 0 }}</p>
            <p class="ket">akun yang mendaftar lewat aplikasi</p>
        </div>

        <div class="kartu">
            <p class="label">🆕 Registrasi Hari Ini</p>
            <p class="angka">{{ $hariIni ?? 0 }}</p>
            <p class="ket">akun baru hari ini</p>
        </div>

        <div class="kartu">
            <p class="label">📅 7 Hari Terakhir</p>
            <p class="angka">{{ $minggu ?? 0 }}</p>
            <p class="ket">akun baru dalam seminggu</p>
        </div>
    </div>

    {{-- Ringkasan seluruh data pengguna --}}
    <div class="kotak terakhir">
        <div class="kartu">
            <p class="label">👥 Total Data Pengguna</p>
            <p class="angka">{{ $total }}</p>
            <p class="ket">anggota DPRD + akun registrasi</p>
        </div>

        <div class="kartu">
            <p class="label">🏷️ Berdasarkan Jenis Pengguna</p>
            @forelse ($perJenis as $jenis => $jumlah)
                <div class="baris">
                    <div><span>{{ $jenis ?: 'Belum diisi' }}</span><strong>{{ $jumlah }}</strong></div>
                    <span class="jalur" style="display:block">
                        <span class="isi-jalur" style="width: {{ $total ? round($jumlah / $total * 100) : 0 }}%"></span>
                    </span>
                </div>
            @empty
                <div class="baris">Belum ada data</div>
            @endforelse
        </div>

        <div class="kartu">
            <p class="label">✅ Berdasarkan Status</p>
            @forelse ($perStatus as $status => $jumlah)
                <div class="baris">
                    <div><span>{{ $status ?: 'Belum diisi' }}</span><strong>{{ $jumlah }}</strong></div>
                    <span class="jalur" style="display:block">
                        <span class="isi-jalur" style="width: {{ $total ? round($jumlah / $total * 100) : 0 }}%"></span>
                    </span>
                </div>
            @empty
                <div class="baris">Belum ada data</div>
            @endforelse
        </div>
    </div>

    <div class="judul-tabel">
        <h2>Akun Registrasi Terbaru</h2>
        @if (Route::has('admin.pengguna.index'))
            <a href="{{ route('admin.pengguna.index') }}">Lihat semua →</a>
        @endif
    </div>

    <div class="bungkus">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Jenis</th>
                    <th>Status</th>
                    @if ($adaTanggal ?? false)
                        <th>Terdaftar</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($terbaru as $p)
                    <tr>
                        <td>
                            <div class="orang">
                                <span class="avatar">{{ mb_strtoupper(mb_substr($p->nama ?? '?', 0, 1)) }}</span>
                                {{ $p->nama }}
                            </div>
                        </td>
                        <td>{{ $p->email ?: '-' }}</td>
                        <td><span class="lencana">{{ $p->jenis_pengguna ?: '-' }}</span></td>
                        <td><span class="lencana {{ $p->status === 'aktif' ? 'aktif' : '' }}">{{ $p->status ?: '-' }}</span></td>
                        @if ($adaTanggal ?? false)
                            <td class="tgl">
                                {{ $p->created_at ? \Carbon\Carbon::parse($p->created_at)->locale('id')->translatedFormat('d M Y, H:i') : '-' }}
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ ($adaTanggal ?? false) ? 5 : 4 }}" class="kosong">Belum ada akun yang registrasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
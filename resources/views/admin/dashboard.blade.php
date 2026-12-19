@extends('admin.layouts.app')
@section('judul', 'Dashboard')

@push('gaya')
<style>
    .hello h2 { margin: 0 0 4px; font-size: 24px; color: var(--biru-tua); }
    .hello p { margin: 0 0 20px; color: var(--teks-redup); font-size: 14px; }

    .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 24px; }
    .stat { background: #fff; border-radius: 12px; padding: 16px; border: 1px solid var(--krem-tua); position: relative; }
    .stat .icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 10px; }
    .stat .label { font-size: 13px; color: var(--teks-redup); font-weight: 600; }
    .stat .value { font-size: 30px; font-weight: 700; color: var(--biru-tua); margin: 2px 0; }
    .stat .foot { font-size: 12px; color: var(--teks-redup); }

    .bg-green  { background: #DDEFE3; }
    .bg-cyan   { background: #D6EEF2; }
    .bg-purple { background: #E6DFF4; }
    .bg-orange { background: #FBE6D0; }
    .bg-blue   { background: var(--biru-muda); }
    .bg-red    { background: #F8D9D6; }

    .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px; }
    .panel { background: #fff; border-radius: 12px; border: 1px solid var(--krem-tua); overflow: hidden; }
    .panel-head { padding: 14px 18px; }
    .panel-head h3 { margin: 0; font-size: 16px; color: var(--biru-tua); display: flex; justify-content: space-between; align-items: center; }
    .panel-head p { margin: 2px 0 0; font-size: 12px; color: var(--teks-redup); }
    .panel-head .link-more { font-size: 13px; font-weight: 600; text-decoration: none; color: var(--biru-tua) !important; }
    .panel-body { padding: 16px 18px; }

    .bar-row { margin-bottom: 14px; }
    .bar-row .top { display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 4px; }
    .bar-row .track { background: var(--krem-tua); border-radius: 999px; height: 10px; overflow: hidden; }
    .bar-row .track span { display: block; height: 100%; background: var(--biru); border-radius: 999px; }

    .tbl { width: 100%; border-collapse: collapse; font-size: 14px; }
    .tbl th { text-align: left; padding: 10px 12px; background: var(--krem); color: var(--teks-redup); font-size: 13px; }
    .tbl td { padding: 10px 12px; border-top: 1px solid var(--krem-tua); }
    .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
    .badge-blue   { background: var(--biru-muda); color: var(--biru-tua); }
    .badge-green  { background: #DDEFE3; color: #2F6B45; }
    .badge-red    { background: #F8D9D6; color: #9B2C23; }
    .badge-gray   { background: var(--krem-tua); color: var(--teks-redup); }
    .badge-orange { background: #FBE6D0; color: #9A5B12; }

    .sys-row { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--krem-tua); font-size: 14px; }
    .sys-row:last-child { border-bottom: 0; }
    .sys-row .nama { font-weight: 600; color: var(--biru-tua); }
    .sys-row .ket { font-size: 12px; color: var(--teks-redup); margin-top: 2px; }
    .sys-row .kanan { text-align: right; }

    .kode-angka { display: flex; gap: 12px; margin-bottom: 16px; }
    .kode-angka div { flex: 1; background: var(--krem); border-radius: 10px; padding: 10px 12px; text-align: center; }
    .kode-angka b { display: block; font-size: 22px; color: var(--biru-tua); }
    .kode-angka span { font-size: 12px; color: var(--teks-redup); }
</style>
@endpush

@section('isi')
<div class="hello">
    <h2>Halo, Admin 👋</h2>
    <p>Ringkasan Tanya DIVA, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</p>
</div>

<div class="stats">
    <div class="stat">
        <div class="icon bg-green">📱</div>
        <div class="label">Akun Registrasi</div>
        <div class="value">{{ $totalTerdaftar }}</div>
        <div class="foot">Akun yang mendaftar lewat aplikasi</div>
    </div>
    <div class="stat">
        <div class="icon bg-cyan">🆕</div>
        <div class="label">Registrasi Hari Ini</div>
        <div class="value">{{ $hariIni }}</div>
        <div class="foot">Akun baru hari ini</div>
    </div>
    <div class="stat">
        <div class="icon bg-purple">📅</div>
        <div class="label">7 Hari Terakhir</div>
        <div class="value">{{ $minggu }}</div>
        <div class="foot">Akun baru dalam seminggu</div>
    </div>
    <div class="stat">
        <div class="icon bg-orange">👥</div>
        <div class="label">Total Data Pengguna</div>
        <div class="value">{{ $total }}</div>
        <div class="foot">Anggota DPRD + akun registrasi</div>
    </div>
</div>

{{-- Status Sistem + Kode Akses --}}
<div class="grid-2" style="margin-bottom:24px">
    <div class="panel">
        <div class="panel-head bg-purple">
            <h3>Status Sistem
                <a href="{{ route('admin.sinkronisasi.index') }}" class="link-more">Sinkronisasi →</a>
            </h3>
            <p>Kondisi server dan pengambilan data Setwan</p>
        </div>
        <div class="panel-body">
            <div class="sys-row">
                <div><div class="nama">Database</div><div class="ket">Koneksi ke server data</div></div>
                <div class="kanan">
                    @if($sistem['db'])
                        <span class="badge badge-green">Terhubung</span>
                    @else
                        <span class="badge badge-red">Terputus</span>
                    @endif
                </div>
            </div>

            @foreach(['berita' => 'Sinkronisasi Berita', 'profil' => 'Sinkronisasi Profil'] as $kunci => $judul)
                @php $log = $sistem[$kunci]; @endphp
                <div class="sys-row">
                    <div>
                        <div class="nama">{{ $judul }}</div>
                        <div class="ket">
                            @if($log)
                                {{ \Carbon\Carbon::parse($log->created_at)->locale('id')->translatedFormat('d M Y, H:i') }}
                                · {{ $log->sumber === 'cron' ? 'otomatis' : 'manual' }}
                            @else
                                Belum ada catatan
                            @endif
                        </div>
                    </div>
                    <div class="kanan">
                        @if(! $log)
                            <span class="badge badge-gray">Belum tercatat</span>
                        @elseif($log->berhasil)
                            <span class="badge badge-green">Berhasil</span>
                        @else
                            <span class="badge badge-red">Gagal</span>
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="sys-row">
                <div>
                    <div class="nama">Gagal 24 jam terakhir</div>
                    <div class="ket">
                        Data informasi terakhir diubah:
                        @if($sistem['dataTerakhir'])
                            {{ \Carbon\Carbon::parse($sistem['dataTerakhir'])->locale('id')->translatedFormat('d M Y, H:i') }}
                        @else
                            -
                        @endif
                    </div>
                </div>
                <div class="kanan">
                    <span class="badge {{ $sistem['gagal24'] > 0 ? 'badge-red' : 'badge-green' }}">{{ $sistem['gagal24'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head bg-orange">
            <h3>Kode Akses
                <a href="{{ route('admin.kode-akses.index') }}" class="link-more">Kelola →</a>
            </h3>
            <p>Pemakaian kode pendaftaran pegawai</p>
        </div>
        <div class="panel-body">
            <div class="kode-angka">
                <div><b>{{ $kodeAkses['total'] }}</b><span>Total</span></div>
                <div><b>{{ $kodeAkses['terpakai'] }}</b><span>Terpakai</span></div>
                <div><b>{{ $kodeAkses['bebas'] }}</b><span>Sisa</span></div>
            </div>

            @forelse($kodeAkses['perJenis'] as $baris)
                @php $persen = $baris->total > 0 ? ($baris->terpakai / $baris->total) * 100 : 0; @endphp
                <div class="bar-row">
                    <div class="top">
                        <span>{{ ucfirst($baris->jenis) }}</span>
                        <b>{{ $baris->terpakai }} / {{ $baris->total }} terpakai</b>
                    </div>
                    <div class="track"><span style="width: {{ $persen }}%"></span></div>
                </div>
            @empty
                <p style="color:#999;text-align:center;margin:0">Belum ada kode akses</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Laporan Masalah --}}
@if($laporan['ada'])
<div class="panel" style="margin-bottom:24px">
    <div class="panel-head bg-red">
        <h3>Laporan Masalah
            <a href="{{ route('admin.laporan-masalah.index') }}" class="link-more">Lihat semua →</a>
        </h3>
        <p>Laporan error dan saran dari pengguna aplikasi</p>
    </div>
    <div class="panel-body">
        <div class="kode-angka">
            <div><b>{{ $laporan['baru'] }}</b><span>Baru</span></div>
            <div><b>{{ $laporan['diproses'] }}</b><span>Diproses</span></div>
            <div><b>{{ $laporan['selesai'] }}</b><span>Selesai</span></div>
        </div>

        @forelse($laporan['terbaru'] as $l)
            <div class="sys-row">
                <div>
                    <div class="nama">{{ $l->judul }}</div>
                    <div class="ket">
                        {{ $l->nama_pelapor ?? 'Pengguna tidak dikenal' }}
                        · {{ \Carbon\Carbon::parse($l->created_at)->locale('id')->translatedFormat('d M Y, H:i') }}
                        · {{ ucfirst($l->kategori) }}
                    </div>
                </div>
                <div class="kanan">
                    <span class="badge {{ $l->status === 'baru' ? 'badge-red' : 'badge-orange' }}">{{ ucfirst($l->status) }}</span>
                </div>
            </div>
        @empty
            <p style="color:#999;text-align:center;margin:0">Tidak ada laporan yang menunggu</p>
        @endforelse
    </div>
</div>
@endif

<div class="grid-2">
    <div class="panel">
        <div class="panel-head bg-cyan">
            <h3>Berdasarkan Jenis Pengguna</h3>
            <p>Sebaran anggota, staf, dan pimpinan</p>
        </div>
        <div class="panel-body">
            @php $maxJenis = max(array_merge([1], array_values((array) $perJenis))); @endphp
            @foreach($perJenis as $nama => $jml)
                <div class="bar-row">
                    <div class="top"><span>{{ $nama }}</span><b>{{ $jml }}</b></div>
                    <div class="track"><span style="width: {{ ($jml / $maxJenis) * 100 }}%"></span></div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="panel">
        <div class="panel-head bg-green">
            <h3>Berdasarkan Status</h3>
            <p>Status akun pengguna</p>
        </div>
        <div class="panel-body">
            @php $maxStatus = max(array_merge([1], array_values((array) $perStatus))); @endphp
            @foreach($perStatus as $nama => $jml)
                <div class="bar-row">
                    <div class="top"><span>{{ $nama }}</span><b>{{ $jml }}</b></div>
                    <div class="track"><span style="width: {{ ($jml / $maxStatus) * 100 }}%"></span></div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="panel" style="margin-top:24px">
    <div class="panel-head bg-blue">
        <h3>Akun Registrasi Terbaru
            <a href="{{ route('admin.pengguna.index') }}" class="link-more">Lihat semua →</a>
        </h3>
        <p>Akun yang baru mendaftar lewat aplikasi</p>
    </div>
    <div class="panel-body">
        <div style="overflow-x:auto">
        <table class="tbl">
            <thead><tr><th>Nama</th><th>Email</th><th>Jenis</th><th>Status</th><th>Terdaftar</th></tr></thead>
            <tbody>
            @forelse($terbaru as $u)
                <tr>
                    <td>{{ $u->nama }}</td>
                    <td>{{ $u->email }}</td>
                    <td><span class="badge badge-blue">{{ ucfirst($u->jenis_pengguna ?? '-') }}</span></td>
                    <td><span class="badge badge-green">{{ ucfirst($u->status ?? 'aktif') }}</span></td>
                    <td>
                        @if($adaTanggal && $u->created_at)
                            {{ \Carbon\Carbon::parse($u->created_at)->locale('id')->translatedFormat('d M Y, H:i') }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;color:#999">Belum ada registrasi</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection
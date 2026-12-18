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
    .badge-blue  { background: var(--biru-muda); color: var(--biru-tua); }
    .badge-green { background: #DDEFE3; color: #2F6B45; }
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
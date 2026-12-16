@extends('admin.layouts.app')

@section('judul', 'Detail Pengguna')

@section('isi')
<style>
    .dt-wrap { max-width: 720px; background: #fff; padding: 24px; border-radius: 8px; }
    .dt-atas { display: flex; align-items: center; gap: 16px; margin-bottom: 20px; }
    .dt-foto { width: 84px; height: 84px; border-radius: 50%; object-fit: cover; background: var(--biru-muda); flex-shrink: 0; }
    .dt-inisial { width: 84px; height: 84px; border-radius: 50%; background: var(--biru-muda); color: var(--biru-tua); display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 700; flex-shrink: 0; }
    .dt-atas h1 { margin: 0 0 4px; font-size: 22px; }
    .dt-sub { color: var(--teks-redup); font-size: 14px; }
    .dt-lencana { display: inline-block; margin-top: 6px; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
    .dt-lencana.sudah { background: #DDEFE3; color: #2F6B45; }
    .dt-lencana.belum { background: #EFE6D2; color: #7A6A45; }
    .dt-tabel { width: 100%; border-collapse: collapse; }
    .dt-tabel th, .dt-tabel td { padding: 10px 4px; border-bottom: 1px solid var(--krem-tua); text-align: left; font-size: 14px; vertical-align: top; }
    .dt-tabel th { width: 190px; color: var(--teks-redup); font-weight: 600; }
    .dt-btn { display: inline-block; padding: 8px 16px; border-radius: 8px; border: 0; background: var(--biru-tua); color: #fff; text-decoration: none; font-size: 14px; font-weight: 600; }
    .dt-btn.abu { background: var(--teks-redup); }
    .dt-aksi { display: flex; gap: 8px; margin-top: 20px; }
</style>

@php
    $sudah = filled($pengguna->email);
    $fotoUrl = filled($pengguna->foto) ? url('media/' . ltrim($pengguna->foto, '/')) : null;
@endphp

<div class="dt-wrap">
    <div class="dt-atas">
        @if ($fotoUrl)
            <img class="dt-foto" src="{{ $fotoUrl }}" alt="Foto {{ $pengguna->nama }}"
                 onerror="this.outerHTML='<div class=&quot;dt-inisial&quot;>{{ strtoupper(mb_substr($pengguna->nama, 0, 1)) }}</div>'">
        @else
            <div class="dt-inisial">{{ strtoupper(mb_substr($pengguna->nama, 0, 1)) }}</div>
        @endif
        <div>
            <h1>{{ $pengguna->nama }}</h1>
            <div class="dt-sub">{{ $pengguna->jenis_pengguna ? ucfirst($pengguna->jenis_pengguna) : 'Jenis belum diisi' }}</div>
            <span class="dt-lencana {{ $sudah ? 'sudah' : 'belum' }}">{{ $sudah ? 'Sudah daftar' : 'Belum daftar' }}</span>
        </div>
    </div>

    <table class="dt-tabel">
        <tr><th>Email</th><td>{{ $pengguna->email ?: '-' }}</td></tr>
        <tr><th>Jenis pengguna</th><td>{{ $pengguna->jenis_pengguna ? ucfirst($pengguna->jenis_pengguna) : '-' }}</td></tr>
        <tr><th>Jabatan</th><td>{{ $pengguna->jabatan ?: '-' }}</td></tr>
        <tr><th>Jabatan di fraksi</th><td>{{ $pengguna->jabatan_fraksi ?: '-' }}</td></tr>
        <tr><th>Bagian (khusus staf)</th><td>{{ $pengguna->bagian ?: '-' }}</td></tr>
        <tr><th>Fraksi</th><td>{{ $pengguna->fraksi->nama ?? '-' }}</td></tr>
        <tr><th>Komisi / AKD</th><td>{{ $pengguna->komisi->nama ?? '-' }}</td></tr>
        <tr><th>Daerah pemilihan (Dapil)</th><td>{{ $pengguna->dapil->nama ?? '-' }}</td></tr>
        <tr><th>Status</th><td>{{ $pengguna->status ?: '-' }}</td></tr>
        <tr><th>Tanggal data dibuat</th><td>{{ optional($pengguna->created_at)->format('d/m/Y H:i') ?? '-' }}</td></tr>
        <tr><th>Terakhir diperbarui</th><td>{{ optional($pengguna->updated_at)->format('d/m/Y H:i') ?? '-' }}</td></tr>
    </table>

    <div class="dt-aksi">
        <a href="{{ route('admin.pengguna.edit', $pengguna->id) }}" class="dt-btn">Edit</a>
        <a href="{{ route('admin.pengguna.index') }}" class="dt-btn abu">Kembali</a>
    </div>
</div>
@endsection
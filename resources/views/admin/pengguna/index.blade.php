@extends('admin.layouts.app')

@section('judul', 'Pengguna')

@section('isi')
<style>
    .pg-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
    .pg-head h1 { margin: 0; }
    .pg-btn { display: inline-block; padding: 8px 14px; border-radius: 8px; border: 0; background: var(--biru-tua); color: #fff; text-decoration: none; font-size: 14px; font-weight: 600; cursor: pointer; }
    .pg-btn.abu { background: var(--teks-redup); }
    .pg-btn.merah { background: #B94A4A; }
    .pg-btn.kecil { padding: 5px 10px; font-size: 13px; }
    .pg-ringkas { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
    .pg-kartu { background: #fff; border-radius: 8px; padding: 10px 16px; font-size: 13px; color: var(--teks-redup); }
    .pg-kartu b { display: block; font-size: 20px; color: var(--biru-tua); }
    .pg-cari { display: flex; gap: 8px; margin-bottom: 16px; flex-wrap: wrap; }
    .pg-cari input, .pg-cari select { padding: 8px 10px; border: 1px solid #C5D8EE; border-radius: 8px; font-family: inherit; font-size: 14px; background: #fff; }
    .pg-cari input[type=text] { flex: 1; min-width: 200px; max-width: 320px; }
    .pg-gulir { overflow-x: auto; border-radius: 8px; }
    .pg-tabel { width: 100%; border-collapse: collapse; background: #fff; }
    .pg-tabel th, .pg-tabel td { padding: 10px 12px; border-bottom: 1px solid var(--krem-tua); text-align: left; font-size: 14px; vertical-align: middle; }
    .pg-tabel th { background: var(--biru-muda); color: var(--biru-tua); white-space: nowrap; }
    .pg-tabel a.nama { color: var(--biru-tua); font-weight: 600; text-decoration: none; }
    .pg-tabel a.nama:hover { text-decoration: underline; }
    .pg-lencana { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; white-space: nowrap; }
    .pg-lencana.sudah { background: #DDEFE3; color: #2F6B45; }
    .pg-lencana.belum { background: #EFE6D2; color: #7A6A45; }
    .pg-aksi { display: flex; gap: 6px; }
    .pg-aksi form { margin: 0; }
    .pg-kosong { text-align: center; color: var(--teks-redup); padding: 24px; }
</style>

<div class="pg-head">
    <h1>Pengguna</h1>
    <a href="{{ route('admin.pengguna.create') }}" class="pg-btn">+ Tambah Pengguna</a>
</div>

<div class="pg-ringkas">
    <div class="pg-kartu"><b>{{ $total }}</b>Total data</div>
    <div class="pg-kartu"><b>{{ $sudahDaftar }}</b>Sudah daftar</div>
    <div class="pg-kartu"><b>{{ $total - $sudahDaftar }}</b>Belum daftar</div>
</div>

<form method="GET" action="{{ route('admin.pengguna.index') }}" class="pg-cari">
    <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama atau email...">

    <select name="jenis">
        <option value="">Semua jenis</option>
        @foreach ($daftarJenis as $j)
            <option value="{{ $j }}" @selected($jenis === $j)>{{ ucfirst($j) }}</option>
        @endforeach
    </select>

    <select name="daftar">
        <option value="">Semua status daftar</option>
        <option value="sudah" @selected($daftar === 'sudah')>Sudah daftar</option>
        <option value="belum" @selected($daftar === 'belum')>Belum daftar</option>
    </select>

    <button type="submit" class="pg-btn">Cari</button>
    @if ($cari !== '' || $jenis !== '' || $daftar !== '')
        <a href="{{ route('admin.pengguna.index') }}" class="pg-btn abu">Reset</a>
    @endif
</form>

<div class="pg-gulir">
<table class="pg-tabel">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Jenis</th>
            <th>Jabatan / Bagian</th>
            <th>Fraksi</th>
            <th>Komisi</th>
            <th>Dapil</th>
            <th>Pendaftaran</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($pengguna as $item)
            @php $sudah = filled($item->email); @endphp
            <tr>
                <td>{{ $pengguna->firstItem() + $loop->index }}</td>
                <td><a class="nama" href="{{ route('admin.pengguna.show', $item->id) }}">{{ $item->nama }}</a></td>
                <td>{{ $item->email ?: '-' }}</td>
                <td>{{ $item->jenis_pengguna ? ucfirst($item->jenis_pengguna) : '-' }}</td>
                <td>{{ $item->jabatan ?: ($item->bagian ?: '-') }}</td>
                <td>{{ $item->fraksi->nama ?? '-' }}</td>
                <td>{{ $item->komisi->nama ?? '-' }}</td>
                <td>{{ $item->dapil->nama ?? '-' }}</td>
                <td>
                    <span class="pg-lencana {{ $sudah ? 'sudah' : 'belum' }}">
                        {{ $sudah ? 'Sudah daftar' : 'Belum daftar' }}
                    </span>
                </td>
                <td>
                    <div class="pg-aksi">
                        <a href="{{ route('admin.pengguna.show', $item->id) }}" class="pg-btn kecil abu">Detail</a>
                        <a href="{{ route('admin.pengguna.edit', $item->id) }}" class="pg-btn kecil">Edit</a>
                        <form method="POST" action="{{ route('admin.pengguna.destroy', $item->id) }}"
                              onsubmit="return confirm('Hapus pengguna {{ addslashes($item->nama) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="pg-btn kecil merah">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="10" class="pg-kosong">Belum ada data pengguna.</td></tr>
        @endforelse
    </tbody>
</table>
</div>

<div style="margin-top: 16px;">
    {{ $pengguna->links() }}
</div>
@endsection
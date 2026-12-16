@extends('admin.layouts.app')

@section('judul', 'Anggota DPRD')

@section('isi')
<style>
    .ang-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
    .ang-head h1 { margin: 0; }
    .ang-btn { display: inline-block; padding: 8px 14px; border-radius: 8px; border: 0; background: var(--biru-tua); color: #fff; text-decoration: none; font-size: 14px; font-weight: 600; cursor: pointer; }
    .ang-btn.abu { background: var(--teks-redup); }
    .ang-btn.merah { background: #B94A4A; }
    .ang-btn.kecil { padding: 5px 10px; font-size: 13px; }
    .ang-cari { display: flex; gap: 8px; margin-bottom: 16px; }
    .ang-cari input { flex: 1; max-width: 320px; padding: 8px 10px; border: 1px solid #C5D8EE; border-radius: 8px; }
    .ang-tabel { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; }
    .ang-tabel th, .ang-tabel td { padding: 10px 12px; border-bottom: 1px solid var(--krem-tua); text-align: left; font-size: 14px; vertical-align: middle; }
    .ang-tabel th { background: var(--biru-muda); color: var(--biru-tua); }
    .ang-aksi { display: flex; gap: 6px; }
    .ang-aksi form { margin: 0; }
    .ang-kosong { text-align: center; color: var(--teks-redup); padding: 24px; }
</style>

<div class="ang-head">
    <h1>Anggota DPRD</h1>
    <a href="{{ route('admin.anggota.create') }}" class="ang-btn">+ Tambah Anggota</a>
</div>

<form method="GET" action="{{ route('admin.anggota.index') }}" class="ang-cari">
    <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama anggota...">
    <button type="submit" class="ang-btn">Cari</button>
    @if ($cari !== '')
        <a href="{{ route('admin.anggota.index') }}" class="ang-btn abu">Reset</a>
    @endif
</form>

<table class="ang-tabel">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Fraksi</th>
            <th>Dapil</th>
            <th>Komisi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($anggota as $item)
            <tr>
                <td>{{ $anggota->firstItem() + $loop->index }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->jabatan }}</td>
                <td>{{ $item->fraksi ?? '-' }}</td>
                <td>{{ $item->dapil ?? '-' }}</td>
                <td>{{ $item->komisi ?? '-' }}</td>
                <td>
                    <div class="ang-aksi">
                        <a href="{{ route('admin.anggota.edit', $item->id) }}" class="ang-btn kecil">Edit</a>
                        <form method="POST" action="{{ route('admin.anggota.destroy', $item->id) }}"
                              onsubmit="return confirm('Hapus anggota {{ $item->nama }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ang-btn kecil merah">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="ang-kosong">Belum ada data anggota.</td></tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top: 16px;">
    {{ $anggota->links() }}
</div>
@endsection
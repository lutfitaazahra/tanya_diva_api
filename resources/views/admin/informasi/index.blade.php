@extends('admin.layouts.app')

@section('judul', $judulGrup)

@section('isi')
<style>
    .in-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
    .in-head h1 { margin: 0; }
    .in-btn { display: inline-block; padding: 8px 14px; border-radius: 8px; border: 0; background: var(--biru-tua); color: #fff; text-decoration: none; font-size: 14px; font-weight: 600; cursor: pointer; }
    .in-btn.abu { background: var(--teks-redup); }
    .in-btn.merah { background: #B94A4A; }
    .in-btn.kecil { padding: 5px 10px; font-size: 13px; }
    .in-cari { display: flex; gap: 8px; margin-bottom: 16px; }
    .in-cari input[type=text] { flex: 1; max-width: 320px; padding: 8px 10px; border: 1px solid #C5D8EE; border-radius: 8px; }
    .in-tabel { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; }
    .in-tabel th, .in-tabel td { padding: 10px 12px; border-bottom: 1px solid var(--krem-tua); text-align: left; font-size: 14px; vertical-align: middle; }
    .in-tabel th { background: var(--biru-muda); color: var(--biru-tua); }
    .in-aksi { display: flex; gap: 6px; }
    .in-aksi form { margin: 0; }
    .in-kosong { text-align: center; color: var(--teks-redup); padding: 24px; }
</style>

<div class="in-head">
    <h1>{{ $judulGrup }}</h1>
    <a href="{{ route('admin.informasi.create', ['kategori' => $grup]) }}" class="in-btn">+ Tambah</a>
</div>

<form method="GET" action="{{ route('admin.informasi.index') }}" class="in-cari">
    <input type="hidden" name="kategori" value="{{ $grup }}">
    <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari judul...">
    <button type="submit" class="in-btn">Cari</button>
    @if ($cari !== '')
        <a href="{{ route('admin.informasi.index', ['kategori' => $grup]) }}" class="in-btn abu">Reset</a>
    @endif
</form>

<table class="in-tabel">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            @if ($banyakKategori)
                <th>Kategori</th>
            @endif
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($informasi as $item)
            <tr>
                <td>{{ $informasi->firstItem() + $loop->index }}</td>
                <td>{{ $item->judul }}</td>
                @if ($banyakKategori)
                    <td>{{ $labelKategori[$item->kategori] ?? $item->kategori }}</td>
                @endif
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                <td>
                    <div class="in-aksi">
                        <a href="{{ route('admin.informasi.edit', $item->id) }}" class="in-btn kecil">Edit</a>
                        <form method="POST" action="{{ route('admin.informasi.destroy', $item->id) }}"
                              onsubmit="return confirm('Hapus {{ addslashes($item->judul) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="in-btn kecil merah">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ $banyakKategori ? 5 : 4 }}" class="in-kosong">Belum ada data.</td></tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top: 16px;">
    {{ $informasi->links() }}
</div>
@endsection
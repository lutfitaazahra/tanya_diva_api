@extends('admin.layouts.app')

@section('judul', 'AKD')

@section('isi')
<style>
    .ak-card { background: #fff; padding: 24px; border-radius: 12px; }
    .ak-card h2 { margin: 0 0 16px; font-size: 18px; color: var(--biru-tua); }
    .ak-baris { display: flex; gap: 8px; align-items: center; padding: 8px 0; border-bottom: 1px solid var(--krem-tua); }
    .ak-baris form { margin: 0; }
    .ak-baris .nama { flex: 1; }
    .ak-baris input { width: 100%; padding: 8px 10px; border: 1px solid #C5D8EE; border-radius: 8px; }
    .ak-jml { font-size: 13px; color: var(--teks-redup); white-space: nowrap; min-width: 90px; }
    .ak-btn { padding: 8px 14px; border-radius: 8px; border: 0; background: var(--biru-tua); color: #fff; font-size: 14px; font-weight: 600; cursor: pointer; }
    .ak-btn.simpan { background: var(--biru-muda); color: var(--biru-tua); }
    .ak-btn.hapus { background: #F8DEDE; color: #8C3030; }
    .ak-err { color: #B94A4A; font-size: 13px; margin-bottom: 8px; }
</style>

<h1>Alat Kelengkapan Dewan (AKD)</h1>

<div class="ak-card">
    <h2>Data AKD ({{ $akd->count() }})</h2>

    @error('nama') <div class="ak-err">{{ $message }}</div> @enderror


    <form method="POST" action="{{ route('admin.akd.store') }}" class="ak-baris">
        @csrf
        <div class="nama"><input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama AKD baru (misal: Komisi I)"></div>
        <button type="submit" class="ak-btn">+ Tambah</button>
    </form>

    @forelse ($akd as $item)
        <div class="ak-baris">
            <form method="POST" action="{{ route('admin.akd.update', $item->id) }}" class="nama" style="display:flex; gap:8px; flex:1;">
                @csrf
                @method('PUT')
                <input type="text" name="nama" value="{{ $item->nama }}">
                <span class="ak-jml">{{ $item->jumlah_anggota }} anggota</span>
                <button type="submit" class="ak-btn simpan">Simpan</button>
            </form>
            <a href="{{ route('admin.akd.anggota.index', $item->id) }}" class="ak-btn simpan" style="text-decoration:none;">Anggota</a>
            <form method="POST" action="{{ route('admin.akd.destroy', $item->id) }}"
                  onsubmit="return confirm('Hapus AKD {{ $item->nama }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="ak-btn hapus">Hapus</button>
            </form>
        </div>
    @empty
        <div class="ak-baris">Belum ada data AKD.</div>
    @endforelse
</div>
@endsection
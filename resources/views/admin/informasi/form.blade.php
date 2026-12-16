@extends('admin.layouts.app')

@php
    $judulHalaman = ($item ? 'Edit ' : 'Tambah ') . $judulGrup;
@endphp

@section('judul', $judulHalaman)

@section('isi')
<style>
    .fm-wrap { max-width: 720px; background: #fff; padding: 24px; border-radius: 8px; }
    .fm-wrap h1 { margin-bottom: 16px; }
    .fm-grup { margin-bottom: 14px; }
    .fm-grup label { display: block; margin-bottom: 4px; font-size: 14px; font-weight: 600; }
    .fm-grup input, .fm-grup select, .fm-grup textarea { width: 100%; padding: 8px 10px; border: 1px solid #C5D8EE; border-radius: 8px; font-family: inherit; font-size: 14px; }
    .fm-grup textarea { min-height: 200px; resize: vertical; }
    .fm-err { color: #B94A4A; font-size: 13px; margin-top: 4px; }
    .fm-btn { display: inline-block; padding: 8px 16px; border-radius: 8px; border: 0; background: var(--biru-tua); color: #fff; text-decoration: none; font-size: 14px; font-weight: 600; cursor: pointer; }
    .fm-btn.abu { background: var(--teks-redup); }
</style>

<div class="fm-wrap">
    <h1>{{ $judulHalaman }}</h1>

    <form method="POST"
          action="{{ $item ? route('admin.informasi.update', $item->id) : route('admin.informasi.store') }}">
        @csrf
        @if ($item)
            @method('PUT')
        @endif

        @if (count($pilihanKategori) > 1)
            <div class="fm-grup">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    @foreach ($pilihanKategori as $kunci => $label)
                        <option value="{{ $kunci }}" @selected(old('kategori', $kategoriDipilih) === $kunci)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('kategori') <div class="fm-err">{{ $message }}</div> @enderror
            </div>
        @else
            <input type="hidden" name="kategori" value="{{ $kategoriDipilih }}">
        @endif

        <div class="fm-grup">
            <label for="judul">Judul</label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $item->judul ?? '') }}" required>
            @error('judul') <div class="fm-err">{{ $message }}</div> @enderror
        </div>

        <div class="fm-grup">
            <label for="tanggal">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal"
                   value="{{ old('tanggal', isset($item->tanggal) ? \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
            @error('tanggal') <div class="fm-err">{{ $message }}</div> @enderror
        </div>

        <div class="fm-grup">
            <label for="isi">Isi</label>
            <textarea id="isi" name="isi" required>{{ old('isi', $item->isi ?? '') }}</textarea>
            @error('isi') <div class="fm-err">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="fm-btn">Simpan</button>
        <a href="{{ route('admin.informasi.index', ['kategori' => $grup]) }}" class="fm-btn abu">Batal</a>
    </form>
</div>
@endsection
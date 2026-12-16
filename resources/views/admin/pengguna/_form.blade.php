@extends('admin.layouts.app')

@section('judul', $anggota ? 'Edit Anggota' : 'Tambah Anggota')

@section('isi')
<style>
    .fm-wrap { max-width: 640px; background: #fff; padding: 24px; border-radius: 8px; }
    .fm-wrap h1 { margin-bottom: 16px; }
    .fm-grup { margin-bottom: 14px; }
    .fm-grup label { display: block; margin-bottom: 4px; font-size: 14px; font-weight: 600; }
    .fm-grup input, .fm-grup select { width: 100%; padding: 8px 10px; border: 1px solid #C5D8EE; border-radius: 8px; }
    .fm-err { color: #B94A4A; font-size: 13px; margin-top: 4px; }
    .fm-btn { display: inline-block; padding: 8px 16px; border-radius: 8px; border: 0; background: var(--biru-tua); color: #fff; text-decoration: none; font-size: 14px; font-weight: 600; cursor: pointer; }
    .fm-btn.abu { background: var(--teks-redup); }
</style>

<div class="fm-wrap">
    <h1>{{ $anggota ? 'Edit Anggota' : 'Tambah Anggota' }}</h1>

    <form method="POST"
          action="{{ $anggota ? route('admin.anggota.update', $anggota->id) : route('admin.anggota.store') }}">
        @csrf
        @if ($anggota)
            @method('PUT')
        @endif

        <div class="fm-grup">
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $anggota->nama ?? '') }}" required>
            @error('nama') <div class="fm-err">{{ $message }}</div> @enderror
        </div>

        <div class="fm-grup">
            <label for="nomor_anggota">Nomor Anggota</label>
            <input type="text" id="nomor_anggota" name="nomor_anggota" value="{{ old('nomor_anggota', $anggota->nomor_anggota ?? '') }}">
            @error('nomor_anggota') <div class="fm-err">{{ $message }}</div> @enderror
        </div>

        <div class="fm-grup">
            <label for="jabatan">Jabatan</label>
            <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan', $anggota->jabatan ?? '') }}" required>
            @error('jabatan') <div class="fm-err">{{ $message }}</div> @enderror
        </div>

        <div class="fm-grup">
            <label for="jabatan_fraksi">Jabatan di Fraksi</label>
            <input type="text" id="jabatan_fraksi" name="jabatan_fraksi" value="{{ old('jabatan_fraksi', $anggota->jabatan_fraksi ?? '') }}">
            @error('jabatan_fraksi') <div class="fm-err">{{ $message }}</div> @enderror
        </div>

        <div class="fm-grup">
            <label for="fraksi_id">Fraksi</label>
            <select id="fraksi_id" name="fraksi_id">
                <option value="">-- Pilih fraksi --</option>
                @foreach ($fraksi as $f)
                    <option value="{{ $f->id }}" @selected(old('fraksi_id', $anggota->fraksi_id ?? '') == $f->id)>{{ $f->nama }}</option>
                @endforeach
            </select>
            @error('fraksi_id') <div class="fm-err">{{ $message }}</div> @enderror
        </div>

        <div class="fm-grup">
            <label for="dapil_id">Dapil</label>
            <select id="dapil_id" name="dapil_id">
                <option value="">-- Pilih dapil --</option>
                @foreach ($dapil as $d)
                    <option value="{{ $d->id }}" @selected(old('dapil_id', $anggota->dapil_id ?? '') == $d->id)>{{ $d->nama }}</option>
                @endforeach
            </select>
            @error('dapil_id') <div class="fm-err">{{ $message }}</div> @enderror
        </div>

        <div class="fm-grup">
            <label for="komisi_id">Komisi</label>
            <select id="komisi_id" name="komisi_id">
                <option value="">-- Pilih komisi --</option>
                @foreach ($komisi as $k)
                    <option value="{{ $k->id }}" @selected(old('komisi_id', $anggota->komisi_id ?? '') == $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
            @error('komisi_id') <div class="fm-err">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="fm-btn">Simpan</button>
        <a href="{{ route('admin.anggota.index') }}" class="fm-btn abu">Batal</a>
    </form>
</div>
@endsection
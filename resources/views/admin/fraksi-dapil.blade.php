@extends('admin.layouts.app')

@section('judul', 'Fraksi dan Dapil')

@push('gaya')
    <style>
        h1 { color: var(--biru-tua); }
        .grid { display: grid; gap: 20px; }
        .kartu {
            padding: 20px; background: #ffffff; border: 1px solid var(--krem-tua); border-radius: 16px;
            box-shadow: 0 2px 12px rgba(59, 95, 138, 0.08);
        }
        .kartu h2 { margin: 0 0 14px; font-size: 18px; color: var(--biru-tua); }
        .baris { display: flex; flex-wrap: wrap; gap: 8px; padding: 8px 0; border-bottom: 1px solid var(--krem-tua); }
        .baris:last-child { border-bottom: 0; }
        .baris form { margin: 0; }
        .baris .ubah { display: flex; flex: 1; flex-wrap: wrap; gap: 8px; }
        .baris input[type="text"] {
            flex: 1; min-width: 160px; padding: 8px 12px; font: inherit; font-size: 14px;
            border: 1px solid var(--krem-tua); border-radius: 8px;
        }
        .tombol {
            padding: 8px 14px; border: 0; border-radius: 8px; cursor: pointer; font: inherit;
            font-size: 13px; font-weight: 600; background: var(--biru-tua); color: #ffffff;
        }
        .tombol.muda { background: var(--biru-muda); color: var(--biru-tua); }
        .tombol.merah { background: #fde4e4; color: #b42323; }
        .pesan { padding: 12px 16px; margin-bottom: 16px; border-radius: 10px; font-size: 14px; background: #dcf5e4; color: #1e7a41; }
        .pesan.gagal { background: #fde4e4; color: #b42323; }
        .kosong { color: var(--teks-redup); font-size: 14px; }
    </style>
@endpush

@section('isi')
    <h1>Fraksi dan Dapil</h1>

    @if (session('success'))
        <div class="pesan">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="pesan gagal">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="pesan gagal">{{ $errors->first() }}</div>
    @endif

    <div class="grid">
        @foreach (['fraksi' => $fraksi, 'dapil' => $dapil] as $jenis => $daftar)
            <div class="kartu">
                <h2>Data {{ ucfirst($jenis) }} ({{ $daftar->count() }})</h2>

                <div class="baris">
                    <form class="ubah" method="POST" action="{{ route('admin.fraksi-dapil.store', $jenis) }}">
                        @csrf
                        <input type="text" name="nama" placeholder="Nama {{ $jenis }} baru" required>
                        @if ($jenis === 'dapil')
                            <input type="text" name="wilayah" placeholder="Wilayah" required>
                        @endif
                        <button class="tombol">+ Tambah</button>
                    </form>
                </div>

                @forelse ($daftar as $item)
                    <div class="baris">
                        <form class="ubah" method="POST" action="{{ route('admin.fraksi-dapil.update', [$jenis, $item->id]) }}">
                            @csrf
                            @method('PUT')
                            <input type="text" name="nama" value="{{ $item->nama }}" required>
                            @if ($jenis === 'dapil')
                                <input type="text" name="wilayah" value="{{ $item->wilayah }}" required>
                            @endif
                            <button class="tombol muda">Simpan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.fraksi-dapil.destroy', [$jenis, $item->id]) }}"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="tombol merah">Hapus</button>
                        </form>
                    </div>
                @empty
                    <p class="kosong">Belum ada data {{ $jenis }}.</p>
                @endforelse
            </div>
        @endforeach
    </div>
@endsection
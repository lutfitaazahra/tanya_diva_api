@extends('admin.layouts.app')

@section('judul', 'Sinkronisasi Setwan')

@push('gaya')
<style>
    .kartu {
        background: #ffffff;
        border: 1px solid var(--krem-tua);
        border-radius: 12px;
        padding: 18px 20px;
        margin-bottom: 18px;
    }
    .kartu h2 { margin: 0 0 4px; font-size: 17px; color: var(--biru-tua); }
    .kartu p { margin: 0 0 12px; font-size: 14px; color: var(--teks-redup); }
    .kartu form { display: flex; flex-wrap: wrap; align-items: center; gap: 14px; margin: 0; }
    .btn-biru {
        padding: 9px 16px;
        border: 0;
        border-radius: 8px;
        background: var(--biru-tua);
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-biru:hover { background: #2F4D72; }
    .btn-biru:disabled { opacity: .6; cursor: wait; }
    .cek { font-size: 14px; display: flex; align-items: center; gap: 6px; }
    table.ringkas { width: 100%; border-collapse: collapse; font-size: 14px; }
    table.ringkas th, table.ringkas td {
        text-align: left;
        padding: 9px 12px;
        border-bottom: 1px solid var(--krem-tua);
    }
    table.ringkas th { background: var(--krem); color: var(--biru-tua); }
    .keluaran {
        background: #1F2A37;
        color: #E5EDF5;
        border-radius: 8px;
        padding: 12px 14px;
        font-size: 13px;
        white-space: pre-wrap;
        overflow-x: auto;
        margin: 0;
    }
</style>
@endpush

@section('isi')
    <h1>Sinkronisasi Setwan</h1>

    <div class="kartu">
        <h2>Berita dan agenda terbaru</h2>
        <p>Mengambil halaman pertama berita dari situs Setwan. Berita yang benar-benar baru akan disimpan.</p>
        <form method="POST" action="{{ route('admin.sinkronisasi.jalankan', 'berita') }}">
            @csrf
            <label class="cek">
                <input type="checkbox" name="kirim_notif" value="1">
                Kirim notifikasi ke aplikasi untuk berita baru
            </label>
            <button type="submit" class="btn-biru">Ambil berita</button>
        </form>
    </div>

    <div class="kartu">
        <h2>Profil Setwan</h2>
        <p>Memperbarui halaman profil Setwan yang menjadi bahan jawaban chatbot.</p>
        <form method="POST" action="{{ route('admin.sinkronisasi.jalankan', 'profil') }}">
            @csrf
            <button type="submit" class="btn-biru">Ambil profil</button>
        </form>
    </div>

    <div class="kartu">
        <h2>Data informasi saat ini</h2>
        <p>
            Total {{ $total }} data.
            @if ($terakhir)
                Terakhir diperbarui {{ \Carbon\Carbon::parse($terakhir)->translatedFormat('d M Y, H:i') }}.
            @endif
        </p>
        <table class="ringkas">
            <thead>
                <tr><th>Kategori</th><th>Jumlah</th></tr>
            </thead>
            <tbody>
                @forelse ($perKategori as $baris)
                    <tr>
                        <td>{{ $baris->kategori }}</td>
                        <td>{{ $baris->total }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (session('keluaran'))
        <div class="kartu">
            <h2>Keluaran proses</h2>
            <pre class="keluaran">{{ session('keluaran') }}</pre>
        </div>
    @endif

    <script>
        document.querySelectorAll('.kartu form').forEach(function (f) {
            f.addEventListener('submit', function () {
                var b = f.querySelector('button[type=submit]');
                b.disabled = true;
                b.textContent = 'Memproses...';
            });
        });
    </script>
@endsection
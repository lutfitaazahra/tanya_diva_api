@extends('admin.layouts.app')
@section('judul', 'Laporan Masalah')

@push('gaya')
<style>
    .filter { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }
    .filter a {
        padding: 7px 14px; border-radius: 999px; font-size: 13px; font-weight: 600;
        text-decoration: none; background: #fff; color: var(--biru-tua);
        border: 1px solid var(--krem-tua);
    }
    .filter a.aktif { background: var(--biru-tua); color: #fff; border-color: var(--biru-tua); }

    .lap {
        background: #fff; border: 1px solid var(--krem-tua); border-radius: 12px;
        padding: 16px 18px; margin-bottom: 14px;
    }
    .lap-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; }
    .lap h3 { margin: 0 0 4px; font-size: 16px; color: var(--biru-tua); }
    .lap .meta { font-size: 12px; color: var(--teks-redup); }
    .lap .isi-lap { margin: 10px 0; font-size: 14px; white-space: pre-wrap; }

    .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
    .badge-baru     { background: #F8D9D6; color: #9B2C23; }
    .badge-diproses { background: #FBE6D0; color: #9A5B12; }
    .badge-selesai  { background: #DDEFE3; color: #2F6B45; }
    .badge-kat      { background: var(--biru-muda); color: var(--biru-tua); margin-right: 6px; }

    .lap form.ubah { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-top: 10px; }
    .lap select, .lap input[type=text] {
        padding: 8px 10px; border: 1px solid var(--krem-tua); border-radius: 8px;
        font-size: 13px; background: #fff; color: var(--teks);
    }
    .lap input[type=text] { flex: 1; min-width: 180px; }
    .btn-biru {
        padding: 8px 14px; border: 0; border-radius: 8px; background: var(--biru-tua);
        color: #fff; font-size: 13px; font-weight: 600; cursor: pointer;
    }
    .btn-hapus {
        padding: 8px 14px; border: 1px solid #E3B5B0; border-radius: 8px; background: #fff;
        color: #9B2C23; font-size: 13px; font-weight: 600; cursor: pointer;
    }
    .kosong { text-align: center; color: #999; padding: 30px 0; background: #fff; border-radius: 12px; border: 1px solid var(--krem-tua); }
    .halaman { margin-top: 16px; }
</style>
@endpush

@section('isi')
    <h1>Laporan Masalah</h1>

    <div class="filter">
        <a href="{{ route('admin.laporan-masalah.index') }}" class="{{ ! $status ? 'aktif' : '' }}">
            Semua ({{ array_sum($hitung) }})
        </a>
        @foreach($daftarStatus as $s)
            <a href="{{ route('admin.laporan-masalah.index', ['status' => $s]) }}"
               class="{{ $status === $s ? 'aktif' : '' }}">
                {{ ucfirst($s) }} ({{ $hitung[$s] ?? 0 }})
            </a>
        @endforeach
    </div>

    @forelse($laporan as $l)
        <div class="lap">
            <div class="lap-head">
                <div>
                    <h3>{{ $l->judul }}</h3>
                    <div class="meta">
                        {{ $l->nama_pelapor ?? 'Pengguna tidak dikenal' }}
                        @if($l->email_pelapor) · {{ $l->email_pelapor }} @endif
                        · {{ \Carbon\Carbon::parse($l->created_at)->locale('id')->translatedFormat('d M Y, H:i') }}
                    </div>
                    <div class="meta">
                        @if($l->versi_aplikasi) Versi {{ $l->versi_aplikasi }} @endif
                        @if($l->perangkat) · {{ $l->perangkat }} @endif
                    </div>
                </div>
                <div>
                    <span class="badge badge-kat">{{ ucfirst($l->kategori) }}</span>
                    <span class="badge badge-{{ $l->status }}">{{ ucfirst($l->status) }}</span>
                </div>
            </div>

            <div class="isi-lap">{{ $l->isi }}</div>

            <form class="ubah" method="POST" action="{{ route('admin.laporan-masalah.update', ['id' => $l->id, 'status' => $status]) }}">
                @csrf
                @method('PUT')
                <select name="status">
                    @foreach($daftarStatus as $s)
                        <option value="{{ $s }}" {{ $l->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <input type="text" name="catatan_admin" value="{{ $l->catatan_admin }}" placeholder="Catatan admin (opsional)">
                <button type="submit" class="btn-biru">Simpan</button>
            </form>

            <form method="POST" action="{{ route('admin.laporan-masalah.destroy', $l->id) }}"
                  style="margin-top:8px" onsubmit="return confirm('Hapus laporan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-hapus">Hapus</button>
            </form>
        </div>
    @empty
        <div class="kosong">Belum ada laporan masalah.</div>
    @endforelse

    <div class="halaman">{{ $laporan->links() }}</div>
@endsection
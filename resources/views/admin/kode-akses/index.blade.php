@extends('admin.layouts.app')

@section('judul', 'Kode Akses')

@section('isi')
<style>
    .ka-card { background: #fff; padding: 24px; border-radius: 12px; margin-bottom: 20px; }
    .ka-card h2 { margin: 0 0 16px; font-size: 18px; color: var(--biru-tua); }
    .ka-ringkas { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 16px; font-size: 14px; color: var(--teks-redup); }
    .ka-ringkas b { color: var(--biru-tua); }
    .ka-buat { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
    .ka-buat select, .ka-buat input { padding: 8px 10px; border: 1px solid #C5D8EE; border-radius: 8px; background: #fff; }
    .ka-buat input { width: 90px; }
    .ka-btn { padding: 8px 14px; border-radius: 8px; border: 0; background: var(--biru-tua); color: #fff; font-size: 14px; font-weight: 600; cursor: pointer; }
    .ka-btn.hapus { background: #F8DEDE; color: #8C3030; padding: 5px 10px; font-size: 13px; }
    .ka-err { color: #B94A4A; font-size: 13px; margin-top: 8px; }
    .ka-tabel { width: 100%; border-collapse: collapse; }
    .ka-tabel th, .ka-tabel td { padding: 10px 12px; border-bottom: 1px solid var(--krem-tua); text-align: left; font-size: 14px; vertical-align: middle; }
    .ka-tabel th { background: var(--biru-muda); color: var(--biru-tua); }
    .ka-kode { font-family: Consolas, monospace; font-weight: 700; letter-spacing: 1px; }
    .ka-lencana { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
    .ka-lencana.bebas { background: #DDEFE3; color: #2F6B45; }
    .ka-lencana.pakai { background: #EFE6D2; color: #6B7A8C; }
    .ka-aksi form { margin: 0; }
    .ka-kosong { text-align: center; color: var(--teks-redup); padding: 24px; }
</style>

<h1>Kode Akses Pendaftaran</h1>

<div class="ka-card">
    <h2>Buat Kode Baru</h2>

    <div class="ka-ringkas">
        <span>Total kode: <b>{{ $ringkasan['total'] }}</b></span>
        <span>Belum dipakai: <b>{{ $ringkasan['bebas'] }}</b></span>
    </div>

    <form method="POST" action="{{ route('admin.kode-akses.store') }}" class="ka-buat">
        @csrf
        <select name="jenis" required>
            @foreach ($jenisList as $j)
                <option value="{{ $j }}" @selected(old('jenis') === $j)>{{ ucfirst($j) }}</option>
            @endforeach
        </select>
        <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" max="20" required>
        <button type="submit" class="ka-btn">+ Buat Kode</button>
    </form>

    @error('jenis') <div class="ka-err">{{ $message }}</div> @enderror
    @error('jumlah') <div class="ka-err">{{ $message }}</div> @enderror
</div>

<div class="ka-card">
    <h2>Daftar Kode</h2>

    <table class="ka-tabel">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Jenis</th>
                <th>Status</th>
                <th>Dipakai pada</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kode as $item)
                <tr>
                    <td class="ka-kode">{{ $item->kode }}</td>
                    <td>{{ ucfirst($item->jenis ?? '-') }}</td>
                    <td>
                        @if ($item->dipakai_pada)
                            <span class="ka-lencana pakai">Terpakai</span>
                        @else
                            <span class="ka-lencana bebas">Belum dipakai</span>
                        @endif
                    </td>
                    <td>{{ $item->dipakai_pada ? \Carbon\Carbon::parse($item->dipakai_pada)->format('d/m/Y H:i') : '-' }}</td>
                    <td class="ka-aksi">
                        @if (! $item->dipakai_pada)
                            <form method="POST" action="{{ route('admin.kode-akses.destroy', $item->id) }}"
                                  onsubmit="return confirm('Hapus kode {{ $item->kode }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ka-btn hapus">Hapus</button>
                            </form>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="ka-kosong">Belum ada kode akses.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 16px;">
        {{ $kode->links() }}
    </div>
</div>
@endsection
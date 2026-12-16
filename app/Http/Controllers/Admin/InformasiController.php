<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InformasiController extends Controller
{
    private const KATEGORI = [
        'pengumuman' => 'Pengumuman',
        'panduan' => 'Panduan',
        'faq' => 'FAQ',
        'profil' => 'Profil Sekretariat',
    ];

    private const GRUP = [
        'pengumuman' => ['label' => 'Pengumuman', 'isi' => ['pengumuman']],
        'panduan-faq' => ['label' => 'Panduan & FAQ', 'isi' => ['panduan', 'faq']],
        'profil' => ['label' => 'Profil Sekretariat', 'isi' => ['profil']],
    ];

    public function index(Request $request)
    {
        $grup = $this->grupValid((string) $request->query('kategori', ''));
        $isi = self::GRUP[$grup]['isi'];
        $cari = trim((string) $request->query('cari', ''));

        $informasi = DB::table('informasis')
            ->whereIn('kategori', $isi)
            ->when($cari !== '', fn ($q) => $q->where('judul', 'like', "%{$cari}%"))
            ->when(
                count($isi) > 1,
                fn ($q) => $q->orderByDesc('kategori')->orderBy('id'),
                fn ($q) => $q->orderByDesc('tanggal')->orderByDesc('id')
            )
            ->select('id', 'judul', 'kategori', 'tanggal')
            ->paginate(15)
            ->withQueryString();

        return view('admin.informasi.index', [
            'informasi' => $informasi,
            'grup' => $grup,
            'judulGrup' => self::GRUP[$grup]['label'],
            'banyakKategori' => count($isi) > 1,
            'labelKategori' => self::KATEGORI,
            'cari' => $cari,
        ]);
    }

    public function create(Request $request)
    {
        $grup = $this->grupValid((string) $request->query('kategori', ''));

        return $this->form(null, $grup, self::GRUP[$grup]['isi'][0]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::table('informasis')->insert($data + [
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.informasi.index', ['kategori' => $this->grupDariKategori($data['kategori'])])
            ->with('sukses', self::KATEGORI[$data['kategori']] . ' berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $item = $this->cariItem($id);

        return $this->form($item, $this->grupDariKategori($item->kategori), $item->kategori);
    }

    public function update(Request $request, int $id)
    {
        $this->cariItem($id);
        $data = $this->validasi($request);

        DB::table('informasis')->where('id', $id)
            ->update($data + ['updated_at' => now()]);

        return redirect()
            ->route('admin.informasi.index', ['kategori' => $this->grupDariKategori($data['kategori'])])
            ->with('sukses', self::KATEGORI[$data['kategori']] . ' berhasil diubah.');
    }

    public function destroy(int $id)
    {
        $item = $this->cariItem($id);

        DB::table('informasis')->where('id', $id)->delete();

        return redirect()
            ->route('admin.informasi.index', ['kategori' => $this->grupDariKategori($item->kategori)])
            ->with('sukses', 'Data berhasil dihapus.');
    }

    private function grupValid(string $grup): string
    {
        return isset(self::GRUP[$grup]) ? $grup : 'pengumuman';
    }

    private function grupDariKategori(string $kategori): string
    {
        foreach (self::GRUP as $kunci => $grup) {
            if (in_array($kategori, $grup['isi'], true)) {
                return $kunci;
            }
        }

        return 'pengumuman';
    }

    private function cariItem(int $id): object
    {
        $item = DB::table('informasis')->where('id', $id)->first();

        abort_if(! $item, 404);

        return $item;
    }

    private function form(?object $item, string $grup, string $kategoriDipilih)
    {
        $pilihan = [];
        foreach (self::GRUP[$grup]['isi'] as $k) {
            $pilihan[$k] = self::KATEGORI[$k];
        }

        return view('admin.informasi.form', [
            'item' => $item,
            'grup' => $grup,
            'judulGrup' => self::GRUP[$grup]['label'],
            'pilihanKategori' => $pilihan,
            'kategoriDipilih' => $kategoriDipilih,
        ]);
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:pengumuman,panduan,faq,profil'],
            'isi' => ['required', 'string'],
            'tanggal' => ['required', 'date'],
        ]);
    }
}
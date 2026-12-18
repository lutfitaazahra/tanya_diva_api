<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AkdAnggotaController extends Controller
{
    private const JABATAN = ['Ketua', 'Wakil Ketua', 'Sekretaris', 'Anggota'];

    public function index(int $id)
    {
        $akd = $this->cari($id);

        $daftar = DB::table('anggota_akd')
            ->join('anggotas', 'anggotas.id', '=', 'anggota_akd.anggota_id')
            ->where('anggota_akd.komisi_id', $id)
            ->orderByRaw("FIELD(anggota_akd.jabatan, 'Ketua', 'Wakil Ketua', 'Sekretaris', 'Anggota')")
            ->orderBy('anggotas.nama')
            ->get(['anggota_akd.id', 'anggota_akd.jabatan', 'anggotas.nama']);

        $pilihan = DB::table('anggotas')
            ->whereNotIn('id', DB::table('anggota_akd')->where('komisi_id', $id)->pluck('anggota_id'))
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return view('admin.akd.anggota', compact('akd', 'daftar', 'pilihan') + ['jabatan' => self::JABATAN]);
    }

    public function store(Request $request, int $id)
    {
        $akd = $this->cari($id);

        $data = $request->validate([
            'anggota_id' => ['required', 'integer', 'exists:anggotas,id'],
            'jabatan' => ['required', 'in:' . implode(',', self::JABATAN)],
        ]);

        // satu anggota hanya boleh di satu Komisi
        if (str_starts_with($akd->nama, 'Komisi')) {
            DB::table('anggota_akd')
                ->where('anggota_id', $data['anggota_id'])
                ->whereIn('komisi_id', DB::table('komisis')->where('nama', 'like', 'Komisi%')->pluck('id'))
                ->delete();

            DB::table('anggotas')->where('id', $data['anggota_id'])->update(['komisi_id' => $id]);
        }

        DB::table('anggota_akd')->updateOrInsert(
            ['anggota_id' => $data['anggota_id'], 'komisi_id' => $id],
            ['jabatan' => $data['jabatan'], 'created_at' => now(), 'updated_at' => now()]
        );

        return back()->with('sukses', 'Anggota berhasil ditambahkan.');
    }

    public function update(Request $request, int $id, int $baris)
    {
        $data = $request->validate([
            'jabatan' => ['required', 'in:' . implode(',', self::JABATAN)],
        ]);

        DB::table('anggota_akd')->where('komisi_id', $id)->where('id', $baris)
            ->update($data + ['updated_at' => now()]);

        return back()->with('sukses', 'Jabatan berhasil diubah.');
    }

    public function destroy(int $id, int $baris)
    {
        $row = DB::table('anggota_akd')->where('komisi_id', $id)->where('id', $baris)->first();
        abort_unless($row, 404);

        DB::table('anggotas')->where('id', $row->anggota_id)->where('komisi_id', $id)
            ->update(['komisi_id' => null]);
        DB::table('anggota_akd')->where('id', $baris)->delete();

        return back()->with('sukses', 'Anggota dikeluarkan dari AKD.');
    }

    private function cari(int $id): object
    {
        $akd = DB::table('komisis')->where('id', $id)->first();
        abort_unless($akd, 404);

        return $akd;
    }
}
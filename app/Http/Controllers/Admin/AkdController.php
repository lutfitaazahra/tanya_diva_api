<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AkdController extends Controller
{
    public function index()
    {
        $akd = DB::table('komisis')
            ->leftJoin('anggota_akd', 'anggota_akd.komisi_id', '=', 'komisis.id')
            ->groupBy('komisis.id', 'komisis.nama')
            ->orderBy('komisis.nama')
            ->select('komisis.id', 'komisis.nama', DB::raw('COUNT(anggota_akd.id) as jumlah_anggota'))
            ->get();

        return view('admin.akd.index', compact('akd'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:komisis,nama'],
        ]);

        DB::table('komisis')->insert($data + [
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.akd.index')->with('sukses', 'AKD berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        abort_unless(DB::table('komisis')->where('id', $id)->exists(), 404);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:komisis,nama,' . $id],
        ]);

        DB::table('komisis')->where('id', $id)->update($data + ['updated_at' => now()]);

        return redirect()->route('admin.akd.index')->with('sukses', 'AKD berhasil diubah.');
    }

    public function destroy(int $id)
    {
        abort_unless(DB::table('komisis')->where('id', $id)->exists(), 404);

        $dipakai = DB::table('anggotas')->where('komisi_id', $id)->pluck('id')
            ->merge(DB::table('anggota_akd')->where('komisi_id', $id)->pluck('anggota_id'))
            ->unique()
            ->count();

        if ($dipakai > 0) {
            return redirect()->route('admin.akd.index')
                ->with('galat', "AKD tidak bisa dihapus karena masih dipakai {$dipakai} anggota.");
        }

        DB::table('komisis')->where('id', $id)->delete();

        return redirect()->route('admin.akd.index')->with('sukses', 'AKD berhasil dihapus.');
    }
}
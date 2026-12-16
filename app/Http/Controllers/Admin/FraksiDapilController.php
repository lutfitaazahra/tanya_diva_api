<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class FraksiDapilController extends Controller
{
    public function index()
    {
        return view('admin.fraksi-dapil', [
            'fraksi' => DB::table('fraksis')->orderBy('nama')->get(),
            'dapil'  => DB::table('dapils')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request, string $jenis)
    {
        $data = $this->validasi($request, $jenis);

        DB::table($jenis . 's')->insert($data + ['created_at' => now(), 'updated_at' => now()]);

        return back()->with('success', ucfirst($jenis) . ' berhasil ditambahkan.');
    }

    public function update(Request $request, string $jenis, int $id)
    {
        $data = $this->validasi($request, $jenis, $id);

        DB::table($jenis . 's')->where('id', $id)->update($data + ['updated_at' => now()]);

        return back()->with('success', ucfirst($jenis) . ' berhasil diubah.');
    }

    public function destroy(string $jenis, int $id)
    {
        // Cegah menghapus data yang masih dipakai anggota
        $kolom = $jenis . '_id';

        if (Schema::hasColumn('anggotas', $kolom) && DB::table('anggotas')->where($kolom, $id)->exists()) {
            return back()->with('error', ucfirst($jenis) . ' masih dipakai anggota, tidak bisa dihapus.');
        }

        DB::table($jenis . 's')->where('id', $id)->delete();

        return back()->with('success', ucfirst($jenis) . ' berhasil dihapus.');
    }

    private function validasi(Request $request, string $jenis, ?int $id = null): array
    {
        $aturan = [
            'nama' => ['required', 'string', 'max:255', Rule::unique($jenis . 's', 'nama')->ignore($id)],
        ];

        if ($jenis === 'dapil') {
            $aturan['wilayah'] = ['required', 'string', 'max:255'];
        }

        return $request->validate($aturan);
    }
}
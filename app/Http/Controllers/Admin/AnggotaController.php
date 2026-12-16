<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));

        $anggota = DB::table('anggotas')
            ->leftJoin('fraksis', 'fraksis.id', '=', 'anggotas.fraksi_id')
            ->leftJoin('dapils', 'dapils.id', '=', 'anggotas.dapil_id')
            ->leftJoin('komisis', 'komisis.id', '=', 'anggotas.komisi_id')
            ->where('anggotas.jenis_pengguna', 'anggota')
            ->when($cari !== '', fn ($q) => $q->where('anggotas.nama', 'like', "%{$cari}%"))
            ->orderBy('anggotas.nama')
            ->select('anggotas.id', 'anggotas.nama', 'anggotas.jabatan', 'anggotas.foto',
                'fraksis.nama as fraksi', 'dapils.nama as dapil', 'komisis.nama as komisi')
            ->paginate(15)
            ->withQueryString();

        return view('admin.anggota.index', compact('anggota', 'cari'));
    }

    public function create()
    {
        return $this->form(null);
    }

    public function store(Request $request)
    {
        DB::table('anggotas')->insert($this->validasi($request) + [
            'role' => 'anggota',
            'jenis_pengguna' => 'anggota',
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.anggota.index')->with('sukses', 'Anggota berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return $this->form($this->cariAnggota($id));
    }

    public function update(Request $request, int $id)
    {
        $this->cariAnggota($id);

        DB::table('anggotas')->where('id', $id)
            ->update($this->validasi($request, $id) + ['updated_at' => now()]);

        return redirect()->route('admin.anggota.index')->with('sukses', 'Data anggota berhasil diubah.');
    }

    public function destroy(int $id)
    {
        $this->cariAnggota($id);

        DB::table('anggotas')->where('id', $id)->delete();

        return back()->with('sukses', 'Anggota berhasil dihapus.');
    }

    private function cariAnggota(int $id): object
    {
        $anggota = DB::table('anggotas')->where('id', $id)->where('jenis_pengguna', 'anggota')->first();

        abort_if(! $anggota, 404);

        return $anggota;
    }

    private function form(?object $anggota)
    {
        return view('admin.anggota.form', [
            'anggota' => $anggota,
            'fraksi' => DB::table('fraksis')->orderBy('nama')->get(),
            'dapil' => DB::table('dapils')->orderBy('nama')->get(),
            'komisi' => DB::table('komisis')->orderBy('nama')->get(),
        ]);
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nomor_anggota' => ['nullable', 'string', 'max:30', Rule::unique('anggotas')->ignore($id)],
            'jabatan' => ['required', 'string', 'max:255'],
            'jabatan_fraksi' => ['nullable', 'string', 'max:255'],
            'fraksi_id' => ['nullable', 'exists:fraksis,id'],
            'dapil_id' => ['nullable', 'exists:dapils,id'],
            'komisi_id' => ['nullable', 'exists:komisis,id'],
        ]);
    }
}
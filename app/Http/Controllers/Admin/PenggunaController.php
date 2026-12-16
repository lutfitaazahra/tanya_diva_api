<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', $request->query('q', '')));
        $q = $cari;
        $jenis = trim((string) $request->query('jenis', ''));
        $daftar = (string) $request->query('daftar', '');

        $bukanAdmin = function ($w) {
            $w->whereNull('role')->orWhere('role', '!=', 'admin');
        };

        $pengguna = Anggota::with(['fraksi', 'dapil', 'komisi'])
            ->where($bukanAdmin)
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($w) use ($cari) {
                    $w->where('nama', 'like', "%{$cari}%")
                      ->orWhere('email', 'like', "%{$cari}%");
                });
            })
            ->when($jenis !== '', fn ($query) => $query->where('jenis_pengguna', $jenis))
            ->when($daftar === 'sudah', function ($query) {
                $query->whereNotNull('email')->where('email', '!=', '');
            })
            ->when($daftar === 'belum', function ($query) {
                $query->where(function ($w) {
                    $w->whereNull('email')->orWhere('email', '=', '');
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $daftarJenis = Anggota::where($bukanAdmin)
            ->whereNotNull('jenis_pengguna')
            ->where('jenis_pengguna', '!=', '')
            ->distinct()
            ->orderBy('jenis_pengguna')
            ->pluck('jenis_pengguna');

        $total = Anggota::where($bukanAdmin)->count();
        $sudahDaftar = Anggota::where($bukanAdmin)
            ->whereNotNull('email')->where('email', '!=', '')->count();

        return view('admin.pengguna.index', compact(
            'pengguna', 'cari', 'q', 'jenis', 'daftar', 'daftarJenis', 'total', 'sudahDaftar'
        ));
    }

    public function show(Anggota $pengguna)
    {
        abort_if($pengguna->isAdmin(), 404);

        $pengguna->load(['fraksi', 'dapil', 'komisi']);

        return view('admin.pengguna.show', compact('pengguna'));
    }

    public function create()
    {
        return view('admin.pengguna.create');
    }

    public function store(Request $request)
    {
        Anggota::create($this->validasi($request));

        return redirect()->route('admin.pengguna.index')
            ->with('sukses', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(Anggota $pengguna)
    {
        return view('admin.pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, Anggota $pengguna)
    {
        $pengguna->update($this->validasi($request, $pengguna->id));

        return redirect()->route('admin.pengguna.index')
            ->with('sukses', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Anggota $pengguna)
    {
        if ($pengguna->isAdmin()) {
            return redirect()->route('admin.pengguna.index')
                ->with('galat', 'Akun admin tidak bisa dihapus.');
        }

        $pengguna->delete();

        return redirect()->route('admin.pengguna.index')
            ->with('sukses', 'Pengguna berhasil dihapus.');
    }

    private function validasi(Request $request, $id = null): array
    {
        return $request->validate([
            'nama'           => 'required|string|max:255',
            'email'          => 'required|email|unique:anggotas,email,' . $id,
            'jenis_pengguna' => 'nullable|string|max:100',
            'status'         => 'nullable|string|max:100',
        ]);
    }
}
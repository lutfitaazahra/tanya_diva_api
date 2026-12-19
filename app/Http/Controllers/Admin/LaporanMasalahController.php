<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanMasalahController extends Controller
{
    private const STATUS = ['baru', 'diproses', 'selesai'];

    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = DB::table('laporan_masalah as l')
            ->leftJoin('anggotas as a', 'a.id', '=', 'l.anggota_id')
            ->select('l.*', 'a.nama as nama_pelapor', 'a.email as email_pelapor')
            ->orderByDesc('l.id');

        if (in_array($status, self::STATUS, true)) {
            $query->where('l.status', $status);
        }

        $laporan = $query->paginate(15)->withQueryString();

        $hitung = DB::table('laporan_masalah')
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('admin.laporan-masalah.index', [
            'laporan' => $laporan,
            'hitung' => $hitung,
            'status' => $status,
            'daftarStatus' => self::STATUS,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => ['required', 'in:baru,diproses,selesai'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        $ada = DB::table('laporan_masalah')->where('id', $id)->exists();
        abort_if(! $ada, 404);

        DB::table('laporan_masalah')->where('id', $id)->update([
            'status' => $data['status'],
            'catatan_admin' => $data['catatan_admin'] ?? null,
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.laporan-masalah.index', request()->only('status'))
            ->with('sukses', 'Laporan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $ada = DB::table('laporan_masalah')->where('id', $id)->exists();
        abort_if(! $ada, 404);

        DB::table('laporan_masalah')->where('id', $id)->delete();

        return redirect()
            ->route('admin.laporan-masalah.index')
            ->with('sukses', 'Laporan berhasil dihapus.');
    }
}
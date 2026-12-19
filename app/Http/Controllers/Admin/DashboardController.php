<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        // Semua data pengguna (anggota DPRD hasil input + akun registrasi), admin tidak ikut
        $pengguna = Anggota::where('role', '!=', 'admin');

        $total = (clone $pengguna)->count();

        $perJenis = (clone $pengguna)
            ->selectRaw('jenis_pengguna, count(*) as total')
            ->groupBy('jenis_pengguna')
            ->pluck('total', 'jenis_pengguna')
            ->toArray();

        $perStatus = (clone $pengguna)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // Akun yang benar-benar registrasi lewat aplikasi (punya email)
        $terdaftar = Anggota::where('role', '!=', 'admin')
            ->whereNotNull('email')
            ->where('email', '!=', '');

        $adaTanggal = Schema::hasColumn('anggotas', 'created_at');

        $totalTerdaftar = (clone $terdaftar)->count();

        $hariIni = $adaTanggal
            ? (clone $terdaftar)->whereDate('created_at', today())->count()
            : 0;

        $minggu = $adaTanggal
            ? (clone $terdaftar)->where('created_at', '>=', now()->subDays(7))->count()
            : 0;

        $kolom = ['id', 'nama', 'email', 'jenis_pengguna', 'status'];
        if ($adaTanggal) {
            $kolom[] = 'created_at';
        }

        // Pengguna terbaru: hanya akun yang registrasi
        $terbaru = (clone $terdaftar)
            ->latest('id')
            ->take(5)
            ->get($kolom);

        $sistem = $this->statusSistem();
        $kodeAkses = $this->ringkasanKodeAkses();
        $laporan = $this->ringkasanLaporan();

        return view('admin.dashboard', compact(
            'total', 'perJenis', 'perStatus', 'terbaru',
            'totalTerdaftar', 'hariIni', 'minggu', 'adaTanggal',
            'sistem', 'kodeAkses', 'laporan'
        ));
    }

    private function statusSistem(): array
    {
        $db = true;
        try {
            DB::connection()->getPdo();
        } catch (\Throwable $e) {
            $db = false;
        }

        $logAda = Schema::hasTable('log_sinkronisasi');
        $berita = null;
        $profil = null;
        $gagal24 = 0;

        if ($logAda) {
            $berita = DB::table('log_sinkronisasi')->where('jenis', 'berita')->latest('id')->first();
            $profil = DB::table('log_sinkronisasi')->where('jenis', 'profil')->latest('id')->first();
            $gagal24 = DB::table('log_sinkronisasi')
                ->where('berhasil', false)
                ->where('created_at', '>=', now()->subDay())
                ->count();
        }

        return [
            'db' => $db,
            'logAda' => $logAda,
            'berita' => $berita,
            'profil' => $profil,
            'gagal24' => $gagal24,
            'dataTerakhir' => DB::table('informasis')->max('updated_at'),
        ];
    }

    private function ringkasanKodeAkses(): array
    {
        if (! Schema::hasTable('kode_akses')) {
            return ['total' => 0, 'bebas' => 0, 'terpakai' => 0, 'perJenis' => collect()];
        }

        $perJenis = DB::table('kode_akses')
            ->selectRaw('jenis, COUNT(*) as total, SUM(CASE WHEN dipakai_pada IS NOT NULL THEN 1 ELSE 0 END) as terpakai')
            ->groupBy('jenis')
            ->get();

        $total = (int) $perJenis->sum('total');
        $terpakai = (int) $perJenis->sum('terpakai');

        return [
            'total' => $total,
            'bebas' => $total - $terpakai,
            'terpakai' => $terpakai,
            'perJenis' => $perJenis,
        ];
    }

    private function ringkasanLaporan(): array
    {
        if (! Schema::hasTable('laporan_masalah')) {
            return ['ada' => false, 'baru' => 0, 'diproses' => 0, 'selesai' => 0, 'terbaru' => collect()];
        }

        $hitung = DB::table('laporan_masalah')
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $terbaru = DB::table('laporan_masalah as l')
            ->leftJoin('anggotas as a', 'a.id', '=', 'l.anggota_id')
            ->where('l.status', '!=', 'selesai')
            ->orderByDesc('l.id')
            ->limit(3)
            ->get(['l.id', 'l.judul', 'l.kategori', 'l.status', 'l.created_at', 'a.nama as nama_pelapor']);

        return [
            'ada' => true,
            'baru' => (int) ($hitung['baru'] ?? 0),
            'diproses' => (int) ($hitung['diproses'] ?? 0),
            'selesai' => (int) ($hitung['selesai'] ?? 0),
            'terbaru' => $terbaru,
        ];
    }
}
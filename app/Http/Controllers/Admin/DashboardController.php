<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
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

        return view('admin.dashboard', compact(
            'total', 'perJenis', 'perStatus', 'terbaru',
            'totalTerdaftar', 'hariIni', 'minggu', 'adaTanggal'
        ));
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanMasalahController extends Controller
{
    // Pengguna mengirim laporan dari aplikasi
    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori' => ['required', 'in:error,saran,lainnya'],
            'judul' => ['required', 'string', 'max:150'],
            'isi' => ['required', 'string', 'max:2000'],
            'versi_aplikasi' => ['nullable', 'string', 'max:30'],
            'perangkat' => ['nullable', 'string', 'max:100'],
        ]);

        $id = DB::table('laporan_masalah')->insertGetId([
            'anggota_id' => $request->user()->id,
            'kategori' => $data['kategori'],
            'judul' => $data['judul'],
            'isi' => $data['isi'],
            'versi_aplikasi' => $data['versi_aplikasi'] ?? null,
            'perangkat' => $data['perangkat'] ?? null,
            'status' => 'baru',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'pesan' => 'Laporan berhasil dikirim.',
            'id' => $id,
        ], 201);
    }

    // Pengguna melihat riwayat laporannya sendiri
    public function index(Request $request)
    {
        $laporan = DB::table('laporan_masalah')
            ->where('anggota_id', $request->user()->id)
            ->orderByDesc('id')
            ->limit(30)
            ->get(['id', 'kategori', 'judul', 'isi', 'status', 'catatan_admin', 'created_at']);

        return response()->json(['data' => $laporan]);
    }
}
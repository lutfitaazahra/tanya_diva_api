<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SinkronisasiController extends Controller
{
    public function index()
    {
        $perKategori = DB::table('informasis')
            ->select('kategori', DB::raw('COUNT(*) as total'))
            ->groupBy('kategori')
            ->orderBy('kategori')
            ->get();

        return view('admin.sinkronisasi.index', [
            'perKategori' => $perKategori,
            'total' => $perKategori->sum('total'),
            'terakhir' => DB::table('informasis')->max('updated_at'),
        ]);
    }

    public function jalankan(Request $request, string $jenis)
    {
        abort_unless(in_array($jenis, ['berita', 'profil'], true), 404);

        @set_time_limit(120);

        try {
            if ($jenis === 'berita') {
                $kirimNotif = $request->boolean('kirim_notif');

                $parameter = ['--halaman' => 1];
                if (! $kirimNotif) {
                    $parameter['--tanpa-notif'] = true;
                }

                $kode = Artisan::call('setwan:ambil', $parameter);
            } else {
                $kode = Artisan::call('setwan:ambil-profil');
            }

            $keluaran = trim(Artisan::output());
        } catch (\Throwable $e) {
            $this->catat($jenis, false, $e->getMessage());

            return redirect()->route('admin.sinkronisasi.index')
                ->with('galat', 'Sinkronisasi gagal: ' . $e->getMessage());
        }

        $this->catat($jenis, $kode === 0, $keluaran);

        $redirect = redirect()->route('admin.sinkronisasi.index')
            ->with('keluaran', mb_substr($keluaran, 0, 3000));

        return $kode === 0
            ? $redirect->with('sukses', 'Sinkronisasi ' . $jenis . ' selesai.')
            : $redirect->with('galat', 'Sinkronisasi ' . $jenis . ' selesai dengan kesalahan. Lihat keluaran di bawah.');
    }

    private function catat(string $jenis, bool $berhasil, ?string $pesan): void
    {
        try {
            if (! Schema::hasTable('log_sinkronisasi')) {
                return;
            }

            DB::table('log_sinkronisasi')->insert([
                'jenis' => $jenis,
                'sumber' => 'manual',
                'berhasil' => $berhasil,
                'pesan' => $pesan ? mb_substr($pesan, 0, 500) : null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // pencatatan tidak boleh menggagalkan sinkronisasi
        }
    }
}
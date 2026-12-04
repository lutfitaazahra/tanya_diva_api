<?php

namespace Database\Seeders;

use App\Models\KodeAkses;
use Illuminate\Database\Seeder;

class KodeAksesSeeder extends Seeder
{
    public function run(): void
    {
        KodeAkses::unguard();

        // awalan => [jenis, jumlah kode]
        // Ubah angkanya sesuai jumlah orang yang sebenarnya
        $daftar = [
            'A' => ['pimpinan', 5],
            'B' => ['anggota', 40],
            'C' => ['staf', 25],
        ];

        foreach ($daftar as $awalan => [$jenis, $jumlah]) {
            $kodeSah = [];

            for ($i = 1; $i <= $jumlah; $i++) {
                $kode = $awalan . str_pad($i, 2, '0', STR_PAD_LEFT);
                $kodeSah[] = $kode;

                $ada = KodeAkses::where('kode', $kode)->first();

                if (!$ada) {
                    KodeAkses::create(['kode' => $kode, 'jenis' => $jenis]);
                } elseif (!$ada->user_id) {
                    // Belum terpakai: pastikan jenisnya benar
                    $ada->update(['jenis' => $jenis]);
                }
                // Sudah terpakai: dibiarkan, supaya akun yang ada tidak terganggu
            }

            // Bersihkan kode lama yang belum terpakai dan melebihi jumlah
            // (contoh: A06–A10 dari seeder lama)
            KodeAkses::where('kode', 'like', $awalan . '%')
                ->whereNull('user_id')
                ->whereNotIn('kode', $kodeSah)
                ->delete();
        }

        KodeAkses::reguard();
    }
}
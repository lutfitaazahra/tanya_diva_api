<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Dapil;
use App\Models\Fraksi;
use App\Models\Komisi;
use Illuminate\Database\Seeder;

class TanyaDivaSeeder extends Seeder
{
    public function run(): void
    {
        $fraksiA = Fraksi::create(['nama' => 'Fraksi Contoh A']);
        $fraksiB = Fraksi::create(['nama' => 'Fraksi Contoh B']);

        $dapil1 = Dapil::create(['nama' => 'Dapil 1', 'wilayah' => 'Kecamatan Contoh 1, Kecamatan Contoh 2']);
        $dapil2 = Dapil::create(['nama' => 'Dapil 2', 'wilayah' => 'Kecamatan Contoh 3, Kecamatan Contoh 4']);

        $komisiA = Komisi::create(['nama' => 'Komisi A']);
        $komisiB = Komisi::create(['nama' => 'Komisi B']);

        // Sudah aktif (bisa langsung login)
        Anggota::create([
            'nama' => 'Anggota Contoh Satu', 'jabatan' => 'Ketua',
            'username' => 'anggota1', 'password' => 'diva12345',
            'fraksi_id' => $fraksiA->id, 'dapil_id' => $dapil1->id, 'komisi_id' => $komisiA->id,
        ]);
        Anggota::create([
            'nama' => 'Anggota Contoh Dua', 'jabatan' => 'Anggota',
            'username' => 'anggota2', 'password' => 'diva12345',
            'fraksi_id' => $fraksiB->id, 'dapil_id' => $dapil2->id, 'komisi_id' => $komisiB->id,
        ]);

        // Belum punya akun (daftar pakai kode aktivasi)
        Anggota::create([
            'nama' => 'Anggota Contoh Tiga', 'jabatan' => 'Anggota',
            'kode_aktivasi' => 'DIVA-0003',
            'fraksi_id' => $fraksiA->id, 'dapil_id' => $dapil1->id, 'komisi_id' => $komisiB->id,
        ]);
        Anggota::create([
            'nama' => 'Anggota Contoh Empat', 'jabatan' => 'Anggota',
            'kode_aktivasi' => 'DIVA-0004',
            'fraksi_id' => $fraksiB->id, 'dapil_id' => $dapil2->id, 'komisi_id' => $komisiA->id,
        ]);
    }
}
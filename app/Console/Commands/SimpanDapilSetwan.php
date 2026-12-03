<?php

namespace App\Console\Commands;

use App\Models\Informasi;
use Illuminate\Console\Command;

class SimpanDapilSetwan extends Command
{
    protected $signature = 'setwan:simpan-dapil';

    protected $description = 'Simpan ringkasan wilayah (kecamatan) 6 daerah pemilihan (dapil) DPRD Kabupaten Wonosobo ke database';

    public function handle(): int
    {
        // Alamat unik untuk catatan ini, supaya tidak menimpa data anggota per dapil
        // (data anggota disimpan oleh setwan:ambil-profil dengan alamat /page/wonosobo-1 dst.)
        $url = 'https://setwan.wonosobokab.go.id/page/wonosobo-1#wilayah-dapil';

        $isi = <<<'TEKS'
Di Kabupaten Wonosobo terdapat 6 daerah pemilihan (dapil) untuk DPRD, yaitu:
- Dapil I (Wonosobo 1): Kecamatan Selomerto dan Wonosobo.
- Dapil II (Wonosobo 2): Kecamatan Leksono, Sukoharjo, dan Watumalang.
- Dapil III (Wonosobo 3): Kecamatan Garung, Kejajar, dan Mojotengah.
- Dapil IV (Wonosobo 4): Kecamatan Kalikajar dan Kertek.
- Dapil V (Wonosobo 5): Kecamatan Kepil dan Sapuran.
- Dapil VI (Wonosobo 6): Kecamatan Kalibawang, Kaliwiro, dan Wadaslintang.

Daftar anggota DPRD tiap dapil tersedia terpisah dengan judul "Anggota DPRD Dapil Wonosobo 1" sampai "Anggota DPRD Dapil Wonosobo 6".
TEKS;

        $info = Informasi::where('sumber_url', $url)->first();
        $sudahAda = $info !== null;
        $info ??= new Informasi();

        // forceFill supaya tidak terhalang $fillable di model
        $info->forceFill([
            'kategori' => 'profil',
            'judul' => 'Wilayah Daerah Pemilihan (Dapil) DPRD Kabupaten Wonosobo',
            'isi' => $isi,
            'tanggal' => now()->toDateString(),
            'sumber_url' => $url,
            'gambar_url' => null,
        ])->save();

        $this->info($sudahAda ? 'Wilayah dapil diperbarui.' : 'Wilayah dapil tersimpan.');

        return self::SUCCESS;
    }
}
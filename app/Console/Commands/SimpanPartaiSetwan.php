<?php

namespace App\Console\Commands;

use App\Models\Informasi;
use Illuminate\Console\Command;

class SimpanPartaiSetwan extends Command
{
    protected $signature = 'setwan:simpan-partai';

    protected $description = 'Simpan kepanjangan nama partai dari 6 fraksi DPRD Kabupaten Wonosobo periode 2024-2029 ke database';

    public function handle(): int
    {
        // Alamat unik untuk catatan ini, supaya tidak menimpa data anggota fraksi
        // (data anggota disimpan oleh setwan:ambil-profil dengan alamat /cari-fraksi/N)
        $url = 'https://setwan.wonosobokab.go.id/page/fraksi#kepanjangan-partai';

        $isi = <<<'TEKS'
Kepanjangan nama partai dari 6 fraksi di DPRD Kabupaten Wonosobo periode 2024-2029:
- Fraksi PDI-P: PDI-P adalah singkatan dari Partai Demokrasi Indonesia Perjuangan.
- Fraksi PKB: PKB adalah singkatan dari Partai Kebangkitan Bangsa.
- Fraksi Partai Gerindra: Gerindra adalah singkatan dari Gerakan Indonesia Raya (Partai Gerakan Indonesia Raya).
- Fraksi Partai Demokrat: Partai Demokrat.
- Fraksi Partai Golkar: Golkar adalah singkatan dari Golongan Karya (Partai Golongan Karya).
- Fraksi Partai Nasdem-Perindo: fraksi gabungan dua partai, yaitu Partai NasDem (Nasional Demokrat) dan Partai Perindo (Persatuan Indonesia).

Daftar ketua, wakil ketua, sekretaris, dan anggota tiap fraksi tersedia terpisah dengan judul "Fraksi ... (2024-2029)".
TEKS;

        $info = Informasi::where('sumber_url', $url)->first();
        $sudahAda = $info !== null;
        $info ??= new Informasi();

        // forceFill supaya tidak terhalang $fillable di model
        $info->forceFill([
            'kategori' => 'profil',
            'judul' => 'Kepanjangan Nama Partai pada Fraksi DPRD Kabupaten Wonosobo (2024-2029)',
            'isi' => $isi,
            'tanggal' => now()->toDateString(),
            'sumber_url' => $url,
            'gambar_url' => null,
        ])->save();

        $this->info($sudahAda ? 'Kepanjangan partai diperbarui.' : 'Kepanjangan partai tersimpan.');

        return self::SUCCESS;
    }
}
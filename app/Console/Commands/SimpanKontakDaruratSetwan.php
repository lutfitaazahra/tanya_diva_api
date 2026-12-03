<?php

namespace App\Console\Commands;

use App\Models\Informasi;
use Illuminate\Console\Command;

class SimpanKontakDaruratSetwan extends Command
{
    protected $signature = 'setwan:simpan-kontak-darurat';

    protected $description = 'Simpan daftar kontak darurat Kabupaten Wonosobo (dari gambar di website Setwan) ke database';

    public function handle(): int
    {
        $url = 'https://setwan.wonosobokab.go.id/page/nomor-penting-layanan-kedaruratan-pemerintah-kabupaten-wonosobo';

        $isi = <<<'TEKS'
Kontak darurat Kabupaten Wonosobo menurut gambar "Kontak Darurat Kabupaten Wonosobo" yang dipasang di website Sekretariat DPRD Wonosobo (halaman Nomor Penting Layanan Kedaruratan):
- PSC Dinkes: 119
- Ambulans RSUD: 0811-2721-118
- Kepolisian: 110
- Pemadam Kebakaran: (0286) 325605
- Call Center BPBD: 0813-1111-6976
- Tanggap Bencana: 122
- Satpol PP: 0811-2669-001
- PLN: 123
- PDAM: (0286) 321561
- Lapor Bupati: 0823-2773-3373

Untuk keadaan darurat, sebaiknya pastikan kembali nomor di atas ke instansi terkait atau ke website resmi Pemerintah Kabupaten Wonosobo.
TEKS;

        $info = Informasi::where('sumber_url', $url)->first();
        $sudahAda = $info !== null;
        $info ??= new Informasi();

        // forceFill supaya tidak terhalang $fillable di model
        $info->forceFill([
            'kategori' => 'profil',
            'judul' => 'Nomor Penting Layanan Kedaruratan Kabupaten Wonosobo',
            'isi' => $isi,
            'tanggal' => now()->toDateString(),
            'sumber_url' => $url,
            'gambar_url' => null,
        ])->save();

        $this->info($sudahAda ? 'Kontak darurat diperbarui.' : 'Kontak darurat tersimpan.');

        return self::SUCCESS;
    }
}
<?php

namespace App\Console\Commands;

use App\Models\Informasi;
use Illuminate\Console\Command;

class SimpanLayananSetwan extends Command
{
    protected $signature = 'setwan:simpan-layanan';

    protected $description = 'Simpan ringkasan layanan Sekretariat DPRD (dari formulir di website Setwan) ke database';

    public function handle(): int
    {
        $url = 'https://setwan.wonosobokab.go.id/page/layanan';

        $isi = <<<'TEKS'
Sekretariat DPRD Kabupaten Wonosobo menyediakan 5 layanan yang diajukan secara online melalui formulir di website Setwan (halaman Layanan): Kunjungan Kerja, Permohonan Narasumber, Permohonan Magang, Permohonan Audiensi, dan Permohonan Data & Informasi.

Setiap formulir di website Setwan memakai kode captcha sebelum dikirim, dan hampir semuanya meminta surat permohonan dalam bentuk PDF.

1. Layanan Kunjungan Kerja
Kolom yang diisi: tanggal, nama, kontak person (nomor HP/WA), instansi/lembaga, keperluan, jumlah orang yang berkunjung, dan surat permohonan (PDF).

2. Layanan Permohonan Narasumber
Kolom yang diisi: tanggal, pilihan perorangan atau instansi, nama, kegiatan, kontak person (WhatsApp), dan surat permohonan (PDF).

3. Layanan Permohonan Magang
Kolom yang diisi: nama, asal sekolah/perguruan tinggi, jurusan/kompetensi, lama magang, nomor dan tanggal surat pengantar dari sekolah/perguruan tinggi, kontak person (WhatsApp), dan surat permohonan (PDF).

4. Layanan Permohonan Audiensi
Kolom yang diisi: tanggal, nama, kontak person (nomor HP/WA), instansi/lembaga, keperluan, jumlah orang, dan surat permohonan (PDF).

5. Layanan Permohonan Data & Informasi
Layanan ini membuka aplikasi SoboPedia, yaitu formulir permohonan informasi publik kepada Pejabat Pengelola Informasi dan Dokumentasi (PPID) Pemerintah Kabupaten Wonosobo. Kolom yang diisi antara lain: kategori permohonan, nomor identitas, upload berkas identitas (opsional; file pdf, jpg, jpeg, atau png, maksimal 1 MB, dan dapat diminta oleh petugas PPID jika diperlukan), nama, tujuan penggunaan informasi, instansi/OPD yang dituju, dan rincian informasi yang dibutuhkan.

Informasi tentang batas waktu, biaya, atau persyaratan lain di luar kolom formulir di atas tidak tercantum di website, jadi belum ada datanya.

Kontak Sekretariat DPRD: Jl. Soekarno Hatta No. 06, Wonosobo, Jawa Tengah 56311, telepon (0286) 321546. Jam kerja Senin sampai Kamis pukul 07.30-16.00 WIB, hari Jumat pukul 07.30-11.00 WIB.
TEKS;

        $info = Informasi::where('sumber_url', $url)->first();
        $sudahAda = $info !== null;
        $info ??= new Informasi();

        $info->forceFill([
            'kategori' => 'profil',
            'judul' => 'Layanan Sekretariat DPRD',
            'isi' => $isi,
            'tanggal' => now()->toDateString(),
            'sumber_url' => $url,
            'gambar_url' => null,
        ])->save();

        $this->info($sudahAda ? 'Layanan diperbarui.' : 'Layanan tersimpan.');

        return self::SUCCESS;
    }
}
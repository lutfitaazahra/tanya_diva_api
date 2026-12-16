<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PanduanFaqSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus isi versi pertama yang belum sesuai APK
        DB::table('informasis')
            ->where('kategori', 'faq')
            ->whereIn('judul', [
                'Siapa yang boleh menggunakan aplikasi ini?',
                'Dari mana saya mendapatkan kode akses pegawai?',
                'Apakah riwayat percakapan chatbot tersimpan?',
                'Mengapa jawaban chatbot kadang kurang tepat?',
            ])->delete();

        DB::table('informasis')
            ->where('kategori', 'panduan')
            ->whereIn('judul', [
                'Cara mendaftar akun',
                'Cara masuk (login) ke aplikasi',
                'Cara menggunakan chatbot',
                'Cara melihat informasi terbaru',
                'Cara mengubah profil',
                'Cara mengatur notifikasi',
            ])->delete();

        $data = [
            // ===== FAQ =====
            [
                'kategori' => 'faq',
                'judul' => 'Apa itu Tanya DIVA?',
                'isi' => 'Tanya DIVA (DIVA: Digital Information Virtual Assistant) adalah asisten informasi internal DPRD Kabupaten Wonosobo yang menyediakan informasi terbaru dan chatbot.',
            ],
            [
                'kategori' => 'faq',
                'judul' => 'Apa saja yang bisa ditanyakan ke chatbot?',
                'isi' => 'Chatbot dapat menjawab pertanyaan seputar anggota DPRD, fraksi, daerah pemilihan (dapil), komisi, dan alat kelengkapan dewan.',
            ],
            [
                'kategori' => 'faq',
                'judul' => 'Dari mana informasi terbaru berasal?',
                'isi' => 'Informasi terbaru diambil dari situs resmi Sekretariat DPRD Kabupaten Wonosobo dan diperbarui otomatis oleh server.',
            ],
            [
                'kategori' => 'faq',
                'judul' => 'Bagaimana cara mematikan notifikasi?',
                'isi' => 'Buka halaman Profil, ketuk ikon pengaturan di pojok kanan atas, lalu matikan toggle Notifikasi Pengumuman.',
            ],
            [
                'kategori' => 'faq',
                'judul' => 'Siapa yang boleh menggunakan aplikasi ini?',
                'isi' => 'Aplikasi ini hanya untuk pegawai internal DPRD Kabupaten Wonosobo, yaitu Anggota, Pimpinan, dan Staf. Untuk mendaftar, kamu memerlukan Kode Akses Pegawai.',
            ],
            [
                'kategori' => 'faq',
                'judul' => 'Dari mana saya mendapatkan Kode Akses Pegawai?',
                'isi' => 'Kode Akses Pegawai diberikan oleh Sekretariat DPRD. Hubungi admin Sekretariat jika kamu belum memilikinya atau kodenya tidak bisa digunakan.',
            ],
            [
                'kategori' => 'faq',
                'judul' => 'Bagaimana jika saya lupa kata sandi?',
                'isi' => 'Di layar login, ketuk Lupa Sandi?, masukkan email akunmu, lalu ketuk Kirim Kode. Kode verifikasi 6 angka akan dikirim ke email tersebut.',
            ],
            [
                'kategori' => 'faq',
                'judul' => 'Apakah riwayat percakapan chatbot tersimpan?',
                'isi' => 'Ya. Riwayat percakapan dengan chatbot tetap tersimpan, sehingga tidak hilang saat layar Chatbot ditutup lalu dibuka kembali.',
            ],
            [
                'kategori' => 'faq',
                'judul' => 'Bagaimana cara mengganti atau menghapus foto profil?',
                'isi' => 'Buka halaman Profil, ketuk ikon pengaturan, lalu pilih Edit Profil. Ketuk Ganti foto untuk memilih foto baru, atau Hapus foto untuk menghapusnya.',
            ],

            // ===== PANDUAN =====
            [
                'kategori' => 'panduan',
                'judul' => 'Cara mendaftar akun',
                'isi' => implode("\n", [
                    '1. Di layar login, ketuk Buat Akun.',
                    '2. Pilih tab sesuai jenis pengguna: Anggota, Pimpinan, atau Staf.',
                    '3. Masukkan Kode Akses Pegawai yang diberikan Sekretariat.',
                    '4. Jika ingin, ketuk ikon kamera untuk menambahkan foto profil (opsional).',
                    '5. Isi Nama Lengkap & Gelar sesuai SK, lalu lengkapi data keanggotaan yang tampil pada tab yang dipilih, seperti Jabatan, Fraksi, dan Daerah Pemilihan (Dapil).',
                    '6. Isi Email, lalu buat kata sandi baru (minimal 8 karakter).',
                    '7. Khusus Pimpinan, centang pernyataan bahwa data sah dan sesuai Surat Keputusan DPRD Kabupaten Wonosobo.',
                    '8. Ketuk Daftarkan Akun.',
                ]),
            ],
            [
                'kategori' => 'panduan',
                'judul' => 'Cara masuk ke akun',
                'isi' => implode("\n", [
                    '1. Buka aplikasi Tanya DIVA.',
                    '2. Masukkan Email dan Kata Sandi yang sudah terdaftar.',
                    '3. Centang Ingat kata sandi jika ingin akunmu diingat di perangkat ini.',
                    '4. Ketuk Masuk ke Akun.',
                ]),
            ],
            [
                'kategori' => 'panduan',
                'judul' => 'Cara mengatur ulang kata sandi',
                'isi' => implode("\n", [
                    '1. Di layar login, ketuk Lupa Sandi?.',
                    '2. Masukkan email akunmu, lalu ketuk Kirim Kode.',
                    '3. Buka email dan ambil kode verifikasi 6 angka yang dikirim.',
                    '4. Ikuti langkah selanjutnya di aplikasi untuk membuat kata sandi baru.',
                ]),
            ],
            [
                'kategori' => 'panduan',
                'judul' => 'Cara melihat informasi terbaru',
                'isi' => implode("\n", [
                    '1. Buka menu Beranda.',
                    '2. Lihat kartu Informasi Terbaru di bagian atas, atau daftar di bagian Pengumuman.',
                    '3. Ketuk berita atau pengumuman yang ingin dibaca untuk membuka halaman detailnya.',
                ]),
            ],
            [
                'kategori' => 'panduan',
                'judul' => 'Cara menggunakan chatbot',
                'isi' => implode("\n", [
                    '1. Buka menu Chatbot di navigasi bawah.',
                    '2. Ketik pertanyaanmu pada kolom Tulis pertanyaan, atau ketuk tombol cepat seperti Pimpinan DPRD, Daftar Fraksi, dan Daftar Komisi.',
                    '3. Ketuk tombol kirim, lalu tunggu jawaban dari chatbot.',
                    '4. Pertanyaan yang bisa diajukan seputar anggota DPRD, fraksi, dapil, komisi, dan alat kelengkapan dewan.',
                ]),
            ],
            [
                'kategori' => 'panduan',
                'judul' => 'Cara mengubah profil dan foto',
                'isi' => implode("\n", [
                    '1. Buka menu Profil, lalu ketuk ikon pengaturan di pojok kanan atas.',
                    '2. Ketuk Edit Profil.',
                    '3. Ubah data yang diperlukan, seperti nama lengkap, email, jabatan, fraksi, komisi, dan dapil.',
                    '4. Untuk foto, ketuk Ganti foto atau Hapus foto.',
                    '5. Simpan perubahan.',
                ]),
            ],
            [
                'kategori' => 'panduan',
                'judul' => 'Cara mengatur notifikasi',
                'isi' => implode("\n", [
                    '1. Buka menu Profil, lalu ketuk ikon pengaturan di pojok kanan atas.',
                    '2. Aktifkan atau matikan toggle Notifikasi Pengumuman.',
                    '3. Untuk melihat daftar notifikasi, ketuk ikon lonceng di halaman Profil.',
                ]),
            ],
        ];

        foreach ($data as $item) {
            $sudahAda = DB::table('informasis')
                ->where('kategori', $item['kategori'])
                ->where('judul', $item['judul'])
                ->exists();

            if ($sudahAda) {
                continue;
            }

            DB::table('informasis')->insert($item + [
                'tanggal' => now()->format('Y-m-d'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
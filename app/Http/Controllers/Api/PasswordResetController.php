<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PasswordResetController extends Controller
{
    private const MAKS_PERCOBAAN = 5;
    private const MASA_BERLAKU_MENIT = 10;

    // Langkah 1: pegawai memasukkan email, server mengirim kode OTP
    public function kirimOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:150',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
        ]);

        $email = strtolower(trim($request->email));

        $anggota = Anggota::whereRaw('lower(email) = ?', [$email])->first();

        // Jawaban selalu sama, supaya orang lain tidak bisa menebak email yang terdaftar
        if ($anggota) {
            $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            DB::table('reset_password_otps')->where('email', $email)->delete();
            DB::table('reset_password_otps')->insert([
                'email'            => $email,
                'otp_hash'         => Hash::make($otp),
                'percobaan'        => 0,
                'kedaluwarsa_pada' => now()->addMinutes(self::MASA_BERLAKU_MENIT),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            try {
                $isi = "Halo {$anggota->nama},\n\n"
                    . "Kode verifikasi untuk mengatur ulang kata sandi Tanya DIVA Anda adalah:\n\n"
                    . "{$otp}\n\n"
                    . "Kode berlaku " . self::MASA_BERLAKU_MENIT . " menit. "
                    . "Jangan bagikan kode ini kepada siapa pun.\n"
                    . "Jika Anda tidak merasa meminta ini, abaikan email ini.";

                Mail::raw($isi, function ($m) use ($email) {
                    $m->to($email)->subject('Kode Reset Kata Sandi Tanya DIVA');
                });
            } catch (\Throwable $e) {
                Log::error('Gagal kirim OTP reset password: ' . $e->getMessage());
            }
        }

        return response()->json([
            'message' => 'Jika email terdaftar, kode verifikasi telah dikirim.',
        ]);
    }

    // Langkah 2: pegawai memasukkan kode OTP dan kata sandi baru
    public function reset(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|max:150',
            'otp'      => 'required|digits:6',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.required'     => 'Email wajib diisi.',
            'otp.required'       => 'Kode verifikasi wajib diisi.',
            'otp.digits'         => 'Kode verifikasi terdiri dari 6 angka.',
            'password.required'  => 'Kata sandi baru wajib diisi.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        $email = strtolower(trim($request->email));
        $gagal = response()->json(
            ['message' => 'Kode salah atau sudah kedaluwarsa.'],
            422
        );

        $baris = DB::table('reset_password_otps')->where('email', $email)->first();

        if (!$baris) {
            return $gagal;
        }

        if (Carbon::parse($baris->kedaluwarsa_pada)->isPast()
            || $baris->percobaan >= self::MAKS_PERCOBAAN) {
            DB::table('reset_password_otps')->where('email', $email)->delete();
            return $gagal;
        }

        if (!Hash::check($request->otp, $baris->otp_hash)) {
            DB::table('reset_password_otps')->where('email', $email)->increment('percobaan');
            return $gagal;
        }

        $anggota = Anggota::whereRaw('lower(email) = ?', [$email])->first();

        if (!$anggota) {
            return $gagal;
        }

        $anggota->password = $request->password;
        $anggota->save();

        // Semua sesi lama dikeluarkan, kode OTP dihapus
        $anggota->tokens()->delete();
        DB::table('reset_password_otps')->where('email', $email)->delete();

        return response()->json([
            'message' => 'Kata sandi berhasil diubah. Silakan masuk dengan kata sandi baru.',
        ]);
    }
}
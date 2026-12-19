<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChatbotController;
use App\Http\Controllers\Api\InformasiController;
use App\Http\Controllers\Api\LaporanMasalahController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\ProfilController;
use App\Http\Controllers\ChatHistoryController;
use App\Models\KodeAkses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

// Tanpa login
Route::get('/opsi', [AuthController::class, 'opsi'])->middleware('throttle:60,1');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1,register');
Route::post('/aktivasi', [AuthController::class, 'aktivasi'])->middleware('throttle:10,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

// Khusus masa pengujian: kode akses otomatis
Route::get('/kode-uji', function (Request $request) {
    abort_unless(config('services.kode_uji') === true, 404);

    $data = $request->validate(['jenis' => 'required|in:staf,anggota,pimpinan']);

    $kode = KodeAkses::forceCreate([
        'kode'  => strtoupper(Str::random(8)),
        'jenis' => $data['jenis'],
    ]);

    return response()->json(['kode' => $kode->kode]);
})->middleware('throttle:30,1,kode-uji');

// Informasi DPRD (publik, bisa dilihat tanpa login)
Route::get('/informasi', [InformasiController::class, 'index'])->middleware('throttle:60,1');
Route::get('/informasi/{id}', [InformasiController::class, 'show'])->middleware('throttle:60,1');

// Lupa kata sandi (kode OTP lewat email)
Route::post('/lupa-password', [PasswordResetController::class, 'kirimOtp'])->middleware('throttle:3,1,lupa');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:5,1,reset');

// Scraping berita Setwan (dipanggil layanan cron luar).
// Hanya jalan kalau kode di alamat cocok dengan CRON_TOKEN; selain itu 404.
Route::get('/cron/ambil-berita/{token}', function (string $token) {
    $rahasia = (string) config('services.cron.token');

    if ($rahasia === '' || ! hash_equals($rahasia, $token)) {
        abort(404);
    }

    set_time_limit(120);

    $kode = Artisan::call('setwan:ambil', ['--halaman' => 3]);
    $keluaran = trim(Artisan::output());

    try {
        DB::table('log_sinkronisasi')->insert([
            'jenis' => 'berita',
            'sumber' => 'cron',
            'berhasil' => $kode === 0,
            'pesan' => mb_substr($keluaran, 0, 500),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    } catch (\Throwable $e) {
        // pencatatan tidak boleh menggagalkan cron
    }

    return response()->json([
        'kode' => $kode,
        'output' => $keluaran,
    ]);
})->middleware('throttle:6,1,cron');

// Wajib login
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::put('/profil', [ProfilController::class, 'update']);
    Route::post('/profil/foto', [ProfilController::class, 'uploadFoto']);
    Route::delete('/profil/foto', [ProfilController::class, 'hapusFoto']);

    Route::post('/chatbot', [ChatbotController::class, 'tanya']);
    Route::get('/chat/history', [ChatHistoryController::class, 'index']);
    Route::delete('/chat/history', [ChatHistoryController::class, 'destroy']);

    // Laporan masalah dari pengguna
    Route::post('/laporan-masalah', [LaporanMasalahController::class, 'store'])
        ->middleware('throttle:10,1,laporan');
    Route::get('/laporan-masalah', [LaporanMasalahController::class, 'index']);
});
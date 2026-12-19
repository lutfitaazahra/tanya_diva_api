<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AkdController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FraksiDapilController;
use App\Http\Controllers\Admin\InformasiController;
use App\Http\Controllers\Admin\KodeAksesController;
use App\Http\Controllers\Admin\LaporanMasalahController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\SinkronisasiController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/media/{path}', function (string $path) {
    $disk = Storage::disk('public');
    abort_unless($disk->exists($path), 404);

    return $disk->response($path);
})->where('path', 'foto-profil/.*');

Route::get('/cron/setwan-ambil', function () {
    $token = (string) config('services.cron.token');

    abort_unless(
        $token !== '' &&
        hash_equals($token, (string) request()->header('X-Cron-Token')),
        403
    );

    $kode = Artisan::call('setwan:ambil');

    try {
        DB::table('log_sinkronisasi')->insert([
            'jenis' => 'berita',
            'sumber' => 'cron',
            'berhasil' => $kode === 0,
            'pesan' => mb_substr(trim(Artisan::output()), 0, 500),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    } catch (\Throwable $e) {
        // pencatatan tidak boleh menggagalkan cron
    }

    return response(
        $kode === 0 ? 'OK' : 'GAGAL',
        $kode === 0 ? 200 : 500
    );
});

/*
|--------------------------------------------------------------------------
| Web Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLogin'])
        ->name('login');

    Route::post('login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.proses');

    Route::middleware('admin.web')->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout'])
            ->name('logout');

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Anggota DPRD
        Route::get('anggota', [AnggotaController::class, 'index'])
            ->name('anggota.index');

        Route::get('anggota/tambah', [AnggotaController::class, 'create'])
            ->name('anggota.create');

        Route::post('anggota', [AnggotaController::class, 'store'])
            ->name('anggota.store');

        Route::get('anggota/{id}/edit', [AnggotaController::class, 'edit'])
            ->whereNumber('id')
            ->name('anggota.edit');

        Route::put('anggota/{id}', [AnggotaController::class, 'update'])
            ->whereNumber('id')
            ->name('anggota.update');

        Route::delete('anggota/{id}', [AnggotaController::class, 'destroy'])
            ->whereNumber('id')
            ->name('anggota.destroy');

        // AKD
        Route::get('akd', [AkdController::class, 'index'])
            ->name('akd.index');

        Route::post('akd', [AkdController::class, 'store'])
            ->name('akd.store');

        Route::put('akd/{id}', [AkdController::class, 'update'])
            ->whereNumber('id')
            ->name('akd.update');

        Route::delete('akd/{id}', [AkdController::class, 'destroy'])
            ->name('akd.destroy');

        // Informasi
        Route::get('informasi', [InformasiController::class, 'index'])
            ->name('informasi.index');

        Route::get('informasi/tambah', [InformasiController::class, 'create'])
            ->name('informasi.create');

        Route::post('informasi', [InformasiController::class, 'store'])
            ->name('informasi.store');

        Route::get('informasi/{id}/edit', [InformasiController::class, 'edit'])
            ->whereNumber('id')
            ->name('informasi.edit');

        Route::put('informasi/{id}', [InformasiController::class, 'update'])
            ->whereNumber('id')
            ->name('informasi.update');

        Route::delete('informasi/{id}', [InformasiController::class, 'destroy'])
            ->name('informasi.destroy');

        // Kode Akses
        Route::get('kode-akses', [KodeAksesController::class, 'index'])
            ->name('kode-akses.index');

        Route::post('kode-akses', [KodeAksesController::class, 'store'])
            ->name('kode-akses.store');

        Route::delete('kode-akses/{id}', [KodeAksesController::class, 'destroy'])
            ->name('kode-akses.destroy');

        // Laporan Masalah
        Route::get('laporan-masalah', [LaporanMasalahController::class, 'index'])
            ->name('laporan-masalah.index');

        Route::put('laporan-masalah/{id}', [LaporanMasalahController::class, 'update'])
            ->whereNumber('id')
            ->name('laporan-masalah.update');

        Route::delete('laporan-masalah/{id}', [LaporanMasalahController::class, 'destroy'])
            ->whereNumber('id')
            ->name('laporan-masalah.destroy');

        // Sinkronisasi Setwan
        Route::get('sinkronisasi', [SinkronisasiController::class, 'index'])
            ->name('sinkronisasi.index');

        Route::post('sinkronisasi/{jenis}', [SinkronisasiController::class, 'jalankan'])
            ->whereIn('jenis', ['berita', 'profil'])
            ->name('sinkronisasi.jalankan');

        // Pengguna
        Route::get('pengguna', [PenggunaController::class, 'index'])
            ->name('pengguna.index');

        Route::get('pengguna/tambah', [PenggunaController::class, 'create'])
            ->name('pengguna.create');

        Route::get('pengguna/{pengguna}', [PenggunaController::class, 'show'])
            ->whereNumber('pengguna')
            ->name('pengguna.show');

        Route::post('pengguna', [PenggunaController::class, 'store'])
            ->name('pengguna.store');

        Route::get('pengguna/{pengguna}/edit', [PenggunaController::class, 'edit'])
            ->name('pengguna.edit');

        Route::put('pengguna/{pengguna}', [PenggunaController::class, 'update'])
            ->name('pengguna.update');

        Route::delete('pengguna/{pengguna}', [PenggunaController::class, 'destroy'])
            ->name('pengguna.destroy');

        // Fraksi dan Dapil
        Route::controller(FraksiDapilController::class)
            ->prefix('fraksi-dapil')
            ->name('fraksi-dapil.')
            ->group(function () {
                Route::get('/', 'index')->name('index');

                Route::post('{jenis}', 'store')
                    ->whereIn('jenis', ['fraksi', 'dapil'])
                    ->name('store');

                Route::put('{jenis}/{id}', 'update')
                    ->whereIn('jenis', ['fraksi', 'dapil'])
                    ->whereNumber('id')
                    ->name('update');

                Route::delete('{jenis}/{id}', 'destroy')
                    ->whereNumber('id')
                    ->name('destroy');
            });
    });
});
<?php

use Illuminate\Support\Facades\Artisan;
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
    abort_unless($token !== '' && hash_equals($token, (string) request()->header('X-Cron-Token')), 403);

    $kode = Artisan::call('setwan:ambil');

    return response($kode === 0 ? 'OK' : 'GAGAL', $kode === 0 ? 200 : 500);
});
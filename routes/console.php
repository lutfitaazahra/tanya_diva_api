<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Berita terbaru dari website resmi Setwan DPRD Wonosobo (tiap jam)
Schedule::command('setwan:ambil')
    ->hourly()
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/setwan-ambil.log'));

// Halaman profil, pimpinan, layanan, dll (sehari sekali)
Schedule::command('setwan:ambil-profil')
    ->dailyAt('02:00')
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/setwan-ambil-profil.log'));
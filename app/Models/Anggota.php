<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Anggota extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'anggotas';
    protected $fillable = [
        'nama', 'username', 'password', 'kode_aktivasi', 'jabatan', 'jabatan_fraksi',
        'bagian',
        'fraksi_id', 'dapil_id', 'komisi_id', 'role',
        'email', 'nomor_anggota', 'jenis_pengguna', 'status', 'foto',
    ];
    protected $hidden = ['password', 'kode_aktivasi'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function fraksi()
    {
        return $this->belongsTo(Fraksi::class);
    }

    public function dapil()
    {
        return $this->belongsTo(Dapil::class);
    }

    public function komisi()
    {
        return $this->belongsTo(Komisi::class);
    }
}
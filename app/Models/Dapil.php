<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dapil extends Model
{
    protected $table = 'dapils';
    protected $fillable = ['nama', 'wilayah'];

    public function anggotas()
    {
        return $this->hasMany(Anggota::class);
    }
}
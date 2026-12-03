<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fraksi extends Model
{
    protected $table = 'fraksis';
    protected $fillable = ['nama'];

    public function anggotas()
    {
        return $this->hasMany(Anggota::class);
    }
}
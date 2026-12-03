<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komisi extends Model
{
    protected $table = 'komisis';
    protected $fillable = ['nama'];

    public function anggotas()
    {
        return $this->hasMany(Anggota::class);
    }
}
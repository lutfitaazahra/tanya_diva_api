<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KodeAkses extends Model
{
    protected $table = 'kode_akses';

    protected $fillable = ['kode', 'user_id', 'dipakai_pada'];
}
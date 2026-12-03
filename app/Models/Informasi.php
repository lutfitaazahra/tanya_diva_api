<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Informasi extends Model
{
    protected $table = 'informasis';
    protected $fillable = ['judul', 'kategori', 'isi', 'tanggal'];
    protected $casts = ['tanggal' => 'date:Y-m-d'];
}
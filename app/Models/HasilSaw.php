<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilSaw extends Model
{
    // Beritahu Laravel untuk menggunakan nama tabel tunggal
    protected $table = 'hasil_saw';

    public function alternatif()
    {
        return $this->belongsTo(Alternatif::class, 'alternatif_id');
    }
}
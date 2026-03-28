<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilBorda extends Model
{
    protected $table = 'hasil_borda';

    public function alternatif()
    {
        return $this->belongsTo(Alternatif::class, 'alternatif_id');
    }
}
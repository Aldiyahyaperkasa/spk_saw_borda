<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilSaw extends Model
{
    protected $table = 'hasil_saw';
    protected $fillable = ['user_id', 'alternatif_id', 'nilai_preferensi', 'ranking'];

    public function alternatif() {
        return $this->belongsTo(Alternatif::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
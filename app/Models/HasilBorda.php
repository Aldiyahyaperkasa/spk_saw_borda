<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilBorda extends Model
{
    // Nama tabel jika tidak jamak (opsional jika nama tabel sudah hasil_borda)
    protected $table = 'hasil_borda';

    // Daftarkan kolom yang boleh diisi secara massal
    protected $fillable = [
        'alternatif_id',
        'skor_borda',
        'ranking'
    ];

    // Relasi ke Alternatif
    public function alternatif()
    {
        return $this->belongsTo(Alternatif::class);
    }
}
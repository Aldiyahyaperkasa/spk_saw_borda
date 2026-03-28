<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriterias';
    
    protected $fillable = [
        'kode',
        'nama',
        'bobot',
        'atribut'
    ];

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class);
    }
}
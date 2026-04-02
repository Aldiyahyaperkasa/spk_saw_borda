<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Beritahu Laravel nama tabelnya
    protected $table = 'users';

    // Sesuaikan dengan kolom di SQL Anda
    protected $fillable = [
        'name',
        'role',
        'email',
        'password',
    ];

    // Kosongkan ini karena kolomnya tidak ada di DB Anda
    protected $hidden = ['password', 'remember_token'];

    // Hapus atau komentari fungsi casts karena kolom password/email tidak ada
    protected function casts(): array
    {
        return [];
    }
    
    public function penilaians()
    {
        return $this->hasMany(Penilaian::class, 'user_id');
    }
}
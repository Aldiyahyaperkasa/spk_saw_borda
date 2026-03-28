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
    ];

    // Kosongkan ini karena kolomnya tidak ada di DB Anda
    protected $hidden = [];

    // Hapus atau komentari fungsi casts karena kolom password/email tidak ada
    protected function casts(): array
    {
        return [];
    }
}
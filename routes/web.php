<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\DashboardController; 
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PenilaianController; 



Route::get('/', [DashboardController::class, 'index']);

// alternatif
Route::resource('alternatif', AlternatifController::class);

// kriteria
Route::resource('kriteria', KriteriaController::class); 

// penilaian
Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
Route::get('/penilaian/beri-nilai/{id}', [PenilaianController::class, 'create'])->name('penilaian.create');
Route::post('/penilaian/simpan/{id}', [PenilaianController::class, 'store'])->name('penilaian.store');
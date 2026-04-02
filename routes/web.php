<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\DashboardController; 
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PenilaianController; 
use App\Http\Controllers\SawController;

// Guest Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    // Khusus Admin
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('alternatif', AlternatifController::class);
        Route::resource('kriteria', KriteriaController::class);
        Route::get('/saw', [SawController::class, 'index'])->name('saw.index');
        Route::get('/saw/results/{userId}', [SawController::class, 'show'])->name('saw.results');
        Route::get('/borda', [App\Http\Controllers\BordaController::class, 'index'])->name('borda.index');
    });

    // Khusus Penilai
    Route::middleware(['role:penilai'])->group(function () {
        Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
        Route::get('/penilaian/beri-nilai/{id}', [PenilaianController::class, 'create'])->name('penilaian.create');
        Route::post('/penilaian/simpan/{id}', [PenilaianController::class, 'store'])->name('penilaian.store');
    });
});




// Route::get('/', [DashboardController::class, 'index']);

// // alternatif
// Route::resource('alternatif', AlternatifController::class);

// // kriteria
// Route::resource('kriteria', KriteriaController::class); 

// // penilaian
// Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
// Route::get('/penilaian/beri-nilai/{id}', [PenilaianController::class, 'create'])->name('penilaian.create');
// Route::post('/penilaian/simpan/{id}', [PenilaianController::class, 'store'])->name('penilaian.store');


// // perhitungan saw
// Route::get('/saw', [SawController::class, 'index'])->name('saw.index');
// Route::get('/saw/results/{userId}', [SawController::class, 'show'])->name('saw.results');
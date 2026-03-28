<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\HasilBorda;
use App\Models\HasilSaw;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Dasar
        $countAlternatif = Alternatif::count();
        $countKriteria = Kriteria::count();
        $countPenilaian = Penilaian::distinct('alternatif_id')->count();

        // Ambil Top 3 dari Borda untuk ditampilkan di Dashboard
        $topBorda = HasilBorda::with('alternatif')
                    ->orderBy('ranking', 'asc')
                    ->take(3)
                    ->get();

        // Data untuk Chart SAW (Simulasi data untuk Chart.js)
        $sawData = HasilSaw::with('alternatif')
                    ->orderBy('nilai_preferensi', 'desc')
                    ->take(5)
                    ->get();

        return view('dashboard', compact(
            'countAlternatif', 
            'countKriteria', 
            'countPenilaian', 
            'topBorda',
            'sawData'
        ));
    }
}
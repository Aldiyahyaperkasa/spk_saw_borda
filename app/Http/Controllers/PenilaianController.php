<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PenilaianController extends Controller
{
    // Helper untuk mendapatkan user dummy selama development tanpa login
    private function getMockUser()
    {
        // Coba ambil user pertama dari DB, jika tidak ada buat objek dummy
        return Auth::user() ?? User::first() ?? (object)['id' => 1, 'name' => 'Penilai Testing'];
    }

    public function index()
    {
        $user = $this->getMockUser();
        
        $kriteriaCount = Kriteria::count();
        $alternatif = Alternatif::all()->map(function($alt) use ($user, $kriteriaCount) {
            $filledCount = Penilaian::where('user_id', $user->id)
                                    ->where('alternatif_id', $alt->id)
                                    ->count();
            
            $alt->is_complete = ($filledCount >= $kriteriaCount && $kriteriaCount > 0);
            $alt->filled_count = $filledCount;
            return $alt;
        });

        return view('penilaian.index', compact('alternatif', 'user', 'kriteriaCount'));
    }

    public function create($id)
    {
        $user = $this->getMockUser(); // Pastikan user tidak null
        $alternatif = Alternatif::findOrFail($id);
        $kriteria = Kriteria::all();
        
        // Ambil nilai yang sudah diinput oleh user ini
        $penilaian = Penilaian::where('user_id', $user->id)
                              ->where('alternatif_id', $id)
                              ->get()
                              ->pluck('nilai', 'kriteria_id');

        return view('penilaian.form', compact('alternatif', 'kriteria', 'penilaian', 'user'));
    }

    public function store(Request $request, $id)
    {
        $user = $this->getMockUser();
        $scores = $request->scores ?? [];

        foreach ($scores as $kriId => $nilai) {
            Penilaian::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'alternatif_id' => $id,
                    'kriteria_id' => $kriId,
                ],
                ['nilai' => $nilai]
            );
        }

        return redirect()->route('penilaian.index')->with('success', 'Penilaian berhasil disimpan!');
    }
}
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
    // private function getMockUser()
    // {
    //     // Coba ambil user pertama dari DB, jika tidak ada buat objek dummy
    //     return Auth::user() ?? User::first() ?? (object)['id' => 1, 'name' => 'Penilai Testing'];
    // }

    // public function index()
    // {
    //     $user = $this->getMockUser();
        
    //     $kriteriaCount = Kriteria::count();
    //     $alternatif = Alternatif::all()->map(function($alt) use ($user, $kriteriaCount) {
    //         $filledCount = Penilaian::where('user_id', $user->id)
    //                                 ->where('alternatif_id', $alt->id)
    //                                 ->count();
            
    //         $alt->is_complete = ($filledCount >= $kriteriaCount && $kriteriaCount > 0);
    //         $alt->filled_count = $filledCount;
    //         return $alt;
    //     });

    //     return view('penilaian.index', compact('alternatif', 'user', 'kriteriaCount'));
    // }

    // Hapus fungsi getMockUser() dan ganti semua panggilannya dengan Auth::id()

    public function index()
    {
        // Ambil data user yang sedang login
        $user = Auth::user(); 
        $userId = $user->id;
        
        $kriteriaCount = Kriteria::count();
        $alternatif = Alternatif::all()->map(function($alt) use ($userId, $kriteriaCount) {
            $filledCount = Penilaian::where('user_id', $userId)
                                    ->where('alternatif_id', $alt->id)
                                    ->count();
            
            $alt->is_complete = ($filledCount >= $kriteriaCount && $kriteriaCount > 0);
            $alt->filled_count = $filledCount;
            return $alt;
        });

        // Pastikan 'user' dikirim ke view agar tidak error Undefined Variable
        return view('penilaian.index', compact('alternatif', 'kriteriaCount', 'user'));
    }

    public function create($id)
    {
        $user = Auth::user();
        $userId = $user->id;
        $alternatif = Alternatif::findOrFail($id);
        $kriteria = Kriteria::all();
        
        // Ambil nilai yang sudah diinput oleh user ini
        $penilaian = Penilaian::where('user_id', $userId)
                              ->where('alternatif_id', $id)
                              ->get()
                              ->pluck('nilai', 'kriteria_id');

        return view('penilaian.form', compact('alternatif', 'kriteria', 'penilaian', 'user'));
    }
    public function store(Request $request, $id)
    {
        $userId = Auth::id();
        $scores = $request->scores ?? [];

        foreach ($scores as $kriId => $nilai) {
            Penilaian::updateOrCreate(
                [
                    'user_id' => $userId,
                    'alternatif_id' => $id,
                    'kriteria_id' => $kriId,
                ],
                ['nilai' => $nilai]
            );
        }

        return redirect()->route('penilaian.index')->with('success', 'Penilaian berhasil disimpan!');
    }
}
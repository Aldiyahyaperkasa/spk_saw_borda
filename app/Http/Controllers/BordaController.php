<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternatif;
use App\Models\User;
use App\Models\HasilSaw;
use App\Models\HasilBorda;
use Illuminate\Support\Facades\DB;

class BordaController extends Controller
{
    public function index()
    {
        $alternatifs = Alternatif::all();
        $penilais = User::where('role', 'penilai')->get();
        $totalAlternatif = $alternatifs->count();

        // 1. Hitung Skor Borda
        $bordaScores = [];
        foreach ($alternatifs as $alt) {
            $totalSkorBorda = 0;
            foreach ($penilais as $p) {
                $saw = HasilSaw::where('user_id', $p->id)
                               ->where('alternatif_id', $alt->id)
                               ->first();
                
                if ($saw) {
                    // Rumus Borda: (Jumlah Alternatif - Ranking + 1)
                    $poin = ($totalAlternatif - $saw->ranking) + 1;
                    $totalSkorBorda += $poin;
                }
            }
            $bordaScores[] = [
                'alternatif_id' => $alt->id,
                'nama' => $alt->nama,
                'kode' => $alt->kode,
                'skor_borda' => $totalSkorBorda
            ];
        }

        // 2. Urutkan berdasarkan skor tertinggi
        usort($bordaScores, function($a, $b) {
            return $b['skor_borda'] <=> $a['skor_borda'];
        });

        // 3. Simpan/Update ke database hasil_borda (VERSI PERBAIKAN)
        DB::transaction(function() use ($bordaScores) {
            // GANTI truncate() MENJADI delete()
            HasilBorda::query()->delete(); 
            
            foreach ($bordaScores as $index => $data) {
                HasilBorda::create([
                    'alternatif_id' => $data['alternatif_id'],
                    'skor_borda' => $data['skor_borda'],
                    'ranking' => $index + 1
                ]);
            }
        });

        // 4. Siapkan data untuk tabel perbandingan di View
        $matrixRanking = [];
        foreach ($alternatifs as $alt) {
            foreach ($penilais as $p) {
                $saw = HasilSaw::where('user_id', $p->id)
                               ->where('alternatif_id', $alt->id)
                               ->first();
                $matrixRanking[$alt->id][$p->id] = $saw ? $saw->ranking : '-';
            }
        }

        return view('borda.index', compact('bordaScores', 'penilais', 'matrixRanking', 'alternatifs'));
    }
}
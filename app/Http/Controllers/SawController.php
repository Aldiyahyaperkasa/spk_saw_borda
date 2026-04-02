<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\HasilSaw;
use App\Models\User;
use Illuminate\Support\Facades\DB; // 1. WAJIB TAMBAHKAN INI

class SawController extends Controller
{
    public function index()
    {
        $users = User::whereHas('penilaians')->get();
        return view('saw.index', compact('users'));
    }

    public function show($userId)
    {
        $user = User::findOrFail($userId);
        $alternatif = Alternatif::all();
        $kriteria = Kriteria::all();
        
        // --- LANGKAH 1: Normalisasi Bobot ---
        $totalBobot = $kriteria->sum('bobot');
        $bobotNormal = [];
        foreach ($kriteria as $kri) {
            $bobotNormal[$kri->id] = $kri->bobot / ($totalBobot ?: 1);
        }

        // --- LANGKAH 2: Ambil Matrix Keputusan (X) ---
        $matrix = [];
        foreach ($alternatif as $alt) {
            foreach ($kriteria as $kri) {
                $penilaian = Penilaian::where('user_id', $userId)
                    ->where('alternatif_id', $alt->id)
                    ->where('kriteria_id', $kri->id)
                    ->first();
                $matrix[$alt->id][$kri->id] = $penilaian ? $penilaian->nilai : 0;
            }
        }

        // --- LANGKAH 3: Cari Nilai Max/Min per Kriteria ---
        $minMax = [];
        foreach ($kriteria as $kri) {
            $allValues = Penilaian::where('kriteria_id', $kri->id)
                ->where('user_id', $userId) 
                ->pluck('nilai')->toArray();
            
            $minMax[$kri->id] = [
                'max' => !empty($allValues) ? max($allValues) : 1,
                'min' => !empty($allValues) ? min($allValues) : 1
            ];
        }

        // --- LANGKAH 4: Normalisasi Matrix (R) & Perhitungan Preferensi (V) ---
        $normalisasi = [];
        $hasilAkhir = [];
        foreach ($alternatif as $alt) {
            $totalV = 0;
            foreach ($kriteria as $kri) {
                $nilai = $matrix[$alt->id][$kri->id];
                
                if ($kri->atribut == 'benefit') {
                    $r = ($minMax[$kri->id]['max'] > 0) ? ($nilai / $minMax[$kri->id]['max']) : 0;
                } else {
                    $r = ($nilai > 0) ? ($minMax[$kri->id]['min'] / $nilai) : 0;
                }
                
                $normalisasi[$alt->id][$kri->id] = $r;
                $totalV += ($r * $bobotNormal[$kri->id]);
            }
            
            $hasilAkhir[] = [
                'alternatif_id' => $alt->id,
                'nama' => $alt->nama,
                'kode' => $alt->kode,
                'nilai' => $totalV 
            ];
        }

        // --- LANGKAH 5: Ranking ---
        usort($hasilAkhir, function($a, $b) {
            return $b['nilai'] <=> $a['nilai'];
        });

        // --- LANGKAH 6: SIMPAN KE DATABASE (VERSI AMAN) ---
        // Kita gunakan transaksi agar data konsisten
        DB::transaction(function() use ($userId, $hasilAkhir) {
            // Hapus hasil lama milik penilai ini agar tidak duplikat
            HasilSaw::where('user_id', $userId)->delete();
            
            // Simpan hasil ranking yang baru
            foreach ($hasilAkhir as $rank => $h) {
                HasilSaw::create([
                    'user_id' => $userId,
                    'alternatif_id' => $h['alternatif_id'],
                    'nilai_preferensi' => $h['nilai'],
                    'ranking' => $rank + 1
                ]);
            }
        });

        return view('saw.results', compact('user', 'alternatif', 'kriteria', 'matrix', 'normalisasi', 'hasilAkhir', 'bobotNormal'));
    }
}
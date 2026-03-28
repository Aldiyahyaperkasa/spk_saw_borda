<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kriteria;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::orderBy('kode', 'asc')->get();
        return view('kriteria.index', compact('kriteria'));
    }

    public function create()
    {
        return view('kriteria.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:kriterias,kode|max:10',
            'nama' => 'required|max:100',
            'bobot' => 'required|numeric|min:1',
            'atribut' => 'required|in:benefit,cost',
        ]);

        Kriteria::create($validated);

        return redirect()->route('kriteria.index')->with('success', 'Kriteria baru berhasil ditambahkan!');
    }

    public function edit(Kriteria $kriterium) // Laravel resource default uses singular
    {
        $kriteria = $kriterium;
        return view('kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, Kriteria $kriterium)
    {
        $validated = $request->validate([
            'kode' => 'required|max:10|unique:kriterias,kode,' . $kriterium->id,
            'nama' => 'required|max:100',
            'bobot' => 'required|numeric|min:1',
            'atribut' => 'required|in:benefit,cost',
        ]);
        
        $kriterium->update($validated);

        return redirect()->route('kriteria.index')->with('success', 'Data kriteria berhasil diperbarui!');
    }

    public function destroy(Kriteria $kriterium)
    {
        $kriterium->delete();
        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil dihapus dari sistem!');
    }
}
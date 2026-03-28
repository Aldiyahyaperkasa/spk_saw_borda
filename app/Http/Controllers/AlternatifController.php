<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternatif;

class AlternatifController extends Controller
{
    public function index()
    {
        $alternatif = Alternatif::orderBy('kode', 'asc')->get();
        return view('alternatif.index', compact('alternatif'));
    }

    public function create()
    {
        return view('alternatif.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:alternatifs,kode|max:10',
            'nama' => 'required|max:100',
        ]);

        Alternatif::create($validated);

        return redirect()->route('alternatif.index')
                         ->with('success', 'Alternatif berhasil ditambahkan!');
    }

    public function edit(Alternatif $alternatif)
    {
        return view('alternatif.edit', compact('alternatif'));
    }

    public function update(Request $request, Alternatif $alternatif)
    {
        $validated = $request->validate([
            'kode' => 'required|max:10|unique:alternatifs,kode,' . $alternatif->id,
            'nama' => 'required|max:100',
        ]);

        $alternatif->update($validated);

        return redirect()->route('alternatif.index')
                         ->with('success', 'Alternatif berhasil diperbarui!');
    }

    public function destroy(Alternatif $alternatif)
    {
        $alternatif->delete();

        return redirect()->route('alternatif.index')
                         ->with('success', 'Alternatif berhasil dihapus!');
    }
}
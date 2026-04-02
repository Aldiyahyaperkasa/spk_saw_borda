@extends('layouts.app')

@section('title', 'Beri Nilai')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Header Navigasi -->
    <div class="flex items-center justify-between mb-8">
        <a href="{{ route('penilaian.index') }}" class="flex items-center gap-2 text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-brand-primary transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
        </a>
        <div class="text-right">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Sedang Menilai</p>
            <h3 class="text-xl font-bold text-slate-900 font-display">{{ $alternatif->nama }}</h3>
        </div>
    </div>

    <!-- Form Input Nilai -->
    <form action="{{ route('penilaian.store', $alternatif->id) }}" method="POST">
        @csrf
        <div class="space-y-4">
            @foreach($kriteria as $k)
            <div class="glass-card p-8 rounded-[2.5rem] flex flex-col md:flex-row md:items-center justify-between gap-6 group hover:border-brand-primary/20 transition-all">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="text-[10px] font-black text-brand-primary uppercase tracking-widest bg-brand-soft px-2 py-1 rounded-lg">{{ $k->kode }}</span>
                        <h4 class="font-bold text-slate-700">{{ $k->nama }}</h4>
                    </div>
                    <p class="text-xs text-slate-400">Bobot: {{ $k->bobot }} | Atribut: {{ ucfirst($k->atribut) }}</p>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <input type="number" 
                               name="scores[{{ $k->id }}]" 
                               value="{{ $penilaian[$k->id] ?? '' }}"
                               min="0" max="100" required
                               placeholder="0"
                               class="w-24 px-6 py-4 bg-white/70 backdrop-blur border-none rounded-2xl text-center text-lg font-black text-brand-primary focus:ring-4 focus:ring-brand-primary/10 transition-all placeholder:text-slate-200">
                        <span class="absolute -top-2 -right-2 bg-white border border-slate-100 text-[9px] font-black px-2 py-1 rounded-lg shadow-sm">/100</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Tombol Simpan -->
        <div class="mt-10 flex justify-center">
            <button type="submit" class="bg-brand-primary hover:bg-brand-secondary text-white px-12 py-5 rounded-[2rem] text-xs font-black uppercase tracking-[0.2em] hover:bg-brand-primary hover:shadow-2xl hover:shadow-brand-primary/40 transition-all flex items-center gap-4 group">
                <i data-lucide="save" class="w-5 h-5 group-hover:scale-125 transition-transform"></i>
                Simpan Penilaian Alternatif
            </button>
        </div>
    </form>
</div>
@endsection
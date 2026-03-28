@extends('layouts.app')

@section('title', 'Edit Kriteria')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="glass-card rounded-[2.5rem] p-10 shadow-2xl shadow-slate-200/50">
        <div class="flex items-center gap-4 mb-10">
            <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-brand-primary">
                <i data-lucide="settings-2" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-900 font-display">Update Kriteria</h3>
                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">Modifikasi Parameter: {{ $kriteria->kode }}</p>
            </div>
        </div>

        <form action="{{ route('kriteria.update', $kriteria->id) }}" method="POST" class="space-y-6">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Kode</label>
                    <input type="text" name="kode" value="{{ old('kode', $kriteria->kode) }}" 
                           class="w-full px-5 py-3.5 bg-slate-50 border-none rounded-2xl text-xs font-semibold focus:ring-2 focus:ring-brand-primary/20 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Bobot</label>
                    <input type="number" name="bobot" value="{{ old('bobot', $kriteria->bobot) }}" 
                           class="w-full px-5 py-3.5 bg-slate-50 border-none rounded-2xl text-xs font-semibold focus:ring-2 focus:ring-brand-primary/20 transition-all">
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Kriteria</label>
                <input type="text" name="nama" value="{{ old('nama', $kriteria->nama) }}" 
                       class="w-full px-5 py-3.5 bg-slate-50 border-none rounded-2xl text-xs font-semibold focus:ring-2 focus:ring-brand-primary/20 transition-all">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Atribut</label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="atribut" value="benefit" class="peer sr-only" {{ $kriteria->atribut == 'benefit' ? 'checked' : '' }}>
                        <div class="p-4 bg-slate-50 rounded-2xl border-2 border-transparent peer-checked:border-brand-primary peer-checked:bg-indigo-50 transition-all">
                            <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest text-center">Benefit</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="atribut" value="cost" class="peer sr-only" {{ $kriteria->atribut == 'cost' ? 'checked' : '' }}>
                        <div class="p-4 bg-slate-50 rounded-2xl border-2 border-transparent peer-checked:border-rose-500 peer-checked:bg-rose-50 transition-all">
                            <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest text-center">Cost</p>
                        </div>
                    </label>
                </div>
            </div>

            <div class="pt-6 flex items-center justify-end gap-4">
                <a href="{{ route('kriteria.index') }}" class="text-[10px] font-bold text-slate-400 hover:text-slate-600 uppercase tracking-widest transition-colors">Batal</a>
                <button type="submit" class="bg-brand-primary text-white px-8 py-4 rounded-2xl font-bold text-[11px] uppercase tracking-widest hover:shadow-xl hover:shadow-brand-primary/30 transition-all flex items-center gap-2">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    Update Kriteria
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
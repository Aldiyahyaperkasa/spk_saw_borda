@extends('layouts.app')

@section('title', 'Edit Alternatif')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="glass-card rounded-[2.5rem] p-10 shadow-2xl shadow-slate-200/50">
        
        <!-- HEADER FORM -->
        <div class="flex items-center gap-4 mb-10">
            <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-brand-primary">
                <i data-lucide="edit-3" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="text-xl font-bold text-slate-900 font-display">Perbarui Alternatif</h3>
                <p class="text-sm text-slate-500">Ubah detail kandidat: <span class="font-bold text-indigo-600">{{ $alternatif->nama }}</span></p>
            </div>
        </div>

        <!-- FORM EDIT -->
        <form action="{{ route('alternatif.update', $alternatif->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Input Kode -->
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Kode Alternatif</label>
                <input type="text" name="kode" value="{{ old('kode', $alternatif->kode) }}" placeholder="Contoh: A1" 
                       class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl text-sm focus:ring-2 focus:ring-brand-primary/20 transition-all @error('kode') ring-2 ring-red-500/20 @enderror">
                @error('kode') 
                    <p class="text-red-500 text-xs mt-2 font-bold flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3 h-3"></i>
                        {{ $message }}
                    </p> 
                @enderror
            </div>

            <!-- Input Nama -->
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $alternatif->nama) }}" placeholder="Masukkan nama kandidat" 
                       class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl text-sm focus:ring-2 focus:ring-brand-primary/20 transition-all @error('nama') ring-2 ring-red-500/20 @enderror">
                @error('nama') 
                    <p class="text-red-500 text-xs mt-2 font-bold flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3 h-3"></i>
                        {{ $message }}
                    </p> 
                @enderror
            </div>

            <!-- ACTION BUTTONS -->
            <div class="pt-6 flex items-center justify-end gap-4">
                <a href="{{ route('alternatif.index') }}" class="px-8 py-4 text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors">
                    Batal
                </a>
                <button type="submit" class="bg-brand-primary text-white px-10 py-4 rounded-2xl font-bold text-sm hover:shadow-xl hover:shadow-brand-primary/30 transition-all flex items-center gap-2 group">
                    <i data-lucide="refresh-cw" class="w-5 h-5 group-hover:rotate-180 transition-transform duration-500"></i>
                    Update Data
                </button>
            </div>
        </form>

    </div>

    <!-- INFO CARD (Optional) -->
    <div class="mt-8 p-6 bg-indigo-600 rounded-3xl text-white flex items-start gap-4 shadow-lg shadow-indigo-200">
        <div class="p-2 bg-white/10 rounded-xl">
            <i data-lucide="info" class="w-5 h-5"></i>
        </div>
        <div>
            <h4 class="text-sm font-bold mb-1">Tips Pembaruan</h4>
            <p class="text-xs text-indigo-100 leading-relaxed">
                Mengubah kode alternatif mungkin akan mempengaruhi urutan pada tabel normalisasi SAW. Pastikan kode tetap unik dan mudah dikenali.
            </p>
        </div>
    </div>
</div>
@endsection
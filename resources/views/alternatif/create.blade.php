@extends('layouts.app')

@section('title', 'Tambah Alternatif')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="glass-card rounded-[2.5rem] p-10 shadow-2xl shadow-slate-200/50">
        <div class="flex items-center gap-4 mb-10">
            <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-brand-primary">
                <i data-lucide="user-plus" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="text-xl font-bold text-slate-900 font-display">Alternatif Baru</h3>
                <p class="text-sm text-slate-500">Masukkan detail kandidat penilaian</p>
            </div>
        </div>

        <form action="{{ route('alternatif.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Kode Alternatif</label>
                <input type="text" name="kode" value="{{ old('kode') }}" placeholder="Contoh: A1" 
                       class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl text-sm focus:ring-2 focus:ring-brand-primary/20 transition-all @error('kode') ring-2 ring-red-500/20 @enderror">
                @error('kode') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama kandidat" 
                       class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl text-sm focus:ring-2 focus:ring-brand-primary/20 transition-all @error('nama') ring-2 ring-red-500/20 @enderror">
                @error('nama') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
            </div>

            <div class="pt-6 flex items-center justify-end gap-4">
                <a href="{{ route('alternatif.index') }}" class="px-8 py-4 text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors">Batal</a>
                <button type="submit" class="bg-brand-primary text-white px-10 py-4 rounded-2xl font-bold text-sm hover:shadow-xl hover:shadow-brand-primary/30 transition-all flex items-center gap-2">
                    <i data-lucide="save" class="w-5 h-5"></i>
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
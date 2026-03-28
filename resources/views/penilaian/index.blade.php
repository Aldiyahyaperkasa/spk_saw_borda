@extends('layouts.app')

@section('title', 'Status Penilaian')

@section('content')

<!-- Header Stats (Organic Glass Style) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
    <!-- Welcome Card -->
    <div class="bg-gradient-to-br from-brand-primary to-brand-secondary rounded-[2.5rem] p-10 text-white md:col-span-2 relative overflow-hidden shadow-organic">
        <!-- Dekorasi Abstrak -->
        <div class="absolute -right-10 -top-10 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -left-10 -bottom-10 w-32 h-32 bg-brand-accent/20 rounded-full blur-2xl"></div>
        
        <div class="relative z-10 flex items-center gap-8">
            <div class="w-20 h-20 bg-white/20 backdrop-blur-xl rounded-[2rem] flex items-center justify-center border border-white/30 shadow-inner">
                <i data-lucide="user-check" class="w-10 h-10 text-white"></i>
            </div>
            <div>
                <p class="text-[10px] font-black text-white/70 uppercase tracking-[0.3em] mb-2">Halaman Penilai</p>
                <h3 class="text-3xl font-bold font-display tracking-tight">Halo, {{ $user->name }}</h3>
                <p class="text-white/80 mt-2 text-sm font-medium leading-relaxed max-w-md">
                    Silahkan lengkapi penilaian untuk seluruh alternatif di bawah ini untuk melanjutkan ke proses perhitungan.
                </p>
            </div>
        </div>
    </div>

    <!-- Progress Card -->
    <div class="bg-white/60 backdrop-blur-md rounded-[2.5rem] p-10 flex flex-col justify-center items-center text-center shadow-organic border border-white/40">
        <p class="text-[9px] font-black text-brand-secondary uppercase tracking-[0.3em] mb-4">Total Progres</p>
        <div class="relative flex items-center justify-center">
            <h2 class="text-6xl font-black text-brand-primary font-display tracking-tighter">
                {{ $alternatif->where('is_complete', true)->count() }}<span class="text-brand-accent">/{{ $alternatif->count() }}</span>
            </h2>
        </div>
        <!-- Progress Bar Organic -->
        <div class="w-full h-2 bg-brand-bg rounded-full mt-8 overflow-hidden p-[2px] shadow-inner-soft">
            <div class="h-full bg-gradient-to-r from-brand-primary to-brand-secondary rounded-full transition-all duration-1000 shadow-lg shadow-brand-primary/20" 
                 style="width: {{ ($alternatif->where('is_complete', true)->count() / max(1, $alternatif->count())) * 100 }}%"></div>
        </div>
    </div>
</div>

<!-- List Alternatif (Organic Soft Cards) -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    @foreach($alternatif as $alt)
    <div class="bg-white/70 backdrop-blur-sm p-8 rounded-[2.5rem] flex items-center justify-between group hover-lift shadow-organic border border-white/40 transition-all">
        <div class="flex items-center gap-6">
            <!-- Avatar/Initial -->
            <div class="w-16 h-16 rounded-[1.5rem] flex items-center justify-center font-black text-xl shadow-inner-soft border {{ $alt->is_complete ? 'bg-emerald-50 border-emerald-100 text-emerald-500' : 'bg-brand-bg border-white/60 text-brand-primary' }}">
                {{ $alt->kode }}
            </div>
            <div>
                <h4 class="font-bold text-brand-text text-lg tracking-tight">{{ $alt->nama }}</h4>
                <div class="flex items-center gap-3 mt-2">
                    @if($alt->is_complete)
                    <span class="flex items-center gap-2 text-[9px] font-black text-emerald-600 uppercase tracking-widest bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-100">
                        <i data-lucide="check-circle" class="w-3 h-3"></i> Selesai
                    </span>
                    @else
                    <span class="flex items-center gap-2 text-[9px] font-black text-brand-primary uppercase tracking-widest bg-brand-bg px-3 py-1.5 rounded-xl border border-white/60">
                        <i data-lucide="clock" class="w-3 h-3"></i> {{ $alt->filled_count }}/{{ $kriteriaCount }} Kriteria
                    </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <a href="{{ route('penilaian.create', $alt->id) }}" 
           class="w-14 h-14 rounded-2xl flex items-center justify-center transition-all {{ $alt->is_complete ? 'bg-brand-bg text-brand-primary hover:bg-brand-primary hover:text-white' : 'bg-brand-primary text-white shadow-lg shadow-brand-primary/20 hover:shadow-brand-primary/40' }}">
            <i data-lucide="{{ $alt->is_complete ? 'edit-3' : 'chevron-right' }}" class="w-5 h-5 {{ $alt->is_complete ? '' : 'group-hover:translate-x-1 transition-transform' }}"></i>
        </a>
    </div>
    @endforeach
</div>

@endsection
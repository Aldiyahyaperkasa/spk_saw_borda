@extends('layouts.app')

@section('title', 'Analysis Center')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-10">
        <h2 class="text-3xl font-bold text-slate-800 font-display tracking-tight">Daftar Penilai</h2>
        <p class="text-[10px] text-slate-400 mt-2 uppercase tracking-[0.2em] font-black">Pilih personil untuk meninjau kalkulasi SAW individu</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($users as $user)
        <div class="glass-card p-8 rounded-[2rem] flex items-center justify-between group hover:border-indigo-500/30 transition-all hover:shadow-2xl hover:shadow-indigo-500/5">
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 bg-slate-900 rounded-2xl flex items-center justify-center text-indigo-400 font-black text-2xl shadow-inner border border-slate-700">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <div>
                    <h4 class="font-bold text-slate-800 text-lg">{{ $user->name }}</h4>
                    <span class="text-[9px] font-black text-indigo-500 bg-indigo-50 px-3 py-1 rounded-full uppercase tracking-widest">Verified Penilai</span>
                </div>
            </div>

            <a href="{{ route('saw.results', $user->id) }}" class="bg-slate-900 text-white p-4 rounded-xl hover:bg-indigo-600 transition-all shadow-lg">
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
        </div>
        @endforeach
    </div>
</div>
@endsection
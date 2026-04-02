@extends('layouts.app')

@section('title', 'Hasil Akhir Borda')

@section('content')
<div class="space-y-10 pb-20">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 mb-2">
                <span class="text-indigo-500">Konsensus Grup</span>
                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                <span class="text-slate-400">Metode Borda</span>
            </nav>
            <h2 class="text-3xl font-bold text-slate-800 font-display tracking-tight">Keputusan Akhir Kolektif</h2>
        </div>
        <button onclick="window.print()" class="bg-slate-900 text-white px-6 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 transition-all flex items-center gap-2 shadow-lg shadow-slate-900/20">
            <i data-lucide="printer" class="w-4 h-4"></i> Cetak Hasil Akhir
        </button>
    </div>

    <!-- Tabel Perbandingan Ranking -->
    <div class="glass-card rounded-[2.5rem] overflow-hidden shadow-premium">
        <div class="p-8 border-b border-slate-100">
            <h3 class="font-bold text-slate-800 uppercase text-xs tracking-widest">Matriks Perbandingan Ranking</h3>
            <p class="text-[10px] text-slate-400 mt-1">Perbandingan peringkat alternatif dari setiap penilai berdasarkan metode SAW.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Alternatif</th>
                        @foreach($penilais as $p)
                            <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">{{ $p->name }}</th>
                        @endforeach
                        <th class="p-6 text-[10px] font-black text-indigo-600 uppercase tracking-widest text-center bg-indigo-50/50">Total Skor Borda</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($bordaScores as $score)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="p-6">
                            <p class="font-bold text-slate-700 text-sm">{{ $score['nama'] }}</p>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ $score['kode'] }}</p>
                        </td>
                        @foreach($penilais as $p)
                            <td class="p-6 text-center font-medium text-slate-500 text-sm">
                                Rank {{ $matrixRanking[$score['alternatif_id']][$p->id] }}
                            </td>
                        @endforeach
                        <td class="p-6 text-center font-black text-indigo-600 text-base bg-indigo-50/30">
                            {{ $score['skor_borda'] }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Final Ranking Borda -->
    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-emerald-100 rounded-3xl mb-4">
                <i data-lucide="trophy" class="w-8 h-8 text-emerald-600"></i>
            </div>
            <h3 class="text-2xl font-bold text-slate-800 font-display tracking-tight">Hasil Akhir Konsensus</h3>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Peringkat Global Berdasarkan Metode Borda</p>
        </div>

        <div class="space-y-4">
            @foreach($bordaScores as $index => $h)
            <div class="p-6 rounded-[2rem] flex items-center justify-between transition-all duration-500 border {{ $index == 0 ? 'bg-slate-900 border-slate-900 shadow-2xl scale-105 z-10' : 'bg-white border-slate-200' }}">
                <div class="flex items-center gap-6">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center font-black text-lg {{ $index == 0 ? 'bg-indigo-500 text-white' : 'bg-slate-100 text-slate-400' }}">
                        {{ $index + 1 }}
                    </div>
                    <div>
                        <h4 class="font-bold text-lg {{ $index == 0 ? 'text-white' : 'text-slate-800' }}">{{ $h['nama'] }}</h4>
                        <span class="text-[9px] font-black uppercase tracking-widest {{ $index == 0 ? 'text-slate-400' : 'text-slate-400' }}">{{ $h['kode'] }}</span>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-[9px] font-black uppercase tracking-widest mb-1 {{ $index == 0 ? 'text-slate-500' : 'text-slate-400' }}">Borda Score</p>
                    <span class="text-2xl font-black {{ $index == 0 ? 'text-indigo-400' : 'text-indigo-600' }}">{{ $h['skor_borda'] }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
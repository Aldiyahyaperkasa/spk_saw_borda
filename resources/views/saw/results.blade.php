@extends('layouts.app')

@section('title', 'Detail Analisis SAW')

@section('content')
<div class="space-y-10 pb-20">
    <!-- Header dengan Navigasi Jejak (Breadcrumb) -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 mb-2">
                <a href="{{ route('saw.index') }}" class="hover:text-indigo-500 transition-colors">Pusat Analisis</a>
                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                <span class="text-indigo-500">Hasil Perhitungan</span>
            </nav>
            <h2 class="text-3xl font-bold text-slate-800 font-display tracking-tight">Laporan Penilaian: {{ $user->name }}</h2>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="bg-white border border-slate-200 px-5 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest text-slate-600 hover:bg-slate-50 transition-all flex items-center gap-2 shadow-sm">
                <i data-lucide="printer" class="w-4 h-4"></i> Cetak Laporan
            </button>
            <a href="{{ route('saw.index') }}" class="bg-slate-900 text-white px-6 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 transition-all flex items-center gap-2 shadow-lg shadow-slate-900/20">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Grid Informasi Utama -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- 1. Daftar Kriteria & Keterangan -->
        <div class="lg:col-span-2 glass-card p-8 rounded-[2rem] shadow-premium">
            <div class="flex items-center justify-between mb-6">
                <h4 class="text-xs font-black text-slate-800 uppercase tracking-widest flex items-center gap-2">
                    <i data-lucide="book-open" class="w-4 h-4 text-indigo-500"></i> Daftar Kriteria & Keterangan
                </h4>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($kriteria as $k)
                <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100 group hover:border-indigo-200 transition-all">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm font-black text-indigo-600 text-xs group-hover:bg-indigo-500 group-hover:text-white transition-all">
                        {{ $k->kode }}
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-700">{{ $k->nama }}</p>
                        <p class="text-[9px] font-black uppercase tracking-widest {{ $k->atribut == 'benefit' ? 'text-emerald-500' : 'text-rose-500' }}">
                            {{ $k->atribut == 'benefit' ? 'Benefit' : 'Cost' }} (Bobot: {{ $k->bobot }})
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- 2. Bobot Ternormalisasi (W) -->
        <div class="glass-card p-8 rounded-[2rem] shadow-premium bg-slate-900 text-white relative overflow-hidden">
            <div class="relative z-10">
                <h4 class="text-[10px] font-black text-indigo-400 uppercase tracking-[0.2em] mb-6">Bobot Ternormalisasi (W)</h4>
                <div class="space-y-4">
                    @foreach($kriteria as $k)
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold text-slate-400">{{ $k->kode }} ({{ $k->nama }})</span>
                        <div class="flex items-center gap-3">
                            <div class="w-24 h-1.5 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-indigo-500" style="width: {{ $bobotNormal[$k->id] * 100 }}%"></div>
                            </div>
                            <span class="text-xs font-black font-mono">{{ number_format($bobotNormal[$k->id], 2) }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-8 pt-6 border-t border-slate-800">
                    <p class="text-[9px] text-slate-500 italic leading-relaxed">
                        *Perhitungan bobot dilakukan secara otomatis melalui pembagian nilai kepentingan kriteria terhadap total bobot kriteria dalam sistem.
                    </p>
                </div>
            </div>
            <i data-lucide="percent" class="absolute -bottom-4 -right-4 w-32 h-32 text-white/5 -rotate-12"></i>
        </div>
    </div>

    <!-- 3. Matriks Keputusan (X) -->
    <div class="glass-card rounded-[2.5rem] overflow-hidden shadow-premium">
        <div class="p-8 flex justify-between items-center border-b border-slate-100">
            <div>
                <h3 class="font-bold text-slate-800 uppercase text-xs tracking-widest">1. Matriks Keputusan (X)</h3>
                <p class="text-[10px] text-slate-400 mt-1">Data nilai asli yang diberikan oleh penilai sebelum dilakukan pemrosesan.</p>
            </div>
            <span class="text-[9px] font-black px-4 py-2 bg-slate-100 rounded-xl text-slate-500 uppercase tracking-widest">Data Mentah</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Alternatif</th>
                        @foreach($kriteria as $k)
                            <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center group relative cursor-help">
                                {{ $k->kode }}
                                <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block w-32 p-2 bg-slate-800 text-white text-[8px] rounded-lg normal-case tracking-normal shadow-xl z-20">
                                    {{ $k->nama }} ({{ $k->atribut == 'benefit' ? 'Benefit' : 'Cost' }})
                                </span>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($alternatif as $alt)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="p-6">
                            <p class="font-bold text-slate-700 text-sm">{{ $alt->nama }}</p>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ $alt->kode }}</p>
                        </td>
                        @foreach($kriteria as $k)
                            <td class="p-6 text-center font-medium text-slate-500 text-sm">{{ $matrix[$alt->id][$k->id] }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- 4. Matriks Normalisasi (R) -->
    <div class="glass-card rounded-[2.5rem] overflow-hidden shadow-premium border-t-4 border-indigo-500">
        <div class="p-8 flex justify-between items-center border-b border-slate-100">
            <div>
                <h3 class="font-bold text-slate-800 uppercase text-xs tracking-widest">2. Matriks Normalisasi (R)</h3>
                <p class="text-[10px] text-slate-400 mt-1">Transformasi nilai asli ke dalam skala yang seragam berdasarkan atribut kriteria.</p>
            </div>
            <div class="flex gap-2">
                <div class="flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 text-emerald-600 rounded-lg text-[8px] font-black uppercase tracking-widest border border-emerald-100">
                    <i data-lucide="trending-up" class="w-3 h-3"></i> Benefit: x / maks
                </div>
                <div class="flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 text-rose-600 rounded-lg text-[8px] font-black uppercase tracking-widest border border-rose-100">
                    <i data-lucide="trending-down" class="w-3 h-3"></i> Cost: min / x
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Alternatif</th>
                        @foreach($kriteria as $k)
                            <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">{{ $k->kode }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($alternatif as $alt)
                    <tr class="hover:bg-indigo-50/30 transition-colors">
                        <td class="p-6">
                            <p class="font-bold text-slate-700 text-sm">{{ $alt->nama }}</p>
                        </td>
                        @foreach($kriteria as $k)
                            <td class="p-6 text-center font-black text-indigo-600 text-sm">
                                {{ number_format($normalisasi[$alt->id][$k->id], 3) }}
                            </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- 5. Peringkat Akhir -->
    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-100 rounded-3xl mb-4">
                <i data-lucide="award" class="w-8 h-8 text-indigo-600"></i>
            </div>
            <h3 class="text-2xl font-bold text-slate-800 font-display tracking-tight">Peringkat Akhir Individu</h3>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Nilai Preferensi Akhir (V)</p>
        </div>

        <div class="space-y-4">
            @foreach($hasilAkhir as $index => $h)
            <div class="group relative p-6 rounded-[2rem] flex items-center justify-between transition-all duration-500 hover:shadow-2xl {{ $index == 0 ? 'ranking-1 shadow-indigo-500/20 scale-105 z-10' : 'bg-white border border-slate-200 hover:border-indigo-300' }}">
                <div class="flex items-center gap-6">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center font-black text-lg shadow-inner {{ $index == 0 ? 'bg-indigo-500 text-white' : 'bg-slate-100 text-slate-400' }}">
                        {{ $index + 1 }}
                    </div>
                    <div>
                        <h4 class="font-bold text-lg {{ $index == 0 ? 'text-white' : 'text-slate-800' }}">{{ $h['nama'] }}</h4>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-[9px] font-black uppercase tracking-widest {{ $index == 0 ? 'text-indigo-300' : 'text-slate-400' }}">{{ $h['kode'] }}</span>
                            @if($index == 0)
                            <span class="px-2 py-0.5 bg-indigo-400/30 text-white text-[8px] font-black uppercase tracking-widest rounded-md">Rekomendasi Utama</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-[9px] font-black uppercase tracking-widest mb-1 {{ $index == 0 ? 'text-indigo-200' : 'text-slate-400' }}">Skor Preferensi</p>
                    <span class="text-2xl font-black {{ $index == 0 ? 'text-white' : 'text-indigo-600' }}">{{ number_format($h['nilai'], 4) }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<style>
    @media print {
        aside, header, nav, .no-print, button, a[href*="saw"] { 
            display: none !important; 
        }

        main { 
            margin-left: 0 !important; 
            padding: 0 !important; 
            width: 100% !important;
        }

        body {
            background: white !important;
        }

        .glass-card {
            background: white !important;
            backdrop-filter: none !important;
            box-shadow: none !important;
            border: 1px solid #e2e8f0 !important;
        }

        .text-slate-800, .text-slate-700 { color: #1e293b !important; }
        .text-indigo-600 { color: #4f46e5 !important; }

        .page-break-inside-avoid {
            page-break-inside: avoid;
        }
        
        .page-break-before-always {
            page-break-before: always;
        }

        table { width: 100% !important; }
    }

    .ranking-1 {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    }
</style>
@endsection
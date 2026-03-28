@extends('layouts.app')

@section('title', 'Overview Dashboard')

@section('content')
<div class="space-y-8">
    
    <!-- GREETING SECTION -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-3xl font-bold text-slate-900 font-display">Welcome back, Admin! 👋</h3>
            <p class="text-slate-500 mt-1">Berikut adalah ringkasan sistem pendukung keputusan hari ini.</p>
        </div>
        <div class="px-6 py-3 bg-white rounded-2xl shadow-sm border border-slate-100 flex items-center gap-3">
            <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
            <span class="text-sm font-bold text-slate-700 uppercase tracking-widest" id="current-time"></span>
        </div>
    </div>

    <!-- STATS GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card Alternatif -->
        <div class="glass-card p-6 rounded-[2rem] relative overflow-hidden group hover:scale-[1.02] transition-all duration-300">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-500/10 rounded-full group-hover:scale-125 transition-transform"></div>
            <div class="flex items-start justify-between relative z-10">
                <div class="p-3 bg-indigo-500 rounded-2xl text-white shadow-lg shadow-indigo-200">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <span class="text-xs font-bold text-emerald-500 bg-emerald-50 px-2 py-1 rounded-lg">+{{ $countAlternatif }} Total</span>
            </div>
            <div class="mt-4 relative z-10">
                <p class="text-sm font-medium text-slate-500">Total Alternatif</p>
                <h3 class="text-3xl font-bold text-slate-900 mt-1 font-display">{{ $countAlternatif }}</h3>
            </div>
        </div>

        <!-- Card Kriteria -->
        <div class="glass-card p-6 rounded-[2rem] relative overflow-hidden group hover:scale-[1.02] transition-all duration-300">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-cyan-500/10 rounded-full group-hover:scale-125 transition-transform"></div>
            <div class="flex items-start justify-between relative z-10">
                <div class="p-3 bg-cyan-500 rounded-2xl text-white shadow-lg shadow-cyan-200">
                    <i data-lucide="list-checks" class="w-6 h-6"></i>
                </div>
                <span class="text-xs font-bold text-slate-400 bg-slate-50 px-2 py-1 rounded-lg">Parameter</span>
            </div>
            <div class="mt-4 relative z-10">
                <p class="text-sm font-medium text-slate-500">Kriteria Penilaian</p>
                <h3 class="text-3xl font-bold text-slate-900 mt-1 font-display">{{ $countKriteria }}</h3>
            </div>
        </div>

        <!-- Card Penilaian -->
        <div class="glass-card p-6 rounded-[2rem] relative overflow-hidden group hover:scale-[1.02] transition-all duration-300">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-500/10 rounded-full group-hover:scale-125 transition-transform"></div>
            <div class="flex items-start justify-between relative z-10">
                <div class="p-3 bg-purple-500 rounded-2xl text-white shadow-lg shadow-purple-200">
                    <i data-lucide="clipboard-check" class="w-6 h-6"></i>
                </div>
                <span class="text-xs font-bold text-purple-500 bg-purple-50 px-2 py-1 rounded-lg">Completed</span>
            </div>
            <div class="mt-4 relative z-10">
                <p class="text-sm font-medium text-slate-500">Data Terpilih</p>
                <h3 class="text-3xl font-bold text-slate-900 mt-1 font-display">{{ $countPenilaian }}</h3>
            </div>
        </div>

        <!-- Card Methods -->
        <div class="glass-card p-6 rounded-[2rem] relative overflow-hidden group hover:scale-[1.02] transition-all duration-300">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-500/10 rounded-full group-hover:scale-125 transition-transform"></div>
            <div class="flex items-start justify-between relative z-10">
                <div class="p-3 bg-amber-500 rounded-2xl text-white shadow-lg shadow-amber-200">
                    <i data-lucide="trending-up" class="w-6 h-6"></i>
                </div>
                <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-lg">SAW & Borda</span>
            </div>
            <div class="mt-4 relative z-10">
                <p class="text-sm font-medium text-slate-500">Metode Aktif</p>
                <h3 class="text-3xl font-bold text-slate-900 mt-1 font-display">2</h3>
            </div>
        </div>
    </div>

    <!-- MAIN DASHBOARD CONTENT -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- CHART SAW (Visualisasi) -->
        <div class="lg:col-span-2 glass-card p-8 rounded-[2.5rem]">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-xl font-bold text-slate-900 font-display">Analisis Skor SAW</h3>
                    <p class="text-sm text-slate-500">Visualisasi nilai preferensi 5 alternatif teratas</p>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-indigo-500"></div>
                    <span class="text-xs font-bold text-slate-600 uppercase">Preferensi</span>
                </div>
            </div>
            <div class="h-[300px] w-full">
                <canvas id="sawChart"></canvas>
            </div>
        </div>

        <!-- TOP RANKING BORDA -->
        <div class="glass-card p-8 rounded-[2.5rem] flex flex-col">
            <h3 class="text-xl font-bold text-slate-900 mb-6 font-display">Top Ranking (Borda)</h3>
            
            <div class="space-y-6 flex-1">
                @forelse($topBorda as $index => $borda)
                <div class="flex items-center justify-between p-4 rounded-2xl {{ $index == 0 ? 'bg-indigo-50 border border-indigo-100' : 'hover:bg-slate-50 transition-colors' }}">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold {{ $index == 0 ? 'bg-indigo-500 text-white shadow-lg shadow-indigo-200' : 'bg-slate-100 text-slate-500' }}">
                            {{ $index + 1 }}
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-800">{{ $borda->alternatif->nama }}</p>
                            <p class="text-xs text-slate-500 uppercase font-medium">{{ $borda->alternatif->kode }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-indigo-600">{{ $borda->skor_borda }}</p>
                        <p class="text-[10px] text-slate-400 font-bold uppercase">Points</p>
                    </div>
                </div>
                @empty
                <div class="flex flex-col items-center justify-center h-full text-center py-10">
                    <i data-lucide="award" class="w-12 h-12 text-slate-200 mb-4"></i>
                    <p class="text-sm text-slate-400">Belum ada hasil perhitungan.</p>
                </div>
                @endforelse
            </div>

            <a href="/borda" class="mt-8 w-full py-4 bg-slate-900 text-white rounded-2xl text-sm font-bold text-center hover:bg-brand-primary transition-all shadow-lg shadow-slate-200">
                Lihat Detail Peringkat
            </a>
        </div>

    </div>

</div>

<!-- HIDDEN DATA ELEMENT (Untuk memindahkan data dari PHP ke JS tanpa garis merah) -->
<div id="saw-chart-data" 
     style="display: none;" 
     data-labels='@json($sawData->pluck("alternatif.nama"))' 
     data-values='@json($sawData->pluck("nilai_preferensi"))'>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Real-time Clock
    function updateClock() {
        const now = new Date();
        const clockEl = document.getElementById('current-time');
        if (clockEl) {
            clockEl.innerText = now.toLocaleTimeString('en-US', { hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }
    }
    setInterval(updateClock, 1000);
    updateClock();

    // SAW Chart Visualization
    const chartDataEl = document.getElementById('saw-chart-data');
    if (chartDataEl) {
        // Ambil data dari atribut HTML (VS Code tidak akan protes karena ini JS murni)
        const labels = JSON.parse(chartDataEl.dataset.labels);
        const values = JSON.parse(chartDataEl.dataset.values);

        const ctx = document.getElementById('sawChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nilai Preferensi',
                    data: values,
                    backgroundColor: '#6366f1',
                    borderRadius: 12,
                    barThickness: 40,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { display: false },
                        ticks: { color: '#94a3b8', font: { size: 11, weight: 'bold' } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#64748b', font: { size: 11, weight: 'bold' } }
                    }
                }
            }
        });
    }
</script>
@endsection
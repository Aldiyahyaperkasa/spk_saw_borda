<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK SAW & BORDA</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            bg: '#F1F5F9',      // Slate 100 (Clean & Cool)
                            sidebar: '#0F172A', // Slate 900 (Deep Masculine)
                            primary: '#1E293B', // Slate 800
                            secondary: '#334155',// Slate 700
                            accent: '#6366F1',   // Indigo 500 (Modern Pop)
                            text: '#1E293B',    
                            surface: '#FFFFFF', 
                        }
                    },
                    boxShadow: {
                        'premium': '0 20px 50px -12px rgba(15, 23, 42, 0.1)',
                        'inner-soft': 'inset 0 2px 4px 0 rgba(0, 0, 0, 0.05)',
                    }
                }
            }
        }
    </script>

    <style>
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 10px; }

        .sidebar-item-active {
            background: rgba(99, 102, 241, 0.1);
            color: #818CF8;
            box-shadow: inset 4px 0 0 #6366F1;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .ranking-1 {
            background: linear-gradient(135deg, #1E293B 0%, #334155 100%);
            color: white;
        }
    </style>
</head>

<body class="bg-brand-bg font-sans text-brand-text antialiased">
<div class="flex min-h-screen p-4 gap-4">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-brand-sidebar rounded-[2rem] flex flex-col fixed h-[calc(100vh-2rem)] z-50 shadow-premium">
        <div class="p-8">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-14 h-14 bg-brand-accent rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
                    <i data-lucide="brain" class="text-white w-7 h-7"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-white leading-none font-display tracking-tight">Sistem <br> <span class="text-indigo-400">Pendukung Keputusan</span></h1>
                    <p class="text-[9px] text-slate-400 font-black uppercase tracking-[0.3em] mt-2">SAW + BORDA</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-4 py-2 space-y-6 overflow-y-auto">
            <!-- Dashboard (Bisa diakses semua role) -->
            <div>
                <p class="px-5 text-[9px] font-black text-slate-500 uppercase tracking-[0.3em] mb-4">Main Menu</p>
                <div class="space-y-1">
                    <a href="/" class="flex items-center gap-3 px-5 py-3 rounded-xl transition-all text-slate-400 hover:text-white {{ request()->is('/') ? 'sidebar-item-active' : '' }}">
                        <i data-lucide="layout-grid" class="w-4 h-4"></i>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Dashboard</span>
                    </a>
                </div>
            </div>

            <!-- Menu Khusus ADMIN -->
            @if(Auth::user()->role == 'admin')
            <div>
                <p class="px-5 text-[9px] font-black text-slate-500 uppercase tracking-[0.3em] mb-4">Master Data</p>
                <div class="space-y-1">
                    <a href="/alternatif" class="flex items-center gap-3 px-5 py-3 rounded-xl transition-all text-slate-400 hover:text-white {{ request()->is('alternatif*') ? 'sidebar-item-active' : '' }}">
                        <i data-lucide="layers" class="w-4 h-4"></i>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Alternatif</span>
                    </a>
                    <a href="/kriteria" class="flex items-center gap-3 px-5 py-3 rounded-xl transition-all text-slate-400 hover:text-white {{ request()->is('kriteria*') ? 'sidebar-item-active' : '' }}">
                        <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Kriteria</span>
                    </a>
                </div>
            </div>

            <div>
                <p class="px-5 text-[9px] font-black text-slate-500 uppercase tracking-[0.3em] mb-4">Analysis</p>
                <div class="space-y-1">
                    <a href="/saw" class="flex items-center gap-3 px-5 py-3 rounded-xl transition-all text-slate-400 hover:text-white {{ request()->is('saw*') ? 'sidebar-item-active' : '' }}">
                        <i data-lucide="cpu" class="w-4 h-4"></i>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Metode SAW</span>
                    </a>
                    <a href="/borda" class="flex items-center gap-3 px-5 py-3 rounded-xl transition-all text-slate-400 hover:text-white {{ request()->is('borda*') ? 'sidebar-item-active' : '' }}">
                        <i data-lucide="award" class="w-4 h-4"></i>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Hasil Borda</span>
                    </a>
                </div>
            </div>
            @endif

            <!-- Menu Khusus PENILAI -->
            @if(Auth::user()->role == 'penilai')
            <div>
                <p class="px-5 text-[9px] font-black text-slate-500 uppercase tracking-[0.3em] mb-4">Proses</p>
                <div class="space-y-1">
                    <a href="/penilaian" class="flex items-center gap-3 px-5 py-3 rounded-xl transition-all text-slate-400 hover:text-white {{ request()->is('penilaian*') ? 'sidebar-item-active' : '' }}">
                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Penilaian</span>
                    </a>
                </div>
            </div>
            @endif
        </nav>

        <!-- Tombol Logout -->
        <div class="p-6">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-3 bg-slate-800 hover:bg-rose-500/10 hover:text-rose-500 text-slate-400 rounded-xl text-[9px] font-black uppercase tracking-widest transition-all border border-slate-700">
                    Logout System
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 ml-64 flex flex-col gap-4">
        <header class="ms-4 h-20 glass-card rounded-[1.5rem] px-10 flex items-center justify-between shadow-premium">
            <h2 class="text-sm font-bold text-slate-800 font-display uppercase tracking-widest">@yield('title')</h2>
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Active User</p>
                    <p class="text-xs font-bold text-slate-800">{{ Auth::user()->name ?? 'Administrator' }}</p>
                </div>
                <div class="w-10 h-10 bg-slate-200 rounded-full border-2 border-white shadow-sm"></div>
            </div>
        </header>

        <div class="flex-1 ms-4 mt-4">
            @yield('content')
        </div>
    </main>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>
</body>
</html>
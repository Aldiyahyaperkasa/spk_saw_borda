<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK SAW & BORDA</title>

    <!-- Google Fonts: Outfit (Headings) & Inter (Body) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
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
                            bg: '#F8F9F4',      
                            sidebar: '#D6E2DA', 
                            primary: '#gi', 
                            secondary: '#A3B18A',
                            accent: '#EC4899',   
                            text: '#354F52',    
                            surface: '#F0F2E8', 
                        }
                    },
                    boxShadow: {
                        'organic': '0 10px 30px -10px rgba(107, 142, 35, 0.12)',
                        'inner-soft': 'inset 0 2px 4px 0 rgba(0, 0, 0, 0.02)',
                    }
                }
            }
        }
    </script>

    <style>
        /* Custom Scrollbar Organic */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #A3B18A; border-radius: 10px; }

        .sidebar-item-active {
            background: #F8F9F4;
            color: #6B8E23;
            box-shadow: inset 4px 0 0 #6B8E23;
        }
        
        .glass-effect {
            background: rgba(248, 249, 244, 0.7);
            backdrop-filter: blur(15px);
        }

        .hover-lift { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .hover-lift:hover { transform: translateY(-2px); box-shadow: 0 15px 30px -10px rgba(107, 142, 35, 0.2); }
    </style>
</head>

<body class="bg-brand-bg font-sans text-brand-text antialiased">

<div class="flex min-h-screen p-4 gap-4">

    <!-- SIDEBAR (Floating Organic Style) -->
    <aside class="w-64 bg-brand-sidebar rounded-[2.5rem] flex flex-col fixed h-[calc(100vh-2rem)] z-50 shadow-organic border border-white/40">
        <div class="p-8">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-14 h-14 bg-gradient-to-br from-brand-primary to-brand-secondary rounded-2xl flex items-center justify-center shadow-lg shadow-brand-primary/20">
                    <i data-lucide="brain" class="text-white w-7 h-7"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-brand-text leading-none font-display tracking-tight">Sistem <br> <span class="text-brand-primary">Pendukung Keputusan</span></h1>
                    <p class="text-[9px] text-brand-primary/60 font-black uppercase tracking-[0.3em] mt-1">SAW + BORDA</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-4 py-2 space-y-8 overflow-y-auto">
            <div>
                <div class="space-y-1">
                    <a href="/" class="flex items-center gap-3 px-5 py-3 rounded-2xl transition-all group {{ request()->is('/') ? 'sidebar-item-active' : 'text-brand-text/60 hover:bg-brand-bg/50' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Dashboard</span>
                    </a>
                </div>
            </div>

            <div>
                <p class="px-4 text-[9px] font-black text-brand-secondary uppercase tracking-[0.3em] mb-4">Master</p>
                <div class="space-y-1">
                    <a href="/alternatif" class="flex items-center gap-3 px-5 py-3 rounded-2xl transition-all group {{ request()->is('alternatif*') ? 'sidebar-item-active' : 'text-brand-text/60 hover:bg-brand-bg/50' }}">
                        <i data-lucide="users" class="w-4 h-4"></i>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Alternatif</span>
                    </a>
                    <a href="/kriteria" class="flex items-center gap-3 px-5 py-3 rounded-2xl transition-all group {{ request()->is('kriteria*') ? 'sidebar-item-active' : 'text-brand-text/60 hover:bg-brand-bg/50' }}">
                        <i data-lucide="list-checks" class="w-4 h-4"></i>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Kriteria</span>
                    </a>
                </div>
            </div>

            <div>
                <p class="px-4 text-[9px] font-black text-brand-secondary uppercase tracking-[0.3em] mb-4">Proses</p>
                <div class="space-y-1">
                    <a href="/penilaian" class="flex items-center gap-3 px-5 py-3 rounded-2xl transition-all group {{ request()->is('penilaian*') ? 'sidebar-item-active' : 'text-brand-text/60 hover:bg-brand-bg/50' }}">
                        <i data-lucide="clipboard-edit" class="w-4 h-4"></i>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Penilaian</span>
                    </a>
                    <a href="/saw" class="flex items-center gap-3 px-5 py-3 rounded-2xl transition-all group {{ request()->is('saw*') ? 'sidebar-item-active' : 'text-brand-text/60 hover:bg-brand-bg/50' }}">
                        <i data-lucide="zap" class="w-4 h-4"></i>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Metode SAW</span>
                    </a>
                    <a href="/borda" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all group {{ request()->is('borda*') ? 'sidebar-item-active' : 'text-brand-text/60 hover:bg-brand-bg/50' }}">
                        <i data-lucide="award" class="w-4 h-4"></i>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Hasil Borda</span>
                    </a>
                </div>
            </div>
        </nav>

        <div class="p-6">
            <div class="bg-brand-bg/60 rounded-3xl p-4 border border-white/40 shadow-inner-soft">
                <div class="flex items-center gap-3">
                </div>
                <button class="w-full py-2 bg-white/40 hover:bg-rose-50 hover:text-rose-500 rounded-xl text-[9px] font-black uppercase tracking-widest transition-all">
                    Sign Out
                </button>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 ml-64 min-h-screen flex flex-col gap-4">
        
        <header class="h-20 glass-effect rounded-[2rem] px-10 flex items-center justify-between border border-white/40 shadow-organic">
            <div class="flex items-center gap-4">

                <div>
                    <h2 class="text-base font-bold text-brand-text font-display tracking-tight">@yield('title')</h2>
                    {{-- <p class="text-[9px] text-brand-secondary font-bold uppercase tracking-widest">System Workspace</p> --}}
                </div>
            </div>

            <div class="flex items-center gap-4">
                {{-- <div class="hidden md:flex items-center gap-3 bg-white/50 px-5 py-2.5 rounded-2xl border border-white/40 focus-within:bg-white transition-all">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-brand-secondary"></i>
                    <input type="text" placeholder="Search..." class="bg-transparent border-none text-[10px] font-bold uppercase tracking-widest focus:outline-none w-32 placeholder:text-brand-secondary/40">
                </div>
                <div class="flex gap-2">
                    <button class="w-10 h-10 flex items-center justify-center bg-white/50 rounded-xl text-brand-secondary hover:text-brand-primary transition-all">
                        <i data-lucide="settings" class="w-4 h-4"></i>
                    </button>
                    <button class="w-10 h-10 flex items-center justify-center bg-brand-primary text-white rounded-xl shadow-lg shadow-brand-primary/20 hover:scale-105 transition-all">
                        <i data-lucide="bell" class="w-4 h-4"></i>
                    </button>
                </div> --}}
            </div>
        </header>

        <div class="flex-1">
            @yield('content')
        </div>

        <footer class="py-6 text-center">
            <p class="text-[9px] text-brand-secondary font-black uppercase tracking-[0.4em]">
                &copy; 2026 SPK SAW+BORDA &bull; DIIIY
            </p>
        </footer>

    </main>

</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>

</body>
</html>
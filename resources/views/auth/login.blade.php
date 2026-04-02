<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPK SAW+Borda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Outfit:wght@700&display=swap" rel="stylesheet">
</head>
<body class="bg-[#F1F5F9] font-['Inter'] flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-8">
        <div class="bg-white rounded-[2rem] shadow-2xl p-10 border border-white">
            <div class="text-center mb-10">
                <div class="w-16 h-16 bg-[#6366F1] rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-indigo-500/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="text-white w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h1 class="text-2xl font-bold text-slate-800 font-['Outfit']">Selamat Datang</h1>
                <p class="text-xs text-slate-400 uppercase tracking-widest mt-2 font-bold">Sistem Pendukung Keputusan</p>
            </div>

            <form action="/login" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Email Address</label>
                    <input type="email" name="email" class="w-full px-5 py-4 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-indigo-500 transition-all text-sm" placeholder="admin@spk.com" required>
                </div>
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Password</label>
                    <input type="password" name="password" class="w-full px-5 py-4 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-indigo-500 transition-all text-sm" placeholder="••••••••" required>
                </div>
                <button type="submit" class="w-full py-4 bg-slate-900 text-white rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-indigo-600 transition-all shadow-xl shadow-slate-900/20">
                    Sign In to System
                </button>
            </form>
        </div>
    </div>
</body>
</html>
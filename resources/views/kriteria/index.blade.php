@extends('layouts.app')

@section('title', 'Parameter Kriteria')

@section('content')

<!-- NOTIFIKASI MODERN -->
@if(session('success'))
<div class="mb-8 p-4 bg-white/50 backdrop-blur-xl border border-emerald-100 rounded-[1.5rem] flex items-center justify-between group animate-all duration-500">
    <div class="flex items-center gap-4">
        <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-emerald-200">
            <i data-lucide="sparkles" class="w-5 h-5"></i>
        </div>
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">System Notification</p>
            <p class="text-sm font-bold text-slate-700">{{ session('success') }}</p>
        </div>
    </div>
    <button class="p-2 hover:bg-slate-100 rounded-lg transition-colors">
        <i data-lucide="x" class="w-4 h-4 text-slate-400"></i>
    </button>
</div>
@endif

<!-- HEADER SECTION -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
    <div class="flex items-center gap-5">

        <div>
            <h3 class="text-2xl font-bold text-slate-900 font-display tracking-tight">Kriteria Penilaian</h3>
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em] mt-1">Konfigurasi Bobot & Atribut SAW</p>
        </div>
    </div>
    
    <a href="{{ route('kriteria.create') }}" class="group bg-brand-primary text-white px-8 py-4 rounded-2xl text-[11px] font-bold tracking-widest hover:shadow-2xl hover:shadow-brand-primary/40 transition-all flex items-center gap-3">
        <i data-lucide="plus" class="w-4 h-4 group-hover:rotate-90 transition-transform duration-300"></i>
        <span>TAMBAH KRITERIA</span>
    </a>
</div>

<!-- TABLE CONTAINER -->
<div class="glass-card rounded-[2.5rem] overflow-hidden shadow-2xl shadow-slate-200/40 border border-white/40">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-8 py-6 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">#</th>
                    <th class="px-8 py-6 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Kode</th>
                    <th class="px-8 py-6 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Nama Kriteria</th>
                    <th class="px-8 py-6 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Bobot Kepentingan</th>
                    <th class="px-8 py-6 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Atribut</th>
                    <th class="px-8 py-6 text-center text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($kriteria as $item)
                <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                    <td class="px-8 py-6">
                        <span class="text-[11px] font-bold text-slate-300">0{{ $loop->iteration }}</span>
                    </td>
                    <td class="px-8 py-6">
                        <div class="px-3 py-1.5 bg-brand-soft border border-slate-100 text-brand-primary rounded-xl text-[11px] font-black inline-block">
                            {{ $item->kode }}
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <p class="text-sm font-bold text-slate-700">{{ $item->nama }}</p>
                        <p class="text-[10px] text-slate-400 font-medium mt-0.5">Parameter ID: #{{ $item->id }}</p>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="flex-1 h-1.5 w-24 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-brand-primary rounded-full transition-all duration-1000" style="width: {{ ($item->bobot / 5) * 100 }}%;"></div>
                            </div>
                            <span class="text-[11px] font-black text-slate-700">{{ $item->bobot }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        @if($item->atribut == 'benefit')
                        <span class="flex items-center gap-2 text-[10px] font-black text-emerald-600 uppercase tracking-widest bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-100 w-fit">
                            <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></div>
                            Benefit
                        </span>
                        @else
                        <span class="flex items-center gap-2 text-[10px] font-black text-rose-600 uppercase tracking-widest bg-rose-50 px-3 py-1.5 rounded-xl border border-rose-100 w-fit">
                            <div class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></div>
                            Cost
                        </span>
                        @endif
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex justify-center items-center gap-3 opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-x-2 group-hover:translate-x-0">
                            <a href="{{ route('kriteria.edit', $item->id) }}" class="p-2.5 bg-white hover:bg-brand-primary hover:text-white rounded-xl text-slate-400 shadow-sm border border-slate-100 transition-all">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('kriteria.destroy', $item->id) }}" method="POST" class="inline delete-form">
                                @csrf @method('DELETE')
                                <button type="button" class="p-2.5 bg-white hover:bg-rose-500 hover:text-white rounded-xl text-slate-400 shadow-sm border border-slate-100 transition-all btn-delete">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-8 py-24 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-20 h-20 bg-slate-50 rounded-[2rem] flex items-center justify-center mb-6">
                                <i data-lucide="inbox" class="w-10 h-10 text-slate-200"></i>
                            </div>
                            <h4 class="text-sm font-bold text-slate-900">Data Kriteria Kosong</h4>
                            <p class="text-[11px] text-slate-400 font-bold uppercase tracking-widest mt-2">Silahkan tambahkan parameter penilaian baru</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- FOOTER TABEL -->
    <div class="p-8 bg-slate-50/30 border-t border-slate-100 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <i data-lucide="info" class="w-4 h-4 text-slate-300"></i>
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Total: {{ count($kriteria) }} Kriteria Terdaftar</p>
        </div>
        <div class="flex gap-2">
            <button class="px-5 py-2 bg-white border border-slate-200 rounded-xl text-[10px] font-bold text-slate-400 uppercase tracking-widest cursor-not-allowed">Prev</button>
            <button class="px-5 py-2 bg-white border border-slate-200 rounded-xl text-[10px] font-bold text-slate-600 uppercase tracking-widest hover:border-brand-primary hover:text-brand-primary transition-all">Next</button>
        </div>
    </div>
</div>

<!-- SWEETALERT2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.delete-form');
            Swal.fire({
                title: 'HAPUS PARAMETER?',
                text: "Data kriteria dan penilaian terkait akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0f172a', // Deep Navy
                cancelButtonColor: '#f43f5e',
                confirmButtonText: 'YA, HAPUS',
                cancelButtonText: 'BATAL',
                customClass: {
                    popup: 'rounded-[2.5rem] p-10',
                    title: 'font-display text-xl font-bold',
                    confirmButton: 'rounded-2xl px-8 py-4 text-[11px] font-bold tracking-widest',
                    cancelButton: 'rounded-2xl px-8 py-4 text-[11px] font-bold tracking-widest'
                }
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            })
        });
    });
</script>
@endsection
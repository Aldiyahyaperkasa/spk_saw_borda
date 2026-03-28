@extends('layouts.app')

@section('title', 'Manajemen Alternatif')

@section('content')

<!-- Notifikasi Success -->
@if(session('success'))
<div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-2xl flex items-center gap-3 animate-bounce">
    <i data-lucide="check-circle" class="w-5 h-5"></i>
    <span class="text-sm font-bold">{{ session('success') }}</span>
</div>
@endif

<div class="glass-card rounded-[2rem] overflow-hidden shadow-xl shadow-slate-200/50">

    <!-- HEADER TABEL -->
    <div class="p-8 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-xl font-bold text-slate-900 font-display">Daftar Alternatif</h3>
            <p class="text-sm text-slate-500">Kelola data kandidat yang akan dinilai dalam sistem</p>
        </div>
        
        <a href="{{ route('alternatif.create') }}" class="bg-brand-primary text-white px-6 py-3 rounded-2xl text-sm font-bold hover:shadow-lg hover:shadow-brand-primary/30 transition-all flex items-center gap-2 shrink-0">
            <i data-lucide="plus" class="w-5 h-5"></i>
            <span>Tambah Alternatif</span>
        </a>
    </div>

    <!-- TABEL AREA -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-slate-50/50">
                    <th class="px-8 py-5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest">ID</th>
                    <th class="px-8 py-5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest">Kode</th>
                    <th class="px-8 py-5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest">Nama Lengkap</th>
                    <th class="px-8 py-5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest">Status</th>
                    <th class="px-8 py-5 text-center text-[10px] font-bold text-slate-400 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($alternatif as $a)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-8 py-6 text-sm text-slate-400 font-medium">#{{ $loop->iteration }}</td>
                    <td class="px-8 py-6">
                        <span class="px-3 py-1.5 bg-indigo-50 text-indigo-600 rounded-xl text-xs font-bold border border-indigo-100">
                            {{ $a->kode }}
                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-sm font-bold text-slate-500 border border-slate-200">
                                {{ substr($a->nama, 0, 1) }}
                            </div>
                            <span class="text-sm font-semibold text-slate-700">{{ $a->nama }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="flex items-center gap-1.5 text-xs font-bold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full w-fit">
                            <div class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div>
                            Active
                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex justify-center items-center gap-2 opacity-0 group-hover:opacity-100 transition-all transform translate-x-2 group-hover:translate-x-0">
                            <a href="{{ route('alternatif.edit', $a->id) }}" class="p-2.5 bg-white hover:bg-brand-primary hover:text-white rounded-xl text-slate-400 shadow-sm border border-slate-100 transition-all">
                                <i data-lucide="edit-2" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('alternatif.destroy', $a->id) }}" method="POST" class="inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="p-2.5 bg-white hover:bg-red-500 hover:text-white rounded-xl text-slate-400 shadow-sm border border-slate-100 transition-all btn-delete">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-20 text-center">
                        <div class="flex flex-col items-center">
                            <i data-lucide="database" class="w-12 h-12 text-slate-200 mb-4"></i>
                            <p class="text-slate-400 font-medium">Belum ada data alternatif.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- SweetAlert2 untuk Delete -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.delete-form');
            Swal.fire({
                title: 'Hapus Alternatif?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6366f1',
                cancelButtonColor: '#f43f5e',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                borderRadius: '2rem'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        });
    });
</script>

@endsection
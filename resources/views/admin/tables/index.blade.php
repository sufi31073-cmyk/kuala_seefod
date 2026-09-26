@extends('layouts.admin')

@section('admin_content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Meja Restoran</h1>
            <p class="text-slate-400 text-xs mt-1">Daftar meja makan dan kapasitas pelanggan Kuala Seafood</p>
        </div>
        <a href="/admin/tables/create" class="bg-orange-600 hover:bg-orange-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-orange-600/10 transition uppercase tracking-wider">
            <i class="fa-solid fa-plus mr-1"></i> Tambah Meja
        </a>
    </div>

    <!-- Search & Filter box -->
    <div class="bg-white rounded-2xl p-4 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80">
        <form action="/admin/tables" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-grow">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor meja atau lokasi..." class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>

            <div class="sm:w-48">
                <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                    <option value="">Semua Status</option>
                    <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Tersedia (Kosong)</option>
                    <option value="occupied" {{ request('status') === 'occupied' ? 'selected' : '' }}>Terisi</option>
                </select>
            </div>

            <button type="submit" class="bg-navy-900 hover:bg-navy-950 text-white text-xs font-bold px-6 py-2 rounded-xl shadow transition uppercase tracking-wider">
                Cari
            </button>
            @if(request()->anyFilled(['search', 'status']))
                <a href="/admin/tables" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2 rounded-xl flex items-center justify-center transition uppercase tracking-wider">Clear</a>
            @endif
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-6">Nomor Meja</th>
                        <th class="py-3.5 px-6">Kapasitas</th>
                        <th class="py-3.5 px-6">Lokasi</th>
                        <th class="py-3.5 px-6">Status Meja</th>
                        <th class="py-3.5 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($tables as $table)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6 font-bold text-slate-900 flex items-center gap-2">
                                <i class="fa-solid fa-utensils text-slate-300"></i> {{ $table->table_number }}
                            </td>
                            <td class="py-4 px-6 text-slate-500 font-bold">{{ $table->capacity }} Tamu</td>
                            <td class="py-4 px-6 text-slate-500 font-medium">{{ $table->location ?? 'Area Utama' }}</td>
                            <td class="py-4 px-6">
                                <span class="text-[9px] font-bold px-2.5 py-0.5 rounded-full uppercase
                                    {{ $table->status === 'available' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $table->status === 'available' ? 'Kosong (Tersedia)' : 'Terisi' }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="/admin/tables/{{ $table->id }}/edit" class="bg-slate-50 hover:bg-blue-50 hover:text-blue-900 text-slate-500 p-2 rounded-lg transition" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    
                                    <form action="/admin/tables/{{ $table->id }}/delete" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus meja ini? Stiker QR Code terkait juga akan dihapus.');">
                                        @csrf
                                        <button type="submit" class="bg-slate-50 hover:bg-rose-50 hover:text-rose-600 text-slate-500 p-2 rounded-lg transition" title="Delete">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">Belum ada data meja restoran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="pt-2">
        {{ $tables->links() }}
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('admin_content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Kelola Pengguna & Staf</h1>
            <p class="text-slate-400 text-xs mt-1">Daftar pengguna terdaftar (Staf dan Pelanggan) Kuala Seafood</p>
        </div>
        <a href="/admin/users/create" class="bg-orange-600 hover:bg-orange-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-orange-600/10 transition uppercase tracking-wider">
            <i class="fa-solid fa-user-plus mr-1"></i> Tambah Pengguna
        </a>
    </div>

    <!-- Search & Filter box -->
    <div class="bg-white rounded-2xl p-4 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80">
        <form action="/admin/users" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-grow">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau telepon..." class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>

            <div class="sm:w-48">
                <select name="role" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                    <option value="">Semua Peran</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="kasir" {{ request('role') === 'kasir' ? 'selected' : '' }}>Kasir</option>
                    <option value="dapur" {{ request('role') === 'dapur' ? 'selected' : '' }}>Dapur</option>
                </select>
            </div>

            <button type="submit" class="bg-navy-900 hover:bg-navy-950 text-white text-xs font-bold px-6 py-2 rounded-xl shadow transition uppercase tracking-wider">
                Filter
            </button>
            @if(request()->anyFilled(['search', 'role']))
                <a href="/admin/users" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2 rounded-xl flex items-center justify-center transition uppercase tracking-wider">Clear</a>
            @endif
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-6">Nama Pengguna</th>
                        <th class="py-3.5 px-6">Email / Kontak</th>
                        <th class="py-3.5 px-6">Peran (Role)</th>
                        <th class="py-3.5 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($users as $usr)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6">
                                <span class="font-bold text-slate-900 block text-xs">{{ $usr->name }}</span>
                                <span class="text-[10px] text-slate-400 font-semibold mt-1">Terdaftar: {{ $usr->created_at->format('d/m/Y') }}</span>
                            </td>
                            <td class="py-4 px-6 text-slate-500">
                                <div class="font-medium text-slate-700">{{ $usr->email }}</div>
                                <div class="text-[10px] mt-1 text-slate-400 font-bold"><i class="fa-solid fa-phone mr-1"></i> {{ $usr->phone ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-[9px] font-bold px-2.5 py-0.5 rounded-full uppercase inline-block
                                    @if($usr->role === 'admin') bg-purple-50 text-purple-700
                                    @elseif($usr->role === 'kasir') bg-blue-50 text-blue-700
                                    @elseif($usr->role === 'dapur') bg-amber-50 text-amber-700
                                    @else bg-slate-100 text-slate-650 @endif">
                                    {{ $usr->role }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="/admin/users/{{ $usr->id }}/edit" class="bg-slate-50 hover:bg-blue-50 hover:text-blue-900 text-slate-500 p-2 rounded-lg transition" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    
                                    @if($usr->id !== auth()->id())
                                        <form action="/admin/users/{{ $usr->id }}/delete" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini? Semua data pesanan/reservasi terkait akan tetap disimpan namun relasi user akan dihapus.');">
                                            @csrf
                                            <button type="submit" class="bg-slate-50 hover:bg-rose-50 hover:text-rose-600 text-slate-500 p-2 rounded-lg transition" title="Delete">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400">Belum ada data pengguna terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="pt-2">
        {{ $users->links() }}
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('admin_content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Menu Hidangan Restoran</h1>
            <p class="text-slate-400 text-xs mt-1">Daftar semua masakan laut dan minuman Kuala Seafood</p>
        </div>
        <a href="/admin/menus/create" class="bg-orange-600 hover:bg-orange-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-orange-600/10 transition uppercase tracking-wider">
            <i class="fa-solid fa-plus mr-1"></i> Tambah Menu
        </a>
    </div>

    <!-- Search & Filter box -->
    <div class="bg-white rounded-2xl p-4 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80">
        <form action="/admin/menus" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-grow">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama menu..." class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>
            
            <div class="sm:w-48">
                <select name="category_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="bg-navy-900 hover:bg-navy-950 text-white text-xs font-bold px-6 py-2 rounded-xl shadow transition uppercase tracking-wider">
                Filter
            </button>
            @if(request()->anyFilled(['search', 'category_id']))
                <a href="/admin/menus" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2 rounded-xl flex items-center justify-center transition uppercase tracking-wider">Clear</a>
            @endif
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-6 w-20">Gambar</th>
                        <th class="py-3.5 px-6">Nama Menu</th>
                        <th class="py-3.5 px-6">Kategori</th>
                        <th class="py-3.5 px-6">Harga</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($menus as $menu)
                        @php
                            $smartImg = getSmartMenuImage($menu->name, $menu->image);
                            $fallbackImg = getSmartMenuImage($menu->name, null);
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition duration-150">
                            <td class="py-3 px-6">
                                <div class="w-10 h-10 bg-slate-50 rounded-lg overflow-hidden border border-slate-100 flex items-center justify-center text-slate-300">
                                    <img src="{{ $smartImg }}" onerror="this.onerror=null; this.src='{{ $fallbackImg }}';" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                                </div>
                            </td>
                            <td class="py-3 px-6 font-bold text-slate-900">
                                {{ $menu->name }}
                                @if($menu->description)
                                    <span class="text-[10px] text-slate-400 font-normal block mt-0.5 line-clamp-1 leading-relaxed">{{ $menu->description }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-slate-500 font-medium">{{ $menu->category->name }}</td>
                            <td class="py-3 px-6 text-blue-900 font-black text-xs md:text-sm">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                            <td class="py-3 px-6">
                                <span class="text-[9px] font-bold px-2.5 py-0.5 rounded-full uppercase
                                    {{ $menu->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $menu->status === 'active' ? 'Tersedia' : 'Habis' }}
                                </span>
                            </td>
                            <td class="py-3 px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="/admin/menus/{{ $menu->id }}/edit" class="bg-slate-50 hover:bg-blue-50 hover:text-blue-900 text-slate-500 p-2 rounded-lg transition" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    
                                    <form action="/admin/menus/{{ $menu->id }}/delete" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini? Tindakan ini tidak dapat dibatalkan.');">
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
                            <td colspan="6" class="py-8 text-center text-slate-400">Belum ada data menu hidangan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="pt-2">
        {{ $menus->links() }}
    </div>
</div>
@endsection

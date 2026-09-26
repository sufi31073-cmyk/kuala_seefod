@extends('layouts.admin')

@section('admin_content')
<div class="max-w-xl bg-white rounded-3xl p-6 md:p-8 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80">
    <div class="mb-6 flex justify-between items-center border-b border-slate-100 pb-3">
        <div>
            <h1 class="text-base font-extrabold text-slate-900 tracking-tight">Ubah Menu Hidangan</h1>
            <p class="text-slate-400 text-xs mt-1">Perbarui rincian menu masakan seafood Anda</p>
        </div>
        <a href="/admin/menus" class="text-xs text-blue-600 hover:text-blue-700 font-extrabold flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-800 p-4 rounded-r-xl shadow-sm mb-6 text-xs leading-relaxed">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/admin/menus/{{ $menu->id }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        
        <!-- Category -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Kategori Menu</label>
            <select name="category_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                <option value="">Pilih Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $menu->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Name -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Nama Menu Hidangan</label>
            <input type="text" name="name" value="{{ old('name', $menu->name) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
        </div>

        <!-- Price -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Harga Hidangan (Rp)</label>
            <input type="number" name="price" value="{{ old('price', $menu->price) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
        </div>

        <!-- Description -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Deskripsi Hidangan</label>
            <textarea name="description" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">{{ old('description', $menu->description) }}</textarea>
        </div>

        <!-- Current Image Preview -->
        <div class="space-y-2 bg-slate-50 p-4 rounded-xl border border-slate-100">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Gambar Saat Ini</label>
            <div class="w-24 h-24 rounded-lg overflow-hidden border border-slate-200 bg-white">
                @php
                    $imgSrc = getSmartMenuImage($menu->name, $menu->image);
                    $fallbackSrc = getSmartMenuImage($menu->name, null);
                @endphp
                <img src="{{ $imgSrc }}" onerror="this.onerror=null; this.src='{{ $fallbackSrc }}';" alt="{{ $menu->name }}" class="w-full h-full object-cover">
            </div>
        </div>

        <!-- Image Upload -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Unggah Gambar Baru (Biarkan kosong jika tidak diubah)</label>
            <input type="file" name="image" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            <span class="text-[9px] text-slate-400 block mt-1">Format: JPG, JPEG, PNG. Ukuran maksimal 2 MB.</span>
        </div>

        <!-- Status -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Status Ketersediaan</label>
            <select name="status" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                <option value="active" {{ old('status', $menu->status) === 'active' ? 'selected' : '' }}>Tersedia (Bisa Dipesan)</option>
                <option value="inactive" {{ old('status', $menu->status) === 'inactive' ? 'selected' : '' }}>Habis (Sembunyikan dari Pelanggan)</option>
            </select>
        </div>

        <!-- Submit -->
        <div class="pt-4 border-t border-slate-100">
            <button type="submit" class="w-full bg-navy-900 hover:bg-navy-950 text-white font-bold py-3.5 rounded-xl shadow-md transition duration-200 text-xs uppercase tracking-wider">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

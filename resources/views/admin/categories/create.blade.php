@extends('layouts.admin')

@section('admin_content')
<div class="max-w-xl bg-white rounded-3xl p-6 md:p-8 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80">
    <div class="mb-6 flex justify-between items-center border-b border-slate-100 pb-3">
        <div>
            <h1 class="text-base font-extrabold text-slate-900 tracking-tight">Tambah Kategori Baru</h1>
            <p class="text-slate-400 text-xs mt-1">Tambahkan pengelompokan menu makanan baru</p>
        </div>
        <a href="/admin/categories" class="text-xs text-blue-600 hover:text-blue-700 font-extrabold flex items-center gap-1">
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

    <form action="/admin/categories" method="POST" class="space-y-5">
        @csrf
        
        <!-- Name -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Makanan Utama, Minuman Dingin, Hidangan Penutup" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
        </div>

        <!-- Description -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Deskripsi (Opsional)</label>
            <textarea name="description" rows="3" placeholder="Keterangan singkat mengenai kategori menu..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">{{ old('description') }}</textarea>
        </div>

        <!-- Status -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Status Kategori</label>
            <select name="status" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Aktif (Tampilkan di Katalog Pelanggan)</option>
                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Nonaktif (Sembunyikan dari Pelanggan)</option>
            </select>
        </div>

        <!-- Submit -->
        <div class="pt-4 border-t border-slate-100">
            <button type="submit" class="w-full bg-navy-900 hover:bg-navy-950 text-white font-bold py-3.5 rounded-xl shadow-md transition duration-200 text-xs uppercase tracking-wider">
                Simpan Kategori
            </button>
        </div>
    </form>
</div>
@endsection

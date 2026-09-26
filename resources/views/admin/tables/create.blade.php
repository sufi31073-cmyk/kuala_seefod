@extends('layouts.admin')

@section('admin_content')
<div class="max-w-xl bg-white rounded-3xl p-6 md:p-8 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80">
    <div class="mb-6 flex justify-between items-center border-b border-slate-100 pb-3">
        <div>
            <h1 class="text-base font-extrabold text-slate-900 tracking-tight">Tambah Meja Restoran</h1>
            <p class="text-slate-400 text-xs mt-1">Tambahkan meja baru dan generate QR Code meja secara otomatis</p>
        </div>
        <a href="/admin/tables" class="text-xs text-blue-600 hover:text-blue-700 font-extrabold flex items-center gap-1">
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

    <form action="/admin/tables" method="POST" class="space-y-5">
        @csrf
        
        <!-- Table Number -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Nomor Meja</label>
            <input type="text" name="table_number" value="{{ old('table_number') }}" required placeholder="Contoh: Meja 01, Meja VIP A" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
        </div>

        <!-- Capacity -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Kapasitas Kursi (Orang)</label>
            <input type="number" name="capacity" value="{{ old('capacity') }}" required placeholder="Contoh: 4" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
        </div>

        <!-- Location -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Lokasi Meja (Opsional)</label>
            <input type="text" name="location" value="{{ old('location') }}" placeholder="Contoh: Area Outdoor, Lantai 1, Dekat Jendela" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
        </div>

        <!-- Status -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Status Meja</label>
            <select name="status" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                <option value="available" {{ old('status') === 'available' ? 'selected' : '' }}>Tersedia (Kosong)</option>
                <option value="occupied" {{ old('status') === 'occupied' ? 'selected' : '' }}>Terisi</option>
            </select>
        </div>

        <!-- Submit -->
        <div class="pt-4 border-t border-slate-100">
            <button type="submit" class="w-full bg-navy-900 hover:bg-navy-950 text-white font-bold py-3.5 rounded-xl shadow-md transition duration-200 text-xs uppercase tracking-wider">
                Simpan Meja Baru
            </button>
        </div>
    </form>
</div>
@endsection

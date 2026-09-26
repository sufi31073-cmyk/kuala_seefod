@extends('layouts.admin')

@section('admin_content')
<div class="max-w-xl bg-white rounded-3xl p-6 md:p-8 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80">
    <div class="mb-6 border-b border-slate-100 pb-3">
        <h1 class="text-base font-extrabold text-slate-900 tracking-tight">Pengaturan Restoran</h1>
        <p class="text-slate-400 text-xs mt-1">Konfigurasi nama, kontak, pajak restoran, dan biaya layanan</p>
    </div>

    <form action="/admin/settings/update" method="POST" class="space-y-5">
        @csrf
        
        <!-- Restaurant Name -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Nama Restoran</label>
            <input type="text" name="restaurant_name" value="{{ old('restaurant_name', $settings['restaurant_name']) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
        </div>

        <!-- Restaurant Email -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Email Restoran</label>
            <input type="email" name="restaurant_email" value="{{ old('restaurant_email', $settings['restaurant_email']) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
        </div>

        <!-- Restaurant Phone -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Nomor Telepon Restoran</label>
            <input type="text" name="restaurant_phone" value="{{ old('restaurant_phone', $settings['restaurant_phone']) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
        </div>

        <!-- Restaurant Address -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Alamat Restoran</label>
            <textarea name="restaurant_address" rows="3" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">{{ old('restaurant_address', $settings['restaurant_address']) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <!-- Tax Rate -->
            <div class="space-y-1.5">
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Pajak Restoran (%)</label>
                <input type="number" name="tax_rate" value="{{ old('tax_rate', $settings['tax_rate']) }}" step="0.1" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>

            <!-- Service Charge Rate -->
            <div class="space-y-1.5">
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Biaya Pelayanan (%)</label>
                <input type="number" name="service_charge_rate" value="{{ old('service_charge_rate', $settings['service_charge_rate']) }}" step="0.1" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>
        </div>

        <!-- Submit -->
        <div class="pt-4 border-t border-slate-100 mt-6">
            <button type="submit" class="w-full bg-navy-900 hover:bg-navy-950 text-white font-bold py-3.5 rounded-xl shadow-md transition duration-200 text-xs uppercase tracking-wider">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection

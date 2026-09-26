@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-3xl p-6 md:p-8 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80">
    <div class="text-center mb-6">
        <span class="w-12 h-12 bg-navy-50 text-navy-900 rounded-2xl flex items-center justify-center mx-auto text-xl shadow-sm">
            <i class="fa-solid fa-user-gear"></i>
        </span>
        <h1 class="text-xl font-extrabold text-slate-900 mt-3 font-serif-premium">Pengaturan Profil</h1>
        <p class="text-slate-400 text-xs mt-1">Perbarui nama, nomor telepon, atau kata sandi akun Anda</p>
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

    <form action="/customer/profile/update" method="POST" class="space-y-4">
        @csrf
        
        <!-- Name -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Nama Lengkap</label>
            <div class="relative">
                <i class="fa-solid fa-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-11 pr-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>
        </div>

        <!-- Email -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Alamat Email</label>
            <div class="relative">
                <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-11 pr-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>
        </div>

        <!-- Phone -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Nomor WhatsApp</label>
            <div class="relative">
                <i class="fa-solid fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-11 pr-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>
        </div>

        <!-- Password Divider -->
        <div class="pt-4 border-t border-slate-100">
            <h3 class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Ganti Kata Sandi (Kosongkan jika tidak diubah)</h3>
        </div>

        <!-- New Password -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Password Baru</label>
            <div class="relative">
                <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="password" name="password" placeholder="Minimal 6 karakter" class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-11 pr-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>
        </div>

        <!-- Confirm New Password -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Konfirmasi Password Baru</label>
            <div class="relative">
                <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="password" name="password_confirmation" placeholder="Ketik ulang password baru" class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-11 pr-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-4">
            <button type="submit" class="w-full bg-navy-900 hover:bg-navy-950 text-white font-bold py-3.5 rounded-xl shadow-md transition duration-200 text-xs uppercase tracking-wider">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

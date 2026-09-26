@extends('layouts.admin')

@section('admin_content')
<div class="max-w-xl bg-white rounded-3xl p-6 md:p-8 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80">
    <div class="mb-6 flex justify-between items-center border-b border-slate-100 pb-3">
        <div>
            <h1 class="text-base font-extrabold text-slate-900 tracking-tight">Ubah Data Pengguna</h1>
            <p class="text-slate-400 text-xs mt-1">Ubah nama, email, nomor HP, atau role pengguna</p>
        </div>
        <a href="/admin/users" class="text-xs text-blue-600 hover:text-blue-700 font-extrabold flex items-center gap-1">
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

    <form action="/admin/users/{{ $user->id }}" method="POST" class="space-y-5">
        @csrf
        
        <!-- Name -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
        </div>

        <!-- Email -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Alamat Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
        </div>

        <!-- Phone -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Nomor Telepon / WhatsApp</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
        </div>

        <!-- Role -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Hak Akses / Peran</label>
            <select name="role" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin (Pengelola Restoran)</option>
                <option value="kasir" {{ old('role', $user->role) === 'kasir' ? 'selected' : '' }}>Kasir (Pembayaran)</option>
                <option value="dapur" {{ old('role', $user->role) === 'dapur' ? 'selected' : '' }}>Dapur (Koki / Dapur)</option>
            </select>
        </div>

        <!-- Password Divider -->
        <div class="pt-4 border-t border-slate-100">
            <h3 class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Ganti Password (Biarkan kosong jika tidak diubah)</h3>
        </div>

        <!-- Password -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Password Baru</label>
            <input type="password" name="password" placeholder="Minimal 6 karakter" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
        </div>

        <!-- Password Confirmation -->
        <div class="space-y-1.5">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" placeholder="Ulangi password baru" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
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

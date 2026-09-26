@extends('layouts.admin')

@section('admin_content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">QR Code Meja Restoran</h1>
        <p class="text-slate-400 text-xs mt-1">Kelola dan unduh QR Code unik untuk akses menu langsung setiap meja</p>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-6">Meja</th>
                        <th class="py-3.5 px-6">Link QR Code</th>
                        <th class="py-3.5 px-6 text-center">Tampilan QR</th>
                        <th class="py-3.5 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($qrs as $qr)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6 font-bold text-slate-900">
                                {{ $qr->table->table_number }}
                                <span class="text-[10px] text-slate-400 font-normal block mt-0.5 leading-relaxed">Kapasitas: {{ $qr->table->capacity }} Orang</span>
                            </td>
                            <td class="py-4 px-6 font-mono text-[10px] text-slate-400 font-light">
                                {{ url('/menu/table/' . $qr->token) }}
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex justify-center">
                                    <!-- QR Display inline -->
                                    <div class="bg-white p-2 rounded-2xl border border-slate-100 shadow-sm inline-block">
                                        {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(80)->margin(1)->generate(url('/menu/table/' . $qr->token)) !!}
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center gap-3">
                                    <!-- Download SVG -->
                                    <a href="/admin/qr-codes/{{ $qr->id }}/download" class="bg-navy-900 hover:bg-navy-950 text-white text-[10px] font-bold px-3 py-2 rounded-xl shadow-md transition flex items-center gap-1 uppercase tracking-wider" title="Unduh File QR SVG">
                                        <i class="fa-solid fa-download text-[10px]"></i> Unduh SVG
                                    </a>

                                    <!-- Regenerate Token -->
                                    <form action="/admin/qr-codes/{{ $qr->id }}/regenerate" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin memperbarui token QR Code ini? QR Code lama tidak akan dapat diakses lagi oleh pelanggan.');">
                                        @csrf
                                        <button type="submit" class="bg-slate-50 hover:bg-amber-50 hover:text-amber-700 text-slate-500 text-[10px] font-bold px-3 py-2 rounded-xl border border-slate-100 transition uppercase tracking-wider" title="Ganti Token Keamanan">
                                            <i class="fa-solid fa-arrows-rotate mr-0.5"></i> Regenerate
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400">Belum ada data meja. Silakan buat meja makan terlebih dahulu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="pt-2">
        {{ $qrs->links() }}
    </div>
</div>
@endsection

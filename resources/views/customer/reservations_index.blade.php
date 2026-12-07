@extends('layouts.frontend')

@section('title', 'Riwayat Reservasi — Kuala Seafood')
@section('meta_description', 'Daftar riwayat permohonan reservasi meja makan Anda di Kuala Seafood.')

@push('styles')
<style>
  .res-history-container {
    max-width: 900px;
    margin: 0 auto;
  }

  .res-history-card {
    background: var(--color-surface);
    border: 1px solid var(--color-neutral-200);
    border-radius: var(--radius-2xl);
    padding: var(--space-6);
    box-shadow: var(--shadow-md);
    margin-bottom: var(--space-4);
  }
</style>
@endpush

@section('content')
  <section class="section" style="padding-top: var(--space-8); padding-bottom: var(--space-16);">
    <div class="res-history-container">

      <!-- Page Header -->
      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-4); margin-bottom: var(--space-6);">
        <div>
          <span style="font-size: 11px; font-weight: var(--fw-bold); color: var(--color-primary); text-transform: uppercase; letter-spacing: 0.1em; background: var(--color-primary-light); padding: 4px 12px; border-radius: var(--radius-full); display: inline-block; margin-bottom: 8px;">
            Area Pelanggan
          </span>
          <h1 class="section-title" style="font-size: var(--text-2xl); margin: 0;">Riwayat Reservasi Meja</h1>
          <p style="font-size: var(--text-xs); color: var(--color-neutral-500); margin-top: 4px;">
            Pantau status persetujuan dan riwayat pemesanan meja makan Anda
          </p>
        </div>

        <a href="/reservation" class="btn btn--primary" style="border-radius: var(--radius-xl); text-transform: uppercase; font-size: 11px; font-weight: var(--fw-bold); text-decoration: none;">
          + Reservasi Baru
        </a>
      </div>

      <!-- Search Reservation History -->
      <div class="res-history-card" style="padding: var(--space-4); margin-bottom: var(--space-6);">
        <form action="{{ auth()->check() ? '/customer/reservations' : '/reservations/history' }}" method="GET" style="display: flex; gap: var(--space-3); flex-wrap: wrap;">
          <input type="text" name="search" value="{{ $search ?? request('search') }}" placeholder="{{ auth()->check() ? 'Cari kode booking (contoh: RESV-...)' : 'Cari dengan kode booking atau nomor WhatsApp Anda...' }}" style="flex: 1; min-width: 220px; background: var(--color-bg-section); border: 1.5px solid var(--color-neutral-200); border-radius: var(--radius-lg); padding: 10px 14px; font-size: var(--text-xs); outline: none;" />
          <button type="submit" class="btn btn--primary" style="border-radius: var(--radius-lg); padding: 10px 18px; font-size: var(--text-xs); font-weight: var(--fw-bold); cursor: pointer;">
            Cari Riwayat
          </button>
          @if(!empty($search ?? request('search')))
            <a href="{{ auth()->check() ? '/customer/reservations' : '/reservations/history' }}" class="btn btn--outline" style="border-radius: var(--radius-lg); padding: 10px 14px; font-size: var(--text-xs); text-decoration: none;">
              Reset
            </a>
          @endif
        </form>
      </div>

      @if($reservations->isEmpty())
        <div class="res-history-card" style="text-align: center; padding: var(--space-12) var(--space-6);">
          <div style="width: 56px; height: 56px; border-radius: var(--radius-full); background: var(--color-bg-section); color: var(--color-neutral-400); display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-4) auto;">
            <svg viewBox="0 0 24 24" width="28" height="28" stroke="currentColor" fill="none" stroke-width="2"><path d="M3 2l2 18h14l2-18H3z"/><path d="M8 2v3"/><path d="M16 2v3"/></svg>
          </div>
          <h3 style="font-family: var(--font-heading); font-size: var(--text-base); font-weight: var(--fw-bold); color: var(--color-neutral-900); margin: 0;">
            Belum Ada Riwayat Reservasi
          </h3>
          <p style="font-size: var(--text-xs); color: var(--color-neutral-500); margin-top: 4px;">
            Anda belum melakukan pemesanan meja. Silakan pesan meja terlebih dahulu.
          </p>
          <div style="margin-top: var(--space-6);">
            <a href="/reservation" class="btn btn--primary" style="border-radius: var(--radius-xl); text-decoration: none; text-transform: uppercase; font-size: var(--text-xs);">
              Pesan Meja Sekarang →
            </a>
          </div>
        </div>
      @else
        <div style="display: flex; flex-direction: column; gap: var(--space-4);">
          @foreach($reservations as $resv)
            @php
              $tNum = $resv->table ? (Str::startsWith($resv->table->table_number, 'Meja') ? $resv->table->table_number : 'Meja ' . $resv->table->table_number) : 'Meja -';
            @endphp
            <div class="res-history-card">
              <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: var(--space-4); flex-wrap: wrap;">
                <div>
                  <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="font-family: var(--font-mono); font-size: var(--text-sm); font-weight: var(--fw-bold); color: var(--color-neutral-900);">
                      {{ $resv->reservation_code }}
                    </span>
                    <span style="font-size: 10px; font-weight: var(--fw-bold); background: var(--color-primary-light); color: var(--color-primary-dark); padding: 2px 8px; border-radius: var(--radius-full);">
                      {{ $tNum }}
                    </span>
                  </div>

                  <div style="font-size: var(--text-xs); color: var(--color-neutral-600); margin-top: 8px; display: flex; flex-direction: column; gap: 4px;">
                    <div>👤 Pemesan: <strong>{{ $resv->user->name ?? $resv->guest_name ?? 'Tamu' }}</strong> ({{ $resv->user->phone ?? $resv->guest_phone ?? '-' }})</div>
                    <div>📅 Jadwal: <strong>{{ date('d M Y', strtotime($resv->reservation_date)) }}</strong> jam <strong>{{ substr($resv->reservation_time, 0, 5) }} WIB</strong></div>
                    <div>👥 Jumlah Tamu: <strong>{{ $resv->guest_count }} Orang</strong></div>
                    <div style="font-size: 11px; color: var(--color-neutral-400);">🕒 Dibuat pada: {{ $resv->created_at ? $resv->created_at->format('d M Y H:i') : '-' }} WIB</div>
                    @if(!empty($resv->notes))
                      <div style="color: var(--color-primary); font-style: italic; margin-top: 2px;">
                        Catatan: {{ $resv->notes }}
                      </div>
                    @endif
                  </div>
                </div>

                <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 8px;">
                  @php
                    $statusBg = match($resv->status) {
                      'pending'   => '#fffbeb',
                      'confirmed' => '#f0fdf4',
                      'completed' => '#f0f9ff',
                      'rejected', 'cancelled' => '#fef2f2',
                      default => '#f5f5f5',
                    };
                    $statusColor = match($resv->status) {
                      'pending'   => '#b45309',
                      'confirmed' => '#15803d',
                      'completed' => '#0369a1',
                      'rejected', 'cancelled' => '#b91c1c',
                      default => '#525252',
                    };
                    $statusLabel = match($resv->status) {
                      'pending'   => 'Menunggu Konfirmasi',
                      'confirmed' => 'Disetujui Admin',
                      'completed' => 'Selesai',
                      'rejected'  => 'Ditolak',
                      'cancelled' => 'Dibatalkan',
                      default => $resv->status,
                    };
                  @endphp

                  <span style="font-size: 10px; font-weight: var(--fw-bold); background: {{ $statusBg }}; color: {{ $statusColor }}; padding: 4px 12px; border-radius: var(--radius-full); text-transform: uppercase;">
                    {{ $statusLabel }}
                  </span>

                  @if($resv->status === 'pending')
                    <form action="/reservations/{{ $resv->id }}/cancel" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?');">
                      @csrf
                      <button type="submit" style="background: none; border: 1px solid var(--color-neutral-200); color: var(--color-error); padding: 4px 10px; border-radius: var(--radius-md); font-size: 10px; font-weight: var(--fw-bold); cursor: pointer;" onmouseover="this.style.borderColor='var(--color-error)'" onmouseout="this.style.borderColor='var(--color-neutral-200)'">
                        Batalkan
                      </button>
                    </form>
                  @endif
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <div style="margin-top: var(--space-6);">
          {{ $reservations->links() }}
        </div>
      @endif

    </div>
  </section>
@endsection

@extends('layouts.frontend')

@section('title', 'Lacak Pesanan — Kuala Seafood')
@section('meta_description', 'Pantau status pemrosesan pesanan makanan Anda di dapur Kuala Seafood secara realtime.')

@push('styles')
<style>
  .track-container {
    max-width: 780px;
    margin: 0 auto;
  }

  .track-card {
    background: var(--color-surface);
    border: 1px solid var(--color-neutral-200);
    border-radius: var(--radius-2xl);
    overflow: hidden;
    box-shadow: var(--shadow-md);
  }

  .track-banner {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: var(--radius-xl);
    padding: var(--space-4) var(--space-5);
    display: flex;
    align-items: center;
    gap: var(--space-3);
    margin-bottom: var(--space-6);
  }

  .track-header-dark {
    background: var(--color-neutral-900);
    color: var(--color-white);
    padding: var(--space-5) var(--space-6);
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .track-step-circle {
    width: 36px;
    height: 36px;
    border-radius: var(--radius-full);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: var(--text-xs);
    font-weight: var(--fw-bold);
    transition: all var(--transition-fast);
  }

  .track-step-circle.done {
    background: var(--color-primary);
    color: white;
    box-shadow: 0 2px 8px rgba(232, 84, 26, 0.3);
  }

  .track-step-circle.active {
    background: var(--color-primary);
    color: white;
    outline: 3px solid var(--color-primary-glow);
    outline-offset: 2px;
  }

  .track-step-circle.waiting {
    background: var(--color-bg-section);
    border: 1.5px solid var(--color-neutral-200);
    color: var(--color-neutral-400);
  }

  .track-step-line {
    flex: 1;
    height: 3px;
    background: var(--color-neutral-200);
    margin: 0 var(--space-2);
    margin-bottom: 22px;
    border-radius: 2px;
  }

  .track-step-line.done {
    background: var(--color-primary);
  }
</style>
@endpush

@section('content')
  <section class="section" style="padding-top: var(--space-8); padding-bottom: var(--space-16);">
    <div class="track-container">

      <!-- Status Alert Banner -->
      @if($order->payment_status === 'paid')
        <div class="track-banner" style="background: #f0fdf4; border-color: #bbf7d0;">
          <div style="width: 36px; height: 36px; border-radius: var(--radius-full); background: #16a34a; color: white; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" fill="none" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          </div>
          @php
            $paidBannerTitle = match($order->order_status) {
              'pending'    => 'Pembayaran Berhasil — Menunggu Konfirmasi Dapur',
              'confirmed'  => 'Pembayaran Berhasil — Pesanan Dikonfirmasi Dapur',
              'processing' => 'Pembayaran Berhasil — Pesanan Sedang Dimasak!',
              'ready'      => 'Pesanan Siap Saji!',
              'completed'  => 'Pesanan Selesai!',
              default      => 'Pembayaran Berhasil!',
            };
            $paidBannerDesc = match($order->order_status) {
              'pending'    => 'Pembayaran Anda telah terkonfirmasi. Pesanan telah masuk ke antrian dan menunggu konfirmasi dari tim dapur.',
              'confirmed'  => 'Pesanan Anda telah diterima oleh tim dapur dan bersiap untuk segera diproses.',
              'processing' => 'Tim dapur kami sedang memasak dan menyiapkan hidangan Anda.',
              'ready'      => 'Hidangan Anda sudah siap dan akan segera diantar ke meja Anda.',
              'completed'  => 'Terima kasih telah bersantap di Kuala Seafood.',
              default      => 'Pembayaran Anda telah terkonfirmasi.',
            };
          @endphp
          <div>
            <h2 style="font-family: var(--font-heading); font-size: var(--text-xs); font-weight: var(--fw-bold); color: #166534; text-transform: uppercase; letter-spacing: 0.08em; margin: 0;">
              {{ $paidBannerTitle }}
            </h2>
            <p style="font-family: var(--font-body); font-size: var(--text-xs); color: #15803d; margin: 2px 0 0 0; line-height: var(--lh-relaxed);">
              {{ $paidBannerDesc }}
            </p>
          </div>
        </div>
      @else
        <div class="track-banner" style="background: #fffbe6; border-color: #ffe58f;">
          <div style="width: 36px; height: 36px; border-radius: var(--radius-full); background: #d97706; color: white; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 16px;">
            ⚠️
          </div>
          <div>
            <h2 style="font-family: var(--font-heading); font-size: var(--text-xs); font-weight: var(--fw-bold); color: #92400e; text-transform: uppercase; letter-spacing: 0.08em; margin: 0;">
              Wajib Bayar Dimuka Sebelum Dimasak!
            </h2>
            <p style="font-family: var(--font-body); font-size: var(--text-xs); color: #b45309; margin: 2px 0 0 0; line-height: var(--lh-relaxed);">
              Restoran Kuala Seafood menerapkan kebijakan <strong>Bayar Dimuka</strong>. Selesaikan pembayaran via Midtrans di bawah ini agar pesanan otomatis diproses oleh Dapur.
            </p>
          </div>
        </div>
      @endif


      <!-- Main Order Card -->
      <div class="track-card">

        <!-- Dark Header -->
        <div class="track-header-dark">
          <div>
            <span style="font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-400); text-transform: uppercase; letter-spacing: 0.1em; display: block;">Nomor Pesanan</span>
            <span style="font-family: var(--font-mono); font-size: var(--text-base); font-weight: var(--fw-bold); color: var(--color-white); letter-spacing: 0.05em; display: block; margin-top: 2px;">
              {{ $order->order_number }}
            </span>
          </div>

          <div style="text-align: right;">
            <span style="font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-400); text-transform: uppercase; letter-spacing: 0.1em; display: block;">Meja</span>
            <span style="font-family: var(--font-heading); font-size: var(--text-base); font-weight: var(--fw-bold); color: var(--color-star); display: block; margin-top: 2px;">
              Meja {{ $order->table->table_number ?? '-' }}
            </span>
          </div>
        </div>

        <!-- Status Tracker Progress Bar -->
        <div style="padding: var(--space-6); border-bottom: 1px solid var(--color-neutral-100);">
          <span style="font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-400); text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: var(--space-4);">
            Status Pemrosesan
          </span>

          @php
            $steps = [
              ['key' => 'pending',    'label' => 'Diterima'],
              ['key' => 'confirmed',  'label' => 'Dikonfirmasi'],
              ['key' => 'processing', 'label' => 'Dimasak'],
              ['key' => 'ready',      'label' => 'Siap Saji'],
              ['key' => 'completed',  'label' => 'Selesai'],
            ];
            $statusOrder = ['pending' => 0, 'confirmed' => 1, 'processing' => 2, 'ready' => 3, 'completed' => 4, 'cancelled' => -1];
            $currentIdx  = $statusOrder[$order->order_status] ?? 0;
          @endphp

          @if($order->order_status === 'cancelled')
            <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: var(--radius-lg); padding: var(--space-4); text-align: center; color: var(--color-error); font-weight: var(--fw-bold); font-size: var(--text-xs);">
              ✕ Pesanan ini telah dibatalkan
            </div>
          @else
            <div style="display: flex; align-items: center; justify-content: space-between;">
              @foreach($steps as $i => $step)
                @php
                  $done = $i <= $currentIdx;
                  $active = $i === $currentIdx;
                @endphp
                <div style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                  <div class="track-step-circle {{ $active ? 'active' : ($done ? 'done' : 'waiting') }}">
                    @if($done && !$active)
                      ✓
                    @else
                      {{ $i + 1 }}
                    @endif
                  </div>
                  <span style="font-size: 10px; font-weight: var(--fw-semibold); margin-top: 6px; color: {{ $done ? 'var(--color-neutral-900)' : 'var(--color-neutral-400)' }};">
                    {{ $step['label'] }}
                  </span>
                </div>

                @if(!$loop->last)
                  <div class="track-step-line {{ $i < $currentIdx ? 'done' : '' }}"></div>
                @endif
              @endforeach
            </div>
          @endif
        </div>

        <!-- Customer Info Row -->
        <div style="padding: var(--space-4) var(--space-6); background: var(--color-bg-section); border-bottom: 1px solid var(--color-neutral-100); display: flex; justify-content: space-between; align-items: center;">
          <div>
            <span style="font-size: 9px; font-weight: var(--fw-bold); color: var(--color-neutral-400); text-transform: uppercase; letter-spacing: 0.08em; display: block;">Pemesan</span>
            <span style="font-family: var(--font-heading); font-size: var(--text-xs); font-weight: var(--fw-semibold); color: var(--color-neutral-900); display: block; margin-top: 2px;">
              {{ $order->guest_name ?? ($order->user->name ?? 'Tamu') }}
            </span>
          </div>

          <div style="text-align: right;">
            <span style="font-size: 9px; font-weight: var(--fw-bold); color: var(--color-neutral-400); text-transform: uppercase; letter-spacing: 0.08em; display: block;">WhatsApp</span>
            <span style="font-family: var(--font-heading); font-size: var(--text-xs); font-weight: var(--fw-semibold); color: var(--color-neutral-900); display: block; margin-top: 2px;">
              {{ $order->guest_phone ?? ($order->user->phone ?? '-') }}
            </span>
          </div>
        </div>

        <!-- Order Items List -->
        <div style="padding: var(--space-5) var(--space-6);">
          <span style="font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-400); text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: var(--space-3);">
            Item Pesanan
          </span>

          <div style="display: flex; flex-direction: column; gap: var(--space-2);">
            @foreach($order->orderItems as $item)
              <div style="display: flex; justify-content: space-between; align-items: center; font-size: var(--text-xs); padding: 6px 0;">
                <div style="display: flex; align-items: center; gap: 8px;">
                  <span style="padding: 2px 8px; border-radius: var(--radius-sm); background: var(--color-bg-section); border: 1px solid var(--color-neutral-200); font-weight: var(--fw-bold); color: var(--color-neutral-700); font-size: 10px;">
                    {{ $item->quantity }}x
                  </span>
                  <span style="font-weight: var(--fw-medium); color: var(--color-neutral-900);">
                    {{ $item->menu->name ?? 'Menu' }}
                  </span>
                </div>

                <span style="font-family: var(--font-heading); font-weight: var(--fw-bold); color: var(--color-neutral-900);">
                  Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                </span>
              </div>
            @endforeach
          </div>
        </div>

        <!-- Financial Summary & Payment Status -->
        <div style="padding: var(--space-5) var(--space-6); border-top: 1px solid var(--color-neutral-100); background: var(--color-surface);">
          <div style="display: flex; flex-direction: column; gap: 6px; font-size: var(--text-xs); color: var(--color-neutral-600);">
            <div style="display: flex; justify-content: space-between;">
              <span>Subtotal:</span>
              <strong style="color: var(--color-neutral-900);">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</strong>
            </div>
            <div style="display: flex; justify-content: space-between;">
              <span>Pajak (10%):</span>
              <strong style="color: var(--color-neutral-900);">Rp {{ number_format($order->tax, 0, ',', '.') }}</strong>
            </div>
            <div style="display: flex; justify-content: space-between;">
              <span>Biaya Layanan (5%):</span>
              <strong style="color: var(--color-neutral-900);">Rp {{ number_format($order->service_charge, 0, ',', '.') }}</strong>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--color-neutral-200); padding-top: 10px; margin-top: 4px; font-size: var(--text-sm);">
              <span style="font-family: var(--font-heading); font-weight: var(--fw-bold); color: var(--color-neutral-900);">Total Tagihan:</span>
              <strong style="font-family: var(--font-heading); font-size: var(--text-base); font-weight: var(--fw-bold); color: var(--color-primary);">
                Rp {{ number_format($order->total, 0, ',', '.') }}
              </strong>
            </div>
          </div>

          <div style="margin-top: var(--space-4);">
            <span style="font-size: 10px; font-weight: var(--fw-bold); padding: 4px 12px; border-radius: var(--radius-full); display: inline-block; {{ $order->payment_status === 'paid' ? 'background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0;' : 'background: #fffbeb; color: #d97706; border: 1px solid #fef3c7;' }}">
              {{ $order->payment_status === 'paid' ? '✓ Pembayaran Lunas (Midtrans)' : '⏱️ Belum Dibayar' }}
            </span>

            @if($order->payment_status !== 'paid' && $order->snap_token)
              <button id="pay-button" style="width: 100%; margin-top: 14px; padding: 14px 20px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: white; font-weight: 700; border-radius: 12px; font-size: 14px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3);">
                <span>💳</span>
                <span>Bayar Sekarang via Midtrans Sandbox</span>
              </button>
            @endif
          </div>

        </div>

      </div>

      <!-- Action Buttons -->
      <div style="display: flex; gap: var(--space-4); margin-top: var(--space-6); flex-wrap: wrap;">
        <a href="/menu" class="btn btn--outline" style="flex: 1; text-align: center; text-decoration: none; border-radius: var(--radius-xl); padding: 12px; font-size: var(--text-xs); font-weight: var(--fw-bold); text-transform: uppercase;">
          Tambah Pesanan Lagi
        </a>
        <button onclick="window.location.reload()" class="btn btn--primary" style="flex: 1; text-align: center; border-radius: var(--radius-xl); padding: 12px; font-size: var(--text-xs); font-weight: var(--fw-bold); text-transform: uppercase; border: none; cursor: pointer;">
          Perbarui Status
        </button>
      </div>

      <!-- Auto Refresh Note -->
      <p style="text-align: center; font-size: 11px; color: var(--color-neutral-400); margin-top: var(--space-5);">
        Halaman ini otomatis diperbarui setiap 30 detik
      </p>

    </div>
  </section>

  {{-- Auto-refresh every 30 seconds if not paid --}}
  @if($order->payment_status !== 'paid')
    <script>
      setTimeout(function() { window.location.reload(); }, 30000);
    </script>
  @endif

  @if($order->payment_status !== 'paid' && $order->snap_token)
    <script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script type="text/javascript">
      function triggerPay() {
        snap.pay('{{ $order->snap_token }}', {
          onSuccess: function(result) {
            window.location.href = '{{ url('/orders/track') }}';
          },
          onPending: function(result) {
            window.location.href = '{{ url('/orders/track') }}';
          },
          onError: function(result) {
            alert("Pembayaran Gagal!");
            window.location.reload();
          },
          onClose: function() {
            console.log('User menutup pop-up pembayaran sebelum selesai');
          }
        });
      }

      const payButton = document.getElementById('pay-button');
      if (payButton) {
        payButton.onclick = triggerPay;
      }
    </script>

  @endif
@endsection


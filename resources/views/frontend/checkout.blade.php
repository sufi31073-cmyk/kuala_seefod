@extends('layouts.frontend')

@section('title', 'Konfirmasi Pesanan — Kuala Seafood')
@section('meta_description', 'Konfirmasi detail pesanan makanan Anda sebelum dikirim langsung ke dapur Kuala Seafood.')

@push('styles')
<style>
  .checkout-container {
    max-width: 1140px;
    margin: 0 auto;
  }

  .checkout-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: var(--space-8);
    align-items: start;
  }

  @media (min-width: 1024px) {
    .checkout-grid {
      grid-template-columns: 1fr 380px;
    }
  }

  .checkout-card {
    background: var(--color-surface);
    border: 1px solid var(--color-neutral-200);
    border-radius: var(--radius-2xl);
    padding: var(--space-6);
    box-shadow: var(--shadow-md);
    transition: all var(--transition-normal);
  }

  .checkout-card:hover {
    box-shadow: var(--shadow-lg);
  }

  .checkout-table-badge {
    background: linear-gradient(135deg, var(--color-neutral-900) 0%, var(--color-neutral-800) 100%);
    color: var(--color-white);
    border-radius: var(--radius-2xl);
    padding: var(--space-5) var(--space-6);
    display: flex;
    align-items: center;
    gap: var(--space-4);
    border: 1px solid rgba(245, 166, 35, 0.3);
    box-shadow: var(--shadow-md);
  }

  .checkout-input-group {
    display: grid;
    grid-template-columns: 1fr;
    gap: var(--space-4);
  }

  @media (min-width: 640px) {
    .checkout-input-group {
      grid-template-columns: 1fr 1fr;
    }
  }

  .checkout-field-label {
    display: block;
    font-family: var(--font-body);
    font-size: 11px;
    font-weight: var(--fw-bold);
    color: var(--color-neutral-600);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 6px;
  }

  .checkout-field-input {
    width: 100%;
    background: var(--color-bg-section);
    border: 1.5px solid var(--color-neutral-200);
    border-radius: var(--radius-lg);
    padding: 12px 16px;
    font-family: var(--font-body);
    font-size: var(--text-sm);
    color: var(--color-neutral-900);
    outline: none;
    transition: border-color var(--transition-fast), box-shadow var(--transition-fast);
  }

  .checkout-field-input:focus {
    border-color: var(--color-primary);
    box-shadow: 0 0 0 4px var(--color-primary-glow);
    background: var(--color-white);
  }

  .checkout-item-row {
    display: flex;
    align-items: center;
    gap: var(--space-4);
    padding: var(--space-4) 0;
    border-bottom: 1px solid var(--color-neutral-100);
  }

  .checkout-item-row:last-child {
    border-bottom: none;
  }

  .checkout-item-thumb {
    width: 64px;
    height: 64px;
    border-radius: var(--radius-lg);
    object-fit: cover;
    flex-shrink: 0;
    box-shadow: var(--shadow-sm);
  }

  .checkout-summary-card {
    background: var(--color-surface);
    border: 1px solid var(--color-neutral-200);
    border-radius: var(--radius-2xl);
    padding: var(--space-6);
    box-shadow: var(--shadow-lg);
    position: sticky;
    top: 6rem;
  }
</style>
@endpush

@section('content')
  <section class="section" style="padding-top: var(--space-8); padding-bottom: var(--space-16);">
    <div class="checkout-container">

      <!-- Back Navigation -->
      <div style="margin-bottom: var(--space-5);">
        <a href="/cart" style="font-family: var(--font-body); font-size: var(--text-xs); font-weight: var(--fw-bold); color: var(--color-neutral-500); text-decoration: none; text-transform: uppercase; letter-spacing: 0.08em; display: inline-flex; align-items: center; gap: 8px; transition: color var(--transition-fast);" onmouseover="this.style.color='var(--color-primary)'" onmouseout="this.style.color='var(--color-neutral-500)'">
          <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
          Kembali ke Keranjang
        </a>
      </div>

      <!-- Page Header -->
      <div class="section-header" style="margin-bottom: var(--space-8); text-align: center;">
        <span style="font-size: 11px; font-weight: var(--fw-bold); color: var(--color-primary); text-transform: uppercase; letter-spacing: 0.1em; background: var(--color-primary-light); padding: 4px 12px; border-radius: var(--radius-full); display: inline-block; margin-bottom: 8px;">
          Langkah Akhir Pemesanan
        </span>
        <h1 class="section-title" style="font-size: var(--text-3xl);">Konfirmasi Pesanan</h1>
        <p style="font-size: var(--text-sm); color: var(--color-neutral-500); margin-top: 4px;">
          Periksa kembali rincian sajian dan meja Anda sebelum pesanan dikirim langsung ke dapur
        </p>
      </div>

      <div class="checkout-grid">

        <!-- Left Main Content Column -->
        <div style="display: flex; flex-direction: column; gap: var(--space-6);">

          <!-- Active Table Card -->
          <div class="checkout-table-badge">
            <div style="width: 44px; height: 44px; border-radius: var(--radius-xl); background: rgba(245, 166, 35, 0.15); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
              <svg viewBox="0 0 24 24" width="22" height="22" stroke="var(--color-star)" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2l2 18h14l2-18H3z"/><path d="M8 2v3"/><path d="M16 2v3"/></svg>
            </div>
            <div>
              <p style="font-size: 10px; font-weight: var(--fw-bold); color: var(--color-star); text-transform: uppercase; letter-spacing: 0.12em; margin: 0;">Meja Makan Terhubung</p>
              <p style="font-family: var(--font-heading); font-size: var(--text-lg); font-weight: var(--fw-bold); margin: 2px 0 0 0;">
                Meja {{ $table->table_number }}
                <span style="font-family: var(--font-body); font-weight: var(--fw-regular); font-size: var(--text-xs); color: var(--color-neutral-400); margin-left: 6px;">({{ $table->location ?? 'Area Utama' }})</span>
              </p>
            </div>
          </div>

          <!-- Dishes Detail Card -->
          <div class="checkout-card">
            <h2 style="font-family: var(--font-heading); font-size: var(--text-xs); font-weight: var(--fw-bold); color: var(--color-neutral-900); text-transform: uppercase; letter-spacing: 0.1em; border-bottom: 1px solid var(--color-neutral-100); padding-bottom: var(--space-3); margin-top: 0; margin-bottom: var(--space-2); display: flex; items-center; justify-content: space-between;">
              <span>Rincian Hidangan</span>
              <span style="font-size: 11px; font-weight: var(--fw-semibold); color: var(--color-neutral-500); text-transform: none;">{{ count($cart) }} Menu</span>
            </h2>

            <div>
              @foreach($cart as $item)
                @php
                  $imgPath = getSmartMenuImage($item['name'], $item['image'] ?? null);
                  $imgFallback = getSmartMenuImage($item['name'], null);
                @endphp
                <div class="checkout-item-row">
                  <img src="{{ $imgPath }}" onerror="this.onerror=null; this.src='{{ $imgFallback }}';" alt="{{ $item['name'] }}" class="checkout-item-thumb" />

                  <div style="flex: 1; min-width: 0;">
                    <h3 style="font-family: var(--font-heading); font-size: var(--text-sm); font-weight: var(--fw-semibold); color: var(--color-neutral-900); margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                      {{ $item['name'] }}
                    </h3>
                    <p style="font-size: var(--text-xs); color: var(--color-neutral-500); margin: 4px 0 0 0;">
                      {{ $item['quantity'] }} porsi &times; Rp {{ number_format($item['price'], 0, ',', '.') }}
                    </p>
                    @if(!empty($item['notes']))
                      <p style="font-size: 11px; color: var(--color-primary); margin: 4px 0 0 0; font-weight: var(--fw-medium);">
                        Catatan: {{ $item['notes'] }}
                      </p>
                    @endif
                  </div>

                  <span style="font-family: var(--font-heading); font-size: var(--text-sm); font-weight: var(--fw-bold); color: var(--color-neutral-900); flex-shrink: 0;">
                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                  </span>
                </div>
              @endforeach
            </div>
          </div>

          <!-- Customer Info Card -->
          @if(!auth()->check() || auth()->user()->role !== 'customer')
            <div class="checkout-card">
              <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--color-neutral-100); padding-bottom: var(--space-3); margin-bottom: var(--space-5);">
                <h2 style="font-family: var(--font-heading); font-size: var(--text-xs); font-weight: var(--fw-bold); color: var(--color-neutral-900); text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">
                  Informasi Pemesan
                </h2>
                <span style="font-size: 10px; font-weight: var(--fw-bold); background: var(--color-primary-light); color: var(--color-primary-dark); padding: 4px 12px; border-radius: var(--radius-full); text-transform: uppercase; letter-spacing: 0.05em;">Tamu / Guest</span>
              </div>

              <div class="checkout-input-group">
                <div>
                  <label class="checkout-field-label">
                    Nama Lengkap <span style="color: var(--color-error);">*</span>
                  </label>
                  <input type="text" name="guest_name" form="checkoutForm" required placeholder="Contoh: Budi Santoso" value="{{ old('guest_name') }}" class="checkout-field-input" />
                  @error('guest_name')
                    <p style="font-size: 10px; color: var(--color-error); margin-top: 4px;">{{ $message }}</p>
                  @enderror
                </div>

                <div>
                  <label class="checkout-field-label">
                    Nomor WhatsApp <span style="color: var(--color-error);">*</span>
                  </label>
                  <input type="tel" name="guest_phone" form="checkoutForm" required placeholder="Contoh: 08123456789" value="{{ old('guest_phone') }}" class="checkout-field-input" />
                  @error('guest_phone')
                    <p style="font-size: 10px; color: var(--color-error); margin-top: 4px;">{{ $message }}</p>
                  @enderror
                </div>
              </div>

              <p style="font-size: 11px; color: var(--color-neutral-500); margin-top: var(--space-4); margin-bottom: 0; line-height: var(--lh-relaxed);">
                Nama dan nomor telepon digunakan agar staf dapur & pelayan kami dapat mengonfirmasi pesanan ke meja Anda.
              </p>
            </div>
          @else
            <div class="checkout-card">
              <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--color-neutral-100); padding-bottom: var(--space-3); margin-bottom: var(--space-4);">
                <h2 style="font-family: var(--font-heading); font-size: var(--text-xs); font-weight: var(--fw-bold); color: var(--color-neutral-900); text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">
                  Informasi Pemesan
                </h2>
                <span style="font-size: 10px; font-weight: var(--fw-bold); background: #f0fdf4; color: #16a34a; padding: 4px 12px; border-radius: var(--radius-full); text-transform: uppercase; letter-spacing: 0.05em;">Pelanggan Terdaftar</span>
              </div>

              <div class="checkout-input-group">
                <div>
                  <span class="checkout-field-label">Nama</span>
                  <p style="font-family: var(--font-heading); font-size: var(--text-sm); font-weight: var(--fw-semibold); color: var(--color-neutral-900); margin-top: 2px;">{{ auth()->user()->name }}</p>
                </div>
                <div>
                  <span class="checkout-field-label">WhatsApp</span>
                  <p style="font-family: var(--font-heading); font-size: var(--text-sm); font-weight: var(--fw-semibold); color: var(--color-neutral-900); margin-top: 2px;">{{ auth()->user()->phone }}</p>
                </div>
              </div>
            </div>
          @endif

        </div>

        <!-- Right Column: Billing Summary & Actions -->
        <div class="checkout-summary-card">
          <h2 style="font-family: var(--font-heading); font-size: var(--text-xs); font-weight: var(--fw-bold); color: var(--color-neutral-900); text-transform: uppercase; letter-spacing: 0.1em; border-bottom: 1px solid var(--color-neutral-100); padding-bottom: var(--space-3); margin-top: 0; margin-bottom: var(--space-5);">
            Total Pembayaran
          </h2>

          <div style="display: flex; flex-direction: column; gap: var(--space-3); font-size: var(--text-xs); color: var(--color-neutral-600);">
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <span>Subtotal Makanan:</span>
              <strong style="color: var(--color-neutral-900); font-weight: var(--fw-semibold);">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <span>Pajak (10%):</span>
              <strong style="color: var(--color-neutral-900); font-weight: var(--fw-semibold);">Rp {{ number_format($tax, 0, ',', '.') }}</strong>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <span>Biaya Layanan (5%):</span>
              <strong style="color: var(--color-neutral-900); font-weight: var(--fw-semibold);">Rp {{ number_format($serviceCharge, 0, ',', '.') }}</strong>
            </div>

            <div style="border-top: 1.5px dashed var(--color-neutral-200); margin-top: var(--space-2); padding-top: var(--space-4); display: flex; justify-content: space-between; align-items: center; font-size: var(--text-sm);">
              <span style="font-family: var(--font-heading); font-weight: var(--fw-bold); color: var(--color-neutral-900);">Total Tagihan:</span>
              <strong style="font-family: var(--font-heading); font-size: var(--text-xl); font-weight: var(--fw-bold); color: var(--color-primary);">Rp {{ number_format($total, 0, ',', '.') }}</strong>
            </div>
          </div>

          <!-- Kitchen Notes & Final Action Form -->
          <form id="checkoutForm" action="/checkout/store" method="POST" style="margin-top: var(--space-6); border-top: 1px solid var(--color-neutral-100); padding-top: var(--space-5); display: flex; flex-direction: column; gap: var(--space-4);">
            @csrf
            <div>
              <label class="checkout-field-label">
                Catatan Tambahan untuk Dapur
              </label>
              <textarea name="notes" rows="3" placeholder="Contoh: Pisahkan sambal, tidak pedas, cumi dibelah dua..." class="checkout-field-input" style="resize: none;">{{ old('notes') }}</textarea>
            </div>

            <div style="background: var(--color-bg-section); border: 1px solid var(--color-neutral-200); border-radius: var(--radius-lg); padding: 10px 12px; margin-top: 4px;">
              <p style="font-size: 11px; color: var(--color-neutral-600); margin: 0; line-height: 1.5;">
                ℹ️ <strong>Sistem Pembayaran Dimuka:</strong> Pesanan Anda akan langsung dikirim ke Dapur dan dimasak secara otomatis setelah pembayaran via Midtrans berhasil dilunasi.
              </p>
            </div>

            <button type="submit" class="btn btn--primary btn--lg" style="width: 100%; border-radius: var(--radius-xl); cursor: pointer; text-transform: uppercase; font-size: var(--text-xs); font-weight: var(--fw-bold); letter-spacing: 0.05em; display: flex; align-items: center; justify-content: center; gap: 8px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
              <span>💳 Lanjut Pembayaran Midtrans</span>
              <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
          </form>


        </div>

      </div>

    </div>
  </section>

  <!-- Midtrans Snap JS -->
  <script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const checkoutForm = document.getElementById('checkoutForm');
      if (!checkoutForm) return;

      checkoutForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const submitBtn = checkoutForm.querySelector('button[type="submit"]');
        const originalBtnHTML = submitBtn.innerHTML;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span>⏳ Memproses Pembayaran...</span>';

        try {
          const formData = new FormData(checkoutForm);
          const response = await fetch('/checkout/store', {
            method: 'POST',
            body: formData,
            headers: {
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            }
          });

          const data = await response.json();

          if (data.success && data.snap_token) {
            snap.pay(data.snap_token, {
              onSuccess: function(result) {
                alert('Pembayaran Berhasil! Pesanan diteruskan ke Dapur.');
                window.location.href = data.redirect_url || '/orders/track';
              },
              onPending: function(result) {
                alert('Menunggu Pembayaran...');
                window.location.href = data.redirect_url || '/orders/track';
              },
              onError: function(result) {
                alert('Pembayaran Gagal!');
                window.location.href = data.redirect_url || '/orders/track';
              },
              onClose: function() {
                alert('Jendela pembayaran ditutup. Anda dapat melanjutkan pembayaran di halaman lacak pesanan.');
                window.location.href = data.redirect_url || '/orders/track';
              }
            });
          } else {
            alert(data.message || 'Gagal memproses pesanan. Periksa kembali isian formulir.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHTML;
          }
        } catch (err) {
          console.error(err);
          alert('Terjadi kesalahan jaringan/server.');
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalBtnHTML;
        }
      });
    });
  </script>
@endsection


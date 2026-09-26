@extends('layouts.frontend')

@section('title', 'Keranjang Belanja — Kuala Seafood')
@section('meta_description', 'Tinjau dan konfirmasi pesanan hidangan laut segar Anda sebelum melakukan checkout di Kuala Seafood.')

@push('styles')
<style>
  .cart-layout {
    display: grid;
    grid-template-columns: 1fr;
    gap: var(--space-8);
    align-items: start;
  }
  @media (min-width: 1024px) {
    .cart-layout {
      grid-template-columns: 1fr 360px;
    }
  }

  .cart-item-card {
    background: var(--color-surface);
    border: 1px solid var(--color-neutral-200);
    border-radius: var(--radius-xl);
    padding: var(--space-5);
    display: flex;
    gap: var(--space-4);
    position: relative;
    box-shadow: var(--shadow-card);
    transition: border-color var(--transition-fast);
  }
  .cart-item-card:hover {
    border-color: var(--color-neutral-300);
  }

  .cart-summary-card {
    background: var(--color-surface);
    border: 1px solid var(--color-neutral-200);
    border-radius: var(--radius-xl);
    padding: var(--space-6);
    box-shadow: var(--shadow-card);
    position: sticky;
    top: 6rem;
  }
</style>
@endpush

@section('content')
  <section class="section" style="padding-top: var(--space-8); padding-bottom: var(--space-16);">
    <div class="container" style="max-width: 1100px;">

      <!-- Page Header -->
      <div class="section-header" style="margin-bottom: var(--space-8); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-4);">
        <div>
          <h1 class="section-title" style="font-size: var(--text-3xl);">Keranjang Belanja</h1>
          <p style="font-size: var(--text-sm); color: var(--color-neutral-500); margin-top: 4px;">
            @if($activeTable)
              Sesi Meja {{ $activeTable->table_number }} ({{ $activeTable->location ?? 'Area Utama' }})
            @else
              Tinjau daftar hidangan yang Anda pilih
            @endif
          </p>
        </div>

        @if(!empty($cart) && count($cart) > 0)
          <a href="/cart/clear" style="font-family: var(--font-body); font-size: var(--text-xs); font-weight: var(--fw-bold); color: var(--color-error); text-transform: uppercase; letter-spacing: 0.05em; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: var(--radius-lg); background: #fef2f2; border: 1px solid #fecaca; transition: all var(--transition-fast);">
            <svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
            Kosongkan Keranjang
          </a>
        @endif
      </div>

      @if(empty($cart))
        <!-- Empty Cart State -->
        <div style="background: var(--color-surface); border: 1px solid var(--color-neutral-200); border-radius: var(--radius-xl); padding: var(--space-16) var(--space-6); text-align: center; max-width: 600px; margin: 0 auto; box-shadow: var(--shadow-card);">
          <div style="width: 64px; height: 64px; border-radius: var(--radius-full); background: var(--color-bg-section); display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-4);">
            <svg viewBox="0 0 24 24" width="28" height="28" stroke="var(--color-neutral-400)" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          </div>
          <h2 style="font-family: var(--font-heading); font-size: var(--text-lg); font-weight: var(--fw-bold); color: var(--color-neutral-900);">Keranjang Belanja Anda Kosong</h2>
          <p style="font-family: var(--font-body); font-size: var(--text-xs); color: var(--color-neutral-500); margin-top: var(--space-2); line-height: var(--lh-relaxed);">
            Silakan telusuri katalog menu hidangan laut segar kami dan pilih sajian favorit Anda.
          </p>
          <a href="/menu" class="btn btn--primary btn--lg" style="margin-top: var(--space-6); display: inline-block; text-decoration: none;">
            Lihat Katalog Menu
          </a>
        </div>
      @else
        <!-- Cart Layout Grid -->
        <div class="cart-layout">

          <!-- Left Column: Items List -->
          <div style="display: flex; flex-direction: column; gap: var(--space-4);">
            @foreach($cart as $id => $item)
              <div class="cart-item-card">
                
                <!-- Food Image -->
                <div style="width: 90px; height: 90px; border-radius: var(--radius-lg); overflow: hidden; background: var(--color-bg-section); flex-shrink: 0;">
                  @php
                    $cImg = getSmartMenuImage($item['name'], $item['image'] ?? null);
                    $cFallback = getSmartMenuImage($item['name'], null);
                  @endphp
                  <img src="{{ $cImg }}" onerror="this.onerror=null; this.src='{{ $cFallback }}';" alt="{{ $item['name'] }}" style="width: 100%; height: 100%; object-fit: cover;" />
                </div>

                <!-- Item Details & Actions -->
                <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                  <div>
                    <div style="padding-right: 28px;">
                      <h3 style="font-family: var(--font-heading); font-size: var(--text-base); font-weight: var(--fw-semibold); color: var(--color-neutral-900); margin: 0; line-height: var(--lh-snug);">
                        {{ $item['name'] }}
                      </h3>
                    </div>

                    @if(!empty($item['notes']))
                      <p style="font-size: var(--text-xs); color: var(--color-primary); margin-top: 4px; font-weight: var(--fw-medium);">
                        Catatan: {{ $item['notes'] }}
                      </p>
                    @endif

                    <p style="font-size: var(--text-xs); color: var(--color-neutral-500); margin-top: 4px; font-weight: var(--fw-medium);">
                      Rp {{ number_format($item['price'], 0, ',', '.') }} / porsi
                    </p>
                  </div>

                  <!-- Quantity Update & Subtotal Row -->
                  <div style="margin-top: var(--space-4); padding-top: 12px; border-top: 1px solid var(--color-neutral-100); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-2);">
                    <form action="/cart/update" method="POST" style="display: flex; align-items: center; gap: var(--space-2); margin: 0;">
                      @csrf
                      <input type="hidden" name="menu_id" value="{{ $id }}" />
                      <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" style="width: 60px; text-align: center; padding: 6px; border: 1px solid var(--color-neutral-200); border-radius: var(--radius-lg); font-family: var(--font-body); font-size: var(--text-xs); font-weight: var(--fw-bold); color: var(--color-neutral-900); outline: none;" />
                      <button type="submit" class="btn btn--outline" style="padding: 6px 12px; font-size: 10px; font-weight: var(--fw-bold); text-transform: uppercase; letter-spacing: 0.05em; border-radius: var(--radius-lg);">
                        Update
                      </button>
                    </form>

                    <div style="font-family: var(--font-heading); font-size: var(--text-base); font-weight: var(--fw-bold); color: var(--color-primary);">
                      Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                    </div>
                  </div>
                </div>

                <!-- Remove Button -->
                <form action="/cart/remove" method="POST" style="position: absolute; top: 16px; right: 16px; margin: 0;">
                  @csrf
                  <input type="hidden" name="menu_id" value="{{ $id }}" />
                  <button type="submit" aria-label="Hapus {{ $item['name'] }}" style="background: none; border: none; font-size: 18px; color: var(--color-neutral-400); cursor: pointer; padding: 2px 6px; line-height: 1; transition: color var(--transition-fast);" onmouseover="this.style.color='var(--color-error)'" onmouseout="this.style.color='var(--color-neutral-400)'">
                    ✕
                  </button>
                </form>

              </div>
            @endforeach
          </div>

          <!-- Right Column: Billing Summary -->
          <div class="cart-summary-card">
            <h2 style="font-family: var(--font-heading); font-size: var(--text-xs); font-weight: var(--fw-bold); color: var(--color-neutral-900); text-transform: uppercase; letter-spacing: 0.1em; border-bottom: 1px solid var(--color-neutral-100); padding-bottom: var(--space-3); margin-top: 0; margin-bottom: var(--space-5);">
              Rincian Pembayaran
            </h2>

            <div style="display: flex; flex-direction: column; gap: var(--space-3); font-size: var(--text-xs); color: var(--color-neutral-600);">
              <div style="display: flex; justify-content: space-between; align-items: center;">
                <span>Subtotal Makanan:</span>
                <strong style="color: var(--color-neutral-900); font-weight: var(--fw-semibold);">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
              </div>
              <div style="display: flex; justify-content: space-between; align-items: center;">
                <span>Pajak Restoran (10%):</span>
                <strong style="color: var(--color-neutral-900); font-weight: var(--fw-semibold);">Rp {{ number_format($tax, 0, ',', '.') }}</strong>
              </div>
              <div style="display: flex; justify-content: space-between; align-items: center;">
                <span>Biaya Pelayanan (5%):</span>
                <strong style="color: var(--color-neutral-900); font-weight: var(--fw-semibold);">Rp {{ number_format($serviceCharge, 0, ',', '.') }}</strong>
              </div>

              <div style="border-top: 1px solid var(--color-neutral-200); margin-top: var(--space-2); padding-top: var(--space-4); display: flex; justify-content: space-between; align-items: center; font-size: var(--text-sm);">
                <span style="font-family: var(--font-heading); font-weight: var(--fw-bold); color: var(--color-neutral-900);">Total Tagihan:</span>
                <strong style="font-family: var(--font-heading); font-size: var(--text-lg); font-weight: var(--fw-bold); color: var(--color-primary);">Rp {{ number_format($total, 0, ',', '.') }}</strong>
              </div>
            </div>

            <div style="margin-top: var(--space-6);">
              @if($activeTable)
                <a href="/checkout" class="btn btn--primary btn--lg" style="width: 100%; text-align: center; text-decoration: none; display: block; border-radius: var(--radius-xl);">
                  Lanjut ke Checkout →
                </a>
              @else
                <div style="background: var(--color-primary-light); border: 1px solid rgba(232, 84, 26, 0.2); border-radius: var(--radius-lg); padding: var(--space-4); text-align: center;">
                  <p style="font-size: var(--text-xs); color: var(--color-primary-dark); font-weight: var(--fw-semibold); margin: 0; line-height: var(--lh-relaxed);">
                    Untuk melanjutkan checkout, silakan scan stiker QR Code di meja makan Anda terlebih dahulu.
                  </p>
                </div>
              @endif
            </div>
          </div>

        </div>
      @endif

    </div>
  </section>
@endsection

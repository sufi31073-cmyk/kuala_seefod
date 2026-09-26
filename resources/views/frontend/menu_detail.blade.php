@extends('layouts.frontend')

@section('title', $menu->name . ' — Kuala Seafood')
@section('meta_description', 'Detail hidangan ' . $menu->name . ' di Kuala Seafood Restaurant. Rasakan cita rasa kelezatan olahan laut segar.')

@push('styles')
<style>
  .detail-container {
    max-width: 1140px;
    margin: 0 auto;
  }

  .detail-card {
    background: var(--color-surface);
    border: 1px solid var(--color-neutral-200);
    border-radius: var(--radius-2xl);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    display: grid;
    grid-template-columns: 1fr;
    gap: var(--space-8);
    padding: var(--space-8);
    margin-bottom: var(--space-16);
    transition: box-shadow var(--transition-normal);
  }

  @media (min-width: 840px) {
    .detail-card {
      grid-template-columns: 1fr 1fr;
      padding: var(--space-10);
    }
  }

  .detail-img-wrap {
    position: relative;
    border-radius: var(--radius-xl);
    overflow: hidden;
    background: var(--color-bg-section);
    aspect-ratio: 4/3;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--color-neutral-200);
  }

  .detail-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform var(--transition-slow);
  }
  .detail-img-wrap:hover .detail-img {
    transform: scale(1.04);
  }

  .detail-input {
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
  .detail-input:focus {
    border-color: var(--color-primary);
    box-shadow: 0 0 0 4px var(--color-primary-glow);
    background: var(--color-white);
  }

  .qty-picker {
    display: inline-flex;
    align-items: center;
    border: 1.5px solid var(--color-neutral-200);
    border-radius: var(--radius-lg);
    background: var(--color-bg-section);
    overflow: hidden;
  }
  .qty-btn {
    width: 40px;
    height: 40px;
    background: transparent;
    border: none;
    font-size: var(--text-base);
    font-weight: var(--fw-bold);
    color: var(--color-neutral-700);
    cursor: pointer;
    transition: background var(--transition-fast);
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .qty-btn:hover {
    background: var(--color-neutral-200);
  }
  .qty-num {
    width: 50px;
    text-align: center;
    border: none;
    background: transparent;
    font-family: var(--font-heading);
    font-size: var(--text-sm);
    font-weight: var(--fw-bold);
    color: var(--color-neutral-900);
    outline: none;
  }

  /* Recommendation grid refinement */
  .recommend-header {
    text-align: center;
    margin-bottom: var(--space-8);
  }

  .recommend-card {
    background: var(--color-surface);
    border: 1px solid var(--color-neutral-200);
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: var(--shadow-card);
    display: flex;
    flex-direction: column;
    height: 100%;
    transition: transform var(--transition-normal), box-shadow var(--transition-normal);
  }
  .recommend-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
  }

  .recommend-card__img-wrap {
    position: relative;
    width: 100%;
    aspect-ratio: 4/3;
    overflow: hidden;
    background: var(--color-bg-section);
  }
  .recommend-card__img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform var(--transition-slow);
  }
  .recommend-card:hover .recommend-card__img {
    transform: scale(1.06);
  }

  .recommend-card__body {
    padding: var(--space-4) var(--space-5);
    display: flex;
    flex-direction: column;
    flex: 1;
    justify-content: space-between;
  }

  .recommend-card__category {
    font-size: 10px;
    font-weight: var(--fw-bold);
    color: var(--color-primary);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 4px;
    display: block;
  }

  .recommend-card__title {
    font-family: var(--font-heading);
    font-size: var(--text-base);
    font-weight: var(--fw-bold);
    color: var(--color-neutral-900);
    margin: 0 0 6px 0;
    line-height: var(--lh-snug);
  }

  .recommend-card__desc {
    font-size: var(--text-xs);
    color: var(--color-neutral-500);
    line-height: var(--lh-relaxed);
    margin: 0 0 var(--space-4) 0;
  }

  .recommend-card__footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: var(--space-3);
    border-top: 1px solid var(--color-neutral-100);
  }

  .recommend-card__price {
    font-family: var(--font-heading);
    font-size: var(--text-sm);
    font-weight: var(--fw-bold);
    color: var(--color-neutral-900);
  }
</style>
@endpush

@section('content')
  <section class="section" style="padding-top: var(--space-8); padding-bottom: var(--space-16);">
    <div class="detail-container">

      <!-- Back Link -->
      <div style="margin-bottom: var(--space-6);">
        <a href="/menu" style="font-family: var(--font-body); font-size: var(--text-xs); font-weight: var(--fw-bold); color: var(--color-neutral-500); text-decoration: none; text-transform: uppercase; letter-spacing: 0.08em; display: inline-flex; align-items: center; gap: 8px; transition: color var(--transition-fast);" onmouseover="this.style.color='var(--color-primary)'" onmouseout="this.style.color='var(--color-neutral-500)'">
          <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
          Kembali ke Katalog Menu
        </a>
      </div>

      <!-- Main Dish Detail Card -->
      <div class="detail-card">
        
        <!-- Left Column: Image -->
        <div>
          <div class="detail-img-wrap">
            @php
              $mainImgSrc = getSmartMenuImage($menu->name, $menu->image);
              $defaultMainFallback = getSmartMenuImage($menu->name, null);
            @endphp
            <img src="{{ $mainImgSrc }}" onerror="this.onerror=null; this.src='{{ $defaultMainFallback }}';" alt="{{ $menu->name }}" class="detail-img" />

            <span style="position: absolute; top: 14px; left: 14px; background: var(--color-neutral-900); color: var(--color-white); font-size: 10px; font-weight: var(--fw-bold); padding: 4px 12px; border-radius: var(--radius-full); text-transform: uppercase; letter-spacing: 0.08em; border: 1px solid rgba(255,255,255,0.2);">
              {{ $menu->category->name }}
            </span>
          </div>
        </div>

        <!-- Right Column: Detail Information & Actions -->
        <div style="display: flex; flex-direction: column; justify-content: space-between;">
          <div>
            <h1 style="font-family: var(--font-heading); font-size: var(--text-3xl); font-weight: var(--fw-bold); color: var(--color-neutral-900); line-height: var(--lh-snug); margin: 0 0 var(--space-3) 0;">
              {{ $menu->name }}
            </h1>

            <!-- Price & Badges Row -->
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: var(--space-3); margin-bottom: var(--space-5);">
              <span style="font-family: var(--font-heading); font-size: var(--text-3xl); font-weight: var(--fw-bold); color: var(--color-primary);">
                Rp {{ number_format($menu->price, 0, ',', '.') }}
              </span>

              @if($menu->status === 'active')
                <span style="font-size: 10px; font-weight: var(--fw-bold); background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; padding: 4px 12px; border-radius: var(--radius-full); text-transform: uppercase; letter-spacing: 0.05em;">
                  Tersedia
                </span>
              @else
                <span style="font-size: 10px; font-weight: var(--fw-bold); background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 4px 12px; border-radius: var(--radius-full); text-transform: uppercase; letter-spacing: 0.05em;">
                  Stok Habis
                </span>
              @endif

              @if($activeTable)
                <span style="font-size: 10px; font-weight: var(--fw-bold); background: var(--color-neutral-900); color: var(--color-star); padding: 4px 12px; border-radius: var(--radius-full); text-transform: uppercase; letter-spacing: 0.05em;">
                  Meja {{ $activeTable->table_number }}
                </span>
              @endif
            </div>

            <!-- Description Box -->
            <div style="border-top: 1px solid var(--color-neutral-100); padding-top: var(--space-4); margin-bottom: var(--space-6);">
              <h3 style="font-family: var(--font-heading); font-size: 11px; font-weight: var(--fw-bold); color: var(--color-neutral-500); text-transform: uppercase; letter-spacing: 0.08em; margin: 0 0 8px 0;">
                Deskripsi Hidangan
              </h3>
              <p style="font-family: var(--font-body); font-size: var(--text-sm); color: var(--color-neutral-600); line-height: var(--lh-relaxed); margin: 0;">
                {{ $menu->description ?? 'Nikmati kelezatan olahan hasil laut segar pilihan khas Kuala Seafood Restoran yang dimasak dengan bumbu rempah tradisional terbaik.' }}
              </p>
            </div>
          </div>

          <!-- Add to Cart Form Section -->
          <div style="border-top: 1px solid var(--color-neutral-100); padding-top: var(--space-5);">
            @if($menu->status === 'active')
              <form action="/cart/add" method="POST" style="display: flex; flex-direction: column; gap: var(--space-4);">
                @csrf
                <input type="hidden" name="menu_id" value="{{ $menu->id }}" />

                <div>
                  <label style="display: block; font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-500); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 6px;">
                    Jumlah Porsi
                  </label>
                  <div class="qty-picker">
                    <button type="button" class="qty-btn" onclick="let input=this.nextElementSibling; if(input.value > 1) input.value--;">-</button>
                    <input type="number" name="quantity" value="1" min="1" class="qty-num" readonly />
                    <button type="button" class="qty-btn" onclick="let input=this.previousElementSibling; input.value++;">+</button>
                  </div>
                </div>

                <div>
                  <label style="display: block; font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-500); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 6px;">
                    Catatan Khusus Memasak (Opsional)
                  </label>
                  <textarea name="notes" rows="2" placeholder="Contoh: Sangat pedas, tanpa sayur kol, pisahkan sambal..." class="detail-input" style="resize: none;"></textarea>
                </div>

                <button type="submit" class="btn btn--primary btn--lg" style="width: 100%; border-radius: var(--radius-xl); cursor: pointer; text-transform: uppercase; font-size: var(--text-xs); font-weight: var(--fw-bold); letter-spacing: 0.05em; display: flex; align-items: center; justify-content: center; gap: 8px;">
                  <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                  <span>Tambah ke Keranjang</span>
                </button>
              </form>
            @else
              <div style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: var(--space-4); border-radius: var(--radius-lg); text-align: center; font-size: var(--text-xs); font-weight: var(--fw-bold); text-transform: uppercase;">
                ✕ Hidangan ini sedang tidak tersedia
              </div>
            @endif
          </div>

        </div>

      </div>

      <!-- Recommendation Section -->
      @if(isset($relatedMenus) && $relatedMenus->isNotEmpty())
        <div style="border-top: 1.5px dashed var(--color-neutral-200); padding-top: var(--space-12);">

          <div class="recommend-header">
            <span style="font-size: 11px; font-weight: var(--fw-bold); color: var(--color-primary); text-transform: uppercase; letter-spacing: 0.1em; background: var(--color-primary-light); padding: 4px 12px; border-radius: var(--radius-full); display: inline-block; margin-bottom: 8px;">
              Pilihan Pelengkap Terbaik
            </span>
            <h2 class="section-title" style="font-size: var(--text-2xl); margin: 0;">Rekomendasi Hidangan Lainnya</h2>
          </div>

          <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: var(--space-6);">
            @foreach($relatedMenus as $relItem)
              @php
                $relImgSrc = getSmartMenuImage($relItem->name, $relItem->image);
                $relFallback = getSmartMenuImage($relItem->name, null);
              @endphp

              <div class="recommend-card">
                <div class="recommend-card__img-wrap">
                  <a href="/menu/{{ $relItem->id }}" style="display: block; width: 100%; height: 100%;">
                    <img src="{{ $relImgSrc }}" onerror="this.onerror=null; this.src='{{ $relFallback }}';" alt="{{ $relItem->name }}" class="recommend-card__img" />
                  </a>
                </div>

                <div class="recommend-card__body">
                  <div>
                    <span class="recommend-card__category">{{ $relItem->category->name }}</span>
                    <h3 class="recommend-card__title">
                      <a href="/menu/{{ $relItem->id }}" style="text-decoration: none; color: inherit;">
                        {{ $relItem->name }}
                      </a>
                    </h3>
                    <p class="recommend-card__desc">
                      {{ Str::limit($relItem->description ?? 'Hidangan hasil laut pilihan khas Kuala Seafood Restoran.', 65) }}
                    </p>
                  </div>

                  <div class="recommend-card__footer">
                    <span class="recommend-card__price">Rp {{ number_format($relItem->price, 0, ',', '.') }}</span>

                    <button type="button" class="dish-card__add-btn" data-add-to-cart data-menu-id="{{ $relItem->id }}" title="Tambah ke Keranjang" style="width: 32px; height: 32px; border-radius: var(--radius-lg); background: var(--color-primary); color: white; border: none; font-size: 16px; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background var(--transition-fast);">
                      +
                    </button>
                  </div>
                </div>
              </div>
            @endforeach
          </div>

        </div>
      @endif

    </div>
  </section>
@endsection

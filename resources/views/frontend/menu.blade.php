@extends('layouts.frontend')

@section('title', 'Katalog Menu — Kuala Seafood')
@section('meta_description', 'Telusuri katalog lengkap hidangan laut segar Kuala Seafood khas Sumatera Utara. Pemesanan nirkontak via QR Code.')

@section('content')

  <!-- =========================================
       ACTIVE TABLE / QR NOTICE BANNER
  ========================================= -->
  <div class="container" style="margin-top: var(--space-8);">
    @if($activeTable)
      <div style="background: var(--color-bg-dark); color: var(--color-white); border-radius: var(--radius-xl); padding: var(--space-4) var(--space-6); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: var(--space-4); border: 1px solid rgba(245, 166, 35, 0.25);">
        <div style="display: flex; align-items: center; gap: var(--space-3);">
          <div style="width: 36px; height: 36px; border-radius: var(--radius-lg); background: rgba(245, 166, 35, 0.15); display: flex; align-items: center; justify-content: center; font-size: 16px;">
            🍽️
          </div>
          <div>
            <p style="font-size: 10px; font-weight: var(--fw-bold); color: var(--color-star); text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Sesi Meja Aktif</p>
            <p style="font-size: var(--text-sm); font-weight: var(--fw-semibold); margin: 2px 0 0 0;">
              Meja {{ $activeTable->table_number }}
              <span style="color: var(--color-neutral-400); font-weight: var(--fw-regular); font-size: var(--text-xs);">({{ $activeTable->location ?? 'Area Utama' }})</span>
            </p>
          </div>
        </div>
        <button type="button" id="open-cart-drawer-btn" class="btn btn--primary" style="padding: 8px 18px; font-size: var(--text-xs); border: none; cursor: pointer;">
          🛒 Lihat Keranjang
        </button>
      </div>
    @else
      <div style="background: var(--color-primary-light); border: 1px solid rgba(232, 84, 26, 0.2); border-radius: var(--radius-xl); padding: var(--space-4) var(--space-5); display: flex; align-items: center; gap: var(--space-3);">
        <span style="width: 32px; height: 32px; border-radius: var(--radius-full); background: var(--color-primary); color: var(--color-white); display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-weight: var(--fw-bold); font-size: 14px;">ℹ️</span>
        <div>
          <p style="font-size: 10px; font-weight: var(--fw-bold); color: var(--color-primary-dark); text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Scan QR Code Meja</p>
          <p style="font-size: var(--text-xs); color: var(--color-neutral-600); margin: 2px 0 0 0; line-height: var(--lh-relaxed);">
            Anda sedang melihat menu dalam mode jelajah. Klik masakan untuk melihat rincian detail menu, atau scan QR Code di meja untuk memesan langsung.
          </p>
        </div>
      </div>
    @endif
  </div>

  <!-- =========================================
       CATEGORIES SECTION (FILTER)
  ========================================= -->
  @php
    $categoryImages = [
      'https://images.unsplash.com/photo-1579871494447-9811cf80d66c?w=400&q=80',
      'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400&q=80',
      'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=400&q=80',
      'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&q=80',
      'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=400&q=80',
      'https://images.unsplash.com/photo-1544145945-f90425340c7e?w=400&q=80',
      'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400&q=80',
      'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&q=80',
    ];
    $categoryEmojis = ['🦐', '🐟', '🦀', '🍲', '🍛', '🥤', '🍰', '🍽️'];
  @endphp

  <section class="categories section section--white" id="categories" aria-labelledby="categories-title" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <div class="container">

      <div class="section-header" style="margin-bottom: var(--space-6);">
        <div>
          <h1 class="section-title" id="categories-title" style="font-size: var(--text-3xl);">Katalog Kuliner Laut</h1>
          <p style="font-size: var(--text-sm); color: var(--color-neutral-500); margin-top: 4px;">Pilih kategori favorit Anda atau gunakan pencarian menu di bawah ini</p>
        </div>
      </div>

      <!-- Category Cards Grid -->
      <div class="categories__grid" role="list">

        <!-- All Category Pill -->
        @php $isAllActive = !request('category_id'); @endphp
        <article class="category-card" role="listitem">
          <a href="/menu{{ request('search') ? '?search='.request('search') : '' }}"
             class="category-card__link"
             style="{{ $isAllActive ? 'transform: translateY(-4px); font-weight: var(--fw-bold);' : '' }}">
            <div class="category-card__img-wrap" style="{{ $isAllActive ? 'outline: 3px solid var(--color-primary); outline-offset: 2px;' : '' }}">
              <img class="category-card__img" src="https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=400&q=80" alt="Semua Menu" width="160" height="160" loading="lazy" />
              <span class="category-card__icon-wrap" aria-hidden="true">🍽️</span>
            </div>
            <h3 class="category-card__name" style="{{ $isAllActive ? 'color: var(--color-primary);' : '' }}">Semua</h3>
            <p class="category-card__count">Semua Menu</p>
          </a>
        </article>

        @foreach($categories as $index => $category)
          @php
            $isActive = request('category_id') == $category->id;
            $catUrl = '/menu?category_id='.$category->id.(request('search') ? '&search='.request('search') : '');
          @endphp
          <article class="category-card" role="listitem">
            <a href="{{ $catUrl }}"
               class="category-card__link"
               style="{{ $isActive ? 'transform: translateY(-4px);' : '' }}">
              <div class="category-card__img-wrap" style="{{ $isActive ? 'outline: 3px solid var(--color-primary); outline-offset: 2px;' : '' }}">
                <img class="category-card__img"
                     src="{{ $categoryImages[$index % count($categoryImages)] }}"
                     alt="{{ $category->name }}"
                     width="160" height="160"
                     loading="lazy" />
                <span class="category-card__icon-wrap" aria-hidden="true">{{ $categoryEmojis[$index % count($categoryEmojis)] }}</span>
              </div>
              <h3 class="category-card__name" style="{{ $isActive ? 'color: var(--color-primary);' : '' }}">{{ $category->name }}</h3>
              <p class="category-card__count">{{ $category->menus()->count() }}+ Menu</p>
            </a>
          </article>
        @endforeach

      </div>

      <!-- Search Bar -->
      <div style="margin-top: var(--space-8); max-width: 600px; margin-left: auto; margin-right: auto;">
        <form action="/menu" method="GET" style="display: flex; gap: var(--space-2);">
          @if(request('category_id'))
            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
          @endif
          <div style="position: relative; flex: 1;">
            <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--color-neutral-400); font-size: 14px;">🔍</span>
            <input type="text" name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari masakan laut, kepiting, udang, cumi..."
                   style="width: 100%; padding: 12px 14px 12px 42px; border: 1px solid var(--color-neutral-200); border-radius: var(--radius-xl); font-family: var(--font-body); font-size: var(--text-sm); outline: none; background: var(--color-surface);" />
          </div>
          <button type="submit" class="btn btn--primary" style="padding: 0 var(--space-6); border-radius: var(--radius-xl); font-size: var(--text-xs); text-transform: uppercase;">
            Cari
          </button>
          @if(request()->anyFilled(['search', 'category_id']))
            <a href="/menu" class="btn btn--outline" style="padding: 0 var(--space-4); border-radius: var(--radius-xl); font-size: var(--text-xs); text-decoration: none; display: flex; align-items: center;">
              ✕ Reset
            </a>
          @endif
        </form>
      </div>

    </div>
  </section>

  <!-- =========================================
       POPULAR DISHES / MENU CATALOG GRID
  ========================================= -->
  <section class="popular section" id="menu" aria-labelledby="popular-title">
    <div class="container">

      <!-- Section Header / Result Info -->
      <div class="section-header">
        <div>
          <h2 class="section-title" id="popular-title">
            @if(request('category_id'))
              Kategori: {{ $categories->find(request('category_id'))?->name }}
            @elseif(request('search'))
              Hasil Pencarian: "{{ request('search') }}"
            @else
              Semua Menu Hidangan
            @endif
          </h2>
          <p style="font-size: var(--text-xs); color: var(--color-neutral-500); margin-top: 4px;">
            Menampilkan {{ $menus->total() }} pilihan masakan dari dapur Kuala Seafood
          </p>
        </div>

        @if(request()->anyFilled(['search','category_id']))
          <a href="/menu" class="section-link">Lihat semua menu →</a>
        @endif
      </div>

      <!-- Dish Grid -->
      <div class="popular__grid" role="list">

        @forelse($menus as $menu)
          @php
            $smartImg = getSmartMenuImage($menu->name, $menu->image);
            $fallbackImg = getSmartMenuImage($menu->name, null);
          @endphp
          <article class="dish-card" role="listitem" id="dish-{{ $menu->id }}">
            <div class="dish-card__img-wrap">
              <a href="/menu/{{ $menu->id }}" style="display: block; width: 100%; height: 100%;">
                <img class="dish-card__img" src="{{ $smartImg }}" onerror="this.onerror=null; this.src='{{ $fallbackImg }}';" alt="{{ $menu->name }}" width="280" height="180" loading="lazy" />
              </a>

              <button class="dish-card__wishlist" aria-label="Tambah {{ $menu->name }} ke favorit" aria-pressed="false" data-wishlist="menu-{{ $menu->id }}">
                <svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
              </button>
            </div>

            <div class="dish-card__body">
              <h3 class="dish-card__name">
                <a href="/menu/{{ $menu->id }}" style="text-decoration: none; color: inherit;">
                  {{ $menu->name }}
                </a>
              </h3>
              <p class="dish-card__desc">{{ $menu->description ?? 'Hidangan seafood segar dipadu bumbu autentik racikan koki Kuala Seafood.' }}</p>

              <div class="dish-card__footer">
                <span class="dish-card__price">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>

                @if($menu->status === 'active')
                  <button type="button" class="dish-card__add-btn" data-menu-id="{{ $menu->id }}" aria-label="Tambahkan {{ $menu->name }} ke keranjang">
                    <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  </button>
                @else
                  <span style="font-size: 10px; color: var(--color-error); font-weight: var(--fw-bold); text-transform: uppercase;">Habis</span>
                @endif
              </div>
            </div>
          </article>
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: var(--space-16) var(--space-4); background: var(--color-surface); border-radius: var(--radius-xl); box-shadow: var(--shadow-card);">
            <p style="font-size: 40px; margin-bottom: var(--space-3);">🔍</p>
            <h3 style="font-family: var(--font-heading); font-size: var(--text-lg); font-weight: var(--fw-bold); color: var(--color-neutral-900);">Menu tidak ditemukan</h3>
            <p style="font-size: var(--text-xs); color: var(--color-neutral-500); margin-top: var(--space-2);">Coba kata kunci pencarian lain atau klik tombol di bawah untuk melihat semua menu.</p>
            <a href="/menu" class="btn btn--primary" style="margin-top: var(--space-6); display: inline-block; text-decoration: none;">Lihat Semua Menu</a>
          </div>
        @endforelse

      </div>

      <!-- Pagination -->
      @if($menus->hasPages())
        <div style="margin-top: var(--space-10); display: flex; justify-content: center; align-items: center; gap: var(--space-2);">
          {{-- Previous Page Link --}}
          @if ($menus->onFirstPage())
            <span style="padding: 8px 16px; font-size: var(--text-xs); font-family: var(--font-body); color: var(--color-neutral-400); background: var(--color-neutral-100); border: 1px solid var(--color-neutral-200); border-radius: var(--radius-lg); cursor: not-allowed;">
              ← Sebelumnya
            </span>
          @else
            <a href="{{ $menus->previousPageUrl() }}" style="padding: 8px 16px; font-size: var(--text-xs); font-family: var(--font-body); font-weight: var(--fw-semibold); color: var(--color-neutral-800); background: var(--color-surface); border: 1px solid var(--color-neutral-200); border-radius: var(--radius-lg); text-decoration: none; transition: all var(--transition-fast);">
              ← Sebelumnya
            </a>
          @endif

          {{-- Page Numbers --}}
          <div style="display: flex; gap: 6px; align-items: center;">
            @foreach ($menus->getUrlRange(1, $menus->lastPage()) as $page => $url)
              @if ($page == $menus->currentPage())
                <span style="width: 36px; height: 36px; border-radius: var(--radius-lg); background: var(--color-primary); color: white; display: flex; align-items: center; justify-content: center; font-family: var(--font-body); font-weight: var(--fw-bold); font-size: var(--text-xs); box-shadow: 0 2px 8px rgba(232,84,26,0.3);">
                  {{ $page }}
                </span>
              @else
                <a href="{{ $url }}" style="width: 36px; height: 36px; border-radius: var(--radius-lg); background: var(--color-surface); border: 1px solid var(--color-neutral-200); color: var(--color-neutral-700); display: flex; align-items: center; justify-content: center; font-family: var(--font-body); font-weight: var(--fw-semibold); font-size: var(--text-xs); text-decoration: none; transition: all var(--transition-fast);">
                  {{ $page }}
                </a>
              @endif
            @endforeach
          </div>

          {{-- Next Page Link --}}
          @if ($menus->hasMorePages())
            <a href="{{ $menus->nextPageUrl() }}" style="padding: 8px 16px; font-size: var(--text-xs); font-family: var(--font-body); font-weight: var(--fw-semibold); color: var(--color-neutral-800); background: var(--color-surface); border: 1px solid var(--color-neutral-200); border-radius: var(--radius-lg); text-decoration: none; transition: all var(--transition-fast);">
              Selanjutnya →
            </a>
          @else
            <span style="padding: 8px 16px; font-size: var(--text-xs); font-family: var(--font-body); color: var(--color-neutral-400); background: var(--color-neutral-100); border: 1px solid var(--color-neutral-200); border-radius: var(--radius-lg); cursor: not-allowed;">
              Selanjutnya →
            </span>
          @endif
        </div>
      @endif

    </div>
  </section>

  <!-- =========================================
       PROMO / RESERVATION BANNER
  ========================================= -->
  @include('includes.frontend.promo-banner')

@endsection

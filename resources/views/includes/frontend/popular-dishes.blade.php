<section class="popular section" id="menu" aria-labelledby="popular-title">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title" id="popular-title">Menu Pilihan Dapur</h2>
      <a href="/menu" class="section-link">Lihat semua menu →</a>
    </div>

    <div class="popular__grid" role="list">
      @forelse($featuredMenus as $menu)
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
          <p class="dish-card__desc">{{ $menu->description ?? 'Hidangan seafood segar dengan bumbu autentik khas Kuala Seafood.' }}</p>
          <div class="dish-card__footer">
            <span class="dish-card__price">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
            <button type="button" class="dish-card__add-btn" data-menu-id="{{ $menu->id }}" aria-label="Pesan {{ $menu->name }}">
              <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </button>
          </div>
        </div>
      </article>
      @empty
      <article class="dish-card" role="listitem">
        <div class="dish-card__img-wrap">
          <img class="dish-card__img" src="https://images.unsplash.com/photo-1579871494447-9811cf80d66c?w=500&q=80" alt="Menu" width="280" height="180" loading="lazy" />
        </div>
        <div class="dish-card__body">
          <h3 class="dish-card__name">Menu Segera Hadir</h3>
          <p class="dish-card__desc">Kami sedang menyiapkan menu spesial untuk Anda.</p>
          <div class="dish-card__footer">
            <span class="dish-card__price">-</span>
          </div>
        </div>
      </article>
      @endforelse
    </div>
  </div>
</section>

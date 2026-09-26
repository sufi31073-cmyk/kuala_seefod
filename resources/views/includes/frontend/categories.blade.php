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

<section class="categories section section--white" id="categories" aria-labelledby="categories-title">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title" id="categories-title">Jelajahi Kategori</h2>
      <a href="/menu" class="section-link">Lihat semua kategori →</a>
    </div>

    <div class="categories__grid" role="list">
      @forelse($categories as $index => $category)
      <article class="category-card" role="listitem">
        <a href="/menu?category_id={{ $category->id }}" class="category-card__link" aria-label="{{ $category->name }}">
          <div class="category-card__img-wrap">
            <img class="category-card__img"
                 src="{{ $categoryImages[$index % count($categoryImages)] }}"
                 alt="{{ $category->name }}"
                 width="160" height="160"
                 loading="lazy" />
            <span class="category-card__icon-wrap" aria-hidden="true">{{ $categoryEmojis[$index % count($categoryEmojis)] }}</span>
          </div>
          <h3 class="category-card__name">{{ $category->name }}</h3>
          <p class="category-card__count">{{ $category->menus()->count() }}+ Menu</p>
        </a>
      </article>
      @empty
      <article class="category-card" role="listitem">
        <a href="/menu" class="category-card__link">
          <div class="category-card__img-wrap">
            <img class="category-card__img" src="https://images.unsplash.com/photo-1579871494447-9811cf80d66c?w=400&q=80" alt="Seafood" width="160" height="160" loading="lazy" />
            <span class="category-card__icon-wrap" aria-hidden="true">🦐</span>
          </div>
          <h3 class="category-card__name">Seafood</h3>
          <p class="category-card__count">Lihat Menu</p>
        </a>
      </article>
      @endforelse
    </div>
  </div>
</section>

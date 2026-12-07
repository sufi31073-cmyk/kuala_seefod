@php $cartCount = count(session('cart', [])); @endphp

<header class="navbar" id="navbar" role="banner">
  <div class="container">
    <div class="navbar__inner">

      <a href="/" class="navbar__logo" aria-label="Kuala Seafood — Beranda">
        <span class="navbar__logo-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" fill="none" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
        </span>
        <span class="navbar__logo-text">
          <span class="navbar__logo-name">Kuala Seafood</span>
          <span class="navbar__logo-tagline">Restaurant</span>
        </span>
      </a>

      <nav class="navbar__nav" aria-label="Navigasi utama">
        <ul class="navbar__list" role="list">
          <li>
            <a href="/" class="navbar__link {{ request()->is('/') ? 'is-active' : '' }}"
               @if(request()->is('/')) aria-current="page" @endif>Beranda</a>
          </li>
          <li>
            <a href="/menu" class="navbar__link {{ request()->is('menu*') ? 'is-active' : '' }}">Menu</a>
          </li>
          <li>
            <a href="/reservation" class="navbar__link {{ request()->is('reservation') ? 'is-active' : '' }}">Reservasi</a>
          </li>
          <li>
            <a href="/reservations/history" class="navbar__link {{ request()->is('reservations/history') || request()->is('customer/reservations*') ? 'is-active' : '' }}">Riwayat Reservasi</a>
          </li>
          <li>
            <a href="/menu#categories" class="navbar__link">Kategori</a>
          </li>
          <li>
            <a href="/#promo" class="navbar__link">Promo</a>
          </li>
          <li>
            <a href="/#how-it-works" class="navbar__link">Tentang Kami</a>
          </li>
          <li>
            <a href="#footer" class="navbar__link">Kontak</a>
          </li>
        </ul>
      </nav>

      <div class="navbar__actions">
        <a href="/menu" class="navbar__icon-btn" aria-label="Cari menu">
          <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </a>
        @auth
        <a href="/logout" class="navbar__icon-btn" aria-label="Logout" title="Logout ({{ auth()->user()->name }})">
          <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </a>
        @else
        <a href="/login" class="navbar__icon-btn" aria-label="Login" title="Masuk / Daftar Akun">
          <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </a>
        @endauth
        <a href="/cart" class="navbar__icon-btn" id="navbar-cart-btn" aria-label="Keranjang belanja">
          <svg viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          @if($cartCount > 0)
            <span class="navbar__cart-badge" id="cart-badge">{{ $cartCount }}</span>
          @else
            <span class="navbar__cart-badge" id="cart-badge" style="display:none">0</span>
          @endif
        </a>
        <button class="navbar__hamburger" id="navbar-hamburger"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="navbar-mobile">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </div>
  </div>
</header>

<nav class="navbar__mobile-nav" id="navbar-mobile" aria-label="Navigasi mobile">
  <ul class="navbar__mobile-list" role="list">
    <li><a href="/" class="navbar__mobile-link {{ request()->is('/') ? 'is-active' : '' }}">Beranda</a></li>
    <li><a href="/menu" class="navbar__mobile-link {{ request()->is('menu*') ? 'is-active' : '' }}">Menu</a></li>
    <li><a href="/reservation" class="navbar__mobile-link {{ request()->is('reservation') ? 'is-active' : '' }}">Reservasi</a></li>
    <li><a href="/reservations/history" class="navbar__mobile-link {{ request()->is('reservations/history') || request()->is('customer/reservations*') ? 'is-active' : '' }}">Riwayat Reservasi</a></li>
    <li><a href="/menu#categories" class="navbar__mobile-link">Kategori</a></li>
    <li><a href="/#promo" class="navbar__mobile-link">Promo</a></li>
    <li><a href="/#how-it-works" class="navbar__mobile-link">Tentang Kami</a></li>
    <li><a href="#footer" class="navbar__mobile-link">Kontak</a></li>
  </ul>
  <a href="/menu" class="btn btn--primary navbar__mobile-cta">Pesan Sekarang →</a>
</nav>
<div class="overlay" id="nav-overlay" aria-hidden="true"></div>

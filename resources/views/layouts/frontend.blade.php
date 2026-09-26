<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="@yield('meta_description', 'Kuala Seafood – Restoran seafood premium dengan pemesanan nirkontak via QR Code. Nikmati hidangan laut segar khas Sumatera Utara.')" />
  <meta name="author" content="Kuala Seafood Restaurant" />
  <meta name="theme-color" content="#E8541A" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Kuala Seafood — Hidangan Laut Segar, Disajikan Hangat')</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Design System -->
  <link rel="stylesheet" href="{{ asset('css/variables.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/reset.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/typography.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/utilities.css') }}" />

  <!-- Components -->
  <link rel="stylesheet" href="{{ asset('css/components/header.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/components/hero.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/components/feature-strip.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/components/categories.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/components/dish-card.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/components/promo-banner.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/components/how-it-works.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/components/footer.css') }}" />

  @stack('styles')
</head>

<body>

  @include('includes.frontend.topbar')
  @include('includes.frontend.navbar')

  <main id="main-content">
    @if(session('success'))
      <div class="container" style="margin-top: var(--space-6);">
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:var(--space-4);border-radius:var(--radius-lg);display:flex;align-items:center;gap:var(--space-3);font-size:var(--text-sm);">
          <span>✅</span>
          <span>{{ session('success') }}</span>
        </div>
      </div>
    @endif

    @if(session('error'))
      <div class="container" style="margin-top: var(--space-6);">
        <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:var(--space-4);border-radius:var(--radius-lg);display:flex;align-items:center;gap:var(--space-3);font-size:var(--text-sm);">
          <span>⚠️</span>
          <span>{{ session('error') }}</span>
        </div>
      </div>
    @endif

    @yield('content')
  </main>

  @include('includes.frontend.footer')

  <!-- Scripts -->
  <script src="{{ asset('js/navbar.js') }}" defer></script>
  <script src="{{ asset('js/cart.js') }}" defer></script>
  <script src="{{ asset('js/wishlist.js') }}" defer></script>
  <script src="{{ asset('js/main.js') }}" defer></script>
  @stack('scripts')

</body>
</html>

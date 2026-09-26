@extends('layouts.frontend')

@section('title', 'Masuk Akun — Kuala Seafood')
@section('meta_description', 'Masuk ke akun Kuala Seafood Anda untuk mengelola pemesanan hidangan laut dan reservasi meja.')

@push('styles')
<style>
  .auth-section {
    padding-top: var(--space-8);
    padding-bottom: var(--space-16);
  }

  .auth-container {
    max-width: 920px;
    margin: 0 auto;
  }

  .auth-card {
    background: var(--color-surface);
    border: 1px solid var(--color-neutral-200);
    border-radius: var(--radius-2xl);
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    display: grid;
    grid-template-columns: 1fr;
  }

  @media (min-width: 768px) {
    .auth-card {
      grid-template-columns: 1fr 1fr;
    }
  }

  /* Left Side: Real Restaurant Photo Showcase */
  .auth-cover {
    position: relative;
    background: var(--color-neutral-900);
    min-height: 380px;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: var(--space-8);
  }

  .auth-cover-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .auth-cover-gradient {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.15) 60%, transparent 100%);
  }

  .auth-cover-content {
    position: relative;
    z-index: 2;
    color: var(--color-white);
  }

  /* Right Side: Clean Form */
  .auth-form-container {
    padding: var(--space-8) var(--space-8);
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  @media (min-width: 768px) {
    .auth-form-container {
      padding: var(--space-10) var(--space-10);
    }
  }

  .auth-input-field {
    width: 100%;
    background: var(--color-bg-section);
    border: 1.5px solid var(--color-neutral-200);
    border-radius: var(--radius-lg);
    padding: 12px 16px;
    font-family: var(--font-body);
    font-size: var(--text-sm);
    color: var(--color-neutral-900);
    outline: none;
    transition: border-color var(--transition-fast), box-shadow var(--transition-fast), background var(--transition-fast);
  }

  .auth-input-field:focus {
    border-color: var(--color-primary);
    box-shadow: 0 0 0 3px var(--color-primary-glow);
    background: var(--color-white);
  }
</style>
@endpush

@section('content')
  <section class="auth-section">
    <div class="auth-container">
      
      <div class="auth-card">
        <!-- Left Side: Real Restaurant Photo Showcase -->
        <div class="auth-cover">
          <img src="https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=800&q=80" alt="Kuala Seafood Restoran" class="auth-cover-img" />
          <div class="auth-cover-gradient"></div>

          <div class="auth-cover-content">
            <h2 style="font-family: var(--font-heading); font-size: var(--text-xl); font-weight: var(--fw-bold); color: var(--color-white); margin: 0 0 6px 0;">
              Kuala Seafood Restaurant
            </h2>
            <p style="font-size: var(--text-xs); color: var(--color-neutral-300); margin: 0; line-height: var(--lh-relaxed);">
              Kehangatan rasa hidangan laut segar khas Sumatera Utara langsung di meja makan Anda.
            </p>
          </div>
        </div>

        <!-- Right Side: Clean Human Form -->
        <div class="auth-form-container">
          <div style="margin-bottom: var(--space-6);">
            <h1 style="font-family: var(--font-heading); font-size: var(--text-2xl); font-weight: var(--fw-bold); color: var(--color-neutral-900); margin: 0;">
              Masuk Akun
            </h1>
            <p style="font-size: var(--text-xs); color: var(--color-neutral-500); margin-top: 4px;">
              Silakan masuk ke akun Anda untuk memesan menu atau reservasi meja
            </p>
          </div>

          @if ($errors->any())
            <div style="background: #fef2f2; border: 1px solid #fecaca; color: var(--color-error); padding: 12px 16px; border-radius: var(--radius-lg); margin-bottom: var(--space-5); font-size: var(--text-xs);">
              <ul style="margin: 0; padding-left: 16px;">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form action="/login" method="POST" style="display: flex; flex-direction: column; gap: var(--space-4);">
            @csrf

            <div>
              <label style="display: block; font-size: 11px; font-weight: var(--fw-bold); color: var(--color-neutral-700); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;">
                Email
              </label>
              <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="auth-input-field" />
            </div>

            <div>
              <label style="display: block; font-size: 11px; font-weight: var(--fw-bold); color: var(--color-neutral-700); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;">
                Password
              </label>
              <input type="password" name="password" required placeholder="Masukkan password" class="auth-input-field" />
            </div>

            <button type="submit" class="btn btn--primary" style="margin-top: var(--space-2); border-radius: var(--radius-lg); padding: 12px; font-size: var(--text-xs); font-weight: var(--fw-bold); text-transform: uppercase; cursor: pointer; border: none;">
              Masuk
            </button>
          </form>

          <div style="margin-top: var(--space-6); padding-top: var(--space-5); border-top: 1px solid var(--color-neutral-100); font-size: var(--text-xs); color: var(--color-neutral-500); text-align: center;">
            Belum punya akun? <a href="/register" style="color: var(--color-primary); font-weight: var(--fw-bold); text-decoration: none;">Daftar Akun Baru</a>
          </div>
        </div>

      </div>

    </div>
  </section>
@endsection

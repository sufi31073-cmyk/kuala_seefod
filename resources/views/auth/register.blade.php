@extends('layouts.frontend')

@section('title', 'Daftar Akun — Kuala Seafood')
@section('meta_description', 'Daftar akun Kuala Seafood Anda untuk kemudahan pemesanan hidangan laut dan reservasi meja.')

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
      padding: var(--space-8) var(--space-10);
    }
  }

  .auth-input-field {
    width: 100%;
    background: var(--color-bg-section);
    border: 1.5px solid var(--color-neutral-200);
    border-radius: var(--radius-lg);
    padding: 10px 14px;
    font-family: var(--font-body);
    font-size: var(--text-xs);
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
          <img src="https://images.unsplash.com/photo-1534422298391-e4f8c172dddb?w=800&q=80" alt="Kuala Seafood Restoran" class="auth-cover-img" />
          <div class="auth-cover-gradient"></div>

          <div class="auth-cover-content">
            <h2 style="font-family: var(--font-heading); font-size: var(--text-xl); font-weight: var(--fw-bold); color: var(--color-white); margin: 0 0 6px 0;">
              Bergabung Bersama Kami
            </h2>
            <p style="font-size: var(--text-xs); color: var(--color-neutral-300); margin: 0; line-height: var(--lh-relaxed);">
              Dapatkan kemudahan reservasi meja dan layanan pemesanan makanan secara praktis.
            </p>
          </div>
        </div>

        <!-- Right Side: Clean Human Form -->
        <div class="auth-form-container">
          <div style="margin-bottom: var(--space-5);">
            <h1 style="font-family: var(--font-heading); font-size: var(--text-2xl); font-weight: var(--fw-bold); color: var(--color-neutral-900); margin: 0;">
              Daftar Akun
            </h1>
            <p style="font-size: var(--text-xs); color: var(--color-neutral-500); margin-top: 4px;">
              Lengkapi data diri Anda untuk membuat akun baru
            </p>
          </div>

          @if ($errors->any())
            <div style="background: #fef2f2; border: 1px solid #fecaca; color: var(--color-error); padding: 10px 14px; border-radius: var(--radius-lg); margin-bottom: var(--space-4); font-size: var(--text-xs);">
              <ul style="margin: 0; padding-left: 16px;">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form action="/register" method="POST" style="display: flex; flex-direction: column; gap: var(--space-3.5);">
            @csrf

            <div>
              <label style="display: block; font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-700); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">
                Nama Lengkap
              </label>
              <input type="text" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap Anda" class="auth-input-field" />
            </div>

            <div>
              <label style="display: block; font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-700); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">
                Email
              </label>
              <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="auth-input-field" />
            </div>

            <div>
              <label style="display: block; font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-700); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">
                Nomor WhatsApp
              </label>
              <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx" class="auth-input-field" />
            </div>

            <div>
              <label style="display: block; font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-700); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">
                Password
              </label>
              <input type="password" name="password" required placeholder="Minimal 6 karakter" class="auth-input-field" />
            </div>

            <div>
              <label style="display: block; font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-700); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">
                Konfirmasi Password
              </label>
              <input type="password" name="password_confirmation" required placeholder="Ketik ulang password" class="auth-input-field" />
            </div>

            <button type="submit" class="btn btn--primary" style="margin-top: var(--space-2); border-radius: var(--radius-lg); padding: 12px; font-size: var(--text-xs); font-weight: var(--fw-bold); text-transform: uppercase; cursor: pointer; border: none;">
              Daftar Akun
            </button>
          </form>

          <div style="margin-top: var(--space-5); padding-top: var(--space-4); border-top: 1px solid var(--color-neutral-100); font-size: var(--text-xs); color: var(--color-neutral-500); text-align: center;">
            Sudah punya akun? <a href="/login" style="color: var(--color-primary); font-weight: var(--fw-bold); text-decoration: none;">Masuk di sini</a>
          </div>
        </div>

      </div>

    </div>
  </section>
@endsection

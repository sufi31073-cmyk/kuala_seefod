/* ============================================
   BITEHUB — Main Entry: Init + Orchestration
   ============================================ */

(function () {
  'use strict';

  /* ── Smooth scroll for anchor links ── */
  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (!target) return;
        e.preventDefault();
        const navbarHeight = document.getElementById('navbar')?.offsetHeight || 70;
        const top = target.getBoundingClientRect().top + window.scrollY - navbarHeight - 16;
        window.scrollTo({ top, behavior: 'smooth' });
      });
    });
  }

  /* ── Intersection Observer: Reveal animations ── */
  function initReveal() {
    const style = document.createElement('style');
    style.textContent = `
      .reveal {
        opacity: 0;
        transform: translateY(24px);
        transition: opacity 0.6s ease, transform 0.6s ease;
      }
      .reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
      }
      .reveal-delay-1 { transition-delay: 0.1s; }
      .reveal-delay-2 { transition-delay: 0.2s; }
      .reveal-delay-3 { transition-delay: 0.3s; }
      .reveal-delay-4 { transition-delay: 0.4s; }
      .reveal-delay-5 { transition-delay: 0.5s; }
    `;
    document.head.appendChild(style);

    // Add reveal class to key elements
    const targets = [
      '.hero__content',
      '.hero__visual',
      '.feature-item',
      '.category-card',
      '.dish-card',
      '.hiw__step',
      '.promo-banner__content',
      '.promo-banner__coupon',
      '.footer__col',
    ];

    targets.forEach(selector => {
      document.querySelectorAll(selector).forEach((el, i) => {
        el.classList.add('reveal');
        if (i > 0 && i < 6) el.classList.add(`reveal-delay-${i}`);
      });
    });

    const observer = new IntersectionObserver(
      entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
  }

  /* ── Coupon Copy ── */
  function initCouponCopy() {
    const btn = document.getElementById('coupon-copy-btn');
    const code = document.getElementById('coupon-code');
    if (!btn || !code) return;

    btn.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(code.textContent.trim());
        btn.textContent = '✓ Disalin!';
        btn.style.background = '#22C55E';
        setTimeout(() => {
          btn.textContent = '📋 Salin Kode';
          btn.style.background = '';
        }, 2000);
      } catch {
        // Fallback
        btn.textContent = '✓ WELCOME20';
      }
    });
  }

  /* ── Newsletter Form ── */
  function initNewsletter() {
    const form = document.getElementById('newsletter-form');
    if (!form) return;

    form.addEventListener('submit', e => {
      e.preventDefault();
      const input = form.querySelector('input[type="email"]');
      if (!input?.value) return;

      // Simulate success
      const btn = form.querySelector('button[type="submit"]');
      if (btn) {
        btn.textContent = '✓ Berhasil!';
        btn.style.background = '#22C55E';
        input.value = '';
        setTimeout(() => {
          btn.textContent = 'Daftar';
          btn.style.background = '';
        }, 3000);
      }
    });
  }

  /* ── Preload hero images ── */
  function preloadHeroImages() {
    const heroImgs = document.querySelectorAll('.hero__img-main, .hero__img-secondary');
    heroImgs.forEach(img => {
      if (img.dataset.src) {
        img.src = img.dataset.src;
      }
    });
  }

  /* ── Back to Top ── */
  function initBackToTop() {
    const btn = document.createElement('button');
    btn.id = 'back-to-top';
    btn.setAttribute('aria-label', 'Kembali ke atas');
    btn.innerHTML = `
      <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" fill="none" stroke-width="2.5" stroke-linecap="round">
        <polyline points="18 15 12 9 6 15"/>
      </svg>
    `;
    btn.style.cssText = `
      position: fixed; bottom: 80px; right: 24px; z-index: 999;
      width: 44px; height: 44px; border-radius: 50%;
      background: var(--color-primary); color: white; border: none;
      display: flex; align-items: center; justify-content: center;
      box-shadow: var(--shadow-lg); cursor: pointer;
      opacity: 0; transform: translateY(20px);
      transition: opacity .3s ease, transform .3s ease, background .2s;
      font-family: var(--font-body);
    `;
    document.body.appendChild(btn);

    window.addEventListener('scroll', () => {
      if (window.scrollY > 400) {
        btn.style.opacity = '1';
        btn.style.transform = 'translateY(0)';
      } else {
        btn.style.opacity = '0';
        btn.style.transform = 'translateY(20px)';
      }
    }, { passive: true });

    btn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ── Init All ── */
  function init() {
    initSmoothScroll();
    initReveal();
    initCouponCopy();
    initNewsletter();
    preloadHeroImages();
    initBackToTop();

    console.log('%cBiteHub 🍕 Ready!', 'color:#E8541A;font-weight:bold;font-size:14px;');
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();

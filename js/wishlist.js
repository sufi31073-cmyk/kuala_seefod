/* ============================================
   BITEHUB — Wishlist Toggle
   ============================================ */

(function () {
  'use strict';

  const STORAGE_KEY = 'bitehub_wishlist';

  /* Load saved wishlist from localStorage */
  function loadWishlist() {
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      return raw ? JSON.parse(raw) : [];
    } catch {
      return [];
    }
  }

  function saveWishlist(list) {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
    } catch {
      console.warn('BiteHub: Tidak dapat menyimpan wishlist.');
    }
  }

  let wishlist = loadWishlist();

  /* Initialize all wishlist buttons */
  function initWishlistButtons() {
    document.querySelectorAll('[data-wishlist]').forEach(btn => {
      const id = btn.dataset.wishlist;

      // Restore state from storage
      if (wishlist.includes(id)) {
        btn.setAttribute('aria-pressed', 'true');
        updateWishlistBtnIcon(btn, true);
      }

      btn.addEventListener('click', function () {
        const isPressed = this.getAttribute('aria-pressed') === 'true';
        const newState  = !isPressed;

        this.setAttribute('aria-pressed', String(newState));
        updateWishlistBtnIcon(this, newState);

        // Update storage
        if (newState) {
          if (!wishlist.includes(id)) wishlist.push(id);
        } else {
          wishlist = wishlist.filter(w => w !== id);
        }
        saveWishlist(wishlist);

        // Haptic-style animation
        this.style.transform = 'scale(1.3)';
        setTimeout(() => { this.style.transform = ''; }, 200);
      });
    });
  }

  function updateWishlistBtnIcon(btn, isFavorite) {
    const svg = btn.querySelector('svg');
    if (!svg) return;

    if (isFavorite) {
      svg.setAttribute('fill', 'currentColor');
      btn.setAttribute('aria-label', btn.getAttribute('aria-label')?.replace('Tambah', 'Hapus') || 'Hapus dari favorit');
    } else {
      svg.setAttribute('fill', 'none');
      btn.setAttribute('aria-label', btn.getAttribute('aria-label')?.replace('Hapus', 'Tambah') || 'Tambah ke favorit');
    }
  }

  /* ── Init ── */
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initWishlistButtons);
  } else {
    initWishlistButtons();
  }

})();

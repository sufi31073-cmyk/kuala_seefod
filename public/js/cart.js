/* ============================================
   KUALA SEAFOOD — AJAX Cart & Side-Drawer Panel
   ============================================ */

(function () {
  'use strict';

  let cartData = [];
  let totalCount = 0;
  let subtotal = 0;

  function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
  }

  /* ── Fetch current cart from server ── */
  function fetchCart() {
    fetch('/cart/json', {
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      }
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          cartData = data.cart || [];
          totalCount = data.total_count || 0;
          subtotal = data.subtotal || 0;
          updateCartBadge();
        }
      })
      .catch(err => console.warn('Cart sync error:', err));
  }

  /* ── Add item via AJAX ── */
  function addItem(menuId, quantity = 1, notes = '') {
    const formData = new FormData();
    formData.append('menu_id', menuId);
    formData.append('quantity', quantity);
    if (notes) formData.append('notes', notes);
    formData.append('_token', getCsrfToken());

    return fetch('/cart/add', {
      method: 'POST',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      body: formData
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          cartData = data.cart || [];
          totalCount = data.total_count || 0;
          subtotal = data.subtotal || 0;

          updateCartBadge();
          showToast(data.message || 'Item ditambahkan ke keranjang');
          openCartPanel();
        } else {
          showToast('⚠️ ' + (data.message || 'Gagal menambahkan item'));
        }
      })
      .catch(err => {
        console.error('Add cart error:', err);
        showToast('⚠️ Terjadi kesalahan saat menambahkan ke keranjang');
      });
  }

  /* ── Update item quantity via AJAX ── */
  function updateQuantity(menuId, quantity) {
    if (quantity <= 0) {
      removeItem(menuId);
      return;
    }

    const formData = new FormData();
    formData.append('menu_id', menuId);
    formData.append('quantity', quantity);
    formData.append('_token', getCsrfToken());

    fetch('/cart/update', {
      method: 'POST',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      body: formData
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          cartData = data.cart || [];
          totalCount = data.total_count || 0;
          subtotal = data.subtotal || 0;
          updateCartBadge();
          renderCartPanelBody();
        }
      });
  }

  /* ── Remove item via AJAX ── */
  function removeItem(menuId) {
    const formData = new FormData();
    formData.append('menu_id', menuId);
    formData.append('_token', getCsrfToken());

    fetch('/cart/remove', {
      method: 'POST',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      body: formData
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          cartData = data.cart || [];
          totalCount = data.total_count || 0;
          subtotal = data.subtotal || 0;
          updateCartBadge();
          renderCartPanelBody();
        }
      });
  }

  /* ── Clear cart via AJAX ── */
  function clearCart() {
    fetch('/cart/clear', {
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      }
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          cartData = [];
          totalCount = 0;
          subtotal = 0;
          updateCartBadge();
          renderCartPanelBody();
        }
      });
  }

  /* ── UI Badge Update ── */
  function updateCartBadge() {
    const badges = document.querySelectorAll('#cart-badge');
    badges.forEach(badge => {
      badge.textContent = totalCount;
      badge.style.display = totalCount > 0 ? 'flex' : 'none';
      badge.classList.remove('is-bump');
      void badge.offsetWidth;
      badge.classList.add('is-bump');
    });
  }

  /* ── Toast Notification ── */
  function showToast(message) {
    let toast = document.getElementById('cart-toast');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'cart-toast';
      toast.setAttribute('role', 'status');
      toast.setAttribute('aria-live', 'polite');
      toast.style.cssText = `
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: var(--color-neutral-900);
        color: white;
        padding: 12px 20px;
        border-radius: var(--radius-lg, 12px);
        font-size: 14px;
        font-weight: 500;
        box-shadow: 0 8px 24px rgba(0,0,0,0.3);
        z-index: 9999;
        transform: translateY(80px);
        opacity: 0;
        transition: transform 0.3s ease, opacity 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        border-left: 4px solid var(--color-primary, #E8541A);
        font-family: var(--font-body, sans-serif);
      `;
      document.body.appendChild(toast);
    }

    toast.innerHTML = `🛒 ${message}`;
    requestAnimationFrame(() => {
      toast.style.transform = 'translateY(0)';
      toast.style.opacity = '1';
    });

    clearTimeout(toast._timeout);
    toast._timeout = setTimeout(() => {
      toast.style.transform = 'translateY(80px)';
      toast.style.opacity = '0';
    }, 2500);
  }

  /* ── Cart Drawer Panel ── */
  function openCartPanel() {
    let panel = document.getElementById('cart-panel');
    if (!panel) {
      panel = createCartPanel();
      document.body.appendChild(panel);
    }
    renderCartPanelBody();
    panel.classList.add('is-open');
  }

  function createCartPanel() {
    const panel = document.createElement('aside');
    panel.id = 'cart-panel';
    panel.setAttribute('aria-label', 'Keranjang Belanja');
    panel.setAttribute('role', 'dialog');
    panel.setAttribute('aria-modal', 'true');
    panel.innerHTML = `
      <div class="cart-panel__header">
        <h2 class="cart-panel__title">🛒 Keranjang</h2>
        <button class="cart-panel__close" id="cart-panel-close" aria-label="Tutup keranjang">&times;</button>
      </div>
      <div class="cart-panel__body" id="cart-panel-body"></div>
      <div class="cart-panel__footer" id="cart-panel-footer"></div>
    `;

    const style = document.createElement('style');
    style.textContent = `
      #cart-panel {
        position: fixed; top: 0; right: 0; bottom: 0; width: 380px; max-width: 90vw;
        background: #fff; box-shadow: -8px 0 32px rgba(0,0,0,.15);
        z-index: 9998; transform: translateX(100%);
        transition: transform .3s ease; display: flex; flex-direction: column;
        font-family: var(--font-body, sans-serif);
      }
      #cart-panel.is-open { transform: translateX(0); }
      .cart-panel__header {
        display: flex; justify-content: space-between; align-items: center;
        padding: 20px 24px; border-bottom: 1px solid #e5e7eb;
      }
      .cart-panel__title { font-size: 18px; font-weight: 700; color: #1a1a1a; margin:0; }
      .cart-panel__close {
        width: 32px; height: 32px; border-radius: 50%; border: none;
        background: #f9fafb; cursor: pointer; font-size: 20px; line-height: 1;
        display: flex; align-items: center; justify-content: center; color: #6b6b6b;
        transition: background .2s;
      }
      .cart-panel__close:hover { background: #fee2e2; color: #ef4444; }
      .cart-panel__body { flex: 1; overflow-y: auto; padding: 16px 24px; }
      .cart-empty { text-align: center; padding: 40px 0; color: #9ca3af; }
      .cart-empty-icon { font-size: 48px; margin-bottom: 12px; }
      .cart-item {
        display: flex; gap: 12px; padding: 12px 0; border-bottom: 1px solid #f3f4f6;
        align-items: center;
      }
      .cart-item__img {
        width: 56px; height: 56px; border-radius: 8px; object-fit: cover;
        background: #f9fafb; flex-shrink: 0;
      }
      .cart-item__details { flex: 1; }
      .cart-item__name { font-size: 13px; font-weight: 600; color: #1a1a1a; margin-bottom: 4px; }
      .cart-item__price { font-size: 13px; color: #E8541A; font-weight: 700; }
      .cart-item__qty {
        display: flex; align-items: center; gap: 8px; margin-top: 6px;
      }
      .cart-item__qty-btn {
        width: 24px; height: 24px; border-radius: 6px; border: 1px solid #e5e7eb;
        background: #f9fafb; cursor: pointer; font-size: 14px; font-weight: 700;
        display: flex; align-items: center; justify-content: center; color: #3d3d3d;
        transition: background .15s, border-color .15s;
      }
      .cart-item__qty-btn:hover { background: #E8541A; color: white; border-color: #E8541A; }
      .cart-item__qty-count { font-size: 14px; font-weight: 600; color: #1a1a1a; min-width: 20px; text-align: center; }
      .cart-item__remove { color: #ef4444; cursor: pointer; font-size: 18px; padding: 4px; line-height: 1; border: none; background: none; }
      .cart-panel__footer { padding: 20px 24px; border-top: 1px solid #e5e7eb; background: #f9fafb; }
      .cart-total { display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; color: #1a1a1a; margin-bottom: 16px; }
      .cart-checkout-btn {
        width: 100%; padding: 14px; background: #E8541A; color: white;
        border: none; border-radius: 50px; font-size: 15px; font-weight: 700;
        cursor: pointer; transition: background .2s, transform .15s;
        font-family: var(--font-body, sans-serif); display: block; text-align: center; text-decoration: none;
      }
      .cart-checkout-btn:hover { background: #C43E0E; transform: translateY(-1px); color: white; }
      .cart-clear-btn {
        width: 100%; padding: 10px; background: none; border: 1px solid #e5e7eb;
        border-radius: 50px; font-size: 13px; color: #6b6b6b; cursor: pointer;
        margin-top: 8px; font-family: var(--font-body, sans-serif); transition: all .2s;
      }
      .cart-clear-btn:hover { border-color: #ef4444; color: #ef4444; }
    `;
    document.head.appendChild(style);

    panel.querySelector('#cart-panel-close').addEventListener('click', () => {
      panel.classList.remove('is-open');
    });

    return panel;
  }

  function renderCartPanelBody() {
    const panel = document.getElementById('cart-panel');
    if (!panel) return;

    const body = panel.querySelector('#cart-panel-body');
    const footer = panel.querySelector('#cart-panel-footer');

    if (cartData.length === 0) {
      body.innerHTML = `
        <div class="cart-empty">
          <div class="cart-empty-icon">🛒</div>
          <p style="font-weight:600;color:#1a1a1a;margin-bottom:4px;">Keranjang masih kosong</p>
          <p style="font-size:13px">Pilih dan tambahkan menu favoritmu!</p>
        </div>
      `;
      footer.innerHTML = '';
      return;
    }

    body.innerHTML = cartData.map(item => {
      const imgPath = item.image ? '/storage/' + item.image : 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=200&q=80';
      return `
        <div class="cart-item" data-id="${item.menu_id}">
          <img class="cart-item__img" src="${imgPath}" alt="${item.name}" />
          <div class="cart-item__details">
            <div class="cart-item__name">${item.name}</div>
            <div class="cart-item__price">Rp ${Number(item.price).toLocaleString('id-ID')}</div>
            <div class="cart-item__qty">
              <button class="cart-item__qty-btn" data-action="decrease" data-id="${item.menu_id}">−</button>
              <span class="cart-item__qty-count">${item.quantity}</span>
              <button class="cart-item__qty-btn" data-action="increase" data-id="${item.menu_id}">+</button>
            </div>
          </div>
          <button class="cart-item__remove" data-action="remove" data-id="${item.menu_id}">&times;</button>
        </div>
      `;
    }).join('');

    footer.innerHTML = `
      <div class="cart-total">
        <span>Total</span>
        <span>Rp ${Number(subtotal).toLocaleString('id-ID')}</span>
      </div>
      <a href="/cart" class="cart-checkout-btn" id="checkout-btn">Pesan Sekarang →</a>
      <button class="cart-clear-btn" id="clear-cart-btn">Kosongkan Keranjang</button>
    `;

    body.querySelectorAll('[data-action]').forEach(btn => {
      btn.addEventListener('click', function () {
        const action = this.dataset.action;
        const id = this.dataset.id;
        const item = cartData.find(i => String(i.menu_id) === String(id));
        if (!item) return;

        if (action === 'increase') updateQuantity(id, item.quantity + 1);
        else if (action === 'decrease') updateQuantity(id, item.quantity - 1);
        else if (action === 'remove') removeItem(id);
      });
    });

    const clearBtn = footer.querySelector('#clear-cart-btn');
    if (clearBtn) {
      clearBtn.addEventListener('click', () => clearCart());
    }
  }

  /* ── Event Delegations for Add To Cart buttons ── */
  function initAddCartListeners() {
    document.addEventListener('click', function (e) {
      // 1. Navbar cart button
      const navCartBtn = e.target.closest('#navbar-cart-btn, #open-cart-drawer-btn');
      if (navCartBtn) {
        e.preventDefault();
        openCartPanel();
        return;
      }

      // 2. Add to cart button or form
      const addBtn = e.target.closest('[data-add-to-cart], .dish-card__add-btn');
      if (addBtn) {
        e.preventDefault();
        const menuId = addBtn.dataset.menuId || addBtn.dataset.addToCart;
        if (menuId) {
          addItem(menuId, 1);
          showAddedFeedback(addBtn);
        }
      }
    });

    // Intercept form submits for cart add
    document.addEventListener('submit', function (e) {
      const form = e.target;
      if (form.action && form.action.includes('/cart/add')) {
        e.preventDefault();
        const menuId = form.querySelector('[name="menu_id"]')?.value;
        const quantity = form.querySelector('[name="quantity"]')?.value || 1;
        const notes = form.querySelector('[name="notes"]')?.value || '';
        if (menuId) {
          addItem(menuId, parseInt(quantity), notes);
        }
      }
    });
  }

  function showAddedFeedback(btn) {
    btn.classList.add('is-added');
    const originalHTML = btn.innerHTML;
    btn.innerHTML = `<svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" fill="none" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>`;

    setTimeout(() => {
      btn.classList.remove('is-added');
      btn.innerHTML = originalHTML;
    }, 1200);
  }

  /* ── Init ── */
  function init() {
    fetchCart();
    initAddCartListeners();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

  window.KualaCart = { fetchCart, addItem, updateQuantity, removeItem, clearCart, openCartPanel };

})();

(() => {
  'use strict';

  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

  // Shared polite status announcer for cart Ajax updates
  let statusAnnouncer = document.getElementById('store-live-status');
  if (!statusAnnouncer) {
    statusAnnouncer = document.createElement('div');
    statusAnnouncer.id = 'store-live-status';
    statusAnnouncer.setAttribute('aria-live', 'polite');
    statusAnnouncer.className = 'visually-hidden';
    document.body.append(statusAnnouncer);
  }

  const announce = (message) => {
    if (!statusAnnouncer) return;
    statusAnnouncer.textContent = '';
    setTimeout(() => {
      statusAnnouncer.textContent = message;
    }, 80);
  };

  const updateCartBadges = (count) => {
    document.querySelectorAll('[data-cart-badge]').forEach((badge) => {
      badge.textContent = count > 0 ? String(count) : '0';
      badge.hidden = count <= 0;
    });
  };

  // ============================================
  // 1. Product Detail Interactive Variant Selector
  // ============================================
  const variantsJsonEl = document.getElementById('product-variants-data');
  const addToCartForm = document.getElementById('add-to-cart-form');

  if (variantsJsonEl && addToCartForm) {
    let variants = [];
    try {
      variants = JSON.parse(variantsJsonEl.textContent || '[]');
    } catch {
      variants = [];
    }

    const colorRadios = Array.from(document.querySelectorAll('input[name="selected_color"]'));
    const sizeRadios = Array.from(document.querySelectorAll('input[name="selected_size"]'));
    const variantIdInput = document.getElementById('selected-variant-id');
    const stockBadge = document.getElementById('variant-stock-status');
    const qtyInput = document.getElementById('product-qty-input');
    const qtyDecBtn = document.querySelector('[data-detail-qty="dec"]');
    const qtyIncBtn = document.querySelector('[data-detail-qty="inc"]');
    const submitBtn = document.getElementById('add-to-cart-submit');

    const getSelectedColor = () => {
      const checked = colorRadios.find((r) => r.checked);
      return checked ? checked.value : '';
    };

    const getSelectedSize = () => {
      const checked = sizeRadios.find((r) => r.checked);
      return checked ? checked.value : '';
    };

    const findVariant = (color, size) =>
      variants.find((v) => v.color === color && v.size === size) || null;

    const refreshSizeAvailability = () => {
      const color = getSelectedColor();
      let firstAvailableSize = null;
      let currentValid = false;

      sizeRadios.forEach((radio) => {
        const match = findVariant(color, radio.value);
        const label = document.querySelector(`label[for="${radio.id}"]`);
        const available = Boolean(match && match.stock > 0);

        radio.disabled = !match;
        if (label) {
          label.classList.toggle('is-unavailable', !available);
        }

        if (available && !firstAvailableSize) {
          firstAvailableSize = radio;
        }
        if (radio.checked && match && match.stock > 0) {
          currentValid = true;
        }
      });

      if (!currentValid) {
        if (firstAvailableSize) {
          firstAvailableSize.checked = true;
        } else {
          const firstExisting = sizeRadios.find((r) => !r.disabled);
          if (firstExisting) firstExisting.checked = true;
        }
      }
    };

    const syncVariantState = () => {
      if (variants.length === 0) return;

      const color = getSelectedColor();
      const size = getSelectedSize();
      const match = findVariant(color, size);

      if (!match) {
        if (variantIdInput) variantIdInput.value = '';
        if (stockBadge) {
          stockBadge.textContent = 'این ترکیب رنگ و سایز موجود نیست';
          stockBadge.className = 'badge bg-secondary-subtle text-secondary-emphasis fs-6 px-3 py-2';
        }
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.textContent = 'ناموجود';
        }
        return;
      }

      if (variantIdInput) variantIdInput.value = String(match.id);

      if (match.stock > 0) {
        if (qtyInput) {
          qtyInput.max = String(Math.min(99, match.stock));
          if (parseInt(qtyInput.value, 10) > match.stock) {
            qtyInput.value = String(match.stock);
          }
          if (parseInt(qtyInput.value, 10) < 1 || Number.isNaN(parseInt(qtyInput.value, 10))) {
            qtyInput.value = '1';
          }
        }
        if (stockBadge) {
          if (match.stock <= 3) {
            stockBadge.textContent = `تنها ${match.stock} عدد در انبار باقی مانده`;
            stockBadge.className = 'badge bg-warning-subtle text-warning-emphasis px-3 py-2';
          } else {
            stockBadge.textContent = `موجود در انبار (${match.stock} عدد)`;
            stockBadge.className = 'badge bg-success-subtle text-success px-3 py-2';
          }
        }
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<i class="bi bi-bag-plus ms-2" aria-hidden="true"></i>افزودن به سبد خرید';
        }
      } else {
        if (stockBadge) {
          stockBadge.textContent = 'این رنگ و سایز ناموجود است';
          stockBadge.className = 'badge bg-danger-subtle text-danger px-3 py-2';
        }
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.textContent = 'ناموجود';
        }
      }
    };

    if (variants.length > 0) {
      const initialInStock = variants.find((v) => v.stock > 0) || variants[0];
      const initColor = colorRadios.find((r) => r.value === initialInStock.color);
      if (initColor) initColor.checked = true;
      refreshSizeAvailability();
      const initSize = sizeRadios.find((r) => r.value === initialInStock.size && !r.disabled);
      if (initSize) initSize.checked = true;
      syncVariantState();

      colorRadios.forEach((radio) => {
        radio.addEventListener('change', () => {
          refreshSizeAvailability();
          syncVariantState();
        });
      });

      sizeRadios.forEach((radio) => {
        radio.addEventListener('change', syncVariantState);
      });
    }

    const stepDetailQty = (delta) => {
      if (!qtyInput) return;
      const min = parseInt(qtyInput.min || '1', 10);
      const max = parseInt(qtyInput.max || '99', 10);
      let current = parseInt(qtyInput.value || '1', 10);
      if (Number.isNaN(current)) current = 1;
      current = Math.max(min, Math.min(max, current + delta));
      qtyInput.value = String(current);
    };

    if (qtyDecBtn) qtyDecBtn.addEventListener('click', () => stepDetailQty(-1));
    if (qtyIncBtn) qtyIncBtn.addEventListener('click', () => stepDetailQty(1));
  }

  // ============================================
  // 2. Cart Page AJAX Quantity Stepper & Removal
  // ============================================
  const cartFeedback = document.getElementById('cart-ajax-feedback');
  const showCartFeedback = (message, isError = false) => {
    if (!cartFeedback) return;
    cartFeedback.textContent = message;
    cartFeedback.className = `alert ${isError ? 'alert-danger' : 'alert-success'} py-2 mb-3`;
    cartFeedback.hidden = false;
    announce(message);
  };

  const updateCartSummaryUI = (data) => {
    const totalEl = document.getElementById('cart-summary-total');
    const qtyEl = document.getElementById('cart-summary-count');
    if (totalEl && data.formatted_total) totalEl.textContent = data.formatted_total;
    if (qtyEl && typeof data.cart_count === 'number') qtyEl.textContent = String(data.cart_count);
    if (typeof data.cart_count === 'number') updateCartBadges(data.cart_count);

    const checkoutBtn = document.getElementById('cart-checkout-btn');
    if (checkoutBtn && typeof data.has_issues === 'boolean') {
      checkoutBtn.classList.toggle('disabled', data.has_issues);
      checkoutBtn.setAttribute('aria-disabled', data.has_issues ? 'true' : 'false');
    }

    if (typeof data.cart_count === 'number' && data.cart_count === 0) {
      window.location.reload();
    }
  };

  document.querySelectorAll('[data-cart-item-row]').forEach((row) => {
    const updateUrl = row.getAttribute('data-update-url');
    const qtyInput = row.querySelector('[data-cart-qty-input]');
    const subtotalEl = row.querySelector('[data-cart-item-subtotal]');
    const decBtn = row.querySelector('[data-cart-qty="dec"]');
    const incBtn = row.querySelector('[data-cart-qty="inc"]');

    if (!updateUrl || !qtyInput) return;

    const sendQuantity = async (newQty) => {
      try {
        const res = await fetch(updateUrl, {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: JSON.stringify({ quantity: newQty }),
        });

        const data = await res.json();
        if (!res.ok || !data.ok) {
          showCartFeedback(data.message || 'خطا در به‌روزرسانی تعداد محصول.', true);
          return;
        }

        if (data.removed) {
          row.remove();
        } else {
          qtyInput.value = String(data.quantity);
          if (subtotalEl && data.formatted_subtotal) {
            subtotalEl.textContent = data.formatted_subtotal;
          }
          const issueEl = row.querySelector('[data-cart-item-issue]');
          if (issueEl && !data.has_issues) issueEl.remove();
        }

        updateCartSummaryUI(data);
        showCartFeedback(data.message || 'سبد خرید به‌روزرسانی شد.');
      } catch {
        // Fall back to regular submit if network/JS fails
        const form = row.querySelector('[data-cart-qty-form]');
        if (form) form.submit();
      }
    };

    if (decBtn) {
      decBtn.addEventListener('click', () => {
        const current = parseInt(qtyInput.value || '1', 10);
        sendQuantity(Math.max(0, current - 1));
      });
    }

    if (incBtn) {
      incBtn.addEventListener('click', () => {
        const max = parseInt(qtyInput.max || '99', 10);
        const current = parseInt(qtyInput.value || '1', 10);
        if (current >= max) {
          showCartFeedback(`حداکثر موجودی قابل انتخاب ${max} عدد است.`, true);
          return;
        }
        sendQuantity(current + 1);
      });
    }
  });
})();

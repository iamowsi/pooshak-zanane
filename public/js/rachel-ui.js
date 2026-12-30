(() => {
  'use strict';

  // 1. Mobile Admin Sidebar drawer toggle
  const sidebar = document.getElementById('admin-sidebar');
  const backdrop = document.getElementById('admin-sidebar-backdrop');
  const openSidebarBtn = document.querySelector('[data-sidebar-toggle]');
  const closeSidebarBtn = document.querySelector('[data-sidebar-close]');

  const setSidebarOpen = (open) => {
    if (!sidebar || !backdrop) return;
    sidebar.classList.toggle('is-open', open);
    backdrop.classList.toggle('is-open', open);
    if (openSidebarBtn) openSidebarBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
  };

  if (openSidebarBtn) {
    openSidebarBtn.addEventListener('click', () => {
      setSidebarOpen(!sidebar.classList.contains('is-open'));
    });
  }
  if (closeSidebarBtn) {
    closeSidebarBtn.addEventListener('click', () => setSidebarOpen(false));
  }
  if (backdrop) {
    backdrop.addEventListener('click', () => setSidebarOpen(false));
  }
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && sidebar && sidebar.classList.contains('is-open')) {
      setSidebarOpen(false);
    }
  });

  // 2. Accessible password visibility toggles
  document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-toggle-password');
      const input = targetId ? document.getElementById(targetId) : null;
      if (!input) return;

      const showing = input.type === 'text';
      input.type = showing ? 'password' : 'text';
      btn.setAttribute('aria-pressed', showing ? 'false' : 'true');
      btn.setAttribute('aria-label', showing ? 'نمایش رمز عبور' : 'مخفی کردن رمز عبور');

      const icon = btn.querySelector('i');
      if (icon) {
        icon.classList.toggle('bi-eye', showing);
        icon.classList.toggle('bi-eye-slash', !showing);
      }
    });
  });

  // 3. Synchronize ARIA error state with CSS :user-invalid (with fallback)
  const linkError = (el, shown) => {
    const errorId = el.dataset.error;
    if (!errorId) return;
    const ids = (el.getAttribute('aria-describedby') || '')
      .split(/\s+/)
      .filter((id) => id && id !== errorId);
    if (shown) ids.push(errorId);
    if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
    else el.removeAttribute('aria-describedby');
  };

  const announcer = document.createElement('div');
  announcer.setAttribute('aria-live', 'polite');
  announcer.classList.add('visually-hidden');
  document.body.append(announcer);

  let announceTimer;
  let announcedField;
  const flagged = new WeakSet();
  const announced = new WeakSet();
  const supportsUserInvalid = typeof CSS !== 'undefined' && CSS.supports && CSS.supports('selector(:user-invalid)');
  const dirtyState = new WeakMap();

  const spokenText = (node) => {
    const copy = node.cloneNode(true);
    copy.querySelectorAll('[aria-hidden="true"]').forEach((n) => n.remove());
    return copy.textContent.replace(/\s+/g, ' ').trim();
  };

  const announceError = (el) => {
    const error = el.dataset.error ? document.getElementById(el.dataset.error) : null;
    if (!error) return;
    const label = el.labels && el.labels[0] ? `${spokenText(el.labels[0])}: ` : '';
    clearTimeout(announceTimer);
    announcer.textContent = '';
    announcedField = el;
    announceTimer = setTimeout(() => {
      announcer.textContent = label + spokenText(error);
    }, 450);
  };

  const syncAria = (el, announce = false) => {
    if (!el || !el.matches || !el.matches('input, select, textarea')) return;
    const invalid = supportsUserInvalid
      ? el.matches(':user-invalid')
      : el.classList.contains('user-invalid-fallback');

    if (invalid) {
      if (announce && !announced.has(el)) {
        announceError(el);
        announced.add(el);
      }
      el.setAttribute('aria-invalid', 'true');
      linkError(el, true);
      flagged.add(el);
    } else if (flagged.has(el) || el.getAttribute('aria-invalid') !== 'true') {
      el.setAttribute('aria-invalid', 'false');
      linkError(el, false);
      flagged.delete(el);
      announced.delete(el);
      if (announcedField === el) {
        clearTimeout(announceTimer);
        announcer.textContent = '';
      }
    }
  };

  document.querySelectorAll('input, select, textarea').forEach((el) => syncAria(el));

  if (!supportsUserInvalid) {
    const updateFallback = (input) => {
      if (!input.checkValidity) return;
      const isValid = input.validity.valid;
      input.classList.toggle('user-invalid-fallback', !isValid);
      input.classList.toggle('user-valid-fallback', isValid);
      syncAria(input, true);
    };

    document.addEventListener('invalid', (e) => {
      dirtyState.set(e.target, { interacted: true, blurred: true });
      announced.add(e.target);
      updateFallback(e.target);
    }, true);

    document.addEventListener('input', (e) => {
      if (!e.target.matches || !e.target.matches('input, select, textarea')) return;
      const state = dirtyState.get(e.target) || { interacted: false, blurred: false };
      state.interacted = true;
      dirtyState.set(e.target, state);
      if (state.blurred) updateFallback(e.target);
    });

    document.addEventListener('blur', (e) => {
      if (!e.target.matches || !e.target.matches('input, select, textarea')) return;
      const state = dirtyState.get(e.target) || { interacted: false, blurred: false };
      state.blurred = true;
      dirtyState.set(e.target, state);
      if (state.interacted) updateFallback(e.target);
    }, true);
  } else {
    document.addEventListener('blur', (e) => syncAria(e.target, true), true);
    document.addEventListener('input', (e) => {
      if (e.target.hasAttribute && e.target.hasAttribute('aria-invalid')) syncAria(e.target);
    });
    document.addEventListener('change', (e) => syncAria(e.target, true), true);
    document.addEventListener('invalid', (e) => {
      announced.add(e.target);
      syncAria(e.target);
    }, true);
  }

  // Prevent double submission on valid forms
  document.querySelectorAll('form[data-prevent-double-submit]').forEach((form) => {
    form.addEventListener('submit', () => {
      if (!form.checkValidity()) return;
      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn && !submitBtn.disabled) {
        submitBtn.dataset.originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm ms-2" aria-hidden="true"></span>در حال ارسال...';
      }
    });
  });

  // 4. Native <dialog> delete confirmation
  const confirmDialog = document.getElementById('confirm-delete-dialog');
  let pendingDeleteForm = null;

  if (confirmDialog) {
    const dialogTitle = document.getElementById('confirm-delete-title');
    const dialogMessage = document.getElementById('confirm-delete-message');

    // Light dismiss fallback when closedBy is unsupported
    if (!('closedBy' in HTMLDialogElement.prototype)) {
      const isOutside = (e, dialog) => {
        const r = dialog.getBoundingClientRect();
        return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
      };
      let pressedOutside = false;
      confirmDialog.addEventListener('pointerdown', (e) => {
        pressedOutside = isOutside(e, confirmDialog);
      });
      confirmDialog.addEventListener('pointerup', (e) => {
        if (pressedOutside && isOutside(e, confirmDialog)) confirmDialog.close('cancel');
      });
    }

    document.addEventListener('click', (event) => {
      const trigger = event.target.closest('[data-delete-trigger]');
      if (!trigger) return;

      const formId = trigger.getAttribute('data-delete-form');
      const form = formId ? document.getElementById(formId) : trigger.closest('form');
      if (!form) return;

      event.preventDefault();
      pendingDeleteForm = form;
      if (dialogTitle) {
        dialogTitle.textContent = trigger.getAttribute('data-delete-title') || 'تایید حذف';
      }
      if (dialogMessage) {
        dialogMessage.textContent = trigger.getAttribute('data-delete-message') || 'آیا از حذف این مورد اطمینان دارید؟ این عمل قابل بازگشت نیست.';
      }
      confirmDialog.showModal();
    });

    confirmDialog.addEventListener('close', () => {
      const action = confirmDialog.returnValue;
      confirmDialog.returnValue = '';
      if (action === 'confirm' && pendingDeleteForm) {
        pendingDeleteForm.submit();
      }
      pendingDeleteForm = null;
    });
  }

  // 5. Image upload live preview
  const imageInput = document.querySelector('[data-image-input]');
  const imagePreview = document.querySelector('[data-image-preview]');
  const imageStatus = document.querySelector('[data-image-status]');

  if (imageInput && imagePreview) {
    imageInput.addEventListener('change', () => {
      const file = imageInput.files && imageInput.files[0];
      if (!file) return;

      const maxBytes = 4 * 1024 * 1024;
      if (file.size > maxBytes) {
        if (imageStatus) {
          imageStatus.textContent = 'حجم تصویر بیشتر از ۴ مگابایت است. لطفاً تصویر کوچک‌تری انتخاب کنید.';
          imageStatus.className = 'small text-danger mt-2';
        }
        imageInput.value = '';
        return;
      }

      const reader = new FileReader();
      reader.onload = (e) => {
        if (e.target && typeof e.target.result === 'string') {
          imagePreview.src = e.target.result;
          imagePreview.hidden = false;
          if (imageStatus) {
            const sizeKb = Math.round(file.size / 1024);
            imageStatus.textContent = `تصویر انتخاب‌شده: ${file.name} (${sizeKb} کیلوبایت)`;
            imageStatus.className = 'small text-success mt-2';
          }
        }
      };
      reader.readAsDataURL(file);
    });
  }

  // 6. Dynamic product variants editor
  const variantsBody = document.getElementById('variants-rows');
  const addVariantBtn = document.getElementById('add-variant-btn');
  const variantTemplate = document.getElementById('variant-row-template');
  const totalStockLabel = document.getElementById('variants-total-stock');

  if (variantsBody && addVariantBtn && variantTemplate) {
    const updateTotalStock = () => {
      if (!totalStockLabel) return;
      let total = 0;
      variantsBody.querySelectorAll('input[data-variant-stock]').forEach((input) => {
        const val = parseInt(input.value, 10);
        if (!Number.isNaN(val) && val > 0) total += val;
      });
      totalStockLabel.textContent = total.toLocaleString('fa-IR');
    };

    const reindexRows = () => {
      const rows = variantsBody.querySelectorAll('[data-variant-row]');
      rows.forEach((row, index) => {
        row.querySelectorAll('[data-name-template]').forEach((field) => {
          field.name = field.dataset.nameTemplate.replace('__INDEX__', String(index));
        });
      });
      updateTotalStock();
    };

    addVariantBtn.addEventListener('click', () => {
      const nextIndex = variantsBody.querySelectorAll('[data-variant-row]').length;
      const html = variantTemplate.innerHTML.replaceAll('__INDEX__', String(nextIndex));
      variantsBody.insertAdjacentHTML('beforeend', html);
      const lastRow = variantsBody.lastElementChild;
      const firstInput = lastRow ? lastRow.querySelector('input') : null;
      if (firstInput) firstInput.focus();
      updateTotalStock();
    });

    variantsBody.addEventListener('click', (event) => {
      const removeBtn = event.target.closest('[data-remove-variant]');
      if (!removeBtn) return;
      const row = removeBtn.closest('[data-variant-row]');
      if (row) {
        row.remove();
        reindexRows();
      }
    });

    variantsBody.addEventListener('input', (event) => {
      if (event.target.matches('input[data-variant-stock]')) {
        updateTotalStock();
      }
    });

    updateTotalStock();
  }
})();

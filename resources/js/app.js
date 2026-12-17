import './bootstrap';

// --- Toast Notification System ---
const createToastElement = ({ type = 'info', message = '', actionText = '', actionUrl = '' }) => {
    const toast = document.createElement('div');
    toast.className = `toast glass-strong toast--${type}`;
    toast.setAttribute('role', type === 'error' ? 'alert' : 'status');

    const body = document.createElement('div');
    body.className = 'toast__body';

    const msgEl = document.createElement('p');
    msgEl.className = 'toast__msg';
    msgEl.textContent = message;
    body.appendChild(msgEl);

    if (actionText && actionUrl) {
        const actionLink = document.createElement('a');
        actionLink.className = 'toast__action';
        actionLink.href = actionUrl;
        actionLink.textContent = actionText;
        body.appendChild(actionLink);
    }

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'toast__close';
    closeBtn.setAttribute('aria-label', 'بستن اعلان');
    closeBtn.textContent = '×';

    toast.appendChild(body);
    toast.appendChild(closeBtn);

    return { toast, closeBtn };
};

window.showToast = ({ type = 'info', message = '', actionText = '', actionUrl = '', duration = 4500 } = {}) => {
    const region = document.querySelector('[data-toast-region]');
    if (!region || !message) return;

    const { toast, closeBtn } = createToastElement({ type, message, actionText, actionUrl });
    region.appendChild(toast);

    requestAnimationFrame(() => toast.classList.add('is-visible'));

    let timer = null;
    const dismiss = () => {
        if (timer) window.clearTimeout(timer);
        toast.classList.remove('is-visible');
        window.setTimeout(() => toast.remove(), 260);
    };

    closeBtn.addEventListener('click', dismiss);

    if (duration > 0) {
        timer = window.setTimeout(dismiss, duration);
        toast.addEventListener('mouseenter', () => {
            if (timer) window.clearTimeout(timer);
        });
        toast.addEventListener('mouseleave', () => {
            timer = window.setTimeout(dismiss, 2200);
        });
    }
};

// --- Mobile Navigation Drawer Toggle ---
const initMobileMenu = () => {
    const toggleButtons = document.querySelectorAll('[data-mobile-menu-toggle]');
    const closeButtons = document.querySelectorAll('[data-mobile-menu-close]');
    const drawers = document.querySelectorAll('[data-mobile-menu-drawer]');
    const backdrops = document.querySelectorAll('[data-mobile-menu-backdrop]');

    if (!toggleButtons.length) return;

    const openMenu = () => {
        drawers.forEach(d => {
            d.classList.add('is-open');
            d.setAttribute('aria-hidden', 'false');
        });
        backdrops.forEach(b => b.classList.add('is-open'));
        toggleButtons.forEach(t => t.setAttribute('aria-expanded', 'true'));
        document.body.classList.add('mobile-nav-locked');
    };

    const closeMenu = () => {
        drawers.forEach(d => {
            d.classList.remove('is-open');
            d.setAttribute('aria-hidden', 'true');
        });
        backdrops.forEach(b => b.classList.remove('is-open'));
        toggleButtons.forEach(t => t.setAttribute('aria-expanded', 'false'));
        document.body.classList.remove('mobile-nav-locked');
    };

    toggleButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const isOpen = drawers[0]?.classList.contains('is-open');
            isOpen ? closeMenu() : openMenu();
        });
    });

    closeButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            closeMenu();
        });
    });

    backdrops.forEach(b => b.addEventListener('click', closeMenu));

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && drawers[0]?.classList.contains('is-open')) {
            closeMenu();
        }
    });
};

// Update navbar compare badges consistently across desktop & drawer
const incrementCompareBadge = () => {
    document.querySelectorAll('[data-compare-count]').forEach((badge) => {
        const current = parseInt(badge.textContent || '0', 10) || 0;
        const next = Math.min(4, current + 1);
        badge.textContent = String(next);
        badge.classList.remove('is-empty');
        badge.classList.add('is-bumped');
        window.setTimeout(() => badge.classList.remove('is-bumped'), 350);
    });
};

// Add products to the user's comparison list.
const initCompareButtons = () => {
    const comparePageUrl = document.body?.dataset?.comparePageUrl || '';

    document.querySelectorAll('[data-compare-button]').forEach(button => {
        button.addEventListener('click', async () => {
            if (button.disabled) return;

            const label = button.querySelector('span');
            const originalLabel = label?.textContent || 'افزودن به مقایسه';

            button.disabled = true;
            if (label) label.textContent = 'در حال افزودن…';

            try {
                const response = await fetch(button.dataset.compareUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                    },
                    body: JSON.stringify({
                        product_id: button.dataset.productId
                    }),
                });

                const result = await response.json();

                if (!response.ok || result.error) {
                    let message = 'افزودن محصول انجام نشد.';
                    let actionText = '';
                    let actionUrl = '';

                    switch (response.status) {
                        case 401:
                            message = 'برای مقایسه هوشمند ابتدا وارد حساب کاربری شوید.';
                            actionText = 'ورود ←';
                            actionUrl = comparePageUrl;
                            break;

                        case 403:
                            message = 'برای استفاده از مقایسه هوشمند ابتدا ایمیل خود را تأیید کنید.';
                            break;

                        case 422:
                            message = result.message || 'حداکثر می‌توانید ۴ محصول را مقایسه کنید.';
                            actionText = 'مدیریت مقایسه ←';
                            actionUrl = comparePageUrl;
                            break;

                        default:
                            message = 'خطایی رخ داد. لطفاً دوباره تلاش کنید.';
                    }

                    const err = new Error(message);
                    err.actionText = actionText;
                    err.actionUrl = actionUrl;
                    throw err;
                }

                const isNew = response.status === 201;
                if (isNew) {
                    incrementCompareBadge();
                }

                if (label) label.textContent = 'در لیست مقایسه';
                button.classList.add('is-added');
                button.setAttribute('aria-label', 'محصول در لیست مقایسه قرار دارد');

                window.showToast({
                    type: 'success',
                    message: result.message || 'محصول به لیست مقایسه اضافه شد.',
                    actionText: comparePageUrl ? 'مشاهده و تحلیل AI ←' : '',
                    actionUrl: comparePageUrl,
                });
            } catch (error) {
                if (label) {
                    label.textContent = originalLabel;
                }

                window.showToast({
                    type: 'error',
                    message: error.message || 'خطا در افزودن به مقایسه',
                    actionText: error.actionText || '',
                    actionUrl: error.actionUrl || '',
                });
            } finally {
                button.disabled = false;
            }
        });
    });
};

// --- Product detail thumbnail switcher ---
const initProductThumbnails = () => {
    document.querySelectorAll('[data-product-thumbnail]').forEach(button => {
        button.addEventListener('click', () => {
            const mainImage = document.getElementById('product-main-image');
            if (!mainImage) return;

            mainImage.src = button.dataset.productThumbnail;
            document.querySelectorAll('[data-product-thumbnail]').forEach(item => item.classList.remove('is-active'));
            button.classList.add('is-active');
        });
    });
};

// --- Post detail thumbnail switcher ---
const initPostThumbnails = () => {
    document.querySelectorAll('[data-post-thumbnail]').forEach(button => {
        button.addEventListener('click', () => {
            const mainImage = document.getElementById('mainImage');
            if (!mainImage) return;

            mainImage.src = button.dataset.postThumbnail;
            document.querySelectorAll('[data-post-thumbnail]').forEach(item => {
                item.classList.remove('is-active');
                item.querySelector('.thumb')?.classList.remove('active');
            });
            button.classList.add('is-active');
            button.querySelector('.thumb')?.classList.add('active');
        });
    });
};

// --- Touch-friendly quantity steppers (+/-) ---
const initQuantitySteppers = () => {
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-qty-step]');
        if (!btn) return;

        const stepper = btn.closest('[data-qty-stepper]');
        const input = stepper?.querySelector('.qty-stepper__input');
        if (!input) return;

        const step = parseInt(btn.dataset.qtyStep, 10) || 0;
        const min = parseInt(input.getAttribute('min') || '1', 10) || 1;
        const maxAttr = input.getAttribute('max');
        const max = maxAttr ? (parseInt(maxAttr, 10) || Infinity) : Infinity;
        const current = parseInt(input.value || String(min), 10) || min;
        const next = Math.min(max, Math.max(min, current + step));

        if (next !== current) {
            input.value = String(next);
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });
};

// --- Copy to clipboard buttons (e.g. order tracking code) ---
const initCopyButtons = () => {
    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-copy-text]');
        if (!btn) return;

        const text = btn.dataset.copyText || '';
        if (!text) return;

        let copied = false;
        if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
            try {
                await navigator.clipboard.writeText(text);
                copied = true;
            } catch {
                copied = false;
            }
        }

        if (!copied) {
            const temp = document.createElement('textarea');
            temp.value = text;
            temp.setAttribute('readonly', '');
            temp.style.position = 'fixed';
            temp.style.opacity = '0';
            document.body.appendChild(temp);
            temp.select();
            try {
                copied = document.execCommand('copy');
            } catch {
                copied = false;
            }
            temp.remove();
        }

        if (copied) {
            btn.classList.add('is-copied');
            window.setTimeout(() => btn.classList.remove('is-copied'), 1500);
            window.showToast({ type: 'success', message: 'کد در حافظه کپی شد.' });
        } else {
            window.showToast({ type: 'error', message: 'کپی خودکار انجام نشد؛ لطفاً دستی کپی کنید.' });
        }
    });
};

// --- Auto-submit selects ---
const initAutoSubmitForms = () => {
    document.querySelectorAll('[data-auto-submit]').forEach((control) => {
        control.addEventListener('change', () => {
            control.closest('form')?.submit();
        });
    });
};

// --- Discount Admin Form (type hint + searchable product/category pickers) ---
const initDiscountForm = () => {
    const formRoot = document.querySelector('[data-discount-form]');
    if (!formRoot) return;

    const typeSelect = formRoot.querySelector('[data-discount-type]');
    const valueInput = formRoot.querySelector('[data-discount-value]');
    const valueHint = formRoot.querySelector('[data-discount-value-hint]');

    if (typeSelect && valueInput) {
        const syncTypeUI = () => {
            const isPercent = typeSelect.value === 'percentage';
            if (isPercent) {
                valueInput.setAttribute('max', '100');
                if (valueHint) valueHint.textContent = '(بین ۰ تا ۱۰۰ درصد)';
            } else {
                valueInput.removeAttribute('max');
                if (valueHint) valueHint.textContent = '(به تومان)';
            }
        };
        typeSelect.addEventListener('change', syncTypeUI);
        syncTypeUI();
    }

    formRoot.querySelectorAll('[data-discount-picker]').forEach((picker) => {
        const searchInput = picker.querySelector('[data-picker-search]');
        const catSelect = picker.querySelector('[data-picker-category]');
        const clearBtn = picker.querySelector('[data-picker-clear]');
        const countEl = picker.querySelector('[data-picker-count]');
        const items = Array.from(picker.querySelectorAll('[data-picker-item]'));

        const updateCount = () => {
            if (!countEl) return;
            const checkedCount = items.filter((item) => item.querySelector('input[type="checkbox"]')?.checked).length;
            countEl.textContent = `${checkedCount} انتخاب‌شده`;
        };

        const applyFilter = () => {
            const term = (searchInput?.value || '').trim().toLowerCase();
            const catId = catSelect ? catSelect.value : '';

            items.forEach((item) => {
                const name = item.dataset.itemName || '';
                const cats = (item.dataset.itemCats || '').split(',').filter(Boolean);
                const matchesName = !term || name.includes(term);
                const matchesCat = !catId || cats.includes(catId);
                item.hidden = !(matchesName && matchesCat);
            });
        };

        searchInput?.addEventListener('input', applyFilter);
        catSelect?.addEventListener('change', applyFilter);

        picker.addEventListener('change', (e) => {
            if (e.target.matches('input[type="checkbox"]')) {
                updateCount();
            }
        });

        clearBtn?.addEventListener('click', () => {
            items.forEach((item) => {
                const cb = item.querySelector('input[type="checkbox"]');
                if (cb) cb.checked = false;
            });
            updateCount();
        });

        updateCount();
    });
};

const initApp = () => {
    initMobileMenu();
    initCompareButtons();
    initProductThumbnails();
    initPostThumbnails();
    initQuantitySteppers();
    initCopyButtons();
    initAutoSubmitForms();
    initDiscountForm();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
} else {
    initApp();
}

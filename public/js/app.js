/* ==========================================================================
   Clearpath Services — Vanilla JS UI Interactions
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    initMobileNav();
    initDismissibleAlerts();
    initDeleteModal();
    initFilterRangeToggle();
    initBookingFormPreview();
    initQuickDateButtons();
});

function initMobileNav() {
    const toggle = document.getElementById('mobile-menu-toggle');
    const nav = document.getElementById('primary-nav-wrap');
    if (!toggle || !nav) return;

    toggle.addEventListener('click', () => {
        const isOpen = nav.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', String(isOpen));
    });
}

function initDismissibleAlerts() {
    document.querySelectorAll('[data-alert]').forEach((alert) => {
        const closeBtn = alert.querySelector('[data-alert-close]');
        const dismiss = () => {
            alert.classList.add('is-dismissing');
            setTimeout(() => alert.remove(), 220);
        };

        if (closeBtn) {
            closeBtn.addEventListener('click', dismiss);
        }

        if (alert.hasAttribute('data-auto-dismiss')) {
            setTimeout(dismiss, 5500);
        }
    });
}

function initDeleteModal() {
    const modal = document.getElementById('delete-booking-modal');
    const form = document.getElementById('delete-booking-form');
    const refEl = document.getElementById('delete-booking-ref');
    const cancelBtn = document.getElementById('delete-modal-cancel');

    if (!modal || !form || !refEl) return;

    let lastTrigger = null;

    const openModal = (action, label, trigger) => {
        lastTrigger = trigger || null;
        form.setAttribute('action', action);
        refEl.textContent = label;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        cancelBtn?.focus();
    };

    const closeModal = () => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        lastTrigger?.focus();
    };

    document.querySelectorAll('[data-delete-trigger]').forEach((btn) => {
        btn.addEventListener('click', (event) => {
            event.preventDefault();
            openModal(
                btn.getAttribute('data-delete-action') || '',
                btn.getAttribute('data-delete-label') || 'this booking',
                btn
            );
        });
    });

    cancelBtn?.addEventListener('click', closeModal);

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });
}

function initFilterRangeToggle() {
    const btn = document.getElementById('toggle-range-filters');
    const panel = document.getElementById('range-filters-panel');
    if (!btn || !panel) return;

    btn.addEventListener('click', () => {
        const isHidden = panel.hasAttribute('hidden');
        if (isHidden) {
            panel.removeAttribute('hidden');
            btn.setAttribute('aria-expanded', 'true');
            btn.textContent = 'Hide date range & sorting';
        } else {
            panel.setAttribute('hidden', '');
            btn.setAttribute('aria-expanded', 'false');
            btn.textContent = 'Date range & sorting';
        }
    });
}

function initQuickDateButtons() {
    document.querySelectorAll('[data-set-date]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-target');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;

            const offsetDays = parseInt(btn.getAttribute('data-set-date') || '0', 10);
            const date = new Date();
            date.setDate(date.getDate() + offsetDays);
            const yyyy = date.getFullYear();
            const mm = String(date.getMonth() + 1).padStart(2, '0');
            const dd = String(date.getDate()).padStart(2, '0');
            input.value = `${yyyy}-${mm}-${dd}`;
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });
}

function initBookingFormPreview() {
    const form = document.getElementById('booking-form');
    if (!form) return;

    const nameInput = document.getElementById('customer_name');
    const emailInput = document.getElementById('customer_email');
    const phoneInput = document.getElementById('customer_phone');
    const serviceSelect = document.getElementById('service_id');
    const dateInput = document.getElementById('preferred_date');
    const timeInput = document.getElementById('preferred_time');
    const addressInput = document.getElementById('address');
    const cityInput = document.getElementById('city');
    const postalInput = document.getElementById('postal_code');
    const priceInput = document.getElementById('estimated_price');
    const statusSelect = document.getElementById('status');

    const previewName = document.getElementById('preview-customer-name');
    const previewContact = document.getElementById('preview-customer-contact');
    const previewService = document.getElementById('preview-service-name');
    const previewServiceMeta = document.getElementById('preview-service-meta');
    const previewSchedule = document.getElementById('preview-schedule');
    const previewAddress = document.getElementById('preview-address');
    const previewPrice = document.getElementById('preview-price');
    const previewStatus = document.getElementById('preview-status');

    let userEditedPrice = Boolean(priceInput && priceInput.value.trim() !== '' && priceInput.dataset.prefilled === 'true');

    priceInput?.addEventListener('input', () => {
        userEditedPrice = priceInput.value.trim() !== '';
    });

    const formatDate = (value) => {
        if (!value) return '';
        const parts = value.split('-');
        if (parts.length !== 3) return value;
        const date = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
        if (Number.isNaN(date.getTime())) return value;
        return date.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' });
    };

    const formatTime = (value) => {
        if (!value) return '';
        const [hStr, mStr] = value.split(':');
        const h = Number(hStr);
        const m = Number(mStr);
        if (Number.isNaN(h) || Number.isNaN(m)) return value;
        const period = h >= 12 ? 'PM' : 'AM';
        const hour12 = h % 12 === 0 ? 12 : h % 12;
        return `${hour12}:${String(m).padStart(2, '0')} ${period}`;
    };

    const formatCurrency = (val) => {
        const num = parseFloat(val);
        if (Number.isNaN(num) || num < 0) return '₹0.00';
        return new Intl.NumberFormat('en-IN', {
            style: 'currency',
            currency: 'INR',
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        }).format(num);
    };

    const statusBadgeClass = {
        pending: 'badge badge-pending',
        confirmed: 'badge badge-confirmed',
        in_progress: 'badge badge-in-progress',
        completed: 'badge badge-completed',
        cancelled: 'badge badge-cancelled',
    };

    const updatePreview = (syncPrice = false) => {
        if (previewName) {
            previewName.textContent = nameInput?.value.trim() || 'Not entered yet';
        }

        if (previewContact) {
            const contactParts = [emailInput?.value.trim(), phoneInput?.value.trim()].filter(Boolean);
            previewContact.textContent = contactParts.length ? contactParts.join(' · ') : 'Email and phone appear here';
        }

        const selectedOption = serviceSelect?.selectedOptions?.[0];
        const hasService = Boolean(selectedOption && selectedOption.value);
        const basePrice = hasService ? selectedOption.getAttribute('data-price') : '';
        const duration = hasService ? selectedOption.getAttribute('data-duration') : '';
        const category = hasService ? selectedOption.getAttribute('data-category') : '';

        if (syncPrice && hasService && priceInput && !userEditedPrice) {
            priceInput.placeholder = basePrice ? Number(basePrice).toFixed(2) : '0.00';
        }

        if (previewService) {
            previewService.textContent = hasService ? selectedOption.getAttribute('data-name') || selectedOption.text : 'No service selected';
        }

        if (previewServiceMeta) {
            previewServiceMeta.textContent = hasService ? `${category} · ${duration}` : 'Choose cleaning, repair, or consultation';
        }

        if (previewSchedule) {
            const d = formatDate(dateInput?.value);
            const t = formatTime(timeInput?.value);
            previewSchedule.textContent = [d, t].filter(Boolean).join(' at ') || 'Choose date & time';
        }

        if (previewAddress) {
            const loc = [addressInput?.value.trim(), cityInput?.value.trim(), postalInput?.value.trim()].filter(Boolean).join(', ');
            previewAddress.textContent = loc || 'Address will appear here';
        }

        if (previewPrice) {
            const customVal = priceInput?.value.trim();
            if (customVal !== '' && customVal !== undefined) {
                previewPrice.textContent = formatCurrency(customVal);
            } else if (basePrice) {
                previewPrice.textContent = formatCurrency(basePrice);
            } else {
                previewPrice.textContent = '₹0.00';
            }
        }

        if (previewStatus && statusSelect) {
            const val = statusSelect.value || 'pending';
            const opt = statusSelect.selectedOptions?.[0];
            previewStatus.className = statusBadgeClass[val] || 'badge badge-pending';
            previewStatus.textContent = opt ? opt.text : 'Pending';
        }
    };

    serviceSelect?.addEventListener('change', () => updatePreview(true));
    [nameInput, emailInput, phoneInput, dateInput, timeInput, addressInput, cityInput, postalInput, priceInput, statusSelect]
        .filter(Boolean)
        .forEach((el) => {
            el.addEventListener('input', () => updatePreview(false));
            el.addEventListener('change', () => updatePreview(false));
        });

    updatePreview(true);
}

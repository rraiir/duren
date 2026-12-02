// Popover API fallback saat browser belum mendukung atribut popover
if (typeof HTMLElement !== 'undefined' && !Object.hasOwn(HTMLElement.prototype, 'popover')) {
    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[popovertarget]');
        if (!trigger) return;
        const target = document.getElementById(trigger.getAttribute('popovertarget') || '');
        if (target) target.classList.toggle(':popover-open');
    });
}

// Light-dismiss fallback untuk <dialog closedby="any"> berbasis pointerdown + pointerup
if (typeof HTMLDialogElement !== 'undefined' && !('closedBy' in HTMLDialogElement.prototype)) {
    const isOutside = (e, dialog) => {
        const r = dialog.getBoundingClientRect();
        return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
    };
    let activeDialog = null;

    document.addEventListener('pointerdown', (e) => {
        const dialog = e.target instanceof HTMLDialogElement ? e.target : null;
        activeDialog = (dialog && dialog.open && dialog.getAttribute('closedby') === 'any' && isOutside(e, dialog))
            ? dialog
            : null;
    });

    document.addEventListener('pointerup', (e) => {
        if (activeDialog && activeDialog.open && isOutside(e, activeDialog)) {
            activeDialog.close();
        }
        activeDialog = null;
    });
}

// Delegasi event antarmuka umum (flash dismiss, toggle password, salin teks)
document.addEventListener('click', (event) => {
    const dismissBtn = event.target.closest('[data-dismiss]');
    if (dismissBtn) {
        document.getElementById(dismissBtn.dataset.dismiss)?.remove();
        return;
    }

    const pwdToggle = event.target.closest('[data-toggle-password]');
    if (pwdToggle) {
        const input = document.getElementById(pwdToggle.dataset.togglePassword);
        if (!input) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        pwdToggle.textContent = show ? 'Tutup' : 'Lihat';
        pwdToggle.setAttribute('aria-pressed', String(show));
        return;
    }

    const copyBtn = event.target.closest('[data-copy]');
    if (copyBtn && navigator.clipboard) {
        const text = copyBtn.dataset.copy;
        const original = copyBtn.dataset.copyLabel || copyBtn.textContent;
        copyBtn.dataset.copyLabel = original;
        navigator.clipboard.writeText(text).then(() => {
            copyBtn.textContent = 'Disalin!';
            setTimeout(() => { copyBtn.textContent = original; }, 2000);
        });
    }
});

// Konfirmasi native & pencegahan double-submit form
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;

    if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
        return;
    }

    if (form.hasAttribute('data-single-submit')) {
        const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-70');
        }
    }
});

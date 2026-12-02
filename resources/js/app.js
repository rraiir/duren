// Feature-detect dukungan atribut Popover API sebelum memuat polyfill
if (typeof HTMLElement !== 'undefined' && !Object.hasOwn(HTMLElement.prototype, 'popover')) {
    document.querySelectorAll('[popover]').forEach((popoverEl) => {
        popoverEl.classList.add('popover-fallback');
    });
    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[popovertarget]');
        if (!trigger) return;
        const targetId = trigger.getAttribute('popovertarget');
        const target = targetId ? document.getElementById(targetId) : null;
        if (!target) return;
        target.classList.toggle(':popover-open');
    });
}

// Light-dismiss fallback untuk <dialog> tanpa atribut closedby="any"
if (typeof HTMLDialogElement !== 'undefined' && !('closedBy' in HTMLDialogElement.prototype)) {
    document.addEventListener('click', (event) => {
        const dialog = event.target;
        if (!(dialog instanceof HTMLDialogElement) || !dialog.open || dialog.getAttribute('closedby') !== 'any') {
            return;
        }
        if (event.detail === 0) {
            return;
        }
        const rect = dialog.getBoundingClientRect();
        const clickedInside =
            rect.top <= event.clientY &&
            event.clientY <= rect.top + rect.height &&
            rect.left <= event.clientX &&
            event.clientX <= rect.left + rect.width;

        if (!clickedInside) {
            dialog.close();
        }
    });
}

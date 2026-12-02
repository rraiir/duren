// Light-dismiss fallback untuk browser tanpa dukungan atribut closedby="any"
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

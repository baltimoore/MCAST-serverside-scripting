function openModal(modal, trigger) {
    const backdrop = modal.closest('.modal-backdrop');
    if (!backdrop) return;

    backdrop.hidden = false;
    modal._previouslyFocused = trigger ?? document.activeElement;
    modal.focus();
}

document.openModal = openModal;

function closeModal(modal) {
    const backdrop = modal.closest('.modal-backdrop');
    if (!backdrop || backdrop.hidden) return;

    backdrop.hidden = true;
    modal._previouslyFocused?.focus();
}

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;

    const openBackdrop = [...document.querySelectorAll('.modal-backdrop')]
        .find((backdrop) => !backdrop.hidden);

    closeModal(openBackdrop?.querySelector('section.modal'));
});

document.addEventListener('click', (event) => {
    const closeButton = event.target.closest('[data-modal-close]');
    if (!closeButton) return;

    closeModal(closeButton);
});


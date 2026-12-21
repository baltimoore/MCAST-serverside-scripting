function openModal(modal, trigger) {
    const backdrop = modal.closest('.modal-backdrop');
    if (!backdrop) return;

    backdrop.hidden = false;
    modal._previouslyFocused = trigger ?? document.activeElement;
    modal.focus();
}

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

document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const modal = document.querySelector(trigger.dataset.modalOpen);
        openModal(modal, trigger);
    });
});

document.querySelectorAll('[data-modal-close]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        closeModal(trigger);
    });
});

const modalStack = [];

function openModal(modal, trigger) {
    const backdrop = modal.closest('.modal-backdrop');
    if (!backdrop) return;

    backdrop.hidden = false;
    modal._previouslyFocused = trigger ?? document.activeElement;
    modal.focus();

    modalStack.push(modal);
}

function closeModal(modal) {
    const backdrop = modal.closest('.modal-backdrop');
    if (!backdrop || backdrop.hidden) return;

    backdrop.hidden = true;
    modal._previouslyFocused?.focus();
}

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;

    // user pressed escape; we assume they want to close
    if (! modalStack.length) return;

    const topModal = modalStack.pop();
    closeModal(topModal);
});

// assign modal opening actions
document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const modal = document.querySelector(trigger.dataset.modalOpen);
        openModal(modal, trigger);
    });
});

// assign modal closing actions
document.querySelectorAll('[data-modal-close]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        closeModal(trigger);
    });
});

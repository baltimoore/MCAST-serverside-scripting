document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const modal = document.querySelector(trigger.dataset.modalOpen);

        document.openModal(modal, trigger);
    });
});

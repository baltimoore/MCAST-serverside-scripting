document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const modal = document.querySelector(trigger.dataset.modalOpen);

        modal.querySelector('.modal-title').textContent =
            trigger.dataset.taskTitle;
        modal.querySelector('.content p').textContent =
            trigger.dataset.taskDesc ?? '[description is not set]';

        document.openModal(modal, trigger);
    });
});

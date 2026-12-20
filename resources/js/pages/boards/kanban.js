document.querySelectorAll('[data-modal-open="#task-info-modal"]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const modal = document.querySelector(trigger.dataset.modalOpen);

        modal.querySelector('.modal-title').textContent =
            trigger.dataset.taskTitle;
        modal.querySelector('.content p').textContent =
            trigger.dataset.taskDesc ?? '[description is not set]';
    });
});

document.querySelectorAll('[data-modal-open="#task-create-modal"]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const modal = document.querySelector(trigger.dataset.modalOpen);
        const colId = trigger.dataset.newTaskCol;

        modal.querySelector('#new-task-column').value = colId;
    });
});

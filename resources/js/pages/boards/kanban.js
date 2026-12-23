// Display task info within the modal
document.querySelectorAll('[data-modal-open="#task-info-modal"]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const modal = document.querySelector(trigger.dataset.modalOpen);

        //populate the card
        modal.querySelector('.modal-title').textContent =
            trigger.dataset.taskTitle;
        modal.querySelector('.content p').textContent =
            trigger.dataset.taskDesc ?? '[description is not set]';

        // copy dataset to the edit modal popup
        const editBtn = modal.querySelector('[data-modal-open="#task-edit-modal"]');
        editBtn.dataset.taskId = trigger.dataset.taskId;
        editBtn.dataset.taskTitle = trigger.dataset.taskTitle;
        editBtn.dataset.taskDesc = trigger.dataset.taskDesc;
        editBtn.dataset.taskColId = trigger.dataset.taskColId;

        const delIdField = modal.querySelector('[name="objId"]');
        delIdField.value = trigger.dataset.taskId;
    });
});

// prefill task edit form
document.querySelectorAll('[data-modal-open="#task-edit-modal"]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const modal = document.querySelector(trigger.dataset.modalOpen);

        modal.querySelector('input[name="id"]').value =
            trigger.dataset.taskId;
        modal.querySelector('input[name="title"]').value =
            trigger.dataset.taskTitle
        modal.querySelector('textarea[name="description"]').value =
            trigger.dataset.taskDesc;
        modal.querySelector('select[name="column_id"]').value =
            trigger.dataset.taskColId;
    });
});

// prefill task create form with col
document.querySelectorAll('[data-modal-open="#task-create-modal"]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const modal = document.querySelector(trigger.dataset.modalOpen);
        const colId = trigger.dataset.newTaskCol;

        modal.querySelector('#new-task-column').value = colId;
    });
});

// manage (semi)live creation of tasks
document.querySelector('#task-create-modal form').addEventListener('submit', async function (event) {
    event.preventDefault();

    const form = event.currentTarget;
    const errorBox = form.querySelector('.notification.no');
    errorBox.hidden = true;
    errorBox.textContent = '';

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (response.ok) {
            // allow the redirect issued by Laravel
            window.location.assign(response.url);
            return;
        }

        // we had an error???
        errorBox.hidden = false;

        if (response.status === 404) {
            // board and/or column id was not found
            errorBox.textContent = 'Please select a valid column.';
            return;
        }

        if (response.status === 422) {
            // there was an error in inputs
            const data = await response.json();
            errorBox.textContent = Object.values(data.errors).flat().join(' ');
            return;
        }

        errorBox.textContent = 'Could not create the board. Please try again.';
    } catch {
        errorBox.hidden = false;
        errorBox.textContent = 'A network error occurred. Please try again.';
    }
});

// manage (semi)live editing of tasks
document.querySelector('#task-edit-modal form').addEventListener('submit', async function (event) {
    event.preventDefault();

    const form = event.currentTarget;
    const errorBox = form.querySelector('.notification.no');
    errorBox.hidden = true;
    errorBox.textContent = '';

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (response.ok) {
            // allow the redirect issued by Laravel
            window.location.assign(response.url);
            return;
        }

        // we had an error???
        errorBox.hidden = false;

        if (response.status === 404) {
            // board and/or column and/or og task was not found
            errorBox.textContent = 'Please refresh the page and try again.';
            return;
        }

        if (response.status === 422) {
            // there was an error in inputs
            const data = await response.json();
            errorBox.textContent = Object.values(data.errors).flat().join(' ');
            return;
        }

        errorBox.textContent = 'Could not create the board. Please try again.';
    } catch {
        errorBox.hidden = false;
        errorBox.textContent = 'A network error occurred. Please try again.';
    }
});

// manage drag-and-drop reordering of cols
document.querySelectorAll('.col[data-col-id]').forEach((column) => {
    const boardId = document.querySelector('.container.col-collection').dataset.boardId;

    new Sortable(column, {
        group: 'board-tasks',
        draggable: '.card[data-task-id]', // we can move these elements
        filter: '[data-modal-open="#task-create-modal"]', // we CAN'T move these elements
        animation: 150,

        onEnd: async (evt) => {
            const taskId = evt.item.dataset.taskId;
            const colId = evt.to.dataset.colId;
            const order = evt.newDraggableIndex;

            if (!taskId || !colId || order == null) return;

            try {
                const response = await fetch('/boards/' + boardId + '/tasks/reorder', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document
                            .querySelector('meta[name="csrf-token"]')
                            .content,
                    },
                    body: JSON.stringify({
                        id: taskId,
                        order,
                        column_id: colId,
                    }),
                });

                if (!response.ok) {
                    const details = await response.json();
                    console.error('Reorder failed:', response.status, details);
                    throw new Error('Could not save task position');
                }

                evt.item.dataset.taskColId = colId;
            } catch (error) {
                console.error(error);
                // window.location.reload(); // restore the server's saved order
            }
        },
    });
});

// manage deletion of cards
document.querySelector('#task-info-modal .btn.delete').addEventListener('click', async function (event) {
    // even though all of them are regular buttons, doesn't hurt
    event.preventDefault();

    if (! confirm(`Are you certain you want to delete this card?`))
        return;

    const form = document.getElementById('task-delete-form');
    const response = form.requestSubmit();

    if (response.ok || response.status == 204) {
        // successfully deleted, allow the redirect issued by Laravel
        window.location.assign(response.url);
        return;
    }

    // we had an error???
    console.log(response.json());
});

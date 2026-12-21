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

document.querySelector('#task-create-modal form').addEventListener('submit', async function (event) {
    event.preventDefault();

    const form = event.currentTarget;
    const errorBox = form.querySelector('.errors');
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

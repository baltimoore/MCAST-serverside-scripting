document.querySelectorAll('[data-modal-open="#col-create-modal"]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const modal = document.querySelector(trigger.dataset.modalOpen);
        const errorBox = modal.querySelector('.errors');
        errorBox.hidden = true;

        modal.querySelector('input[name="order"]').value =
            trigger.dataset.colOrder;
    });
});

document.querySelector('#col-create-modal form').addEventListener('submit', async function (event) {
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

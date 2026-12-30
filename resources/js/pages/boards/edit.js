// set the new col's order
document.querySelectorAll('[data-modal-open="#col-create-modal"]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const modal = document.querySelector(trigger.dataset.modalOpen);
        const errorBox = modal.querySelector('.notification.no');
        errorBox.hidden = true;

        modal.querySelector('input[name="order"]').value =
            trigger.dataset.colOrder;
    });
});

// manage (semi)live editing of new col creation
document.querySelector('#col-create-modal form').addEventListener('submit', async function (event) {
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

// manage col swapping
document.querySelectorAll('.col-ctrl .btn[data-col-switch]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const colThis = trigger.closest('.col:not(.col-0)');
        if (colThis == null) {
            // no switch can happen; ignore
            return;
        }

        // not the best way to grab it, but eh
        const colNext = colThis.nextElementSibling;
        if (colNext == null) {
            // no switch can happen; ignore
            return;
        }

        // swap cols visually
        const container = colThis.parentNode;
        container.insertBefore(colNext,colThis);

        // update the col order data
        const orderThis = colThis.querySelector('[name^="col["][name$="[order]"]');
        const orderNext = colNext.querySelector('[name^="col["][name$="[order]"]');
        let orderTemp = orderThis.value;
        orderThis.value = orderNext.value;
        orderNext.value = orderTemp;
    });
});

// link deletion buttons
document.querySelectorAll('.btn.delete').forEach((trigger) => {
    trigger.addEventListener('click', async function (event) {
        // even though all of them are regular buttons, doesn't hurt
        event.preventDefault();

        const objName = trigger.dataset.deleteName;
        const objId = trigger.dataset.deleteId;

        if (! confirm(`Are you certain you want to delete this ${objName}?`))
            return;

        const form = document.getElementById('form-delete');
        form.querySelector('[name="objName"]').value = objName;
        form.querySelector('[name="objId"]').value = objId;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (response.ok || response.status == 204) {
                // successfully deleted, allow the redirect issued by Laravel
                window.location.assign(response.url);
                return;
            }

            // we had an error???
            console.log(response.json());
        } catch (error) {
            console.log(error);
        }
    });
});

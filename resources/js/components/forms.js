function showFormErrors(form, errors) {
    const errorBox = form.querySelector('.notification');
    if (!errorBox) return;

    const messages = Object.values(errors).flat();
    errorBox.innerHTML = messages.map(msg => `<li>${msg}</li>`).join('');
    errorBox.hidden = false;
}

function clearFormErrors(form) {
    const errorBox = form.querySelector('.notification');
    if (!errorBox) return;

    errorBox.innerHTML = '';
    errorBox.hidden = true;
}

function getLaravelSubmitMethod(form) {
    const spoof = form.querySelector('input[name="_method"]');
    return (spoof ? spoof.value : form.method).toLowerCase();
}

function handleAjaxForm(form) {
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearFormErrors(form);

        const formData = new FormData(form);
        const method = getLaravelSubmitMethod(form);

        axios({
            method: method,
            url: form.action,
            data: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (response.data.message) {
                sessionStorage.setItem('notification', response.data.message);
            }
            window.location.href = response.data.redirect;
        })
        .catch(error => {
            if (error.response && error.response.status == 422) {
                const errorMsgs = error.response.data.errors;
                showFormErrors(form, errorMsgs);
            }
            else {
                // not a form validation error
                showFormErrors(form, ["Something went wrong. Try again later"]);
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const flashMessage = sessionStorage.getItem('notification');
    const flashContainer = document.getElementById('flash-message');

    // display the flash message (if we had any)
    if (flashMessage) {
        flashContainer.hidden = false;
        flashContainer.classList.add('yes');
        flashContainer.innerHTML = flashMessage;

        sessionStorage.removeItem('notification');
    }

    document.querySelectorAll('form[data-ajax]').forEach(handleAjaxForm);
});

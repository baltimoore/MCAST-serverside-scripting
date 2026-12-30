// hides error boxes when opening
document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const modal = document.querySelector(trigger.dataset.modalOpen);
        const errorBox = modal.querySelector('.notification');
        errorBox.hidden = true;
    });
});

document.querySelectorAll('[data-confirm]').forEach((button) => {
    button.addEventListener('click', (event) => {
        if (!confirm(button.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

const requiredFields = document.querySelectorAll('[data-required]');
requiredFields.forEach((field) => {
    field.addEventListener('blur', () => {
        if (!field.value.trim()) {
            field.classList.add('input-error');
        } else {
            field.classList.remove('input-error');
        }
    });
});

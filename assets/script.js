const validateForm = (form) => {
    const requiredFields = form.querySelectorAll('[data-required="true"]');
    let valid = true;

    requiredFields.forEach((field) => {
        const errorEl = field.parentElement.querySelector('.field-error');
        if (!field.value.trim()) {
            valid = false;
            if (errorEl) {
                errorEl.textContent = 'This field is required.';
            }
        } else if (field.type === 'email') {
            const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!pattern.test(field.value)) {
                valid = false;
                if (errorEl) {
                    errorEl.textContent = 'Please enter a valid email.';
                }
            } else if (errorEl) {
                errorEl.textContent = '';
            }
        } else if (errorEl) {
            errorEl.textContent = '';
        }
    });

    return valid;
};

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[data-validate="true"]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!validateForm(form)) {
                event.preventDefault();
            }
        });
    });
});

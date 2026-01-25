const formValidators = {
    register: (form) => {
        const required = ['full_name', 'age', 'gender', 'blood_group', 'contact_number', 'email', 'password', 'city', 'last_donation_date'];
        return validateRequired(form, required);
    },
    login: (form) => {
        const required = ['email', 'password'];
        return validateRequired(form, required);
    },
    adminAdd: (form) => {
        const required = ['full_name', 'age', 'gender', 'blood_group', 'contact_number', 'email', 'city'];
        return validateRequired(form, required);
    },
    adminEdit: (form) => {
        const required = ['full_name', 'age', 'gender', 'blood_group', 'contact_number', 'email', 'city'];
        return validateRequired(form, required);
    }
};

const validateRequired = (form, fields) => {
    let valid = true;
    fields.forEach((field) => {
        const input = form.querySelector(`[name="${field}"]`);
        if (!input) return;
        if (!input.value.trim()) {
            input.classList.add('error');
            valid = false;
        } else {
            input.classList.remove('error');
        }
    });

    const emailInput = form.querySelector('[name="email"]');
    if (emailInput) {
        const emailValue = emailInput.value.trim();
        const emailRegex = /^[^@\s]+@[^@\s]+\.[^@\s]+$/;
        if (emailValue && !emailRegex.test(emailValue)) {
            emailInput.classList.add('error');
            valid = false;
        }
    }

    return valid;
};

const formHandler = (formId, validatorKey) => {
    const form = document.getElementById(formId);
    if (!form) return;

    form.addEventListener('submit', (event) => {
        const validator = formValidators[validatorKey];
        if (validator && !validator(form)) {
            event.preventDefault();
            alert('Please fill all required fields with valid information.');
        }
    });
};

formHandler('register-form', 'register');
formHandler('login-form', 'login');
formHandler('admin-add-form', 'adminAdd');
formHandler('admin-edit-form', 'adminEdit');

const searchForm = document.getElementById('search-form');
const searchResults = document.getElementById('search-results');

if (searchForm && searchResults) {
    searchForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const formData = new FormData(searchForm);
        const params = new URLSearchParams(formData);

        searchResults.innerHTML = '<tr><td colspan="6">Searching...</td></tr>';

        try {
            const response = await fetch(`search_api.php?${params.toString()}`);
            const data = await response.json();

            if (!data.length) {
                searchResults.innerHTML = '<tr><td colspan="6">No donors found.</td></tr>';
                return;
            }

            searchResults.innerHTML = data.map((donor) => (
                `<tr>
                    <td>${donor.full_name}</td>
                    <td>${donor.age}</td>
                    <td>${donor.gender}</td>
                    <td><span class="badge">${donor.blood_group}</span></td>
                    <td>${donor.contact_number}</td>
                    <td>${donor.city}</td>
                </tr>`
            )).join('');
        } catch (error) {
            console.error(error);
            searchResults.innerHTML = '<tr><td colspan="6">Unable to load results.</td></tr>';
        }
    });
}

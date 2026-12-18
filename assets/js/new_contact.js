const contactForm = document.getElementById('new-contact-form');
const formMessage = document.getElementById('form-message');

const REQUIRED_MESSAGES = {
    title: 'Please select a title.',
    firstname: 'Please enter the contact first name.',
    lastname: 'Please enter the contact last name.',
    email: 'Please enter an email address.',
    telephone: 'Please enter a telephone number.',
    type: 'Please select a contact type.',
    assigned_to: 'Please select a user to assign this contact to.'
};

const EMAIL_PATTERN =
    /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)+$/;
const PHONE_PATTERN = /^[0-9+().\s-]{7,30}$/;

function getErrorElement(input) {
    const group = input.closest('.form-group');
    if (!group) return null;
    return group.querySelector('.field-error');
}

function setFieldError(input, message) {
    const errorEl = getErrorElement(input);
    input.classList.add('is-invalid');
    input.setAttribute('aria-invalid', 'true');

    if (errorEl) {
        errorEl.textContent = message;
        errorEl.hidden = false;
        input.setAttribute('aria-describedby', errorEl.id);
    }
}

function clearFieldError(input) {
    const errorEl = getErrorElement(input);
    input.classList.remove('is-invalid');
    input.removeAttribute('aria-invalid');
    input.removeAttribute('aria-describedby');

    if (errorEl) {
        errorEl.textContent = '';
        errorEl.hidden = true;
    }
}

function validateField(input) {
    const name = input.name;
    const value = input.value.trim();

    if (REQUIRED_MESSAGES[name] && value === '') {
        setFieldError(input, REQUIRED_MESSAGES[name]);
        return false;
    }

    if (name === 'email' && value !== '' && !EMAIL_PATTERN.test(value)) {
        setFieldError(
            input,
            'Please enter a valid email address, e.g. name@example.com.'
        );
        return false;
    }

    if (name === 'telephone' && value !== '') {
        const digitCount = value.replace(/[^0-9]/g, '').length;
        if (!PHONE_PATTERN.test(value) || digitCount < 7) {
            setFieldError(
                input,
                'Please enter a valid telephone number with at least 7 digits.'
            );
            return false;
        }
    }

    clearFieldError(input);
    return true;
}

function mapServerErrorToField(message) {
    const text = (message || '').toLowerCase();
    if (text.includes('email')) return contactForm.elements.email;
    if (text.includes('telephone') || text.includes('phone')) return contactForm.elements.telephone;
    if (text.includes('title')) return contactForm.elements.title;
    if (text.includes('type')) return contactForm.elements.type;
    if (text.includes('user') || text.includes('assigned')) return contactForm.elements.assigned_to;
    if (text.includes('first name')) return contactForm.elements.firstname;
    if (text.includes('last name')) return contactForm.elements.lastname;
    return null;
}

Object.keys(REQUIRED_MESSAGES).forEach((fieldName) => {
    const input = contactForm.elements[fieldName];
    if (!input) return;

    input.addEventListener('blur', () => validateField(input));
    input.addEventListener('change', () => validateField(input));
    input.addEventListener('input', () => {
        if (input.classList.contains('is-invalid') || input.value.trim() !== '') {
            validateField(input);
        }
    });
});

contactForm.addEventListener('submit', async (event) => {
    event.preventDefault();

    formMessage.textContent = '';
    formMessage.classList.remove('error', 'success');

    let firstInvalidField = null;

    Object.keys(REQUIRED_MESSAGES).forEach((fieldName) => {
        const input = contactForm.elements[fieldName];
        if (input && !validateField(input) && !firstInvalidField) {
            firstInvalidField = input;
        }
    });

    if (firstInvalidField) {
        firstInvalidField.focus();
        return;
    }

    const submitButton = contactForm.querySelector('button[type="submit"]');
    const originalText = submitButton.textContent;
    submitButton.disabled = true;
    submitButton.textContent = 'Saving...';

    try {
        const response = await fetch('../api/create_contact.php', {
            method: 'POST',
            body: new FormData(contactForm)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            const msg = result.message || 'Unable to save contact.';
            const targetField = mapServerErrorToField(msg);

            if (targetField) {
                setFieldError(targetField, msg);
                targetField.focus();
            } else {
                formMessage.textContent = msg;
                formMessage.classList.add('error');
                formMessage.focus();
            }
            return;
        }

        contactForm.reset();
        Object.keys(REQUIRED_MESSAGES).forEach((fieldName) => {
            const input = contactForm.elements[fieldName];
            if (input) clearFieldError(input);
        });

        formMessage.textContent = result.message || 'Contact created successfully!';
        formMessage.classList.add('success');
        formMessage.focus();
    } catch (error) {
        formMessage.textContent = 'Something went wrong. Please try again.';
        formMessage.classList.add('error');
        formMessage.focus();
    } finally {
        submitButton.disabled = false;
        submitButton.textContent = originalText;
    }
});

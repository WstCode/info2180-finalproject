const contactInformation = document.getElementById('contact-information');
const contactActions = document.getElementById('contact-actions');
const detailsMessage = document.getElementById('details-message');
const contactType = document.getElementById('contact-type');

async function loadContact() {
    try {
        const response = await fetch(
            `../api/get_contact.php?id=${encodeURIComponent(contactId)}`
        );
        const result = await response.json();

        if (!response.ok || !result.success) {
            contactInformation.textContent = result.message || 'Unable to load contact.';
            return;
        }

        const contact = result.contact;
        const fullName = [contact.title, contact.firstname, contact.lastname]
            .filter(Boolean)
            .join(' ');

        document.getElementById('contact-name').textContent = fullName || 'Unnamed Contact';
        document.getElementById('contact-email').textContent = contact.email || '';

        const initials = `${(contact.firstname || '').charAt(0)}${(contact.lastname || '').charAt(0)}`.toUpperCase();
        document.getElementById('contact-avatar').textContent = initials || '?';

        const typeBadge = document.getElementById('contact-type-badge');
        typeBadge.textContent = contact.type || 'Unknown';
        typeBadge.className = 'type-badge';
        if (contact.type === 'Support') {
            typeBadge.classList.add('support');
        }

        const fields = [
            ['Title', contact.title],
            ['First Name', contact.firstname],
            ['Last Name', contact.lastname],
            ['Email Address', contact.email],
            ['Telephone', contact.telephone],
            ['Company', contact.company],
            ['Contact Type', contact.type],
            ['Date Created', contact.created_at],
            ['Created By', `${contact.creator_firstname || ''} ${contact.creator_lastname || ''}`.trim()],
            ['Last Updated', contact.updated_at],
            ['Assigned To', `${contact.assigned_firstname || ''} ${contact.assigned_lastname || ''}`.trim()]
        ];

        contactInformation.replaceChildren();

        fields.forEach(([label, value]) => {
            const item = document.createElement('div');
            item.className = 'information-item';

            const heading = document.createElement('span');
            heading.textContent = label;

            const content = document.createElement('strong');
            content.textContent = value || 'N/A';

            item.appendChild(heading);
            item.appendChild(content);
            contactInformation.appendChild(item);
        });

        contactType.value = contact.type;
        contactActions.hidden = false;
    } catch (error) {
        contactInformation.textContent = 'Unable to load contact information. Please try again.';
    }
}

document.getElementById('assign-button').addEventListener('click', async () => {
    await updateContact('../api/assign_to_me.php', {});
});

document.getElementById('update-type-button').addEventListener('click', async () => {
    await updateContact('../api/update_contact_type.php', {
        type: contactType.value
    });
});

async function updateContact(url, additionalData) {
    const formData = new FormData();
    formData.append('id', contactId);
    formData.append('csrf_token', csrfToken);

    Object.entries(additionalData).forEach(([key, value]) => {
        formData.append(key, value);
    });

    detailsMessage.textContent = '';
    detailsMessage.classList.remove('error');

    try {
        const response = await fetch(url, {
            method: 'POST',
            body: formData
        });
        const result = await response.json();

        detailsMessage.textContent = result.message;

        if (!response.ok || !result.success) {
            detailsMessage.classList.add('error');
        } else {
            await loadContact();
        }
    } catch (error) {
        detailsMessage.textContent = 'Something went wrong. Please try again.';
        detailsMessage.classList.add('error');
    }
}

loadContact();

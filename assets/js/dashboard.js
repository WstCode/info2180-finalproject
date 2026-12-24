document.addEventListener('DOMContentLoaded', function () {

    const tableBody = document.getElementById('contacts-table-body');
    const filterButtons = document.querySelectorAll('.filter-button');
    const message = document.getElementById('dashboard-message');

    // Load contacts from the database using AJAX.
    function loadContacts(filter = 'all') {

        tableBody.innerHTML = `
            <tr>
                <td colspan="5">Loading contacts...</td>
            </tr>
        `;

        message.textContent = '';

        fetch(`api/get_contacts.php?filter=${encodeURIComponent(filter)}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Unable to load contacts.');
                }
                return response.json();
            })
            .then(data => {

                if (!data.success) {
                    throw new Error(data.message || 'Unable to load contacts.');
                }

                tableBody.innerHTML = '';

                if (data.contacts.length === 0) {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="5">No contacts found.</td>
                        </tr>
                    `;
                    return;
                }

                data.contacts.forEach(contact => {

                    const row = document.createElement('tr');

                    const nameCell = document.createElement('td');
                    nameCell.textContent =
                        `${contact.title} ${contact.firstname} ${contact.lastname}`;

                    const emailCell = document.createElement('td');
                    emailCell.textContent = contact.email;

                    const companyCell = document.createElement('td');
                    companyCell.textContent = contact.company || '—';

                    const typeCell = document.createElement('td');
                    typeCell.textContent = contact.type;

                    const actionCell = document.createElement('td');
                    const viewLink = document.createElement('a');

                    viewLink.textContent = 'View';
                    viewLink.href = `pages/contact_details.php?id=${encodeURIComponent(contact.id)}`;

                    actionCell.appendChild(viewLink);

                    row.appendChild(nameCell);
                    row.appendChild(emailCell);
                    row.appendChild(companyCell);
                    row.appendChild(typeCell);
                    row.appendChild(actionCell);

                    tableBody.appendChild(row);
                });

            })
            .catch(error => {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5">Unable to load contacts.</td>
                    </tr>
                `;
                message.textContent = error.message;
            });
    }

    // Handle dashboard filter buttons.
    filterButtons.forEach(button => {

        button.addEventListener('click', function () {

            filterButtons.forEach(item => {
                item.classList.remove('active');
            });

            this.classList.add('active');

            loadContacts(this.dataset.filter);

        });

    });

    // Load all contacts when the dashboard first opens.
    loadContacts();

});
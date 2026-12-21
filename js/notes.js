
document.addEventListener('DOMContentLoaded', function () {

    const noteForm = document.getElementById('note-form');
    const notesList = document.getElementById('notes-list');
    const noteComment = document.getElementById('note-comment');
    const contactId = document.getElementById('contact-id');
    const csrfToken = document.getElementById('csrf-token');
    const message = document.getElementById('note-message');
    const addButton = document.getElementById('add-note-btn');
    const updatedAt = document.getElementById('contact-updated');

    // Stop if Notes section is unavailable
    if (!noteForm || !notesList) {
        return;
    }

    // Create and display an individual note
    function displayNote(note, newestFirst = false) {

        const noteCard = document.createElement('div');
        noteCard.className = 'note-card';

        // Author's name
        const author = document.createElement('h4');
        author.textContent = note.firstname + ' ' + note.lastname;

        // Note comment
        const comment = document.createElement('p');
        comment.textContent = note.comment;

        // Date created
        const date = document.createElement('small');

        const createdDate = new Date(
            note.created_at.replace(' ', 'T')
        );

        date.textContent = isNaN(createdDate.getTime())
            ? note.created_at
            : createdDate.toLocaleString();

        noteCard.appendChild(author);
        noteCard.appendChild(comment);
        noteCard.appendChild(date);

        // Display newest notes first
        if (newestFirst && notesList.firstChild) {
            notesList.insertBefore(noteCard, notesList.firstChild);
        } else {
            notesList.appendChild(noteCard);
        }
    }

    // Load existing notes
    async function loadNotes() {

        notesList.textContent = 'Loading notes...';

        try {

            const response = await fetch(
                `api/get-notes.php?contact_id=${encodeURIComponent(contactId.value)}`
            );

            let result;

            try {
                result = await response.json();
            } catch (error) {
                throw new Error('The server returned an invalid response.');
            }

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'Unable to load notes.'
                );
            }

            notesList.replaceChildren();

            if (result.notes.length === 0) {
                notesList.textContent =
                    'No notes have been added yet.';
                return;
            }

            result.notes.forEach(function (note) {
                displayNote(note);
            });

        } catch (error) {

            notesList.textContent = error.message;

        }
    }

    // Submit a new note using AJAX
    noteForm.addEventListener('submit', async function (event) {

        event.preventDefault();

        const comment = noteComment.value.trim();

        // Validate empty notes
        if (!comment) {
            message.textContent = 'Please enter a note.';
            return;
        }

        addButton.disabled = true;
        message.textContent = 'Saving note...';

        try {

            const response = await fetch(
                'api/add-note.php',
                {
                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json'
                    },

                    body: JSON.stringify({
                        contact_id: contactId.value,
                        comment: comment,
                        csrf_token: csrfToken.value
                    })
                }
            );

            let result;

            try {
                result = await response.json();
            } catch (error) {
                throw new Error('The server returned an invalid response.');
            }

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'Unable to save note.'
                );
            }

            // Remove the empty message
            notesList.replaceChildren();

            // Display the new note immediately
            displayNote(result.note, true);

            // Clear the textarea
            noteComment.value = '';

            // Show success message
            message.textContent = result.message;

            // Update last modified timestamp
            if (updatedAt && result.updated_at) {
                updatedAt.textContent = result.updated_at;
            }

        } catch (error) {

            message.textContent = error.message;

        } finally {

            addButton.disabled = false;

        }

    });

    // Load notes when the page opens
    loadNotes();

});

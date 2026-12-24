
<?php

require_once __DIR__ . '/config/bootstrap.php';

// Get the contact ID from the URL
$contactId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$contactId || $contactId < 1) {
    http_response_code(400);
    exit('Invalid contact ID.');
}

// Retrieve contact information
$stmt = $pdo->prepare("
    SELECT
        contacts.*,
        creator.firstname AS creator_firstname,
        creator.lastname AS creator_lastname,
        assigned.firstname AS assigned_firstname,
        assigned.lastname AS assigned_lastname

    FROM contacts

    INNER JOIN users AS creator
        ON contacts.created_by = creator.id

    LEFT JOIN users AS assigned
        ON contacts.assigned_to = assigned.id

    WHERE contacts.id = ?
");

$stmt->execute([$contactId]);

$contact = $stmt->fetch();

if (!$contact) {
    http_response_code(404);
    exit('Contact not found.');
}

function escape($value) {
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Contact Details | Dolphin CRM</title>

    <link rel="stylesheet" href="css/styles.css">

</head>

<body>

<header class="topbar">
    <h1>Dolphin CRM</h1>

    <a href="logout.php" class="logout-link">Logout</a>
</header>

<main class="container">

    <!-- Contact Information -->

    <section class="contact-card">

        <h2>
            <?= escape($contact['title']) ?>
            <?= escape($contact['firstname']) ?>
            <?= escape($contact['lastname']) ?>
        </h2>

        <p>
            <strong>Email:</strong>
            <?= escape($contact['email']) ?>
        </p>

        <p>
            <strong>Telephone:</strong>
            <?= escape($contact['telephone']) ?>
        </p>

        <p>
            <strong>Company:</strong>
            <?= escape($contact['company']) ?>
        </p>

        <p>
            <strong>Contact Type:</strong>
            <?= escape($contact['type']) ?>
        </p>

        <p>
            <strong>Created By:</strong>
            <?= escape($contact['creator_firstname']) ?>
            <?= escape($contact['creator_lastname']) ?>
        </p>

        <p>
            <strong>Assigned To:</strong>

            <?= escape(
                trim(
                    ($contact['assigned_firstname'] ?? '') . ' ' .
                    ($contact['assigned_lastname'] ?? '')
                ) ?: 'Unassigned'
            ) ?>

        </p>

        <p>
            <strong>Date Created:</strong>
            <?= escape($contact['created_at']) ?>
        </p>

        <p>
            <strong>Last Updated:</strong>
            <span id="contact-updated">
                <?= escape($contact['updated_at']) ?>
            </span>
        </p>

    </section>


    <!-- NOTES SECTION -->

    <section class="notes-section">

        <div class="notes-header">

            <div>
                <h2>Notes</h2>

                <p>
                    Record and review interactions with this contact.
                </p>
            </div>

        </div>


        <!-- Existing Notes -->

        <div id="notes-list" aria-live="polite">
            Loading notes...
        </div>


        <!-- Add New Note -->

        <div class="add-note">

            <h3>Add a Note</h3>

            <form id="note-form">

                <input
                    type="hidden"
                    id="contact-id"
                    value="<?= escape($contact['id']) ?>"
                >

                <input
                    type="hidden"
                    id="csrf-token"
                    value="<?= escape($_SESSION['csrf_token']) ?>"
                >

                <label for="note-comment">
                    Note
                </label>

                <textarea
                    id="note-comment"
                    name="comment"
                    placeholder="Enter details about the interaction..."
                    maxlength="5000"
                    required
                ></textarea>

                <button
                    type="submit"
                    id="add-note-btn"
                >
                    Add Note
                </button>

            </form>

            <p
                id="note-message"
                role="status"
                aria-live="polite"
            ></p>

        </div>

    </section>

</main>

<script src="js/notes.js" defer></script>

</body>
</html>

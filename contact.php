
<?php

require_once __DIR__ . '/config/bootstrap.php';

// Make sure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Validate the contact ID from the URL
$contactId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$contactId || $contactId <= 0) {
    http_response_code(400);
    exit('Invalid contact ID.');
}

// Retrieve contact details
try {

    $sql = "
        SELECT
            c.id,
            c.firstname,
            c.lastname,
            c.email,
            c.company,
            c.telephone,
            c.type,
            c.created_at,
            c.updated_at,
            creator.firstname AS creator_firstname,
            creator.lastname AS creator_lastname,
            assigned.firstname AS assigned_firstname,
            assigned.lastname AS assigned_lastname
        FROM contacts c
        LEFT JOIN users creator
            ON c.created_by = creator.id
        LEFT JOIN users assigned
            ON c.assigned_to = assigned.id
        WHERE c.id = :contact_id
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':contact_id' => $contactId
    ]);

    $contact = $stmt->fetch();

    // Check whether the contact exists
    if (!$contact) {
        http_response_code(404);
        exit('Contact not found.');
    }

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);
    exit('Unable to retrieve contact details.');

}

// Prepare safe output
function escape($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$creatorName = trim(
    ($contact['creator_firstname'] ?? '') . ' ' .
    ($contact['creator_lastname'] ?? '')
);

$assignedName = trim(
    ($contact['assigned_firstname'] ?? '') . ' ' .
    ($contact['assigned_lastname'] ?? '')
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Details | Dolphin CRM</title>

    <link rel="stylesheet" href="css/styles.css">

    <script src="js/notes.js" defer></script>

</head>

<body>

    <!-- Header -->
    <header class="topbar">

        <div class="container">

            <h1>Dolphin CRM</h1>

            <nav>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout</a>
            </nav>

        </div>

    </header>


    <main class="container">

        <!-- Contact Information -->
        <section class="contact-details">

            <h2>
                <?php
                echo escape(
                    $contact['firstname'] . ' ' . $contact['lastname']
                );
                ?>
            </h2>

            <p>
                <strong>Email:</strong>
                <?php echo escape($contact['email']); ?>
            </p>

            <p>
                <strong>Company:</strong>
                <?php echo escape($contact['company']); ?>
            </p>

            <p>
                <strong>Telephone:</strong>
                <?php echo escape($contact['telephone']); ?>
            </p>

            <p>
                <strong>Contact Type:</strong>
                <?php echo escape($contact['type']); ?>
            </p>

            <p>
                <strong>Created By:</strong>
                <?php echo escape($creatorName ?: 'Not available'); ?>
            </p>

            <p>
                <strong>Assigned To:</strong>
                <?php echo escape($assignedName ?: 'Unassigned'); ?>
            </p>

            <p>
                <strong>Date Created:</strong>
                <?php echo escape($contact['created_at']); ?>
            </p>

            <p>
                <strong>Last Updated:</strong>

                <span id="contact-updated">
                    <?php echo escape($contact['updated_at']); ?>
                </span>

            </p>

        </section>


        <!-- Notes Section -->
        <section class="notes-section">

            <h2>Notes</h2>

            <!-- Existing notes will be loaded using AJAX -->
            <div id="notes-list">

                Loading notes...

            </div>


            <!-- Add Note Form -->
            <h3>Add a Note</h3>

            <form id="note-form">

                <!-- Contact ID -->
                <input
                    type="hidden"
                    id="contact-id"
                    value="<?php echo escape($contact['id']); ?>"
                >

                <!-- CSRF Token -->
                <input
                    type="hidden"
                    id="csrf-token"
                    value="<?php echo escape($_SESSION['csrf_token']); ?>"
                >

                <!-- Note Comment -->
                <div class="form-group">

                    <label for="note-comment">
                        Enter Note
                    </label>

                    <textarea
                        id="note-comment"
                        name="comment"
                        rows="5"
                        maxlength="5000"
                        placeholder="Write your note here..."
                        required
                    ></textarea>

                </div>


                <!-- Feedback Message -->
                <p id="note-message" role="status" aria-live="polite"></p>


                <!-- Submit Button -->
                <button type="submit" id="add-note-btn">
                    Add Note
                </button>

            </form>

        </section>

    </main>

</body>

</html>

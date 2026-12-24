
<?php
require_once __DIR__ . '/../session.php';
require_once __DIR__ . '/../db_config.php';

requireLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    exit('Invalid contact ID.');
}

$csrfToken = csrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Details | Dolphin CRM</title>
    <link rel="stylesheet" href="../assets/css/contacts.css?v=20261223-2">
</head>
<body>

<a class="skip-link" href="#main-content">Skip to main content</a>

<header class="crm-header">
    <div class="header-brand">
        <span class="brand-icon" aria-hidden="true">&#x1F42C;</span>
        <h2>Dolphin CRM</h2>
    </div>

    <nav class="header-nav" aria-label="Primary">
        <a href="../dashboard.php">Dashboard</a>
        <a href="new_contact.php">New Contact</a>

        <form id="logout-form" action="../logout.php" method="POST">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
            >
            <button type="submit" class="logout-link">Logout</button>
        </form>
    </nav>
</header>

<main class="page-wrapper" id="main-content">

    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="../dashboard.php">Dashboard</a>
        <span class="breadcrumb-divider" aria-hidden="true">/</span>
        <span class="current-page" aria-current="page">Contact Details</span>
    </nav>

    <div class="page-heading">
        <div>
            <span class="eyebrow">CONTACT MANAGEMENT</span>
            <h1>Contact Details</h1>
            <p>View and manage contact information.</p>
        </div>
    </div>

    <div class="details-card">

        <div class="profile-header">
            <div class="profile-avatar" id="contact-avatar" aria-hidden="true">?</div>

            <div class="profile-heading">
                <span class="profile-label">CONTACT PROFILE</span>
                <h2 id="contact-name">Loading contact...</h2>
                <p id="contact-email"></p>
            </div>

            <span id="contact-type-badge" class="type-badge">
                Loading...
            </span>
        </div>

        <div class="details-body">

            <div class="section-heading details-section-heading">
                <div class="section-number" aria-hidden="true">01</div>
                <div>
                    <h2>Personal Information</h2>
                    <p>Contact details and company information.</p>
                </div>
            </div>

            <div id="contact-information" class="information-grid">
                <p>Loading contact information...</p>
            </div>

            <div class="section-divider"></div>

            <div class="section-heading details-section-heading">
                <div class="section-number" aria-hidden="true">02</div>
                <div>
                    <h2>Contact Management</h2>
                    <p>Update the contact assignment and category.</p>
                </div>
            </div>

            <div id="contact-actions" class="management-panel" hidden>

                <div class="management-item">
                    <div>
                        <h3>Contact Assignment</h3>
                        <p>Assign this contact to your account.</p>
                    </div>

                    <button type="button" id="assign-button" class="secondary-button">
                        Assign to Me
                    </button>
                </div>

                <div class="management-item type-management">
                    <div>
                        <h3>Contact Type</h3>
                        <p>Change the category of this contact.</p>
                    </div>

                    <div class="type-controls">
                        <select id="contact-type" aria-label="Contact Type">
                            <option value="Sales Lead">Sales Lead</option>
                            <option value="Support">Support</option>
                        </select>

                        <button type="button" id="update-type-button" class="primary-button">
                            Update Type
                        </button>
                    </div>
                </div>

            </div>

            <p id="details-message" role="status" aria-live="polite" aria-atomic="true"></p>

            <div class="section-divider"></div>

            <div class="section-heading details-section-heading">
                <div class="section-number" aria-hidden="true">03</div>
                <div>
                    <h2>Notes</h2>
                    <p>View and add notes for this contact.</p>
                </div>
            </div>

            <section class="notes-section">
                <p id="note-message" role="status" aria-live="polite"></p>

                <form id="note-form" method="post">
                    <input
                        type="hidden"
                        id="contact-id"
                        name="contact_id"
                        value="<?= htmlspecialchars((string)$id, ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <input
                        type="hidden"
                        id="csrf-token"
                        name="csrf_token"
                        value="<?= htmlspecialchars((string)$csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <label for="note-comment">Add a note</label>
                    <textarea id="note-comment" name="comment" rows="3" required></textarea>

                    <button type="submit" id="add-note-btn" class="primary-button">
                        Add Note
                    </button>
                </form>

                <div id="notes-list"></div>
            </section>

        </div>
    </div>

</main>

<script>
    const contactId = <?= json_encode($id) ?>;
    const csrfToken = <?= json_encode($csrfToken) ?>;
</script>

<script src="../assets/js/contact_details.js?v=20261218"></script>
<script src="../js/notes.js"></script>

<script>
    document.getElementById('logout-form').addEventListener('submit', async function(event) {
        event.preventDefault();

        try {
            const response = await fetch(this.action, {
                method: 'POST',
                body: new FormData(this)
            });

            const result = await response.json();

            if (response.ok && result.success) {
                window.location.replace('../login.php');
            } else {
                alert('Logout failed.');
            }
        } catch (error) {
            alert('Unable to complete logout.');
        }
    });
</script>

</body>
</html>

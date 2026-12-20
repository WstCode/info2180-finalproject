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
    <link rel="stylesheet" href="../assets/css/contacts.css?v=20261218">
</head>
<body>

<a class="skip-link" href="#main-content">Skip to main content</a>

<header class="crm-header">
    <div class="header-brand">
        <span class="brand-icon" aria-hidden="true">D</span>
        <h2>Dolphin CRM</h2>
    </div>
    <nav class="header-nav" aria-label="Primary">
        <a href="../dashboard.php">Home</a>
        <a href="new_contact.php">New Contact</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<main class="page-wrapper" id="main-content">

    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="../dashboard.php">Contacts</a>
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

        </div>
    </div>

</main>

<script>
    const contactId = <?php echo json_encode($id); ?>;
    const csrfToken = <?php echo json_encode($csrfToken); ?>;
</script>

<script src="../assets/js/contact_details.js?v=20261218"></script>
</body>
</html>

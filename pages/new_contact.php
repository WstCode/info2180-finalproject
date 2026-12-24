
<?php
require_once __DIR__ . '/../session.php';
require_once __DIR__ . '/../db_config.php';

requireLogin();

$pdo = dolphin_pdo();

$stmt = $pdo->query("
    SELECT id, firstname, lastname
    FROM Users
    ORDER BY firstname ASC, lastname ASC
");
$users = $stmt->fetchAll();

$csrfToken = csrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact | Dolphin CRM</title>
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
        <a href="new_contact.php" aria-current="page">New Contact</a>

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
        <span class="current-page" aria-current="page">New Contact</span>
    </nav>

    <div class="page-heading">
        <div>
            <span class="eyebrow">CONTACT MANAGEMENT</span>
            <h1>Create New Contact</h1>
            <p>Add a new contact to your CRM system.</p>
        </div>
    </div>

    <div class="details-card">
        <div class="details-body">

            <form id="new-contact-form" class="contact-form-body" novalidate>

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >

                <p class="required-note">
                    Fields marked with an asterisk (<span>*</span>) are required.
                </p>

                <div class="section-heading details-section-heading">
                    <div class="section-number" aria-hidden="true">01</div>
                    <div>
                        <h2>Personal Information</h2>
                        <p>Enter the contact's personal and company information.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="title">Title <span aria-hidden="true">*</span></label>
                        <select id="title" name="title" required>
                            <option value="">Select title</option>
                            <option value="Mr">Mr</option>
                            <option value="Mrs">Mrs</option>
                            <option value="Ms">Ms</option>
                            <option value="Miss">Miss</option>
                            <option value="Dr">Dr</option>
                        </select>
                        <p class="field-error" id="title-error" role="alert" hidden></p>
                    </div>

                    <div class="form-group">
                        <label for="firstname">First Name <span aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="firstname"
                            name="firstname"
                            maxlength="100"
                            autocomplete="given-name"
                            required
                        >
                        <p class="field-error" id="firstname-error" role="alert" hidden></p>
                    </div>

                    <div class="form-group">
                        <label for="lastname">Last Name <span aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="lastname"
                            name="lastname"
                            maxlength="100"
                            autocomplete="family-name"
                            required
                        >
                        <p class="field-error" id="lastname-error" role="alert" hidden></p>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address <span aria-hidden="true">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            maxlength="255"
                            placeholder="name@example.com"
                            autocomplete="email"
                            required
                        >
                        <p class="field-error" id="email-error" role="alert" hidden></p>
                    </div>

                    <div class="form-group">
                        <label for="telephone">Telephone <span aria-hidden="true">*</span></label>
                        <input
                            type="tel"
                            id="telephone"
                            name="telephone"
                            maxlength="30"
                            pattern="[0-9+().\s-]{7,30}"
                            placeholder="876-555-1234"
                            autocomplete="tel"
                            required
                        >
                        <p class="field-error" id="telephone-error" role="alert" hidden></p>
                    </div>

                    <div class="form-group">
                        <label for="company">Company</label>
                        <input
                            type="text"
                            id="company"
                            name="company"
                            maxlength="255"
                            autocomplete="organization"
                        >
                        <p class="field-error" id="company-error" role="alert" hidden></p>
                    </div>
                </div>

                <div class="section-divider"></div>

                <div class="section-heading details-section-heading">
                    <div class="section-number" aria-hidden="true">02</div>
                    <div>
                        <h2>Contact Assignment</h2>
                        <p>Select the contact category and assigned user.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="type">Contact Type <span aria-hidden="true">*</span></label>
                        <select id="type" name="type" required>
                            <option value="">Select contact type</option>
                            <option value="Sales Lead">Sales Lead</option>
                            <option value="Support">Support</option>
                        </select>
                        <p class="field-error" id="type-error" role="alert" hidden></p>
                    </div>

                    <div class="form-group">
                        <label for="assigned_to">Assigned To <span aria-hidden="true">*</span></label>
                        <select id="assigned_to" name="assigned_to" required>
                            <option value="">Select a user</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?= (int) $user['id'] ?>">
                                    <?= htmlspecialchars(
                                        $user['firstname'] . ' ' . $user['lastname'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="field-error" id="assigned_to-error" role="alert" hidden></p>
                    </div>
                </div>

                <p
                    id="form-message"
                    role="status"
                    aria-live="polite"
                    aria-atomic="true"
                    tabindex="-1"
                ></p>

                <div class="form-actions">
                    <button type="submit" class="primary-button">
                        Save Contact
                    </button>
                </div>

            </form>

        </div>
    </div>

</main>

<script src="../assets/js/new_contact.js"></script>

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

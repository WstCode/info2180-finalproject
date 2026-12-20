
<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/db_config.php';

requireLogin();

$csrfToken = csrfToken();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Dolphin CRM</title>

    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>

<body>

<header class="crm-header">
    <div class="header-brand">
        <span class="brand-icon">D</span>
        <h2>Dolphin CRM</h2>
    </div>

    <nav class="header-nav">
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="pages/new_contact.php">New Contact</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="dashboard-wrapper">

    <section class="dashboard-heading">
        <div>
            <span class="eyebrow">CONTACT MANAGEMENT</span>
            <h1>Dashboard</h1>
            <p>Manage and keep track of your contacts.</p>
        </div>

        <a href="pages/new_contact.php" class="add-contact-button">
            + Add New Contact
        </a>
    </section>

    <section class="filter-section">

        <h2>Contacts</h2>

        <div class="filter-buttons">
            <button class="filter-button active" data-filter="all">
                All Contacts
            </button>

            <button class="filter-button" data-filter="Sales Lead">
                Sales Leads
            </button>

            <button class="filter-button" data-filter="Support">
                Support
            </button>

            <button class="filter-button" data-filter="mine">
                Assigned to Me
            </button>
        </div>

    </section>

    <section class="contacts-card">

        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Company</th>
                        <th>Type</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="contacts-table-body">
                    <tr>
                        <td colspan="5">Loading contacts...</td>
                    </tr>
                </tbody>
            </table>

        </div>

        <p id="dashboard-message" role="status" aria-live="polite"></p>

    </section>

</main>

<script>
    const csrfToken = <?php echo json_encode($csrfToken); ?>;
</script>

<script src="assets/js/dashboard.js"></script>

</body>
</html>

<?php

require_once __DIR__ . "/session.php";

requireLogin();

if (!isAdmin()) {
    http_response_code(403);
    exit("Access denied. Administrators only.");
}

header("Cache-Control: no-store");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM - Users</title>
    <link rel="stylesheet" href="view_users.css">
    <script src="view_users.js" defer></script>
    <script src="logout.js" defer></script>
</head>

<body>

    <header>
        <h2>🐬 Dolphin CRM</h2>

        <form id="logout-form" method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars(csrfToken()) ?>">

            <button type="submit">Logout</button>

        </form>
    </header>

    <main>

        <div class="page-heading">
            <h1>Users</h1>
            <a href="add_user.php" class="add-user-button">
                + Add User
            </a>
        </div>

        <div class="table-container">

            <div id="message" role="status"></div>

            <table>

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created</th>
                    </tr>
                </thead>

                <tbody id="users-table">
                    <!-- Users will be loaded using AJAX -->
                </tbody>

            </table>

        </div>

    </main>

</body>
</html>
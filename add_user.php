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
    <title>Dolphin CRM - New User</title>
    <link rel="stylesheet" href="add_user.css">
    <script src="add_user.js" defer></script>
</head>

<body>

    <header>
        <h2>🐬 Dolphin CRM</h2>
    </header>

    <main>

        <h1>New User</h1>

        <form id="add-user-form" method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars(csrfToken()) ?>">

            <div class="form-grid">

                <div class="form-group">
                    <label for="firstname">First Name</label>
                    <input type="text"
                           id="firstname"
                           name="firstname"
                           maxlength="50"
                           required>
                </div>

                <div class="form-group">
                    <label for="lastname">Last Name</label>
                    <input type="text"
                           id="lastname"
                           name="lastname"
                           maxlength="100"
                           required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           maxlength="255"
                           required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password"
                           id="password"
                           name="password"
                           minlength="8"
                           autocomplete="new-password"
                           required>

                    <small>
                        At least 8 characters, one uppercase letter
                        and one number.
                    </small>
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        <option value="Member">Member</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>

            </div>

            <div id="message" role="status"></div>

            <div class="form-actions">
                <button type="submit">Save</button>
            </div>

        </form>

    </main>

</body>
</html>
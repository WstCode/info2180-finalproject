
<?php

// Start the session if one has not already been started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connect to the database
require_once __DIR__ . '/database.php';

// Generate a CSRF token if one does not already exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


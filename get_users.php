<?php

require_once __DIR__ . "/session.php";
require_once __DIR__ . "/db_config.php";

header("Content-Type: application/json");
header("Cache-Control: no-store");

// Only accept GET requests
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);

    exit;
}

// Check whether the user is logged in
if (!isLoggedIn()) {
    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "Please log in."
    ]);

    exit;
}

// Only administrators can view users
if (!isAdmin()) {
    http_response_code(403);

    echo json_encode([
        "success" => false,
        "message" => "Access denied. Administrators only."
    ]);

    exit;
}

try {

    // Connect to the database
    $pdo = dolphin_pdo();

    // Retrieve user information
    $stmt = $pdo->query(
        "SELECT firstname, lastname, email, Role, created_at
         FROM Users
         ORDER BY created_at DESC"
    );

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return users as JSON
    echo json_encode([
        "success" => true,
        "users" => $users
    ]);

} catch (Exception $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve users."
    ]);
}
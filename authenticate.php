<?php

require_once __DIR__ . "/session.php";

header("Content-Type: application/json");

require_once "db_config.php";

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);

    exit;
}

// Get the submitted credentials
$email = $_POST["email"] ?? "";
$password = $_POST["password"] ?? "";

// Validate input
if (!is_string($email) || !is_string($password) ||
    !filter_var(trim($email), FILTER_VALIDATE_EMAIL) ||
    $password === "") {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid email and password."
    ]);

    exit;
}

$email = trim($email);

try {

    // Connect to the database
    $pdo = dolphin_pdo();

    // Find the user by email
    $stmt = $pdo->prepare(
        "SELECT id, firstname, lastname, email, password, role
         FROM users
         WHERE email = :email"
    );

    $stmt->execute(["email" => $email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify the submitted password
    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        // Store user information in the session
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["firstname"] = $user["firstname"];
        $_SESSION["lastname"] = $user["lastname"];
        $_SESSION["email"] = $user["email"];
        $_SESSION["role"] = $user["role"];

        echo json_encode([
            "success" => true,
            "message" => "Login successful!"
        ]);

    } else {

        http_response_code(401);

        echo json_encode([
            "success" => false,
            "message" => "Incorrect email or password."
        ]);
    }

} catch (Exception $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "An error occurred. Please try again."
    ]);
}
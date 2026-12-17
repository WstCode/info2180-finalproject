<?php

require_once __DIR__ . "/session.php";
require_once __DIR__ . "/db_config.php";

header("Content-Type: application/json");
header("Cache-Control: no-store");

// Helper function for JSON responses
function sendResponse($status, $success, $message)
{
    http_response_code($status);

    echo json_encode([
        "success" => $success,
        "message" => $message
    ]);

    exit;
}

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendResponse(405, false, "Invalid request.");
}

// Check administrator permission
if (!isLoggedIn()) {
    sendResponse(401, false, "Please log in.");
}

if (!isAdmin()) {
    sendResponse(403, false, "Access denied. Administrators only.");
}

// Validate CSRF token
if (!validCsrfToken($_POST["csrf_token"] ?? "")) {
    sendResponse(403, false, "Invalid CSRF token.");
}

// Retrieve submitted data
$firstname = $_POST["firstname"] ?? "";
$lastname = $_POST["lastname"] ?? "";
$email = $_POST["email"] ?? "";
$password = $_POST["password"] ?? "";
$role = $_POST["role"] ?? "";

// Ensure all submitted fields are strings
foreach ([$firstname, $lastname, $email, $password, $role] as $value) {
    if (!is_string($value)) {
        sendResponse(400, false, "Invalid form data.");
    }
}

// Remove unnecessary whitespace
$firstname = trim($firstname);
$lastname = trim($lastname);
$email = trim($email);

// Validate first name
if (!preg_match("/^[\p{L}][\p{L}\p{M} .’'-]{0,49}$/uD", $firstname)) {
    sendResponse(400, false, "Please enter a valid first name.");
}

// Validate last name
if (!preg_match("/^[\p{L}][\p{L}\p{M} .’'-]{0,99}$/uD", $lastname)) {
    sendResponse(400, false, "Please enter a valid last name.");
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
    sendResponse(400, false, "Please enter a valid email address.");
}

// Validate password using regular expressions
$passwordPattern = '/^(?=.*[A-Za-z])(?=.*[A-Z])(?=.*[0-9]).{8,}$/uD';

if (!preg_match($passwordPattern, $password)) {
    sendResponse(
        400,
        false,
        "Password must contain at least 8 characters, one uppercase letter and one number."
    );
}

// Prevent bcrypt password truncation
if (strlen($password) > 72 || strpos($password, "\0") !== false) {
    sendResponse(400, false, "Invalid password or password exceeds 72 bytes.");
}

// Validate role
if (!in_array($role, ["Admin", "Member"], true)) {
    sendResponse(400, false, "Invalid user role.");
}

try {

    // Connect to the database
    $pdo = dolphin_pdo();

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert the new user
    $stmt = $pdo->prepare(
        "INSERT INTO Users
        (firstname, lastname, email, password, Role, created_at)
        VALUES
        (:firstname, :lastname, :email, :password, :role, NOW())"
    );

    $stmt->execute([
        "firstname" => $firstname,
        "lastname" => $lastname,
        "email" => $email,
        "password" => $hashedPassword,
        "role" => $role
    ]);

    sendResponse(201, true, "New user added successfully!");

} catch (PDOException $e) {

    // Handle duplicate email addresses
    if (($e->errorInfo[1] ?? 0) == 1062) {
        sendResponse(409, false, "This email address already exists.");
    }

    error_log($e->getMessage());

    sendResponse(500, false, "Unable to create user.");

} catch (Exception $e) {

    error_log($e->getMessage());

    sendResponse(500, false, "An error occurred.");
}
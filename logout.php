<?php

require_once __DIR__ . "/session.php";

header("Content-Type: application/json");
header("Cache-Control: no-store");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit(json_encode(["success" => false]));
}

if (!validCsrfToken($_POST["csrf_token"] ?? "")) {
    http_response_code(403);
    exit(json_encode(["success" => false]));
}

// Clear all session variables
$_SESSION = [];

// Remove the session cookie
if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        [
            "expires" => time() - 3600,
            "path" => $params["path"],
            "domain" => $params["domain"],
            "secure" => $params["secure"],
            "httponly" => $params["httponly"],
            "samesite" => $params["samesite"]
        ]
    );
}

// Destroy the session
session_destroy();

echo json_encode([
    "success" => true,
    "message" => "Logged out successfully."
]);
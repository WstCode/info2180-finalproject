<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        "use_strict_mode" => true,
        "cookie_httponly" => true,
        "cookie_samesite" => "Lax",
        "cookie_secure" => !empty($_SERVER["HTTPS"]) &&
                           $_SERVER["HTTPS"] !== "off"
    ]);
}

// Check whether a user is logged in
function isLoggedIn(): bool
{
    return isset($_SESSION["user_id"]);
}

// Check whether the user is an administrator
function isAdmin(): bool
{
    return isLoggedIn() && $_SESSION["role"] === "Admin";
}

// Protect pages from unauthenticated users
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function csrfToken(): string
{
    if (!isset($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

function validCsrfToken($token): bool
{
    return is_string($token) &&
           isset($_SESSION["csrf_token"]) &&
           hash_equals($_SESSION["csrf_token"], $token);
}
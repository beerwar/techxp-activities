<?php
require_once __DIR__ . "/environment.php";

$prefix = $config["prefix"] ?? "";

if (!is_string($prefix) || !preg_match('/^[a-zA-Z0-9_]*$/D', $prefix)) {
    http_response_code(500);
    exit("Invalid application configuration.");
}

$usersTable = $prefix . "users";
$notesTable = $prefix . "week16_notes";
$attemptsTable = $prefix . "week16_login_attempts";

try {
    $pdo = new PDO(
        "mysql:host={$config["host"]};dbname={$config["name"]};charset=utf8mb4",
        $config["user"],
        $config["pass"],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    error_log("Week 16 database connection failed.");
    http_response_code(500);
    exit("Sorry, the site is temporarily unavailable.");
}

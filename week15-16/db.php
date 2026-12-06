<?php
$config = require __DIR__ . "/config.php";
$users = $config["users"];

if (!in_array($users, ["users", "wst_week15_16_users"], true)) {
    exit("Invalid configuration.");
}

try {
    $pdo = new PDO(
        "mysql:host={$config['host']};dbname={$config['name']};charset=utf8mb4",
        $config["user"],
        $config["pass"],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    error_log("Week 15-16: Database connection failed.");
    http_response_code(500);
    exit("Database connection failed.");
}

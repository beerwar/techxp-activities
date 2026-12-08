<?php

$configFile = dirname(rtrim($_SERVER["DOCUMENT_ROOT"], "/\\")) . "/week16/config.php";

if (!is_file($configFile)) {
    http_response_code(500);
    exit("Application configuration is missing.");
}

$configs = require $configFile;
$config = $configs["/week15"] ?? null;

if ($config === null && isset($configs["/week16"]) && ($configs["/week16"]["prefix"] ?? "") === "") {
    $config = $configs["/week16"];
}

if (!is_array($config) || !isset($config["host"], $config["name"], $config["user"], $config["pass"])) {
    http_response_code(500);
    exit("Application configuration is missing.");
}

$studentsTable = $config["students_table"] ?? "students";
$feedbackTable = $config["feedback_table"] ?? "week15_feedback";

foreach ([$studentsTable, $feedbackTable] as $table) {
    if (!is_string($table) || !preg_match('/^[a-zA-Z0-9_]+$/D', $table)) {
        http_response_code(500);
        exit("Invalid application configuration.");
    }
}

ini_set("display_errors", "0");
ini_set("log_errors", "1");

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
    error_log("Week 15 database connection failed.");
    http_response_code(500);
    exit("Sorry, the site is temporarily unavailable.");
}

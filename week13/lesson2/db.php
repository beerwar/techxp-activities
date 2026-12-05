<?php
$config = require __DIR__ . "/config.php";

$tablePrefix = $config["table_prefix"] ?? "";
if (!in_array($tablePrefix, ["", "wst_week9_"], true)) {
    throw new RuntimeException("Invalid table prefix.");
}

try {
  $pdo = new PDO(
    "mysql:host={$config['host']};dbname={$config['name']};charset=utf8mb4",
    $config['user'], $config['pass'],
    [
      PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES   => false,
    ]
  );
} catch (PDOException $e) {
  error_log("DB connect failed: " . $e->getMessage());
  http_response_code(500);
  exit("Sorry, the site is temporarily unavailable.");
}
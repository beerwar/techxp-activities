<?php
$secretHash = "6eab522437fae6930c6e6f1036cad74a9976241411d909f6bab5d7aa171a0ca2";
$key = $_GET["k"] ?? "";

if (
    !in_array($_SERVER["REMOTE_ADDR"] ?? "", ["127.0.0.1", "::1"], true)
    || !is_string($key)
    || !hash_equals($secretHash, hash("sha256", $key))
) {
    http_response_code(404);
    exit;
}

header("Cache-Control: no-store");

$facts = [
    "PHP version" => PHP_VERSION,
    "Server software" => $_SERVER["SERVER_SOFTWARE"] ?? "(unknown)",
    "Document root" => $_SERVER["DOCUMENT_ROOT"],
    "This file" => __FILE__,
    "php.ini in force" => php_ini_loaded_file(),
    "error_log" => ini_get("error_log") ?: "(server default)",
    "display_errors" => ini_get("display_errors") ?: "off",
    "upload / post" => ini_get("upload_max_filesize") . " / " . ini_get("post_max_size"),
    "memory / time" => ini_get("memory_limit") . " / " . ini_get("max_execution_time") . "s",
    "timezone" => date_default_timezone_get() . " (" . date("Y-m-d H:i") . ")",
    "pdo_mysql" => extension_loaded("pdo_mysql") ? "yes" : "NO",
];

echo "<table>";
foreach ($facts as $label => $value) {
    echo "<tr><th>" . htmlspecialchars($label) . "</th>"
        . "<td>" . htmlspecialchars((string)$value) . "</td></tr>";
}
echo "</table>";

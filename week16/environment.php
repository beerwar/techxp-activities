<?php

$configFile = dirname(rtrim($_SERVER["DOCUMENT_ROOT"], "/\\")) . "/week16/config.php";

if (!is_file($configFile)) {
    http_response_code(500);
    exit("Application configuration is missing.");
}

$configs = require $configFile;
$appPath = dirname($_SERVER["SCRIPT_NAME"], 2);
$config = $configs[$appPath] ?? null;

if (!is_array($config) || !isset($config["host"], $config["name"], $config["user"], $config["pass"])) {
    http_response_code(500);
    exit("Application configuration is missing.");
}

$baseUrl = $config["base_url"] ?? "";

if ($baseUrl === "") {
    $baseUrl = $appPath;
}

if (!is_string($baseUrl) || !preg_match('~^/(?:[A-Za-z0-9_-]+/)*[A-Za-z0-9_-]*$~D', $baseUrl)) {
    http_response_code(500);
    exit("Invalid application configuration.");
}

$baseUrl = rtrim($baseUrl, "/");
error_reporting(E_ALL);
ini_set("log_errors", "1");
ini_set("display_errors", ($config["debug"] ?? false) === true ? "1" : "0");

function appUrl(string $path): string
{
    global $baseUrl;
    return $baseUrl . "/" . ltrim($path, "/");
}

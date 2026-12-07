<?php
ini_set("display_errors", "0");
ini_set("log_errors", "1");
ini_set("session.use_strict_mode", "1");
ini_set("session.use_only_cookies", "1");
session_name("week16_session");

$https = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
$local = in_array($_SERVER["SERVER_NAME"] ?? "", ["localhost", "127.0.0.1", "::1"], true);

session_set_cookie_params([
    "lifetime" => 0,
    "path" => dirname($_SERVER["SCRIPT_NAME"], 2) . "/",
    "httponly" => true,
    "secure" => $https || !$local,
    "samesite" => "Lax"
]);

session_start();
require_once __DIR__ . "/../lesson2/headers.php";
header("Cache-Control: no-store, private, max-age=0");
header("Pragma: no-cache");

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

function csrfToken(): string
{
    return $_SESSION["csrf_token"] ??= bin2hex(random_bytes(32));
}

function validToken(): bool
{
    return isset($_SESSION["csrf_token"])
        && is_string($_POST["csrf_token"] ?? null)
        && hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"]);
}

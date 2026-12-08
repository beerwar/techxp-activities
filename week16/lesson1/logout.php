<?php
require __DIR__ . "/session.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !validToken()) {
    http_response_code(403);
    exit("Forbidden");
}

$_SESSION = [];
$params = session_get_cookie_params();
setcookie(session_name(), "", [
    "expires" => time() - 3600,
    "path" => $params["path"],
    "domain" => $params["domain"],
    "secure" => $params["secure"],
    "httponly" => $params["httponly"],
    "samesite" => $params["samesite"]
]);
session_destroy();

header("Location: " . appUrl("lesson1/login.php"), true, 303);
exit;

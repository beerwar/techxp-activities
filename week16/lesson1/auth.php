<?php
require __DIR__ . "/session.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: " . appUrl("lesson1/login.php"), true, 303);
    exit;
}

<?php
require __DIR__ . "/../lesson1/session.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../lesson1/login.php", true, 303);
    exit;
}

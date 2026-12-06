<?php
$msg = is_string($_GET["msg"] ?? null) ? $_GET["msg"] : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>XSS Demo</title>
</head>
<body>
    <p><?= htmlspecialchars($msg, ENT_QUOTES, "UTF-8") ?></p>
</body>
</html>

<?php
require __DIR__ . "/auth.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 16 - Dashboard</title>
    <link rel="icon" type="image/svg+xml" href="<?= e(appUrl("lesson1/assets/favicon.svg")) ?>">
    <script src="<?= e(appUrl("lesson1/assets/dashboard.js")) ?>" defer></script>
</head>
<body>
    <h1>Dashboard</h1>
    <p>Welcome, <?= e($_SESSION["user_name"]) ?>.</p>
    <p><a href="<?= e(appUrl("lesson1/notes.php")) ?>">My notes</a></p>
    <p><a href="<?= e(appUrl("lesson2/index.php")) ?>">Manage notes</a></p>
    <form method="post" action="<?= e(appUrl("lesson1/logout.php")) ?>">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <button type="submit">Logout</button>
    </form>
</body>
</html>

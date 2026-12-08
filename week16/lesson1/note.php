<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/../db.php";

$id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
$note = false;

if ($id !== false) {
    $stmt = $pdo->prepare("SELECT title, body FROM $notesTable WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $_SESSION["user_id"]]);
    $note = $stmt->fetch();
}

if (!$note) {
    http_response_code(404);
    exit("Note not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read a Saved Note | Week 16 Private Notes</title>
    <meta name="description" content="Read an individual note saved in your own account.">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/svg+xml" href="<?= e(appUrl("lesson1/assets/favicon.svg")) ?>">
    <script src="<?= e(appUrl("lesson1/assets/dashboard.js")) ?>" defer></script>
</head>
<body>
    <h1><?= e($note["title"]) ?></h1>
    <p><?= e($note["body"]) ?></p>
    <p><a href="<?= e(appUrl("lesson1/notes.php")) ?>">My notes</a></p>
</body>
</html>

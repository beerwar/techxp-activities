<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/../db.php";

$error = "";
$title = "";
$body = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim(is_string($_POST["title"] ?? null) ? $_POST["title"] : "");
    $body = trim(is_string($_POST["body"] ?? null) ? $_POST["body"] : "");

    if (!validToken()) {
        http_response_code(400);
        $error = "Please reload the form and try again.";
    } elseif ($title === "" || mb_strlen($title) > 120 || $body === "" || mb_strlen($body) > 1000) {
        $error = "Enter a title and a note of up to 1000 characters.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO $notesTable (user_id, title, body) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION["user_id"], $title, $body]);
        header("Location: " . appUrl("lesson1/notes.php"), true, 303);
        exit;
    }
}

$stmt = $pdo->prepare("SELECT id, title FROM $notesTable WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$_SESSION["user_id"]]);
$notes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write and View Notes | Week 16 Private Notes</title>
    <meta name="description" content="Write a note and browse the notes saved in your own account.">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/svg+xml" href="<?= e(appUrl("lesson1/assets/favicon.svg")) ?>">
    <script src="<?= e(appUrl("lesson1/assets/dashboard.js")) ?>" defer></script>
</head>
<body>
    <h1>My Notes</h1>
    <p><a href="<?= e(appUrl("lesson1/dashboard.php")) ?>">Dashboard</a></p>

    <?php if ($error !== ""): ?>
        <p><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <p><label>Title <input name="title" maxlength="120" value="<?= e($title) ?>" required></label></p>
        <p><label>Note <textarea name="body" maxlength="1000" required><?= e($body) ?></textarea></label></p>
        <button type="submit">Add note</button>
    </form>

    <?php if (!$notes): ?>
        <p>No notes yet.</p>
    <?php endif; ?>

    <ul>
        <?php foreach ($notes as $note): ?>
            <li><a href="<?= e(appUrl("lesson1/note.php?id=" . (int)$note["id"])) ?>"><?= e($note["title"]) ?></a></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>

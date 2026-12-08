<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/../db.php";

$stmt = $pdo->prepare("SELECT id, title FROM $notesTable WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$_SESSION["user_id"]]);
$notes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Saved Notes | Week 16 Private Notes</title>
    <meta name="description" content="Review and delete notes saved in your own account.">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/svg+xml" href="<?= e(appUrl("lesson1/assets/favicon.svg")) ?>">
</head>
<body>
    <h1>Manage Notes</h1>
    <p><a href="<?= e(appUrl("lesson1/dashboard.php")) ?>">Dashboard</a></p>
    <p><a href="<?= e(appUrl("lesson1/notes.php")) ?>">Add a note</a></p>

    <?php if (isset($_GET["deleted"])): ?>
        <p>Note deleted.</p>
    <?php endif; ?>

    <?php if (!$notes): ?>
        <p>No notes yet.</p>
    <?php endif; ?>

    <ul>
        <?php foreach ($notes as $note): ?>
            <li>
                <a href="<?= e(appUrl("lesson1/note.php?id=" . (int)$note["id"])) ?>"><?= e($note["title"]) ?></a>
                <form method="post" action="<?= e(appUrl("lesson2/delete-note.php")) ?>">
                    <input type="hidden" name="id" value="<?= (int)$note["id"] ?>">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <button type="submit">Delete note</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>

    <p>Total notes: <?= count($notes) ?></p>
</body>
</html>

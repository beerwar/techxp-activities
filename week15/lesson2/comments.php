<?php
require __DIR__ . "/../../week10/db.php";

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

$comments = $pdo->query(
    "SELECT name, category, body FROM week15_feedback ORDER BY id DESC"
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 15 - Feedback Comments</title>
    <style>
        .comment-body { white-space: pre-wrap; overflow-wrap: anywhere; }
    </style>
</head>
<body>
    <main>
        <h1>Feedback Comments</h1>
        <p><a href="../lesson1/feedback.php">Leave feedback</a></p>

        <?php if (!$comments): ?>
            <p>No feedback yet.</p>
        <?php endif; ?>

        <?php foreach ($comments as $comment): ?>
            <article>
                <h2><?= e($comment["name"]) ?></h2>
                <p><?= e($comment["category"]) ?></p>
                <p class="comment-body"><?= e($comment["body"]) ?></p>
            </article>
        <?php endforeach; ?>
    </main>
</body>
</html>

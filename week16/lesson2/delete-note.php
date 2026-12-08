<?php
require __DIR__ . "/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Method not allowed.");
}

if (!validToken()) {
    http_response_code(403);
    exit("Invalid request.");
}

$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

if ($id === false) {
    http_response_code(400);
    exit("Invalid note.");
}

require __DIR__ . "/../db.php";

$stmt = $pdo->prepare("DELETE FROM $notesTable WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION["user_id"]]);

if ($stmt->rowCount() === 0) {
    http_response_code(404);
    exit("Note not found.");
}

header("Location: " . appUrl("lesson2/index.php?deleted=1"), true, 303);
exit;

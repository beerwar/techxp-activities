<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  http_response_code(405);
  exit("Use the delete button.");          // never delete via GET
}

$stmt = $pdo->prepare("DELETE FROM {$tablePrefix}students WHERE id = ?");
$stmt->execute([(int)($_POST["id"] ?? 0)]);

header("Location: students.php?deleted=1");
exit;
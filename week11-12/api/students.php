<?php
header("Content-Type: application/json; charset=utf-8");
require __DIR__ . "/../db.php";

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
  http_response_code(405);
  header("Allow: GET");
  echo json_encode(["error" => "Method not allowed"]);
  exit;
}

$rows = $pdo->query("SELECT id, name, email FROM students ORDER BY id")->fetchAll();

echo json_encode($rows);
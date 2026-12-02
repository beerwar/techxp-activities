<?php
require __DIR__ . "/guard.php";                      
header("Content-Type: application/json; charset=utf-8");
require_once __DIR__ . "/../db.php";                 

function fail(int $status, string $message): void {
  http_response_code($status);
  echo json_encode(["error" => $message]);
  exit;
}

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "GET") {
  $rows = $pdo->query("SELECT id, name, email FROM students ORDER BY id")->fetchAll();
  echo json_encode($rows);
  exit;
}

if ($method === "POST") {
  $data = json_decode(file_get_contents("php://input"), true);

  if (!is_array($data)) {
    fail(400, "Send a JSON body.");
  }

  $name  = is_string($data["name"]  ?? null) ? trim($data["name"])  : "";
  $email = is_string($data["email"] ?? null) ? trim($data["email"]) : "";

  if ($name === "" || mb_strlen($name) > 100) {
    fail(400, "Name is required (100 characters at most).");
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    fail(400, "A valid email is required.");
  }

  try {
    $stmt = $pdo->prepare("INSERT INTO students (name, email) VALUES (?, ?)");
    $stmt->execute([$name, $email]);
    $id = (int)$pdo->lastInsertId();
  } catch (PDOException $e) {
    error_log($e->getMessage());
    fail(500, "Could not save the student.");
  }

  http_response_code(201);
  header("Location: students.php?id=" . $id);
  echo json_encode(["id" => $id, "name" => $name, "email" => $email]);
  exit;
}

header("Allow: GET, POST");
fail(405, "Method not allowed.");
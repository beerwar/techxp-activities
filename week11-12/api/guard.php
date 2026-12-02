<?php
header("Content-Type: application/json; charset=utf-8");
require_once __DIR__ . "/../db.php";

function reject(): void {
  http_response_code(401);
  header('WWW-Authenticate: Bearer realm="students-api"');
  echo json_encode(["error" => "Unauthorized"]);
  exit;
}

$header = $_SERVER["HTTP_AUTHORIZATION"] ?? $_SERVER["REDIRECT_HTTP_AUTHORIZATION"] ?? "";
if ($header === "" && function_exists("getallheaders")) {
  foreach (getallheaders() as $name => $value) {
    if (strcasecmp($name, "Authorization") === 0) {
      $header = $value;
    }
  }
}

if (!preg_match('/^Bearer\s+([0-9a-f]{64})$/i', $header, $m)) {
  reject();
}

$stmt = $pdo->prepare(
  "SELECT user_id FROM api_keys WHERE api_key = ? AND revoked_at IS NULL"
);
$stmt->execute([strtolower($m[1])]);
$keyRow = $stmt->fetch();

if (!$keyRow) {
  reject();
}

$apiUserId = (int)$keyRow["user_id"];     
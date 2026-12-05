<?php
// Local test for the original AI output.
if (PHP_SAPI !== "cli" && !in_array($_SERVER["REMOTE_ADDR"] ?? "", ["127.0.0.1", "::1"], true)) {
    http_response_code(403);
    exit;
}

$pdo = new PDO("mysql:host=127.0.0.1;dbname=school;charset=utf8mb4", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

// This temporary table shadows school.students only for this connection.
$pdo->exec("CREATE TEMPORARY TABLE students (
    year_level TINYINT NOT NULL,
    full_name VARCHAR(120) NOT NULL
)");
$pdo->exec("INSERT INTO students (year_level, full_name)
    VALUES (2, 'Beluga'), (3, 'Beerwar'), (3, 'Agaw')");

header("Content-Type: text/plain; charset=utf-8");
// Original generated code below.
function getStudentsByYearLevel(PDO $pdo): array
{
    $sql = "SELECT year_level, full_name
            FROM students
            ORDER BY year_level ASC, full_name ASC";

    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_GROUP | PDO::FETCH_COLUMN);
}

$students = getStudentsByYearLevel($pdo);

print_r($students);

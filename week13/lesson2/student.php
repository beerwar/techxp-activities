<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/db.php";

$id = (int)($_GET["id"] ?? 0);

$stmt = $pdo->prepare("SELECT id, full_name, email, year_level FROM {$tablePrefix}students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
  http_response_code(404);
  exit("No such student.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title><?= htmlspecialchars($student["full_name"]) ?></title></head>
<body>
  <h1><?= htmlspecialchars($student["full_name"]) ?></h1>
  <p>Email: <?= htmlspecialchars($student["email"]) ?></p>
  <p>Year level: <?= (int)$student["year_level"] ?></p>

  <p>
    <a href="edit-student.php?id=<?= (int)$student["id"] ?>">Edit</a>
    <form method="post" action="delete-student.php" style="display:inline"
          onsubmit="return confirm('Delete this student and their enrolments?');">
      <input type="hidden" name="id" value="<?= (int)$student["id"] ?>">
      <button>Delete</button>
    </form>
  </p>
  <p><a href="students.php">Back to the list</a></p>
</body>
</html>